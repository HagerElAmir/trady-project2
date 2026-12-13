<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Messages - TradyB</title>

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
        
        body { background-color: #F3F1E9; font-family: 'Inter', sans-serif; }
        .font-display { font-family: 'Space Grotesk', sans-serif; }
        .dark body { background-color: #172822; }
        .mobile-container { margin: 0 auto; background-color: #F3F1E9; min-height: 100vh; }
        .no-scroll { overflow: hidden; }

        #chat-screen {
            left: 0;
            right: 0;
            width: 100%;
        }

        @media (min-width: 768px) {
            #chat-screen {
                left: 16rem;
                width: calc(100% - 16rem);
                max-width: unset;
            }
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/Trady.css') }}">
</head>

<body data-page="messages" class="flex justify-center">
    <nav id="side-menuDesktop"
        class="absolute md:fixed top-0 left-0 w-3/4 max-w-xs md:w-64 bg-white border-r border-gray-100 shadow-md z-50 transform -translate-x-full md:translate-x-0 transition-transform duration-300 ease-in-out dark:bg-gray-900 dark:border-r dark:border-gray-700 flex flex-col flex-shrink-0">
        <div class="flex justify-between items-center p-4 border-b border-gray-100 dark:border-gray-700">
            <h1 class="text-3xl pl-2 font-bold text-[#174B3C] dark:text-teal-300 mb-1 pt-1 font-display">TradyB<span class="text-[#66752A]">.</span></h1>
        </div>
        <div class="p-4 overflow-y-auto flex-grow custom-scrollbar">
            <div class="hidden md:block mb-6">
                <h3 class="px-2 mb-2 text-xs font-semibold text-gray-400 uppercase tracking-wider">Navigation</h3>
                <ul class="space-y-1">
                    <li><a href="{{ url('/') }}"
                            class="flex items-center p-2 text-gray-700 hover:bg-teal-50 hover:text-[#174B3C] rounded-xl dark:text-gray-200 dark:hover:bg-gray-700 transition-colors duration-150"><i
                                data-lucide="home" class="w-5 h-5 mr-3 text-gray-500 dark:text-gray-400"></i>Home</a></li>
                    <li><a href="{{ url('/notifications') }}"
                            class="flex items-center p-2 text-gray-700 hover:bg-teal-50 hover:text-[#174B3C] rounded-xl dark:text-gray-200 dark:hover:bg-gray-700 transition-colors duration-150"><i
                                data-lucide="bell" class="w-5 h-5 mr-3 text-gray-500 dark:text-gray-400"></i>Notifications
                            <span data-notification-badge
                                class="hidden ml-auto min-w-5 h-5 px-1.5 text-[10px] font-bold leading-5 text-center text-white bg-[#174B3C] rounded-full"></span>
                        </a></li>
                    <li><a href="{{ url('/orders') }}"
                            class="flex items-center p-2 text-gray-700 hover:bg-teal-50 hover:text-[#174B3C] rounded-xl dark:text-gray-200 dark:hover:bg-gray-700 transition-colors duration-150"><i
                                data-lucide="clipboard-list" class="w-5 h-5 mr-3 text-gray-500 dark:text-gray-400"></i>Orders</a></li>
                    <li><a href="{{ url('/messages') }}"
                            class="flex items-center p-2 text-white bg-[#174B3C] rounded-xl shadow-sm"><i data-lucide="message-square" class="w-5 h-5 mr-3"></i>Messages
                            <span data-message-badge
                                class="hidden ml-auto min-w-5 h-5 px-1.5 text-[10px] font-bold leading-5 text-center text-white bg-[#174B3C] rounded-full"></span>
                        </a></li>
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
                            <a href="#" onclick="handleMessagesLogout(); return false;"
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
                                data-lucide="wrench" class="w-5 h-5 mr-3 text-gray-500 dark:text-gray-400"></i>Technical Support</a></li>
                    <li class="flex items-center justify-between p-2 text-gray-700 dark:text-gray-200">
                        <div class="flex items-center"><i data-lucide="moon"
                                class="w-5 h-5 mr-3 text-gray-500 dark:text-gray-400"></i>Dark Mode</div>
                        <label for="dark-mode-toggle-desktop" class="inline-flex relative items-center cursor-pointer">
                            <input type="checkbox" value="" id="dark-mode-toggle-desktop" class="dark-mode-toggle sr-only peer">
                            <div
                                class="w-11 h-6 bg-gray-200 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-[#174B3C]">
                            </div>
                        </label>
                    </li>
                    <li><a href="{{ url('/tracking') }}"
                            class="flex items-center p-2 text-gray-700 hover:bg-teal-50 hover:text-[#174B3C] rounded-xl dark:text-gray-200 dark:hover:bg-gray-700 transition-colors duration-150"><i
                                data-lucide="package-search" class="w-5 h-5 mr-3 text-gray-500 dark:text-gray-400"></i>Track Orders</a></li>
                    <li><a href="#" onclick="showToast('Coming soon'); return false;"
                            class="flex items-center p-2 text-gray-700 hover:bg-teal-50 hover:text-[#174B3C] rounded-xl dark:text-gray-200 dark:hover:bg-gray-700 transition-colors duration-150"><i
                                data-lucide="bot" class="w-5 h-5 mr-3 text-gray-500 dark:text-gray-400"></i>Chat Bot</a></li>
                </ul>
                <div class="mt-4 pt-4 border-t dark:border-gray-700">
                    <a href="{{ url('/special-order') }}"
                        class="flex items-center p-2.5 rounded-xl bg-gradient-to-r from-[#174B3C] to-[#36715D] text-white shadow-md hover:shadow-lg transition-all">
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
            <div class="flex justify-between items-center p-4 border-b border-gray-100 dark:border-gray-700">
                <h2 class="text-xl font-bold text-[#174B3C] dark:text-teal-300 font-display">Menu</h2>
                <button id="close-menu-btn"><i data-lucide="x" class="w-6 h-6 text-gray-600 dark:text-gray-300"></i></button>
            </div>
            <div class="p-4">
                <ul class="space-y-2">
                    <li><a href="{{ url('/') }}"
                            class="flex items-center p-2 text-gray-700 hover:bg-teal-50 hover:text-[#174B3C] rounded-xl dark:text-gray-200 dark:hover:bg-gray-700 transition-colors duration-150"><i
                                data-lucide="home" class="w-5 h-5 mr-3 text-gray-500 dark:text-gray-400"></i>Home</a></li>
                    <li><a href="{{ url('/notifications') }}"
                            class="flex items-center p-2 text-gray-700 hover:bg-teal-50 hover:text-[#174B3C] rounded-xl dark:text-gray-200 dark:hover:bg-gray-700 transition-colors duration-150"><i
                                data-lucide="bell" class="w-5 h-5 mr-3 text-gray-500 dark:text-gray-400"></i>Notifications
                            <span data-notification-badge
                                class="hidden ml-auto min-w-5 h-5 px-1.5 text-[10px] font-bold leading-5 text-center text-white bg-[#174B3C] rounded-full"></span>
                        </a></li>
                    <li><a href="{{ url('/orders') }}"
                            class="flex items-center p-2 text-gray-700 hover:bg-teal-50 hover:text-[#174B3C] rounded-xl dark:text-gray-200 dark:hover:bg-gray-700 transition-colors duration-150"><i
                                data-lucide="clipboard-list" class="w-5 h-5 mr-3 text-gray-500 dark:text-gray-400"></i>Orders</a></li>
                    <li><a href="{{ url('/messages') }}"
                            class="flex items-center p-2 text-white bg-[#174B3C] rounded-xl shadow-sm"><i data-lucide="message-square" class="w-5 h-5 mr-3"></i>Messages
                            <span data-message-badge
                                class="hidden ml-auto min-w-5 h-5 px-1.5 text-[10px] font-bold leading-5 text-center text-white bg-[#174B3C] rounded-full"></span>
                        </a></li>
                    <li><a href="#" id="role-panel-link-mobile"
                            class="hidden items-center p-2 text-gray-700 hover:bg-teal-50 hover:text-[#174B3C] rounded-xl dark:text-gray-200 dark:hover:bg-gray-700 transition-colors duration-150"><i
                                data-lucide="layout-dashboard" class="w-5 h-5 mr-3 text-gray-500 dark:text-gray-400"></i><span>Panel</span></a></li>
                    <li class="flex items-center justify-between p-2 text-gray-700 dark:text-gray-200">
                        <div class="flex items-center"><i data-lucide="moon" class="w-5 h-5 mr-3 text-gray-500 dark:text-gray-400"></i>Dark Mode</div>
                        <label for="dark-mode-toggle-mobile" class="inline-flex relative items-center cursor-pointer">
                            <input type="checkbox" value="" id="dark-mode-toggle-mobile" class="dark-mode-toggle sr-only peer">
                            <div
                                class="w-11 h-6 bg-gray-200 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-[#174B3C]">
                            </div>
                        </label>
                    </li>
                    <li><a href="{{ url('/tracking') }}"
                            class="flex items-center p-2 text-gray-700 hover:bg-teal-50 hover:text-[#174B3C] rounded-xl dark:text-gray-200 dark:hover:bg-gray-700 transition-colors duration-150"><i
                                data-lucide="package-search" class="w-5 h-5 mr-3 text-gray-500 dark:text-gray-400"></i>Track Orders</a></li>
                    <li><a href="#" onclick="showToast('Coming soon'); return false;"
                            class="flex items-center p-2 text-gray-700 hover:bg-teal-50 hover:text-[#174B3C] rounded-xl dark:text-gray-200 dark:hover:bg-gray-700 transition-colors duration-150"><i
                                data-lucide="bot" class="w-5 h-5 mr-3 text-gray-500 dark:text-gray-400"></i>Chat Bot</a></li>
                </ul>
                <a href="{{ url('/special-order') }}"
                    class="flex items-center p-3 mt-4 rounded-xl bg-gradient-to-r from-[#174B3C] to-[#36715D] text-white shadow-md">
                    <i data-lucide="sparkles" class="w-5 h-5 mr-3"></i>
                    <span class="font-bold">Special Order</span>
                </a>
            </div>
        </div>

        <div id="overlay" class="absolute inset-0 bg-black bg-opacity-40 z-40 hidden"></div>

        <header class="flex items-center justify-between p-4 bg-white/95 backdrop-blur-md border-b border-gray-100 sticky top-0 z-10 dark:bg-gray-900/95 dark:border-gray-700">
            <div class="flex items-center gap-3">
                <button id="menu-btn" class="md:hidden p-2 -ml-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700">
                    <i data-lucide="menu" class="w-6 h-6 text-gray-700 dark:text-gray-200"></i>
                </button>
                <div>
                    <h1 class="text-xl font-bold text-[#174B3C] dark:text-teal-300 font-display">Messages</h1>
                    <p id="messages-subtitle" class="text-xs text-gray-500 dark:text-gray-400">Special order requests</p>
                </div>
            </div>
            <button id="new-request-btn"
                class="hidden items-center gap-2 px-3 py-2 text-sm font-semibold text-white bg-[#174B3C] hover:bg-[#36715D] rounded-lg">
                <i data-lucide="sparkles" class="w-4 h-4"></i>
                <span>New request</span>
            </button>
        </header>

        <main class="p-4 md:p-6 max-w-3xl mx-auto">
            <div id="messages-list" class="space-y-4"></div>
        </main>

        <div id="chat-screen"
            class="fixed inset-0 z-20 w-full max-w-[420px] mx-auto bg-white shadow-2xl dark:bg-gray-900 transform translate-x-full transition-transform duration-300 flex flex-col">
            <header class="flex items-center p-4 bg-white border-b border-gray-200 flex-shrink-0 sticky top-0 z-10 dark:bg-gray-800 dark:border-gray-700">
                <button id="close-chat-btn" class="p-2 mr-2 rounded-full hover:bg-gray-100 dark:hover:bg-gray-700 transition duration-150">
                    <i data-lucide="arrow-left" class="w-6 h-6 text-gray-700 dark:text-gray-300"></i>
                </button>
                <div class="flex items-center gap-3 min-w-0">
                    <div class="w-10 h-10 bg-yellow-400 rounded-full flex items-center justify-center flex-shrink-0">
                        <i data-lucide="sparkles" class="w-5 h-5 text-white"></i>
                    </div>
                    <div class="min-w-0">
                        <h2 id="chat-title" class="text-lg font-bold text-gray-800 dark:text-white truncate">Special Order</h2>
                        <p id="chat-status" class="text-xs text-gray-500 dark:text-gray-400">New request</p>
                    </div>
                </div>
            </header>

            <div id="thread-messages" class="flex-grow p-4 overflow-y-auto space-y-4"></div>

            <div id="decline-panel" class="hidden mx-4 mb-3 p-3 rounded-lg bg-red-50 text-red-700 dark:bg-red-500/10 dark:text-red-200 text-sm"></div>

            <footer class="p-3 bg-white border-t border-gray-200 flex-shrink-0 dark:bg-gray-800 dark:border-gray-700">
                <form id="message-form" class="flex items-end gap-2">
                    <textarea id="message-input" rows="1" placeholder="Type your message..."
                        class="flex-grow min-h-[44px] max-h-32 py-2 px-4 text-gray-700 bg-gray-100 border-2 border-transparent rounded-lg focus:outline-none focus:border-[#174B3C] focus:ring-2 focus:ring-[#174B3C]/20 focus:bg-white dark:bg-gray-700 dark:text-gray-200 dark:placeholder-gray-400 resize-none"></textarea>
                    <button id="send-message-btn" type="submit"
                        class="p-3 bg-[#174B3C] rounded-xl text-white hover:bg-[#36715D] transition duration-150 disabled:opacity-50 disabled:cursor-not-allowed">
                        <i data-lucide="send" class="w-5 h-5"></i>
                    </button>
                </form>
            </footer>
        </div>

        <footer class="fixed md:hidden bottom-0 left-0 right-0 max-w-[420px] mx-auto bg-white border-t border-gray-200 z-10 dark:bg-gray-800 dark:border-gray-700">
            <div class="flex items-center py-2 px-2">
                <a href="{{ url('/notifications') }}" class="flex flex-col items-center w-1/5 gap-1 text-gray-500 dark:text-gray-400">
                    <span class="relative">
                        <i data-lucide="bell" class="w-6 h-6"></i>
                        <span data-notification-badge
                            class="hidden absolute -top-2 -right-3 min-w-5 h-5 px-1 text-[10px] font-bold leading-5 text-center text-white bg-[#174B3C] rounded-full"></span>
                    </span>
                    <span class="text-xs">Notifications</span>
                </a>
                <a href="{{ url('/orders') }}" class="flex flex-col items-center w-1/5 gap-1 text-gray-500 dark:text-gray-400">
                    <i data-lucide="clipboard-list" class="w-6 h-6"></i>
                    <span class="text-xs">Orders</span>
                </a>
                <a href="{{ url('/') }}" class="flex flex-col items-center w-1/5 gap-1 text-gray-500 dark:text-gray-400">
                    <i data-lucide="home" class="w-6 h-6"></i>
                    <span class="text-xs">Home</span>
                </a>
                <a href="{{ url('/messages') }}" class="flex flex-col items-center w-1/5 gap-1 text-[#174B3C] dark:text-teal-300"><span class="relative"><i data-lucide="message-square" class="w-6 h-6"></i>
                        <span data-message-badge
                            class="hidden absolute -top-2 -right-3 min-w-5 h-5 px-1 text-[10px] font-bold leading-5 text-center text-white bg-[#174B3C] rounded-full"></span>
                    </span>
                    <span class="text-xs font-semibold">Messages</span>
                </a>
                <a href="#" id="mobile-account-btn" onclick="handleMobileAccountClick(); return false;"
                    class="flex flex-col items-center w-1/5 gap-1 text-gray-500 dark:text-gray-400">
                    <i data-lucide="user" class="w-6 h-6"></i>
                    <span class="text-xs" id="mobile-account-text">Account</span>
                </a>
            </div>
        </footer>
    </div>

    <div id="toast"
        class="fixed bottom-24 left-1/2 -translate-x-1/2 z-50 px-5 py-2.5 rounded-full bg-[#174B3C] border border-[#D7E875]/40 text-white text-sm font-semibold shadow-lg opacity-0 pointer-events-none transition-opacity">
        <span></span>
    </div>

    <script src="{{ asset('js/api.js') }}"></script>
    <script>
        const darkModeToggles = document.querySelectorAll('.dark-mode-toggle');
        const html = document.documentElement;
        const listEl = document.getElementById('messages-list');
        const subtitleEl = document.getElementById('messages-subtitle');
        const newRequestBtn = document.getElementById('new-request-btn');
        const chatScreen = document.getElementById('chat-screen');
        const threadMessagesEl = document.getElementById('thread-messages');
        const chatTitleEl = document.getElementById('chat-title');
        const chatStatusEl = document.getElementById('chat-status');
        const declinePanel = document.getElementById('decline-panel');
        const messageForm = document.getElementById('message-form');
        const messageInput = document.getElementById('message-input');
        const sendMessageBtn = document.getElementById('send-message-btn');

        const state = {
            threads: [],
            activeThread: null,
            newThreadType: 'special_order',
            page: 1,
            lastPage: 1,
            pollTimer: null,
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

        function threadType(threadOrType) {
            const value = typeof threadOrType === 'string' ? threadOrType : threadOrType?.type;
            return value === 'technical_support' ? 'technical_support' : 'special_order';
        }

        function threadTypeLabel(type) {
            return threadType(type) === 'technical_support' ? 'Support' : 'Special Order';
        }

        function statusMeta(threadOrStatus) {
            const status = typeof threadOrStatus === 'object' ? threadOrStatus.status : threadOrStatus;
            const type = threadType(threadOrStatus);
            const supportMap = {
                pending: ['New', 'bg-yellow-100 text-yellow-700 dark:bg-yellow-500/20 dark:text-yellow-200'],
                accepted: ['In progress', 'bg-blue-100 text-blue-700 dark:bg-blue-500/20 dark:text-blue-200'],
                declined: ['Closed', 'bg-red-100 text-red-700 dark:bg-red-500/20 dark:text-red-200'],
                resolved: ['Fixed', 'bg-green-100 text-green-700 dark:bg-green-500/20 dark:text-green-200'],
            };
            const orderMap = {
                pending: ['Pending', 'bg-yellow-100 text-yellow-700 dark:bg-yellow-500/20 dark:text-yellow-200'],
                accepted: ['Accepted', 'bg-green-100 text-green-700 dark:bg-green-500/20 dark:text-green-200'],
                declined: ['Declined', 'bg-red-100 text-red-700 dark:bg-red-500/20 dark:text-red-200'],
                resolved: ['Closed', 'bg-gray-100 text-gray-700 dark:bg-gray-700 dark:text-gray-200'],
            };

            return (type === 'technical_support' ? supportMap : orderMap)[status] || ['New', 'bg-gray-100 text-gray-700 dark:bg-gray-700 dark:text-gray-200'];
        }

        function setMessageBadgeValue(count) {
            const displayValue = count > 99 ? '99+' : String(count);
            document.querySelectorAll('[data-message-badge]').forEach(badge => {
                badge.textContent = count > 0 ? displayValue : '';
                badge.classList.toggle('hidden', count <= 0);
            });
        }

        async function refreshMessageBadges() {
            if (!api.isAuthenticated()) {
                setMessageBadgeValue(0);
                return;
            }

            try {
                const data = await api.getUnreadMessageCount();
                setMessageBadgeValue(Number(data.count) || 0);
            } catch (error) {
                setMessageBadgeValue(0);
            }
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

        async function handleMessagesLogout() {
            await api.logout();
            updateAuthUI();
            updateMobileAuthUI();
            renderAuthRequired();
            refreshNotificationBadges();
            refreshMessageBadges();
        }

        function handleMobileAccountClick() {
            if (!api.isAuthenticated()) {
                window.location.href = '{{ url('/') }}';
                return;
            }

            if (confirm('Do you want to logout?')) {
                handleMessagesLogout();
            }
        }

        function renderAuthRequired() {
            subtitleEl.textContent = 'Sign in to manage requests';
            newRequestBtn.classList.add('hidden');
            newRequestBtn.classList.remove('inline-flex');
            listEl.innerHTML = `
                <div class="text-center bg-gray-50 dark:bg-gray-800 p-8 rounded-lg">
                    <div class="w-12 h-12 mx-auto mb-3 rounded-full bg-rose-100 dark:bg-[#174B3C]/20 flex items-center justify-center">
                        <i data-lucide="lock" class="w-6 h-6 text-[#174B3C]"></i>
                    </div>
                    <h2 class="font-bold text-gray-800 dark:text-white">Sign in required</h2>
                    <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">Requests and support messages are connected to your account.</p>
                    <a href="{{ url('/') }}" class="inline-flex mt-4 px-4 py-2 rounded-lg bg-[#174B3C] text-white font-semibold">Go to login</a>
                </div>
            `;
            lucide.createIcons();
        }

        function renderLoading() {
            subtitleEl.textContent = 'Loading your requests';
            newRequestBtn.classList.add('hidden');
            newRequestBtn.classList.remove('inline-flex');
            listEl.innerHTML = `
                <div class="flex items-center justify-center p-8 text-gray-500 dark:text-gray-400">
                    <i data-lucide="loader-2" class="w-6 h-6 mr-2 animate-spin"></i>
                    Loading messages...
                </div>
            `;
            lucide.createIcons();
        }

        function renderError(message) {
            subtitleEl.textContent = 'Could not load messages';
            listEl.innerHTML = `
                <div class="text-center bg-red-50 dark:bg-red-500/10 p-8 rounded-lg">
                    <i data-lucide="alert-circle" class="w-8 h-8 mx-auto mb-3 text-red-500"></i>
                    <h2 class="font-bold text-red-700 dark:text-red-300">Something went wrong</h2>
                    <p class="mt-2 text-sm text-red-600 dark:text-red-200">${escapeHtml(message)}</p>
                    <button onclick="loadThreads()" class="mt-4 px-4 py-2 rounded-lg bg-red-500 text-white font-semibold">Try again</button>
                </div>
            `;
            lucide.createIcons();
        }

        function renderEmpty() {
            subtitleEl.textContent = 'No requests yet';
            newRequestBtn.classList.remove('hidden');
            newRequestBtn.classList.add('inline-flex');
            listEl.innerHTML = `
                <div class="text-center bg-gray-50 dark:bg-gray-800 p-8 rounded-lg">
                    <div class="w-12 h-12 mx-auto mb-3 rounded-full bg-yellow-100 dark:bg-yellow-500/20 flex items-center justify-center">
                        <i data-lucide="sparkles" class="w-6 h-6 text-yellow-600 dark:text-yellow-300"></i>
                    </div>
                    <h2 class="font-bold text-gray-800 dark:text-white">No chats yet</h2>
                    <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">Start a special order or open a support ticket and our team will review it.</p>
                    <button onclick="openNewThread()" class="inline-flex items-center gap-2 mt-4 px-4 py-2 rounded-lg bg-[#174B3C] text-white font-semibold">
                        <i data-lucide="message-square-plus" class="w-4 h-4"></i>
                        Start a request
                    </button>
                    <button onclick="openNewThread('technical_support')" class="inline-flex items-center gap-2 mt-3 px-4 py-2 rounded-lg bg-gray-100 text-gray-700 dark:bg-gray-700 dark:text-gray-100 font-semibold">
                        <i data-lucide="wrench" class="w-4 h-4"></i>
                        Contact support
                    </button>
                </div>
            `;
            lucide.createIcons();
        }

        function renderThreads() {
            if (!state.threads.length) {
                renderEmpty();
                return;
            }

            const unreadCount = state.threads.reduce((total, thread) => total + (Number(thread.unread_count) || 0), 0);
            subtitleEl.textContent = unreadCount ? `${unreadCount} unread message${unreadCount === 1 ? '' : 's'}` : `${state.threads.length} request${state.threads.length === 1 ? '' : 's'}`;
            newRequestBtn.classList.remove('hidden');
            newRequestBtn.classList.add('inline-flex');
            listEl.innerHTML = state.threads.map(threadCard).join('');
            lucide.createIcons();
        }

        function threadCard(thread) {
            const [statusText, statusClass] = statusMeta(thread);
            const latest = thread.latest_message;
            const preview = latest?.content || 'No messages yet';
            const unread = Number(thread.unread_count) || 0;
            const typeLabel = threadTypeLabel(thread.type);

            return `
                <article class="message-thread-card p-4 rounded-2xl border shadow-sm cursor-pointer transition-all duration-200 hover:shadow-md hover:border-[#174B3C]/40 ${unread ? 'bg-white border-l-4 border-[#174B3C] dark:bg-gray-800 dark:border-[#174B3C]' : 'bg-white border-gray-100 dark:bg-gray-800 dark:border-gray-700'}" data-thread-id="${thread.id}">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <div class="flex items-center gap-2 flex-wrap">
                                <h3 class="font-bold text-gray-800 dark:text-white">${escapeHtml(thread.subject || 'Special Order')}</h3>
                                <span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-gray-100 text-gray-600 dark:bg-gray-700 dark:text-gray-200">${typeLabel}</span>
                                <span class="px-2 py-0.5 rounded-full text-xs font-semibold ${statusClass}">${statusText}</span>
                            </div>
                            <p class="text-sm text-gray-600 dark:text-gray-400 mt-1 line-clamp-2">${escapeHtml(preview)}</p>
                        </div>
                        ${unread ? `<span class="min-w-6 h-6 px-2 rounded-full bg-[#174B3C] text-white text-xs font-bold leading-6 text-center">${unread}</span>` : ''}
                    </div>
                    <div class="mt-3 flex items-center justify-between text-xs text-gray-400 dark:text-gray-500">
                        <span>${escapeHtml(formatTime(thread.last_message_at || thread.created_at))}</span>
                        <span>${latest?.sender?.name ? escapeHtml(latest.sender.name) : 'TradyB Team'}</span>
                    </div>
                </article>
            `;
        }

        function openChatShell() {
            chatScreen.classList.remove('translate-x-full');
            document.body.classList.add('no-scroll');
        }

        function closeChat() {
            chatScreen.classList.add('translate-x-full');
            document.body.classList.remove('no-scroll');
            state.activeThread = null;
        }

        function openNewThread(type = 'special_order') {
            const normalizedType = threadType(type);
            if (normalizedType === 'special_order') {
                window.location.href = '{{ url('/special-order') }}';
                return;
            }
            const isSupport = normalizedType === 'technical_support';
            state.activeThread = null;
            state.newThreadType = normalizedType;
            chatTitleEl.textContent = isSupport ? 'New Support Ticket' : 'New Special Order';
            chatStatusEl.textContent = isSupport ? 'Tell us what is not working' : 'Tell us what you need';
            declinePanel.classList.add('hidden');
            messageInput.disabled = false;
            sendMessageBtn.disabled = false;
            messageInput.placeholder = isSupport
                ? 'Describe the issue, page, order number, screenshots link, or steps to reproduce...'
                : 'Describe the product, specifications, links, and quantity...';
            threadMessagesEl.innerHTML = `
                <div class="flex flex-col items-center justify-center h-full text-center p-8">
                    <i data-lucide="${isSupport ? 'wrench' : 'file-text'}" class="w-12 h-12 text-rose-400 dark:text-[#174B3C] mb-4"></i>
                    <h3 class="font-bold text-xl text-gray-800 dark:text-white mb-2">${isSupport ? 'New Technical Support Ticket' : 'New Special Order Request'}</h3>
                    <p class="text-sm text-gray-600 dark:text-gray-400">${isSupport ? 'Send the details of the problem. The team can reply here and mark it fixed when done.' : 'Send the details you have. You can keep adding messages while the request is pending.'}</p>
                </div>
            `;
            lucide.createIcons();
            openChatShell();
            setTimeout(() => messageInput.focus(), 100);
        }

        async function openExistingThread(id) {
            openChatShell();
            threadMessagesEl.innerHTML = `
                <div class="flex items-center justify-center h-full text-gray-500 dark:text-gray-400">
                    <i data-lucide="loader-2" class="w-6 h-6 mr-2 animate-spin"></i>
                    Loading chat...
                </div>
            `;
            lucide.createIcons();

            try {
                const thread = await api.getMessageThread(id);
                state.activeThread = thread;
                upsertThread(thread);
                renderThreads();
                renderChat(thread);
                refreshMessageBadges();
            } catch (error) {
                threadMessagesEl.innerHTML = `
                    <div class="text-center p-8 text-red-600 dark:text-red-300">
                        <i data-lucide="alert-circle" class="w-8 h-8 mx-auto mb-3"></i>
                        <p>${escapeHtml(error.message || 'Failed to load chat.')}</p>
                    </div>
                `;
                lucide.createIcons();
            }
        }

        function renderChat(thread) {
            const [statusText, statusClass] = statusMeta(thread);
            chatTitleEl.textContent = thread.subject || 'Special Order';
            chatStatusEl.innerHTML = `<span class="px-2 py-0.5 rounded-full text-xs font-semibold ${statusClass}">${statusText}</span>`;
            const messages = thread.messages || [];

            threadMessagesEl.innerHTML = messages.length ? messages.map(messageBubble).join('') : `
                <div class="flex items-center justify-center h-full text-sm text-gray-500 dark:text-gray-400">No messages yet.</div>
            `;

            if (thread.status === 'declined' || thread.status === 'resolved') {
                const closedText = thread.status === 'resolved' ? 'Support request fixed.' : (thread.type === 'technical_support' ? 'Support request closed.' : 'Request declined.');
                const note = thread.status === 'resolved' ? thread.resolution_note : thread.decline_reason;
                declinePanel.innerHTML = `<strong>${closedText}</strong>${note ? ` ${escapeHtml(note)}` : ''}`;
                declinePanel.classList.remove('hidden');
                messageInput.disabled = true;
                sendMessageBtn.disabled = true;
                messageInput.placeholder = 'This chat is read-only. Start a new request if needed.';
            } else {
                declinePanel.classList.add('hidden');
                messageInput.disabled = false;
                sendMessageBtn.disabled = false;
                messageInput.placeholder = thread.status === 'pending'
                    ? 'Add more details while the request is pending...'
                    : 'Type your message...';
            }

            lucide.createIcons();
            threadMessagesEl.scrollTop = threadMessagesEl.scrollHeight;
            messageInput.focus();
        }

        function messageBubble(message) {
            const mine = Number(message.sender_id) === Number(api.user?.id);
            const senderName = mine ? 'You' : (message.sender?.name || 'TradyB Team');

            return `
                <div class="flex ${mine ? 'justify-end' : 'justify-start'}">
                    <div class="max-w-[82%] rounded-2xl px-4 py-3 ${mine ? 'bg-[#174B3C] text-white rounded-br-sm' : 'bg-white border border-gray-100 text-gray-800 dark:bg-gray-800 dark:border-gray-700 dark:text-gray-100 rounded-bl-sm'}">
                        <div class="text-[11px] font-semibold opacity-80 mb-1">${escapeHtml(senderName)}</div>
                        <p class="text-sm whitespace-pre-wrap break-words">${escapeHtml(message.content)}</p>
                        <div class="text-[10px] opacity-70 mt-2">${escapeHtml(formatTime(message.created_at))}</div>
                    </div>
                </div>
            `;
        }

        function upsertThread(thread) {
            const index = state.threads.findIndex(row => Number(row.id) === Number(thread.id));
            if (index >= 0) {
                state.threads[index] = { ...state.threads[index], ...thread };
            } else {
                state.threads.unshift(thread);
            }
            state.threads.sort((a, b) => new Date(b.last_message_at || b.created_at) - new Date(a.last_message_at || a.created_at));
        }

        async function loadThreads(page = 1) {
            if (!api.isAuthenticated()) {
                renderAuthRequired();
                refreshNotificationBadges();
                refreshMessageBadges();
                return;
            }

            renderLoading();

            try {
                const response = await api.getMessageThreads({ per_page: 20, page });
                state.threads = response.data || [];
                state.page = response.current_page || page;
                state.lastPage = response.last_page || state.page;
                renderThreads();
                refreshNotificationBadges();
                refreshMessageBadges();
                openRequestedThreadFromUrl();
            } catch (error) {
                if (error.message === 'Unauthenticated.') {
                    api.clearToken();
                    updateAuthUI();
                    updateMobileAuthUI();
                    renderAuthRequired();
                    return;
                }
                renderError(error.message || 'Failed to load messages.');
            }
        }

        function openRequestedThreadFromUrl() {
            const params = new URLSearchParams(window.location.search);
            const threadId = params.get('thread');
            const openChat = params.get('openChat');
            const type = params.get('type') === 'technical_support' ? 'technical_support' : 'special_order';

            if (threadId) {
                openExistingThread(threadId);
                window.history.replaceState(null, '', '{{ url('/messages') }}');
                return;
            }

            if (openChat === 'true') {
                openNewThread(type);
                window.history.replaceState(null, '', '{{ url('/messages') }}');
            }
        }

        function resizeMessageInput() {
            messageInput.style.height = 'auto';
            messageInput.style.height = `${Math.min(messageInput.scrollHeight, 128)}px`;
        }

        function clearMessageInput() {
            messageInput.value = '';
            resizeMessageInput();
        }

        async function submitMessage(event) {
            event.preventDefault();
            const content = messageInput.value.trim();
            if (!content || sendMessageBtn.disabled) return;

            sendMessageBtn.disabled = true;

            try {
                if (state.activeThread) {
                    const response = await api.sendThreadMessage(state.activeThread.id, content);
                    clearMessageInput();
                    await openExistingThread(response.data.thread.id);
                } else {
                    const type = state.newThreadType || 'special_order';
                    const subject = type === 'technical_support' ? 'Technical Support' : 'Special Order';
                    const response = await api.createMessageThread(content, subject, type);
                    clearMessageInput();
                    state.activeThread = response.data;
                    upsertThread(response.data);
                    renderThreads();
                    renderChat(response.data);
                    showToast(type === 'technical_support' ? 'Support ticket sent' : 'Request sent');
                }
                refreshMessageBadges();
            } catch (error) {
                showToast(error.message || 'Failed to send message', 'error');
            } finally {
                sendMessageBtn.disabled = ['declined', 'resolved'].includes(state.activeThread?.status);
            }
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

        function startPolling() {
            if (state.pollTimer) clearInterval(state.pollTimer);
            state.pollTimer = setInterval(async () => {
                if (!api.isAuthenticated() || document.hidden) return;
                if (state.activeThread) {
                    await openExistingThread(state.activeThread.id);
                } else {
                    await loadThreads();
                }
            }, 15000);
        }

        document.getElementById('menu-btn')?.addEventListener('click', openMenu);
        document.getElementById('close-menu-btn')?.addEventListener('click', closeMenu);
        document.getElementById('overlay')?.addEventListener('click', closeMenu);
        document.getElementById('close-chat-btn')?.addEventListener('click', closeChat);
        newRequestBtn?.addEventListener('click', () => openNewThread());
        messageForm?.addEventListener('submit', submitMessage);
        messageInput.addEventListener('keydown', event => {
            if (event.key !== 'Enter' || event.shiftKey || event.isComposing) return;

            event.preventDefault();
            messageForm?.requestSubmit();
        });

        listEl.addEventListener('click', event => {
            const card = event.target.closest('.message-thread-card');
            if (card) openExistingThread(card.dataset.threadId);
        });

        messageInput.addEventListener('input', resizeMessageInput);

        document.addEventListener('DOMContentLoaded', () => {
            initDarkMode();
            updateAuthUI();
            updateMobileAuthUI();
            loadThreads();
            startPolling();
            lucide.createIcons();
        });
    </script>
</body>

</html>
