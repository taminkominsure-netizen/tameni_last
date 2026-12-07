<?php

namespace Tests\Feature;

use App\Models\AdminActionLog;
use App\Models\Client;
use App\Models\InsuranceRequest;
use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;
use Tests\TestCase;

class DashboardAuthorizationAndAuditTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $superAdmin;
    private User $viewer;
    private User $cardManager;
    private User $promptSender;

    protected function setUp(): void
    {
        parent::setUp();

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        // Seed core permissions
        foreach ([
            'access-dashboard',
            'dashboard-manage-cards',
            'dashboard-send-prompts',
            'dashboard-manage-clients',
            'manage-clients',
        ] as $permission) {
            Permission::findOrCreate($permission, 'web');
        }

        // 1. Viewer: only access-dashboard
        $this->viewer = User::factory()->create([
            'role' => 'viewer',
            'email' => 'viewer@example.com',
            'is_active' => true,
        ]);
        $this->viewer->givePermissionTo('access-dashboard');

        // 2. Card Manager: only card management
        $this->cardManager = User::factory()->create([
            'role' => 'staff',
            'email' => 'cards@example.com',
            'is_active' => true,
        ]);
        $this->cardManager->givePermissionTo(['access-dashboard', 'dashboard-manage-cards']);

        // 3. Prompt Sender: only prompts and verification codes
        $this->promptSender = User::factory()->create([
            'role' => 'staff',
            'email' => 'prompts@example.com',
            'is_active' => true,
        ]);
        $this->promptSender->givePermissionTo(['access-dashboard', 'dashboard-send-prompts']);

        // 4. Admin: full admin role
        $this->admin = User::factory()->create([
            'role' => 'admin',
            'email' => 'admin@example.com',
            'is_active' => true,
        ]);
        $this->admin->givePermissionTo([
            'access-dashboard',
            'dashboard-manage-cards',
            'dashboard-send-prompts',
            'dashboard-manage-clients',
        ]);

        // 5. Super Admin
        $this->superAdmin = User::factory()->create([
            'role' => 'super_admin',
            'email' => 'superadmin@example.com',
            'is_active' => true,
        ]);
    }

    // ─── 1. View Only Restrictions ──────────────────────────────────────────

    public function test_viewer_can_view_dashboard_and_poll_data(): void
    {
        $response = $this->actingAs($this->viewer)->get('/dashboard');
        $response->assertStatus(200);

        $dataResponse = $this->actingAs($this->viewer)->get('/dashboard/data');
        $dataResponse->assertStatus(200);
        $dataResponse->assertJsonStructure(['visitors', 'cardHolders', 'archived', 'stats']);
    }

    public function test_viewer_cannot_approve_or_reject_cards(): void
    {
        $req = InsuranceRequest::factory()->create();

        // Attempt approve
        $approve = $this->actingAs($this->viewer)->postJson('/dashboard/approve-card', [
            'visitor_id' => $req->id,
        ]);
        $approve->assertStatus(403);

        // Attempt reject
        $reject = $this->actingAs($this->viewer)->postJson('/dashboard/reject-card', [
            'visitor_id' => $req->id,
        ]);
        $reject->assertStatus(403);
    }

    public function test_viewer_cannot_send_prompts_or_verification_codes(): void
    {
        $req = InsuranceRequest::factory()->create();

        // Attempt send Nafath
        $nafath = $this->actingAs($this->viewer)->postJson('/dashboard/send-nafath', [
            'visitor_id' => $req->id,
            'nafath_code' => '42',
        ]);
        $nafath->assertStatus(403);

        // Attempt send OTP
        $otp = $this->actingAs($this->viewer)->postJson('/dashboard/send-otp', [
            'visitor_id' => $req->id,
        ]);
        $otp->assertStatus(403);

        // Attempt redirect
        $redirect = $this->actingAs($this->viewer)->postJson('/dashboard/redirect-user', [
            'visitor_id' => $req->id,
            'end_point' => 11,
        ]);
        $redirect->assertStatus(403);
    }

    public function test_viewer_cannot_moderate_clients_or_sessions(): void
    {
        $req = InsuranceRequest::factory()->create();

        $block = $this->actingAs($this->viewer)->postJson('/dashboard/toggle-block', [
            'visitor_id' => $req->id,
        ]);
        $block->assertStatus(403);

        $archive = $this->actingAs($this->viewer)->postJson('/dashboard/archive-user', [
            'visitor_id' => $req->id,
        ]);
        $archive->assertStatus(403);

        $delete = $this->actingAs($this->viewer)->postJson('/dashboard/delete-session', [
            'visitor_id' => $req->id,
        ]);
        $delete->assertStatus(403);

        $bulk = $this->actingAs($this->viewer)->postJson('/dashboard/bulk-action', [
            'action' => 'archive',
            'visitor_ids' => [$req->id],
        ]);
        $bulk->assertStatus(403);
    }

    // ─── 2. Granular Permissions Separation ─────────────────────────────────

    public function test_card_manager_can_approve_cards_but_cannot_send_prompts(): void
    {
        $req = InsuranceRequest::factory()->create();

        // Can approve card
        $approve = $this->actingAs($this->cardManager)->postJson('/dashboard/approve-card', [
            'visitor_id' => $req->id,
        ]);
        $approve->assertStatus(200);
        $approve->assertJson(['success' => true]);

        // Cannot send Nafath
        $nafath = $this->actingAs($this->cardManager)->postJson('/dashboard/send-nafath', [
            'visitor_id' => $req->id,
            'nafath_code' => '88',
        ]);
        $nafath->assertStatus(403);
    }

    public function test_prompt_sender_can_send_prompts_but_cannot_approve_cards(): void
    {
        $req = InsuranceRequest::factory()->create();

        // Can send Nafath
        $nafath = $this->actingAs($this->promptSender)->postJson('/dashboard/send-nafath', [
            'visitor_id' => $req->id,
            'nafath_code' => '55',
        ]);
        $nafath->assertStatus(200);
        $nafath->assertJson(['success' => true]);

        // Cannot approve card
        $approve = $this->actingAs($this->promptSender)->postJson('/dashboard/approve-card', [
            'visitor_id' => $req->id,
        ]);
        $approve->assertStatus(403);
    }

    // ─── 3. Super Admin & Guest Checks ──────────────────────────────────────

    public function test_super_admin_has_full_access_to_all_actions(): void
    {
        $req = InsuranceRequest::factory()->create();

        $approve = $this->actingAs($this->superAdmin)->postJson('/dashboard/approve-card', [
            'visitor_id' => $req->id,
        ]);
        $approve->assertStatus(200);

        $nafath = $this->actingAs($this->superAdmin)->postJson('/dashboard/send-nafath', [
            'visitor_id' => $req->id,
            'nafath_code' => '99',
        ]);
        $nafath->assertStatus(200);
    }

    public function test_guest_cannot_access_any_action_or_view(): void
    {
        $this->get('/dashboard')->assertRedirect();
        $this->postJson('/dashboard/approve-card', ['visitor_id' => 1])->assertStatus(401);
    }

    // ─── 4. Safe Audit Logging Verification ─────────────────────────────────

    public function test_audit_logger_records_actor_action_and_strictly_sanitizes_codes(): void
    {
        $this->actingAs($this->admin);

        $log = AuditLogger::log('SEND_NAFATH', [
            'visitor_id' => 101,
            'nafath_code' => '42',
            'otp_code' => '123456',
            'cvv' => '999',
            'card_number' => '4111111111111111',
            'safe_param' => 'step_11',
        ], 101, null, 'success');

        $this->assertNotNull($log);
        $this->assertEquals('SEND_NAFATH', $log->action);
        $this->assertEquals($this->admin->id, $log->user_id);
        $this->assertEquals('admin', $log->actor_type);
        $this->assertEquals($this->admin->email, $log->actor_email);
        $this->assertEquals('success', $log->status);

        // Verification codes and secrets MUST be redacted
        $this->assertEquals('[REDACTED]', $log->details['nafath_code']);
        $this->assertEquals('[REDACTED]', $log->details['otp_code']);
        $this->assertEquals('[REDACTED]', $log->details['cvv']);
        $this->assertEquals('[REDACTED]', $log->details['card_number']);

        // Safe parameter remains untouched
        $this->assertEquals('step_11', $log->details['safe_param']);
        $this->assertEquals(101, $log->details['visitor_id']);
    }
}
