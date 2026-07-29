<?php

namespace Tests\Unit;

use App\Models\Call;
use App\Models\Contact;
use App\Models\Deal;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Tests\TestCase;

class CrmModelTest extends TestCase
{
    public function test_contact_fields_and_computed_name_match_the_database_schema(): void
    {
        $contact = new Contact([
            'first_name' => 'Grace',
            'last_name' => 'Hopper',
            'email' => 'grace@example.test',
            'phone' => '123',
            'address' => 'Arlington',
            'company_id' => 10,
        ]);

        $this->assertSame('Grace Hopper', $contact->name);
        $this->assertSame('Arlington', $contact->address);
        $this->assertSame(10, $contact->company_id);
    }

    public function test_call_and_contact_relationships_are_defined(): void
    {
        $this->assertInstanceOf(BelongsTo::class, (new Call)->contact());
        $this->assertInstanceOf(HasMany::class, (new Contact)->calls());
    }

    public function test_deal_fields_match_the_database_schema(): void
    {
        $deal = new Deal([
            'contact_id' => 1,
            'company_id' => 2,
            'title' => 'Enterprise renewal',
            'amount' => 12500.50,
            'stage' => 'negotiation',
        ]);

        $this->assertSame(1, $deal->contact_id);
        $this->assertSame(2, $deal->company_id);
        $this->assertSame(12500.50, $deal->amount);
        $this->assertSame('negotiation', $deal->stage);
    }
}
