<?php

namespace Tests\Feature\Filament;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class ResourcePagesTest extends TestCase
{
    use RefreshDatabase;

    #[DataProvider('resourceIndexRoutes')]
    public function test_an_admin_can_open_every_resource_index(string $routeName): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get(route($routeName))
            ->assertOk();
    }

    #[DataProvider('resourceCreateRoutes')]
    public function test_an_admin_can_open_every_resource_create_page(string $routeName): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get(route($routeName))
            ->assertOk();
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function resourceIndexRoutes(): iterable
    {
        $resources = [
            'activities',
            'activity-reports',
            'api-documentations',
            'audit-logs',
            'backups',
            'calendars',
            'campaigns',
            'calls',
            'channels',
            'companies',
            'contact-reports',
            'contact-lists',
            'contacts',
            'custom-fields',
            'dashboards',
            'deals',
            'departments',
            'emails',
            'employees',
            'financial-reports',
            'forms',
            'form-fields',
            'form-submissions',
            'inboxes',
            'leads',
            'meetings',
            'milestones',
            'notes',
            'organizations',
            'permissions',
            'projects',
            'products',
            'reports',
            'roles',
            'sales-reports',
            'supports',
            'tags',
            'tasks',
            'templates',
            'users',
            'visits',
            'webhooks',
            'automations',
            'workflows',
        ];

        foreach ($resources as $resource) {
            yield $resource => ["filament.admin.resources.{$resource}.index"];
        }
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function resourceCreateRoutes(): iterable
    {
        $resources = [
            'activities',
            'activity-reports',
            'api-documentations',
            'backups',
            'calendars',
            'calls',
            'channels',
            'companies',
            'contact-reports',
            'contacts',
            'deals',
            'departments',
            'emails',
            'employees',
            'financial-reports',
            'forms',
            'inboxes',
            'leads',
            'meetings',
            'milestones',
            'notes',
            'organizations',
            'permissions',
            'projects',
            'reports',
            'roles',
            'sales-reports',
            'supports',
            'tasks',
            'users',
            'visits',
            'workflows',
        ];

        foreach ($resources as $resource) {
            yield $resource => ["filament.admin.resources.{$resource}.create"];
        }
    }
}
