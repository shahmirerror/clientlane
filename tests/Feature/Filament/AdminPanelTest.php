<?php

namespace Tests\Feature\Filament;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_the_admin_login(): void
    {
        $this->get('/admin')
            ->assertRedirect('/admin/login');
    }

    public function test_the_admin_login_page_is_available(): void
    {
        $this->get('/admin/login')
            ->assertOk()
            ->assertSee('Sign in');
    }

    public function test_an_authenticated_user_can_open_the_dashboard(): void
    {
        $this->actingAs(User::factory()->admin()->create())
            ->get('/admin')
            ->assertOk();
    }

    public function test_a_non_admin_user_cannot_open_the_dashboard(): void
    {
        $this->actingAs(User::factory()->create())
            ->get('/admin')
            ->assertForbidden();
    }

    public function test_an_authenticated_user_can_open_task_workflow_management(): void
    {
        $this->actingAs(User::factory()->admin()->create())
            ->get('/admin/workflows')
            ->assertOk()
            ->assertSee('Task Workflows');
    }

    public function test_an_authenticated_user_can_open_the_task_create_page(): void
    {
        $this->actingAs(User::factory()->admin()->create())
            ->get('/admin/tasks/create')
            ->assertOk()
            ->assertSee('Status');
    }
}
