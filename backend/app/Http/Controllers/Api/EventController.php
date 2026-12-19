<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\InvitationEvent;
use App\Models\InvitationTemplate;
use App\Services\TelegramNotifier;
use App\Support\DgSerializer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class EventController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        $query = InvitationEvent::query()
            ->with(['template:id,name', 'guests.rsvp'])
            ->latest();

        if (! $user->isAdmin()) {
            $query->where('user_id', $user->id);
        }

        if ($search = trim((string) $request->query('search', ''))) {
            $query->where(fn ($q) => $q
                ->where('title', 'like', "%{$search}%")
                ->orWhere('host_line', 'like', "%{$search}%")
                ->orWhere('venue_name', 'like', "%{$search}%"));
        }

        $paginated = $query->paginate(min(100, max(1, (int) $request->query('limit', 50))));

        return response()->json([
            'events' => collect($paginated->items())->map(fn ($e) => DgSerializer::event($e, true, true))->values(),
            'meta' => [
                'page' => $paginated->currentPage(),
                'limit' => $paginated->perPage(),
                'total' => $paginated->total(),
                'totalPages' => $paginated->lastPage(),
            ],
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $title = trim((string) $request->input('title', ''));
        if (! $title) {
            return response()->json(['message' => 'Event title is required.'], 400);
        }

        $templateId = $request->input('templateId') ?? $request->input('template_id');
        $template = $templateId
            ? InvitationTemplate::where('id', $templateId)->where('is_active', true)->first()
            : InvitationTemplate::where('is_active', true)->first();

        if (! $template) {
            return response()->json(['message' => 'Selected template is not available.'], 400);
        }

        $baseSlug = Str::slug($title) ?: 'event';
        $event = InvitationEvent::create([
            'user_id' => $request->user()->id,
            'template_id' => $template->id,
            'title' => $title,
            'slug' => $baseSlug.'-'.Str::lower(Str::random(4)),
            'event_type' => (string) ($request->input('eventType') ?? $request->input('event_type', 'Wedding')),
            'host_line' => trim((string) ($request->input('hostLine') ?? $request->input('host_line') ?? $request->user()->name)),
            'wedding_details' => $request->input('weddingDetails') ?? $request->input('wedding_details'),
            'event_date' => (string) ($request->input('eventDate') ?? $request->input('event_date', '2026-12-30T17:00')),
            'venue_name' => (string) ($request->input('venueName') ?? $request->input('venue_name', 'Phnom Penh')),
            'venue_address' => (string) ($request->input('venueAddress') ?? $request->input('venue_address', '')),
            'map_url' => (string) ($request->input('mapUrl') ?? $request->input('map_url', 'https://maps.google.com/?q=Phnom+Penh')),
            'greeting_text' => (string) ($request->input('greetingText') ?? $request->input('greeting_text', 'យើងខ្ញុំមានកិត្តិយសសូមគោរពអញ្ជើញ លោក លោកស្រី ចូលរួមកម្មវិធីដ៏សប្បាយរីករាយនេះ។')),
            'message_template' => (string) ($request->input('messageTemplate') ?? $request->input('message_template', 'សូមគោរពអញ្ជើញ {prefix} {name} ចូលរួមកម្មវិធី {event_title}។ {invite_url}')),
            'schedule' => $request->input('schedule') ?: [
                ['time' => '05:00 PM', 'title' => 'ទទួលស្វាគមន៍ភ្ញៀវកិត្តិយស • Guest Arrival'],
                ['time' => '06:30 PM', 'title' => 'ពិសាភោជនាហារ • Dinner Reception'],
            ],
            'khqr_gift' => $request->input('khqrGift') ?? $request->input('khqr_gift'),
            'gallery_images' => $request->input('galleryImages') ?? $request->input('gallery_images') ?? [],
            'bg_music_url' => (string) ($request->input('bgMusicUrl') ?? $request->input('bg_music_url', '')),
            'status' => 'published',
        ]);

        return response()->json(['event' => DgSerializer::event($event->load('template'), true, true)], 201);
    }

    public function show(Request $request, InvitationEvent $event): JsonResponse
    {
        $this->authorizeOwner($request, $event);
        $event->load(['template', 'guests.rsvp']);

        return response()->json([
            'event' => DgSerializer::event($event, true, true),
            'template' => $event->template ? DgSerializer::template($event->template) : null,
            'guests' => $event->guests->map(fn ($g) => DgSerializer::guest($g))->values(),
        ]);
    }

    public function update(Request $request, InvitationEvent $event): JsonResponse
    {
        $this->authorizeOwner($request, $event);

        $map = [
            'title' => ['title'],
            'template_id' => ['templateId', 'template_id'],
            'event_type' => ['eventType', 'event_type'],
            'host_line' => ['hostLine', 'host_line'],
            'wedding_details' => ['weddingDetails', 'wedding_details'],
            'event_date' => ['eventDate', 'event_date'],
            'venue_name' => ['venueName', 'venue_name'],
            'venue_address' => ['venueAddress', 'venue_address'],
            'map_url' => ['mapUrl', 'map_url'],
            'greeting_text' => ['greetingText', 'greeting_text'],
            'message_template' => ['messageTemplate', 'message_template'],
            'schedule' => ['schedule'],
            'khqr_gift' => ['khqrGift', 'khqr_gift'],
            'gallery_images' => ['galleryImages', 'gallery_images'],
            'bg_music_url' => ['bgMusicUrl', 'bg_music_url'],
            'telegram_bot_token' => ['telegramBotToken', 'telegram_bot_token'],
            'telegram_chat_id' => ['telegramChatId', 'telegram_chat_id'],
            'status' => ['status'],
        ];

        $updates = [];
        foreach ($map as $col => $keys) {
            foreach ($keys as $k) {
                if ($request->has($k)) {
                    $updates[$col] = $request->input($k);
                    break;
                }
            }
        }

        $event->update($updates);

        return response()->json(['event' => DgSerializer::event($event->fresh(['template', 'guests.rsvp']), true, true)]);
    }

    public function testTelegram(Request $request, InvitationEvent $event): JsonResponse
    {
        $this->authorizeOwner($request, $event);

        $botToken = trim((string) ($request->input('telegramBotToken') ?? $event->telegram_bot_token ?? ''));
        $chatId = trim((string) ($request->input('telegramChatId') ?? $event->telegram_chat_id ?? ''));

        if ($botToken === '' || $chatId === '') {
            return response()->json(['statusMessage' => 'Please enter both Telegram Bot Token and Chat ID first.'], 422);
        }

        $sent = TelegramNotifier::sendMessage(
            $botToken,
            $chatId,
            "✅ <b>DG Invitation Connected!</b>\nInstant RSVP alerts are now active for: <b>".e($event->title).'</b>'
        );

        if (! $sent) {
            return response()->json(['statusMessage' => 'Telegram rejected the token or chat ID. Please double-check and make sure you started a chat with your bot.'], 400);
        }

        return response()->json(['sent' => true, 'message' => 'Test message sent to Telegram!']);
    }

    public function destroy(Request $request, InvitationEvent $event): JsonResponse
    {
        $this->authorizeOwner($request, $event);
        $event->delete();

        return response()->json(['deleted' => true]);
    }

    private function authorizeOwner(Request $request, InvitationEvent $event): void
    {
        if (! $request->user()->isAdmin() && $event->user_id !== $request->user()->id) {
            abort(403, 'Access denied.');
        }
    }
}
