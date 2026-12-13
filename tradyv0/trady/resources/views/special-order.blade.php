<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Tell the TradyB team what you need and send a special sourcing request.">
    <title>Special Order — TradyB</title>
    <link rel="stylesheet" href="{{ asset('css/index.css') }}">
    <link rel="stylesheet" href="{{ asset('css/trady.css') }}">
    <script src="{{ asset('js/currency.js') }}"></script>
    <script src="{{ asset('js/api.js') }}"></script>
    @if(app()->environment('local'))<script src="{{ asset('js/home-demo-data.js') }}"></script>@endif
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body data-page="special-order" class="min-h-screen bg-[#F3F1E9] text-[#172822] dark:bg-gray-900 dark:text-white">
    <header class="special-order-header">
        <a href="{{ url('/') }}" class="special-order-brand" aria-label="TradyB home">TradyB<span>.</span></a>
        <nav aria-label="Marketplace"><a href="{{ url('/search') }}">Explore products</a><a href="{{ url('/messages') }}">Messages</a></nav>
    </header>

    <main class="special-order-main">
        <div class="special-order-intro">
            <p class="supplier-profile-eyebrow">Sourcing support</p>
            <h1>Tell us what you need.</h1>
            <p>Share the product and order details. The TradyB team will review your request in the existing special order inbox.</p>
            @if(app()->environment('local'))
                <aside class="special-order-demo-example" aria-label="Local demo request example">
                    <strong>Local demo example · not submitted</strong>
                    <p>“Looking for 500 custom kraft gift boxes, 20 × 15 × 8 cm, with a one-color logo. Delivery to Alexandria within eight weeks.”</p>
                </aside>
            @endif
        </div>

        <div id="special-order-auth-note" class="special-order-auth-note" hidden>
            Sign in or create a buyer account to send this request. Your details below can be kept while you do that.
            <a id="special-order-sign-in" href="{{ url('/') }}?auth=login">Sign in to continue</a>
        </div>
        <p id="special-order-error" class="special-order-error" role="alert" hidden></p>
        <div id="special-order-success" class="special-order-success" role="status" hidden></div>

        <form id="special-order-form" class="special-order-form">
            <input type="hidden" name="submission_key" id="submission-key">

            <section class="special-order-form-section" aria-labelledby="special-order-product-title">
                <div><h2 id="special-order-product-title">Product information</h2><p>Tell us what you want sourced.</p></div>
                <div class="special-order-fields">
                    <div class="special-order-field">
                        <label for="product-name">Product name <span aria-hidden="true">*</span></label>
                        <input id="product-name" name="product_name" type="text" maxlength="160" placeholder="e.g. Custom kraft gift boxes" required>
                    </div>
                    <div class="special-order-field">
                        <label for="product-category">Product category <span aria-hidden="true">*</span></label>
                        <select id="product-category" name="product_category" required>
                            <option value="">Choose a category</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                    <div class="special-order-field special-order-field--wide">
                        <label for="product-description">What are you looking for? <span aria-hidden="true">*</span></label>
                        <textarea id="product-description" name="product_description" maxlength="1200" placeholder="Describe the item, intended use, or reference details." required></textarea>
                    </div>
                </div>
            </section>

            <section class="special-order-form-section" aria-labelledby="special-order-requirements-title">
                <div><h2 id="special-order-requirements-title">Order requirements</h2><p>Quantity, materials, and specifications.</p></div>
                <div class="special-order-fields">
                    <div class="special-order-field">
                        <label for="request-quantity">Required quantity <span aria-hidden="true">*</span></label>
                        <input id="request-quantity" name="quantity" type="number" min="1" max="5000000" step="1" inputmode="numeric" placeholder="500" required>
                    </div>
                    <div class="special-order-field">
                        <label for="request-unit">Unit of measurement <span aria-hidden="true">*</span></label>
                        <input id="request-unit" name="unit" type="text" maxlength="30" placeholder="pieces, sets, kg…" required>
                    </div>
                    <div class="special-order-field special-order-field--wide">
                        <label for="request-specifications">Specifications and customization</label>
                        <textarea id="request-specifications" name="specifications" maxlength="1000" placeholder="Materials, dimensions, colors, branding, finish, packaging…"></textarea>
                        <small>File uploads aren’t supported in the current request inbox. Add a reference link or describe the attachment here.</small>
                    </div>
                </div>
            </section>

            <section class="special-order-form-section" aria-labelledby="special-order-delivery-title">
                <div><h2 id="special-order-delivery-title">Destination &amp; delivery</h2><p>These details are only for this sourcing request.</p></div>
                <div>
                    <div class="special-order-fields">
                        <div class="special-order-field">
                            <label for="destination-country">Destination country <span aria-hidden="true">*</span></label>
                            <select id="destination-country" name="destination_country_code" required>
                                <option value="">Choose a country</option>
                            </select>
                        </div>
                        <div class="special-order-field">
                            <label for="destination-city">Destination city</label>
                            <input id="destination-city" name="destination_city" type="text" maxlength="100" placeholder="e.g. Alexandria">
                        </div>
                        <div class="special-order-field">
                            <label for="delivery-timeframe">Preferred delivery timeframe</label>
                            <input id="delivery-timeframe" name="delivery_timeframe" type="text" maxlength="120" placeholder="e.g. Within 8 weeks">
                        </div>
                        <div class="special-order-field">
                            <label for="shipping-requirements">Shipping requirements</label>
                            <input id="shipping-requirements" name="shipping_requirements" type="text" maxlength="500" placeholder="Optional, if known">
                        </div>
                    </div>
                    <p class="special-order-country-note"><i data-lucide="info" aria-hidden="true"></i><span>This destination applies to this request only. It will not change your saved address or browsing currency.</span></p>
                </div>
            </section>

            <section class="special-order-form-section" aria-labelledby="special-order-budget-title">
                <div><h2 id="special-order-budget-title">Budget</h2><p>Optional estimate to help guide sourcing.</p></div>
                <div class="special-order-fields">
                    <div class="special-order-field">
                        <label for="budget-amount">Estimated budget</label>
                        <input id="budget-amount" name="budget_amount" type="number" min="0.01" max="999999999" step="0.01" inputmode="decimal" placeholder="e.g. 2,500">
                    </div>
                    <div class="special-order-field">
                        <label for="budget-basis">Budget basis</label>
                        <select id="budget-basis" name="budget_basis" disabled>
                            <option value="total">Total budget</option>
                            <option value="per_unit">Budget per unit</option>
                        </select>
                    </div>
                    <div class="special-order-field">
                        <label for="budget-currency">Budget currency</label>
                        <select id="budget-currency" name="budget_currency" disabled>
                            <option value="USD">USD</option>
                        </select>
                    </div>
                </div>
            </section>

            <section class="special-order-form-section" aria-labelledby="special-order-contact-title">
                <div><h2 id="special-order-contact-title">Contact details</h2><p>We’ll use these details to follow up in your request thread.</p></div>
                <div>
                    <div class="special-order-fields">
                        <div class="special-order-field">
                            <label for="contact-name">Your name <span aria-hidden="true">*</span></label>
                            <input id="contact-name" name="contact_name" type="text" maxlength="120" autocomplete="name" required>
                        </div>
                        <div class="special-order-field">
                            <label for="contact-email">Email address <span aria-hidden="true">*</span></label>
                            <input id="contact-email" name="contact_email" type="email" maxlength="254" autocomplete="email" required>
                        </div>
                        <div class="special-order-field special-order-field--wide">
                            <label for="contact-phone">Phone number</label>
                            <input id="contact-phone" name="contact_phone" type="tel" maxlength="40" autocomplete="tel" placeholder="Optional">
                        </div>
                    </div>
                    <div id="special-order-contact-prefill" class="special-order-contact-hint" hidden>Your account details were filled in for you. You can edit them for this request.</div>
                </div>
            </section>

            <div class="special-order-submit-row">
                <p>Submitting opens a pending Special Order thread for the TradyB team to review. No supplier match or quotation is created automatically.</p>
                <button type="submit" id="special-order-submit" class="special-order-submit"><i data-lucide="send" aria-hidden="true"></i>Submit Special Order</button>
            </div>
        </form>
    </main>

    <footer class="supplier-profile-footer"><a href="{{ url('/') }}">TradyB<span>.</span></a><span>Wholesale and retail sourcing</span></footer>
    <script>
        const specialOrderForm = document.getElementById('special-order-form');
        const specialOrderError = document.getElementById('special-order-error');
        const specialOrderSuccess = document.getElementById('special-order-success');
        const specialOrderAuthNote = document.getElementById('special-order-auth-note');
        const specialOrderDraftKey = 'tradyB.specialOrderDraft';
        const specialOrderReturnKey = 'tradyB.specialOrderReturn';
        const specialOrderEsc = value => String(value ?? '').replace(/[&<>"']/g, char => ({ '&':'&amp;', '<':'&lt;', '>':'&gt;', '"':'&quot;', "'":'&#039;' }[char]));
        const specialOrderUuid = () => window.crypto?.randomUUID?.() || 'xxxxxxxx-xxxx-4xxx-yxxx-xxxxxxxxxxxx'.replace(/[xy]/g, char => { const random = Math.random() * 16 | 0; return (char === 'x' ? random : (random & 3 | 8)).toString(16); });
        document.getElementById('submission-key').value = specialOrderUuid();

        function populateDestinationCountries() {
            const select = document.getElementById('destination-country');
            const currencySelect = document.getElementById('budget-currency');
            if (!select || !window.TradyCurrency) return;
            const countries = window.TradyCurrency.getCountries();
            select.innerHTML = '<option value="">Choose a country</option>' + countries.map(country =>
                `<option value="${specialOrderEsc(country.code)}">${specialOrderEsc(country.name)} (${specialOrderEsc(country.code.toUpperCase())})</option>`
            ).join('');
            const selected = window.TradyCurrency.getSelectedCountry();
            if (selected && countries.some(country => country.code === selected.code)) select.value = selected.code;
            if (currencySelect) {
                const currencies = [...new Set(['USD', ...countries.map(country => country.currencyCode)])];
                currencySelect.innerHTML = currencies.map(code => `<option value="${specialOrderEsc(code)}">${specialOrderEsc(code)}</option>`).join('');
                currencySelect.value = selected?.currencyCode || 'USD';
            }
        }

        async function populateProductCategories() {
            const select = document.getElementById('product-category');
            if (!select) return;
            try {
                const response = await api.getCategories();
                const categories = Array.isArray(response) ? response : response?.data || [];
                const options = categories.map(category => `<option value="${specialOrderEsc(category.name)}">${specialOrderEsc(category.name)}</option>`).join('');
                select.innerHTML = '<option value="">Choose a category</option>' + options + '<option value="Other">Other</option>';
            } catch (error) {
                // Keep the usable Other option if category loading is unavailable.
            }
        }

        function restoreSpecialOrderDraft() {
            let draft;
            try { draft = JSON.parse(sessionStorage.getItem(specialOrderDraftKey) || 'null'); } catch (error) { draft = null; }
            if (!draft) return;
            Object.entries(draft).forEach(([name, value]) => {
                const field = specialOrderForm.elements.namedItem(name);
                if (!field || name === 'submission_key') return;
                if (field.tagName === 'SELECT' && value && ![...field.options].some(option => option.value === value)) {
                    field.add(new Option(value, value));
                }
                field.value = value;
            });
            sessionStorage.removeItem(specialOrderDraftKey);
        }

        function saveSpecialOrderDraft() {
            const draft = {};
            new FormData(specialOrderForm).forEach((value, name) => { if (name !== 'submission_key') draft[name] = value; });
            sessionStorage.setItem(specialOrderDraftKey, JSON.stringify(draft));
            sessionStorage.setItem(specialOrderReturnKey, '1');
        }

        async function prefillBuyerDetails() {
            if (!api.isAuthenticated()) {
                specialOrderAuthNote.hidden = false;
                return;
            }
            try {
                const response = await api.getUser();
                const user = response?.data || response || api.user || {};
                document.getElementById('contact-name').value ||= user.name || '';
                document.getElementById('contact-email').value ||= user.email || '';
                document.getElementById('contact-phone').value ||= user.phone || '';
                if (user.name || user.email || user.phone) document.getElementById('special-order-contact-prefill').hidden = false;
            } catch (error) {
                specialOrderError.textContent = 'We could not load your account details. You can still enter your contact information manually.';
                specialOrderError.hidden = false;
            }
        }

        document.getElementById('special-order-sign-in').addEventListener('click', saveSpecialOrderDraft);
        document.getElementById('budget-amount').addEventListener('input', event => {
            const enabled = Boolean(event.target.value);
            document.getElementById('budget-basis').disabled = !enabled;
            document.getElementById('budget-currency').disabled = !enabled;
        });

        specialOrderForm.addEventListener('submit', async event => {
            event.preventDefault();
            specialOrderError.hidden = true;
            specialOrderSuccess.hidden = true;
            if (!specialOrderForm.reportValidity()) return;
            if (!api.isAuthenticated()) {
                saveSpecialOrderDraft();
                specialOrderAuthNote.hidden = false;
                specialOrderAuthNote.scrollIntoView({ behavior: 'smooth', block: 'center' });
                document.getElementById('special-order-sign-in').focus();
                return;
            }

            const values = Object.fromEntries(new FormData(specialOrderForm).entries());
            const budgetAmount = values.budget_amount ? Number(values.budget_amount) : null;
            const payload = {
                ...values,
                quantity: Number(values.quantity),
                destination_country_code: String(values.destination_country_code || '').toLowerCase(),
                budget_amount: budgetAmount,
                budget_basis: budgetAmount ? values.budget_basis : null,
                budget_currency: budgetAmount ? values.budget_currency : null,
            };
            const submit = document.getElementById('special-order-submit');
            submit.disabled = true;
            submit.innerHTML = '<i data-lucide="loader-circle" aria-hidden="true"></i>Sending request…';
            if (window.lucide) lucide.createIcons();

            try {
                const response = await api.createSpecialOrder(payload);
                const thread = response?.data || {};
                specialOrderSuccess.innerHTML = `${specialOrderEsc(response?.message || 'Your request was received.')} <a href="{{ url('/messages') }}?type=special_order">Open your request thread${thread.id ? ` #${specialOrderEsc(thread.id)}` : ''}</a>.`;
                specialOrderSuccess.hidden = false;
                specialOrderForm.reset();
                document.getElementById('budget-basis').disabled = true;
                document.getElementById('budget-currency').disabled = true;
                document.getElementById('submission-key').value = specialOrderUuid();
                sessionStorage.removeItem(specialOrderDraftKey);
                window.scrollTo({ top: 0, behavior: 'smooth' });
            } catch (error) {
                specialOrderError.textContent = error.message || 'We could not send the request. Please review the form and try again.';
                specialOrderError.hidden = false;
            } finally {
                submit.disabled = false;
                submit.innerHTML = '<i data-lucide="send" aria-hidden="true"></i>Submit Special Order';
                if (window.lucide) lucide.createIcons();
            }
        });

        populateDestinationCountries();
        populateProductCategories().then(restoreSpecialOrderDraft);
        prefillBuyerDetails();
        window.addEventListener('Trady:currencies-loaded', populateDestinationCountries);
        if (window.lucide) lucide.createIcons();
    </script>
</body>
</html>
