<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthRouteTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_users_are_redirected_from_login_to_dashboard(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('login'))
            ->assertRedirect(route('dashboard'));
    }

    public function test_authenticated_users_are_redirected_from_register_to_dashboard(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('register'))
            ->assertRedirect(route('dashboard'));
    }

    public function test_authenticated_users_are_redirected_from_landing_page_to_dashboard(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('welcome'))
            ->assertRedirect(route('dashboard'));
    }

    public function test_authenticated_users_can_access_dashboard(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertRedirect(route('employee-dashboard'));
    }

    public function test_employee_dashboard_is_restricted_to_employees(): void
    {
        $user = User::factory()->employer()->create();

        $this->actingAs($user)
            ->get(route('employee-dashboard'))
            ->assertForbidden();
    }

    public function test_employer_dashboard_is_restricted_to_employers(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('employer-dashboard'))
            ->assertForbidden();
    }
}
