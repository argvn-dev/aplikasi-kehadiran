const wrapLanguageMessage = (message) =>
    `<div class="dt-language-message flex w-full items-center justify-center text-center py-8 text-gray-600 dark:text-gray-300">${message}</div>`;

const defaultLanguage = {
    emptyTable: wrapLanguageMessage('Tidak ada data'),
    zeroRecords: wrapLanguageMessage('Tidak ada data yang cocok'),
    processing: wrapLanguageMessage('Memuat data…'),
    loadingRecords: wrapLanguageMessage('Memuat data…'),
};

const defaultOptions = {
    processing: false,
    serverSide: true,
    dom: 'rt',
    pageLength: 10,
    responsive: true,
    language: defaultLanguage,
};

const namespace = '.datatableFactory';

const getJQuery = () => {
    if (typeof window === 'undefined') {
        throw new Error('createDataTable requires a browser environment with jQuery loaded.');
    }

    const jq = window.jQuery || window.$;
    if (!jq) {
        throw new Error('jQuery is required before calling createDataTable.');
    }

    return jq;
};

const attachSearchHandler = (table, selector, $) => {
    if (!selector) {
        return;
    }

    const $search = $(selector);
    $search.off(`keyup${namespace}`).on(`keyup${namespace}`, function () {
        table.search(this.value).draw();
    });
};

const attachLengthHandler = (table, selector, $) => {
    if (!selector) {
        return;
    }

    const $length = $(selector);
    $length.off(`change${namespace}`).on(`change${namespace}`, function () {
        const value = parseInt(this.value, 10);
        table.page.len(Number.isNaN(value) ? 10 : value).draw();
    });
};

const createButton = ($, { label, page, disabled, active, onClick }) => {
    const $button = $('<button type="button"></button>')
        .addClass('px-3 py-1 rounded border transition-colors')
        .toggleClass(
            'bg-gradient-to-r from-primary-500 dark:from-primary-500 to-primary-600 dark:to-primary-600 text-white border-none',
            Boolean(active)
        )
        .toggleClass(
            'bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-300 border-gray-300 dark:border-gray-600 hover:bg-gray-100 dark:hover:bg-gray-700',
            !active
        )
        .prop('disabled', disabled)
        .text(label);

    if (disabled) {
        $button.addClass('opacity-50 cursor-not-allowed');
    } else if (typeof onClick === 'function') {
        $button.on('click', () => onClick(page));
    }

    return $button;
};

const renderInfo = (table, selector) => {
    if (!selector) {
        return;
    }

    const info = table.page.info();
    const $container = $(selector);

    if (!info.recordsDisplay) {
        $container.text('Tidak ada data yang ditampilkan');
        return;
    }

    $container.text(`Menampilkan ${info.start + 1} - ${info.end} dari ${info.recordsDisplay} data`);
};

const renderPagination = (table, selector, $, windowSize = 2) => {
    if (!selector) {
        return;
    }

    const info = table.page.info();
    const $container = $(selector);
    $container.empty();

    if (info.pages <= 1) {
        return;
    }

    const onNavigate = (page) => {
        if (page >= 0 && page < info.pages) {
            table.page(page).draw('page');
        }
    };

    const createEllipsis = () => $('<span class="px-3 py-1 text-sm text-gray-500 dark:text-gray-400">…</span>');
    const startPage = Math.max(info.page - windowSize, 0);
    const endPage = Math.min(info.page + windowSize, info.pages - 1);

    $container.append(
        createButton($, { label: '«', page: info.page - 1, disabled: info.page === 0, onClick: onNavigate })
    );

    if (startPage > 0) {
        $container.append(createButton($, { label: '1', page: 0, active: info.page === 0, onClick: onNavigate }));
        if (startPage > 1) {
            $container.append(createEllipsis());
        }
    }

    for (let i = startPage; i <= endPage; i += 1) {
        $container.append(
            createButton($, { label: String(i + 1), page: i, active: info.page === i, onClick: onNavigate })
        );
    }

    if (endPage < info.pages - 1) {
        if (endPage < info.pages - 2) {
            $container.append(createEllipsis());
        }
        $container.append(createButton($, {
            label: String(info.pages),
            page: info.pages - 1,
            active: info.page === info.pages - 1,
            onClick: onNavigate,
        }));
    }

    $container.append(
        createButton($, {
            label: '»',
            page: info.page + 1,
            disabled: info.page === info.pages - 1,
            onClick: onNavigate,
        })
    );
};

const centerLanguageMessages = (table, $) => {
    const $container = $(table.table().container());

    $container.find('td.dataTables_empty').each(function () {
        $(this)
            .removeClass('text-left')
            .addClass('text-center align-middle')
            .css({
                'text-align': 'center',
                'vertical-align': 'middle',
            });
    });

    const $processing = $container.find('div.dataTables_processing');
    if ($processing.length) {
        $processing
            .addClass('flex items-center justify-center text-center')
            .css({
                left: '50%',
                top: '50%',
                transform: 'translate(-50%, -50%)',
                margin: 0,
            });
    }
};

export const createDataTable = ({
    tableSelector,
    fetchUrl,
    columns,
    pageLength = 10,
    paginationWindowSize = 2,
    customSearchInput,
    customLengthSelect,
    infoContainer,
    paginationContainer,
    skeletonRowSelector = '.skeleton-row',
    loadingRowSelector = '#loading-row',
    dataTableOptions = {},
} = {}) => {
    if (!tableSelector || !fetchUrl || !Array.isArray(columns)) {
        throw new Error('createDataTable requires tableSelector, fetchUrl, and columns.');
    }

    const $ = getJQuery();
    const $table = $(tableSelector);

    const getSkeletonRows = () => $table.find(skeletonRowSelector);
    const getLoadingRow = () => $table.find(loadingRowSelector);

    const showSkeleton = () => {
        const $rows = getSkeletonRows();
        if ($rows.length) {
            $rows.removeClass('hidden');
        }

        const $loading = getLoadingRow();
        if ($loading.length) {
            $loading.addClass('hidden');
        }
    };

    const showLoading = () => {
        const $rows = getSkeletonRows();
        if ($rows.length) {
            $rows.addClass('hidden');
        }

        const $loading = getLoadingRow();
        if ($loading.length) {
            $loading.removeClass('hidden');
        }
    };

    const hidePlaceholders = () => {
        const $rows = getSkeletonRows();
        if ($rows.length) {
            $rows.remove();
        }

        const $loading = getLoadingRow();
        if ($loading.length) {
            $loading.addClass('hidden');
        }
    };

    const options = {
        ...defaultOptions,
        pageLength,
        ajax: { url: fetchUrl },
        columns,
        ...dataTableOptions,
        language: {
            ...defaultLanguage,
            ...(dataTableOptions.language || {}),
        },
    };

    showSkeleton();

    const table = $table.DataTable(options);

    attachSearchHandler(table, customSearchInput, $);
    attachLengthHandler(table, customLengthSelect, $);

    table.on(`preXhr${namespace}`, () => {
        showLoading();
    });

    table.on(`xhr${namespace}`, () => {
        hidePlaceholders();
    });

    table.on(`error${namespace}`, () => {
        hidePlaceholders();
    });

    table.on(`draw${namespace}`, () => {
        hidePlaceholders();
        renderInfo(table, infoContainer);
        renderPagination(table, paginationContainer, $, paginationWindowSize);
        centerLanguageMessages(table, $);
    });

    table.on(`processing${namespace}`, () => {
        centerLanguageMessages(table, $);
    });

    renderInfo(table, infoContainer);
    renderPagination(table, paginationContainer, $, paginationWindowSize);
    centerLanguageMessages(table, $);

    return table;
};

export default createDataTable;
