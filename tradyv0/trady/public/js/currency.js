(function (window) {
    const STORAGE_KEY = 'Trady_selected_country';

    const fallbackCountries = {
        eg: {
            code: 'eg',
            name: 'Egypt',
            currencyCode: 'EGP',
            rate: 50,
            decimals: 0,
            flagSrc: 'https://img.icons8.com/color/48/egypt-circular.png',
            flagAlt: 'Egypt',
        },
        sa: {
            code: 'sa',
            name: 'Saudi Arabia',
            currencyCode: 'SAR',
            rate: 3.75,
            decimals: 2,
            flagSrc: 'https://img.icons8.com/color/48/saudi-arabia-circular.png',
            flagAlt: 'Saudi Arabia',
        },
        cn: {
            code: 'cn',
            name: 'China',
            currencyCode: 'CNY',
            rate: 6.77,
            decimals: 2,
            flagSrc: 'https://img.icons8.com/color/48/china-circular.png',
            flagAlt: 'China',
        },
        us: {
            code: 'us',
            name: 'United States',
            currencyCode: 'USD',
            rate: 1,
            decimals: 2,
            usdOnly: true,
            flagSrc: 'https://img.icons8.com/color/48/usa-circular.png',
            flagAlt: 'United States',
        },
        ae: {
            code: 'ae',
            name: 'United Arab Emirates',
            currencyCode: 'AED',
            rate: 3.67,
            decimals: 2,
            flagSrc: 'https://img.icons8.com/color/48/united-arab-emirates-circular.png',
            flagAlt: 'United Arab Emirates',
        },
    };
    let countries = { ...fallbackCountries };
    let defaultCountryCode = 'eg';
    let currenciesLoaded = false;
    let currenciesPromise = null;

    function numberOrZero(value) {
        const number = Number(value);
        return Number.isFinite(number) ? number : 0;
    }

    function normalizeCountryCode(code) {
        if (countries[code]) return code;
        if (countries[defaultCountryCode]) return defaultCountryCode;
        return Object.keys(countries)[0] || 'eg';
    }

    function getSelectedCountryCode() {
        return normalizeCountryCode(localStorage.getItem(STORAGE_KEY) || defaultCountryCode);
    }

    function getSelectedCountry() {
        return countries[getSelectedCountryCode()];
    }

    function setSelectedCountry(code) {
        const country = countries[normalizeCountryCode(code)];
        localStorage.setItem(STORAGE_KEY, country.code);
        window.dispatchEvent(new CustomEvent('Trady:currency-change', { detail: { country } }));
        return country;
    }

    function normalizeApiCurrency(row) {
        const code = String(row.country_code || '').toLowerCase();
        if (!code) return null;

        return {
            code,
            name: row.country_name || code.toUpperCase(),
            currencyCode: String(row.currency_code || 'USD').toUpperCase(),
            rate: Number(row.usd_rate) || 1,
            decimals: Number.isInteger(Number(row.decimal_places)) ? Number(row.decimal_places) : 2,
            usdOnly: Boolean(row.is_usd_only),
            isDefault: Boolean(row.is_default),
            sortOrder: Number(row.sort_order) || 0,
            flagSrc: row.flag_image || fallbackCountries[code]?.flagSrc || '',
            flagAlt: row.country_name || code.toUpperCase(),
        };
    }

    function applyCurrencies(rows) {
        const nextCountries = {};
        (rows || []).forEach(row => {
            const currency = normalizeApiCurrency(row);
            if (currency) nextCountries[currency.code] = currency;
        });

        if (!Object.keys(nextCountries).length) return;

        countries = nextCountries;
        defaultCountryCode = Object.values(countries).find(country => country.isDefault)?.code || Object.keys(countries)[0] || 'eg';
        currenciesLoaded = true;

        const selectedCountry = getSelectedCountry();
        window.dispatchEvent(new CustomEvent('Trady:currencies-loaded', { detail: { countries, selectedCountry } }));
        window.dispatchEvent(new CustomEvent('Trady:currency-change', { detail: { country: selectedCountry } }));
    }

    async function loadCurrencies(options = {}) {
        if (options.force) currenciesPromise = null;
        if (currenciesPromise) return currenciesPromise;

        currenciesPromise = fetch(`${window.location.origin}/api/v1/currencies`, {
            headers: { Accept: 'application/json' },
        })
            .then(response => {
                if (!response.ok) throw new Error('Could not load currencies');
                return response.json();
            })
            .then(rows => {
                applyCurrencies(Array.isArray(rows) ? rows : []);
                return getCountries();
            })
            .catch(error => {
                console.warn('Using fallback currencies:', error);
                currenciesLoaded = false;
                return getCountries();
            });

        return currenciesPromise;
    }

    function formatUsd(value) {
        return `$${numberOrZero(value).toFixed(2)}`;
    }

    function formatConverted(value, country = getSelectedCountry()) {
        if (country.usdOnly) return formatUsd(value);

        const converted = numberOrZero(value) * country.rate;
        return `${converted.toLocaleString(undefined, {
            minimumFractionDigits: country.decimals,
            maximumFractionDigits: country.decimals,
        })} ${country.currencyCode}`;
    }

    function formatDualPrice(value) {
        const country = getSelectedCountry();
        return country.usdOnly ? formatUsd(value) : `${formatUsd(value)} | ${formatConverted(value, country)}`;
    }

    function priceParts(value) {
        const country = getSelectedCountry();
        return {
            usd: formatUsd(value),
            converted: country.usdOnly ? '' : formatConverted(value, country),
            dual: country.usdOnly ? formatUsd(value) : `${formatUsd(value)} | ${formatConverted(value, country)}`,
            country,
        };
    }

    function flagHtml(country = getSelectedCountry(), classes = 'h-7 w-7 rounded-full') {
        if (!country.flagSrc) {
            return `<span class="${classes} inline-flex items-center justify-center bg-gray-100 text-gray-500">🌐</span>`;
        }

        return `<img class="${classes}" src="${country.flagSrc}" alt="${country.flagAlt}">`;
    }

    function getCountries() {
        return Object.values(countries).sort((a, b) => a.sortOrder - b.sortOrder || a.name.localeCompare(b.name));
    }

    window.TradyCurrency = {
        get countries() {
            return countries;
        },
        get loaded() {
            return currenciesLoaded;
        },
        getSelectedCountryCode,
        getSelectedCountry,
        setSelectedCountry,
        loadCurrencies,
        getCountries,
        formatUsd,
        formatConverted,
        formatDualPrice,
        priceParts,
        flagHtml,
    };

    loadCurrencies();
})(window);
