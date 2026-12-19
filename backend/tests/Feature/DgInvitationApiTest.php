<?php

namespace Tests\Feature;

use App\Models\InvitationTemplate;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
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
        $this->actingAs($admin, 'sanctum')->deleteJson("/api/admin/users/{$admin->id}")->assertStatus(400);
        $this->actingAs($admin, 'sanctum')->deleteJson("/api/admin/users/{$hostId}")->assertOk();
    }
}
