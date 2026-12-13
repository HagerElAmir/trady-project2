<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search - TradyB</title>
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
        .font-display {
            font-family: 'Space Grotesk', sans-serif;
        }

        .dark body {
            background-color: var(--Trady-surface);
        }

        .mobile-container {
            margin: 0 auto;
            background-color: #F3F1E9;
            min-height: 100vh;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.06);
        }

        .no-scroll {
            overflow: hidden;
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/Trady.css') }}">
</head>

<body data-page="search" class="flex justify-center">
    <nav id="side-menuDesktop"
        class="absolute md:fixed top-0 left-0 w-3/4 max-w-xs md:w-64 bg-white border-r-2 border-r-[#174B3C]/20 shadow-md z-50 transform -translate-x-full md:translate-x-0 transition-transform duration-300 ease-in-out dark:bg-gray-800 dark:border-r dark:border-gray-700 flex flex-col flex-shrink-0">
        <div class="flex justify-between items-center p-4 border-b border-gray-100 dark:border-gray-700">
            <h1
                class="text-3xl pl-2 font-bold text-[#174B3C] dark:text-teal-300 mb-1 pt-1 font-display">
                TradyB
            </h1>
        </div>
        <div class="p-4 overflow-y-auto flex-grow custom-scrollbar">
            <div class="hidden md:block mb-6">
                <h3 class="px-2 mb-2 text-xs font-semibold text-gray-400 uppercase tracking-wider">Navigation</h3>
                <ul class="space-y-1">
                    <li><a href="{{ url('/') }}"
                            class="flex items-center p-2 text-gray-700 hover:bg-teal-50 hover:text-[#174B3C] rounded-lg dark:text-gray-200 dark:hover:bg-gray-700 transition-colors duration-150"><i
                                data-lucide="home"
                                class="w-5 h-5 mr-3 text-gray-400 dark:text-gray-400"></i>Home</a></li>
                    <li><a href="{{ url('/notifications') }}"
                            class="flex items-center p-2 text-gray-700 hover:bg-teal-50 hover:text-[#174B3C] rounded-lg dark:text-gray-200 dark:hover:bg-gray-700 transition-colors duration-150"><i
                                data-lucide="bell"
                                class="w-5 h-5 mr-3 text-gray-400 dark:text-gray-400"></i>Notifications
                            <span data-notification-badge
                                class="hidden ml-auto min-w-5 h-5 px-1.5 text-[10px] font-bold leading-5 text-center text-white bg-[#D7E875] rounded-full"></span>
                        </a></li>
                    <li><a href="{{ url('/orders') }}"
                            class="flex items-center p-2 text-gray-700 hover:bg-teal-50 hover:text-[#174B3C] rounded-lg dark:text-gray-200 dark:hover:bg-gray-700 transition-colors duration-150"><i
                                data-lucide="clipboard-list"
                                class="w-5 h-5 mr-3 text-gray-400 dark:text-gray-400"></i>Orders</a></li>
                    <li><a href="{{ url('/messages') }}"
                            class="flex items-center p-2 text-gray-700 hover:bg-teal-50 hover:text-[#174B3C] rounded-lg dark:text-gray-200 dark:hover:bg-gray-700 transition-colors duration-150"><i
                                data-lucide="message-square"
                                class="w-5 h-5 mr-3 text-gray-400 dark:text-gray-400"></i>Messages</a></li>
                    <li id="login-btn-desktop">
                        <a href="{{ url('/') }}"
                            class="flex items-center p-2 text-gray-700 hover:bg-teal-50 hover:text-[#174B3C] rounded-lg dark:text-gray-200 dark:hover:bg-gray-700 transition-colors duration-150"><i
                                data-lucide="user" class="w-5 h-5 mr-3 text-gray-400 dark:text-gray-400"></i>Login</a>
                    </li>
                    <li id="logout-btn-desktop" class="hidden">
                        <div class="flex flex-col">
                            <div class="flex items-center p-2 text-[#174B3C] font-medium dark:text-teal-300">
                                <i data-lucide="user-check" class="w-5 h-5 mr-3"></i>
                                <span id="user-name-display">Logged in</span>
                            </div>
                            <a href="#" id="role-panel-link-desktop"
                                class="hidden items-center p-2 text-gray-700 hover:bg-teal-50 hover:text-[#174B3C] rounded-lg dark:text-gray-200 dark:hover:bg-gray-700 ml-6 transition-colors duration-150"><i
                                    data-lucide="layout-dashboard"
                                    class="w-5 h-5 mr-3 text-gray-400 dark:text-gray-400"></i><span>Panel</span></a>
                            <a href="#" onclick="handleSearchLogout(); return false;"
                                class="flex items-center p-2 text-gray-700 hover:bg-teal-50 hover:text-[#174B3C] rounded-lg dark:text-gray-200 dark:hover:bg-gray-700 ml-6 transition-colors duration-150"><i
                                    data-lucide="log-out"
                                    class="w-5 h-5 mr-3 text-gray-400 dark:text-gray-400"></i>Logout</a>
                        </div>
                    </li>
                </ul>
            </div>
            <div>
                <h3 class="px-2 mb-2 text-xs font-semibold text-gray-400 uppercase tracking-wider">Settings</h3>
                <ul class="space-y-1">
                    <li><a href="{{ url('/messages') }}?type=technical_support&openChat=true"
                            class="flex items-center p-2 text-gray-700 hover:bg-teal-50 hover:text-[#174B3C] rounded-lg dark:text-gray-200 dark:hover:bg-gray-700 transition-colors duration-150"><i
                                data-lucide="wrench"
                                class="w-5 h-5 mr-3 text-gray-400 dark:text-gray-400"></i>Technical Support</a></li>
                    <li class="flex items-center justify-between p-2 text-gray-700 dark:text-gray-200">
                        <div class="flex items-center"><i data-lucide="moon"
                                class="w-5 h-5 mr-3 text-gray-400 dark:text-gray-400"></i>Dark Mode</div>
                        <label for="dark-mode-toggle-desktop"
                            class="inline-flex relative items-center cursor-pointer"><input type="checkbox" value=""
                                id="dark-mode-toggle-desktop" class="dark-mode-toggle sr-only peer">
                            <div
                                class="w-11 h-6 bg-gray-200 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-[#174B3C]">
                            </div>
                        </label>
                    </li>
                    <li><a href="{{ url('/tracking') }}"
                            class="flex items-center p-2 text-gray-700 hover:bg-teal-50 hover:text-[#174B3C] rounded-lg dark:text-gray-200 dark:hover:bg-gray-700 transition-colors duration-150"><i
                                data-lucide="package-search"
                                class="w-5 h-5 mr-3 text-gray-400 dark:text-gray-400"></i>Track Orders</a></li>
                    <li><a href="#" onclick="showToast('Coming soon'); return false;"
                            class="flex items-center p-2 text-gray-700 hover:bg-teal-50 hover:text-[#174B3C] rounded-lg dark:text-gray-200 dark:hover:bg-gray-700 transition-colors duration-150"><i
                                data-lucide="bot"
                                class="w-5 h-5 mr-3 text-gray-400 dark:text-gray-400"></i>Chat Bot</a></li>
                </ul>
                <div class="mt-4 pt-4 border-t dark:border-gray-700">
                    <a href="{{ url('/special-order') }}"
                        class="flex items-center p-2.5 rounded-xl bg-gradient-to-r from-[#174B3C] to-[#36715D] text-white shadow-md hover:shadow-lg transition-all">
                        <i data-lucide="sparkles" class="w-5 h-5 mr-3 text-[#66752A]"></i>
                        <span class="font-bold">Special Order</span>
                    </a>
                </div>
            </div>
        </div>
    </nav>
    <div class="absolute md:relative top-0 left-0 w-3/4 max-w-xs md:w-64 bg-white shadow-l z-30 transform
        -translate-x-full md:translate-x-0 transition-transform duration-300 ease-in-out dark:bg-gray-800 dark:border-r
        dark:border-gray-700 flex flex-col flex-shrink-0"></div>

    <div class="mobile-container w-full relative pb-24 overflow-hidden dark:bg-gray-900">
        <div id="side-menu"
            class="absolute top-0 left-0 h-full w-3/4 max-w-xs bg-white shadow-xl z-50 transform -translate-x-full transition-transform duration-300 ease-in-out dark:bg-gray-800 dark:border-r dark:border-gray-700">
            <div class="flex justify-between items-center p-4 border-b border-gray-100 dark:border-gray-700">
                <h2 class="text-xl font-bold text-[#174B3C] dark:text-teal-300 font-display">Menu</h2>
                <button id="close-menu-btn"><i data-lucide="x"
                        class="w-6 h-6 text-gray-600 dark:text-gray-300"></i></button>
            </div>
            <div class="p-4">
                <ul class="space-y-2">
                    <li><a href="{{ url('/') }}"
                            class="flex items-center p-2 text-gray-700 hover:bg-teal-50 hover:text-[#174B3C] rounded-lg dark:text-gray-200 dark:hover:bg-gray-700 transition-colors"><i
                                data-lucide="home"
                                class="w-5 h-5 mr-3 text-gray-400 dark:text-gray-400"></i>Home</a></li>
                    <li><a href="{{ url('/notifications') }}"
                            class="flex items-center p-2 text-gray-700 hover:bg-teal-50 hover:text-[#174B3C] rounded-lg dark:text-gray-200 dark:hover:bg-gray-700 transition-colors"><i
                                data-lucide="bell"
                                class="w-5 h-5 mr-3 text-gray-400 dark:text-gray-400"></i>Notifications
                            <span data-notification-badge
                                class="hidden ml-auto min-w-5 h-5 px-1.5 text-[10px] font-bold leading-5 text-center text-white bg-[#D7E875] rounded-full"></span>
                        </a></li>
                    <li><a href="{{ url('/orders') }}"
                            class="flex items-center p-2 text-gray-700 hover:bg-teal-50 hover:text-[#174B3C] rounded-lg dark:text-gray-200 dark:hover:bg-gray-700 transition-colors"><i
                                data-lucide="clipboard-list"
                                class="w-5 h-5 mr-3 text-gray-400 dark:text-gray-400"></i>Orders</a></li>
                    <li><a href="{{ url('/messages') }}"
                            class="flex items-center p-2 text-gray-700 hover:bg-teal-50 hover:text-[#174B3C] rounded-lg dark:text-gray-200 dark:hover:bg-gray-700 transition-colors"><i
                                data-lucide="message-square"
                                class="w-5 h-5 mr-3 text-gray-400 dark:text-gray-400"></i>Messages</a></li>
                    <li class="flex items-center justify-between p-2 text-gray-700 dark:text-gray-200">
                        <div class="flex items-center">
                            <i data-lucide="moon" class="w-5 h-5 mr-3 text-gray-400 dark:text-gray-400"></i>Dark Mode
                        </div>
                        <label for="dark-mode-toggle-mobile" class="inline-flex relative items-center cursor-pointer">
                            <input type="checkbox" value="" id="dark-mode-toggle-mobile"
                                class="dark-mode-toggle sr-only peer">
                            <div
                                class="w-11 h-6 bg-gray-200 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-[#174B3C]">
                            </div>
                        </label>
                    </li>
                    <li><a href="{{ url('/tracking') }}"
                            class="flex items-center p-2 text-gray-700 hover:bg-teal-50 hover:text-[#174B3C] rounded-lg dark:text-gray-200 dark:hover:bg-gray-700 transition-colors"><i
                                data-lucide="package-search"
                                class="w-5 h-5 mr-3 text-gray-400 dark:text-gray-400"></i>Track Orders</a></li>
                    <li><a href="#" onclick="showToast('Coming soon'); return false;"
                            class="flex items-center p-2 text-gray-700 hover:bg-teal-50 hover:text-[#174B3C] rounded-lg dark:text-gray-200 dark:hover:bg-gray-700 transition-colors"><i
                                data-lucide="bot"
                                class="w-5 h-5 mr-3 text-gray-400 dark:text-gray-400"></i>Chat Bot</a></li>
                </ul>
                <a href="{{ url('/special-order') }}"
                    class="flex items-center p-3 mt-4 rounded-xl bg-gradient-to-r from-[#174B3C] to-[#36715D] text-white shadow-md">
                    <i data-lucide="sparkles" class="w-5 h-5 mr-3 text-[#66752A]"></i>
                    <span class="font-bold">Special Order</span>
                </a>
            </div>
        </div>

        <div id="overlay" class="absolute inset-0 bg-black bg-opacity-40 z-40 hidden"></div>

        <header
            class="flex items-center justify-between p-3 bg-white border-b border-gray-100 sticky top-0 z-30 dark:bg-gray-800 dark:border-gray-700">
            <div class="w-full max-w-6xl mx-auto flex items-center gap-3">
                <button id="menu-btn" class="md:hidden p-2 -ml-2 rounded-lg hover:bg-teal-50 dark:hover:bg-gray-700">
                    <i data-lucide="menu" class="w-6 h-6 text-[#174B3C] dark:text-gray-200"></i>
                </button>
                <a href="{{ url('/') }}"
                    class="md:hidden text-2xl font-bold text-[#174B3C] dark:text-teal-300 font-display">TradyB</a>
                    <form action="{{ url('/search') }}" method="GET" id="search-form" class="relative flex-1">
                        <input id="search-input" name="q" type="search" placeholder="Search products..."
                            class="w-full py-2.5 pl-10 pr-4 text-gray-700 bg-[#F3F1E9] border-2 border-transparent rounded-full focus:outline-none focus:border-[#174B3C] focus:ring-2 focus:ring-[#174B3C]/20 focus:bg-white dark:bg-gray-700 dark:text-gray-200 dark:placeholder-gray-400 transition">
                        <div class="absolute inset-y-0 left-0 flex items-center pl-3.5">
                            <i data-lucide="search" class="w-5 h-5 text-gray-400"></i>
                        </div>
                    </form>
                    <a href="{{ url('/cart') }}" class="p-2 text-[#174B3C] hover:text-[#66752A] dark:text-teal-400 transition-colors">
                        <i data-lucide="shopping-cart" class="w-6 h-6"></i>
                    </a>
            </div>
        </header>

            <main class="max-w-6xl mx-auto p-3 md:p-5">
                <div class="mb-5 reveal-up">
                    <p class="text-xs font-semibold uppercase tracking-wider text-[#66752A]">Search results</p>
                    <div class="mt-1 flex flex-col md:flex-row md:items-end md:justify-between gap-2">
                        <div>
                            <h1 id="search-title" class="text-2xl md:text-3xl font-bold text-[#172822] dark:text-white font-display">Search TradyB</h1>
                            <div class="h-1 w-12 bg-[#D7E875] rounded-full mt-1.5"></div>
                        </div>
                        <p id="search-meta" class="text-sm text-[#52635B] dark:text-gray-400"></p>
                    </div>
                </div>

                <div id="search-results" class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-3 md:gap-4 reveal-fade"></div>

                <div id="search-empty" class="hidden rounded-2xl bg-white border border-gray-100 dark:bg-gray-800 dark:border-gray-700 p-8 text-center shadow-sm">
                    <i data-lucide="search-x" class="w-12 h-12 mx-auto text-[#174B3C]/40 mb-3"></i>
                    <h2 class="text-lg font-bold text-[#172822] dark:text-white font-display">No products found</h2>
                    <p class="mt-2 text-sm text-[#52635B] dark:text-gray-400">Try another product name, category, TradyB Store, factory, or SKU.</p>
                </div>

                <div id="search-loading" class="hidden rounded-2xl bg-white border border-gray-100 dark:bg-gray-800 dark:border-gray-700 p-6 text-center text-[#52635B] dark:text-gray-400">
                    <i data-lucide="loader-2" class="w-7 h-7 mx-auto mb-3 animate-spin text-[#174B3C]"></i>
                    Loading products...
                </div>

                <div class="mt-8 text-center">
                    <button id="load-more-btn" type="button"
                        class="hidden px-6 py-3 rounded-full bg-[#174B3C] text-white font-semibold hover:bg-[#36715D] shadow-sm transition">
                        Load more
                    </button>
                </div>
            </main>
    </div>

    <footer class="fixed md:hidden bottom-0 left-0 right-0 bg-white border-t border-gray-200 z-40 dark:bg-gray-800 dark:border-gray-700 shadow-lg">
        <div class="flex items-center py-2 px-2">
            <a href="{{ url('/notifications') }}" class="flex flex-col items-center w-1/5 gap-1 text-gray-500 hover:text-[#174B3C] dark:text-gray-400 transition-colors">
                <i data-lucide="bell" class="w-6 h-6"></i>
                <span class="text-xs">Notifications</span>
            </a>
            <a href="{{ url('/orders') }}" class="flex flex-col items-center w-1/5 gap-1 text-gray-500 hover:text-[#174B3C] dark:text-gray-400 transition-colors">
                <i data-lucide="clipboard-list" class="w-6 h-6"></i>
                <span class="text-xs">Orders</span>
            </a>
            <a href="{{ url('/') }}" class="flex flex-col items-center w-1/5 gap-1 text-[#174B3C] dark:text-teal-300">
                <i data-lucide="home" class="w-6 h-6"></i>
                <span class="text-xs font-semibold">Home</span>
                <span class="w-5 h-0.5 bg-[#D7E875] rounded-full"></span>
            </a>
            <a href="{{ url('/messages') }}" class="flex flex-col items-center w-1/5 gap-1 text-gray-500 hover:text-[#174B3C] dark:text-gray-400 transition-colors">
                <i data-lucide="message-square" class="w-6 h-6"></i>
                <span class="text-xs">Messages</span>
            </a>
            <a href="{{ url('/cart') }}" class="flex flex-col items-center w-1/5 gap-1 text-gray-500 hover:text-[#174B3C] dark:text-gray-400 transition-colors">
                <i data-lucide="shopping-cart" class="w-6 h-6"></i>
                <span class="text-xs">Cart</span>
            </a>
        </div>
    </footer>

    <div id="toast"
        class="fixed bottom-24 left-1/2 -translate-x-1/2 bg-[#174B3C] border border-[#D7E875]/40 text-white text-sm font-semibold px-5 py-2.5 rounded-full shadow-lg opacity-0 pointer-events-none transition-opacity duration-300 z-50">
        <span>Action completed</span>
    </div>

    <div id="price-type-modal" class="fixed inset-0 bg-black/50 backdrop-blur-xs z-50 hidden flex items-center justify-center p-4">
        <div id="price-type-modal-content" class="bg-white dark:bg-gray-800 rounded-2xl w-full max-w-md transform transition-all scale-95 opacity-0 overflow-hidden shadow-2xl">
            <div class="p-6 border-b border-gray-100 dark:border-gray-700 flex justify-between items-center">
                <h2 class="text-xl font-bold text-[#172822] dark:text-white font-display">Select Price Type</h2>
                <button type="button" onclick="closePriceTypeModal()" class="p-2 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg">
                    <i data-lucide="x" class="w-5 h-5 text-gray-500"></i>
                </button>
            </div>
            <div class="p-6">
                <div class="flex items-center gap-4 mb-6">
                    <img id="modal-product-image" src="" alt="" class="w-20 h-20 rounded-xl object-cover hidden">
                    <div>
                        <p id="modal-product-name" class="font-bold text-[#172822] dark:text-white font-display"></p>
                        <p class="text-sm text-[#52635B] dark:text-gray-400">Choose how you want to buy</p>
                    </div>
                </div>
                <div class="space-y-3">
                    <button type="button" onclick="selectPriceType('factory')" class="w-full p-4 border-2 border-teal-200 dark:border-teal-800 rounded-xl hover:border-[#174B3C] hover:bg-teal-50/40 dark:hover:bg-teal-900/20 transition-colors text-left">
                        <div class="flex items-center justify-between gap-4">
                            <div class="flex items-center gap-3">
                                <div class="w-12 h-12 bg-teal-50 dark:bg-teal-900/40 rounded-xl flex items-center justify-center">
                                    <i data-lucide="factory" class="w-6 h-6 text-[#174B3C] dark:text-teal-300"></i>
                                </div>
                                <div>
                                    <p class="font-bold text-[#172822] dark:text-white font-display">Factory Price</p>
                                    <p class="text-sm text-[#52635B] dark:text-gray-400">Buy directly from factory</p>
                                </div>
                            </div>
                            <p id="modal-factory-price" class="font-bold text-[#174B3C] dark:text-teal-300"></p>
                        </div>
                    </button>
                    <button type="button" onclick="selectPriceType('supplier')" class="w-full p-4 border-2 border-amber-200 dark:border-amber-800 rounded-xl hover:border-[#D7E875] hover:bg-amber-50/40 dark:hover:bg-amber-900/20 transition-colors text-left">
                        <div class="flex items-center justify-between gap-4">
                            <div class="flex items-center gap-3">
                                <div class="w-12 h-12 bg-amber-50 dark:bg-amber-900/40 rounded-xl flex items-center justify-center">
                                    <i data-lucide="store" class="w-6 h-6 text-[#66752A]"></i>
                                </div>
                                <div>
                                    <p class="font-bold text-[#172822] dark:text-white font-display">TradyB Store Price</p>
                                    <p class="text-sm text-[#52635B] dark:text-gray-400">Buy from TradyB Store</p>
                                </div>
                            </div>
                            <p id="modal-seller-price" class="font-bold text-[#66752A]"></p>
                        </div>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        const searchState = {
            query: new URLSearchParams(window.location.search).get('q')?.trim() || '',
            page: 1,
            lastPage: 1,
            products: [],
            pendingProduct: null,
        };

        function escapeHtml(value) {
            return String(value ?? '').replace(/[&<>"']/g, char => ({
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;',
            }[char]));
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
            const isFactory = String(label).toLowerCase().includes('factory');
            const priceClass = isFactory ? 'text-[#174B3C] dark:text-teal-300 font-semibold' : 'text-[#66752A] font-semibold';
            if (!parts.converted) {
                return `<p class="flex items-center justify-between gap-2"><span class="${priceClass}">${label}${parts.usd}</span></p>`;
            }

            return `<p class="flex items-center justify-between gap-2"><span class="${priceClass}">${label}${parts.usd}</span><i data-lucide="arrow-right-left" class="w-3 h-3 md:w-4 md:h-4 text-gray-400"></i><span class="text-[#172822] dark:text-gray-200 font-medium">${parts.converted}</span></p>`;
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
                <article data-product-id="${escapeHtml(product.id)}" class="group flex flex-col min-w-0 text-left p-3 md:p-4 bg-white rounded-2xl border border-gray-100 shadow-sm hover:shadow-lg transition-all duration-300 dark:bg-gray-800 dark:border-gray-700">
                    <a href="${productUrl}" class="relative block w-full overflow-hidden rounded-xl mb-3 bg-gray-100 dark:bg-gray-700" aria-label="View ${escapeHtml(product.name)}">
                        ${product.image ? `<img src="${escapeHtml(product.image)}" alt="${escapeHtml(product.name)}" class="w-full h-28 md:h-36 object-cover rounded-xl group-hover:scale-105 transition-transform duration-300">` : `<div class="w-full h-28 md:h-36 flex items-center justify-center"><i data-lucide="package" class="w-8 h-8 text-gray-400"></i></div>`}
                        ${moq > 1 ? `<span class="absolute top-2 left-2 px-2 py-0.5 text-[10px] font-semibold bg-[#D7E875] text-[#172822] rounded-full shadow-xs">MOQ ${moq}</span>` : ''}
                        ${window.TradyProductOffers?.ribbons(product) || ''}
                    </a>
                    <h2 class="w-full mb-1 font-semibold text-[#172822] truncate dark:text-white text-sm md:text-base font-display"><a href="${productUrl}" class="hover:text-[#174B3C]">${escapeHtml(product.name)}</a></h2>
                    <p class="w-full mb-1 text-xs text-[#52635B] dark:text-gray-400 truncate">${escapeHtml(product.category?.name || 'Product')}</p>
                    ${(factoryLink || storeLink) ? `<p class="product-supplier-links">${factoryLink}${factoryLink && storeLink ? '<span aria-hidden="true"> · </span>' : ''}${storeLink}</p>` : ''}
                    <div class="w-full text-xs md:text-sm text-[#52635B] dark:text-gray-400 space-y-1 flex-grow">${productPriceHtml(product)}</div>
                    ${offerChoices}
                    <a href="${productUrl}" class="mt-3 w-full text-center py-1.5 rounded-xl bg-[#174B3C] group-hover:bg-[#36715D] text-white text-xs font-semibold transition-colors">View Product</a>
                </article>
            `;
        }

        function renderResults(products, append = false) {
            const results = document.getElementById('search-results');
            if (!results) return;

            if (!append) results.innerHTML = '';
            results.insertAdjacentHTML('beforeend', products.map(cardHtml).join(''));
            if (window.lucide) lucide.createIcons();
        }

        function setLoading(isLoading) {
            document.getElementById('search-loading')?.classList.toggle('hidden', !isLoading);
        }

        function setEmpty(isEmpty) {
            document.getElementById('search-empty')?.classList.toggle('hidden', !isEmpty);
        }

        function updateLoadMore() {
            document.getElementById('load-more-btn')?.classList.toggle('hidden', searchState.page >= searchState.lastPage);
        }

        async function loadSearchResults(page = 1, append = false) {
            const title = document.getElementById('search-title');
            const meta = document.getElementById('search-meta');
            const input = document.getElementById('search-input');

            if (input) input.value = searchState.query;

            if (!searchState.query) {
                if (title) title.textContent = 'Search TradyB';
                if (meta) meta.textContent = 'Enter a product, category, TradyB Store, factory, or SKU to search.';
                setEmpty(false);
                updateLoadMore();
                return;
            }

            if (title) title.textContent = `Results for "${searchState.query}"`;
            if (meta) meta.textContent = 'Searching products...';
            setLoading(true);
            setEmpty(false);

            try {
                const response = await api.getProducts({ search: searchState.query, per_page: 24, page });
                const products = response.data || [];
                searchState.page = response.current_page || page;
                searchState.lastPage = response.last_page || searchState.page;
                searchState.products = append ? [...searchState.products, ...products] : products;

                renderResults(products, append);
                setEmpty(!searchState.products.length);
                if (meta) {
                    meta.textContent = searchState.products.length
                        ? `Showing ${searchState.products.length} product${searchState.products.length === 1 ? '' : 's'}`
                        : 'No matching products found.';
                }
                updateLoadMore();
            } catch (error) {
                if (meta) meta.textContent = error.message || 'Failed to load search results.';
                setEmpty(false);
                updateLoadMore();
            } finally {
                setLoading(false);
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
            searchState.pendingProduct = product;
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
                searchState.pendingProduct = null;
            }, 200);
        }

        function selectPriceType(priceType) {
            if (searchState.pendingProduct) {
                window.location.href = window.TradyProductOffers.href(searchState.pendingProduct, priceType, '{{ url('/product') }}');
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

        async function handleSearchLogout() {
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
            document.getElementById('search-results')?.addEventListener('click', event => {
                if (event.target.closest('[data-supplier-link], [data-offer-choice]')) return;
                const card = event.target.closest('[data-product-id]');
                if (!card) return;
                event.preventDefault();
                const product = searchState.products.find(item => String(item.id) === String(card.dataset.productId));
                if (product) openProduct(product);
            });
            document.getElementById('load-more-btn')?.addEventListener('click', () => {
                if (searchState.page < searchState.lastPage) {
                    loadSearchResults(searchState.page + 1, true);
                }
            });
            document.getElementById('price-type-modal')?.addEventListener('click', event => {
                if (event.target.id === 'price-type-modal') closePriceTypeModal();
            });
            loadSearchResults();
            if (window.lucide) lucide.createIcons();
        });
    </script>
</body>

</html>
