<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cart - TradyB</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <!-- API Service -->
    <script src="{{ asset('js/api.js') }}"></script>
    <script src="{{ asset('js/currency.js') }}"></script>

    <!-- Custom Font -->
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
            font-family: 'Inter', sans-serif;
        }
        .dark body {
            background-color: var(--Trady-surface);
        }
        .font-display {
            font-family: 'Space Grotesk', sans-serif;
        }
        .mobile-container {
            margin: 0 auto;
            background-color: var(--Trady-surface);
            min-height: 100vh;
            box-shadow: 0 4px 12px rgba(37, 43, 51, 0.08);
        }
        .no-scroll {
            overflow: hidden;
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/Trady.css') }}">
</head>

<body data-page="cart" class="flex justify-center">
    <nav id="side-menuDesktop"
        class="absolute md:fixed top-0 left-0 w-3/4 max-w-xs md:w-64 bg-white border-r-2 border-r-[#174B3C]/15 shadow-md z-50 transform -translate-x-full md:translate-x-0 transition-transform duration-300 ease-in-out dark:bg-gray-800 dark:border-r dark:border-gray-700 flex flex-col flex-shrink-0 h-screen">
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
                            class="flex items-center p-2 text-gray-700 hover:bg-teal-50 hover:text-[#174B3C] rounded-lg dark:text-gray-200 dark:hover:bg-gray-700 transition-colors"><i
                                data-lucide="home" class="w-5 h-5 mr-3 text-gray-400 dark:text-gray-400"></i>Home</a></li>
                    <li><a href="{{ url('/notifications') }}"
                            class="flex items-center p-2 text-gray-700 hover:bg-teal-50 hover:text-[#174B3C] rounded-lg dark:text-gray-200 dark:hover:bg-gray-700 transition-colors"><i
                                data-lucide="bell" class="w-5 h-5 mr-3 text-gray-400 dark:text-gray-400"></i>Notifications
                            <span data-notification-badge
                                class="hidden ml-auto min-w-5 h-5 px-1.5 text-[10px] font-bold leading-5 text-center text-white bg-rose-500 rounded-full"></span>
                        </a></li>
                    <li><a href="{{ url('/orders') }}"
                            class="flex items-center p-2 text-gray-700 hover:bg-teal-50 hover:text-[#174B3C] rounded-lg dark:text-gray-200 dark:hover:bg-gray-700 transition-colors"><i
                                data-lucide="clipboard-list"
                                class="w-5 h-5 mr-3 text-gray-400 dark:text-gray-400"></i>Orders</a></li>
                    <li><a href="{{ url('/messages') }}"
                            class="flex items-center p-2 text-gray-700 hover:bg-teal-50 hover:text-[#174B3C] rounded-lg dark:text-gray-200 dark:hover:bg-gray-700 transition-colors"><i
                                data-lucide="message-square"
                                class="w-5 h-5 mr-3 text-gray-400 dark:text-gray-400"></i>Messages</a></li>
                    <li id="login-btn-desktop">
                        <a href="#" onclick="showAuthModal(); return false;"
                            class="flex items-center p-2 text-gray-700 hover:bg-teal-50 hover:text-[#174B3C] rounded-lg dark:text-gray-200 dark:hover:bg-gray-700 transition-colors"><i
                                data-lucide="user" class="w-5 h-5 mr-3 text-gray-400 dark:text-gray-400"></i>Login</a>
                    </li>
                    <li id="logout-btn-desktop" class="hidden">
                        <div class="flex flex-col">
                            <div class="flex items-center p-2 text-[#174B3C] dark:text-teal-300 font-medium">
                                <i data-lucide="user-check" class="w-5 h-5 mr-3"></i>
                                <span id="user-name-display">Logged in</span>
                            </div>
                            <a href="#" id="role-panel-link-desktop"
                                class="hidden items-center p-2 text-gray-700 hover:bg-teal-50 hover:text-[#174B3C] rounded-lg dark:text-gray-200 dark:hover:bg-gray-700 ml-6 transition-colors"><i
                                    data-lucide="layout-dashboard" class="w-5 h-5 mr-3 text-gray-400 dark:text-gray-400"></i><span>Panel</span></a>
                            <a href="#" onclick="handleCartLogout(); return false;"
                                class="flex items-center p-2 text-gray-700 hover:bg-teal-50 hover:text-[#174B3C] rounded-lg dark:text-gray-200 dark:hover:bg-gray-700 ml-6 transition-colors"><i
                                    data-lucide="log-out" class="w-5 h-5 mr-3 text-gray-400 dark:text-gray-400"></i>Logout</a>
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
                        <label for="dark-mode-toggle-desktop"
                            class="inline-flex relative items-center cursor-pointer"><input type="checkbox" value=""
                                id="dark-mode-toggle-desktop" class="dark-mode-toggle sr-only peer">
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
                <div class="mt-4 pt-4 border-t border-gray-100 dark:border-gray-700">
                    <a href="{{ url('/special-order') }}"
                        class="flex items-center p-2.5 rounded-xl bg-gradient-to-r from-[#D7E875] to-[#A9BE46] text-white shadow-sm hover:shadow-md transition-all">
                        <i data-lucide="sparkles" class="w-5 h-5 mr-3"></i>
                        <span class="font-bold">Special Order</span>
                    </a>
                </div>
            </div>
        </div>
    </nav>
    <div class="absolute md:relative top-0 left-0 w-3/4 max-w-xs md:w-64 bg-white shadow-l z-30 transform
        -translate-x-full md:translate-x-0 transition-transform duration-300 ease-in-out dark:bg-gray-800 dark:border-r
        dark:border-gray-700 flex flex-col flex-shrink-0"></div>

    <div class="mobile-container w-full relative pb-28 overflow-hidden bg-[#F3F1E9] dark:bg-gray-900">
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
                                data-lucide="home" class="w-5 h-5 mr-3 text-gray-400 dark:text-gray-400"></i>Home</a></li>
                    <li><a href="{{ url('/notifications') }}"
                            class="flex items-center p-2 text-gray-700 hover:bg-teal-50 hover:text-[#174B3C] rounded-lg dark:text-gray-200 dark:hover:bg-gray-700 transition-colors"><i
                                data-lucide="bell" class="w-5 h-5 mr-3 text-gray-400 dark:text-gray-400"></i>Notifications
                            <span data-notification-badge
                                class="hidden ml-auto min-w-5 h-5 px-1.5 text-[10px] font-bold leading-5 text-center text-white bg-rose-500 rounded-full"></span>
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
                    class="flex items-center p-3 mt-4 rounded-xl bg-gradient-to-r from-[#D7E875] to-[#A9BE46] text-white shadow-sm hover:shadow-md transition-all">
                    <i data-lucide="sparkles" class="w-5 h-5 mr-3"></i>
                    <span class="font-bold">Special Order</span>
                </a>
            </div>
        </div>

        <div id="overlay" class="absolute inset-0 bg-black bg-opacity-40 z-40 hidden"></div>

        <header
            class="flex items-center justify-between p-4 bg-white/95 backdrop-blur border-b border-teal-100 sticky top-0 z-10 dark:bg-gray-800/95 dark:border-gray-700">
            <div class="flex items-center gap-3">
                <button id="menu-btn" class="md:hidden p-2 -ml-2 rounded-xl hover:bg-teal-50 dark:hover:bg-gray-700">
                    <i data-lucide="menu" class="w-6 h-6 text-[#174B3C] dark:text-gray-200"></i>
                </button>
                <div>
                    <h1
                        class="text-xl md:text-2xl font-bold text-[#174B3C] dark:text-teal-300 font-display">
                        Cart
                    </h1>
                    <p id="cart-subtitle" class="text-xs text-[#52635B] dark:text-gray-400">Review your items</p>
                </div>
            </div>
            <a href="{{ url('/') }}"
                class="hidden sm:inline-flex items-center gap-2 px-3.5 py-2 text-sm font-semibold text-[#174B3C] border border-[#174B3C]/20 hover:bg-teal-50 rounded-xl dark:text-teal-300 dark:border-teal-500/30 dark:hover:bg-teal-900/20 transition-colors">
                <i data-lucide="shopping-bag" class="w-4 h-4"></i>
                <span>Shop</span>
            </a>
        </header>

        <main class="p-4 md:p-8 max-w-6xl mx-auto">
            <!-- Auth Required Message -->
            <div id="auth-required-message" class="hidden max-w-md mx-auto mt-8 text-center bg-white dark:bg-gray-800 rounded-2xl border border-gray-100 dark:border-gray-700 p-8 shadow-sm">
                <div class="w-16 h-16 mx-auto mb-4 rounded-2xl bg-teal-50 dark:bg-teal-900/30 flex items-center justify-center">
                    <i data-lucide="lock" class="w-8 h-8 text-[#174B3C] dark:text-teal-300"></i>
                </div>
                <h2 class="text-xl font-bold text-[#172822] dark:text-white mb-2 font-display">Login Required</h2>
                <p class="text-[#52635B] dark:text-gray-400 mb-5 text-sm">Please login to view your cart</p>
                <button onclick="showAuthModal()" class="px-6 py-2.5 bg-[#174B3C] hover:bg-[#36715D] text-white font-semibold rounded-xl shadow-sm transition-all">
                    Login
                </button>
            </div>

            <!-- Cart Items -->
            <div id="cart-content">
                <div class="mb-6">
                    <h2 class="text-2xl md:text-3xl font-bold text-[#172822] dark:text-white font-display">Your Cart</h2>
                    <div class="w-10 h-1 bg-[#D7E875] rounded-full mt-1.5"></div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
                    <!-- Left Column: Cart Items (2/3 width on desktop) -->
                    <div class="lg:col-span-2">
                        <div id="cart-items-list" class="space-y-4"></div>
                    </div>

                    <!-- Right Column: Order Summary (1/3 width on desktop) -->
                    <aside class="lg:col-span-1 lg:sticky lg:top-24 bg-white dark:bg-gray-800 rounded-2xl border border-gray-100 dark:border-gray-700 p-6 shadow-sm">
                        <div class="flex items-center justify-between mb-4 pb-3 border-b border-gray-100 dark:border-gray-700">
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wider text-[#66752A]">Summary</p>
                                <h3 class="text-xl font-bold text-[#172822] dark:text-white font-display">Order Summary</h3>
                            </div>
                            <div class="w-9 h-9 rounded-xl bg-teal-50 dark:bg-teal-900/30 flex items-center justify-center">
                                <i data-lucide="receipt" class="w-4 h-4 text-[#174B3C] dark:text-teal-300"></i>
                            </div>
                        </div>

                        <div class="space-y-3 text-sm">
                            <div class="flex justify-between items-center">
                                <span class="text-[#52635B] dark:text-gray-400">Subtotal</span>
                                <span id="subtotal-amount" class="font-semibold text-[#172822] dark:text-white">$0.00</span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-[#52635B] dark:text-gray-400">Shipping</span>
                                <span id="shipping-amount" class="font-semibold text-[#172822] dark:text-white">$0.00</span>
                            </div>
                        </div>

                        <div id="cart-rewards-row" class="hidden mt-4 rounded-xl bg-amber-50/80 dark:bg-amber-900/15 border border-amber-200/80 dark:border-amber-500/25 p-3.5">
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <p class="text-sm font-semibold text-[#172822] dark:text-white">Points available</p>
                                    <p id="cart-points-summary" class="text-xs text-[#52635B] dark:text-gray-400 mt-0.5">0 points</p>
                                </div>
                                <a href="{{ url('/card-recharge') }}" class="inline-flex items-center gap-1 text-xs font-semibold text-[#174B3C] hover:text-[#36715D] dark:text-teal-300">
                                    <i data-lucide="credit-card" class="w-4 h-4"></i>
                                    Recharge
                                </a>
                            </div>
                        </div>

                        <div class="flex justify-between items-center font-bold text-lg border-t border-gray-100 dark:border-gray-700 pt-4 mt-4">
                            <span class="text-[#172822] dark:text-white font-display">Total</span>
                            <span id="total-amount" class="text-xl text-[#174B3C] dark:text-teal-300 font-display">$0.00</span>
                        </div>

                        <button onclick="window.location.href='{{ url('/checkout') }}'"
                            class="hidden lg:flex w-full mt-5 py-3.5 items-center justify-center gap-2 text-base font-bold text-white bg-[#174B3C] hover:bg-[#36715D] rounded-2xl shadow-sm hover:shadow-md transition-all active:scale-[0.99]">
                            <span>Proceed to Checkout</span>
                            <i data-lucide="arrow-right" class="w-4 h-4"></i>
                        </button>
                    </aside>
                </div>
            </div>
        </main>

        <!-- Fixed Checkout Button (Mobile) -->
        <footer id="checkout-footer" class="lg:hidden fixed bottom-0 left-0 right-0 w-full max-w-[420px] md:left-64 md:w-auto md:max-w-none mx-auto md:mx-0 p-4 bg-white/95 backdrop-blur border-t rounded-t-2xl border-teal-100 shadow-lg z-10 dark:bg-gray-900/95 dark:border-gray-700">
            <div class="flex justify-center">
                <button onclick="window.location.href='{{ url('/checkout') }}'" id="checkout-btn"
                    class="w-full py-3.5 text-base font-bold text-white bg-[#174B3C] hover:bg-[#36715D] rounded-2xl shadow-md hover:shadow-lg transition-all">
                    Proceed to Checkout
                </button>
            </div>
        </footer>
    </div>

    <!-- Auth Modal -->
    <div id="auth-modal" class="fixed inset-0 bg-black/60 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
        <div class="bg-white dark:bg-gray-800 rounded-2xl w-full max-w-md p-6 relative border border-gray-100 dark:border-gray-700 shadow-2xl">
            <button onclick="hideAuthModal()" class="absolute top-4 right-4 text-gray-400 hover:text-gray-600 dark:text-gray-300">
                <i data-lucide="x" class="w-6 h-6"></i>
            </button>
            <h2 class="text-2xl font-bold text-center mb-6 text-[#174B3C] dark:text-teal-300 font-display">Welcome to TradyB</h2>
            <div id="auth-error" class="hidden bg-red-50 border border-red-200 text-red-700 px-4 py-2 rounded-xl mb-4 text-sm"></div>
            <form id="login-form" onsubmit="handleLogin(event)">
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-[#172822] dark:text-gray-300 mb-1">Email</label>
                        <input type="email" name="email" required class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#174B3C] focus:border-[#174B3C] dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-[#172822] dark:text-gray-300 mb-1">Password</label>
                        <input type="password" name="password" required class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#174B3C] focus:border-[#174B3C] dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                    </div>
                    <button type="submit" class="w-full py-3 bg-[#174B3C] hover:bg-[#36715D] text-white font-semibold rounded-xl shadow-sm transition-all">Login</button>
                </div>
            </form>
            <div class="mt-4 text-center text-sm text-[#52635B] dark:text-gray-400">
                Don't have an account? <button onclick="toggleAuthForm('register')" class="text-[#174B3C] dark:text-teal-300 font-semibold hover:underline">Register</button>
            </div>
            <form id="register-form" onsubmit="handleRegister(event)" class="hidden">
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-[#172822] dark:text-gray-300 mb-1">Name</label>
                        <input type="text" name="name" required class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#174B3C] focus:border-[#174B3C] dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-[#172822] dark:text-gray-300 mb-1">Email</label>
                        <input type="email" name="email" required class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#174B3C] focus:border-[#174B3C] dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-[#172822] dark:text-gray-300 mb-1">Password</label>
                        <input type="password" name="password" required class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#174B3C] focus:border-[#174B3C] dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-[#172822] dark:text-gray-300 mb-1">Confirm Password</label>
                        <input type="password" name="password_confirmation" required class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#174B3C] focus:border-[#174B3C] dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                    </div>
                    <button type="submit" class="w-full py-3 bg-[#174B3C] hover:bg-[#36715D] text-white font-semibold rounded-xl shadow-sm transition-all">Register</button>
                </div>
            </form>
            <div class="mt-4 text-center text-sm text-[#52635B] dark:text-gray-400 hidden" id="back-to-login">
                Already have an account? <button onclick="toggleAuthForm('login')" class="text-[#174B3C] dark:text-teal-300 font-semibold hover:underline">Login</button>
            </div>
        </div>
    </div>

    <script>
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

        function toggleAuthForm(form) {
            document.getElementById('login-form').classList.toggle('hidden', form !== 'login');
            document.getElementById('register-form').classList.toggle('hidden', form !== 'register');
            document.getElementById('back-to-login').classList.toggle('hidden', form !== 'register');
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

        async function handleCartLogout() {
            await api.logout();
            updateAuthUI();
            loadCartFromAPI();
            refreshNotificationBadges();
        }

        function updateMobileAuthUI() {
            if (window.lucide) lucide.createIcons();
        }

        async function loadCartFromAPI() {
            const authMsg = document.getElementById('auth-required-message');
            const cartContent = document.getElementById('cart-content');
            const checkoutFooter = document.getElementById('checkout-footer');

            if (!api.isAuthenticated()) {
                authMsg.classList.remove('hidden');
                cartContent.classList.add('hidden');
                checkoutFooter.classList.add('hidden');
                updateRewardsSummary(null);
                return;
            }

            authMsg.classList.add('hidden');
            cartContent.classList.remove('hidden');
            checkoutFooter.classList.remove('hidden');

            try {
                const cart = await api.getCart();
                renderCartItems(cart.items);
                updateRewardsSummary(cart.reward_wallet);
                updateTotals(cart.total);
            } catch (error) {
                console.log('Could not load cart:', error);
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
                    ${entries.map(([name, value]) => `<span>${escapeHtml(name)}: ${escapeHtml(value)}</span>`).join('<span>·</span>')}
                </p>
            `;
        }

        function renderCartItems(items) {
            const container = document.getElementById('cart-items-list');
            
            if (!items || items.length === 0) {
                container.innerHTML = `
                    <div class="text-center py-12 px-6 bg-white dark:bg-gray-800 rounded-2xl border border-gray-100 dark:border-gray-700 shadow-sm">
                        <div class="w-16 h-16 mx-auto mb-4 rounded-2xl bg-teal-50 dark:bg-teal-900/30 flex items-center justify-center">
                            <i data-lucide="shopping-cart" class="w-8 h-8 text-[#174B3C] dark:text-teal-300"></i>
                        </div>
                        <h3 class="text-lg font-bold text-[#172822] dark:text-white mb-1 font-display">Your cart is empty</h3>
                        <p class="text-sm text-[#52635B] dark:text-gray-400 max-w-xs mx-auto">Discover factory-direct deals and verified suppliers to fill your cart.</p>
                        <a href="{{ url('/') }}" class="inline-block mt-5 px-6 py-2.5 bg-[#174B3C] hover:bg-[#36715D] text-white font-semibold rounded-xl shadow-sm transition-all">Browse Products</a>
                    </div>
                `;
                lucide.createIcons();
                return;
            }

            container.innerHTML = items.map(item => `
                <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-100 dark:border-gray-700 p-4 flex items-start gap-4 shadow-sm hover:border-[#174B3C]/25 transition-all">
                    ${item.product && item.product.image 
                        ? `<img src="${item.product.image}" alt="${item.product.name}" class="w-20 h-20 object-cover rounded-xl flex-shrink-0 border border-gray-100 dark:border-gray-700">`
                        : `<div class="w-20 h-20 bg-teal-50/60 dark:bg-gray-700 rounded-xl flex items-center justify-center flex-shrink-0"><i data-lucide="package" class="w-8 h-8 text-[#174B3C]/40 dark:text-gray-400"></i></div>`
                    }
                    <div class="flex-1 min-w-0">
                        <div class="flex items-start justify-between gap-2">
                            <div class="min-w-0">
                                <p class="text-xs text-[#52635B] dark:text-gray-400 flex items-center gap-1.5 flex-wrap mb-0.5">
                                    <span>${item.pricingTier?.tier_label || item.pricing_tier?.tier_label || 'Standard'}</span>
                                    ${item.price_type ? `<span class="px-2 py-0.5 rounded-full text-[11px] font-semibold ${item.price_type === 'factory' ? 'bg-gray-100 text-gray-700 dark:bg-gray-700 dark:text-gray-200' : 'bg-orange-100 text-orange-900 border border-orange-200 dark:bg-orange-500/20 dark:text-orange-200 dark:border-orange-500/30'}">${escapeHtml(item.supplier_name || (item.price_type === 'factory' ? 'Factory' : 'TradyB Store'))}${item.supplier_id ? ` · #${escapeHtml(item.supplier_id)}` : ''}</span>` : ''}
                                </p>
                                <h3 class="font-semibold text-[#172822] dark:text-white text-sm md:text-base leading-snug truncate">${item.product?.name || 'Product'}</h3>
                            </div>
                            <p class="font-bold text-[#174B3C] dark:text-teal-300 text-sm md:text-base whitespace-nowrap">${window.TradyCurrency.formatDualPrice((item.unit_price || 0) * item.quantity)}</p>
                        </div>
                        ${renderSelectedOptions(item.selected_options)}
                        <p class="text-xs text-[#52635B] dark:text-gray-400 mt-1">${window.TradyCurrency.formatDualPrice(item.unit_price || 0)} each</p>
                        <div class="flex items-center gap-3 mt-3">
                            <div class="flex items-center rounded-xl border border-gray-200 dark:border-gray-600 overflow-hidden bg-gray-50/60 dark:bg-gray-900/40">
                                <button onclick="updateQuantity(${item.id}, ${item.quantity - 1})" class="px-3 py-1 hover:bg-teal-50 dark:hover:bg-gray-700 text-[#174B3C] dark:text-teal-300 font-bold transition-colors">−</button>
                                <span class="px-3 py-1 font-semibold text-sm text-[#172822] dark:text-white">${item.quantity}</span>
                                <button onclick="updateQuantity(${item.id}, ${item.quantity + 1})" class="px-3 py-1 hover:bg-teal-50 dark:hover:bg-gray-700 text-[#174B3C] dark:text-teal-300 font-bold transition-colors">+</button>
                            </div>
                            <button onclick="removeCartItem(${item.id})" class="p-1.5 rounded-lg text-red-400 hover:text-red-600 hover:bg-red-50 dark:hover:bg-red-900/20 transition" title="Remove item">
                                <i data-lucide="trash-2" class="w-4 h-4"></i>
                            </button>
                        </div>
                    </div>
                </div>
            `).join('');

            lucide.createIcons();
        }

        function updateTotals(subtotal) {
            subtotal = parseFloat(subtotal) || 0;
            const shipping = 0;
            const total = subtotal + shipping;

            document.getElementById('subtotal-amount').textContent = window.TradyCurrency.formatDualPrice(subtotal);
            document.getElementById('shipping-amount').textContent = window.TradyCurrency.formatDualPrice(shipping);
            document.getElementById('total-amount').textContent = window.TradyCurrency.formatDualPrice(total);
        }

        function updateRewardsSummary(wallet) {
            const row = document.getElementById('cart-rewards-row');
            const summary = document.getElementById('cart-points-summary');
            if (!row || !summary || !wallet) {
                row?.classList.add('hidden');
                return;
            }

            const balance = Number(wallet.points_balance || 0);
            row.classList.remove('hidden');
            summary.textContent = balance > 0
                ? `${balance.toLocaleString()} points · up to ${window.TradyCurrency.formatDualPrice(wallet.max_discount_usd || 0)} off this cart`
                : 'No points yet. Recharge a card to add points.';
            lucide.createIcons();
        }

        async function updateQuantity(id, quantity) {
            if (quantity < 1) {
                await removeCartItem(id);
                return;
            }
            try {
                await api.updateCartItem(id, quantity);
                loadCartFromAPI();
                showToast('Cart updated');
            } catch (error) {
                showToast(error.message || 'Failed to update cart');
            }
        }

        async function removeCartItem(id) {
            try {
                await api.removeFromCart(id);
                showToast('Item removed');
                loadCartFromAPI();
            } catch (error) {
                showToast('Failed to remove item');
            }
        }

        function showToast(message) {
            const toast = document.createElement('div');
            toast.className = 'fixed bottom-24 left-1/2 -translate-x-1/2 bg-[#174B3C] text-white px-5 py-2.5 rounded-xl text-sm font-medium shadow-lg z-50';
            toast.textContent = message;
            document.body.appendChild(toast);
            setTimeout(() => toast.remove(), 2000);
        }

        document.addEventListener('DOMContentLoaded', () => {
            initDarkMode();
            updateAuthUI();
            loadCartFromAPI();
            document.getElementById('menu-btn')?.addEventListener('click', openMenu);
            document.getElementById('close-menu-btn')?.addEventListener('click', closeMenu);
            document.getElementById('overlay')?.addEventListener('click', closeMenu);
            lucide.createIcons();
        });
    </script>
</body>
</html>
