<?php

namespace Tests\Feature\Filament;

use App\Filament\Resources\CallResource\Pages\CreateCall;
use App\Filament\Resources\ContactResource\Pages\CreateContact;
use App\Filament\Resources\DealResource\Pages\CreateDeal;
use App\Filament\Resources\UsersResource\Pages\CreateUser;
use App\Models\Company;
use App\Models\Contact;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class CrmResourceCrudTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->admin()->create());
        Filament::setCurrentPanel(Filament::getPanel('admin'));
    }

    public function test_an_admin_can_create_a_contact(): void
    {
        $company = Company::create(['name' => 'Acme']);

        Livewire::test(CreateContact::class)
            ->fillForm([
                'first_name' => 'Ada',
                'last_name' => 'Lovelace',
                'email' => 'ada@example.test',
                'phone' => '123456',
                'address' => 'London',
                'company_id' => $company->id,
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('contacts', [
            'first_name' => 'Ada',
            'last_name' => 'Lovelace',
            'email' => 'ada@example.test',
            'company_id' => $company->id,
        ]);
    }

    public function test_an_admin_can_create_a_deal_with_schema_backed_values(): void
    {
        $contact = Contact::create([
            'first_name' => 'Grace',
            'last_name' => 'Hopper',
            'email' => 'grace@example.test',
        ]);

        Livewire::test(CreateDeal::class)
            ->fillForm([
                'contact_id' => $contact->id,
                'title' => 'Enterprise renewal',
                'amount' => 12500.50,
                'stage' => 'negotiation',
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('deals', [
            'contact_id' => $contact->id,
            'title' => 'Enterprise renewal',
            'amount' => 12500.50,
            'stage' => 'negotiation',
        ]);
    }

    public function test_an_admin_can_create_a_call_for_a_contact(): void
    {
        $contact = Contact::create([
            'first_name' => 'Katherine',
            'last_name' => 'Johnson',
            'email' => 'katherine@example.test',
        ]);

        Livewire::test(CreateCall::class)
            ->fillForm([
                'contact_id' => $contact->id,
                'duration' => 25,
                'status' => 'completed',
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('calls', [
            'contact_id' => $contact->id,
            'duration' => 25,
            'status' => 'completed',
        ]);
    }

    public function test_an_admin_can_create_another_admin_user(): void
    {
        Livewire::test(CreateUser::class)
            ->fillForm([
                'first_name' => 'Dorothy',
                'last_name' => 'Vaughan',
                'email' => 'dorothy@example.test',
                'password' => 'a-secure-password-2026',
                'is_admin' => true,
                'roles' => [Role::findByName('super-admin')->id],
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $user = User::where('email', 'dorothy@example.test')->firstOrFail();

        $this->assertTrue($user->is_admin);
        $this->assertTrue(Hash::check('a-secure-password-2026', $user->password));
        $this->assertTrue($user->hasRole('super-admin'));
    }
}
