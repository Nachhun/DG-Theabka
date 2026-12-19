<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\InvitationEvent;
use App\Models\Order;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    public const PLANS = [
        'standard' => [
            'code' => 'standard',
            'name' => 'Standard Wedding',
            'nameKh' => 'កញ្ចប់ស្តង់ដារ',
            'priceUsd' => 9.00,
            'features' => [
                'Unlock Classic, Floral & Minimal templates',
                'Remove DG.Theabka preview watermark',
                'Unlimited personalized guest links',
                'RSVP, Guest Wishes & KHQR Digital Gift',
            ],
        ],
        'vip_3d' => [
            'code' => 'vip_3d',
            'name' => 'VIP 3D Luxury',
            'nameKh' => 'កញ្ចប់ VIP 3D ប្រណីត',
            'priceUsd' => 19.00,
            'popular' => true,
            'features' => [
                'Unlock ALL 53 templates (3D Door, 3D Orbit, Royal Suite)',
                'Full 5-section Love Story & Polaroid/3D Gallery',
                'Unlimited guests + Bulk CSV + Reception QR Check-In',
                'Instant Telegram RSVP Alerts + Priority Support',
            ],
        ],
        'custom' => [
            'code' => 'custom',
            'name' => 'Custom VIP Design',
            'nameKh' => 'កញ្ចប់រចនាពិសេស',
            'priceUsd' => 39.00,
            'features' => [
                'Everything in VIP 3D Luxury',
                '1-on-1 custom color, monogram & photo retouching',
                'Custom background music & guest list setup by our team',
                'Dedicated support by Ouk Chhunna until wedding day',
            ],
        ],
    ];

    /**
     * Public pricing packages & merchant KHQR receiving info.
     */
    public function plans(): JsonResponse
    {
        return response()->json([
            'plans' => array_values(self::PLANS),
            'merchant' => [
                'bankName' => env('DG_MERCHANT_BANK', 'ABA Bank (KHQR)'),
                'accountName' => env('DG_MERCHANT_ACCOUNT_NAME', 'OUK CHHUNNA'),
                'accountNumber' => env('DG_MERCHANT_ACCOUNT_NUMBER', '096 590 0986'),
                'khqrImageUrl' => env('DG_MERCHANT_KHQR_URL', ''),
                'telegramContact' => env('DG_MERCHANT_TELEGRAM', 'https://t.me/+855965900986'),
            ],
        ]);
    }

    /**
     * Authenticated customer's own order history.
     */
    public function myOrders(Request $request): JsonResponse
    {
        $orders = Order::with(['event:id,title,slug,is_paid,plan_code', 'approver:id,name'])
            ->where('user_id', $request->user()->id)
            ->latest()
            ->limit(50)
            ->get()
            ->map(fn (Order $o) => $o->toApiArray());

        return response()->json(['orders' => $orders]);
    }

    /**
     * Customer submits a KHQR payment slip for one of their own events.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'eventId' => ['required', 'integer', 'exists:events,id'],
            'planCode' => ['required', 'string', 'in:standard,vip_3d,custom'],
            'paymentMethod' => ['required', 'string', 'in:ABA_KHQR,ACLEDA_KHQR,WING_KHQR'],
            'paymentSlipUrl' => ['required', 'string', 'max:500'],
            'transactionRef' => ['nullable', 'string', 'max:120'],
        ]);

        $user = $request->user();
        $event = InvitationEvent::findOrFail($validated['eventId']);

        // Strict ownership check (prevent IDOR)
        if ($user->role !== 'admin' && (int) $event->user_id !== (int) $user->id) {
            return response()->json(['message' => 'Forbidden: You do not own this invitation event.'], 403);
        }

        // Server-side price lookup (never trust client-sent price!)
        $plan = self::PLANS[$validated['planCode']];
        $orderCode = 'DG-'.now()->format('Ymd').'-'.strtoupper(Str::random(4));

        $order = Order::create([
            'order_code' => $orderCode,
            'user_id' => $user->id,
            'event_id' => $event->id,
            'plan_code' => $plan['code'],
            'amount_usd' => $plan['priceUsd'],
            'payment_method' => $validated['paymentMethod'],
            'payment_slip_url' => $validated['paymentSlipUrl'],
            'transaction_ref' => $validated['transactionRef'] ?? null,
            'status' => 'pending',
        ]);

        $order->load(['user:id,name,email,phone', 'event:id,title,slug']);

        return response()->json([
            'message' => 'Payment slip submitted! Admin will verify and unlock your invitation shortly.',
            'order' => $order->toApiArray(),
        ], 201);
    }

    /**
     * Admin: List all orders with KPIs & optional status filter.
     */
    public function adminIndex(Request $request): JsonResponse
    {
        $status = $request->query('status');
        $query = Order::with(['user:id,name,email,phone', 'event:id,title,slug,is_paid,plan_code', 'approver:id,name'])
            ->latest();

        if (in_array($status, ['pending', 'paid', 'rejected'], true)) {
            $query->where('status', $status);
        }

        $orders = $query->limit(100)->get()->map(fn (Order $o) => $o->toApiArray());

        $summary = [
            'totalOrders' => Order::count(),
            'pendingCount' => Order::where('status', 'pending')->count(),
            'paidCount' => Order::where('status', 'paid')->count(),
            'rejectedCount' => Order::where('status', 'rejected')->count(),
            'totalRevenueUsd' => (float) Order::where('status', 'paid')->sum('amount_usd'),
        ];

        return response()->json([
            'orders' => $orders,
            'summary' => $summary,
        ]);
    }

    /**
     * Admin: Approve a KHQR payment order & unlock the customer's invitation atomically.
     */
    public function approve(Request $request, Order $order): JsonResponse
    {
        $validated = $request->validate([
            'adminNote' => ['nullable', 'string', 'max:500'],
        ]);

        $admin = $request->user();

        DB::transaction(function () use ($order, $admin, $validated) {
            $order->update([
                'status' => 'paid',
                'admin_note' => $validated['adminNote'] ?? 'Verified & Approved',
                'approved_by' => $admin->id,
                'approved_at' => now(),
            ]);

            if ($order->event) {
                $order->event->update([
                    'is_paid' => true,
                    'plan_code' => $order->plan_code,
                    'status' => 'published',
                ]);
            }
        });

        $order->refresh()->load(['user:id,name,email,phone', 'event:id,title,slug', 'approver:id,name']);

        return response()->json([
            'message' => 'Order approved and invitation unlocked!',
            'order' => $order->toApiArray(),
        ]);
    }

    /**
     * Admin: Reject a KHQR payment order with a clear reason for the customer.
     */
    public function reject(Request $request, Order $order): JsonResponse
    {
        $validated = $request->validate([
            'adminNote' => ['required', 'string', 'min:3', 'max:500'],
        ]);

        $admin = $request->user();

        DB::transaction(function () use ($order, $admin, $validated) {
            $order->update([
                'status' => 'rejected',
                'admin_note' => $validated['adminNote'],
                'approved_by' => $admin->id,
                'approved_at' => now(),
            ]);
        });

        $order->refresh()->load(['user:id,name,email,phone', 'event:id,title,slug', 'approver:id,name']);

        return response()->json([
            'message' => 'Order marked as rejected.',
            'order' => $order->toApiArray(),
        ]);
    }
}
