<?php

namespace App\Http\Controllers;

use App\Models\Form;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class FormSubmissionController extends Controller
{
    public function create(Form $form): View
    {
        return view('forms.show', compact('form'));
    }

    public function store(Request $request, Form $form): RedirectResponse
    {
        $rules = ['submitter_email' => ['nullable', 'email', 'max:255']];
        $fieldKeys = [];

        foreach ($form->fields as $field) {
            $type = $field['type'];
            $configuration = $field['data'] ?? [];
            $key = $this->fieldKey($configuration);
            $fieldKeys[] = $key;
            $fieldRules = [($configuration['required'] ?? false) ? 'required' : 'nullable'];

            if ($type === 'select' && ($configuration['multiple'] ?? false)) {
                $rules["fields.{$key}"] = [...$fieldRules, 'array'];
                $rules["fields.{$key}.*"] = [Rule::in(array_keys($configuration['options'] ?? []))];

                continue;
            }

            $fieldRules = match ($type) {
                'number' => [...$fieldRules, 'numeric', ...$this->numberLimits($configuration)],
                'select', 'radio' => [...$fieldRules, Rule::in(array_keys($configuration['options'] ?? []))],
                'checkbox' => ($configuration['required'] ?? false) ? ['accepted'] : ['nullable', 'boolean'],
                'datetime' => [...$fieldRules, 'date'],
                'file' => [...$fieldRules, 'file', 'max:'.($configuration['maxSize'] ?? 10240), ...$this->fileTypes($configuration)],
                default => [...$fieldRules, 'string', 'max:'.($configuration['maxLength'] ?? 10000)],
            };

            $rules["fields.{$key}"] = $fieldRules;
        }

        $validated = $request->validate($rules);
        $data = Arr::only($validated['fields'] ?? [], $fieldKeys);

        foreach ($data as $key => $value) {
            if ($request->hasFile("fields.{$key}")) {
                $data[$key] = $request->file("fields.{$key}")->store("form-submissions/{$form->id}", 'local');
            }
        }

        $form->submissions()->create([
            'data' => $data,
            'submitter_email' => $validated['submitter_email'] ?? null,
            'ip_address' => $request->ip(),
        ]);

        return back()->with('status', 'Thank you. Your response has been recorded.');
    }

    private function fieldKey(array $configuration): string
    {
        return $configuration['name'] ?? Str::snake($configuration['label'] ?? 'field');
    }

    private function numberLimits(array $configuration): array
    {
        return array_values(array_filter([
            isset($configuration['minValue']) ? 'min:'.$configuration['minValue'] : null,
            isset($configuration['maxValue']) ? 'max:'.$configuration['maxValue'] : null,
        ]));
    }

    private function fileTypes(array $configuration): array
    {
        $types = array_filter($configuration['acceptedFileTypes'] ?? []);

        return $types === [] ? [] : ['mimetypes:'.implode(',', $types)];
    }
}
