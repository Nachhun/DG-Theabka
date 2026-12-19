<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\InvitationEvent;
use App\Models\Rsvp;
use App\Services\TelegramNotifier;
use App\Support\DgSerializer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PublicInvitationController extends Controller
{
    public function show(Request $request, string $slug): JsonResponse
    {
        $event = InvitationEvent::with('template')->where('slug', $slug)->firstOrFail();
        $token = $request->query('g');
        $isPreview = $request->query('preview') === '1';
        $guest = null;

        if ($token) {
            $guest = $event->guests()->with('rsvp')->where('invite_token', $token)->first();
            if ($guest && ! $isPreview) {
                $guest->increment('open_count');
                if (! $guest->opened_at) {
                    $guest->update(['opened_at' => now()]);
                }
                $guest->refresh();
            }
        }

        $wishes = Rsvp::query()
            ->with('guest:id,prefix,full_name,event_id')
            ->whereHas('guest', fn ($q) => $q->where('event_id', $event->id))
            ->whereNotNull('wish_message')
            ->where('wish_message', '!=', '')
            ->latest('responded_at')
            ->get()
            ->map(fn ($r) => [
                'id' => (string) $r->id,
                'name' => trim(($r->guest->prefix ?? '').' '.($r->guest->full_name ?? '')),
                'attendance' => $r->attendance,
                'wishMessage' => $r->wish_message,
                'respondedAt' => $r->responded_at?->toIso8601String(),
            ]);

        return response()->json([
            'event' => DgSerializer::event($event),
            'template' => $event->template ? DgSerializer::template($event->template) : null,
            'guest' => $guest ? DgSerializer::guest($guest) : null,
            'wishes' => $wishes,
        ]);
    }

    public function submitRsvp(Request $request, string $slug): JsonResponse
    {
        $token = trim((string) $request->input('token', ''));
        $attendance = (string) $request->input('attendance', '');
        $rawCount = $request->input('guestsCount') ?? $request->input('guests_count', 1);
        $wishMessage = trim((string) ($request->input('wishMessage') ?? $request->input('wish_message', '')));

        if (! $token) {
            return response()->json(['message' => 'Guest token is required.'], 400);
        }
        if (! in_array($attendance, ['attending', 'declined'], true)) {
            return response()->json(['message' => 'Attendance must be attending or declined.'], 400);
        }
        if (! is_numeric($rawCount) || (int) $rawCount > 50 || (int) $rawCount < 0) {
            return response()->json(['message' => 'The guests count field must be between 0 and 50.'], 422);
        }

        $event = InvitationEvent::where('slug', $slug)->firstOrFail();
        $guest = $event->guests()->where('invite_token', $token)->firstOrFail();

        $count = $attendance === 'declined'
            ? 0
            : min($guest->max_pax, max(1, (int) $rawCount));

        $rsvp = Rsvp::updateOrCreate(
            ['guest_id' => $guest->id],
            [
                'attendance' => $attendance,
                'guests_count' => $count,
                'wish_message' => $wishMessage,
                'responded_at' => now(),
            ]
        );

        TelegramNotifier::sendRsvpAlert($event, $guest, $rsvp);

        return response()->json([
            'guest' => DgSerializer::guest($guest->fresh('rsvp')),
            'rsvp' => array_merge(DgSerializer::rsvp($rsvp), ['guests_count' => (int) $rsvp->guests_count]),
        ]);
    }
}
