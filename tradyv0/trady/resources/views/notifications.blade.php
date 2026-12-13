<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Notifications - TradyB</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700&family=Inter:wght@300;400;500;600;700&family=Space+Grotesk:wght@500;600;700&family=Inter:wght@300;400;500;600;700&family=Cairo:wght@400;500;600;700&display=swap" rel="stylesheet">

    <script>
        tailwind.config = {
            darkMode: 'class',
        }
    </script>
    <style>
        
        body {
            background-color: #F3F1E9;
            font-family: 'Inter', sans-serif;
        }
        .font-display { font-family: 'Space Grotesk', sans-serif; }

        .dark body {
            background-color: #172822;
        }

        .mobile-container {
            margin: 0 auto;
            background-color: #F3F1E9;
            min-height: 100vh;
        }

        .no-scroll {
            overflow: hidden;
        }

        .text-xxs {
            font-size: 0.65rem;
            line-height: 1rem;
        }

        .notification-card {
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .notification-card:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 16px rgba(15,76,92,0.10);
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/Trady.css') }}">
</head>

<body data-page="notifications" class="flex justify-center">
    <nav id="side-menuDesktop"
        class="absolute md:fixed top-0 left-0 w-3/4 max-w-xs md:w-64 bg-white border-r border-gray-100 shadow-md z-50 transform -translate-x-full md:translate-x-0 transition-transform duration-300 ease-in-out dark:bg-gray-900 dark:border-r dark:border-gray-700 flex flex-col flex-shrink-0">
        <div class="flex justify-between items-center p-4 border-b border-gray-100 dark:border-gray-700">
            <h1 class="text-3xl pl-2 font-bold text-[#174B3C] dark:text-teal-300 mb-1 pt-1 font-display">
                TradyB<span class="text-[#66752A]">.</span>
            </h1>
        </div>
        <div class="p-4 overflow-y-auto flex-grow custom-scrollbar">
            <div class="hidden md:block mb-6">
                <h3 class="px-2 mb-2 text-xs font-semibold text-gray-400 uppercase tracking-wider">Navigation</h3>
                <ul class="space-y-1">
                    <li><a href="{{ url('/') }}"
                            class="flex items-center p-2 text-gray-700 hover:bg-teal-50 hover:text-[#174B3C] rounded-xl dark:text-gray-200 dark:hover:bg-gray-700 transition-colors duration-150"><i
                                data-lucide="home" class="w-5 h-5 mr-3 text-gray-500 dark:text-gray-400"></i>Home</a></li>
                    <li><a href="{{ url('/notifications') }}"
                            class="flex items-center p-2 text-white bg-[#174B3C] rounded-xl shadow-sm"><i data-lucide="bell" class="w-5 h-5 mr-3"></i>Notifications
                            <span data-notification-badge
                                class="hidden ml-auto min-w-5 h-5 px-1.5 text-[10px] font-bold leading-5 text-center text-white bg-[#174B3C] rounded-full"></span>
                        </a></li>
                    <li><a href="{{ url('/orders') }}"
                            class="flex items-center p-2 text-gray-700 hover:bg-teal-50 hover:text-[#174B3C] rounded-xl dark:text-gray-200 dark:hover:bg-gray-700 transition-colors duration-150"><i
                                data-lucide="clipboard-list"
                                class="w-5 h-5 mr-3 text-gray-500 dark:text-gray-400"></i>Orders</a></li>
                    <li><a href="{{ url('/messages') }}"
                            class="flex items-center p-2 text-gray-700 hover:bg-teal-50 hover:text-[#174B3C] rounded-xl dark:text-gray-200 dark:hover:bg-gray-700 transition-colors duration-150"><i
                                data-lucide="message-square"
                                class="w-5 h-5 mr-3 text-gray-500 dark:text-gray-400"></i>Messages</a></li>
                    <li id="login-btn-desktop">
                        <a href="{{ url('/') }}"
                            class="flex items-center p-2 text-gray-700 hover:bg-teal-50 hover:text-[#174B3C] rounded-xl dark:text-gray-200 dark:hover:bg-gray-700 transition-colors duration-150"><i
                                data-lucide="user" class="w-5 h-5 mr-3 text-gray-500 dark:text-gray-400"></i>Login</a>
                    </li>
                    <li id="logout-btn-desktop" class="hidden">
                        <div class="flex flex-col">
                            <div class="flex items-center p-2 text-[#174B3C] dark:text-rose-400">
                                <i data-lucide="user-check" class="w-5 h-5 mr-3"></i>
                                <span id="user-name-display">Logged in</span>
                            </div>
                            <a href="#" id="role-panel-link-desktop"
                                class="hidden items-center p-2 text-gray-700 hover:bg-gray-100 rounded-lg dark:text-gray-200 dark:hover:bg-gray-700 ml-6"><i
                                    data-lucide="layout-dashboard" class="w-5 h-5 mr-3 text-gray-500 dark:text-gray-400"></i><span>Panel</span></a>
                            <a href="#" onclick="handleNotificationsLogout(); return false;"
                                class="flex items-center p-2 text-gray-700 hover:bg-gray-100 rounded-lg dark:text-gray-200 dark:hover:bg-gray-700 ml-6"><i
                                    data-lucide="log-out" class="w-5 h-5 mr-3 text-gray-500 dark:text-gray-400"></i>Logout</a>
                        </div>
                    </li>
                </ul>
            </div>
            <div>
                <h3 class="px-2 mb-2 text-xs font-semibold text-gray-400 uppercase tracking-wider">Settings</h3>
                <ul class="space-y-1">
                    <li><a href="{{ url('/messages') }}?type=technical_support&openChat=true"
                            class="flex items-center p-2 text-gray-700 hover:bg-teal-50 hover:text-[#174B3C] rounded-xl dark:text-gray-200 dark:hover:bg-gray-700 transition-colors duration-150"><i
                                data-lucide="wrench" class="w-5 h-5 mr-3 text-gray-500 dark:text-gray-400"></i>Technical
                            Support</a></li>
                    <li class="flex items-center justify-between p-2 text-gray-700 dark:text-gray-200">
                        <div class="flex items-center"><i data-lucide="moon"
                                class="w-5 h-5 mr-3 text-gray-500 dark:text-gray-400"></i>Dark Mode</div>
                        <label for="dark-mode-toggle-desktop"
                            class="inline-flex relative items-center cursor-pointer"><input type="checkbox" value=""
                                id="dark-mode-toggle-desktop" class="dark-mode-toggle sr-only peer">
                            <div
                                class="w-11 h-6 bg-gray-200 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-[#174B3C]">
                            </div>
                        </label>
                    </li>
                    <li><a href="{{ url('/tracking') }}"
                            class="flex items-center p-2 text-gray-700 hover:bg-teal-50 hover:text-[#174B3C] rounded-xl dark:text-gray-200 dark:hover:bg-gray-700 transition-colors duration-150"><i
                                data-lucide="package-search"
                                class="w-5 h-5 mr-3 text-gray-500 dark:text-gray-400"></i>Track Orders</a></li>
                    <li><a href="#" onclick="alert('Coming soon!'); return false;"
                            class="flex items-center p-2 text-gray-700 hover:bg-teal-50 hover:text-[#174B3C] rounded-xl dark:text-gray-200 dark:hover:bg-gray-700 transition-colors duration-150"><i
                                data-lucide="bot"
                                class="w-5 h-5 mr-3 text-gray-500 dark:text-gray-400"></i>Chat Bot</a></li>
                </ul>
                <div class="mt-4 pt-4 border-t dark:border-gray-700">
                    <a href="{{ url('/special-order') }}"
                        class="flex items-center p-2 rounded-xl bg-gradient-to-r from-[#174B3C] to-[#36715D] text-white shadow-md hover:shadow-lg transition-all">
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

    <div class="mobile-container w-full relative pb-24 overflow-hidden dark:bg-[#172822]">
        <div id="side-menu"
            class="absolute top-0 left-0 h-full w-3/4 max-w-xs bg-white shadow-xl z-50 transform -translate-x-full transition-transform duration-300 ease-in-out dark:bg-gray-800 dark:border-r dark:border-gray-700">
            <div class="flex justify-between items-center p-4 border-b dark:border-gray-700">
                <h2 class="text-xl font-bold text-[#174B3C] dark:text-teal-300 font-display">Menu</h2>
                <button id="close-menu-btn"><i data-lucide="x"
                        class="w-6 h-6 text-gray-600 dark:text-gray-300"></i></button>
            </div>
            <div class="p-4">
                <ul class="space-y-2">
                    <li><a href="{{ url('/') }}"
                            class="flex items-center p-2 text-gray-700 hover:bg-teal-50 hover:text-[#174B3C] rounded-xl dark:text-gray-200 dark:hover:bg-gray-700 transition-colors duration-150"><i
                                data-lucide="home" class="w-5 h-5 mr-3 text-gray-500 dark:text-gray-400"></i>Home</a></li>
                    <li><a href="{{ url('/notifications') }}"
                            class="flex items-center p-2 text-white bg-[#174B3C] rounded-xl shadow-sm"><i data-lucide="bell" class="w-5 h-5 mr-3"></i>Notifications
                            <span data-notification-badge
                                class="hidden ml-auto min-w-5 h-5 px-1.5 text-[10px] font-bold leading-5 text-center text-white bg-[#174B3C] rounded-full"></span>
                        </a></li>
                    <li><a href="{{ url('/orders') }}"
                            class="flex items-center p-2 text-gray-700 hover:bg-teal-50 hover:text-[#174B3C] rounded-xl dark:text-gray-200 dark:hover:bg-gray-700 transition-colors duration-150"><i
                                data-lucide="clipboard-list"
                                class="w-5 h-5 mr-3 text-gray-500 dark:text-gray-400"></i>Orders</a></li>
                    <li><a href="{{ url('/messages') }}"
                            class="flex items-center p-2 text-gray-700 hover:bg-teal-50 hover:text-[#174B3C] rounded-xl dark:text-gray-200 dark:hover:bg-gray-700 transition-colors duration-150"><i
                                data-lucide="message-square"
                                class="w-5 h-5 mr-3 text-gray-500 dark:text-gray-400"></i>Messages</a></li>
                    <li><a href="#" id="role-panel-link-mobile"
                            class="hidden items-center p-2 text-gray-700 hover:bg-teal-50 hover:text-[#174B3C] rounded-xl dark:text-gray-200 dark:hover:bg-gray-700 transition-colors duration-150"><i
                                data-lucide="layout-dashboard"
                                class="w-5 h-5 mr-3 text-gray-500 dark:text-gray-400"></i><span>Panel</span></a></li>
                    <li class="flex items-center justify-between p-2 text-gray-700 dark:text-gray-200">
                        <div class="flex items-center">
                            <i data-lucide="moon" class="w-5 h-5 mr-3 text-gray-500 dark:text-gray-400"></i>Dark Mode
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
                            class="flex items-center p-2 text-gray-700 hover:bg-teal-50 hover:text-[#174B3C] rounded-xl dark:text-gray-200 dark:hover:bg-gray-700 transition-colors duration-150"><i
                                data-lucide="package-search"
                                class="w-5 h-5 mr-3 text-gray-500 dark:text-gray-400"></i>Track Orders</a></li>
                    <li><a href="#" onclick="alert('Coming soon!'); return false;"
                            class="flex items-center p-2 text-gray-700 hover:bg-teal-50 hover:text-[#174B3C] rounded-xl dark:text-gray-200 dark:hover:bg-gray-700 transition-colors duration-150"><i
                                data-lucide="bot"
                                class="w-5 h-5 mr-3 text-gray-500 dark:text-gray-400"></i>Chat Bot</a></li>
                </ul>
                <a href="{{ url('/special-order') }}"
                    class="flex items-center p-3 mt-4 rounded-xl bg-gradient-to-r from-[#174B3C] to-[#36715D] text-white shadow-md hover:shadow-lg transition-all">
                    <i data-lucide="sparkles" class="w-5 h-5 mr-3"></i>
                    <span class="font-bold">Special Order</span>
                </a>
            </div>
        </div>

        <div id="overlay" class="absolute inset-0 bg-black bg-opacity-40 z-40 hidden"></div>

        <header
            class="flex items-center justify-between p-4 bg-white/95 backdrop-blur-md border-b border-gray-100 sticky top-0 z-10 dark:bg-gray-900/95 dark:border-gray-700">
            <div class="flex items-center gap-3">
                <button id="menu-btn" class="md:hidden p-2 -ml-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700">
                    <i data-lucide="menu" class="w-6 h-6 text-gray-700 dark:text-gray-200"></i>
                </button>
                <div>
                    <h1
                        class="text-xl font-bold text-[#174B3C] dark:text-teal-300 font-display">Notifications
                    </h1>
                    <p id="notifications-subtitle" class="text-xs text-gray-500 dark:text-gray-400">Stay up to date</p>
                </div>
            </div>
            <button id="mark-all-read-btn"
                class="hidden items-center gap-2 px-3 py-2 text-sm font-semibold text-[#174B3C] hover:bg-teal-50 rounded-xl dark:text-teal-300 dark:hover:bg-[#174B3C]/10">
                <i data-lucide="check-check" class="w-4 h-4"></i>
                <span>Mark all read</span>
            </button>
        </header>

        <main class="p-4 md:p-6 max-w-3xl mx-auto">
            <div id="notifications-list" class="space-y-4"></div>
            <div class="mt-6 text-center">
                <button id="load-more-notifications-btn"
                    class="hidden px-6 py-3 text-sm font-semibold text-white bg-[#174B3C] rounded-full hover:bg-[#36715D] shadow-sm transition">
                    Load more
                </button>
            </div>
        </main>

        <footer
            class="fixed md:hidden bottom-0 left-0 right-0 max-w-[420px] mx-auto bg-white border-t border-gray-200 z-10 dark:bg-gray-800 dark:border-gray-700">
            <div class="flex items-center py-2 px-2">
                <a href="{{ url('/notifications') }}" class="flex flex-col items-center w-1/5 gap-1 text-[#174B3C] dark:text-teal-300"><span class="relative"><i data-lucide="bell" class="w-6 h-6"></i>
                        <span data-notification-badge
                            class="hidden absolute -top-2 -right-3 min-w-5 h-5 px-1 text-[10px] font-bold leading-5 text-center text-white bg-[#174B3C] rounded-full"></span>
                    </span>
                    <span class="text-xs font-semibold">Notifications</span><span class="w-5 h-0.5 bg-[#D7E875] rounded-full"></span></a>
                <a href="{{ url('/orders') }}"
                    class="flex flex-col items-center w-1/5 gap-1 text-gray-500 dark:text-gray-400">
                    <i data-lucide="clipboard-list" class="w-6 h-6"></i>
                    <span class="text-xs">Orders</span>
                </a>
                <a href="{{ url('/') }}" class="flex flex-col items-center w-1/5 gap-1 text-gray-500 dark:text-gray-400">
                    <i data-lucide="home" class="w-6 h-6"></i>
                    <span class="text-xs">Home</span>
                </a>
                <a href="{{ url('/messages') }}" class="flex flex-col items-center w-1/5 gap-1 text-gray-500 dark:text-gray-400">
                    <i data-lucide="message-square" class="w-6 h-6"></i>
                    <span class="text-xs">Messages</span>
                </a>
                <a href="#" id="mobile-account-btn" onclick="handleMobileAccountClick(); return false;"
                    class="flex flex-col items-center w-1/5 gap-1 text-gray-500 dark:text-gray-400">
                    <i data-lucide="user" class="w-6 h-6"></i>
                    <span class="text-xs" id="mobile-account-text">Account</span>
                </a>
            </div>
        </footer>
    </div>

    <script src="{{ asset('js/api.js') }}"></script>
    <script>
        const darkModeToggles = document.querySelectorAll('.dark-mode-toggle');
        const html = document.documentElement;
        const listEl = document.getElementById('notifications-list');
        const loadMoreBtn = document.getElementById('load-more-notifications-btn');
        const markAllBtn = document.getElementById('mark-all-read-btn');
        const subtitleEl = document.getElementById('notifications-subtitle');
        const state = {
            page: 1,
            lastPage: 1,
            notifications: [],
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

        function updateDarkModeToggles(isChecked) {
            darkModeToggles.forEach(toggle => {
                toggle.checked = isChecked;
            });
        }

        function initDarkMode() {
            const enabled = localStorage.getItem('darkMode') === 'enabled';
            html.classList.toggle('dark', enabled);
            updateDarkModeToggles(enabled);

            darkModeToggles.forEach(toggle => {
                toggle.addEventListener('change', () => {
                    const checked = toggle.checked;
                    html.classList.toggle('dark', checked);
                    localStorage.setItem('darkMode', checked ? 'enabled' : 'disabled');
                    updateDarkModeToggles(checked);
                });
            });
        }

        function updateMobileAuthUI() {
            const mobileAccountText = document.getElementById('mobile-account-text');
            if (!mobileAccountText) return;
            mobileAccountText.textContent = api.isAuthenticated() ? api.getUserName().split(' ')[0] : 'Account';
        }

        async function handleNotificationsLogout() {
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
                handleNotificationsLogout();
            }
        }

        function notificationMeta(type) {
            const map = {
                admin: ['megaphone', 'bg-teal-100 text-[#174B3C] dark:bg-[#174B3C]/30 dark:text-teal-300'],
                order: ['package', 'bg-blue-100 text-blue-600 dark:bg-blue-500/20 dark:text-blue-300'],
                payment: ['credit-card', 'bg-green-100 text-green-600 dark:bg-green-500/20 dark:text-green-300'],
                promotion: ['percent', 'bg-yellow-100 text-yellow-700 dark:bg-yellow-500/20 dark:text-yellow-300'],
                security: ['alert-triangle', 'bg-orange-100 text-orange-600 dark:bg-orange-500/20 dark:text-orange-300'],
                message: ['message-square', 'bg-indigo-100 text-indigo-600 dark:bg-indigo-500/20 dark:text-indigo-300'],
            };

            return map[type] || ['bell', 'bg-gray-100 text-gray-600 dark:bg-gray-700 dark:text-gray-300'];
        }

        function formatTime(value) {
            if (!value) return '';
            const date = new Date(value);
            if (Number.isNaN(date.getTime())) return '';

            const diffSeconds = Math.floor((Date.now() - date.getTime()) / 1000);
            if (diffSeconds < 60) return 'Just now';
            const diffMinutes = Math.floor(diffSeconds / 60);
            if (diffMinutes < 60) return `${diffMinutes}m ago`;
            const diffHours = Math.floor(diffMinutes / 60);
            if (diffHours < 24) return `${diffHours}h ago`;
            const diffDays = Math.floor(diffHours / 24);
            if (diffDays < 7) return `${diffDays}d ago`;
            return date.toLocaleDateString();
        }

        function safeNotificationUrl(value) {
            if (!value) return '';
            const url = String(value);
            if (url.startsWith('/')) return url;

            try {
                const parsed = new URL(url);
                return ['http:', 'https:'].includes(parsed.protocol) ? url : '';
            } catch (error) {
                return '';
            }
        }

        function renderAuthRequired() {
            state.notifications = [];
            state.page = 1;
            state.lastPage = 1;
            subtitleEl.textContent = 'Sign in to see your updates';
            markAllBtn.classList.add('hidden');
            markAllBtn.classList.remove('inline-flex');
            loadMoreBtn.classList.add('hidden');
            listEl.innerHTML = `
                <div class="text-center bg-gray-50 dark:bg-gray-800 p-8 rounded-xl">
                    <div class="w-12 h-12 mx-auto mb-3 rounded-full bg-rose-100 dark:bg-[#174B3C]/20 flex items-center justify-center">
                        <i data-lucide="lock" class="w-6 h-6 text-[#174B3C]"></i>
                    </div>
                    <h2 class="font-bold text-gray-800 dark:text-white">Sign in required</h2>
                    <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">Notifications are connected to your account.</p>
                    <a href="{{ url('/') }}" class="inline-flex mt-4 px-4 py-2 rounded-lg bg-[#174B3C] text-white font-semibold">Go to login</a>
                </div>
            `;
            lucide.createIcons();
        }

        function renderLoading() {
            subtitleEl.textContent = 'Loading your updates';
            markAllBtn.classList.add('hidden');
            markAllBtn.classList.remove('inline-flex');
            loadMoreBtn.classList.add('hidden');
            listEl.innerHTML = `
                <div class="flex items-center justify-center p-8 text-gray-500 dark:text-gray-400">
                    <i data-lucide="loader-2" class="w-6 h-6 mr-2 animate-spin"></i>
                    Loading notifications...
                </div>
            `;
            lucide.createIcons();
        }

        function renderError(message) {
            subtitleEl.textContent = 'Could not load notifications';
            markAllBtn.classList.add('hidden');
            markAllBtn.classList.remove('inline-flex');
            loadMoreBtn.classList.add('hidden');
            listEl.innerHTML = `
                <div class="text-center bg-red-50 dark:bg-red-500/10 p-8 rounded-xl">
                    <i data-lucide="alert-circle" class="w-8 h-8 mx-auto mb-3 text-red-500"></i>
                    <h2 class="font-bold text-red-700 dark:text-red-300">Something went wrong</h2>
                    <p class="mt-2 text-sm text-red-600 dark:text-red-200">${escapeHtml(message)}</p>
                    <button onclick="loadNotifications()" class="mt-4 px-4 py-2 rounded-lg bg-red-500 text-white font-semibold">Try again</button>
                </div>
            `;
            lucide.createIcons();
        }

        function renderEmpty() {
            subtitleEl.textContent = 'No notifications yet';
            markAllBtn.classList.add('hidden');
            markAllBtn.classList.remove('inline-flex');
            loadMoreBtn.classList.add('hidden');
            listEl.innerHTML = `
                <div class="text-center bg-gray-50 dark:bg-gray-800 p-8 rounded-xl">
                    <div class="w-12 h-12 mx-auto mb-3 rounded-full bg-gray-100 dark:bg-gray-700 flex items-center justify-center">
                        <i data-lucide="bell-off" class="w-6 h-6 text-gray-400"></i>
                    </div>
                    <h2 class="font-bold text-gray-800 dark:text-white">Nothing here yet</h2>
                    <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">New order, admin, and account updates will appear here.</p>
                </div>
            `;
            lucide.createIcons();
        }

        function renderNotifications() {
            if (!state.notifications.length) {
                renderEmpty();
                return;
            }

            const unreadCount = state.notifications.filter(notification => !notification.read_at).length;
            subtitleEl.textContent = unreadCount ? `${unreadCount} unread notification${unreadCount === 1 ? '' : 's'}` : 'All caught up';
            markAllBtn.classList.toggle('hidden', unreadCount === 0);
            markAllBtn.classList.toggle('inline-flex', unreadCount > 0);
            loadMoreBtn.classList.toggle('hidden', state.page >= state.lastPage);
            listEl.innerHTML = state.notifications.map(notificationCard).join('');
            lucide.createIcons();
        }

        function notificationCard(notification) {
            const unread = !notification.read_at;
            const [icon, colorClass] = notificationMeta(notification.type);
            const data = notification.data || {};
            const url = safeNotificationUrl(data.url);

            return `
                <article class="notification-card flex items-start gap-3 p-4 rounded-xl border shadow-sm transition ${unread ? 'bg-white border-l-4 border-[#174B3C] dark:bg-gray-800 dark:border-[#174B3C]' : 'bg-gray-50 border-transparent dark:bg-gray-800/70 dark:border-gray-700'}" data-id="${notification.id}">
                    <div class="w-10 h-10 ${colorClass} rounded-full flex-shrink-0 flex items-center justify-center">
                        <i data-lucide="${icon}" class="w-5 h-5"></i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <h3 class="font-bold text-gray-800 dark:text-white">${escapeHtml(notification.title)}</h3>
                                <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">${escapeHtml(notification.message)}</p>
                            </div>
                            ${unread ? '<span class="w-2.5 h-2.5 mt-1 rounded-full bg-[#174B3C] flex-shrink-0"></span>' : ''}
                        </div>
                        <div class="mt-3 flex flex-wrap items-center gap-3 text-xxs text-gray-400 dark:text-gray-500">
                            <span>${escapeHtml(formatTime(notification.created_at))}</span>
                            ${url ? `<a href="${escapeHtml(url)}" class="font-semibold text-[#174B3C] hover:underline">Open</a>` : ''}
                            ${unread ? `<button type="button" class="mark-notification-read font-semibold text-gray-600 hover:text-[#174B3C] dark:text-gray-300" data-id="${notification.id}">Mark read</button>` : ''}
                        </div>
                    </div>
                </article>
            `;
        }

        async function loadNotifications(page = 1, append = false) {
            if (!api.isAuthenticated()) {
                renderAuthRequired();
                refreshNotificationBadges();
                return;
            }

            if (!append) renderLoading();

            try {
                const response = await api.getNotifications({ per_page: 20, page });
                const rows = response.data || [];
                state.notifications = append ? state.notifications.concat(rows) : rows;
                state.page = response.current_page || page;
                state.lastPage = response.last_page || state.page;
                renderNotifications();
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

                renderError(error.message || 'Failed to load notifications.');
            }
        }

        async function markNotificationAsRead(id) {
            await api.markNotificationAsRead(id);
            state.notifications = state.notifications.map(notification => (
                Number(notification.id) === Number(id)
                    ? { ...notification, read_at: new Date().toISOString() }
                    : notification
            ));
            renderNotifications();
            refreshNotificationBadges();
        }

        async function markAllNotificationsAsRead() {
            await api.markAllNotificationsAsRead();
            const readAt = new Date().toISOString();
            state.notifications = state.notifications.map(notification => ({ ...notification, read_at: notification.read_at || readAt }));
            renderNotifications();
            refreshNotificationBadges();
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
            loadNotifications();
            lucide.createIcons();
        });

        document.getElementById('menu-btn')?.addEventListener('click', openMenu);
        document.getElementById('close-menu-btn')?.addEventListener('click', closeMenu);
        document.getElementById('overlay')?.addEventListener('click', closeMenu);
        markAllBtn?.addEventListener('click', markAllNotificationsAsRead);
        loadMoreBtn?.addEventListener('click', () => loadNotifications(state.page + 1, true));
        listEl?.addEventListener('click', event => {
            const button = event.target.closest('.mark-notification-read');
            if (button) markNotificationAsRead(button.dataset.id);
        });
    </script>
</body>

</html>
