<?php

namespace Tests\Feature;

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
}
