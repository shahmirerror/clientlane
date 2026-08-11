<?php

namespace Tests\Unit\Models;

use App\Models\Form;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FormTest extends TestCase
{
    use RefreshDatabase;

    public function test_field_keys_are_stable_normalized_and_unique(): void
    {
        $form = Form::query()->create([
            'name' => 'Lead capture',
            'fields' => [
                ['type' => 'text', 'data' => ['label' => 'Company Name']],
                ['type' => 'text', 'data' => ['label' => 'Company Name']],
                ['type' => 'text', 'data' => ['label' => 'Reference', 'name' => 'external-id']],
            ],
        ]);

        $this->assertSame(
            ['company_name', 'company_name_2', 'external_id'],
            collect($form->fields)->pluck('data.name')->all(),
        );
    }
}
