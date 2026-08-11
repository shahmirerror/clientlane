<?php

namespace Tests\Feature;

use App\Models\Form;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FormSubmissionTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_published_form_accepts_validated_responses(): void
    {
        $form = Form::query()->create([
            'name' => 'Contact request',
            'fields' => [[
                'type' => 'text',
                'data' => ['name' => 'full_name', 'label' => 'Full name', 'required' => true, 'maxLength' => 100],
            ]],
        ]);

        $this->get(route('forms.show', $form))
            ->assertOk()
            ->assertSee('Full name');

        $this->post(route('forms.submit', $form), [
            'submitter_email' => 'customer@example.test',
            'fields' => ['full_name' => 'Ada Lovelace'],
        ])->assertSessionHasNoErrors();

        $this->assertDatabaseHas('form_submissions', [
            'form_id' => $form->id,
            'submitter_email' => 'customer@example.test',
        ]);
        $this->assertSame('Ada Lovelace', $form->submissions()->firstOrFail()->data['full_name']);
    }

    public function test_required_dynamic_fields_are_validated(): void
    {
        $form = Form::query()->create([
            'name' => 'Required field',
            'fields' => [[
                'type' => 'text',
                'data' => ['name' => 'company', 'label' => 'Company', 'required' => true],
            ]],
        ]);

        $this->post(route('forms.submit', $form), ['fields' => []])
            ->assertSessionHasErrors('fields.company');
    }
}
