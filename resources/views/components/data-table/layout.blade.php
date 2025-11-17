@props([
    'tableId',
    'searchId' => null,
    'lengthId' => null,
    'infoId' => null,
    'paginationId' => null,
    'title' => null,
])

<div
    {{ $attributes->merge(['class' => 'bg-white dark:bg-gray-800 p-6 rounded border border-secondary-200 dark:border-secondary-700']) }}>
    {{-- Header slot: judul dan tombol aksi tambahan --}}
    <div class="mb-6">
        <div class="flex items-center justify-between gap-4 mb-4">
            @if ($title)
                <h2 class="text-xl font-semibold text-gray-900 dark:text-gray-100">{{ $title }}</h2>
            @endif
            {{ $header ?? '' }}
        </div>

        {{-- Kontrol pencarian dan jumlah baris per halaman --}}
        <div class="flex items-center justify-between gap-4 mb-4">
            <div class="flex items-center gap-2">
                <label class="text-sm text-gray-700 dark:text-gray-300 whitespace-nowrap">Tampilkan</label>
                <select @if ($lengthId) id="{{ $lengthId }}" @endif
                    class="px-3 py-2 text-sm rounded border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 focus:ring-2 focus:ring-primary-500 focus:border-transparent min-w-[60px]">
                    <option value="10">10</option>
                    <option value="25">25</option>
                    <option value="50">50</option>
                    <option value="100">100</option>
                </select>
                <label class="text-sm text-gray-700 dark:text-gray-300 whitespace-nowrap hidden sm:block">data per
                    halaman</label>
            </div>

            <div class="flex items-center gap-2 w-full sm:w-auto">
                <label class="text-sm text-gray-700 dark:text-gray-300 whitespace-nowrap">Cari:</label>
                <input @if ($searchId) id="{{ $searchId }}" @endif type="text"
                    placeholder="Ketik untuk mencari..."
                    class="px-4 py-2 text-sm rounded border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 focus:ring-2 focus:ring-primary-500 focus:border-transparent w-full sm:w-64">
            </div>
        </div>
    </div>

    {{-- Tabel utama --}}
    <div class="overflow-x-auto" id="table-wrapper">
        <table id="{{ $tableId }}"
            class="w-full text-sm text-left text-gray-700 dark:text-gray-300 border-collapse">
            <thead class="text-xs uppercase bg-gray-200/60 dark:bg-gray-700 dark:text-gray-300">
                {{ $tableHead ?? '' }}
            </thead>
            <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                {{ $tableBody ?? '' }}
            </tbody>
        </table>
    </div>

    {{-- Footer info dan pagination --}}
    <div class="flex flex-row items-center justify-between mt-6 gap-4">
        <div @if ($infoId) id="{{ $infoId }}" @endif
            class="text-sm text-gray-700 dark:text-gray-300"></div>
        <div @if ($paginationId) id="{{ $paginationId }}" @endif class="flex items-center space-x-2">
        </div>
    </div>
</div>
