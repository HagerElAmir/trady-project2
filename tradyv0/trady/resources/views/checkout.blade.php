<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - TradyB</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="{{ asset('js/api.js') }}"></script>
    <script src="{{ asset('js/currency.js') }}"></script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700&family=Inter:wght@300;400;500;600;700&family=Space+Grotesk:wght@500;600;700&family=Inter:wght@300;400;500;600;700&family=Cairo:wght@400;500;600;700&display=swap" rel="stylesheet">

    <script>
        tailwind.config = { darkMode: 'class' }
    </script>
    <style>
        
        body {
            font-family: 'Inter', sans-serif;
            background-color: #F3F1E9;
        }
        .font-display {
            font-family: 'Space Grotesk', sans-serif;
        }

        .no-scroll {
            overflow: hidden;
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/Trady.css') }}">
</head>

<body data-page="checkout" class="bg-[#F3F1E9] dark:bg-gray-900 text-[#172822] dark:text-gray-100 flex justify-center">
    <nav id="side-menuDesktop"
        class="absolute md:fixed top-0 left-0 w-3/4 max-w-xs md:w-64 bg-white border-r-2 border-r-[#174B3C]/15 shadow-md z-50 transform -translate-x-full md:translate-x-0 transition-transform duration-300 ease-in-out dark:bg-gray-800 dark:border-r dark:border-gray-700 flex flex-col flex-shrink-0 h-screen">
        <div class="flex justify-between items-center p-4 border-b border-gray-100 dark:border-gray-700">
            <h1 class="text-3xl pl-2 font-bold text-[#174B3C] dark:text-teal-300 mb-1 pt-1 font-display">
                TradyB
            </h1>
        </div>
        <div class="p-4 overflow-y-auto flex-grow custom-scrollbar">
            <div class="hidden md:block mb-6">
                <h3 class="px-2 mb-2 text-xs font-semibold text-gray-400 uppercase tracking-wider">Navigation</h3>
                <ul class="space-y-1">
                    <li><a href="{{ url('/') }}"
                            class="flex items-center p-2 text-gray-700 hover:bg-teal-50 hover:text-[#174B3C] rounded-lg dark:text-gray-200 dark:hover:bg-gray-700 transition-colors"><i
                                data-lucide="home" class="w-5 h-5 mr-3 text-gray-400 dark:text-gray-400"></i>Home</a></li>
                    <li><a href="{{ url('/notifications') }}"
                            class="flex items-center p-2 text-gray-700 hover:bg-teal-50 hover:text-[#174B3C] rounded-lg dark:text-gray-200 dark:hover:bg-gray-700 transition-colors"><i
                                data-lucide="bell" class="w-5 h-5 mr-3 text-gray-400 dark:text-gray-400"></i>Notifications
                            <span data-notification-badge
                                class="hidden ml-auto min-w-5 h-5 px-1.5 text-[10px] font-bold leading-5 text-center text-white bg-[#174B3C] rounded-full"></span>
                        </a></li>
                    <li><a href="{{ url('/orders') }}"
                            class="flex items-center p-2 text-gray-700 hover:bg-teal-50 hover:text-[#174B3C] rounded-lg dark:text-gray-200 dark:hover:bg-gray-700 transition-colors"><i
                                data-lucide="clipboard-list"
                                class="w-5 h-5 mr-3 text-gray-400 dark:text-gray-400"></i>Orders</a></li>
                    <li><a href="{{ url('/messages') }}"
                            class="flex items-center p-2 text-gray-700 hover:bg-teal-50 hover:text-[#174B3C] rounded-lg dark:text-gray-200 dark:hover:bg-gray-700 transition-colors"><i
                                data-lucide="message-square"
                                class="w-5 h-5 mr-3 text-gray-400 dark:text-gray-400"></i>Messages</a></li>
                    <li id="login-btn-desktop"><a href="#" onclick="showAuthModal(); return false;"
                            class="flex items-center p-2 text-gray-700 hover:bg-teal-50 hover:text-[#174B3C] rounded-lg dark:text-gray-200 dark:hover:bg-gray-700 transition-colors"><i
                                data-lucide="user" class="w-5 h-5 mr-3 text-gray-400 dark:text-gray-400"></i>Login</a></li>
                    <li id="logout-btn-desktop" class="hidden">
                        <div class="flex flex-col">
                            <div class="flex items-center p-2 text-[#174B3C] dark:text-teal-300 font-medium"><i
                                    data-lucide="user-check" class="w-5 h-5 mr-3"></i><span
                                    id="user-name-display">Logged in</span></div>
                            <a href="#" id="role-panel-link-desktop"
                                class="hidden items-center p-2 text-gray-700 hover:bg-teal-50 hover:text-[#174B3C] rounded-lg dark:text-gray-200 dark:hover:bg-gray-700 ml-6 transition-colors"><i
                                    data-lucide="layout-dashboard"
                                    class="w-5 h-5 mr-3 text-gray-400 dark:text-gray-400"></i><span>Panel</span></a>
                            <a href="#" onclick="handleCheckoutLogout(); return false;"
                                class="flex items-center p-2 text-gray-700 hover:bg-teal-50 hover:text-[#174B3C] rounded-lg dark:text-gray-200 dark:hover:bg-gray-700 ml-6 transition-colors"><i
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
                            class="flex items-center p-2 text-gray-700 hover:bg-teal-50 hover:text-[#174B3C] rounded-lg dark:text-gray-200 dark:hover:bg-gray-700 transition-colors"><i
                                data-lucide="wrench" class="w-5 h-5 mr-3 text-gray-400 dark:text-gray-400"></i>Technical
                            Support</a></li>
                    <li class="flex items-center justify-between p-2 text-gray-700 dark:text-gray-200">
                        <div class="flex items-center"><i data-lucide="moon"
                                class="w-5 h-5 mr-3 text-gray-400 dark:text-gray-400"></i>Dark Mode</div>
                        <label for="dark-mode-toggle-desktop" class="inline-flex relative items-center cursor-pointer">
                            <input type="checkbox" value="" id="dark-mode-toggle-desktop"
                                class="sr-only peer dark-mode-toggle">
                            <div
                                class="w-11 h-6 bg-gray-200 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-[#174B3C]">
                            </div>
                        </label>
                    </li>
                    <li><a href="{{ url('/tracking') }}"
                            class="flex items-center p-2 text-gray-700 hover:bg-teal-50 hover:text-[#174B3C] rounded-lg dark:text-gray-200 dark:hover:bg-gray-700 transition-colors"><i
                                data-lucide="package-search"
                                class="w-5 h-5 mr-3 text-gray-400 dark:text-gray-400"></i>Track Orders</a></li>
                    <li><a href="#" onclick="showCheckoutToast('Coming soon'); return false;"
                            class="flex items-center p-2 text-gray-700 hover:bg-teal-50 hover:text-[#174B3C] rounded-lg dark:text-gray-200 dark:hover:bg-gray-700 transition-colors"><i
                                data-lucide="bot" class="w-5 h-5 mr-3 text-gray-400 dark:text-gray-400"></i>Chat Bot</a></li>
                </ul>
                <div class="mt-4 pt-4 border-t border-gray-100 dark:border-gray-700">
                    <a href="{{ url('/special-order') }}"
                        class="flex items-center p-2.5 rounded-xl bg-gradient-to-r from-[#D7E875] to-[#A9BE46] text-white shadow-sm hover:shadow-md transition-all"><i
                            data-lucide="sparkles" class="w-5 h-5 mr-3"></i><span class="font-bold">Special Order</span></a>
                </div>
            </div>
        </div>
    </nav>
    <div class="absolute md:relative top-0 left-0 w-3/4 max-w-xs md:w-64 bg-white shadow-l z-30 transform -translate-x-full md:translate-x-0 transition-transform duration-300 ease-in-out dark:bg-gray-800 dark:border-r dark:border-gray-700 flex flex-col flex-shrink-0"></div>

    <div id="overlay" class="absolute inset-0 bg-black bg-opacity-40 z-40 hidden md:hidden"></div>

    <div class="mobile-container w-full relative min-h-screen pb-36 dark:bg-gray-900">
        <header
            class="flex items-center justify-between p-4 bg-white/95 backdrop-blur border-b border-teal-100 sticky top-0 z-10 dark:bg-gray-800/95 dark:border-gray-700">
            <div class="flex items-center gap-3">
                <button id="menu-btn" class="p-2 rounded-xl hover:bg-teal-50 dark:hover:bg-gray-700 md:hidden">
                    <i data-lucide="menu" class="w-6 h-6 text-[#174B3C] dark:text-gray-200"></i>
                </button>
                <a href="{{ url('/cart') }}"
                    class="p-2 rounded-xl hover:bg-teal-50 dark:hover:bg-gray-700 hidden sm:inline-flex transition-colors"><i
                        data-lucide="arrow-left" class="w-5 h-5 text-[#174B3C] dark:text-gray-200"></i></a>
                <div>
                    <h1 class="text-xl md:text-2xl font-bold text-[#174B3C] dark:text-teal-300 font-display">
                        Checkout
                    </h1>
                    <p class="text-xs text-[#52635B] dark:text-gray-400">Review and place your order</p>
                </div>
            </div>
            <a href="{{ url('/cart') }}"
                class="inline-flex items-center gap-2 px-3.5 py-2 text-sm font-semibold text-[#174B3C] border border-[#174B3C]/20 hover:bg-teal-50 rounded-xl dark:text-teal-300 dark:border-teal-500/30 dark:hover:bg-teal-900/20 transition-colors">
                <i data-lucide="shopping-cart" class="w-4 h-4"></i>
                <span class="hidden sm:inline">Cart</span>
            </a>
        </header>

        <div id="side-menu"
            class="absolute top-0 left-0 h-full w-3/4 max-w-xs bg-white shadow-xl z-50 transform -translate-x-full transition-transform duration-300 ease-in-out dark:bg-gray-800 dark:border-r dark:border-gray-700 md:hidden">
            <div class="flex justify-between items-center p-4 border-b border-gray-100 dark:border-gray-700">
                <h2 class="text-xl font-bold text-[#174B3C] dark:text-teal-300 font-display">Menu</h2>
                <button id="close-menu-btn"><i data-lucide="x"
                        class="w-6 h-6 text-gray-600 dark:text-gray-300"></i></button>
            </div>
            <div class="p-4">
                <ul class="space-y-2">
                    <li><a href="{{ url('/') }}"
                            class="flex items-center p-2 text-gray-700 hover:bg-teal-50 hover:text-[#174B3C] rounded-lg dark:text-gray-200 dark:hover:bg-gray-700 transition-colors"><i
                                data-lucide="home" class="w-5 h-5 mr-3 text-gray-400 dark:text-gray-400"></i>Home</a></li>
                    <li><a href="{{ url('/notifications') }}"
                            class="flex items-center p-2 text-gray-700 hover:bg-teal-50 hover:text-[#174B3C] rounded-lg dark:text-gray-200 dark:hover:bg-gray-700 transition-colors"><i
                                data-lucide="bell" class="w-5 h-5 mr-3 text-gray-400 dark:text-gray-400"></i>Notifications
                            <span data-notification-badge
                                class="hidden ml-auto min-w-5 h-5 px-1.5 text-[10px] font-bold leading-5 text-center text-white bg-[#174B3C] rounded-full"></span>
                        </a></li>
                    <li><a href="{{ url('/orders') }}"
                            class="flex items-center p-2 text-gray-700 hover:bg-teal-50 hover:text-[#174B3C] rounded-lg dark:text-gray-200 dark:hover:bg-gray-700 transition-colors"><i
                                data-lucide="clipboard-list"
                                class="w-5 h-5 mr-3 text-gray-400 dark:text-gray-400"></i>Orders</a></li>
                    <li><a href="{{ url('/messages') }}"
                            class="flex items-center p-2 text-gray-700 hover:bg-teal-50 hover:text-[#174B3C] rounded-lg dark:text-gray-200 dark:hover:bg-gray-700 transition-colors"><i
                                data-lucide="message-square"
                                class="w-5 h-5 mr-3 text-gray-400 dark:text-gray-400"></i>Messages</a></li>
                    <li><a href="#" id="role-panel-link-mobile"
                            class="hidden items-center p-2 text-gray-700 hover:bg-teal-50 hover:text-[#174B3C] rounded-lg dark:text-gray-200 dark:hover:bg-gray-700 transition-colors"><i
                                data-lucide="layout-dashboard"
                                class="w-5 h-5 mr-3 text-gray-400 dark:text-gray-400"></i><span>Panel</span></a></li>
                    <li><a href="{{ url('/messages') }}?type=technical_support&openChat=true"
                            class="flex items-center p-2 text-gray-700 hover:bg-teal-50 hover:text-[#174B3C] rounded-lg dark:text-gray-200 dark:hover:bg-gray-700 transition-colors"><i
                                data-lucide="wrench" class="w-5 h-5 mr-3 text-gray-400 dark:text-gray-400"></i>Technical
                            Support</a></li>
                    <li class="flex items-center justify-between p-2 text-gray-700 dark:text-gray-200">
                        <div class="flex items-center"><i data-lucide="moon"
                                class="w-5 h-5 mr-3 text-gray-400 dark:text-gray-400"></i>Dark Mode</div>
                        <label for="dark-mode-toggle-mobile" class="inline-flex relative items-center cursor-pointer">
                            <input type="checkbox" value="" id="dark-mode-toggle-mobile"
                                class="sr-only peer dark-mode-toggle">
                            <div
                                class="w-11 h-6 bg-gray-200 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-[#174B3C]">
                            </div>
                        </label>
                    </li>
                    <li><a href="{{ url('/tracking') }}"
                            class="flex items-center p-2 text-gray-700 hover:bg-teal-50 hover:text-[#174B3C] rounded-lg dark:text-gray-200 dark:hover:bg-gray-700 transition-colors"><i
                                data-lucide="package-search"
                                class="w-5 h-5 mr-3 text-gray-400 dark:text-gray-400"></i>Track Orders</a></li>
                    <li><a href="#" onclick="showCheckoutToast('Coming soon'); return false;"
                            class="flex items-center p-2 text-gray-700 hover:bg-teal-50 hover:text-[#174B3C] rounded-lg dark:text-gray-200 dark:hover:bg-gray-700 transition-colors"><i
                                data-lucide="bot" class="w-5 h-5 mr-3 text-gray-400 dark:text-gray-400"></i>Chat Bot</a></li>
                </ul>
                <a href="{{ url('/special-order') }}"
                    class="flex items-center p-3 mt-4 rounded-xl bg-gradient-to-r from-[#D7E875] to-[#A9BE46] text-white shadow-sm hover:shadow-md transition-all"><i
                        data-lucide="sparkles" class="w-5 h-5 mr-3"></i><span class="font-bold">Special Order</span></a>
            </div>
        </div>

        <main class="w-full max-w-6xl mx-auto p-4 md:p-8">
            <div id="auth-required-message"
                class="hidden max-w-md mx-auto mt-10 text-center p-8 bg-white dark:bg-gray-800 rounded-2xl border border-gray-100 dark:border-gray-700 shadow-sm">
                <div class="w-16 h-16 mx-auto mb-4 rounded-2xl bg-teal-50 dark:bg-teal-900/30 flex items-center justify-center">
                    <i data-lucide="lock" class="w-8 h-8 text-[#174B3C] dark:text-teal-300"></i>
                </div>
                <h2 class="text-xl font-bold text-[#172822] dark:text-white mb-2 font-display">Login Required</h2>
                <p class="text-[#52635B] dark:text-gray-400 mb-5 text-sm">Please login to checkout.</p>
                <button onclick="showAuthModal()"
                    class="inline-flex items-center justify-center px-6 py-2.5 bg-[#174B3C] hover:bg-[#36715D] text-white font-semibold rounded-xl shadow-sm transition-all">Login</button>
            </div>

            <div id="checkout-content" class="hidden">
                <div id="empty-cart-message"
                    class="hidden max-w-md mx-auto mt-10 text-center p-8 bg-white dark:bg-gray-800 rounded-2xl border border-gray-100 dark:border-gray-700 shadow-sm">
                    <div class="w-16 h-16 mx-auto mb-4 rounded-2xl bg-teal-50 dark:bg-teal-900/30 flex items-center justify-center">
                        <i data-lucide="shopping-cart" class="w-8 h-8 text-[#174B3C] dark:text-teal-300"></i>
                    </div>
                    <h2 class="text-xl font-bold text-[#172822] dark:text-white mb-2 font-display">Your cart is empty</h2>
                    <p class="text-[#52635B] dark:text-gray-400 mb-5 text-sm">Add products before going to checkout.</p>
                    <a href="{{ url('/') }}"
                        class="inline-flex items-center justify-center px-6 py-2.5 bg-[#174B3C] hover:bg-[#36715D] text-white font-semibold rounded-xl shadow-sm transition-all">Browse
                        Products</a>
                </div>

                <div id="checkout-grid" class="grid grid-cols-1 lg:grid-cols-5 gap-6 items-start">
                    <section class="lg:col-span-3 space-y-6">
                        <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-100 dark:border-gray-700 p-6 shadow-sm">
                            <div class="flex items-center justify-between mb-5 pb-3 border-b border-gray-100 dark:border-gray-700">
                                <div>
                                    <p class="text-xs font-semibold uppercase tracking-wider text-[#66752A]">Delivery</p>
                                    <h2 class="text-xl font-bold text-[#172822] dark:text-white font-display">Shipping Information</h2>
                                </div>
                                <div class="w-10 h-10 rounded-xl bg-teal-50 dark:bg-teal-900/30 flex items-center justify-center">
                                    <i data-lucide="map-pin" class="w-5 h-5 text-[#174B3C] dark:text-teal-300"></i>
                                </div>
                            </div>
                            <form id="checkout-form" class="grid sm:grid-cols-2 gap-4">
                                <div class="sm:col-span-2">
                                    <label class="block text-sm font-medium text-[#172822] dark:text-gray-300 mb-1.5">Full Name *</label>
                                    <input type="text" name="shipping_name" required
                                        class="w-full px-4 py-3 border border-gray-200 rounded-xl bg-white text-[#172822] placeholder:text-gray-400 focus:outline-none focus:ring-2 focus:ring-teal-100 focus:border-[#174B3C] transition-all dark:bg-gray-900 dark:border-gray-700 dark:text-white">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-[#172822] dark:text-gray-300 mb-1.5">Phone Number *</label>
                                    <input type="tel" name="shipping_phone" required
                                        class="w-full px-4 py-3 border border-gray-200 rounded-xl bg-white text-[#172822] placeholder:text-gray-400 focus:outline-none focus:ring-2 focus:ring-teal-100 focus:border-[#174B3C] transition-all dark:bg-gray-900 dark:border-gray-700 dark:text-white">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-[#172822] dark:text-gray-300 mb-1.5">City *</label>
                                    <input type="text" name="shipping_city" required
                                        class="w-full px-4 py-3 border border-gray-200 rounded-xl bg-white text-[#172822] placeholder:text-gray-400 focus:outline-none focus:ring-2 focus:ring-teal-100 focus:border-[#174B3C] transition-all dark:bg-gray-900 dark:border-gray-700 dark:text-white">
                                </div>
                                <div class="sm:col-span-2">
                                    <label class="block text-sm font-medium text-[#172822] dark:text-gray-300 mb-1.5">Address *</label>
                                    <textarea name="shipping_address" required rows="3"
                                        class="w-full px-4 py-3 border border-gray-200 rounded-xl bg-white text-[#172822] placeholder:text-gray-400 focus:outline-none focus:ring-2 focus:ring-teal-100 focus:border-[#174B3C] transition-all dark:bg-gray-900 dark:border-gray-700 dark:text-white"></textarea>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-[#172822] dark:text-gray-300 mb-1.5">Country *</label>
                                    <input type="text" name="shipping_country" required value="Egypt"
                                        class="w-full px-4 py-3 border border-gray-200 rounded-xl bg-white text-[#172822] placeholder:text-gray-400 focus:outline-none focus:ring-2 focus:ring-teal-100 focus:border-[#174B3C] transition-all dark:bg-gray-900 dark:border-gray-700 dark:text-white">
                                </div>
                                <div class="sm:col-span-2">
                                    <label class="block text-sm font-medium text-[#172822] dark:text-gray-300 mb-1.5">Notes (Optional)</label>
                                    <textarea name="notes" rows="2" placeholder="Special instructions..."
                                        class="w-full px-4 py-3 border border-gray-200 rounded-xl bg-white text-[#172822] placeholder:text-gray-400 focus:outline-none focus:ring-2 focus:ring-teal-100 focus:border-[#174B3C] transition-all dark:bg-gray-900 dark:border-gray-700 dark:text-white"></textarea>
                                </div>
                            </form>
                        </div>

                        <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-100 dark:border-gray-700 p-6 shadow-sm">
                            <div class="flex items-center justify-between mb-4 pb-3 border-b border-gray-100 dark:border-gray-700">
                                <div>
                                    <p class="text-xs font-semibold uppercase tracking-wider text-[#66752A]">Payment</p>
                                    <h2 class="text-xl font-bold text-[#172822] dark:text-white font-display">Payment Method</h2>
                                </div>
                                <div class="w-10 h-10 rounded-xl bg-teal-50 dark:bg-teal-900/30 flex items-center justify-center">
                                    <i data-lucide="credit-card" class="w-5 h-5 text-[#174B3C] dark:text-teal-300"></i>
                                </div>
                            </div>
                            <label
                                class="flex items-center gap-3.5 p-4 border-2 border-[#174B3C]/40 rounded-2xl cursor-pointer bg-teal-50/50 dark:bg-teal-900/20 dark:border-teal-500/40">
                                <input type="radio" name="payment_method" value="cod" checked
                                    class="w-5 h-5 accent-[#174B3C]">
                                <span class="w-10 h-10 bg-emerald-100 dark:bg-green-500/20 rounded-xl flex items-center justify-center flex-shrink-0">
                                    <i data-lucide="banknote" class="w-5 h-5 text-green-600 dark:text-green-300"></i>
                                </span>
                                <span>
                                    <span class="block font-semibold text-[#172822] dark:text-white">Pay on Delivery</span>
                                    <span class="block text-sm text-[#52635B] dark:text-gray-400">Pay when you receive your order</span>
                                </span>
                            </label>
                        </div>

                        <div id="checkout-error"
                            class="hidden bg-red-50 border border-red-200 text-red-700 dark:bg-red-500/10 dark:border-red-500/30 dark:text-red-300 px-4 py-3 rounded-xl"></div>
                    </section>

                    <aside class="lg:col-span-2 bg-white dark:bg-gray-800 rounded-2xl border border-gray-100 dark:border-gray-700 p-6 shadow-sm lg:sticky lg:top-24">
                        <div class="flex items-center justify-between mb-4 pb-3 border-b border-gray-100 dark:border-gray-700">
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wider text-[#66752A]">Summary</p>
                                <h2 class="text-xl font-bold text-[#172822] dark:text-white font-display">Order Summary</h2>
                            </div>
                            <div class="w-10 h-10 rounded-xl bg-teal-50 dark:bg-teal-900/30 flex items-center justify-center">
                                <i data-lucide="receipt" class="w-5 h-5 text-[#174B3C] dark:text-teal-300"></i>
                            </div>
                        </div>
                        <div id="checkout-items" class="space-y-3"></div>
                        <div id="checkout-rewards-panel" class="hidden mt-5 rounded-xl border border-amber-200/80 bg-amber-50/70 dark:border-amber-500/20 dark:bg-amber-900/15 p-4">
                            <div class="flex items-start justify-between gap-3 mb-3">
                                <div>
                                    <p class="text-sm font-semibold text-[#172822] dark:text-white">Use points</p>
                                    <p id="checkout-points-balance" class="text-xs text-[#52635B] dark:text-gray-400">0 points available</p>
                                </div>
                                <a href="{{ url('/card-recharge') }}" class="inline-flex items-center gap-1 text-xs font-semibold text-[#174B3C] hover:text-[#36715D] dark:text-teal-300">
                                    <i data-lucide="credit-card" class="w-4 h-4"></i>
                                    Recharge
                                </a>
                            </div>
                            <div class="flex gap-2">
                                <input id="checkout-points-input" type="number" min="0" value="0"
                                    class="w-full px-3 py-2 rounded-xl border border-gray-200 bg-white text-[#172822] focus:outline-none focus:ring-2 focus:ring-teal-100 focus:border-[#174B3C] dark:bg-gray-900 dark:border-gray-700 dark:text-white">
                                <button id="checkout-use-max-points" type="button"
                                    class="px-3.5 py-2 rounded-xl bg-[#D7E875] hover:bg-[#A9BE46] text-white text-sm font-bold whitespace-nowrap transition-colors">Use Max</button>
                            </div>
                            <p id="checkout-points-help" class="mt-2 text-xs text-[#52635B] dark:text-gray-400">Points discount will be applied to the order total.</p>
                        </div>
                        <div class="mt-5 pt-4 border-t border-gray-100 dark:border-gray-700 space-y-3">
                            <div class="flex justify-between text-sm">
                                <span class="text-[#52635B] dark:text-gray-400">Subtotal</span>
                                <span id="checkout-subtotal" class="font-semibold text-[#172822] dark:text-white">$0.00</span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-[#52635B] dark:text-gray-400">Shipping</span>
                                <span class="font-semibold text-[#172822] dark:text-white">$0.00</span>
                            </div>
                            <div id="checkout-discount-row" class="hidden flex justify-between text-sm">
                                <span class="text-[#52635B] dark:text-gray-400">Points discount</span>
                                <span id="checkout-points-discount" class="font-semibold text-green-600 dark:text-green-300">-$0.00</span>
                            </div>
                            <div class="flex justify-between text-lg font-bold pt-3 border-t border-gray-100 dark:border-gray-700">
                                <span class="text-[#172822] dark:text-white font-display">Total</span>
                                <span id="checkout-total" class="text-[#174B3C] dark:text-teal-300 font-display">$0.00</span>
                            </div>
                        </div>
                        <button onclick="placeOrder()" id="place-order-btn"
                            class="mt-6 w-full py-4 text-base font-bold text-white bg-[#174B3C] hover:bg-[#36715D] rounded-2xl shadow-md hover:shadow-lg transition-all disabled:opacity-60 disabled:cursor-not-allowed">
                            Place Order
                        </button>
                    </aside>
                </div>
            </div>
        </main>

        <footer id="place-order-footer"
            class="hidden lg:hidden fixed bottom-0 left-0 right-0 md:left-64 p-4 bg-white/95 backdrop-blur border-t border-teal-100 shadow-lg z-20 dark:bg-gray-900/95 dark:border-gray-700">
            <div class="max-w-6xl mx-auto space-y-2.5">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-medium uppercase tracking-wider text-[#52635B] dark:text-gray-400">Order Total</p>
                    <p id="checkout-footer-total" class="text-xl font-bold text-[#174B3C] dark:text-teal-300 font-display">$0.00</p>
                </div>
                <button onclick="placeOrder()"
                    class="w-full px-8 py-4 text-base font-bold text-white bg-[#174B3C] hover:bg-[#36715D] rounded-2xl shadow-md hover:shadow-lg transition-all">
                    Place Order
                </button>
            </div>
        </footer>
    </div>

    <div id="success-modal" class="fixed inset-0 bg-black/60 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
        <div class="bg-white dark:bg-gray-800 rounded-2xl w-full max-w-md p-6 text-center border border-gray-100 dark:border-gray-700 shadow-2xl">
            <div class="w-20 h-20 bg-emerald-100 dark:bg-green-500/20 rounded-full flex items-center justify-center mx-auto mb-4">
                <i data-lucide="check" class="w-10 h-10 text-green-600 dark:text-green-300"></i>
            </div>
            <h2 class="text-2xl font-bold text-[#172822] dark:text-white mb-2 font-display">Order Placed!</h2>
            <p class="text-[#52635B] dark:text-gray-400 mb-4">Your order has been placed successfully.</p>
            <p class="text-sm text-[#52635B] dark:text-gray-400 mb-1">Order Number:</p>
            <p id="order-number" class="text-lg font-bold text-[#174B3C] dark:text-teal-300 mb-6 font-display">TRD-XXXXXX</p>
            <a href="{{ url('/orders') }}"
                class="inline-flex items-center justify-center px-6 py-3 bg-[#174B3C] hover:bg-[#36715D] text-white font-semibold rounded-xl shadow-sm transition-all">View
                Orders</a>
        </div>
    </div>

    <div id="auth-modal" class="fixed inset-0 bg-black/60 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
        <div class="bg-white dark:bg-gray-800 rounded-2xl w-full max-w-md p-6 relative border border-gray-100 dark:border-gray-700 shadow-2xl">
            <button onclick="hideAuthModal()" class="absolute top-4 right-4 text-gray-500 hover:text-gray-700 dark:hover:text-gray-200">
                <i data-lucide="x" class="w-6 h-6"></i>
            </button>
            <h2 class="text-2xl font-bold text-center mb-6 text-[#174B3C] dark:text-teal-300 font-display">Welcome</h2>
            <div id="auth-error"
                class="hidden bg-red-50 border border-red-200 text-red-700 dark:bg-red-500/10 dark:border-red-500/30 dark:text-red-300 px-4 py-2 rounded-xl mb-4 text-sm"></div>
            <form id="login-form" onsubmit="handleCheckoutLogin(event)">
                <div class="space-y-4">
                    <label class="block text-sm font-medium text-[#172822] dark:text-gray-300">
                        Email
                        <input type="email" name="email" required
                            class="mt-1.5 w-full px-4 py-3 border border-gray-200 rounded-xl bg-white text-[#172822] focus:outline-none focus:ring-2 focus:ring-[#174B3C] focus:border-[#174B3C] dark:bg-gray-900 dark:border-gray-700 dark:text-white">
                    </label>
                    <label class="block text-sm font-medium text-[#172822] dark:text-gray-300">
                        Password
                        <input type="password" name="password" required
                            class="mt-1.5 w-full px-4 py-3 border border-gray-200 rounded-xl bg-white text-[#172822] focus:outline-none focus:ring-2 focus:ring-[#174B3C] focus:border-[#174B3C] dark:bg-gray-900 dark:border-gray-700 dark:text-white">
                    </label>
                    <button type="submit"
                        class="w-full py-3 bg-[#174B3C] hover:bg-[#36715D] text-white font-semibold rounded-xl shadow-sm transition-all">Login</button>
                </div>
            </form>
        </div>
    </div>

    <div id="checkout-toast"
        class="fixed bottom-24 left-1/2 -translate-x-1/2 bg-[#174B3C] text-white px-5 py-2.5 rounded-xl text-sm font-semibold shadow-lg z-50 opacity-0 pointer-events-none transition-opacity dark:bg-teal-700 dark:text-white">
        <span></span>
    </div>

    <script>
        let checkoutData = {
            items: [],
            total: 0,
            reward_wallet: null,
            reward_preview: {
                requested_points: 0,
                applied_points: 0,
                discount_usd: 0,
                remaining_balance: 0,
                max_points_for_subtotal: 0,
            },
        };

        const darkModeToggles = document.querySelectorAll('.dark-mode-toggle');
        const html = document.documentElement;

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

        function showCheckoutToast(message) {
            const toast = document.getElementById('checkout-toast');
            const text = toast?.querySelector('span');
            if (!toast || !text) return;

            text.textContent = message;
            toast.classList.remove('opacity-0', 'pointer-events-none');
            toast.classList.add('opacity-100');
            setTimeout(() => {
                toast.classList.remove('opacity-100');
                toast.classList.add('opacity-0', 'pointer-events-none');
            }, 2000);
        }

        function updateMobileAuthUI() {
            if (window.lucide) lucide.createIcons();
        }

        async function handleCheckoutLogout() {
            await api.logout();
            updateAuthUI();
            updateMobileAuthUI();
            initCheckout();
            if (typeof refreshNotificationBadges === 'function') refreshNotificationBadges();
        }

        async function handleCheckoutLogin(event) {
            event.preventDefault();
            const form = event.target;
            const errorEl = document.getElementById('auth-error');

            try {
                await api.login(form.querySelector('[name="email"]').value, form.querySelector('[name="password"]').value);
                hideAuthModal();
                form.reset();
                if (errorEl) errorEl.classList.add('hidden');
                updateAuthUI();
                updateMobileAuthUI();
                initCheckout();
                if (typeof refreshNotificationBadges === 'function') refreshNotificationBadges();
                showCheckoutToast('Login successful');
            } catch (error) {
                if (errorEl) {
                    errorEl.textContent = error.message;
                    errorEl.classList.remove('hidden');
                }
            }
        }

        function escapeHtml(value) {
            return String(value ?? '').replace(/[&<>"']/g, (char) => ({
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#39;',
            }[char]));
        }

        function selectedOptionsEntries(options) {
            if (typeof options === 'string') {
                try {
                    options = JSON.parse(options);
                } catch (error) {
                    options = {};
                }
            }

            if (!options || typeof options !== 'object' || Array.isArray(options)) {
                return [];
            }

            return Object.entries(options).filter(([, value]) => value !== null && value !== '');
        }

        function renderSelectedOptions(options) {
            const entries = selectedOptionsEntries(options);
            if (!entries.length) return '';

            return `
                <p class="text-xs text-gray-500 dark:text-gray-400 flex flex-wrap gap-1 mt-1">
                    ${entries.map(([name, value]) => `<span>${escapeHtml(name)}: ${escapeHtml(value)}</span>`).join('<span>-</span>')}
                </p>
            `;
        }

        function initCheckout() {
            const authMsg = document.getElementById('auth-required-message');
            const content = document.getElementById('checkout-content');
            const footer = document.getElementById('place-order-footer');

            if (!api.isAuthenticated()) {
                authMsg.classList.remove('hidden');
                content.classList.add('hidden');
                footer.classList.add('hidden');
                return;
            }

            authMsg.classList.add('hidden');
            content.classList.remove('hidden');
            footer.classList.add('hidden');
            loadCheckoutData();
        }

        async function loadCheckoutData() {
            try {
                const cart = await api.getCart();
                checkoutData = {
                    ...checkoutData,
                    items: cart.items || [],
                    total: cart.total || 0,
                    reward_wallet: cart.reward_wallet || null,
                };
                renderCheckoutItems(checkoutData.items, checkoutData.total);
            } catch (error) {
                showError(error.message || 'Failed to load cart');
            }
        }

        function renderCheckoutItems(items, subtotal) {
            const container = document.getElementById('checkout-items');
            const emptyMessage = document.getElementById('empty-cart-message');
            const checkoutGrid = document.getElementById('checkout-grid');
            const footer = document.getElementById('place-order-footer');

            if (!items || items.length === 0) {
                container.innerHTML = '';
                emptyMessage.classList.remove('hidden');
                checkoutGrid.classList.add('hidden');
                footer.classList.add('hidden');
                checkoutData.reward_preview = rewardPreviewForPoints(0);
                updateRewardsPanel();
                updateTotals(0);
                lucide.createIcons();
                return;
            }

            emptyMessage.classList.add('hidden');
            checkoutGrid.classList.remove('hidden');
            footer.classList.remove('hidden');

            container.innerHTML = items.map(item => {
                const image = item.product?.image;
                const priceType = item.supplier_name || (item.price_type === 'factory' ? 'Factory' : 'TradyB Store');
                const priceTypeClasses = item.price_type === 'factory'
                    ? 'bg-gray-100 text-gray-700 dark:bg-gray-700 dark:text-gray-200'
                    : 'bg-orange-100 text-orange-900 border border-orange-200 dark:bg-orange-500/20 dark:text-orange-200 dark:border-orange-500/30';
                const stock = Number.isFinite(Number(item.product?.stock)) ? Number(item.product.stock) : null;

                return `
                    <div class="flex items-start gap-3 bg-[#F3F1E9] dark:bg-gray-900/60 p-3.5 rounded-xl border border-gray-100 dark:border-gray-700">
                        ${image ? `<img src="${escapeHtml(image)}" alt="${escapeHtml(item.product?.name || 'Product')}" class="w-14 h-14 rounded-xl object-cover border border-gray-100 dark:border-gray-700 flex-shrink-0">` : `<div class="w-14 h-14 bg-teal-50/60 dark:bg-gray-700 rounded-xl flex items-center justify-center flex-shrink-0"><i data-lucide="package" class="w-5 h-5 text-[#174B3C]/40 dark:text-gray-400"></i></div>`}
                        <div class="flex-1 min-w-0">
                            <p class="font-semibold text-[#172822] dark:text-white truncate">${escapeHtml(item.product?.name || 'Product')}</p>
                            <p class="text-xs text-[#52635B] dark:text-gray-400 flex items-center gap-1.5 flex-wrap mt-1">
                                <span>${escapeHtml(item.pricingTier?.tier_label || item.pricing_tier?.tier_label || item.tier_label || 'Standard')}</span>
                                ${item.price_type ? `<span class="px-2 py-0.5 rounded-full text-[11px] font-semibold ${priceTypeClasses}">${escapeHtml(priceType)}${item.supplier_id ? ` · #${escapeHtml(item.supplier_id)}` : ''}</span>` : ''}
                            </p>
                            ${renderSelectedOptions(item.selected_options)}
                            <p class="text-sm text-[#52635B] dark:text-gray-400 mt-1">${Number(item.quantity || 0)} x ${window.TradyCurrency.formatDualPrice(item.unit_price || 0)}</p>
                            ${stock !== null ? `<p class="text-xs text-gray-400 dark:text-gray-500 mt-1">Available stock: ${stock}</p>` : ''}
                        </div>
                        <p class="font-bold text-[#174B3C] dark:text-teal-300 whitespace-nowrap">${window.TradyCurrency.formatDualPrice((item.unit_price || 0) * (item.quantity || 0))}</p>
                    </div>
                `;
            }).join('');

            updateRewardsPanel();
            lucide.createIcons();
        }

        function rewardPreviewForPoints(points) {
            const wallet = checkoutData.reward_wallet || {};
            const balance = Number(wallet.points_balance || 0);
            const pointsPerUsd = Math.max(0.01, Number(wallet.points_per_usd || 100));
            const subtotal = Math.max(0, Number(checkoutData.total || 0));
            const requestedPoints = Math.max(0, Math.floor(Number(points || 0)));
            const maxPointsForSubtotal = Math.floor(subtotal * pointsPerUsd);
            const appliedPoints = Math.min(requestedPoints, balance, maxPointsForSubtotal);
            const discountUsd = Math.min(subtotal, Math.round((appliedPoints / pointsPerUsd) * 100) / 100);

            return {
                points_balance: balance,
                points_per_usd: pointsPerUsd,
                requested_points: requestedPoints,
                applied_points: appliedPoints,
                discount_usd: discountUsd,
                remaining_balance: Math.max(0, balance - appliedPoints),
                max_points_for_subtotal: maxPointsForSubtotal,
            };
        }

        function updateRewardsPanel() {
            const panel = document.getElementById('checkout-rewards-panel');
            const balanceEl = document.getElementById('checkout-points-balance');
            const input = document.getElementById('checkout-points-input');
            const help = document.getElementById('checkout-points-help');
            const wallet = checkoutData.reward_wallet || {};
            const hasWallet = !!checkoutData.reward_wallet;
            const balance = Number(wallet.points_balance || 0);
            const pointsPerUsd = Number(wallet.points_per_usd || 100);
            const maxPoints = Math.min(balance, Math.floor(Number(checkoutData.total || 0) * Math.max(0.01, pointsPerUsd)));

            if (!hasWallet || balance <= 0 || Number(checkoutData.total || 0) <= 0) {
                panel.classList.toggle('hidden', !hasWallet);
                checkoutData.reward_preview = rewardPreviewForPoints(0);
                if (input) input.value = 0;
                if (balanceEl) balanceEl.textContent = `${balance.toLocaleString()} points available`;
                if (help) help.textContent = balance > 0 ? 'Points can be used when your cart has a payable total.' : 'Recharge a card to add points.';
                updateTotals(checkoutData.total);
                return;
            }

            panel.classList.remove('hidden');
            input.max = maxPoints;
            const requested = Math.max(0, Math.floor(Number(input.value || 0)));
            checkoutData.reward_preview = rewardPreviewForPoints(requested);

            balanceEl.textContent = `${balance.toLocaleString()} points available · ${pointsPerUsd.toLocaleString()} points = $1`;
            help.textContent = checkoutData.reward_preview.applied_points > 0
                ? `${checkoutData.reward_preview.applied_points.toLocaleString()} points will discount ${window.TradyCurrency.formatDualPrice(checkoutData.reward_preview.discount_usd)}.`
                : `You can use up to ${maxPoints.toLocaleString()} points on this cart.`;

            updateTotals(checkoutData.total);
        }

        function updateTotals(subtotal) {
            subtotal = parseFloat(subtotal) || 0;
            const discount = Number(checkoutData.reward_preview?.discount_usd || 0);
            const total = Math.max(0, subtotal - discount);
            const discountRow = document.getElementById('checkout-discount-row');

            document.getElementById('checkout-subtotal').textContent = window.TradyCurrency.formatDualPrice(subtotal);
            document.getElementById('checkout-total').textContent = window.TradyCurrency.formatDualPrice(total);
            document.getElementById('checkout-footer-total').textContent = window.TradyCurrency.formatDualPrice(total);
            document.getElementById('checkout-points-discount').textContent = `-${window.TradyCurrency.formatDualPrice(discount)}`;
            discountRow.classList.toggle('hidden', discount <= 0);
        }

        function setPlaceOrderBusy(isBusy) {
            const button = document.getElementById('place-order-btn');
            button.disabled = isBusy;
            button.textContent = isBusy ? 'Placing Order...' : 'Place Order';
        }

        async function placeOrder() {
            const form = document.getElementById('checkout-form');

            if (!form.reportValidity()) {
                return;
            }

            const formData = new FormData(form);
            const orderData = {
                shipping_name: formData.get('shipping_name'),
                shipping_phone: formData.get('shipping_phone'),
                shipping_address: formData.get('shipping_address'),
                shipping_city: formData.get('shipping_city'),
                shipping_country: formData.get('shipping_country'),
                notes: formData.get('notes'),
                points_to_apply: checkoutData.reward_preview?.applied_points || 0,
            };

            document.getElementById('checkout-error').classList.add('hidden');
            setPlaceOrderBusy(true);

            try {
                const result = await api.createOrder(orderData);
                document.getElementById('order-number').textContent = result.order.order_number;
                document.getElementById('success-modal').classList.remove('hidden');
                document.getElementById('place-order-footer').classList.add('hidden');
                lucide.createIcons();
            } catch (error) {
                showError(error.message || 'Failed to place order');
                await loadCheckoutData();
            } finally {
                setPlaceOrderBusy(false);
            }
        }

        function showError(message) {
            const errorEl = document.getElementById('checkout-error');
            errorEl.textContent = message;
            errorEl.classList.remove('hidden');
            errorEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }

        document.addEventListener('DOMContentLoaded', () => {
            initDarkMode();
            updateAuthUI();
            updateMobileAuthUI();
            initCheckout();
            if (typeof refreshNotificationBadges === 'function') refreshNotificationBadges();
            document.getElementById('menu-btn')?.addEventListener('click', openMenu);
            document.getElementById('close-menu-btn')?.addEventListener('click', closeMenu);
            document.getElementById('overlay')?.addEventListener('click', closeMenu);
            document.getElementById('checkout-points-input')?.addEventListener('input', updateRewardsPanel);
            document.getElementById('checkout-use-max-points')?.addEventListener('click', () => {
                const wallet = checkoutData.reward_wallet || {};
                const maxPoints = Math.min(
                    Number(wallet.points_balance || 0),
                    Math.floor(Number(checkoutData.total || 0) * Math.max(0.01, Number(wallet.points_per_usd || 100)))
                );
                document.getElementById('checkout-points-input').value = maxPoints;
                updateRewardsPanel();
            });
            lucide.createIcons();
        });
    </script>
</body>

</html>
