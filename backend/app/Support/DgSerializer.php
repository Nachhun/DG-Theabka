<?php

namespace App\Support;

use App\Models\Guest;
use App\Models\InvitationEvent;
use App\Models\InvitationTemplate;
use App\Models\Rsvp;
use App\Models\User;

class DgSerializer
{
    public static function user(User $u): array
    {
        return [
            'id' => (string) $u->id,
            'name' => $u->name,
            'email' => $u->email,
            'phone' => $u->phone ?? '',
            'role' => $u->role,
            'eventsCount' => $u->events_count ?? $u->events()->count(),
            'createdAt' => $u->created_at?->toIso8601String() ?? now()->toIso8601String(),
        ];
    }

    public static function template(InvitationTemplate $t): array
    {
        return [
            'id' => (string) $t->id,
            'name' => $t->name,
            'slug' => $t->slug,
            'category' => $t->category,
            'layoutKey' => $t->layout_key,
            'description' => $t->description ?? '',
            'uiConfig' => $t->ui_config ?? [],
            'isActive' => (bool) $t->is_active,
            'eventsCount' => $t->events_count ?? $t->events()->count(),
            'deletedAt' => $t->deleted_at?->toIso8601String(),
            'createdAt' => $t->created_at?->toIso8601String() ?? now()->toIso8601String(),
            'updatedAt' => $t->updated_at?->toIso8601String() ?? now()->toIso8601String(),
        ];
    }

    public static function rsvp(?Rsvp $r): ?array
    {
        if (! $r) {
            return null;
        }

        return [
            'attendance' => $r->attendance,
            'guestsCount' => (int) $r->guests_count,
            'wishMessage' => $r->wish_message ?? '',
            'respondedAt' => $r->responded_at?->toIso8601String() ?? now()->toIso8601String(),
        ];
    }

    public static function guest(Guest $g): array
    {
        return [
            'id' => (string) $g->id,
            'eventId' => (string) $g->event_id,
            'prefix' => $g->prefix ?? '',
            'fullName' => $g->full_name,
            'groupName' => $g->group_name ?? 'General',
            'phone' => $g->phone ?? '',
            'maxPax' => (int) $g->max_pax,
            'inviteToken' => $g->invite_token,
            'sendStatus' => $g->send_status,
            'sentAt' => $g->sent_at?->toIso8601String(),
            'openedAt' => $g->opened_at?->toIso8601String(),
            'openCount' => (int) $g->open_count,
            'checkedInAt' => $g->checked_in_at?->toIso8601String(),
            'rsvp' => self::rsvp($g->relationLoaded('rsvp') ? $g->rsvp : $g->rsvp()->first()),
            'createdAt' => $g->created_at?->toIso8601String() ?? now()->toIso8601String(),
            'updatedAt' => $g->updated_at?->toIso8601String() ?? now()->toIso8601String(),
        ];
    }

    public static function event(InvitationEvent $e, bool $withStats = false, bool $includeOwnerSettings = false): array
    {
        $base = [
            'id' => (string) $e->id,
            'userId' => (string) $e->user_id,
            'templateId' => (string) $e->template_id,
            'templateName' => $e->template?->name ?? 'Custom',
            'title' => $e->title,
            'slug' => $e->slug,
            'eventType' => $e->event_type,
            'hostLine' => $e->host_line,
            'weddingDetails' => $e->wedding_details,
            'eventDate' => $e->event_date,
            'venueName' => $e->venue_name,
            'venueAddress' => $e->venue_address ?? '',
            'mapUrl' => $e->map_url ?? '',
            'greetingText' => $e->greeting_text ?? '',
            'messageTemplate' => $e->message_template ?? '',
            'schedule' => $e->schedule ?? [],
            'khqrGift' => $e->khqr_gift,
            'galleryImages' => $e->gallery_images ?? [],
            'bgMusicUrl' => $e->bg_music_url ?? '',
            'status' => $e->status,
            'isPaid' => (bool) ($e->is_paid ?? false),
            'planCode' => $e->plan_code ?? 'free',
            'createdAt' => $e->created_at?->toIso8601String() ?? now()->toIso8601String(),
            'updatedAt' => $e->updated_at?->toIso8601String() ?? now()->toIso8601String(),
        ];

        if ($includeOwnerSettings) {
            $base['telegramBotToken'] = $e->telegram_bot_token ?? '';
            $base['telegramChatId'] = $e->telegram_chat_id ?? '';
        }

        if ($withStats) {
            $guests = $e->relationLoaded('guests') ? $e->guests : $e->guests()->with('rsvp')->get();
            $base['stats'] = [
                'total' => $guests->count(),
                'sent' => $guests->where('send_status', 'sent')->count(),
                'opened' => $guests->whereNotNull('opened_at')->count(),
                'attending' => $guests->filter(fn ($g) => $g->rsvp?->attendance === 'attending')->count(),
            ];
        }

        return $base;
    }
}
