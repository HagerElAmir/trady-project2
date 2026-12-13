@php
    $isFactory = $profileKind === 'factory';
    $publicName = $isFactory ? ($supplier?->name ?? 'Factory profile') : 'TradyB Store';
    $title = $isFactory ? $publicName . ' | Factory Profile' : 'TradyB Store | Store Profile';
    $categories = $products->pluck('category.name')->filter()->unique()->values();
    $storedLogo = $supplier?->logo;
    $profileAvailability = $supplier?->sales_availability;
    $logoUrl = $storedLogo
        ? (\Illuminate\Support\Str::startsWith($storedLogo, ['http://', 'https://', '/']) ? $storedLogo : asset('storage/' . ltrim($storedLogo, '/')))
        : null;
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="{{ $isFactory ? 'Factory profile and product offers on TradyB.' : 'TradyB Store profile and product offers on TradyB.' }}">
    <title>{{ $title }} — TradyB</title>
    <link rel="stylesheet" href="{{ asset('css/index.css') }}">
    <link rel="stylesheet" href="{{ asset('css/trady.css') }}">
    <script src="{{ asset('js/currency.js') }}"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body data-page="supplier-profile" class="min-h-screen bg-[#F3F1E9] text-[#172822] dark:bg-gray-900 dark:text-white">
    <header class="supplier-profile-header">
        <a href="{{ url('/') }}" class="supplier-profile-brand" aria-label="TradyB home">TradyB<span>.</span></a>
        <nav aria-label="Marketplace">
            <a href="{{ url('/search') }}">Explore products</a>
            <a href="{{ url('/special-order') }}" class="supplier-profile-special-link">Special Order</a>
        </nav>
    </header>

    <main class="supplier-profile-main">
        <nav class="supplier-profile-breadcrumb" aria-label="Breadcrumb">
            <a href="{{ url('/') }}">Home</a><span aria-hidden="true">/</span>
            <a href="{{ url('/') }}#{{ $isFactory ? 'discover-factories' : 'discover-sellers' }}">{{ $isFactory ? 'Factories' : 'Stores' }}</a><span aria-hidden="true">/</span>
            <span>{{ $publicName }}</span>
        </nav>

        <section class="supplier-profile-hero {{ $demoId ? 'supplier-profile-hero--demo' : '' }}" id="supplier-profile-hero"
            @if($demoId) data-profile-demo-id="{{ $demoId }}" data-profile-kind="{{ $profileKind }}"
            @elseif($supplier) data-supplier-record-id="{{ $supplier->id }}" data-profile-kind="{{ $profileKind }}" @endif>
            <div class="supplier-profile-cover" id="supplier-profile-cover" aria-hidden="true"></div>
            <div class="supplier-profile-identity">
                <div class="supplier-profile-logo" id="supplier-profile-logo">
                    @if($logoUrl)
                        <img src="{{ $logoUrl }}" alt="{{ $publicName }} logo">
                    @else
                        <i data-lucide="{{ $isFactory ? 'factory' : 'store' }}" aria-hidden="true"></i>
                    @endif
                </div>
                <div class="supplier-profile-heading">
                    <p class="supplier-profile-eyebrow">{{ $isFactory ? 'Factory profile' : 'TradyB Store' }} @if($demoId)<span>Local demo</span>@endif</p>
                    <h1 id="supplier-profile-name">{{ $publicName }}</h1>
                    @if(is_array($profileAvailability))
                        <div class="supplier-profile-sales-status {{ ($profileAvailability['can_order'] ?? false) ? ($isFactory ? 'supplier-sales-status--factory-open' : 'supplier-sales-status--open') : 'supplier-sales-status--closed' }}" role="status">
                            <strong>{{ $profileAvailability['label'] ?? 'Supplier availability unavailable' }}</strong>
                            <span>{{ $profileAvailability['message'] ?? 'Availability could not be confirmed.' }}</span>
                        </div>
                    @endif
                    @if($supplier?->is_verified === true)
                        <span class="supplier-profile-verified"><i data-lucide="badge-check" aria-hidden="true"></i>Verified supplier</span>
                    @endif
                    <p class="supplier-profile-location" id="supplier-profile-location">
                        @if($supplier?->address)<i data-lucide="map-pin" aria-hidden="true"></i>{{ $supplier->address }}@endif
                    </p>
                </div>
            </div>
            @if($demoId)
                <span class="supplier-profile-demo-note">Visual preview only · not a live supplier record</span>
            @endif
        </section>

        <section class="supplier-profile-about" aria-labelledby="supplier-profile-about-title">
            <div>
                <p class="supplier-profile-eyebrow">{{ $isFactory ? 'Meet the source' : 'About the store' }}</p>
                <h2 id="supplier-profile-about-title">{{ $isFactory ? 'About this factory' : 'About TradyB Store' }}</h2>
                <p id="supplier-profile-description">{{ $supplier?->description ?: ($demoId ? 'Loading local profile preview…' : 'No public description has been added yet.') }}</p>
            </div>
            <div class="supplier-profile-facts" id="supplier-profile-facts">
                <span><i data-lucide="{{ $isFactory ? 'factory' : 'store' }}" aria-hidden="true"></i>{{ $isFactory ? 'Manufacturing partner' : 'Marketplace store' }}</span>
                @if($supplier?->address)<span><i data-lucide="map-pin" aria-hidden="true"></i>{{ $supplier->address }}</span>@endif
                @if($supplier?->is_verified === true)<span class="supplier-profile-verified"><i data-lucide="badge-check" aria-hidden="true"></i>Verified supplier</span>@endif
            </div>
        </section>

        <section class="supplier-profile-categories" aria-labelledby="supplier-profile-categories-title">
            <div class="supplier-profile-section-heading">
                <div><p class="supplier-profile-eyebrow">{{ $isFactory ? 'Manufacturing categories' : 'Store categories' }}</p><h2 id="supplier-profile-categories-title">Product categories</h2></div>
            </div>
            <div class="supplier-profile-category-list" id="supplier-profile-category-list">
                @forelse($categories as $category)<span>{{ $category }}</span>@empty
                    @if(!$demoId)<p class="supplier-profile-muted">Categories will appear here when products are listed.</p>@endif
                @endforelse
            </div>
        </section>

        <section class="supplier-profile-products" aria-labelledby="supplier-profile-products-title">
            <div class="supplier-profile-section-heading">
                <div><p class="supplier-profile-eyebrow">{{ $isFactory ? 'Products manufactured' : 'Available in store' }}</p><h2 id="supplier-profile-products-title">Products &amp; offers</h2></div>
                <span id="supplier-profile-product-count" class="supplier-profile-count">{{ $demoId ? 'Loading preview listings…' : $products->count() . ' ' . Str::plural('product', $products->count()) }}</span>
            </div>
            <div class="supplier-profile-product-grid" id="supplier-profile-products">
                @foreach($products as $product)
                    @php
                        $productImage = $product->image;
                        if (!$productImage && is_array($product->images)) {
                            $firstImage = collect($product->images)->first();
                            $productImage = is_array($firstImage) ? ($firstImage['url'] ?? null) : $firstImage;
                        }
                        $productImage = $productImage
                            ? (\Illuminate\Support\Str::startsWith($productImage, ['http://', 'https://', '/']) ? $productImage : asset('storage/' . ltrim($productImage, '/')))
                            : null;
                    @endphp
                    <article class="supplier-profile-product-card">
                        <a class="supplier-profile-product-media" href="{{ url('/product') }}?id={{ $product->id }}&amp;price_type={{ $isFactory ? 'factory' : 'supplier' }}&amp;supplier_id={{ $isFactory ? $product->factory_id : $product->seller_id }}" aria-label="View {{ $product->name }}">
                            @if($productImage)<img src="{{ $productImage }}" alt="{{ $product->name }}" loading="lazy">@else<i data-lucide="package" aria-hidden="true"></i>@endif
                            @if($product->hasSupplierOffer('factory') && is_array($product->factory?->sales_availability))
                                @php($factoryAvailability = $product->factory->sales_availability)
                                <span class="product-offer-ribbon product-offer-ribbon--factory {{ ($factoryAvailability['can_order'] ?? false) ? 'product-offer-ribbon--factory-open' : 'product-offer-ribbon--closed' }}">Factory · {{ $factoryAvailability['label'] ?? 'Status unavailable' }}</span>
                            @endif
                            @if($product->hasSupplierOffer('supplier') && is_array($product->seller?->sales_availability))
                                @php($storeAvailability = $product->seller->sales_availability)
                                <span class="product-offer-ribbon product-offer-ribbon--store {{ ($storeAvailability['can_order'] ?? false) ? 'product-offer-ribbon--store-open' : 'product-offer-ribbon--closed' }}">TradyB Store · {{ $storeAvailability['label'] ?? 'Status unavailable' }}</span>
                            @endif
                            @if($product->moq)<span class="supplier-profile-moq">MOQ {{ number_format($product->moq) }}</span>@endif
                        </a>
                        <div class="supplier-profile-product-body">
                            <span class="supplier-profile-product-category">{{ $product->category?->name ?: 'Marketplace product' }}</span>
                            <h3><a href="{{ url('/product') }}?id={{ $product->id }}">{{ $product->name }}</a></h3>
                            <p>{{ \Illuminate\Support\Str::limit($product->description ?: 'View the product page for details and available terms.', 105) }}</p>
                            <div class="supplier-profile-prices">
                                @if($isFactory && $product->factory_price)<span>Factory<strong class="currency-price" data-usd="{{ $product->factory_price }}"></strong></span>@endif
                                @if(!$isFactory && $product->seller_price)<span>TradyB Store<strong class="currency-price" data-usd="{{ $product->seller_price }}"></strong></span>@endif
                                @if($product->pricingTiers->isNotEmpty())<span>{{ $product->pricingTiers->count() }} quantity {{ \Illuminate\Support\Str::plural('tier', $product->pricingTiers->count()) }}</span>@endif
                            </div>
                            <a class="supplier-profile-product-link" href="{{ url('/product') }}?id={{ $product->id }}&amp;price_type={{ $isFactory ? 'factory' : 'supplier' }}&amp;supplier_id={{ $isFactory ? $product->factory_id : $product->seller_id }}">View product &amp; offer <i data-lucide="arrow-up-right" aria-hidden="true"></i></a>
                        </div>
                    </article>
                @endforeach
                @if(!$demoId && $products->isEmpty())
                    <p class="supplier-profile-empty">There are no active products listed for this profile yet.</p>
                @endif
            </div>
        </section>

        <section class="supplier-profile-inquiry" aria-labelledby="supplier-profile-inquiry-title">
            <div><p class="supplier-profile-eyebrow">Need something specific?</p><h2 id="supplier-profile-inquiry-title">Ask the TradyB team about sourcing</h2><p>Send a special order request to the existing review inbox. This does not contact the supplier directly.</p></div>
            <a href="{{ url('/special-order') }}" class="supplier-profile-inquiry-button">Start a Special Order <i data-lucide="arrow-up-right" aria-hidden="true"></i></a>
        </section>
    </main>

    <footer class="supplier-profile-footer"><a href="{{ url('/') }}">TradyB<span>.</span></a><span>Wholesale and retail sourcing</span></footer>
    <script src="{{ asset('js/api.js') }}"></script>
    <script src="{{ asset('js/product-offers.js') }}"></script>
    @if(app()->environment('local'))<script src="{{ asset('js/home-demo-data.js') }}"></script>@endif
    <script>
        const profileRoot = document.getElementById('supplier-profile-hero');
        const profileDemoId = profileRoot?.dataset.profileDemoId;
        const profileKind = profileRoot?.dataset.profileKind;
        const profileEscape = value => String(value ?? '').replace(/[&<>"']/g, char => ({ '&':'&amp;', '<':'&lt;', '>':'&gt;', '"':'&quot;', "'":'&#039;' }[char]));
        const profileImageUrl = value => {
            if (!value) return '';
            if (/^(https?:|data:|\/)/i.test(value)) return value;
            return `/storage/${String(value).replace(/^\/+/, '')}`;
        };
        const profilePrice = value => window.TradyCurrency?.formatDualPrice(value) || `$${Number(value || 0).toFixed(2)}`;

        function renderDemoSupplierProfile() {
            const demo = window.TradyHomeDemoData;
            if (!demo || !profileDemoId) return;
            const key = profileKind === 'factory' ? 'factory' : 'seller';
            const products = demo.products.filter(product => product[key]?.id === profileDemoId);
            const supplier = products[0]?.[key];
            if (!supplier) return;

            const title = profileKind === 'factory' ? supplier.name : 'TradyB Store';
            document.getElementById('supplier-profile-name').textContent = title;
            document.getElementById('supplier-profile-description').textContent = supplier.description || 'Marketplace supplier profile.';
            const location = document.getElementById('supplier-profile-location');
            location.innerHTML = supplier.address ? `<i data-lucide="map-pin" aria-hidden="true"></i>${profileEscape(supplier.address)}` : '';
            const logo = profileImageUrl(supplier.logo);
            document.getElementById('supplier-profile-logo').innerHTML = logo
                ? `<img src="${profileEscape(logo)}" alt="${profileEscape(title)} logo">`
                : `<i data-lucide="${profileKind === 'factory' ? 'factory' : 'store'}" aria-hidden="true"></i>`;
            const cover = profileKind === 'factory' ? '/imgs/home-demo/industrial-factory.webp' : '/imgs/home-demo/seller-store.webp';
            document.getElementById('supplier-profile-cover').style.backgroundImage = `linear-gradient(90deg, rgba(15,51,41,.16), rgba(15,51,41,.04)), url("${cover}")`;

            const categoryNames = [...new Set(products.map(product => product.category?.name).filter(Boolean))];
            document.getElementById('supplier-profile-category-list').innerHTML = categoryNames.length
                ? categoryNames.map(name => `<span>${profileEscape(name)}</span>`).join('')
                : '<p class="supplier-profile-muted">Categories will appear here when products are listed.</p>';
            document.getElementById('supplier-profile-product-count').textContent = `${products.length} demo ${products.length === 1 ? 'listing' : 'listings'}`;
            document.getElementById('supplier-profile-products-title').textContent = 'Demo products & offers';
            document.getElementById('supplier-profile-products').innerHTML = products.map(product => `
                <article class="supplier-profile-product-card supplier-profile-product-card--demo">
                    <a class="supplier-profile-product-media" href="{{ url('/') }}#featured-products" aria-label="Preview ${profileEscape(product.name)}">
                        <img src="${profileEscape(profileImageUrl(product.image))}" alt="${profileEscape(product.name)}" loading="lazy">
                        <span class="supplier-profile-moq">MOQ ${Number(product.moq || 0).toLocaleString()}</span><b class="supplier-profile-demo-photo">Demo listing</b>
                    </a>
                    <div class="supplier-profile-product-body">
                        <span class="supplier-profile-product-category">${profileEscape(product.category?.name || 'Marketplace product')}</span>
                        <h3>${profileEscape(product.name)}</h3>
                        <p>${profileEscape(product.description || '')}</p>
                        <div class="supplier-profile-prices">
                            ${product.factory_price ? `<span>Factory<strong>${profileEscape(profilePrice(product.factory_price))}</strong></span>` : ''}
                            ${product.seller_price ? `<span>TradyB Store<strong>${profileEscape(profilePrice(product.seller_price))}</strong></span>` : ''}
                            <span>${(product.pricing_tiers || []).length} quantity ${(product.pricing_tiers || []).length === 1 ? 'tier' : 'tiers'}</span>
                        </div>
                        <a class="supplier-profile-product-link" href="{{ url('/') }}#featured-products">Preview listing <i data-lucide="arrow-up-right" aria-hidden="true"></i></a>
                    </div>
                </article>`).join('');
            if (window.lucide) lucide.createIcons();
        }

        function formatProfilePrices() {
            document.querySelectorAll('.currency-price').forEach(node => {
                node.textContent = profilePrice(node.dataset.usd);
            });
        }

        renderDemoSupplierProfile();
        formatProfilePrices();
        window.addEventListener('Trady:currency-change', formatProfilePrices);
        if (window.lucide) lucide.createIcons();
    </script>
</body>
</html>
