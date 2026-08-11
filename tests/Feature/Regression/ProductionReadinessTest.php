<?php

namespace Tests\Feature\Regression;

use App\Filament\Pages\Profile;
use App\Filament\Resources\CalendarResource\Pages\CreateCalendar;
use App\Filament\Resources\CompanyResource;
use App\Filament\Resources\FormResource\Pages\CreateForm;
use App\Filament\Resources\InboxResource\Pages\CreateInbox;
use App\Filament\Resources\MilestoneResource\Pages\CreateMilestone;
use App\Filament\Resources\SupportResource\Pages\CreateSupport;
use App\Filament\Resources\UsersResource;
use App\Models\Company;
use App\Models\Contact;
use App\Models\Form;
use App\Models\User;
use App\Models\UserCredential;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class ProductionReadinessTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Filament::setCurrentPanel(Filament::getPanel('admin'));
    }

    public function test_the_admin_bootstrap_command_creates_a_super_admin(): void
    {
        $this->artisan('app:create-admin', [
            '--email' => 'owner@example.test',
            '--first-name' => 'CRM',
            '--last-name' => 'Owner',
            '--password' => 'a-strong-bootstrap-password-2026',
        ])->assertSuccessful();

        $user = User::query()->where('email', 'owner@example.test')->firstOrFail();

        $this->assertTrue($user->is_admin);
        $this->assertNotNull($user->email_verified_at);
        $this->assertTrue(Hash::check('a-strong-bootstrap-password-2026', $user->password));
        $this->assertTrue($user->hasRole('super-admin'));
    }

    public function test_calendar_creation_assigns_the_authenticated_owner(): void
    {
        $admin = $this->signInAsAdmin();

        Livewire::test(CreateCalendar::class)
            ->fillForm([
                'title' => 'Customer review',
                'start' => '2026-08-12 10:00:00',
                'all_day' => false,
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('calendars', [
            'title' => 'Customer review',
            'user_id' => $admin->id,
        ]);
    }

    public function test_dynamic_forms_persist_structured_fields(): void
    {
        $this->signInAsAdmin();

        Livewire::test(CreateForm::class)
            ->fillForm([
                'name' => 'Lead capture',
                'fields' => [[
                    'type' => 'text',
                    'data' => [
                        'label' => 'Full name',
                        'maxLength' => 120,
                    ],
                ]],
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $form = Form::query()->where('name', 'Lead capture')->firstOrFail();

        $this->assertSame('Full name', $form->fields[0]['data']['label']);
    }

    public function test_support_inbox_and_milestone_resources_can_create_records(): void
    {
        $this->signInAsAdmin();

        Livewire::test(CreateSupport::class)
            ->fillForm([
                'subject' => 'Login issue',
                'message' => 'Unable to sign in.',
                'status' => 'open',
                'priority' => 'high',
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        Livewire::test(CreateInbox::class)
            ->fillForm([
                'subject' => 'New enquiry',
                'message' => 'Please call me.',
                'sender' => 'customer@example.test',
                'received_at' => '2026-08-12 11:00:00',
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        Livewire::test(CreateMilestone::class)
            ->fillForm([
                'title' => 'Contract signed',
                'due_date' => '2026-08-31',
                'completed' => false,
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('supports', ['subject' => 'Login issue']);
        $this->assertDatabaseHas('inboxes', ['subject' => 'New enquiry']);
        $this->assertDatabaseHas('milestones', ['title' => 'Contract signed']);
    }

    public function test_profile_credentials_are_encrypted_and_can_be_rendered_again(): void
    {
        $admin = $this->signInAsAdmin();

        Livewire::test(Profile::class)
            ->fillForm([
                'first_name' => 'Updated',
                'last_name' => 'Admin',
                'email' => 'updated@example.test',
                'credentials' => [[
                    'name' => 'CRM API',
                    'auth_type' => 'basic_auth',
                    'username' => 'api-user',
                    'password' => 'top-secret',
                ]],
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $credential = UserCredential::query()->whereBelongsTo($admin)->firstOrFail();
        $rawConfig = DB::table('user_credentials')->where('id', $credential->id)->value('config');

        $this->assertStringNotContainsString('top-secret', $rawConfig);
        $this->assertSame('top-secret', $credential->config['password']);

        Livewire::test(Profile::class)->assertOk();
    }

    public function test_removing_a_profile_credential_deletes_it(): void
    {
        $admin = $this->signInAsAdmin();
        $credential = $admin->credentials()->create([
            'name' => 'Disposable',
            'auth_type' => 'bearer_token',
            'config' => ['token' => 'secret-token'],
        ]);

        Livewire::test(Profile::class)
            ->fillForm([
                'first_name' => $admin->first_name,
                'last_name' => $admin->last_name,
                'email' => $admin->email,
                'credentials' => [],
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertDatabaseMissing('user_credentials', ['id' => $credential->id]);
    }

    public function test_deleting_a_company_is_recoverable_and_does_not_cascade_to_contacts(): void
    {
        $this->signInAsAdmin();
        $company = Company::query()->create(['name' => 'Recoverable Ltd']);
        $contact = Contact::query()->create([
            'first_name' => 'Safe',
            'last_name' => 'Contact',
            'email' => 'safe@example.test',
            'company_id' => $company->id,
        ]);

        $company->delete();

        $this->assertSoftDeleted($company);
        $this->assertDatabaseHas('contacts', [
            'id' => $contact->id,
            'deleted_at' => null,
        ]);
        $this->assertDatabaseHas('audit_logs', [
            'auditable_type' => $company->getMorphClass(),
            'auditable_id' => $company->id,
            'event' => 'deleted',
        ]);
        $this->assertTrue(CompanyResource::getEloquentQuery()->whereKey($company)->exists());
    }

    public function test_resource_permissions_restrict_non_super_administrators(): void
    {
        $permission = Permission::findOrCreate('view_any_contacts', 'web');
        $role = Role::findOrCreate('sales-agent', 'web');
        $role->givePermissionTo($permission);
        $admin = User::factory()->create(['is_admin' => true]);
        $admin->assignRole($role);

        $this->actingAs($admin)
            ->get(route('filament.admin.resources.contacts.index'))
            ->assertOk();

        $this->get(route('filament.admin.resources.users.index'))
            ->assertForbidden();
    }

    public function test_an_administrator_cannot_delete_themselves(): void
    {
        $admin = $this->signInAsAdmin();

        $this->assertFalse(UsersResource::canDelete($admin));
        $this->assertFalse(UsersResource::canDeleteAny());
    }

    private function signInAsAdmin(): User
    {
        $admin = User::factory()->admin()->create();
        $this->actingAs($admin);

        return $admin;
    }
}
