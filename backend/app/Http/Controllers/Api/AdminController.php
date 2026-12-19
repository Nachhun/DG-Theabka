<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Guest;
use App\Models\InvitationEvent;
use App\Models\InvitationTemplate;
use App\Models\Rsvp;
use App\Models\User;
use App\Support\DgSerializer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function stats(): JsonResponse
    {
        $totalGuests = Guest::count();
        $sentGuests = Guest::where('send_status', 'sent')->count();
        $checkedInGuests = Guest::whereNotNull('checked_in_at')->count();
        $totalRsvps = Rsvp::count();

        return response()->json([
            'totalUsers' => User::count(),
            'totalEvents' => InvitationEvent::count(),
            'totalGuests' => $totalGuests,
            'sentGuests' => $sentGuests,
            'checkedInGuests' => $checkedInGuests,
            'activeTemplates' => InvitationTemplate::where('is_active', true)->count(),
            'totalRsvps' => $totalRsvps,
            'rsvpRate' => $totalGuests > 0 ? (int) round(($totalRsvps / $totalGuests) * 100) : 0,
        ]);
    }

    public function dbStatus(): JsonResponse
    {
        try {
            DB::connection()->getPdo();

            return response()->json([
                'connected' => true,
                'host' => config('database.connections.mysql.host', '127.0.0.1'),
                'port' => (int) config('database.connections.mysql.port', 3306),
                'database' => config('database.connections.mysql.database', 'dg_invitation_laravel'),
                'tables' => [
                    'users' => User::count(),
                    'templates' => InvitationTemplate::withTrashed()->count(),
                    'events' => InvitationEvent::count(),
                    'guests' => Guest::count(),
                    'rsvps' => Rsvp::count(),
                ],
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'connected' => false,
                'host' => config('database.connections.mysql.host', '127.0.0.1'),
                'port' => (int) config('database.connections.mysql.port', 3306),
                'database' => config('database.connections.mysql.database', 'dg_invitation_laravel'),
                'error' => $e->getMessage(),
            ]);
        }
    }

    public function users(Request $request): JsonResponse
    {
        $query = User::query()->withCount('events')->latest();

        if ($role = $request->query('role')) {
            $query->where('role', $role);
        }
        if ($search = trim((string) $request->query('search', ''))) {
            $query->where(fn ($q) => $q
                ->where('name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%"));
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
            return response()->json(['message' => 'You cannot demote your own admin account.'], 400);
        }

        $user->update(['role' => $validated['role']]);

        return response()->json(['user' => DgSerializer::user($user->fresh())]);
    }

    public function deleteUser(Request $request, User $user): JsonResponse
    {
        if ($user->id === $request->user()->id) {
            return response()->json(['message' => 'You cannot delete your own admin account.'], 400);
        }

        $user->delete();

        return response()->json(['deleted' => true]);
    }

    public function backup(): JsonResponse
    {
        $dateTag = now()->format('Y-m-d');

        return response()->json([
            'exportedAt' => now()->toIso8601String(),
            'version' => '2.0-laravel',
            'counts' => [
                'users' => User::count(),
                'templates' => InvitationTemplate::withTrashed()->count(),
                'events' => InvitationEvent::count(),
                'guests' => Guest::count(),
            ],
            'data' => [
                'users' => User::all()->map(fn ($u) => DgSerializer::user($u)),
                'templates' => InvitationTemplate::withTrashed()->get()->map(fn ($t) => DgSerializer::template($t)),
                'events' => InvitationEvent::with('template')->get()->map(fn ($e) => DgSerializer::event($e)),
                'guests' => Guest::with('rsvp')->get()->map(fn ($g) => DgSerializer::guest($g)),
            ],
        ])->header('Content-Disposition', "attachment; filename=\"dg-invitation-backup-{$dateTag}.json\"");
    }
}
