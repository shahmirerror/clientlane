<?php

namespace Tests\Unit;

use App\Models\User;
use Filament\Facades\Filament;
use Tests\TestCase;

class UserModelTest extends TestCase
{
    public function test_name_combines_first_and_last_name(): void
    {
        $user = new User([
            'first_name' => 'Ada',
            'last_name' => 'Lovelace',
            'email' => 'ada@example.test',
        ]);

        $this->assertSame('Ada Lovelace', $user->getName());
        $this->assertSame('Ada Lovelace', $user->name);
    }

    public function test_name_falls_back_to_email_when_names_are_blank(): void
    {
        $user = new User([
            'first_name' => '',
            'last_name' => '',
            'email' => 'fallback@example.test',
        ]);

        $this->assertSame('fallback@example.test', $user->getName());
    }

    public function test_sensitive_authentication_fields_are_hidden(): void
    {
        $user = new User([
            'email' => 'hidden@example.test',
            'password' => 'secret',
            'remember_token' => 'token',
        ]);

        $serialized = $user->toArray();

        $this->assertArrayNotHasKey('password', $serialized);
        $this->assertArrayNotHasKey('remember_token', $serialized);
    }

    public function test_only_admin_users_can_access_the_filament_panel(): void
    {
        $panel = Filament::getPanel('admin');

        $this->assertTrue((new User)->forceFill(['is_admin' => true])->canAccessPanel($panel));
        $this->assertFalse((new User)->forceFill(['is_admin' => false])->canAccessPanel($panel));
    }
}
