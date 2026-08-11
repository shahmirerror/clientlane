<?php

namespace Tests\Feature\Api;

use App\Models\Contact;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class CrmApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_super_admin_can_create_and_paginate_contacts(): void
    {
        Sanctum::actingAs(User::factory()->admin()->create());

        $this->postJson('/api/contacts', [
            'first_name' => 'Ada',
            'last_name' => 'Lovelace',
            'email' => 'ada@example.test',
        ])->assertCreated()->assertJsonPath('email', 'ada@example.test');

        $this->getJson('/api/contacts')
            ->assertOk()
            ->assertJsonPath('data.0.email', 'ada@example.test')
            ->assertJsonStructure(['data', 'links', 'meta']);
    }

    public function test_api_permissions_are_enforced_for_limited_administrators(): void
    {
        $role = Role::findOrCreate('api-reader', 'web');
        $role->givePermissionTo(Permission::findOrCreate('view_any_contacts', 'web'));
        $admin = User::factory()->create(['is_admin' => true]);
        $admin->assignRole($role);
        Sanctum::actingAs($admin);

        $this->getJson('/api/contacts')->assertOk();
        $this->postJson('/api/contacts', [
            'first_name' => 'Blocked',
            'last_name' => 'Writer',
            'email' => 'blocked@example.test',
        ])->assertForbidden();
    }

    public function test_api_deletion_is_soft_and_recoverable(): void
    {
        Sanctum::actingAs(User::factory()->admin()->create());
        $contact = Contact::query()->create([
            'first_name' => 'Soft',
            'last_name' => 'Delete',
            'email' => 'soft-delete@example.test',
        ]);

        $this->deleteJson("/api/contacts/{$contact->id}")->assertNoContent();

        $this->assertSoftDeleted($contact);
    }
}
