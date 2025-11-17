<x-app-layout>
    <x-slot name="header">
        {{ __('Pengguna') }}
    </x-slot>

    <div id="users-page" class="w-full" x-data="{ editModalOpen: false }">
        @php
            $isEditOld = old('form_mode') === 'edit';
        @endphp

        <x-data-table.layout table-id="users-table" search-id="custom-search" length-id="custom-length" info-id="table-info"
            pagination-id="table-pagination" title="Daftar User">
            <x-slot:header>
                <div class="ml-auto"></div>
            </x-slot:header>

            <x-slot:tableHead>
                <x-data-table.head-row>
                    <x-data-table.head-cell>No</x-data-table.head-cell>
                    <x-data-table.head-cell>Nama User</x-data-table.head-cell>
                    <x-data-table.head-cell>User Login</x-data-table.head-cell>
                    <x-data-table.head-cell>Nomor Telepon</x-data-table.head-cell>
                    <x-data-table.head-cell>Perusahaan</x-data-table.head-cell>
                    <x-data-table.head-cell>Aksi</x-data-table.head-cell>
                </x-data-table.head-row>
            </x-slot:tableHead>

            <x-slot:tableBody>
                @for ($i = 0; $i < 5; $i++)
                    <x-data-table.body-row class="skeleton-row">
                        <x-data-table.body-cell class="py-4">
                            <div class="h-4 bg-gray-200 dark:bg-gray-700 rounded animate-pulse"></div>
                        </x-data-table.body-cell>
                        <x-data-table.body-cell class="py-4">
                            <div class="h-4 bg-gray-200 dark:bg-gray-700 rounded animate-pulse"></div>
                        </x-data-table.body-cell>
                        <x-data-table.body-cell class="py-4">
                            <div class="h-4 bg-gray-200 dark:bg-gray-700 rounded animate-pulse"></div>
                        </x-data-table.body-cell>
                        <x-data-table.body-cell class="py-4">
                            <div class="h-4 bg-gray-200 dark:bg-gray-700 rounded animate-pulse"></div>
                        </x-data-table.body-cell>
                        <x-data-table.body-cell class="py-4">
                            <div class="h-4 bg-gray-200 dark:bg-gray-700 rounded animate-pulse w-3/4"></div>
                        </x-data-table.body-cell>
                        <x-data-table.body-cell class="py-4">
                            <div class="h-7 bg-gray-200 dark:bg-gray-700 rounded animate-pulse w-16 mx-auto"></div>
                        </x-data-table.body-cell>
                    </x-data-table.body-row>
                @endfor
                <x-data-table.body-row id="loading-row" class="hidden">
                    <x-data-table.body-cell colspan="6" class="py-8">
                        <div class="flex items-center justify-center">
                            <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
                            <span class="ml-3 text-gray-600 dark:text-gray-400">Memuat data...</span>
                        </div>
                    </x-data-table.body-cell>
                </x-data-table.body-row>
            </x-slot:tableBody>
        </x-data-table.layout>

        <x-modal show="editModalOpen" title="Edit User" size="lg">
            <form id="edit-user-form" method="POST" action="" class="space-y-4">
                @csrf
                @method('PUT')
                <input type="hidden" name="form_mode" value="edit">
                <input type="hidden" name="user_id" id="edit_modal_user_id"
                    value="{{ $isEditOld ? old('user_id') : '' }}">

                @if ($errors->getBag('editUser')->has('general'))
                    <div class="rounded-md bg-red-50 p-3 text-sm text-red-700 dark:bg-red-900/60 dark:text-red-200">
                        {{ $errors->getBag('editUser')->first('general') }}
                    </div>
                @endif

                <div>
                    <x-input-label for="edit_modal_name" value="Nama User" required />
                    <x-text-input id="edit_modal_name" name="name" type="text" class="w-full" required
                        value="{{ $isEditOld ? old('name') : '' }}" />
                    <x-input-error :messages="$errors->getBag('editUser')->get('name')" class="mt-1 js-edit-error" />
                </div>

                <div>
                    <x-input-label for="edit_modal_email" value="User Login" required />
                    <x-text-input id="edit_modal_email" name="email" type="email" class="w-full" required
                        value="{{ $isEditOld ? old('email') : '' }}" />
                    <x-input-error :messages="$errors->getBag('editUser')->get('email')" class="mt-1 js-edit-error" />
                </div>

                <div>
                    <x-input-label for="edit_modal_phone_number" value="Nomor Telepon" />
                    <x-text-input id="edit_modal_phone_number" name="phone_number" type="text" class="w-full"
                        placeholder="Contoh: 081234567890" value="{{ $isEditOld ? old('phone_number') : '' }}" />
                    <x-input-error :messages="$errors->getBag('editUser')->get('phone_number')" class="mt-1 js-edit-error" />
                </div>

                <div>
                    <x-input-label for="edit_modal_tenant_id" :value="__('Perusahaan')" />
                    <x-select-input id="edit_modal_tenant_id" name="tenant_id" placeholder="-- Pilih Perusahaan --"
                        selected="{{ $isEditOld ? old('tenant_id') : '' }}">
                        <option value="">-- Pilih Perusahaan --</option>
                        @foreach ($tenants as $tenant)
                            <option value="{{ $tenant->id }}">{{ $tenant->name }}</option>
                        @endforeach
                    </x-select-input>
                    <x-input-error :messages="$errors->getBag('editUser')->get('tenant_id')" class="mt-1 js-edit-error" />
                </div>

                <div>
                    <x-input-label for="edit_modal_password" value="Password" />
                    <x-text-input id="edit_modal_password" name="password" type="password" class="w-full"
                        placeholder="Kosongkan jika tidak ingin diubah" />
                    <x-input-error :messages="$errors->getBag('editUser')->get('password')" class="mt-1 js-edit-error" />
                </div>

                <div class="flex items-center justify-end space-x-3 pt-4">
                    <x-secondary-button type="button" @click="editModalOpen = false"
                        class="js-edit-cancel">Batal</x-secondary-button>
                    <x-primary-button type="submit" class="px-6">Simpan Perubahan</x-primary-button>
                </div>
            </form>
        </x-modal>
    </div>

    @push('scripts')
        <script>
            const hasEditErrors = @json($errors->getBag('editUser')->isNotEmpty());
            const editUserId = @json($isEditOld ? old('user_id') : null);
            const editTenantId = @json($isEditOld ? old('tenant_id') : null);
            const editFields = {
                '#edit_modal_name': @json($isEditOld ? old('name') : null),
                '#edit_modal_email': @json($isEditOld ? old('email') : null),
                '#edit_modal_phone_number': @json($isEditOld ? old('phone_number') : null),
            };

            const crudManager = {
                _state: {
                    formMode: null,
                    entityId: null,
                    tenantId: null,
                    fields: {},
                },
                clearErrors() {
                    document.querySelectorAll('.js-edit-error').forEach((element) => {
                        element.innerHTML = '';
                    });
                },
                setServerState(state = {}) {
                    this._state = {
                        formMode: state.formMode ?? null,
                        entityId: state.entityId ?? null,
                        tenantId: state.tenantId ?? null,
                        fields: state.fields || {},
                    };
                },
                resetServerState() {
                    this._state = {
                        formMode: null,
                        entityId: null,
                        tenantId: null,
                        fields: {},
                    };
                },
                getState() {
                    return {
                        ...this._state,
                        fields: {
                            ...this._state.fields,
                        },
                    };
                },
                applyEditFormState({
                    entityId,
                    tenantId,
                    fields,
                }) {
                    const form = document.getElementById('edit-user-form');
                    const idInput = document.getElementById('edit_modal_user_id');
                    const tenantSelect = window.jQuery ? window.jQuery('#edit_modal_tenant_id') : null;

                    if (form && entityId) {
                        form.action = `/users/${entityId}`;
                    }

                    if (idInput) {
                        idInput.value = entityId || '';
                    }

                    if (tenantSelect && tenantSelect.length) {
                        if (tenantId) {
                            tenantSelect.val(String(tenantId));
                        } else {
                            tenantSelect.find('option').prop('selected', false);
                            tenantSelect.prop('selectedIndex', 0);
                        }
                    }

                    Object.entries(fields || {}).forEach(([selector, value]) => {
                        const input = document.querySelector(selector);
                        if (input) {
                            input.value = value ?? '';
                        }
                    });

                    const passwordInput = document.getElementById('edit_modal_password');
                    if (passwordInput) {
                        passwordInput.value = '';
                    }
                },
                reopenModalFromState(alpineData) {
                    const state = this.getState();
                    if (state.formMode === 'edit' && state.entityId) {
                        this.applyEditFormState({
                            entityId: state.entityId,
                            tenantId: state.tenantId,
                            fields: state.fields,
                        });
                        if (alpineData) {
                            alpineData.editModalOpen = true;
                        }
                    }
                },
            };

            crudManager.setServerState({
                formMode: hasEditErrors ? 'edit' : null,
                entityId: hasEditErrors ? editUserId : null,
                tenantId: hasEditErrors ? editTenantId : null,
                fields: hasEditErrors ? editFields : {},
            });

            window.openEditModal = function(initialData) {
                const payload = initialData && typeof initialData === 'object' ? initialData : {
                    id: initialData,
                };

                const userId = payload.id;
                const root = document.getElementById('users-page');
                const alpineData = root ? Alpine.$data(root) : null;
                if (!alpineData || !userId) {
                    return;
                }

                crudManager.clearErrors();
                crudManager.resetServerState();

                const tenantId = payload.tenantId ?? null;
                const fields = {
                    '#edit_modal_name': payload.name ?? '',
                    '#edit_modal_email': payload.email ?? '',
                    '#edit_modal_phone_number': payload.phoneNumber ?? '',
                };

                crudManager.applyEditFormState({
                    entityId: userId,
                    tenantId,
                    fields,
                });

                crudManager.setServerState({
                    formMode: 'edit',
                    entityId: userId,
                    tenantId,
                    fields,
                });

                alpineData.editModalOpen = true;

                fetch(`/users/${userId}`)
                    .then((response) => response.json())
                    .then((data) => {
                        const user = data.user || {};
                        const fillFields = {
                            '#edit_modal_name': user.name,
                            '#edit_modal_email': user.email,
                            '#edit_modal_phone_number': user.phone_number,
                        };

                        crudManager.applyEditFormState({
                            entityId: userId,
                            tenantId: user.tenant_id,
                            fields: fillFields,
                        });

                        crudManager.setServerState({
                            formMode: 'edit',
                            entityId: userId,
                            tenantId: user.tenant_id,
                            fields: fillFields,
                        });
                    })
                    .catch((error) => {
                        console.error('Error fetching user details:', error);
                    });
            };

            $(document).ready(function() {
                const editTenantSelect = $('#edit_modal_tenant_id');

                if (hasEditErrors) {
                    setTimeout(() => {
                        const root = document.getElementById('users-page');
                        const alpineData = root ? Alpine.$data(root) : null;
                        if (!alpineData) {
                            return;
                        }

                        const state = crudManager.getState();
                        if (crudManager.reopenModalFromState && state.formMode === 'edit') {
                            crudManager.reopenModalFromState(alpineData);
                        }
                    }, 100);
                }

                window.createDataTable({
                    tableSelector: '#users-table',
                    fetchUrl: '{{ route('users.index') }}',
                    customSearchInput: '#custom-search',
                    customLengthSelect: '#custom-length',
                    infoContainer: '#table-info',
                    paginationContainer: '#table-pagination',
                    paginationWindowSize: 2,
                    skeletonRowSelector: '.skeleton-row',
                    loadingRowSelector: '#loading-row',
                    columns: [{
                            data: 'id',
                            name: 'id',
                            render: (data, type, row, meta) => meta.row + meta.settings._iDisplayStart + 1,
                        },
                        {
                            data: 'name',
                            name: 'name',
                        },
                        {
                            data: 'email',
                            name: 'email',
                        },
                        {
                            data: 'phone_number',
                            name: 'phone_number',
                            render: (data) => data || '-',
                        },
                        {
                            data: 'tenant_name',
                            name: 'tenant.name',
                            orderable: false,
                            searchable: true,
                        },
                        {
                            data: 'action',
                            name: 'action',
                            orderable: false,
                            searchable: false,
                        },
                    ],
                    dataTableOptions: {
                        autoWidth: false,
                        order: [
                            [0, 'desc'],
                        ],
                        createdRow: (row) => {
                            $(row)
                                .find('td')
                                .addClass(
                                    'px-4 py-3 text-center text-sm text-gray-700 dark:text-gray-300 whitespace-normal break-words'
                                );
                        },
                    },
                });

                $('#users-table').on('click', '.js-edit-user', function() {
                    const userId = this.dataset.id;
                    if (!userId) {
                        return;
                    }

                    window.openEditModal({
                        id: userId,
                        name: this.dataset.userName || '',
                        email: this.dataset.userEmail || '',
                        phoneNumber: this.dataset.phoneNumber || '',
                        tenantId: this.dataset.tenantId || null,
                    });
                });

                $('.js-edit-cancel').on('click', () => {
                    crudManager.clearErrors();
                    crudManager.resetServerState();
                });
            });
        </script>
    @endpush
</x-app-layout>
