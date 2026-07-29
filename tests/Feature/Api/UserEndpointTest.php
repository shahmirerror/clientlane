<?php

namespace Tests\Feature\Api;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class UserEndpointTest extends TestCase
{
    use RefreshDatabase;

    public function test_an_unauthenticated_request_is_rejected(): void
    {
        $this->getJson('/api/user')
            ->assertUnauthorized();
    }

    public function test_an_authenticated_user_can_fetch_their_profile(): void
    {
        $user = User::factory()->create([
            'first_name' => 'Test',
            'last_name' => 'Operator',
            'email' => 'operator@example.test',
        ]);

        Sanctum::actingAs($user);

        $this->getJson('/api/user')
            ->assertOk()
            ->assertJsonPath('id', $user->id)
            ->assertJsonPath('email', 'operator@example.test')
            ->assertJsonMissingPath('password')
            ->assertJsonMissingPath('remember_token');
    }
}
