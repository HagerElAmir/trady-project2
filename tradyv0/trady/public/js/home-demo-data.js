/*
 * Local visual fixtures for the TradyB homepage.
 * This file is included by the Blade view only in APP_ENV=local and the
 * runtime checks localhost again before exposing any fixtures.
 * Nothing in this module is sent to or written through the marketplace API.
 */
(function () {
    const localHosts = new Set(['localhost', '127.0.0.1', '::1']);
    if (!localHosts.has(window.location.hostname)) return;

    const image = name => `/imgs/home-demo/${name}.webp`;
    const makeTiers = (productId, factoryPrice, sellerPrice, moq) => [
        {
            id: `${productId}-tier-1`, product_id: productId,
            tier_label: `${moq}-${moq * 4} units`, min_qty: moq, max_qty: moq * 4,
            moq, factory_price_usd: factoryPrice, seller_price_usd: sellerPrice,
            is_active: true, sort_order: 1,
        },
        {
            id: `${productId}-tier-2`, product_id: productId,
            tier_label: `${moq * 5}+ units`, min_qty: moq * 5, max_qty: null,
            moq: moq * 2,
            factory_price_usd: factoryPrice ? (Number(factoryPrice) * 0.92).toFixed(2) : null,
            seller_price_usd: sellerPrice ? (Number(sellerPrice) * 0.92).toFixed(2) : null,
            is_active: true, sort_order: 2,
        },
    ];

    const factories = {
        textile: { id: 'demo-factory-textile', name: 'Cairo Loom House', description: 'Small-batch apparel and woven essentials.', address: 'Cairo, Egypt', logo: image('factory-profile'), is_active: true, is_verified: false, is_demo: true },
        home: { id: 'demo-factory-home', name: 'Cedarline Tableworks', description: 'Ceramic tabletop and homeware collections.', address: 'Alexandria, Egypt', logo: image('factory-profile'), is_active: true, is_verified: false, is_demo: true },
        industrial: { id: 'demo-factory-industrial', name: 'Delta Tooling Works', description: 'Workshop tools and light industrial equipment.', address: 'Giza, Egypt', logo: image('industrial-factory'), is_active: true, is_verified: false, is_demo: true },
        beauty: { id: 'demo-factory-beauty', name: 'Nile Botanicals Studio', description: 'Botanical personal-care products and gift sets.', address: 'Cairo, Egypt', logo: image('skincare'), is_active: true, is_verified: false, is_demo: true },
        food: { id: 'demo-factory-food', name: 'Blue Nile Roasters', description: 'Specialty coffee and small-batch pantry goods.', address: 'Aswan, Egypt', logo: image('coffee'), is_active: true, is_verified: false, is_demo: true },
        electronics: { id: 'demo-factory-electronics', name: 'Nahar Electronics Assembly', description: 'Charging accessories and consumer electronics.', address: '6th of October City, Egypt', logo: image('electronics-accessory'), is_active: true, is_verified: false, is_demo: true },
    };

    const sellers = {
        textile: { id: 'demo-seller-textile', name: 'Thread & Field Store', description: 'Everyday apparel from independent makers.', address: 'Cairo, Egypt', logo: image('seller-store'), is_active: true, is_verified: false, is_demo: true },
        home: { id: 'demo-seller-home', name: 'Home Table Collective', description: 'Thoughtful tableware and living pieces.', address: 'Alexandria, Egypt', logo: image('home-living'), is_active: true, is_verified: false, is_demo: true },
        industrial: { id: 'demo-seller-industrial', name: 'Workshop Supply Co.', description: 'Practical equipment for professional workshops.', address: 'Giza, Egypt', logo: image('industrial-equipment'), is_active: true, is_verified: false, is_demo: true },
        beauty: { id: 'demo-seller-beauty', name: 'Botanical Shelf', description: 'Personal care and skincare for independent retailers.', address: 'Cairo, Egypt', logo: image('skincare'), is_active: true, is_verified: false, is_demo: true },
        food: { id: 'demo-seller-food', name: 'Roast & Pantry', description: 'Coffee and specialty pantry selections.', address: 'Aswan, Egypt', logo: image('coffee'), is_active: true, is_verified: false, is_demo: true },
        electronics: { id: 'demo-seller-electronics', name: 'Everyday Tech Market', description: 'Useful electronics and charging essentials.', address: 'Cairo, Egypt', logo: image('seller-store'), is_active: true, is_verified: false, is_demo: true },
    };

    const makeProduct = (record, options = {}) => {
        const id = `demo-${record.key}`;
        const category = { id: `demo-category-${record.category}`, name: record.categoryName, slug: record.category, icon: record.icon || 'package', is_demo: true };
        const factory = record.factory ? { ...factories[record.factory] } : null;
        const seller = record.seller ? { ...sellers[record.seller] } : null;
        const product = {
            id, name: record.name, slug: id, description: record.description,
            image: image(record.image), images: [image(record.image)],
            price: record.factoryPrice || record.sellerPrice,
            factory_price: record.factoryPrice, seller_price: record.sellerPrice,
            price_type: record.factoryPrice && record.sellerPrice ? 'both' : (record.factoryPrice ? 'factory' : 'supplier'),
            moq: record.moq, min_order_quantity: record.moq,
            category_id: category.id, category, factory_id: factory?.id || null, seller_id: seller?.id || null,
            factory, seller,
            is_featured: Boolean(record.featured), is_bestseller: Boolean(record.bestseller),
            is_active: true, created_at: record.createdAt,
            pricing_tiers: makeTiers(id, record.factoryPrice, record.sellerPrice, record.moq),
            _homeDemo: true, _homeDemoLabel: 'Demo listing',
        };
        return { ...product, ...options };
    };

    const products = [
        makeProduct({ key: 'cotton-overshirt', name: 'Organic Cotton Overshirt', category: 'fashion', categoryName: 'Fashion', icon: 'shirt', description: 'A durable midweight overshirt for workwear and everyday retail.', image: 'apparel', factory: 'textile', seller: 'textile', factoryPrice: '16.50', sellerPrice: '24.90', moq: 60, featured: true, bestseller: false, createdAt: '2026-11-28T10:00:00Z' }),
        makeProduct({ key: 'stoneware-set', name: 'Speckled Stoneware Table Set', category: 'home-garden', categoryName: 'Home & Garden', icon: 'lamp-desk', description: 'A coordinated stoneware set finished in a warm neutral glaze.', image: 'home-ceramics', factory: 'home', seller: 'home', factoryPrice: '12.80', sellerPrice: '18.40', moq: 36, featured: true, bestseller: true, createdAt: '2026-11-27T10:00:00Z' }),
        makeProduct({ key: 'precision-tool-kit', name: 'Precision Workshop Tool Kit', category: 'industrial-supplies', categoryName: 'Industrial Supplies', icon: 'wrench', description: 'A compact tool assortment for repair benches and small workshops.', image: 'industrial-equipment', factory: 'industrial', seller: 'industrial', factoryPrice: '32.00', sellerPrice: null, moq: 24, featured: true, bestseller: false, createdAt: '2026-11-26T10:00:00Z' }),
        makeProduct({ key: 'botanical-care-set', name: 'Botanical Daily Care Set', category: 'beauty-personal-care', categoryName: 'Beauty & Personal Care', icon: 'sparkles', description: 'A gentle cleanser and care set for personal-care shelves.', image: 'skincare', factory: 'beauty', seller: 'beauty', factoryPrice: null, sellerPrice: '18.75', moq: 48, featured: false, bestseller: true, createdAt: '2026-11-25T10:00:00Z' }),
        makeProduct({ key: 'single-origin-coffee', name: 'Single-Origin Roast, 1 kg', category: 'food-beverages', categoryName: 'Food & Beverages', icon: 'coffee', description: 'A medium-roast whole-bean coffee for cafés and specialty shelves.', image: 'coffee', factory: 'food', seller: 'food', factoryPrice: '11.20', sellerPrice: '15.90', moq: 30, featured: false, bestseller: true, createdAt: '2026-11-24T10:00:00Z' }),
        makeProduct({ key: 'gan-charger', name: '65 W GaN USB-C Charger', category: 'electronics', categoryName: 'Electronics', icon: 'cpu', description: 'A compact fast charger for the modern travel and desk-accessory range.', image: 'electronics-accessory', factory: 'electronics', seller: 'electronics', factoryPrice: '13.40', sellerPrice: '19.20', moq: 50, featured: true, bestseller: true, createdAt: '2026-11-23T10:00:00Z' }),
        makeProduct({ key: 'canvas-tote', name: 'Heavyweight Canvas Market Tote', category: 'fashion', categoryName: 'Fashion', icon: 'shopping-bag', description: 'A reusable cotton-canvas tote designed for everyday retail.', image: 'fashion-rack', factory: 'textile', seller: 'textile', factoryPrice: '4.10', sellerPrice: '7.80', moq: 100, featured: false, bestseller: false, createdAt: '2026-11-22T10:00:00Z' }),
        makeProduct({ key: 'usb-c-cable-pack', name: 'Braided USB-C Cable, 3-Pack', category: 'electronics', categoryName: 'Electronics', icon: 'cpu', description: 'A braided cable assortment for device-accessory retailers.', image: 'electronics-accessory', factory: 'electronics', seller: 'electronics', factoryPrice: '5.25', sellerPrice: '8.90', moq: 80, featured: false, bestseller: true, createdAt: '2026-11-21T10:00:00Z' }),
    ];

    window.TradyHomeDemoData = Object.freeze({
        localOnly: true,
        announcements: [
            'New Arrivals — Discover the Latest Products.',
            'Get Special Prices on Bulk Orders.',
            'Explore Products Directly from Factories.',
            'Discover New Suppliers on TradyB.',
            'Special Deals Available This Week.',
        ],
        categoryImages: {
            electronics: image('headphones'), fashion: image('fashion-rack'),
            'home-garden': image('home-living'), 'home-living': image('home-living'),
            sports: image('running-shoes'), books: image('books'), other: image('general-supplies'),
            'industrial-supplies': image('industrial-factory'),
            'beauty-personal-care': image('skincare'), 'food-beverages': image('coffee'),
        },
        productImages: {
            'wireless headphones': image('headphones'), 'smart watch': image('smartwatch'),
            'running shoes': image('running-shoes'), 'usb type-c cable': image('electronics-accessory'),
            'aluminum laptop stand': image('laptop-workspace'),
        },
        categories: [
            { id: 'demo-category-electronics', slug: 'electronics', name: 'Electronics', icon: 'cpu', products_count: 2, is_demo: true },
            { id: 'demo-category-fashion', slug: 'fashion', name: 'Fashion', icon: 'shirt', products_count: 2, is_demo: true },
            { id: 'demo-category-home-garden', slug: 'home-garden', name: 'Home & Garden', icon: 'lamp-desk', products_count: 1, is_demo: true },
            { id: 'demo-category-industrial-supplies', slug: 'industrial-supplies', name: 'Industrial Supplies', icon: 'wrench', products_count: 1, is_demo: true },
            { id: 'demo-category-beauty-personal-care', slug: 'beauty-personal-care', name: 'Beauty & Personal Care', icon: 'sparkles', products_count: 1, is_demo: true },
            { id: 'demo-category-food-beverages', slug: 'food-beverages', name: 'Food & Beverages', icon: 'coffee', products_count: 1, is_demo: true },
        ],
        products,
    });
})();
