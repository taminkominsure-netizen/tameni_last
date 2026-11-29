<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Client;
use Illuminate\Foundation\Testing\RefreshDatabase;

/**
 * Comprehensive Route Testing Suite
 *
 * Tests all critical routes in the application to ensure:
 * - Routes are accessible
 * - Proper HTTP status codes
 * - Authentication/Authorization working correctly
 * - Redirects functioning properly
 */
class RouteTestingChecklist extends TestCase
{
    /**
     * Test homepage/landing page
     */
    public function test_homepage_loads_successfully()
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertViewIs('frontend.landing');
    }

    /**
     * Test old index.html redirect
     */
    public function test_old_index_html_redirects_to_landing()
    {
        $response = $this->get('/index.html');

        $response->assertRedirect(route('landing'));
    }

    /**
     * Test landing route by name
     */
    public function test_landing_route_accessible()
    {
        $response = $this->get(route('landing'));

        $response->assertStatus(200);
    }

    /**
     * Test question page
     */
    public function test_question_page_loads()
    {
        $response = $this->get(route('question'));

        $response->assertStatus(200);
        $response->assertViewIs('frontend.question');
    }

    /**
     * Test dashboard requires authentication
     */
    public function test_dashboard_requires_authentication()
    {
        $response = $this->get('/dashboard');

        $response->assertRedirect(route('login'));
    }

    /**
     * Test admin route requires authentication
     */
    public function test_admin_route_requires_authentication()
    {
        $response = $this->get('/admin');

        $response->assertRedirect(route('login'));
    }

    /**
     * Test authenticated user can access dashboard
     */
    public function test_authenticated_user_can_access_dashboard()
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertStatus(200);
    }

    /**
     * Test authenticated user can access admin
     */
    public function test_authenticated_user_can_access_admin()
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/admin');

        $response->assertStatus(200);
    }

    /**
     * Test profile routes require authentication
     */
    public function test_profile_routes_require_authentication()
    {
        $response = $this->get('/profile');
        $response->assertRedirect(route('login'));
    }

    /**
     * Test authenticated user can access profile
     */
    public function test_authenticated_user_can_access_profile()
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/profile');

        $response->assertStatus(200);
    }

    /**
     * Test services index requires authentication
     */
    public function test_services_index_requires_authentication()
    {
        $response = $this->get(route('services.index'));

        $response->assertRedirect(route('login'));
    }

    /**
     * Test authenticated user can view services
     */
    public function test_authenticated_user_can_view_services()
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('services.index'));

        $response->assertStatus(200);
    }

    /**
     * Test service create page requires authentication
     */
    public function test_service_create_requires_authentication()
    {
        $response = $this->get(route('services.create'));

        $response->assertRedirect(route('login'));
    }

    /**
     * Test features index requires authentication
     */
    public function test_features_index_requires_authentication()
    {
        $response = $this->get(route('features.index'));

        $response->assertRedirect(route('login'));
    }

    /**
     * Test clients index requires authentication
     */
    public function test_clients_index_requires_authentication()
    {
        $response = $this->get(route('clients.index'));

        $response->assertRedirect(route('login'));
    }

    /**
     * Test settings require authentication
     */
    public function test_settings_require_authentication()
    {
        $response = $this->get(route('settings.index'));

        $response->assertRedirect(route('login'));
    }

    /**
     * Test API dashboard live stats requires authentication
     */
    public function test_api_dashboard_live_stats_requires_authentication()
    {
        $response = $this->get(route('api.dashboard.live-stats'));

        $response->assertRedirect(route('login'));
    }

    /**
     * Test authenticated user can access live stats API
     */
    public function test_authenticated_user_can_access_live_stats_api()
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)
            ->get(route('api.dashboard.live-stats'));

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'total_clients',
            'active_clients',
            'pending_approvals',
            'recent_clients'
        ]);
    }

    /**
     * Test clear cache requires authentication
     */
    public function test_clear_cache_requires_authentication()
    {
        $response = $this->get('/clear');

        $response->assertRedirect(route('login'));
    }

    /**
     * Test authenticated user can clear cache
     */
    public function test_authenticated_user_can_clear_cache()
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/clear');

        $response->assertStatus(200);
        $response->assertJson(['message' => 'Caches cleared and storage linked successfully!']);
    }

    /**
     * Test notification delete requires authentication
     */
    public function test_notification_delete_requires_authentication()
    {
        $response = $this->post(route('notification_delete'));

        $response->assertRedirect(route('login'));
    }

    /**
     * Test 404 for non-existent route
     */
    public function test_non_existent_route_returns_404()
    {
        $response = $this->get('/this-route-does-not-exist-xyz123');

        $response->assertStatus(404);
    }

    /**
     * Test registration POST endpoint
     */
    public function test_registration_endpoint_accessible()
    {
        $response = $this->post(route('client.register'), [
            'national_number' => '1023456789',
            // Add other required fields
        ]);

        // Should either succeed or return validation errors, not 404
        $this->assertContains($response->status(), [200, 201, 302, 422]);
    }

    /**
     * Test store national number endpoint
     */
    public function test_store_national_number_endpoint_accessible()
    {
        $response = $this->post(route('client.store_national_number'), [
            'national_number' => '1023456789',
        ]);

        // Should either succeed or return validation errors
        $this->assertContains($response->status(), [200, 201, 302, 422]);
    }

    /**
     * Test NewProcessController endpoints are accessible
     */
    public function test_new_process_endpoints_exist()
    {
        $routes = [
            'visitsDelete',
            'frontend.newGoToPay',
        ];

        foreach ($routes as $routeName) {
            $response = $this->get(route($routeName));
            // Routes should exist (not 404)
            $this->assertNotEquals(404, $response->status(), "Route {$routeName} returned 404");
        }
    }
}
