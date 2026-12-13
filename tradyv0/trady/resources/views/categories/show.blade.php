<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Category - TradyB</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="{{ asset('css/index.css') }}">
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="{{ asset('js/api.js') }}"></script>
    <script src="{{ asset('js/currency.js') }}"></script>
    <script src="{{ asset('js/product-offers.js') }}"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700&family=Inter:wght@300;400;500;600;700&family=Space+Grotesk:wght@500;600;700&family=Inter:wght@300;400;500;600;700&family=Cairo:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script>
        tailwind.config = { darkMode: 'class' };
    </script>
    <style>
        body {
            background-color: #F3F1E9;
            font-family: 'Inter', sans-serif;
        }

        .dark body {
            background-color: #172822;
        }

        .mobile-container { margin: 0 auto; background-color: #F3F1E9; min-height: 100vh; }

        .no-scroll {
            overflow: hidden;
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/Trady.css') }}">
</head>

<body data-page="category" class="flex justify-center">
    <nav id="side-menuDesktop"
        class="absolute md:fixed top-0 left-0 w-3/4 max-w-xs md:w-64 bg-white shadow-l z-50 transform -translate-x-full md:translate-x-0 transition-transform duration-300 ease-in-out dark:bg-gray-800 dark:border-r dark:border-gray-700 flex flex-col flex-shrink-0">
        <div class="flex justify-between items-center p-4 border-b dark:border-gray-700">
            <h1 class="text-3xl pl-2 font-bold text-[#174B3C] dark:text-teal-300 mb-1 pt-1 font-display">TradyB<span class="text-[#66752A]">.</span></h1>
        </div>
        <div class="p-4 overflow-y-auto flex-grow custom-scrollbar">
            <div class="hidden md:block mb-6">
                <h3 class="px-2 mb-2 text-xs font-semibold text-gray-400 uppercase tracking-wider">Navigation</h3>
                <ul class="space-y-1">
                    <li><a href="{{ url('/') }}" class="flex items-center p-2 text-gray-700 hover:bg-teal-50 hover:text-[#174B3C] rounded-xl dark:text-gray-200 dark:hover:bg-gray-700 transition-colors"><i data-lucide="home" class="w-5 h-5 mr-3 text-gray-500 dark:text-gray-400"></i>Home</a></li>
                    <li><a href="{{ url('/notifications') }}" class="flex items-center p-2 text-gray-700 hover:bg-teal-50 hover:text-[#174B3C] rounded-xl dark:text-gray-200 dark:hover:bg-gray-700 transition-colors"><i data-lucide="bell" class="w-5 h-5 mr-3 text-gray-500 dark:text-gray-400"></i>Notifications <span data-notification-badge class="hidden ml-auto min-w-5 h-5 px-1.5 text-[10px] font-bold leading-5 text-center text-white bg-[#174B3C] rounded-full"></span></a></li>
                    <li><a href="{{ url('/orders') }}" class="flex items-center p-2 text-gray-700 hover:bg-teal-50 hover:text-[#174B3C] rounded-xl dark:text-gray-200 dark:hover:bg-gray-700 transition-colors"><i data-lucide="clipboard-list" class="w-5 h-5 mr-3 text-gray-500 dark:text-gray-400"></i>Orders</a></li>
                    <li><a href="{{ url('/messages') }}" class="flex items-center p-2 text-gray-700 hover:bg-teal-50 hover:text-[#174B3C] rounded-xl dark:text-gray-200 dark:hover:bg-gray-700 transition-colors"><i data-lucide="message-square" class="w-5 h-5 mr-3 text-gray-500 dark:text-gray-400"></i>Messages</a></li>
                    <li id="login-btn-desktop"><a href="{{ url('/') }}" class="flex items-center p-2 text-gray-700 hover:bg-teal-50 hover:text-[#174B3C] rounded-xl dark:text-gray-200 dark:hover:bg-gray-700 transition-colors"><i data-lucide="user" class="w-5 h-5 mr-3 text-gray-500 dark:text-gray-400"></i>Login</a></li>
                    <li id="logout-btn-desktop" class="hidden">
                        <div class="flex flex-col">
                            <div class="flex items-center p-2 text-[#174B3C] dark:text-teal-300"><i data-lucide="user-check" class="w-5 h-5 mr-3"></i><span id="user-name-display">Logged in</span></div>
                            <a href="#" id="role-panel-link-desktop" class="hidden items-center p-2 text-gray-700 hover:bg-gray-100 rounded-lg dark:text-gray-200 dark:hover:bg-gray-700 ml-6"><i data-lucide="layout-dashboard" class="w-5 h-5 mr-3 text-gray-500 dark:text-gray-400"></i><span>Panel</span></a>
                            <a href="#" onclick="handleCategoryLogout(); return false;" class="flex items-center p-2 text-gray-700 hover:bg-gray-100 rounded-lg dark:text-gray-200 dark:hover:bg-gray-700 ml-6"><i data-lucide="log-out" class="w-5 h-5 mr-3 text-gray-500 dark:text-gray-400"></i>Logout</a>
                        </div>
                    </li>
                </ul>
            </div>
            <div>
                <h3 class="px-2 mb-2 text-xs font-semibold text-gray-400 uppercase tracking-wider">Settings</h3>
                <ul class="space-y-1">
                    <li><a href="{{ url('/messages') }}?type=technical_support&openChat=true" class="flex items-center p-2 text-gray-700 hover:bg-teal-50 hover:text-[#174B3C] rounded-xl dark:text-gray-200 dark:hover:bg-gray-700 transition-colors"><i data-lucide="wrench" class="w-5 h-5 mr-3 text-gray-500 dark:text-gray-400"></i>Technical Support</a></li>
                    <li class="flex items-center justify-between p-2 text-gray-700 dark:text-gray-200">
                        <div class="flex items-center"><i data-lucide="moon" class="w-5 h-5 mr-3 text-gray-500 dark:text-gray-400"></i>Dark Mode</div>
                        <label for="dark-mode-toggle-desktop" class="inline-flex relative items-center cursor-pointer"><input type="checkbox" id="dark-mode-toggle-desktop" class="dark-mode-toggle sr-only peer"><div class="w-11 h-6 bg-gray-200 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-[#174B3C]"></div></label>
                    </li>
                    <li><a href="{{ url('/tracking') }}" class="flex items-center p-2 text-gray-700 hover:bg-teal-50 hover:text-[#174B3C] rounded-xl dark:text-gray-200 dark:hover:bg-gray-700 transition-colors"><i data-lucide="package-search" class="w-5 h-5 mr-3 text-gray-500 dark:text-gray-400"></i>Track Orders</a></li>
                    <li><a href="#" onclick="showToast('Coming soon'); return false;" class="flex items-center p-2 text-gray-700 hover:bg-teal-50 hover:text-[#174B3C] rounded-xl dark:text-gray-200 dark:hover:bg-gray-700 transition-colors"><i data-lucide="bot" class="w-5 h-5 mr-3 text-gray-500 dark:text-gray-400"></i>Chat Bot</a></li>
                </ul>
                <div class="mt-4 pt-4 border-t dark:border-gray-700">
                    <a href="{{ url('/special-order') }}" class="flex items-center p-2 rounded-xl bg-gradient-to-r from-[#174B3C] to-[#36715D] text-white shadow-md">
                        <i data-lucide="sparkles" class="w-5 h-5 mr-3"></i>
                        <span class="font-bold">Special Order</span>
                    </a>
                </div>
            </div>
        </div>
    </nav>
    <div class="absolute md:relative top-0 left-0 w-3/4 max-w-xs md:w-64 bg-white shadow-l z-30 transform -translate-x-full md:translate-x-0 transition-transform duration-300 ease-in-out dark:bg-gray-800 dark:border-r dark:border-gray-700 flex flex-col flex-shrink-0"></div>

    <div class="mobile-container w-full relative pb-24 overflow-hidden dark:bg-[#172822]">
        <div id="side-menu" class="absolute top-0 left-0 h-full w-3/4 max-w-xs bg-white shadow-xl z-50 transform -translate-x-full transition-transform duration-300 ease-in-out dark:bg-gray-800 dark:border-r dark:border-gray-700">
            <div class="flex justify-between items-center p-4 border-b dark:border-gray-700">
                <h2 class="text-xl font-bold text-[#174B3C] dark:text-teal-300 font-display">Menu</h2>
                <button id="close-menu-btn"><i data-lucide="x" class="w-6 h-6 text-gray-600 dark:text-gray-300"></i></button>
            </div>
            <div class="p-4">
                <ul class="space-y-2">
                    <li><a href="{{ url('/') }}" class="flex items-center p-2 text-gray-700 hover:bg-teal-50 hover:text-[#174B3C] rounded-xl dark:text-gray-200 dark:hover:bg-gray-700 transition-colors"><i data-lucide="home" class="w-5 h-5 mr-3 text-gray-500 dark:text-gray-400"></i>Home</a></li>
                    <li><a href="{{ url('/notifications') }}" class="flex items-center p-2 text-gray-700 hover:bg-teal-50 hover:text-[#174B3C] rounded-xl dark:text-gray-200 dark:hover:bg-gray-700 transition-colors"><i data-lucide="bell" class="w-5 h-5 mr-3 text-gray-500 dark:text-gray-400"></i>Notifications <span data-notification-badge class="hidden ml-auto min-w-5 h-5 px-1.5 text-[10px] font-bold leading-5 text-center text-white bg-[#174B3C] rounded-full"></span></a></li>
                    <li><a href="{{ url('/orders') }}" class="flex items-center p-2 text-gray-700 hover:bg-teal-50 hover:text-[#174B3C] rounded-xl dark:text-gray-200 dark:hover:bg-gray-700 transition-colors"><i data-lucide="clipboard-list" class="w-5 h-5 mr-3 text-gray-500 dark:text-gray-400"></i>Orders</a></li>
                    <li><a href="{{ url('/messages') }}" class="flex items-center p-2 text-gray-700 hover:bg-teal-50 hover:text-[#174B3C] rounded-xl dark:text-gray-200 dark:hover:bg-gray-700 transition-colors"><i data-lucide="message-square" class="w-5 h-5 mr-3 text-gray-500 dark:text-gray-400"></i>Messages</a></li>
                    <li><a href="#" id="role-panel-link-mobile" class="hidden items-center p-2 text-gray-700 hover:bg-teal-50 hover:text-[#174B3C] rounded-xl dark:text-gray-200 dark:hover:bg-gray-700 transition-colors"><i data-lucide="layout-dashboard" class="w-5 h-5 mr-3 text-gray-500 dark:text-gray-400"></i><span>Panel</span></a></li>
                    <li><a href="{{ url('/messages') }}?type=technical_support&openChat=true" class="flex items-center p-2 text-gray-700 hover:bg-teal-50 hover:text-[#174B3C] rounded-xl dark:text-gray-200 dark:hover:bg-gray-700 transition-colors"><i data-lucide="wrench" class="w-5 h-5 mr-3 text-gray-500 dark:text-gray-400"></i>Technical Support</a></li>
                    <li class="flex items-center justify-between p-2 text-gray-700 dark:text-gray-200"><div class="flex items-center"><i data-lucide="moon" class="w-5 h-5 mr-3 text-gray-500 dark:text-gray-400"></i>Dark Mode</div><label for="dark-mode-toggle-mobile" class="inline-flex relative items-center cursor-pointer"><input type="checkbox" id="dark-mode-toggle-mobile" class="dark-mode-toggle sr-only peer"><div class="w-11 h-6 bg-gray-200 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-[#174B3C]"></div></label></li>
                    <li><a href="{{ url('/tracking') }}" class="flex items-center p-2 text-gray-700 hover:bg-teal-50 hover:text-[#174B3C] rounded-xl dark:text-gray-200 dark:hover:bg-gray-700 transition-colors"><i data-lucide="package-search" class="w-5 h-5 mr-3 text-gray-500 dark:text-gray-400"></i>Track Orders</a></li>
                </ul>
                <a href="{{ url('/special-order') }}" class="flex items-center p-3 mt-4 rounded-xl bg-gradient-to-r from-[#174B3C] to-[#36715D] text-white shadow-md"><i data-lucide="sparkles" class="w-5 h-5 mr-3"></i><span class="font-bold">Special Order</span></a>
            </div>
        </div>

        <div id="overlay" class="absolute inset-0 bg-black bg-opacity-40 z-40 hidden"></div>

        <header class="flex items-center justify-between p-3 bg-white/95 backdrop-blur-md border-b border-gray-100 sticky top-0 z-30 dark:bg-gray-900/95 dark:border-gray-700">
            <div class="w-full max-w-6xl mx-auto flex items-center gap-3">
                <button id="menu-btn" class="md:hidden p-2 -ml-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700"><i data-lucide="menu" class="w-6 h-6 text-gray-700 dark:text-gray-200"></i></button>
                <a href="{{ url('/') }}" class="md:hidden text-2xl font-bold text-[#174B3C] dark:text-teal-300 font-display">TradyB</a>
                <form action="{{ url('/search') }}" method="GET" id="search-form" class="relative flex-1">
                    <input id="search-input" name="q" type="search" placeholder="Search products..." class="w-full py-2 pl-10 pr-4 text-gray-700 bg-gray-100 border-2 border-transparent rounded-lg focus:outline-none focus:border-[#174B3C] focus:ring-2 focus:ring-[#174B3C]/20 focus:bg-white dark:bg-gray-700 dark:text-gray-200 dark:placeholder-gray-400">
                    <div class="absolute inset-y-0 left-0 flex items-center pl-3"><i data-lucide="search" class="w-5 h-5 text-gray-400"></i></div>
                </form>
                <a href="{{ url('/cart') }}" class="p-2 text-[#174B3C] dark:text-teal-300"><i data-lucide="shopping-cart" class="w-6 h-6"></i></a>
            </div>
        </header>

        <main class="max-w-6xl mx-auto p-3 md:p-5">
            <section id="category-header" class="mb-5 rounded-2xl bg-gradient-to-br from-[#174B3C] to-[#36715D] p-6 md:p-8 shadow-sm text-white overflow-hidden relative">
                <div class="absolute inset-0 opacity-10 bg-[radial-gradient(circle_at_top_right,#D7E875,transparent_60%)]"></div>
                <div class="relative flex items-start gap-5">
                    <div id="category-icon" class="w-16 h-16 md:w-20 md:h-20 rounded-2xl bg-white/15 backdrop-blur-sm border border-white/20 flex items-center justify-center overflow-hidden flex-shrink-0">
                        <i data-lucide="folder" class="w-8 h-8 text-white/80"></i>
                    </div>
                    <div class="min-w-0 flex-1">
                        <p class="text-xs font-semibold text-[#66752A] uppercase tracking-widest mb-1">Category</p>
                        <h1 id="category-title" class="text-2xl md:text-3xl font-bold text-white font-display">Loading category...</h1>
                        <p id="category-description" class="mt-2 text-sm text-teal-100"></p>
                        <div id="category-children" class="mt-3 flex flex-wrap gap-2"></div>
                        <p id="category-count" class="mt-2 text-xs text-teal-200/80"></p>
                    </div>
                </div>
            </section>

            <div class="mb-4 flex flex-col md:flex-row md:items-center md:justify-between gap-3">
                <p id="category-meta" class="text-sm text-gray-500 dark:text-gray-400"></p>
                <form id="category-product-search" class="relative md:w-80">
                    <input id="category-product-query" type="search" placeholder="Search in this category..." class="w-full py-2.5 pl-10 pr-4 text-sm text-gray-700 bg-white border-2 border-gray-100 rounded-full focus:outline-none focus:border-[#174B3C] focus:ring-2 focus:ring-[#174B3C]/20 focus:bg-white dark:bg-gray-800 dark:border-gray-700 dark:text-gray-200 transition">
                    <div class="absolute inset-y-0 left-0 flex items-center pl-3"><i data-lucide="search" class="w-4 h-4 text-gray-400"></i></div>
                </form>
            </div>

            <div id="category-results" class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-3 md:gap-4"></div>

            <div id="category-empty" class="hidden rounded-2xl bg-white dark:bg-gray-800 border border-gray-100 dark:border-gray-700 p-8 text-center shadow-sm">
                <i data-lucide="package-search" class="w-12 h-12 mx-auto text-gray-300 mb-3"></i>
                <h2 class="text-lg font-bold text-gray-800 dark:text-white">No products in this category</h2>
                <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">Try another category or clear the category search.</p>
            </div>

            <div id="category-loading" class="hidden rounded-2xl bg-white dark:bg-gray-800 border border-gray-100 dark:border-gray-700 p-8 text-center text-[#52635B] dark:text-gray-400">
                <i data-lucide="loader-2" class="w-7 h-7 mx-auto mb-3 animate-spin"></i>
                Loading products...
            </div>

            <div class="mt-8 text-center">
                <button id="load-more-btn" type="button" class="hidden px-6 py-3 rounded-full bg-[#174B3C] text-white font-semibold hover:bg-[#36715D] shadow-sm transition">Load more</button>
            </div>
        </main>
    </div>

    <footer class="fixed md:hidden bottom-0 left-0 right-0 bg-white border-t border-gray-200 z-40 dark:bg-gray-800 dark:border-gray-700">
        <div class="flex items-center py-2 px-2">
            <a href="{{ url('/notifications') }}" class="flex flex-col items-center w-1/5 gap-1 text-gray-500 dark:text-gray-400"><i data-lucide="bell" class="w-6 h-6"></i><span class="text-xs">Notifications</span></a>
            <a href="{{ url('/orders') }}" class="flex flex-col items-center w-1/5 gap-1 text-gray-500 dark:text-gray-400"><i data-lucide="clipboard-list" class="w-6 h-6"></i><span class="text-xs">Orders</span></a>
            <a href="{{ url('/') }}" class="flex flex-col items-center w-1/5 gap-1 text-gray-500 dark:text-gray-400"><i data-lucide="home" class="w-6 h-6"></i><span class="text-xs">Home</span></a>
            <a href="{{ url('/messages') }}" class="flex flex-col items-center w-1/5 gap-1 text-gray-500 dark:text-gray-400"><i data-lucide="message-square" class="w-6 h-6"></i><span class="text-xs">Messages</span></a>
            <a href="{{ url('/cart') }}" class="flex flex-col items-center w-1/5 gap-1 text-gray-500 dark:text-gray-400"><i data-lucide="shopping-cart" class="w-6 h-6"></i><span class="text-xs">Cart</span></a>
        </div>
    </footer>

    <div id="toast" class="fixed bottom-24 left-1/2 -translate-x-1/2 bg-[#174B3C] border border-[#D7E875]/40 text-white text-sm font-semibold px-5 py-2.5 rounded-full shadow-lg opacity-0 pointer-events-none transition-opacity duration-300 z-50">
        <span>Action completed</span>
    </div>

    <div id="price-type-modal" class="fixed inset-0 bg-black/50 z-50 hidden flex items-center justify-center p-4">
        <div id="price-type-modal-content" class="bg-white dark:bg-gray-800 rounded-2xl w-full max-w-md transform transition-all scale-95 opacity-0 overflow-hidden">
            <div class="p-6 border-b dark:border-gray-700 flex justify-between items-center">
                <h2 class="text-xl font-bold text-gray-800 dark:text-white">Select Price Type</h2>
                <button type="button" onclick="closePriceTypeModal()" class="p-2 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg"><i data-lucide="x" class="w-5 h-5 text-gray-500"></i></button>
            </div>
            <div class="p-6">
                <div class="flex items-center gap-4 mb-6">
                    <img id="modal-product-image" src="" alt="" class="w-20 h-20 rounded-lg object-cover hidden">
                    <div>
                        <p id="modal-product-name" class="font-bold text-gray-800 dark:text-white"></p>
                        <p class="text-sm text-gray-500">Choose how you want to buy</p>
                    </div>
                </div>
                <div class="space-y-3">
                    <button type="button" onclick="selectPriceType('factory')" class="w-full p-4 border-2 border-teal-200 dark:border-teal-800 rounded-xl hover:border-[#174B3C] transition-colors text-left">
                        <div class="flex items-center justify-between gap-4"><div class="flex items-center gap-3"><div class="w-12 h-12 bg-teal-50 dark:bg-teal-900/40 rounded-xl flex items-center justify-center"><i data-lucide="factory" class="w-6 h-6 text-[#174B3C] dark:text-teal-300"></i></div><div><p class="font-bold text-gray-800 dark:text-white">Factory Price</p><p class="text-sm text-gray-500">Buy directly from factory</p></div></div><p id="modal-factory-price" class="font-bold text-[#174B3C] dark:text-teal-300"></p></div>
                    </button>
                    <button type="button" onclick="selectPriceType('supplier')" class="w-full p-4 border-2 border-amber-200 dark:border-amber-800 rounded-xl hover:border-[#D7E875] transition-colors text-left">
                        <div class="flex items-center justify-between gap-4"><div class="flex items-center gap-3"><div class="w-12 h-12 bg-amber-50 dark:bg-amber-900/40 rounded-xl flex items-center justify-center"><i data-lucide="store" class="w-6 h-6 text-[#66752A]"></i></div><div><p class="font-bold text-gray-800 dark:text-white">TradyB Store Price</p><p class="text-sm text-gray-500">Buy from TradyB Store</p></div></div><p id="modal-seller-price" class="font-bold text-[#66752A]"></p></div>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        const categorySlug = decodeURIComponent(window.location.pathname.split('/').filter(Boolean).pop() || '');
        const categoryState = {
            category: null,
            page: 1,
            lastPage: 1,
            products: [],
            query: '',
            pendingProduct: null,
        };

        function escapeHtml(value) {
            return String(value ?? '').replace(/[&<>"']/g, char => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' }[char]));
        }

        function numberOrNull(value) {
            const number = Number(value);
            return Number.isFinite(number) ? number : null;
        }

        function formatUsd(value) {
            return window.TradyCurrency.formatUsd(value);
        }

        function formatEgpFromUsd(value) {
            return window.TradyCurrency.formatConverted(value);
        }

        function priceLine(label, value) {
            const price = numberOrNull(value);
            if (price === null || price <= 0) return '';
            const parts = window.TradyCurrency.priceParts(price);
            if (!parts.converted) {
                return `<p class="flex items-center justify-between gap-2"><span>${label}${parts.usd}</span></p>`;
            }

            return `<p class="flex items-center justify-between gap-2"><span>${label}${parts.usd}</span><i data-lucide="arrow-right-left" class="w-3 h-3 md:w-4 md:h-4"></i><span>${parts.converted}</span></p>`;
        }

        function productPriceHtml(product) {
            const offers = window.TradyProductOffers?.types(product) || [];
            const tiers = Array.isArray(product.pricing_tiers) ? product.pricing_tiers : [];
            const priceFor = type => {
                const base = type === 'factory'
                    ? numberOrNull(product.factory_price)
                    : (numberOrNull(product.seller_price) ?? (product.price_type === 'supplier' ? numberOrNull(product.price) : null));
                if (base !== null && base > 0) return base;
                const tier = tiers.find(item => item?.is_active !== false && Number(type === 'factory' ? item.factory_price_usd : item.seller_price_usd) > 0);
                return tier ? Number(type === 'factory' ? tier.factory_price_usd : tier.seller_price_usd) : null;
            };
            const lines = offers.map(type => priceLine(type === 'factory' ? 'Factory: ' : 'TradyB Store: ', priceFor(type))).filter(Boolean);
            return lines.join('') || '<p class="text-xs text-gray-500">Offer pricing unavailable</p>';
        }

        function categoryIconHtml(category) {
            const icon = String(category.icon || '').trim();
            const imageIcon = icon && (icon.startsWith('/') || icon.startsWith('http://') || icon.startsWith('https://') || icon.startsWith('data:image'));
            if (imageIcon) return `<img src="${escapeHtml(icon)}" alt="${escapeHtml(category.name)}" class="w-full h-full object-cover">`;
            const iconName = /^[a-z0-9-]+$/i.test(icon) ? icon : 'folder';
            return `<i data-lucide="${escapeHtml(iconName || 'folder')}" class="w-9 h-9 text-gray-500 dark:text-gray-300"></i>`;
        }

        function renderCategory(category) {
            categoryState.category = category;
            document.title = `${category.name || 'Category'} - TradyB`;
            document.getElementById('category-title').textContent = category.name || 'Category';
            document.getElementById('category-description').textContent = category.description || '';
            document.getElementById('category-icon').innerHTML = categoryIconHtml(category);
            document.getElementById('category-count').textContent = `${Number(category.products_count || 0)} product${Number(category.products_count || 0) === 1 ? '' : 's'}`;

            const children = category.children || [];
            document.getElementById('category-children').innerHTML = children.map(child => `
                <a href="{{ url('/categories') }}/${encodeURIComponent(child.slug)}" class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-white/20 backdrop-blur-sm border border-white/30 text-sm font-semibold text-white hover:bg-white/30 transition-colors">
                    ${escapeHtml(child.name)}
                    <span class="text-xs text-white/70 bg-white/20 rounded-full px-1.5 py-0.5">${Number(child.products_count || 0)}</span>
                </a>
            `).join('');
            if (window.lucide) lucide.createIcons();
        }

        function cardHtml(product) {
            const moq = Number(product.min_order_quantity || product.moq || 0);
            const offerTypes = window.TradyProductOffers?.types(product) || [];
            const factoryLink = offerTypes.includes('factory') && product.factory?.id ? `<a data-supplier-link href="{{ url('/factories') }}/${encodeURIComponent(product.factory.id)}">${escapeHtml(product.factory.name || 'Factory')}</a>` : '';
            const storeLink = offerTypes.includes('supplier') && product.seller?.id ? `<a data-supplier-link href="{{ url('/stores') }}/${encodeURIComponent(product.seller.id)}">TradyB Store</a>` : '';
            const productUrl = offerTypes.length === 1
                ? window.TradyProductOffers.href(product, offerTypes[0], '{{ url('/product') }}')
                : `{{ url('/product') }}?id=${encodeURIComponent(product.id)}`;
            const offerChoices = offerTypes.length > 1 ? `<div class="product-card-offer-choices" aria-label="Choose supplier offer">${offerTypes.map(type => `<a data-offer-choice href="${escapeHtml(window.TradyProductOffers.href(product, type, '{{ url('/product') }}'))}">${type === 'factory' ? 'Factory offer' : 'TradyB Store offer'} <span aria-hidden="true">↗</span></a>`).join('')}</div>` : '';
            return `
                <article data-product-id="${escapeHtml(product.id)}" class="group flex flex-col min-w-0 text-left bg-white rounded-2xl border border-gray-100 shadow-sm hover:shadow-lg transition-all duration-300 dark:bg-gray-800 dark:border-gray-700 overflow-hidden">
                    <a href="${productUrl}" class="relative block w-full overflow-hidden bg-gray-100 dark:bg-gray-700" aria-label="View ${escapeHtml(product.name)}">
                        ${product.image
                            ? `<img src="${escapeHtml(product.image)}" alt="${escapeHtml(product.name)}" class="w-full h-32 md:h-40 object-cover group-hover:scale-105 transition-transform duration-500">`
                            : `<div class="w-full h-32 md:h-40 flex items-center justify-center"><i data-lucide="package" class="w-8 h-8 text-gray-400"></i></div>`}
                        ${moq > 1 ? `<span class="absolute top-2 left-2 px-2 py-0.5 text-[10px] font-semibold bg-[#D7E875] text-[#172822] rounded-full shadow-sm">MOQ ${moq}</span>` : ''}
                        ${window.TradyProductOffers?.ribbons(product) || ''}
                    </a>
                    <div class="p-3 flex flex-col flex-1">
                        <h2 class="font-semibold text-[#172822] dark:text-white text-sm font-display line-clamp-2 group-hover:text-[#174B3C] transition-colors"><a href="${productUrl}">${escapeHtml(product.name)}</a></h2>
                        <p class="mt-0.5 text-xs text-[#52635B] dark:text-gray-400 truncate">${escapeHtml(product.category?.name || 'Product')}</p>
                        ${(factoryLink || storeLink) ? `<p class="product-supplier-links">${factoryLink}${factoryLink && storeLink ? '<span aria-hidden="true"> · </span>' : ''}${storeLink}</p>` : ''}
                        <div class="mt-2 text-xs text-[#52635B] dark:text-gray-400 space-y-1 flex-1">${productPriceHtml(product)}</div>
                        ${offerChoices}
                        <a href="${productUrl}" class="mt-3 w-full text-center py-1.5 rounded-xl bg-[#174B3C] group-hover:bg-[#36715D] text-white text-xs font-semibold transition-colors">View Product</a>
                    </div>
                </article>
            `;
        }

        function renderProducts(products, append = false) {
            const results = document.getElementById('category-results');
            if (!append) results.innerHTML = '';
            results.insertAdjacentHTML('beforeend', products.map(cardHtml).join(''));
            if (window.lucide) lucide.createIcons();
        }

        function setLoading(isLoading) {
            document.getElementById('category-loading')?.classList.toggle('hidden', !isLoading);
        }

        function setEmpty(isEmpty) {
            document.getElementById('category-empty')?.classList.toggle('hidden', !isEmpty);
        }

        function updateLoadMore() {
            document.getElementById('load-more-btn')?.classList.toggle('hidden', categoryState.page >= categoryState.lastPage);
        }

        async function loadCategoryProducts(page = 1, append = false) {
            const meta = document.getElementById('category-meta');
            setLoading(true);
            setEmpty(false);

            try {
                const params = { category: categorySlug, per_page: 24, page };
                if (categoryState.query) params.search = categoryState.query;
                const response = await api.getProducts(params);
                const products = response.data || [];
                categoryState.page = response.current_page || page;
                categoryState.lastPage = response.last_page || categoryState.page;
                categoryState.products = append ? [...categoryState.products, ...products] : products;

                renderProducts(products, append);
                setEmpty(!categoryState.products.length);
                if (meta) {
                    const count = categoryState.products.length;
                    meta.textContent = count ? `Showing ${count} product${count === 1 ? '' : 's'}` : 'No matching products found.';
                }
                updateLoadMore();
            } catch (error) {
                if (meta) meta.textContent = error.message || 'Failed to load category products.';
                updateLoadMore();
            } finally {
                setLoading(false);
            }
        }

        async function loadCategory() {
            try {
                const category = await api.getCategory(categorySlug);
                renderCategory(category);
                await loadCategoryProducts();
            } catch (error) {
                document.getElementById('category-title').textContent = 'Category not found';
                document.getElementById('category-description').textContent = error.message || 'This category is unavailable.';
                setEmpty(true);
            }
        }

        function preferredPriceType(product) {
            if (product.price_type === 'factory') return 'factory';
            if (product.price_type === 'supplier') return 'supplier';
            if (numberOrNull(product.seller_price) > 0) return 'supplier';
            if (numberOrNull(product.factory_price) > 0) return 'factory';
            return 'supplier';
        }

        function openProduct(product) {
            const offerTypes = window.TradyProductOffers?.types(product) || [];
            window.location.href = offerTypes.length === 1
                ? window.TradyProductOffers.href(product, offerTypes[0], '{{ url('/product') }}')
                : `{{ url('/product') }}?id=${encodeURIComponent(product.id)}`;
        }

        function showPriceTypeModal(product) {
            categoryState.pendingProduct = product;
            const modal = document.getElementById('price-type-modal');
            const content = document.getElementById('price-type-modal-content');
            document.getElementById('modal-product-name').textContent = product.name || 'Product';
            document.getElementById('modal-factory-price').textContent = window.TradyCurrency.formatDualPrice(product.factory_price);
            document.getElementById('modal-seller-price').textContent = window.TradyCurrency.formatDualPrice(product.seller_price);
            const image = document.getElementById('modal-product-image');
            if (product.image) {
                image.src = product.image;
                image.classList.remove('hidden');
            } else {
                image.classList.add('hidden');
            }
            modal.classList.remove('hidden');
            requestAnimationFrame(() => {
                content.classList.remove('scale-95', 'opacity-0');
                content.classList.add('scale-100', 'opacity-100');
            });
            if (window.lucide) lucide.createIcons();
        }

        function closePriceTypeModal() {
            const modal = document.getElementById('price-type-modal');
            const content = document.getElementById('price-type-modal-content');
            content.classList.add('scale-95', 'opacity-0');
            content.classList.remove('scale-100', 'opacity-100');
            setTimeout(() => {
                modal.classList.add('hidden');
                categoryState.pendingProduct = null;
            }, 200);
        }

        function selectPriceType(priceType) {
            if (categoryState.pendingProduct) {
                window.location.href = window.TradyProductOffers.href(categoryState.pendingProduct, priceType, '{{ url('/product') }}');
            }
            closePriceTypeModal();
        }

        function initDarkMode() {
            const html = document.documentElement;
            const toggles = document.querySelectorAll('.dark-mode-toggle');
            const enabled = localStorage.getItem('darkMode') === 'enabled';
            html.classList.toggle('dark', enabled);
            toggles.forEach(toggle => {
                toggle.checked = enabled;
                toggle.addEventListener('change', () => {
                    html.classList.toggle('dark', toggle.checked);
                    localStorage.setItem('darkMode', toggle.checked ? 'enabled' : 'disabled');
                    toggles.forEach(other => { other.checked = toggle.checked; });
                });
            });
        }

        function openMenu() {
            document.getElementById('side-menu')?.classList.remove('-translate-x-full');
            document.getElementById('overlay')?.classList.remove('hidden');
            document.body.classList.add('no-scroll');
        }

        function closeMenu() {
            document.getElementById('side-menu')?.classList.add('-translate-x-full');
            document.getElementById('overlay')?.classList.add('hidden');
            document.body.classList.remove('no-scroll');
        }

        async function handleCategoryLogout() {
            try {
                await api.logout();
            } catch (error) {
                api.clearToken();
            }
            window.location.href = '{{ url('/') }}';
        }

        document.addEventListener('DOMContentLoaded', () => {
            initDarkMode();
            updateAuthUI();
            refreshNotificationBadges();
            document.getElementById('menu-btn')?.addEventListener('click', openMenu);
            document.getElementById('close-menu-btn')?.addEventListener('click', closeMenu);
            document.getElementById('overlay')?.addEventListener('click', closeMenu);
            document.getElementById('search-form')?.addEventListener('submit', event => {
                const input = document.getElementById('search-input');
                const query = input?.value.trim() || '';
                if (!query) {
                    event.preventDefault();
                    input?.focus();
                    return;
                }
                input.value = query;
            });
            document.getElementById('category-product-search')?.addEventListener('submit', event => {
                event.preventDefault();
                categoryState.query = document.getElementById('category-product-query')?.value.trim() || '';
                loadCategoryProducts(1, false);
            });
            document.getElementById('category-results')?.addEventListener('click', event => {
                if (event.target.closest('[data-supplier-link], [data-offer-choice]')) return;
                const card = event.target.closest('[data-product-id]');
                if (!card) return;
                event.preventDefault();
                const product = categoryState.products.find(item => String(item.id) === String(card.dataset.productId));
                if (product) openProduct(product);
            });
            document.getElementById('load-more-btn')?.addEventListener('click', () => {
                if (categoryState.page < categoryState.lastPage) loadCategoryProducts(categoryState.page + 1, true);
            });
            document.getElementById('price-type-modal')?.addEventListener('click', event => {
                if (event.target.id === 'price-type-modal') closePriceTypeModal();
            });
            loadCategory();
            if (window.lucide) lucide.createIcons();
        });
    </script>
</body>

</html>
