<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Tracking</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="{{ asset('css/index.css') }}">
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
        .no-scroll { overflow: hidden; }
    </style>
    <link rel="stylesheet" href="{{ asset('css/Trady.css') }}">
</head>

<body data-page="live-tracking" class="bg-[#F3F1E9] dark:bg-gray-900 flex justify-center text-[#172822] dark:text-gray-100">
    <nav id="side-menuDesktop"
        class="absolute md:fixed top-0 left-0 w-3/4 max-w-xs md:w-64 bg-white border-r border-[#174B3C]/10 shadow-sm z-50 transform -translate-x-full md:translate-x-0 transition-transform duration-300 ease-in-out dark:bg-gray-800 dark:border-r dark:border-gray-700 flex flex-col flex-shrink-0 h-screen">
        <div class="flex justify-between items-center p-4 border-b border-[#174B3C]/10 dark:border-gray-700">
            <h1 class="font-display text-3xl pl-2 font-bold text-[#174B3C] dark:text-teal-300 tracking-tight mb-1 pt-1 flex items-center gap-1.5">TradyB<span class="w-2 h-2 rounded-full bg-[#D7E875] inline-block mt-2"></span></h1>
        </div>
        <div class="p-4 overflow-y-auto flex-grow custom-scrollbar">
            <div class="hidden md:block mb-6">
                <h3 class="px-2 mb-2 text-xs font-semibold text-[#52635B] dark:text-gray-400 uppercase tracking-wider">Navigation</h3>
                <ul class="space-y-1">
                    <li><a href="{{ url('/') }}" class="flex items-center p-2.5 text-[#172822] hover:bg-teal-50 hover:text-[#174B3C] rounded-xl transition-colors dark:text-gray-200 dark:hover:bg-gray-700"><i data-lucide="home" class="w-5 h-5 mr-3 text-[#52635B] dark:text-gray-400"></i>Home</a></li>
                    <li><a href="{{ url('/notifications') }}" class="flex items-center p-2.5 text-[#172822] hover:bg-teal-50 hover:text-[#174B3C] rounded-xl transition-colors dark:text-gray-200 dark:hover:bg-gray-700"><i data-lucide="bell" class="w-5 h-5 mr-3 text-[#52635B] dark:text-gray-400"></i>Notifications <span data-notification-badge class="hidden ml-auto min-w-5 h-5 px-1.5 text-[10px] font-bold leading-5 text-center text-white bg-[#D7E875] rounded-full"></span></a></li>
                    <li><a href="{{ url('/orders') }}" class="flex items-center p-2.5 text-[#172822] hover:bg-teal-50 hover:text-[#174B3C] rounded-xl transition-colors dark:text-gray-200 dark:hover:bg-gray-700"><i data-lucide="clipboard-list" class="w-5 h-5 mr-3 text-[#52635B] dark:text-gray-400"></i>Orders</a></li>
                    <li><a href="{{ url('/messages') }}" class="flex items-center p-2.5 text-[#172822] hover:bg-teal-50 hover:text-[#174B3C] rounded-xl transition-colors dark:text-gray-200 dark:hover:bg-gray-700"><i data-lucide="message-square" class="w-5 h-5 mr-3 text-[#52635B] dark:text-gray-400"></i>Messages</a></li>
                    <li id="login-btn-desktop"><a href="{{ url('/') }}" class="flex items-center p-2.5 text-[#172822] hover:bg-teal-50 hover:text-[#174B3C] rounded-xl transition-colors dark:text-gray-200 dark:hover:bg-gray-700"><i data-lucide="user" class="w-5 h-5 mr-3 text-[#52635B] dark:text-gray-400"></i>Login</a></li>
                    <li id="logout-btn-desktop" class="hidden">
                        <div class="flex flex-col">
                            <div class="flex items-center p-2.5 text-[#174B3C] font-medium dark:text-teal-300"><i data-lucide="user-check" class="w-5 h-5 mr-3"></i><span id="user-name-display">Logged in</span></div>
                            <a href="#" id="role-panel-link-desktop" class="hidden items-center p-2.5 text-[#172822] hover:bg-teal-50 hover:text-[#174B3C] rounded-xl transition-colors dark:text-gray-200 dark:hover:bg-gray-700 ml-6"><i data-lucide="layout-dashboard" class="w-5 h-5 mr-3 text-[#52635B] dark:text-gray-400"></i><span>Panel</span></a>
                            <a href="#" onclick="handleTrackingLogout(); return false;" class="flex items-center p-2.5 text-[#172822] hover:bg-teal-50 hover:text-[#174B3C] rounded-xl transition-colors dark:text-gray-200 dark:hover:bg-gray-700 ml-6"><i data-lucide="log-out" class="w-5 h-5 mr-3 text-[#52635B] dark:text-gray-400"></i>Logout</a>
                        </div>
                    </li>
                </ul>
            </div>
            <div>
                <h3 class="px-2 mb-2 text-xs font-semibold text-[#52635B] dark:text-gray-400 uppercase tracking-wider">Settings</h3>
                <ul class="space-y-1">
                    <li><a href="{{ url('/messages') }}?type=technical_support&openChat=true" class="flex items-center p-2.5 text-[#172822] hover:bg-teal-50 hover:text-[#174B3C] rounded-xl transition-colors dark:text-gray-200 dark:hover:bg-gray-700"><i data-lucide="wrench" class="w-5 h-5 mr-3 text-[#52635B] dark:text-gray-400"></i>Technical Support</a></li>
                    <li class="flex items-center justify-between p-2.5 text-[#172822] dark:text-gray-200">
                        <div class="flex items-center"><i data-lucide="moon" class="w-5 h-5 mr-3 text-[#52635B] dark:text-gray-400"></i>Dark Mode</div>
                        <label for="dark-mode-toggle-desktop" class="inline-flex relative items-center cursor-pointer">
                            <input type="checkbox" value="" id="dark-mode-toggle-desktop" class="sr-only peer dark-mode-toggle">
                            <div class="w-11 h-6 bg-gray-200 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-[#174B3C]"></div>
                        </label>
                    </li>
                    <li><a href="{{ url('/tracking') }}" class="flex items-center p-2.5 text-[#174B3C] bg-teal-50 border-l-4 border-[#D7E875] font-semibold dark:bg-[#174B3C]/25 dark:text-teal-300 rounded-r-xl"><i data-lucide="package-search" class="w-5 h-5 mr-3 text-[#174B3C] dark:text-teal-300"></i>Track Orders</a></li>
                    <li><a href="#" onclick="showTrackingToast('Coming soon'); return false;" class="flex items-center p-2.5 text-[#172822] hover:bg-teal-50 hover:text-[#174B3C] rounded-xl transition-colors dark:text-gray-200 dark:hover:bg-gray-700"><i data-lucide="bot" class="w-5 h-5 mr-3 text-[#52635B] dark:text-gray-400"></i>Chat Bot</a></li>
                </ul>
                <div class="mt-4 pt-4 border-t border-gray-100 dark:border-gray-700">
                    <a href="{{ url('/special-order') }}" class="flex items-center p-2.5 rounded-xl bg-gradient-to-r from-[#174B3C] to-[#36715D] text-white shadow-md hover:shadow-lg transition-all border border-[#D7E875]/30"><i data-lucide="sparkles" class="w-5 h-5 mr-3 text-[#66752A]"></i><span class="font-bold">Special Order</span></a>
                </div>
            </div>
        </div>
    </nav>
    <div class="absolute md:relative top-0 left-0 w-3/4 max-w-xs md:w-64 bg-white shadow-xl z-40 transform -translate-x-full md:translate-x-0 transition-transform duration-300 ease-in-out dark:bg-gray-800 dark:border-r dark:border-gray-700 flex flex-col flex-shrink-0"></div>

    <div id="overlay" class="absolute inset-0 bg-black bg-opacity-40 z-40 hidden"></div>

    <div class="mobile-container w-full relative pb-24 bg-[#F3F1E9] dark:bg-gray-900 min-h-screen">
        <header class="flex items-center justify-between p-4 md:px-8 bg-white/95 backdrop-blur-md border-b border-[#174B3C]/10 sticky top-0 z-10 dark:bg-gray-800/95 dark:border-gray-700">
            <div class="flex items-center gap-3">
                <button id="menu-btn" class="p-2 rounded-xl hover:bg-teal-50 dark:hover:bg-gray-700 md:hidden"><i data-lucide="menu" class="w-6 h-6 text-[#174B3C] dark:text-gray-200"></i></button>
                <a href="{{ url('/tracking') }}" class="p-2 rounded-xl hover:bg-teal-50 text-[#174B3C] dark:text-teal-300 dark:hover:bg-gray-700 hidden md:inline-flex transition-colors"><i data-lucide="arrow-left" class="w-5 h-5"></i></a>
                <h1 class="font-display text-xl md:text-2xl font-bold text-[#174B3C] dark:text-white tracking-tight">Order tracking</h1>
            </div>
            <div class="flex items-center gap-3">
                <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-50 dark:bg-emerald-500/15 text-emerald-700 dark:text-emerald-300 text-xs font-semibold border border-emerald-200/70 dark:border-emerald-500/30">
                    <span class="relative flex h-2 w-2">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                    </span>
                    Live
                </span>
                <a href="{{ url('/tracking') }}" class="p-2 rounded-xl hover:bg-teal-50 text-[#174B3C] dark:text-teal-300 dark:hover:bg-gray-700 md:hidden"><i data-lucide="arrow-left" class="w-5 h-5"></i></a>
            </div>
        </header>

        <div id="side-menu" class="absolute top-0 left-0 h-full w-3/4 max-w-xs bg-white shadow-xl z-50 transform -translate-x-full transition-transform duration-300 ease-in-out dark:bg-gray-800 dark:border-r dark:border-gray-700 md:hidden">
            <div class="flex justify-between items-center p-4 border-b dark:border-gray-700">
                <h2 class="font-display text-xl font-bold text-[#174B3C] dark:text-white">Menu</h2>
                <button id="close-menu-btn"><i data-lucide="x" class="w-6 h-6 text-[#52635B] dark:text-gray-300"></i></button>
            </div>
            <div class="p-4">
                <ul class="space-y-2">
                    <li><a href="{{ url('/') }}" class="flex items-center p-2.5 text-[#172822] hover:bg-teal-50 hover:text-[#174B3C] rounded-xl transition-colors dark:text-gray-200 dark:hover:bg-gray-700"><i data-lucide="home" class="w-5 h-5 mr-3 text-[#52635B] dark:text-gray-400"></i>Home</a></li>
                    <li><a href="{{ url('/notifications') }}" class="flex items-center p-2.5 text-[#172822] hover:bg-teal-50 hover:text-[#174B3C] rounded-xl transition-colors dark:text-gray-200 dark:hover:bg-gray-700"><i data-lucide="bell" class="w-5 h-5 mr-3 text-[#52635B] dark:text-gray-400"></i>Notifications <span data-notification-badge class="hidden ml-auto min-w-5 h-5 px-1.5 text-[10px] font-bold leading-5 text-center text-white bg-[#D7E875] rounded-full"></span></a></li>
                    <li><a href="{{ url('/orders') }}" class="flex items-center p-2.5 text-[#172822] hover:bg-teal-50 hover:text-[#174B3C] rounded-xl transition-colors dark:text-gray-200 dark:hover:bg-gray-700"><i data-lucide="clipboard-list" class="w-5 h-5 mr-3 text-[#52635B] dark:text-gray-400"></i>Orders</a></li>
                    <li><a href="{{ url('/messages') }}" class="flex items-center p-2.5 text-[#172822] hover:bg-teal-50 hover:text-[#174B3C] rounded-xl transition-colors dark:text-gray-200 dark:hover:bg-gray-700"><i data-lucide="message-square" class="w-5 h-5 mr-3 text-[#52635B] dark:text-gray-400"></i>Messages</a></li>
                    <li><a href="#" id="role-panel-link-mobile" class="hidden items-center p-2.5 text-[#172822] hover:bg-teal-50 hover:text-[#174B3C] rounded-xl transition-colors dark:text-gray-200 dark:hover:bg-gray-700"><i data-lucide="layout-dashboard" class="w-5 h-5 mr-3 text-[#52635B] dark:text-gray-400"></i><span>Panel</span></a></li>
                    <li><a href="{{ url('/messages') }}?type=technical_support&openChat=true" class="flex items-center p-2.5 text-[#172822] hover:bg-teal-50 hover:text-[#174B3C] rounded-xl transition-colors dark:text-gray-200 dark:hover:bg-gray-700"><i data-lucide="wrench" class="w-5 h-5 mr-3 text-[#52635B] dark:text-gray-400"></i>Technical Support</a></li>
                    <li class="flex items-center justify-between p-2.5 text-[#172822] dark:text-gray-200">
                        <div class="flex items-center"><i data-lucide="moon" class="w-5 h-5 mr-3 text-[#52635B] dark:text-gray-400"></i>Dark Mode</div>
                        <label for="dark-mode-toggle-mobile" class="inline-flex relative items-center cursor-pointer">
                            <input type="checkbox" value="" id="dark-mode-toggle-mobile" class="sr-only peer dark-mode-toggle">
                            <div class="w-11 h-6 bg-gray-200 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-[#174B3C]"></div>
                        </label>
                    </li>
                    <li><a href="{{ url('/tracking') }}" class="flex items-center p-2.5 text-[#174B3C] bg-teal-50 border-l-4 border-[#D7E875] font-semibold dark:bg-[#174B3C]/25 dark:text-teal-300 rounded-r-xl"><i data-lucide="package-search" class="w-5 h-5 mr-3 text-[#174B3C] dark:text-teal-300"></i>Track Orders</a></li>
                    <li><a href="#" onclick="showTrackingToast('Coming soon'); return false;" class="flex items-center p-2.5 text-[#172822] hover:bg-teal-50 hover:text-[#174B3C] rounded-xl transition-colors dark:text-gray-200 dark:hover:bg-gray-700"><i data-lucide="bot" class="w-5 h-5 mr-3 text-[#52635B] dark:text-gray-400"></i>Chat Bot</a></li>
                </ul>
                <a href="{{ url('/special-order') }}" class="flex items-center p-3 mt-4 rounded-xl bg-gradient-to-r from-[#174B3C] to-[#36715D] text-white shadow-md border border-[#D7E875]/30"><i data-lucide="sparkles" class="w-5 h-5 mr-3 text-[#66752A]"></i><span class="font-bold">Special Order</span></a>
            </div>
        </div>

        <main class="w-full max-w-5xl mx-auto p-4 md:p-8">
            <div id="detail-loading" class="py-16 text-center text-[#52635B] dark:text-gray-400">
                <i data-lucide="loader-2" class="w-9 h-9 mx-auto mb-3 animate-spin text-[#174B3C]"></i>
                <p>Loading tracking details...</p>
            </div>

            <div id="detail-error" class="hidden p-5 rounded-2xl border border-red-200 bg-red-50 text-red-700 dark:bg-red-500/10 dark:border-red-500/30 dark:text-red-300"></div>

            <section id="tracking-detail" class="hidden space-y-5">
                <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-100 dark:border-gray-700 p-5 md:p-6 shadow-sm">
                    <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-4">
                        <div>
                            <div class="flex items-center gap-2.5 flex-wrap">
                                <span id="status-badge" class="inline-flex px-3 py-1 rounded-full text-sm font-semibold"></span>
                                <span class="inline-flex items-center gap-1.5 text-xs font-medium text-emerald-600 dark:text-emerald-400">
                                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                                    Live updates
                                </span>
                            </div>
                            <h2 id="order-number" class="font-display mt-3 text-2xl md:text-3xl font-bold text-[#172822] dark:text-white"></h2>
                            <p id="latest-message" class="mt-2 text-[#52635B] dark:text-gray-400"></p>
                        </div>
                        <div class="grid grid-cols-2 gap-3 md:min-w-72">
                            <div class="p-3.5 rounded-xl bg-[#F3F1E9] dark:bg-gray-900/60 border border-gray-100 dark:border-gray-700">
                                <p class="text-xs text-[#52635B] dark:text-gray-500">Payment</p>
                                <p id="payment-status" class="font-semibold text-[#172822] dark:text-white mt-0.5"></p>
                            </div>
                            <div class="p-3.5 rounded-xl bg-[#F3F1E9] dark:bg-gray-900/60 border border-gray-100 dark:border-gray-700">
                                <p class="text-xs text-[#52635B] dark:text-gray-500">Total</p>
                                <p id="order-total" class="font-semibold text-[#174B3C] dark:text-teal-300 mt-0.5"></p>
                            </div>
                        </div>
                    </div>
                    <div class="mt-6">
                        <div class="flex items-center justify-between mb-2 text-xs text-[#52635B] dark:text-gray-400">
                            <span class="font-medium">Progress</span>
                            <span id="progress-label" class="font-semibold text-[#174B3C] dark:text-teal-300">0%</span>
                        </div>
                        <div class="h-2.5 rounded-full bg-gray-100 dark:bg-gray-700 overflow-hidden">
                            <div id="progress-bar" class="h-full rounded-full bg-[#174B3C] transition-all duration-500" style="width: 0%"></div>
                        </div>
                    </div>
                    <div id="tracking-steps" class="mt-6 flex flex-col md:grid md:grid-cols-4 gap-3"></div>
                </div>

                <div class="grid md:grid-cols-[1.2fr_0.8fr] gap-5">
                    <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-100 dark:border-gray-700 p-5 md:p-6 shadow-sm">
                        <div class="flex items-center justify-between mb-5">
                            <h3 class="font-display text-lg font-bold text-[#172822] dark:text-white">Tracking timeline</h3>
                            <div class="w-9 h-9 rounded-xl bg-teal-50 dark:bg-[#174B3C]/30 flex items-center justify-center">
                                <i data-lucide="list-checks" class="w-5 h-5 text-[#174B3C] dark:text-teal-300"></i>
                            </div>
                        </div>
                        <div id="timeline-list" class="space-y-0"></div>
                    </div>

                    <div class="space-y-5">
                        <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-100 dark:border-gray-700 p-5 md:p-6 shadow-sm">
                            <div class="flex items-center justify-between mb-4">
                                <h3 class="font-display text-lg font-bold text-[#172822] dark:text-white">Delivery details</h3>
                                <span class="w-8 h-8 rounded-xl bg-amber-50 dark:bg-amber-500/20 flex items-center justify-center">
                                    <i data-lucide="map-pin" class="w-4 h-4 text-[#66752A]"></i>
                                </span>
                            </div>
                            <div class="mb-4 p-4 rounded-2xl bg-gradient-to-br from-[#F07836]/5 to-[#FFB36B]/10 dark:from-[#F07836]/20 dark:to-gray-900 border border-[#F07836]/20 dark:border-gray-700 flex items-start gap-3">
                                <div class="w-10 h-10 rounded-xl bg-[#174B3C] text-white flex items-center justify-center flex-shrink-0 shadow-sm">
                                    <i data-lucide="navigation" class="w-5 h-5"></i>
                                </div>
                                <div class="min-w-0">
                                    <p class="text-xs font-semibold uppercase tracking-wider text-[#174B3C] dark:text-teal-300">Destination</p>
                                    <p id="address" class="text-sm font-semibold text-[#172822] dark:text-white mt-0.5 break-words"></p>
                                </div>
                            </div>
                            <dl class="space-y-3 text-sm">
                                <div class="flex justify-between gap-3"><dt class="text-[#52635B] dark:text-gray-500">Recipient</dt><dd id="recipient" class="font-semibold text-[#172822] dark:text-white text-right"></dd></div>
                                <div class="flex justify-between gap-3"><dt class="text-[#52635B] dark:text-gray-500">Phone</dt><dd id="phone" class="font-semibold text-[#172822] dark:text-white text-right"></dd></div>
                                <div class="flex justify-between gap-3"><dt class="text-[#52635B] dark:text-gray-500">Placed</dt><dd id="placed-date" class="font-semibold text-[#172822] dark:text-white text-right"></dd></div>
                            </dl>
                        </div>

                        <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-100 dark:border-gray-700 p-5 md:p-6 shadow-sm">
                            <h3 class="font-display text-lg font-bold text-[#172822] dark:text-white mb-4">Items</h3>
                            <div id="items-list" class="space-y-3"></div>
                        </div>
                    </div>
                </div>
            </section>
        </main>

        <footer class="fixed md:hidden bottom-0 left-0 right-0 max-w-[420px] mx-auto bg-white/95 backdrop-blur-md border-t border-gray-200 z-10 dark:bg-gray-800/95 dark:border-gray-700 pb-safe">
            <div class="flex items-center py-2 px-2">
                <a href="{{ url('/notifications') }}" class="flex flex-col items-center w-1/5 gap-1 text-[#52635B] dark:text-gray-400"><span class="relative"><i data-lucide="bell" class="w-6 h-6"></i><span data-notification-badge class="hidden absolute -top-2 -right-3 min-w-5 h-5 px-1 text-[10px] font-bold leading-5 text-center text-white bg-[#D7E875] rounded-full"></span></span><span class="text-xs">Notifications</span></a>
                <a href="{{ url('/orders') }}" class="flex flex-col items-center w-1/5 gap-1 text-[#52635B] dark:text-gray-400"><i data-lucide="clipboard-list" class="w-6 h-6"></i><span class="text-xs">Orders</span></a>
                <a href="{{ url('/') }}" class="flex flex-col items-center w-1/5 gap-1 text-[#52635B] dark:text-gray-400"><i data-lucide="home" class="w-6 h-6"></i><span class="text-xs">Home</span></a>
                <a href="{{ url('/messages') }}" class="flex flex-col items-center w-1/5 gap-1 text-[#52635B] dark:text-gray-400"><i data-lucide="message-square" class="w-6 h-6"></i><span class="text-xs">Messages</span></a>
                <a href="#" id="mobile-account-btn" onclick="handleMobileAccountClick(); return false;" class="flex flex-col items-center w-1/5 gap-1 text-[#52635B] dark:text-gray-400"><i data-lucide="user" class="w-6 h-6"></i><span class="text-xs" id="mobile-account-text">Account</span></a>
            </div>
        </footer>
    </div>

    <script>
        lucide.createIcons();

        const darkModeToggles = document.querySelectorAll('.dark-mode-toggle');
        const html = document.documentElement;
        if (localStorage.getItem('darkMode') === 'enabled') {
            html.classList.add('dark');
            darkModeToggles.forEach(toggle => toggle.checked = true);
        }
        darkModeToggles.forEach(toggle => {
            toggle.addEventListener('change', () => {
                const isChecked = toggle.checked;
                darkModeToggles.forEach(item => item.checked = isChecked);
                html.classList.toggle('dark', isChecked);
                localStorage.setItem('darkMode', isChecked ? 'enabled' : 'disabled');
            });
        });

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

        if (menuBtn) menuBtn.addEventListener('click', openMenu);
        if (closeMenuBtn) closeMenuBtn.addEventListener('click', closeMenu);
        if (overlay) overlay.addEventListener('click', closeMenu);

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
            return new Date(value).toLocaleString('en-US', { month: 'short', day: 'numeric', year: 'numeric', hour: '2-digit', minute: '2-digit' });
        }

        function formatMoney(value) {
            return window.TradyCurrency.formatDualPrice(value);
        }

        function showTrackingToast(message) {
            const toast = document.createElement('div');
            toast.className = 'fixed bottom-24 left-1/2 -translate-x-1/2 bg-gray-900 text-white px-4 py-2 rounded-full text-sm font-semibold shadow-lg z-50 dark:bg-gray-100 dark:text-gray-900';
            toast.textContent = message;
            document.body.appendChild(toast);
            setTimeout(() => toast.remove(), 2000);
        }

        function statusLabel(status) {
            return {
                pending_review: 'Pending review',
                forwarded: 'Forwarded to TradyB Store',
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
                pending_review: 'bg-amber-100 text-amber-800 dark:bg-amber-500/20 dark:text-amber-300',
                forwarded: 'bg-teal-50 text-[#174B3C] dark:bg-teal-500/20 dark:text-teal-300',
                pending: 'bg-amber-100 text-amber-800 dark:bg-amber-500/20 dark:text-amber-300',
                processing: 'bg-blue-100 text-blue-700 dark:bg-blue-500/20 dark:text-blue-300',
                shipped: 'bg-[#174B3C] text-white dark:bg-[#36715D] dark:text-white',
                delivered: 'bg-green-100 text-green-700 dark:bg-green-500/20 dark:text-green-300',
                cancelled: 'bg-red-100 text-red-700 dark:bg-red-500/20 dark:text-red-300',
                refunded: 'bg-gray-100 text-gray-700 dark:bg-gray-700 dark:text-gray-200',
            }[status] || 'bg-gray-100 text-gray-700 dark:bg-gray-700 dark:text-gray-200';
        }

        function itemStatusBadge(status) {
            return `<span class="inline-flex px-2 py-0.5 rounded-full text-xs font-semibold ${statusClasses(status)}">${escapeHtml(statusLabel(status))}</span>`;
        }

        function eventIcon(event) {
            if (event.event_type === 'payment_changed') return 'credit-card';
            return {
                pending: 'clipboard-check',
                processing: 'package-open',
                shipped: 'truck',
                delivered: 'badge-check',
                cancelled: 'x-circle',
                refunded: 'rotate-ccw',
            }[event.status] || 'circle';
        }

        function renderSteps(steps = []) {
            document.getElementById('tracking-steps').innerHTML = steps.map((step, index) => {
                const isLast = index === steps.length - 1;
                if (step.state === 'complete') {
                    return `
                        <div class="flex md:flex-col items-start gap-3 md:gap-2 p-3.5 rounded-2xl border border-[#174B3C]/25 bg-teal-50/70 dark:bg-[#174B3C]/20 dark:border-teal-500/30">
                            <div class="w-8 h-8 rounded-full bg-[#174B3C] flex items-center justify-center shadow-sm flex-shrink-0">
                                <i data-lucide="check" class="w-4 h-4 text-white"></i>
                            </div>
                            <div class="min-w-0">
                                <p class="text-sm font-semibold text-[#174B3C] dark:text-teal-300">${escapeHtml(step.label)}</p>
                                <p class="text-xs text-[#52635B] dark:text-gray-400">Completed</p>
                            </div>
                        </div>
                    `;
                }
                if (step.state === 'current') {
                    return `
                        <div class="flex md:flex-col items-start gap-3 md:gap-2 p-3.5 rounded-2xl border-2 border-[#D7E875] bg-amber-50/80 dark:bg-amber-500/10 dark:border-amber-500/40 shadow-sm">
                            <div class="w-8 h-8 rounded-full bg-[#D7E875] flex items-center justify-center shadow-md animate-pulse flex-shrink-0">
                                <i data-lucide="truck" class="w-4 h-4 text-white"></i>
                            </div>
                            <div class="min-w-0">
                                <p class="text-sm font-bold text-[#172822] dark:text-white">${escapeHtml(step.label)}</p>
                                <p class="text-xs font-medium text-amber-700 dark:text-amber-300">In progress</p>
                            </div>
                        </div>
                    `;
                }
                return `
                    <div class="flex md:flex-col items-start gap-3 md:gap-2 p-3.5 rounded-2xl border border-gray-200 bg-[#F3F1E9] dark:border-gray-700 dark:bg-gray-900/60 opacity-60">
                        <div class="w-8 h-8 rounded-full border-2 border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 flex items-center justify-center flex-shrink-0">
                            <i data-lucide="circle" class="w-3.5 h-3.5 text-gray-400"></i>
                        </div>
                        <div class="min-w-0">
                            <p class="text-sm font-medium text-[#52635B] dark:text-gray-400">${escapeHtml(step.label)}</p>
                            <p class="text-xs text-gray-400 dark:text-gray-500">Pending</p>
                        </div>
                    </div>
                `;
            }).join('');
        }

        function renderTimeline(timeline = []) {
            document.getElementById('timeline-list').innerHTML = timeline.length ? timeline.map((event, index) => {
                const isLatest = index === 0;
                const isLast = index === timeline.length - 1;
                const isDelivered = event.status === 'delivered';
                const circleClass = isLatest && !isDelivered
                    ? 'bg-[#D7E875] text-white shadow-md animate-pulse ring-4 ring-[#D7E875]/20'
                    : 'bg-[#174B3C] text-white shadow-sm';
                const lineClass = isLast
                    ? ''
                    : `<div class="w-0.5 flex-1 min-h-[2.25rem] mt-1 ${isLatest && !isDelivered ? 'bg-gray-200 dark:bg-gray-700' : 'bg-[#174B3C]/40 dark:bg-teal-500/40'}"></div>`;
                const iconName = isLatest && !isDelivered ? eventIcon(event) : (isDelivered ? 'check' : eventIcon(event));

                return `
                    <div class="flex gap-4 items-stretch">
                        <div class="flex flex-col items-center">
                            <div class="w-10 h-10 rounded-full ${circleClass} flex items-center justify-center flex-shrink-0">
                                <i data-lucide="${iconName}" class="w-5 h-5"></i>
                            </div>
                            ${lineClass}
                        </div>
                        <div class="flex-1 min-w-0 ${isLast ? 'pb-1' : 'pb-7'} pt-1">
                            <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-1">
                                <div>
                                    <h4 class="font-display font-bold ${isLatest ? 'text-[#174B3C] dark:text-teal-300' : 'text-[#172822] dark:text-white'}">${escapeHtml(event.title)}</h4>
                                    <p class="text-sm text-[#52635B] dark:text-gray-400 mt-0.5 leading-relaxed">${escapeHtml(event.message || '')}</p>
                                    ${event.metadata?.product_name ? `<p class="mt-1.5 inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-teal-50 text-[#174B3C] dark:bg-[#174B3C]/30 dark:text-teal-300">${escapeHtml(event.metadata.product_name)}</p>` : ''}
                                    ${event.location_label ? `<p class="mt-1.5 text-xs text-[#52635B] dark:text-gray-400 flex items-center gap-1"><i data-lucide="map-pin" class="w-3.5 h-3.5 text-[#66752A]"></i>${escapeHtml(event.location_label)}</p>` : ''}
                                </div>
                                <time class="text-xs font-medium text-[#52635B] dark:text-gray-400 whitespace-nowrap">${formatDate(event.occurred_at)}</time>
                            </div>
                        </div>
                    </div>
                `;
            }).join('') : '<p class="text-sm text-[#52635B] dark:text-gray-400">No tracking events yet.</p>';
        }

        function renderItems(items = []) {
            document.getElementById('items-list').innerHTML = items.length ? items.map(item => `
                <div class="flex items-start justify-between gap-3 p-3.5 rounded-xl bg-[#F3F1E9] dark:bg-gray-900/60 border border-gray-100 dark:border-gray-700 ${item.fulfillment_status === 'rejected' ? 'border-red-200 dark:border-red-500/30' : ''}">
                    <div>
                        <p class="font-semibold text-[#172822] dark:text-white">${escapeHtml(item.product_name || item.product?.name || 'Product')}</p>
                        <p class="text-xs text-[#52635B] dark:text-gray-400 mt-0.5">Qty ${Number(item.quantity || 0)}${item.tier_label ? ` - ${escapeHtml(item.tier_label)}` : ''}</p>
                        <div class="mt-2">${itemStatusBadge(item.fulfillment_status || 'pending_review')}</div>
                        ${item.fulfillment_status === 'rejected' ? `<p class="mt-2 text-xs text-red-600 dark:text-red-300">${escapeHtml(item.rejection_reason || 'This item was rejected and removed from your bill.')}</p>` : ''}
                    </div>
                    <p class="text-sm font-bold text-[#174B3C] dark:text-teal-300 whitespace-nowrap">${formatMoney(item.total)}</p>
                </div>
            `).join('') : '<p class="text-sm text-[#52635B] dark:text-gray-400">No items found.</p>';
        }

        function showError(message) {
            document.getElementById('detail-loading').classList.add('hidden');
            const error = document.getElementById('detail-error');
            error.innerHTML = `${escapeHtml(message)} <a href="{{ url('/tracking') }}" class="font-semibold underline">Back to tracking</a>`;
            error.classList.remove('hidden');
        }

        async function loadTrackingDetail() {
            updateAuthUI();
            updateMobileAuthUI();
            refreshNotificationBadges();

            if (!api.isAuthenticated()) {
                showError('Please sign in to view order tracking.');
                return;
            }

            const orderId = new URLSearchParams(window.location.search).get('order');
            if (!orderId) {
                showError('No order was selected.');
                return;
            }

            try {
                const data = await api.getOrderTracking(orderId);
                const order = data.order;
                const summary = data.summary || {};
                const latest = summary.latest_event || data.timeline?.[0] || null;
                const percent = Number(summary.progress_percent || 0);

                document.getElementById('detail-loading').classList.add('hidden');
                document.getElementById('tracking-detail').classList.remove('hidden');
                document.getElementById('status-badge').className = `inline-flex px-3 py-1 rounded-full text-sm font-semibold ${statusClasses(order.status)}`;
                document.getElementById('status-badge').textContent = statusLabel(order.status);
                document.getElementById('order-number').textContent = `#${order.order_number || order.id}`;
                document.getElementById('latest-message').textContent = latest?.message || latest?.title || 'No tracking updates yet.';
                document.getElementById('payment-status').textContent = summary.payment_label || order.payment_status || '-';
                document.getElementById('order-total').textContent = formatMoney(order.total);
                document.getElementById('progress-label').textContent = `${percent}%`;
                document.getElementById('progress-bar').style.width = `${percent}%`;

                document.getElementById('recipient').textContent = order.shipping_name || order.user?.name || '-';
                document.getElementById('phone').textContent = order.shipping_phone || '-';
                document.getElementById('address').textContent = [order.shipping_address, order.shipping_city, order.shipping_country].filter(Boolean).join(', ') || '-';
                document.getElementById('placed-date').textContent = formatDate(order.created_at);

                renderSteps(data.steps || []);
                renderTimeline(data.timeline || []);
                renderItems(order.items || []);
                lucide.createIcons();
            } catch (error) {
                showError(error.message || 'Failed to load order tracking.');
            }
        }

        loadTrackingDetail();
    </script>
</body>

</html>
