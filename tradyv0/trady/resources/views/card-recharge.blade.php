<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Card Recharge - TradyB</title>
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
        
        body { font-family: 'Inter', sans-serif; background-color: #F3F1E9; }
        .font-display { font-family: 'Space Grotesk', sans-serif; }
        .no-scroll { overflow: hidden; }
    </style>
    <link rel="stylesheet" href="{{ asset('css/Trady.css') }}">
</head>

<body data-page="recharge" class="bg-[#F3F1E9] dark:bg-gray-900 text-[#172822] dark:text-gray-100 flex justify-center">
    <nav id="side-menuDesktop"
        class="absolute md:fixed top-0 left-0 w-3/4 max-w-xs md:w-64 bg-white border-r-2 border-r-[#174B3C]/15 shadow-md z-50 transform -translate-x-full md:translate-x-0 transition-transform duration-300 ease-in-out dark:bg-gray-800 dark:border-r dark:border-gray-700 flex flex-col flex-shrink-0 h-screen">
        <div class="flex justify-between items-center p-4 border-b border-gray-100 dark:border-gray-700">
            <h1 class="text-3xl pl-2 font-bold text-[#174B3C] dark:text-teal-300 mb-1 pt-1 font-display">
                TradyB
            </h1>
        </div>
        <div class="p-4 overflow-y-auto flex-grow">
            <div class="hidden md:block mb-6">
                <h3 class="px-2 mb-2 text-xs font-semibold text-gray-400 uppercase tracking-wider">Navigation</h3>
                <ul class="space-y-1">
                    <li><a href="{{ url('/') }}" class="flex items-center p-2 text-gray-700 hover:bg-teal-50 hover:text-[#174B3C] rounded-lg dark:text-gray-200 dark:hover:bg-gray-700 transition-colors"><i data-lucide="home" class="w-5 h-5 mr-3 text-gray-400 dark:text-gray-400"></i>Home</a></li>
                    <li><a href="{{ url('/notifications') }}" class="flex items-center p-2 text-gray-700 hover:bg-teal-50 hover:text-[#174B3C] rounded-lg dark:text-gray-200 dark:hover:bg-gray-700 transition-colors"><i data-lucide="bell" class="w-5 h-5 mr-3 text-gray-400 dark:text-gray-400"></i>Notifications <span data-notification-badge class="hidden ml-auto min-w-5 h-5 px-1.5 text-[10px] font-bold leading-5 text-center text-white bg-[#174B3C] rounded-full"></span></a></li>
                    <li><a href="{{ url('/orders') }}" class="flex items-center p-2 text-gray-700 hover:bg-teal-50 hover:text-[#174B3C] rounded-lg dark:text-gray-200 dark:hover:bg-gray-700 transition-colors"><i data-lucide="clipboard-list" class="w-5 h-5 mr-3 text-gray-400 dark:text-gray-400"></i>Orders</a></li>
                    <li><a href="{{ url('/card-recharge') }}" data-card-recharge-nav class="flex items-center p-2 text-[#174B3C] bg-teal-50 border-l-4 border-[#D7E875] dark:bg-teal-900/20 dark:text-teal-300 rounded-lg font-medium"><i data-lucide="credit-card" class="w-5 h-5 mr-3"></i>Card Recharge</a></li>
                    <li><a href="{{ url('/messages') }}" class="flex items-center p-2 text-gray-700 hover:bg-teal-50 hover:text-[#174B3C] rounded-lg dark:text-gray-200 dark:hover:bg-gray-700 transition-colors"><i data-lucide="message-square" class="w-5 h-5 mr-3 text-gray-400 dark:text-gray-400"></i>Messages</a></li>
                    <li id="login-btn-desktop"><a href="{{ url('/') }}" class="flex items-center p-2 text-gray-700 hover:bg-teal-50 hover:text-[#174B3C] rounded-lg dark:text-gray-200 dark:hover:bg-gray-700 transition-colors"><i data-lucide="user" class="w-5 h-5 mr-3 text-gray-400 dark:text-gray-400"></i>Login</a></li>
                    <li id="logout-btn-desktop" class="hidden">
                        <div class="flex flex-col">
                            <div class="flex items-center p-2 text-[#174B3C] dark:text-teal-300 font-medium"><i data-lucide="user-check" class="w-5 h-5 mr-3"></i><span id="user-name-display">Logged in</span></div>
                            <a href="#" id="role-panel-link-desktop" class="hidden items-center p-2 text-gray-700 hover:bg-teal-50 hover:text-[#174B3C] rounded-lg dark:text-gray-200 dark:hover:bg-gray-700 ml-6 transition-colors"><i data-lucide="layout-dashboard" class="w-5 h-5 mr-3 text-gray-400 dark:text-gray-400"></i><span>Panel</span></a>
                            <a href="#" onclick="handleRechargeLogout(); return false;" class="flex items-center p-2 text-gray-700 hover:bg-teal-50 hover:text-[#174B3C] rounded-lg dark:text-gray-200 dark:hover:bg-gray-700 ml-6 transition-colors"><i data-lucide="log-out" class="w-5 h-5 mr-3 text-gray-400 dark:text-gray-400"></i>Logout</a>
                        </div>
                    </li>
                </ul>
            </div>
            <div>
                <h3 class="px-2 mb-2 text-xs font-semibold text-gray-400 uppercase tracking-wider">Settings</h3>
                <ul class="space-y-1">
                    <li><a href="{{ url('/messages') }}?type=technical_support&openChat=true" class="flex items-center p-2 text-gray-700 hover:bg-teal-50 hover:text-[#174B3C] rounded-lg dark:text-gray-200 dark:hover:bg-gray-700 transition-colors"><i data-lucide="wrench" class="w-5 h-5 mr-3 text-gray-400 dark:text-gray-400"></i>Technical Support</a></li>
                    <li class="flex items-center justify-between p-2 text-gray-700 dark:text-gray-200">
                        <div class="flex items-center"><i data-lucide="moon" class="w-5 h-5 mr-3 text-gray-400 dark:text-gray-400"></i>Dark Mode</div>
                        <label for="dark-mode-toggle-desktop" class="inline-flex relative items-center cursor-pointer">
                            <input type="checkbox" id="dark-mode-toggle-desktop" class="dark-mode-toggle sr-only peer">
                            <div class="w-11 h-6 bg-gray-200 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-[#174B3C]"></div>
                        </label>
                    </li>
                    <li><a href="{{ url('/tracking') }}" class="flex items-center p-2 text-gray-700 hover:bg-teal-50 hover:text-[#174B3C] rounded-lg dark:text-gray-200 dark:hover:bg-gray-700 transition-colors"><i data-lucide="package-search" class="w-5 h-5 mr-3 text-gray-400 dark:text-gray-400"></i>Track Orders</a></li>
                </ul>
            </div>
        </div>
    </nav>
    <div class="absolute md:relative top-0 left-0 w-3/4 max-w-xs md:w-64 bg-white shadow-l z-30 transform -translate-x-full md:translate-x-0 transition-transform duration-300 ease-in-out dark:bg-gray-800 dark:border-r dark:border-gray-700 flex flex-col flex-shrink-0"></div>

    <div id="overlay" class="absolute inset-0 bg-black bg-opacity-40 z-40 hidden md:hidden"></div>

    <div class="mobile-container w-full relative min-h-screen dark:bg-gray-900">
        <header class="flex items-center justify-between p-4 bg-white/95 backdrop-blur border-b border-teal-100 sticky top-0 z-10 dark:bg-gray-800/95 dark:border-gray-700">
            <div class="flex items-center gap-3">
                <button id="menu-btn" class="p-2 rounded-xl hover:bg-teal-50 dark:hover:bg-gray-700 md:hidden"><i data-lucide="menu" class="w-6 h-6 text-[#174B3C] dark:text-gray-200"></i></button>
                <div>
                    <h1 class="text-xl md:text-2xl font-bold text-[#174B3C] dark:text-teal-300 font-display">Card Recharge</h1>
                    <p class="text-xs text-[#52635B] dark:text-gray-400">Redeem cards and use points at checkout</p>
                </div>
            </div>
            <a href="{{ url('/cart') }}" class="inline-flex items-center gap-2 px-3.5 py-2 text-sm font-semibold text-[#174B3C] border border-[#174B3C]/20 hover:bg-teal-50 rounded-xl dark:text-teal-300 dark:border-teal-500/30 dark:hover:bg-teal-900/20 transition-colors">
                <i data-lucide="shopping-cart" class="w-4 h-4"></i>
                <span class="hidden sm:inline">Cart</span>
            </a>
        </header>

        <div id="side-menu" class="absolute top-0 left-0 h-full w-3/4 max-w-xs bg-white shadow-xl z-50 transform -translate-x-full transition-transform duration-300 ease-in-out dark:bg-gray-800 dark:border-r dark:border-gray-700 md:hidden">
            <div class="flex justify-between items-center p-4 border-b border-gray-100 dark:border-gray-700">
                <h2 class="text-xl font-bold text-[#174B3C] dark:text-teal-300 font-display">Menu</h2>
                <button id="close-menu-btn"><i data-lucide="x" class="w-6 h-6 text-gray-600 dark:text-gray-300"></i></button>
            </div>
            <div class="p-4">
                <ul class="space-y-2">
                    <li><a href="{{ url('/') }}" class="flex items-center p-2 text-gray-700 hover:bg-teal-50 hover:text-[#174B3C] rounded-lg dark:text-gray-200 dark:hover:bg-gray-700 transition-colors"><i data-lucide="home" class="w-5 h-5 mr-3 text-gray-400 dark:text-gray-400"></i>Home</a></li>
                    <li><a href="{{ url('/notifications') }}" class="flex items-center p-2 text-gray-700 hover:bg-teal-50 hover:text-[#174B3C] rounded-lg dark:text-gray-200 dark:hover:bg-gray-700 transition-colors"><i data-lucide="bell" class="w-5 h-5 mr-3 text-gray-400 dark:text-gray-400"></i>Notifications <span data-notification-badge class="hidden ml-auto min-w-5 h-5 px-1.5 text-[10px] font-bold leading-5 text-center text-white bg-[#174B3C] rounded-full"></span></a></li>
                    <li><a href="{{ url('/orders') }}" class="flex items-center p-2 text-gray-700 hover:bg-teal-50 hover:text-[#174B3C] rounded-lg dark:text-gray-200 dark:hover:bg-gray-700 transition-colors"><i data-lucide="clipboard-list" class="w-5 h-5 mr-3 text-gray-400 dark:text-gray-400"></i>Orders</a></li>
                    <li><a href="{{ url('/card-recharge') }}" data-card-recharge-nav class="flex items-center p-2 text-[#174B3C] bg-teal-50 border-l-4 border-[#D7E875] dark:bg-teal-900/20 dark:text-teal-300 rounded-lg font-medium"><i data-lucide="credit-card" class="w-5 h-5 mr-3"></i>Card Recharge</a></li>
                    <li><a href="{{ url('/messages') }}" class="flex items-center p-2 text-gray-700 hover:bg-teal-50 hover:text-[#174B3C] rounded-lg dark:text-gray-200 dark:hover:bg-gray-700 transition-colors"><i data-lucide="message-square" class="w-5 h-5 mr-3 text-gray-400 dark:text-gray-400"></i>Messages</a></li>
                    <li><a href="#" id="role-panel-link-mobile" class="hidden items-center p-2 text-gray-700 hover:bg-teal-50 hover:text-[#174B3C] rounded-lg dark:text-gray-200 dark:hover:bg-gray-700 transition-colors"><i data-lucide="layout-dashboard" class="w-5 h-5 mr-3 text-gray-400 dark:text-gray-400"></i><span>Panel</span></a></li>
                    <li><a href="{{ url('/tracking') }}" class="flex items-center p-2 text-gray-700 hover:bg-teal-50 hover:text-[#174B3C] rounded-lg dark:text-gray-200 dark:hover:bg-gray-700 transition-colors"><i data-lucide="package-search" class="w-5 h-5 mr-3 text-gray-400 dark:text-gray-400"></i>Track Orders</a></li>
                </ul>
            </div>
        </div>

        <main class="w-full max-w-6xl mx-auto p-4 md:p-8">
            <div id="auth-required-message" class="hidden max-w-md mx-auto mt-10 text-center p-8 bg-white dark:bg-gray-800 rounded-2xl border border-gray-100 dark:border-gray-700 shadow-sm">
                <div class="w-16 h-16 mx-auto mb-4 rounded-2xl bg-teal-50 dark:bg-teal-900/30 flex items-center justify-center">
                    <i data-lucide="lock" class="w-8 h-8 text-[#174B3C] dark:text-teal-300"></i>
                </div>
                <h2 class="text-xl font-bold text-[#172822] dark:text-white mb-2 font-display">Login Required</h2>
                <p class="text-[#52635B] dark:text-gray-400 mb-5 text-sm">Login to redeem card codes and use points.</p>
                <a href="{{ url('/') }}" class="inline-flex items-center justify-center px-6 py-2.5 bg-[#174B3C] hover:bg-[#36715D] text-white font-semibold rounded-xl shadow-sm transition-all">Go Home</a>
            </div>

            <div id="recharge-content" class="hidden space-y-6">
                <section class="grid md:grid-cols-[minmax(0,1fr)_380px] gap-6">
                    <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-100 dark:border-gray-700 p-6 shadow-sm">
                        <div class="flex items-start justify-between gap-4 mb-6 pb-3 border-b border-gray-100 dark:border-gray-700">
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wider text-[#66752A]">Wallet</p>
                                <h2 class="text-2xl font-bold text-[#172822] dark:text-white font-display">Your points</h2>
                            </div>
                            <div class="w-10 h-10 rounded-xl bg-teal-50 dark:bg-teal-900/30 flex items-center justify-center">
                                <i data-lucide="wallet-cards" class="w-5 h-5 text-[#174B3C] dark:text-teal-300"></i>
                            </div>
                        </div>
                        <div class="grid sm:grid-cols-3 gap-4">
                            <div class="rounded-2xl border-2 border-[#174B3C] bg-teal-50/70 dark:bg-teal-900/20 dark:border-teal-500/40 p-4">
                                <p class="text-xs font-semibold text-[#174B3C] dark:text-teal-300 uppercase tracking-wide">Available points</p>
                                <p id="wallet-points" class="mt-2 text-3xl font-bold text-[#172822] dark:text-white font-display">0</p>
                            </div>
                            <div class="rounded-2xl border border-amber-200/80 bg-amber-50/50 dark:bg-amber-900/15 dark:border-amber-500/25 p-4">
                                <p class="text-xs font-semibold text-[#A9BE46] dark:text-amber-300 uppercase tracking-wide">Conversion</p>
                                <p id="wallet-conversion" class="mt-2 text-lg font-bold text-[#172822] dark:text-white font-display">100 points = $1</p>
                            </div>
                            <div class="rounded-2xl border border-amber-200/80 bg-amber-50/50 dark:bg-amber-900/15 dark:border-amber-500/25 p-4">
                                <p class="text-xs font-semibold text-[#A9BE46] dark:text-amber-300 uppercase tracking-wide">Estimated value</p>
                                <p id="wallet-value" class="mt-2 text-lg font-bold text-[#174B3C] dark:text-teal-300 font-display">$0.00</p>
                            </div>
                        </div>
                    </div>

                    <form id="recharge-form" class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-100 dark:border-gray-700 p-6 shadow-sm">
                        <div class="flex items-center justify-between mb-5 pb-3 border-b border-gray-100 dark:border-gray-700">
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wider text-[#66752A]">Recharge</p>
                                <h2 class="text-xl font-bold text-[#172822] dark:text-white font-display">Enter card code</h2>
                            </div>
                            <div class="w-10 h-10 rounded-xl bg-teal-50 dark:bg-teal-900/30 flex items-center justify-center">
                                <i data-lucide="scan-line" class="w-5 h-5 text-[#174B3C] dark:text-teal-300"></i>
                            </div>
                        </div>
                        <label class="block text-sm font-medium text-[#172822] dark:text-gray-300">
                            Code
                            <input id="recharge-code" type="text" required placeholder="TradyB-XXXX-XXXX"
                                class="mt-2 w-full px-4 py-3 border border-gray-200 rounded-xl bg-white text-[#172822] placeholder:text-gray-400 focus:outline-none focus:ring-2 focus:ring-teal-100 focus:border-[#174B3C] transition-all dark:bg-gray-900 dark:border-gray-700 dark:text-white uppercase tracking-wide">
                        </label>
                        <p id="recharge-error" class="hidden mt-3 p-3 rounded-xl bg-red-50 text-red-700 border border-red-200 dark:bg-red-500/10 dark:text-red-300 dark:border-red-500/30 text-sm"></p>
                        <button id="recharge-submit" type="submit" class="mt-4 w-full px-5 py-3 rounded-xl bg-[#174B3C] hover:bg-[#36715D] text-white font-bold shadow-sm hover:shadow-md transition-all disabled:opacity-60 disabled:cursor-not-allowed">
                            Redeem Card
                        </button>
                    </form>
                </section>

                <section class="grid lg:grid-cols-2 gap-6">
                    <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-100 dark:border-gray-700 p-6 shadow-sm">
                        <div class="flex items-center justify-between mb-4 pb-3 border-b border-gray-100 dark:border-gray-700">
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wider text-[#66752A]">Cards</p>
                                <h2 class="text-xl font-bold text-[#172822] dark:text-white font-display">Active cards</h2>
                            </div>
                            <div class="w-9 h-9 rounded-xl bg-teal-50 dark:bg-teal-900/30 flex items-center justify-center">
                                <i data-lucide="badge-check" class="w-5 h-5 text-[#174B3C] dark:text-teal-300"></i>
                            </div>
                        </div>
                        <div id="active-cards" class="space-y-3"></div>
                    </div>
                    <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-100 dark:border-gray-700 p-6 shadow-sm">
                        <div class="flex items-center justify-between mb-4 pb-3 border-b border-gray-100 dark:border-gray-700">
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wider text-[#66752A]">Activity</p>
                                <h2 class="text-xl font-bold text-[#172822] dark:text-white font-display">Point history</h2>
                            </div>
                            <div class="w-9 h-9 rounded-xl bg-teal-50 dark:bg-teal-900/30 flex items-center justify-center">
                                <i data-lucide="history" class="w-5 h-5 text-[#174B3C] dark:text-teal-300"></i>
                            </div>
                        </div>
                        <div id="point-transactions" class="space-y-3"></div>
                    </div>
                </section>
            </div>
        </main>
    </div>

    <div id="recharge-toast" class="fixed bottom-6 left-1/2 -translate-x-1/2 hidden px-4 py-2 rounded-full bg-gray-900 text-white text-sm shadow-lg z-50"></div>

    <script>
        function initDarkMode() {
            const toggles = document.querySelectorAll('.dark-mode-toggle');
            const enabled = localStorage.getItem('darkMode') === 'enabled';
            document.documentElement.classList.toggle('dark', enabled);
            toggles.forEach(toggle => {
                toggle.checked = enabled;
                toggle.addEventListener('change', () => {
                    document.documentElement.classList.toggle('dark', toggle.checked);
                    localStorage.setItem('darkMode', toggle.checked ? 'enabled' : 'disabled');
                    toggles.forEach(other => other.checked = toggle.checked);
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

        async function handleRechargeLogout() {
            await api.logout();
            updateAuthUI();
            initRecharge();
            if (typeof refreshNotificationBadges === 'function') refreshNotificationBadges();
        }

        function escapeHtml(value) {
            return String(value ?? '').replace(/[&<>"']/g, char => ({
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#39;',
            }[char]));
        }

        function intervalLabel(card) {
            if (!card.recurring_points) return 'One-time';
            const labels = { day: 'Daily', every_other_day: 'Every other day', week: 'Weekly', custom: `Every ${card.recurring_interval_days} days` };
            return `${card.recurring_points} pts ${labels[card.recurring_interval] || 'recurring'}`;
        }

        function showRechargeToast(message, type = 'success') {
            const toast = document.getElementById('recharge-toast');
            toast.textContent = message;
            toast.classList.toggle('bg-red-600', type === 'error');
            toast.classList.toggle('bg-gray-900', type !== 'error');
            toast.classList.remove('hidden');
            setTimeout(() => toast.classList.add('hidden'), 2500);
        }

        function renderWallet(wallet) {
            const points = Number(wallet.points_balance || 0);
            const pointsPerUsd = Number(wallet.points_per_usd || 100);
            document.getElementById('wallet-points').textContent = points.toLocaleString();
            document.getElementById('wallet-conversion').textContent = `${pointsPerUsd.toLocaleString()} points = $1`;
            document.getElementById('wallet-value').textContent = window.TradyCurrency
                ? window.TradyCurrency.formatDualPrice(points / pointsPerUsd)
                : `$${(points / pointsPerUsd).toFixed(2)}`;

            document.getElementById('active-cards').innerHTML = (wallet.active_cards || []).length ? wallet.active_cards.map(card => `
                <div class="rounded-xl border border-gray-100 dark:border-gray-700 bg-[#F3F1E9] dark:bg-gray-900/40 p-3.5">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <p class="font-semibold text-[#172822] dark:text-white">${escapeHtml(card.name)}</p>
                            <p class="text-xs text-[#52635B] dark:text-gray-400 ltr text-left">${escapeHtml(card.code)}</p>
                        </div>
                        <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-emerald-50 text-green-600 border border-green-200 dark:bg-green-500/20 dark:text-green-300 dark:border-green-500/30">Active</span>
                    </div>
                    <div class="mt-2 text-sm text-[#52635B] dark:text-gray-400">
                        ${card.initial_points} initial pts · ${intervalLabel(card)}
                        <br>
                        ${card.is_nonstop ? 'Nonstop rewards' : `Expires ${card.expires_at ? card.expires_at.slice(0, 10) : 'never'}`}
                    </div>
                </div>
            `).join('') : '<p class="text-sm text-[#52635B] dark:text-gray-400">No redeemed cards yet.</p>';

            document.getElementById('point-transactions').innerHTML = (wallet.transactions || []).length ? wallet.transactions.map(row => `
                <div class="flex items-center justify-between gap-3 rounded-xl border border-gray-100 dark:border-gray-700 bg-[#F3F1E9] dark:bg-gray-900/40 p-3.5">
                    <div>
                        <p class="font-semibold text-[#172822] dark:text-white">${escapeHtml(row.description || row.type)}</p>
                        <p class="text-xs text-[#52635B] dark:text-gray-400">${escapeHtml((row.created_at || '').slice(0, 10))}</p>
                    </div>
                    <div class="text-right">
                        <p class="font-bold ${Number(row.points) >= 0 ? 'text-green-600' : 'text-red-500'}">${Number(row.points) >= 0 ? '+' : ''}${row.points}</p>
                        <p class="text-xs text-[#52635B] dark:text-gray-400">${row.balance_after} balance</p>
                    </div>
                </div>
            `).join('') : '<p class="text-sm text-[#52635B] dark:text-gray-400">No point activity yet.</p>';

            lucide.createIcons();
        }

        async function loadWallet() {
            const wallet = await api.getRewardsWallet();
            renderWallet(wallet);
        }

        function initRecharge() {
            const authMsg = document.getElementById('auth-required-message');
            const content = document.getElementById('recharge-content');

            if (!api.isAuthenticated()) {
                authMsg.classList.remove('hidden');
                content.classList.add('hidden');
                return;
            }

            authMsg.classList.add('hidden');
            content.classList.remove('hidden');
            loadWallet().catch(error => showRechargeToast(error.message || 'Failed to load wallet', 'error'));
        }

        document.addEventListener('DOMContentLoaded', () => {
            initDarkMode();
            updateAuthUI();
            initRecharge();
            document.getElementById('menu-btn')?.addEventListener('click', openMenu);
            document.getElementById('close-menu-btn')?.addEventListener('click', closeMenu);
            document.getElementById('overlay')?.addEventListener('click', closeMenu);
            document.getElementById('recharge-form')?.addEventListener('submit', async event => {
                event.preventDefault();
                const codeInput = document.getElementById('recharge-code');
                const errorEl = document.getElementById('recharge-error');
                const submitBtn = document.getElementById('recharge-submit');
                errorEl.classList.add('hidden');
                submitBtn.disabled = true;
                submitBtn.textContent = 'Redeeming...';

                try {
                    const result = await api.redeemRechargeCard(codeInput.value);
                    renderWallet(result.wallet);
                    codeInput.value = '';
                    showRechargeToast('Card redeemed successfully');
                } catch (error) {
                    errorEl.textContent = error.message || 'Failed to redeem card';
                    errorEl.classList.remove('hidden');
                } finally {
                    submitBtn.disabled = false;
                    submitBtn.textContent = 'Redeem Card';
                }
            });
            if (typeof refreshNotificationBadges === 'function') refreshNotificationBadges();
            lucide.createIcons();
        });
    </script>
</body>

</html>
