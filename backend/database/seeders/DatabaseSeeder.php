<?php

namespace Database\Seeders;

use App\Models\Guest;
use App\Models\InvitationEvent;
use App\Models\InvitationTemplate;
use App\Models\Rsvp;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $adminEmail = env('SEED_ADMIN_EMAIL') ?: 'admin@dg.com';
        $adminPassword = env('SEED_ADMIN_PASSWORD') ?: 'admin123';

        $admin = User::updateOrCreate(
            ['email' => $adminEmail],
            [
                'name' => 'DG Admin',
                'phone' => '012 888 999',
                'password' => $adminPassword,
                'role' => 'admin',
            ]
        );

        $this->call(TemplateCatalogSeeder::class);

        $seedDemo = filter_var(env('SEED_DEMO_DATA', true), FILTER_VALIDATE_BOOLEAN);

        if ($seedDemo) {
            $host = User::updateOrCreate(
                ['email' => 'user@dg.com'],
                [
                    'name' => 'Sokha & Dara',
                    'phone' => '012 345 678',
                    'password' => 'user123',
                    'role' => 'user',
                ]
            );

            $burgundy = InvitationTemplate::where('slug', 'royal-burgundy-luxury-suite')->firstOrFail();

            $event = InvitationEvent::updateOrCreate(
                ['slug' => 'sokha-dara-2026'],
                [
                    'user_id' => $host->id,
                    'template_id' => $burgundy->id,
                    'title' => 'ពិធីមង្គលការ សុខា & ដារ៉ា',
                    'event_type' => 'Wedding',
                    'host_line' => 'Sokha & Dara',
                    'event_date' => '2026-12-27T17:00',
                    'venue_name' => 'Grand Ballroom, Koh Pich',
                    'venue_address' => 'Diamond Island, Tonle Bassac, Phnom Penh',
                    'map_url' => 'https://maps.google.com/?q=Koh+Pich+Phnom+Penh',
                    'greeting_text' => 'យើងខ្ញុំមានកិត្តិយសសូមគោរពអញ្ជើញ លោក លោកស្រី អ្នកនាងកញ្ញា ចូលរួមជាភ្ញៀវកិត្តិយស។',
                    'message_template' => 'សូមគោរពអញ្ជើញ {prefix} {name} ចូលរួមកម្មវិធី {event_title}។ {invite_url}',
                    'schedule' => [
                        ['time' => '07:00 AM', 'title' => 'ពិធីហែជំនូន • Groom Procession'],
                        ['time' => '05:00 PM', 'title' => 'ពិសាភោជនាហារ • Reception Dinner'],
                    ],
                    'status' => 'published',
                ]
            );

            $guest = Guest::updateOrCreate(
                ['invite_token' => 'sokhdara01'],
                [
                    'event_id' => $event->id,
                    'prefix' => 'លោក',
                    'full_name' => 'សុខ ដារ៉ា',
                    'group_name' => 'VIP',
                    'phone' => '012 111 222',
                    'max_pax' => 2,
                    'send_status' => 'sent',
                    'sent_at' => now(),
                ]
            );

            Rsvp::updateOrCreate(
                ['guest_id' => $guest->id],
                [
                    'attendance' => 'attending',
                    'guests_count' => 2,
                    'wish_message' => 'សូមជូនពរគូស្វាមីភរិយាថ្មី ជួបតែសេចក្តីសុខ និងសុភមង្គល!',
                    'responded_at' => now(),
                ]
            );
        }
    }
}
