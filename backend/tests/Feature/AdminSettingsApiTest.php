<?php

namespace Tests\Feature;

use App\Models\AppSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminSettingsApiTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::create([
            'name' => 'Admin',
            'email' => 'admin@test.com',
            'password' => 'secret123',
            'role' => 'admin',
        ]);
    }

    private function host(): User
    {
        return User::create([
            'name' => 'Host',
            'email' => 'host@test.com',
            'password' => 'secret123',
            'role' => 'user',
        ]);
    }

    public function test_admin_can_list_settings(): void
    {
        $admin = $this->admin();

        AppSetting::create(['key' => 'site_name', 'value' => 'DG Theabka']);
        AppSetting::create(['key' => 'site_phone', 'value' => '012345678']);

        $this->actingAs($admin, 'sanctum')
            ->getJson('/api/admin/settings')
            ->assertOk()
            ->assertJsonCount(2, 'settings')
            ->assertJsonPath('settings.0.key', 'site_name')
            ->assertJsonPath('settings.0.value', 'DG Theabka')
            ->assertJsonPath('settings.1.key', 'site_phone');
    }

    public function test_admin_can_create_setting(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin, 'sanctum')
            ->postJson('/api/admin/settings', [
                'key' => 'custom_key',
                'value' => 'hello',
            ])
            ->assertStatus(201)
            ->assertJsonPath('setting.key', 'custom_key')
            ->assertJsonPath('setting.value', 'hello')
            ->assertJsonPath('message', 'Setting created.');

        $this->assertDatabaseHas('app_settings', [
            'key' => 'custom_key',
            'value' => 'hello',
        ]);
    }

    public function test_admin_create_setting_validation_rejects_duplicate_invalid_and_missing_key(): void
    {
        $admin = $this->admin();

        AppSetting::create(['key' => 'existing_key', 'value' => 'v']);

        // Duplicate key
        $this->actingAs($admin, 'sanctum')
            ->postJson('/api/admin/settings', [
                'key' => 'existing_key',
                'value' => 'other',
            ])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['key']);

        // Invalid key format
        $this->actingAs($admin, 'sanctum')
            ->postJson('/api/admin/settings', [
                'key' => 'Bad Key!',
                'value' => 'other',
            ])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['key']);

        // Missing key
        $this->actingAs($admin, 'sanctum')
            ->postJson('/api/admin/settings', [
                'value' => 'other',
            ])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['key']);
    }

    public function test_admin_can_update_setting_and_rejects_duplicate_key(): void
    {
        $admin = $this->admin();

        $setting = AppSetting::create(['key' => 'site_name', 'value' => 'Old']);
        AppSetting::create(['key' => 'other_key', 'value' => 'Other']);

        $this->actingAs($admin, 'sanctum')
            ->putJson("/api/admin/settings/{$setting->id}", ['value' => 'world'])
            ->assertOk()
            ->assertJsonPath('setting.value', 'world')
            ->assertJsonPath('setting.key', 'site_name')
            ->assertJsonPath('message', 'Setting updated.');

        $this->assertDatabaseHas('app_settings', [
            'id' => $setting->id,
            'key' => 'site_name',
            'value' => 'world',
        ]);

        // Renaming to an already used key is rejected
        $this->actingAs($admin, 'sanctum')
            ->putJson("/api/admin/settings/{$setting->id}", ['key' => 'other_key'])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['key']);

        $this->assertDatabaseHas('app_settings', [
            'id' => $setting->id,
            'key' => 'site_name',
        ]);
    }

    public function test_admin_can_delete_setting(): void
    {
        $admin = $this->admin();

        $setting = AppSetting::create(['key' => 'to_delete', 'value' => 'bye']);

        $this->actingAs($admin, 'sanctum')
            ->deleteJson("/api/admin/settings/{$setting->id}")
            ->assertOk()
            ->assertJsonPath('deleted', true)
            ->assertJsonPath('message', 'Setting deleted.');

        $this->assertDatabaseMissing('app_settings', ['id' => $setting->id]);
    }

    public function test_backup_redacts_secret_app_settings_and_keeps_public_ones(): void
    {
        $admin = $this->admin();

        AppSetting::create(['key' => 'telegram_bot_token', 'value' => '123456:REAL_SECRET']);
        AppSetting::create(['key' => 'google_client_id', 'value' => 'client-123.apps.googleusercontent.com']);
        AppSetting::create(['key' => 'merchant_bank_name', 'value' => 'ABA Bank']);

        $response = $this->actingAs($admin, 'sanctum')
            ->getJson('/api/admin/backup')
            ->assertOk();

        $settings = collect($response->json('data.app_settings'))->keyBy('key');

        $this->assertSame('***REDACTED***', $settings['telegram_bot_token']['value']);
        $this->assertSame('client-123.apps.googleusercontent.com', $settings['google_client_id']['value']);
        $this->assertSame('ABA Bank', $settings['merchant_bank_name']['value']);
        $this->assertStringNotContainsString('123456:REAL_SECRET', $response->getContent());
    }

    public function test_regular_user_is_forbidden_on_settings_endpoints(): void
    {
        $host = $this->host();
        $setting = AppSetting::create(['key' => 'site_name', 'value' => 'DG']);

        // Regular user (403)
        $this->actingAs($host, 'sanctum')->getJson('/api/admin/settings')->assertStatus(403);
        $this->actingAs($host, 'sanctum')->postJson('/api/admin/settings', ['key' => 'nope', 'value' => 'x'])->assertStatus(403);
        $this->actingAs($host, 'sanctum')->putJson("/api/admin/settings/{$setting->id}", ['value' => 'x'])->assertStatus(403);
        $this->actingAs($host, 'sanctum')->deleteJson("/api/admin/settings/{$setting->id}")->assertStatus(403);

        $this->assertDatabaseHas('app_settings', [
            'id' => $setting->id,
            'key' => 'site_name',
            'value' => 'DG',
        ]);
    }

    public function test_unauthenticated_requests_return_401_json(): void
    {
        $setting = AppSetting::create(['key' => 'site_name', 'value' => 'DG']);

        $response = $this->getJson('/api/admin/settings')->assertStatus(401);
        $this->assertStringContainsString('application/json', (string) $response->headers->get('Content-Type'));
        $this->assertJson($response->getContent());
        $this->postJson('/api/admin/settings', ['key' => 'nope', 'value' => 'x'])->assertStatus(401);
        $this->putJson("/api/admin/settings/{$setting->id}", ['value' => 'x'])->assertStatus(401);
        $this->deleteJson("/api/admin/settings/{$setting->id}")->assertStatus(401);

        $this->assertDatabaseHas('app_settings', [
            'id' => $setting->id,
            'key' => 'site_name',
            'value' => 'DG',
        ]);
    }
}
