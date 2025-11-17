@props(['show', 'title' => null, 'size' => 'lg'])

@php
    $sizes = [
        'sm' => 'sm:max-w-sm',
        'md' => 'sm:max-w-md',
        'lg' => 'sm:max-w-lg',
        'xl' => 'sm:max-w-xl',
        '2xl' => 'sm:max-w-2xl',
        '3xl' => 'sm:max-w-3xl',
    ];

    $widthClass = $sizes[$size] ?? $sizes['lg'];
    $containerId = $attributes->get('id') ?? uniqid('modal-');
    $titleId = $title ? $containerId . '-title' : null;
@endphp

<div {{ $attributes->merge(['id' => $containerId, 'class' => 'fixed inset-0 z-50 flex items-center justify-center px-4 py-6 sm:px-0']) }}
    x-cloak x-show="{{ $show }}" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0"
    x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0" x-on:keydown.escape.window="{{ $show }} = false"
    x-effect="document.body.classList.toggle('overflow-y-hidden', {{ $show }})" role="dialog" aria-modal="true"
    @if ($titleId) aria-labelledby="{{ $titleId }}" @endif style="display: none;">
    <div class="fixed inset-0 bg-black/50" @click="{{ $show }} = false"></div>

    <div class="relative w-full max-w-full {{ $widthClass }} bg-white dark:bg-gray-800 rounded-2xl shadow-xl flex flex-col max-h-[calc(100vh-3rem)]"
        x-transition:enter="ease-out duration-300"
        x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
        x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="ease-in duration-200"
        x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
        x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" @click.stop>
        @if (isset($header))
            <div class="flex-shrink-0 px-6 pt-6 pb-4">
                {{ $header }}
            </div>
        @elseif ($title)
            <div class="flex-shrink-0 flex items-center justify-between px-6 pt-6 pb-4">
                <h3 id="{{ $titleId }}" class="text-lg font-semibold text-gray-900 dark:text-gray-100">
                    {{ $title }}
                </h3>
                <button type="button"
                    class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 focus:outline-none"
                    @click="{{ $show }} = false" aria-label="Tutup modal">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        @endif

        <div class="flex-1 overflow-y-auto px-6 pt-2 {{ isset($footer) ? 'pb-4' : 'pb-6' }} min-h-0">
            {{ $slot }}
        </div>

        @isset($footer)
            <div class="flex-shrink-0 border-t border-gray-100 dark:border-gray-700 px-6 py-4 bg-white dark:bg-gray-800">
                {{ $footer }}
            </div>
        @endisset
    </div>
</div>
