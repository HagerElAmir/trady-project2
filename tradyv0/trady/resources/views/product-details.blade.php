<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Detail - TradyB</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Swiper.js -->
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

    <script>
        // Set up Tailwind dark mode
        tailwind.config = {
            darkMode: 'class',
        }
    </script>
    <style>
        

        body {
            background-color: var(--Trady-surface);
            font-family: 'Inter', sans-serif;
            color: var(--Trady-text-primary);
        }

        .dark body {
            background-color: var(--Trady-surface);
            color: var(--Trady-text-primary);
        }

        .font-display {
            font-family: 'Space Grotesk', sans-serif;
        }

        .mobile-container {
            margin: 0 auto;
            background-color: var(--Trady-surface);
            min-height: 100vh;
            box-shadow: 0 4px 12px rgba(37, 43, 51, 0.08);
            overflow-x: hidden;
        }

        @media (min-width: 768px) {
            .mobile-container {
                margin-left: 16rem;
                box-shadow: none;
            }
        }

        .text-xxs {
            font-size: 0.65rem;
            line-height: 1rem;
        }

        /* Hide scrollbar for clean look */
        .hide-scrollbar::-webkit-scrollbar {
            display: none;
        }

        .hide-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }

        /* Styles for smooth slide toggle */
        .expandable-content {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.5s ease-in-out;
        }

        .rotate-icon {
            transition: transform 0.3s ease-in-out;
        }

        /* Desktop specific styles */
        @media (min-width: 768px) {
            .desktop-container {
                max-width: 1400px;
                margin: 0 auto;
            }
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/Trady.css') }}">
</head>

<body data-page="product" class="flex bg-[#F3F1E9] dark:bg-gray-900">
    <!-- Desktop Sidebar Navigation -->
    <nav
        class="hidden md:block fixed top-0 left-0 w-64 h-full bg-white border-r border-teal-100 shadow-sm z-50 dark:bg-[#172822] dark:border-teal-900">
        <div class="flex flex-col h-full">
            <div class="flex justify-between items-center p-5 border-b border-gray-100 dark:border-gray-800">
                <h1
                    class="text-3xl pl-1 font-bold text-[#174B3C] dark:text-teal-300 font-display">
                    TradyB
                </h1>
            </div>
            <div class="p-4 overflow-y-auto flex-grow">
                <!-- Desktop Nav Links -->
                <div class="mb-6">
                    <h3 class="px-3 mb-2 text-xs font-semibold text-gray-400 uppercase tracking-wider">Navigation</h3>
                    <ul class="space-y-1">
                        <li><a href="{{ url('/') }}"
                                class="flex items-center gap-3 px-3 py-2.5 text-[#52635B] hover:bg-teal-50 hover:text-[#174B3C] rounded-xl dark:text-gray-200 dark:hover:bg-gray-800 transition-all font-medium">
                                <i data-lucide="home" class="w-5 h-5"></i>Home</a></li>
                        <li><a href="{{ url('/notifications') }}"
                                class="flex items-center gap-3 px-3 py-2.5 text-[#52635B] hover:bg-teal-50 hover:text-[#174B3C] rounded-xl dark:text-gray-200 dark:hover:bg-gray-800 transition-all font-medium">
                                <i data-lucide="bell" class="w-5 h-5"></i>Notifications</a></li>
                        <li><a href="{{ url('/orders') }}"
                                class="flex items-center gap-3 px-3 py-2.5 text-[#52635B] hover:bg-teal-50 hover:text-[#174B3C] rounded-xl dark:text-gray-200 dark:hover:bg-gray-800 transition-all font-medium">
                                <i data-lucide="clipboard-list" class="w-5 h-5"></i>Orders</a></li>
                        <li><a href="{{ url('/messages') }}"
                                class="flex items-center gap-3 px-3 py-2.5 text-[#52635B] hover:bg-teal-50 hover:text-[#174B3C] rounded-xl dark:text-gray-200 dark:hover:bg-gray-800 transition-all font-medium">
                                <i data-lucide="message-square" class="w-5 h-5"></i>Messages</a></li>
                        <li id="login-btn-desktop">
                            <a href="#" onclick="showAuthModal(); return false;"
                                class="flex items-center gap-3 px-3 py-2.5 text-[#52635B] hover:bg-teal-50 hover:text-[#174B3C] rounded-xl dark:text-gray-200 dark:hover:bg-gray-800 transition-all font-medium">
                                <i data-lucide="user" class="w-5 h-5"></i>Login</a>
                        </li>
                        <li id="logout-btn-desktop" class="hidden">
                            <div class="flex flex-col">
                                <div class="flex items-center gap-3 px-3 py-2.5 text-[#174B3C] dark:text-teal-300 font-semibold">
                                    <i data-lucide="user-check" class="w-5 h-5"></i>
                                    <span id="user-name-display">Logged in</span>
                                </div>
                                <a href="#" id="role-panel-link-desktop"
                                    class="hidden items-center gap-3 px-3 py-2 text-[#52635B] hover:bg-teal-50 hover:text-[#174B3C] rounded-xl dark:text-gray-200 dark:hover:bg-gray-800 ml-4 transition-all">
                                    <i data-lucide="layout-dashboard" class="w-5 h-5"></i><span>Panel</span></a>
                                <a href="#" onclick="handleLogout(); return false;"
                                    class="flex items-center gap-3 px-3 py-2 text-[#52635B] hover:bg-teal-50 hover:text-[#174B3C] rounded-xl dark:text-gray-200 dark:hover:bg-gray-800 ml-4 transition-all">
                                    <i data-lucide="log-out" class="w-5 h-5"></i>Logout</a>
                            </div>
                        </li>
                    </ul>
                </div>
                <!-- Settings -->
                <div>
                    <h3 class="px-3 mb-2 text-xs font-semibold text-gray-400 uppercase tracking-wider">Settings</h3>
                    <ul class="space-y-1">
                        <li><a href="{{ url('/messages') }}?type=technical_support&openChat=true"
                                class="flex items-center gap-3 px-3 py-2.5 text-[#52635B] hover:bg-teal-50 hover:text-[#174B3C] rounded-xl dark:text-gray-200 dark:hover:bg-gray-800 transition-all font-medium">
                                <i data-lucide="wrench" class="w-5 h-5"></i>Technical Support</a></li>
                        <li class="flex items-center justify-between px-3 py-2.5 text-[#52635B] dark:text-gray-200 font-medium">
                            <div class="flex items-center gap-3"><i data-lucide="moon" class="w-5 h-5"></i>Dark Mode
                            </div>
                            <label for="dark-mode-toggle" class="inline-flex relative items-center cursor-pointer">
                                <input type="checkbox" value="" id="dark-mode-toggle" class="sr-only peer">
                                <div
                                    class="w-11 h-6 bg-gray-200 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-[#174B3C]">
                                </div>
                            </label>
                        </li>
                        <li><a href="{{ url('/tracking') }}"
                                class="flex items-center gap-3 px-3 py-2.5 text-[#52635B] hover:bg-teal-50 hover:text-[#174B3C] rounded-xl dark:text-gray-200 dark:hover:bg-gray-800 transition-all font-medium">
                                <i data-lucide="package-search" class="w-5 h-5"></i>Track Orders</a></li>
                        <li><a href="#" onclick="showToast('Coming soon'); return false;"
                                class="flex items-center gap-3 px-3 py-2.5 text-[#52635B] hover:bg-teal-50 hover:text-[#174B3C] rounded-xl dark:text-gray-200 dark:hover:bg-gray-800 transition-all font-medium">
                                <i data-lucide="bot" class="w-5 h-5"></i>Chat Bot</a></li>
                    </ul>
                    <div class="mt-4 pt-4 border-t border-gray-100 dark:border-gray-800">
                        <a href="{{ url('/special-order') }}"
                            class="flex items-center p-2.5 rounded-xl bg-gradient-to-r from-[#D7E875] to-[#A9BE46] text-white shadow-sm hover:shadow-md transition-all">
                            <i data-lucide="sparkles" class="w-5 h-5 mr-3"></i>
                            <span class="font-bold">Special Order</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content Container -->
    <div class="mobile-container w-full max-w-full relative overflow-hidden pb-24 md:pb-12 dark:bg-gray-900">

        <!-- Header Section -->
        <header
            class="flex items-center justify-between px-4 md:px-8 py-3.5 bg-white/95 backdrop-blur-md border-b border-teal-100/80 sticky top-0 z-10 dark:bg-[#172822]/95 dark:border-gray-800">
            <div class="hidden md:flex items-center gap-2 text-sm text-[#52635B] dark:text-gray-400">
                <a href="{{ url('/') }}" class="hover:text-[#174B3C] dark:hover:text-teal-300 font-medium transition-colors">Home</a>
                <i data-lucide="chevron-right" class="w-4 h-4 text-gray-400"></i>
                <h1 class="text-xl font-bold text-[#174B3C] dark:text-teal-300 font-display">
                    Product Details
                </h1>
            </div>

            <div class="flex items-center gap-3 md:hidden">
                <a href="{{ url('/') }}" class="p-2 -ml-2 rounded-xl hover:bg-teal-50 dark:hover:bg-gray-800 transition-colors">
                    <i data-lucide="arrow-left" class="w-5 h-5 text-[#174B3C] dark:text-teal-300"></i>
                </a>
                <h1 class="text-xl font-bold text-[#174B3C] dark:text-teal-300 font-display">
                    Details
                </h1>
            </div>

            <div class="flex items-center gap-3">
                <button type="button" onclick="window.location.href='{{ url('/cart') }}'"
                    class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-teal-50 hover:bg-[#174B3C] text-[#174B3C] hover:text-white dark:bg-teal-900/30 dark:text-teal-300 dark:hover:bg-[#174B3C] transition-all font-semibold text-sm">
                    <i data-lucide="shopping-cart" class="w-4 h-4"></i>
                    <span class="hidden sm:inline">Cart</span>
                </button>
            </div>
        </header>

        <main class="overflow-hidden px-4 md:px-8 lg:px-10 py-6 md:py-8 desktop-container">

            <section id="supplier-selection-step" class="hidden max-w-4xl mx-auto" aria-labelledby="supplier-selection-title">
                <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-100 dark:border-gray-700 p-5 md:p-8 shadow-sm">
                    <p class="text-xs font-bold uppercase tracking-[0.16em] text-[#66752A]">Supplier selection</p>
                    <h1 id="supplier-selection-title" class="mt-2 text-2xl md:text-3xl font-bold text-[#172822] dark:text-white font-display">Choose who you want to buy from</h1>
                    <p id="supplier-selection-product" class="mt-2 text-sm md:text-base text-[#52635B] dark:text-gray-400">Select an available supplier offer to view its product details.</p>
                    <div id="supplier-selection-options" class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-3 md:gap-4"></div>
                </div>
            </section>

            <div id="product-details-view" hidden>

            <!-- Top Section: Image Gallery (Left) + Product Info Panel (Right) -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start mb-10">

                <!-- Left Column: Product Gallery -->
                <div class="lg:col-span-5 space-y-4">
                    <div
                        id="product-image-container"
                        class="aspect-square bg-white dark:bg-gray-800 rounded-2xl overflow-hidden border border-gray-100 dark:border-gray-700 shadow-sm flex items-center justify-center">
                        <img id="main-product-image" src="https://placehold.co/600x600/174B3C/FBFAF6?text=Product" alt="Product" class="w-full h-full object-cover">
                    </div>

                    <div id="product-gallery-thumbs" class="grid grid-cols-4 sm:grid-cols-5 gap-2.5"></div>

                    <!-- Swiper Image Gallery -->
                    <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-100 dark:border-gray-700 p-4 shadow-sm overflow-hidden">
                        <div class="flex items-center justify-between mb-3">
                            <h2 class="text-sm font-bold text-[#172822] dark:text-white uppercase tracking-wider font-display">Product Gallery</h2>
                            <span class="text-xs text-[#52635B] dark:text-gray-400">Tap to zoom</span>
                        </div>
                        <div class="swiper-container images-swiper rounded-xl overflow-hidden">
                            <div class="swiper-wrapper" id="product-gallery-swiper">
                                <div class="swiper-slide">
                                    <div class="h-28 md:h-32 bg-gray-100 dark:bg-gray-700 rounded-xl"></div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="h-28 md:h-32 bg-gray-100 dark:bg-gray-700 rounded-xl"></div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="h-28 md:h-32 bg-gray-100 dark:bg-gray-700 rounded-xl"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Product Info & Buy Box -->
                <div class="lg:col-span-7 bg-white dark:bg-gray-800 rounded-2xl border border-gray-100 dark:border-gray-700 p-5 md:p-8 shadow-sm space-y-6">
                    <div>
                        <div class="flex items-center justify-between gap-2 mb-3">
                            <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#174B3C] bg-teal-50 dark:bg-teal-900/30 dark:text-teal-300 px-3 py-1 rounded-full">
                                <i data-lucide="shield-check" class="w-3.5 h-3.5 text-[#66752A]"></i>
                                TradyB Marketplace
                            </span>
                            <span class="inline-flex items-center gap-1 text-xs font-semibold px-2.5 py-1 rounded-full bg-amber-50 text-[#A9BE46] border border-amber-200 dark:bg-amber-900/20 dark:text-amber-300 dark:border-amber-500/30">
                                <i data-lucide="package" class="w-3.5 h-3.5"></i>
                                <span id="desktop-min-order">Min. Order: 1 unit</span>
                            </span>
                        </div>

                        <h1 id="main-product-name"
                            class="text-2xl md:text-3xl font-bold text-[#172822] dark:text-white leading-tight font-display">
                            The Name of the Item
                        </h1>
                        <div id="purchase-supplier-status" class="supplier-sales-status-slot mt-3" hidden aria-live="polite"></div>
                    </div>

                    <!-- Product Info Stats -->
                    <div class="grid grid-cols-3 gap-3 text-center">
                        <div class="p-3 bg-[#F3F1E9] dark:bg-gray-900/50 rounded-xl border border-gray-100 dark:border-gray-700">
                            <p class="text-xs text-[#52635B] dark:text-gray-400">Reactions</p>
                            <div class="flex items-center justify-center mt-1">
                                <i data-lucide="heart" class="w-4 h-4 text-[#66752A]"></i>
                                <span id="product-reaction-score" class="ml-1.5 text-sm md:text-base font-bold text-[#172822] dark:text-white">0</span>
                            </div>
                        </div>
                        <div class="p-3 bg-[#F3F1E9] dark:bg-gray-900/50 rounded-xl border border-gray-100 dark:border-gray-700">
                            <p class="text-xs text-[#52635B] dark:text-gray-400">Audience</p>
                            <div class="flex items-center justify-center mt-1">
                                <i data-lucide="users" class="w-4 h-4 text-[#174B3C] dark:text-teal-300"></i>
                                <span id="product-age-label" class="ml-1.5 text-sm md:text-base font-bold text-[#172822] dark:text-white">All ages</span>
                            </div>
                        </div>
                        <div class="p-3 bg-[#F3F1E9] dark:bg-gray-900/50 rounded-xl border border-gray-100 dark:border-gray-700">
                            <p class="text-xs text-[#52635B] dark:text-gray-400">Orders</p>
                            <div class="flex items-center justify-center mt-1">
                                <i data-lucide="package-check" class="w-4 h-4 text-green-600 dark:text-green-400"></i>
                                <span id="product-orders-count" class="ml-1.5 text-sm md:text-base font-bold text-[#172822] dark:text-white">0</span>
                            </div>
                        </div>
                    </div>

                    <!-- Pricing Tiers Section -->
                    <div class="border-t border-gray-100 dark:border-gray-700 pt-5 overflow-hidden">
                        <div class="flex items-center justify-between mb-3">
                            <div>
                                <h2 class="text-lg font-bold text-[#172822] dark:text-white font-display">Pricing &amp; Tiers</h2>
                                <div class="w-8 h-1 bg-[#D7E875] rounded-full mt-1"></div>
                            </div>
                            <p id="desktop-stock" class="text-xs font-semibold text-green-600 dark:text-green-400 bg-emerald-50 dark:bg-green-900/20 px-2.5 py-1 rounded-full">In Stock: 0 units</p>
                        </div>
                        <div class="swiper-container prices-swiper">
                            <div class="swiper-wrapper" id="pricing-tiers-container">
                                <div class="swiper-slide bg-[#F3F1E9] dark:bg-gray-900/50 rounded-2xl border border-gray-100 dark:border-gray-700 p-4 flex items-center justify-center min-h-[120px]">
                                    <p class="text-sm text-[#52635B] dark:text-gray-400">Loading pricing tiers...</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Ordering Options -->
                    <div class="border-t border-gray-100 dark:border-gray-700 pt-5 space-y-5">
                        <div id="desktop-order-options" class="space-y-4"></div>

                        <div class="flex flex-col sm:flex-row gap-3 pt-2">
                            <button id="open-order-panel-btn"
                                class="flex-1 bg-[#174B3C] text-white rounded-2xl py-3.5 px-6 font-semibold text-sm md:text-base hover:bg-[#36715D] transition-all active:scale-95 flex items-center justify-center gap-2 shadow-sm">
                                <i data-lucide="shopping-cart" class="w-4 h-4"></i>
                                <span id="open-order-button-label">Add to Cart</span>
                            </button>
                            <button id="buy-now-btn" type="button" onclick="document.getElementById('open-order-panel-btn')?.click()"
                                class="flex-1 bg-[#D7E875] text-white rounded-2xl py-3.5 px-6 font-semibold text-sm md:text-base hover:bg-[#A9BE46] transition-all active:scale-95 flex items-center justify-center gap-2 shadow-sm">
                                <i data-lucide="zap" class="w-4 h-4"></i>
                                <span id="buy-now-button-label">Buy Now</span>
                            </button>
                        </div>
                    </div>

                    <!-- Social stats & actions -->
                    <div class="border-t border-gray-100 dark:border-gray-700 pt-4 space-y-3">
                        <div class="flex justify-between items-center text-xs md:text-sm text-[#52635B] dark:text-gray-400">
                            <div class="flex items-center gap-5">
                                <span id="reactions-count" class="flex items-center gap-1.5">
                                    <i data-lucide="thumbs-up" class="w-4 h-4 text-[#174B3C] dark:text-teal-300"></i>
                                    <span>0</span>
                                </span>
                                <span id="comments-count-display" class="flex items-center gap-1.5 cursor-pointer hover:text-[#174B3C] dark:hover:text-teal-300 transition-colors" onclick="openComments()">
                                    <i data-lucide="message-circle" class="w-4 h-4"></i>
                                    <span>0</span>
                                </span>
                                <span id="shares-count" class="flex items-center gap-1.5">
                                    <i data-lucide="share-2" class="w-4 h-4"></i>
                                    <span>0</span>
                                </span>
                            </div>
                        </div>

                        <div class="grid grid-cols-3 gap-2 text-center text-sm font-semibold text-[#52635B] dark:text-gray-300 bg-[#F3F1E9] dark:bg-gray-900/50 p-1.5 rounded-xl">
                            <button onclick="shareProduct()"
                                class="flex items-center justify-center gap-2 py-2 rounded-lg hover:bg-white dark:hover:bg-gray-800 hover:text-[#174B3C] transition-all">
                                <i data-lucide="share-2" class="w-4 h-4 text-[#174B3C] dark:text-teal-300"></i>Share
                            </button>
                            <button id="comment-btn" onclick="openComments()"
                                class="flex items-center justify-center gap-2 py-2 rounded-lg hover:bg-white dark:hover:bg-gray-800 hover:text-[#174B3C] transition-all">
                                <i data-lucide="message-circle" class="w-4 h-4 text-[#174B3C] dark:text-teal-300"></i>Comment
                            </button>
                            <div class="relative flex justify-center">
                                <button id="likeBtn"
                                    class="w-full flex items-center justify-center space-x-2 py-2 px-3 bg-transparent text-sm rounded-lg transform transition-all duration-150 hover:bg-white dark:hover:bg-gray-800 hover:text-[#174B3C]">
                                    <span id="btnEmoji">👍</span>
                                    <span id="btnText" class="font-semibold">Like</span>
                                </button>

                                <div id="reactions"
                                    class="absolute z-50 left-1/2 bottom-full mb-2 -translate-x-1/2 flex gap-2 bg-white dark:bg-gray-800 border border-teal-100 dark:border-gray-700 shadow-xl rounded-full px-3 py-2 opacity-0 pointer-events-none transition-all duration-200">
                                    <div onclick="toggleReaction('like')" class="reaction-option flex min-w-10 flex-col items-center rounded-full px-2 py-1 hover:bg-teal-50 dark:hover:bg-gray-700 hover:scale-110 transition-transform cursor-pointer" data-reaction="like">
                                        <span class="text-2xl">👍</span>
                                        <span class="text-xs text-gray-500 dark:text-gray-400 mt-1" id="count-like">0</span>
                                    </div>
                                    <div onclick="toggleReaction('love')" class="reaction-option flex min-w-10 flex-col items-center rounded-full px-2 py-1 hover:bg-teal-50 dark:hover:bg-gray-700 hover:scale-110 transition-transform cursor-pointer" data-reaction="love">
                                        <span class="text-2xl">❤️</span>
                                        <span class="text-xs text-gray-500 dark:text-gray-400 mt-1" id="count-love">0</span>
                                    </div>
                                    <div onclick="toggleReaction('fire')" class="reaction-option flex min-w-10 flex-col items-center rounded-full px-2 py-1 hover:bg-teal-50 dark:hover:bg-gray-700 hover:scale-110 transition-transform cursor-pointer" data-reaction="fire">
                                        <span class="text-2xl">🔥</span>
                                        <span class="text-xs text-gray-500 dark:text-gray-400 mt-1" id="count-fire">0</span>
                                    </div>
                                    <div onclick="toggleReaction('clap')" class="reaction-option flex min-w-10 flex-col items-center rounded-full px-2 py-1 hover:bg-teal-50 dark:hover:bg-gray-700 hover:scale-110 transition-transform cursor-pointer" data-reaction="clap">
                                        <span class="text-2xl">👏</span>
                                        <span class="text-xs text-gray-500 dark:text-gray-400 mt-1" id="count-clap">0</span>
                                    </div>
                                    <div onclick="toggleReaction('sad')" class="reaction-option flex min-w-10 flex-col items-center rounded-full px-2 py-1 hover:bg-teal-50 dark:hover:bg-gray-700 hover:scale-110 transition-transform cursor-pointer" data-reaction="sad">
                                        <span class="text-2xl">😢</span>
                                        <span class="text-xs text-gray-500 dark:text-gray-400 mt-1" id="count-sad">0</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Middle Section: Product Tabs / Description + Vendor Details -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 mb-10 items-start">
                <!-- Product Description & Reviews Tabs -->
                <div class="lg:col-span-7 bg-white dark:bg-gray-800 rounded-2xl border border-gray-100 dark:border-gray-700 shadow-sm overflow-hidden">
                    <div class="flex items-center gap-6 px-6 border-b border-gray-100 dark:border-gray-700">
                        <span class="py-3.5 text-sm font-bold text-[#174B3C] dark:text-teal-300 border-b-2 border-[#174B3C] dark:border-teal-300 font-display">
                            Description
                        </span>
                        <button type="button" onclick="openComments()"
                            class="py-3.5 text-sm font-semibold text-[#52635B] hover:text-[#174B3C] dark:text-gray-400 dark:hover:text-teal-300 transition-colors font-display">
                            Reviews &amp; Comments
                        </button>
                    </div>
                    <div class="p-6">
                        <p id="main-product-description" class="text-sm md:text-base text-[#52635B] dark:text-gray-300 leading-relaxed whitespace-pre-line">
                            This is the description of the product. It provides detailed information about features, benefits, and specifications that buyers need to know.
                        </p>
                    </div>
                </div>

                <!-- Vendor Details Card -->
                <div id="vendor-details-card" class="lg:col-span-5 bg-white dark:bg-gray-800 p-6 border border-gray-100 dark:border-gray-700 rounded-2xl shadow-sm">
                    <div class="flex items-center justify-between mb-4 pb-3 border-b border-gray-100 dark:border-gray-700">
                        <h3 id="vendor-details-title" class="font-bold text-xl text-[#172822] dark:text-white font-display">Vendor Details</h3>
                        <span class="w-9 h-9 rounded-xl bg-teal-50 dark:bg-teal-900/30 flex items-center justify-center">
                            <i data-lucide="store" class="w-4 h-4 text-[#174B3C] dark:text-teal-300"></i>
                        </span>
                    </div>
                    <div id="vendor-details-summary" class="text-[#52635B] dark:text-gray-400">Vendor information will appear here.</div>
                    <div id="factory-info-content"
                        class="expandable-content mt-3 text-sm text-[#52635B] dark:text-gray-400 space-y-2">
                        <p id="vendor-details-extra"></p>
                    </div>
                    <div class="text-center mt-4 pt-3 border-t border-gray-100 dark:border-gray-700">
                        <button
                            class="factory-info-btn text-sm font-semibold text-[#174B3C] hover:text-[#36715D] dark:text-teal-300 inline-flex items-center gap-1 mx-auto transition-colors">
                            <span class="info-text">More info</span>
                            <i class="info-icon rotate-icon w-4 h-4" data-lucide="chevron-down"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Similar Products -->
            <div class="mb-8 overflow-hidden">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h2 class="text-xl md:text-2xl font-bold text-[#172822] dark:text-white font-display">Similar Products</h2>
                        <div class="w-10 h-1 bg-[#D7E875] rounded-full mt-1.5"></div>
                    </div>
                    <a href="{{ url('/') }}" class="text-sm text-[#174B3C] dark:text-teal-300 font-semibold hover:underline flex items-center gap-1">Explore more →</a>
                </div>
                <div class="swiper-container similar-swiper"> <!-- Ensure this class matches your JS -->
                    <div class="swiper-wrapper" id="similar-products-container">
                        <!-- Product Card 1 -->
                        <div class="swiper-slide" onclick="window.location.href='{{ url('/product') }}'">
                            <div class="p-3 md:p-5 bg-gray-50 rounded-xl dark:bg-gray-800 md:hover:cursor-pointer">
                                <div
                                    class="flex items-center justify-center h-24 md:h-32 mb-2 font-semibold text-gray-500 bg-gray-200 rounded-lg dark:bg-gray-700 dark:text-gray-400">
                                    THE IMAGE
                                </div>
                                <h3
                                    class="mb-1 font-semibold text-gray-800 truncate dark:text-white text-sm md:text-lg">
                                    Product Name One
                                </h3>
                                <div class="flex items-center mb-2">
                                    <i data-lucide="star"
                                        class="w-4 h-4 md:w-5 md:h-5 text-yellow-500 fill-current"></i>
                                    <i data-lucide="star"
                                        class="w-4 h-4 md:w-5 md:h-5 text-yellow-500 fill-current"></i>
                                    <i data-lucide="star"
                                        class="w-4 h-4 md:w-5 md:h-5 text-yellow-500 fill-current"></i>
                                    <i data-lucide="star"
                                        class="w-4 h-4 md:w-5 md:h-5 text-gray-300 fill-current dark:text-gray-600"></i>
                                    <i data-lucide="star"
                                        class="w-4 h-4 md:w-5 md:h-5 text-gray-300 fill-current dark:text-gray-600"></i>
                                </div>
                                <div class="text-xxs md:text-sm text-gray-600 dark:text-gray-400 space-y-1">
                                    <p class="flex items-center justify-between">
                                        <span>Factory: 780$</span>
                                        <i data-lucide="arrow-right-left" class="w-3 h-3 md:w-4 md:h-4"></i>
                                        <span>39,000 EGP</span>
                                    </p>
                                    <p class="flex items-center justify-between">
                                        <span>TradyB Store: 900$</span>
                                        <i data-lucide="arrow-right-left" class="w-3 h-3 md:w-4 md:h-4"></i>
                                        <span>45,000 EGP</span>
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Product Card 2 -->
                        <div class="swiper-slide" onclick="window.location.href='{{ url('/product') }}'">
                            <div class="p-3 md:p-5 bg-gray-50 rounded-xl dark:bg-gray-800 md:hover:cursor-pointer">
                                <div
                                    class="flex items-center justify-center h-24 md:h-32 mb-2 font-semibold text-gray-500 bg-gray-200 rounded-lg dark:bg-gray-700 dark:text-gray-400">
                                    THE IMAGE
                                </div>
                                <h3
                                    class="mb-1 font-semibold text-gray-800 truncate dark:text-white text-sm md:text-lg">
                                    Product Name One
                                </h3>
                                <div class="flex items-center mb-2">
                                    <i data-lucide="star"
                                        class="w-4 h-4 md:w-5 md:h-5 text-yellow-500 fill-current"></i>
                                    <i data-lucide="star"
                                        class="w-4 h-4 md:w-5 md:h-5 text-yellow-500 fill-current"></i>
                                    <i data-lucide="star"
                                        class="w-4 h-4 md:w-5 md:h-5 text-yellow-500 fill-current"></i>
                                    <i data-lucide="star"
                                        class="w-4 h-4 md:w-5 md:h-5 text-gray-300 fill-current dark:text-gray-600"></i>
                                    <i data-lucide="star"
                                        class="w-4 h-4 md:w-5 md:h-5 text-gray-300 fill-current dark:text-gray-600"></i>
                                </div>
                                <div class="text-xxs md:text-sm text-gray-600 dark:text-gray-400 space-y-1">
                                    <p class="flex items-center justify-between">
                                        <span>Factory: 780$</span>
                                        <i data-lucide="arrow-right-left" class="w-3 h-3 md:w-4 md:h-4"></i>
                                        <span>39,000 EGP</span>
                                    </p>
                                    <p class="flex items-center justify-between">
                                        <span>TradyB Store: 900$</span>
                                        <i data-lucide="arrow-right-left" class="w-3 h-3 md:w-4 md:h-4"></i>
                                        <span>45,000 EGP</span>
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Product Card 3 -->
                        <div class="swiper-slide" onclick="window.location.href='{{ url('/product') }}'">
                            <div class="p-3 md:p-5 bg-gray-50 rounded-xl dark:bg-gray-800 md:hover:cursor-pointer">
                                <div
                                    class="flex items-center justify-center h-24 md:h-32 mb-2 font-semibold text-gray-500 bg-gray-200 rounded-lg dark:bg-gray-700 dark:text-gray-400">
                                    THE IMAGE
                                </div>
                                <h3
                                    class="mb-1 font-semibold text-gray-800 truncate dark:text-white text-sm md:text-lg">
                                    Product Name One
                                </h3>
                                <div class="flex items-center mb-2">
                                    <i data-lucide="star"
                                        class="w-4 h-4 md:w-5 md:h-5 text-yellow-500 fill-current"></i>
                                    <i data-lucide="star"
                                        class="w-4 h-4 md:w-5 md:h-5 text-yellow-500 fill-current"></i>
                                    <i data-lucide="star"
                                        class="w-4 h-4 md:w-5 md:h-5 text-yellow-500 fill-current"></i>
                                    <i data-lucide="star"
                                        class="w-4 h-4 md:w-5 md:h-5 text-gray-300 fill-current dark:text-gray-600"></i>
                                    <i data-lucide="star"
                                        class="w-4 h-4 md:w-5 md:h-5 text-gray-300 fill-current dark:text-gray-600"></i>
                                </div>
                                <div class="text-xxs md:text-sm text-gray-600 dark:text-gray-400 space-y-1">
                                    <p class="flex items-center justify-between">
                                        <span>Factory: 780$</span>
                                        <i data-lucide="arrow-right-left" class="w-3 h-3 md:w-4 md:h-4"></i>
                                        <span>39,000 EGP</span>
                                    </p>
                                    <p class="flex items-center justify-between">
                                        <span>TradyB Store: 900$</span>
                                        <i data-lucide="arrow-right-left" class="w-3 h-3 md:w-4 md:h-4"></i>
                                        <span>45,000 EGP</span>
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Product Card 4 -->
                        <div class="swiper-slide" onclick="window.location.href='{{ url('/product') }}'">
                            <div class="p-3 md:p-5 bg-gray-50 rounded-xl dark:bg-gray-800 md:hover:cursor-pointer">
                                <div
                                    class="flex items-center justify-center h-24 md:h-32 mb-2 font-semibold text-gray-500 bg-gray-200 rounded-lg dark:bg-gray-700 dark:text-gray-400">
                                    THE IMAGE
                                </div>
                                <h3
                                    class="mb-1 font-semibold text-gray-800 truncate dark:text-white text-sm md:text-lg">
                                    Product Name One
                                </h3>
                                <div class="flex items-center mb-2">
                                    <i data-lucide="star"
                                        class="w-4 h-4 md:w-5 md:h-5 text-yellow-500 fill-current"></i>
                                    <i data-lucide="star"
                                        class="w-4 h-4 md:w-5 md:h-5 text-yellow-500 fill-current"></i>
                                    <i data-lucide="star"
                                        class="w-4 h-4 md:w-5 md:h-5 text-yellow-500 fill-current"></i>
                                    <i data-lucide="star"
                                        class="w-4 h-4 md:w-5 md:h-5 text-gray-300 fill-current dark:text-gray-600"></i>
                                    <i data-lucide="star"
                                        class="w-4 h-4 md:w-5 md:h-5 text-gray-300 fill-current dark:text-gray-600"></i>
                                </div>
                                <div class="text-xxs md:text-sm text-gray-600 dark:text-gray-400 space-y-1">
                                    <p class="flex items-center justify-between">
                                        <span>Factory: 780$</span>
                                        <i data-lucide="arrow-right-left" class="w-3 h-3 md:w-4 md:h-4"></i>
                                        <span>39,000 EGP</span>
                                    </p>
                                    <p class="flex items-center justify-between">
                                        <span>TradyB Store: 900$</span>
                                        <i data-lucide="arrow-right-left" class="w-3 h-3 md:w-4 md:h-4"></i>
                                        <span>45,000 EGP</span>
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Product Card 5 -->
                        <div class="swiper-slide" onclick="window.location.href='{{ url('/product') }}'">
                            <div class="p-3 md:p-5 bg-gray-50 rounded-xl dark:bg-gray-800 md:hover:cursor-pointer">
                                <div
                                    class="flex items-center justify-center h-24 md:h-32 mb-2 font-semibold text-gray-500 bg-gray-200 rounded-lg dark:bg-gray-700 dark:text-gray-400">
                                    THE IMAGE
                                </div>
                                <h3
                                    class="mb-1 font-semibold text-gray-800 truncate dark:text-white text-sm md:text-lg">
                                    Product Name One
                                </h3>
                                <div class="flex items-center mb-2">
                                    <i data-lucide="star"
                                        class="w-4 h-4 md:w-5 md:h-5 text-yellow-500 fill-current"></i>
                                    <i data-lucide="star"
                                        class="w-4 h-4 md:w-5 md:h-5 text-yellow-500 fill-current"></i>
                                    <i data-lucide="star"
                                        class="w-4 h-4 md:w-5 md:h-5 text-yellow-500 fill-current"></i>
                                    <i data-lucide="star"
                                        class="w-4 h-4 md:w-5 md:h-5 text-gray-300 fill-current dark:text-gray-600"></i>
                                    <i data-lucide="star"
                                        class="w-4 h-4 md:w-5 md:h-5 text-gray-300 fill-current dark:text-gray-600"></i>
                                </div>
                                <div class="text-xxs md:text-sm text-gray-600 dark:text-gray-400 space-y-1">
                                    <p class="flex items-center justify-between">
                                        <span>Factory: 780$</span>
                                        <i data-lucide="arrow-right-left" class="w-3 h-3 md:w-4 md:h-4"></i>
                                        <span>39,000 EGP</span>
                                    </p>
                                    <p class="flex items-center justify-between">
                                        <span>TradyB Store: 900$</span>
                                        <i data-lucide="arrow-right-left" class="w-3 h-3 md:w-4 md:h-4"></i>
                                        <span>45,000 EGP</span>
                                    </p>
                                </div>
                            </div>
                        </div>
                        <!-- Product Card -->
                        <div class="swiper-slide" onclick="window.location.href='{{ url('/product') }}'">
                            <div class="p-3 md:p-5 bg-gray-50 rounded-xl dark:bg-gray-800 md:hover:cursor-pointer">
                                <div
                                    class="flex items-center justify-center h-24 md:h-32 mb-2 font-semibold text-gray-500 bg-gray-200 rounded-lg dark:bg-gray-700 dark:text-gray-400">
                                    THE IMAGE
                                </div>
                                <h3
                                    class="mb-1 font-semibold text-gray-800 truncate dark:text-white text-sm md:text-lg">
                                    Product Name One
                                </h3>
                                <div class="flex items-center mb-2">
                                    <i data-lucide="star"
                                        class="w-4 h-4 md:w-5 md:h-5 text-yellow-500 fill-current"></i>
                                    <i data-lucide="star"
                                        class="w-4 h-4 md:w-5 md:h-5 text-yellow-500 fill-current"></i>
                                    <i data-lucide="star"
                                        class="w-4 h-4 md:w-5 md:h-5 text-yellow-500 fill-current"></i>
                                    <i data-lucide="star"
                                        class="w-4 h-4 md:w-5 md:h-5 text-gray-300 fill-current dark:text-gray-600"></i>
                                    <i data-lucide="star"
                                        class="w-4 h-4 md:w-5 md:h-5 text-gray-300 fill-current dark:text-gray-600"></i>
                                </div>
                                <div class="text-xxs md:text-sm text-gray-600 dark:text-gray-400 space-y-1">
                                    <p class="flex items-center justify-between">
                                        <span>Factory: 780$</span>
                                        <i data-lucide="arrow-right-left" class="w-3 h-3 md:w-4 md:h-4"></i>
                                        <span>39,000 EGP</span>
                                    </p>
                                    <p class="flex items-center justify-between">
                                        <span>TradyB Store: 900$</span>
                                        <i data-lucide="arrow-right-left" class="w-3 h-3 md:w-4 md:h-4"></i>
                                        <span>45,000 EGP</span>
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Product Card -->
                        <div class="swiper-slide" onclick="window.location.href='{{ url('/product') }}'">
                            <div class="p-3 md:p-5 bg-gray-50 rounded-xl dark:bg-gray-800 md:hover:cursor-pointer">
                                <div
                                    class="flex items-center justify-center h-24 md:h-32 mb-2 font-semibold text-gray-500 bg-gray-200 rounded-lg dark:bg-gray-700 dark:text-gray-400">
                                    THE IMAGE
                                </div>
                                <h3
                                    class="mb-1 font-semibold text-gray-800 truncate dark:text-white text-sm md:text-lg">
                                    Product Name One
                                </h3>
                                <div class="flex items-center mb-2">
                                    <i data-lucide="star"
                                        class="w-4 h-4 md:w-5 md:h-5 text-yellow-500 fill-current"></i>
                                    <i data-lucide="star"
                                        class="w-4 h-4 md:w-5 md:h-5 text-yellow-500 fill-current"></i>
                                    <i data-lucide="star"
                                        class="w-4 h-4 md:w-5 md:h-5 text-yellow-500 fill-current"></i>
                                    <i data-lucide="star"
                                        class="w-4 h-4 md:w-5 md:h-5 text-gray-300 fill-current dark:text-gray-600"></i>
                                    <i data-lucide="star"
                                        class="w-4 h-4 md:w-5 md:h-5 text-gray-300 fill-current dark:text-gray-600"></i>
                                </div>
                                <div class="text-xxs md:text-sm text-gray-600 dark:text-gray-400 space-y-1">
                                    <p class="flex items-center justify-between">
                                        <span>Factory: 780$</span>
                                        <i data-lucide="arrow-right-left" class="w-3 h-3 md:w-4 md:h-4"></i>
                                        <span>39,000 EGP</span>
                                    </p>
                                    <p class="flex items-center justify-between">
                                        <span>TradyB Store: 900$</span>
                                        <i data-lucide="arrow-right-left" class="w-3 h-3 md:w-4 md:h-4"></i>
                                        <span>45,000 EGP</span>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            </div>
        </main>

        <!-- Mobile Bottom Navigation Bar -->
        <footer
            class="fixed bottom-0 left-0 right-0 md:hidden max-w-[420px] mx-auto bg-white border-t border-gray-200 z-10 dark:bg-gray-800 dark:border-gray-700">
            <div class="flex items-center py-3">
                <a href="{{ url('/notifications') }}" class="flex flex-col items-center w-1/5 gap-1 text-gray-500 dark:text-gray-400">
                    <i data-lucide="bell" class="w-6 h-6"></i><span class="text-xs">Notifications</span>
                </a>
                <a href="{{ url('/orders') }}" class="flex flex-col items-center w-1/5 gap-1 text-gray-500 dark:text-gray-400">
                    <i data-lucide="clipboard-list" class="w-6 h-6"></i><span class="text-xs">Orders</span>
                </a>
                <a href="{{ url('/') }}" class="flex flex-col items-center w-1/5 gap-1 text-gray-500 dark:text-gray-400">
                    <i data-lucide="home" class="w-6 h-6"></i><span class="text-xs">Home</span>
                </a>
                <a href="{{ url('/messages') }}" class="flex flex-col items-center w-1/5 gap-1 text-gray-500 dark:text-gray-400">
                    <i data-lucide="message-square" class="w-6 h-6"></i><span class="text-xs">Messages</span>
                </a>
                <a href="#" id="role-panel-link-mobile" class="hidden flex-col items-center w-1/5 gap-1 text-gray-500 dark:text-gray-400">
                    <i data-lucide="layout-dashboard" class="w-6 h-6"></i><span class="text-xs">Panel</span>
                </a>
            </div>
        </footer>

        <!-- Comments Overlay -->
        <div id="comments-overlay" class="fixed inset-0 bg-black bg-opacity-50 z-20 hidden md:left-64"></div>

        <!-- Comments Panel -->
        <div id="comments-panel"
            class="fixed bottom-0 right-0 md:right-auto md:left-1/2 md:-translate-x-[40%] max-w-[420px] md:max-w-[80%] md:w-[60%] h-[85vh] md:h-[70vh] bg-white dark:bg-gray-800 rounded-t-2xl shadow-lg z-40 transform translate-y-full transition-transform duration-300 ease-in-out flex flex-col">
            <div
                class="p-4 border-b border-gray-200 dark:border-gray-700 flex justify-between items-center flex-shrink-0">
                <h2 class="text-lg font-bold dark:text-white">Comments (<span id="comments-count">0</span>)</h2>
                <button id="close-comments-btn"><i data-lucide="x"
                        class="w-6 h-6 text-gray-500 dark:text-gray-400"></i></button>
            </div>
            <div class="p-4 overflow-y-auto flex-grow" id="comments-list">
                <div class="text-center text-gray-500 py-8">
                    <i data-lucide="message-circle" class="w-12 h-12 mx-auto mb-2 text-gray-300"></i>
                    <p>No comments yet. Be the first!</p>
                </div>
            </div>
            <div class="p-4 border-t border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 flex-shrink-0">
                <form id="comment-form" class="flex items-center gap-2">
                    <input type="text" name="comment" placeholder="Write a comment..."
                        class="w-full bg-gray-100 dark:bg-gray-700 border-none rounded-full px-4 py-2 focus:ring-2 focus:ring-red-500 dark:text-white">
                    <button type="submit" class="rounded-full"><i data-lucide="send" class="w-6 h-6 text-rose-400"></i></button>
                </form>
            </div>
        </div>

        <!-- Orders panel -->
        <div id="order-overlay" class="fixed inset-0 bg-black bg-opacity-50 z-20 hidden md:left-64"></div>
        <div id="order-panel"
            class="fixed bottom-0 right-0 md:right-auto md:left-1/2 md:-translate-x-[40%] w-full md:max-w-[80%] md:w-[60%] h-auto bg-white dark:bg-gray-800 rounded-t-2xl shadow-lg z-40 transform translate-y-full transition-transform duration-300 ease-in-out flex flex-col">
            <div
                class="p-4 border-b border-gray-200 dark:border-gray-700 flex justify-between items-center flex-shrink-0">
                <h2 class="text-lg font-bold dark:text-white">Select Your Options</h2>
                <button id="close-order-btn"><i data-lucide="x"
                        class="w-6 h-6 text-gray-500 dark:text-gray-400"></i></button>
            </div>

            <div class="p-6 overflow-y-auto space-y-6">
                <div id="order-options-popup" class="space-y-5"></div>

                <div>
                    <label for="quantity-input"
                        class="text-base font-semibold dark:text-white mb-2 block">Quantity</label>
                    <div class="flex items-center justify-between gap-4">
                        <div class="flex items-center border border-gray-200 dark:border-gray-700 rounded-lg overflow-hidden">
                            <button type="button" id="quantity-minus" class="px-4 py-2 text-gray-700 dark:text-gray-200 bg-gray-100 dark:bg-gray-700">-</button>
                            <input id="quantity-input" type="number" min="1" value="1"
                                class="w-24 p-2 text-center bg-white dark:bg-gray-800 text-gray-800 dark:text-gray-200 border-x border-gray-200 dark:border-gray-700">
                            <button type="button" id="quantity-plus" class="px-4 py-2 text-gray-700 dark:text-gray-200 bg-gray-100 dark:bg-gray-700">+</button>
                        </div>
                        <div class="text-right">
                            <p id="popup-min-order" class="text-sm text-gray-500 dark:text-gray-400">Min. Order: 1 unit</p>
                            <p id="popup-stock" class="text-sm text-gray-500 dark:text-gray-400">In Stock: 0 units</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="p-4 border-t border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 flex-shrink-0">
                <button
                    class="addtocartbtn w-full px-8 py-3 text-lg font-bold text-white bg-gradient-to-r from-[#F6416C] via-rose-500 to-orange-400 rounded-lg shadow-md hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200">
                    <span id="popup-order-button-label">Add to Cart</span>
                </button>
            </div>
        </div>




        <!-- Toast Notification -->
        <div id="toast"
            class="fixed bottom-20 left-1/2 -translate-x-1/2 bg-gradient-to-r from-[#F6416C] to-orange-300 text-white text-sm font-semibold px-4 py-2 rounded-full opacity-0 pointer-events-none transition-opacity duration-300 z-50">
            Added to cart ✅
        </div>

        <div id="auth-modal" class="fixed inset-0 bg-black/50 z-50 hidden flex items-center justify-center p-4">
            <div class="bg-white dark:bg-gray-800 rounded-2xl w-full max-w-md p-6 relative">
                <button onclick="hideAuthModal()" class="absolute top-4 right-4 text-gray-400 hover:text-gray-600 dark:hover:text-gray-200">
                    <i data-lucide="x" class="w-6 h-6"></i>
                </button>
                <h2 class="text-2xl font-bold text-gray-800 dark:text-white mb-5">Account</h2>
                <p id="auth-error" class="hidden mb-4 p-3 rounded-lg bg-red-100 text-red-700 text-sm"></p>

                <form id="login-form" onsubmit="handleLogin(event)" class="space-y-4">
                    <input name="email" type="email" placeholder="Email" required
                        class="w-full p-3 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-800 dark:text-gray-200">
                    <input name="password" type="password" placeholder="Password" required
                        class="w-full p-3 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-800 dark:text-gray-200">
                    <button type="submit" class="w-full p-3 bg-[#174B3C] text-white rounded-lg font-semibold">Login</button>
                    <p class="text-sm text-center text-gray-500 dark:text-gray-400">
                        New here?
                        <button type="button" onclick="toggleAuthForm('register')" class="text-[#174B3C] hover:underline">Create account</button>
                    </p>
                </form>

                <form id="register-form" onsubmit="handleRegister(event)" class="hidden space-y-4">
                    <input name="name" type="text" placeholder="Name" required
                        class="w-full p-3 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-800 dark:text-gray-200">
                    <input name="email" type="email" placeholder="Email" required
                        class="w-full p-3 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-800 dark:text-gray-200">
                    <input name="password" type="password" placeholder="Password" required
                        class="w-full p-3 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-800 dark:text-gray-200">
                    <input name="password_confirmation" type="password" placeholder="Confirm password" required
                        class="w-full p-3 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-800 dark:text-gray-200">
                    <button type="submit" class="w-full p-3 bg-[#174B3C] text-white rounded-lg font-semibold">Register</button>
                    <p class="text-sm text-center text-gray-500 dark:text-gray-400">
                        Already have an account?
                        <button type="button" onclick="toggleAuthForm('login')" class="text-[#174B3C] hover:underline">Login</button>
                    </p>
                </form>
            </div>
        </div>

        <div id="gallery-lightbox" class="fixed inset-0 z-[70] hidden items-center justify-center bg-black/90 p-4">
            <button type="button" id="gallery-lightbox-close"
                class="absolute top-4 right-4 z-10 p-3 rounded-full bg-white/10 text-white hover:bg-white/20 transition-colors"
                aria-label="Close image viewer">
                <i data-lucide="x" class="w-6 h-6"></i>
            </button>
            <button type="button" id="gallery-lightbox-prev"
                class="absolute left-3 md:left-8 top-1/2 -translate-y-1/2 z-10 p-3 rounded-full bg-white/10 text-white hover:bg-white/20 transition-colors"
                aria-label="Previous image">
                <i data-lucide="chevron-left" class="w-7 h-7"></i>
            </button>
            <div class="w-full h-full flex flex-col items-center justify-center gap-4">
                <img id="gallery-lightbox-image" src="" alt="Product image"
                    class="max-w-full max-h-[82vh] object-contain rounded-lg shadow-2xl">
                <p id="gallery-lightbox-counter" class="text-sm font-semibold text-white/80"></p>
            </div>
            <button type="button" id="gallery-lightbox-next"
                class="absolute right-3 md:right-8 top-1/2 -translate-y-1/2 z-10 p-3 rounded-full bg-white/10 text-white hover:bg-white/20 transition-colors"
                aria-label="Next image">
                <i data-lucide="chevron-right" class="w-7 h-7"></i>
            </button>
        </div>

    </div>

    <script type="text/plain" id="legacy-product-details-script">
        // Dark Mode Logic
        const darkModeToggle = document.getElementById('dark-mode-toggle');
        const html = document.documentElement;

        if (localStorage.getItem('darkMode') === 'enabled') {
            html.classList.add('dark');
            darkModeToggle.checked = true;
        }

        darkModeToggle.addEventListener('change', () => {
            if (darkModeToggle.checked) {
                html.classList.add('dark');
                localStorage.setItem('darkMode', 'enabled');
            } else {
                html.classList.remove('dark');
                localStorage.setItem('darkMode', 'disabled');
            }
        });

        // Initialize Lucide Icons
        lucide.createIcons();

        // Initialize Swipers
        new Swiper('.images-swiper', {
            slidesPerView: 2.8,
            spaceBetween: 8,
            freeMode: true,
            breakpoints: {
                768: {
                    slidesPerView: 4,
                    spaceBetween: 12,
                },
                1024: {
                    slidesPerView: 5,
                    spaceBetween: 16,
                },
            },
        });
        // Initialize Swipers
        new Swiper('.prices-swiper', {
            slidesPerView: 1.7,
            spaceBetween: 8,
            freeMode: true,
            breakpoints: {
                768: {
                    slidesPerView: 2.1,
                    spaceBetween: 12,
                },
                1024: {
                    slidesPerView: 3.1,
                    spaceBetween: 16,
                },
            },
        });
        // Initialize Swipers
        new Swiper('.similar-swiper', {
            slidesPerView: 2.2,
            spaceBetween: 8,
            freeMode: true,
            breakpoints: {
                768: {
                    slidesPerView: 3.2,
                    spaceBetween: 12,
                },
                1024: {
                    slidesPerView: 4.2,
                    spaceBetween: 16,
                },
            },
        });

        // Quantity Selector Logic - Handle multiple instances
        document.querySelectorAll('.minus-btn').forEach(btn => {
            btn.addEventListener('click', function () {
                const input = this.parentElement.querySelector('.quantity-input');
                let currentValue = parseInt(input.value);
                if (currentValue > 1) {
                    input.value = currentValue - 1;
                }
            });
        });

        document.querySelectorAll('.plus-btn').forEach(btn => {
            btn.addEventListener('click', function () {
                const input = this.parentElement.querySelector('.quantity-input');
                let currentValue = parseInt(input.value);
                input.value = currentValue + 1;
            });
        });

        // Factory Info Toggle
        document.querySelectorAll('.factory-info-btn').forEach(btn => {
            btn.addEventListener('click', function () {
                const content = document.getElementById('factory-info-content');
                const text = this.querySelector('.info-text');
                const icon = this.querySelector('.info-icon');

                if (content.style.maxHeight && content.style.maxHeight !== "0px") {
                    content.style.maxHeight = "0px";
                    text.textContent = 'More info';
                    icon.style.transform = 'rotate(0deg)';
                } else {
                    content.style.maxHeight = content.scrollHeight + "px";
                    text.textContent = 'Less info';
                    icon.style.transform = 'rotate(180deg)';
                }
            });
        });

        // Comments Panel Logic
        const commentBtn = document.getElementById('comment-btn');
        const commentsPanel = document.getElementById('comments-panel');
        const closeCommentsBtn = document.getElementById('close-comments-btn');
        const commentsOverlay = document.getElementById('comments-overlay');
        const commentForm = document.getElementById('comment-form');

        const openComments = async () => {
            commentsOverlay.classList.remove('hidden');
            commentsPanel.classList.remove('translate-y-full');
            commentsPanel.classList.remove('md:translate-x-full');
            document.body.style.overflow = 'hidden';
            await loadComments();
        };

        const closeComments = () => {
            commentsOverlay.classList.add('hidden');
            commentsPanel.classList.add('translate-y-full');
            commentsPanel.classList.add('md:translate-x-full');
            document.body.style.overflow = '';
        };

        if (commentBtn) {
            commentBtn.addEventListener('click', openComments);
        }
        if (closeCommentsBtn) {
            closeCommentsBtn.addEventListener('click', closeComments);
        }
        if (commentsOverlay) {
            commentsOverlay.addEventListener('click', closeComments);
        }

        async function loadComments() {
            if (!currentProduct) return;
            
            try {
                const data = await api.getProductComments(currentProduct.id);
                const comments = data.data || [];
                const commentsCountEl = document.getElementById('comments-count');
                const commentsListEl = document.getElementById('comments-list');
                
                if (commentsCountEl) {
                    commentsCountEl.textContent = data.total || comments.length;
                }
                
                if (comments.length === 0) {
                    commentsListEl.innerHTML = `
                        <div class="text-center text-gray-500 py-8">
                            <i data-lucide="message-circle" class="w-12 h-12 mx-auto mb-2 text-gray-300"></i>
                            <p>No comments yet. Be the first!</p>
                        </div>
                    `;
                } else {
                    commentsListEl.innerHTML = comments.map(comment => `
                        <div class="flex items-start gap-3 mb-4">
                            <div class="w-10 h-10 rounded-full bg-gradient-to-br from-rose-400 to-orange-300 flex items-center justify-center text-sm font-bold text-white">
                                ${comment.user?.name?.charAt(0).toUpperCase() || 'U'}
                            </div>
                            <div class="flex-1">
                                <div class="bg-gray-100 dark:bg-gray-700 rounded-xl p-3">
                                    <p class="font-semibold text-sm dark:text-white">${comment.user?.name || 'User'}</p>
                                    <p class="text-sm text-gray-700 dark:text-gray-300">${comment.content}</p>
                                </div>
                                <div class="text-xs text-gray-500 dark:text-gray-400 mt-1 pl-3 flex items-center gap-2">
                                    <span>${formatTimeAgo(comment.created_at)}</span>
                                    ${comment.user_id === api.user?.id ? `<button onclick="deleteComment(${comment.id})" class="text-red-500 hover:underline">Delete</button>` : ''}
                                </div>
                            </div>
                        </div>
                    `).join('');
                }
                lucide.createIcons();
            } catch (err) {
                console.error('Failed to load comments:', err);
            }
        }

        function formatTimeAgo(dateString) {
            const date = new Date(dateString);
            const now = new Date();
            const seconds = Math.floor((now - date) / 1000);
            
            if (seconds < 60) return 'Just now';
            if (seconds < 3600) return `${Math.floor(seconds / 60)} min ago`;
            if (seconds < 86400) return `${Math.floor(seconds / 3600)} hours ago`;
            if (seconds < 604800) return `${Math.floor(seconds / 86400)} days ago`;
            return date.toLocaleDateString();
        }

        if (commentForm) {
            commentForm.addEventListener('submit', async (e) => {
                e.preventDefault();
                if (!api.isAuthenticated()) {
                    showAuthModal();
                    return;
                }
                
                const input = commentForm.querySelector('input[name="comment"]');
                const content = input.value.trim();
                if (!content) return;
                
                try {
                    await api.addComment(currentProduct.id, content);
                    input.value = '';
                    await loadComments();
                    loadReactions();
                    showToast('Comment added!');
                } catch (err) {
                    showToast('Failed to add comment');
                }
            });
        }

        async function deleteComment(commentId) {
            if (!confirm('Delete this comment?')) return;
            
            try {
                await api.deleteComment(currentProduct.id, commentId);
                await loadComments();
                loadReactions();
                showToast('Comment deleted');
            } catch (err) {
                showToast('Failed to delete comment');
            }
        }





        // Order Panel Logic
        const orderBtn = document.getElementById('open-order-panel-btn');
        const orderPanel = document.getElementById('order-panel');
        const closeOrderBtn = document.getElementById('close-order-btn');
        const orderOverlay = document.getElementById('order-overlay');

        const openOrderPanel = () => {
            orderOverlay.classList.remove('hidden');
            orderPanel.classList.remove('translate-y-full');
            document.body.style.overflow = 'hidden';
            // Re-initialize icons if any were added dynamically (good practice)
            lucide.createIcons();
        };

        const closeOrderPanel = () => {
            orderPanel.classList.add('translate-y-full');
            orderOverlay.classList.add('hidden');
            document.body.style.overflow = '';
        };

        if (orderBtn) {
            orderBtn.addEventListener('click', openOrderPanel);
        }
        if (closeOrderBtn) {
            closeOrderBtn.addEventListener('click', closeOrderPanel);
        }
        if (orderOverlay) {
            orderOverlay.addEventListener('click', closeOrderPanel);
        }

        // Generic function for selecting options inside the popup
        function setupOptionSelection(containerId, nameId, dataAttribute) {
            const optionsContainer = document.getElementById(containerId);
            if (!optionsContainer) return;

            const optionBtns = optionsContainer.querySelectorAll('.option-btn');
            const nameSpan = document.getElementById(nameId);

            optionBtns.forEach(btn => {
                btn.addEventListener('click', () => {
                    const selectedValue = btn.dataset[dataAttribute];

                    // Remove border from all buttons in this group
                    optionBtns.forEach(b => {
                        b.classList.remove('border-rose-300');
                        b.classList.add('border-transparent');
                    });

                    // Add border to the clicked button
                    btn.classList.add('border-rose-300');
                    btn.classList.remove('border-transparent');

                    if (nameSpan) {
                        nameSpan.textContent = selectedValue;
                    }
                });
            });
        }

        // Activate option selection for the order panel
        setupOptionSelection('color-options-popup', 'color-name-popup', 'color');
        setupOptionSelection('size-options-popup', 'size-name-popup', 'size');



        // Ordering Options Modal
        // Add to Cart Logic - handled by handleAddToCart in DOMContentLoaded

        // --- START: Added Modal JS ---

        // --- Delete Confirmation Modal Logic ---
        const deleteModal = document.getElementById('delete-confirm-modal');
        const deleteModalContent = document.getElementById('delete-confirm-modal-content');
        const confirmDeleteBtn = document.getElementById('confirm-delete-btn');
        const cancelDeleteBtn = document.getElementById('cancel-delete-btn');

        function openDeleteModal() {
            deleteModal.classList.remove('hidden');
            requestAnimationFrame(() => {
                deleteModalContent.style.transform = 'scale(1)';
                deleteModalContent.style.opacity = '1';
            });
            lucide.createIcons();
        }

        function closeDeleteModal() {
            deleteModalContent.style.transform = 'scale(0.95)';
            deleteModalContent.style.opacity = '0';
            setTimeout(() => {
                deleteModal.classList.add('hidden');
            }, 200);
        }

        if(confirmDeleteBtn) {
            confirmDeleteBtn.addEventListener('click', () => {
                console.log("Product deletion confirmed.");
                // In a real app, you would redirect or delete from a database
                alert("Product would be deleted now.");
                closeDeleteModal();
                closeEditProductModal(); // Close the edit modal too
            });
        }

        if(cancelDeleteBtn) {
            cancelDeleteBtn.addEventListener('click', closeDeleteModal);
        }

        if(deleteModal) {
            deleteModal.addEventListener('click', (e) => {
                if (e.target === deleteModal) {
                    closeDeleteModal();
                }
            });
        }

        // --- Edit Product Modal Logic ---
        const editProductModal = document.getElementById('edit-product-modal');
        const editProductModalContent = document.getElementById('edit-product-modal-content');
        const closeEditProductModalBtn = document.getElementById('close-edit-product-modal');
        const editProductForm = document.getElementById('edit-product-form');
        const editSuccessMsg = document.getElementById('edit-product-success-msg');
        const deleteFromEditModalBtn = document.getElementById('delete-from-edit-modal-btn');
        const openEditModalBtn = document.getElementById('open-edit-product-btn'); // The header icon

        // Modal fields
        const editProductId = document.getElementById('edit-product-id');
        const editProductImage = document.getElementById('edit-product-image');
        const editProductName = document.getElementById('edit-product-name');
        const editProductPrice = document.getElementById('edit-product-price');
        const editProductFactory = document.getElementById('edit-product-factory');
        const editProductDescription = document.getElementById('edit-product-description');
        const editProductImageUpload = document.getElementById('edit-product-image-upload');


        // Main page elements to update
        const mainProductName = document.getElementById('main-product-name');
        const mainProductDescription = document.getElementById('main-product-description');
        const mainProductImage = document.getElementById('main-product-image');


        function openEditProductModal() {
            // 1. Populate modal from page content
            editProductId.textContent = "#P-DETAIL"; // Placeholder ID
            editProductImage.src = mainProductImage.src;
            editProductName.value = mainProductName.textContent.trim();
            editProductPrice.value = "900"; // Placeholder price, user needs to fill
            editProductFactory.value = "Factory Name"; // Placeholder
            editProductDescription.value = mainProductDescription.textContent.trim();
            
            // 2. Reset success message
            editSuccessMsg.classList.add('hidden');

            // 3. Open modal
            editProductModal.classList.remove('hidden');
            requestAnimationFrame(() => {
                editProductModalContent.style.transform = 'scale(1)';
                editProductModalContent.style.opacity = '1';
            });
            lucide.createIcons();
        }

        function closeEditProductModal() {
            if (editProductModal) {
                editProductModalContent.style.transform = 'scale(0.95)';
                editProductModalContent.style.opacity = '0';
                setTimeout(() => {
                    editProductModal.classList.add('hidden');
                }, 200);
            }
        }

        if(openEditModalBtn) {
            openEditModalBtn.addEventListener('click', openEditProductModal);
        }

        if(closeEditProductModalBtn) {
            closeEditProductModalBtn.addEventListener('click', closeEditProductModal);
        }
        if(editProductModal) {
            editProductModal.addEventListener('click', (e) => {
                if (e.target === editProductModal) {
                    closeEditProductModal();
                }
            });
        }

        // Handle Image Upload Preview
        if(editProductImageUpload) {
            editProductImageUpload.addEventListener('change', (event) => {
                const file = event.target.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = (e) => {
                        editProductImage.src = e.target.result;
                    };
                    reader.readAsDataURL(file);
                }
            });
        }

        // Handle Save
        if(editProductForm) {
            editProductForm.addEventListener('submit', (e) => {
                e.preventDefault();
                
                // 1. Get new values
                const newName = editProductName.value;
                const newDescription = editProductDescription.value;
                const newImageSrc = editProductImage.src;
                // ... (get other values as needed)
                
                // 2. Update the visible text on the main page
                mainProductName.textContent = newName;
                mainProductDescription.textContent = newDescription;
                mainProductImage.src = newImageSrc;
                
                // 4. Show success message
                editSuccessMsg.classList.remove('hidden');
                
                // 5. Close modal after 1.5 seconds
                setTimeout(() => {
                    closeEditProductModal();
                }, 1500);
            });
        }

        // Handle Delete from inside Edit Modal
        if(deleteFromEditModalBtn) {
            deleteFromEditModalBtn.addEventListener('click', () => {
                openDeleteModal(); // Open the delete confirmation
            });
        }
        // --- END: Added Modal JS ---

        let currentProduct = null;
        let currentPriceType = 'supplier';
        let selectedTierId = null;

        async function loadProductFromAPI() {
            const urlParams = new URLSearchParams(window.location.search);
            const productId = urlParams.get('id');
            const priceTypeFromUrl = urlParams.get('price_type');
            
            if (!productId) {
                console.log('No product ID in URL');
                return;
            }
            
            try {
                const product = await api.getProduct(productId);
                currentProduct = product;
                console.log('Product loaded:', product);
                
                // Use price type from URL if provided, otherwise use product's default
                if (priceTypeFromUrl) {
                    currentPriceType = priceTypeFromUrl;
                } else {
                    currentPriceType = product.price_type || 'supplier';
                }
                
                renderProductData(product);
                
                // Get pricing tiers from the API response
                const tiers = product.all_pricing_tiers || product.pricing_tiers || [];
                console.log('Pricing tiers:', tiers);
                renderPricingTiers(tiers);
                
                // Load reactions after product is loaded
                loadReactions();
                
                // Initialize swiper after tiers are rendered
                setTimeout(() => {
                    if (window.pricesSwiper) {
                        window.pricesSwiper.destroy();
                    }
                    window.pricesSwiper = new Swiper('.prices-swiper', {
                        slidesPerView: 1.7,
                        spaceBetween: 8,
                        freeMode: true,
                        breakpoints: {
                            768: {
                                slidesPerView: 2.1,
                                spaceBetween: 12,
                            },
                            1024: {
                                slidesPerView: 3.1,
                                spaceBetween: 16,
                            },
                        },
                    });
                }, 100);
            } catch (error) {
                console.error('Could not load product from API:', error);
            }
        }

        function renderProductData(product) {
            const mainProductName = document.getElementById('main-product-name');
            const mainProductDescription = document.getElementById('main-product-description');
            const mainProductImage = document.getElementById('main-product-image');
            
            if (mainProductName) mainProductName.textContent = product.name;
            if (mainProductDescription) mainProductDescription.textContent = product.description || 'No description available';
            if (mainProductImage && product.image) {
                mainProductImage.src = product.image;
            }

            const galleryThumbs = document.getElementById('product-gallery-thumbs');
            if (galleryThumbs) {
                const images = [product.image, ...(product.images || [])].filter(Boolean);
                galleryThumbs.innerHTML = images.map((image, index) => `
                    <button type="button" onclick="document.getElementById('main-product-image').src='${image}'" class="aspect-square rounded-lg overflow-hidden border ${index === 0 ? 'border-rose-400' : 'border-gray-200 dark:border-gray-700'}">
                        <img src="${image}" alt="Product image" class="w-full h-full object-cover">
                    </button>
                `).join('');
            }
            
            document.title = `${product.name} - TradyB`;
        }

        function renderPricingTiers(tiers) {
            const container = document.getElementById('pricing-tiers-container');
            if (!container) return;

            // If no tiers, show message
            if (!tiers || tiers.length === 0) {
                container.innerHTML = `
                    <div class="swiper-slide bg-gray-100 dark:bg-gray-800 rounded-lg p-4 flex items-center justify-center min-h-[120px]">
                        <p class="text-gray-500 dark:text-gray-400">No pricing tiers available</p>
                    </div>`;
                return;
            }

            const priceType = currentPriceType || 'supplier';

            container.innerHTML = tiers.map((tier, index) => {
                const factoryPrice = parseFloat(tier.factory_price_usd) || 0;
                const sellerPrice = parseFloat(tier.seller_price_usd) || 0;
                const isSelected = index === 0 ? 'border-2 border-rose-500' : '';
                
                let priceLabel, displayPrice;
                if (priceType === 'factory') {
                    priceLabel = 'Factory';
                    displayPrice = factoryPrice;
                } else if (priceType === 'supplier') {
                    priceLabel = 'TradyB Store';
                    displayPrice = sellerPrice || factoryPrice;
                } else {
                    // 'both' - show both prices
                    priceLabel = 'Price';
                    displayPrice = sellerPrice || factoryPrice;
                }
                const priceParts = window.TradyCurrency.priceParts(displayPrice);
                
                const minQuantity = Number(tier.min_qty || tier.moq || 1);
                const maxQuantity = tier.max_qty ? Number(tier.max_qty) : null;
                const quantityRange = maxQuantity 
                    ? `${minQuantity}-${maxQuantity} units`
                    : `${minQuantity}+ units`;
                const maxQuantityLabel = maxQuantity ? `${maxQuantity} units` : 'No limit';
                
                return `
                <div class="swiper-slide bg-gray-100 dark:bg-gray-800 rounded-lg p-4 pricing-tier cursor-pointer hover:shadow-lg transition-all ${isSelected}" 
                     data-tier-id="${tier.id}" data-moq="${tier.moq}" data-price="${displayPrice}" data-max-qty="${tier.max_qty || ''}"
                     onclick="selectTier(this, '${tier.id}', ${displayPrice})">
                    <div class="text-sm md:text-base text-gray-600 dark:text-gray-400 space-y-2">
                        <p class="flex items-center justify-between">
                            <span class="font-medium">${priceLabel}:</span>
                            <span class="font-semibold text-gray-800 dark:text-white">${priceParts.usd}</span>
                        </p>
                        ${priceParts.converted ? `
                        <p class="flex items-center justify-between">
                            <span class="font-medium">${priceParts.country.currencyCode}:</span>
                            <span class="font-semibold text-[#174B3C]">${priceParts.converted}</span>
                        </p>` : ''}
                        ${(factoryPrice && sellerPrice && factoryPrice !== sellerPrice) ? `
                        <div class="border-t border-gray-200 dark:border-gray-700 pt-2 mt-2">
                            <p class="flex items-center justify-between text-xs">
                                <span class="text-gray-500">Factory:</span>
                                <span class="text-gray-600 dark:text-gray-300">$${factoryPrice.toFixed(2)}</span>
                            </p>
                        </div>` : ''}
                    </div>
                    <div class="mt-3 pt-3 border-t border-gray-200 dark:border-gray-700 text-center">
                        <p class="text-sm md:text-base font-semibold dark:text-white">${tier.tier_label || quantityRange}</p>
                        <div class="mt-2 grid grid-cols-2 gap-2 text-xs text-gray-500 dark:text-gray-400">
                            <span class="rounded-md bg-white/70 dark:bg-gray-900/40 py-1">Min: ${minQuantity} units</span>
                            <span class="rounded-md bg-white/70 dark:bg-gray-900/40 py-1">Max: ${maxQuantityLabel}</span>
                        </div>
                    </div>
                </div>`;
            }).join('');

            // Select first tier by default
            if (tiers.length > 0) {
                selectedTierId = tiers[0].id;
                // Update quantity min based on first tier's MOQ
                const moqInput = document.getElementById('quantity-input');
                if (moqInput) {
                    moqInput.min = tiers[0].moq;
                    moqInput.value = Math.max(1, tiers[0].moq);
                }
            }

            // Update swiper if exists
            if (window.pricesSwiper) {
                window.pricesSwiper.update();
            } else {
                // Initialize swiper if not already done
                window.pricesSwiper = new Swiper('.prices-swiper', {
                    slidesPerView: 1.7,
                    spaceBetween: 8,
                    freeMode: true,
                    breakpoints: {
                        768: {
                            slidesPerView: 2.1,
                            spaceBetween: 12,
                        },
                        1024: {
                            slidesPerView: 3.1,
                            spaceBetween: 16,
                        },
                    },
                });
            }
        }

        function selectTier(element, tierId, price) {
            // Remove selection from all tiers
            document.querySelectorAll('.pricing-tier').forEach(t => {
                t.classList.remove('border-2', 'border-rose-500');
            });
            
            // Add selection to clicked tier
            element.classList.add('border-2', 'border-rose-500');
            selectedTierId = tierId;
            
            // Find the tier data
            const tiers = currentProduct?.all_pricing_tiers || currentProduct?.pricing_tiers || [];
            const selectedTier = tiers.find(t => t.id == tierId);
            
            if (selectedTier) {
                // Update quantity input min based on tier's MOQ
                const quantityInput = document.getElementById('quantity-input');
                if (quantityInput) {
                    quantityInput.min = selectedTier.moq;
                    if (parseInt(quantityInput.value) < selectedTier.moq) {
                        quantityInput.value = selectedTier.moq;
                    }
                }
            }
        }

        async function handleAddToCart() {
            if (!currentProduct) return;

            if (!api.isAuthenticated()) {
                showAuthModal();
                return;
            }

            const quantityInput = document.getElementById('quantity-input');
            const quantity = parseInt(quantityInput?.value || 1);

            if (!quantity || quantity < 1) {
                showToast('Please enter a valid quantity');
                return;
            }

            // Frontend MOQ validation
            const tiers = currentProduct.all_pricing_tiers || currentProduct.pricing_tiers || [];
            const selectedTier = tiers.find(t => t.id === selectedTierId);
            if (selectedTier && quantity < selectedTier.moq) {
                showToast(`Minimum order quantity is ${selectedTier.moq} units for this tier`);
                return;
            }

            try {
                // Get current price type from radio buttons
                const priceTypeRadio = document.querySelector('input[name="price-type"]:checked');
                const priceType = priceTypeRadio ? priceTypeRadio.value : currentPriceType;
                
                await api.addToCart(currentProduct.id, quantity, priceType, selectedTierId);
                
                // Close the order panel
                if (typeof closeOrderPanel === 'function') {
                    closeOrderPanel();
                }
                
                showToast('Added to cart!');
            } catch (error) {
                showToast(error.message || 'Failed to add to cart');
            }
        }

        function showToast(message) {
            const toast = document.getElementById('toast');
            if (toast) {
                // Check if there's a span inside, otherwise update the whole element
                const messageEl = toast.querySelector('span');
                if (messageEl) {
                    messageEl.textContent = message;
                } else {
                    toast.textContent = message;
                }
                toast.classList.remove('opacity-0', 'pointer-events-none');
                toast.classList.add('opacity-100');
                setTimeout(() => {
                toast.classList.remove('opacity-100');
                toast.classList.add('opacity-0', 'pointer-events-none');
            }
        }

        // Reactions
        let userReaction = null;
        const reactionEmojis = {
            'like': '👍',
            'love': '❤️',
            'fire': '🔥',
            'clap': '👏',
            'sad': '😢'
        };

        async function loadReactions() {
            if (!currentProduct) return;
            
            try {
                const data = await api.getProductReactions(currentProduct.id);
                const reactions = data.reactions || {};
                userReaction = data.user_reaction;
                
                // Update counts in reaction picker
                const types = ['like', 'love', 'fire', 'clap', 'sad'];
                types.forEach(type => {
                    const countEl = document.getElementById(`count-${type}`);
                    if (countEl) {
                        countEl.textContent = reactions[type] || 0;
                    }
                });
                
                // Update social stats display
                const totalReactions = Object.values(reactions).reduce((a, b) => a + b, 0);
                
                // Get comments/share counts from the API
                let commentsCount = 0;
                let sharesCount = 0;
                try {
                    const statsData = await api.getProductStats(currentProduct.id);
                    commentsCount = statsData.comments_count || 0;
                    sharesCount = statsData.shares_count || 0;
                } catch (e) {
                    console.log('Could not load product stats');
                }
                
                // Update reactions count display
                const reactionsCountEl = document.getElementById('reactions-count');
                if (reactionsCountEl) {
                    reactionsCountEl.innerHTML = `<i data-lucide="thumbs-up" class="w-4 h-4"></i><span>${formatCount(totalReactions)}</span>`;
                }
                
                // Update comments count display
                const commentsCountEl = document.getElementById('comments-count-display');
                if (commentsCountEl) {
                    commentsCountEl.innerHTML = `<i data-lucide="message-circle" class="w-4 h-4"></i><span>${formatCount(commentsCount)}</span>`;
                }
                
                // Update shares count
                const sharesCountEl = document.getElementById('shares-count');
                if (sharesCountEl) {
                    sharesCountEl.innerHTML = `<i data-lucide="share-2" class="w-4 h-4"></i><span>${formatCount(sharesCount)}</span>`;
                }
                
                // Reinitialize Lucide icons
                lucide.createIcons();
                
                // Update button state
                updateReactionButton();
            } catch (err) {
                console.error('Failed to load reactions:', err);
            }
        }

        function formatCount(num) {
            if (num >= 1000000) return (num / 1000000).toFixed(1) + 'M';
            if (num >= 1000) return (num / 1000).toFixed(1) + 'K';
            return num.toString();
        }

        function updateReactionButton() {
            const btnEmoji = document.getElementById('btnEmoji');
            const btnText = document.getElementById('btnText');
            
            if (userReaction && reactionEmojis[userReaction]) {
                btnEmoji.textContent = reactionEmojis[userReaction];
                btnText.textContent = userReaction.charAt(0).toUpperCase() + userReaction.slice(1);
            } else {
                btnEmoji.textContent = '👍';
                btnText.textContent = 'Like';
            }
        }

        async function toggleReaction(type) {
            if (!api.isAuthenticated()) {
                showAuthModal();
                return;
            }
            
            try {
                const result = await api.toggleReaction(currentProduct.id, type);
                if (result.action === 'added') {
                    userReaction = type;
                } else {
                    userReaction = null;
                }
                loadReactions();
            } catch (err) {
                showToast('Failed to update reaction');
            }
        }

        async function shareProduct() {
            const url = window.location.href;
            const recordShare = async () => {
                if (!currentProduct) return;
                try {
                    const data = await api.recordProductShare(currentProduct.id, 'copy');
                    const sharesCountEl = document.getElementById('shares-count');
                    if (sharesCountEl) {
                        sharesCountEl.innerHTML = `<i data-lucide="share-2" class="w-4 h-4"></i><span>${formatCount(data.shares_count || 0)}</span>`;
                        lucide.createIcons();
                    }
                } catch (err) {
                    console.warn('Could not record share', err);
                }
            };
            
            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(url).then(() => {
                    showToast('Link copied to clipboard!');
                    recordShare();
                }).catch(() => {
                    // Fallback to prompt
                    prompt('Copy this link:', url);
                    recordShare();
                });
            } else {
                // Fallback for older browsers
                const textArea = document.createElement('textarea');
                textArea.value = url;
                textArea.style.position = 'fixed';
                textArea.style.left = '-999999px';
                document.body.appendChild(textArea);
                textArea.select();
                try {
                    document.execCommand('copy');
                    showToast('Link copied to clipboard!');
                    recordShare();
                } catch (err) {
                    showToast('Could not copy link');
                }
                document.body.removeChild(textArea);
            }
        }

        document.addEventListener('DOMContentLoaded', () => {
            loadProductFromAPI();
            updateAuthUI();

            // Add click handler for Add to Cart button
            const addToCartBtn = document.querySelector('.addtocartbtn');
            if (addToCartBtn) {
                addToCartBtn.addEventListener('click', handleAddToCart);
            }
        });

    </script>
    <script>
        (() => {
            const PLACEHOLDER_IMAGE = 'https://placehold.co/600x600/f6416c/fff?text=Product';

            let currentProduct = null;
            let currentPriceType = 'supplier';
            let selectedSupplierId = null;
            let selectedSupplierIdentityMatches = false;
            let currentSupplierAvailability = null;
            let selectedPriceAvailable = false;
            let selectedTierId = null;
            let selectedOptions = {};
            let userReaction = null;
            let currentSocialStats = { reactions: 0, comments: 0, shares: 0 };
            let imagesSwiper = null;
            let pricesSwiper = null;
            let similarSwiper = null;
            let currentGalleryImages = [];
            let activeGalleryIndex = 0;

            const reactionEmojis = {
                like: '👍',
                love: '❤️',
                fire: '🔥',
                clap: '👏',
                sad: '😢',
            };

            const reactionLabels = {
                like: 'Like',
                love: 'Love',
                fire: 'Fire',
                clap: 'Clap',
                sad: 'Sad',
            };

            const byId = (id) => document.getElementById(id);

            function escapeHtml(value) {
                return String(value ?? '').replace(/[&<>"']/g, (char) => ({
                    '&': '&amp;',
                    '<': '&lt;',
                    '>': '&gt;',
                    '"': '&quot;',
                    "'": '&#39;',
                }[char]));
            }

            function escapeAttr(value) {
                return escapeHtml(value);
            }

            function optionalNumber(value) {
                const number = Number(value);
                return Number.isFinite(number) ? number : null;
            }

            function numberOr(value, fallback = 0) {
                const number = optionalNumber(value);
                return number === null ? fallback : number;
            }

            function formatCount(value) {
                const number = Math.max(0, numberOr(value, 0));
                if (number >= 1000000) return `${(number / 1000000).toFixed(1)}M`;
                if (number >= 1000) return `${(number / 1000).toFixed(1)}K`;
                return String(number);
            }

            function formatUsd(value) {
                return window.TradyCurrency.formatUsd(value);
            }

            function formatEgp(value) {
                return window.TradyCurrency.formatConverted(value);
            }

            function convertedPriceRow(value) {
                const parts = window.TradyCurrency.priceParts(value);
                if (!parts.converted) return '';

                return `
                    <p class="flex items-center justify-between">
                        <span class="font-medium">${parts.country.currencyCode}:</span>
                        <span class="font-semibold text-[#174B3C]">${parts.converted}</span>
                    </p>
                `;
            }

            function setText(id, value) {
                const element = byId(id);
                if (element) element.textContent = value;
            }

            function uniqueValues(values) {
                return Array.from(new Set(values.filter(Boolean)));
            }

            function productImages(product) {
                let galleryImages = product?.images ?? [];
                if (typeof galleryImages === 'string') {
                    try {
                        galleryImages = JSON.parse(galleryImages);
                    } catch (error) {
                        galleryImages = [];
                    }
                }

                return uniqueValues([product?.image, ...(Array.isArray(galleryImages) ? galleryImages : [])])
                    .filter(Boolean);
            }

            function getTiers(product = currentProduct) {
                const tiers = product?.all_pricing_tiers || product?.pricing_tiers || [];
                return Array.isArray(tiers) ? tiers : [];
            }

            function getTierMoq(tier) {
                return Math.max(1, numberOr(tier?.moq ?? tier?.min_qty, 1));
            }

            function hasUsablePrice(value) {
                const price = optionalNumber(value);
                return price !== null && price > 0;
            }

            function tierPrice(tier, priceType) {
                const price = priceType === 'factory'
                    ? optionalNumber(tier?.factory_price_usd)
                    : optionalNumber(tier?.seller_price_usd);

                return price !== null && price > 0 ? price : null;
            }

            function productBasePrice(product, priceType) {
                const price = priceType === 'factory'
                    ? optionalNumber(product?.factory_price)
                    : (hasUsablePrice(product?.seller_price)
                        ? optionalNumber(product?.seller_price)
                        : product?.price_type === 'supplier' && product?.seller?.id
                            ? optionalNumber(product?.price)
                            : null);

                return price !== null && price > 0 ? price : null;
            }

            function productDisplayPrice(product, priceType) {
                const basePrice = productBasePrice(product, priceType);
                if (basePrice !== null) return basePrice;

                const firstTier = getTiers(product).find((tier) => tierPrice(tier, priceType) !== null);
                return firstTier ? tierPrice(firstTier, priceType) : 0;
            }

            function availablePriceTypes(product) {
                if (window.TradyProductOffers?.types) return window.TradyProductOffers.types(product);
                const candidates = product?.price_type === 'factory' ? ['factory'] : product?.price_type === 'supplier' ? ['supplier'] : ['factory', 'supplier'];
                return candidates.filter((type) => (type === 'factory' ? product?.factory?.id : product?.seller?.id)
                    && (productBasePrice(product, type) !== null || getTiers(product).some((tier) => tierPrice(tier, type) !== null)));
            }

            function supplierIdForType(product, priceType) {
                const supplier = priceType === 'factory' ? product?.factory : product?.seller;
                return supplier?.id == null ? null : String(supplier.id);
            }

            function offerRoute(product, priceType) {
                if (window.TradyProductOffers?.href) {
                    return window.TradyProductOffers.href(product, priceType, '{{ url('/product') }}');
                }
                const url = new URL('{{ url('/product') }}', window.location.origin);
                url.searchParams.set('id', String(product.id));
                url.searchParams.set('price_type', priceType);
                const supplierId = supplierIdForType(product, priceType);
                if (supplierId) url.searchParams.set('supplier_id', supplierId);
                return `${url.pathname}${url.search}`;
            }

            function currentOfferExists() {
                return selectedSupplierIdentityMatches
                    && availablePriceTypes(currentProduct).includes(currentPriceType);
            }

            function showSupplierSelection(product) {
                const selection = byId('supplier-selection-step');
                const details = byId('product-details-view');
                const productLabel = byId('supplier-selection-product');
                const options = byId('supplier-selection-options');
                if (!selection || !details || !options) return;

                details.hidden = true;
                selection.classList.remove('hidden');
                if (productLabel) productLabel.textContent = `Choose a supplier for ${product.name || 'this product'}. Each option shows its current ordering status.`;

                const offers = availablePriceTypes(product);
                options.innerHTML = offers.map((type) => {
                    const supplier = type === 'factory' ? product.factory : product.seller;
                    const availability = supplier?.sales_availability || {
                        state: 'unknown',
                        can_order: false,
                        label: 'Availability Unavailable',
                        message: 'Supplier availability could not be confirmed.',
                    };
                    const supplierName = type === 'factory' ? (supplier?.name || 'Factory') : 'TradyB Store';
                    const stateClass = type === 'factory' && availability.can_order === true
                        ? 'supplier-offer-status--factory-open'
                        : availability.can_order === true ? 'supplier-offer-status--open' : 'supplier-offer-status--closed';
                    const price = productDisplayPrice(product, type);
                    const priceLabel = price > 0 ? window.TradyCurrency.formatDualPrice(price) : 'Price unavailable';
                    const quantity = Math.max(1, numberOr(product.moq, 1));
                    const details = [supplier?.address, supplier?.description].filter(Boolean).map(value => String(value).trim()).find(Boolean) || (type === 'factory' ? 'Order directly from this factory.' : 'Order from TradyB Store.');

                    return `<a href="${escapeAttr(offerRoute(product, type))}" class="supplier-selection-option">
                        <span class="supplier-selection-option__top">
                            <span class="supplier-selection-option__identity">
                                <span class="supplier-selection-option__icon"><i data-lucide="${type === 'factory' ? 'factory' : 'store'}" aria-hidden="true"></i></span>
                                <span><strong>${escapeHtml(supplierName)}</strong><small>${type === 'factory' ? 'Factory offer' : 'TradyB Store offer'}</small></span>
                            </span>
                            <span class="supplier-selection-option__price">${escapeHtml(priceLabel)}</span>
                        </span>
                        <span class="supplier-offer-status ${stateClass}">${escapeHtml(availability.label || 'Availability Unavailable')}</span>
                        <span class="supplier-selection-option__message">${escapeHtml(availability.message || 'Availability could not be confirmed.')}</span>
                        <span class="supplier-selection-option__details">${escapeHtml(details)}</span>
                        <span class="supplier-selection-option__footer"><span>MOQ ${quantity.toLocaleString()} units</span><span>View this offer <i data-lucide="arrow-right" aria-hidden="true"></i></span></span>
                    </a>`;
                }).join('');

                if (window.lucide) lucide.createIcons();
            }

            function showSelectedProductDetails() {
                byId('supplier-selection-step')?.classList.add('hidden');
                const details = byId('product-details-view');
                if (details) details.hidden = false;
            }

            function persistSelectedOfferInUrl(product, priceType, supplierId) {
                const url = new URL(window.location.href);
                url.searchParams.set('id', String(product.id));
                url.searchParams.set('price_type', priceType);
                if (supplierId != null) url.searchParams.set('supplier_id', String(supplierId));
                else url.searchParams.delete('supplier_id');
                window.history.replaceState(window.history.state, '', `${url.pathname}${url.search}${url.hash}`);
            }

            function normalizeProductOptions(product) {
                let options = product?.order_options ?? [];

                if (typeof options === 'string') {
                    try {
                        options = JSON.parse(options);
                    } catch (error) {
                        options = [];
                    }
                }

                if (!Array.isArray(options) && options && typeof options === 'object') {
                    options = Object.entries(options).map(([name, values]) => ({ name, values }));
                }

                if (!Array.isArray(options)) return [];

                return options.map((option) => {
                    const name = String(option?.name ?? '').trim();
                    let values = option?.values ?? [];

                    if (typeof values === 'string') {
                        values = values.split(',').map((value) => value.trim());
                    }

                    values = Array.isArray(values)
                        ? values.map((value) => String(value).trim()).filter(Boolean)
                        : [];

                    return name && values.length ? { name, values: uniqueValues(values) } : null;
                }).filter(Boolean);
            }

            function ensureSelectedOptions() {
                const options = normalizeProductOptions(currentProduct);
                const nextSelection = {};

                options.forEach((option) => {
                    const currentValue = selectedOptions[option.name];
                    nextSelection[option.name] = option.values.includes(currentValue)
                        ? currentValue
                        : option.values[0];
                });

                selectedOptions = nextSelection;
            }

            function safeCssColor(value) {
                const color = String(value ?? '').trim();
                if (/^(#[0-9a-fA-F]{3,8}|[a-zA-Z]+|rgb\([0-9%,.\s]+\)|hsl\([0-9%,.\s]+\))$/.test(color)) {
                    return color;
                }
                return '#e5e7eb';
            }

            function initDarkMode() {
                const toggle = byId('dark-mode-toggle');
                const html = document.documentElement;

                if (localStorage.getItem('darkMode') === 'enabled') {
                    html.classList.add('dark');
                    if (toggle) toggle.checked = true;
                }

                toggle?.addEventListener('change', () => {
                    html.classList.toggle('dark', toggle.checked);
                    localStorage.setItem('darkMode', toggle.checked ? 'enabled' : 'disabled');
                });
            }

            function initSwipers() {
                if (window.Swiper && !imagesSwiper) {
                    imagesSwiper = new Swiper('.images-swiper', {
                        slidesPerView: 2.8,
                        spaceBetween: 8,
                        freeMode: true,
                        breakpoints: {
                            768: { slidesPerView: 4, spaceBetween: 12 },
                            1024: { slidesPerView: 5, spaceBetween: 16 },
                        },
                    });
                }

                if (window.Swiper && !pricesSwiper) {
                    pricesSwiper = new Swiper('.prices-swiper', {
                        slidesPerView: 1.7,
                        spaceBetween: 8,
                        freeMode: true,
                        breakpoints: {
                            768: { slidesPerView: 2.1, spaceBetween: 12 },
                            1024: { slidesPerView: 3.1, spaceBetween: 16 },
                        },
                    });
                }

                if (window.Swiper && !similarSwiper) {
                    similarSwiper = new Swiper('.similar-swiper', {
                        slidesPerView: 2.2,
                        spaceBetween: 8,
                        freeMode: true,
                        breakpoints: {
                            768: { slidesPerView: 3.2, spaceBetween: 12 },
                            1024: { slidesPerView: 4.2, spaceBetween: 16 },
                        },
                    });
                }
            }

            function refreshSwiper(swiper) {
                if (swiper) requestAnimationFrame(() => swiper.update());
            }

            function showToast(message) {
                const toast = byId('toast');
                if (!toast) return;

                const messageElement = toast.querySelector('span');
                if (messageElement) {
                    messageElement.textContent = message;
                } else {
                    toast.textContent = message;
                }

                toast.classList.remove('opacity-0', 'pointer-events-none');
                toast.classList.add('opacity-100');
                setTimeout(() => {
                    toast.classList.remove('opacity-100');
                    toast.classList.add('opacity-0', 'pointer-events-none');
                }, 2200);
            }

            function toggleAuthForm(form) {
                const loginForm = byId('login-form');
                const registerForm = byId('register-form');
                const error = byId('auth-error');

                loginForm?.classList.toggle('hidden', form === 'register');
                registerForm?.classList.toggle('hidden', form !== 'register');
                error?.classList.add('hidden');
            }

            function setSocialStats(reactionsCount, commentsCount, sharesCount) {
                const reactions = byId('reactions-count');
                const comments = byId('comments-count-display');
                const shares = byId('shares-count');
                currentSocialStats = {
                    reactions: numberOr(reactionsCount, 0),
                    comments: numberOr(commentsCount, 0),
                    shares: numberOr(sharesCount, 0),
                };

                if (reactions) {
                    reactions.innerHTML = `<i data-lucide="thumbs-up" class="w-4 h-4"></i><span>${formatCount(currentSocialStats.reactions)}</span>`;
                }
                if (comments) {
                    comments.innerHTML = `<i data-lucide="message-circle" class="w-4 h-4"></i><span>${formatCount(currentSocialStats.comments)}</span>`;
                }
                if (shares) {
                    shares.innerHTML = `<i data-lucide="share-2" class="w-4 h-4"></i><span>${formatCount(currentSocialStats.shares)}</span>`;
                }

                if (window.lucide) lucide.createIcons();
            }

            function setMainImage(image) {
                const mainImage = byId('main-product-image');
                if (mainImage) mainImage.src = image || PLACEHOLDER_IMAGE;

                document.querySelectorAll('[data-gallery-image]').forEach((button) => {
                    const selected = button.dataset.galleryImage === image;
                    button.classList.toggle('border-rose-400', selected);
                    button.classList.toggle('border-gray-200', !selected);
                    button.classList.toggle('dark:border-gray-700', !selected);
                });
            }

            function setLightboxImage(index) {
                if (!currentGalleryImages.length) currentGalleryImages = [PLACEHOLDER_IMAGE];

                activeGalleryIndex = (index + currentGalleryImages.length) % currentGalleryImages.length;
                const image = currentGalleryImages[activeGalleryIndex] || PLACEHOLDER_IMAGE;
                const imageElement = byId('gallery-lightbox-image');
                const counterElement = byId('gallery-lightbox-counter');
                const hasMultipleImages = currentGalleryImages.length > 1;

                if (imageElement) imageElement.src = image;
                if (counterElement) counterElement.textContent = `${activeGalleryIndex + 1} / ${currentGalleryImages.length}`;
                byId('gallery-lightbox-prev')?.classList.toggle('hidden', !hasMultipleImages);
                byId('gallery-lightbox-next')?.classList.toggle('hidden', !hasMultipleImages);
            }

            function openGalleryLightbox(index = 0) {
                const lightbox = byId('gallery-lightbox');
                if (!lightbox) return;

                setLightboxImage(index);
                lightbox.classList.remove('hidden');
                lightbox.classList.add('flex');
                document.body.style.overflow = 'hidden';
                if (window.lucide) lucide.createIcons();
            }

            function closeGalleryLightbox() {
                const lightbox = byId('gallery-lightbox');
                if (!lightbox) return;

                lightbox.classList.add('hidden');
                lightbox.classList.remove('flex');
                document.body.style.overflow = '';
            }

            function moveGalleryLightbox(delta) {
                setLightboxImage(activeGalleryIndex + delta);
            }

            function renderProductData(product) {
                const images = productImages(product);
                const firstImage = images[0] || PLACEHOLDER_IMAGE;
                const galleryThumbs = byId('product-gallery-thumbs');
                const gallerySwiper = byId('product-gallery-swiper');
                currentGalleryImages = images.length ? images : [PLACEHOLDER_IMAGE];
                activeGalleryIndex = 0;

                setText('main-product-name', product.name || 'Product');
                setText('main-product-description', product.description || 'No description available.');
                setText('product-reaction-score', formatCount(product.reactions_count || 0));
                setText('product-age-label', product.is_age_restricted ? '18+' : 'All ages');
                setText('product-orders-count', formatCount(product.sold_quantity || 0));
                document.title = `${product.name || 'Product'} - TradyB`;
                setMainImage(firstImage);

                if (galleryThumbs) {
                    galleryThumbs.innerHTML = images.map((image, index) => `
                        <button type="button" data-gallery-image="${escapeAttr(image)}"
                            class="aspect-square rounded-lg overflow-hidden border ${index === 0 ? 'border-rose-400' : 'border-gray-200 dark:border-gray-700'}">
                            <img src="${escapeAttr(image)}" alt="${escapeAttr(product.name || 'Product image')}" class="w-full h-full object-cover">
                        </button>
                    `).join('');
                }

                if (gallerySwiper) {
                    gallerySwiper.innerHTML = currentGalleryImages.map((image, index) => `
                        <div class="swiper-slide">
                            <button type="button" data-gallery-fullscreen data-gallery-index="${index}"
                                class="group relative h-48 md:h-64 w-full overflow-hidden rounded-lg bg-gray-200 dark:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-rose-400">
                                <img src="${escapeAttr(image)}" alt="${escapeAttr(product.name || 'Product image')}"
                                    class="h-full w-full object-cover transition-transform duration-200 group-hover:scale-105">
                                <span class="absolute bottom-2 right-2 inline-flex items-center gap-1 rounded-full bg-black/55 px-2 py-1 text-xs font-semibold text-white opacity-0 transition-opacity group-hover:opacity-100">
                                    <i data-lucide="maximize-2" class="w-3.5 h-3.5"></i>
                                    View
                                </span>
                            </button>
                        </div>
                    `).join('');
                    refreshSwiper(imagesSwiper);
                    if (window.lucide) lucide.createIcons();
                }

                setSocialStats(product.reactions_count || 0, product.comments_count || 0, product.shares_count || 0);
                updateQuantityLabels(product.moq || 1);
            }

            function setOrderingAvailable(isAvailable) {
                selectedPriceAvailable = Boolean(isAvailable);
                updatePurchaseAvailability();
            }

            function supplierForOffer(product, priceType) {
                if (priceType === currentPriceType && !selectedSupplierIdentityMatches) return null;
                return priceType === 'factory' ? product?.factory : product?.seller;
            }

            function getSupplierAvailability(supplier) {
                if (!supplier) return null;
                if (supplier.sales_availability && typeof supplier.sales_availability.can_order === 'boolean') {
                    return supplier.sales_availability;
                }
                return { state: 'unknown', can_order: false, label: 'Availability Unavailable', message: 'Supplier availability could not be confirmed.' };
            }

            function selectedOfferAvailability() {
                if (!currentOfferExists()) {
                    const supplierName = currentPriceType === 'factory' ? 'Factory' : 'TradyB Store';
                    return {
                        state: 'unavailable',
                        can_order: false,
                        label: 'Offer Unavailable',
                        message: `This selected ${supplierName} offer is no longer available.`,
                    };
                }

                return getSupplierAvailability(supplierForOffer(currentProduct, currentPriceType)) || {
                    state: 'unknown',
                    can_order: false,
                    label: 'Availability Unavailable',
                    message: 'Supplier availability could not be confirmed.',
                };
            }

            function currentOfferCanBePurchased() {
                const stock = numberOr(currentProduct?.stock, 0);
                return currentOfferExists()
                    && selectedPriceAvailable
                    && stock > 0
                    && currentSupplierAvailability?.can_order !== false;
            }

            function updatePurchaseAvailability() {
                const stock = numberOr(currentProduct?.stock, 0);
                const supplierBlocked = !currentOfferExists() || currentSupplierAvailability?.can_order === false;
                const stockBlocked = stock <= 0;
                const unavailable = supplierBlocked || stockBlocked || !selectedPriceAvailable;
                const primaryLabel = supplierBlocked
                    ? 'Ordering Unavailable'
                    : stockBlocked
                        ? 'Out of Stock'
                        : !selectedPriceAvailable
                            ? 'Pricing Unavailable'
                            : 'Add to Cart';
                const buyLabel = primaryLabel === 'Add to Cart' ? 'Buy Now' : primaryLabel;

                [byId('open-order-panel-btn'), byId('buy-now-btn'), document.querySelector('.addtocartbtn')].forEach((button) => {
                    if (!button) return;

                    button.disabled = unavailable;
                    button.setAttribute('aria-disabled', String(unavailable));
                    button.classList.toggle('opacity-50', unavailable);
                    button.classList.toggle('cursor-not-allowed', unavailable);
                });

                setText('open-order-button-label', primaryLabel);
                setText('buy-now-button-label', buyLabel);
                setText('popup-order-button-label', primaryLabel);
            }

            function renderSupplierStatus(target, availability, priceType = currentPriceType) {
                if (!target) return;
                target.hidden = !availability;
                if (!availability) {
                    target.replaceChildren();
                    return;
                }

                const stateClass = availability.state === 'open'
                    ? (priceType === 'factory' ? 'supplier-sales-status--factory-open' : 'supplier-sales-status--open')
                    : availability.state === 'unknown'
                        ? 'supplier-sales-status--unknown'
                        : 'supplier-sales-status--closed';
                target.innerHTML = `<div class="supplier-sales-status ${stateClass}" role="status">
                    <strong>${escapeHtml(availability.label)}</strong>
                    <span>${escapeHtml(availability.message)}</span>
                </div>`;
            }

            function renderPricingTiers() {
                const container = byId('pricing-tiers-container');
                if (!container || !currentProduct) return;

                const allTiers = getTiers();
                const offerExists = currentOfferExists();
                const tiers = offerExists ? allTiers.filter((tier) => tierPrice(tier, currentPriceType) !== null) : [];
                const basePrice = offerExists ? productBasePrice(currentProduct, currentPriceType) : null;
                const minOrder = Math.max(1, numberOr(currentProduct.moq, 1));

                if (!tiers.length && basePrice === null) {
                    selectedTierId = null;
                    setOrderingAvailable(false);
                    container.innerHTML = `
                        <div class="swiper-slide bg-gray-100 dark:bg-gray-800 rounded-lg p-4 flex items-center justify-center min-h-[120px]">
                            <p class="text-gray-500 dark:text-gray-400">${offerExists ? `No ${currentPriceType === 'factory' ? 'Factory' : 'TradyB Store'} pricing is available.` : `This selected ${currentPriceType === 'factory' ? 'Factory' : 'TradyB Store'} offer is no longer available.`}</p>
                        </div>
                    `;
                    refreshSwiper(pricesSwiper);
                    return;
                }

                setOrderingAvailable(true);
                if (basePrice === null && !tiers.some((tier) => String(tier.id) === String(selectedTierId))) {
                    selectedTierId = String(tiers[0].id);
                } else if (basePrice !== null && selectedTierId && !tiers.some((tier) => String(tier.id) === String(selectedTierId))) {
                    selectedTierId = null;
                }

                const slides = [];
                if (basePrice !== null) {
                    slides.push(`
                        <div class="swiper-slide bg-gray-100 dark:bg-gray-800 rounded-lg p-4 pricing-base-card cursor-pointer hover:shadow-lg transition-all border ${selectedTierId ? 'border-transparent' : 'border-rose-500 border-2'}">
                            <div class="text-sm md:text-base text-gray-600 dark:text-gray-400 space-y-2">
                                <p class="flex items-center justify-between">
                                    <span class="font-medium">${currentPriceType === 'factory' ? 'Factory' : 'TradyB Store'} base:</span>
                                    <span class="font-semibold text-gray-800 dark:text-white">${formatUsd(basePrice)}</span>
                                </p>
                                ${convertedPriceRow(basePrice)}
                            </div>
                            <div class="mt-3 pt-3 border-t border-gray-200 dark:border-gray-700 text-center">
                                <p class="text-sm md:text-base font-semibold dark:text-white">Base price</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">MOQ: ${minOrder} units</p>
                            </div>
                        </div>
                    `);
                }

                slides.push(...tiers.map((tier) => {
                    const selected = String(tier.id) === String(selectedTierId);
                    const price = tierPrice(tier, currentPriceType);
                    const moq = getTierMoq(tier);
                    const maxQuantity = tier.max_qty ? numberOr(tier.max_qty) : null;
                    const range = maxQuantity ? `${moq}-${maxQuantity} units` : `${moq}+ units`;
                    const maxQuantityLabel = maxQuantity ? `${maxQuantity} units` : 'No limit';

                    return `
                        <div class="swiper-slide bg-gray-100 dark:bg-gray-800 rounded-lg p-4 pricing-tier-card cursor-pointer hover:shadow-lg transition-all border ${selected ? 'border-rose-500 border-2' : 'border-transparent'}"
                            data-tier-id="${escapeAttr(tier.id)}">
                            <div class="text-sm md:text-base text-gray-600 dark:text-gray-400 space-y-2">
                                <p class="flex items-center justify-between">
                                    <span class="font-medium">${currentPriceType === 'factory' ? 'Factory' : 'TradyB Store'}:</span>
                                    <span class="font-semibold text-gray-800 dark:text-white">${formatUsd(price)}</span>
                                </p>
                                ${convertedPriceRow(price)}
                            </div>
                            <div class="mt-3 pt-3 border-t border-gray-200 dark:border-gray-700 text-center">
                                <p class="text-sm md:text-base font-semibold dark:text-white">${escapeHtml(tier.tier_label || range)}</p>
                                <div class="mt-2 grid grid-cols-2 gap-2 text-xs text-gray-500 dark:text-gray-400">
                                    <span class="rounded-md bg-white/70 dark:bg-gray-900/40 py-1">Min: ${moq} units</span>
                                    <span class="rounded-md bg-white/70 dark:bg-gray-900/40 py-1">Max: ${maxQuantityLabel}</span>
                                </div>
                            </div>
                        </div>
                    `;
                }));

                container.innerHTML = slides.join('');
                syncQuantityMinimum(basePrice === null && selectedTierId
                    ? getTierMoq(tiers.find((tier) => String(tier.id) === String(selectedTierId)))
                    : minOrder);
                refreshSwiper(pricesSwiper);
            }

            function renderProductOptions() {
                ensureSelectedOptions();
                const options = normalizeProductOptions(currentProduct);
                const html = options.map((option) => {
                    const isColor = option.name.toLowerCase().includes('color');
                    return `
                        <div>
                            <p class="text-base font-semibold dark:text-white mb-2">${escapeHtml(option.name)}</p>
                            <div class="flex flex-wrap gap-2">
                                ${option.values.map((value) => {
                                    const selected = selectedOptions[option.name] === value;
                                    const swatch = isColor
                                        ? `<span class="w-4 h-4 rounded-full border border-gray-200" style="background:${escapeAttr(safeCssColor(value))}"></span>`
                                        : '';
                                    return `
                                        <button type="button"
                                            class="product-option-btn inline-flex items-center gap-2 px-3 py-2 rounded-lg border text-sm font-medium transition ${selected
                                                ? 'border-rose-400 bg-rose-50 text-rose-600 dark:bg-rose-900/20 dark:text-rose-300'
                                                : 'border-gray-200 text-gray-600 hover:border-rose-200 dark:border-gray-700 dark:text-gray-300'}"
                                            data-option-name="${escapeAttr(option.name)}"
                                            data-option-value="${escapeAttr(value)}">
                                            ${swatch}<span>${escapeHtml(value)}</span>
                                        </button>
                                    `;
                                }).join('')}
                            </div>
                        </div>
                    `;
                }).join('');

                ['desktop-order-options', 'order-options-popup'].forEach((id) => {
                    const container = byId(id);
                    if (container) {
                        container.innerHTML = html || '<p class="text-sm text-gray-500 dark:text-gray-400">No extra options required.</p>';
                    }
                });
            }

            function updateQuantityLabels(minOrder) {
                const minimum = Math.max(1, numberOr(minOrder, 1));
                const stock = optionalNumber(currentProduct?.stock);
                const stockText = stock === null ? 'Stock unavailable' : stock > 0 ? `In Stock: ${formatCount(stock)} units` : 'Out of stock';

                setText('desktop-min-order', `Min. Order: ${minimum} unit${minimum === 1 ? '' : 's'}`);
                setText('popup-min-order', `Min. Order: ${minimum} unit${minimum === 1 ? '' : 's'}`);
                setText('desktop-stock', stockText);
                setText('popup-stock', stockText);
                byId('desktop-stock')?.classList.toggle('supplier-stock-status--empty', stock === 0);
            }

            function syncQuantityMinimum(minOrder) {
                const input = byId('quantity-input');
                const minimum = Math.max(1, numberOr(minOrder, 1));

                updateQuantityLabels(minimum);
                if (!input) return;

                input.min = String(minimum);
                if (numberOr(input.value, 0) < minimum) {
                    input.value = String(minimum);
                }
            }

            function tierMatchesQuantity(tier, quantity) {
                const minimum = getTierMoq(tier);
                const maximum = tier?.max_qty ? numberOr(tier.max_qty) : null;

                return quantity >= minimum && (maximum === null || quantity <= maximum);
            }

            function tierForQuantity(quantity) {
                return getTiers()
                    .filter((tier) => tierMatchesQuantity(tier, quantity) && tierPrice(tier, currentPriceType) !== null)
                    .sort((a, b) => getTierMoq(b) - getTierMoq(a))[0] || null;
            }

            function syncSelectedTierFromQuantity() {
                if (!currentProduct) return;

                const input = byId('quantity-input');
                const quantity = Math.max(numberOr(input?.min, 1), numberOr(input?.value, 1));
                const matchingTier = tierForQuantity(quantity);

                selectedTierId = matchingTier ? String(matchingTier.id) : null;
                renderPricingTiers();
            }

            function renderVendorDetails() {
                if (!currentProduct) return;

                const title = byId('vendor-details-title');
                const summary = byId('vendor-details-summary');
                const extra = byId('vendor-details-extra');
                const vendorType = currentPriceType === 'factory' ? 'Factory' : 'TradyB Store';
                const vendor = supplierForOffer(currentProduct, currentPriceType);
                const availability = selectedOfferAvailability();
                renderSupplierStatus(byId('purchase-supplier-status'), availability, currentPriceType);
                currentSupplierAvailability = availability;
                updatePurchaseAvailability();

                if (title) title.textContent = `${vendorType} Details`;

                if (!vendor) {
                    if (summary) summary.textContent = `${vendorType} information is not available for this product.`;
                    if (extra) extra.textContent = '';
                    return;
                }

                const isFactoryProfile = currentPriceType === 'factory';
                const profileUrl = isFactoryProfile
                    ? `{{ url('/factories') }}/${encodeURIComponent(vendor.id)}`
                    : `{{ url('/stores') }}/${encodeURIComponent(vendor.id)}`;
                const publicVendorName = isFactoryProfile ? (vendor.name || vendorType) : 'TradyB Store';
                const demoPhoto = Boolean(window.TradyHomeDemoData && !vendor.logo);
                const logoValue = vendor.logo || (demoPhoto ? `/imgs/home-demo/${isFactoryProfile ? 'factory-profile' : 'seller-store'}.webp` : '');
                const logo = logoValue && !/^(https?:|data:|\/)/i.test(logoValue) ? `/storage/${String(logoValue).replace(/^\/+/, '')}` : logoValue;
                const verified = vendor.is_verified === true ? 'Verified vendor' : vendor.is_demo ? 'Demo profile' : isFactoryProfile ? 'Factory profile' : 'TradyB Store';

                if (summary) {
                    summary.innerHTML = `
                        <div class="flex items-center gap-3">
                            ${logo ? `<img src="${escapeAttr(logo)}" alt="${escapeAttr(publicVendorName)} logo" class="w-12 h-12 rounded-lg object-cover bg-gray-100 dark:bg-gray-700">` : `<span class="w-12 h-12 rounded-lg bg-gray-100 dark:bg-gray-700 text-[#174B3C] flex items-center justify-center"><i data-lucide="${isFactoryProfile ? 'factory' : 'store'}" aria-hidden="true"></i></span>`}
                            <div>
                                <p class="font-semibold text-gray-800 dark:text-white"><a class="supplier-profile-name-link" href="${profileUrl}">${escapeHtml(publicVendorName)}</a></p>
                                <p class="text-sm text-gray-500 dark:text-gray-400">${verified}</p>
                                ${demoPhoto ? '<span class="text-[9px] font-semibold text-[#66752A]">Demo photo</span>' : ''}
                                ${availability ? `<div class="supplier-sales-status-slot mt-2"><div class="supplier-sales-status ${availability.state === 'open' ? (isFactoryProfile ? 'supplier-sales-status--factory-open' : 'supplier-sales-status--open') : availability.state === 'unknown' ? 'supplier-sales-status--unknown' : 'supplier-sales-status--closed'}" role="status"><strong>${escapeHtml(availability.label)}</strong><span>${escapeHtml(availability.message)}</span></div></div>` : ''}
                            </div>
                        </div>
                    `;
                    window.lucide?.createIcons();
                }

                if (extra) {
                    const rows = [
                        vendor.description,
                        vendor.phone ? `Phone: ${vendor.phone}` : null,
                        vendor.email ? `Email: ${vendor.email}` : null,
                        vendor.address ? `Address: ${vendor.address}` : null,
                    ].filter(Boolean);

                    extra.innerHTML = rows.length
                        ? rows.map((row) => `<span class="block mb-2">${escapeHtml(row)}</span>`).join('')
                        : 'No additional vendor information available.';
                }
            }

            function extractProducts(response) {
                if (Array.isArray(response)) return response;
                if (Array.isArray(response?.data)) return response.data;
                return [];
            }

            function renderSimilarProductCard(product) {
                const available = availablePriceTypes(product);
                if (!available.length) return '';
                const type = available.includes(currentPriceType) ? currentPriceType : available[0];
                const productUrl = available.length > 1
                    ? `/product?id=${encodeURIComponent(product.id)}`
                    : offerRoute(product, type);
                const price = productDisplayPrice(product, type);
                const priceParts = window.TradyCurrency.priceParts(price);
                const image = productImages(product)[0] || PLACEHOLDER_IMAGE;

                return `
                    <div class="swiper-slide">
                        <a href="${escapeAttr(productUrl)}"
                            class="block p-3 md:p-5 bg-gray-50 rounded-xl dark:bg-gray-800 hover:shadow-md transition">
                            <div class="relative mb-2 overflow-hidden rounded-lg">
                                <img src="${escapeAttr(image)}" alt="${escapeAttr(product.name || 'Product')}"
                                    class="h-24 md:h-32 w-full object-cover bg-gray-200 dark:bg-gray-700">
                                ${window.TradyProductOffers?.ribbons(product) || ''}
                            </div>
                            <h3 class="mb-1 font-semibold text-gray-800 truncate dark:text-white text-sm md:text-lg">
                                ${escapeHtml(product.name || 'Product')}
                            </h3>
                            <div class="text-xxs md:text-sm text-gray-600 dark:text-gray-400 space-y-1">
                                ${priceParts.converted ? `
                                <p class="flex items-center justify-between">
                                    <span>${type === 'factory' ? 'Factory' : 'TradyB Store'}: ${priceParts.usd}</span>
                                    <i data-lucide="arrow-right-left" class="w-3 h-3 md:w-4 md:h-4"></i>
                                    <span>${priceParts.converted}</span>
                                </p>` : `
                                <p class="flex items-center justify-between">
                                    <span>${type === 'factory' ? 'Factory' : 'TradyB Store'}: ${priceParts.usd}</span>
                                </p>`}
                            </div>
                        </a>
                    </div>
                `;
            }

            async function loadSimilarProducts() {
                const container = byId('similar-products-container');
                if (!container || !currentProduct) return;

                container.innerHTML = `
                    <div class="swiper-slide bg-gray-100 dark:bg-gray-800 rounded-lg p-4 text-gray-500 dark:text-gray-400">
                        Loading similar products...
                    </div>
                `;
                refreshSwiper(similarSwiper);

                try {
                    const categorySlug = currentProduct.category?.slug;
                    let products = [];

                    if (categorySlug) {
                        products = extractProducts(await api.getProducts({ category: categorySlug, per_page: 12 }));
                    }

                    products = products.filter((product) => String(product.id) !== String(currentProduct.id));

                    if (!products.length) {
                        products = extractProducts(await api.getProducts({ per_page: 12 }))
                            .filter((product) => String(product.id) !== String(currentProduct.id));
                    }

                    container.innerHTML = products.length
                        ? products.slice(0, 10).map(renderSimilarProductCard).join('')
                        : '<div class="swiper-slide text-sm text-gray-500 dark:text-gray-400">No similar products available.</div>';
                } catch (error) {
                    container.innerHTML = '<div class="swiper-slide text-sm text-gray-500 dark:text-gray-400">Could not load similar products.</div>';
                }

                refreshSwiper(similarSwiper);
                if (window.lucide) lucide.createIcons();
            }

            function updateReactionButton() {
                const emoji = byId('btnEmoji');
                const text = byId('btnText');
                const reaction = userReaction && reactionEmojis[userReaction] ? userReaction : null;

                if (emoji) emoji.textContent = reaction ? reactionEmojis[reaction] : '👍';
                if (text) text.textContent = reaction ? reactionLabels[reaction] : 'Like';
            }

            async function loadReactions() {
                if (!currentProduct) return;

                try {
                    const data = await api.getProductReactions(currentProduct.id);
                    const reactions = data.reactions || {};
                    const types = ['like', 'love', 'fire', 'clap', 'sad'];

                    userReaction = data.user_reaction || null;
                    types.forEach((type) => setText(`count-${type}`, formatCount(reactions[type] || 0)));

                    const totalReactions = data.total ?? Object.values(reactions).reduce((sum, count) => sum + numberOr(count, 0), 0);
                    let commentsCount = currentProduct.comments_count || 0;
                    let sharesCount = currentProduct.shares_count || 0;

                    try {
                        const stats = await api.getProductStats(currentProduct.id);
                        commentsCount = stats.comments_count ?? commentsCount;
                        sharesCount = stats.shares_count ?? sharesCount;
                    } catch (error) {
                        console.warn('Product stats unavailable', error);
                    }

                    setText('product-reaction-score', formatCount(totalReactions));
                    setSocialStats(totalReactions, commentsCount, sharesCount);
                    updateReactionButton();
                } catch (error) {
                    console.warn('Could not load reactions', error);
                }
            }

            async function toggleReaction(type) {
                if (!currentProduct) return;
                if (!api.isAuthenticated()) {
                    showAuthModal();
                    return;
                }

                try {
                    const result = await api.toggleReaction(currentProduct.id, type);
                    userReaction = result.action === 'removed' ? null : type;
                    updateReactionButton();
                    await loadReactions();
                } catch (error) {
                    showToast(error.message || 'Failed to update reaction');
                }
            }

            function formatTimeAgo(dateString) {
                const date = new Date(dateString);
                if (Number.isNaN(date.getTime())) return '';

                const seconds = Math.floor((Date.now() - date.getTime()) / 1000);
                if (seconds < 60) return 'Just now';
                if (seconds < 3600) return `${Math.floor(seconds / 60)} min ago`;
                if (seconds < 86400) return `${Math.floor(seconds / 3600)} hours ago`;
                if (seconds < 604800) return `${Math.floor(seconds / 86400)} days ago`;
                return date.toLocaleDateString();
            }

            async function loadComments() {
                if (!currentProduct) return;

                const countElement = byId('comments-count');
                const listElement = byId('comments-list');
                if (!listElement) return;

                try {
                    const data = await api.getProductComments(currentProduct.id);
                    const comments = data.data || [];

                    if (countElement) countElement.textContent = data.total ?? comments.length;

                    if (!comments.length) {
                        listElement.innerHTML = `
                            <div class="text-center text-gray-500 py-8">
                                <i data-lucide="message-circle" class="w-12 h-12 mx-auto mb-2 text-gray-300"></i>
                                <p>No comments yet. Be the first!</p>
                            </div>
                        `;
                    } else {
                        listElement.innerHTML = comments.map((comment) => {
                            const userName = comment.user?.name || 'User';
                            const canDelete = String(comment.user_id) === String(api.user?.id);

                            return `
                                <div class="flex items-start gap-3 mb-4">
                                    <div class="w-10 h-10 rounded-full bg-gradient-to-br from-rose-400 to-orange-300 flex items-center justify-center text-sm font-bold text-white">
                                        ${escapeHtml(userName.charAt(0).toUpperCase() || 'U')}
                                    </div>
                                    <div class="flex-1">
                                        <div class="bg-gray-100 dark:bg-gray-700 rounded-xl p-3">
                                            <p class="font-semibold text-sm dark:text-white">${escapeHtml(userName)}</p>
                                            <p class="text-sm text-gray-700 dark:text-gray-300">${escapeHtml(comment.content)}</p>
                                        </div>
                                        <div class="text-xs text-gray-500 dark:text-gray-400 mt-1 pl-3 flex items-center gap-2">
                                            <span>${escapeHtml(formatTimeAgo(comment.created_at))}</span>
                                            ${canDelete ? `<button type="button" onclick="deleteComment(${Number(comment.id)})" class="text-red-500 hover:underline">Delete</button>` : ''}
                                        </div>
                                    </div>
                                </div>
                            `;
                        }).join('');
                    }

                    if (window.lucide) lucide.createIcons();
                } catch (error) {
                    listElement.innerHTML = '<p class="text-sm text-gray-500 dark:text-gray-400">Could not load comments.</p>';
                }
            }

            async function deleteComment(commentId) {
                if (!currentProduct || !confirm('Delete this comment?')) return;

                try {
                    await api.deleteComment(currentProduct.id, commentId);
                    await loadComments();
                    await loadReactions();
                    showToast('Comment deleted');
                } catch (error) {
                    showToast(error.message || 'Failed to delete comment');
                }
            }

            async function openComments() {
                const overlay = byId('comments-overlay');
                const panel = byId('comments-panel');

                overlay?.classList.remove('hidden');
                panel?.classList.remove('translate-y-full', 'md:translate-x-full');
                document.body.style.overflow = 'hidden';
                await loadComments();
            }

            function closeComments() {
                byId('comments-overlay')?.classList.add('hidden');
                byId('comments-panel')?.classList.add('translate-y-full', 'md:translate-x-full');
                document.body.style.overflow = '';
            }

            function openOrderPanel() {
                if (!currentOfferCanBePurchased()) {
                    showToast(currentSupplierAvailability?.message || (numberOr(currentProduct?.stock, 0) <= 0 ? 'This product is out of stock.' : 'Ordering is unavailable for this offer.'));
                    return;
                }
                byId('order-overlay')?.classList.remove('hidden');
                byId('order-panel')?.classList.remove('translate-y-full');
                document.body.style.overflow = 'hidden';
                if (window.lucide) lucide.createIcons();
            }

            function closeOrderPanel() {
                byId('order-panel')?.classList.add('translate-y-full');
                byId('order-overlay')?.classList.add('hidden');
                document.body.style.overflow = '';
            }

            function changeQuantity(delta) {
                const input = byId('quantity-input');
                if (!input) return;

                const minimum = numberOr(input.min, 1);
                const current = numberOr(input.value, minimum);
                input.value = String(Math.max(minimum, current + delta));
                syncSelectedTierFromQuantity();
            }

            async function handleAddToCart() {
                if (!currentProduct) return;
                if (!currentOfferCanBePurchased()) {
                    showToast(currentSupplierAvailability?.message || (numberOr(currentProduct?.stock, 0) <= 0 ? 'This product is out of stock.' : 'Ordering is unavailable for this offer.'));
                    return;
                }
                if (!api.isAuthenticated()) {
                    showAuthModal();
                    return;
                }

                const input = byId('quantity-input');
                const quantity = Math.max(numberOr(input?.min, 1), numberOr(input?.value, 1));
                if (input) input.value = String(quantity);

                const selectedTier = selectedTierId
                    ? getTiers().find((tier) => String(tier.id) === String(selectedTierId))
                    : null;
                const matchingTier = tierForQuantity(quantity);
                const tierToUse = selectedTier && tierMatchesQuantity(selectedTier, quantity) && tierPrice(selectedTier, currentPriceType) !== null
                    ? selectedTier
                    : matchingTier;

                if (!tierToUse && productBasePrice(currentProduct, currentPriceType) === null) {
                    showToast(`${currentPriceType === 'factory' ? 'Factory' : 'TradyB Store'} pricing is not available for this product`);
                    return;
                }

                try {
                    await api.addToCart(currentProduct.id, quantity, currentPriceType, tierToUse?.id ?? null, selectedOptions, selectedSupplierId);
                    closeOrderPanel();
                    showToast('Added to cart');
                } catch (error) {
                    showToast(error.message || 'Failed to add to cart');
                }
            }

            async function shareProduct() {
                const url = window.location.href;
                const recordShare = async () => {
                    if (!currentProduct) return;

                    try {
                        const data = await api.recordProductShare(currentProduct.id, 'copy');
                        setSocialStats(currentSocialStats.reactions, currentSocialStats.comments, data.shares_count || 0);
                    } catch (error) {
                        console.warn('Could not record share', error);
                    }
                };

                try {
                    if (navigator.clipboard?.writeText) {
                        await navigator.clipboard.writeText(url);
                    } else {
                        const textArea = document.createElement('textarea');
                        textArea.value = url;
                        textArea.style.position = 'fixed';
                        textArea.style.left = '-999999px';
                        document.body.appendChild(textArea);
                        textArea.select();
                        document.execCommand('copy');
                        document.body.removeChild(textArea);
                    }
                    showToast('Link copied');
                    await recordShare();
                } catch (error) {
                    prompt('Copy this link:', url);
                    await recordShare();
                }
            }

            function toggleVendorInfo() {
                const content = byId('factory-info-content');
                const buttons = document.querySelectorAll('.factory-info-btn');
                if (!content) return;

                const expanded = content.style.maxHeight && content.style.maxHeight !== '0px';
                content.style.maxHeight = expanded ? '0px' : `${content.scrollHeight}px`;

                buttons.forEach((button) => {
                    const text = button.querySelector('.info-text');
                    const icon = button.querySelector('.info-icon');
                    if (text) text.textContent = expanded ? 'More info' : 'Less info';
                    if (icon) icon.style.transform = expanded ? 'rotate(0deg)' : 'rotate(180deg)';
                });
            }

            function showProductError(message) {
                byId('supplier-selection-step')?.classList.add('hidden');
                const details = byId('product-details-view');
                if (details) details.hidden = false;
                setText('main-product-name', 'Product unavailable');
                setText('main-product-description', message);
                setText('product-reaction-score', '0');
                setText('product-orders-count', '0');
                byId('pricing-tiers-container')?.replaceChildren();
                const orderButton = byId('open-order-panel-btn');
                if (orderButton) {
                    orderButton.disabled = true;
                    orderButton.classList.add('opacity-50', 'cursor-not-allowed');
                }
            }

            async function loadProductFromAPI() {
                const params = new URLSearchParams(window.location.search);
                const productId = params.get('id');

                if (!productId) {
                    showProductError('Missing product ID.');
                    return;
                }

                try {
                    const product = await api.getProduct(productId);
                    currentProduct = product;
                    const availableTypes = availablePriceTypes(product);
                    const requestedType = params.get('price_type');

                    if (requestedType !== 'factory' && requestedType !== 'supplier') {
                        if (availableTypes.length > 1) {
                            showSupplierSelection(product);
                            return;
                        }
                        if (!availableTypes.length) {
                            showProductError('This product has no current supplier offers.');
                            return;
                        }

                        currentPriceType = availableTypes[0];
                        selectedSupplierId = supplierIdForType(product, currentPriceType);
                        selectedSupplierIdentityMatches = selectedSupplierId !== null;
                        persistSelectedOfferInUrl(product, currentPriceType, selectedSupplierId);
                    } else {
                        // Keep an explicitly selected type even if that offer was
                        // removed or changed. Never fall through to the other offer.
                        currentPriceType = requestedType;
                        const actualSupplierId = supplierIdForType(product, currentPriceType);
                        const requestedSupplierId = params.get('supplier_id');
                        selectedSupplierId = requestedSupplierId || actualSupplierId;
                        selectedSupplierIdentityMatches = actualSupplierId !== null
                            && (requestedSupplierId === null || requestedSupplierId === actualSupplierId);
                        if (requestedSupplierId === null && actualSupplierId !== null) {
                            persistSelectedOfferInUrl(product, currentPriceType, actualSupplierId);
                        }
                    }

                    selectedTierId = null;

                    ensureSelectedOptions();
                    showSelectedProductDetails();
                    renderProductData(product);
                    renderProductOptions();
                    renderVendorDetails();
                    renderPricingTiers();
                    await Promise.all([loadReactions(), loadSimilarProducts()]);
                } catch (error) {
                    console.error('Could not load product', error);
                    showProductError('Product not found or no longer available.');
                }
            }

            function bindEvents() {
                byId('open-order-panel-btn')?.addEventListener('click', openOrderPanel);
                byId('close-order-btn')?.addEventListener('click', closeOrderPanel);
                byId('order-overlay')?.addEventListener('click', closeOrderPanel);
                byId('close-comments-btn')?.addEventListener('click', closeComments);
                byId('comments-overlay')?.addEventListener('click', closeComments);
                byId('quantity-minus')?.addEventListener('click', () => changeQuantity(-1));
                byId('quantity-plus')?.addEventListener('click', () => changeQuantity(1));
                byId('quantity-input')?.addEventListener('input', syncSelectedTierFromQuantity);
                byId('gallery-lightbox-close')?.addEventListener('click', closeGalleryLightbox);
                byId('gallery-lightbox-prev')?.addEventListener('click', () => moveGalleryLightbox(-1));
                byId('gallery-lightbox-next')?.addEventListener('click', () => moveGalleryLightbox(1));
                byId('gallery-lightbox')?.addEventListener('click', (event) => {
                    if (event.target === event.currentTarget) closeGalleryLightbox();
                });
                document.querySelector('.addtocartbtn')?.addEventListener('click', handleAddToCart);
                document.querySelectorAll('.factory-info-btn').forEach((button) => {
                    button.addEventListener('click', toggleVendorInfo);
                });

                byId('comment-form')?.addEventListener('submit', async (event) => {
                    event.preventDefault();
                    if (!currentProduct) return;
                    if (!api.isAuthenticated()) {
                        showAuthModal();
                        return;
                    }

                    const input = event.currentTarget.querySelector('input[name="comment"]');
                    const content = input?.value.trim();
                    if (!content) return;

                    try {
                        await api.addComment(currentProduct.id, content);
                        input.value = '';
                        await loadComments();
                        await loadReactions();
                        showToast('Comment added');
                    } catch (error) {
                        showToast(error.message || 'Failed to add comment');
                    }
                });

                document.addEventListener('click', (event) => {
                    const galleryFullscreenButton = event.target.closest('[data-gallery-fullscreen]');
                    if (galleryFullscreenButton) {
                        openGalleryLightbox(Number(galleryFullscreenButton.dataset.galleryIndex) || 0);
                        return;
                    }

                    const galleryButton = event.target.closest('[data-gallery-image]');
                    if (galleryButton) {
                        setMainImage(galleryButton.dataset.galleryImage);
                        return;
                    }

                    const baseCard = event.target.closest('.pricing-base-card');
                    if (baseCard) {
                        selectedTierId = null;
                        syncQuantityMinimum(currentProduct?.moq || 1);
                        renderPricingTiers();
                        return;
                    }

                    const tierCard = event.target.closest('.pricing-tier-card');
                    if (tierCard) {
                        selectedTierId = String(tierCard.dataset.tierId);
                        const tier = getTiers().find((item) => String(item.id) === selectedTierId);
                        const input = byId('quantity-input');
                        if (tier && input && numberOr(input.value, 1) < getTierMoq(tier)) {
                            input.value = String(getTierMoq(tier));
                        }
                        renderPricingTiers();
                        return;
                    }

                    const optionButton = event.target.closest('.product-option-btn');
                    if (optionButton) {
                        selectedOptions[optionButton.dataset.optionName] = optionButton.dataset.optionValue;
                        renderProductOptions();
                    }
                });

                document.addEventListener('keydown', (event) => {
                    const lightbox = byId('gallery-lightbox');
                    if (!lightbox || lightbox.classList.contains('hidden')) return;

                    if (event.key === 'Escape') {
                        closeGalleryLightbox();
                    } else if (event.key === 'ArrowLeft') {
                        moveGalleryLightbox(-1);
                    } else if (event.key === 'ArrowRight') {
                        moveGalleryLightbox(1);
                    }
                });
            }

            document.addEventListener('DOMContentLoaded', () => {
                initDarkMode();
                initSwipers();
                bindEvents();
                updateAuthUI();
                loadProductFromAPI();
                if (window.lucide) lucide.createIcons();
            });

            window.showToast = showToast;
            window.toggleAuthForm = toggleAuthForm;
            window.toggleReaction = toggleReaction;
            window.deleteComment = deleteComment;
            window.openComments = openComments;
            window.shareProduct = shareProduct;
        })();
    </script>
    <script src="{{ asset('js/likebtn.js') }}"></script>
</body>

</html>
