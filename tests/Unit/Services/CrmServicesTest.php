<?php

namespace Tests\Unit\Services;

use App\Jobs\SendCrmEmail;
use App\Mail\CrmEmailMessage;
use App\Models\Activity;
use App\Models\Contact;
use App\Models\Deal;
use App\Models\Email;
use App\Models\Lead;
use App\Services\BackupService;
use App\Services\EmailDeliveryService;
use App\Services\LeadConversionService;
use App\Services\ReportGenerationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CrmServicesTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_lead_can_be_converted_atomically_into_crm_records(): void
    {
        $lead = Lead::query()->create([
            'name' => 'Ada Lovelace',
            'email' => 'ada@example.test',
            'phone' => '12345',
            'status' => 'qualified',
        ]);

        $contact = app(LeadConversionService::class)->convert(
            $lead,
            companyName: 'Analytical Engines Ltd',
            deal: ['title' => 'Annual contract', 'amount' => 25000],
        );

        $lead->refresh();

        $this->assertSame('Ada', $contact->first_name);
        $this->assertSame('Lovelace', $contact->last_name);
        $this->assertSame($contact->id, $lead->contact_id);
        $this->assertNotNull($lead->converted_at);
        $this->assertDatabaseHas('deals', [
            'contact_id' => $contact->id,
            'title' => 'Annual contract',
            'stage' => 'prospecting',
        ]);
    }

    public function test_an_email_delivery_updates_delivery_state(): void
    {
        Mail::fake();
        $contact = Contact::query()->create([
            'first_name' => 'Grace',
            'last_name' => 'Hopper',
            'email' => 'grace@example.test',
        ]);
        $email = Email::query()->create([
            'contact_id' => $contact->id,
            'subject' => 'Welcome',
            'body' => '<p>Hello Grace</p>',
            'status' => 'draft',
        ]);

        app(EmailDeliveryService::class)->send($email);

        Mail::assertSent(CrmEmailMessage::class, fn (CrmEmailMessage $message): bool => $message->email->is($email));
        $this->assertSame('sent', $email->refresh()->status);
        $this->assertNotNull($email->sent_at);
    }

    public function test_email_delivery_can_be_queued_without_blocking_the_request(): void
    {
        Queue::fake();
        $contact = Contact::query()->create([
            'first_name' => 'Mary',
            'last_name' => 'Jackson',
            'email' => 'mary@example.test',
        ]);
        $email = Email::query()->create([
            'contact_id' => $contact->id,
            'subject' => 'Queued message',
            'body' => 'Hello',
            'status' => 'draft',
        ]);

        app(EmailDeliveryService::class)->queue($email);

        Queue::assertPushed(SendCrmEmail::class, fn (SendCrmEmail $job): bool => $job->email->is($email));
        $this->assertSame('queued', $email->refresh()->status);
    }

    public function test_a_private_backup_can_capture_and_restore_crm_data(): void
    {
        Storage::fake('local');
        $contact = Contact::query()->create([
            'first_name' => 'Katherine',
            'last_name' => 'Johnson',
            'email' => 'katherine@example.test',
        ]);

        $backup = app(BackupService::class)->create('Before import');

        Storage::disk('local')->assertExists($backup->file_path);
        $this->assertSame('completed', $backup->status);
        $this->assertNotNull($backup->checksum);

        $contact->forceDelete();
        app(BackupService::class)->restore($backup);

        $this->assertDatabaseHas('contacts', ['email' => 'katherine@example.test']);
    }

    public function test_period_reports_are_calculated_from_crm_records(): void
    {
        $contact = Contact::query()->create([
            'first_name' => 'Dorothy',
            'last_name' => 'Vaughan',
            'email' => 'dorothy@example.test',
        ]);
        Deal::query()->create([
            'contact_id' => $contact->id,
            'title' => 'Won opportunity',
            'amount' => 1500,
            'stage' => 'closed_won',
        ]);
        Activity::query()->create([
            'contact_id' => $contact->id,
            'type' => 'call',
            'description' => 'Follow-up',
        ]);

        $reports = app(ReportGenerationService::class)->generate(now()->subDay(), now()->addDay());

        $this->assertSame('1500.00', $reports->sales->total_sales);
        $this->assertStringContainsString('1 contact', $reports->contacts->description);
        $this->assertStringContainsString('1 activity', $reports->activities->description);
    }
}
