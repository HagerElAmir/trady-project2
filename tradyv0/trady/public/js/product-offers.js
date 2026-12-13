/* Shared buyer-facing supplier-offer and availability presentation. */
(function () {
    const positive = value => {
        const number = Number(value);
        return Number.isFinite(number) && number > 0;
    };

    const escapeHtml = value => String(value ?? '').replace(/[&<>"']/g, character => ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;',
    }[character]));

    function supplierFor(product, type) {
        return type === 'factory' ? product?.factory : product?.seller;
    }

    function hasOffer(product, type) {
        if (!product || product._homeDemo || product.is_demo || !['factory', 'supplier'].includes(type)) return false;

        const declaredType = product.price_type;
        if ((declaredType === 'factory' && type !== 'factory') || (declaredType === 'supplier' && type !== 'supplier')) return false;

        const supplier = supplierFor(product, type);
        if (!supplier?.id || supplier.is_demo) return false;

        const basePrice = type === 'factory'
            ? product.factory_price
            : (product.seller_price ?? (declaredType === 'supplier' ? product.price : null));
        if (positive(basePrice)) return true;

        const tiers = Array.isArray(product.pricing_tiers)
            ? product.pricing_tiers
            : Array.isArray(product.all_pricing_tiers)
                ? product.all_pricing_tiers
                : [];
        return tiers.some(tier => tier?.is_active !== false && positive(type === 'factory' ? tier.factory_price_usd : tier.seller_price_usd));
    }

    function types(product) {
        return ['factory', 'supplier'].filter(type => hasOffer(product, type));
    }

    function availabilityFor(product, type) {
        return supplierFor(product, type)?.sales_availability || null;
    }

    function visualLabel(product, type, availability) {
        if (type === 'factory') {
            return availability.can_order ? 'Factory – Open for Orders' : availability.state === 'admin_restricted' ? 'Factory – Admin restricted' : 'Factory – Not taking orders';
        }

        return availability.can_order ? 'TradyB Store · Available' : availability.state === 'admin_restricted' ? 'TradyB Store · Admin restricted' : 'TradyB Store · Sales closed';
    }

    function statusClass(type, availability) {
        if (!availability.can_order) return 'product-offer-ribbon--closed';
        return type === 'factory' ? 'product-offer-ribbon--factory-open' : 'product-offer-ribbon--store-open';
    }

    function href(product, type = null, basePath = '/product') {
        const url = new URL(basePath, window.location.origin);
        if (product?.id != null) url.searchParams.set('id', String(product.id));

        if (type === 'factory' || type === 'supplier') {
            const supplier = supplierFor(product, type);
            url.searchParams.set('price_type', type);
            if (supplier?.id != null) url.searchParams.set('supplier_id', String(supplier.id));
        }

        return `${url.pathname}${url.search}`;
    }

    function ribbons(product) {
        const items = types(product).map(type => {
            const availability = availabilityFor(product, type);
            if (!availability || typeof availability.can_order !== 'boolean') return '';
            const supplierName = type === 'factory' ? (supplierFor(product, type)?.name || 'Factory') : 'TradyB Store';
            const position = type === 'factory' ? 'product-offer-ribbon--factory' : 'product-offer-ribbon--store';
            const label = visualLabel(product, type, availability);
            const title = `${supplierName}: ${availability.label || label}. ${availability.message || ''}`.trim();

            return `<span class="product-offer-ribbon ${position} ${statusClass(type, availability)}" title="${escapeHtml(title)}" aria-label="${escapeHtml(title)}">${escapeHtml(label)}</span>`;
        }).filter(Boolean);

        return items.length ? `<div class="product-offer-ribbons" aria-label="Supplier order availability">${items.join('')}</div>` : '';
    }

    function inlineStatuses(product) {
        const items = types(product).map(type => {
            const availability = availabilityFor(product, type);
            if (!availability || typeof availability.can_order !== 'boolean') return '';
            const label = visualLabel(product, type, availability);
            const supplierName = type === 'factory' ? (supplierFor(product, type)?.name || 'Factory') : 'TradyB Store';
            const title = `${supplierName}: ${availability.label || label}. ${availability.message || ''}`.trim();
            return `<span class="product-offer-inline-status ${statusClass(type, availability)}" title="${escapeHtml(title)}">${escapeHtml(label)}</span>`;
        }).filter(Boolean);

        return items.length ? `<div class="product-offer-inline-statuses" aria-label="Supplier order availability">${items.join('')}</div>` : '';
    }

    window.TradyProductOffers = Object.freeze({
        hasOffer,
        types,
        supplierFor,
        href,
        availabilityFor,
        ribbons,
        inlineStatuses,
    });
})();
