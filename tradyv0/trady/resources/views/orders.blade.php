<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Orders - TradyB</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="{{ asset('js/api.js') }}"></script>
    <script src="{{ asset('js/currency.js') }}"></script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700&family=Inter:wght@300;400;500;600;700&family=Cairo:wght@400;500;600;700&display=swap" rel="stylesheet">

    <script>
        tailwind.config = {
            darkMode: 'class',
        }
    </script>
    <style>
        body {
            background-color: var(--Trady-surface);
            color: var(--Trady-text-primary);
            font-family: 'Inter', 'Cairo', sans-serif;
        }

        h1, h2, h3, .font-display {
            font-family: 'Space Grotesk', sans-serif;
        }

        .dark body {
            background-color: var(--Trady-surface);
            color: var(--Trady-text-primary);
        }

        .mobile-container {
            margin: 0 auto;
            background-color: var(--Trady-surface);
            min-height: 100vh;
            box-shadow: var(--Trady-shadow-sm);
        }

        .no-scroll {
            overflow: hidden;
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/Trady.css') }}">
</head>

<body data-page="orders" class="flex justify-center">
    <nav id="side-menuDesktop"
        class="absolute md:fixed top-0 left-0 w-3/4 max-w-xs md:w-64 bg-white border-r border-[#174B3C]/10 shadow-sm z-50 transform -translate-x-full md:translate-x-0 transition-transform duration-300 ease-in-out dark:bg-gray-800 dark:border-r dark:border-gray-700 flex flex-col flex-shrink-0 h-screen">
        <div class="flex justify-between items-center p-4 border-b border-[#174B3C]/10 dark:border-gray-700">
            <h1
                class="font-display text-3xl pl-2 font-bold text-[#174B3C] dark:text-teal-300 tracking-tight mb-1 pt-1 flex items-center gap-1.5">
                TradyB<span class="w-2 h-2 rounded-full bg-[#D7E875] inline-block mt-2"></span>
            </h1>
        </div>
        <div class="p-4 overflow-y-auto flex-grow custom-scrollbar">
            <div class="hidden md:block mb-6">
                <h3 class="px-2 mb-2 text-xs font-semibold text-[#52635B] dark:text-gray-400 uppercase tracking-wider">Navigation</h3>
                <ul class="space-y-1">
                    <li><a href="{{ url('/') }}"
                            class="flex items-center p-2.5 text-[#172822] hover:bg-teal-50 hover:text-[#174B3C] rounded-xl transition-colors dark:text-gray-200 dark:hover:bg-gray-700"><i
                                data-lucide="home" class="w-5 h-5 mr-3 text-[#52635B] dark:text-gray-400"></i>Home</a></li>
                    <li><a href="{{ url('/notifications') }}"
                            class="flex items-center p-2.5 text-[#172822] hover:bg-teal-50 hover:text-[#174B3C] rounded-xl transition-colors dark:text-gray-200 dark:hover:bg-gray-700"><i
                                data-lucide="bell" class="w-5 h-5 mr-3 text-[#52635B] dark:text-gray-400"></i>Notifications
                            <span data-notification-badge
                                class="hidden ml-auto min-w-5 h-5 px-1.5 text-[10px] font-bold leading-5 text-center text-white bg-[#D7E875] rounded-full"></span>
                        </a></li>
                    <li><a href="{{ url('/orders') }}"
                            class="flex items-center p-2.5 text-[#174B3C] bg-teal-50 border-l-4 border-[#D7E875] font-semibold dark:bg-[#174B3C]/25 dark:text-teal-300 rounded-r-xl"><i
                                data-lucide="clipboard-list" class="w-5 h-5 mr-3 text-[#174B3C] dark:text-teal-300"></i>Orders</a></li>
                    <li><a href="{{ url('/messages') }}"
                            class="flex items-center p-2.5 text-[#172822] hover:bg-teal-50 hover:text-[#174B3C] rounded-xl transition-colors dark:text-gray-200 dark:hover:bg-gray-700"><i
                                data-lucide="message-square"
                                class="w-5 h-5 mr-3 text-[#52635B] dark:text-gray-400"></i>Messages</a></li>
                    <li id="login-btn-desktop">
                        <a href="{{ url('/') }}"
                            class="flex items-center p-2.5 text-[#172822] hover:bg-teal-50 hover:text-[#174B3C] rounded-xl transition-colors dark:text-gray-200 dark:hover:bg-gray-700"><i
                                data-lucide="user" class="w-5 h-5 mr-3 text-[#52635B] dark:text-gray-400"></i>Login</a>
                    </li>
                    <li id="logout-btn-desktop" class="hidden">
                        <div class="flex flex-col">
                            <div class="flex items-center p-2.5 text-[#174B3C] font-medium dark:text-teal-300">
                                <i data-lucide="user-check" class="w-5 h-5 mr-3"></i>
                                <span id="user-name-display">Logged in</span>
                            </div>
                            <a href="#" id="role-panel-link-desktop"
                                class="hidden items-center p-2.5 text-[#172822] hover:bg-teal-50 hover:text-[#174B3C] rounded-xl transition-colors dark:text-gray-200 dark:hover:bg-gray-700 ml-6"><i
                                    data-lucide="layout-dashboard" class="w-5 h-5 mr-3 text-[#52635B] dark:text-gray-400"></i><span>Panel</span></a>
                            <a href="#" onclick="handleOrdersLogout(); return false;"
                                class="flex items-center p-2.5 text-[#172822] hover:bg-teal-50 hover:text-[#174B3C] rounded-xl transition-colors dark:text-gray-200 dark:hover:bg-gray-700 ml-6"><i
                                    data-lucide="log-out" class="w-5 h-5 mr-3 text-[#52635B] dark:text-gray-400"></i>Logout</a>
                        </div>
                    </li>
                </ul>
            </div>
            <div>
                <h3 class="px-2 mb-2 text-xs font-semibold text-[#52635B] dark:text-gray-400 uppercase tracking-wider">Settings</h3>
                <ul class="space-y-1">
                    <li><a href="{{ url('/messages') }}?type=technical_support&openChat=true"
                            class="flex items-center p-2.5 text-[#172822] hover:bg-teal-50 hover:text-[#174B3C] rounded-xl transition-colors dark:text-gray-200 dark:hover:bg-gray-700"><i
                                data-lucide="wrench" class="w-5 h-5 mr-3 text-[#52635B] dark:text-gray-400"></i>Technical
                            Support</a></li>
                    <li class="flex items-center justify-between p-2.5 text-[#172822] dark:text-gray-200">
                        <div class="flex items-center"><i data-lucide="moon"
                                class="w-5 h-5 mr-3 text-[#52635B] dark:text-gray-400"></i>Dark Mode</div>
                        <label for="dark-mode-toggle-desktop"
                            class="inline-flex relative items-center cursor-pointer"><input type="checkbox" value=""
                                id="dark-mode-toggle-desktop" class="dark-mode-toggle sr-only peer">
                            <div
                                class="w-11 h-6 bg-gray-200 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-[#174B3C]">
                            </div>
                        </label>
                    </li>
                    <li><a href="{{ url('/tracking') }}"
                            class="flex items-center p-2.5 text-[#172822] hover:bg-teal-50 hover:text-[#174B3C] rounded-xl transition-colors dark:text-gray-200 dark:hover:bg-gray-700"><i
                                data-lucide="package-search"
                                class="w-5 h-5 mr-3 text-[#52635B] dark:text-gray-400"></i>Track Orders</a></li>
                    <li><a href="#" onclick="alert('Coming soon!'); return false;"
                            class="flex items-center p-2.5 text-[#172822] hover:bg-teal-50 hover:text-[#174B3C] rounded-xl transition-colors dark:text-gray-200 dark:hover:bg-gray-700"><i
                                data-lucide="bot"
                                class="w-5 h-5 mr-3 text-[#52635B] dark:text-gray-400"></i>Chat Bot</a></li>
                </ul>
                <div class="mt-4 pt-4 border-t border-gray-100 dark:border-gray-700">
                    <a href="{{ url('/special-order') }}"
                        class="flex items-center p-2.5 rounded-xl bg-gradient-to-r from-[#174B3C] to-[#36715D] text-white shadow-md hover:shadow-lg transition-all border border-[#D7E875]/30">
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
            <div class="flex justify-between items-center p-4 border-b dark:border-gray-700">
                <h2 class="text-xl font-bold text-gray-800 dark:text-white">Menu</h2>
                <button id="close-menu-btn"><i data-lucide="x"
                        class="w-6 h-6 text-gray-600 dark:text-gray-300"></i></button>
            </div>
            <div class="p-4">
                <ul class="space-y-2">
                    <li><a href="{{ url('/') }}"
                            class="flex items-center p-2.5 text-[#172822] hover:bg-teal-50 hover:text-[#174B3C] rounded-xl transition-colors dark:text-gray-200 dark:hover:bg-gray-700"><i
                                data-lucide="home" class="w-5 h-5 mr-3 text-[#52635B] dark:text-gray-400"></i>Home</a></li>
                    <li><a href="{{ url('/notifications') }}"
                            class="flex items-center p-2.5 text-[#172822] hover:bg-teal-50 hover:text-[#174B3C] rounded-xl transition-colors dark:text-gray-200 dark:hover:bg-gray-700"><i
                                data-lucide="bell" class="w-5 h-5 mr-3 text-[#52635B] dark:text-gray-400"></i>Notifications
                            <span data-notification-badge
                                class="hidden ml-auto min-w-5 h-5 px-1.5 text-[10px] font-bold leading-5 text-center text-white bg-[#D7E875] rounded-full"></span>
                        </a></li>
                    <li><a href="{{ url('/orders') }}"
                            class="flex items-center p-2.5 text-[#174B3C] bg-teal-50 border-l-4 border-[#D7E875] font-semibold dark:bg-[#174B3C]/25 dark:text-teal-300 rounded-r-xl"><i
                                data-lucide="clipboard-list" class="w-5 h-5 mr-3 text-[#174B3C] dark:text-teal-300"></i>Orders</a></li>
                    <li><a href="{{ url('/messages') }}"
                            class="flex items-center p-2.5 text-[#172822] hover:bg-teal-50 hover:text-[#174B3C] rounded-xl transition-colors dark:text-gray-200 dark:hover:bg-gray-700"><i
                                data-lucide="message-square"
                                class="w-5 h-5 mr-3 text-[#52635B] dark:text-gray-400"></i>Messages</a></li>
                    <li><a href="#" id="role-panel-link-mobile"
                            class="hidden items-center p-2.5 text-[#172822] hover:bg-teal-50 hover:text-[#174B3C] rounded-xl transition-colors dark:text-gray-200 dark:hover:bg-gray-700"><i
                                data-lucide="layout-dashboard"
                                class="w-5 h-5 mr-3 text-[#52635B] dark:text-gray-400"></i><span>Panel</span></a></li>
                    <li class="flex items-center justify-between p-2.5 text-[#172822] dark:text-gray-200">
                        <div class="flex items-center">
                            <i data-lucide="moon" class="w-5 h-5 mr-3 text-[#52635B] dark:text-gray-400"></i>Dark Mode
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
                            class="flex items-center p-2.5 text-[#172822] hover:bg-teal-50 hover:text-[#174B3C] rounded-xl transition-colors dark:text-gray-200 dark:hover:bg-gray-700"><i
                                data-lucide="package-search"
                                class="w-5 h-5 mr-3 text-[#52635B] dark:text-gray-400"></i>Track Orders</a></li>
                    <li><a href="#" onclick="alert('Coming soon!'); return false;"
                            class="flex items-center p-2.5 text-[#172822] hover:bg-teal-50 hover:text-[#174B3C] rounded-xl transition-colors dark:text-gray-200 dark:hover:bg-gray-700"><i
                                data-lucide="bot"
                                class="w-5 h-5 mr-3 text-[#52635B] dark:text-gray-400"></i>Chat Bot</a></li>
                </ul>
                <a href="{{ url('/special-order') }}"
                    class="flex items-center p-3 mt-4 rounded-xl bg-gradient-to-r from-[#174B3C] to-[#36715D] text-white shadow-md border border-[#D7E875]/30">
                    <i data-lucide="sparkles" class="w-5 h-5 mr-3 text-[#66752A]"></i>
                    <span class="font-bold">Special Order</span>
                </a>
            </div>
        </div>

        <div id="overlay" class="absolute inset-0 bg-black bg-opacity-40 z-40 hidden"></div>

        <header
            class="flex items-center justify-between p-4 md:px-8 bg-white/95 backdrop-blur-md border-b border-[#174B3C]/10 sticky top-0 z-10 dark:bg-gray-800/95 dark:border-gray-700">
            <div class="flex items-center gap-3">
                <button id="menu-btn" class="md:hidden p-2 -ml-2 rounded-xl hover:bg-teal-50 dark:hover:bg-gray-700">
                    <i data-lucide="menu" class="w-6 h-6 text-[#174B3C] dark:text-gray-200"></i>
                </button>
                <div>
                    <h1
                        class="font-display text-xl md:text-2xl font-bold text-[#174B3C] dark:text-white tracking-tight">
                        Your orders
                    </h1>
                    <p id="orders-subtitle" class="text-xs text-[#52635B] dark:text-gray-400">Track your purchases</p>
                </div>
            </div>
            <a href="{{ url('/tracking') }}"
                class="hidden sm:inline-flex items-center gap-2 px-3.5 py-2 text-sm font-semibold text-[#174B3C] border border-[#174B3C]/25 hover:bg-[#174B3C] hover:text-white rounded-xl transition-colors dark:text-teal-300 dark:border-teal-400/30 dark:hover:bg-[#174B3C]">
                <i data-lucide="package-search" class="w-4 h-4"></i>
                <span>Tracking</span>
            </a>
        </header>

        <main class="p-4 md:p-8 max-w-4xl mx-auto">
            <div class="flex items-center gap-2 overflow-x-auto pb-2 mb-4 [scrollbar-width:none] [&::-webkit-scrollbar]:hidden">
                <button type="button" data-status-tab="all" onclick="selectOrderFilterTab(this, 'all')"
                    class="order-filter-tab px-4 py-2 rounded-full text-sm font-semibold whitespace-nowrap transition-all bg-[#174B3C] text-white shadow-sm">All</button>
                <button type="button" data-status-tab="pending" onclick="selectOrderFilterTab(this, 'pending')"
                    class="order-filter-tab px-4 py-2 rounded-full text-sm font-medium whitespace-nowrap transition-all bg-white text-gray-600 border border-gray-200 hover:border-[#174B3C]/40 hover:text-[#174B3C] dark:bg-gray-800 dark:border-gray-700 dark:text-gray-300">Pending</button>
                <button type="button" data-status-tab="on-the-way" onclick="selectOrderFilterTab(this, 'on-the-way')"
                    class="order-filter-tab px-4 py-2 rounded-full text-sm font-medium whitespace-nowrap transition-all bg-white text-gray-600 border border-gray-200 hover:border-[#174B3C]/40 hover:text-[#174B3C] dark:bg-gray-800 dark:border-gray-700 dark:text-gray-300">On the way</button>
                <button type="button" data-status-tab="delivered" onclick="selectOrderFilterTab(this, 'delivered')"
                    class="order-filter-tab px-4 py-2 rounded-full text-sm font-medium whitespace-nowrap transition-all bg-white text-gray-600 border border-gray-200 hover:border-[#174B3C]/40 hover:text-[#174B3C] dark:bg-gray-800 dark:border-gray-700 dark:text-gray-300">Delivered</button>
                <button type="button" data-status-tab="cancelled" onclick="selectOrderFilterTab(this, 'cancelled')"
                    class="order-filter-tab px-4 py-2 rounded-full text-sm font-medium whitespace-nowrap transition-all bg-white text-gray-600 border border-gray-200 hover:border-[#174B3C]/40 hover:text-[#174B3C] dark:bg-gray-800 dark:border-gray-700 dark:text-gray-300">Cancelled</button>
                <button type="button" data-status-tab="refunded" onclick="selectOrderFilterTab(this, 'refunded')"
                    class="order-filter-tab px-4 py-2 rounded-full text-sm font-medium whitespace-nowrap transition-all bg-white text-gray-600 border border-gray-200 hover:border-[#174B3C]/40 hover:text-[#174B3C] dark:bg-gray-800 dark:border-gray-700 dark:text-gray-300">Refunded</button>
            </div>

            <div class="flex flex-col sm:flex-row gap-3 mb-6">
                <div class="relative flex-1">
                    <input id="search-input" type="search" placeholder="Search orders or products..."
                        class="w-full py-2.5 pl-10 pr-4 text-[#172822] bg-white border border-gray-200 rounded-xl focus:outline-none focus:border-[#174B3C] focus:ring-2 focus:ring-[#174B3C]/15 dark:bg-gray-800 dark:border-gray-700 dark:text-gray-200 dark:placeholder-gray-400">
                    <div class="absolute inset-y-0 left-0 flex items-center pl-3">
                        <i data-lucide="search" class="w-5 h-5 text-[#52635B]"></i>
                    </div>
                </div>
                <div class="relative sm:w-48">
                    <select id="status-filter"
                        class="w-full py-2.5 pl-3 pr-9 text-[#172822] bg-white border border-gray-200 rounded-xl appearance-none focus:outline-none focus:border-[#174B3C] focus:ring-2 focus:ring-[#174B3C]/15 dark:bg-gray-800 dark:border-gray-700 dark:text-gray-200">
                        <option value="all">All statuses</option>
                        <option value="pending">Pending</option>
                        <option value="on-the-way">On the way</option>
                        <option value="delivered">Delivered</option>
                        <option value="cancelled">Cancelled</option>
                        <option value="refunded">Refunded</option>
                    </select>
                    <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                        <i data-lucide="chevron-down" class="w-4 h-4 text-[#52635B]"></i>
                    </div>
                </div>
            </div>

            <div id="orders-list" class="space-y-4"></div>
            <div class="mt-6 text-center">
                <button id="load-more-orders-btn"
                    class="hidden px-5 py-2.5 text-sm font-semibold text-[#174B3C] bg-white border border-[#174B3C]/25 rounded-xl hover:bg-[#174B3C] hover:text-white transition-colors dark:bg-gray-800 dark:border-gray-700 dark:text-teal-300 dark:hover:bg-[#174B3C]">
                    Load more
                </button>
            </div>
        </main>

        <footer
            class="fixed md:hidden bottom-0 left-0 right-0 max-w-[420px] mx-auto bg-white/95 backdrop-blur-md border-t border-gray-200 z-10 dark:bg-gray-800/95 dark:border-gray-700">
            <div class="flex items-center py-2 px-2">
                <a href="{{ url('/notifications') }}"
                    class="flex flex-col items-center w-1/5 gap-1 text-[#52635B] dark:text-gray-400">
                    <span class="relative">
                        <i data-lucide="bell" class="w-6 h-6"></i>
                        <span data-notification-badge
                            class="hidden absolute -top-2 -right-3 min-w-5 h-5 px-1 text-[10px] font-bold leading-5 text-center text-white bg-[#D7E875] rounded-full"></span>
                    </span>
                    <span class="text-xs">Notifications</span>
                </a>
                <a href="{{ url('/orders') }}" class="flex flex-col items-center w-1/5 gap-1 text-[#174B3C] dark:text-teal-300">
                    <i data-lucide="clipboard-list" class="w-6 h-6"></i>
                    <span class="text-xs font-semibold">Orders</span>
                </a>
                <a href="{{ url('/') }}" class="flex flex-col items-center w-1/5 gap-1 text-[#52635B] dark:text-gray-400">
                    <i data-lucide="home" class="w-6 h-6"></i>
                    <span class="text-xs">Home</span>
                </a>
                <a href="{{ url('/messages') }}" class="flex flex-col items-center w-1/5 gap-1 text-[#52635B] dark:text-gray-400">
                    <i data-lucide="message-square" class="w-6 h-6"></i>
                    <span class="text-xs">Messages</span>
                </a>
                <a href="#" id="mobile-account-btn" onclick="handleMobileAccountClick(); return false;"
                    class="flex flex-col items-center w-1/5 gap-1 text-[#52635B] dark:text-gray-400">
                    <i data-lucide="user" class="w-6 h-6"></i>
                    <span class="text-xs" id="mobile-account-text">Account</span>
                </a>
            </div>
        </footer>
    </div>

    <div id="order-details-modal" class="fixed inset-0 bg-black/50 z-50 hidden items-center justify-center p-4">
        <div class="bg-white dark:bg-gray-800 rounded-2xl w-full max-w-2xl max-h-[90vh] overflow-y-auto">
            <div class="p-4 border-b dark:border-gray-700 flex justify-between items-center sticky top-0 bg-white dark:bg-gray-800">
                <h2 class="text-lg font-bold text-gray-800 dark:text-white">Order details</h2>
                <button id="close-order-modal-btn" class="p-2 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg">
                    <i data-lucide="x" class="w-5 h-5 text-gray-500"></i>
                </button>
            </div>
            <div id="order-details-content" class="p-4"></div>
        </div>
    </div>

    <script>
        const darkModeToggles = document.querySelectorAll('.dark-mode-toggle');
        const html = document.documentElement;
        const searchInput = document.getElementById('search-input');
        const statusFilter = document.getElementById('status-filter');
        const listEl = document.getElementById('orders-list');
        const loadMoreBtn = document.getElementById('load-more-orders-btn');
        const subtitleEl = document.getElementById('orders-subtitle');
        const modal = document.getElementById('order-details-modal');
        const modalContent = document.getElementById('order-details-content');
        const state = {
            page: 1,
            lastPage: 1,
            search: '',
            status: 'all',
            orders: [],
        };
        let searchTimer = null;

        function escapeHtml(value) {
            return String(value ?? '').replace(/[&<>"']/g, char => ({
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;',
            }[char]));
        }

        function numberOrZero(value) {
            const number = Number(value);
            return Number.isFinite(number) ? number : 0;
        }

        function formatUsd(value) {
            return window.TradyCurrency.formatUsd(value);
        }

        function formatEgpFromUsd(value) {
            return window.TradyCurrency.formatConverted(value);
        }

        function priceStack(value, align = 'text-right') {
            const parts = window.TradyCurrency.priceParts(value);
            return `
                <div class="${align}">
                    <p class="font-bold text-[#174B3C] dark:text-teal-300">${parts.usd}</p>
                    ${parts.converted ? `<p class="text-xs text-[#52635B] dark:text-gray-400">${parts.converted}</p>` : ''}
                </div>
            `;
        }

        function initDarkMode() {
            const enabled = localStorage.getItem('darkMode') === 'enabled';
            html.classList.toggle('dark', enabled);
            darkModeToggles.forEach(toggle => toggle.checked = enabled);

            darkModeToggles.forEach(toggle => {
                toggle.addEventListener('change', () => {
                    const checked = toggle.checked;
                    html.classList.toggle('dark', checked);
                    localStorage.setItem('darkMode', checked ? 'enabled' : 'disabled');
                    darkModeToggles.forEach(input => input.checked = checked);
                });
            });
        }

        function updateMobileAuthUI() {
            const mobileAccountText = document.getElementById('mobile-account-text');
            if (!mobileAccountText) return;
            mobileAccountText.textContent = api.isAuthenticated() ? api.getUserName().split(' ')[0] : 'Account';
        }

        async function handleOrdersLogout() {
            await api.logout();
            updateAuthUI();
            updateMobileAuthUI();
            renderAuthRequired();
            refreshNotificationBadges();
        }

        function handleMobileAccountClick() {
            if (!api.isAuthenticated()) {
                window.location.href = '{{ url('/') }}';
                return;
            }

            if (confirm('Do you want to logout?')) {
                handleOrdersLogout();
            }
        }

        function statusLabel(status) {
            const labels = {
                pending_review: 'Pending review',
                forwarded: 'Forwarded',
                pending: 'Pending',
                processing: 'Processing',
                shipped: 'Shipped',
                delivered: 'Delivered',
                cancelled: 'Cancelled',
                refunded: 'Refunded',
            };

            return labels[status] || status || 'Unknown';
        }

        function statusBadge(status) {
            const classes = {
                pending_review: 'bg-amber-100 text-amber-800 dark:bg-amber-500/20 dark:text-amber-300',
                forwarded: 'bg-teal-50 text-[#174B3C] dark:bg-teal-500/20 dark:text-teal-300',
                pending: 'bg-amber-100 text-amber-800 dark:bg-amber-500/20 dark:text-amber-300',
                processing: 'bg-blue-100 text-blue-700 dark:bg-blue-500/20 dark:text-blue-300',
                shipped: 'bg-[#174B3C] text-white dark:bg-[#36715D] dark:text-white',
                delivered: 'bg-green-100 text-green-700 dark:bg-green-500/20 dark:text-green-300',
                cancelled: 'bg-red-100 text-red-700 dark:bg-red-500/20 dark:text-red-300',
                refunded: 'bg-gray-100 text-gray-700 dark:bg-gray-700 dark:text-gray-300',
            };

            return `<span class="px-3 py-1 rounded-full text-xs font-semibold ${classes[status] || classes.refunded}">${statusLabel(status)}</span>`;
        }

        function itemStatusBadge(status) {
            return statusBadge(status || 'pending_review');
        }

        function paymentBadge(status) {
            const classes = {
                pending: 'bg-yellow-50 text-yellow-700 dark:bg-yellow-500/10 dark:text-yellow-300',
                paid: 'bg-green-50 text-green-700 dark:bg-green-500/10 dark:text-green-300',
                failed: 'bg-red-50 text-red-700 dark:bg-red-500/10 dark:text-red-300',
                refunded: 'bg-gray-100 text-gray-700 dark:bg-gray-700 dark:text-gray-300',
            };

            return `<span class="px-2.5 py-1 rounded-full text-xs font-semibold ${classes[status] || classes.pending}">Payment: ${escapeHtml(status || 'pending')}</span>`;
        }

        function formatDate(value) {
            if (!value) return '-';
            const date = new Date(value);
            return Number.isNaN(date.getTime()) ? '-' : date.toLocaleDateString();
        }

        function selectedOptionsEntries(options) {
            if (typeof options === 'string') {
                try {
                    options = JSON.parse(options);
                } catch (error) {
                    options = {};
                }
            }

            if (!options || typeof options !== 'object' || Array.isArray(options)) return [];
            return Object.entries(options).filter(([, value]) => value !== null && value !== '');
        }

        function renderSelectedOptions(options) {
            const entries = selectedOptionsEntries(options);
            if (!entries.length) return '';

            return `
                <p class="text-xs text-gray-500 dark:text-gray-400 flex flex-wrap gap-1 mt-1">
                    ${entries.map(([name, value]) => `<span>${escapeHtml(name)}: ${escapeHtml(value)}</span>`).join('<span>|</span>')}
                </p>
            `;
        }

        function renderAuthRequired() {
            state.orders = [];
            state.page = 1;
            state.lastPage = 1;
            subtitleEl.textContent = 'Sign in to see your orders';
            loadMoreBtn.classList.add('hidden');
            listEl.innerHTML = `
                <div class="text-center bg-white dark:bg-gray-800 p-8 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700">
                    <div class="w-12 h-12 mx-auto mb-3 rounded-full bg-teal-50 dark:bg-[#174B3C]/30 flex items-center justify-center">
                        <i data-lucide="lock" class="w-6 h-6 text-[#174B3C] dark:text-teal-300"></i>
                    </div>
                    <h2 class="font-display font-bold text-[#172822] dark:text-white">Sign in required</h2>
                    <p class="mt-2 text-sm text-[#52635B] dark:text-gray-400">Orders are connected to your account.</p>
                    <a href="{{ url('/') }}" class="inline-flex mt-4 px-5 py-2.5 rounded-xl bg-[#174B3C] hover:bg-[#36715D] text-white font-semibold transition-colors">Go to login</a>
                </div>
            `;
            lucide.createIcons();
        }

        function renderLoading() {
            subtitleEl.textContent = 'Loading your orders';
            loadMoreBtn.classList.add('hidden');
            listEl.innerHTML = `
                <div class="flex items-center justify-center p-8 text-[#52635B] dark:text-gray-400">
                    <i data-lucide="loader-2" class="w-6 h-6 mr-2 animate-spin text-[#174B3C]"></i>
                    Loading orders...
                </div>
            `;
            lucide.createIcons();
        }

        function renderError(message) {
            subtitleEl.textContent = 'Could not load orders';
            loadMoreBtn.classList.add('hidden');
            listEl.innerHTML = `
                <div class="text-center bg-red-50 dark:bg-red-500/10 p-8 rounded-xl border border-red-100 dark:border-red-500/20">
                    <i data-lucide="alert-circle" class="w-8 h-8 mx-auto mb-3 text-red-500"></i>
                    <h2 class="font-display font-bold text-red-700 dark:text-red-300">Something went wrong</h2>
                    <p class="mt-2 text-sm text-red-600 dark:text-red-200">${escapeHtml(message)}</p>
                    <button onclick="loadOrders()" class="mt-4 px-4 py-2 rounded-xl bg-red-500 hover:bg-red-600 text-white font-semibold transition-colors">Try again</button>
                </div>
            `;
            lucide.createIcons();
        }

        function renderEmpty() {
            subtitleEl.textContent = 'No matching orders';
            loadMoreBtn.classList.add('hidden');
            listEl.innerHTML = `
                <div class="text-center bg-white dark:bg-gray-800 p-10 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700">
                    <div class="w-14 h-14 mx-auto mb-4 rounded-full bg-teal-50 dark:bg-[#174B3C]/30 flex items-center justify-center">
                        <i data-lucide="package-x" class="w-7 h-7 text-[#174B3C] dark:text-teal-300"></i>
                    </div>
                    <h2 class="font-display text-lg font-bold text-[#172822] dark:text-white">No orders found yet</h2>
                    <p class="mt-2 text-sm text-[#52635B] dark:text-gray-400 max-w-sm mx-auto">Your next great find is waiting. Try another filter or explore the marketplace to place an order.</p>
                </div>
            `;
            lucide.createIcons();
        }

        function renderOrders() {
            if (!state.orders.length) {
                renderEmpty();
                return;
            }

            subtitleEl.textContent = `${state.orders.length} order${state.orders.length === 1 ? '' : 's'} loaded`;
            loadMoreBtn.classList.toggle('hidden', state.page >= state.lastPage);
            listEl.innerHTML = state.orders.map(orderCard).join('');
            lucide.createIcons();
        }

        function orderCard(order) {
            const firstItem = (order.items || [])[0] || {};
            const image = firstItem.product?.image || '';
            const productName = firstItem.product_name || firstItem.product?.name || 'Order item';
            const itemCount = (order.items || []).length;

            return `
                <article class="order-card bg-white dark:bg-gray-800 p-5 rounded-xl shadow-sm hover:shadow-md transition-all border border-gray-100 dark:border-gray-700">
                    <button type="button" data-order-id="${order.id}" class="open-order-details w-full text-left flex flex-col sm:flex-row gap-4">
                        <div class="w-full sm:w-20 h-32 sm:h-20 bg-[#F3F1E9] dark:bg-gray-700 rounded-xl flex-shrink-0 flex items-center justify-center overflow-hidden border border-gray-100 dark:border-gray-600">
                            ${image ? `<img src="${escapeHtml(image)}" alt="${escapeHtml(productName)}" class="w-full h-full object-cover">` : `<i data-lucide="package" class="w-8 h-8 text-[#52635B]"></i>`}
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="flex flex-wrap items-start justify-between gap-3">
                                <div class="min-w-0">
                                    <h3 class="font-display font-bold text-[#172822] dark:text-white truncate">${escapeHtml(order.order_number)}</h3>
                                    <p class="text-sm text-[#52635B] dark:text-gray-400 mt-1">${escapeHtml(formatDate(order.created_at))} | ${itemCount} item${itemCount === 1 ? '' : 's'}</p>
                                    <p class="text-sm text-[#172822]/80 dark:text-gray-300 mt-1 truncate">${escapeHtml(productName)}</p>
                                </div>
                                ${priceStack(order.total)}
                            </div>
                            <div class="mt-3 flex flex-wrap items-center gap-2">
                                ${statusBadge(order.status)}
                                ${paymentBadge(order.payment_status)}
                            </div>
                        </div>
                    </button>
                    <div class="mt-4 pt-3 border-t border-gray-100 dark:border-gray-700 flex justify-end">
                        <a href="{{ url('/live-tracking') }}?order=${order.id}" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl border-2 border-[#174B3C] text-[#174B3C] hover:bg-[#174B3C] hover:text-white dark:border-teal-400 dark:text-teal-300 dark:hover:bg-[#174B3C] dark:hover:text-white text-sm font-semibold transition-all">
                            <i data-lucide="package-search" class="w-4 h-4"></i>
                            Track Order
                        </a>
                    </div>
                </article>
            `;
        }

        function orderQuery(page) {
            const params = { per_page: 10, page };
            if (state.status !== 'all') params.status = state.status;
            if (state.search) params.search = state.search;
            return params;
        }

        async function loadOrders(page = 1, append = false) {
            if (!api.isAuthenticated()) {
                renderAuthRequired();
                refreshNotificationBadges();
                return;
            }

            if (!append) renderLoading();

            try {
                const response = await api.getOrders(orderQuery(page));
                const rows = response.data || [];
                state.orders = append ? state.orders.concat(rows) : rows;
                state.page = response.current_page || page;
                state.lastPage = response.last_page || state.page;
                renderOrders();
                refreshNotificationBadges();
            } catch (error) {
                if (error.message === 'Unauthenticated.') {
                    api.clearToken();
                    updateAuthUI();
                    updateMobileAuthUI();
                    renderAuthRequired();
                    refreshNotificationBadges();
                    return;
                }

                renderError(error.message || 'Failed to load orders.');
            }
        }

        function openOrderModal() {
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            document.body.classList.add('no-scroll');
        }

        function closeOrderModal() {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            document.body.classList.remove('no-scroll');
        }

        function modalLoading() {
            modalContent.innerHTML = `
                <div class="flex items-center justify-center p-8 text-gray-500 dark:text-gray-400">
                    <i data-lucide="loader-2" class="w-6 h-6 mr-2 animate-spin"></i>
                    Loading order details...
                </div>
            `;
            lucide.createIcons();
        }

        function modalError(message) {
            modalContent.innerHTML = `
                <div class="text-center p-8 text-red-600 dark:text-red-300">
                    <i data-lucide="alert-circle" class="w-8 h-8 mx-auto mb-3"></i>
                    <p>${escapeHtml(message)}</p>
                </div>
            `;
            lucide.createIcons();
        }

        async function showOrderDetails(orderId) {
            openOrderModal();
            modalLoading();

            try {
                const order = await api.getOrder(orderId);
                renderOrderDetails(order);
            } catch (error) {
                modalError(error.message || 'Failed to load order details.');
            }
        }

        function priceTypeBadge(type) {
            if (!type) return '';
            const isFactory = type === 'factory';
            return `<span class="px-1.5 py-0.5 rounded text-xs ${isFactory ? 'bg-gray-100 text-gray-700 dark:bg-gray-700 dark:text-gray-200' : 'bg-orange-100 text-orange-900 dark:bg-orange-500/20 dark:text-orange-200'}">${isFactory ? 'Factory' : 'TradyB Store'}</span>`;
        }

        function renderOrderDetails(order) {
            modalContent.innerHTML = `
                <div class="space-y-5">
                    <div class="grid grid-cols-2 gap-3 text-sm bg-[#F3F1E9] dark:bg-gray-900/50 p-4 rounded-xl border border-gray-100 dark:border-gray-700">
                        <div>
                            <p class="text-[#52635B] dark:text-gray-400">Order #</p>
                            <p class="font-display font-bold text-[#172822] dark:text-white">${escapeHtml(order.order_number)}</p>
                        </div>
                        <div>
                            <p class="text-[#52635B] dark:text-gray-400">Date</p>
                            <p class="font-semibold text-[#172822] dark:text-white">${escapeHtml(formatDate(order.created_at))}</p>
                        </div>
                        <div>
                            <p class="text-[#52635B] dark:text-gray-400">Status</p>
                            <div class="mt-1">${statusBadge(order.status)}</div>
                        </div>
                        <div>
                            <p class="text-[#52635B] dark:text-gray-400">Payment</p>
                            <div class="mt-1">${paymentBadge(order.payment_status)}</div>
                        </div>
                    </div>

                    <a href="{{ url('/live-tracking') }}?order=${order.id}" class="inline-flex items-center justify-center gap-2 w-full px-4 py-3 rounded-xl bg-[#174B3C] text-white font-semibold hover:bg-[#36715D] transition-colors shadow-sm">
                        <i data-lucide="package-search" class="w-4 h-4"></i>
                        Track this order
                    </a>

                    <div class="border-t border-gray-100 dark:border-gray-700 pt-4">
                        <h4 class="font-display font-semibold text-[#172822] dark:text-white mb-3">Items</h4>
                        <div class="space-y-3">
                            ${(order.items || []).map(item => `
                                <div class="flex items-center gap-3 bg-[#F3F1E9] dark:bg-gray-700 p-3 rounded-xl border border-gray-100 dark:border-gray-600 ${item.fulfillment_status === 'rejected' ? 'border-red-200 dark:border-red-500/30' : ''}">
                                    ${item.product?.image ? `<img src="${escapeHtml(item.product.image)}" alt="${escapeHtml(item.product_name || item.product?.name || 'Product')}" class="w-12 h-12 rounded-lg object-cover">` : `<div class="w-12 h-12 bg-gray-200 dark:bg-gray-600 rounded-lg flex items-center justify-center"><i data-lucide="package" class="w-5 h-5 text-[#52635B]"></i></div>`}
                                    <div class="flex-1 min-w-0">
                                        <p class="font-semibold text-[#172822] dark:text-white truncate">${escapeHtml(item.product_name || item.product?.name || 'Product')}</p>
                                        <p class="text-xs text-[#52635B] dark:text-gray-400 flex flex-wrap items-center gap-1 mt-1">
                                            <span>${escapeHtml(item.tier_label || 'Standard')}</span>
                                            ${priceTypeBadge(item.price_type)}
                                            ${itemStatusBadge(item.fulfillment_status)}
                                        </p>
                                        ${renderSelectedOptions(item.selected_options)}
                                        ${item.fulfillment_status === 'rejected' ? `<p class="mt-1 text-xs text-red-600 dark:text-red-300">${escapeHtml(item.rejection_reason || 'Rejected and removed from your bill.')}</p>` : ''}
                                        <p class="text-sm text-[#52635B] dark:text-gray-400 mt-1">${item.quantity} x ${window.TradyCurrency.formatDualPrice(item.price)}</p>
                                    </div>
                                    ${priceStack(item.total)}
                                </div>
                            `).join('')}
                        </div>
                    </div>

                    <div class="border-t border-gray-100 dark:border-gray-700 pt-4 space-y-2 bg-[#F3F1E9] dark:bg-gray-900/50 p-4 rounded-xl">
                        <div class="flex justify-between text-sm">
                            <span class="text-[#52635B] dark:text-gray-400">Subtotal</span>
                            <span class="text-[#172822] dark:text-white font-medium">${window.TradyCurrency.formatDualPrice(order.subtotal)}</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-[#52635B] dark:text-gray-400">Shipping</span>
                            <span class="text-[#172822] dark:text-white font-medium">${window.TradyCurrency.formatDualPrice(order.shipping_cost)}</span>
                        </div>
                        <div class="flex justify-between font-bold text-lg border-t border-gray-200 dark:border-gray-700 pt-2">
                            <span class="font-display text-[#172822] dark:text-white">Total</span>
                            <span class="font-display text-[#174B3C] dark:text-teal-300">${window.TradyCurrency.formatDualPrice(order.total)}</span>
                        </div>
                    </div>

                    ${order.shipping_address ? `
                        <div class="border-t dark:border-gray-700 pt-4">
                            <h4 class="font-semibold text-gray-800 dark:text-white mb-2">Shipping address</h4>
                            <p class="text-sm text-gray-500 dark:text-gray-400">${escapeHtml(order.shipping_name)}</p>
                            <p class="text-sm text-gray-500 dark:text-gray-400">${escapeHtml(order.shipping_address)}, ${escapeHtml(order.shipping_city)}, ${escapeHtml(order.shipping_country)}</p>
                            <p class="text-sm text-gray-500 dark:text-gray-400">${escapeHtml(order.shipping_phone)}</p>
                        </div>
                    ` : ''}

                    ${order.notes ? `
                        <div class="border-t dark:border-gray-700 pt-4">
                            <h4 class="font-semibold text-gray-800 dark:text-white mb-2">Notes</h4>
                            <p class="text-sm text-gray-500 dark:text-gray-400">${escapeHtml(order.notes)}</p>
                        </div>
                    ` : ''}
                </div>
            `;
            lucide.createIcons();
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

        document.addEventListener('DOMContentLoaded', () => {
            initDarkMode();
            updateAuthUI();
            updateMobileAuthUI();
            loadOrders();
            lucide.createIcons();
        });

        searchInput?.addEventListener('input', () => {
            clearTimeout(searchTimer);
            searchTimer = setTimeout(() => {
                state.search = searchInput.value.trim();
                loadOrders();
            }, 300);
        });

        function syncOrderFilterTabs(activeValue) {
            document.querySelectorAll('.order-filter-tab').forEach(tab => {
                const isActive = tab.dataset.statusTab === activeValue;
                tab.className = isActive
                    ? 'order-filter-tab px-4 py-2 rounded-full text-sm font-semibold whitespace-nowrap transition-all bg-[#174B3C] text-white shadow-sm'
                    : 'order-filter-tab px-4 py-2 rounded-full text-sm font-medium whitespace-nowrap transition-all bg-white text-gray-600 border border-gray-200 hover:border-[#174B3C]/40 hover:text-[#174B3C] dark:bg-gray-800 dark:border-gray-700 dark:text-gray-300';
            });
        }

        function selectOrderFilterTab(btn, value) {
            if (statusFilter) {
                statusFilter.value = value;
                statusFilter.dispatchEvent(new Event('change'));
            }
            syncOrderFilterTabs(value);
        }

        statusFilter?.addEventListener('change', () => {
            state.status = statusFilter.value;
            syncOrderFilterTabs(state.status);
            loadOrders();
        });

        loadMoreBtn?.addEventListener('click', () => loadOrders(state.page + 1, true));
        listEl?.addEventListener('click', event => {
            const button = event.target.closest('.open-order-details');
            if (button) showOrderDetails(button.dataset.orderId);
        });
        document.getElementById('menu-btn')?.addEventListener('click', openMenu);
        document.getElementById('close-menu-btn')?.addEventListener('click', closeMenu);
        document.getElementById('overlay')?.addEventListener('click', closeMenu);
        document.getElementById('close-order-modal-btn')?.addEventListener('click', closeOrderModal);
        modal?.addEventListener('click', event => {
            if (event.target === modal) closeOrderModal();
        });
    </script>
</body>

</html>
