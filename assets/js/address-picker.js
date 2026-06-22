/**
 * address-picker.js
 * Cascading Province → District → Ward dropdown using provinces.open-api.vn API
 *
 * Usage:
 *   <select id="city_province" name="city_province">...</select>
 *   <select id="district" name="district">...</select>
 *   <select id="ward" name="ward">...</select>
 *
 *   <script src="path/to/address-picker.js"></script>
 *   <script>
 *     AddressPicker.init({
 *       provinceEl: '#city_province',
 *       districtEl: '#district',
 *       wardEl:     '#ward',
 *       // optional: pre-fill with existing values
 *       selected: { province: 'Thành phố Hồ Chí Minh', district: 'Quận 1', ward: 'Phường Bến Nghé' }
 *     });
 *   </script>
 */
(function () {
    'use strict';

    const API_BASE = 'https://provinces.open-api.vn/api';

    /**
     * Fetch helper with timeout & error handling.
     */
    async function apiFetch(url) {
        try {
            const res = await fetch(url);
            if (!res.ok) throw new Error('API error ' + res.status);
            return await res.json();
        } catch (err) {
            console.error('[AddressPicker]', err);
            return [];
        }
    }

    /**
     * Populate a <select> element with options.
     */
    function populateSelect(el, items, placeholder, selectedName) {
        el.innerHTML = '';
        // Placeholder option
        const opt0 = document.createElement('option');
        opt0.value = '';
        opt0.textContent = placeholder;
        opt0.disabled = true;
        if (!selectedName) opt0.selected = true;
        el.appendChild(opt0);

        let matched = false;
        items.forEach(function (item) {
            const opt = document.createElement('option');
            opt.value = item.code;
            opt.textContent = item.name;
            opt.dataset.name = item.name;
            if (selectedName && item.name === selectedName) {
                opt.selected = true;
                matched = true;
            }
            el.appendChild(opt);
        });

        // If we had a selected name but couldn't match exactly, try partial match
        if (selectedName && !matched) {
            const normalised = selectedName.toLowerCase().trim();
            for (let i = 1; i < el.options.length; i++) {
                const optName = el.options[i].dataset.name.toLowerCase().trim();
                if (optName === normalised || optName.includes(normalised) || normalised.includes(optName)) {
                    el.options[i].selected = true;
                    matched = true;
                    break;
                }
            }
        }

        el.disabled = false;
        return matched;
    }

    /**
     * Get the currently selected name from a <select>.
     */
    function getSelectedName(el) {
        const opt = el.options[el.selectedIndex];
        return opt ? (opt.dataset.name || opt.textContent) : '';
    }

    /**
     * Get the currently selected code from a <select>.
     */
    function getSelectedCode(el) {
        return el.value || '';
    }

    /**
     * Main init function.
     */
    async function init(config) {
        const provinceEl = document.querySelector(config.provinceEl);
        const districtEl = document.querySelector(config.districtEl);
        const wardEl = document.querySelector(config.wardEl);

        if (!provinceEl || !districtEl || !wardEl) {
            console.error('[AddressPicker] Missing select elements');
            return;
        }

        const selected = config.selected || {};
        const onChangeCallback = config.onChange || null;

        // Hidden inputs for storing text names (so form submits names, not codes)
        ensureHiddenInput(provinceEl, 'city_province');
        ensureHiddenInput(districtEl, 'district');
        ensureHiddenInput(wardEl, 'ward');

        // Initial state
        districtEl.disabled = true;
        wardEl.disabled = true;
        districtEl.innerHTML = '<option value="" disabled selected>-- Chọn Quận/Huyện --</option>';
        wardEl.innerHTML = '<option value="" disabled selected>-- Chọn Phường/Xã --</option>';

        // Load all provinces
        const provinces = await apiFetch(API_BASE + '/p/');
        const provinceMatched = populateSelect(provinceEl, provinces, '-- Chọn Tỉnh/Thành phố --', selected.province);

        // If a province was pre-selected, load its districts
        if (provinceMatched && getSelectedCode(provinceEl)) {
            await loadDistricts(provinceEl, districtEl, wardEl, selected, onChangeCallback);
        }

        // Province change → load districts
        provinceEl.addEventListener('change', async function () {
            syncHiddenInput(provinceEl, 'city_province');
            // Reset dependent dropdowns
            districtEl.innerHTML = '<option value="" disabled selected>Đang tải...</option>';
            districtEl.disabled = true;
            wardEl.innerHTML = '<option value="" disabled selected>-- Chọn Phường/Xã --</option>';
            wardEl.disabled = true;
            syncHiddenInput(districtEl, 'district');
            syncHiddenInput(wardEl, 'ward');

            await loadDistricts(provinceEl, districtEl, wardEl, {}, onChangeCallback);
            if (onChangeCallback) onChangeCallback(getAddressValues(provinceEl, districtEl, wardEl));
        });

        // District change → load wards
        districtEl.addEventListener('change', async function () {
            syncHiddenInput(districtEl, 'district');
            wardEl.innerHTML = '<option value="" disabled selected>Đang tải...</option>';
            wardEl.disabled = true;
            syncHiddenInput(wardEl, 'ward');

            await loadWards(districtEl, wardEl, {}, onChangeCallback);
            if (onChangeCallback) onChangeCallback(getAddressValues(provinceEl, districtEl, wardEl));
        });

        // Ward change
        wardEl.addEventListener('change', function () {
            syncHiddenInput(wardEl, 'ward');
            if (onChangeCallback) onChangeCallback(getAddressValues(provinceEl, districtEl, wardEl));
        });

        // Sync initial hidden inputs
        syncHiddenInput(provinceEl, 'city_province');
        syncHiddenInput(districtEl, 'district');
        syncHiddenInput(wardEl, 'ward');
    }

    async function loadDistricts(provinceEl, districtEl, wardEl, selected, onChangeCallback) {
        const code = getSelectedCode(provinceEl);
        if (!code) return;

        const data = await apiFetch(API_BASE + '/p/' + code + '?depth=2');
        const districts = data.districts || [];
        const districtMatched = populateSelect(districtEl, districts, '-- Chọn Quận/Huyện --', selected.district);
        syncHiddenInput(districtEl, 'district');

        if (districtMatched && getSelectedCode(districtEl)) {
            await loadWards(districtEl, wardEl, selected, onChangeCallback);
        }
    }

    async function loadWards(districtEl, wardEl, selected, onChangeCallback) {
        const code = getSelectedCode(districtEl);
        if (!code) return;

        const data = await apiFetch(API_BASE + '/d/' + code + '?depth=2');
        const wards = data.wards || [];
        populateSelect(wardEl, wards, '-- Chọn Phường/Xã --', selected.ward);
        syncHiddenInput(wardEl, 'ward');
    }

    /**
     * Creates/finds a hidden input for storing text name alongside the code-based <select>.
     * The <select> itself will have its name removed; the hidden input stores the text name.
     */
    function ensureHiddenInput(selectEl, fieldName) {
        // The select's name is changed to avoid conflict
        const originalName = selectEl.name || fieldName;
        selectEl.name = fieldName + '_code';

        let hidden = selectEl.parentElement.querySelector('input[name="' + originalName + '"]');
        if (!hidden) {
            hidden = document.createElement('input');
            hidden.type = 'hidden';
            hidden.name = originalName;
            selectEl.parentElement.appendChild(hidden);
        }
        return hidden;
    }

    /**
     * Sync the hidden input value with the selected option text.
     */
    function syncHiddenInput(selectEl, fieldName) {
        const hidden = selectEl.parentElement.querySelector('input[name="' + fieldName + '"]');
        if (hidden) {
            hidden.value = getSelectedName(selectEl);
        }
    }

    /**
     * Get current address values as object.
     */
    function getAddressValues(provinceEl, districtEl, wardEl) {
        return {
            province: getSelectedName(provinceEl),
            district: getSelectedName(districtEl),
            ward: getSelectedName(wardEl),
            provinceCode: getSelectedCode(provinceEl),
            districtCode: getSelectedCode(districtEl),
            wardCode: getSelectedCode(wardEl),
        };
    }

    // Expose globally
    window.AddressPicker = { init: init };
})();
