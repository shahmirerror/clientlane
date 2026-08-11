<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $form->name }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 text-gray-900">
<main class="mx-auto max-w-2xl p-6">
    <form method="post" action="{{ route('forms.submit', $form) }}" enctype="multipart/form-data" class="space-y-5 rounded-xl bg-white p-8 shadow">
        @csrf
        <h1 class="text-2xl font-semibold">{{ $form->name }}</h1>

        @if (session('status'))
            <p class="form-success">{{ session('status') }}</p>
        @endif

        <label class="block">
            <span>Email (optional)</span>
            <input type="email" name="submitter_email" value="{{ old('submitter_email') }}" class="mt-1 block w-full rounded border-gray-300">
            @error('submitter_email') <span class="form-error">{{ $message }}</span> @enderror
        </label>

        @foreach ($form->fields as $field)
            @php
                $data = $field['data'] ?? [];
                $key = $data['name'] ?? \Illuminate\Support\Str::snake($data['label'] ?? 'field');
                $type = $field['type'];
                $inputName = "fields[{$key}]";
            @endphp
            <label class="block">
                <span>{{ $data['label'] ?? \Illuminate\Support\Str::headline($key) }} @if ($data['required'] ?? false)<strong>*</strong>@endif</span>

                @if ($type === 'textarea' || in_array($type, ['richtext', 'markdown'], true))
                    <textarea name="{{ $inputName }}" rows="{{ $data['rows'] ?? 4 }}" placeholder="{{ $data['placeholder'] ?? '' }}" class="mt-1 block w-full rounded border-gray-300" @required($data['required'] ?? false)>{{ old("fields.{$key}") }}</textarea>
                @elseif ($type === 'select')
                    <select name="{{ $inputName }}{{ ($data['multiple'] ?? false) ? '[]' : '' }}" class="mt-1 block w-full rounded border-gray-300" @if($data['multiple'] ?? false) multiple @endif @required($data['required'] ?? false)>
                        <option value="">Select…</option>
                        @foreach (($data['options'] ?? []) as $value => $label)
                            <option value="{{ $value }}" @selected(in_array($value, (array) old("fields.{$key}", []), true))>{{ $label }}</option>
                        @endforeach
                    </select>
                @elseif ($type === 'radio')
                    @foreach (($data['options'] ?? []) as $value => $label)
                        <span class="mr-4 inline-flex gap-2"><input type="radio" name="{{ $inputName }}" value="{{ $value }}" @checked(old("fields.{$key}") === $value) @required($data['required'] ?? false)> {{ $label }}</span>
                    @endforeach
                @elseif ($type === 'checkbox')
                    <input type="hidden" name="{{ $inputName }}" value="0">
                    <input type="checkbox" name="{{ $inputName }}" value="1" @checked(old("fields.{$key}")) @required($data['required'] ?? false)>
                @else
                    <input
                        type="{{ match ($type) { 'number' => 'number', 'datetime' => 'datetime-local', 'file' => 'file', default => 'text' } }}"
                        name="{{ $inputName }}"
                        value="{{ $type === 'file' ? '' : old("fields.{$key}") }}"
                        placeholder="{{ $data['placeholder'] ?? '' }}"
                        @if($type === 'number' && isset($data['minValue'])) min="{{ $data['minValue'] }}" @endif
                        @if($type === 'number' && isset($data['maxValue'])) max="{{ $data['maxValue'] }}" @endif
                        @if($type === 'file' && filled($data['acceptedFileTypes'] ?? [])) accept="{{ implode(',', $data['acceptedFileTypes']) }}" @endif
                        @required($data['required'] ?? false)
                        class="mt-1 block w-full rounded border-gray-300"
                    >
                @endif

                @error("fields.{$key}") <span class="form-error">{{ $message }}</span> @enderror
            </label>
        @endforeach

        <button type="submit" class="rounded bg-amber-600 px-4 py-2 font-semibold text-white">Submit</button>
    </form>
</main>
</body>
</html>
