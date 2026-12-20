<?php

namespace Tests\Feature;

use App\Models\InvitationEvent;
use App\Models\InvitationTemplate;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class SecurityHardeningTest extends TestCase
{
    use RefreshDatabase;

    public function test_unauthenticated_api_request_without_accept_header_returns_json_401(): void
    {
        $response = $this->call('GET', '/api/admin/stats');

        $response->assertStatus(401);
        $this->assertStringContainsString('application/json', (string) $response->headers->get('Content-Type'));
        $this->assertJson($response->getContent());
    }

    public function test_register_rejects_weak_password_with_422(): void
    {
        $this->postJson('/api/auth/register', [
            'name' => 'Weak User',
            'email' => 'weak@test.com',
            'password' => '1234567',
        ])->assertStatus(422)
            ->assertJsonValidationErrors(['password']);
    }

    public function test_api_responses_include_security_headers(): void
    {
        $response = $this->getJson('/api/health')->assertOk();

        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertHeader('X-Frame-Options', 'DENY');
        $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->assertHeader('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');
        $response->assertHeader('Cross-Origin-Opener-Policy', 'same-origin-allow-popups');
        $this->assertStringContainsString('no-store', (string) $response->headers->get('Cache-Control'));
    }

    public function test_update_password_requires_strong_new_password_and_revokes_other_tokens(): void
    {
        $user = User::create([
            'name' => 'Token User',
            'email' => 'tokenuser@test.com',
            'password' => 'password123',
            'role' => 'user',
        ]);

        $currentToken = $user->createToken('current')->plainTextToken;
        $otherToken = $user->createToken('other')->plainTextToken;
        $this->assertSame(2, $user->tokens()->count());

        $this->withToken($currentToken)->putJson('/api/auth/password', [
            'currentPassword' => 'password123',
            'newPassword' => 'short7',
        ])->assertStatus(422);

        $this->withToken($currentToken)->putJson('/api/auth/password', [
            'currentPassword' => 'password123',
            'newPassword' => 'password123',
        ])->assertStatus(422);

        $this->withToken($currentToken)->putJson('/api/auth/password', [
            'currentPassword' => 'password123',
            'newPassword' => 'newpassword456',
        ])->assertOk();

        $remaining = $user->tokens()->pluck('id')->all();
        $this->assertCount(1, $remaining);
        $this->assertSame($user->tokens()->first()->id, $remaining[0]);
        $this->assertNotSame($otherToken, $currentToken);
    }

    public function test_template_zip_upload_rejects_svg_entries(): void
    {
        if (! class_exists(\ZipArchive::class)) {
            $this->markTestSkipped('ZipArchive extension is not available.');
        }

        $admin = User::create([
            'name' => 'Zip Admin',
            'email' => 'zipadmin@test.com',
            'password' => 'admin1234',
            'role' => 'admin',
        ]);

        $tmpZip = tempnam(sys_get_temp_dir(), 'dgsec_').'.zip';
        $zip = new \ZipArchive;
        $zip->open($tmpZip, \ZipArchive::CREATE | \ZipArchive::OVERWRITE);
        $zip->addFromString('index.html', '<!DOCTYPE html><html><body><h1>Safe</h1></body></html>');
        $zip->addFromString('evil.svg', '<svg xmlns="http://www.w3.org/2000/svg"><script>alert(1)</script></svg>');
        $zip->close();

        $upload = new UploadedFile($tmpZip, 'suite.zip', 'application/zip', null, true);
        $res = $this->actingAs($admin, 'sanctum')
            ->post('/api/templates/upload-zip', ['file' => $upload, 'slug' => 'phpunit-sec-svg'])
            ->assertOk();

        $slug = $res->json('slug');
        $extractedHtml = base_path('../frontend/public/templates/'.$slug.'/index.html');
        $extractedSvg = base_path('../frontend/public/templates/'.$slug.'/evil.svg');
        $this->assertFileExists($extractedHtml);
        $this->assertFileDoesNotExist($extractedSvg);

        @unlink($extractedHtml);
        @rmdir(dirname($extractedHtml));
        @unlink($tmpZip);
    }

    public function test_admin_backup_redacts_telegram_secrets(): void
    {
        $admin = User::create([
            'name' => 'Backup Admin',
            'email' => 'backupadmin@test.com',
            'password' => 'admin1234',
            'role' => 'admin',
        ]);

        $tpl = InvitationTemplate::create([
            'name' => 'Backup Suite',
            'slug' => 'backup-suite',
            'category' => 'Wedding',
            'layout_key' => 'khmer-royal',
            'ui_config' => ['colors' => ['primary' => '#B8860B']],
            'is_active' => true,
        ]);

        InvitationEvent::create([
            'user_id' => $admin->id,
            'template_id' => $tpl->id,
            'title' => 'Secret Event',
            'slug' => 'secret-event',
            'event_type' => 'wedding',
            'host_line' => 'Secret Couple',
            'event_date' => '2026-12-27 17:00:00',
            'venue_name' => 'Koh Pich',
            'telegram_bot_token' => '123456:SECRET_TOKEN',
            'telegram_chat_id' => '999888777',
        ]);

        $res = $this->actingAs($admin, 'sanctum')
            ->getJson('/api/admin/backup')
            ->assertOk()
            ->assertJsonPath('redacted', true)
            ->assertJsonPath('data.events.0.telegramBotToken', '***REDACTED***')
            ->assertJsonPath('data.events.0.telegramChatId', '***REDACTED***');

        $this->assertStringNotContainsString('123456:SECRET_TOKEN', $res->getContent());
        $this->assertStringNotContainsString('999888777', $res->getContent());
    }
}
