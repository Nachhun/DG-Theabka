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
        $admin = User::updateOrCreate(
            ['email' => 'admin@dg.com'],
            [
                'name' => 'DG Admin',
                'phone' => '012 888 999',
                'password' => 'admin123',
                'role' => 'admin',
            ]
        );

        $host = User::updateOrCreate(
            ['email' => 'user@dg.com'],
            [
                'name' => 'Sokha & Dara',
                'phone' => '012 345 678',
                'password' => 'user123',
                'role' => 'user',
            ]
        );

        $burgundy = InvitationTemplate::updateOrCreate(
            ['slug' => 'royal-burgundy-luxury-suite'],
            [
                'name' => 'Royal Burgundy Luxury Suite',
                'category' => 'Wedding',
                'layout_key' => 'khmer-royal',
                'description' => 'Full 11-section luxury burgundy & royal gold wedding suite with couple hero, love story, attire guide, wedding party & gallery lightbox.',
                'ui_config' => [
                    'colors' => ['background' => '#4A0711', 'surface' => '#FDF9F1', 'primary' => '#CBA243', 'accent' => '#4A0711', 'text' => '#2B1418'],
                    'fonts' => ['heading' => 'Playfair Display', 'body' => 'Noto Sans Khmer'],
                    'ornamentStyle' => 'khmer-gold',
                    'coverBadgeText' => 'WELCOME TO OUR WEDDING',
                    'ctaButtonText' => 'Open Luxury Invitation',
                    'customHtmlUrl' => '/templates/royal-burgundy/index.html',
                    'thumbnailUrl' => '/templates/royal-burgundy/assets/img/hero_couple.webp',
                    'sections' => ['envelopeIntro' => true, 'countdown' => true, 'schedule' => true, 'googleMap' => true, 'rsvp' => true, 'khqrGift' => true],
                ],
                'is_active' => true,
            ]
        );

        $royal = InvitationTemplate::updateOrCreate(
            ['slug' => 'khmer-royal-gold'],
            [
                'name' => 'Khmer Royal Gold',
                'category' => 'Wedding',
                'layout_key' => 'khmer-royal',
                'description' => 'Classic warm ivory canvas with royal Khmer gold accents and formal serif typography.',
                'ui_config' => [
                    'colors' => ['background' => '#FAF6F0', 'surface' => '#FFFFFF', 'primary' => '#B8860B', 'accent' => '#7C2D12', 'text' => '#1C1917'],
                    'fonts' => ['heading' => 'Noto Serif Khmer', 'body' => 'Noto Sans Khmer'],
                    'ornamentStyle' => 'khmer-gold',
                    'coverBadgeText' => 'សិរីមង្គលអាពាហ៍ពិពាហ៍ • WEDDING INVITATION',
                    'ctaButtonText' => 'បើកធៀបអញ្ជើញ • Open Invitation',
                    'sections' => ['envelopeIntro' => true, 'countdown' => true, 'schedule' => true, 'googleMap' => true, 'rsvp' => true, 'khqrGift' => true],
                ],
                'is_active' => true,
            ]
        );

        InvitationTemplate::updateOrCreate(
            ['slug' => 'modern-minimal-ivory'],
            [
                'name' => 'Modern Minimal Ivory',
                'category' => 'Wedding',
                'layout_key' => 'modern-minimal',
                'description' => 'Clean editorial layout with deep royal slate tones and modern minimalist framing.',
                'ui_config' => [
                    'colors' => ['background' => '#F8FAFC', 'surface' => '#FFFFFF', 'primary' => '#1D4ED8', 'accent' => '#0F172A', 'text' => '#0F172A'],
                    'fonts' => ['heading' => 'Playfair Display', 'body' => 'Plus Jakarta Sans'],
                    'ornamentStyle' => 'minimal-line',
                    'coverBadgeText' => 'YOU ARE CORDIALLY INVITED',
                    'ctaButtonText' => 'Open Invitation',
                    'sections' => ['envelopeIntro' => true, 'countdown' => true, 'schedule' => true, 'googleMap' => true, 'rsvp' => true, 'khqrGift' => true],
                ],
                'is_active' => true,
            ]
        );

        InvitationTemplate::updateOrCreate(
            ['slug' => 'romantic-floral-blush'],
            [
                'name' => 'Romantic Floral Blush',
                'category' => 'Engagement / Birthday',
                'layout_key' => 'romantic-floral',
                'description' => 'Soft rose-blush theme crafted for engagements, garden receptions, and celebrations.',
                'ui_config' => [
                    'colors' => ['background' => '#FFF5F7', 'surface' => '#FFFFFF', 'primary' => '#BE185D', 'accent' => '#831843', 'text' => '#1F2937'],
                    'fonts' => ['heading' => 'Playfair Display', 'body' => 'Noto Sans Khmer'],
                    'ornamentStyle' => 'floral-blush',
                    'coverBadgeText' => 'SAVE THE DATE • CELEBRATION',
                    'ctaButtonText' => 'View Invitation',
                    'sections' => ['envelopeIntro' => true, 'countdown' => true, 'schedule' => true, 'googleMap' => true, 'rsvp' => true, 'khqrGift' => true],
                ],
                'is_active' => true,
            ]
        );

        InvitationTemplate::updateOrCreate(
            ['slug' => 'angkor-emerald-royal'],
            [
                'name' => 'Angkor Emerald Royal',
                'category' => 'Gala / Wedding',
                'layout_key' => 'khmer-royal',
                'description' => 'Deep emerald palace palette with Khmer royal gold ornaments crafted for luxury evening banquets and formal galas.',
                'ui_config' => [
                    'colors' => ['background' => '#063B2C', 'surface' => '#FCFBF7', 'primary' => '#D4AF37', 'accent' => '#064E3B', 'text' => '#1E293B'],
                    'fonts' => ['heading' => 'Noto Serif Khmer', 'body' => 'Noto Sans Khmer'],
                    'ornamentStyle' => 'khmer-gold',
                    'coverBadgeText' => 'សិរីមង្គលពិសេស • ROYAL GALA INVITATION',
                    'ctaButtonText' => 'បើកធៀបអញ្ជើញ • Open Royal Card',
                    'sections' => ['envelopeIntro' => true, 'countdown' => true, 'schedule' => true, 'googleMap' => true, 'rsvp' => true, 'khqrGift' => true],
                ],
                'is_active' => true,
            ]
        );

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
