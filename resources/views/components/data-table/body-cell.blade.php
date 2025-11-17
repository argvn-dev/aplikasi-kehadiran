@props(['align' => 'center'])

@php
    $alignmentMap = [
        'left' => 'text-left',
        'right' => 'text-right',
        'center' => 'text-center',
    ];

    $alignment = $alignmentMap[$align] ?? 'text-center';
@endphp

<td {{ $attributes->merge(['class' => "px-4 py-3 {$alignment} text-sm text-gray-700 dark:text-gray-300 whitespace-normal break-words"]) }}>
    {{ $slot }}
</td>
