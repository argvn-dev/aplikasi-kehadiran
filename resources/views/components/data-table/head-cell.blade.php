@props(['align' => 'center'])

@php
    $alignmentMap = [
        'left' => 'text-left',
        'right' => 'text-right',
        'center' => 'text-center',
    ];

    $alignment = $alignmentMap[$align] ?? 'text-center';
@endphp

<th {{ $attributes->merge(['class' => "px-4 py-3 {$alignment} font-semibold border-b border-gray-200 dark:border-gray-600 dark:text-gray-300"]) }}>
    {{ $slot }}
</th>
