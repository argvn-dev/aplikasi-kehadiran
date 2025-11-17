const defaultFetcher = (urlBuilder) => (tenantId, { includeServiceId } = {}) => {
    if (!tenantId) {
        return Promise.resolve([]);
    }

    let url = typeof urlBuilder === 'function' ? urlBuilder(tenantId, { includeServiceId }) : urlBuilder.replace(':tenantId', tenantId);

    if (includeServiceId) {
        const separator = url.includes('?') ? '&' : '?';
        url = `${url}${separator}include_service_id=${encodeURIComponent(includeServiceId)}`;
    }

    return fetch(url)
        .then((response) => response.json())
        .then((data = []) => data.map(({ id, name }) => ({ id, name })));
};

const ensureArray = (value) => {
    if (!value) {
        return [];
    }

    if (Array.isArray(value)) {
        return value;
    }

    return [value];
};

const getElement = (selector) => {
    if (!selector) {
        return null;
    }

    if (typeof selector === 'string') {
        return document.querySelector(selector);
    }

    return selector;
};

const getJQueryElement = (selector) => {
    if (!selector || typeof window === 'undefined' || !window.jQuery) {
        return null;
    }

    return window.jQuery(selector);
};

const createCrudModalManager = (config = {}) => {
    const {
        errorSelectors = {},
        editForm = {},
        addForm = {},
        serviceFetcher,
        serviceUrl,
        editActionPrefix,
        resolveEditAction,
    } = config;

    const fetchServices = serviceFetcher || defaultFetcher(serviceUrl || '/tenants/:tenantId/services');
    const serviceCache = new Map();

    const initialState = {
        formMode: null,
        entityId: null,
        tenantId: null,
        serviceId: null,
        serviceLabel: null,
        fields: {},
    };

    const serverState = { ...initialState };

    const setServerState = (state = {}) => {
        const nextState = { ...state };

        if (!Object.prototype.hasOwnProperty.call(nextState, 'serviceLabel')) {
            nextState.serviceLabel = serverState.serviceLabel;
        }

        Object.assign(serverState, nextState);
    };

    const resetServerState = () => {
        Object.assign(serverState, initialState);
    };

    const populateServiceOptions = (selectEl, options, selectedValue = null) => {
        if (!selectEl) {
            return;
        }

        selectEl.empty().append('<option value="">-- Pilih Servis --</option>');

        if (!options.length) {
            selectEl.append('<option value="">-- Tidak ada layanan --</option>');
            selectEl.prop('disabled', true);
            return;
        }

        options.forEach((option) => {
            const isSelected = selectedValue !== null && String(option.id) === String(selectedValue);
            selectEl.append(new Option(option.name, option.id, false, isSelected));
        });

        selectEl.prop('disabled', false);
    };

    const loadServicesIntoSelect = (select, tenantId, selectedValue = null, selectedLabel = null) => {
        const selectEl = typeof select === 'string' ? getJQueryElement(select) : select;

        if (!selectEl || !selectEl.length) {
            return Promise.resolve([]);
        }

        if (!tenantId) {
            selectEl.empty().append('<option value="">-- Pilih Servis --</option>');
            selectEl.prop('disabled', true);
            return Promise.resolve([]);
        }

        const cacheKey = String(tenantId);

        if (serviceCache.has(cacheKey)) {
            let cached = serviceCache.get(cacheKey);

            if (selectedValue !== null) {
                const hasSelected = cached.some((option) => String(option.id) === String(selectedValue));
                if (!hasSelected) {
                    cached = [...cached];
                    cached.unshift({ id: selectedValue, name: selectedLabel || 'Servis Terpilih' });
                    serviceCache.set(cacheKey, cached);
                }
            }

            populateServiceOptions(selectEl, cached, selectedValue);
            return Promise.resolve(cached);
        }

        selectEl.empty().append('<option value="">Memuat...</option>');
        selectEl.prop('disabled', true);

        return fetchServices(tenantId, { includeServiceId: selectedValue })
            .then((services) => {
                const normalized = ensureArray(services).map(({ id, name }) => ({ id, name }));

                if (selectedValue !== null) {
                    const hasSelected = normalized.some((option) => String(option.id) === String(selectedValue));
                    if (!hasSelected) {
                        normalized.unshift({ id: selectedValue, name: selectedLabel || 'Servis Terpilih' });
                    }
                }

                serviceCache.set(cacheKey, normalized);
                populateServiceOptions(selectEl, normalized, selectedValue);
                return normalized;
            })
            .catch((error) => {
                console.error('Error fetching services:', error);
                selectEl.empty().append('<option value="">Gagal memuat</option>');
                return [];
            });
    };

    const clearErrors = (type) => {
        const selector = errorSelectors[type];
        if (!selector) {
            return;
        }

        document.querySelectorAll(selector).forEach((element) => {
            element.innerHTML = '';
        });
    };

    const applyEditFormState = ({ entityId, tenantId, serviceId, serviceLabel = null, fields = {} }) => {
        const form = getElement(editForm.form);
        const idInput = getElement(editForm.idInput);
        const tenantSelect = getJQueryElement(editForm.tenantSelect);
        const serviceSelect = getJQueryElement(editForm.serviceSelect);

        if (form && entityId) {
            const trimmedPrefix = editActionPrefix ? editActionPrefix.replace(/\/$/, '') : null;

            if (typeof resolveEditAction === 'function') {
                form.action = resolveEditAction(entityId, form);
            } else if (trimmedPrefix) {
                form.action = `${trimmedPrefix}/${entityId}`;
            }
        }

        if (idInput) {
            idInput.value = entityId || '';
        }

        if (tenantSelect && tenantSelect.length) {
            if (tenantId) {
                tenantSelect.val(tenantId);
            } else {
                tenantSelect.find('option').prop('selected', false);
                tenantSelect.prop('selectedIndex', 0);
            }
        }

        if (serviceSelect && serviceSelect.length) {
            serviceSelect.prop('disabled', true).empty();

            if (tenantId) {
                serviceSelect.append('<option value="">Memuat layanan...</option>');
                loadServicesIntoSelect(serviceSelect, tenantId, serviceId, serviceLabel).then((services) => {
                    if (!services.length) {
                        serviceSelect.append('<option value="">-- Pilih Servis --</option>');
                        serviceSelect.prop('disabled', true);
                    }
                });
            } else {
                serviceSelect.append('<option value="">-- Pilih Servis --</option>');
                serviceSelect.find('option').prop('selected', false);
                serviceSelect.prop('selectedIndex', 0);
                serviceSelect.prop('disabled', true);
            }
        }

        Object.entries(fields).forEach(([selector, value]) => {
            const input = getElement(selector);
            if (input) {
                input.value = value ?? '';
            }
        });
    };

    const applyAddFormState = ({ tenantId, serviceId, serviceLabel = null, fields = {} }) => {
        const tenantSelect = getJQueryElement(addForm.tenantSelect);
        const serviceSelect = getJQueryElement(addForm.serviceSelect);

        if (tenantSelect && tenantSelect.length) {
            if (tenantId) {
                tenantSelect.val(tenantId);
            } else {
                tenantSelect.find('option').prop('selected', false);
                tenantSelect.prop('selectedIndex', 0);
            }
        }

        if (serviceSelect && serviceSelect.length) {
            serviceSelect.prop('disabled', true).empty();

            if (tenantId) {
                serviceSelect.append('<option value="">Memuat layanan...</option>');
                loadServicesIntoSelect(serviceSelect, tenantId, serviceId, serviceLabel).then((services) => {
                    if (!services.length) {
                        serviceSelect.append('<option value="">-- Pilih Servis --</option>');
                        serviceSelect.prop('disabled', true);
                    }
                });
            } else {
                serviceSelect.append('<option value="">-- Pilih Servis --</option>');
                serviceSelect.find('option').prop('selected', false);
                serviceSelect.prop('selectedIndex', 0);
                serviceSelect.prop('disabled', true);
            }
        }

        Object.entries(fields).forEach(([selector, value]) => {
            const input = getElement(selector);
            if (input) {
                input.value = value ?? '';
            }
        });
    };

    const reopenModalFromState = (alpineInstance) => {
        const { formMode, entityId, tenantId, serviceId, serviceLabel, fields } = serverState;

        if (!alpineInstance) {
            return;
        }

        if (formMode === 'edit' && entityId) {
            applyEditFormState({ entityId, tenantId, serviceId, serviceLabel, fields });
            alpineInstance.editModalOpen = true;
        } else if (formMode === 'add') {
            applyAddFormState({ tenantId, serviceId, serviceLabel, fields });
            alpineInstance.addModalOpen = true;
        }
    };

    return {
        serviceCache,
        loadServicesIntoSelect,
        clearErrors,
        setServerState,
        resetServerState,
        getState: () => ({ ...serverState }),
        applyEditFormState,
        applyAddFormState,
        reopenModalFromState,
    };
};

export default createCrudModalManager;
