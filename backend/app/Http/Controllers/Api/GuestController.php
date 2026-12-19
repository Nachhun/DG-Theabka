<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Guest;
use App\Models\InvitationEvent;
use App\Support\DgSerializer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class GuestController extends Controller
{
    public function store(Request $request, InvitationEvent $event): JsonResponse
    {
        $this->authorizeOwner($request, $event);

        $fullName = trim((string) ($request->input('fullName') ?? $request->input('full_name', '')));
        if (! $fullName) {
            return response()->json(['message' => 'Guest name is required.'], 400);
        }

        $guest = $event->guests()->create([
            'prefix' => trim((string) $request->input('prefix', 'លោក / លោកស្រី')),
            'full_name' => $fullName,
            'group_name' => trim((string) ($request->input('groupName') ?? $request->input('group_name', 'General'))) ?: 'General',
            'phone' => trim((string) $request->input('phone', '')),
            'max_pax' => max(1, min(50, (int) ($request->input('maxPax') ?? $request->input('max_pax', 1)))),
            'invite_token' => $this->uniqueToken(),
            'send_status' => 'not_sent',
        ]);

        return response()->json(['guest' => DgSerializer::guest($guest)], 201);
    }

    public function bulkImport(Request $request, InvitationEvent $event): JsonResponse
    {
        $this->authorizeOwner($request, $event);

        $rows = $request->input('guests', []);
        if (! is_array($rows) || count($rows) === 0 || count($rows) > 500) {
            return response()->json(['message' => 'Provide 1 to 500 guests to import.'], 400);
        }

        $created = DB::transaction(function () use ($event, $rows) {
            $items = [];
            foreach ($rows as $row) {
                $fullName = trim((string) ($row['fullName'] ?? $row['full_name'] ?? ''));
                if (! $fullName) {
                    continue;
                }
                $items[] = $event->guests()->create([
                    'prefix' => trim((string) ($row['prefix'] ?? 'លោក / លោកស្រី')),
                    'full_name' => $fullName,
                    'group_name' => trim((string) ($row['groupName'] ?? $row['group_name'] ?? 'General')) ?: 'General',
                    'phone' => trim((string) ($row['phone'] ?? '')),
                    'max_pax' => max(1, min(50, (int) ($row['maxPax'] ?? $row['max_pax'] ?? 1))),
                    'invite_token' => $this->uniqueToken(),
                    'send_status' => 'not_sent',
                ]);
            }

            return $items;
        });

        return response()->json([
            'importedCount' => count($created),
            'imported_count' => count($created),
            'guests' => collect($created)->map(fn ($g) => DgSerializer::guest($g))->values(),
        ], 201);
    }

    public function update(Request $request, InvitationEvent $event, Guest $guest): JsonResponse
    {
        $this->authorizeOwner($request, $event);
        abort_if($guest->event_id !== $event->id, 404, 'Guest not found.');

        $updates = [];
        if ($request->has('prefix')) {
            $updates['prefix'] = trim((string) $request->input('prefix'));
        }
        if ($request->has('fullName') || $request->has('full_name')) {
            $name = trim((string) ($request->input('fullName') ?? $request->input('full_name')));
            if (! $name) {
                return response()->json(['message' => 'Guest name cannot be empty.'], 400);
            }
            $updates['full_name'] = $name;
        }
        if ($request->has('groupName') || $request->has('group_name')) {
            $updates['group_name'] = trim((string) ($request->input('groupName') ?? $request->input('group_name'))) ?: 'General';
        }
        if ($request->has('phone')) {
            $updates['phone'] = trim((string) $request->input('phone'));
        }
        if ($request->has('maxPax') || $request->has('max_pax')) {
            $updates['max_pax'] = max(1, min(50, (int) ($request->input('maxPax') ?? $request->input('max_pax'))));
        }
        if ($request->has('sendStatus') || $request->has('send_status')) {
            $status = (string) ($request->input('sendStatus') ?? $request->input('send_status'));
            if (! in_array($status, ['not_sent', 'sent'], true)) {
                return response()->json(['message' => 'Invalid send status.'], 400);
            }
            $updates['send_status'] = $status;
            $updates['sent_at'] = $status === 'sent' ? ($guest->sent_at ?? now()) : null;
        }

        $guest->update($updates);

        return response()->json(['guest' => DgSerializer::guest($guest->fresh('rsvp'))]);
    }

    public function destroy(Request $request, InvitationEvent $event, Guest $guest): JsonResponse
    {
        $this->authorizeOwner($request, $event);
        abort_if($guest->event_id !== $event->id, 404, 'Guest not found.');

        $guest->delete();

        return response()->json(['deleted' => true]);
    }

    public function checkIn(Request $request, InvitationEvent $event): JsonResponse
    {
        $this->authorizeOwner($request, $event);

        $raw = trim((string) $request->input('token', ''));
        if (! $raw) {
            return response()->json(['message' => 'Guest token or QR link is required.'], 400);
        }

        $token = preg_match('/[?&]g=([a-zA-Z0-9_-]+)/', $raw, $m) ? $m[1] : $raw;
        $guest = $event->guests()->with('rsvp')->where('invite_token', $token)->first();

        if (! $guest) {
            return response()->json(['message' => "No guest found for token '{$token}'."], 404);
        }

        $alreadyCheckedIn = $guest->checked_in_at !== null;
        if (! $alreadyCheckedIn) {
            $guest->update(['checked_in_at' => now()]);
        }

        return response()->json([
            'guest' => DgSerializer::guest($guest->fresh('rsvp')),
            'alreadyCheckedIn' => $alreadyCheckedIn,
            'already_checked_in' => $alreadyCheckedIn,
        ]);
    }

    private function authorizeOwner(Request $request, InvitationEvent $event): void
    {
        if (! $request->user()->isAdmin() && $event->user_id !== $request->user()->id) {
            abort(403, 'Access denied.');
        }
    }

    private function uniqueToken(): string
    {
        do {
            $token = Str::lower(Str::random(10));
        } while (Guest::where('invite_token', $token)->exists());

        return $token;
    }
}
