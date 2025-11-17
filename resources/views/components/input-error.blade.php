@props(['messages' => []])

@php
    if ($messages instanceof \Illuminate\Support\MessageBag) {
        $messages = $messages->all();
    } elseif ($messages instanceof \Illuminate\Support\Collection) {
        $messages = $messages->toArray();
    } elseif (! is_array($messages)) {
        $messages = [$messages];
    }

    $messages = array_values(array_filter($messages, fn ($message) => filled($message)));
@endphp

@if (! empty($messages))
    <ul {{ $attributes->merge(['class' => 'text-sm text-red-600 dark:text-red-400 space-y-1']) }}>
        @foreach ($messages as $message)
            <li>{{ $message }}</li>
        @endforeach
    </ul>
@endif
