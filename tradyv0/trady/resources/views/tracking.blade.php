<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tracking History</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="{{ asset('css/index.css') }}">

    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <!-- API Service -->
    <script src="{{ asset('js/api.js') }}"></script>
    <script src="{{ asset('js/currency.js') }}"></script>

    <!-- Custom Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700&family=Inter:wght@300;400;500;600;700&family=Space+Grotesk:wght@500;600;700&family=Inter:wght@300;400;500;600;700&family=Cairo:wght@400;500;600;700&display=swap" rel="stylesheet">

    <script>
        // Set up Tailwind dark mode
        tailwind.config = {
            darkMode: 'class',
        }
    </script>
    <style>
        body {
            background-color: #F3F1E9;
            color: #172822;
            font-family: 'Inter', 'Cairo', sans-serif;
        }

        h1, h2, h3, .font-display {
            font-family: 'Space Grotesk', sans-serif;
        }

        .dark body {
            background-color: #0B141A;
            color: var(--Trady-text-primary);
        }

        /* Class to prevent body scrolling when a modal is open */
        .no-scroll {
            overflow: hidden;
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/Trady.css') }}">
</head>

<body data-page="tracking" class="bg-[#F3F1E9] dark:bg-gray-900 flex justify-center text-[#172822] dark:text-gray-100">

    <!-- Desktop Navbar -->
    <nav id="side-menuDesktop"
        class="absolute md:fixed top-0 left-0 w-3/4 max-w-xs md:w-64 bg-white border-r border-[#174B3C]/10 shadow-sm z-50 transform -translate-x-full md:translate-x-0 transition-transform duration-300 ease-in-out dark:bg-gray-800 dark:border-r dark:border-gray-700 flex flex-col flex-shrink-0 h-screen">
        <div class="flex justify-between items-center p-4 border-b border-[#174B3C]/10 dark:border-gray-700">
            <h1
                class="font-display text-3xl pl-2 font-bold text-[#174B3C] dark:text-teal-300 tracking-tight mb-1 pt-1 flex items-center gap-1.5">
                TradyB<span class="w-2 h-2 rounded-full bg-[#D7E875] inline-block mt-2"></span>
            </h1>
        </div>
        <div class="p-4 overflow-y-auto flex-grow custom-scrollbar">
            <!-- Desktop Nav Links -->
            <div class="hidden md:block mb-6">
                <h3 class="px-2 mb-2 text-xs font-semibold text-[#52635B] dark:text-gray-400 uppercase tracking-wider">Navigation</h3>
                <ul class="space-y-1">
                    <li><a href="{{ url('/') }}"
                            class="flex items-center p-2.5 text-[#172822] hover:bg-teal-50 hover:text-[#174B3C] rounded-xl transition-colors dark:text-gray-200 dark:hover:bg-gray-700"><i
                                data-lucide="home" class="w-5 h-5 mr-3 text-[#52635B] dark:text-gray-400"></i>Home</a></li>
                    <li><a href="{{ url('/notifications') }}"
                            class="flex items-center p-2.5 text-[#172822] hover:bg-teal-50 hover:text-[#174B3C] rounded-xl transition-colors dark:text-gray-200 dark:hover:bg-gray-700"><i
                                data-lucide="bell"
                                class="w-5 h-5 mr-3 text-[#52635B] dark:text-gray-400"></i>Notifications
                            <span data-notification-badge
                                class="hidden ml-auto min-w-5 h-5 px-1.5 text-[10px] font-bold leading-5 text-center text-white bg-[#D7E875] rounded-full"></span>
                        </a></li>
                    <li><a href="{{ url('/orders') }}"
                            class="flex items-center p-2.5 text-[#172822] hover:bg-teal-50 hover:text-[#174B3C] rounded-xl transition-colors dark:text-gray-200 dark:hover:bg-gray-700"><i
                                data-lucide="clipboard-list"
                                class="w-5 h-5 mr-3 text-[#52635B] dark:text-gray-400"></i>Orders</a></li>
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
                            <a href="#" onclick="handleTrackingLogout(); return false;"
                                class="flex items-center p-2.5 text-[#172822] hover:bg-teal-50 hover:text-[#174B3C] rounded-xl transition-colors dark:text-gray-200 dark:hover:bg-gray-700 ml-6"><i
                                    data-lucide="log-out" class="w-5 h-5 mr-3 text-[#52635B] dark:text-gray-400"></i>Logout</a>
                        </div>
                    </li>
                </ul>
            </div>
            <!-- All Screens Menu Items -->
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
                                id="dark-mode-toggle-desktop" class="sr-only peer dark-mode-toggle">
                            <div
                                class="w-11 h-6 bg-gray-200 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-[#174B3C]">
                            </div>
                        </label>
                    </li>
                    <li><a href="{{ url('/tracking') }}"
                            class="flex items-center p-2.5 text-[#174B3C] bg-teal-50 border-l-4 border-[#D7E875] font-semibold dark:bg-[#174B3C]/25 dark:text-teal-300 rounded-r-xl"><i
                                data-lucide="package-search" class="w-5 h-5 mr-3 text-[#174B3C] dark:text-teal-300"></i>Track Orders</a></li>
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
    <div class=" absolute md:relative top-0 left-0 w-3/4 max-w-xs md:w-64 bg-white shadow-xl z-40 transform
        -translate-x-full md:translate-x-0 transition-transform duration-300 ease-in-out dark:bg-gray-800 dark:border-r
        dark:border-gray-700 flex flex-col flex-shrink-0"></div>

    <!-- Overlay -->
    <div id="overlay" class="absolute inset-0 bg-black bg-opacity-40 z-40 hidden"></div>

    <div class="mobile-container w-full relative pb-24 bg-[#F3F1E9] dark:bg-gray-900 min-h-screen">



        <header
            class="flex items-center justify-between p-4 md:px-8 bg-white/95 backdrop-blur-md border-b border-[#174B3C]/10 sticky top-0 z-10 dark:bg-gray-800/95 dark:border-gray-700">
            <div class="flex items-center gap-4">


                <h1
                    class="font-display text-xl md:text-2xl font-bold text-[#174B3C] dark:text-white ml-4 md:ml-2 md:py-1 tracking-tight">
                    Your orders</h1>


            </div>
        </header>

        <!-- Side Menu mobile-->
        <div id="side-menu"
            class="absolute top-0 left-0 h-full w-3/4 max-w-xs bg-white shadow-xl z-50 transform -translate-x-full transition-transform duration-300 ease-in-out dark:bg-gray-800 dark:border-r dark:border-gray-700 md:hidden">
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
                            class="flex items-center p-2.5 text-[#172822] hover:bg-teal-50 hover:text-[#174B3C] rounded-xl transition-colors dark:text-gray-200 dark:hover:bg-gray-700"><i
                                data-lucide="clipboard-list"
                                class="w-5 h-5 mr-3 text-[#52635B] dark:text-gray-400"></i>Orders</a></li>
                    <li><a href="{{ url('/messages') }}"
                            class="flex items-center p-2.5 text-[#172822] hover:bg-teal-50 hover:text-[#174B3C] rounded-xl transition-colors dark:text-gray-200 dark:hover:bg-gray-700"><i
                                data-lucide="message-square"
                                class="w-5 h-5 mr-3 text-[#52635B] dark:text-gray-400"></i>Messages</a></li>
                    <li><a href="#" id="role-panel-link-mobile"
                            class="hidden items-center p-2.5 text-[#172822] hover:bg-teal-50 hover:text-[#174B3C] rounded-xl transition-colors dark:text-gray-200 dark:hover:bg-gray-700"><i
                                data-lucide="layout-dashboard"
                                class="w-5 h-5 mr-3 text-[#52635B] dark:text-gray-400"></i><span>Panel</span></a></li>
                    <li><a href="{{ url('/messages') }}?type=technical_support&openChat=true"
                            class="flex items-center p-2.5 text-[#172822] hover:bg-teal-50 hover:text-[#174B3C] rounded-xl transition-colors dark:text-gray-200 dark:hover:bg-gray-700"><i
                                data-lucide="wrench" class="w-5 h-5 mr-3 text-[#52635B] dark:text-gray-400"></i>Technical
                            Support</a></li>
                    <li class="flex items-center justify-between p-2.5 text-[#172822] dark:text-gray-200">
                        <div class="flex items-center">
                            <i data-lucide="moon" class="w-5 h-5 mr-3 text-[#52635B] dark:text-gray-400"></i>Dark Mode
                        </div>
                        <label for="dark-mode-toggle-mobile" class="inline-flex relative items-center cursor-pointer">
                            <input type="checkbox" value="" id="dark-mode-toggle-mobile"
                                class="sr-only peer dark-mode-toggle">
                            <div
                                class="w-11 h-6 bg-gray-200 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-[#174B3C]">
                            </div>
                        </label>
                    </li>
                    <li><a href="{{ url('/tracking') }}"
                            class="flex items-center p-2.5 text-[#174B3C] bg-teal-50 border-l-4 border-[#D7E875] font-semibold dark:bg-[#174B3C]/25 dark:text-teal-300 rounded-r-xl"><i
                                data-lucide="package-search" class="w-5 h-5 mr-3 text-[#174B3C] dark:text-teal-300"></i>Track Orders</a></li>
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

        <main class="w-full max-w-md md:max-w-4xl mx-auto p-4 md:mt-8">
            <div class="mb-5 md:flex md:items-end md:justify-between md:gap-4">
                <div>
                    <p class="text-xs uppercase tracking-wider font-semibold text-[#66752A]">Order tracking</p>
                    <h2 class="font-display text-2xl md:text-3xl font-bold text-[#172822] dark:text-white">Live order status</h2>
                </div>
                <a href="{{ url('/orders') }}"
                    class="hidden md:inline-flex items-center gap-2 px-4 py-2 rounded-xl border border-[#174B3C]/25 dark:border-gray-700 text-sm font-semibold text-[#174B3C] dark:text-teal-300 hover:bg-[#174B3C] hover:text-white transition-colors dark:hover:bg-[#174B3C]">
                    <i data-lucide="clipboard-list" class="w-4 h-4"></i>
                    Orders
                </a>
            </div>

            <div id="filter-tabs"
                class="flex items-center gap-2 mb-4 overflow-x-auto pb-1 [scrollbar-width:none] [&::-webkit-scrollbar]:hidden [-ms-overflow-style:none]">
                <button data-filter="all"
                    class="filter-btn px-5 py-2 text-sm font-semibold rounded-full whitespace-nowrap shadow-sm transition-colors bg-[#174B3C] dark:bg-[#36715D] text-white">All</button>
                <button data-filter="active"
                    class="filter-btn px-5 py-2 text-sm font-medium rounded-full whitespace-nowrap transition-colors bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 text-gray-600 dark:text-gray-400 hover:border-[#174B3C]/40 hover:text-[#174B3C]">Active</button>
                <button data-filter="delivered"
                    class="filter-btn px-5 py-2 text-sm font-medium rounded-full whitespace-nowrap transition-colors bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 text-gray-600 dark:text-gray-400 hover:border-[#174B3C]/40 hover:text-[#174B3C]">Delivered</button>
                <button data-filter="issues"
                    class="filter-btn px-5 py-2 text-sm font-medium rounded-full whitespace-nowrap transition-colors bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 text-gray-600 dark:text-gray-400 hover:border-[#174B3C]/40 hover:text-[#174B3C]">Issues</button>
            </div>

            <div class="relative mb-5">
                <i data-lucide="search" class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-[#52635B]"></i>
                <input id="tracking-search" type="search" placeholder="Search orders or products"
                    class="w-full pl-10 pr-4 py-3 rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 text-[#172822] dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-[#174B3C]/25 focus:border-[#174B3C]">
            </div>

            <div id="orders-loading" class="py-12 text-center text-[#52635B] dark:text-gray-400">
                <i data-lucide="loader-2" class="w-8 h-8 mx-auto mb-3 animate-spin text-[#174B3C]"></i>
                <p>Loading orders...</p>
            </div>

            <div id="orders-error" class="hidden p-4 rounded-xl border border-red-200 bg-red-50 text-red-700 dark:bg-red-500/10 dark:border-red-500/30 dark:text-red-300"></div>

            <div id="orders-list" class="space-y-4 md:grid md:grid-cols-2 md:gap-5 md:space-y-0"></div>

            <div id="empty-state" class="hidden py-12 text-center text-[#52635B] dark:text-gray-400">
                <div class="w-14 h-14 mx-auto mb-3 rounded-full bg-teal-50 dark:bg-[#174B3C]/30 flex items-center justify-center">
                    <i data-lucide="package-x" class="w-7 h-7 text-[#174B3C] dark:text-teal-300"></i>
                </div>
                <p class="font-medium text-[#172822] dark:text-white">No orders found.</p>
            </div>
        </main>

        <!-- Bottom Navigation Bar -->
        <footer
            class="fixed md:hidden bottom-0 left-0 right-0 max-w-[420px] mx-auto bg-white/95 backdrop-blur-md border-t border-gray-200 z-10 dark:bg-gray-800/95 dark:border-gray-700 pb-safe">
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
                <a href="{{ url('/orders') }}"
                    class="flex flex-col items-center w-1/5 gap-1 text-[#52635B] dark:text-gray-400">
                    <i data-lucide="clipboard-list" class="w-6 h-6"></i>
                    <span class="text-xs">Orders</span>
                </a>
                <a href="{{ url('/') }}"
                    class="flex flex-col items-center w-1/5 gap-1 text-[#52635B] dark:text-gray-400">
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

    <script>
        // Init Lucide icons
        lucide.createIcons();

        // Dark Mode Logic
        const darkModeToggles = document.querySelectorAll('.dark-mode-toggle');
        const html = document.documentElement;

        // Check for saved dark mode preference
        if (localStorage.getItem('darkMode') === 'enabled') {
            html.classList.add('dark');
            darkModeToggles.forEach(toggle => toggle.checked = true);
        }

        darkModeToggles.forEach(toggle => {
            toggle.addEventListener('change', () => {
                const isChecked = toggle.checked;
                darkModeToggles.forEach(t => t.checked = isChecked);
                if (isChecked) {
                    html.classList.add('dark');
                    localStorage.setItem('darkMode', 'enabled');
                } else {
                    html.classList.remove('dark');
                    localStorage.setItem('darkMode', 'disabled');
                }
            });
        });

        function updateMobileAuthUI() {
            const mobileAccountText = document.getElementById('mobile-account-text');
            if (!mobileAccountText) return;
            mobileAccountText.textContent = api.isAuthenticated() ? api.getUserName().split(' ')[0] : 'Account';
        }

        async function handleTrackingLogout() {
            await api.logout();
            updateAuthUI();
            updateMobileAuthUI();
            refreshNotificationBadges();
        }

        function handleMobileAccountClick() {
            if (!api.isAuthenticated()) {
                window.location.href = '{{ url('/') }}';
                return;
            }

            if (confirm('Do you want to logout?')) {
                handleTrackingLogout();
            }
        }

        // --- Side Menu Logic ---
        const menuBtn = document.getElementById('menu-btn');
        const sideMenu = document.getElementById('side-menu');
        const overlay = document.getElementById('overlay');
        const closeMenuBtn = document.getElementById('close-menu-btn');

        function openMenu() {
            sideMenu.classList.remove('-translate-x-full');
            overlay.classList.remove('hidden');
            document.body.classList.add('no-scroll');
        }

        function closeMenu() {
            sideMenu.classList.add('-translate-x-full');
            overlay.classList.add('hidden');
            document.body.classList.remove('no-scroll');
        }

        // Event Listeners
        if (menuBtn) menuBtn.addEventListener('click', openMenu);
        if (closeMenuBtn) closeMenuBtn.addEventListener('click', closeMenu);
        if (overlay) overlay.addEventListener('click', closeMenu);

        updateAuthUI();
        updateMobileAuthUI();
        refreshNotificationBadges();

        const trackingState = {
            filter: 'all',
            search: '',
            orders: [],
        };

        const filterBtns = document.querySelectorAll('.filter-btn');
        const ordersList = document.getElementById('orders-list');
        const emptyState = document.getElementById('empty-state');
        const loadingState = document.getElementById('orders-loading');
        const errorState = document.getElementById('orders-error');
        const searchInput = document.getElementById('tracking-search');

        function escapeHtml(value) {
            return String(value ?? '').replace(/[&<>"']/g, char => ({
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;',
            }[char]));
        }

        function formatDate(value) {
            if (!value) return '-';
            return new Date(value).toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
        }

        function formatMoney(value) {
            return window.TradyCurrency.formatDualPrice(value);
        }

        function statusLabel(status) {
            return {
                pending: 'Pending',
                processing: 'Preparing',
                shipped: 'On the way',
                delivered: 'Delivered',
                cancelled: 'Cancelled',
                refunded: 'Refunded',
            }[status] || status || '-';
        }

        function statusClasses(status) {
            return {
                pending: 'bg-amber-100 text-amber-800 dark:bg-amber-500/20 dark:text-amber-300',
                processing: 'bg-blue-100 text-blue-700 dark:bg-blue-500/20 dark:text-blue-300',
                shipped: 'bg-[#174B3C] text-white dark:bg-[#36715D] dark:text-white',
                delivered: 'bg-green-100 text-green-700 dark:bg-green-500/20 dark:text-green-300',
                cancelled: 'bg-red-100 text-red-700 dark:bg-red-500/20 dark:text-red-300',
                refunded: 'bg-gray-100 text-gray-700 dark:bg-gray-700 dark:text-gray-200',
            }[status] || 'bg-gray-100 text-gray-700 dark:bg-gray-700 dark:text-gray-200';
        }

        function progressPercent(status) {
            return {
                pending: 15,
                processing: 45,
                shipped: 75,
                delivered: 100,
                cancelled: 100,
                refunded: 100,
            }[status] || 0;
        }

        function groupForStatus(status) {
            if (['pending', 'processing', 'shipped'].includes(status)) return 'active';
            if (status === 'delivered') return 'delivered';
            if (['cancelled', 'refunded'].includes(status)) return 'issues';
            return 'all';
        }

        function latestEvent(order) {
            const events = order.tracking_events || [];
            return events.length ? events[events.length - 1] : null;
        }

        function orderMatches(order) {
            const filterMatch = trackingState.filter === 'all' || groupForStatus(order.status) === trackingState.filter;
            if (!filterMatch) return false;

            const search = trackingState.search.toLowerCase();
            if (!search) return true;

            const haystack = [
                order.order_number,
                order.shipping_name,
                order.shipping_city,
                ...(order.items || []).map(item => item.product_name || item.product?.name),
            ].filter(Boolean).join(' ').toLowerCase();

            return haystack.includes(search);
        }

        function orderCard(order) {
            const event = latestEvent(order);
            const percent = progressPercent(order.status);
            const destination = [order.shipping_city, order.shipping_country].filter(Boolean).join(', ') || 'No destination';
            const itemCount = order.items?.length || 0;
            const barColor = ['cancelled', 'refunded'].includes(order.status) ? 'bg-red-500' : (order.status === 'delivered' ? 'bg-emerald-500' : 'bg-[#174B3C]');
            const stepOrder = ['pending', 'processing', 'shipped', 'delivered'];
            const currentIdx = stepOrder.indexOf(order.status);
            const miniSteps = [
                { key: 'pending', label: 'Order Placed' },
                { key: 'processing', label: 'Preparing' },
                { key: 'shipped', label: 'In Transit' },
                { key: 'delivered', label: 'Delivered' },
            ].map((s, idx) => {
                const isCancelled = ['cancelled', 'refunded'].includes(order.status);
                const state = isCancelled ? 'pending' : (order.status === 'delivered' || idx < currentIdx ? 'complete' : (idx === currentIdx ? 'current' : 'pending'));
                const dotHtml = state === 'complete'
                    ? '<span class="w-4 h-4 rounded-full bg-[#174B3C] text-white flex items-center justify-center flex-shrink-0"><i data-lucide="check" class="w-2.5 h-2.5"></i></span>'
                    : (state === 'current'
                        ? '<span class="relative flex h-4 w-4 items-center justify-center flex-shrink-0"><span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-[#D7E875] opacity-60"></span><span class="relative inline-flex rounded-full h-3 w-3 bg-[#D7E875]"></span></span>'
                        : '<span class="w-4 h-4 rounded-full bg-gray-200 dark:bg-gray-700 flex-shrink-0"></span>');
                const lineHtml = idx < 3
                    ? `<span class="w-0.5 h-3 ml-[7px] ${state === 'complete' ? 'bg-[#174B3C]' : 'bg-gray-200 dark:bg-gray-700'}"></span>`
                    : '';
                const textClass = state === 'complete'
                    ? 'text-[#174B3C] dark:text-teal-300 font-medium'
                    : (state === 'current' ? 'text-[#172822] dark:text-white font-semibold' : 'text-gray-400 dark:text-gray-500');
                return `
                    <div class="flex flex-col">
                        <div class="flex items-center gap-2.5">
                            ${dotHtml}
                            <span class="text-xs ${textClass}">${s.label}</span>
                        </div>
                        ${lineHtml}
                    </div>
                `;
            }).join('');

            return `
                <a href="{{ url('/live-tracking') }}?order=${order.id}"
                    class="block bg-white dark:bg-gray-800 rounded-2xl p-5 shadow-sm border border-gray-100 dark:border-gray-700 active:scale-[0.99] transition-all hover:shadow-md hover:border-[#174B3C]/30">
                    <div class="flex justify-between items-start gap-3 mb-4">
                        <div>
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold ${statusClasses(order.status)}">${statusLabel(order.status)}</span>
                            <h3 class="font-display mt-3 text-lg font-bold text-[#172822] dark:text-white">#${escapeHtml(order.order_number || order.id)}</h3>
                            <p class="text-sm text-[#52635B] dark:text-gray-400">${escapeHtml(destination)}</p>
                        </div>
                        <div class="w-12 h-12 bg-teal-50 dark:bg-[#174B3C]/30 rounded-xl flex items-center justify-center">
                            <i data-lucide="package-search" class="w-6 h-6 text-[#174B3C] dark:text-teal-300"></i>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-3 mb-4 text-sm">
                        <div>
                            <p class="text-xs text-[#52635B] dark:text-gray-500">Placed</p>
                            <p class="font-semibold text-[#172822] dark:text-gray-100">${formatDate(order.created_at)}</p>
                        </div>
                        <div>
                            <p class="text-xs text-[#52635B] dark:text-gray-500">Total</p>
                            <p class="font-semibold text-[#174B3C] dark:text-teal-300">${formatMoney(order.total)}</p>
                        </div>
                    </div>
                    <div class="mb-4 p-3 rounded-2xl bg-[#F3F1E9] dark:bg-gray-900/50 border border-gray-100 dark:border-gray-700/70">
                        <div class="flex items-center justify-between mb-2 text-xs text-[#52635B] dark:text-gray-400">
                            <span>${itemCount} item${itemCount === 1 ? '' : 's'}</span>
                            <span class="font-semibold text-[#174B3C] dark:text-teal-300">${percent}%</span>
                        </div>
                        <div class="relative w-full h-2 bg-gray-200 dark:bg-gray-700 rounded-full overflow-hidden mb-3">
                            <div class="absolute left-0 top-0 h-full ${barColor} rounded-full transition-all duration-300" style="width: ${percent}%"></div>
                        </div>
                        <div class="flex flex-col">${miniSteps}</div>
                    </div>
                    <div class="flex items-start gap-2 text-sm text-[#52635B] dark:text-gray-400">
                        <i data-lucide="map-pin" class="w-4 h-4 mt-0.5 flex-shrink-0 text-[#66752A]"></i>
                        <span>${escapeHtml(event?.message || event?.title || 'No tracking updates yet.')}</span>
                    </div>
                </a>
            `;
        }

        function renderOrders() {
            const visible = trackingState.orders.filter(orderMatches);

            ordersList.innerHTML = visible.map(orderCard).join('');
            emptyState.classList.toggle('hidden', visible.length > 0);
            lucide.createIcons();
        }

        function setActiveFilter(activeBtn) {
            filterBtns.forEach(btn => {
                const isActive = btn === activeBtn;
                btn.classList.toggle('bg-[#174B3C]', isActive);
                btn.classList.toggle('dark:bg-[#36715D]', isActive);
                btn.classList.toggle('text-white', isActive);
                btn.classList.toggle('font-semibold', isActive);
                btn.classList.toggle('shadow-sm', isActive);
                btn.classList.toggle('bg-white', !isActive);
                btn.classList.toggle('dark:bg-gray-800', !isActive);
                btn.classList.toggle('border', !isActive);
                btn.classList.toggle('border-gray-200', !isActive);
                btn.classList.toggle('dark:border-gray-700', !isActive);
                btn.classList.toggle('text-gray-600', !isActive);
                btn.classList.toggle('dark:text-gray-400', !isActive);
            });
        }

        async function loadTrackingOrders() {
            loadingState.classList.remove('hidden');
            errorState.classList.add('hidden');
            ordersList.innerHTML = '';
            emptyState.classList.add('hidden');

            if (!api.isAuthenticated()) {
                loadingState.classList.add('hidden');
                ordersList.innerHTML = `
                    <div class="bg-white dark:bg-gray-800 border border-gray-100 dark:border-gray-700 rounded-2xl p-6 text-center shadow-sm">
                        <div class="w-12 h-12 mx-auto mb-3 rounded-full bg-teal-50 dark:bg-[#174B3C]/30 flex items-center justify-center">
                            <i data-lucide="user-lock" class="w-6 h-6 text-[#174B3C] dark:text-teal-300"></i>
                        </div>
                        <h3 class="font-display font-bold text-[#172822] dark:text-white mb-2">Sign in to track orders</h3>
                        <a href="{{ url('/') }}" class="inline-flex items-center justify-center px-5 py-2.5 rounded-xl bg-[#174B3C] hover:bg-[#36715D] text-white font-semibold transition-colors">Login</a>
                    </div>
                `;
                lucide.createIcons();
                return;
            }

            try {
                const result = await api.getOrders({ per_page: 50, status: 'all' });
                trackingState.orders = result.data || [];
                loadingState.classList.add('hidden');
                renderOrders();
            } catch (error) {
                loadingState.classList.add('hidden');
                errorState.textContent = error.message || 'Failed to load orders.';
                errorState.classList.remove('hidden');
            }
        }

        filterBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                trackingState.filter = btn.dataset.filter;
                setActiveFilter(btn);
                renderOrders();
            });
        });

        searchInput?.addEventListener('input', event => {
            trackingState.search = event.target.value.trim();
            renderOrders();
        });

        loadTrackingOrders();

    </script>
</body>

</html>
