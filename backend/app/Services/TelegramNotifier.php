<?php

namespace App\Services;

use App\Models\Guest;
use App\Models\InvitationEvent;
use App\Models\Rsvp;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class TelegramNotifier
{
    public static function sendMessage(string $botToken, string $chatId, string $text): bool
    {
        if (trim($botToken) === '' || trim($chatId) === '') {
            return false;
        }

        try {
            $url = 'https://api.telegram.org/bot'.urlencode(trim($botToken)).'/sendMessage';
            $response = Http::timeout(4)->post($url, [
                'chat_id' => trim($chatId),
                'text' => $text,
                'parse_mode' => 'HTML',
                'disable_web_page_preview' => true,
            ]);

            return $response->successful();
        } catch (Throwable $e) {
            Log::warning('Telegram notification failed: '.$e->getMessage());

            return false;
        }
    }

    public static function sendRsvpAlert(InvitationEvent $event, Guest $guest, Rsvp $rsvp): bool
    {
        if (! $event->telegram_bot_token || ! $event->telegram_chat_id) {
            return false;
        }

        $guestName = e(trim(($guest->prefix ?? '').' '.($guest->full_name ?? '')));
        $eventTitle = e($event->title);
        $statusBadge = $rsvp->attendance === 'attending'
            ? '✅ <b>នឹងចូលរួម (Attending)</b> — '.(int) $rsvp->guests_count.' នាក់'
            : '❌ <b>សុំអភ័យទោស (Declined)</b>';

        $lines = [
            '🎉 <b>New RSVP — '.$eventTitle.'</b>',
            '👤 <b>Guest:</b> '.$guestName.' ('.e($guest->group_name ?: 'General').')',
            '📌 <b>Status:</b> '.$statusBadge,
        ];

        if (trim((string) $rsvp->wish_message) !== '') {
            $lines[] = '💌 <b>Wish:</b> '.e($rsvp->wish_message);
        }

        return self::sendMessage($event->telegram_bot_token, $event->telegram_chat_id, implode("\n", $lines));
    }
}
