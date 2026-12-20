<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AppSetting;
use App\Models\Guest;
use App\Models\InvitationEvent;
use App\Models\InvitationTemplate;
use App\Models\Order;
use App\Models\PricingPlan;
use App\Models\Rsvp;
use App\Models\User;
use App\Support\DgSerializer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class AdminController extends Controller
{
    public function stats(): JsonResponse
    {
        $totalGuests = Guest::count();
        $sentGuests = Guest::where('send_status', 'sent')->count();
        $checkedInGuests = Guest::whereNotNull('checked_in_at')->count();
        $totalRsvps = Rsvp::count();
        $pendingOrders = Order::where('status', 'pending')->count();
        $paidOrders = Order::where('status', 'paid')->count();
        $totalRevenueUsd = (float) Order::where('status', 'paid')->sum('amount_usd');

        return response()->json([
            'totalUsers' => User::count(),
            'totalEvents' => InvitationEvent::count(),
            'paidEvents' => InvitationEvent::where('is_paid', true)->count(),
            'totalGuests' => $totalGuests,
            'sentGuests' => $sentGuests,
            'checkedInGuests' => $checkedInGuests,
            'activeTemplates' => InvitationTemplate::where('is_active', true)->count(),
            'totalRsvps' => $totalRsvps,
            'rsvpRate' => $totalGuests > 0 ? (int) round(($totalRsvps / $totalGuests) * 100) : 0,
            'totalOrders' => Order::count(),
            'pendingOrders' => $pendingOrders,
            'paidOrders' => $paidOrders,
            'totalRevenueUsd' => $totalRevenueUsd,
            'activePlans' => PricingPlan::where('is_active', true)->count(),
        ]);
    }

    public function dbStatus(): JsonResponse
    {
        $conn = config('database.default', 'mysql');

        try {
            DB::connection()->getPdo();

            return response()->json([
                'connected' => true,
                'host' => config("database.connections.{$conn}.host", '127.0.0.1'),
                'port' => (int) config("database.connections.{$conn}.port", 3306),
                'database' => config("database.connections.{$conn}.database", 'dg_invitation_laravel'),
                'tables' => [
                    'users' => User::count(),
                    'templates' => InvitationTemplate::withTrashed()->count(),
                    'events' => InvitationEvent::count(),
                    'guests' => Guest::count(),
                    'rsvps' => Rsvp::count(),
                    'orders' => Order::count(),
                    'pricing_plans' => PricingPlan::count(),
                    'app_settings' => AppSetting::count(),
                ],
            ]);
        } catch (\Throwable $e) {
            Log::error('Admin DB status check failed', ['message' => $e->getMessage()]);

            return response()->json([
                'connected' => false,
                'host' => config("database.connections.{$conn}.host", '127.0.0.1'),
                'port' => (int) config("database.connections.{$conn}.port", 3306),
                'database' => config("database.connections.{$conn}.database", 'dg_invitation_laravel'),
                'error' => 'Database connection unavailable. Please check MySQL service.',
            ]);
        }
    }

    public function users(Request $request): JsonResponse
    {
        $query = User::query()->withCount('events')->latest();

        $role = $request->query('role');
        if (in_array($role, ['admin', 'user'], true)) {
            $query->where('role', $role);
        }
        if ($search = trim((string) $request->query('search', ''))) {
            $query->where(fn ($q) => $q
                ->where('name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%")
                ->orWhere('phone', 'like', "%{$search}%"));
        }

        $paginated = $query->paginate(min(100, max(1, (int) $request->query('limit', 50))));

        return response()->json([
            'users' => collect($paginated->items())->map(fn ($u) => DgSerializer::user($u))->values(),
            'meta' => [
                'page' => $paginated->currentPage(),
                'limit' => $paginated->perPage(),
                'total' => $paginated->total(),
                'totalPages' => $paginated->lastPage(),
            ],
        ]);
    }

    public function updateUserRole(Request $request, User $user): JsonResponse
    {
        $validated = $request->validate([
            'role' => ['required', 'in:admin,user'],
        ]);

        if ($user->id === $request->user()->id && $validated['role'] !== 'admin') {
            return response()->json(['message' => 'You cannot demote your own admin account.'], 422);
        }

        $user->update(['role' => $validated['role']]);

        return response()->json(['user' => DgSerializer::user($user->fresh()->loadCount('events'))]);
    }

    public function deleteUser(Request $request, User $user): JsonResponse
    {
        if ($user->id === $request->user()->id) {
            return response()->json(['message' => 'You cannot delete your own admin account.'], 422);
        }

        $user->tokens()->delete();
        $user->delete();

        return response()->json(['deleted' => true]);
    }

    /**
     * Admin: List all customer invitation events with owner info & billing status.
     */
    public function events(Request $request): JsonResponse
    {
        $query = InvitationEvent::with(['user:id,name,email,phone', 'template:id,name,slug'])
            ->withCount('guests')
            ->latest();

        $billing = $request->query('billing');
        if ($billing === 'paid') {
            $query->where('is_paid', true);
        } elseif ($billing === 'free') {
            $query->where('is_paid', false);
        }

        if ($search = trim((string) $request->query('search', ''))) {
            $query->where(fn ($q) => $q
                ->where('title', 'like', "%{$search}%")
                ->orWhere('host_line', 'like', "%{$search}%")
                ->orWhere('slug', 'like', "%{$search}%")
                ->orWhereHas('user', fn ($u) => $u
                    ->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")));
        }

        $events = $query->limit(100)->get()->map(fn (InvitationEvent $e) => [
            'id' => (string) $e->id,
            'title' => $e->title,
            'slug' => $e->slug,
            'hostLine' => $e->host_line,
            'eventDate' => $e->event_date,
            'venueName' => $e->venue_name,
            'templateName' => $e->template?->name ?? 'Custom',
            'ownerName' => $e->user?->name ?? 'Unknown',
            'ownerEmail' => $e->user?->email ?? '',
            'ownerPhone' => $e->user?->phone ?? '',
            'guestsCount' => (int) ($e->guests_count ?? 0),
            'isPaid' => (bool) $e->is_paid,
            'planCode' => $e->plan_code ?? 'free',
            'status' => $e->status,
            'createdAt' => $e->created_at?->toIso8601String(),
        ]);

        return response()->json(['events' => $events]);
    }

    /**
     * Admin: Manually unlock or lock an event's paid status (e.g. cash-paid VIP client).
     */
    public function updateEventBilling(Request $request, InvitationEvent $event): JsonResponse
    {
        $validated = $request->validate([
            'isPaid' => ['required', 'boolean'],
            'planCode' => ['nullable', 'string', 'max:40'],
        ]);

        $event->update([
            'is_paid' => (bool) $validated['isPaid'],
            'plan_code' => $validated['isPaid'] ? ($validated['planCode'] ?: 'vip_3d') : 'free',
        ]);

        return response()->json([
            'message' => $event->is_paid ? 'Event unlocked as PAID.' : 'Event reverted to FREE PREVIEW.',
            'event' => DgSerializer::event($event->fresh(['template'])),
        ]);
    }

    public function settingsIndex(): JsonResponse
    {
        return response()->json([
            'settings' => AppSetting::orderBy('key')->get()->map(fn ($s) => [
                'id' => $s->id,
                'key' => $s->key,
                'value' => $s->value ?? '',
                'updatedAt' => $s->updated_at?->toIso8601String(),
            ])->values(),
        ]);
    }

    public function settingsStore(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'key' => ['required', 'string', 'max:80', 'regex:/^[a-z0-9][a-z0-9_.-]*$/', 'unique:app_settings,key'],
            'value' => ['nullable', 'string', 'max:65000'],
        ]);

        $setting = AppSetting::create([
            'key' => trim($validated['key']),
            'value' => $validated['value'] ?? '',
        ]);

        return response()->json([
            'setting' => [
                'id' => $setting->id,
                'key' => $setting->key,
                'value' => $setting->value ?? '',
            ],
            'message' => 'Setting created.',
        ], 201);
    }

    public function settingsUpdate(Request $request, AppSetting $setting): JsonResponse
    {
        $validated = $request->validate([
            'key' => ['sometimes', 'required', 'string', 'max:80', 'regex:/^[a-z0-9][a-z0-9_.-]*$/', 'unique:app_settings,key,'.$setting->id],
            'value' => ['sometimes', 'nullable', 'string', 'max:65000'],
        ]);

        $payload = [];
        if (array_key_exists('key', $validated)) {
            $payload['key'] = trim($validated['key']);
        }
        if (array_key_exists('value', $validated)) {
            $payload['value'] = $validated['value'] ?? '';
        }

        if ($payload !== []) {
            $setting->update($payload);
        }

        $fresh = $setting->fresh();

        return response()->json([
            'setting' => [
                'id' => $fresh->id,
                'key' => $fresh->key,
                'value' => (string) ($fresh->value ?? ''),
                'updatedAt' => $fresh->updated_at?->toIso8601String(),
            ],
            'message' => 'Setting updated.',
        ]);
    }

    public function settingsDestroy(AppSetting $setting): JsonResponse
    {
        $setting->delete();

        return response()->json(['deleted' => true, 'message' => 'Setting deleted.']);
    }

    public function backup(): JsonResponse
    {
        $dateTag = now()->format('Y-m-d');

        $users = User::withCount('events')->get();
        $templates = InvitationTemplate::withTrashed()->withCount('events')->get();
        $events = InvitationEvent::with('template')->get();
        $guests = Guest::with('rsvp')->get();
        $orders = Order::with(['user:id,name,email,phone', 'event:id,title,slug', 'approver:id,name'])->get();
        $plans = PricingPlan::orderBy('sort_order')->get();
        $settings = AppSetting::all();

        return response()->json([
            'exportedAt' => now()->toIso8601String(),
            'version' => '2.1-laravel',
            'redacted' => true,
            'counts' => [
                'users' => $users->count(),
                'templates' => $templates->count(),
                'events' => $events->count(),
                'guests' => $guests->count(),
                'orders' => $orders->count(),
                'pricing_plans' => $plans->count(),
                'app_settings' => $settings->count(),
            ],
            'data' => [
                'users' => $users->map(fn ($u) => DgSerializer::user($u)),
                'templates' => $templates->map(fn ($t) => DgSerializer::template($t)),
                'events' => $events->map(function ($e) {
                    $data = DgSerializer::event($e, false, true);
                    $data['telegramBotToken'] = ! empty($data['telegramBotToken']) ? '***REDACTED***' : '';
                    $data['telegramChatId'] = ! empty($data['telegramChatId']) ? '***REDACTED***' : '';

                    return $data;
                }),
                'guests' => $guests->map(fn ($g) => DgSerializer::guest($g)),
                'orders' => $orders->map(fn ($o) => $o->toApiArray()),
                'pricing_plans' => $plans->map(fn ($p) => $p->toApiArray()),
                'app_settings' => $settings->map(function ($s) {
                    $isSecret = (bool) preg_match('/token|secret|password|private/i', $s->key);
                    $value = $s->value;
                    if ($isSecret && $value !== null && $value !== '') {
                        $value = '***REDACTED***';
                    }

                    return ['key' => $s->key, 'value' => $value];
                }),
            ],
        ])->header('Content-Disposition', "attachment; filename=\"dg-invitation-backup-{$dateTag}.json\"");
    }
}
