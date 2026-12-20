<?php

namespace Tests\Feature;

use App\Models\InvitationTemplate;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class DgInvitationApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_health_endpoint_returns_ok(): void
    {
        $this->getJson('/api/health')
            ->assertOk()
            ->assertJsonPath('status', 'ok');
    }

    public function test_auth_rbac_and_admin_template_crud_with_safe_soft_delete(): void
    {
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@test.com',
            'password' => 'secret123',
            'role' => 'admin',
        ]);
        $host = User::create([
            'name' => 'Host',
            'email' => 'host@test.com',
            'password' => 'secret123',
            'role' => 'user',
        ]);

        // Unauthenticated blocked (401)
        $this->getJson('/api/admin/stats')->assertStatus(401);

        // Regular Host blocked from Admin routes (403)
        $this->actingAs($host, 'sanctum')->getJson('/api/admin/stats')->assertStatus(403);
        $this->actingAs($host, 'sanctum')->postJson('/api/templates', ['name' => 'Hack'])->assertStatus(403);

        // Admin creates UI template
        $createRes = $this->actingAs($admin, 'sanctum')->postJson('/api/templates', [
            'name' => 'Khmer Gold Suite',
            'category' => 'Wedding',
            'layout_key' => 'khmer-royal',
            'ui_config' => ['colors' => ['primary' => '#B8860B']],
        ])->assertStatus(201);

        $templateId = $createRes->json('template.id');

        // Host creates Event using that template
        $eventRes = $this->actingAs($host, 'sanctum')->postJson('/api/events', [
            'title' => 'Sokha & Dara Wedding',
            'template_id' => $templateId,
            'event_date' => '2026-12-27T17:00',
            'venue_name' => 'Koh Pich',
        ])->assertStatus(201);

        $eventId = $eventRes->json('event.id');
        $eventSlug = $eventRes->json('event.slug');

        // Safe Soft-Delete: Admin deleting template in use archives it instead of breaking event
        $this->actingAs($admin, 'sanctum')
            ->deleteJson("/api/templates/{$templateId}")
            ->assertOk()
            ->assertJsonPath('archived', true);

        $this->assertSoftDeleted('templates', ['id' => $templateId]);

        // Host adds Guest + Bulk Import + Check-In + Public Personalized RSVP
        $guestRes = $this->actingAs($host, 'sanctum')->postJson("/api/events/{$eventId}/guests", [
            'prefix' => 'លោក',
            'full_name' => 'សុខ ដារ៉ា',
            'group_name' => 'VIP',
            'max_pax' => 2,
        ])->assertStatus(201);

        $token = $guestRes->json('guest.inviteToken');

        $this->actingAs($host, 'sanctum')->postJson("/api/events/{$eventId}/guests/bulk", [
            'guests' => [
                ['prefix' => 'កញ្ញា', 'full_name' => 'ចន្ទ្រា', 'group_name' => 'Friends', 'max_pax' => 1],
                ['prefix' => 'Mr.', 'full_name' => 'David Kim', 'group_name' => 'Colleagues', 'max_pax' => 2],
            ],
        ])->assertStatus(201)->assertJsonPath('imported_count', 2);

        // Public Personalized Invite opens & increments openCount
        $this->getJson("/api/invite/{$eventSlug}?g={$token}")
            ->assertOk()
            ->assertJsonPath('guest.inviteToken', $token)
            ->assertJsonPath('guest.openCount', 1);

        // Public RSVP rejects excessive guests_count > 50 (422) and clamps to guest's max_pax (2)
        $this->postJson("/api/invite/{$eventSlug}/rsvp", [
            'token' => $token,
            'attendance' => 'attending',
            'guests_count' => 99,
        ])->assertStatus(422);

        $this->postJson("/api/invite/{$eventSlug}/rsvp", [
            'token' => $token,
            'attendance' => 'attending',
            'guests_count' => 10,
            'wish_message' => 'Congratulations!',
        ])->assertOk()->assertJsonPath('rsvp.guests_count', 2);

        // Event-Day Check-In verifies token
        $this->actingAs($host, 'sanctum')->postJson("/api/events/{$eventId}/guests/checkin", [
            'token' => $token,
        ])->assertOk()->assertJsonPath('already_checked_in', false);
    }

    public function test_user_profile_password_and_admin_management_security(): void
    {
        $admin = User::create([
            'name' => 'Root Admin',
            'email' => 'root@test.com',
            'password' => 'admin1234',
            'role' => 'admin',
        ]);

        // Register new host via API
        $reg = $this->postJson('/api/auth/register', [
            'name' => 'New Host',
            'email' => 'newhost@test.com',
            'phone' => '012999888',
            'password' => 'pass1234',
        ])->assertStatus(201);

        $hostToken = $reg->json('token');
        $hostId = $reg->json('user.id');

        // Update profile
        $this->withToken($hostToken)->putJson('/api/auth/me', [
            'name' => 'Updated Host',
            'phone' => '017111222',
        ])->assertOk()->assertJsonPath('user.name', 'Updated Host');

        // Wrong current password rejected (400)
        $this->withToken($hostToken)->putJson('/api/auth/password', [
            'currentPassword' => 'wrongpass',
            'newPassword' => 'newpass999',
        ])->assertStatus(400);

        // Valid password change succeeds and works for login
        $this->withToken($hostToken)->putJson('/api/auth/password', [
            'currentPassword' => 'pass1234',
            'newPassword' => 'newpass999',
        ])->assertOk();

        $this->postJson('/api/auth/login', [
            'email' => 'newhost@test.com',
            'password' => 'newpass999',
        ])->assertOk();

        // Draft templates hidden from public even with ?all=1, visible to Admin
        InvitationTemplate::create([
            'name' => 'Secret Draft Theme',
            'slug' => 'secret-draft-theme',
            'category' => 'Wedding',
            'layout_key' => 'khmer-royal',
            'ui_config' => ['colors' => ['primary' => '#000']],
            'is_active' => false,
        ]);

        $this->getJson('/api/templates?all=1')
            ->assertOk()
            ->assertJsonCount(0, 'templates');

        $this->actingAs($admin, 'sanctum')
            ->getJson('/api/templates?all=1')
            ->assertOk()
            ->assertJsonCount(1, 'templates');

        // Admin DB Status, Backup & Self-Delete Guard
        $this->actingAs($admin, 'sanctum')->getJson('/api/admin/db-status')->assertOk();
        $this->actingAs($admin, 'sanctum')->getJson('/api/admin/backup')->assertOk();
        $this->actingAs($admin, 'sanctum')->deleteJson("/api/admin/users/{$admin->id}")->assertStatus(422);
        $this->actingAs($admin, 'sanctum')->deleteJson("/api/admin/users/{$hostId}")->assertOk();
    }

    public function test_wedding_details_gallery_and_admin_template_zip_upload(): void
    {
        $admin = User::create([
            'name' => 'Admin Zip',
            'email' => 'adminzip@test.com',
            'password' => 'admin1234',
            'role' => 'admin',
        ]);

        $host = User::create([
            'name' => 'Host Couple',
            'email' => 'couple@test.com',
            'password' => 'user1234',
            'role' => 'user',
        ]);

        $tpl = InvitationTemplate::create([
            'name' => 'Luxury Test Suite',
            'slug' => 'luxury-test-suite',
            'category' => 'Wedding',
            'layout_key' => 'khmer-royal',
            'ui_config' => ['colors' => ['primary' => '#B8860B']],
            'is_active' => true,
        ]);

        // Host creates event with Cambodian parents & replacement photos
        $createRes = $this->actingAs($host, 'sanctum')->postJson('/api/events', [
            'templateId' => (string) $tpl->id,
            'title' => 'ពិធីមង្គលការ សុខ ដារ៉ា & ចន្ទ្រា',
            'hostLine' => 'សុខ ដារ៉ា & ចន្ទ្រា',
            'eventDate' => '2026-12-27T17:00',
            'venueName' => 'Koh Pich Ballroom',
            'galleryImages' => ['/uploads/hero-1.webp', '/uploads/story-2.webp'],
            'weddingDetails' => [
                'groomName' => 'សុខ ដារ៉ា',
                'brideName' => 'ចន្ទ្រា',
                'groomFather' => 'លោក សុខ សំណាង',
                'groomMother' => 'លោកស្រី ផាន់ ម៉ាលី',
                'brideFather' => 'លោក លី សុវណ្ណ',
                'brideMother' => 'លោកស្រី គឹម សុភា',
            ],
        ])->assertStatus(201)
            ->assertJsonPath('event.weddingDetails.groomFather', 'លោក សុខ សំណាង')
            ->assertJsonCount(2, 'event.galleryImages');

        $eventId = $createRes->json('event.id');

        // Host updates parents & reorders gallery photos
        $this->actingAs($host, 'sanctum')->putJson("/api/events/{$eventId}", [
            'galleryImages' => ['/uploads/story-2.webp', '/uploads/hero-1.webp'],
            'weddingDetails' => [
                'groomFather' => 'លោក សុខ សំណាង (Updated)',
            ],
        ])->assertOk()
            ->assertJsonPath('event.galleryImages.0', '/uploads/story-2.webp')
            ->assertJsonPath('event.weddingDetails.groomFather', 'លោក សុខ សំណាង (Updated)');

        // Admin-only ZIP template upload (regular host blocked with 403)
        if (class_exists(\ZipArchive::class)) {
            $tmpZip = tempnam(sys_get_temp_dir(), 'dgzip_').'.zip';
            $zip = new \ZipArchive;
            $zip->open($tmpZip, \ZipArchive::CREATE | \ZipArchive::OVERWRITE);
            $zip->addFromString('index.html', '<!DOCTYPE html><html><body><h1>Demo</h1></body></html>');
            $zip->addFromString('../evil.php', '<?php echo 1;');
            $zip->close();

            $uploadedHost = new UploadedFile($tmpZip, 'suite.zip', 'application/zip', null, true);
            $this->actingAs($host, 'sanctum')
                ->post('/api/templates/upload-zip', ['file' => $uploadedHost])
                ->assertStatus(403);

            $uploadedAdmin = new UploadedFile($tmpZip, 'suite.zip', 'application/zip', null, true);
            $zipRes = $this->actingAs($admin, 'sanctum')
                ->post('/api/templates/upload-zip', ['file' => $uploadedAdmin, 'slug' => 'phpunit-demo'])
                ->assertOk();

            $slug = $zipRes->json('slug');
            $extractedHtml = base_path('../frontend/public/templates/'.$slug.'/index.html');
            $this->assertFileExists($extractedHtml);
            $this->assertStringContainsString('/templates/dg-bridge.js', (string) file_get_contents($extractedHtml));
            $this->assertFileDoesNotExist(base_path('../frontend/public/templates/evil.php'));

            // Cleanup extracted test dir & temp zip
            @unlink($extractedHtml);
            @rmdir(dirname($extractedHtml));
            @unlink($tmpZip);
        }

        // Security: Telegram bot token saved for owner, NEVER leaked on public invite endpoint
        $eventSlug = $createRes->json('event.slug');
        $this->actingAs($host, 'sanctum')->putJson("/api/events/{$eventId}", [
            'telegramBotToken' => '123456:SECRET_TEST_TOKEN',
            'telegramChatId' => '999888777',
        ])->assertOk()->assertJsonPath('event.telegramBotToken', '123456:SECRET_TEST_TOKEN');

        $publicRes = $this->getJson("/api/invite/{$eventSlug}")->assertOk();
        $this->assertArrayNotHasKey('telegramBotToken', $publicRes->json('event'));
        $this->assertArrayNotHasKey('telegramChatId', $publicRes->json('event'));

        // Other user cannot trigger telegram-test on host's event (403)
        $otherHost = User::create([
            'name' => 'Other User',
            'email' => 'other@test.com',
            'password' => 'user1234',
            'role' => 'user',
        ]);
        $this->actingAs($otherHost, 'sanctum')
            ->postJson("/api/events/{$eventId}/telegram-test")
            ->assertStatus(403);

        // Admin stats include funnel metrics
        $this->actingAs($admin, 'sanctum')
            ->getJson('/api/admin/stats')
            ->assertOk()
            ->assertJsonStructure(['totalUsers', 'totalEvents', 'totalGuests', 'sentGuests', 'checkedInGuests', 'rsvpRate']);
    }

    public function test_admin_pricing_plans_crud_merchant_khqr_and_order_approval_flow(): void
    {
        $admin = User::create([
            'name' => 'Pricing Admin',
            'email' => 'padmin@test.com',
            'password' => 'admin1234',
            'role' => 'admin',
        ]);
        $host = User::create([
            'name' => 'Couple Host',
            'email' => 'phost@test.com',
            'password' => 'user1234',
            'role' => 'user',
        ]);
        $stranger = User::create([
            'name' => 'Stranger',
            'email' => 'stranger@test.com',
            'password' => 'user1234',
            'role' => 'user',
        ]);

        // 1. Public /api/plans returns default 3 plans & merchant config
        $this->getJson('/api/plans')
            ->assertOk()
            ->assertJsonCount(3, 'plans')
            ->assertJsonStructure(['plans', 'merchant']);

        // 2. Non-admin blocked from Admin Pricing & Orders endpoints (RBAC)
        $this->actingAs($host, 'sanctum')->getJson('/api/admin/plans')->assertStatus(403);
        $this->actingAs($host, 'sanctum')->postJson('/api/admin/plans', ['name' => 'Hack', 'priceUsd' => 0])->assertStatus(403);
        $this->actingAs($host, 'sanctum')->putJson('/api/admin/merchant-settings', [
            'bankName' => 'X', 'accountName' => 'Y', 'accountNumber' => '1',
        ])->assertStatus(403);
        $this->actingAs($host, 'sanctum')->getJson('/api/admin/orders')->assertStatus(403);

        // 3. Admin CRUD: Create plan -> Update price -> Save Merchant KHQR
        $createPlan = $this->actingAs($admin, 'sanctum')->postJson('/api/admin/plans', [
            'code' => 'gold_vip',
            'name' => 'Gold VIP Suite',
            'nameKh' => 'កញ្ចប់មាស VIP',
            'priceUsd' => 29.50,
            'popular' => true,
            'isActive' => true,
            'sortOrder' => 4,
            'features' => ['Feature A', 'Feature B'],
        ])->assertStatus(201)
            ->assertJsonPath('plan.code', 'gold_vip')
            ->assertJsonPath('plan.priceUsd', 29.5);

        $planId = $createPlan->json('plan.id');

        $this->actingAs($admin, 'sanctum')->putJson("/api/admin/plans/{$planId}", [
            'priceUsd' => 25.00,
        ])->assertOk()->assertJsonPath('plan.priceUsd', 25);

        $this->actingAs($admin, 'sanctum')->putJson('/api/admin/merchant-settings', [
            'bankName' => 'ACLEDA Bank (KHQR)',
            'accountName' => 'OUK CHHUNNA',
            'accountNumber' => '096 590 0986',
            'khqrImageUrl' => '/uploads/test-khqr.png',
            'telegramContact' => 'https://t.me/dgtheabka',
        ])->assertOk()->assertJsonPath('merchant.khqrImageUrl', '/uploads/test-khqr.png');

        // Public /api/plans reflects updated DB price & KHQR immediately
        $this->getJson('/api/plans')
            ->assertOk()
            ->assertJsonCount(4, 'plans')
            ->assertJsonPath('merchant.bankName', 'ACLEDA Bank (KHQR)');

        // 4. Create an event for Host, verify IDOR protection & server-side price lookup
        $tpl = InvitationTemplate::create([
            'name' => 'Test Suite',
            'slug' => 'test-suite-pricing',
            'category' => 'Wedding',
            'description' => 'Test',
            'is_active' => true,
            'ui_config' => [
                'style' => 'luxury',
                'colors' => ['primary' => '#D4AF37', 'background' => '#111', 'surface' => '#222', 'text' => '#fff', 'accent' => '#D4AF37'],
                'fonts' => ['heading' => 'Moul', 'body' => 'Kantumruy Pro'],
                'coverBadgeText' => 'WEDDING',
                'ctaButtonText' => 'Open',
                'sections' => ['envelopeIntro' => true, 'countdown' => true, 'schedule' => true, 'googleMap' => true, 'khqrGift' => true, 'rsvp' => true],
            ],
        ]);

        $evRes = $this->actingAs($host, 'sanctum')->postJson('/api/events', [
            'templateId' => $tpl->id,
            'title' => 'Vanpich & Hatha Wedding',
            'hostLine' => 'Vanpich & Hatha',
            'eventDate' => '2026-12-27T17:00',
            'venueName' => 'Koh Pich',
        ])->assertStatus(201)->assertJsonPath('event.isPaid', false);

        $eventId = (int) $evRes->json('event.id');

        // Stranger cannot submit order for Host's event (403 IDOR block)
        $this->actingAs($stranger, 'sanctum')->postJson('/api/orders', [
            'eventId' => $eventId,
            'planCode' => 'gold_vip',
            'paymentMethod' => 'ABA_KHQR',
            'paymentSlipUrl' => '/uploads/slip.jpg',
        ])->assertStatus(403);

        // Host submits KHQR order -> server uses DB price ($25.00)
        $ordRes = $this->actingAs($host, 'sanctum')->postJson('/api/orders', [
            'eventId' => $eventId,
            'planCode' => 'gold_vip',
            'paymentMethod' => 'ACLEDA_KHQR',
            'paymentSlipUrl' => '/uploads/slip.jpg',
            'transactionRef' => 'AC-998877',
        ])->assertStatus(201)
            ->assertJsonPath('order.amountUsd', 25)
            ->assertJsonPath('order.status', 'pending');

        $orderId = $ordRes->json('order.id');

        // 5. Admin approves order -> unlocks event & updates revenue KPI
        $this->actingAs($admin, 'sanctum')->postJson("/api/admin/orders/{$orderId}/approve", [
            'adminNote' => 'Received $25 via ACLEDA',
        ])->assertOk()->assertJsonPath('order.status', 'paid');

        // State machine guard: cannot reject or re-approve an already-paid order (409)
        $this->actingAs($admin, 'sanctum')->postJson("/api/admin/orders/{$orderId}/reject", [
            'adminNote' => 'Should fail',
        ])->assertStatus(409);

        // XSS URL guard on payment slip & merchant KHQR (422)
        $this->actingAs($host, 'sanctum')->postJson('/api/orders', [
            'eventId' => $eventId,
            'planCode' => 'gold_vip',
            'paymentMethod' => 'ABA_KHQR',
            'paymentSlipUrl' => 'javascript:alert(1)',
        ])->assertStatus(422);

        $this->actingAs($host, 'sanctum')->getJson("/api/events/{$eventId}")
            ->assertOk()
            ->assertJsonPath('event.isPaid', true)
            ->assertJsonPath('event.planCode', 'gold_vip');

        $this->actingAs($admin, 'sanctum')->getJson('/api/admin/orders')
            ->assertOk()
            ->assertJsonPath('summary.paidCount', 1)
            ->assertJsonPath('summary.totalRevenueUsd', 25);

        // Admin Events Overview + Manual Billing Toggle + Complete Backup tables
        $this->actingAs($admin, 'sanctum')->getJson('/api/admin/events')
            ->assertOk()
            ->assertJsonPath('events.0.isPaid', true);

        $this->actingAs($admin, 'sanctum')->patchJson("/api/admin/events/{$eventId}/billing", [
            'isPaid' => false,
        ])->assertOk()->assertJsonPath('event.isPaid', false);

        $this->actingAs($admin, 'sanctum')->getJson('/api/admin/backup')
            ->assertOk()
            ->assertJsonStructure(['counts' => ['users', 'templates', 'events', 'guests', 'orders', 'pricing_plans', 'app_settings']]);

        // 6. Admin deletes temporary plan cleanly
        $this->actingAs($admin, 'sanctum')->deleteJson("/api/admin/plans/{$planId}")
            ->assertOk();
    }

    public function test_google_and_telegram_social_auth_security_and_login(): void
    {
        $botToken = '999999:TEST_BOT_SECRET_TOKEN_XYZ';
        config([
            'dg.social.telegram_bot_token' => $botToken,
            'dg.social.telegram_bot_username' => 'dgtheabka_bot',
            'dg.social.google_client_id' => 'test-google-client-id.apps.googleusercontent.com',
        ]);

        // 1. /api/auth/providers exposes public config only, NEVER bot token
        $prov = $this->getJson('/api/auth/providers')
            ->assertOk()
            ->assertJsonPath('google.enabled', true)
            ->assertJsonPath('telegram.enabled', true)
            ->assertJsonPath('telegram.botUsername', 'dgtheabka_bot');
        $this->assertStringNotContainsString($botToken, $prov->getContent());

        // 2. Valid Telegram HMAC-SHA256 payload logs in and creates user
        $tgFields = [
            'auth_date' => time(),
            'first_name' => 'Chhunna',
            'id' => 778899001,
            'last_name' => 'Ouk',
            'username' => 'chhunna_dev',
        ];
        ksort($tgFields);
        $checkString = collect($tgFields)->map(fn ($v, $k) => "{$k}={$v}")->implode("\n");
        $validHash = hash_hmac('sha256', $checkString, hash('sha256', $botToken, true));

        $this->postJson('/api/auth/telegram', array_merge($tgFields, ['hash' => $validHash]))
            ->assertOk()
            ->assertJsonStructure(['token', 'user' => ['id', 'name', 'email', 'role']])
            ->assertJsonPath('user.name', 'Chhunna Ouk');

        // 3. Tampered Telegram hash rejected (401)
        $this->postJson('/api/auth/telegram', array_merge($tgFields, ['hash' => str_repeat('a', 64)]))
            ->assertStatus(401);

        // 4. Expired Telegram auth_date (> 24h) rejected (401)
        $expiredFields = array_merge($tgFields, ['auth_date' => time() - 90000]);
        ksort($expiredFields);
        $expCheck = collect($expiredFields)->map(fn ($v, $k) => "{$k}={$v}")->implode("\n");
        $expHash = hash_hmac('sha256', $expCheck, hash('sha256', $botToken, true));
        $this->postJson('/api/auth/telegram', array_merge($expiredFields, ['hash' => $expHash]))
            ->assertStatus(401);

        // 5. Google ID Token verified via Google tokeninfo (mocked HTTP)
        Http::fake([
            'https://oauth2.googleapis.com/tokeninfo*' => Http::response([
                'aud' => 'test-google-client-id.apps.googleusercontent.com',
                'sub' => 'google-sub-123456',
                'email' => 'couple@gmail.com',
                'email_verified' => 'true',
                'name' => 'Vanpich & Hatha',
                'picture' => 'https://example.com/avatar.jpg',
            ], 200),
        ]);

        $this->postJson('/api/auth/google', ['credential' => 'fake.jwt.token'])
            ->assertOk()
            ->assertJsonStructure(['token', 'user' => ['id', 'name', 'email']])
            ->assertJsonPath('user.email', 'couple@gmail.com');

        // Cleanup test env vars
        config([
            'dg.social.telegram_bot_token' => '',
            'dg.social.telegram_bot_username' => '',
            'dg.social.google_client_id' => '',
        ]);
    }
}
