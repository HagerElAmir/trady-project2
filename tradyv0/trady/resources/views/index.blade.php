<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TradyB Shop</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="{{ asset('css/index.css') }}">


    <!-- Swiper.js for the image slider -->
    <link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css" />
    <script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>

    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <!-- API Service -->
    <script src="{{ asset('js/api.js') }}"></script>
    <script src="{{ asset('js/currency.js') }}"></script>
    <script src="{{ asset('js/product-offers.js') }}"></script>

    <!-- Custom Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700&family=Inter:wght@300;400;500;600;700&family=Cairo:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        
        body { font-family: 'Inter', sans-serif; }
        .font-display { font-family: 'Space Grotesk', sans-serif; }
        .categories-swiper .swiper-slide {
            width: auto !important;
            flex-shrink: 0;
        }
        .featured-products-swiper .swiper-wrapper,
        .best-sellers-swiper .swiper-wrapper {
            display: grid !important;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 0.75rem;
            transform: none !important;
        }
        .featured-products-swiper .swiper-slide,
        .best-sellers-swiper .swiper-slide {
            width: 100% !important;
            margin-right: 0 !important;
            height: auto;
        }
        @media (min-width: 768px) {
            .featured-products-swiper .swiper-wrapper,
            .best-sellers-swiper .swiper-wrapper {
                grid-template-columns: repeat(3, minmax(0, 1fr));
                gap: 1rem;
            }
        }
        @media (min-width: 1024px) {
            .featured-products-swiper .swiper-wrapper,
            .best-sellers-swiper .swiper-wrapper {
                grid-template-columns: repeat(4, minmax(0, 1fr));
                gap: 1rem;
            }
        }
    </style>

    <script>
        // Set up Tailwind dark mode
        tailwind.config = {
            darkMode: 'class',
        }
    </script>
    <link rel="stylesheet" href="{{ asset('css/Trady.css') }}">
</head>

<body data-page="home" class="flex justify-center">

    <!--desktop navbar-->
    <nav id="side-menuDesktop"
        class="absolute md:fixed top-0 left-0 h-screen w-3/4 max-w-xs md:w-64 bg-white border-r border-teal-100 z-50 transform -translate-x-full md:translate-x-0 transition-transform duration-300 ease-in-out dark:bg-[#172822] dark:border-teal-900 flex flex-col flex-shrink-0">
        <div class="p-6 border-b border-teal-50 dark:border-teal-900/60">
            <h1 class="text-3xl font-bold text-[#174B3C] dark:text-teal-300 font-display tracking-tight">
                TradyB
            </h1>
            <p class="text-xs text-[#52635B] dark:text-teal-200/70 mt-0.5">Wholesale &amp; Retail Marketplace</p>
        </div>
        <div class="p-4 overflow-y-auto flex-grow custom-scrollbar">
            <!-- Desktop Nav Links -->
            <div class="hidden md:block mb-6">
                <h3 class="px-4 mb-2 text-[11px] font-semibold text-gray-400 uppercase tracking-wider">Navigation</h3>
                <ul class="space-y-1.5">
                    <li><a href="#"
                            class="group flex items-center gap-3 px-4 py-2.5 rounded-xl bg-[#174B3C] text-white shadow-sm font-medium transition-all duration-200"><i
                                data-lucide="home" class="w-5 h-5"></i>Home</a></li>
                    <li><a href="{{ url('/notifications') }}"
                            class="group flex items-center gap-3 px-4 py-2.5 rounded-xl text-[#52635B] hover:bg-teal-50 hover:text-[#174B3C] dark:text-gray-200 dark:hover:bg-teal-900/30 dark:hover:text-teal-300 transition-all duration-200 font-medium"><i
                                data-lucide="bell"
                                class="w-5 h-5 text-[#52635B] group-hover:text-[#174B3C] dark:text-gray-400"></i>Notifications
                            <span data-notification-badge
                                class="hidden ml-auto min-w-5 h-5 px-1.5 text-[10px] font-bold leading-5 text-center text-[#172822] bg-[#D7E875] rounded-full"></span>
                        </a></li>
                    <li><a href="{{ url('/orders') }}"
                            class="group flex items-center gap-3 px-4 py-2.5 rounded-xl text-[#52635B] hover:bg-teal-50 hover:text-[#174B3C] dark:text-gray-200 dark:hover:bg-teal-900/30 dark:hover:text-teal-300 transition-all duration-200 font-medium"><i
                                data-lucide="clipboard-list"
                                class="w-5 h-5 text-[#52635B] group-hover:text-[#174B3C] dark:text-gray-400"></i>Orders</a></li>
                    <li><a href="{{ url('/messages') }}"
                            class="group flex items-center gap-3 px-4 py-2.5 rounded-xl text-[#52635B] hover:bg-teal-50 hover:text-[#174B3C] dark:text-gray-200 dark:hover:bg-teal-900/30 dark:hover:text-teal-300 transition-all duration-200 font-medium"><i
                                data-lucide="message-square"
                                class="w-5 h-5 text-[#52635B] group-hover:text-[#174B3C] dark:text-gray-400"></i>Messages</a></li>
                    <li id="login-btn-desktop">
                        <a href="#" onclick="showAuthModal(); closeMenu(); return false;"
                            class="group flex items-center gap-3 px-4 py-2.5 rounded-xl text-[#52635B] hover:bg-teal-50 hover:text-[#174B3C] dark:text-gray-200 dark:hover:bg-teal-900/30 dark:hover:text-teal-300 transition-all duration-200 font-medium"><i
                                data-lucide="user" class="w-5 h-5 text-[#52635B] group-hover:text-[#174B3C] dark:text-gray-400"></i>Login</a>
                    </li>
                    <li id="logout-btn-desktop" class="hidden">
                        <div class="flex flex-col space-y-1">
                            <div class="flex items-center gap-3 px-4 py-2 text-[#174B3C] font-semibold dark:text-teal-300">
                                <i data-lucide="user-check" class="w-5 h-5"></i>
                                <span id="user-name-display">Logged in</span>
                            </div>
                            <a href="#" id="role-panel-link-desktop"
                                class="hidden items-center gap-3 px-4 py-2 rounded-xl text-[#52635B] hover:bg-teal-50 hover:text-[#174B3C] dark:text-gray-200 dark:hover:bg-teal-900/30 ml-4 transition-all duration-200 font-medium"><i
                                    data-lucide="layout-dashboard" class="w-5 h-5 text-[#52635B] dark:text-gray-400"></i><span>Panel</span></a>
                            <a href="#" onclick="handleLogout(); return false;"
                                class="flex items-center gap-3 px-4 py-2 rounded-xl text-[#52635B] hover:bg-teal-50 hover:text-[#174B3C] dark:text-gray-200 dark:hover:bg-teal-900/30 ml-4 transition-all duration-200 font-medium"><i
                                    data-lucide="log-out" class="w-5 h-5 text-[#52635B] dark:text-gray-400"></i>Logout</a>
                        </div>
                    </li>
                </ul>
            </div>
            <!-- All Screens Menu Items -->
            <div>
                <h3 class="px-4 mb-2 text-[11px] font-semibold text-gray-400 uppercase tracking-wider">Settings</h3>
                <ul class="space-y-1.5">
                    <li><a href="{{ url('/messages') }}?type=technical_support&openChat=true"
                            class="group flex items-center gap-3 px-4 py-2.5 rounded-xl text-[#52635B] hover:bg-teal-50 hover:text-[#174B3C] dark:text-gray-200 dark:hover:bg-teal-900/30 dark:hover:text-teal-300 transition-all duration-200 font-medium"><i
                                data-lucide="wrench" class="w-5 h-5 text-[#52635B] group-hover:text-[#174B3C] dark:text-gray-400"></i>Technical
                            Support</a></li>
                    <li class="flex items-center justify-between px-4 py-2.5 text-[#52635B] dark:text-gray-200 font-medium">
                        <div class="flex items-center gap-3"><i data-lucide="moon"
                                class="w-5 h-5 text-[#52635B] dark:text-gray-400"></i>Dark Mode</div>
                        <label for="dark-mode-toggle-desktop"
                            class="inline-flex relative items-center cursor-pointer"><input type="checkbox" value=""
                                id="dark-mode-toggle-desktop" class="dark-mode-toggle sr-only peer">
                            <div
                                class="w-11 h-6 bg-gray-200 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-[#174B3C]">
                            </div>
                        </label>
                    </li>
                    <li><a href="{{ url('/tracking') }}"
                            class="group flex items-center gap-3 px-4 py-2.5 rounded-xl text-[#52635B] hover:bg-teal-50 hover:text-[#174B3C] dark:text-gray-200 dark:hover:bg-teal-900/30 dark:hover:text-teal-300 transition-all duration-200 font-medium"><i
                                data-lucide="package-search"
                                class="w-5 h-5 text-[#52635B] group-hover:text-[#174B3C] dark:text-gray-400"></i>Track Orders</a></li>
                    <li><a href="#" onclick="showToast('Coming soon'); return false;"
                            class="group flex items-center gap-3 px-4 py-2.5 rounded-xl text-[#52635B] hover:bg-teal-50 hover:text-[#174B3C] dark:text-gray-200 dark:hover:bg-teal-900/30 dark:hover:text-teal-300 transition-all duration-200 font-medium"><i
                                data-lucide="bot"
                                class="w-5 h-5 text-[#52635B] group-hover:text-[#174B3C] dark:text-gray-400"></i>Chat Bot</a></li>
                </ul>
                <div class="mt-5 pt-4 border-t border-teal-50 dark:border-teal-900/60">
                    <a href="{{ url('/special-order') }}"
                        class="flex items-center justify-center gap-2.5 px-4 py-3 rounded-xl bg-gradient-to-r from-[#174B3C] to-[#36715D] text-white shadow-md hover:shadow-lg transition-all font-semibold">
                        <i data-lucide="sparkles" class="w-5 h-5 text-[#66752A]"></i>
                        <span>Special Order</span>
                    </a>
                </div>
            </div>
        </div>
    </nav>
    <div class=" mobile-container w-full relative pb-24 overflow-hidden dark:bg-gray-900">

        <!-- Side Menu mobile-->
        <div id="side-menu"
            class="absolute top-0 left-0 h-full w-3/4 max-w-xs bg-white shadow-xl z-50 transform -translate-x-full transition-transform duration-300 ease-in-out dark:bg-gray-800 dark:border-r dark:border-gray-700">
            <div class="flex justify-between items-center p-4 border-b border-gray-100 dark:border-gray-700">
                <h2 class="text-xl font-bold text-[#174B3C] dark:text-teal-300 font-display">Menu</h2>
                <button id="close-menu-btn"><i data-lucide="x"
                        class="w-6 h-6 text-gray-600 dark:text-gray-300"></i></button>
            </div>
            <div class="p-4">
                <ul class="space-y-2">
                    <li><a href="{{ url('/messages') }}?type=technical_support&openChat=true"
                            class="flex items-center p-2 text-gray-700 hover:bg-teal-50 hover:text-[#174B3C] rounded-lg dark:text-gray-200 dark:hover:bg-gray-700 transition-colors"><i
                                data-lucide="wrench" class="w-5 h-5 mr-3 text-gray-400 dark:text-gray-400"></i>Technical
                            Support</a></li>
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
                    class="flex items-center p-3 mt-4 mb-4 rounded-xl bg-gradient-to-r from-[#174B3C] to-[#36715D] text-white shadow-md">
                    <i data-lucide="sparkles" class="w-5 h-5 mr-3 text-[#66752A]"></i>
                    <span class="font-bold">Special Order</span>
                </a>
            </div>
        </div>


        <!-- Country Selector Modal -->
        <div id="country-modal" role="dialog" aria-modal="true" aria-labelledby="country-modal-title" aria-describedby="country-modal-description" aria-hidden="true" tabindex="-1"
            class="hidden country-selector-dialog bg-white rounded-2xl shadow-2xl z-50 flex flex-col dark:bg-gray-800">
            <div class="p-4 border-b border-gray-100 dark:border-gray-700 sticky top-0 bg-white dark:bg-gray-800 rounded-t-2xl">
                <div class="flex justify-between items-center mb-4">
                    <div><h2 id="country-modal-title" class="text-xl font-bold text-[#172822] dark:text-white font-display">Choose your browsing country</h2>
                        <p id="country-modal-description" class="mt-1 text-xs text-gray-500 dark:text-gray-400">This changes displayed currency only. Your saved delivery address stays the same.</p></div>
                    <button id="close-country-modal-btn"><i data-lucide="x"
                            class="w-6 h-6 text-gray-600 dark:text-gray-300"></i><span class="sr-only">Close country selector</span></button>
                </div>
                <!-- Country Search Input -->
                <div class="relative">
                    <input type="search" id="country-search-input" autocomplete="off" aria-label="Search countries" placeholder="Search country or currency..."
                        class="w-full py-2 pl-10 pr-4 text-gray-700 bg-gray-100 border-2 border-transparent rounded-full focus:outline-none focus:border-[#174B3C] focus:bg-white dark:bg-gray-700 dark:text-gray-200 dark:placeholder-gray-400">
                    <div class="absolute inset-y-0 left-0 flex items-center pl-3">
                        <i data-lucide="search" class="w-5 h-5 text-gray-400"></i>
                    </div>
                </div>
            </div>
            <div class="p-4 flex-grow overflow-y-auto">
                    <ul id="country-list" class="space-y-2" role="listbox" aria-label="Available browsing countries">
                    <li><a href="#" data-country-code="eg"
                            class="country-item flex items-center gap-3 p-3 text-gray-700 border border-transparent hover:border-teal-200 hover:bg-teal-50 rounded-xl dark:text-gray-300 dark:hover:bg-gray-700 dark:hover:border-teal-500/30 transition-colors">
                            <img class="h-10 w-10 rounded-full" src="https://img.icons8.com/color/48/egypt-circular.png" alt="Egypt">
                            <span class="min-w-0 flex-1">
                                <span class="block font-semibold text-gray-800 dark:text-white">Egypt</span>
                                <span class="block text-xs text-gray-500 dark:text-gray-400">EGP · 1 USD = 50 EGP</span>
                            </span>
                            <i data-lucide="check" class="country-selected-icon hidden w-5 h-5 text-[#174B3C] dark:text-teal-400"></i>
                        </a></li>
                    <li><a href="#" data-country-code="sa"
                            class="country-item flex items-center gap-3 p-3 text-gray-700 border border-transparent hover:border-teal-200 hover:bg-teal-50 rounded-xl dark:text-gray-300 dark:hover:bg-gray-700 dark:hover:border-teal-500/30 transition-colors">
                            <img class="h-10 w-10 rounded-full" src="https://img.icons8.com/color/48/saudi-arabia-circular.png" alt="Saudi Arabia">
                            <span class="min-w-0 flex-1">
                                <span class="block font-semibold text-gray-800 dark:text-white">Saudi Arabia</span>
                                <span class="block text-xs text-gray-500 dark:text-gray-400">SAR · 1 USD = 3.75 SAR</span>
                            </span>
                            <i data-lucide="check" class="country-selected-icon hidden w-5 h-5 text-[#174B3C] dark:text-teal-400"></i>
                        </a></li>
                    <li><a href="#" data-country-code="cn"
                            class="country-item flex items-center gap-3 p-3 text-gray-700 border border-transparent hover:border-teal-200 hover:bg-teal-50 rounded-xl dark:text-gray-300 dark:hover:bg-gray-700 dark:hover:border-teal-500/30 transition-colors">
                            <img class="h-10 w-10 rounded-full" src="https://img.icons8.com/color/48/china-circular.png" alt="China">
                            <span class="min-w-0 flex-1">
                                <span class="block font-semibold text-gray-800 dark:text-white">China</span>
                                <span class="block text-xs text-gray-500 dark:text-gray-400">CNY · 1 USD = 6.77 CNY</span>
                            </span>
                            <i data-lucide="check" class="country-selected-icon hidden w-5 h-5 text-[#174B3C] dark:text-teal-400"></i>
                        </a></li>
                    <li><a href="#" data-country-code="us"
                            class="country-item flex items-center gap-3 p-3 text-gray-700 border border-transparent hover:border-teal-200 hover:bg-teal-50 rounded-xl dark:text-gray-300 dark:hover:bg-gray-700 dark:hover:border-teal-500/30 transition-colors">
                            <img class="h-10 w-10 rounded-full" src="https://img.icons8.com/color/48/usa-circular.png" alt="United States">
                            <span class="min-w-0 flex-1">
                                <span class="block font-semibold text-gray-800 dark:text-white">United States</span>
                                <span class="block text-xs text-gray-500 dark:text-gray-400">USD · display USD only</span>
                            </span>
                            <i data-lucide="check" class="country-selected-icon hidden w-5 h-5 text-[#174B3C] dark:text-teal-400"></i>
                        </a></li>
                    <li><a href="#" data-country-code="ae"
                            class="country-item flex items-center gap-3 p-3 text-gray-700 border border-transparent hover:border-teal-200 hover:bg-teal-50 rounded-xl dark:text-gray-300 dark:hover:bg-gray-700 dark:hover:border-teal-500/30 transition-colors">
                            <img class="h-10 w-10 rounded-full" src="https://img.icons8.com/color/48/united-arab-emirates-circular.png" alt="United Arab Emirates">
                            <span class="min-w-0 flex-1">
                                <span class="block font-semibold text-gray-800 dark:text-white">United Arab Emirates</span>
                                <span class="block text-xs text-gray-500 dark:text-gray-400">AED · 1 USD = 3.67 AED</span>
                            </span>
                            <i data-lucide="check" class="country-selected-icon hidden w-5 h-5 text-[#174B3C] dark:text-teal-400"></i>
                        </a></li>
                </ul>
            </div>
        </div>

        <!-- Header Section -->
        <header
            class="sticky top-0 z-40 flex items-center justify-between px-4 py-3 bg-white/95 backdrop-blur-md border-b border-gray-100 dark:bg-[#172822]/95 dark:border-teal-900/50">
            <div class="home-header-mobile-brand flex items-center gap-3 md:hidden">
                <button id="menu-btn" class="p-1.5 -ml-1.5 rounded-xl hover:bg-teal-50 dark:hover:bg-teal-900/30 transition"><i data-lucide="menu"
                        class="w-6 h-6 text-[#174B3C] dark:text-teal-300"></i></button>
                <h1
                    class="text-xl font-bold text-[#174B3C] dark:text-teal-300 font-display">
                    TradyB
                </h1>
            </div>


            <!-- Search Bar Section for desktop -->
            <form action="{{ url('/search') }}" method="GET" data-search-form
                class="home-search home-search--desktop relative items-center hidden md:flex">
                <input type="search" name="q" placeholder="Search products, factories, categories..."
                    class="w-full py-2.5 pl-11 pr-4 text-sm text-[#172822] bg-[#F3F1E9] border border-teal-100 rounded-xl focus:outline-none focus:border-[#174B3C] focus:ring-2 focus:ring-teal-100 focus:bg-white dark:bg-gray-800 dark:border-teal-900 dark:text-gray-200 dark:placeholder-gray-400 transition">
                <div class="absolute inset-y-0 left-0 flex items-center pl-4">
                    <i data-lucide="search" class="w-4 h-4 text-[#52635B]"></i>
                </div>
            </form>

            <div class="home-header-actions flex items-center gap-2 md:mr-2">
                <a href="{{ url('/search') }}" class="md:hidden p-2 rounded-xl text-[#174B3C] hover:bg-teal-50 dark:text-teal-300 transition" aria-label="Search">
                    <i data-lucide="search" class="w-5 h-5"></i>
                </a>
                <a href="{{ url('/notifications') }}" class="home-header-icon relative p-2 rounded-xl text-[#174B3C] hover:bg-teal-50 dark:text-teal-300 transition" aria-label="Notifications">
                    <i data-lucide="bell" class="w-5 h-5"></i>
                    <span data-notification-badge class="hidden absolute top-1 right-1 min-w-4 h-4 px-1 rounded-full bg-[#D7E875] text-[9px] leading-4 text-center text-[#172822]"></span>
                </a>
                <a href="{{ url('/cart') }}" class="home-header-icon p-2 rounded-xl text-[#174B3C] hover:bg-teal-50 dark:text-teal-300 transition" aria-label="Shopping cart">
                    <i data-lucide="shopping-cart" class="w-5 h-5"></i>
                </a>
                <button id="desktop-country-btn" type="button" class="home-header-icon home-country-button hidden md:inline-flex rounded-xl text-[#174B3C] hover:bg-teal-50 dark:text-teal-300 transition" aria-label="Choose browsing country and currency" aria-haspopup="dialog" aria-controls="country-modal" aria-expanded="false">
                    <span id="desktop-country-flag" class="home-country-flag"><i data-lucide="globe-2" aria-hidden="true"></i></span>
                    <span id="desktop-country-label">Egypt · EGP</span>
                    <i data-lucide="chevron-down" class="home-country-chevron" aria-hidden="true"></i>
                </button>
                <button id="mobile-country-btn" type="button" class="home-header-icon home-country-button inline-flex md:hidden rounded-xl text-[#174B3C] hover:bg-teal-50 dark:text-teal-300 transition" aria-label="Choose browsing country and currency" aria-haspopup="dialog" aria-controls="country-modal" aria-expanded="false">
                    <span id="mobile-country-flag" class="home-country-flag"><i data-lucide="globe-2" aria-hidden="true"></i></span>
                    <span id="mobile-country-label">EG</span>
                    <i data-lucide="chevron-down" class="home-country-chevron" aria-hidden="true"></i>
                </button>
                <a href="{{ url('/orders') }}" onclick="if (!api.isAuthenticated()) { showAuthModal(); return false; }" class="home-account-link inline-flex items-center gap-2 p-2 md:px-3 md:py-2 rounded-xl border border-teal-100 text-sm font-semibold text-[#174B3C] hover:bg-teal-50 dark:border-teal-900 dark:text-teal-300 transition" aria-label="Account or sign in">
                    <i data-lucide="user-round" class="w-5 h-5"></i>
                    <span class="hidden lg:inline">Account</span>
                </a>
            </div>
        </header>

        <main class="home-main bg-[#F3F1E9] dark:bg-gray-900">
            <div class="home-intro-stack">

            <!-- Search Bar Section Mobile -->
            <form action="{{ url('/search') }}" method="GET" data-search-form
                class="relative flex items-center md:hidden">
                <input type="search" name="q" placeholder="Search products, suppliers, SKU..."
                    class="w-full py-2.5 pl-10 pr-4 text-sm text-[#172822] bg-white border border-teal-100 rounded-full shadow-xs focus:outline-none focus:border-[#174B3C] focus:ring-2 focus:ring-teal-100 dark:bg-gray-800 dark:border-gray-700 dark:text-gray-200 dark:placeholder-gray-400">
                <div class="absolute inset-y-0 left-0 flex items-center pl-3.5">
                    <i data-lucide="search" class="w-4 h-4 text-[#52635B]"></i>
                </div>
            </form>

            <section id="home-announcement-ticker" class="home-announcement-ticker hidden" aria-label="Marketplace announcements">
                <div class="home-announcement-label">
                    <i data-lucide="radio" aria-hidden="true"></i>
                    <span id="home-announcement-label-text">Marketplace updates</span>
                </div>
                <div class="home-announcement-viewport">
                    <div id="home-announcement-track" class="home-announcement-track">
                        <ul id="home-announcement-track-primary" class="home-announcement-group"></ul>
                        <ul id="home-announcement-track-copy" class="home-announcement-group" aria-hidden="true"></ul>
                    </div>
                </div>
                <span id="home-announcement-demo-badge" class="home-demo-env-badge hidden">Local demo</span>
            </section>

            <section class="home-hero reveal-up" aria-labelledby="home-hero-title">
                <div class="home-hero-copy">
                    <p class="home-eyebrow"><span></span> Sourcing, made clear</p>
                    <h2 id="home-hero-title">Find the Right Products.<br><em>Source Smarter.</em></h2>
                    <p class="home-hero-description">Discover products from trusted factories and sellers, compare prices, and find the right deals for your business.</p>
                    <div class="home-hero-actions">
                        <a href="{{ url('/search') }}" class="home-button home-button--primary">Explore Products <i data-lucide="arrow-up-right" aria-hidden="true"></i></a>
                        <a href="#discover-factories" class="home-button home-button--quiet">Discover Factories <i data-lucide="arrow-down-right" aria-hidden="true"></i></a>
                    </div>
                    <div class="home-hero-proof"><i data-lucide="check-circle-2" aria-hidden="true"></i><span>Compare factory and TradyB Store offers in one place</span></div>
                </div>
                <div class="home-hero-showcase">
                    <div class="home-showcase-topline"><span>Marketplace selection</span><span id="home-hero-position">Live listings</span></div>
                    <div class="swiper-container hero-swiper">
                        <div class="swiper-wrapper" id="hero-slider-wrapper">
                            <div class="swiper-slide home-hero-feature home-hero-feature--empty">
                                <div class="home-hero-feature-art"><i data-lucide="package-search" aria-hidden="true"></i></div>
                                <div class="home-hero-feature-details"><span class="home-feature-label">From the marketplace</span><h3>Product listings are loading</h3><p>See supplier details and pricing once the latest listings are ready.</p></div>
                            </div>
                        </div>
                        <div class="home-hero-controls"><div class="swiper-pagination"></div><span>Products currently listed</span></div>
                    </div>
                </div>
            </section>
            </div>

            <section class="home-special-order reveal-up" aria-labelledby="home-special-order-title">
                <div class="home-special-order-stars" aria-hidden="true">
                    <i data-lucide="sparkle" class="home-special-order-star"></i>
                    <i data-lucide="star" class="home-special-order-star"></i>
                    <i data-lucide="sparkles" class="home-special-order-star"></i>
                </div>
                <div class="home-special-order-copy">
                    <p class="home-eyebrow"><span></span>Need a tailored source?</p>
                    <h2 id="home-special-order-title">Make your next find a Special Order.</h2>
                    <p>Can't find what you're looking for? Tell us what you need, and we'll help you source it.</p>
                </div>
                <a href="{{ url('/special-order') }}" class="home-special-order-link">Start a Special Order <i data-lucide="arrow-up-right" aria-hidden="true"></i></a>
            </section>

            <section id="shop-by-category" class="home-section reveal-up" aria-labelledby="home-category-title">
                <div class="home-section-heading">
                    <div><p class="home-eyebrow">Explore the marketplace</p><h2 id="home-category-title">Shop by category</h2><p>Start with the product range your business needs.</p></div>
                    <a href="{{ url('/search') }}" class="home-text-link">Browse all products <i data-lucide="arrow-up-right" aria-hidden="true"></i></a>
                </div>
                <div id="home-categories-wrapper" class="home-category-grid" aria-live="polite">
                    <div class="home-category-loading"><i data-lucide="layers-3" aria-hidden="true"></i><span>Loading available categories…</span></div>
                </div>
            </section>

            <section id="featured-products" class="home-section home-listings-section reveal-up" aria-labelledby="featured-products-title">
                <div class="home-section-heading">
                    <div><p class="home-eyebrow">Selected from active listings</p><h2 id="featured-products-title">Featured products</h2><p>Compare supplier offers and ordering details before you choose.</p></div>
                    <a href="{{ url('/search') }}" class="home-text-link">See all products <i data-lucide="arrow-up-right" aria-hidden="true"></i></a>
                </div>

                <div class="home-listings-block">
                    <div class="home-listings-heading">
                        <div><h3>Featured listings</h3><p>Products selected for discovery on TradyB.</p></div>
                        <div class="home-listing-controls">
                            <div class="home-filter-pills" role="group" aria-label="Filter featured offers by supplier type">
                                <button onclick="filterPriceType('featured', 'all', this)" class="price-filter-btn active-pill" type="button">All</button>
                                <button onclick="filterPriceType('featured', 'factory', this)" class="price-filter-btn" type="button">Factory</button>
                                <button onclick="filterPriceType('featured', 'supplier', this)" class="price-filter-btn" type="button">TradyB Store</button>
                            </div>
                            <button id="featured-filter-btn" type="button" class="home-filter-button" aria-label="More featured product filters"><i data-lucide="list-filter" aria-hidden="true"></i></button>
                            <div id="featured-filter-modal" class="home-filter-menu hidden">
                                <ul>
                                    <li><button onclick="filterFeatureType('featured', 'all')" type="button">All featured</button></li>
                                    <li><button onclick="filterFeatureType('featured', 'recent')" type="button">Recently added</button></li>
                                    <li><button onclick="filterFeatureType('featured', 'reviewed')" type="button">Most discussed</button></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-container featured-products-swiper">
                        <div class="swiper-wrapper home-product-grid" id="featured-products-grid" aria-live="polite"><div class="home-loading-state">Loading featured listings…</div></div>
                    </div>
                </div>

                <div class="home-listings-block home-bestsellers-block">
                    <div class="home-listings-heading">
                        <div><h3>Popular across the marketplace</h3><p>Ranked from current product views and order activity.</p></div>
                        <div class="home-listing-controls">
                            <div class="home-filter-pills" role="group" aria-label="Filter popular offers by supplier type">
                                <button onclick="filterPriceType('best-sellers', 'all', this)" class="price-filter-btn active-pill" type="button">All</button>
                                <button onclick="filterPriceType('best-sellers', 'factory', this)" class="price-filter-btn" type="button">Factory</button>
                                <button onclick="filterPriceType('best-sellers', 'supplier', this)" class="price-filter-btn" type="button">TradyB Store</button>
                            </div>
                            <button id="best-sellers-filter-btn" type="button" class="home-filter-button" aria-label="More popular product filters"><i data-lucide="list-filter" aria-hidden="true"></i></button>
                            <div id="best-sellers-filter-modal" class="home-filter-menu hidden">
                                <ul>
                                    <li><button onclick="filterFeatureType('best-sellers', 'all')" type="button">All popular products</button></li>
                                    <li><button onclick="filterFeatureType('best-sellers', 'recent')" type="button">Recently added</button></li>
                                    <li><button onclick="filterFeatureType('best-sellers', 'reviewed')" type="button">Most discussed</button></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-container best-sellers-swiper">
                        <div class="swiper-wrapper home-product-grid" id="best-sellers-grid" aria-live="polite"><div class="home-loading-state">Loading popular listings…</div></div>
                    </div>
                </div>
            </section>

            <section id="discover-factories" class="home-section home-vendors-section reveal-up" aria-labelledby="home-factories-title">
                <div class="home-section-heading">
                    <div><p class="home-eyebrow">Meet the source</p><h2 id="home-factories-title">Discover factories</h2><p>Factory profiles connected to products currently listed on TradyB.</p></div>
                    <a href="{{ url('/search') }}" class="home-text-link">Explore listings <i data-lucide="arrow-up-right" aria-hidden="true"></i></a>
                </div>
                <div id="home-factories-grid" class="home-vendor-grid" aria-live="polite"><div class="home-loading-state">Loading factory profiles…</div></div>
            </section>

            <section id="home-volume-offers" class="home-section home-offers-section reveal-up" aria-labelledby="home-offers-title">
                <div class="home-section-heading">
                    <div><p class="home-eyebrow">Published supplier terms</p><h2 id="home-offers-title">Volume pricing &amp; offers</h2><p>Explore live quantity tiers and marketplace notices where they are available.</p></div>
                    <a href="{{ url('/search') }}" class="home-text-link">Compare listings <i data-lucide="arrow-up-right" aria-hidden="true"></i></a>
                </div>
                <div id="home-offer-message-strip" class="home-offer-notices hidden" aria-label="Current marketplace notices">
                    <span class="home-offer-notices-label"><i data-lucide="megaphone" aria-hidden="true"></i>Marketplace notices</span>
                    <ul id="offer-marquee-primary"></ul>
                </div>
                <div id="home-volume-offers-grid" class="home-offer-grid" aria-live="polite"><div class="home-loading-state">Checking published quantity pricing…</div></div>
            </section>

            <section class="home-section home-benefits-section reveal-up" aria-labelledby="home-benefits-title">
                <div class="home-benefits-intro">
                    <p class="home-eyebrow">Why TradyB</p>
                    <h2 id="home-benefits-title">A clearer way to source and sell.</h2>
                    <p>Tools that help you compare supply, understand order terms, and move forward with confidence.</p>
                </div>
                <div class="home-benefit-grid">
                    <article class="home-benefit"><span><i data-lucide="factory" aria-hidden="true"></i></span><h3>Factory and TradyB Store offers</h3><p>See available supply options for a product in the same marketplace.</p></article>
                    <article class="home-benefit"><span><i data-lucide="scale" aria-hidden="true"></i></span><h3>Compare pricing</h3><p>Review factory prices, TradyB Store prices, and published quantity tiers where listed.</p></article>
                    <article class="home-benefit"><span><i data-lucide="boxes" aria-hidden="true"></i></span><h3>Know the order terms</h3><p>Check minimum order quantities and tier details before placing an order.</p></article>
                    <article class="home-benefit"><span><i data-lucide="badge-check" aria-hidden="true"></i></span><h3>Follow your orders</h3><p>Manage orders and view tracking updates from your TradyB account.</p></article>
                </div>
            </section>

            <section id="discover-sellers" class="home-section home-vendors-section home-sellers-section reveal-up" aria-labelledby="home-sellers-title">
                <div class="home-section-heading">
                    <div><p class="home-eyebrow">Local supply partners</p><h2 id="home-sellers-title">Featured TradyB Stores</h2><p>Storefront profiles connected to products currently listed on TradyB.</p></div>
                    <a href="{{ url('/search') }}" class="home-text-link">Explore listings <i data-lucide="arrow-up-right" aria-hidden="true"></i></a>
                </div>
                <div id="home-sellers-grid" class="home-vendor-grid home-seller-grid" aria-live="polite"><div class="home-loading-state">Loading TradyB Store profiles…</div></div>
            </section>            <!-- Toast Notification -->
            <div id="toast"
                class="fixed bottom-20 left-1/2 -translate-x-1/2 bg-[#174B3C] border border-[#D7E875]/40 text-white text-sm font-semibold px-5 py-2.5 rounded-full shadow-lg opacity-0 pointer-events-none transition-opacity duration-300 z-50">
                <span>Action completed</span>
            </div>

            <!-- Auth Modal -->
            <div id="auth-modal" class="fixed inset-0 bg-black/50 backdrop-blur-xs z-50 hidden flex items-center justify-center p-4">
                <div class="bg-white dark:bg-gray-800 rounded-2xl w-full max-w-md p-6 relative shadow-2xl">
                    <button onclick="hideAuthModal()" class="absolute top-4 right-4 text-gray-500 hover:text-gray-700 dark:text-gray-300">
                        <i data-lucide="x" class="w-6 h-6"></i>
                    </button>
                    
                    <h2 class="text-2xl font-bold text-center mb-6 text-[#174B3C] dark:text-teal-300 font-display">Welcome to TradyB</h2>
                    
                    <div id="auth-error" class="hidden bg-red-100 border border-red-400 text-red-700 px-4 py-2 rounded-lg mb-4 text-sm"></div>
                    
                    <!-- Login Form -->
                    <form id="login-form" onsubmit="handleLogin(event)">
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Email</label>
                                <input type="email" name="email" required
                                    class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#174B3C] focus:border-transparent dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Password</label>
                                <input type="password" name="password" required
                                    class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#174B3C] focus:border-transparent dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                            </div>
                            <button type="submit"
                                class="w-full py-3 bg-[#174B3C] hover:bg-[#36715D] text-white font-semibold rounded-full shadow-md transition">
                                Login
                            </button>
                        </div>
                    </form>
                    
                    <div class="mt-4 text-center text-sm text-gray-500 dark:text-gray-400">
                        Don't have an account? 
                        <button onclick="toggleAuthForm('register')" class="text-[#174B3C] dark:text-teal-300 font-semibold hover:underline">Register</button>
                    </div>
                    
                    <!-- Register Form (hidden by default) -->
                    <form id="register-form" onsubmit="handleRegister(event)" class="hidden">
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Name</label>
                                <input type="text" name="name" required
                                    class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#174B3C] focus:border-transparent dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Email</label>
                                <input type="email" name="email" required
                                    class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#174B3C] focus:border-transparent dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Password</label>
                                <input type="password" name="password" required minlength="8"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#174B3C] focus:border-transparent dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Confirm Password</label>
                                <input type="password" name="password_confirmation" required
                                    class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#174B3C] focus:border-transparent dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                            </div>
                            <button type="submit"
                                class="w-full py-3 bg-[#174B3C] hover:bg-[#36715D] text-white font-semibold rounded-full shadow-md transition">
                                Register
                            </button>
                        </div>
                    </form>
                    
                    <div class="mt-4 text-center text-sm text-gray-500 dark:text-gray-400 hidden" id="back-to-login">
                        Already have an account? 
                        <button onclick="toggleAuthForm('login')" class="text-[#174B3C] dark:text-teal-300 font-semibold hover:underline">Login</button>
                    </div>
                </div>
            </div>

            <!-- Overlay -->
            <div id="overlay" class="absolute inset-0 bg-black bg-opacity-40 z-40 hidden"></div>
        </main>

        <footer class="home-site-footer">
            <div class="home-site-footer-main">
                <div class="home-footer-brand">
                    <a href="{{ url('/') }}" class="home-footer-logo">TradyB<span>.</span></a>
                    <p>Product sourcing with clearer supplier choices.</p>
                </div>
                <div class="home-footer-column">
                    <h2>Marketplace</h2>
                    <a href="{{ url('/search') }}">Explore products</a>
                    <a href="#shop-by-category">Shop by category</a>
                    <a href="#discover-factories">Discover factories</a>
                    <a href="#discover-sellers">Featured TradyB Stores</a>
                </div>
                <div class="home-footer-column">
                    <h2>Your account</h2>
                    <a href="{{ url('/orders') }}">Orders</a>
                    <a href="{{ url('/notifications') }}">Notifications</a>
                    <a href="{{ url('/cart') }}">Shopping cart</a>
                    <a href="{{ url('/seller') }}">TradyB Store workspace</a>
                </div>
                <div class="home-footer-column">
                    <h2>Help</h2>
                    <a href="{{ url('/messages') }}?type=technical_support&amp;openChat=true">Customer support</a>
                    <a href="{{ url('/messages') }}?type=technical_support&amp;openChat=true">Help center</a>
                </div>
            </div>
            <div class="home-site-footer-bottom"><span>© {{ date('Y') }} TradyB</span><span>Wholesale and retail sourcing</span></div>
        </footer>

        <!-- Bottom Navigation Bar -->
        <footer
            class="fixed md:hidden bottom-0 left-0 right-0 max-w-[420px] mx-auto bg-white border-t border-gray-200 z-10 dark:bg-gray-800 dark:border-gray-700 shadow-lg">
            <div class="flex items-center py-2 px-2">
                <a href="{{ url('/notifications') }}"
                    class="flex flex-col items-center w-1/5 gap-1 text-gray-500 hover:text-[#174B3C] dark:text-gray-400 transition-colors">
                    <span class="relative">
                        <i data-lucide="bell" class="w-6 h-6"></i>
                        <span data-notification-badge
                            class="hidden absolute -top-2 -right-3 min-w-5 h-5 px-1 text-[10px] font-bold leading-5 text-center text-white bg-[#D7E875] rounded-full"></span>
                    </span>
                    <span class="text-xs">Notifications</span>
                </a>
                <a href="{{ url('/orders') }}"
                    class="flex flex-col items-center w-1/5 gap-1 text-gray-500 hover:text-[#174B3C] dark:text-gray-400 transition-colors">
                    <i data-lucide="clipboard-list" class="w-6 h-6"></i>
                    <span class="text-xs">Orders</span>
                </a>
                <a href="#" class="flex flex-col items-center w-1/5 gap-1 text-[#174B3C] dark:text-teal-300">
                    <i data-lucide="home" class="w-6 h-6"></i>
                    <span class="text-xs font-semibold">Home</span>
                    <span class="w-5 h-0.5 bg-[#D7E875] rounded-full"></span>
                </a>
                <a href="{{ url('/messages') }}" class="flex flex-col items-center w-1/5 gap-1 text-gray-500 hover:text-[#174B3C] dark:text-gray-400 transition-colors">
                    <i data-lucide="message-square" class="w-6 h-6"></i>
                    <span class="text-xs">Messages</span>
                </a>
                <a href="#" id="mobile-account-btn" onclick="handleMobileAccountClick(); return false;" class="flex flex-col items-center w-1/5 gap-1 text-gray-500 hover:text-[#174B3C] dark:text-gray-400 transition-colors">
                    <i data-lucide="user" class="w-6 h-6"></i>
                    <span class="text-xs" id="mobile-account-text">Account</span>
                </a>
            </div>
        </footer>
    </div>

    @if (app()->environment('local'))
        <script src="{{ asset('js/home-demo-data.js') }}"></script>
    @endif
    <script src="{{ asset('js/index.js') }}"></script>
    <script>
        function toggleAuthForm(form) {
            const loginForm = document.getElementById('login-form');
            const registerForm = document.getElementById('register-form');
            const backToLogin = document.getElementById('back-to-login');
            
            if (form === 'register') {
                loginForm.classList.add('hidden');
                registerForm.classList.remove('hidden');
                backToLogin.classList.remove('hidden');
            } else {
                loginForm.classList.remove('hidden');
                registerForm.classList.add('hidden');
                backToLogin.classList.add('hidden');
            }
            lucide.createIcons();
        }

        function numberOrNull(value) {
            const number = Number(value);
            return Number.isFinite(number) ? number : null;
        }

        function escapeHtml(value) {
            return String(value ?? '').replace(/[&<>"']/g, char => ({
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;',
            }[char]));
        }

        function formatUsd(value) {
            return window.TradyCurrency.formatUsd(value);
        }

        function formatDualPrice(value) {
            return window.TradyCurrency.formatDualPrice(value);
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
            const priceType = product.price_type || 'both';
            const factoryPrice = numberOrNull(product.factory_price);
            const sellerPrice = numberOrNull(product.seller_price);
            const basePrice = numberOrNull(product.price);

            if (priceType === 'factory') {
                return priceLine('Factory: ', factoryPrice ?? basePrice);
            }

            if (priceType === 'supplier') {
                return priceLine('TradyB Store: ', sellerPrice ?? basePrice);
            }

            const lines = [
                priceLine('Factory: ', factoryPrice),
                priceLine('TradyB Store: ', sellerPrice),
            ].filter(Boolean);

            return lines.length ? lines.join('') : priceLine('', basePrice);
        }

        function categoryIconHtml(category) {
            const icon = String(category.icon || '').trim();
            const imageIcon = icon && (
                icon.startsWith('/') ||
                icon.startsWith('http://') ||
                icon.startsWith('https://') ||
                icon.startsWith('data:image')
            );

            if (imageIcon) {
                return `<img src="${escapeHtml(icon)}" alt="${escapeHtml(category.name)}" class="w-full h-full object-cover rounded-full">`;
            }

            return `<i data-lucide="${escapeHtml(categoryIconName(category))}" aria-hidden="true"></i>`;
        }

        function homepageDemoData() {
            const data = window.TradyHomeDemoData;
            return data?.localOnly === true && ['localhost', '127.0.0.1', '::1'].includes(window.location.hostname) ? data : null;
        }

        function categoryKey(category) {
            return String(category?.slug || category?.name || '')
                .toLowerCase()
                .replace(/&/g, 'and')
                .replace(/[^a-z0-9]+/g, '-')
                .replace(/^-|-$/g, '');
        }

        function storedProductImageUrl(product) {
            const images = Array.isArray(product?.images) ? product.images : [];
            const image = product?.image || images.map(item => typeof item === 'string' ? item : item?.url).find(Boolean);
            return typeof image === 'string' ? image.trim() : '';
        }

        function demoImageForProduct(product) {
            const demo = homepageDemoData();
            if (!demo) return '';
            const name = String(product?.name || '').toLowerCase();
            const namedMatch = Object.entries(demo.productImages || {}).find(([key]) => name.includes(key));
            if (namedMatch) return namedMatch[1];
            return demo.categoryImages?.[categoryKey(product?.category)] || '';
        }

        function isDemoProductImage(product) {
            return !storedProductImageUrl(product) && Boolean(demoImageForProduct(product));
        }

        function renderHomeCategories(categories) {
            const wrapper = document.getElementById('home-categories-wrapper');
            if (!wrapper) return;
            const demo = homepageDemoData();
            const displayCategories = [...(Array.isArray(categories) ? categories : [])];
            (demo?.categories || []).forEach(category => {
                if (!displayCategories.some(existing => categoryKey(existing) === categoryKey(category))) displayCategories.push(category);
            });
            if (!displayCategories.length) {
                wrapper.innerHTML = '<div class="home-product-empty">No active product categories are available right now.</div>';
                return;
            }

            wrapper.innerHTML = displayCategories.map((category, index) => {
                const key = categoryKey(category);
                const products = homeCatalogProducts.filter(product => categoryKey(product.category) === key);
                const marketplaceImage = products.find(product => !product._homeDemo && storedProductImageUrl(product));
                const image = (marketplaceImage ? storedProductImageUrl(marketplaceImage) : '')
                    || products.map(productImageUrl).find(Boolean)
                    || demo?.categoryImages?.[key]
                    || '';
                const imageIsDemo = Boolean(image && !marketplaceImage);
                const productCount = Number(category.products_count || 0);
                const demoCount = category.is_demo ? Number(category.products_count || products.filter(product => product._homeDemo).length) : 0;
                const previewCount = category.is_demo ? demoCount : products.filter(product => product._homeDemo).length;
                const countLabel = category.is_demo
                    ? `${demoCount} demo ${demoCount === 1 ? 'listing' : 'listings'}`
                    : previewCount > 0 && productCount === 0
                        ? `${previewCount} demo ${previewCount === 1 ? 'listing' : 'listings'}`
                        : previewCount > 0
                            ? `${productCount} listed · ${previewCount} demo`
                            : productCount === 1 ? '1 listed product' : `${productCount} listed products`;
                const isDemoCategory = Boolean(category.is_demo);
                const categoryHref = isDemoCategory || (previewCount > 0 && productCount === 0)
                    ? '#featured-products'
                    : `{{ url('/categories') }}/${encodeURIComponent(category.slug || category.id)}`;

                return `
                    <a href="${categoryHref}" class="home-category-card home-category-card--${(index % 6) + 1}" aria-label="${isDemoCategory ? 'Preview' : 'Browse'} ${escapeHtml(category.name)} category, ${countLabel}">
                        <span class="home-category-icon">${categoryIconHtml(category)}</span>
                        ${imageIsDemo || isDemoCategory ? `<span class="home-demo-image-badge">${isDemoCategory ? 'Demo category' : 'Demo photo'}</span>` : ''}
                        <div class="home-category-art">${image ? `<img src="${escapeHtml(image)}" alt="" loading="lazy">` : `<i class="home-category-art-icon" data-lucide="${escapeHtml(categoryIconName(category))}" aria-hidden="true"></i>`}</div>
                        <span class="home-category-content">
                            <span class="home-category-count">${countLabel}</span>
                            <h3>${escapeHtml(category.name)}</h3>
                            <span class="home-category-meta">${isDemoCategory || (previewCount > 0 && productCount === 0) ? 'Preview demo listings' : productCount > 0 ? 'Explore products' : 'Browse category'} <i data-lucide="arrow-up-right" aria-hidden="true"></i></span>
                        </span>
                    </a>
                `;
            }).join('');

            lucide.createIcons();
        }

        async function loadHomeCategories() {
            try {
                const categories = await api.getCategories();
                homeCategories = Array.isArray(categories) ? categories : [];
                renderHomeCategories(homeCategories);
            } catch (error) {
                console.warn('Failed to load categories:', error);
                renderHomeCategories([]);
            }
        }

        const homeProductState = {
            featured: { products: [], price: 'all', feature: 'all' },
            'best-sellers': { products: [], price: 'all', feature: 'all' },
        };
        let homeHeroSlides = [];
        let homeCatalogProducts = [];
        let homeCategories = [];
        let homeCatalogIsComplete = false;

        function productImageUrl(product) {
            return storedProductImageUrl(product) || demoImageForProduct(product);
        }

        function fillDemoProductSection(products, section) {
            const items = Array.isArray(products) ? [...products] : [];
            const demo = homepageDemoData();
            if (!demo) return items;

            const targetSize = 8;
            const preferred = demo.products.filter(product => section === 'featured' ? product.is_featured : product.is_bestseller);
            const fallback = demo.products.filter(product => !preferred.includes(product));
            const needed = Math.max(0, targetSize - items.length);
            return [...items, ...preferred.slice(0, needed), ...fallback.slice(0, Math.max(0, needed - preferred.length))];
        }

        function categoryIconName(category) {
            const icon = String(category?.icon || '').trim();
            const imageIcon = icon.startsWith('/') || icon.startsWith('http://') || icon.startsWith('https://') || icon.startsWith('data:image');
            return !imageIcon && /^[a-z0-9-]+$/i.test(icon) ? icon : 'folder';
        }

        function hasPositivePrice(value) {
            const price = numberOrNull(value);
            return price !== null && price > 0;
        }

        function productMatchesPrice(product, priceFilter) {
            if (priceFilter === 'all') return true;

            const priceType = product.price_type || 'both';
            if (priceFilter === 'factory') {
                return priceType === 'both' || priceType === 'factory' || hasPositivePrice(product.factory_price);
            }

            return priceType === 'both' || priceType === 'supplier' || hasPositivePrice(product.seller_price);
        }

        function sortProductsForFeature(products, featureFilter) {
            const sorted = [...products];

            if (featureFilter === 'recent') {
                sorted.sort((a, b) => new Date(b.created_at || 0) - new Date(a.created_at || 0));
            } else if (featureFilter === 'reviewed') {
                sorted.sort((a, b) => {
                    const bScore = Number(b.comments_count || 0) + Number(b.reactions_count || 0);
                    const aScore = Number(a.comments_count || 0) + Number(a.reactions_count || 0);
                    return bScore - aScore;
                });
            }

            return sorted;
        }

        function applyProductSectionFilters(section) {
            const state = homeProductState[section];
            if (!state) return;

            const products = sortProductsForFeature(
                state.products.filter(product => productMatchesPrice(product, state.price)),
                state.feature
            );

            if (section === 'featured') {
                renderFeaturedProducts(products);
            } else {
                renderBestsellers(products);
            }
        }

        async function loadHomeContent() {
            try {
                const content = await api.getHomeContent();
                renderOfferMessages(content.offer_messages || []);
                renderAnnouncementTicker(content.offer_messages || []);
                homeHeroSlides = Array.isArray(content.hero_slides) ? content.hero_slides : [];
                renderHeroSlides(homeHeroSlides);
            } catch (error) {
                console.warn('Failed to load homepage content:', error);
                renderOfferMessages([]);
                renderAnnouncementTicker([]);
                renderHeroSlides([]);
            }
        }

        function renderAnnouncementTicker(messages) {
            const ticker = document.getElementById('home-announcement-ticker');
            const primary = document.getElementById('home-announcement-track-primary');
            const duplicate = document.getElementById('home-announcement-track-copy');
            const label = document.getElementById('home-announcement-label-text');
            const demoBadge = document.getElementById('home-announcement-demo-badge');
            if (!ticker || !primary || !duplicate) return;

            const published = (Array.isArray(messages) ? messages : [])
                .filter(message => message && message.is_active !== false)
                .map(message => String(message.text || '').trim())
                .filter(Boolean);
            const demo = homepageDemoData();
            const texts = published.length ? published : (demo?.announcements || []);
            if (!texts.length) {
                primary.replaceChildren();
                duplicate.replaceChildren();
                ticker.classList.add('hidden');
                return;
            }

            const items = texts.map(text => `<li>${escapeHtml(text)}<span aria-hidden="true">•</span></li>`).join('');
            primary.innerHTML = items;
            duplicate.innerHTML = items;
            if (label) label.textContent = published.length ? 'Marketplace updates' : 'Demo announcements';
            if (demoBadge) demoBadge.classList.toggle('hidden', !demo || published.length > 0);
            ticker.classList.remove('hidden');
            lucide.createIcons();
        }

        function renderOfferMessages(messages) {
            const strip = document.getElementById('home-offer-message-strip');
            const list = document.getElementById('offer-marquee-primary');
            if (!strip || !list) return;

            const texts = (Array.isArray(messages) ? messages : [])
                .filter(message => message && message.is_active !== false)
                .map(message => String(message.text || '').trim())
                .filter(Boolean);

            if (!texts.length) {
                list.replaceChildren();
                strip.classList.add('hidden');
                return;
            }

            list.innerHTML = texts.map(text => `<li>${escapeHtml(text)}</li>`).join('');
            strip.classList.remove('hidden');
            lucide.createIcons();
        }

        function renderHeroSlides(configuredSlides = homeHeroSlides) {
            const wrapper = document.getElementById('hero-slider-wrapper');
            const position = document.getElementById('home-hero-position');
            if (!wrapper) return;

            const slides = Array.isArray(configuredSlides) && configuredSlides.length
                ? configuredSlides
                : (homeProductState.featured.products.length ? homeProductState.featured.products : homeCatalogProducts)
                    .slice(0, 3)
                    .map(product => ({ product, title: product.name, subtitle: product.category?.name || '' }));

            if (!slides.length) {
                wrapper.innerHTML = `
                    <div class="swiper-slide home-hero-feature home-hero-feature--empty">
                        <div class="home-hero-feature-media"><i data-lucide="package-search" aria-hidden="true"></i></div>
                        <div class="home-hero-feature-details"><span class="home-feature-label"><i data-lucide="store" aria-hidden="true"></i> Marketplace listings</span><h3>No active products yet</h3><p>New supplier listings will appear here when they are available.</p></div>
                    </div>`;
                if (position) position.textContent = 'Awaiting listings';
                if (window.heroSwiper) window.heroSwiper.update();
                lucide.createIcons();
                return;
            }

            wrapper.innerHTML = slides.map((slide, index) => {
                const product = slide?.product || slide || {};
                if (!product.id) return '';
                const title = String(slide?.title || product.name || 'Marketplace product');
                const subtitle = String(slide?.subtitle || product.category?.name || '');
                const image = productImageUrl(product);
                const demoImage = isDemoProductImage(product);
                const demoListing = Boolean(product._homeDemo);
                const factoryPrice = numberOrNull(product.factory_price);
                const sellerPrice = numberOrNull(product.seller_price);
                const offerTypes = window.TradyProductOffers?.types(product) || [];
                const moq = Number(product.moq || product.min_order_quantity || 0);
                const prices = [
                    (demoListing || offerTypes.includes('factory')) && hasPositivePrice(factoryPrice) ? `<span class="home-price-option"><span>Factory</span><span>${escapeHtml(formatDualPrice(factoryPrice))}</span></span>` : '',
                    (demoListing || offerTypes.includes('supplier')) && hasPositivePrice(sellerPrice) ? `<span class="home-price-option"><span>TradyB Store</span><span>${escapeHtml(formatDualPrice(sellerPrice))}</span></span>` : '',
                ].filter(Boolean).join('');
                const icon = categoryIconName(product.category || {});
                const productUrl = demoListing ? '#featured-products' : offerTypes.length === 1
                    ? window.TradyProductOffers.href(product, offerTypes[0], '{{ url('/product') }}')
                    : `{{ url('/product') }}?id=${encodeURIComponent(product.id)}`;

                return `
                    <a href="${productUrl}" class="swiper-slide home-hero-feature" aria-label="${demoListing ? 'Preview' : 'View'} ${escapeHtml(title)}">
                        <div class="home-hero-feature-media ${image ? 'has-image' : ''}">
                            ${image ? `<img src="${escapeHtml(image)}" alt="${escapeHtml(title)}" loading="lazy">` : `<i data-lucide="${escapeHtml(icon)}" aria-hidden="true"></i>`}
                            ${window.TradyProductOffers?.ribbons(product) || ''}
                            ${demoListing ? '<span class="home-demo-image-badge">Demo listing</span>' : demoImage ? '<span class="home-demo-image-badge">Demo photo</span>' : ''}
                        </div>
                        <div class="home-hero-feature-details">
                            <span class="home-feature-label"><i data-lucide="sparkles" aria-hidden="true"></i> ${demoListing ? 'Demo listing' : 'Marketplace listing'} ${slides.length > 1 ? `${index + 1} of ${slides.length}` : ''}</span>
                            <h3>${escapeHtml(title)}</h3>
                            ${subtitle ? `<p>${escapeHtml(subtitle)}</p>` : ''}
                            ${(prices || moq > 0) ? `<div class="home-hero-feature-prices">${prices}${moq > 0 ? `<span class="home-price-option"><span>MOQ</span><span>${moq.toLocaleString()}</span></span>` : ''}</div>` : ''}
                        </div>
                    </a>`;
            }).filter(Boolean).join('');

            if (position) position.textContent = slides.length > 1 ? `${slides.length} live listings` : 'Live listing';
            if (window.heroSwiper) window.heroSwiper.update();
            lucide.createIcons();
        }

        function renderProductPrices(product) {
            const priceType = product.price_type || 'both';
            const factoryPrice = numberOrNull(product.factory_price);
            const sellerPrice = numberOrNull(product.seller_price);
            const demoListing = Boolean(product._homeDemo);
            const offerTypes = window.TradyProductOffers?.types(product) || [];
            const rows = [];

            if ((demoListing || offerTypes.includes('factory')) && (priceType === 'both' || priceType === 'factory') && hasPositivePrice(factoryPrice)) {
                rows.push(`<div class="home-product-price"><span>Factory</span><strong>${escapeHtml(formatDualPrice(factoryPrice))}</strong></div>`);
            }
            if ((demoListing || offerTypes.includes('supplier')) && (priceType === 'both' || priceType === 'supplier') && hasPositivePrice(sellerPrice)) {
                rows.push(`<div class="home-product-price"><span>TradyB Store</span><strong>${escapeHtml(formatDualPrice(sellerPrice))}</strong></div>`);
            }
            if (!rows.length && (demoListing || offerTypes.includes('supplier')) && hasPositivePrice(product.price)) {
                rows.push(`<div class="home-product-price"><span>Price</span><strong>${escapeHtml(formatDualPrice(product.price))}</strong></div>`);
            }

            return rows.join('');
        }

        function renderProductCard(product, featureType = 'recent') {
            const image = productImageUrl(product);
            const demoImage = isDemoProductImage(product);
            const demoListing = Boolean(product._homeDemo);
            const priceType = ['factory', 'supplier', 'both'].includes(product.price_type) ? product.price_type : 'both';
            const factoryPrice = numberOrNull(product.factory_price);
            const sellerPrice = numberOrNull(product.seller_price);
            const offerTypes = window.TradyProductOffers?.types(product) || [];
            const hasFactory = demoListing ? hasPositivePrice(factoryPrice) : offerTypes.includes('factory');
            const hasSeller = demoListing ? hasPositivePrice(sellerPrice) : offerTypes.includes('supplier');
            const selectedType = hasSeller ? 'supplier' : hasFactory ? 'factory' : 'supplier';
            const moq = Number(product.moq || product.min_order_quantity || 0);
            const category = product.category?.name || '';
            const comments = Number(product.comments_count || 0);
            const reactions = Number(product.reactions_count || 0);
            const rating = numberOrNull(product.rating);
            const reviewCount = Number(product.reviews_count ?? product.review_count ?? 0);
            const supplierLinks = [
                (demoListing || hasFactory) && product.factory?.id ? `<a data-supplier-link class="home-product-supplier-link" href="{{ url('/factories') }}/${encodeURIComponent(product.factory.id)}">${escapeHtml(product.factory.name || 'Factory')}</a>` : '',
                (demoListing || hasSeller) && product.seller?.id ? `<a data-supplier-link class="home-product-supplier-link" href="{{ url('/stores') }}/${encodeURIComponent(product.seller.id)}">TradyB Store</a>` : '',
            ].filter(Boolean).join('<span aria-hidden="true">·</span>');
            const action = demoListing ? 'Preview listing' : offerTypes.length > 1 ? 'Compare offers' : 'View details';
            const icon = categoryIconName(product.category || {});
            const ratingHtml = rating !== null && rating > 0 && reviewCount > 0
                ? `<span class="home-product-rating"><i data-lucide="star" aria-hidden="true"></i>${rating.toFixed(1)} <span>(${reviewCount} reviews)</span></span>`
                : '';

            return `
                <div class="swiper-slide" data-product-id="${escapeHtml(product.id)}" data-home-demo="${demoListing}" data-demo-image="${demoImage}" data-demo-search="${escapeHtml(`${product.name || ''} ${category}`)}" data-feature-type="${featureType}" data-price-type="${selectedType}" role="button" tabindex="0" aria-label="${demoListing ? 'Preview' : action} for ${escapeHtml(product.name)}">
                    <article class="home-product-card">
                        <div class="home-product-media">
                            ${image ? `<img src="${escapeHtml(image)}" alt="${escapeHtml(product.name)}" loading="lazy">` : `<i data-lucide="${escapeHtml(icon === 'folder' ? 'package' : icon)}" aria-hidden="true"></i>`}
                            ${window.TradyProductOffers?.ribbons(product) || ''}
                            ${moq > 0 ? `<span class="home-product-chip"><i data-lucide="boxes" aria-hidden="true"></i> MOQ ${moq.toLocaleString()}</span>` : ''}
                            ${demoListing ? '<span class="home-demo-image-badge">Demo listing</span>' : demoImage ? '<span class="home-demo-image-badge">Demo photo</span>' : ''}
                        </div>
                        <div class="home-product-body">
                            <p class="home-product-category"><i data-lucide="${escapeHtml(icon)}" aria-hidden="true"></i>${escapeHtml(category || 'Marketplace listing')}</p>
                            <h4>${escapeHtml(product.name || 'Marketplace product')}</h4>
                            ${(supplierLinks || comments > 0 || reactions > 0 || ratingHtml) ? `<div class="home-product-meta">${ratingHtml}${supplierLinks ? `<span><i data-lucide="${product.factory?.id ? 'factory' : 'store'}" aria-hidden="true"></i>${supplierLinks}</span>` : ''}${comments > 0 ? `<span><i data-lucide="message-circle" aria-hidden="true"></i>${comments} comments</span>` : ''}${reactions > 0 ? `<span><i data-lucide="heart" aria-hidden="true"></i>${reactions}</span>` : ''}</div>` : ''}
                            <div class="home-product-prices">${renderProductPrices(product) || '<div class="home-product-price"><span>Supplier pricing</span><strong>View details</strong></div>'}</div>
                            <div class="home-product-action"><span>${action}</span><i data-lucide="arrow-up-right" aria-hidden="true"></i></div>
                        </div>
                    </article>
                </div>`;
        }

        function renderProductSection(containerSelector, products, emptyMessage, featureType = 'recent') {
            const container = document.querySelector(containerSelector);
            if (!container) return;

            if (!Array.isArray(products) || !products.length) {
                container.innerHTML = `<div class="home-product-empty">${escapeHtml(emptyMessage)}</div>`;
                lucide.createIcons();
                return;
            }

            container.innerHTML = products.map(product => {
                return renderProductCard(product, featureType);
            }).join('');

            lucide.createIcons();
            if (typeof attachProductClickHandlers === 'function') attachProductClickHandlers();
        }

        function renderFeaturedProducts(products) {
            renderProductSection('.featured-products-swiper .swiper-wrapper', products, 'No featured products are currently listed.', 'recent');
            if (window.featuredSwiper) window.featuredSwiper.update();
        }

        function renderBestsellers(products) {
            renderProductSection('.best-sellers-swiper .swiper-wrapper', products, 'No popular products are available yet.', 'recent');
            if (window.bestSellersSwiper) window.bestSellersSwiper.update();
        }

        function renderHomepageDirectory(products) {
            const collect = type => {
                const directory = new Map();
                products.forEach(product => {
                    const vendor = product?.[type];
                    if (!vendor?.id || vendor.is_active === false) return;
                    if (!directory.has(vendor.id)) directory.set(vendor.id, { ...vendor, _products: [] });
                    directory.get(vendor.id)._products.push(product);
                });
                return [...directory.values()];
            };

            const renderVendor = (vendor, type) => {
                const factory = type === 'factory';
                const listings = [...new Map(vendor._products.map(product => [product.id, product])).values()];
                const categoryNames = [...new Set(listings.map(product => product.category?.name).filter(Boolean))];
                const demo = homepageDemoData();
                const profileImage = demo ? (factory ? '/imgs/home-demo/factory-profile.webp' : '/imgs/home-demo/seller-store.webp') : '';
                const image = vendor.logo || profileImage || listings.map(productImageUrl).find(Boolean) || '';
                const demoPhoto = Boolean(image && !vendor.logo);
                const demoProfile = Boolean(vendor.is_demo);
                const name = factory ? String(vendor.name || 'Factory') : 'TradyB Store';
                const initials = Array.from(name.trim()).slice(0, 2).join('').toUpperCase();
                const verified = vendor.is_verified === true && !demoProfile;
                const location = String(vendor.address || '').trim();
                const count = homeCatalogIsComplete ? listings.length : null;
                const searchableName = encodeURIComponent(name);
                const detail = String(vendor.description || '').trim();
                const supportingText = detail || (categoryNames.length ? `${factory ? 'Manufactures' : 'Supplies'} ${categoryNames.join(', ')}` : 'Active TradyB marketplace partner');
                const facts = [
                    count !== null ? `<span><i data-lucide="package" aria-hidden="true"></i>${demoProfile ? `${count} ${count === 1 ? 'preview listing' : 'preview listings'}` : `${count} ${count === 1 ? 'product' : 'products'}`}</span>` : '',
                    location ? `<span><i data-lucide="map-pin" aria-hidden="true"></i>${escapeHtml(location)}</span>` : '',
                ].filter(Boolean).join('');
                const profileHref = factory
                    ? `{{ url('/factories') }}/${encodeURIComponent(vendor.id)}`
                    : `{{ url('/stores') }}/${encodeURIComponent(vendor.id)}`;

                return `
                    <article class="home-vendor-card">
                        <div class="home-vendor-identity">
                            <div class="home-vendor-avatar">${image ? `<img src="${escapeHtml(image)}" alt="${escapeHtml(name)}" loading="lazy">` : escapeHtml(initials)}${demoPhoto ? '<span class="home-demo-avatar-tag">Demo photo</span>' : ''}</div>
                            <div class="home-vendor-heading"><h3><a href="${profileHref}">${escapeHtml(name)}</a></h3><span class="home-vendor-kind"><i data-lucide="${factory ? 'factory' : 'store'}" aria-hidden="true"></i>${factory ? 'Factory' : 'TradyB Store'}${demoProfile ? '<b class="home-demo-profile-tag">Demo profile</b>' : ''}</span></div>
                        </div>
                        <p class="home-vendor-description">${escapeHtml(supportingText)}</p>
                        <div class="home-vendor-facts">${verified ? '<span class="home-verified"><i data-lucide="badge-check" aria-hidden="true"></i>Verified</span>' : ''}${facts}</div>
                        <a class="home-vendor-link" href="${profileHref}">${demoProfile ? 'Browse preview profile' : 'View public profile'} <i data-lucide="arrow-up-right" aria-hidden="true"></i></a>
                    </article>`;
            };

            const factories = collect('factory');
            const sellers = collect('seller');
            const factoryGrid = document.getElementById('home-factories-grid');
            const sellerGrid = document.getElementById('home-sellers-grid');
            const renderDirectory = (grid, vendors, type) => {
                if (!grid) return;
                grid.innerHTML = vendors.length
                    ? vendors.slice(0, 6).map(vendor => renderVendor(vendor, type)).join('')
                    : `<div class="home-product-empty">No ${type === 'factory' ? 'factory' : 'TradyB Store'} profiles are connected to active products yet.</div>`;
            };
            renderDirectory(factoryGrid, factories, 'factory');
            renderDirectory(sellerGrid, [...sellers.filter(vendor => !vendor.is_demo), ...sellers.filter(vendor => vendor.is_demo).slice(0, 1)], 'seller');
            lucide.createIcons();
        }

        function renderVolumeOffers(products) {
            const grid = document.getElementById('home-volume-offers-grid');
            if (!grid) return;

            const offers = products.map(product => {
                const tiers = Array.isArray(product.pricing_tiers) ? product.pricing_tiers : [];
                const tier = tiers.find(item => item.is_active !== false && (hasPositivePrice(item.factory_price_usd) || hasPositivePrice(item.seller_price_usd)));
                return tier ? { product, tier } : null;
            }).filter(Boolean).slice(0, 3);

            if (!offers.length) {
                grid.innerHTML = '<div class="home-product-empty">No supplier quantity tiers are published at the moment.</div>';
                return;
            }

            grid.innerHTML = offers.map(({ product, tier }) => {
                const startQty = Number(tier.min_qty || tier.moq || 0);
                const factoryPrice = numberOrNull(tier.factory_price_usd);
                const sellerPrice = numberOrNull(tier.seller_price_usd);
                const category = product.category?.name || '';
                const isDemo = Boolean(product._homeDemo);
                const productUrl = isDemo ? '#featured-products' : `{{ url('/product') }}?id=${encodeURIComponent(product.id)}`;

                return `
                    <article class="home-tier-card">
                        <span class="home-tier-label"><i data-lucide="layers-3" aria-hidden="true"></i>${escapeHtml(tier.tier_label || 'Quantity tier')}${isDemo ? '<b class="home-demo-profile-tag">Demo</b>' : ''}</span>
                        <h3>${escapeHtml(product.name || 'Marketplace product')}</h3>
                        <p>${startQty > 0 ? `Tier from ${startQty.toLocaleString()} units` : 'Published supplier quantity pricing'}${category ? ` · ${escapeHtml(category)}` : ''}</p>
                        <div class="home-tier-pricing">${hasPositivePrice(factoryPrice) ? `<span>Factory<strong>${escapeHtml(formatDualPrice(factoryPrice))}</strong></span>` : ''}${hasPositivePrice(sellerPrice) ? `<span>TradyB Store<strong>${escapeHtml(formatDualPrice(sellerPrice))}</strong></span>` : ''}</div>
                        <a href="${productUrl}">${isDemo ? 'Browse preview listing' : 'View product terms'} <i data-lucide="arrow-up-right" aria-hidden="true"></i></a>
                    </article>`;
            }).join('');
            lucide.createIcons();
        }

        async function loadProductsFromAPI() {
            const [featuredResult, bestsellerResult, catalogResult] = await Promise.allSettled([
                api.getFeaturedProducts(),
                api.getBestsellers(),
                api.getProducts({ per_page: 60 }),
            ]);
            const featuredPayload = featuredResult.status === 'fulfilled' ? featuredResult.value : null;
            const bestsellerPayload = bestsellerResult.status === 'fulfilled' ? bestsellerResult.value : null;
            const featured = Array.isArray(featuredPayload) ? featuredPayload : Array.isArray(featuredPayload?.data) ? featuredPayload.data : [];
            const bestsellers = Array.isArray(bestsellerPayload) ? bestsellerPayload : Array.isArray(bestsellerPayload?.data) ? bestsellerPayload.data : [];
            const catalogResponse = catalogResult.status === 'fulfilled' ? catalogResult.value : null;
            const catalog = Array.isArray(catalogResponse?.data) ? catalogResponse.data : [];
            const combined = [...catalog, ...featured, ...bestsellers];
            const marketplaceProducts = [...new Map(combined.filter(product => product?.id).map(product => [product.id, product])).values()];
            const demoProducts = homepageDemoData()?.products || [];
            homeCatalogProducts = [...marketplaceProducts, ...demoProducts];
            homeCatalogIsComplete = Boolean(catalogResponse && Number(catalogResponse.total ?? catalog.length) <= catalog.length);
            homeProductState.featured.products = fillDemoProductSection(featured, 'featured');
            homeProductState['best-sellers'].products = fillDemoProductSection(bestsellers, 'best-sellers');
            window._cachedProducts = marketplaceProducts;

            applyProductSectionFilters('featured');
            applyProductSectionFilters('best-sellers');
            renderHomeCategories(homeCategories);
            renderHomepageDirectory(homeCatalogProducts);
            renderVolumeOffers(homeCatalogProducts);
            renderHeroSlides(homeHeroSlides);
        }
        function updatePriceFilterPills(btnElement) {
            const pillContainer = btnElement?.closest('.home-filter-pills');
            if (!pillContainer) return;

            pillContainer.querySelectorAll('button').forEach(btn => {
                btn.classList.remove('active-pill', 'bg-[#174B3C]', 'shadow-sm', 'text-white');
                btn.classList.add('text-gray-500', 'hover:text-[#174B3C]', 'dark:text-gray-400', 'dark:hover:text-gray-300');
            });

            btnElement.classList.add('active-pill', 'bg-[#174B3C]', 'shadow-sm', 'text-white');
            btnElement.classList.remove('text-gray-500', 'hover:text-[#174B3C]', 'dark:text-gray-400', 'dark:hover:text-gray-300');
        }

        function filterPriceType(section, type, btnElement) {
            if (!homeProductState[section]) return;

            homeProductState[section].price = type;
            updatePriceFilterPills(btnElement);
            applyProductSectionFilters(section);
        }

        function filterFeatureType(section, type) {
            if (!homeProductState[section]) return;

            homeProductState[section].feature = type;
            applyProductSectionFilters(section);
            document.getElementById(`${section}-filter-modal`)?.classList.add('hidden');
        }

        function bindSearchForms() {
            document.querySelectorAll('[data-search-form]').forEach(form => {
                form.addEventListener('submit', event => {
                    const input = form.querySelector('input[name="q"]');
                    const query = input?.value.trim() || '';
                    if (!query) {
                        event.preventDefault();
                        input?.focus();
                        return;
                    }
                    input.value = query;
                });
            });
        }

        document.addEventListener('DOMContentLoaded', () => {
            updateAuthUI();
            updateMobileAuthUI();
            bindSearchForms();
            loadHomeCategories();
            loadHomeContent();
            loadProductsFromAPI();
            if (new URLSearchParams(window.location.search).get('auth') === 'login' && !api.isAuthenticated()) showAuthModal();
        });

        function handleMobileAccountClick() {
            if (api.isAuthenticated()) {
                if (confirm('Do you want to logout?')) {
                    handleLogout();
                }
            } else {
                showAuthModal();
            }
        }

        function updateMobileAuthUI() {
            const mobileAccountText = document.getElementById('mobile-account-text');
            if (api.isAuthenticated()) {
                if (mobileAccountText) {
                    mobileAccountText.textContent = api.getUserName().split(' ')[0];
                }
            } else {
                if (mobileAccountText) {
                    mobileAccountText.textContent = 'Account';
                }
            }
        }

        // Price Type Selection Modal
        let pendingProduct = null;

        function showPriceTypeModal(product) {
            pendingProduct = product;
            const modal = document.getElementById('price-type-modal');
            const content = document.getElementById('price-type-modal-content');
            const productName = document.getElementById('modal-product-name');
            const productImage = document.getElementById('modal-product-image');
            const factoryPrice = document.getElementById('modal-factory-price');
            const sellerPrice = document.getElementById('modal-seller-price');
            const factoryOption = document.getElementById('modal-factory-option');
            const storeOption = document.getElementById('modal-store-option');
            const factoryStatus = document.getElementById('modal-factory-status');
            const storeStatus = document.getElementById('modal-store-status');
            const factoryDescription = document.getElementById('modal-factory-description');
            const offerTypes = window.TradyProductOffers?.types(product) || [];
            const factoryAvailability = window.TradyProductOffers?.availabilityFor(product, 'factory');
            const storeAvailability = window.TradyProductOffers?.availabilityFor(product, 'supplier');

            if (productName) productName.textContent = product.name;
            const imageUrl = productImageUrl(product);
            if (productImage && imageUrl) {
                productImage.src = imageUrl;
                productImage.classList.remove('hidden');
            } else if (productImage) {
                productImage.classList.add('hidden');
            }
            
            if (factoryPrice) {
                factoryPrice.textContent = window.TradyCurrency.formatDualPrice(product.factory_price);
            }
            if (sellerPrice) {
                sellerPrice.textContent = window.TradyCurrency.formatDualPrice(product.seller_price);
            }
            if (factoryOption) factoryOption.hidden = !offerTypes.includes('factory');
            if (storeOption) storeOption.hidden = !offerTypes.includes('supplier');
            if (factoryStatus) factoryStatus.textContent = factoryAvailability?.label || 'Availability unavailable';
            if (storeStatus) storeStatus.textContent = storeAvailability?.label || 'Availability unavailable';
            if (factoryDescription) factoryDescription.textContent = product.factory?.name || 'Buy directly from factory';
            factoryStatus?.classList.toggle('supplier-offer-status--open', factoryAvailability?.can_order === true);
            factoryStatus?.classList.toggle('supplier-offer-status--closed', factoryAvailability?.can_order !== true);
            factoryStatus?.classList.toggle('supplier-offer-status--factory-open', factoryAvailability?.can_order === true);
            storeStatus?.classList.toggle('supplier-offer-status--open', storeAvailability?.can_order === true);
            storeStatus?.classList.toggle('supplier-offer-status--closed', storeAvailability?.can_order !== true);

            modal.classList.remove('hidden');
            requestAnimationFrame(() => {
                content.style.transform = 'scale(1)';
                content.style.opacity = '1';
            });
            lucide.createIcons();
        }

        function closePriceTypeModal() {
            const modal = document.getElementById('price-type-modal');
            const content = document.getElementById('price-type-modal-content');
            
            content.style.transform = 'scale(0.95)';
            content.style.opacity = '0';
            setTimeout(() => {
                modal.classList.add('hidden');
                pendingProduct = null;
            }, 200);
        }

        function selectPriceType(priceType) {
            if (pendingProduct) {
                window.location.href = window.TradyProductOffers.href(pendingProduct, priceType, '{{ url('/product') }}');
            }
            closePriceTypeModal();
        }

        function handleProductClick(e) {
            if (e.target.closest('[data-supplier-link]')) return;
            e.preventDefault();
            e.stopPropagation();
            
            const card = e.currentTarget;
            if (card.dataset.homeDemo === 'true') {
                showToast('Local demo listing — not part of the marketplace catalog.');
                return;
            }
            const productId = card.dataset.productId;
            const priceType = card.dataset.priceType;
            
            // Find product data
            const allProducts = window._cachedProducts || [];
            const product = allProducts.find(p => p.id == productId);
            
            if (!product) {
                const onclick = card.getAttribute('onclick');
                if (onclick && onclick.includes('{{ url('/product') }}')) {
                    eval(onclick);
                }
                return;
            }

            const offerTypes = window.TradyProductOffers?.types(product) || [];
            if (offerTypes.length > 1) {
                showPriceTypeModal(product);
            } else {
                const selectedType = offerTypes[0] || priceType;
                window.location.href = window.TradyProductOffers.href(product, selectedType, '{{ url('/product') }}');
            }
        }

        // Attach click handlers to product cards and keep the keyboard path equivalent.
        function attachProductClickHandlers() {
            document.querySelectorAll('.featured-products-swiper .swiper-slide[data-product-id], .best-sellers-swiper .swiper-slide[data-product-id]').forEach(slide => {
                slide.removeEventListener('click', handleProductClick, true);
                slide.addEventListener('click', handleProductClick, true);
                slide.removeEventListener('keydown', handleProductCardKeydown);
                slide.addEventListener('keydown', handleProductCardKeydown);
            });
        }

        function handleProductCardKeydown(event) {
            if (event.key !== 'Enter' && event.key !== ' ') return;
            event.preventDefault();
            event.currentTarget.click();
        }

        window.addEventListener('Trady:currency-change', () => {
            renderHeroSlides(homeHeroSlides);
            applyProductSectionFilters('featured');
            applyProductSectionFilters('best-sellers');
            if (pendingProduct) {
                const factoryPrice = document.getElementById('modal-factory-price');
                const sellerPrice = document.getElementById('modal-seller-price');
                if (factoryPrice) factoryPrice.textContent = formatDualPrice(pendingProduct.factory_price);
                if (sellerPrice) sellerPrice.textContent = formatDualPrice(pendingProduct.seller_price);
            }
        });
    </script>

    <!-- Price Type Selection Modal -->
    <div id="price-type-modal" class="fixed inset-0 bg-black/50 backdrop-blur-xs z-50 hidden flex items-center justify-center p-4">
        <div id="price-type-modal-content" class="bg-white dark:bg-gray-800 rounded-2xl w-full max-w-md transform transition-all scale-95 opacity-0 overflow-hidden shadow-2xl">
            <div class="p-6 border-b border-gray-100 dark:border-gray-700 flex justify-between items-center">
                <h2 class="text-xl font-bold text-[#172822] dark:text-white font-display">Select Price Type</h2>
                <button onclick="closePriceTypeModal()" class="p-2 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg">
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
                    <button id="modal-factory-option" onclick="selectPriceType('factory')" class="w-full p-4 border-2 border-teal-200 dark:border-teal-800 rounded-xl hover:border-[#174B3C] hover:bg-teal-50/40 dark:hover:bg-teal-900/20 transition-colors text-left">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <div class="w-12 h-12 bg-teal-50 dark:bg-teal-900/40 rounded-xl flex items-center justify-center">
                                    <i data-lucide="factory" class="w-6 h-6 text-[#174B3C] dark:text-teal-300"></i>
                                </div>
                                <div>
                                    <p class="font-bold text-[#172822] dark:text-white font-display">Factory Price</p>
                                    <p id="modal-factory-description" class="text-sm text-[#52635B] dark:text-gray-400">Buy directly from factory</p>
                                    <span id="modal-factory-status" class="supplier-offer-status supplier-offer-status--closed"></span>
                                </div>
                            </div>
                            <p id="modal-factory-price" class="font-bold text-[#174B3C] dark:text-teal-300"></p>
                        </div>
                    </button>
                    <button id="modal-store-option" onclick="selectPriceType('supplier')" class="w-full p-4 border-2 border-amber-200 dark:border-amber-800 rounded-xl hover:border-[#D7E875] hover:bg-amber-50/40 dark:hover:bg-amber-900/20 transition-colors text-left">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <div class="w-12 h-12 bg-amber-50 dark:bg-amber-900/40 rounded-xl flex items-center justify-center">
                                    <i data-lucide="truck" class="w-6 h-6 text-[#66752A]"></i>
                                </div>
                                <div>
                                    <p class="font-bold text-[#172822] dark:text-white font-display">TradyB Store Price</p>
                                <p class="text-sm text-[#52635B] dark:text-gray-400">Buy from a local TradyB Store</p>
                                <span id="modal-store-status" class="supplier-offer-status supplier-offer-status--closed"></span>
                                </div>
                            </div>
                            <p id="modal-seller-price" class="font-bold text-[#66752A]"></p>
                        </div>
                    </button>
                </div>
            </div>
        </div>
    </div>
</body>

</html>
