<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AppSetting;
use App\Models\InvitationEvent;
use App\Models\Order;
use App\Models\PricingPlan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    /**
     * Public pricing packages (active only) & merchant KHQR receiving info from MySQL.
     */
    public function plans(): JsonResponse
    {
        PricingPlan::ensureDefaultsSeeded();

        $plans = PricingPlan::where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->map(fn (PricingPlan $p) => $p->toApiArray());

        return response()->json([
            'plans' => $plans,
            'merchant' => AppSetting::merchantSettings(),
        ]);
    }

    /**
     * Admin: List all pricing plans (active & inactive) + merchant KHQR settings.
     */
    public function adminPlans(): JsonResponse
    {
        PricingPlan::ensureDefaultsSeeded();

        $plans = PricingPlan::orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->map(fn (PricingPlan $p) => $p->toApiArray());

        return response()->json([
            'plans' => $plans,
            'merchant' => AppSetting::merchantSettings(),
        ]);
    }

    /**
     * Admin: Create a new pricing plan.
     */
    public function storePlan(Request $request): JsonResponse
    {
        if ($request->filled('code')) {
            $request->merge(['code' => Str::slug((string) $request->input('code'), '_')]);
        }

        $validated = $request->validate([
            'code' => ['nullable', 'string', 'max:40', 'unique:pricing_plans,code'],
            'name' => ['required', 'string', 'max:120'],
            'nameKh' => ['nullable', 'string', 'max:120'],
            'priceUsd' => ['required', 'numeric', 'min:0', 'max:9999'],
            'popular' => ['nullable', 'boolean'],
            'isActive' => ['nullable', 'boolean'],
            'sortOrder' => ['nullable', 'integer', 'min:0', 'max:999'],
            'features' => ['nullable', 'array'],
            'features.*' => ['string', 'max:240'],
        ]);

        $code = ! empty($validated['code'])
            ? $validated['code']
            : Str::slug($validated['name'], '_').'_'.Str::lower(Str::random(4));

        $plan = PricingPlan::create([
            'code' => $code,
            'name' => $validated['name'],
            'name_kh' => $validated['nameKh'] ?? '',
            'price_usd' => round((float) $validated['priceUsd'], 2),
            'popular' => (bool) ($validated['popular'] ?? false),
            'is_active' => (bool) ($validated['isActive'] ?? true),
            'sort_order' => (int) ($validated['sortOrder'] ?? (PricingPlan::max('sort_order') + 1)),
            'features' => array_values(array_filter($validated['features'] ?? [], fn ($f) => trim($f) !== '')),
        ]);

        return response()->json([
            'message' => 'Pricing plan created.',
            'plan' => $plan->toApiArray(),
        ], 201);
    }

    /**
     * Admin: Update an existing pricing plan.
     */
    public function updatePlan(Request $request, PricingPlan $plan): JsonResponse
    {
        if ($request->filled('code')) {
            $request->merge(['code' => Str::slug((string) $request->input('code'), '_')]);
        }

        $validated = $request->validate([
            'code' => ['sometimes', 'string', 'max:40', Rule::unique('pricing_plans', 'code')->ignore($plan->id)],
            'name' => ['sometimes', 'required', 'string', 'max:120'],
            'nameKh' => ['nullable', 'string', 'max:120'],
            'priceUsd' => ['sometimes', 'required', 'numeric', 'min:0', 'max:9999'],
            'popular' => ['nullable', 'boolean'],
            'isActive' => ['nullable', 'boolean'],
            'sortOrder' => ['nullable', 'integer', 'min:0', 'max:999'],
            'features' => ['nullable', 'array'],
            'features.*' => ['string', 'max:240'],
        ]);

        $updates = [];
        if (array_key_exists('code', $validated)) {
            $updates['code'] = Str::slug($validated['code'], '_');
        }
        if (array_key_exists('name', $validated)) {
            $updates['name'] = $validated['name'];
        }
        if (array_key_exists('nameKh', $validated)) {
            $updates['name_kh'] = $validated['nameKh'] ?? '';
        }
        if (array_key_exists('priceUsd', $validated)) {
            $updates['price_usd'] = round((float) $validated['priceUsd'], 2);
        }
        if (array_key_exists('popular', $validated)) {
            $updates['popular'] = (bool) $validated['popular'];
        }
        if (array_key_exists('isActive', $validated)) {
            $updates['is_active'] = (bool) $validated['isActive'];
        }
        if (array_key_exists('sortOrder', $validated)) {
            $updates['sort_order'] = (int) $validated['sortOrder'];
        }
        if (array_key_exists('features', $validated)) {
            $updates['features'] = array_values(array_filter($validated['features'] ?? [], fn ($f) => trim($f) !== ''));
        }

        $plan->update($updates);

        return response()->json([
            'message' => 'Pricing plan updated.',
            'plan' => $plan->fresh()->toApiArray(),
        ]);
    }

    /**
     * Admin: Delete a pricing plan.
     */
    public function destroyPlan(PricingPlan $plan): JsonResponse
    {
        if (PricingPlan::count() <= 1) {
            return response()->json(['message' => 'At least one pricing plan must remain.'], 422);
        }
        if ($plan->is_active && PricingPlan::where('is_active', true)->count() <= 1) {
            return response()->json(['message' => 'Cannot delete the last active pricing plan.'], 422);
        }

        $plan->delete();

        return response()->json(['message' => 'Pricing plan deleted.']);
    }

    /**
     * Admin: Update Merchant KHQR & Bank receiving settings stored in MySQL.
     */
    public function updateMerchantSettings(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'bankName' => ['required', 'string', 'max:120'],
            'accountName' => ['required', 'string', 'max:120'],
            'accountNumber' => ['required', 'string', 'max:80'],
            'khqrImageUrl' => ['nullable', 'string', 'max:500', 'regex:/^(\/(uploads|brand)\/[a-zA-Z0-9._\-\/]+|https:\/\/[^\s"\'<>]+)$/'],
            'telegramContact' => ['nullable', 'string', 'max:250'],
        ]);

        AppSetting::setValue('merchant_bank_name', $validated['bankName']);
        AppSetting::setValue('merchant_account_name', $validated['accountName']);
        AppSetting::setValue('merchant_account_number', $validated['accountNumber']);
        AppSetting::setValue('merchant_khqr_url', $validated['khqrImageUrl'] ?? '');
        AppSetting::setValue('merchant_telegram', $validated['telegramContact'] ?? '');

        return response()->json([
            'message' => 'Merchant KHQR settings saved.',
            'merchant' => AppSetting::merchantSettings(),
        ]);
    }

    /**
     * Authenticated customer's own order history.
     */
    public function myOrders(Request $request): JsonResponse
    {
        $orders = Order::with(['user:id,name,email,phone', 'event:id,title,slug,is_paid,plan_code', 'approver:id,name'])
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
        PricingPlan::ensureDefaultsSeeded();

        $validated = $request->validate([
            'eventId' => ['required', 'integer', 'exists:events,id'],
            'planCode' => ['required', 'string', 'exists:pricing_plans,code'],
            'paymentMethod' => ['required', 'string', 'in:ABA_KHQR,ACLEDA_KHQR,WING_KHQR'],
            'paymentSlipUrl' => ['required', 'string', 'max:500', 'regex:/^(\/(uploads|brand)\/[a-zA-Z0-9._\-\/]+|https:\/\/[^\s"\'<>]+)$/'],
            'transactionRef' => ['nullable', 'string', 'max:120'],
        ]);

        $user = $request->user();
        $event = InvitationEvent::findOrFail($validated['eventId']);

        // Strict ownership check (prevent IDOR)
        if ($user->role !== 'admin' && (int) $event->user_id !== (int) $user->id) {
            return response()->json(['message' => 'Forbidden: You do not own this invitation event.'], 403);
        }

        // Server-side price lookup directly from MySQL pricing_plans (never trust client price!)
        $plan = PricingPlan::where('code', $validated['planCode'])->where('is_active', true)->first();
        if (! $plan) {
            return response()->json(['message' => 'Selected pricing plan is no longer active.'], 422);
        }

        $orderCode = 'DG-'.now()->format('Ymd').'-'.strtoupper(Str::random(4));

        $order = Order::create([
            'order_code' => $orderCode,
            'user_id' => $user->id,
            'event_id' => $event->id,
            'plan_code' => $plan->code,
            'amount_usd' => (float) $plan->price_usd,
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

        if ($search = trim((string) $request->query('search', ''))) {
            $query->where(fn ($q) => $q
                ->where('order_code', 'like', "%{$search}%")
                ->orWhere('transaction_ref', 'like', "%{$search}%")
                ->orWhereHas('user', fn ($u) => $u
                    ->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%"))
                ->orWhereHas('event', fn ($e) => $e->where('title', 'like', "%{$search}%")));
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
        $conflict = false;

        DB::transaction(function () use ($order, $admin, $validated, &$conflict) {
            $locked = Order::where('id', $order->id)->lockForUpdate()->first();
            if (! $locked || $locked->status !== 'pending') {
                $conflict = true;

                return;
            }

            $locked->update([
                'status' => 'paid',
                'admin_note' => $validated['adminNote'] ?? 'Verified & Approved',
                'approved_by' => $admin->id,
                'approved_at' => now(),
            ]);

            if ($locked->event) {
                $locked->event->update([
                    'is_paid' => true,
                    'plan_code' => $locked->plan_code,
                    'status' => 'published',
                ]);
            }
        });

        if ($conflict) {
            return response()->json(['message' => 'This order has already been processed.'], 409);
        }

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
        $conflict = false;

        DB::transaction(function () use ($order, $admin, $validated, &$conflict) {
            $locked = Order::where('id', $order->id)->lockForUpdate()->first();
            if (! $locked || $locked->status !== 'pending') {
                $conflict = true;

                return;
            }

            $locked->update([
                'status' => 'rejected',
                'admin_note' => $validated['adminNote'],
                'approved_by' => $admin->id,
                'approved_at' => now(),
            ]);
        });

        if ($conflict) {
            return response()->json(['message' => 'This order has already been processed.'], 409);
        }

        $order->refresh()->load(['user:id,name,email,phone', 'event:id,title,slug', 'approver:id,name']);

        return response()->json([
            'message' => 'Order marked as rejected.',
            'order' => $order->toApiArray(),
        ]);
    }
}
