<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - TradyB</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <!-- API Service -->
    <script src="{{ asset('js/api.js') }}"></script>

    <!-- Custom Fonts (Space Grotesk display, Inter for English, Cairo for Arabic) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700&family=Inter:wght@300;400;500;600;700&family=Cairo:wght@400;500;600;700&display=swap"
        rel="stylesheet">

    <script>
        // Set up Tailwind dark mode and custom font
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Cairo', 'Inter', 'sans-serif'],
                        display: ['Space Grotesk', 'Cairo', 'sans-serif'],
                    },
                },
            },
        }
    </script>
    <style>
        /* Custom scrollbar for a cleaner look */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }

        .dark ::-webkit-scrollbar-track {
            background: #2d3748;
        }

        ::-webkit-scrollbar-thumb {
            background: #888;
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #555;
        }

        .dark ::-webkit-scrollbar-thumb {
            background: #718096;
        }

        .dark ::-webkit-scrollbar-thumb:hover {
            background: #a0aec0;
        }

        /* Style for the expense modal transition */
        #expense-modal-content {
            transition: transform 0.2s ease-out, opacity 0.2s ease-out;
        }

        #expense-modal-content,
        #add-expense-modal-content,
        #delete-confirm-modal-content,
        #supplier-modal-content,
        #redirect-order-modal-content,
        #account-settings-modal-content {
            transition: transform 0.2s ease-out, opacity 0.2s ease-out;
        }

        .gift-card-option.selected {
            border-color: #174B3C;
            /* Trady-primary */
            background-color: #f0fdfa;
            /* teal-50 */
        }

        .dark .gift-card-option.selected {
            background-color: rgba(23, 75, 60, 0.25);
            /* Trady-primary with alpha */
            border-color: #36715D;
            /* Trady-primary-light */
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/Trady.css') }}">
</head>

<body data-page="admin" class="bg-[#F3F1E9] dark:bg-[#172822] font-sans text-[#172822] dark:text-gray-100">

    <div class="flex h-screen">
        <!-- Sidebar Navigation -->
        <aside class="w-64 bg-white dark:bg-[#172822] border-r border-l border-teal-100 dark:border-teal-900/50 shadow-sm flex flex-col transition-all duration-300">
            <div class="flex items-center justify-center p-5 border-b border-teal-100 dark:border-teal-900/50">
                <h1
                    class="text-2xl font-bold font-display text-[#174B3C] dark:text-teal-300 tracking-tight flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-[#D7E875] inline-block"></span>
                    TradyB Admin
                </h1>
            </div>
            <nav class="flex-1 px-4 py-4 space-y-1.5 overflow-y-auto">
                <a href="#"
                    class="nav-link active flex items-center p-3 text-white bg-[#174B3C] rounded-xl shadow-sm transition-all"
                    data-page="customers-page">
                    <i data-lucide="users" class="w-5 h-5 ml-3"></i>
                    <span>العملاء</span>
                </a>
                <a href="#"
                    class="nav-link flex items-center p-3 text-[#52635B] hover:bg-teal-50 hover:text-[#174B3C] dark:text-gray-300 dark:hover:bg-[#1A2E3B] dark:hover:text-teal-300 rounded-xl transition-all"
                    data-page="suppliers-page">
                    <i data-lucide="building-2" class="w-5 h-5 ml-3"></i>
                    <span>البائعين والمصانع</span>
                </a>
                <a href="#"
                    class="nav-link flex items-center p-3 text-[#52635B] hover:bg-teal-50 hover:text-[#174B3C] dark:text-gray-300 dark:hover:bg-[#1A2E3B] dark:hover:text-teal-300 rounded-xl transition-all"
                    data-page="products-page">
                    <i data-lucide="package" class="w-5 h-5 ml-3"></i>
                    <span>المنتجات</span>
                </a>
                <a href="#"
                    class="nav-link flex items-center p-3 text-[#52635B] hover:bg-teal-50 hover:text-[#174B3C] dark:text-gray-300 dark:hover:bg-[#1A2E3B] dark:hover:text-teal-300 rounded-xl transition-all"
                    data-page="categories-page">
                    <i data-lucide="folder-tree" class="w-5 h-5 ml-3"></i>
                    <span>الفئات</span>
                </a>
                <a href="#"
                    class="nav-link flex items-center p-3 text-[#52635B] hover:bg-teal-50 hover:text-[#174B3C] dark:text-gray-300 dark:hover:bg-[#1A2E3B] dark:hover:text-teal-300 rounded-xl transition-all"
                    data-page="currencies-page">
                    <i data-lucide="coins" class="w-5 h-5 ml-3"></i>
                    <span>العملات</span>
                </a>
                <a href="#"
                    class="nav-link flex items-center p-3 text-[#52635B] hover:bg-teal-50 hover:text-[#174B3C] dark:text-gray-300 dark:hover:bg-[#1A2E3B] dark:hover:text-teal-300 rounded-xl transition-all"
                    data-page="sales-page">
                    <i data-lucide="trending-up" class="w-5 h-5 ml-3"></i>
                    <span>المبيعات</span>
                </a>
                <a href="#"
                    class="nav-link flex items-center p-3 text-[#52635B] hover:bg-teal-50 hover:text-[#174B3C] dark:text-gray-300 dark:hover:bg-[#1A2E3B] dark:hover:text-teal-300 rounded-xl transition-all"
                    data-page="commissions-page">
                    <i data-lucide="percent" class="w-5 h-5 ml-3"></i>
                    <span>العمولات</span>
                </a>
                <a href="#"
                    class="nav-link flex items-center p-3 text-[#52635B] hover:bg-teal-50 hover:text-[#174B3C] dark:text-gray-300 dark:hover:bg-[#1A2E3B] dark:hover:text-teal-300 rounded-xl transition-all"
                    data-page="orders-page">
                    <i data-lucide="clipboard-list" class="w-5 h-5 ml-3"></i>
                    <span class="flex-1">الاوردرات</span>
                    <span id="admin-orders-alert" class="hidden min-w-5 h-5 px-1.5 rounded-full bg-[#D7E875] text-[#172822] text-[11px] font-bold leading-5 text-center shadow-sm"></span>
                </a>
                <a href="#"
                    class="nav-link flex items-center p-3 text-[#52635B] hover:bg-teal-50 hover:text-[#174B3C] dark:text-gray-300 dark:hover:bg-[#1A2E3B] dark:hover:text-teal-300 rounded-xl transition-all"
                    data-page="messages-page">
                    <i data-lucide="message-square" class="w-5 h-5 ml-3"></i>
                    <span>الرسائل</span>
                </a>
                <!-- START: New Nav Link (Card Generator) -->
                <a href="#"
                    class="nav-link flex items-center p-3 text-[#52635B] hover:bg-teal-50 hover:text-[#174B3C] dark:text-gray-300 dark:hover:bg-[#1A2E3B] dark:hover:text-teal-300 rounded-xl transition-all"
                    data-page="card-generator-page">
                    <i data-lucide="credit-card" class="w-5 h-5 ml-3"></i>
                    <span>مولد الكروت</span>
                </a>
                <!-- END: New Nav Link (Card Generator) -->
                <!-- START: New Nav Link (Withdrawal Requests) -->
                <a href="#"
                    class="nav-link flex items-center p-3 text-[#52635B] hover:bg-teal-50 hover:text-[#174B3C] dark:text-gray-300 dark:hover:bg-[#1A2E3B] dark:hover:text-teal-300 rounded-xl transition-all"
                    data-page="withdrawal-requests-page">
                    <i data-lucide="arrow-down-up" class="w-5 h-5 ml-3"></i>
                    <span>طلبات السحب</span>
                </a>
                <!-- END: New Nav Link (Withdrawal Requests) -->
                <a href="#"
                    class="nav-link flex items-center p-3 text-[#52635B] hover:bg-teal-50 hover:text-[#174B3C] dark:text-gray-300 dark:hover:bg-[#1A2E3B] dark:hover:text-teal-300 rounded-xl transition-all"
                    data-page="ads-page">
                    <i data-lucide="megaphone" class="w-5 h-5 ml-3"></i>
                    <span>الاعلانات</span>
                </a>
                <a href="#"
                    class="nav-link flex items-center p-3 text-[#52635B] hover:bg-teal-50 hover:text-[#174B3C] dark:text-gray-300 dark:hover:bg-[#1A2E3B] dark:hover:text-teal-300 rounded-xl transition-all"
                    data-page="shipping-page">
                    <i data-lucide="truck" class="w-5 h-5 ml-3"></i>
                    <span>شركات الشحن</span>
                </a>
                <a href="#"
                    class="nav-link flex items-center p-3 text-[#52635B] hover:bg-teal-50 hover:text-[#174B3C] dark:text-gray-300 dark:hover:bg-[#1A2E3B] dark:hover:text-teal-300 rounded-xl transition-all"
                    data-page="expenses-page">
                    <i data-lucide="dollar-sign" class="w-5 h-5 ml-3"></i>
                    <span>المصروفات</span>
                </a>
                <a href="#"
                    class="nav-link flex items-center p-3 text-[#52635B] hover:bg-teal-50 hover:text-[#174B3C] dark:text-gray-300 dark:hover:bg-[#1A2E3B] dark:hover:text-teal-300 rounded-xl transition-all"
                    data-page="debts-page">
                    <i data-lucide="trending-down" class="w-5 h-5 ml-3"></i>
                    <span>المديونيات</span>
                </a>
                <a href="#"
                    class="nav-link flex items-center p-3 text-[#52635B] hover:bg-teal-50 hover:text-[#174B3C] dark:text-gray-300 dark:hover:bg-[#1A2E3B] dark:hover:text-teal-300 rounded-xl transition-all"
                    data-page="users-page">
                    <i data-lucide="user-pen" class="w-5 h-5 ml-3"></i>
                    <span>الموظفين</span>
                </a>
            </nav>
            <div class="p-4 border-t border-teal-100 dark:border-teal-900/50 space-y-3">
                <div id="admin-user-info" class="px-3 text-xs uppercase tracking-wider text-[#52635B] dark:text-gray-400">
                    <span id="admin-user-name" class="font-semibold">مدير</span>
                </div>
                <button type="button" id="open-account-settings-btn"
                    class="w-full flex items-center justify-center gap-2 p-3 rounded-xl bg-teal-50/70 hover:bg-teal-100/80 dark:bg-[#1A2E3B] dark:hover:bg-teal-900/40 text-[#174B3C] dark:text-teal-300 text-sm font-semibold transition-colors">
                    <i data-lucide="settings" class="w-4 h-4"></i>
                    <span>إعدادات الحساب</span>
                </button>
                <label for="dark-mode-toggle"
                    class="flex items-center justify-between gap-3 p-3 rounded-xl bg-teal-50/70 hover:bg-teal-100/80 dark:bg-[#1A2E3B] dark:hover:bg-teal-900/40 text-[#174B3C] dark:text-gray-200 cursor-pointer transition-colors">
                    <span class="flex items-center gap-3">
                        <i data-lucide="moon" class="w-5 h-5 text-[#174B3C] dark:text-teal-300"></i>
                        <span class="text-sm font-semibold">Dark Mode</span>
                    </span>
                    <span class="inline-flex relative items-center">
                        <input type="checkbox" value="" id="dark-mode-toggle" class="sr-only peer">
                        <span
                            class="w-10 h-5 bg-gray-200 rounded-full peer dark:bg-gray-600 peer-checked:after:-translate-x-5 peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:right-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-transform peer-checked:bg-[#174B3C]"></span>
                    </span>
                </label>
                <div class="grid grid-cols-2 gap-2">
                    <a href="{{ url('/') }}" target="_blank"
                        class="p-3 rounded-xl bg-teal-50/70 hover:bg-teal-100/80 dark:bg-[#1A2E3B] dark:hover:bg-teal-900/40 text-[#174B3C] dark:text-teal-300 text-sm font-semibold transition-colors flex items-center justify-center gap-2">
                        <i data-lucide="shopping-bag" class="w-4 h-4"></i>
                        <span>Shop</span>
                    </a>
                    <button onclick="adminLogout()"
                        class="p-3 rounded-xl bg-red-50 hover:bg-red-100 dark:bg-red-500/10 dark:hover:bg-red-500/20 text-red-600 dark:text-red-300 text-sm font-semibold transition-colors flex items-center justify-center gap-2">
                        <i data-lucide="log-out" class="w-4 h-4"></i>
                        <span>Logout</span>
                    </button>
                </div>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 p-6 md:p-8 overflow-y-auto bg-[#F3F1E9] dark:bg-[#172822]">

            <!-- Customers Page -->
            <div id="customers-page" class="page-content">
                <h1 class="text-3xl font-bold font-display text-[#172822] dark:text-white mb-6 pr-4 border-r-4 border-[#D7E875]">العملاء</h1>
                <div class="mb-4 flex flex-col md:flex-row gap-3 items-center">
                    <div class="relative flex-1 w-full">
                        <input type="text" id="customer-search" placeholder="ابحث عن عميل بالاسم, التليفون, العنوان..."
                            class="w-full p-3 pr-10 border border-gray-200 dark:border-gray-600 rounded-xl bg-white dark:bg-[#1A2E3B] text-[#172822] dark:text-gray-200 focus:outline-none focus:border-[#174B3C] focus:ring-2 focus:ring-teal-100 dark:focus:ring-teal-900">
                        <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                            <i data-lucide="search" class="w-5 h-5 text-[#52635B]"></i>
                        </div>
                    </div>
                    <button id="open-notification-modal-btn"
                        class="w-full md:w-auto px-5 py-3 bg-[#174B3C] hover:bg-[#36715D] text-white rounded-xl font-semibold transition-colors shadow-sm flex items-center justify-center">
                        <i data-lucide="send" class="w-5 h-5 ml-2"></i>
                        <span>إرسال إشعار </span>
                    </button>
                </div>
                <div class="bg-white dark:bg-[#1A2E3B] rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-right">
                            <thead class="bg-[#174B3C] text-white">
                                <tr>
                                    <th class="p-4 font-semibold text-white">كود العميل</th>
                                    <th class="p-4 font-semibold text-white">الاسم</th>
                                    <th class="p-4 font-semibold text-white">تليفون</th>
                                    <th class="p-4 font-semibold text-white">عنوان</th>
                                    <!-- END: New Column Header -->
                                    <th class="p-4 font-semibold text-white">بريد الكتروني</th>
                                    <th class="p-4 font-semibold text-white">إجراء</th>
                                </tr>
                            </thead>
                            <tbody id="customer-table-body" class="divide-y divide-gray-100 dark:divide-gray-700 bg-white dark:bg-[#1A2E3B]">
                                
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Suppliers Page -->
            <div id="suppliers-page" class="page-content hidden">
                <h1 class="text-3xl font-bold font-display text-[#172822] dark:text-white mb-6 pr-4 border-r-4 border-[#D7E875]">البائعين والمصانع</h1>
                <div class="mb-6 flex justify-end">
                    <button id="open-add-supplier-modal-btn"
                        class="px-5 py-3 bg-[#174B3C] hover:bg-[#36715D] text-white rounded-xl font-semibold transition-colors shadow-sm flex items-center justify-center">
                        <i data-lucide="plus" class="w-5 h-5 ml-2"></i>
                        <span>إضافة بائع أو مصنع</span>
                    </button>
                </div>
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    <!-- Factories Card -->
                    <div class="bg-white dark:bg-[#1A2E3B] rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
                        <h2 class="text-xl font-bold font-display text-[#172822] dark:text-white mb-4">المصانع</h2>
                        <div class="mb-4 relative">
                            <input type="text" id="factories-search" placeholder="ابحث عن مصنع..."
                                class="w-full p-2.5 pr-9 border border-gray-200 dark:border-gray-600 rounded-xl bg-white dark:bg-[#172822] text-[#172822] dark:text-gray-200 focus:outline-none focus:border-[#174B3C] focus:ring-2 focus:ring-teal-100 dark:focus:ring-teal-900">
                            <div class="absolute inset-y-0 right-0 flex items-center pr-2.5 pointer-events-none">
                                <i data-lucide="search" class="w-4 h-4 text-[#52635B]"></i>
                            </div>
                        </div>
                        <div class="overflow-x-auto rounded-2xl border border-gray-100 dark:border-gray-700 overflow-hidden">
                            <table class="w-full text-right">
                                <thead class="bg-[#174B3C] text-white">
                                    <tr>
                                        <th class="p-3 font-semibold text-white">كود</th>
                                        <th class="p-3 font-semibold text-white">الاسم</th>
                                        <th class="p-3 font-semibold text-white">تليفون</th>
                                        <th class="p-3 font-semibold text-white">العمولة</th>
                                    </tr>
                                </thead>
                                <tbody id="factories-table-body" class="divide-y divide-gray-100 dark:divide-gray-700 bg-white dark:bg-[#1A2E3B]">
                                    <!-- UPDATED ROW 1 -->
                                    <tr class="supplier-row hover:bg-teal-50/70 dark:hover:bg-teal-900/20 transition cursor-pointer"
                                        data-name="مصنع النور" data-phone="0221234567" data-commission="15%"
                                        data-type="مصنع" data-address="123 شارع المصانع، المنطقة الصناعية، القاهرة"
                                        data-bank-name="بنك مصر" data-bank-account="1000123456789"
                                        data-bank-iban="EG380002000100012345678901234">
                                        <td class="p-3 text-[#172822] dark:text-gray-200">F#001</td>
                                        <td class="p-3 text-[#172822] dark:text-gray-200 font-medium">مصنع النور</td>
                                        <td class="p-3 text-[#172822] dark:text-gray-200">0221234567</td>
                                        <td class="p-3 text-[#172822] dark:text-gray-200">15%</td>
                                    </tr>
                                    <!-- UPDATED ROW 2 -->
                                    <tr class="supplier-row hover:bg-teal-50/70 dark:hover:bg-teal-900/20 transition cursor-pointer"
                                        data-name="مصنع الهلال" data-phone="0334567890" data-commission="12%"
                                        data-type="مصنع" data-address="45 شارع النسيج، المنطقة الصناعية، الاسكندرية"
                                        data-bank-name="البنك الأهلي المصري" data-bank-account="2000987654321"
                                        data-bank-iban="EG390003000200098765432104567">
                                        <td class="p-3 text-[#172822] dark:text-gray-200">F#002</td>
                                        <td class="p-3 text-[#172822] dark:text-gray-200 font-medium">مصنع الهلال</td>
                                        <td class="p-3 text-[#172822] dark:text-gray-200">0334567890</td>
                                        <td class="p-3 text-[#172822] dark:text-gray-200">12%</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <!-- Sellers Card -->
                    <div class="bg-white dark:bg-[#1A2E3B] rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
                        <h2 class="text-xl font-bold font-display text-[#172822] dark:text-white mb-4">البائعين</h2>
                        <div class="mb-4 relative">
                            <input type="text" id="sellers-search" placeholder="ابحث عن بائع..."
                                class="w-full p-2.5 pr-9 border border-gray-200 dark:border-gray-600 rounded-xl bg-white dark:bg-[#172822] text-[#172822] dark:text-gray-200 focus:outline-none focus:border-[#174B3C] focus:ring-2 focus:ring-teal-100 dark:focus:ring-teal-900">
                            <div class="absolute inset-y-0 right-0 flex items-center pr-2.5 pointer-events-none">
                                <i data-lucide="search" class="w-4 h-4 text-[#52635B]"></i>
                            </div>
                        </div>
                        <div class="overflow-x-auto rounded-2xl border border-gray-100 dark:border-gray-700 overflow-hidden">
                            <table class="w-full text-right">
                                <thead class="bg-[#174B3C] text-white">
                                    <tr>
                                        <th class="p-3 font-semibold text-white">كود</th>
                                        <th class="p-3 font-semibold text-white">الاسم</th>
                                        <th class="p-3 font-semibold text-white">تليفون</th>
                                        <th class="p-3 font-semibold text-white">العمولة</th>
                                    </tr>
                                </thead>
                                <tbody id="sellers-table-body" class="divide-y divide-gray-100 dark:divide-gray-700 bg-white dark:bg-[#1A2E3B]">
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Products Page -->
            <div id="products-page" class="page-content hidden">
                <h1 class="text-3xl font-bold font-display text-[#172822] dark:text-white mb-6 pr-4 border-r-4 border-[#D7E875]">المنتجات</h1>
                <div class="mb-4 flex flex-col md:flex-row gap-3 items-center">
                    <div class="relative flex-1 w-full">
                        <input type="text" id="product-search" placeholder="ابحث عن منتج بالاسم, الكود, الوصف..."
                            class="w-full p-3 pr-10 border border-gray-200 dark:border-gray-600 rounded-xl bg-white dark:bg-[#1A2E3B] text-[#172822] dark:text-gray-200 focus:outline-none focus:border-[#174B3C] focus:ring-2 focus:ring-teal-100 dark:focus:ring-teal-900">
                        <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                            <i data-lucide="search" class="w-5 h-5 text-[#52635B]"></i>
                        </div>
                    </div>
                </div>
                <div class="bg-white dark:bg-[#1A2E3B] rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-right">
                            <thead class="bg-[#174B3C] text-white">
                                <tr>
                                    <th class="p-4 font-semibold text-white">صورة</th>
                                    <th class="p-4 font-semibold text-white">كود</th>
                                    <th class="p-4 font-semibold text-white">الاسم</th>
                                    <th class="p-4 font-semibold text-white">السعر</th>
                                    <th class="p-4 font-semibold text-white">المصنع</th>
                                    <th class="p-4 font-semibold text-white text-center">إجراءات</th>
                                </tr>
                            </thead>
                            <tbody id="product-table-body" class="divide-y divide-gray-100 dark:divide-gray-700 bg-white dark:bg-[#1A2E3B]">
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Categories Page -->
            <div id="categories-page" class="page-content hidden">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
                    <div>
                        <h1 class="text-3xl font-bold font-display text-[#172822] dark:text-white pr-4 border-r-4 border-[#D7E875]">الفئات</h1>
                        <p class="text-sm text-[#52635B] dark:text-gray-400 mt-1">إدارة فئات المنتجات ومراجعة المنتجات داخل كل فئة</p>
                    </div>
                    <button id="open-category-modal-btn"
                        class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-[#174B3C] hover:bg-[#36715D] text-white font-semibold transition-colors shadow-sm">
                        <i data-lucide="plus" class="w-5 h-5"></i>
                        إضافة فئة
                    </button>
                </div>

                <div class="grid grid-cols-1 xl:grid-cols-[0.95fr_1.05fr] gap-6">
                    <div class="bg-white dark:bg-[#1A2E3B] rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
                        <div class="p-4 border-b border-gray-100 dark:border-gray-700">
                            <div class="relative">
                                <input type="text" id="category-search" placeholder="ابحث باسم الفئة أو الرابط..."
                                    class="w-full p-3 pr-10 border border-gray-200 dark:border-gray-600 rounded-xl bg-white dark:bg-[#172822] text-[#172822] dark:text-gray-200 focus:outline-none focus:border-[#174B3C] focus:ring-2 focus:ring-teal-100 dark:focus:ring-teal-900">
                                <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                    <i data-lucide="search" class="w-5 h-5 text-[#52635B]"></i>
                                </div>
                            </div>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full text-right">
                                <thead class="bg-[#174B3C] text-white">
                                    <tr>
                                        <th class="p-4 font-semibold text-white">الفئة</th>
                                        <th class="p-4 font-semibold text-white">الأب</th>
                                        <th class="p-4 font-semibold text-white">المنتجات</th>
                                        <th class="p-4 font-semibold text-white">الحالة</th>
                                        <th class="p-4 font-semibold text-white text-center">إجراء</th>
                                    </tr>
                                </thead>
                                <tbody id="category-table-body" class="divide-y divide-gray-100 dark:divide-gray-700 bg-white dark:bg-[#1A2E3B]">
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="bg-white dark:bg-[#1A2E3B] rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
                        <div class="p-4 border-b border-gray-100 dark:border-gray-700 space-y-4">
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <p class="text-sm text-[#52635B] dark:text-gray-400">الفئة المحددة</p>
                                    <h2 id="selected-category-title" class="text-xl font-bold font-display text-[#172822] dark:text-white">اختر فئة</h2>
                                    <p id="selected-category-meta" class="text-sm text-[#52635B] dark:text-gray-400 mt-1"></p>
                                </div>
                                <span id="selected-category-count"
                                    class="px-3 py-1 rounded-full bg-teal-100 text-[#174B3C] dark:bg-teal-500/20 dark:text-teal-300 text-sm font-semibold">0</span>
                            </div>
                            <div class="relative">
                                <input type="text" id="category-product-search" placeholder="ابحث في منتجات هذه الفئة..."
                                    class="w-full p-3 pr-10 border border-gray-200 dark:border-gray-600 rounded-xl bg-white dark:bg-[#172822] text-[#172822] dark:text-gray-200 focus:outline-none focus:border-[#174B3C] focus:ring-2 focus:ring-teal-100 dark:focus:ring-teal-900">
                                <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                    <i data-lucide="search" class="w-5 h-5 text-[#52635B]"></i>
                                </div>
                            </div>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full text-right">
                                <thead class="bg-[#174B3C] text-white">
                                    <tr>
                                        <th class="p-4 font-semibold text-white">صورة</th>
                                        <th class="p-4 font-semibold text-white">المنتج</th>
                                        <th class="p-4 font-semibold text-white">المورد</th>
                                        <th class="p-4 font-semibold text-white">السعر</th>
                                        <th class="p-4 font-semibold text-white text-center">إجراء</th>
                                    </tr>
                                </thead>
                                <tbody id="category-products-table-body" class="divide-y divide-gray-100 dark:divide-gray-700 bg-white dark:bg-[#1A2E3B]">
                                    <tr><td colspan="5" class="p-6 text-center text-[#52635B]">اختر فئة لعرض المنتجات</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div id="category-modal" class="fixed inset-0 bg-black/60 backdrop-blur-sm z-50 hidden items-center justify-center p-4">
                    <div id="category-modal-content"
                        class="bg-white dark:bg-[#1A2E3B] rounded-2xl shadow-2xl border border-gray-100 dark:border-gray-700 w-full max-w-lg transform transition-all scale-95 opacity-0">
                        <div class="flex justify-between items-center p-5 border-b border-gray-100 dark:border-gray-700">
                            <h2 id="category-modal-title" class="text-xl font-bold font-display text-[#172822] dark:text-white">إضافة فئة جديدة</h2>
                            <button id="close-category-modal" type="button" class="p-2 rounded-xl hover:bg-teal-50 dark:hover:bg-gray-700 text-[#52635B] hover:text-[#174B3C] transition-colors">
                                <i data-lucide="x" class="w-5 h-5"></i>
                            </button>
                        </div>
                        <form id="category-form" class="p-5 space-y-4">
                            <label class="block text-sm font-medium text-[#52635B] dark:text-gray-300">اسم الفئة *
                                <input type="text" id="category-name" required
                                    class="mt-2 w-full p-3 border border-gray-200 dark:border-gray-600 rounded-xl bg-white dark:bg-[#172822] text-[#172822] dark:text-gray-200 focus:outline-none focus:border-[#174B3C] focus:ring-2 focus:ring-teal-100 dark:focus:ring-teal-900">
                            </label>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <label class="block text-sm font-medium text-[#52635B] dark:text-gray-300">صورة الفئة
                                    <input type="file" id="category-icon-image" accept="image/*"
                                        class="mt-2 w-full text-sm text-[#52635B] file:ml-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:bg-teal-50 file:text-[#174B3C] file:font-semibold hover:file:bg-teal-100">
                                    <div class="mt-3 w-16 h-16 rounded-xl bg-gray-100 dark:bg-gray-700 overflow-hidden flex items-center justify-center">
                                        <img id="category-icon-preview" alt="" class="hidden w-full h-full object-cover">
                                        <i data-lucide="image" class="w-6 h-6 text-gray-400"></i>
                                    </div>
                                </label>
                                <label class="block text-sm font-medium text-[#52635B] dark:text-gray-300">ترتيب العرض
                                    <input type="number" id="category-sort-order" value="0"
                                        class="mt-2 w-full p-3 border border-gray-200 dark:border-gray-600 rounded-xl bg-white dark:bg-[#172822] text-[#172822] dark:text-gray-200 focus:outline-none focus:border-[#174B3C] focus:ring-2 focus:ring-teal-100 dark:focus:ring-teal-900">
                                </label>
                            </div>
                            <label class="block text-sm font-medium text-[#52635B] dark:text-gray-300">فئة رئيسية
                                <select id="category-parent"
                                    class="mt-2 w-full p-3 border border-gray-200 dark:border-gray-600 rounded-xl bg-white dark:bg-[#172822] text-[#172822] dark:text-gray-200 focus:outline-none focus:border-[#174B3C] focus:ring-2 focus:ring-teal-100 dark:focus:ring-teal-900">
                                    <option value="">بدون فئة رئيسية</option>
                                </select>
                            </label>
                            <label class="block text-sm font-medium text-[#52635B] dark:text-gray-300">الوصف
                                <textarea id="category-description" rows="3"
                                    class="mt-2 w-full p-3 border border-gray-200 dark:border-gray-600 rounded-xl bg-white dark:bg-[#172822] text-[#172822] dark:text-gray-200 focus:outline-none focus:border-[#174B3C] focus:ring-2 focus:ring-teal-100 dark:focus:ring-teal-900"></textarea>
                            </label>
                            <label class="flex items-center gap-2 text-[#172822] dark:text-gray-200">
                                <input type="checkbox" id="category-active" checked class="text-[#174B3C] focus:ring-[#174B3C]">
                                <span>نشطة</span>
                            </label>
                            <div id="category-success" class="hidden p-3 rounded-xl bg-green-100 text-green-800 dark:bg-green-500/20 dark:text-green-300">تم حفظ الفئة</div>
                            <button id="category-submit-btn" type="submit"
                                class="w-full p-3 rounded-xl bg-[#174B3C] hover:bg-[#36715D] text-white font-semibold transition-colors shadow-sm">
                                حفظ الفئة
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Currencies Page -->
            <div id="currencies-page" class="page-content hidden">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
                    <div>
                        <h1 class="text-3xl font-bold font-display text-[#172822] dark:text-white pr-4 border-r-4 border-[#D7E875]">العملات</h1>
                        <p class="text-sm text-[#52635B] dark:text-gray-400 mt-1">إدارة الدول والعملات وأسعار التحويل من الدولار.</p>
                    </div>
                    <button id="open-currency-modal-btn"
                        class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-[#174B3C] hover:bg-[#36715D] text-white font-semibold transition-colors shadow-sm">
                        <i data-lucide="plus" class="w-5 h-5"></i>
                        إضافة عملة
                    </button>
                </div>

                <div class="bg-white dark:bg-[#1A2E3B] rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
                    <div class="p-4 border-b border-gray-100 dark:border-gray-700">
                        <div class="relative">
                            <input type="text" id="currency-search" placeholder="ابحث باسم الدولة أو كود العملة..."
                                class="w-full p-3 pr-10 border border-gray-200 dark:border-gray-600 rounded-xl bg-white dark:bg-[#172822] text-[#172822] dark:text-gray-200 focus:outline-none focus:border-[#174B3C] focus:ring-2 focus:ring-teal-100 dark:focus:ring-teal-900">
                            <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                <i data-lucide="search" class="w-5 h-5 text-[#52635B]"></i>
                            </div>
                        </div>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-right">
                            <thead class="bg-[#174B3C] text-white">
                                <tr>
                                    <th class="p-4 font-semibold text-white">الدولة</th>
                                    <th class="p-4 font-semibold text-white">العملة</th>
                                    <th class="p-4 font-semibold text-white">قيمة 1 USD</th>
                                    <th class="p-4 font-semibold text-white">الحالة</th>
                                    <th class="p-4 font-semibold text-white">الترتيب</th>
                                    <th class="p-4 font-semibold text-white text-center">إجراء</th>
                                </tr>
                            </thead>
                            <tbody id="currency-table-body" class="divide-y divide-gray-100 dark:divide-gray-700 bg-white dark:bg-[#1A2E3B]">
                            </tbody>
                        </table>
                    </div>
                </div>

                <div id="currency-modal" class="fixed inset-0 bg-black/60 backdrop-blur-sm z-50 hidden items-center justify-center p-4">
                    <div id="currency-modal-content"
                        class="bg-white dark:bg-[#1A2E3B] rounded-2xl shadow-2xl border border-gray-100 dark:border-gray-700 w-full max-w-3xl transform transition-all scale-95 opacity-0">
                        <div class="flex justify-between items-center p-5 border-b border-gray-100 dark:border-gray-700">
                            <h2 id="currency-modal-title" class="text-xl font-bold font-display text-[#172822] dark:text-white">إضافة عملة جديدة</h2>
                            <button id="close-currency-modal" type="button" class="p-2 rounded-xl hover:bg-teal-50 dark:hover:bg-gray-700 text-[#52635B] hover:text-[#174B3C] transition-colors">
                                <i data-lucide="x" class="w-5 h-5"></i>
                            </button>
                        </div>
                        <form id="currency-form" class="p-5 space-y-4 max-h-[78vh] overflow-y-auto">
                            <input type="hidden" id="currency-id">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <label class="block text-sm font-medium text-[#52635B] dark:text-gray-300">اسم الدولة *
                                    <input type="text" id="currency-country-name" required
                                        class="mt-2 w-full p-3 border border-gray-200 dark:border-gray-600 rounded-xl bg-white dark:bg-[#172822] text-[#172822] dark:text-gray-200 focus:outline-none focus:border-[#174B3C] focus:ring-2 focus:ring-teal-100 dark:focus:ring-teal-900">
                                </label>
                                <label class="block text-sm font-medium text-[#52635B] dark:text-gray-300">كود الدولة *
                                    <input type="text" id="currency-country-code" required maxlength="16" placeholder="eg"
                                        class="mt-2 w-full p-3 border border-gray-200 dark:border-gray-600 rounded-xl bg-white dark:bg-[#172822] text-[#172822] dark:text-gray-200 focus:outline-none focus:border-[#174B3C] focus:ring-2 focus:ring-teal-100 dark:focus:ring-teal-900">
                                </label>
                                <label class="block text-sm font-medium text-[#52635B] dark:text-gray-300">كود العملة *
                                    <input type="text" id="currency-code" required maxlength="16" placeholder="EGP"
                                        class="mt-2 w-full p-3 border border-gray-200 dark:border-gray-600 rounded-xl bg-white dark:bg-[#172822] text-[#172822] dark:text-gray-200 focus:outline-none focus:border-[#174B3C] focus:ring-2 focus:ring-teal-100 dark:focus:ring-teal-900">
                                </label>
                                <label class="block text-sm font-medium text-[#52635B] dark:text-gray-300">قيمة 1 USD *
                                    <input type="number" id="currency-usd-rate" required min="0" step="0.0001" placeholder="50"
                                        class="mt-2 w-full p-3 border border-gray-200 dark:border-gray-600 rounded-xl bg-white dark:bg-[#172822] text-[#172822] dark:text-gray-200 focus:outline-none focus:border-[#174B3C] focus:ring-2 focus:ring-teal-100 dark:focus:ring-teal-900">
                                </label>
                                <label class="block text-sm font-medium text-[#52635B] dark:text-gray-300">الأرقام بعد العلامة
                                    <input type="number" id="currency-decimal-places" min="0" max="4" value="2"
                                        class="mt-2 w-full p-3 border border-gray-200 dark:border-gray-600 rounded-xl bg-white dark:bg-[#172822] text-[#172822] dark:text-gray-200 focus:outline-none focus:border-[#174B3C] focus:ring-2 focus:ring-teal-100 dark:focus:ring-teal-900">
                                </label>
                                <label class="block text-sm font-medium text-[#52635B] dark:text-gray-300">ترتيب العرض
                                    <input type="number" id="currency-sort-order" value="0"
                                        class="mt-2 w-full p-3 border border-gray-200 dark:border-gray-600 rounded-xl bg-white dark:bg-[#172822] text-[#172822] dark:text-gray-200 focus:outline-none focus:border-[#174B3C] focus:ring-2 focus:ring-teal-100 dark:focus:ring-teal-900">
                                </label>
                            </div>
                            <label class="block text-sm font-medium text-[#52635B] dark:text-gray-300">علم الدولة
                                <input type="file" id="currency-flag-image" accept="image/*"
                                    class="mt-2 w-full text-sm text-[#52635B] file:ml-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:bg-teal-50 file:text-[#174B3C] file:font-semibold hover:file:bg-teal-100">
                                <div class="mt-3 w-16 h-16 rounded-xl bg-gray-100 dark:bg-gray-700 overflow-hidden flex items-center justify-center">
                                    <img id="currency-flag-preview" alt="" class="hidden w-full h-full object-cover">
                                    <i data-lucide="globe-2" class="w-6 h-6 text-gray-400"></i>
                                </div>
                            </label>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                                <label class="flex items-center gap-2 p-3 border border-gray-200 dark:border-gray-700 rounded-xl text-[#172822] dark:text-gray-200">
                                    <input type="checkbox" id="currency-usd-only" class="text-[#174B3C] focus:ring-[#174B3C]">
                                    <span>عرض بالدولار فقط</span>
                                </label>
                                <label class="flex items-center gap-2 p-3 border border-gray-200 dark:border-gray-700 rounded-xl text-[#172822] dark:text-gray-200">
                                    <input type="checkbox" id="currency-default" class="text-[#174B3C] focus:ring-[#174B3C]">
                                    <span>العملة الافتراضية</span>
                                </label>
                                <label class="flex items-center gap-2 p-3 border border-gray-200 dark:border-gray-700 rounded-xl text-[#172822] dark:text-gray-200">
                                    <input type="checkbox" id="currency-active" checked class="text-[#174B3C] focus:ring-[#174B3C]">
                                    <span>نشطة</span>
                                </label>
                            </div>
                            <div id="currency-success" class="hidden p-3 rounded-xl bg-green-100 text-green-800 dark:bg-green-500/20 dark:text-green-300">تم حفظ العملة</div>
                            <button id="currency-submit-btn" type="submit"
                                class="w-full p-3 rounded-xl bg-[#174B3C] hover:bg-[#36715D] text-white font-semibold transition-colors shadow-sm">
                                حفظ العملة
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Sales Page -->
            <div id="sales-page" class="page-content hidden">
                <h1 class="text-3xl font-bold font-display text-[#172822] dark:text-white mb-6 pr-4 border-r-4 border-[#D7E875]">المبيعات</h1>
                <div id="sales-stats-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <div class="bg-white dark:bg-[#1A2E3B] p-6 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 flex items-center">
                        <div class="bg-teal-50 dark:bg-teal-500/20 p-4 rounded-full">
                            <i data-lucide="wallet" class="w-8 h-8 text-[#174B3C] dark:text-teal-300"></i>
                        </div>
                        <div class="mr-4">
                            <p class="text-[#52635B] dark:text-gray-400 text-sm">إجمالي الدخل</p>
                            <p id="sales-total-income" class="text-2xl font-bold font-display text-[#172822] dark:text-white">$0.00</p>
                        </div>
                    </div>
                    <div class="bg-white dark:bg-[#1A2E3B] p-6 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 flex items-center">
                        <div class="bg-green-100 dark:bg-green-500/20 p-4 rounded-full">
                            <i data-lucide="shopping-cart" class="w-8 h-8 text-green-600 dark:text-green-300"></i>
                        </div>
                        <div class="mr-4">
                            <p class="text-[#52635B] dark:text-gray-400 text-sm">الاوردرات المكتملة</p>
                            <p id="sales-completed-orders" class="text-2xl font-bold font-display text-[#172822] dark:text-white">0</p>
                        </div>
                    </div>
                    <div class="bg-white dark:bg-[#1A2E3B] p-6 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 flex items-center">
                        <div class="bg-amber-50 dark:bg-amber-500/20 p-4 rounded-full">
                            <i data-lucide="star" class="w-8 h-8 text-[#66752A]"></i>
                        </div>
                        <div class="mr-4">
                            <p class="text-[#52635B] dark:text-gray-400 text-sm">عميل جديد</p>
                            <p id="sales-new-customers" class="text-2xl font-bold font-display text-[#172822] dark:text-white">0</p>
                        </div>
                    </div>
                </div>
                <div class="mt-8 bg-white dark:bg-[#1A2E3B] p-6 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700">
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="text-xl font-bold font-display text-[#172822] dark:text-white">آخر 30 يوم</h2>
                        <span id="sales-date-range" class="text-sm text-[#52635B] dark:text-gray-400"></span>
                    </div>
                    <div class="h-80 bg-[#F3F1E9] dark:bg-[#172822] rounded-xl p-4 border border-gray-100 dark:border-gray-700">
                        <canvas id="sales-chart" class="w-full h-full"></canvas>
                    </div>
                </div>
                <div class="mt-8 grid grid-cols-1 lg:grid-cols-2 gap-6">

                    <div class="bg-white dark:bg-[#1A2E3B] p-6 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700">
                        <h2 class="text-xl font-bold font-display text-[#172822] dark:text-white mb-4">أفضل 10 دول (المشترين)</h2>
                        <div id="top-countries-list" class="space-y-2 max-h-96 overflow-y-auto"></div>
                    </div>

                    <div class="bg-white dark:bg-[#1A2E3B] p-6 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700">
                        <h2 class="text-xl font-bold font-display text-[#172822] dark:text-white mb-4">أفضل 10 عملاء (المشترين)</h2>
                        <div id="top-customers-list" class="space-y-2 max-h-96 overflow-y-auto"></div>
                    </div>

                </div>
            </div>

            <!-- Commissions Page -->
            <div id="commissions-page" class="page-content hidden">
                <h1 class="text-3xl font-bold font-display text-[#172822] dark:text-white mb-6 pr-4 border-r-4 border-[#D7E875]">العمولات</h1>
                <div class="bg-white dark:bg-[#1A2E3B] rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-6 mb-6">
                    <div class="flex flex-col md:flex-row gap-4 items-center">
                        <div class="w-full">
                            <label for="from-date"
                                class="block text-sm font-medium text-[#52635B] dark:text-gray-300 mb-1">من تاريخ</label>
                            <input type="date" id="from-date"
                                class="w-full p-2.5 border border-gray-200 dark:border-gray-600 rounded-xl bg-white dark:bg-[#172822] text-[#172822] dark:text-gray-200 focus:outline-none focus:border-[#174B3C] focus:ring-2 focus:ring-teal-100 dark:focus:ring-teal-900">
                        </div>
                        <div class="w-full">
                            <label for="to-date"
                                class="block text-sm font-medium text-[#52635B] dark:text-gray-300 mb-1">إلى
                                تاريخ</label>
                            <input type="date" id="to-date"
                                class="w-full p-2.5 border border-gray-200 dark:border-gray-600 rounded-xl bg-white dark:bg-[#172822] text-[#172822] dark:text-gray-200 focus:outline-none focus:border-[#174B3C] focus:ring-2 focus:ring-teal-100 dark:focus:ring-teal-900">
                        </div>
                        <div class="w-full md:w-auto pt-5">
                            <button id="commission-filter-btn"
                                class="w-full px-6 py-2.5 bg-[#174B3C] hover:bg-[#36715D] text-white rounded-xl font-semibold transition-colors shadow-sm">بحث</button>
                        </div>
                    </div>
                </div>
                <div class="bg-white dark:bg-[#1A2E3B] rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-right">
                            <thead class="bg-[#174B3C] text-white">
                                <tr>
                                    <th class="p-4 font-semibold text-white">كود الاوردر</th>
                                    <th class="p-4 font-semibold text-white">التاريخ</th>
                                    <th class="p-4 font-semibold text-white">البائع</th>
                                    <th class="p-4 font-semibold text-white">قيمة الاوردر</th>
                                    <th class="p-4 font-semibold text-white">العمولة</th>
                                    <th class="p-4 font-semibold text-white">النسبة</th>
                                    <th class="p-4 font-semibold text-white">إجراء</th>
                                </tr>
                            </thead>
                            <tbody id="commissions-table-body" class="divide-y divide-gray-100 dark:divide-gray-700 bg-white dark:bg-[#1A2E3B]">
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Orders Page -->
            <div id="orders-page" class="page-content hidden">
                <h1 class="text-3xl font-bold font-display text-[#172822] dark:text-white mb-6 pr-4 border-r-4 border-[#D7E875]">الاوردرات</h1>
                <div class="mb-4 relative">
                    <input type="text" id="order-search" placeholder="ابحث بكود الاوردر, اسم العميل..."
                        class="w-full p-3 pr-10 border border-gray-200 dark:border-gray-600 rounded-xl bg-white dark:bg-[#1A2E3B] text-[#172822] dark:text-gray-200 focus:outline-none focus:border-[#174B3C] focus:ring-2 focus:ring-teal-100 dark:focus:ring-teal-900">
                    <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                        <i data-lucide="search" class="w-5 h-5 text-[#52635B]"></i>
                    </div>
                </div>
                <div class="bg-white dark:bg-[#1A2E3B] rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-right">
                            <thead class="bg-[#174B3C] text-white">
                                <tr>
                                    <th class="p-4 font-semibold text-white">كود الاوردر</th>
                                    <th class="p-4 font-semibold text-white">العميل</th>
                                    <th class="p-4 font-semibold text-white">التاريخ</th>
                                    <th class="p-4 font-semibold text-white">العناصر</th>
                                    <th class="p-4 font-semibold text-white">الحالة</th>
                                    <th class="p-4 font-semibold text-white">الإجمالي</th>
                                    <th class="p-4 font-semibold text-white">إجراء</th>
                                </tr>
                            </thead>
                            <tbody id="order-table-body" class="divide-y divide-gray-100 dark:divide-gray-700 bg-white dark:bg-[#1A2E3B]">
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Messages Page -->
            <div id="messages-page" class="page-content hidden">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
                    <div>
                        <h1 class="text-3xl font-bold font-display text-[#172822] dark:text-white pr-4 border-r-4 border-[#D7E875]">الرسائل</h1>
                        <p class="text-sm text-[#52635B] dark:text-gray-400 mt-1">طلبات الشراء الخاصة ومحادثات العملاء.</p>
                    </div>
                    <button id="refresh-admin-messages-btn"
                        class="inline-flex items-center justify-center gap-2 px-4 py-3 bg-white dark:bg-[#1A2E3B] border border-gray-200 dark:border-gray-700 text-[#174B3C] dark:text-teal-300 rounded-xl hover:bg-teal-50 dark:hover:bg-teal-900/30 font-semibold transition-colors">
                        <i data-lucide="refresh-cw" class="w-5 h-5"></i>
                        تحديث
                    </button>
                </div>

                <div class="grid grid-cols-1 xl:grid-cols-[360px_1fr] gap-6">
                    <section class="bg-white dark:bg-[#1A2E3B] rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
                        <div class="p-3 border-b border-gray-100 dark:border-gray-700 space-y-3">
                            <div class="relative">
                                <input type="text" id="admin-message-search" placeholder="ابحث بالعميل أو الرسالة..."
                                    class="w-full p-2.5 pr-9 border border-gray-200 dark:border-gray-600 rounded-xl bg-white dark:bg-[#172822] text-sm text-[#172822] dark:text-gray-200 focus:outline-none focus:border-[#174B3C] focus:ring-2 focus:ring-teal-100 dark:focus:ring-teal-900">
                                <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                    <i data-lucide="search" class="w-4 h-4 text-[#52635B]"></i>
                                </div>
                            </div>
                            <div class="space-y-1.5">
                                <p class="px-1 text-[11px] font-bold uppercase tracking-wide text-[#52635B] dark:text-gray-400">نوع المحادثة</p>
                                <div class="flex gap-2 overflow-x-auto pb-1 -mx-1 px-1">
                                    <button type="button" data-admin-message-type=""
                                        class="admin-message-type-btn flex-none inline-flex items-center gap-1.5 px-3 py-2 rounded-full text-xs font-semibold whitespace-nowrap bg-[#174B3C] text-white">
                                        <i data-lucide="inbox" class="w-3.5 h-3.5"></i>
                                        كل الرسائل
                                    </button>
                                    <button type="button" data-admin-message-type="technical_support"
                                        class="admin-message-type-btn flex-none inline-flex items-center gap-1.5 px-3 py-2 rounded-full text-xs font-semibold whitespace-nowrap bg-gray-100 text-gray-700 dark:bg-gray-700 dark:text-gray-200">
                                        <i data-lucide="wrench" class="w-3.5 h-3.5"></i>
                                        الدعم الفني
                                    </button>
                                    <button type="button" data-admin-message-type="special_order"
                                        class="admin-message-type-btn flex-none inline-flex items-center gap-1.5 px-3 py-2 rounded-full text-xs font-semibold whitespace-nowrap bg-gray-100 text-gray-700 dark:bg-gray-700 dark:text-gray-200">
                                        <i data-lucide="sparkles" class="w-3.5 h-3.5"></i>
                                        الطلبات الخاصة
                                    </button>
                                </div>
                            </div>
                            <div class="space-y-1.5">
                                <p class="px-1 text-[11px] font-bold uppercase tracking-wide text-[#52635B] dark:text-gray-400">الحالة</p>
                                <div class="flex gap-2 overflow-x-auto pb-1 -mx-1 px-1">
                                    <button type="button" data-admin-message-status="pending"
                                        class="admin-message-status-btn flex-none inline-flex items-center gap-1.5 px-3 py-2 rounded-full text-xs font-semibold whitespace-nowrap bg-[#174B3C] text-white">
                                        <i data-lucide="clock-3" class="w-3.5 h-3.5"></i>
                                        قيد المراجعة
                                    </button>
                                    <button type="button" data-admin-message-status="accepted"
                                        class="admin-message-status-btn flex-none inline-flex items-center gap-1.5 px-3 py-2 rounded-full text-xs font-semibold whitespace-nowrap bg-gray-100 text-gray-700 dark:bg-gray-700 dark:text-gray-200">
                                        <i data-lucide="check" class="w-3.5 h-3.5"></i>
                                        مقبولة
                                    </button>
                                    <button type="button" data-admin-message-status="declined"
                                        class="admin-message-status-btn flex-none inline-flex items-center gap-1.5 px-3 py-2 rounded-full text-xs font-semibold whitespace-nowrap bg-gray-100 text-gray-700 dark:bg-gray-700 dark:text-gray-200">
                                        <i data-lucide="x" class="w-3.5 h-3.5"></i>
                                        مرفوضة
                                    </button>
                                    <button type="button" data-admin-message-status="resolved"
                                        class="admin-message-status-btn flex-none inline-flex items-center gap-1.5 px-3 py-2 rounded-full text-xs font-semibold whitespace-nowrap bg-gray-100 text-gray-700 dark:bg-gray-700 dark:text-gray-200">
                                        <i data-lucide="check-check" class="w-3.5 h-3.5"></i>
                                        تم الحل
                                    </button>
                                    <button type="button" data-admin-message-status=""
                                        class="admin-message-status-btn flex-none inline-flex items-center gap-1.5 px-3 py-2 rounded-full text-xs font-semibold whitespace-nowrap bg-gray-100 text-gray-700 dark:bg-gray-700 dark:text-gray-200">
                                        <i data-lucide="list-filter" class="w-3.5 h-3.5"></i>
                                        الكل
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div id="admin-message-thread-list" class="divide-y divide-gray-100 dark:divide-gray-700 max-h-[65vh] overflow-y-auto">
                            <div class="p-6 text-center text-[#52635B] dark:text-gray-400">جاري تحميل الرسائل...</div>
                        </div>
                    </section>

                    <section class="bg-white dark:bg-[#1A2E3B] rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 min-h-[560px] flex flex-col overflow-hidden">
                        <div id="admin-message-detail-header" class="p-5 border-b border-gray-100 dark:border-gray-700">
                            <div class="flex items-center gap-3 text-[#52635B] dark:text-gray-400">
                                <i data-lucide="message-square" class="w-5 h-5"></i>
                                اختر محادثة لعرض التفاصيل
                            </div>
                        </div>

                        <div id="admin-message-detail-body" class="flex-1 p-5 overflow-y-auto">
                            <div class="h-full flex flex-col items-center justify-center text-center text-[#52635B] dark:text-gray-400">
                                <i data-lucide="inbox" class="w-12 h-12 mb-3"></i>
                                <p class="font-semibold">لا توجد محادثة محددة</p>
                            </div>
                        </div>

                        <div id="admin-message-actions" class="hidden p-4 border-t border-gray-100 dark:border-gray-700 bg-gray-50/80 dark:bg-[#172822]/40">
                            <div id="admin-message-pending-actions" class="hidden grid grid-cols-1 md:grid-cols-2 gap-3 mb-3">
                                <button id="admin-accept-message-btn"
                                    class="inline-flex items-center justify-center gap-2 p-3 bg-green-600 hover:bg-green-700 text-white rounded-xl font-semibold transition-colors">
                                    <i data-lucide="check" class="w-5 h-5"></i>
                                    <span id="admin-accept-message-label">قبول الطلب</span>
                                </button>
                                <button id="admin-decline-message-btn"
                                    class="inline-flex items-center justify-center gap-2 p-3 bg-red-600 hover:bg-red-700 text-white rounded-xl font-semibold transition-colors">
                                    <i data-lucide="x" class="w-5 h-5"></i>
                                    <span id="admin-decline-message-label">رفض الطلب</span>
                                </button>
                            </div>
                            <div id="admin-message-resolve-actions" class="hidden mb-3">
                                <button id="admin-resolve-message-btn"
                                    class="w-full inline-flex items-center justify-center gap-2 p-3 bg-[#174B3C] hover:bg-[#36715D] text-white rounded-xl font-semibold transition-colors">
                                    <i data-lucide="check-check" class="w-5 h-5"></i>
                                    تم حل المشكلة
                                </button>
                            </div>
                            <form id="admin-message-reply-form" class="hidden flex items-end gap-3">
                                <textarea id="admin-message-reply-input" rows="2" placeholder="اكتب ردك للعميل..."
                                    class="flex-1 p-3 border border-gray-200 dark:border-gray-600 rounded-xl bg-white dark:bg-[#172822] text-[#172822] dark:text-gray-200 focus:outline-none focus:border-[#174B3C] focus:ring-2 focus:ring-teal-100 dark:focus:ring-teal-900 resize-none"></textarea>
                                <button type="submit"
                                    class="p-3 bg-[#174B3C] hover:bg-[#36715D] text-white rounded-xl font-semibold transition-colors shadow-sm">
                                    <i data-lucide="send" class="w-5 h-5"></i>
                                </button>
                            </form>
                        </div>
                    </section>
                </div>
            </div>

            <!-- START: New Page (Card Generator) -->
            <div id="card-generator-page" class="page-content hidden">
                <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-3 mb-6">
                    <div>
                        <h1 class="text-3xl font-bold font-display text-[#172822] dark:text-white pr-4 border-r-4 border-[#D7E875]">مولد الكروت</h1>
                        <p class="mt-1 text-sm text-[#52635B] dark:text-gray-400">إدارة فئات الكروت، إنشاء أكواد شحن، ومتابعة استخدامها.</p>
                    </div>
                    <button id="refresh-card-generator" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-[#174B3C] hover:bg-[#36715D] text-white font-semibold transition-colors shadow-sm">
                        <i data-lucide="refresh-cw" class="w-4 h-4"></i>
                        تحديث
                    </button>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
                    <div class="bg-white dark:bg-[#1A2E3B] rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-5">
                        <p class="text-sm text-[#52635B] dark:text-gray-400">الفئات النشطة</p>
                        <p id="reward-stat-tiers" class="mt-2 text-2xl font-bold font-display text-[#172822] dark:text-white">0</p>
                    </div>
                    <div class="bg-white dark:bg-[#1A2E3B] rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-5">
                        <p class="text-sm text-[#52635B] dark:text-gray-400">كروت غير مستخدمة</p>
                        <p id="reward-stat-unused" class="mt-2 text-2xl font-bold font-display text-green-600 dark:text-green-300">0</p>
                    </div>
                    <div class="bg-white dark:bg-[#1A2E3B] rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-5">
                        <p class="text-sm text-[#52635B] dark:text-gray-400">كروت مشحونة</p>
                        <p id="reward-stat-redeemed" class="mt-2 text-2xl font-bold font-display text-[#174B3C] dark:text-teal-300">0</p>
                    </div>
                    <div class="bg-white dark:bg-[#1A2E3B] rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-5">
                        <p class="text-sm text-[#52635B] dark:text-gray-400">النقاط لكل 1 USD</p>
                        <p id="reward-stat-conversion" class="mt-2 text-2xl font-bold font-display text-[#66752A]">100</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 xl:grid-cols-[420px_minmax(0,1fr)] gap-6">
                    <section class="space-y-6">
                        <div class="bg-white dark:bg-[#1A2E3B] rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
                            <div class="flex items-center justify-between mb-5">
                                <h2 class="text-xl font-bold font-display text-[#172822] dark:text-white">فئة كارت</h2>
                                <button type="button" id="reset-card-tier-form" class="p-2 rounded-xl hover:bg-teal-50 dark:hover:bg-gray-700 text-[#174B3C] dark:text-teal-300 transition-colors" title="فئة جديدة">
                                    <i data-lucide="plus" class="w-5 h-5"></i>
                                </button>
                            </div>
                            <form id="card-tier-form" class="space-y-4">
                                <input type="hidden" id="card-tier-id">
                                <label class="block text-sm font-medium text-[#52635B] dark:text-gray-300">اسم الفئة
                                    <input id="tier-name" required placeholder="Gold"
                                        class="mt-2 w-full p-3 rounded-xl border border-gray-200 dark:border-gray-600 bg-white dark:bg-[#172822] text-[#172822] dark:text-gray-100 focus:outline-none focus:border-[#174B3C] focus:ring-2 focus:ring-teal-100 dark:focus:ring-teal-900">
                                </label>
                                <div class="grid grid-cols-2 gap-3">
                                    <label class="block text-sm font-medium text-[#52635B] dark:text-gray-300">نقاط الشحن
                                        <input id="tier-initial-points" type="number" min="0" value="100" required
                                            class="mt-2 w-full p-3 rounded-xl border border-gray-200 dark:border-gray-600 bg-white dark:bg-[#172822] text-[#172822] dark:text-gray-100 focus:outline-none focus:border-[#174B3C] focus:ring-2 focus:ring-teal-100 dark:focus:ring-teal-900">
                                    </label>
                                    <label class="block text-sm font-medium text-[#52635B] dark:text-gray-300">نقاط متكررة
                                        <input id="tier-recurring-points" type="number" min="0" value="0" required
                                            class="mt-2 w-full p-3 rounded-xl border border-gray-200 dark:border-gray-600 bg-white dark:bg-[#172822] text-[#172822] dark:text-gray-100 focus:outline-none focus:border-[#174B3C] focus:ring-2 focus:ring-teal-100 dark:focus:ring-teal-900">
                                    </label>
                                </div>
                                <div class="grid grid-cols-2 gap-3">
                                    <label class="block text-sm font-medium text-[#52635B] dark:text-gray-300">التكرار
                                        <select id="tier-recurring-interval"
                                            class="mt-2 w-full p-3 rounded-xl border border-gray-200 dark:border-gray-600 bg-white dark:bg-[#172822] text-[#172822] dark:text-gray-100 focus:outline-none focus:border-[#174B3C] focus:ring-2 focus:ring-teal-100 dark:focus:ring-teal-900">
                                            <option value="none">مرة واحدة</option>
                                            <option value="day">يومياً</option>
                                            <option value="every_other_day">يوم ويوم</option>
                                            <option value="week">أسبوعياً</option>
                                            <option value="custom">عدد أيام</option>
                                        </select>
                                    </label>
                                    <label class="block text-sm font-medium text-[#52635B] dark:text-gray-300">كل كام يوم
                                        <input id="tier-recurring-interval-days" type="number" min="1" value="1"
                                            class="mt-2 w-full p-3 rounded-xl border border-gray-200 dark:border-gray-600 bg-white dark:bg-[#172822] text-[#172822] dark:text-gray-100 focus:outline-none focus:border-[#174B3C] focus:ring-2 focus:ring-teal-100 dark:focus:ring-teal-900">
                                    </label>
                                </div>
                                <div class="grid grid-cols-2 gap-3">
                                    <label class="block text-sm font-medium text-[#52635B] dark:text-gray-300">صلاحية افتراضية
                                        <input id="tier-default-expires-days" type="number" min="1" placeholder="30"
                                            class="mt-2 w-full p-3 rounded-xl border border-gray-200 dark:border-gray-600 bg-white dark:bg-[#172822] text-[#172822] dark:text-gray-100 focus:outline-none focus:border-[#174B3C] focus:ring-2 focus:ring-teal-100 dark:focus:ring-teal-900">
                                    </label>
                                    <div class="space-y-3 pt-8">
                                        <label class="flex items-center gap-2 text-sm font-medium text-[#52635B] dark:text-gray-300">
                                            <input id="tier-is-nonstop" type="checkbox" class="w-4 h-4 text-[#174B3C] focus:ring-[#174B3C]"> بدون توقف
                                        </label>
                                        <label class="flex items-center gap-2 text-sm font-medium text-[#52635B] dark:text-gray-300">
                                            <input id="tier-is-active" type="checkbox" checked class="w-4 h-4 text-[#174B3C] focus:ring-[#174B3C]"> نشط
                                        </label>
                                    </div>
                                </div>
                                <div class="grid grid-cols-3 gap-3">
                                    <label class="block text-sm font-medium text-[#52635B] dark:text-gray-300">EGP
                                        <input id="tier-price-egp" type="number" step="0.01" min="0" value="0"
                                            class="mt-2 w-full p-3 rounded-xl border border-gray-200 dark:border-gray-600 bg-white dark:bg-[#172822] text-[#172822] dark:text-gray-100 focus:outline-none focus:border-[#174B3C] focus:ring-2 focus:ring-teal-100 dark:focus:ring-teal-900">
                                    </label>
                                    <label class="block text-sm font-medium text-[#52635B] dark:text-gray-300">USD
                                        <input id="tier-price-usd" type="number" step="0.01" min="0" value="0"
                                            class="mt-2 w-full p-3 rounded-xl border border-gray-200 dark:border-gray-600 bg-white dark:bg-[#172822] text-[#172822] dark:text-gray-100 focus:outline-none focus:border-[#174B3C] focus:ring-2 focus:ring-teal-100 dark:focus:ring-teal-900">
                                    </label>
                                    <label class="block text-sm font-medium text-[#52635B] dark:text-gray-300">GBP
                                        <input id="tier-price-gbp" type="number" step="0.01" min="0" value="0"
                                            class="mt-2 w-full p-3 rounded-xl border border-gray-200 dark:border-gray-600 bg-white dark:bg-[#172822] text-[#172822] dark:text-gray-100 focus:outline-none focus:border-[#174B3C] focus:ring-2 focus:ring-teal-100 dark:focus:ring-teal-900">
                                    </label>
                                </div>
                                <label class="block text-sm font-medium text-[#52635B] dark:text-gray-300">ملاحظات
                                    <textarea id="tier-description" rows="3"
                                        class="mt-2 w-full p-3 rounded-xl border border-gray-200 dark:border-gray-600 bg-white dark:bg-[#172822] text-[#172822] dark:text-gray-100 focus:outline-none focus:border-[#174B3C] focus:ring-2 focus:ring-teal-100 dark:focus:ring-teal-900"></textarea>
                                </label>
                                <button type="submit" class="w-full p-3 rounded-xl bg-[#174B3C] hover:bg-[#36715D] text-white font-bold transition-colors shadow-sm">
                                    <span id="card-tier-submit-label">حفظ الفئة</span>
                                </button>
                            </form>
                        </div>

                        <div class="bg-white dark:bg-[#1A2E3B] rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
                            <h2 class="text-xl font-bold font-display text-[#172822] dark:text-white mb-4">تحويل النقاط</h2>
                            <form id="reward-settings-form" class="flex gap-3">
                                <label class="flex-1 block text-sm font-medium text-[#52635B] dark:text-gray-300">نقاط = 1 USD
                                    <input id="points-per-usd" type="number" min="0.01" step="0.01" value="100" required
                                        class="mt-2 w-full p-3 rounded-xl border border-gray-200 dark:border-gray-600 bg-white dark:bg-[#172822] text-[#172822] dark:text-gray-100 focus:outline-none focus:border-[#174B3C] focus:ring-2 focus:ring-teal-100 dark:focus:ring-teal-900">
                                </label>
                                <button class="self-end px-5 py-3 rounded-xl bg-[#174B3C] hover:bg-[#36715D] text-white font-bold transition-colors">حفظ</button>
                            </form>
                        </div>
                    </section>

                    <section class="space-y-6">
                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                            <div class="bg-white dark:bg-[#1A2E3B] rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
                                <h2 class="text-xl font-bold font-display text-[#172822] dark:text-white mb-4">الفئات</h2>
                                <div id="card-tiers-list" class="space-y-3"></div>
                            </div>

                            <div class="bg-white dark:bg-[#1A2E3B] rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
                                <h2 class="text-xl font-bold font-display text-[#172822] dark:text-white mb-4">إنشاء دفعة</h2>
                                <form id="card-batch-form" class="space-y-4">
                                    <label class="block text-sm font-medium text-[#52635B] dark:text-gray-300">الفئة
                                        <select id="batch-tier-id" required
                                            class="mt-2 w-full p-3 rounded-xl border border-gray-200 dark:border-gray-600 bg-white dark:bg-[#172822] text-[#172822] dark:text-gray-100 focus:outline-none focus:border-[#174B3C] focus:ring-2 focus:ring-teal-100 dark:focus:ring-teal-900"></select>
                                    </label>
                                    <label class="block text-sm font-medium text-[#52635B] dark:text-gray-300">اسم الدفعة
                                        <input id="batch-name" placeholder="Gold June campaign"
                                            class="mt-2 w-full p-3 rounded-xl border border-gray-200 dark:border-gray-600 bg-white dark:bg-[#172822] text-[#172822] dark:text-gray-100 focus:outline-none focus:border-[#174B3C] focus:ring-2 focus:ring-teal-100 dark:focus:ring-teal-900">
                                    </label>
                                    <div class="grid grid-cols-2 gap-3">
                                        <label class="block text-sm font-medium text-[#52635B] dark:text-gray-300">الكمية
                                            <input id="batch-quantity" type="number" min="1" max="1000" value="10" required
                                                class="mt-2 w-full p-3 rounded-xl border border-gray-200 dark:border-gray-600 bg-white dark:bg-[#172822] text-[#172822] dark:text-gray-100 focus:outline-none focus:border-[#174B3C] focus:ring-2 focus:ring-teal-100 dark:focus:ring-teal-900">
                                        </label>
                                        <label class="block text-sm font-medium text-[#52635B] dark:text-gray-300">تاريخ الانتهاء
                                            <input id="batch-expires-at" type="date"
                                                class="mt-2 w-full p-3 rounded-xl border border-gray-200 dark:border-gray-600 bg-white dark:bg-[#172822] text-[#172822] dark:text-gray-100 focus:outline-none focus:border-[#174B3C] focus:ring-2 focus:ring-teal-100 dark:focus:ring-teal-900">
                                        </label>
                                    </div>
                                    <label class="flex items-center gap-2 text-sm font-medium text-[#52635B] dark:text-gray-300">
                                        <input id="batch-is-nonstop" type="checkbox" class="w-4 h-4 text-[#174B3C] focus:ring-[#174B3C]"> مكافآت بدون توقف
                                    </label>
                                    <button class="w-full p-3 rounded-xl bg-[#174B3C] hover:bg-[#36715D] text-white font-bold transition-colors shadow-sm">إنشاء الأكواد</button>
                                </form>
                            </div>
                        </div>

                        <div class="bg-white dark:bg-[#1A2E3B] rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
                            <div class="flex items-center justify-between mb-4">
                                <h2 class="text-xl font-bold font-display text-[#172822] dark:text-white">آخر الدفعات</h2>
                            </div>
                            <div id="card-batches-list" class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-3"></div>
                        </div>
                    </section>
                </div>

                <div class="mt-6 bg-white dark:bg-[#1A2E3B] rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
                    <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-3 mb-4">
                        <div>
                            <h2 class="text-xl font-bold font-display text-[#172822] dark:text-white">الكروت</h2>
                            <p class="text-sm text-[#52635B] dark:text-gray-400">ابحث بالكود أو اسم الفئة أو بيانات المستخدم.</p>
                        </div>
                        <div class="flex flex-col sm:flex-row gap-2">
                            <select id="card-status-filter" class="p-3 rounded-xl border border-gray-200 dark:border-gray-600 bg-white dark:bg-[#172822] text-[#172822] dark:text-gray-100 focus:outline-none focus:border-[#174B3C] focus:ring-2 focus:ring-teal-100 dark:focus:ring-teal-900">
                                <option value="all">كل الحالات</option>
                                <option value="unused">غير مستخدم</option>
                                <option value="redeemed">مشحون</option>
                                <option value="revoked">ملغي</option>
                                <option value="expired">منتهي</option>
                            </select>
                            <input id="card-search-input" placeholder="بحث..."
                                class="p-3 rounded-xl border border-gray-200 dark:border-gray-600 bg-white dark:bg-[#172822] text-[#172822] dark:text-gray-100 focus:outline-none focus:border-[#174B3C] focus:ring-2 focus:ring-teal-100 dark:focus:ring-teal-900">
                            <button id="refresh-recharge-cards" class="px-4 py-3 rounded-xl bg-[#174B3C] hover:bg-[#36715D] text-white font-bold transition-colors">
                                <i data-lucide="search" class="w-5 h-5"></i>
                            </button>
                        </div>
                    </div>
                    <div class="overflow-x-auto rounded-2xl border border-gray-100 dark:border-gray-700 overflow-hidden">
                        <table class="w-full text-right">
                            <thead class="bg-[#174B3C] text-white">
                                <tr>
                                    <th class="p-4 font-semibold text-white">الكود</th>
                                    <th class="p-4 font-semibold text-white">الفئة</th>
                                    <th class="p-4 font-semibold text-white">النقاط</th>
                                    <th class="p-4 font-semibold text-white">التكرار</th>
                                    <th class="p-4 font-semibold text-white">الصلاحية</th>
                                    <th class="p-4 font-semibold text-white">المستخدم</th>
                                    <th class="p-4 font-semibold text-white">الحالة</th>
                                    <th class="p-4 font-semibold text-white">إجراء</th>
                                </tr>
                            </thead>
                            <tbody id="recharge-cards-table-body" class="divide-y divide-gray-100 dark:divide-gray-700 bg-white dark:bg-[#1A2E3B]">
                                <tr>
                                    <td colspan="8" class="p-6 text-center text-[#52635B] dark:text-gray-400">جاري تحميل الكروت...</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <!-- END: New Page (Card Generator) -->

            <!-- START: New Page (Withdrawal Requests) -->
            <div id="withdrawal-requests-page" class="page-content hidden">
                <h1 class="text-3xl font-bold font-display text-[#172822] dark:text-white mb-6 pr-4 border-r-4 border-[#D7E875]">طلبات السحب</h1>
                <div class="mb-4 relative">
                    <input type="text" id="withdrawal-search" placeholder="ابحث باسم العميل, رقم التليفون..."
                        class="w-full p-3 pr-10 border border-gray-200 dark:border-gray-600 rounded-xl bg-white dark:bg-[#1A2E3B] text-[#172822] dark:text-gray-200 focus:outline-none focus:border-[#174B3C] focus:ring-2 focus:ring-teal-100 dark:focus:ring-teal-900">
                    <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                        <i data-lucide="search" class="w-5 h-5 text-[#52635B]"></i>
                    </div>
                </div>
                <div class="bg-white dark:bg-[#1A2E3B] rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-right">
                            <thead class="bg-[#174B3C] text-white">
                                <tr>
                                    <th class="p-4 font-semibold text-white">العميل</th>
                                    <th class="p-4 font-semibold text-white">المبلغ</th>
                                    <th class="p-4 font-semibold text-white">نوع الطلب</th>
                                    <th class="p-4 font-semibold text-white">بيانات التحويل</th>
                                    <th class="p-4 font-semibold text-white">الحالة</th>
                                    <th class="p-4 font-semibold text-white">إثبات التحويل</th>
                                    <th class="p-4 font-semibold text-white">إجراء</th>
                                </tr>
                            </thead>
                            <tbody id="withdrawal-table-body" class="divide-y divide-gray-100 dark:divide-gray-700 bg-white dark:bg-[#1A2E3B]">
                                <tr>
                                    <td colspan="7" class="p-4 text-center text-[#52635B]">جاري تحميل طلبات السحب...</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <!-- END: New Page (Withdrawal Requests) -->


            <!-- Ads Page -->
            <div id="ads-page" class="page-content hidden">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
                    <h1 class="text-3xl font-bold font-display text-[#172822] dark:text-white pr-4 border-r-4 border-[#D7E875]">الاعلانات</h1>
                    <button id="save-home-content-btn"
                        class="inline-flex items-center justify-center gap-2 px-5 py-3 bg-[#174B3C] hover:bg-[#36715D] text-white rounded-xl font-semibold shadow-sm transition-colors">
                        <i data-lucide="save" class="w-5 h-5"></i>
                        حفظ التغييرات
                    </button>
                </div>

                <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">
                    <div class="bg-white dark:bg-[#1A2E3B] rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-5">
                        <div class="flex items-center justify-between gap-3 mb-4">
                            <div>
                                <h2 class="text-xl font-bold font-display text-[#172822] dark:text-white">شريط النصوص المتحرك</h2>
                                <p class="text-sm text-[#52635B] dark:text-gray-400 mt-1">النصوص التي تظهر في الشريط أعلى الصفحة الرئيسية.</p>
                            </div>
                            <button id="add-offer-message-btn"
                                class="inline-flex items-center gap-2 px-3 py-2 bg-[#174B3C] hover:bg-[#36715D] text-white rounded-xl text-sm font-semibold transition-colors">
                                <i data-lucide="plus" class="w-4 h-4"></i>
                                إضافة نص
                            </button>
                        </div>
                        <div id="offer-messages-editor" class="space-y-3">
                            <p class="text-[#52635B] dark:text-gray-400">جاري تحميل النصوص...</p>
                        </div>
                    </div>

                    <div class="bg-white dark:bg-[#1A2E3B] rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-5">
                        <div class="flex items-center justify-between gap-3 mb-4">
                            <div>
                                <h2 class="text-xl font-bold font-display text-[#172822] dark:text-white">سلايدر المنتجات الرئيسي</h2>
                                <p class="text-sm text-[#52635B] dark:text-gray-400 mt-1">اختر أي عدد من المنتجات، وعدل عنوان ووصف كل شريحة.</p>
                            </div>
                            <button id="add-hero-slide-btn"
                                class="inline-flex items-center gap-2 px-3 py-2 bg-[#174B3C] hover:bg-[#36715D] text-white rounded-xl text-sm font-semibold transition-colors">
                                <i data-lucide="plus" class="w-4 h-4"></i>
                                إضافة منتج
                            </button>
                        </div>
                        <div id="hero-slides-editor" class="space-y-4">
                            <p class="text-[#52635B] dark:text-gray-400">جاري تحميل السلايدر...</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Shipping Page -->
            <div id="shipping-page" class="page-content hidden">
                <h1 class="text-3xl font-bold font-display text-[#172822] dark:text-white mb-6 pr-4 border-r-4 border-[#D7E875]">شركات الشحن</h1>
                <div class="mb-4 relative">
                    <input type="text" id="shipping-search" placeholder="ابحث عن شركة شحن..."
                        class="w-full p-3 pr-10 border border-gray-200 dark:border-gray-600 rounded-xl bg-white dark:bg-[#1A2E3B] text-[#172822] dark:text-gray-200 focus:outline-none focus:border-[#174B3C] focus:ring-2 focus:ring-teal-100 dark:focus:ring-teal-900">
                    <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                        <i data-lucide="search" class="w-5 h-5 text-[#52635B]"></i>
                    </div>
                </div>
                <div class="bg-white dark:bg-[#1A2E3B] rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-right">
                            <thead class="bg-[#174B3C] text-white">
                                <tr>
                                    <th class="p-4 font-semibold text-white">كود</th>
                                    <th class="p-4 font-semibold text-white">الاسم</th>
                                    <th class="p-4 font-semibold text-white">تليفون</th>
                                </tr>
                            </thead>
                            <tbody id="shipping-table-body" class="divide-y divide-gray-100 dark:divide-gray-700 bg-white dark:bg-[#1A2E3B]">
                                <tr class="hover:bg-teal-50/70 dark:hover:bg-teal-900/20 transition">
                                    <td class="p-4 text-[#172822] dark:text-gray-200">SH#01</td>
                                    <td class="p-4 text-[#172822] dark:text-gray-200 font-medium">Aramex</td>
                                    <td class="p-4 text-[#172822] dark:text-gray-200">16996</td>
                                </tr>
                                <tr class="hover:bg-teal-50/70 dark:hover:bg-teal-900/20 transition">
                                    <td class="p-4 text-[#172822] dark:text-gray-200">SH#02</td>
                                    <td class="p-4 text-[#172822] dark:text-gray-200 font-medium">Bosta</td>
                                    <td class="p-4 text-[#172822] dark:text-gray-200">19428</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Expenses Page -->
            <div id="expenses-page" class="page-content hidden">
                <h1 class="text-3xl font-bold font-display text-[#172822] dark:text-white mb-6 pr-4 border-r-4 border-[#D7E875]">المصروفات</h1>
                <div id="expenses-list" class="space-y-4">
                    <div class="bg-white dark:bg-[#1A2E3B] p-4 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 text-center text-[#52635B] dark:text-gray-400">
                        جاري تحميل المصروفات...
                    </div>
                </div>
            </div>
            <!-- Debts Page -->
            <div id="debts-page" class="page-content hidden">
                <h1 class="text-3xl font-bold font-display text-[#172822] dark:text-white mb-6 pr-4 border-r-4 border-[#D7E875]">المديونيات</h1>

                <!-- Stats Cards -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-6">
                    <!-- Total Debts -->
                    <div class="bg-white dark:bg-[#1A2E3B] p-6 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 flex items-center">
                        <div class="bg-red-100 dark:bg-red-500/20 p-4 rounded-full">
                            <i data-lucide="trending-down" class="w-8 h-8 text-red-500"></i>
                        </div>
                        <div class="mr-4">
                            <p class="text-[#52635B] dark:text-gray-400 text-sm">إجمالي المديونيات</p>
                            <p id="total-debts-amount" class="text-2xl font-bold font-display text-red-600 dark:text-red-400">$0.00</p>
                        </div>
                    </div>
                    <!-- Factory Debts -->
                    <div class="bg-white dark:bg-[#1A2E3B] p-6 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 flex items-center">
                        <div class="bg-teal-50 dark:bg-teal-500/20 p-4 rounded-full">
                            <i data-lucide="building-2" class="w-8 h-8 text-[#174B3C] dark:text-teal-300"></i>
                        </div>
                        <div class="mr-4">
                            <p class="text-[#52635B] dark:text-gray-400 text-sm">مديونيات المصانع</p>
                            <p id="factory-debts-amount" class="text-2xl font-bold font-display text-[#172822] dark:text-white">$0.00</p>
                        </div>
                    </div>
                    <!-- Seller Debts -->
                    <div class="bg-white dark:bg-[#1A2E3B] p-6 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 flex items-center">
                        <div class="bg-amber-50 dark:bg-amber-500/20 p-4 rounded-full">
                            <i data-lucide="store" class="w-8 h-8 text-[#66752A]"></i>
                        </div>
                        <div class="mr-4">
                            <p class="text-[#52635B] dark:text-gray-400 text-sm">مديونيات البائعين</p>
                            <p id="seller-debts-amount" class="text-2xl font-bold font-display text-[#172822] dark:text-white">$0.00</p>
                        </div>
                    </div>
                </div>

                <!-- Search Bar -->
                <div class="mb-4 relative">
                    <input type="text" id="debt-search" placeholder="ابحث عن مورد..."
                        class="w-full p-3 pr-10 border border-gray-200 dark:border-gray-600 rounded-xl bg-white dark:bg-[#1A2E3B] text-[#172822] dark:text-gray-200 focus:outline-none focus:border-[#174B3C] focus:ring-2 focus:ring-teal-100 dark:focus:ring-teal-900">
                    <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                        <i data-lucide="search" class="w-5 h-5 text-[#52635B]"></i>
                    </div>
                </div>

                <!-- Debts Table -->
                <div class="bg-white dark:bg-[#1A2E3B] rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-right">
                            <thead class="bg-[#174B3C] text-white">
                                <tr>
                                    <th class="p-4 font-semibold text-white">المورد</th>
                                    <th class="p-4 font-semibold text-white">النوع</th>
                                    <th class="p-4 font-semibold text-white">المبلغ المستحق</th>
                                </tr>
                            </thead>
                            <tbody id="debt-table-body" class="divide-y divide-gray-100 dark:divide-gray-700 bg-white dark:bg-[#1A2E3B]">
                                <tr>
                                    <td colspan="3" class="p-4 text-center text-[#52635B]">جاري تحميل المديونيات...</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div id="debt-payout-modal"
                class="fixed inset-0 bg-black/60 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
                <div id="debt-payout-modal-content"
                    class="bg-white dark:bg-[#1A2E3B] rounded-2xl shadow-2xl border border-gray-100 dark:border-gray-700 w-full max-w-2xl relative transform transition-all scale-95 opacity-0 overflow-hidden">
                    <div
                        class="p-6 bg-gray-50/80 dark:bg-[#172822]/60 border-b border-gray-100 dark:border-gray-700 flex items-center justify-between">
                        <div>
                            <h2 class="text-xl font-bold font-display text-[#172822] dark:text-white">دفع مديونية</h2>
                            <p id="debt-payout-vendor" class="text-sm text-[#52635B] dark:text-gray-400 mt-1"></p>
                        </div>
                        <button id="close-debt-payout-modal"
                            class="text-gray-400 hover:text-[#174B3C] dark:hover:text-white transition-colors">
                            <i data-lucide="x" class="w-7 h-7"></i>
                        </button>
                    </div>
                    <form id="debt-payout-form" class="p-6 space-y-5">
                        <input type="hidden" id="debt-payout-vendor-type">
                        <input type="hidden" id="debt-payout-vendor-id">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div class="bg-[#F3F1E9] dark:bg-[#172822] p-4 rounded-xl border border-gray-100 dark:border-gray-700">
                                <p class="text-sm text-[#52635B] dark:text-gray-400">المتاح للدفع</p>
                                <p id="debt-payout-due" class="text-xl font-bold font-display text-red-600 dark:text-red-400">$0.00</p>
                            </div>
                            <div class="bg-[#F3F1E9] dark:bg-[#172822] p-4 rounded-xl border border-gray-100 dark:border-gray-700">
                                <p class="text-sm text-[#52635B] dark:text-gray-400">محجوز لطلبات سحب</p>
                                <p id="debt-payout-reserved" class="text-xl font-bold font-display text-[#66752A]">$0.00</p>
                            </div>
                            <div class="bg-[#F3F1E9] dark:bg-[#172822] p-4 rounded-xl border border-gray-100 dark:border-gray-700">
                                <p class="text-sm text-[#52635B] dark:text-gray-400">تم دفعه سابقا</p>
                                <p id="debt-payout-withdrawn" class="text-xl font-bold font-display text-[#174B3C] dark:text-teal-300">$0.00</p>
                            </div>
                        </div>
                        <label class="block text-sm font-medium text-[#52635B] dark:text-gray-300">المبلغ
                            <input type="number" step="0.01" min="0.01" id="debt-payout-amount" required
                                class="mt-2 w-full p-3 border border-gray-200 dark:border-gray-600 rounded-xl bg-white dark:bg-[#172822] text-[#172822] dark:text-gray-200 focus:outline-none focus:border-[#174B3C] focus:ring-2 focus:ring-teal-100 dark:focus:ring-teal-900">
                        </label>
                        <label class="block text-sm font-medium text-[#52635B] dark:text-gray-300">طريقة التحويل
                            <select id="debt-payout-method" required
                                class="mt-2 w-full p-3 border border-gray-200 dark:border-gray-600 rounded-xl bg-white dark:bg-[#172822] text-[#172822] dark:text-gray-200 focus:outline-none focus:border-[#174B3C] focus:ring-2 focus:ring-teal-100 dark:focus:ring-teal-900">
                                <option value="saved_bank">بيانات البنك المحفوظة</option>
                                <option value="custom_bank">بيانات بنك أخرى</option>
                                <option value="saved_online_payment">رقم الدفع الإلكتروني المحفوظ</option>
                                <option value="custom_online_payment">رقم دفع إلكتروني آخر</option>
                            </select>
                        </label>
                        <div id="debt-payout-saved-details"
                            class="text-sm text-[#52635B] dark:text-gray-300 bg-[#F3F1E9] dark:bg-[#172822] p-3 rounded-xl border border-gray-100 dark:border-gray-700"></div>
                        <div id="debt-payout-bank-fields" class="hidden grid grid-cols-1 md:grid-cols-3 gap-4">
                            <label class="block text-sm font-medium text-[#52635B] dark:text-gray-300">اسم البنك<input type="text" id="debt-payout-bank-name" class="mt-2 w-full p-3 border border-gray-200 dark:border-gray-600 rounded-xl bg-white dark:bg-[#172822] text-[#172822] dark:text-gray-200 focus:outline-none focus:border-[#174B3C] focus:ring-2 focus:ring-teal-100 dark:focus:ring-teal-900"></label>
                            <label class="block text-sm font-medium text-[#52635B] dark:text-gray-300">رقم الحساب<input type="text" id="debt-payout-bank-account" class="mt-2 w-full p-3 border border-gray-200 dark:border-gray-600 rounded-xl bg-white dark:bg-[#172822] text-[#172822] dark:text-gray-200 focus:outline-none focus:border-[#174B3C] focus:ring-2 focus:ring-teal-100 dark:focus:ring-teal-900"></label>
                            <label class="block text-sm font-medium text-[#52635B] dark:text-gray-300">IBAN<input type="text" id="debt-payout-bank-iban" class="mt-2 w-full p-3 border border-gray-200 dark:border-gray-600 rounded-xl bg-white dark:bg-[#172822] text-[#172822] dark:text-gray-200 focus:outline-none focus:border-[#174B3C] focus:ring-2 focus:ring-teal-100 dark:focus:ring-teal-900"></label>
                        </div>
                        <label id="debt-payout-online-field" class="hidden block text-sm font-medium text-[#52635B] dark:text-gray-300">رقم الدفع الإلكتروني
                            <input type="text" id="debt-payout-online-payment" class="mt-2 w-full p-3 border border-gray-200 dark:border-gray-600 rounded-xl bg-white dark:bg-[#172822] text-[#172822] dark:text-gray-200 focus:outline-none focus:border-[#174B3C] focus:ring-2 focus:ring-teal-100 dark:focus:ring-teal-900">
                        </label>
                        <label class="block text-sm font-medium text-[#52635B] dark:text-gray-300">إثبات التحويل
                            <input type="file" id="debt-payout-proof" accept="image/*" required
                                class="mt-2 w-full text-sm text-[#52635B] file:ml-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-teal-50 file:text-[#174B3C] hover:file:bg-teal-100">
                        </label>
                        <label class="block text-sm font-medium text-[#52635B] dark:text-gray-300">ملاحظة
                            <textarea id="debt-payout-note" rows="2" class="mt-2 w-full p-3 border border-gray-200 dark:border-gray-600 rounded-xl bg-white dark:bg-[#172822] text-[#172822] dark:text-gray-200 focus:outline-none focus:border-[#174B3C] focus:ring-2 focus:ring-teal-100 dark:focus:ring-teal-900"></textarea>
                        </label>
                        <div class="flex justify-end gap-3 pt-4 border-t border-gray-100 dark:border-gray-700">
                            <button type="button" id="cancel-debt-payout"
                                class="px-6 py-3 bg-gray-100 dark:bg-gray-700 text-[#172822] dark:text-gray-200 rounded-xl hover:bg-gray-200 dark:hover:bg-gray-600 font-semibold transition-colors">إلغاء</button>
                            <button type="submit"
                                class="px-6 py-3 bg-[#174B3C] hover:bg-[#36715D] text-white rounded-xl font-semibold transition-colors shadow-sm">تسجيل الدفع</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Employees -->
            <div id="users-page" class="page-content hidden">
                <h1 class="text-3xl font-bold font-display text-[#172822] dark:text-white mb-6 pr-4 border-r-4 border-[#D7E875]">الموظفين</h1>
                <div class="mb-4 flex flex-col md:flex-row gap-3 items-center">
                    <div class="relative flex-1 w-full">
                        <input type="text" id="user-search" placeholder="ابحث عن موظف بالاسم أو البريد..."
                            class="w-full p-3 pr-10 border border-gray-200 dark:border-gray-600 rounded-xl bg-white dark:bg-[#1A2E3B] text-[#172822] dark:text-gray-200 focus:outline-none focus:border-[#174B3C] focus:ring-2 focus:ring-teal-100 dark:focus:ring-teal-900">
                        <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                            <i data-lucide="search" class="w-5 h-5 text-[#52635B]"></i>
                        </div>
                    </div>
                    <button id="open-add-user-modal-btn"
                        class="w-full md:w-auto px-5 py-3 bg-[#174B3C] hover:bg-[#36715D] text-white rounded-xl font-semibold transition-colors shadow-sm flex items-center justify-center">
                        <i data-lucide="user-plus" class="w-5 h-5 ml-2"></i>
                        <span>إضافة موظف جديد</span>
                    </button>
                </div>
                <div class="bg-white dark:bg-[#1A2E3B] rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-right">
                            <thead class="bg-[#174B3C] text-white">
                                <tr>
                                    <th class="p-4 font-semibold text-white">الموظف</th>
                                    <th class="p-4 font-semibold text-white">الصلاحيات</th>
                                    <th class="p-4 font-semibold text-white text-center">إجراء</th>
                                </tr>
                            </thead>
                            <tbody id="user-table-body" class="divide-y divide-gray-100 dark:divide-gray-700 bg-white dark:bg-[#1A2E3B]">
                                <tr><td colspan="3" class="p-4 text-center text-[#52635B]">جاري تحميل الموظفين...</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>

        <!-- Expense Details Modal -->
        <div id="expense-modal"
            class="fixed inset-0 bg-black bg-opacity-60 z-50 hidden flex items-center justify-center p-4">
            <div id="expense-modal-content"
                class="bg-white dark:bg-gray-800 rounded-2xl shadow-2xl w-full max-w-md relative transform transition-all scale-95 opacity-0 overflow-hidden">
                <!-- Header with Gradient and Icon -->
                <div
                    class="p-6 bg-[#174B3C] text-white/50 border-b border-gray-200 dark:border-gray-700 flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="bg-gradient-to-tr from-rose-400 to-orange-300 p-3 rounded-xl ml-4">
                            <i data-lucide="receipt" class="w-6 h-6 text-white"></i>
                        </div>
                        <div>
                            <h2 id="modal-title" class="text-xl font-bold text-gray-800 dark:text-white">تفاصيل المصروف
                            </h2>
                            <p id="modal-date" class="text-sm text-gray-500 dark:text-gray-400"></p>
                        </div>
                    </div>
                    <!-- Close Button -->
                    <button id="close-expense-modal"
                        class="text-gray-400 hover:text-rose-500 dark:hover:text-white transition-colors">
                        <i data-lucide="x" class="w-7 h-7"></i>
                    </button>
                </div>

                <!-- Modal Body -->
                <div class="p-6">
                    <div class="space-y-6 text-right">
                        <!-- Amount -->
                        <div class="text-center">
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">المبلغ</p>
                            <p id="modal-amount" class="text-5xl font-bold text-red-600 dark:text-red-400 my-2"></p>
                        </div>

                        <!-- Details Grid -->
                        <div class="grid grid-cols-1 gap-4 pt-4 border-t border-gray-200 dark:border-gray-700">
                            <div>
                                <p class="text-sm font-semibold text-gray-500 dark:text-gray-400 mb-1">الفئة</p>
                                <p id="modal-category"
                                    class="text-lg font-medium text-gray-800 dark:text-gray-200 bg-gray-100 dark:bg-gray-700 p-3 rounded-lg">
                                </p>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-gray-500 dark:text-gray-400 mb-1">تفاصيل إضافية</p>
                                <p id="modal-details" class="text-lg text-gray-800 dark:text-gray-200"></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div id="add-expense-modal"
            class="fixed inset-0 bg-black bg-opacity-60 z-50 hidden flex items-center justify-center p-4">
            <div id="add-expense-modal-content"
                class="bg-white dark:bg-gray-800 rounded-2xl shadow-2xl w-full max-w-md relative transform transition-all scale-95 opacity-0 overflow-hidden">
                <!-- Header -->
                <div
                    class="p-6 bg-[#174B3C] text-white/50 border-b border-gray-200 dark:border-gray-700 flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="bg-gradient-to-tr from-rose-400 to-orange-300 p-3 rounded-xl ml-4">
                            <i data-lucide="plus" class="w-6 h-6 text-white"></i>
                        </div>
                        <h2 class="text-xl font-bold text-gray-800 dark:text-white">إضافة مصروف جديد</h2>
                    </div>
                    <!-- Close Button -->
                    <button id="close-add-expense-modal"
                        class="text-gray-400 hover:text-rose-500 dark:hover:text-white transition-colors">
                        <i data-lucide="x" class="w-7 h-7"></i>
                    </button>
                </div>

                <!-- Modal Body -->
                <form id="add-expense-form" class="p-6">
                    <div class="space-y-4 text-right">
                        <div>
                            <label for="expense-title"
                                class="block text-sm font-semibold text-gray-500 dark:text-gray-400 mb-1">العنوان</label>
                            <input type="text" id="expense-title" required
                                class="w-full p-3 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-800 text-gray-800 dark:text-gray-200 focus:outline-none focus:ring-2 focus:ring-rose-400"
                                placeholder="مثال: إيجار المكتب">
                        </div>
                        <div>
                            <label for="expense-amount"
                                class="block text-sm font-semibold text-gray-500 dark:text-gray-400 mb-1">المبلغ</label>
                            <input type="number" id="expense-amount" required
                                class="w-full p-3 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-800 text-gray-800 dark:text-gray-200 focus:outline-none focus:ring-2 focus:ring-rose-400"
                                placeholder="مثال: 15000">
                        </div>
                        <div>
                            <label for="expense-category"
                                class="block text-sm font-semibold text-gray-500 dark:text-gray-400 mb-1">الفئة</label>
                            <input type="text" id="expense-category" required
                                class="w-full p-3 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-800 text-gray-800 dark:text-gray-200 focus:outline-none focus:ring-2 focus:ring-rose-400"
                                placeholder="مثال: مصاريف تشغيلية">
                        </div>
                        <div>
                            <label for="expense-details"
                                class="block text-sm font-semibold text-gray-500 dark:text-gray-400 mb-1">التفاصيل</label>
                            <textarea id="expense-details" rows="3"
                                class="w-full p-3 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-800 text-gray-800 dark:text-gray-200 focus:outline-none focus:ring-2 focus:ring-rose-400"
                                placeholder="تفاصيل إضافية عن المصروف..."></textarea>
                        </div>
                        <div class="pt-4 border-t border-gray-200 dark:border-gray-700">
                            <button type="submit"
                                class="w-full p-3 bg-[#174B3C] hover:bg-[#36715D] text-white rounded-lg font-semibold hover:opacity-90 transition-opacity">
                                إضافة المصروف
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <button id="add-expense-fab"
            class="hidden fixed bottom-6 left-6 bg-[#174B3C] hover:bg-[#36715D] text-white w-16 h-16 rounded-full shadow-lg flex items-center justify-center transition-transform transform hover:scale-110 z-40">
            <i data-lucide="plus" class="w-8 h-8"></i>
        </button>

    </div>
    <!-- Delete Confirmation Modal -->
    <div id="delete-confirm-modal"
        class="fixed inset-0 bg-black bg-opacity-60 z-50 hidden flex items-center justify-center p-4">
        <div id="delete-confirm-modal-content"
            class="bg-white dark:bg-gray-800 rounded-2xl shadow-2xl w-full max-w-sm relative transform transition-all scale-95 opacity-0 overflow-hidden">
            <!-- Header -->
            <div class="p-6 flex flex-col items-center text-center">
                <div class="bg-red-100 dark:bg-red-500/20 p-3 rounded-full">
                    <i data-lucide="alert-triangle" class="w-8 h-8 text-red-500"></i>
                </div>
                <h2 class="text-xl font-bold text-gray-800 dark:text-white mt-4">هل أنت متأكد؟</h2>
                <p class="text-gray-500 dark:text-gray-400 mt-2">لا يمكن التراجع عن هذا الإجراء. سيتم حذف المنتج
                    نهائياً.</p>
            </div>

            <!-- Footer -->
            <div
                class="p-4 bg-[#174B3C] text-white/50 border-t border-gray-200 dark:border-gray-700 grid grid-cols-2 gap-3">
                <button id="cancel-delete-btn"
                    class="w-full p-3 bg-white dark:bg-gray-600 border border-gray-300 dark:border-gray-500 text-gray-800 dark:text-white rounded-lg font-semibold hover:bg-gray-50 dark:hover:bg-gray-500 transition-colors">
                    إلغاء
                </button>
                <button id="confirm-delete-btn"
                    class="w-full p-3 bg-red-600 text-white rounded-lg font-semibold hover:bg-red-700 transition-colors">
                    نعم، احذف
                </button>
            </div>
        </div>
    </div>

    <!-- Supplier Details & Payment Modal -->
    <div id="supplier-modal"
        class="fixed inset-0 bg-black bg-opacity-60 z-50 hidden flex items-center justify-center p-4">
        <div id="supplier-modal-content"
            class="bg-white dark:bg-gray-800 rounded-2xl shadow-2xl w-full max-w-4xl relative transform transition-all scale-95 opacity-0 overflow-hidden">
            <!-- Header with Gradient and Icon -->
            <div
                class="p-6 bg-[#174B3C] text-white/50 border-b border-gray-200 dark:border-gray-700 flex items-center justify-between">
                <div class="flex items-center">
                    <div id="supplier-modal-icon-bg"
                        class="bg-gradient-to-tr from-rose-400 to-orange-300 p-3 rounded-xl ml-4">
                        <i id="supplier-modal-icon" data-lucide="building-2" class="w-6 h-6 text-white"></i>
                    </div>
                    <div>
                        <h2 id="supplier-modal-name" class="text-xl font-bold text-gray-800 dark:text-white">...</h2>
                        <p id="supplier-modal-type" class="text-sm text-gray-500 dark:text-gray-400">...</p>
                    </div>
                </div>
                <!-- Close Button -->
                <button id="close-supplier-modal"
                    class="text-gray-400 hover:text-rose-500 dark:hover:text-white transition-colors">
                    <i data-lucide="x" class="w-7 h-7"></i>
                </button>
            </div>

            <!-- Tabs -->
            <div class="border-b border-gray-200 dark:border-gray-700">
                <nav class="flex -mb-px px-6" aria-label="Tabs">
                    <button
                        class="supplier-tab-btn active-tab whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm text-rose-500 border-rose-500"
                        data-tab="supplier-details">
                        التفاصيل
                    </button>
                    <button
                        class="supplier-tab-btn whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200 border-transparent hover:border-gray-300 dark:hover:border-gray-600 mr-8"
                        data-tab="supplier-bank-info">
                        معلومات البنك
                    </button>
                </nav>
            </div>

            <!-- Modal Body -->
            <form id="supplier-edit-form">
                <div class="p-6 max-h-[68vh] overflow-y-auto">
                    <input type="hidden" id="supplier-modal-id">
                    <input type="hidden" id="supplier-modal-record-type">

                    <div id="supplier-details" class="supplier-tab-content space-y-4 text-right">
                        <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-2">معلومات أساسية</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label for="supplier-modal-name-input"
                                    class="block text-sm font-semibold text-gray-500 dark:text-gray-400 mb-1">الاسم</label>
                                <input type="text" id="supplier-modal-name-input" required
                                    class="w-full p-3 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-800 text-gray-800 dark:text-gray-200 focus:outline-none focus:ring-2 focus:ring-rose-400">
                            </div>
                            <div>
                                <label for="supplier-modal-email-input"
                                    class="block text-sm font-semibold text-gray-500 dark:text-gray-400 mb-1">البريد الإلكتروني</label>
                                <input type="email" id="supplier-modal-email-input" required
                                    class="w-full p-3 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-800 text-gray-800 dark:text-gray-200 focus:outline-none focus:ring-2 focus:ring-rose-400">
                            </div>
                            <div>
                                <label for="supplier-modal-phone"
                                    class="block text-sm font-semibold text-gray-500 dark:text-gray-400 mb-1">رقم التليفون</label>
                                <input type="tel" id="supplier-modal-phone" required
                                    class="w-full p-3 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-800 text-gray-800 dark:text-gray-200 focus:outline-none focus:ring-2 focus:ring-rose-400">
                            </div>
                            <div>
                                <label for="supplier-modal-online-payment"
                                    class="block text-sm font-semibold text-gray-500 dark:text-gray-400 mb-1">رقم الدفع الإلكتروني</label>
                                <input type="tel" id="supplier-modal-online-payment"
                                    class="w-full p-3 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-800 text-gray-800 dark:text-gray-200 focus:outline-none focus:ring-2 focus:ring-rose-400">
                            </div>
                            <div>
                                <label for="supplier-modal-commission"
                                    class="block text-sm font-semibold text-gray-500 dark:text-gray-400 mb-1">العمولة (%)</label>
                                <input type="number" id="supplier-modal-commission" min="0" max="100" step="0.01"
                                    class="w-full p-3 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-800 text-gray-800 dark:text-gray-200 focus:outline-none focus:ring-2 focus:ring-rose-400">
                            </div>
                            <div>
                                <label for="supplier-modal-active"
                                    class="block text-sm font-semibold text-gray-500 dark:text-gray-400 mb-1">الحالة</label>
                                <label class="flex items-center gap-2 p-3 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-800 text-gray-800 dark:text-gray-200 cursor-pointer">
                                    <input type="checkbox" id="supplier-modal-active" class="w-4 h-4 rounded border-gray-300 text-rose-500 focus:ring-rose-400">
                                    <span>نشط</span>
                                </label>
                            </div>
                        </div>
                        <div>
                            <label for="supplier-modal-address"
                                class="block text-sm font-semibold text-gray-500 dark:text-gray-400 mb-1">العنوان</label>
                            <textarea id="supplier-modal-address" rows="3"
                                class="w-full p-3 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-800 text-gray-800 dark:text-gray-200 focus:outline-none focus:ring-2 focus:ring-rose-400"></textarea>
                        </div>
                        <div>
                            <label for="supplier-modal-description"
                                class="block text-sm font-semibold text-gray-500 dark:text-gray-400 mb-1">الوصف</label>
                            <textarea id="supplier-modal-description" rows="3"
                                class="w-full p-3 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-800 text-gray-800 dark:text-gray-200 focus:outline-none focus:ring-2 focus:ring-rose-400"></textarea>
                        </div>
                    </div>

                    <div id="supplier-bank-info" class="supplier-tab-content hidden space-y-4 text-right">
                        <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-2">معلومات البنك</h3>
                        <textarea id="copy-bank-details" class="absolute -top-96 -left-96" readonly></textarea>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label for="supplier-modal-bank-name"
                                    class="block text-sm font-semibold text-gray-500 dark:text-gray-400 mb-1">اسم البنك</label>
                                <input type="text" id="supplier-modal-bank-name"
                                    class="w-full p-3 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-800 text-gray-800 dark:text-gray-200 focus:outline-none focus:ring-2 focus:ring-rose-400">
                            </div>
                            <div>
                                <label for="supplier-modal-bank-account"
                                    class="block text-sm font-semibold text-gray-500 dark:text-gray-400 mb-1">رقم الحساب</label>
                                <input type="text" id="supplier-modal-bank-account"
                                    class="w-full p-3 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-800 text-gray-800 dark:text-gray-200 focus:outline-none focus:ring-2 focus:ring-rose-400">
                            </div>
                        </div>
                        <div>
                            <label for="supplier-modal-bank-iban"
                                class="block text-sm font-semibold text-gray-500 dark:text-gray-400 mb-1">IBAN</label>
                            <input type="text" id="supplier-modal-bank-iban"
                                class="w-full p-3 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-800 text-gray-800 dark:text-gray-200 focus:outline-none focus:ring-2 focus:ring-rose-400 ltr text-left">
                        </div>
                        <button type="button" id="copy-details-btn"
                            class="w-full p-2 bg-gray-200 dark:bg-gray-600 text-gray-800 dark:text-white rounded-lg font-semibold hover:bg-gray-300 dark:hover:bg-gray-500 transition-colors flex items-center justify-center">
                            <i data-lucide="copy" class="w-4 h-4 ml-2"></i>
                            <span id="copy-btn-text">نسخ التفاصيل</span>
                        </button>
                    </div>
                </div>

                <div class="p-6 bg-[#174B3C] text-white/50 border-t border-gray-200 dark:border-gray-700 flex flex-col md:flex-row gap-3 md:justify-between">
                    <button type="button" id="delete-supplier-btn"
                        class="p-3 bg-red-500 hover:bg-red-600 text-white rounded-lg font-semibold transition-colors flex items-center justify-center">
                        <i data-lucide="trash-2" class="w-5 h-5 ml-2"></i>
                        حذف
                    </button>
                    <button type="submit" id="save-supplier-btn"
                        class="p-3 bg-[#174B3C] hover:bg-[#36715D] text-white rounded-lg font-semibold hover:opacity-90 transition-opacity flex items-center justify-center md:min-w-40">
                        <i data-lucide="save" class="w-5 h-5 ml-2"></i>
                        حفظ التعديلات
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!--"Copied" Toast -->
    <div id="copy-toast"
        class="hidden fixed bottom-10 right-10 bg-gray-900 text-white dark:bg-white dark:text-gray-900 px-4 py-2 rounded-lg shadow-lg z-50">
        تم النسخ إلى الحافظة!
    </div>

    <!-- Redirect Order Modal -->
    <div id="redirect-order-modal"
        class="fixed inset-0 bg-black bg-opacity-60 z-50 hidden flex items-center justify-center p-4">
        <div id="redirect-order-modal-content"
            class="bg-white dark:bg-gray-800 rounded-2xl shadow-2xl w-full max-w-lg relative transform transition-all scale-95 opacity-0 overflow-hidden">
            <!-- Header -->
            <div
                class="p-6 bg-[#174B3C] text-white/50 border-b border-gray-200 dark:border-gray-700 flex items-center justify-between">
                <div class="flex items-center">
                    <div class="bg-gradient-to-tr from-rose-400 to-orange-300 p-3 rounded-xl ml-4">
                        <i data-lucide="send" class="w-6 h-6 text-white"></i>
                    </div>
                    <div>
                        <h2 class="text-xl font-bold text-gray-800 dark:text-white">إعادة توجيه الطلب</h2>
                        <p id="redirect-order-id" class="text-sm text-gray-500 dark:text-gray-400">...</p>
                    </div>
                </div>
                <button id="close-redirect-modal"
                    class="text-gray-400 hover:text-rose-500 dark:hover:text-white transition-colors">
                    <i data-lucide="x" class="w-7 h-7"></i>
                </button>
            </div>

            <!-- Modal Body -->
            <div class="p-6 text-right space-y-4">
                <div>
                    <p class="text-sm font-semibold text-gray-500 dark:text-gray-400 mb-1">سيتم إرسال هذا الطلب إلى:</p>
                    <p id="redirect-supplier-name"
                        class="text-lg font-medium text-gray-800 dark:text-gray-200 bg-gray-100 dark:bg-gray-700 p-3 rounded-lg">
                    </p>
                </div>
                <h3 class="text-lg font-semibold text-gray-800 dark:text-white pt-4 border-t dark:border-gray-700">
                    معلومات العميل (للشحن)</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <p class="text-sm font-semibold text-gray-500 dark:text-gray-400 mb-1">اسم العميل</p>
                        <p id="redirect-customer-name"
                            class="text-lg font-medium text-gray-800 dark:text-gray-200 bg-gray-100 dark:bg-gray-700 p-3 rounded-lg">
                        </p>
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-gray-500 dark:text-gray-400 mb-1">تليفون العميل</p>
                        <p id="redirect-customer-phone"
                            class="text-lg font-medium text-gray-800 dark:text-gray-200 bg-gray-100 dark:bg-gray-700 p-3 rounded-lg">
                        </p>
                    </div>
                </div>
                <div>
                    <p class="text-sm font-semibold text-gray-500 dark:text-gray-400 mb-1">عنوان العميل</p>
                    <p id="redirect-customer-address"
                        class="text-lg font-medium text-gray-800 dark:text-gray-200 bg-gray-100 dark:bg-gray-700 p-3 rounded-lg">
                    </p>
                </div>
            </div>

            <!-- Modal Footer -->
            <div class="p-4 bg-[#174B3C] text-white/50 border-t border-gray-200 dark:border-gray-700">
                <button id="confirm-redirect-btn"
                    class="w-full p-3 bg-[#174B3C] hover:bg-[#36715D] text-white rounded-lg font-semibold hover:opacity-90 transition-opacity flex items-center justify-center">
                    <i data-lucide="send" class="w-5 h-5 ml-2"></i>
                    إرسال الطلب إلى المورد
                </button>
                <div id="redirect-success-msg"
                    class="hidden text-center p-3 bg-green-100 dark:bg-green-500/20 text-green-700 dark:text-green-300 rounded-lg mt-3">
                    <p>تم إرسال الطلب بنجاح!</p>
                </div>
            </div>
        </div>
    </div>
    <div id="gift-card-modal"
        class="fixed inset-0 bg-black bg-opacity-60 z-50 hidden flex items-center justify-center p-4">
        <div id="gift-card-modal-content"
            class="bg-white dark:bg-gray-800 rounded-2xl shadow-2xl w-full max-w-lg relative transform transition-all scale-95 opacity-0 overflow-hidden">
            <div
                class="p-6 bg-[#174B3C] text-white/50 border-b border-gray-200 dark:border-gray-700 flex items-center justify-between">
                <div class="flex items-center">
                    <div class="bg-gradient-to-tr from-rose-400 to-orange-300 p-3 rounded-xl ml-4">
                        <i data-lucide="gift" class="w-6 h-6 text-white"></i>
                    </div>
                    <div>
                        <h2 class="text-xl font-bold text-gray-800 dark:text-white">إرسال كارت هدية</h2>
                        <p id="gift-customer-name" class="text-sm text-gray-500 dark:text-gray-400">إلى: ...</p>
                    </div>
                </div>
                <button id="close-gift-card-modal"
                    class="text-gray-400 hover:text-rose-500 dark:hover:text-white transition-colors">
                    <i data-lucide="x" class="w-7 h-7"></i>
                </button>
            </div>

            <div class="p-6 text-right space-y-4">
                <p class="text-sm font-semibold text-gray-500 dark:text-gray-400 mb-1">اختر فئة الكارت:</p>
                <div id="gift-card-options" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="gift-card-option border-2 border-gray-300 dark:border-gray-600 rounded-lg p-4 text-center cursor-pointer hover:border-rose-400 dark:hover:border-rose-400 transition-colors"
                        data-class="Bronze" data-value="50">
                        <i data-lucide="award" class="w-12 h-12 text-[#CD7F32] mx-auto"></i>
                        <p class="font-bold text-lg text-gray-800 dark:text-white mt-2">برونزي</p>
                        <p class="text-sm text-gray-500 dark:text-gray-400">كارت 50 ج.م</p>
                    </div>
                    <div class="gift-card-option border-2 border-gray-300 dark:border-gray-600 rounded-lg p-4 text-center cursor-pointer hover:border-rose-400 dark:hover:border-rose-400 transition-colors"
                        data-class="Silver" data-value="100">
                        <i data-lucide="award" class="w-12 h-12 text-[#C0C0C0] mx-auto"></i>
                        <p class="font-bold text-lg text-gray-800 dark:text-white mt-2">فضي</p>
                        <p class="text-sm text-gray-500 dark:text-gray-400">كارت 100 ج.م</p>
                    </div>
                    <div class="gift-card-option border-2 border-gray-300 dark:border-gray-600 rounded-lg p-4 text-center cursor-pointer hover:border-rose-400 dark:hover:border-rose-400 transition-colors"
                        data-class="Gold" data-value="250">
                        <i data-lucide="award" class="w-12 h-12 text-[#FFD700] mx-auto"></i>
                        <p class="font-bold text-lg text-gray-800 dark:text-white mt-2">ذهبي</p>
                        <p class="text-sm text-gray-500 dark:text-gray-400">كارت 250 ج.م</p>
                    </div>
                </div>
            </div>

            <div class="p-4 bg-[#174B3C] text-white/50 border-t border-gray-200 dark:border-gray-700">
                <button id="confirm-gift-send-btn" disabled
                    class="w-full p-3 bg-[#174B3C] hover:bg-[#36715D] text-white rounded-lg font-semibold transition-opacity opacity-50 cursor-not-allowed">
                    إرسال الكارت
                </button>
                <div id="gift-success-msg"
                    class="hidden text-center p-3 bg-green-100 dark:bg-green-500/20 text-green-700 dark:text-green-300 rounded-lg mt-3">
                    <p>تم إرسال الهدية بنجاح!</p>
                </div>
            </div>
        </div>
    </div>
    <div id="notification-modal"
        class="fixed inset-0 bg-black bg-opacity-60 z-50 hidden flex items-center justify-center p-4">
        <div id="notification-modal-content"
            class="bg-white dark:bg-gray-800 rounded-2xl shadow-2xl w-full max-w-lg relative transform transition-all scale-95 opacity-0 overflow-hidden">
            <div
                class="p-6 bg-[#174B3C] text-white/50 border-b border-gray-200 dark:border-gray-700 flex items-center justify-between">
                <div class="flex items-center">
                    <div class="bg-gradient-to-tr from-rose-400 to-orange-300 p-3 rounded-xl ml-4">
                        <i data-lucide="send" class="w-6 h-6 text-white"></i>
                    </div>
                    <div>
                        <h2 class="text-xl font-bold text-gray-800 dark:text-white">إرسال إشعار</h2>
                        <p class="text-sm text-gray-500 dark:text-gray-400">سيتم إرسال هذا الإشعار لجميع العملاء.</p>
                    </div>
                </div>
                <button id="close-notification-modal"
                    class="text-gray-400 hover:text-rose-500 dark:hover:text-white transition-colors">
                    <i data-lucide="x" class="w-7 h-7"></i>
                </button>
            </div>

            <form id="send-notification-form" class="p-6 text-right space-y-4">
                <div>
                    <label for="notification-title"
                        class="block text-sm font-semibold text-gray-500 dark:text-gray-400 mb-1">عنوان الإشعار</label>
                    <input type="text" id="notification-title" required
                        class="w-full p-3 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-800 text-gray-800 dark:text-gray-200 focus:outline-none focus:ring-2 focus:ring-rose-400"
                        placeholder="مثال: خصم خاص لفترة محدودة!">
                </div>
                <div>
                    <label for="notification-message"
                        class="block text-sm font-semibold text-gray-500 dark:text-gray-400 mb-1">نص الرسالة</label>
                    <textarea id="notification-message" rows="5" required
                        class="w-full p-3 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-800 text-gray-800 dark:text-gray-200 focus:outline-none focus:ring-2 focus:ring-rose-400"
                        placeholder="اكتب رسالتك هنا..."></textarea>
                </div>

                <div class="pt-4 bg-white dark:bg-gray-800 border-t border-gray-200 dark:border-gray-700">
                    <button type="submit" id="confirm-notification-btn"
                        class="w-full p-3 bg-[#174B3C] hover:bg-[#36715D] text-white rounded-lg font-semibold hover:opacity-90 transition-opacity flex items-center justify-center">
                        <i data-lucide="send" class="w-5 h-5 ml-2"></i>
                        إرسال الإشعار
                    </button>
                    <div id="notification-success-msg"
                        class="hidden text-center p-3 bg-green-100 dark:bg-green-500/20 text-green-700 dark:text-green-300 rounded-lg mt-3">
                        <p>تم إرسال الإشعار بنجاح!</p>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <!-- Add Supplier Modal -->
    <div id="add-supplier-modal"
        class="fixed inset-0 bg-black bg-opacity-60 z-50 hidden flex items-center justify-center p-4">
        <div id="add-supplier-modal-content"
            class="bg-white dark:bg-gray-800 rounded-2xl shadow-2xl w-full max-w-2xl relative transform transition-all scale-95 opacity-0 overflow-hidden">
            <!-- Header -->
            <div
                class="p-6 bg-[#174B3C] text-white/50 border-b border-gray-200 dark:border-gray-700 flex items-center justify-between">
                <div class="flex items-center">
                    <div class="bg-gradient-to-tr from-rose-400 to-orange-300 p-3 rounded-xl ml-4">
                        <i data-lucide="plus" class="w-6 h-6 text-white"></i>
                    </div>
                    <div>
                        <h2 class="text-xl font-bold text-gray-800 dark:text-white">إضافة بائع أو مصنع</h2>
                        <p class="text-sm text-gray-500 dark:text-gray-400">إضافة مصنع أو بائع جديد للنظام</p>
                    </div>
                </div>
                <button id="close-add-supplier-modal"
                    class="text-gray-400 hover:text-rose-500 dark:hover:text-white transition-colors">
                    <i data-lucide="x" class="w-7 h-7"></i>
                </button>
            </div>

            <!-- Modal Body -->
            <form id="add-supplier-form" class="p-6 text-right space-y-4 max-h-[80vh] overflow-y-auto">
                <!-- Supplier Type -->
                <div>
                    <label class="block text-sm font-semibold text-gray-500 dark:text-gray-400 mb-2">النوع</label>
                    <div class="flex gap-4">
                        <label
                            class="flex-1 flex items-center p-3 border border-gray-300 dark:border-gray-600 rounded-lg cursor-pointer">
                            <input type="radio" name="supplier-type" value="مصنع" class="ml-3" checked>
                            <i data-lucide="building-2" class="w-5 h-5 ml-2 text-blue-500"></i>
                            <span class="text-gray-800 dark:text-gray-200">مصنع</span>
                        </label>
                        <label
                            class="flex-1 flex items-center p-3 border border-gray-300 dark:border-gray-600 rounded-lg cursor-pointer">
                            <input type="radio" name="supplier-type" value="بائع" class="ml-3">
                            <i data-lucide="store" class="w-5 h-5 ml-2 text-green-500"></i>
                            <span class="text-gray-800 dark:text-gray-200">بائع</span>
                        </label>
                    </div>
                </div>

                <h3 class="text-lg font-semibold text-gray-800 dark:text-white pt-4 border-t dark:border-gray-700">
                    معلومات أساسية</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="supplier-name"
                            class="block text-sm font-semibold text-gray-500 dark:text-gray-400 mb-1">الاسم</label>
                        <input type="text" id="supplier-name" required
                            class="w-full p-3 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-800 text-gray-800 dark:text-gray-200 focus:outline-none focus:ring-2 focus:ring-rose-400"
                            placeholder="مثال: مصنع النور">
                    </div>
                    <div>
                        <label for="supplier-phone"
                            class="block text-sm font-semibold text-gray-500 dark:text-gray-400 mb-1">رقم
                            التليفون</label>
                        <input type="tel" id="supplier-phone" required
                            class="w-full p-3 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-800 text-gray-800 dark:text-gray-200 focus:outline-none focus:ring-2 focus:ring-rose-400"
                            placeholder="مثال: 0221234567">
                        <label class="mt-3 flex items-center gap-2 text-sm text-gray-700 dark:text-gray-300 cursor-pointer">
                            <input type="checkbox" id="online-payment-same-phone" class="w-4 h-4 rounded border-gray-300 text-rose-500 focus:ring-rose-400" checked>
                            <span>Same for online payments</span>
                        </label>
                        <div id="online-payment-wrapper" class="hidden mt-3">
                            <label for="supplier-online-payment"
                                class="block text-sm font-semibold text-gray-500 dark:text-gray-400 mb-1">رقم الدفع الإلكتروني</label>
                            <input type="tel" id="supplier-online-payment"
                                class="w-full p-3 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-800 text-gray-800 dark:text-gray-200 focus:outline-none focus:ring-2 focus:ring-rose-400"
                                placeholder="مثال: 01012345678">
                        </div>
                    </div>
                    <div>
                        <label for="supplier-email"
                            class="block text-sm font-semibold text-gray-500 dark:text-gray-400 mb-1">بريد تسجيل الدخول</label>
                        <input type="email" id="supplier-email" required
                            class="w-full p-3 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-800 text-gray-800 dark:text-gray-200 focus:outline-none focus:ring-2 focus:ring-rose-400"
                            placeholder="name@example.com">
                    </div>
                    <div>
                        <label for="supplier-password"
                            class="block text-sm font-semibold text-gray-500 dark:text-gray-400 mb-1">كلمة مرور تسجيل الدخول</label>
                        <input type="password" id="supplier-password" required minlength="6"
                            class="w-full p-3 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-800 text-gray-800 dark:text-gray-200 focus:outline-none focus:ring-2 focus:ring-rose-400"
                            placeholder="6 أحرف على الأقل">
                    </div>
                </div>
                <div>
                    <label for="supplier-address"
                        class="block text-sm font-semibold text-gray-500 dark:text-gray-400 mb-1">العنوان</label>
                    <input type="text" id="supplier-address" required
                        class="w-full p-3 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-800 text-gray-800 dark:text-gray-200 focus:outline-none focus:ring-2 focus:ring-rose-400"
                        placeholder="مثال: 123 شارع المصانع...">
                </div>
                <div>
                    <label for="supplier-commission"
                        class="block text-sm font-semibold text-gray-500 dark:text-gray-400 mb-1">العمولة (%)</label>
                    <input type="number" id="supplier-commission" required
                        class="w-full p-3 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-800 text-gray-800 dark:text-gray-200 focus:outline-none focus:ring-2 focus:ring-rose-400"
                        placeholder="مثال: 15">
                </div>

                <h3 class="text-lg font-semibold text-gray-800 dark:text-white pt-4 border-t dark:border-gray-700">
                    معلومات بنكية</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="supplier-bank-name"
                            class="block text-sm font-semibold text-gray-500 dark:text-gray-400 mb-1">اسم البنك</label>
                        <input type="text" id="supplier-bank-name" required
                            class="w-full p-3 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-800 text-gray-800 dark:text-gray-200 focus:outline-none focus:ring-2 focus:ring-rose-400"
                            placeholder="مثال: بنك مصر">
                    </div>
                    <div>
                        <label for="supplier-bank-account"
                            class="block text-sm font-semibold text-gray-500 dark:text-gray-400 mb-1">رقم الحساب</label>
                        <input type="text" id="supplier-bank-account" required
                            class="w-full p-3 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-800 text-gray-800 dark:text-gray-200 focus:outline-none focus:ring-2 focus:ring-rose-400"
                            placeholder="مثال: 1000123456789">
                    </div>
                </div>
                <div>
                    <label for="supplier-bank-iban"
                        class="block text-sm font-semibold text-gray-500 dark:text-gray-400 mb-1">IBAN</label>
                    <input type="text" id="supplier-bank-iban" required
                        class="w-full p-3 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-800 text-gray-800 dark:text-gray-200 focus:outline-none focus:ring-2 focus:ring-rose-400 ltr text-left"
                        placeholder="EG380002000100012345678901234">
                </div>

                <!-- Modal Footer -->
                <div class="pt-4 bg-white dark:bg-gray-800 border-t border-gray-200 dark:border-gray-700">
                    <button type="submit" id="confirm-add-supplier-btn"
                        class="w-full p-3 bg-[#174B3C] hover:bg-[#36715D] text-white rounded-lg font-semibold hover:opacity-90 transition-opacity flex items-center justify-center">
                        <i data-lucide="plus" class="w-5 h-5 ml-2"></i>
                        إضافة
                    </button>
                    <div id="add-supplier-success-msg"
                        class="hidden text-center p-3 bg-green-100 dark:bg-green-500/20 text-green-700 dark:text-green-300 rounded-lg mt-3">
                        <p>تمت الإضافة بنجاح!</p>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <div id="add-user-modal"
        class="fixed inset-0 bg-black bg-opacity-60 z-50 hidden flex items-center justify-center p-4">
        <div id="add-user-modal-content"
            class="bg-white dark:bg-gray-800 rounded-2xl shadow-2xl w-full max-w-2xl relative transform transition-all scale-95 opacity-0 overflow-hidden">
            <div
                class="p-6 bg-[#174B3C] text-white/50 border-b border-gray-200 dark:border-gray-700 flex items-center justify-between">
                <div class="flex items-center">
                    <div class="bg-gradient-to-tr from-rose-400 to-orange-300 p-3 rounded-xl ml-4">
                        <i data-lucide="user-plus" class="w-6 h-6 text-white"></i>
                    </div>
                    <div>
                        <h2 class="text-xl font-bold text-gray-800 dark:text-white">إضافة موظف جديد</h2>
                        <p class="text-sm text-gray-500 dark:text-gray-400">إنشاء حساب وتعيين صلاحيات الوصول</p>
                    </div>
                </div>
                <button id="close-add-user-modal"
                    class="text-gray-400 hover:text-rose-500 dark:hover:text-white transition-colors">
                    <i data-lucide="x" class="w-7 h-7"></i>
                </button>
            </div>

            <form id="add-user-form" class="p-6 text-right space-y-4 max-h-[80vh] overflow-y-auto">
                <input type="hidden" id="employee-id">

                <h3 class="text-lg font-semibold text-gray-800 dark:text-white">معلومات الحساب</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="user-username"
                            class="block text-sm font-semibold text-gray-500 dark:text-gray-400 mb-1">اسم الموظف</label>
                        <input type="text" id="user-username" required
                            class="w-full p-3 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-800 text-gray-800 dark:text-gray-200 focus:outline-none focus:ring-2 focus:ring-rose-400"
                            placeholder="مثال: sales_manager">
                    </div>
                    <div>
                        <label for="user-email"
                            class="block text-sm font-semibold text-gray-500 dark:text-gray-400 mb-1">البريد الإلكتروني</label>
                        <input type="email" id="user-email" required
                            class="w-full p-3 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-800 text-gray-800 dark:text-gray-200 focus:outline-none focus:ring-2 focus:ring-rose-400"
                            placeholder="employee@example.com">
                    </div>
                    <div>
                        <label for="user-password"
                            class="block text-sm font-semibold text-gray-500 dark:text-gray-400 mb-1">كلمة
                            المرور</label>
                        <input type="password" id="user-password" required minlength="6"
                            class="w-full p-3 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-800 text-gray-800 dark:text-gray-200 focus:outline-none focus:ring-2 focus:ring-rose-400"
                            placeholder="6 أحرف على الأقل">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-500 dark:text-gray-400 mb-1">الحالة</label>
                        <label class="flex items-center gap-2 p-3 border border-gray-300 dark:border-gray-600 rounded-lg">
                            <input type="checkbox" id="user-is-active" checked class="ml-3 text-rose-500 focus:ring-rose-400">
                            <span class="text-gray-800 dark:text-gray-200">نشط</span>
                        </label>
                    </div>
                </div>

                <h3 class="text-lg font-semibold text-gray-800 dark:text-white pt-4 border-t dark:border-gray-700">
                    صلاحيات الوصول للصفحات</h3>
                <div id="user-permissions-list" class="grid grid-cols-2 md:grid-cols-3 gap-4">
                    <label
                        class="flex items-center p-3 border border-gray-300 dark:border-gray-600 rounded-lg cursor-pointer hover:bg-gray-50 dark:hover:bg-gray-700/50">
                        <input type="checkbox" name="user-permission" value="العملاء" data-page="customers-page"
                            class="ml-3 text-rose-500 focus:ring-rose-400">
                        <span class="text-gray-800 dark:text-gray-200">العملاء</span>
                    </label>
                    <label
                        class="flex items-center p-3 border border-gray-300 dark:border-gray-600 rounded-lg cursor-pointer hover:bg-gray-50 dark:hover:bg-gray-700/50">
                        <input type="checkbox" name="user-permission" value="البائعين والمصانع" data-page="suppliers-page"
                            class="ml-3 text-rose-500 focus:ring-rose-400">
                        <span class="text-gray-800 dark:text-gray-200">البائعين والمصانع</span>
                    </label>
                    <label
                        class="flex items-center p-3 border border-gray-300 dark:border-gray-600 rounded-lg cursor-pointer hover:bg-gray-50 dark:hover:bg-gray-700/50">
                        <input type="checkbox" name="user-permission" value="المنتجات" data-page="products-page"
                            class="ml-3 text-rose-500 focus:ring-rose-400">
                        <span class="text-gray-800 dark:text-gray-200">المنتجات</span>
                    </label>
                    <label
                        class="flex items-center p-3 border border-gray-300 dark:border-gray-600 rounded-lg cursor-pointer hover:bg-gray-50 dark:hover:bg-gray-700/50">
                        <input type="checkbox" name="user-permission" value="الفئات" data-page="categories-page"
                            class="ml-3 text-rose-500 focus:ring-rose-400">
                        <span class="text-gray-800 dark:text-gray-200">الفئات</span>
                    </label>
                    <label
                        class="flex items-center p-3 border border-gray-300 dark:border-gray-600 rounded-lg cursor-pointer hover:bg-gray-50 dark:hover:bg-gray-700/50">
                        <input type="checkbox" name="user-permission" value="العملات" data-page="currencies-page"
                            class="ml-3 text-rose-500 focus:ring-rose-400">
                        <span class="text-gray-800 dark:text-gray-200">العملات</span>
                    </label>
                    <label
                        class="flex items-center p-3 border border-gray-300 dark:border-gray-600 rounded-lg cursor-pointer hover:bg-gray-50 dark:hover:bg-gray-700/50">
                        <input type="checkbox" name="user-permission" value="المبيعات" data-page="sales-page"
                            class="ml-3 text-rose-500 focus:ring-rose-400">
                        <span class="text-gray-800 dark:text-gray-200">المبيعات</span>
                    </label>
                    <label
                        class="flex items-center p-3 border border-gray-300 dark:border-gray-600 rounded-lg cursor-pointer hover:bg-gray-50 dark:hover:bg-gray-700/50">
                        <input type="checkbox" name="user-permission" value="العمولات" data-page="commissions-page"
                            class="ml-3 text-rose-500 focus:ring-rose-400">
                        <span class="text-gray-800 dark:text-gray-200">العمولات</span>
                    </label>
                    <label
                        class="flex items-center p-3 border border-gray-300 dark:border-gray-600 rounded-lg cursor-pointer hover:bg-gray-50 dark:hover:bg-gray-700/50">
                        <input type="checkbox" name="user-permission" value="الاوردرات" data-page="orders-page"
                            class="ml-3 text-rose-500 focus:ring-rose-400">
                        <span class="text-gray-800 dark:text-gray-200">الاوردرات</span>
                    </label>
                    <label
                        class="flex items-center p-3 border border-gray-300 dark:border-gray-600 rounded-lg cursor-pointer hover:bg-gray-50 dark:hover:bg-gray-700/50">
                        <input type="checkbox" name="user-permission" value="الرسائل" data-page="messages-page"
                            class="ml-3 text-rose-500 focus:ring-rose-400">
                        <span class="text-gray-800 dark:text-gray-200">الرسائل</span>
                    </label>
                    <label
                        class="flex items-center p-3 border border-gray-300 dark:border-gray-600 rounded-lg cursor-pointer hover:bg-gray-50 dark:hover:bg-gray-700/50">
                        <input type="checkbox" name="user-permission" value="مولد الكروت"
                            data-page="card-generator-page" class="ml-3 text-rose-500 focus:ring-rose-400">
                        <span class="text-gray-800 dark:text-gray-200">مولد الكروت</span>
                    </label>
                    <label
                        class="flex items-center p-3 border border-gray-300 dark:border-gray-600 rounded-lg cursor-pointer hover:bg-gray-50 dark:hover:bg-gray-700/50">
                        <input type="checkbox" name="user-permission" value="طلبات السحب"
                            data-page="withdrawal-requests-page" class="ml-3 text-rose-500 focus:ring-rose-400">
                        <span class="text-gray-800 dark:text-gray-200">طلبات السحب</span>
                    </label>
                    <label
                        class="flex items-center p-3 border border-gray-300 dark:border-gray-600 rounded-lg cursor-pointer hover:bg-gray-50 dark:hover:bg-gray-700/50">
                        <input type="checkbox" name="user-permission" value="الاعلانات" data-page="ads-page"
                            class="ml-3 text-rose-500 focus:ring-rose-400">
                        <span class="text-gray-800 dark:text-gray-200">الاعلانات</span>
                    </label>
                    <label
                        class="flex items-center p-3 border border-gray-300 dark:border-gray-600 rounded-lg cursor-pointer hover:bg-gray-50 dark:hover:bg-gray-700/50">
                        <input type="checkbox" name="user-permission" value="شركات الشحن" data-page="shipping-page"
                            class="ml-3 text-rose-500 focus:ring-rose-400">
                        <span class="text-gray-800 dark:text-gray-200">شركات الشحن</span>
                    </label>
                    <label
                        class="flex items-center p-3 border border-gray-300 dark:border-gray-600 rounded-lg cursor-pointer hover:bg-gray-50 dark:hover:bg-gray-700/50">
                        <input type="checkbox" name="user-permission" value="المصروفات" data-page="expenses-page"
                            class="ml-3 text-rose-500 focus:ring-rose-400">
                        <span class="text-gray-800 dark:text-gray-200">المصروفات</span>
                    </label>
                    <label
                        class="flex items-center p-3 border border-gray-300 dark:border-gray-600 rounded-lg cursor-pointer hover:bg-gray-50 dark:hover:bg-gray-700/50">
                        <input type="checkbox" name="user-permission" value="المديونيات" data-page="debts-page"
                            class="ml-3 text-rose-500 focus:ring-rose-400">
                        <span class="text-gray-800 dark:text-gray-200">المديونيات</span>
                    </label>
                </div>

                <div class="pt-4 bg-white dark:bg-gray-800 border-t border-gray-200 dark:border-gray-700">
                    <button type="submit" id="confirm-add-user-btn"
                        class="w-full p-3 bg-[#174B3C] hover:bg-[#36715D] text-white rounded-lg font-semibold hover:opacity-90 transition-opacity flex items-center justify-center">
                        <i data-lucide="plus" class="w-5 h-5 ml-2"></i>
                        إضافة الموظف
                    </button>
                    <div id="add-user-success-msg"
                        class="hidden text-center p-3 bg-green-100 dark:bg-green-500/20 text-green-700 dark:text-green-300 rounded-lg mt-3">
                        <p>تم حفظ الموظف بنجاح!</p>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <div id="edit-product-modal"
        class="fixed inset-0 bg-black bg-opacity-60 z-50 hidden flex items-center justify-center p-4">
        <div id="edit-product-modal-content"
            class="bg-white dark:bg-gray-800 rounded-2xl shadow-2xl w-full max-w-5xl relative transform transition-all scale-95 opacity-0 overflow-hidden">
            <div
                class="p-6 bg-[#174B3C] text-white/50 border-b border-gray-200 dark:border-gray-700 flex items-center justify-between">
                <div class="flex items-center">
                    <div class="bg-gradient-to-tr from-rose-400 to-orange-300 p-3 rounded-xl ml-4">
                        <i data-lucide="file-edit" class="w-6 h-6 text-white"></i>
                    </div>
                    <div>
                        <h2 class="text-xl font-bold text-gray-800 dark:text-white">تعديل المنتج</h2>
                        <p id="edit-product-id" class="text-sm text-gray-500 dark:text-gray-400">...</p>
                    </div>
                </div>
                <button id="close-edit-product-modal"
                    class="text-gray-400 hover:text-rose-500 dark:hover:text-white transition-colors">
                    <i data-lucide="x" class="w-7 h-7"></i>
                </button>
            </div>

            <form id="edit-product-form" class="p-6 text-right space-y-5 max-h-[76vh] overflow-y-auto">
                <input type="hidden" id="edit-product-hidden-id">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <label class="block text-sm font-semibold text-gray-500 dark:text-gray-400">اسم المنتج
                        <input type="text" id="edit-product-name" required class="mt-1 w-full p-3 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-800 text-gray-800 dark:text-gray-200 focus:outline-none focus:ring-2 focus:ring-rose-400">
                    </label>
                    <label class="block text-sm font-semibold text-gray-500 dark:text-gray-400">SKU
                        <input type="text" id="edit-product-sku" required class="mt-1 w-full p-3 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-800 text-gray-800 dark:text-gray-200 focus:outline-none focus:ring-2 focus:ring-rose-400">
                    </label>
                    <label class="block text-sm font-semibold text-gray-500 dark:text-gray-400">الفئة
                        <select id="edit-product-category" required class="mt-1 w-full p-3 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-800 text-gray-800 dark:text-gray-200 focus:outline-none focus:ring-2 focus:ring-rose-400"></select>
                    </label>
                </div>

                <textarea id="edit-product-description" rows="4" placeholder="وصف المنتج" class="w-full p-3 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-800 text-gray-800 dark:text-gray-200 focus:outline-none focus:ring-2 focus:ring-rose-400"></textarea>

                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <label class="block text-sm font-semibold text-gray-500 dark:text-gray-400">سعر المصنع USD
                        <input type="number" id="edit-product-factory-price" step="0.01" min="0" class="mt-1 w-full p-3 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-800 text-gray-800 dark:text-gray-200 focus:outline-none focus:ring-2 focus:ring-rose-400 ltr text-left">
                    </label>
                    <label class="block text-sm font-semibold text-gray-500 dark:text-gray-400">سعر البائع USD
                        <input type="number" id="edit-product-seller-price" step="0.01" min="0" class="mt-1 w-full p-3 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-800 text-gray-800 dark:text-gray-200 focus:outline-none focus:ring-2 focus:ring-rose-400 ltr text-left">
                    </label>
                    <label class="block text-sm font-semibold text-gray-500 dark:text-gray-400">المخزون
                        <input type="number" id="edit-product-stock" min="0" required class="mt-1 w-full p-3 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-800 text-gray-800 dark:text-gray-200 focus:outline-none focus:ring-2 focus:ring-rose-400 ltr text-left">
                    </label>
                    <label class="block text-sm font-semibold text-gray-500 dark:text-gray-400">MOQ
                        <input type="number" id="edit-product-moq" min="1" class="mt-1 w-full p-3 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-800 text-gray-800 dark:text-gray-200 focus:outline-none focus:ring-2 focus:ring-rose-400 ltr text-left">
                    </label>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <label class="block text-sm font-semibold text-gray-500 dark:text-gray-400">البائع
                        <select id="edit-product-seller" class="mt-1 w-full p-3 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-800 text-gray-800 dark:text-gray-200 focus:outline-none focus:ring-2 focus:ring-rose-400"></select>
                    </label>
                    <label class="block text-sm font-semibold text-gray-500 dark:text-gray-400">المصنع
                        <select id="edit-product-factory" class="mt-1 w-full p-3 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-800 text-gray-800 dark:text-gray-200 focus:outline-none focus:ring-2 focus:ring-rose-400"></select>
                    </label>
                    <label class="flex items-center gap-2 text-gray-700 dark:text-gray-300 pt-7">
                        <input type="checkbox" id="edit-product-active" class="w-5 h-5 rounded border-gray-300 text-rose-500 focus:ring-rose-400">
                        نشط
                    </label>
                    <label class="flex items-center gap-2 text-gray-700 dark:text-gray-300 pt-7">
                        <input type="checkbox" id="edit-product-age-restricted" class="w-5 h-5 rounded border-gray-300 text-rose-500 focus:ring-rose-400">
                        مناسب لعمر 18+
                    </label>
                </div>

                <label class="block text-sm font-semibold text-gray-500 dark:text-gray-400">خيارات الطلب
                    <textarea id="edit-product-order-options" rows="3" placeholder="Color: Red, Blue&#10;Size: S, M, L" class="mt-1 w-full p-3 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-800 text-gray-800 dark:text-gray-200 focus:outline-none focus:ring-2 focus:ring-rose-400 ltr text-left"></textarea>
                </label>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 border-t dark:border-gray-700 pt-5">
                    <label class="block text-sm font-semibold text-gray-500 dark:text-gray-400">الصورة الرئيسية (صورة واحدة)
                        <input type="file" id="edit-product-hero-image" accept="image/*" class="mt-2 w-full text-sm text-gray-500 file:ml-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-rose-100 file:text-rose-600">
                    </label>
                    <label class="block text-sm font-semibold text-gray-500 dark:text-gray-400">صور المعرض (أكثر من صورة)
                        <input type="file" id="edit-product-gallery-images" accept="image/*" multiple class="mt-2 w-full text-sm text-gray-500 file:ml-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-rose-100 file:text-rose-600">
                    </label>
                </div>

                <div id="admin-product-image-manager" class="grid grid-cols-2 md:grid-cols-5 gap-3"></div>

                <div class="border-t dark:border-gray-700 pt-5">
                    <div class="flex items-center justify-between mb-3">
                        <h3 class="text-lg font-semibold text-gray-800 dark:text-white">شرائح الأسعار</h3>
                        <button type="button" id="edit-add-tier-btn" class="text-sm text-rose-500 hover:text-rose-600 flex items-center gap-1">
                            <i data-lucide="plus" class="w-4 h-4"></i>
                            إضافة شريحة
                        </button>
                    </div>
                    <div id="edit-pricing-tiers-container" class="space-y-3"></div>
                </div>

                <div id="edit-product-success-msg"
                    class="hidden text-center p-3 bg-green-100 dark:bg-green-500/20 text-green-700 dark:text-green-300 rounded-lg">
                    <p>تم حفظ التعديلات بنجاح!</p>
                </div>
            </form>

            <div
                class="p-4 bg-[#174B3C] text-white/50 border-t border-gray-200 dark:border-gray-700 grid grid-cols-2 gap-3">
                <button id="delete-from-edit-modal-btn"
                    class="w-full p-3 bg-red-600 text-white rounded-lg font-semibold hover:bg-red-700 transition-colors flex items-center justify-center">
                    <i data-lucide="trash-2" class="w-5 h-5 ml-2"></i>
                    حذف المنتج
                </button>
                <button type="submit" form="edit-product-form" id="save-product-changes-btn"
                    class="w-full p-3 bg-blue-600 text-white rounded-lg font-semibold hover:bg-blue-700 transition-colors flex items-center justify-center">
                    <i data-lucide="save" class="w-5 h-5 ml-2"></i>
                    حفظ التعديلات
                </button>
            </div>
        </div>
    </div>

    <!-- Add Product Modal -->
    <div id="add-product-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/50">
        <div id="add-product-modal-content" class="bg-white dark:bg-gray-800 rounded-xl shadow-xl w-full max-w-2xl max-h-[90vh] overflow-y-auto m-4 transform scale-95 opacity-0 transition-all duration-200">
            <div class="p-6 border-b dark:border-gray-700 flex justify-between items-center">
                <h2 class="text-xl font-bold text-gray-800 dark:text-white">إضافة منتج جديد</h2>
                <button id="close-add-product-modal" class="p-2 text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700">
                    <i data-lucide="x" class="w-6 h-6"></i>
                </button>
            </div>
            <form id="add-product-form" class="p-6 space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">اسم المنتج *</label>
                        <input type="text" name="name" required class="w-full p-3 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-800 dark:text-gray-200 focus:outline-none focus:ring-2 focus:ring-rose-400">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">SKU *</label>
                        <input type="text" name="sku" required class="w-full p-3 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-800 dark:text-gray-200 focus:outline-none focus:ring-2 focus:ring-rose-400">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">الوصف</label>
                    <textarea name="description" rows="3" class="w-full p-3 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-800 dark:text-gray-200 focus:outline-none focus:ring-2 focus:ring-rose-400"></textarea>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">السعر *</label>
                        <input type="number" name="price" step="0.01" required class="w-full p-3 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-800 dark:text-gray-200 focus:outline-none focus:ring-2 focus:ring-rose-400">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">سعر المصنع</label>
                        <input type="number" name="factory_price" step="0.01" class="w-full p-3 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-800 dark:text-gray-200 focus:outline-none focus:ring-2 focus:ring-rose-400">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">سعر البائع</label>
                        <input type="number" name="seller_price" step="0.01" class="w-full p-3 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-800 dark:text-gray-200 focus:outline-none focus:ring-2 focus:ring-rose-400">
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">الحد الأدنى للطلب (MOQ)</label>
                        <input type="number" name="moq" value="1" min="1" class="w-full p-3 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-800 dark:text-gray-200 focus:outline-none focus:ring-2 focus:ring-rose-400">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">المخزون *</label>
                        <input type="number" name="stock" value="0" min="0" required class="w-full p-3 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-800 dark:text-gray-200 focus:outline-none focus:ring-2 focus:ring-rose-400">
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">الفئة *</label>
                        <select name="category_id" required id="product-category-select" class="w-full p-3 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-800 dark:text-gray-200 focus:outline-none focus:ring-2 focus:ring-rose-400">
                            <option value="">اختر الفئة</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">البائع *</label>
                        <select name="seller_id" required id="product-seller-select" class="w-full p-3 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-800 dark:text-gray-200 focus:outline-none focus:ring-2 focus:ring-rose-400">
                            <option value="">اختر البائع</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">رابط الصورة</label>
                    <input type="url" name="image" placeholder="https://..." class="w-full p-3 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-800 dark:text-gray-200 focus:outline-none focus:ring-2 focus:ring-rose-400">
                </div>
                <div class="flex items-center gap-4">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="is_featured" class="w-5 h-5 rounded border-gray-300 text-rose-500 focus:ring-rose-400">
                        <span class="text-sm text-gray-700 dark:text-gray-300">منتج مميز</span>
                    </label>
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="is_bestseller" class="w-5 h-5 rounded border-gray-300 text-rose-500 focus:ring-rose-400">
                        <span class="text-sm text-gray-700 dark:text-gray-300">الأكثر مبيعاً</span>
                    </label>
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="is_age_restricted" class="w-5 h-5 rounded border-gray-300 text-rose-500 focus:ring-rose-400">
                        <span class="text-sm text-gray-700 dark:text-gray-300">مناسب لعمر 18+</span>
                    </label>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">خيارات الطلب</label>
                    <textarea name="order_options_input" rows="3" placeholder="Color: Red, Blue&#10;Size: S, M, L" class="w-full p-3 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-800 dark:text-gray-200 focus:outline-none focus:ring-2 focus:ring-rose-400 ltr text-left"></textarea>
                </div>
                
                <!-- Pricing Tiers Section -->
                <div class="border-t border-gray-200 dark:border-gray-700 pt-4 mt-4">
                    <div class="flex justify-between items-center mb-3">
                        <h3 class="text-lg font-semibold text-gray-800 dark:text-white">فئات التسعير (اختياري)</h3>
                        <button type="button" id="add-tier-btn" class="text-sm text-rose-500 hover:text-rose-600 flex items-center gap-1">
                            <i data-lucide="plus" class="w-4 h-4"></i>
                            إضافة فئة
                        </button>
                    </div>
                    <div id="pricing-tiers-container" class="space-y-3">
                        <!-- Dynamic tiers will be added here -->
                    </div>
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-2">يمكنك إضافة فئات تسعير مختلفة حسب الكمية (مثل: 100-500 وحدة، 501-1000 وحدة)</p>
                </div>
                
                <div id="add-product-success" class="hidden text-center p-3 bg-green-100 dark:bg-green-500/20 text-green-700 dark:text-green-300 rounded-lg">
                    تم إضافة المنتج بنجاح!
                </div>
                <div class="flex gap-3 pt-4">
                    <button type="button" id="cancel-add-product" class="flex-1 p-3 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 rounded-lg font-semibold hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors">إلغاء</button>
                    <button type="submit" class="flex-1 p-3 bg-[#174B3C] hover:bg-[#36715D] text-white rounded-lg font-semibold hover:opacity-90 transition-opacity flex items-center justify-center gap-2">
                        <i data-lucide="plus" class="w-5 h-5"></i>
                        إضافة المنتج
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div id="account-settings-modal"
        class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 items-center justify-center p-4">
        <div id="account-settings-modal-content"
            class="bg-white dark:bg-gray-800 rounded-xl shadow-2xl w-full max-w-lg p-6 transform scale-95 opacity-0">
            <div class="flex items-center justify-between mb-5">
                <div class="flex items-center gap-3">
                    <div class="w-11 h-11 rounded-xl bg-gradient-to-tr from-rose-400 to-orange-300 flex items-center justify-center text-white">
                        <i data-lucide="settings" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <h2 class="text-xl font-bold text-gray-800 dark:text-white">إعدادات الحساب</h2>
                        <p class="text-sm text-gray-500 dark:text-gray-400">تعديل بيانات تسجيل الدخول لهذا الحساب</p>
                    </div>
                </div>
                <button id="close-account-settings-modal" type="button"
                    class="p-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 text-gray-500 dark:text-gray-300">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <form id="account-settings-form" class="space-y-4">
                <div>
                    <label for="account-settings-name" class="block mb-2 text-sm font-semibold text-gray-700 dark:text-gray-200">الاسم</label>
                    <input id="account-settings-name" name="name" type="text" required
                        class="w-full p-3 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-800 dark:text-gray-200 focus:outline-none focus:ring-2 focus:ring-rose-400">
                </div>
                <div>
                    <label for="account-settings-email" class="block mb-2 text-sm font-semibold text-gray-700 dark:text-gray-200">البريد الإلكتروني</label>
                    <input id="account-settings-email" name="email" type="email" required
                        class="w-full p-3 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-800 dark:text-gray-200 focus:outline-none focus:ring-2 focus:ring-rose-400">
                </div>
                <div>
                    <label for="account-settings-current-password" class="block mb-2 text-sm font-semibold text-gray-700 dark:text-gray-200">كلمة المرور الحالية</label>
                    <input id="account-settings-current-password" name="current_password" type="password" autocomplete="current-password"
                        class="w-full p-3 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-800 dark:text-gray-200 focus:outline-none focus:ring-2 focus:ring-rose-400">
                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">مطلوبة عند تغيير البريد الإلكتروني أو كلمة المرور.</p>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="account-settings-password" class="block mb-2 text-sm font-semibold text-gray-700 dark:text-gray-200">كلمة مرور جديدة</label>
                        <input id="account-settings-password" name="password" type="password" autocomplete="new-password"
                            class="w-full p-3 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-800 dark:text-gray-200 focus:outline-none focus:ring-2 focus:ring-rose-400">
                    </div>
                    <div>
                        <label for="account-settings-password-confirmation" class="block mb-2 text-sm font-semibold text-gray-700 dark:text-gray-200">تأكيد كلمة المرور</label>
                        <input id="account-settings-password-confirmation" name="password_confirmation" type="password" autocomplete="new-password"
                            class="w-full p-3 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-800 dark:text-gray-200 focus:outline-none focus:ring-2 focus:ring-rose-400">
                    </div>
                </div>
                <p id="account-settings-error" class="hidden p-3 rounded-lg bg-red-100 dark:bg-red-500/10 text-red-700 dark:text-red-300 text-sm"></p>
                <p id="account-settings-success" class="hidden p-3 rounded-lg bg-green-100 dark:bg-green-500/10 text-green-700 dark:text-green-300 text-sm"></p>
                <div class="flex gap-3 pt-2">
                    <button type="button" id="cancel-account-settings"
                        class="flex-1 p-3 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 rounded-lg font-semibold hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors">إلغاء</button>
                    <button type="submit" id="save-account-settings"
                        class="flex-1 p-3 bg-[#174B3C] hover:bg-[#36715D] text-white rounded-lg font-semibold hover:opacity-90 transition-opacity flex items-center justify-center gap-2">
                        <i data-lucide="save" class="w-5 h-5"></i>
                        حفظ
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Initialize Lucide Icons
        lucide.createIcons();

        // --- Dark Mode Logic ---
        const darkModeToggle = document.getElementById('dark-mode-toggle');
        const html = document.documentElement;

        // Check for saved dark mode preference on page load
        if (localStorage.getItem('darkMode') === 'enabled') {
            html.classList.add('dark');
            darkModeToggle.checked = true;
        }

        // Add event listener to the toggle
        darkModeToggle.addEventListener('change', () => {
            if (darkModeToggle.checked) {
                html.classList.add('dark');
                localStorage.setItem('darkMode', 'enabled');
            } else {
                html.classList.remove('dark');
                localStorage.setItem('darkMode', 'disabled');
            }
        });

        // --- Page Switching Logic ---
        const navLinks = document.querySelectorAll('.nav-link');
        const pages = document.querySelectorAll('.page-content');
        const addExpenseFAB = document.getElementById('add-expense-fab');

        navLinks.forEach(link => {
            link.addEventListener('click', (e) => {
                e.preventDefault();

                const pageId = link.getAttribute('data-page');
                if (!canAccessPage(pageId)) return;

                // Update active link style
                navLinks.forEach(navLink => {
                    navLink.classList.remove('active', 'bg-gradient-to-r', 'from-rose-400', 'to-orange-300', 'text-white');
                    navLink.classList.add('text-gray-700', 'hover:bg-gray-200', 'dark:text-gray-200', 'dark:hover:bg-gray-700');
                });
                link.classList.add('active', 'bg-gradient-to-r', 'from-rose-400', 'to-orange-300', 'text-white');
                link.classList.remove('text-gray-700', 'hover:bg-gray-200', 'dark:text-gray-200', 'dark:hover:bg-gray-700');

                // Show the selected page and hide others
                pages.forEach(page => {
                    if (page.id === pageId) {
                        page.classList.remove('hidden');
                    } else {
                        page.classList.add('hidden');
                    }
                });
                // Show/Hide FAB based on page
                if (pageId === 'expenses-page') {
                    addExpenseFAB.classList.remove('hidden');
                    loadExpenses();
                } else {
                    addExpenseFAB.classList.add('hidden');
                }

                if (pageId === 'sales-page') {
                    loadSalesAnalytics();
                }

                if (pageId === 'commissions-page') {
                    loadCommissions();
                }

                if (pageId === 'orders-page') {
                    loadOrders();
                }

                if (pageId === 'withdrawal-requests-page') {
                    loadWithdrawals();
                }

                if (pageId === 'messages-page') {
                    loadAdminMessages();
                }

                if (pageId === 'categories-page') {
                    loadCategoriesPage();
                }

                if (pageId === 'currencies-page') {
                    loadCurrenciesPage();
                }

                if (pageId === 'debts-page') {
                    loadDebts();
                }

                if (pageId === 'card-generator-page') {
                    loadCardGenerator();
                }

                // Re-initialize icons, useful for new pages
                lucide.createIcons();
            });
        });

        // --- Live Search/Filter Logic ---
        const setupTableSearch = (inputId, tableBodyId) => {
            const searchInput = document.getElementById(inputId);
            if (!searchInput) return; // Guard clause if search input doesn't exist
            const tableBody = document.getElementById(tableBodyId);
            const tableRows = tableBody.getElementsByTagName('tr');

            searchInput.addEventListener('input', () => {
                const searchTerm = searchInput.value.toLowerCase().trim();

                for (let i = 0; i < tableRows.length; i++) {
                    const row = tableRows[i];
                    const rowText = row.textContent.toLowerCase();

                    if (rowText.includes(searchTerm)) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                }
            });
        };

        // --- Expense Modal Logic ---
        const expenseModal = document.getElementById('expense-modal');
        const expenseModalContent = document.getElementById('expense-modal-content');
        const closeExpenseModalBtn = document.getElementById('close-expense-modal');
        const expenseItems = document.querySelectorAll('.expense-item');

        const modalTitle = document.getElementById('modal-title');
        const modalDate = document.getElementById('modal-date');
        const modalAmount = document.getElementById('modal-amount');
        const modalCategory = document.getElementById('modal-category');
        const modalDetails = document.getElementById('modal-details');

        function openExpenseModal(data) {
            modalTitle.textContent = data.title;
            modalDate.textContent = data.date;
            modalAmount.textContent = data.amount;
            modalCategory.textContent = data.category;
            modalDetails.textContent = data.details;

            expenseModal.classList.remove('hidden');
            requestAnimationFrame(() => {
                expenseModalContent.style.transform = 'scale(1)';
                expenseModalContent.style.opacity = '1';
            });
        }

        function closeExpenseModal() {
            expenseModalContent.style.transform = 'scale(0.95)';
            expenseModalContent.style.opacity = '0';

            setTimeout(() => {
                expenseModal.classList.add('hidden');
            }, 200);
        }


        const expensesListContainer = document.querySelector('#expenses-page .space-y-4');
        if (expensesListContainer) {
            expensesListContainer.addEventListener('click', (e) => {
                const item = e.target.closest('.expense-item');
                if (item) {
                    const data = {
                        title: item.dataset.title,
                        date: item.dataset.date,
                        amount: item.dataset.amount,
                        category: item.dataset.category,
                        details: item.dataset.details,
                    };
                    openExpenseModal(data);
                }
            });
        }
        if (closeExpenseModalBtn) {
            closeExpenseModalBtn.addEventListener('click', closeExpenseModal);
        }
        if (expenseModal) {
            expenseModal.addEventListener('click', (e) => {
                if (e.target === expenseModal) {
                    closeExpenseModal();
                }
            });
        }
        // --- Add Expense Modal Logic ---
        const addExpenseModal = document.getElementById('add-expense-modal');
        const addExpenseModalContent = document.getElementById('add-expense-modal-content');
        const closeAddExpenseModalBtn = document.getElementById('close-add-expense-modal');
        const addExpenseForm = document.getElementById('add-expense-form');

        function openAddExpenseModal() {
            addExpenseModal.classList.remove('hidden');
            requestAnimationFrame(() => {
                addExpenseModalContent.style.transform = 'scale(1)';
                addExpenseModalContent.style.opacity = '1';
            });
            // Re-run createIcons to render the new icons in the modal
            lucide.createIcons();
        }

        function closeAddExpenseModal() {
            addExpenseModalContent.style.transform = 'scale(0.95)';
            addExpenseModalContent.style.opacity = '0';
            setTimeout(() => {
                addExpenseModal.classList.add('hidden');
            }, 200);
        }
        if (addExpenseFAB) {
            addExpenseFAB.addEventListener('click', openAddExpenseModal);
        }
        if (closeAddExpenseModalBtn) {
            closeAddExpenseModalBtn.addEventListener('click', closeAddExpenseModal);
        }
        if (addExpenseModal) {
            addExpenseModal.addEventListener('click', (e) => {
                if (e.target === addExpenseModal) {
                    closeAddExpenseModal();
                }
            });
        }

        if (addExpenseForm) {
            addExpenseForm.addEventListener('submit', async (e) => {
                e.preventDefault();

                const title = document.getElementById('expense-title').value;
                const amount = document.getElementById('expense-amount').value;
                const category = document.getElementById('expense-category').value;
                const details = document.getElementById('expense-details').value;

                try {
                    await adminRequest('/expenses', {
                        method: 'POST',
                        body: JSON.stringify({ title, amount, category, details }),
                    });

                    addExpenseForm.reset();
                    closeAddExpenseModal();
                    await loadExpenses();
                } catch (err) {
                    alert('فشل إضافة المصروف: ' + err.message);
                }
            });
        }

        // --- Delete Confirmation Modal Logic ---
        const deleteModal = document.getElementById('delete-confirm-modal');
        const deleteModalContent = document.getElementById('delete-confirm-modal-content');
        const confirmDeleteBtn = document.getElementById('confirm-delete-btn');
        const cancelDeleteBtn = document.getElementById('cancel-delete-btn');
        // const productTableBody = document.getElementById('product-table-body'); // Defined below

        let rowToDelete = null; // To store which row we're about to delete

        function openDeleteModal(row) {
            rowToDelete = row;
            deleteModal.classList.remove('hidden');
            requestAnimationFrame(() => {
                deleteModalContent.style.transform = 'scale(1)';
                deleteModalContent.style.opacity = '1';
            });
            // Render the alert icon
            lucide.createIcons();
        }

        function closeDeleteModal() {
            deleteModalContent.style.transform = 'scale(0.95)';
            deleteModalContent.style.opacity = '0';
            setTimeout(() => {
                deleteModal.classList.add('hidden');
                rowToDelete = null; // Clear the row
            }, 200);
        }
        if (confirmDeleteBtn) {
            // Event listener for the delete confirmation button
            confirmDeleteBtn.addEventListener('click', () => {
                if (rowToDelete) {
                    rowToDelete.remove(); // Remove the row from the table
                    closeEditProductModal(); // Close the edit modal if it's open
                }
                closeDeleteModal();
            });
        }

        if (cancelDeleteBtn) {
            // Listeners to close the modal
            cancelDeleteBtn.addEventListener('click', closeDeleteModal);
        }
        if (deleteModal) {
            deleteModal.addEventListener('click', (e) => {
                if (e.target === deleteModal) {
                    closeDeleteModal();
                }
            });
        }

        // --- Product Edit Modal Logic ---
        const editProductModal = document.getElementById('edit-product-modal');
        const editProductModalContent = document.getElementById('edit-product-modal-content');
        const closeEditProductModalBtn = document.getElementById('close-edit-product-modal');
        const editProductForm = document.getElementById('edit-product-form');
        const editSuccessMsg = document.getElementById('edit-product-success-msg');
        const deleteFromEditModalBtn = document.getElementById('delete-from-edit-modal-btn');
        const productTableBody = document.getElementById('product-table-body');
        const editProductId = document.getElementById('edit-product-id');
        let adminEditingProduct = null;
        let adminExistingImages = [];
        let adminHeroFromGallery = null;

        async function openEditProductModalById(id) {
            const [product, categories, sellers, factories] = await Promise.all([
                adminRequest(`/products/${id}`),
                adminRequest('/categories'),
                adminRequest('/sellers?per_page=100'),
                adminRequest('/factories?per_page=100'),
            ]);

            adminEditingProduct = product;
            adminExistingImages = product.images ? [...product.images] : [];
            adminHeroFromGallery = null;

            document.getElementById('edit-product-hidden-id').value = product.id;
            editProductId.textContent = `#${product.id}`;
            document.getElementById('edit-product-name').value = product.name || '';
            document.getElementById('edit-product-sku').value = product.sku || '';
            document.getElementById('edit-product-description').value = product.description || '';
            document.getElementById('edit-product-factory-price').value = product.factory_price || '';
            document.getElementById('edit-product-seller-price').value = product.seller_price || '';
            document.getElementById('edit-product-stock').value = product.stock ?? 0;
            document.getElementById('edit-product-moq').value = product.moq || 1;
            document.getElementById('edit-product-active').checked = !!product.is_active;
            document.getElementById('edit-product-age-restricted').checked = !!product.is_age_restricted;
            document.getElementById('edit-product-order-options').value = formatOrderOptionsInput(product.order_options || []);

            const categorySelect = document.getElementById('edit-product-category');
            categorySelect.innerHTML = categoryOptionsHtml(categories.data || categories, 'اختر الفئة');
            categorySelect.value = product.category_id || '';

            const sellerSelect = document.getElementById('edit-product-seller');
            sellerSelect.innerHTML = '<option value="">بدون بائع</option>' + (sellers.data || []).map(seller => `<option value="${seller.id}">${escapeHtml(seller.name)}</option>`).join('');
            sellerSelect.value = product.seller_id || '';

            const factorySelect = document.getElementById('edit-product-factory');
            factorySelect.innerHTML = '<option value="">بدون مصنع</option>' + (factories.data || []).map(factory => `<option value="${factory.id}">${escapeHtml(factory.name)}</option>`).join('');
            factorySelect.value = product.factory_id || '';

            const tiersContainer = document.getElementById('edit-pricing-tiers-container');
            tiersContainer.innerHTML = '';
            (product.all_pricing_tiers || []).forEach(tier => addAdminTierRow(tier));
            renderAdminImageManager();
            editSuccessMsg.classList.add('hidden');
            editProductModal.classList.remove('hidden');
            requestAnimationFrame(() => {
                editProductModalContent.style.transform = 'scale(1)';
                editProductModalContent.style.opacity = '1';
            });
            lucide.createIcons();
        }

        function closeEditProductModal() {
            if (editProductModal) { // Add check if element exists
                editProductModalContent.style.transform = 'scale(0.95)';
                editProductModalContent.style.opacity = '0';
                setTimeout(() => {
                    editProductModal.classList.add('hidden');
                    adminEditingProduct = null;
                }, 200);
            }
        }

        if (closeEditProductModalBtn) {
            closeEditProductModalBtn.addEventListener('click', closeEditProductModal);
        }
        if (editProductModal) {
            editProductModal.addEventListener('click', (e) => {
                if (e.target === editProductModal) {
                    closeEditProductModal();
                }
            });
        }

        if (editProductForm) {
            editProductForm.addEventListener('submit', async (e) => {
                e.preventDefault();
                if (!adminEditingProduct) return;

                let orderOptions = [];
                try {
                    orderOptions = parseOrderOptionsInput(document.getElementById('edit-product-order-options').value);
                } catch (error) {
                    alert('صيغة خيارات الطلب غير صحيحة');
                    return;
                }

                const formData = new FormData();
                const fields = {
                    name: document.getElementById('edit-product-name').value,
                    sku: document.getElementById('edit-product-sku').value,
                    category_id: document.getElementById('edit-product-category').value,
                    seller_id: document.getElementById('edit-product-seller').value,
                    factory_id: document.getElementById('edit-product-factory').value,
                    description: document.getElementById('edit-product-description').value,
                    factory_price: document.getElementById('edit-product-factory-price').value,
                    seller_price: document.getElementById('edit-product-seller-price').value,
                    price: document.getElementById('edit-product-seller-price').value || document.getElementById('edit-product-factory-price').value || 0,
                    stock: document.getElementById('edit-product-stock').value,
                    moq: document.getElementById('edit-product-moq').value,
                    is_active: document.getElementById('edit-product-active').checked ? 1 : 0,
                    is_age_restricted: document.getElementById('edit-product-age-restricted').checked ? 1 : 0,
                    existing_images: JSON.stringify(adminExistingImages),
                    order_options: JSON.stringify(orderOptions),
                    pricing_tiers: JSON.stringify(collectAdminTiers()),
                };

                Object.entries(fields).forEach(([key, value]) => formData.append(key, value ?? ''));
                if (adminHeroFromGallery) formData.append('hero_from_gallery', adminHeroFromGallery);
                const heroFile = document.getElementById('edit-product-hero-image').files[0];
                if (heroFile) formData.append('hero_image', heroFile);
                Array.from(document.getElementById('edit-product-gallery-images').files).forEach(file => formData.append('gallery_images[]', file));

                try {
                    await fetch(`${ADMIN_API_URL}/products/${adminEditingProduct.id}`, {
                        method: 'POST',
                        headers: {
                            Accept: 'application/json',
                            Authorization: `Bearer ${authToken}`,
                        },
                        body: formData,
                    }).then(async response => {
                        const data = await response.json();
                        if (!response.ok) throw new Error(data.message || 'Request failed');
                        return data;
                    });
                    editSuccessMsg.classList.remove('hidden');
                    await loadProducts();
                    closeEditProductModal();
                } catch (err) {
                    alert('فشل تعديل المنتج: ' + err.message);
                }
            });
        }

        if (deleteFromEditModalBtn) {
            deleteFromEditModalBtn.addEventListener('click', async () => {
                if (!adminEditingProduct) return;
                await deleteProduct(adminEditingProduct.id);
                closeEditProductModal();
            });
        }

        document.getElementById('edit-add-tier-btn')?.addEventListener('click', () => addAdminTierRow());

        document.getElementById('admin-product-image-manager')?.addEventListener('click', (e) => {
            const removeBtn = e.target.closest('.admin-remove-image-btn');
            const heroBtn = e.target.closest('.admin-make-hero-btn');

            if (removeBtn) {
                adminExistingImages = adminExistingImages.filter(image => image !== removeBtn.dataset.image);
                renderAdminImageManager();
            }

            if (heroBtn) {
                adminHeroFromGallery = heroBtn.dataset.image;
                renderAdminImageManager();
            }
        });

        function renderAdminImageManager() {
            const hero = adminHeroFromGallery || adminEditingProduct?.image;
            const images = [hero, ...adminExistingImages].filter(Boolean);
            const manager = document.getElementById('admin-product-image-manager');
            manager.innerHTML = images.length ? images.map((image, index) => `
                <div class="relative border border-gray-200 dark:border-gray-700 rounded-lg p-2">
                    <img src="${image}" class="w-full aspect-square object-cover rounded-md" alt="">
                    <div class="mt-2 flex gap-1 justify-between">
                        <span class="text-xs ${image === hero ? 'text-rose-500 font-bold' : 'text-gray-500'}">${image === hero ? 'Hero' : 'Gallery'}</span>
                        ${image !== hero ? `<button type="button" class="admin-make-hero-btn text-xs text-blue-600" data-image="${image}">Hero</button>` : ''}
                        ${index > 0 ? `<button type="button" class="admin-remove-image-btn text-xs text-red-600" data-image="${image}">حذف</button>` : ''}
                    </div>
                </div>
            `).join('') : '<p class="text-sm text-gray-500">لا توجد صور محفوظة بعد</p>';
        }

        function addAdminTierRow(tier = {}) {
            const row = document.createElement('div');
            row.className = 'admin-tier-row grid grid-cols-1 md:grid-cols-6 gap-3 items-end p-3 bg-[#174B3C] text-white/50 rounded-lg';
            row.innerHTML = `
                <label class="text-xs text-gray-600 dark:text-gray-300 md:col-span-2">الاسم<input value="${tier.tier_label || ''}" class="admin-tier-label mt-1 w-full p-2 border rounded-lg bg-white dark:bg-gray-700 dark:border-gray-600 text-gray-800 dark:text-gray-200"></label>
                <label class="text-xs text-gray-600 dark:text-gray-300">من<input type="number" min="1" value="${tier.min_qty || ''}" class="admin-tier-min mt-1 w-full p-2 border rounded-lg bg-white dark:bg-gray-700 dark:border-gray-600 text-gray-800 dark:text-gray-200"></label>
                <label class="text-xs text-gray-600 dark:text-gray-300">إلى<input type="number" min="1" value="${tier.max_qty || ''}" class="admin-tier-max mt-1 w-full p-2 border rounded-lg bg-white dark:bg-gray-700 dark:border-gray-600 text-gray-800 dark:text-gray-200"></label>
                <label class="text-xs text-gray-600 dark:text-gray-300">مصنع USD<input type="number" step="0.01" min="0" value="${tier.factory_price_usd || ''}" class="admin-tier-factory mt-1 w-full p-2 border rounded-lg bg-white dark:bg-gray-700 dark:border-gray-600 text-gray-800 dark:text-gray-200"></label>
                <div class="flex items-end gap-2">
                    <label class="text-xs text-gray-600 dark:text-gray-300 flex-1">بائع USD<input type="number" step="0.01" min="0" value="${tier.seller_price_usd || ''}" class="admin-tier-seller mt-1 w-full p-2 border rounded-lg bg-white dark:bg-gray-700 dark:border-gray-600 text-gray-800 dark:text-gray-200"></label>
                    <button type="button" onclick="this.closest('.admin-tier-row').remove()" class="p-2 text-red-500 hover:text-red-700"><i data-lucide="trash-2" class="w-4 h-4"></i></button>
                </div>`;
            document.getElementById('edit-pricing-tiers-container').appendChild(row);
            lucide.createIcons();
        }

        function collectAdminTiers() {
            return Array.from(document.querySelectorAll('.admin-tier-row')).map(row => ({
                tier_label: row.querySelector('.admin-tier-label').value || 'Tier',
                min_qty: Number(row.querySelector('.admin-tier-min').value || 1),
                max_qty: row.querySelector('.admin-tier-max').value ? Number(row.querySelector('.admin-tier-max').value) : null,
                factory_price_usd: row.querySelector('.admin-tier-factory').value || null,
                seller_price_usd: row.querySelector('.admin-tier-seller').value || null,
            }));
        }
        // --- Supplier Modal Logic ---
        const supplierModal = document.getElementById('supplier-modal');
        const supplierModalContent = document.getElementById('supplier-modal-content');
        const closeSupplierModalBtn = document.getElementById('close-supplier-modal');
        const supplierEditForm = document.getElementById('supplier-edit-form');
        const deleteSupplierBtn = document.getElementById('delete-supplier-btn');
        const factoriesTableBody = document.getElementById('factories-table-body');
        const sellersTableBody = document.getElementById('sellers-table-body');

        // Modal elements
        const modalIcon = document.getElementById('supplier-modal-icon');
        const modalIconBg = document.getElementById('supplier-modal-icon-bg');
        const modalName = document.getElementById('supplier-modal-name');
        const modalType = document.getElementById('supplier-modal-type');
        const modalId = document.getElementById('supplier-modal-id');
        const modalRecordType = document.getElementById('supplier-modal-record-type');
        const modalNameInput = document.getElementById('supplier-modal-name-input');
        const modalEmailInput = document.getElementById('supplier-modal-email-input');
        const modalPhone = document.getElementById('supplier-modal-phone');
        const modalOnlinePayment = document.getElementById('supplier-modal-online-payment');
        const modalCommission = document.getElementById('supplier-modal-commission');
        const modalActive = document.getElementById('supplier-modal-active');
        const modalDescription = document.getElementById('supplier-modal-description');
        const modalAddress = document.getElementById('supplier-modal-address');
        const modalBankName = document.getElementById('supplier-modal-bank-name');
        const modalBankAccount = document.getElementById('supplier-modal-bank-account');
        const modalBankIban = document.getElementById('supplier-modal-bank-iban');

        // Tabs
        const tabButtons = document.querySelectorAll('.supplier-tab-btn');
        const tabContents = document.querySelectorAll('.supplier-tab-content');

        const copyBtn = document.getElementById('copy-details-btn');
        const copyBtnText = document.getElementById('copy-btn-text');
        const copyTextarea = document.getElementById('copy-bank-details');
        const copyToast = document.getElementById('copy-toast');


        function openSupplierModal(row) {
            const data = row.dataset;

            // 1. Populate Header
            modalName.textContent = data.name;
            modalType.textContent = data.type;
            modalId.value = data.id;
            modalRecordType.value = data.type === 'مصنع' ? 'factory' : 'seller';
            if (data.type === 'مصنع') {
                modalIcon.outerHTML = '<i id="supplier-modal-icon" data-lucide="building-2" class="w-6 h-6 text-white"></i>';
                modalIconBg.className = "bg-gradient-to-tr from-blue-400 to-cyan-300 p-3 rounded-xl ml-4";
            } else { // بائع
                modalIcon.outerHTML = '<i id="supplier-modal-icon" data-lucide="store" class="w-6 h-6 text-white"></i>';
                modalIconBg.className = "bg-gradient-to-tr from-green-400 to-lime-300 p-3 rounded-xl ml-4";
            }

            // 2. Populate Details Tab
            modalNameInput.value = data.name || '';
            modalEmailInput.value = data.email || '';
            modalPhone.value = data.phone || '';
            modalOnlinePayment.value = data.onlinePayment || data.phone || '';
            modalCommission.value = (data.commission || '').replace('%', '');
            modalActive.checked = data.isActive !== '0' && data.isActive !== 'false';
            modalDescription.value = data.description || '';
            modalAddress.value = data.address || '';
            modalBankName.value = data.bankName || '';
            modalBankAccount.value = data.bankAccount || '';
            modalBankIban.value = data.bankIban || '';

            // Reset tabs and form
            resetSupplierModalTabs();

            // 3. Open Modal
            supplierModal.classList.remove('hidden');
            requestAnimationFrame(() => {
                supplierModalContent.style.transform = 'scale(1)';
                supplierModalContent.style.opacity = '1';
            });
            lucide.createIcons(); // Render all new icons
        }

        function closeSupplierModal() {
            supplierModalContent.style.transform = 'scale(0.95)';
            supplierModalContent.style.opacity = '0';
            setTimeout(() => {
                supplierModal.classList.add('hidden');
            }, 200);
        }

        function resetSupplierModalTabs() {
            // Reset tabs
            tabButtons.forEach(btn => {
                if (btn.dataset.tab === 'supplier-details') {
                    btn.classList.add('active-tab', 'text-rose-500', 'border-rose-500');
                    btn.classList.remove('text-gray-500', 'hover:text-gray-700', 'dark:text-gray-400', 'dark:hover:text-gray-200', 'border-transparent', 'hover:border-gray-300', 'dark:hover:border-gray-600');
                } else {
                    btn.classList.remove('active-tab', 'text-rose-500', 'border-rose-500');
                    btn.classList.add('text-gray-500', 'hover:text-gray-700', 'dark:text-gray-400', 'dark:hover:text-gray-200', 'border-transparent', 'hover:border-gray-300', 'dark:hover:border-gray-600');
                }
            });
            tabContents.forEach(content => {
                if (content.id === 'supplier-details') {
                    content.classList.remove('hidden');
                } else {
                    content.classList.add('hidden');
                }
            });

            copyBtnText.textContent = "نسخ التفاصيل";
        }

        // --- Event Listeners for Supplier Modal ---

        if (factoriesTableBody) {
            // Open modal on row click
            factoriesTableBody.addEventListener('click', (e) => {
                const row = e.target.closest('.supplier-row');
                if (row) openSupplierModal(row);
            });
        }
        if (sellersTableBody) {
            sellersTableBody.addEventListener('click', (e) => {
                const row = e.target.closest('.supplier-row');
                if (row) openSupplierModal(row);
            });
        }

        if (closeSupplierModalBtn) {
            // Close modal
            closeSupplierModalBtn.addEventListener('click', closeSupplierModal);
        }
        if (supplierModal) {
            supplierModal.addEventListener('click', (e) => {
                if (e.target === supplierModal) closeSupplierModal();
            });
        }

        // Tab switching
        tabButtons.forEach(button => {
            button.addEventListener('click', () => {
                const tabId = button.dataset.tab;

                // Update button styles
                tabButtons.forEach(btn => {
                    btn.classList.remove('active-tab', 'text-rose-500', 'border-rose-500');
                    btn.classList.add('text-gray-500', 'hover:text-gray-700', 'dark:text-gray-400', 'dark:hover:text-gray-200', 'border-transparent', 'hover:border-gray-300', 'dark:hover:border-gray-600');
                });
                button.classList.add('active-tab', 'text-rose-500', 'border-rose-500');
                button.classList.remove('text-gray-500', 'hover:text-gray-700', 'dark:text-gray-400', 'dark:hover:text-gray-200', 'border-transparent', 'hover:border-gray-300', 'dark:hover:border-gray-600');

                // Show/hide content
                tabContents.forEach(content => {
                    if (content.id === tabId) {
                        content.classList.remove('hidden');
                    } else {
                        content.classList.add('hidden');
                    }
                });
            });
        });

        if (copyBtn) {
            // Copy bank details
            copyBtn.addEventListener('click', () => {
                const detailsToCopy = `اسم البنك: ${modalBankName.value}\nرقم الحساب: ${modalBankAccount.value}\nIBAN: ${modalBankIban.value}`;

                // Use the hidden textarea to copy
                copyTextarea.value = detailsToCopy;
                copyTextarea.select();
                copyTextarea.setSelectionRange(0, 99999); // For mobile

                try {
                    document.execCommand('copy');
                    copyBtnText.textContent = "تم النسخ!";

                    // Show toast
                    copyToast.classList.remove('hidden');
                    setTimeout(() => {
                        copyToast.classList.add('hidden');
                        copyBtnText.textContent = "نسخ التفاصيل";
                    }, 2000);

                } catch (err) {
                    console.error('Failed to copy text: ', err);
                    copyBtnText.textContent = "فشل النسخ";
                }

                // Deselect
                window.getSelection().removeAllRanges();
            });
        }

        if (supplierEditForm) {
            supplierEditForm.addEventListener('submit', async (e) => {
                e.preventDefault();

                const id = modalId.value;
                const isFactory = modalRecordType.value === 'factory';
                const endpoint = isFactory ? `/factories/${id}` : `/sellers/${id}`;
                const onlinePaymentPayload = isFactory
                    ? { online_payment: modalOnlinePayment.value || modalPhone.value }
                    : { online_payments: modalOnlinePayment.value || modalPhone.value };

                try {
                    await adminRequest(endpoint, {
                        method: 'PUT',
                        body: JSON.stringify({
                            name: modalNameInput.value,
                            email: modalEmailInput.value,
                            phone: modalPhone.value,
                            address: modalAddress.value,
                            description: modalDescription.value,
                            is_active: modalActive.checked,
                            cut_percentage: parseFloat(modalCommission.value) || 0,
                            bank_name: modalBankName.value,
                            bank_account: modalBankAccount.value,
                            bank_iban: modalBankIban.value,
                            ...onlinePaymentPayload,
                        }),
                    });

                    closeSupplierModal();
                    await loadSuppliers();
                } catch (err) {
                    alert('فشل حفظ التعديلات: ' + err.message);
                }
            });
        }

        if (deleteSupplierBtn) {
            deleteSupplierBtn.addEventListener('click', async () => {
                const id = modalId.value;
                const isFactory = modalRecordType.value === 'factory';
                const label = isFactory ? 'المصنع' : 'البائع';
                if (!id || !confirm(`هل أنت متأكد من حذف ${label}؟`)) return;

                try {
                    await adminRequest(isFactory ? `/factories/${id}` : `/sellers/${id}`, { method: 'DELETE' });
                    closeSupplierModal();
                    await loadSuppliers();
                } catch (err) {
                    alert('فشل الحذف: ' + err.message);
                }
            });
        }
        // --- Redirect Order Modal Logic ---
        const redirectModal = document.getElementById('redirect-order-modal');
        const redirectModalContent = document.getElementById('redirect-order-modal-content');
        const closeRedirectModalBtn = document.getElementById('close-redirect-modal');
        const orderTableBody = document.getElementById('order-table-body');
        const confirmRedirectBtn = document.getElementById('confirm-redirect-btn');
        const redirectSuccessMsg = document.getElementById('redirect-success-msg');

        // Modal fields
        const redirectOrderId = document.getElementById('redirect-order-id');
        const redirectSupplierName = document.getElementById('redirect-supplier-name');
        const redirectCustomerName = document.getElementById('redirect-customer-name');
        const redirectCustomerPhone = document.getElementById('redirect-customer-phone');
        const redirectCustomerAddress = document.getElementById('redirect-customer-address');

        function openRedirectModal(row) {
            const data = row.dataset;

            // 1. Populate modal
            redirectOrderId.textContent = `(الطلب ${data.orderId})`;
            redirectSupplierName.textContent = data.supplierName;
            redirectCustomerName.textContent = data.customerName;
            redirectCustomerPhone.textContent = data.customerPhone;
            redirectCustomerAddress.textContent = data.customerAddress;

            // 2. Reset success message
            redirectSuccessMsg.classList.add('hidden');
            confirmRedirectBtn.classList.remove('hidden');

            // 3. Open modal
            redirectModal.classList.remove('hidden');
            requestAnimationFrame(() => {
                redirectModalContent.style.transform = 'scale(1)';
                redirectModalContent.style.opacity = '1';
            });
            lucide.createIcons();
        }

        function closeRedirectModal() {
            redirectModalContent.style.transform = 'scale(0.95)';
            redirectModalContent.style.opacity = '0';
            setTimeout(() => {
                redirectModal.classList.add('hidden');
            }, 200);
        }

        // --- Event Listeners for Redirect Modal ---

        if (orderTableBody) {
            // Open modal on row click
            orderTableBody.addEventListener('click', (e) => {
                const row = e.target.closest('.order-row'); // Only clickable if it has this class
                if (row) {
                    openRedirectModal(row);
                }
            });
        }

        if (closeRedirectModalBtn) {
            // Close modal
            closeRedirectModalBtn.addEventListener('click', closeRedirectModal);
        }
        if (redirectModal) {
            redirectModal.addEventListener('click', (e) => {
                if (e.target === redirectModal) {
                    closeRedirectModal();
                }
            });
        }

        if (confirmRedirectBtn) {
            // Confirm redirect
            confirmRedirectBtn.addEventListener('click', () => {
                console.log(`Simulating redirect for ${redirectOrderId.textContent} to ${redirectSupplierName.textContent}`);

                // Show success message, hide button
                redirectSuccessMsg.classList.remove('hidden');
                confirmRedirectBtn.classList.add('hidden');

                // Close modal after 2 seconds
                setTimeout(() => {
                    closeRedirectModal();
                }, 2000);
            });
        }

        // Initialize search for all relevant tables
        setupTableSearch('customer-search', 'customer-table-body');
        setupTableSearch('factories-search', 'factories-table-body');
        setupTableSearch('sellers-search', 'sellers-table-body');
        setupTableSearch('product-search', 'product-table-body');
        setupTableSearch('order-search', 'order-table-body');
        setupTableSearch('ads-search', 'ads-table-body');
        setupTableSearch('shipping-search', 'shipping-table-body');

        document.getElementById('open-category-modal-btn')?.addEventListener('click', openCategoryModal);
        document.getElementById('close-category-modal')?.addEventListener('click', closeCategoryModal);
        document.getElementById('category-modal')?.addEventListener('click', event => {
            if (event.target.id === 'category-modal') closeCategoryModal();
        });
        document.getElementById('category-form')?.addEventListener('submit', saveCategory);
        document.getElementById('category-icon-image')?.addEventListener('change', event => {
            const file = event.target.files[0];
            const preview = document.getElementById('category-icon-preview');
            if (!file || !preview) return;
            preview.src = URL.createObjectURL(file);
            preview.classList.remove('hidden');
        });
        document.getElementById('category-table-body')?.addEventListener('click', event => {
            const editButton = event.target.closest('.edit-category-btn');
            if (editButton) {
                event.stopPropagation();
                openEditCategoryModal(editButton.dataset.id);
                return;
            }

            const row = event.target.closest('.category-row');
            if (row) selectCategory(row.dataset.id);
        });
        document.getElementById('category-search')?.addEventListener('input', event => {
            clearTimeout(categoryState.searchTimer);
            categoryState.searchTimer = setTimeout(() => loadCategoriesPage(event.target.value.trim()), 250);
        });
        document.getElementById('category-product-search')?.addEventListener('input', event => {
            clearTimeout(categoryState.productSearchTimer);
            categoryState.productSearch = event.target.value.trim();
            categoryState.productSearchTimer = setTimeout(loadCategoryProducts, 250);
        });

        document.getElementById('open-currency-modal-btn')?.addEventListener('click', openCurrencyModal);
        document.getElementById('close-currency-modal')?.addEventListener('click', closeCurrencyModal);
        document.getElementById('currency-modal')?.addEventListener('click', event => {
            if (event.target.id === 'currency-modal') closeCurrencyModal();
        });
        document.getElementById('currency-form')?.addEventListener('submit', saveCurrency);
        document.getElementById('currency-flag-image')?.addEventListener('change', event => {
            const file = event.target.files[0];
            if (!file) return;
            setCurrencyPreview(URL.createObjectURL(file));
        });
        document.getElementById('currency-table-body')?.addEventListener('click', event => {
            const editButton = event.target.closest('.edit-currency-btn');
            if (editButton) openEditCurrencyModal(editButton.dataset.id);
        });
        document.getElementById('currency-search')?.addEventListener('input', event => {
            clearTimeout(currencyState.searchTimer);
            currencyState.searchTimer = setTimeout(() => loadCurrenciesPage(event.target.value.trim()), 250);
        });



        const giftCardModal = document.getElementById('gift-card-modal');
        const giftCardModalContent = document.getElementById('gift-card-modal-content');
        const closeGiftCardModalBtn = document.getElementById('close-gift-card-modal');
        const customerTableBody = document.getElementById('customer-table-body');
        const giftCustomerName = document.getElementById('gift-customer-name');
        const giftCardOptionsContainer = document.getElementById('gift-card-options');
        const giftCardOptions = document.querySelectorAll('.gift-card-option');
        const confirmGiftSendBtn = document.getElementById('confirm-gift-send-btn');
        const giftSuccessMsg = document.getElementById('gift-success-msg');

        let selectedGiftClass = null;
        let customerToGift = null;

        function openGiftCardModal(customerName, customerId) {
            // 1. Set customer info
            customerToGift = customerId;
            giftCustomerName.textContent = `إلى: ${customerName}`;

            // 2. Reset modal state
            giftSuccessMsg.classList.add('hidden');
            confirmGiftSendBtn.classList.remove('hidden');
            confirmGiftSendBtn.disabled = true;
            confirmGiftSendBtn.classList.add('opacity-50', 'cursor-not-allowed');
            selectedGiftClass = null;
            giftCardOptions.forEach(opt => opt.classList.remove('selected'));

            // 3. Open modal
            giftCardModal.classList.remove('hidden');
            requestAnimationFrame(() => {
                giftCardModalContent.style.transform = 'scale(1)';
                giftCardModalContent.style.opacity = '1';
            });
            lucide.createIcons(); // Renders the new icons
        }

        function closeGiftCardModal() {
            giftCardModalContent.style.transform = 'scale(0.95)';
            giftCardModalContent.style.opacity = '0';
            setTimeout(() => {
                giftCardModal.classList.add('hidden');
                customerToGift = null;
            }, 200);
        }

        // --- Event Listeners for Gift Card Modal ---

        if (customerTableBody) {
            // Open modal on row button click
            customerTableBody.addEventListener('click', (e) => {
                const giftButton = e.target.closest('.send-gift-card-btn');
                if (giftButton) {
                    const row = giftButton.closest('tr');
                    const customerName = row.cells[1].textContent; // Get name from 2nd cell
                    const customerId = row.cells[0].textContent; // Get ID from 1st cell
                    openGiftCardModal(customerName, customerId);
                }
            });
        }

        if (closeGiftCardModalBtn) {
            // Close modal
            closeGiftCardModalBtn.addEventListener('click', closeGiftCardModal);
        }
        if (giftCardModal) {
            giftCardModal.addEventListener('click', (e) => {
                if (e.target === giftCardModal) {
                    closeGiftCardModal();
                }
            });
        }

        if (giftCardOptionsContainer) {
            // Handle card class selection
            giftCardOptionsContainer.addEventListener('click', (e) => {
                const selectedOption = e.target.closest('.gift-card-option');
                if (!selectedOption) return;

                // Remove 'selected' from all
                giftCardOptions.forEach(opt => opt.classList.remove('selected'));

                // Add 'selected' to the clicked one
                selectedOption.classList.add('selected');
                selectedGiftClass = selectedOption.dataset.class;

                // Enable send button
                confirmGiftSendBtn.disabled = false;
                confirmGiftSendBtn.classList.remove('opacity-50', 'cursor-not-allowed');
            });
        }

        if (confirmGiftSendBtn) {
            // Handle confirm send
            confirmGiftSendBtn.addEventListener('click', () => {
                if (!selectedGiftClass || !customerToGift) return;

                console.log(`Simulating sending a ${selectedGiftClass} gift card to customer ${customerToGift}`);

                // Show success message, hide button
                giftSuccessMsg.classList.remove('hidden');
                confirmGiftSendBtn.classList.add('hidden');

                // Close modal after 2 seconds
                setTimeout(() => {
                    closeGiftCardModal();
                }, 2000);
            });
        }

        setupTableSearch('customer-search', 'customer-table-body');
        setupTableSearch('factories-search', 'factories-table-body');
        setupTableSearch('sellers-search', 'sellers-table-body');
        setupTableSearch('product-search', 'product-table-body');
        setupTableSearch('order-search', 'order-table-body');
        setupTableSearch('ads-search', 'ads-table-body');
        setupTableSearch('shipping-search', 'shipping-table-body');
        setupTableSearch('debt-search', 'debt-table-body');
        setupTableSearch('user-search', 'user-table-body');

        const notificationModal = document.getElementById('notification-modal');
        const notificationModalContent = document.getElementById('notification-modal-content');
        const openNotificationBtn = document.getElementById('open-notification-modal-btn');
        const closeNotificationModalBtn = document.getElementById('close-notification-modal');
        const notificationForm = document.getElementById('send-notification-form');
        const confirmNotificationBtn = document.getElementById('confirm-notification-btn');
        const notificationSuccessMsg = document.getElementById('notification-success-msg');

        function openNotificationModal() {
            // 1. Reset form
            notificationForm.reset();
            notificationSuccessMsg.classList.add('hidden');
            confirmNotificationBtn.classList.remove('hidden');

            // 2. Open modal
            notificationModal.classList.remove('hidden');
            requestAnimationFrame(() => {
                notificationModalContent.style.transform = 'scale(1)';
                notificationModalContent.style.opacity = '1';
            });
            lucide.createIcons();
        }

        function closeNotificationModal() {
            notificationModalContent.style.transform = 'scale(0.95)';
            notificationModalContent.style.opacity = '0';
            setTimeout(() => {
                notificationModal.classList.add('hidden');
            }, 200);
        }

        // --- Event Listeners for Notification Modal ---

        // Open modal
        if (openNotificationBtn) { // Check if button exists
            openNotificationBtn.addEventListener('click', openNotificationModal);
        }

        if (closeNotificationModalBtn) {
            // Close modal
            closeNotificationModalBtn.addEventListener('click', closeNotificationModal);
        }
        if (notificationModal) {
            notificationModal.addEventListener('click', (e) => {
                if (e.target === notificationModal) {
                    closeNotificationModal();
                }
            });
        }

        if (notificationForm) {
            notificationForm.addEventListener('submit', async (e) => {
                e.preventDefault();
                const title = document.getElementById('notification-title').value;
                const message = document.getElementById('notification-message').value;
                if (!title || !message) return;

                confirmNotificationBtn.disabled = true;
                confirmNotificationBtn.textContent = 'جاري الإرسال...';

                try {
                    const res = await adminRequest('/notifications/broadcast', {
                        method: 'POST',
                        body: JSON.stringify({ title, message }),
                    });
                    notificationSuccessMsg.textContent = res.message || 'تم الإرسال بنجاح';
                    notificationSuccessMsg.classList.remove('hidden');
                    confirmNotificationBtn.classList.add('hidden');
                    setTimeout(() => closeNotificationModal(), 2000);
                } catch (err) {
                    alert('فشل الإرسال: ' + err.message);
                } finally {
                    confirmNotificationBtn.disabled = false;
                    confirmNotificationBtn.textContent = 'إرسال';
                }
            });
        }

        const addSupplierModal = document.getElementById('add-supplier-modal');
        const addSupplierModalContent = document.getElementById('add-supplier-modal-content');
        const openAddSupplierBtn = document.getElementById('open-add-supplier-modal-btn');
        const closeAddSupplierModalBtn = document.getElementById('close-add-supplier-modal');
        const addSupplierForm = document.getElementById('add-supplier-form');
        const confirmAddSupplierBtn = document.getElementById('confirm-add-supplier-btn');
        const addSupplierSuccessMsg = document.getElementById('add-supplier-success-msg');
        const onlinePaymentSamePhone = document.getElementById('online-payment-same-phone');
        const onlinePaymentWrapper = document.getElementById('online-payment-wrapper');
        const onlinePaymentInput = document.getElementById('supplier-online-payment');

        // The tables to add to
        const factoriesTableBodyForAdd = document.getElementById('factories-table-body');
        const sellersTableBodyForAdd = document.getElementById('sellers-table-body');

        function openAddSupplierModal() {
            // 1. Reset form
            addSupplierForm.reset();
            if (onlinePaymentSamePhone) onlinePaymentSamePhone.checked = true;
            if (onlinePaymentWrapper) onlinePaymentWrapper.classList.add('hidden');
            if (onlinePaymentInput) onlinePaymentInput.required = false;
            addSupplierSuccessMsg.classList.add('hidden');
            confirmAddSupplierBtn.classList.remove('hidden');

            // 2. Open modal
            addSupplierModal.classList.remove('hidden');
            requestAnimationFrame(() => {
                addSupplierModalContent.style.transform = 'scale(1)';
                addSupplierModalContent.style.opacity = '1';
            });
            lucide.createIcons();
        }

        function closeAddSupplierModal() {
            addSupplierModalContent.style.transform = 'scale(0.95)';
            addSupplierModalContent.style.opacity = '0';
            setTimeout(() => {
                addSupplierModal.classList.add('hidden');
            }, 200);
        }

        // --- Event Listeners for Add Supplier Modal ---

        if (onlinePaymentSamePhone && onlinePaymentWrapper && onlinePaymentInput) {
            onlinePaymentSamePhone.addEventListener('change', () => {
                onlinePaymentWrapper.classList.toggle('hidden', onlinePaymentSamePhone.checked);
                onlinePaymentInput.required = !onlinePaymentSamePhone.checked;
                if (onlinePaymentSamePhone.checked) {
                    onlinePaymentInput.value = '';
                }
            });
        }

        // Open modal
        if (openAddSupplierBtn) {
            openAddSupplierBtn.addEventListener('click', openAddSupplierModal);
        }

        if (closeAddSupplierModalBtn) {
            // Close modal
            closeAddSupplierModalBtn.addEventListener('click', closeAddSupplierModal);
        }
        if (addSupplierModal) {
            addSupplierModal.addEventListener('click', (e) => {
                if (e.target === addSupplierModal) {
                    closeAddSupplierModal();
                }
            });
        }

        if (addSupplierForm) {
            // Handle form submit
            addSupplierForm.addEventListener('submit', async (e) => {
                e.preventDefault();

                // 1. Get all values from form
                const type = addSupplierForm.querySelector('input[name="supplier-type"]:checked').value;
                const name = document.getElementById('supplier-name').value;
                const email = document.getElementById('supplier-email').value;
                const password = document.getElementById('supplier-password').value;
                const phone = document.getElementById('supplier-phone').value;
                const address = document.getElementById('supplier-address').value;
                const commission = document.getElementById('supplier-commission').value;
                const bankName = document.getElementById('supplier-bank-name').value;
                const bankAccount = document.getElementById('supplier-bank-account').value;
                const bankIban = document.getElementById('supplier-bank-iban').value;
                const onlinePayment = onlinePaymentSamePhone?.checked ? phone : onlinePaymentInput?.value;

                try {
                    const endpoint = type === 'مصنع' ? '/factories' : '/sellers';
                    const onlinePaymentPayload = type === 'مصنع'
                        ? { online_payment: onlinePayment }
                        : { online_payments: onlinePayment };

                    await adminRequest(endpoint, {
                        method: 'POST',
                        body: JSON.stringify({
                            name: name,
                            email: email,
                            password: password,
                            phone: phone,
                            address: address,
                            cut_percentage: parseFloat(commission) || 0,
                            bank_name: bankName,
                            bank_account: bankAccount,
                            bank_iban: bankIban,
                            ...onlinePaymentPayload,
                        }),
                    });

                    // 5. Show success message, hide button
                    addSupplierSuccessMsg.classList.remove('hidden');
                    confirmAddSupplierBtn.classList.add('hidden');

                    // 6. Reload sellers and factories from API
                    setTimeout(() => {
                        closeAddSupplierModal();
                        loadSuppliers();
                    }, 1500);
                } catch (err) {
                    alert('فشل الإضافة: ' + err.message);
                }
            });
        }
        // --- START: New JS for Add User Modal ---
        const addUserModal = document.getElementById('add-user-modal');
        const addUserModalContent = document.getElementById('add-user-modal-content');
        const openAddUserBtn = document.getElementById('open-add-user-modal-btn');
        const closeAddUserModalBtn = document.getElementById('close-add-user-modal');
        const addUserForm = document.getElementById('add-user-form');
        const confirmAddUserBtn = document.getElementById('confirm-add-user-btn');
        const addUserSuccessMsg = document.getElementById('add-user-success-msg');
        const userTableBody = document.getElementById('user-table-body');

        function openAddUserModal(employee = null) {
            addUserForm.reset();
            document.getElementById('employee-id').value = employee?.id || '';
            document.getElementById('user-username').value = employee?.name || '';
            document.getElementById('user-email').value = employee?.email || '';
            document.getElementById('user-password').required = !employee;
            document.getElementById('user-password').placeholder = employee ? 'اتركها فارغة بدون تغيير' : '6 أحرف على الأقل';
            document.getElementById('user-is-active').checked = employee?.is_active ?? true;
            document.querySelectorAll('input[name="user-permission"]').forEach(input => {
                input.checked = (employee?.permissions || []).includes(input.dataset.page);
            });
            addUserSuccessMsg.classList.add('hidden');
            confirmAddUserBtn.classList.remove('hidden');
            confirmAddUserBtn.querySelector('span')?.remove();
            confirmAddUserBtn.innerHTML = `<i data-lucide="${employee ? 'save' : 'plus'}" class="w-5 h-5 ml-2"></i>${employee ? 'حفظ الموظف' : 'إضافة الموظف'}`;

            addUserModal.classList.remove('hidden');
            requestAnimationFrame(() => {
                addUserModalContent.style.transform = 'scale(1)';
                addUserModalContent.style.opacity = '1';
            });
            lucide.createIcons();
        }

        function closeAddUserModal() {
            addUserModalContent.style.transform = 'scale(0.95)';
            addUserModalContent.style.opacity = '0';
            setTimeout(() => {
                addUserModal.classList.add('hidden');
            }, 200);
        }

        // --- Event Listeners for Add User Modal ---

        // Open modal
        if (openAddUserBtn) {
            openAddUserBtn.addEventListener('click', openAddUserModal);
        }

        if (closeAddUserModalBtn) {
            // Close modal
            closeAddUserModalBtn.addEventListener('click', closeAddUserModal);
        }
        if (addUserModal) {
            addUserModal.addEventListener('click', (e) => {
                if (e.target === addUserModal) {
                    closeAddUserModal();
                }
            });
        }

        if (addUserForm) {
            // Handle form submit
            addUserForm.addEventListener('submit', async (e) => {
                e.preventDefault();

                const employeeId = document.getElementById('employee-id').value;
                const username = document.getElementById('user-username').value;
                const email = document.getElementById('user-email').value;
                const password = document.getElementById('user-password').value;
                const isActive = document.getElementById('user-is-active').checked;
                const checkedPermissions = document.querySelectorAll('input[name="user-permission"]:checked');
                const payload = {
                    name: username,
                    email,
                    permissions: Array.from(checkedPermissions).map(cb => cb.dataset.page),
                    is_active: isActive,
                };

                if (password) payload.password = password;

                try {
                    await adminRequest(employeeId ? `/employees/${employeeId}` : '/employees', {
                        method: employeeId ? 'PUT' : 'POST',
                        body: JSON.stringify(payload),
                    });

                    addUserSuccessMsg.classList.remove('hidden');
                    confirmAddUserBtn.classList.add('hidden');
                    await loadUsers();

                    setTimeout(() => {
                        closeAddUserModal();
                    }, 1200);
                } catch (err) {
                    alert('فشل حفظ الموظف: ' + err.message);
                }
            });
        }
        // --- END: New JS for Add User Modal ---


        // --- START: Card Generator API UI ---
        const rewardState = { tiers: [], loaded: false, cardSearchTimer: null };

        function cardAdminNotice(message, type = 'success') {
            const page = document.getElementById('card-generator-page');
            if (!page) return;
            let notice = document.getElementById('card-generator-notice');
            if (!notice) {
                notice = document.createElement('div');
                notice.id = 'card-generator-notice';
                page.prepend(notice);
            }
            notice.className = `mb-4 p-3 rounded-lg text-sm font-semibold ${type === 'error' ? 'bg-red-100 text-red-700 dark:bg-red-500/10 dark:text-red-300' : 'bg-green-100 text-green-700 dark:bg-green-500/10 dark:text-green-300'}`;
            notice.textContent = message;
            setTimeout(() => notice.remove(), 2500);
        }

        function intervalAdminLabel(item) {
            if (!Number(item.recurring_points || 0)) return 'مرة واحدة';
            const labels = {
                day: 'يومياً',
                every_other_day: 'يوم ويوم',
                week: 'أسبوعياً',
                custom: `كل ${item.recurring_interval_days || 1} يوم`,
            };
            return `${item.recurring_points} نقطة ${labels[item.recurring_interval] || 'متكرر'}`;
        }

        function cardStatusBadge(status) {
            const classes = {
                unused: 'bg-green-100 text-green-700 dark:bg-green-500/20 dark:text-green-300',
                redeemed: 'bg-rose-100 text-rose-700 dark:bg-rose-500/20 dark:text-rose-300',
                revoked: 'bg-red-100 text-red-700 dark:bg-red-500/20 dark:text-red-300',
                expired: 'bg-gray-100 text-gray-600 dark:bg-gray-700 dark:text-gray-300',
            };
            const labels = { unused: 'غير مستخدم', redeemed: 'مشحون', revoked: 'ملغي', expired: 'منتهي' };
            return `<span class="inline-flex px-3 py-1 rounded-full text-xs font-bold ${classes[status] || classes.expired}">${labels[status] || status || '-'}</span>`;
        }

        function cardDate(value) {
            return value ? String(value).slice(0, 16).replace('T', ' ') : '-';
        }

        function tierPayloadFromForm() {
            const interval = document.getElementById('tier-recurring-interval').value;
            return {
                name: document.getElementById('tier-name').value.trim(),
                description: document.getElementById('tier-description').value.trim(),
                initial_points: Number(document.getElementById('tier-initial-points').value || 0),
                recurring_points: Number(document.getElementById('tier-recurring-points').value || 0),
                recurring_interval: interval,
                recurring_interval_days: interval === 'custom' ? Number(document.getElementById('tier-recurring-interval-days').value || 1) : null,
                default_expires_in_days: document.getElementById('tier-default-expires-days').value ? Number(document.getElementById('tier-default-expires-days').value) : null,
                is_nonstop: document.getElementById('tier-is-nonstop').checked,
                is_active: document.getElementById('tier-is-active').checked,
                price_egp: Number(document.getElementById('tier-price-egp').value || 0),
                price_usd: Number(document.getElementById('tier-price-usd').value || 0),
                price_gbp: Number(document.getElementById('tier-price-gbp').value || 0),
            };
        }

        function resetCardTierForm() {
            document.getElementById('card-tier-form')?.reset();
            document.getElementById('card-tier-id').value = '';
            document.getElementById('tier-initial-points').value = 100;
            document.getElementById('tier-recurring-points').value = 0;
            document.getElementById('tier-recurring-interval').value = 'none';
            document.getElementById('tier-recurring-interval-days').value = 1;
            document.getElementById('tier-is-active').checked = true;
            document.getElementById('card-tier-submit-label').textContent = 'حفظ الفئة';
        }

        function fillCardTierForm(tier) {
            document.getElementById('card-tier-id').value = tier.id;
            document.getElementById('tier-name').value = tier.name || '';
            document.getElementById('tier-description').value = tier.description || '';
            document.getElementById('tier-initial-points').value = tier.initial_points || 0;
            document.getElementById('tier-recurring-points').value = tier.recurring_points || 0;
            document.getElementById('tier-recurring-interval').value = tier.recurring_interval || 'none';
            document.getElementById('tier-recurring-interval-days').value = tier.recurring_interval_days || 1;
            document.getElementById('tier-default-expires-days').value = tier.default_expires_in_days || '';
            document.getElementById('tier-is-nonstop').checked = !!tier.is_nonstop;
            document.getElementById('tier-is-active').checked = !!tier.is_active;
            document.getElementById('tier-price-egp').value = tier.price_egp || 0;
            document.getElementById('tier-price-usd').value = tier.price_usd || 0;
            document.getElementById('tier-price-gbp').value = tier.price_gbp || 0;
            document.getElementById('card-tier-submit-label').textContent = 'تحديث الفئة';
        }

        function renderCardTiers() {
            const list = document.getElementById('card-tiers-list');
            const select = document.getElementById('batch-tier-id');
            if (!list || !select) return;

            select.innerHTML = rewardState.tiers
                .filter(tier => tier.is_active)
                .map(tier => `<option value="${tier.id}">${escapeHtml(tier.name)} - ${tier.initial_points} نقطة</option>`)
                .join('');

            list.innerHTML = rewardState.tiers.length ? rewardState.tiers.map(tier => `
                <button type="button" class="edit-card-tier w-full text-right rounded-lg border border-gray-100 dark:border-gray-700 bg-gray-50 dark:bg-gray-900/40 p-4 hover:border-rose-300"
                    data-id="${tier.id}">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <p class="font-bold text-gray-800 dark:text-white">${escapeHtml(tier.name)}</p>
                            <p class="text-sm text-gray-500 dark:text-gray-400">${tier.initial_points} نقطة عند الشحن · ${intervalAdminLabel(tier)}</p>
                            <p class="text-xs text-gray-400 mt-1">USD ${Number(tier.price_usd || 0).toFixed(2)} · EGP ${Number(tier.price_egp || 0).toFixed(2)} · GBP ${Number(tier.price_gbp || 0).toFixed(2)}</p>
                        </div>
                        <span class="px-2 py-1 rounded-full text-xs font-bold ${tier.is_active ? 'bg-green-100 text-green-700 dark:bg-green-500/20 dark:text-green-300' : 'bg-gray-100 text-gray-500 dark:bg-gray-700 dark:text-gray-300'}">${tier.is_active ? 'نشط' : 'متوقف'}</span>
                    </div>
                </button>
            `).join('') : '<p class="text-sm text-gray-500 dark:text-gray-400">لا توجد فئات بعد.</p>';

            document.getElementById('reward-stat-tiers').textContent = rewardState.tiers.filter(tier => tier.is_active).length;
            lucide.createIcons();
        }

        function renderCardBatches(payload) {
            const list = document.getElementById('card-batches-list');
            const batches = payload.data || [];
            if (!list) return;

            list.innerHTML = batches.length ? batches.map(batch => `
                <div class="rounded-lg border border-gray-100 dark:border-gray-700 bg-gray-50 dark:bg-gray-900/40 p-4">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <p class="font-bold text-gray-800 dark:text-white">${escapeHtml(batch.name)}</p>
                            <p class="text-sm text-gray-500 dark:text-gray-400">${escapeHtml(batch.tier?.name || '-')} · ${batch.generated_count} كارت</p>
                        </div>
                        <span class="text-xs text-gray-400">${cardDate(batch.created_at)}</span>
                    </div>
                    <div class="mt-3 grid grid-cols-3 gap-2 text-center text-xs">
                        <span class="rounded bg-green-100 text-green-700 dark:bg-green-500/20 dark:text-green-300 p-2">${batch.unused_cards_count || 0} صالح</span>
                        <span class="rounded bg-rose-100 text-rose-700 dark:bg-rose-500/20 dark:text-rose-300 p-2">${batch.redeemed_cards_count || 0} مشحون</span>
                        <span class="rounded bg-red-100 text-red-700 dark:bg-red-500/20 dark:text-red-300 p-2">${batch.revoked_cards_count || 0} ملغي</span>
                    </div>
                </div>
            `).join('') : '<p class="text-sm text-gray-500 dark:text-gray-400">لا توجد دفعات بعد.</p>';
        }

        function renderRechargeCards(payload) {
            const tbody = document.getElementById('recharge-cards-table-body');
            const cards = payload.data || [];
            if (!tbody) return;

            const counts = payload.status_counts || {};
            document.getElementById('reward-stat-unused').textContent = counts.unused || 0;
            document.getElementById('reward-stat-redeemed').textContent = counts.redeemed || 0;

            tbody.innerHTML = cards.length ? cards.map(card => `
                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50">
                    <td class="p-4 ltr text-left font-mono text-sm text-gray-800 dark:text-gray-100">${escapeHtml(card.code)}</td>
                    <td class="p-4 text-gray-800 dark:text-gray-100">${escapeHtml(card.name || card.tier?.name || '-')}</td>
                    <td class="p-4 text-gray-800 dark:text-gray-100">${card.initial_points} + ${card.recurring_points || 0}</td>
                    <td class="p-4 text-gray-800 dark:text-gray-100">${intervalAdminLabel(card)}</td>
                    <td class="p-4 text-gray-800 dark:text-gray-100">${card.is_nonstop ? 'بدون توقف' : cardDate(card.expires_at)}</td>
                    <td class="p-4 text-gray-800 dark:text-gray-100">${card.redeemer ? `${escapeHtml(card.redeemer.name)}<div class="text-xs text-gray-500">${escapeHtml(card.redeemer.email)}</div>` : '-'}</td>
                    <td class="p-4">${cardStatusBadge(card.status)}</td>
                    <td class="p-4">
                        ${card.status !== 'revoked' ? `<button class="revoke-recharge-card text-red-500 hover:text-red-700" data-id="${card.id}" title="إلغاء"><i data-lucide="shield-off" class="w-5 h-5"></i></button>` : '<span class="text-gray-400">-</span>'}
                    </td>
                </tr>
            `).join('') : '<tr><td colspan="8" class="p-6 text-center text-gray-500 dark:text-gray-400">لا توجد كروت مطابقة.</td></tr>';
            lucide.createIcons();
        }

        async function loadRewardSettings() {
            const settings = await adminRequest('/reward-settings');
            document.getElementById('points-per-usd').value = settings.points_per_usd;
            document.getElementById('reward-stat-conversion').textContent = Number(settings.points_per_usd || 0).toLocaleString();
        }

        async function loadCardTiers() {
            rewardState.tiers = await adminRequest('/card-tiers');
            renderCardTiers();
        }

        async function loadRechargeBatches() {
            renderCardBatches(await adminRequest('/recharge-card-batches?per_page=6'));
        }

        async function loadRechargeCards() {
            const params = new URLSearchParams({
                per_page: 20,
                status: document.getElementById('card-status-filter')?.value || 'all',
                search: document.getElementById('card-search-input')?.value || '',
            });
            renderRechargeCards(await adminRequest(`/recharge-cards?${params.toString()}`));
        }

        async function loadCardGenerator() {
            if (!canAccessPage('card-generator-page')) return;
            await Promise.all([
                loadRewardSettings(),
                loadCardTiers(),
                loadRechargeBatches(),
                loadRechargeCards(),
            ]);
            rewardState.loaded = true;
        }

        document.getElementById('card-tier-form')?.addEventListener('submit', async event => {
            event.preventDefault();
            const id = document.getElementById('card-tier-id').value;
            try {
                await adminRequest(id ? `/card-tiers/${id}` : '/card-tiers', {
                    method: id ? 'PUT' : 'POST',
                    body: JSON.stringify(tierPayloadFromForm()),
                });
                cardAdminNotice(id ? 'تم تحديث الفئة.' : 'تم إنشاء الفئة.');
                resetCardTierForm();
                await loadCardTiers();
            } catch (err) {
                cardAdminNotice(err.message, 'error');
            }
        });

        document.getElementById('reward-settings-form')?.addEventListener('submit', async event => {
            event.preventDefault();
            try {
                await adminRequest('/reward-settings', {
                    method: 'PUT',
                    body: JSON.stringify({ points_per_usd: Number(document.getElementById('points-per-usd').value || 100) }),
                });
                cardAdminNotice('تم حفظ تحويل النقاط.');
                await loadRewardSettings();
            } catch (err) {
                cardAdminNotice(err.message, 'error');
            }
        });

        document.getElementById('card-batch-form')?.addEventListener('submit', async event => {
            event.preventDefault();
            const payload = {
                card_tier_id: Number(document.getElementById('batch-tier-id').value),
                name: document.getElementById('batch-name').value.trim(),
                quantity: Number(document.getElementById('batch-quantity').value || 1),
                expires_at: document.getElementById('batch-expires-at').value || null,
                is_nonstop: document.getElementById('batch-is-nonstop').checked,
            };

            try {
                await adminRequest('/recharge-card-batches', {
                    method: 'POST',
                    body: JSON.stringify(payload),
                });
                cardAdminNotice('تم إنشاء دفعة الكروت.');
                event.target.reset();
                document.getElementById('batch-quantity').value = 10;
                await Promise.all([loadRechargeBatches(), loadRechargeCards()]);
            } catch (err) {
                cardAdminNotice(err.message, 'error');
            }
        });

        document.getElementById('reset-card-tier-form')?.addEventListener('click', resetCardTierForm);
        document.getElementById('refresh-card-generator')?.addEventListener('click', loadCardGenerator);
        document.getElementById('refresh-recharge-cards')?.addEventListener('click', loadRechargeCards);
        document.getElementById('card-status-filter')?.addEventListener('change', loadRechargeCards);
        document.getElementById('card-search-input')?.addEventListener('input', () => {
            clearTimeout(rewardState.cardSearchTimer);
            rewardState.cardSearchTimer = setTimeout(loadRechargeCards, 300);
        });

        document.getElementById('card-generator-page')?.addEventListener('click', async event => {
            const editTier = event.target.closest('.edit-card-tier');
            const revokeCard = event.target.closest('.revoke-recharge-card');

            if (editTier) {
                const tier = rewardState.tiers.find(item => Number(item.id) === Number(editTier.dataset.id));
                if (tier) fillCardTierForm(tier);
            }

            if (revokeCard) {
                if (!confirm('هل تريد إلغاء هذا الكارت؟')) return;
                try {
                    await adminRequest(`/recharge-cards/${revokeCard.dataset.id}/revoke`, {
                        method: 'PATCH',
                        body: JSON.stringify({ reason: 'Revoked from admin panel' }),
                    });
                    cardAdminNotice('تم إلغاء الكارت.');
                    await loadRechargeCards();
                } catch (err) {
                    cardAdminNotice(err.message, 'error');
                }
            }
        });
        // --- END: Card Generator API UI ---


        // --- START: New JS for Withdrawal Requests ---
        const withdrawalTableBody = document.getElementById('withdrawal-table-body');
        setupTableSearch('withdrawal-search', 'withdrawal-table-body');

        if (withdrawalTableBody) {
            withdrawalTableBody.addEventListener('click', async (e) => {
                const approveBtn = e.target.closest('.withdrawal-approve-btn');
                const rejectBtn = e.target.closest('.withdrawal-reject-btn');
                if (approveBtn) {
                    await approveWithdrawal(Number(approveBtn.dataset.id));
                }
                if (rejectBtn) {
                    await rejectWithdrawal(Number(rejectBtn.dataset.id));
                }
            });
        }

        const debtTableBody = document.getElementById('debt-table-body');
        if (debtTableBody) {
            debtTableBody.addEventListener('click', (e) => {
                const row = e.target.closest('.debt-row');
                if (!row) return;

                const debt = latestDebtRows.find(item => item.vendor_type === row.dataset.vendorType && Number(item.vendor_id) === Number(row.dataset.vendorId));
                if (debt) openDebtPayoutModal(debt);
            });
        }

        const debtPayoutForm = document.getElementById('debt-payout-form');
        const debtPayoutModal = document.getElementById('debt-payout-modal');
        const closeDebtPayoutBtn = document.getElementById('close-debt-payout-modal');
        const cancelDebtPayoutBtn = document.getElementById('cancel-debt-payout');
        const debtPayoutMethod = document.getElementById('debt-payout-method');

        if (debtPayoutForm) debtPayoutForm.addEventListener('submit', submitDebtPayout);
        if (debtPayoutMethod) debtPayoutMethod.addEventListener('change', updateDebtPayoutFields);
        if (closeDebtPayoutBtn) closeDebtPayoutBtn.addEventListener('click', closeDebtPayoutModal);
        if (cancelDebtPayoutBtn) cancelDebtPayoutBtn.addEventListener('click', closeDebtPayoutModal);
        if (debtPayoutModal) {
            debtPayoutModal.addEventListener('click', e => {
                if (e.target === debtPayoutModal) closeDebtPayoutModal();
            });
        }
        // --- END: New JS for Withdrawal Requests ---
        // ============ Admin API Integration ============
        
        const ADMIN_API_URL = `${window.location.origin}/api/v1/admin`;
        const authToken = localStorage.getItem('auth_token');
        const currentUser = JSON.parse(localStorage.getItem('user') || 'null');
        let latestDebtRows = [];
        let latestEmployees = [];
        let homeContentProducts = [];
        let adminMessageThreads = [];
        let adminActiveMessageThread = null;
        let adminMessageStatus = 'pending';
        let adminMessageType = '';

        // Check if user can access the admin/employee panel
        if (!authToken || !currentUser || !['admin', 'employee'].includes(currentUser.role)) {
            alert('يجب تسجيل الدخول كمدير أو موظف للوصول لهذه الصفحة');
            window.location.href = '{{ url('/') }}';
        }

        // Set admin user name in sidebar
        const adminUserNameEl = document.getElementById('admin-user-name');
        if (adminUserNameEl && currentUser) {
            adminUserNameEl.textContent = currentUser.name || 'مدير';
        }

        const employeePermissions = currentUser?.employee_profile?.permissions || currentUser?.employeeProfile?.permissions || [];

        function canAccessPage(pageId) {
            return currentUser?.role === 'admin' || employeePermissions.includes('*') || employeePermissions.includes(pageId);
        }

        function applyEmployeePermissions() {
            if (currentUser?.role === 'admin') return;

            document.querySelectorAll('.nav-link').forEach(link => {
                const pageId = link.dataset.page;
                const allowed = canAccessPage(pageId);
                link.classList.toggle('hidden', !allowed);
                const page = document.getElementById(pageId);
                if (page) page.classList.toggle('hidden', true);
            });

            const firstAllowed = Array.from(document.querySelectorAll('.nav-link')).find(link => !link.classList.contains('hidden'));
            if (firstAllowed) {
                firstAllowed.click();
            }
        }

        // Admin Logout
        async function adminLogout() {
            if (!confirm('هل تريد تسجيل الخروج؟')) return;
            try {
                await api.logout();
            } catch (e) {
                // ignore
            }
            localStorage.removeItem('auth_token');
            localStorage.removeItem('user');
            window.location.href = '{{ url('/') }}';
        }

        // Admin API Helper
        async function adminRequest(endpoint, options = {}) {
            const response = await fetch(`${ADMIN_API_URL}${endpoint}`, {
                ...options,
                headers: {
                    ...(options.body instanceof FormData ? {} : { 'Content-Type': 'application/json' }),
                    'Accept': 'application/json',
                    'Authorization': `Bearer ${authToken}`,
                    ...options.headers,
                },
            });
            const data = await response.json();
            if (!response.ok) throw new Error(data.message || 'Request failed');
            return data;
        }

        const accountSettingsModal = document.getElementById('account-settings-modal');
        const accountSettingsModalContent = document.getElementById('account-settings-modal-content');
        const accountSettingsForm = document.getElementById('account-settings-form');
        const accountSettingsError = document.getElementById('account-settings-error');
        const accountSettingsSuccess = document.getElementById('account-settings-success');
        const saveAccountSettingsBtn = document.getElementById('save-account-settings');

        function setAccountSettingsMessage(element, message = '') {
            if (!element) return;
            element.textContent = message;
            element.classList.toggle('hidden', !message);
        }

        function fillAccountSettingsForm() {
            if (!accountSettingsForm || !currentUser) return;

            accountSettingsForm.reset();
            accountSettingsForm.elements.name.value = currentUser.name || '';
            accountSettingsForm.elements.email.value = currentUser.email || '';
            setAccountSettingsMessage(accountSettingsError);
            setAccountSettingsMessage(accountSettingsSuccess);
        }

        function openAccountSettingsModal() {
            if (!accountSettingsModal || !accountSettingsModalContent) return;

            fillAccountSettingsForm();
            accountSettingsModal.classList.remove('hidden');
            accountSettingsModal.classList.add('flex');
            requestAnimationFrame(() => {
                accountSettingsModalContent.classList.remove('scale-95', 'opacity-0');
                accountSettingsModalContent.classList.add('scale-100', 'opacity-100');
            });
            lucide.createIcons();
        }

        function closeAccountSettingsModal() {
            if (!accountSettingsModal || !accountSettingsModalContent) return;

            accountSettingsModalContent.classList.add('scale-95', 'opacity-0');
            accountSettingsModalContent.classList.remove('scale-100', 'opacity-100');
            setTimeout(() => {
                accountSettingsModal.classList.add('hidden');
                accountSettingsModal.classList.remove('flex');
            }, 200);
        }

        async function saveAccountSettings(event) {
            event.preventDefault();
            if (!accountSettingsForm || !saveAccountSettingsBtn) return;

            const formData = new FormData(accountSettingsForm);
            const payload = {
                name: String(formData.get('name') || '').trim(),
                email: String(formData.get('email') || '').trim(),
            };
            const currentPassword = String(formData.get('current_password') || '');
            const password = String(formData.get('password') || '');
            const passwordConfirmation = String(formData.get('password_confirmation') || '');

            if (currentPassword) payload.current_password = currentPassword;
            if (password || passwordConfirmation) {
                payload.password = password;
                payload.password_confirmation = passwordConfirmation;
            }

            saveAccountSettingsBtn.disabled = true;
            saveAccountSettingsBtn.classList.add('opacity-60', 'cursor-not-allowed');
            setAccountSettingsMessage(accountSettingsError);
            setAccountSettingsMessage(accountSettingsSuccess);

            try {
                const response = await api.put('/user/profile', payload);
                if (response.user) {
                    api.setUser(response.user);
                    if (currentUser) Object.assign(currentUser, response.user);
                    if (adminUserNameEl) adminUserNameEl.textContent = response.user.name || 'مدير';
                }
                accountSettingsForm.elements.current_password.value = '';
                accountSettingsForm.elements.password.value = '';
                accountSettingsForm.elements.password_confirmation.value = '';
                setAccountSettingsMessage(accountSettingsSuccess, 'تم تحديث بيانات الحساب بنجاح.');
            } catch (error) {
                setAccountSettingsMessage(accountSettingsError, error.message || 'فشل تحديث بيانات الحساب.');
            } finally {
                saveAccountSettingsBtn.disabled = false;
                saveAccountSettingsBtn.classList.remove('opacity-60', 'cursor-not-allowed');
            }
        }

        document.getElementById('open-account-settings-btn')?.addEventListener('click', openAccountSettingsModal);
        document.getElementById('close-account-settings-modal')?.addEventListener('click', closeAccountSettingsModal);
        document.getElementById('cancel-account-settings')?.addEventListener('click', closeAccountSettingsModal);
        accountSettingsModal?.addEventListener('click', event => {
            if (event.target === accountSettingsModal) closeAccountSettingsModal();
        });
        accountSettingsForm?.addEventListener('submit', saveAccountSettings);

        function isAdminSupportThread(thread) {
            return thread?.type === 'technical_support';
        }

        function adminMessageTypeMeta(thread) {
            return isAdminSupportThread(thread)
                ? ['دعم فني', 'bg-blue-50 text-blue-700 dark:bg-blue-500/20 dark:text-blue-200']
                : ['طلب خاص', 'bg-orange-50 text-orange-700 dark:bg-orange-500/20 dark:text-orange-200'];
        }

        function adminMessageStatusMeta(threadOrStatus) {
            const status = typeof threadOrStatus === 'object' ? threadOrStatus.status : threadOrStatus;
            const support = typeof threadOrStatus === 'object' && isAdminSupportThread(threadOrStatus);
            const supportMap = {
                pending: ['جديد', 'bg-yellow-100 text-yellow-800 dark:bg-yellow-500/20 dark:text-yellow-200'],
                accepted: ['قيد المعالجة', 'bg-blue-100 text-blue-800 dark:bg-blue-500/20 dark:text-blue-200'],
                declined: ['مغلق', 'bg-red-100 text-red-800 dark:bg-red-500/20 dark:text-red-200'],
                resolved: ['تم الحل', 'bg-green-100 text-green-800 dark:bg-green-500/20 dark:text-green-200'],
            };
            const orderMap = {
                pending: ['قيد المراجعة', 'bg-yellow-100 text-yellow-800 dark:bg-yellow-500/20 dark:text-yellow-200'],
                accepted: ['مقبول', 'bg-green-100 text-green-800 dark:bg-green-500/20 dark:text-green-200'],
                declined: ['مرفوض', 'bg-red-100 text-red-800 dark:bg-red-500/20 dark:text-red-200'],
                resolved: ['مغلق', 'bg-gray-100 text-gray-700 dark:bg-gray-700 dark:text-gray-200'],
            };

            return (support ? supportMap : orderMap)[status] || ['غير معروف', 'bg-gray-100 text-gray-700 dark:bg-gray-700 dark:text-gray-200'];
        }

        function formatAdminMessageTime(value) {
            if (!value) return '-';
            const date = new Date(value);
            if (Number.isNaN(date.getTime())) return '-';
            return date.toLocaleString('ar-EG', {
                year: 'numeric',
                month: 'short',
                day: 'numeric',
                hour: '2-digit',
                minute: '2-digit',
            });
        }

        function updateAdminMessageStatusButtons() {
            document.querySelectorAll('.admin-message-status-btn').forEach(button => {
                const active = button.dataset.adminMessageStatus === adminMessageStatus;
                button.classList.toggle('bg-[#174B3C]', active);
                button.classList.toggle('text-white', active);
                button.classList.toggle('bg-gray-100', !active);
                button.classList.toggle('text-gray-700', !active);
                button.classList.toggle('dark:bg-gray-700', !active);
                button.classList.toggle('dark:text-gray-200', !active);
            });
        }

        function updateAdminMessageTypeButtons() {
            document.querySelectorAll('.admin-message-type-btn').forEach(button => {
                const active = button.dataset.adminMessageType === adminMessageType;
                button.classList.toggle('bg-[#174B3C]', active);
                button.classList.toggle('text-white', active);
                button.classList.toggle('bg-gray-100', !active);
                button.classList.toggle('text-gray-700', !active);
                button.classList.toggle('dark:bg-gray-700', !active);
                button.classList.toggle('dark:text-gray-200', !active);
            });
        }

        async function loadAdminMessages() {
            if (!canAccessPage('messages-page')) return;

            const list = document.getElementById('admin-message-thread-list');
            if (!list) return;

            updateAdminMessageStatusButtons();
            updateAdminMessageTypeButtons();
            list.innerHTML = `<div class="p-6 text-center text-gray-500 dark:text-gray-400">جاري تحميل الرسائل...</div>`;

            try {
                const params = new URLSearchParams({ per_page: 40 });
                const search = document.getElementById('admin-message-search')?.value.trim();
                if (adminMessageStatus) params.set('status', adminMessageStatus);
                if (adminMessageType) params.set('type', adminMessageType);
                if (search) params.set('search', search);

                const data = await adminRequest(`/message-threads?${params.toString()}`);
                adminMessageThreads = data.data || [];
                renderAdminMessageThreadList();

                if (adminActiveMessageThread) {
                    const stillVisible = adminMessageThreads.some(thread => Number(thread.id) === Number(adminActiveMessageThread.id));
                    if (!stillVisible && adminMessageThreads.length) {
                        await openAdminMessageThread(adminMessageThreads[0].id);
                    } else if (!stillVisible) {
                        renderAdminMessagePlaceholder();
                    }
                } else if (adminMessageThreads.length) {
                    await openAdminMessageThread(adminMessageThreads[0].id);
                } else {
                    renderAdminMessagePlaceholder();
                }
            } catch (error) {
                list.innerHTML = `<div class="p-6 text-center text-red-600 dark:text-red-300">فشل تحميل الرسائل: ${escapeHtml(error.message)}</div>`;
            }
        }

        function renderAdminMessageThreadList() {
            const list = document.getElementById('admin-message-thread-list');
            if (!list) return;

            if (!adminMessageThreads.length) {
                list.innerHTML = `
                    <div class="p-8 text-center text-gray-500 dark:text-gray-400">
                        <i data-lucide="inbox" class="w-10 h-10 mx-auto mb-3"></i>
                        لا توجد رسائل في هذا القسم
                    </div>
                `;
                lucide.createIcons();
                return;
            }

            list.innerHTML = adminMessageThreads.map(thread => {
                const [statusText, statusClass] = adminMessageStatusMeta(thread);
                const [typeText, typeClass] = adminMessageTypeMeta(thread);
                const latest = thread.latest_message;
                const selected = Number(adminActiveMessageThread?.id) === Number(thread.id);
                const unread = Number(thread.unread_count) || 0;

                return `
                    <button type="button" data-admin-thread-id="${thread.id}"
                        class="admin-message-thread-row w-full text-right p-4 transition ${selected ? 'bg-rose-50 dark:bg-rose-500/10' : 'hover:bg-gray-50 dark:hover:bg-gray-700/50'}">
                        <div class="flex items-start justify-between gap-3">
                            <div class="min-w-0">
                                <div class="flex items-center gap-2 flex-wrap">
                                    <p class="font-bold text-gray-800 dark:text-white">${escapeHtml(thread.customer?.name || 'عميل')}</p>
                                    <span class="px-2 py-0.5 rounded-full text-xs font-semibold ${typeClass}">${typeText}</span>
                                    <span class="px-2 py-0.5 rounded-full text-xs font-semibold ${statusClass}">${statusText}</span>
                                </div>
                                <p class="mt-1 text-sm text-gray-600 dark:text-gray-400 line-clamp-2">${escapeHtml(latest?.content || thread.subject || '-')}</p>
                            </div>
                            ${unread ? `<span class="min-w-6 h-6 px-2 rounded-full bg-[#174B3C] text-white text-xs font-bold leading-6 text-center">${unread}</span>` : ''}
                        </div>
                        <div class="mt-3 flex items-center justify-between text-xs text-gray-400 dark:text-gray-500">
                            <span>${escapeHtml(formatAdminMessageTime(thread.last_message_at || thread.created_at))}</span>
                            <span>${thread.messages_count || 0} رسالة</span>
                        </div>
                    </button>
                `;
            }).join('');
            lucide.createIcons();
        }

        function renderAdminMessagePlaceholder() {
            adminActiveMessageThread = null;
            const header = document.getElementById('admin-message-detail-header');
            const body = document.getElementById('admin-message-detail-body');
            const actions = document.getElementById('admin-message-actions');
            if (header) {
                header.innerHTML = `
                    <div class="flex items-center gap-3 text-gray-500 dark:text-gray-400">
                        <i data-lucide="message-square" class="w-5 h-5"></i>
                        اختر محادثة لعرض التفاصيل
                    </div>
                `;
            }
            if (body) {
                body.innerHTML = `
                    <div class="h-full flex flex-col items-center justify-center text-center text-gray-500 dark:text-gray-400">
                        <i data-lucide="inbox" class="w-12 h-12 mb-3"></i>
                        <p class="font-semibold">لا توجد محادثة محددة</p>
                    </div>
                `;
            }
            actions?.classList.add('hidden');
            lucide.createIcons();
        }

        async function openAdminMessageThread(id) {
            const body = document.getElementById('admin-message-detail-body');
            if (body) {
                body.innerHTML = `
                    <div class="h-full flex items-center justify-center text-gray-500 dark:text-gray-400">
                        <i data-lucide="loader-2" class="w-6 h-6 ml-2 animate-spin"></i>
                        جاري تحميل المحادثة...
                    </div>
                `;
                lucide.createIcons();
            }

            try {
                const thread = await adminRequest(`/message-threads/${id}`);
                adminActiveMessageThread = thread;
                const index = adminMessageThreads.findIndex(row => Number(row.id) === Number(thread.id));
                if (index >= 0) adminMessageThreads[index] = { ...adminMessageThreads[index], ...thread };
                renderAdminMessageThreadList();
                renderAdminMessageDetail(thread);
            } catch (error) {
                if (body) body.innerHTML = `<div class="p-6 text-center text-red-600 dark:text-red-300">فشل تحميل المحادثة: ${escapeHtml(error.message)}</div>`;
            }
        }

        function renderAdminMessageDetail(thread) {
            const header = document.getElementById('admin-message-detail-header');
            const body = document.getElementById('admin-message-detail-body');
            const actions = document.getElementById('admin-message-actions');
            const pendingActions = document.getElementById('admin-message-pending-actions');
            const resolveActions = document.getElementById('admin-message-resolve-actions');
            const replyForm = document.getElementById('admin-message-reply-form');
            const [statusText, statusClass] = adminMessageStatusMeta(thread);
            const [typeText, typeClass] = adminMessageTypeMeta(thread);
            const isSupport = isAdminSupportThread(thread);

            if (header) {
                header.innerHTML = `
                    <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-3">
                        <div>
                            <div class="flex items-center gap-2 flex-wrap">
                                <h2 class="text-xl font-bold text-gray-800 dark:text-white">${escapeHtml(thread.subject || 'Special Order')}</h2>
                                <span class="px-2 py-1 rounded-full text-xs font-semibold ${typeClass}">${typeText}</span>
                                <span class="px-2 py-1 rounded-full text-xs font-semibold ${statusClass}">${statusText}</span>
                            </div>
                            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                                ${escapeHtml(thread.customer?.name || 'عميل')} · ${escapeHtml(thread.customer?.email || '')} ${thread.customer?.phone ? `· ${escapeHtml(thread.customer.phone)}` : ''}
                            </p>
                        </div>
                        <div class="text-xs text-gray-500 dark:text-gray-400">${escapeHtml(formatAdminMessageTime(thread.last_message_at || thread.created_at))}</div>
                    </div>
                    ${thread.decline_reason ? `<div class="mt-3 p-3 rounded-lg bg-red-50 dark:bg-red-500/10 text-sm text-red-700 dark:text-red-200">${escapeHtml(thread.decline_reason)}</div>` : ''}
                    ${thread.resolution_note ? `<div class="mt-3 p-3 rounded-lg bg-green-50 dark:bg-green-500/10 text-sm text-green-700 dark:text-green-200">${escapeHtml(thread.resolution_note)}</div>` : ''}
                `;
            }

            if (body) {
                const messages = thread.messages || [];
                body.innerHTML = messages.length ? messages.map(adminMessageBubble).join('') : `
                    <div class="h-full flex items-center justify-center text-gray-500 dark:text-gray-400">لا توجد رسائل بعد</div>
                `;
                body.scrollTop = body.scrollHeight;
            }

            actions?.classList.remove('hidden');
            pendingActions?.classList.toggle('hidden', thread.status !== 'pending');
            resolveActions?.classList.toggle('hidden', !(isSupport && thread.status === 'accepted'));
            replyForm?.classList.toggle('hidden', thread.status !== 'accepted');
            document.getElementById('admin-accept-message-label').textContent = isSupport ? 'بدء المعالجة' : 'قبول الطلب';
            document.getElementById('admin-decline-message-label').textContent = isSupport ? 'إغلاق الطلب' : 'رفض الطلب';
            lucide.createIcons();
        }

        function adminMessageBubble(message) {
            const fromCustomer = Number(message.sender_id) === Number(adminActiveMessageThread?.customer?.id);
            const name = fromCustomer ? (adminActiveMessageThread?.customer?.name || 'العميل') : (message.sender?.name || 'TradyB');

            return `
                <div class="mb-4 flex ${fromCustomer ? 'justify-start' : 'justify-end'}">
                    <div class="max-w-[78%] rounded-lg px-4 py-3 ${fromCustomer ? 'bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-100' : 'bg-[#174B3C] text-white'}">
                        <div class="text-xs font-semibold opacity-80 mb-1">${escapeHtml(name)}</div>
                        <p class="text-sm whitespace-pre-wrap break-words">${escapeHtml(message.content)}</p>
                        <div class="text-[11px] opacity-70 mt-2">${escapeHtml(formatAdminMessageTime(message.created_at))}</div>
                    </div>
                </div>
            `;
        }

        async function acceptAdminMessageThread() {
            if (!adminActiveMessageThread) return;
            try {
                const response = await adminRequest(`/message-threads/${adminActiveMessageThread.id}/accept`, { method: 'PATCH' });
                adminActiveMessageThread = response.data;
                await loadAdminMessages();
                await openAdminMessageThread(response.data.id);
            } catch (error) {
                alert('فشل قبول الطلب: ' + error.message);
            }
        }

        async function declineAdminMessageThread() {
            if (!adminActiveMessageThread) return;
            const promptText = isAdminSupportThread(adminActiveMessageThread)
                ? 'سبب إغلاق طلب الدعم للعميل (اختياري)'
                : 'سبب الرفض للعميل (اختياري)';
            const reason = prompt(promptText, adminActiveMessageThread.decline_reason || '');
            if (reason === null) return;

            try {
                const response = await adminRequest(`/message-threads/${adminActiveMessageThread.id}/decline`, {
                    method: 'PATCH',
                    body: JSON.stringify({ decline_reason: reason }),
                });
                adminActiveMessageThread = response.data;
                await loadAdminMessages();
                await openAdminMessageThread(response.data.id);
            } catch (error) {
                alert('فشل رفض الطلب: ' + error.message);
            }
        }

        async function resolveAdminMessageThread() {
            if (!adminActiveMessageThread) return;
            const note = prompt('ملاحظات الحل للعميل (اختياري)', adminActiveMessageThread.resolution_note || '');
            if (note === null) return;

            try {
                const response = await adminRequest(`/message-threads/${adminActiveMessageThread.id}/resolve`, {
                    method: 'PATCH',
                    body: JSON.stringify({ resolution_note: note }),
                });
                adminActiveMessageThread = response.data;
                await loadAdminMessages();
                await openAdminMessageThread(response.data.id);
            } catch (error) {
                alert('فشل تحديد الطلب كمحلول: ' + error.message);
            }
        }

        async function replyToAdminMessageThread(event) {
            event.preventDefault();
            if (!adminActiveMessageThread) return;

            const input = document.getElementById('admin-message-reply-input');
            const content = input?.value.trim();
            if (!content) return;

            try {
                const response = await adminRequest(`/message-threads/${adminActiveMessageThread.id}/messages`, {
                    method: 'POST',
                    body: JSON.stringify({ content }),
                });
                input.value = '';
                await openAdminMessageThread(response.data.thread.id);
                await loadAdminMessages();
            } catch (error) {
                alert('فشل إرسال الرد: ' + error.message);
            }
        }

        document.getElementById('admin-message-thread-list')?.addEventListener('click', event => {
            const row = event.target.closest('[data-admin-thread-id]');
            if (row) openAdminMessageThread(row.dataset.adminThreadId);
        });

        document.querySelectorAll('.admin-message-status-btn').forEach(button => {
            button.addEventListener('click', () => {
                adminMessageStatus = button.dataset.adminMessageStatus || '';
                adminActiveMessageThread = null;
                loadAdminMessages();
            });
        });

        document.querySelectorAll('.admin-message-type-btn').forEach(button => {
            button.addEventListener('click', () => {
                adminMessageType = button.dataset.adminMessageType || '';
                adminActiveMessageThread = null;
                loadAdminMessages();
            });
        });

        let adminMessageSearchTimer = null;
        document.getElementById('admin-message-search')?.addEventListener('input', () => {
            clearTimeout(adminMessageSearchTimer);
            adminMessageSearchTimer = setTimeout(loadAdminMessages, 300);
        });

        document.getElementById('refresh-admin-messages-btn')?.addEventListener('click', loadAdminMessages);
        document.getElementById('admin-accept-message-btn')?.addEventListener('click', acceptAdminMessageThread);
        document.getElementById('admin-decline-message-btn')?.addEventListener('click', declineAdminMessageThread);
        document.getElementById('admin-resolve-message-btn')?.addEventListener('click', resolveAdminMessageThread);
        document.getElementById('admin-message-reply-form')?.addEventListener('submit', replyToAdminMessageThread);
        document.getElementById('admin-message-reply-input')?.addEventListener('keydown', event => {
            if (event.key !== 'Enter' || event.shiftKey || event.isComposing) return;

            event.preventDefault();
            document.getElementById('admin-message-reply-form')?.requestSubmit();
        });

        async function loadHomeContentSettings() {
            try {
                const [content, products] = await Promise.all([
                    adminRequest('/home-content'),
                    adminRequest('/products?per_page=100'),
                ]);

                homeContentProducts = products.data || [];
                renderOfferMessagesEditor(content.offer_messages || []);
                renderHeroSlidesEditor(content.hero_slides || []);
            } catch (error) {
                const offerEditor = document.getElementById('offer-messages-editor');
                const slideEditor = document.getElementById('hero-slides-editor');
                if (offerEditor) offerEditor.innerHTML = `<p class="text-red-500">فشل تحميل نصوص الشريط: ${escapeHtml(error.message)}</p>`;
                if (slideEditor) slideEditor.innerHTML = `<p class="text-red-500">فشل تحميل السلايدر: ${escapeHtml(error.message)}</p>`;
            }
        }

        function renderOfferMessagesEditor(messages) {
            const editor = document.getElementById('offer-messages-editor');
            if (!editor) return;

            const rows = messages.length ? messages : [{ text: '', is_active: true, sort_order: 1 }];
            editor.innerHTML = rows.map((message, index) => offerMessageRow(message, index)).join('');
            lucide.createIcons();
        }

        function offerMessageRow(message = {}, index = 0) {
            return `
                <div class="offer-message-row grid grid-cols-1 md:grid-cols-[1fr_auto_auto_auto] gap-3 items-center p-3 rounded-lg border border-gray-200 dark:border-gray-700 bg-[#174B3C] text-white/50">
                    <input type="text" value="${escapeHtml(message.text || '')}" placeholder="اكتب نص الشريط..."
                        class="offer-message-text w-full p-3 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-800 text-gray-800 dark:text-gray-200">
                    <label class="inline-flex items-center gap-2 text-sm text-gray-700 dark:text-gray-300">
                        <input type="checkbox" class="offer-message-active text-rose-500" ${message.is_active === false ? '' : 'checked'}>
                        نشط
                    </label>
                    <input type="number" min="1" value="${message.sort_order || index + 1}"
                        class="offer-message-order w-24 p-3 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-800 text-gray-800 dark:text-gray-200">
                    <button type="button" class="remove-offer-message p-2 text-red-500 hover:text-red-700 justify-self-start">
                        <i data-lucide="trash-2" class="w-5 h-5"></i>
                    </button>
                </div>
            `;
        }

        function renderHeroSlidesEditor(slides) {
            const editor = document.getElementById('hero-slides-editor');
            if (!editor) return;

            const rows = slides.length ? slides : [{ product_id: '', title: '', subtitle: '', is_active: true, sort_order: 1 }];
            editor.innerHTML = rows.map((slide, index) => heroSlideRow(slide, index)).join('');
            lucide.createIcons();
        }

        function productOptions(selectedId = '') {
            const selected = String(selectedId || '');

            return '<option value="">اختر منتج</option>' + homeContentProducts.map(product => `
                <option value="${product.id}" ${String(product.id) === selected ? 'selected' : ''}>${escapeHtml(product.name)} ${product.sku ? `- ${escapeHtml(product.sku)}` : ''}</option>
            `).join('');
        }

        function heroSlideRow(slide = {}, index = 0) {
            return `
                <div class="hero-slide-row grid grid-cols-1 lg:grid-cols-[1.2fr_1fr_1fr_auto_auto_auto] gap-3 items-center p-3 rounded-lg border border-gray-200 dark:border-gray-700 bg-[#174B3C] text-white/50">
                    <select class="hero-slide-product w-full p-3 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-800 text-gray-800 dark:text-gray-200">
                        ${productOptions(slide.product_id)}
                    </select>
                    <input type="text" value="${escapeHtml(slide.title || '')}" placeholder="عنوان اختياري"
                        class="hero-slide-title w-full p-3 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-800 text-gray-800 dark:text-gray-200">
                    <input type="text" value="${escapeHtml(slide.subtitle || '')}" placeholder="وصف اختياري"
                        class="hero-slide-subtitle w-full p-3 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-800 text-gray-800 dark:text-gray-200">
                    <label class="inline-flex items-center gap-2 text-sm text-gray-700 dark:text-gray-300">
                        <input type="checkbox" class="hero-slide-active text-rose-500" ${slide.is_active === false ? '' : 'checked'}>
                        نشط
                    </label>
                    <input type="number" min="1" value="${slide.sort_order || index + 1}"
                        class="hero-slide-order w-24 p-3 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-800 text-gray-800 dark:text-gray-200">
                    <button type="button" class="remove-hero-slide p-2 text-red-500 hover:text-red-700 justify-self-start">
                        <i data-lucide="trash-2" class="w-5 h-5"></i>
                    </button>
                </div>
            `;
        }

        function collectOfferMessages() {
            return Array.from(document.querySelectorAll('.offer-message-row')).map((row, index) => ({
                text: row.querySelector('.offer-message-text')?.value.trim() || '',
                is_active: !!row.querySelector('.offer-message-active')?.checked,
                sort_order: Number(row.querySelector('.offer-message-order')?.value || index + 1),
            })).filter(message => message.text !== '');
        }

        function collectHeroSlides() {
            return Array.from(document.querySelectorAll('.hero-slide-row')).map((row, index) => ({
                product_id: Number(row.querySelector('.hero-slide-product')?.value || 0),
                title: row.querySelector('.hero-slide-title')?.value.trim() || '',
                subtitle: row.querySelector('.hero-slide-subtitle')?.value.trim() || '',
                is_active: !!row.querySelector('.hero-slide-active')?.checked,
                sort_order: Number(row.querySelector('.hero-slide-order')?.value || index + 1),
            })).filter(slide => slide.product_id > 0);
        }

        async function saveHomeContentSettings() {
            const button = document.getElementById('save-home-content-btn');
            if (button) button.disabled = true;

            try {
                const data = await adminRequest('/home-content', {
                    method: 'PUT',
                    body: JSON.stringify({
                        offer_messages: collectOfferMessages(),
                        hero_slides: collectHeroSlides(),
                    }),
                });

                renderOfferMessagesEditor(data.offer_messages || []);
                renderHeroSlidesEditor(data.hero_slides || []);
                alert('تم حفظ إعدادات الصفحة الرئيسية');
            } catch (error) {
                alert('فشل حفظ الإعلانات: ' + error.message);
            } finally {
                if (button) button.disabled = false;
            }
        }

        document.getElementById('add-offer-message-btn')?.addEventListener('click', () => {
            const editor = document.getElementById('offer-messages-editor');
            if (!editor) return;
            editor.insertAdjacentHTML('beforeend', offerMessageRow({ text: '', is_active: true, sort_order: editor.querySelectorAll('.offer-message-row').length + 1 }));
            lucide.createIcons();
        });

        document.getElementById('add-hero-slide-btn')?.addEventListener('click', () => {
            const editor = document.getElementById('hero-slides-editor');
            if (!editor) return;
            editor.insertAdjacentHTML('beforeend', heroSlideRow({ product_id: '', title: '', subtitle: '', is_active: true, sort_order: editor.querySelectorAll('.hero-slide-row').length + 1 }));
            lucide.createIcons();
        });

        document.getElementById('offer-messages-editor')?.addEventListener('click', event => {
            const button = event.target.closest('.remove-offer-message');
            if (button) button.closest('.offer-message-row')?.remove();
        });

        document.getElementById('hero-slides-editor')?.addEventListener('click', event => {
            const button = event.target.closest('.remove-hero-slide');
            if (button) button.closest('.hero-slide-row')?.remove();
        });

        document.getElementById('save-home-content-btn')?.addEventListener('click', saveHomeContentSettings);

        const permissionLabels = {
            'customers-page': 'العملاء',
            'suppliers-page': 'البائعين والمصانع',
            'products-page': 'المنتجات',
            'categories-page': 'الفئات',
            'currencies-page': 'العملات',
            'sales-page': 'المبيعات',
            'commissions-page': 'العمولات',
            'orders-page': 'الاوردرات',
            'messages-page': 'الرسائل',
            'card-generator-page': 'مولد الكروت',
            'withdrawal-requests-page': 'طلبات السحب',
            'ads-page': 'الاعلانات',
            'shipping-page': 'شركات الشحن',
            'expenses-page': 'المصروفات',
            'debts-page': 'المديونيات',
        };

        // Load Employees
        async function loadUsers() {
            try {
                if (currentUser?.role !== 'admin') return;
                const data = await adminRequest('/employees');
                const tbody = document.getElementById('user-table-body');
                if (!tbody) return;
                
                if (!data.data || data.data.length === 0) {
                    tbody.innerHTML = `<tr><td colspan="3" class="p-4 text-center text-gray-500">لا يوجد موظفين</td></tr>`;
                    return;
                }

                latestEmployees = data.data;
                
                tbody.innerHTML = data.data.map(employee => `
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50">
                        <td class="p-4 text-gray-800 dark:text-gray-200 font-medium">
                            ${escapeHtml(employee.name)}
                            <div class="text-xs ${employee.is_active ? 'text-green-600' : 'text-red-600'}">${employee.is_active ? 'نشط' : 'غير نشط'}</div>
                        </td>
                        <td class="p-4 text-gray-800 dark:text-gray-200 flex gap-2 pt-6">
                            <span class="px-3 py-1 text-sm font-semibold text-blue-800 bg-blue-100 dark:bg-blue-500/20 dark:text-blue-300 rounded-full">${(employee.permissions || []).length} صلاحيات</span>
                            <div class="text-xs text-gray-500 mt-1">${(employee.permissions || []).map(permission => permissionLabels[permission] || permission).join('، ')}</div>
                        </td>
                        <td class="p-4 text-center">
                            <button onclick="editUser(${employee.id})" class="p-2 text-blue-500 hover:text-blue-700 dark:text-blue-400 dark:hover:text-blue-300 rounded-lg hover:bg-blue-100 dark:hover:bg-blue-800/50 transition-colors">
                                <i data-lucide="file-edit" class="w-5 h-5"></i>
                            </button>
                            <button onclick="deleteUser(${employee.id})" class="p-2 text-red-500 hover:text-red-700 dark:text-red-400 dark:hover:text-red-300 rounded-lg hover:bg-red-100 dark:hover:bg-red-800/50 transition-colors">
                                <i data-lucide="trash-2" class="w-5 h-5"></i>
                            </button>
                        </td>
                    </tr>
                `).join('');
                lucide.createIcons();
            } catch (err) {
                console.error('Failed to load users:', err);
            }
        }
        async function loadCustomers() {
            try {
                const data = await adminRequest('/users?role=customer');
                const tbody = document.getElementById('customer-table-body');
                if (!tbody) return;
                if (!data.data || data.data.length === 0) {
                    tbody.innerHTML = `<tr><td colspan="6" class="p-4 text-center text-gray-500">لا يوجد عملاء</td></tr>`;
                    return;
                }
                tbody.innerHTML = data.data.map(user => `
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50">
                        <td class="p-4 text-gray-800 dark:text-gray-200">#${user.id}</td>
                        <td class="p-4 text-gray-800 dark:text-gray-200 font-medium">${user.name}</td>
                        <td class="p-4 text-gray-800 dark:text-gray-200">${user.phone || '-'}</td>
                        <td class="p-4 text-gray-800 dark:text-gray-200">${user.address || '-'}</td>
                        <td class="p-4 text-gray-800 dark:text-gray-200">${user.email}</td>
                        <td class="p-4 text-start relative">
                            <button onclick="toggleCustomerMenu(event, ${user.id}, '${user.name}')" 
                                class="p-2 text-gray-500 hover:text-gray-700 dark:text-gray-400 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors">
                                <i data-lucide="more-vertical" class="w-5 h-5"></i>
                            </button>
                        </td>
                    </tr>
                `).join('');
                lucide.createIcons();
            } catch (err) {
                console.error('Failed to load customers:', err);
            }
        }

        // Customer action dropdown
        let activeCustomerMenu = null;

        function toggleCustomerMenu(event, userId, userName) {
            event.stopPropagation();

            if (activeCustomerMenu) {
                activeCustomerMenu.remove();
                activeCustomerMenu = null;
                return;
            }

            const btn = event.currentTarget;
            const rect = btn.getBoundingClientRect();

            const menu = document.createElement('div');
            menu.className = 'fixed w-48 bg-white dark:bg-gray-800 rounded-lg shadow-xl border border-gray-200 dark:border-gray-700 z-50';
            menu.style.top = `${rect.bottom + window.scrollY}px`;
            menu.style.left = `${rect.left + window.scrollX - 140}px`;
            menu.innerHTML = `
                <button onclick="openUserNotifModal(${userId}, '${userName}')" 
                    class="w-full text-right flex items-center gap-2 px-4 py-2 text-sm text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-t-lg">
                    <i data-lucide="bell" class="w-4 h-4 text-blue-500"></i> إرسال إشعار
                </button>
                <button onclick="suspendCustomer(${userId})" 
                    class="w-full text-right flex items-center gap-2 px-4 py-2 text-sm text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-700">
                    <i data-lucide="ban" class="w-4 h-4 text-yellow-500"></i> تعليق الحساب
                </button>
                <button onclick="deleteCustomer(${userId})" 
                    class="w-full text-right flex items-center gap-2 px-4 py-2 text-sm text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-900/30 rounded-b-lg">
                    <i data-lucide="trash-2" class="w-4 h-4"></i> حذف الحساب
                </button>
            `;

            document.body.appendChild(menu);
            activeCustomerMenu = menu;
            lucide.createIcons();

            setTimeout(() => document.addEventListener('click', () => {
                menu.remove();
                activeCustomerMenu = null;
            }, { once: true }), 0);
        }

        async function suspendCustomer(id) {
            if (!confirm('هل تريد تعليق هذا الحساب؟')) return;
            try {
                await adminRequest(`/users/${id}`, {
                    method: 'PUT',
                    body: JSON.stringify({ is_active: false }),
                });
                loadCustomers();
            } catch (err) {
                alert('فشل تعليق الحساب: ' + err.message);
            }
        }

        async function deleteCustomer(id) {
            if (!confirm('هل أنت متأكد من حذف هذا الحساب نهائياً؟')) return;
            try {
                await adminRequest(`/users/${id}`, { method: 'DELETE' });
                loadCustomers();
            } catch (err) {
                alert('فشل حذف الحساب: ' + err.message);
            }
        }

        // Per-user notification modal
        function openUserNotifModal(userId, userName) {
            if (activeCustomerMenu) { activeCustomerMenu.remove(); activeCustomerMenu = null; }
            
            const existing = document.getElementById('user-notif-modal');
            if (existing) existing.remove();

            const modal = document.createElement('div');
            modal.id = 'user-notif-modal';
            modal.className = 'fixed inset-0 bg-black/50 z-50 flex items-center justify-center';
            modal.innerHTML = `
                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-2xl p-6 w-full max-w-md mx-4">
                    <h3 class="text-lg font-bold text-gray-800 dark:text-white mb-1">إرسال إشعار</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mb-4">إلى: ${userName}</p>
                    <input id="user-notif-title" type="text" placeholder="العنوان"
                        class="w-full p-3 mb-3 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-800 dark:text-gray-200 focus:outline-none focus:ring-2 focus:ring-rose-400">
                    <textarea id="user-notif-message" rows="3" placeholder="الرسالة"
                        class="w-full p-3 mb-4 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-800 dark:text-gray-200 focus:outline-none focus:ring-2 focus:ring-rose-400 resize-none"></textarea>
                    <div class="flex gap-3">
                        <button onclick="sendUserNotif(${userId})" 
                            class="flex-1 p-3 bg-[#174B3C] hover:bg-[#36715D] text-white rounded-lg font-semibold hover:opacity-90">
                            إرسال
                        </button>
                        <button onclick="document.getElementById('user-notif-modal').remove()" 
                            class="flex-1 p-3 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-200 rounded-lg font-semibold hover:bg-gray-200 dark:hover:bg-gray-600">
                            إلغاء
                        </button>
                    </div>
                </div>
            `;
            document.body.appendChild(modal);
            modal.addEventListener('click', (e) => { if (e.target === modal) modal.remove(); });
        }

        async function sendUserNotif(userId) {
            const title = document.getElementById('user-notif-title').value;
            const message = document.getElementById('user-notif-message').value;
            if (!title || !message) return alert('الرجاء ملء جميع الحقول');
            try {
                const res = await adminRequest(`/notifications/user/${userId}`, {
                    method: 'POST',
                    body: JSON.stringify({ title, message }),
                });
                document.getElementById('user-notif-modal').remove();
                alert(res.message);
            } catch (err) {
                alert('فشل الإرسال: ' + err.message);
            }
        }
        function getRoleBadgeClass(role) {
            const classes = {
                'admin': 'text-purple-800 bg-purple-100 dark:bg-purple-500/20 dark:text-purple-300',
                'seller': 'text-blue-800 bg-blue-100 dark:bg-blue-500/20 dark:text-blue-300',
                'factory': 'text-orange-800 bg-orange-100 dark:bg-orange-500/20 dark:text-orange-300',
                'customer': 'text-green-800 bg-green-100 dark:bg-green-500/20 dark:text-green-300'
            };
            return classes[role] || classes.customer;
        }

        function getRoleLabel(role) {
            const labels = { 'admin': 'مدير', 'seller': 'بائع', 'factory': 'مصنع', 'customer': 'عميل' };
            return labels[role] || role;
        }

        function getStatusBadgeClass(status) {
            const classes = {
                'pending': 'text-yellow-800 bg-yellow-100 dark:bg-yellow-500/20 dark:text-yellow-300',
                'processing': 'text-blue-800 bg-blue-100 dark:bg-blue-500/20 dark:text-blue-300',
                'shipped': 'text-purple-800 bg-purple-100 dark:bg-purple-500/20 dark:text-purple-300',
                'delivered': 'text-green-800 bg-green-100 dark:bg-green-500/20 dark:text-green-300',
                'cancelled': 'text-red-800 bg-red-100 dark:bg-red-500/20 dark:text-red-300',
                'refunded': 'text-gray-800 bg-gray-100 dark:bg-gray-500/20 dark:text-gray-300'
            };
            return classes[status] || '';
        }

        function getStatusLabel(status) {
            const labels = {
                'pending': 'قيد الانتظار',
                'processing': 'قيد التجهيز',
                'shipped': 'تم الشحن',
                'delivered': 'تم التوصيل',
                'cancelled': 'ملغي',
                'refunded': 'مرتجع'
            };
            return labels[status] || status;
        }

        function getFulfillmentLabel(status) {
            const labels = {
                pending_review: 'قيد مراجعة الإدارة',
                forwarded: 'تم التحويل للبائع',
                processing: 'قيد التجهيز',
                shipped: 'تم الشحن',
                delivered: 'تم التوصيل',
                rejected: 'مرفوض ومزال من الفاتورة',
            };
            return labels[status] || status || '-';
        }

        function getFulfillmentBadgeClass(status) {
            const classes = {
                pending_review: 'text-amber-800 bg-amber-100 dark:bg-amber-500/20 dark:text-amber-300',
                forwarded: 'text-sky-800 bg-sky-100 dark:bg-sky-500/20 dark:text-sky-300',
                processing: 'text-blue-800 bg-blue-100 dark:bg-blue-500/20 dark:text-blue-300',
                shipped: 'text-purple-800 bg-purple-100 dark:bg-purple-500/20 dark:text-purple-300',
                delivered: 'text-green-800 bg-green-100 dark:bg-green-500/20 dark:text-green-300',
                rejected: 'text-red-800 bg-red-100 dark:bg-red-500/20 dark:text-red-300',
            };
            return classes[status] || 'text-gray-800 bg-gray-100 dark:bg-gray-700 dark:text-gray-200';
        }

        function fulfillmentBadge(status) {
            return `<span class="px-2.5 py-1 text-xs font-semibold rounded-full ${getFulfillmentBadgeClass(status)}">${getFulfillmentLabel(status)}</span>`;
        }

        function orderItemVendorName(item) {
            if (item.commission_vendor_type === 'factory') {
                return item.product?.factory?.name || 'مصنع غير محدد';
            }

            if (item.commission_vendor_type === 'seller') {
                return item.product?.seller?.name || 'بائع غير محدد';
            }

            return 'بدون بائع';
        }

        function orderFulfillmentSummary(order) {
            const counts = (order.items || []).reduce((acc, item) => {
                const status = item.fulfillment_status || 'pending_review';
                acc[status] = (acc[status] || 0) + 1;
                return acc;
            }, {});

            return Object.entries(counts).map(([status, count]) => `<span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs ${getFulfillmentBadgeClass(status)}">${getFulfillmentLabel(status)}: ${count}</span>`).join(' ');
        }

        function updateAdminOrdersAlert(orders = []) {
            const badge = document.getElementById('admin-orders-alert');
            if (!badge) return;

            const pendingOrdersCount = orders.filter(order =>
                (order.items || []).some(item => (item.fulfillment_status || 'pending_review') === 'pending_review')
            ).length;

            badge.textContent = pendingOrdersCount > 99 ? '99+' : pendingOrdersCount;
            badge.title = `${pendingOrdersCount} اوردر بانتظار المراجعة`;
            badge.classList.toggle('hidden', pendingOrdersCount === 0);
        }

        const categoryState = {
            rows: [],
            selectedId: null,
            search: '',
            productSearch: '',
            loaded: false,
            searchTimer: null,
            productSearchTimer: null,
            editingId: null,
        };

        function categoryStatusBadge(category) {
            return category.is_active
                ? '<span class="px-3 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-700 dark:bg-green-500/20 dark:text-green-300">نشطة</span>'
                : '<span class="px-3 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-700 dark:bg-gray-700 dark:text-gray-300">غير نشطة</span>';
        }

        function isCategoryPhoto(value) {
            return /^https?:\/\//.test(value || '') || String(value || '').startsWith('/storage/') || /\.(png|jpe?g|webp|gif|svg)$/i.test(value || '');
        }

        function categoryIconMarkup(category) {
            if (isCategoryPhoto(category.icon)) {
                return `<img src="${escapeHtml(category.icon)}" alt="${escapeHtml(category.name)}" class="w-full h-full object-cover">`;
            }

            return `<i data-lucide="${escapeHtml(category.icon || 'folder')}" class="w-5 h-5"></i>`;
        }

        function categoryOptionRows(categories, parentId = null, prefix = '') {
            return categories
                .filter(category => String(category.parent_id || '') === String(parentId || ''))
                .flatMap(category => [
                    { id: category.id, label: `${prefix}${category.name}` },
                    ...categoryOptionRows(categories, category.id, `${prefix}-- `),
                ]);
        }

        function categoryOptionsHtml(categories, placeholder = 'اختر الفئة') {
            return `<option value="">${placeholder}</option>` + categoryOptionRows(categories)
                .map(category => `<option value="${category.id}">${escapeHtml(category.label)}</option>`)
                .join('');
        }

        function renderCategoryRows() {
            const tbody = document.getElementById('category-table-body');
            if (!tbody) return;

            if (!categoryState.rows.length) {
                tbody.innerHTML = '<tr><td colspan="5" class="p-6 text-center text-gray-500">لا توجد فئات</td></tr>';
                return;
            }

            tbody.innerHTML = categoryState.rows.map(category => {
                const active = Number(category.id) === Number(categoryState.selectedId);
                return `
                    <tr class="category-row cursor-pointer hover:bg-gray-50 dark:hover:bg-gray-700/50 ${active ? 'bg-rose-50 dark:bg-rose-500/10' : ''}" data-id="${category.id}">
                        <td class="p-4">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-lg bg-rose-100 dark:bg-rose-500/20 text-rose-500 flex items-center justify-center overflow-hidden">
                                    ${categoryIconMarkup(category)}
                                </div>
                                <div>
                                    <p class="font-bold text-gray-800 dark:text-white">${escapeHtml(category.name)}</p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">${escapeHtml(category.slug || '-')}</p>
                                </div>
                            </div>
                        </td>
                        <td class="p-4 text-gray-600 dark:text-gray-300">${escapeHtml(category.parent?.name || '-')}</td>
                        <td class="p-4 text-gray-800 dark:text-gray-200 font-bold">${Number(category.products_count || 0)}</td>
                        <td class="p-4">${categoryStatusBadge(category)}</td>
                        <td class="p-4 text-center">
                            <button type="button" class="edit-category-btn p-2 text-blue-500 hover:text-blue-700 rounded-lg hover:bg-blue-100 dark:hover:bg-blue-800/50 transition-colors" data-id="${category.id}">
                                <i data-lucide="file-edit" class="w-5 h-5"></i>
                            </button>
                        </td>
                    </tr>
                `;
            }).join('');
            lucide.createIcons();
        }

        function renderSelectedCategoryHeader(category) {
            document.getElementById('selected-category-title').textContent = category?.name || 'اختر فئة';
            document.getElementById('selected-category-meta').textContent = category
                ? `${category.slug || '-'}${category.parent?.name ? ' - ' + category.parent.name : ''}`
                : '';
            document.getElementById('selected-category-count').textContent = Number(category?.products_count || 0);
        }

        async function loadCategoriesPage(search = categoryState.search) {
            try {
                categoryState.search = search;
                const params = new URLSearchParams();
                if (search) params.set('search', search);
                const categories = await adminRequest(`/categories${params.toString() ? `?${params}` : ''}`);
                categoryState.rows = categories || [];
                categoryState.loaded = true;
                if (!categoryState.selectedId || !categoryState.rows.some(category => Number(category.id) === Number(categoryState.selectedId))) {
                    categoryState.selectedId = categoryState.rows[0]?.id || null;
                }
                renderCategoryRows();
                await selectCategory(categoryState.selectedId, false);
            } catch (err) {
                const tbody = document.getElementById('category-table-body');
                if (tbody) tbody.innerHTML = `<tr><td colspan="5" class="p-6 text-center text-red-500">فشل تحميل الفئات: ${escapeHtml(err.message)}</td></tr>`;
            }
        }

        async function selectCategory(categoryId, rerenderRows = true) {
            const tbody = document.getElementById('category-products-table-body');
            if (!categoryId) {
                renderSelectedCategoryHeader(null);
                if (tbody) tbody.innerHTML = '<tr><td colspan="5" class="p-6 text-center text-gray-500">اختر فئة لعرض المنتجات</td></tr>';
                return;
            }

            categoryState.selectedId = categoryId;
            const category = categoryState.rows.find(row => Number(row.id) === Number(categoryId));
            renderSelectedCategoryHeader(category);
            if (rerenderRows) renderCategoryRows();
            await loadCategoryProducts();
        }

        async function loadCategoryProducts() {
            const tbody = document.getElementById('category-products-table-body');
            if (!tbody || !categoryState.selectedId) return;

            tbody.innerHTML = '<tr><td colspan="5" class="p-6 text-center text-gray-500">جاري تحميل المنتجات...</td></tr>';

            try {
                const params = new URLSearchParams({ category_id: categoryState.selectedId, per_page: 100 });
                if (categoryState.productSearch) params.set('search', categoryState.productSearch);
                const result = await adminRequest(`/products?${params}`);
                const products = result.data || [];

                if (!products.length) {
                    tbody.innerHTML = '<tr><td colspan="5" class="p-6 text-center text-gray-500">لا توجد منتجات في هذه الفئة</td></tr>';
                    return;
                }

                tbody.innerHTML = products.map(product => `
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50">
                        <td class="p-4">
                            <img src="${escapeHtml(product.image || 'https://placehold.co/64x64/FFF687/F6416C?text=P')}" alt="${escapeHtml(product.name)}" class="w-14 h-14 rounded-md object-cover">
                        </td>
                        <td class="p-4">
                            <p class="font-semibold text-gray-800 dark:text-white">${escapeHtml(product.name)}</p>
                            <p class="text-xs text-gray-500 dark:text-gray-400">${escapeHtml(product.sku || '#' + product.id)}</p>
                        </td>
                        <td class="p-4 text-gray-700 dark:text-gray-300">${escapeHtml(product.seller?.name || product.factory?.name || '-')}</td>
                        <td class="p-4 text-gray-800 dark:text-gray-200 font-bold">${formatMoney(product.price)}</td>
                        <td class="p-4 text-center">
                            <button onclick="editProduct(${product.id})" class="p-2 text-blue-500 hover:text-blue-700 rounded-lg hover:bg-blue-100 dark:hover:bg-blue-800/50 transition-colors">
                                <i data-lucide="file-edit" class="w-5 h-5"></i>
                            </button>
                        </td>
                    </tr>
                `).join('');
                lucide.createIcons();
            } catch (err) {
                tbody.innerHTML = `<tr><td colspan="5" class="p-6 text-center text-red-500">فشل تحميل منتجات الفئة: ${escapeHtml(err.message)}</td></tr>`;
            }
        }

        async function loadAdminCategoriesForSelect(placeholder = 'اختر الفئة') {
            const categories = await adminRequest('/categories');
            return categoryOptionsHtml(categories || [], placeholder);
        }

        function setCategoryPreview(src = '') {
            const preview = document.getElementById('category-icon-preview');
            const placeholderIcon = preview?.nextElementSibling;
            if (!preview) return;

            preview.src = src;
            preview.classList.toggle('hidden', !src);
            placeholderIcon?.classList.toggle('hidden', !!src);
        }

        function resetCategoryForm(mode = 'create') {
            document.getElementById('category-form').reset();
            categoryState.editingId = null;
            document.getElementById('category-modal-title').textContent = mode === 'edit' ? 'تعديل الفئة' : 'إضافة فئة جديدة';
            document.getElementById('category-submit-btn').textContent = mode === 'edit' ? 'حفظ التعديلات' : 'حفظ الفئة';
            document.getElementById('category-active').checked = true;
            const successBox = document.getElementById('category-success');
            successBox.textContent = mode === 'edit' ? 'تم تعديل الفئة' : 'تمت إضافة الفئة';
            successBox.classList.add('hidden');
            document.getElementById('category-parent').innerHTML = categoryOptionsHtml(categoryState.rows, 'بدون فئة رئيسية');
            setCategoryPreview('');
        }

        function showCategoryModal() {
            const modal = document.getElementById('category-modal');
            const content = document.getElementById('category-modal-content');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            requestAnimationFrame(() => {
                content.style.transform = 'scale(1)';
                content.style.opacity = '1';
            });
            lucide.createIcons();
        }

        function openCategoryModal() {
            resetCategoryForm('create');
            showCategoryModal();
        }

        function openEditCategoryModal(categoryId) {
            const category = categoryState.rows.find(row => Number(row.id) === Number(categoryId));
            if (!category) return;

            resetCategoryForm('edit');
            categoryState.editingId = category.id;
            document.getElementById('category-name').value = category.name || '';
            document.getElementById('category-description').value = category.description || '';
            document.getElementById('category-sort-order').value = category.sort_order ?? 0;
            document.getElementById('category-active').checked = !!category.is_active;
            document.getElementById('category-parent').innerHTML = categoryOptionsHtml(
                categoryState.rows.filter(row => Number(row.id) !== Number(category.id)),
                'بدون فئة رئيسية'
            );
            document.getElementById('category-parent').value = category.parent_id || '';

            if (isCategoryPhoto(category.icon)) {
                setCategoryPreview(category.icon);
            }

            showCategoryModal();
        }

        function closeCategoryModal() {
            const modal = document.getElementById('category-modal');
            const content = document.getElementById('category-modal-content');
            content.style.transform = 'scale(0.95)';
            content.style.opacity = '0';
            setTimeout(() => {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            }, 180);
        }

        async function saveCategory(event) {
            event.preventDefault();
            const formData = new FormData();
            const iconFile = document.getElementById('category-icon-image').files[0];
            formData.append('name', document.getElementById('category-name').value.trim());
            formData.append('description', document.getElementById('category-description').value.trim());
            formData.append('parent_id', document.getElementById('category-parent').value || '');
            formData.append('sort_order', document.getElementById('category-sort-order').value || '0');
            formData.append('is_active', document.getElementById('category-active').checked ? '1' : '0');
            if (iconFile) formData.append('icon_image', iconFile);
            const isEditing = !!categoryState.editingId;
            if (isEditing) formData.append('_method', 'PATCH');

            try {
                const result = await adminRequest(isEditing ? `/categories/${categoryState.editingId}` : '/categories', {
                    method: 'POST',
                    body: formData,
                });
                document.getElementById('category-success').classList.remove('hidden');
                categoryState.selectedId = result.category?.id || categoryState.selectedId;
                const searchInput = document.getElementById('category-search');
                if (searchInput) searchInput.value = '';
                await loadCategoriesPage('');
                setTimeout(closeCategoryModal, 700);
            } catch (err) {
                alert('فشل إضافة الفئة: ' + err.message);
            }
        }

        const currencyState = {
            rows: [],
            search: '',
            loaded: false,
            searchTimer: null,
            editingId: null,
        };

        function currencyFlagMarkup(currency) {
            if (currency.flag_image) {
                return `<img src="${escapeHtml(currency.flag_image)}" alt="${escapeHtml(currency.country_name)}" class="w-full h-full object-cover">`;
            }

            return '<i data-lucide="globe-2" class="w-5 h-5"></i>';
        }

        function currencyBadges(currency) {
            const badges = [
                currency.is_active
                    ? '<span class="px-3 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-700 dark:bg-green-500/20 dark:text-green-300">نشطة</span>'
                    : '<span class="px-3 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-700 dark:bg-gray-700 dark:text-gray-300">غير نشطة</span>',
            ];

            if (currency.is_default) {
                badges.push('<span class="px-3 py-1 text-xs font-semibold rounded-full bg-rose-100 text-rose-700 dark:bg-rose-500/20 dark:text-rose-300">افتراضية</span>');
            }

            if (currency.is_usd_only) {
                badges.push('<span class="px-3 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-700 dark:bg-blue-500/20 dark:text-blue-300">دولار فقط</span>');
            }

            return `<div class="flex flex-wrap gap-2">${badges.join('')}</div>`;
        }

        function renderCurrencyRows() {
            const tbody = document.getElementById('currency-table-body');
            if (!tbody) return;

            if (!currencyState.rows.length) {
                tbody.innerHTML = '<tr><td colspan="6" class="p-6 text-center text-gray-500">لا توجد عملات</td></tr>';
                return;
            }

            tbody.innerHTML = currencyState.rows.map(currency => `
                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50">
                    <td class="p-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-rose-100 dark:bg-rose-500/20 text-rose-500 flex items-center justify-center overflow-hidden">
                                ${currencyFlagMarkup(currency)}
                            </div>
                            <div>
                                <p class="font-bold text-gray-800 dark:text-white">${escapeHtml(currency.country_name)}</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400">${escapeHtml(currency.country_code)}</p>
                            </div>
                        </div>
                    </td>
                    <td class="p-4">
                        <p class="font-bold text-gray-800 dark:text-white">${escapeHtml(currency.currency_code)}</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400">${Number(currency.decimal_places ?? 2)} decimals</p>
                    </td>
                    <td class="p-4 text-gray-800 dark:text-gray-200 font-semibold">${Number(currency.usd_rate || 0).toLocaleString('en-US', { maximumFractionDigits: 4 })} ${escapeHtml(currency.currency_code)}</td>
                    <td class="p-4">${currencyBadges(currency)}</td>
                    <td class="p-4 text-gray-800 dark:text-gray-200">${Number(currency.sort_order || 0)}</td>
                    <td class="p-4 text-center">
                        <button type="button" class="edit-currency-btn p-2 text-blue-500 hover:text-blue-700 rounded-lg hover:bg-blue-100 dark:hover:bg-blue-800/50 transition-colors" data-id="${currency.id}">
                            <i data-lucide="file-edit" class="w-5 h-5"></i>
                        </button>
                    </td>
                </tr>
            `).join('');
            lucide.createIcons();
        }

        async function loadCurrenciesPage(search = currencyState.search) {
            try {
                currencyState.search = search;
                const params = new URLSearchParams();
                if (search) params.set('search', search);
                const currencies = await adminRequest(`/currencies${params.toString() ? `?${params}` : ''}`);
                currencyState.rows = Array.isArray(currencies) ? currencies : [];
                currencyState.loaded = true;
                renderCurrencyRows();
            } catch (err) {
                const tbody = document.getElementById('currency-table-body');
                if (tbody) tbody.innerHTML = `<tr><td colspan="6" class="p-6 text-center text-red-500">فشل تحميل العملات: ${escapeHtml(err.message)}</td></tr>`;
            }
        }

        function setCurrencyPreview(src = '') {
            const preview = document.getElementById('currency-flag-preview');
            const placeholderIcon = preview?.nextElementSibling;
            if (!preview) return;

            preview.src = src;
            preview.classList.toggle('hidden', !src);
            placeholderIcon?.classList.toggle('hidden', !!src);
        }

        function resetCurrencyForm(mode = 'create') {
            document.getElementById('currency-form').reset();
            currencyState.editingId = null;
            document.getElementById('currency-id').value = '';
            document.getElementById('currency-modal-title').textContent = mode === 'edit' ? 'تعديل العملة' : 'إضافة عملة جديدة';
            document.getElementById('currency-submit-btn').textContent = mode === 'edit' ? 'حفظ التعديلات' : 'حفظ العملة';
            document.getElementById('currency-decimal-places').value = 2;
            document.getElementById('currency-sort-order').value = 0;
            document.getElementById('currency-usd-only').checked = false;
            document.getElementById('currency-default').checked = false;
            document.getElementById('currency-active').checked = true;
            const successBox = document.getElementById('currency-success');
            successBox.textContent = mode === 'edit' ? 'تم تعديل العملة' : 'تمت إضافة العملة';
            successBox.classList.add('hidden');
            setCurrencyPreview('');
        }

        function showCurrencyModal() {
            const modal = document.getElementById('currency-modal');
            const content = document.getElementById('currency-modal-content');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            requestAnimationFrame(() => {
                content.style.transform = 'scale(1)';
                content.style.opacity = '1';
            });
            lucide.createIcons();
        }

        function openCurrencyModal() {
            resetCurrencyForm('create');
            showCurrencyModal();
        }

        function openEditCurrencyModal(currencyId) {
            const currency = currencyState.rows.find(row => Number(row.id) === Number(currencyId));
            if (!currency) return;

            resetCurrencyForm('edit');
            currencyState.editingId = currency.id;
            document.getElementById('currency-id').value = currency.id;
            document.getElementById('currency-country-name').value = currency.country_name || '';
            document.getElementById('currency-country-code').value = currency.country_code || '';
            document.getElementById('currency-code').value = currency.currency_code || '';
            document.getElementById('currency-usd-rate').value = currency.usd_rate ?? '';
            document.getElementById('currency-decimal-places').value = currency.decimal_places ?? 2;
            document.getElementById('currency-sort-order').value = currency.sort_order ?? 0;
            document.getElementById('currency-usd-only').checked = !!currency.is_usd_only;
            document.getElementById('currency-default').checked = !!currency.is_default;
            document.getElementById('currency-active').checked = !!currency.is_active;
            setCurrencyPreview(currency.flag_image || '');
            showCurrencyModal();
        }

        function closeCurrencyModal() {
            const modal = document.getElementById('currency-modal');
            const content = document.getElementById('currency-modal-content');
            content.style.transform = 'scale(0.95)';
            content.style.opacity = '0';
            setTimeout(() => {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            }, 180);
        }

        async function saveCurrency(event) {
            event.preventDefault();
            const formData = new FormData();
            const flagFile = document.getElementById('currency-flag-image').files[0];
            const submitBtn = document.getElementById('currency-submit-btn');
            const isEditing = !!currencyState.editingId;

            formData.append('country_name', document.getElementById('currency-country-name').value.trim());
            formData.append('country_code', document.getElementById('currency-country-code').value.trim().toLowerCase());
            formData.append('currency_code', document.getElementById('currency-code').value.trim().toUpperCase());
            formData.append('usd_rate', document.getElementById('currency-usd-rate').value || '0');
            formData.append('decimal_places', document.getElementById('currency-decimal-places').value || '2');
            formData.append('sort_order', document.getElementById('currency-sort-order').value || '0');
            formData.append('is_usd_only', document.getElementById('currency-usd-only').checked ? '1' : '0');
            formData.append('is_default', document.getElementById('currency-default').checked ? '1' : '0');
            formData.append('is_active', document.getElementById('currency-active').checked ? '1' : '0');
            if (flagFile) formData.append('flag_image', flagFile);
            if (isEditing) formData.append('_method', 'PATCH');

            submitBtn.disabled = true;

            try {
                await adminRequest(isEditing ? `/currencies/${currencyState.editingId}` : '/currencies', {
                    method: 'POST',
                    body: formData,
                });
                document.getElementById('currency-success').classList.remove('hidden');
                const searchInput = document.getElementById('currency-search');
                if (searchInput) searchInput.value = '';
                await loadCurrenciesPage('');
                window.TradyCurrency?.loadCurrencies?.({ force: true });
                setTimeout(closeCurrencyModal, 700);
            } catch (err) {
                alert('فشل حفظ العملة: ' + err.message);
            } finally {
                submitBtn.disabled = false;
            }
        }

        // Load Products
        async function loadProducts() {
            try {
                const data = await adminRequest('/products');
                const tbody = document.getElementById('product-table-body');
                if (!tbody) return;
                
                if (!data.data || data.data.length === 0) {
                    tbody.innerHTML = `<tr><td colspan="7" class="p-4 text-center text-gray-500">لا توجد منتجات</td></tr>`;
                    return;
                }
                
                tbody.innerHTML = data.data.map(product => `
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50" data-id="${product.id}">
                        <td class="p-4">
                            <img src="${product.image || 'https://placehold.co/64x64/FFF687/F6416C?text=P'}" alt="${product.name}" class="w-16 h-16 rounded-md object-cover">
                        </td>
                        <td class="p-4 text-gray-800 dark:text-gray-200">${product.sku || '#' + product.id}</td>
                        <td class="p-4 text-gray-800 dark:text-gray-200 font-medium">${product.name}</td>
                        <td class="p-4 text-gray-800 dark:text-gray-200">${product.price} ج.م</td>
                        <td class="p-4 text-gray-800 dark:text-gray-200">${product.seller?.name || '-'}</td>
                        <td class="p-4 text-center">
                            <button onclick="editProduct(${product.id})" class="p-2 text-blue-500 hover:text-blue-700 dark:text-blue-400 dark:hover:text-blue-300 rounded-lg hover:bg-blue-100 dark:hover:bg-blue-800/50 transition-colors">
                                <i data-lucide="file-edit" class="w-5 h-5"></i>
                            </button>
                            <button onclick="deleteProduct(${product.id})" class="p-2 text-red-500 hover:text-red-700 dark:text-red-400 dark:hover:text-red-300 rounded-lg hover:bg-red-100 dark:hover:bg-red-800/50 transition-colors">
                                <i data-lucide="trash-2" class="w-5 h-5"></i>
                            </button>
                        </td>
                    </tr>
                `).join('');
                lucide.createIcons();
            } catch (err) {
                console.error('Failed to load products:', err);
            }
        }

        // Load Orders
        async function loadOrders() {
            try {
                const data = await adminRequest('/orders');
                const orders = data.data || [];
                updateAdminOrdersAlert(orders);
                const tbody = document.getElementById('order-table-body');
                if (!tbody) return;
                
                if (orders.length === 0) {
                    tbody.innerHTML = `<tr><td colspan="7" class="p-4 text-center text-gray-500">لا توجد طلبات</td></tr>`;
                    return;
                }
                
                tbody.innerHTML = orders.map(order => `
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 cursor-pointer" onclick="viewOrder(${order.id})">
                        <td class="p-4 text-gray-800 dark:text-gray-200">#${order.id}</td>
                        <td class="p-4 text-gray-800 dark:text-gray-200 font-medium">${order.user?.name || 'عميل'}</td>
                        <td class="p-4 text-gray-800 dark:text-gray-200">${new Date(order.created_at).toLocaleDateString('ar-EG')}</td>
                        <td class="p-4 text-gray-800 dark:text-gray-200">
                            <div class="font-semibold">${order.items?.length || 0}</div>
                            <div class="mt-1 flex flex-wrap gap-1">${orderFulfillmentSummary(order)}</div>
                        </td>
                        <td class="p-4"><span class="px-3 py-1 text-sm font-semibold ${getStatusBadgeClass(order.status)} rounded-full">${getStatusLabel(order.status)}</span></td>
                        <td class="p-4 text-gray-800 dark:text-gray-200 font-bold">${order.total} ج.م</td>
                        <td class="p-4 text-center">
                            <button onclick="event.stopPropagation(); viewOrder(${order.id})" class="p-2 text-rose-500 hover:text-rose-700 rounded-lg hover:bg-rose-100 dark:hover:bg-rose-500/20 transition-colors">
                                <i data-lucide="eye" class="w-5 h-5"></i>
                            </button>
                        </td>
                    </tr>
                `).join('');
                lucide.createIcons();
            } catch (err) {
                console.error('Failed to load orders:', err);
            }
        }

        async function loadCommissions() {
            try {
                const params = new URLSearchParams();
                const from = document.getElementById('from-date')?.value;
                const to = document.getElementById('to-date')?.value;
                if (from) params.set('from', from);
                if (to) params.set('to', to);

                const result = await adminRequest(`/commissions${params.toString() ? `?${params}` : ''}`);
                const tbody = document.getElementById('commissions-table-body');
                if (!tbody) return;

                if (!result.data || result.data.length === 0) {
                    tbody.innerHTML = '<tr><td colspan="7" class="p-4 text-center text-gray-500">لا توجد عمولات</td></tr>';
                    return;
                }

                tbody.innerHTML = result.data.map(row => `
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 cursor-pointer" onclick="editCommission(${row.order_id}, '${row.vendor_type}', ${row.vendor_id}, ${row.cut_percentage})">
                        <td class="p-4 text-gray-800 dark:text-gray-200">${escapeHtml(row.order_number || '#' + row.order_id)}</td>
                        <td class="p-4 text-gray-800 dark:text-gray-200">${escapeHtml(row.date || '-')}</td>
                        <td class="p-4 text-gray-800 dark:text-gray-200 font-medium">${escapeHtml(row.vendor_name || '-')}</td>
                        <td class="p-4 text-gray-800 dark:text-gray-200">${formatMoney(row.commissionable_total)}</td>
                        <td class="p-4 text-green-600 dark:text-green-400 font-bold">${formatMoney(row.cut_amount)}</td>
                        <td class="p-4 text-gray-800 dark:text-gray-200">${Number(row.cut_percentage || 0).toFixed(2)}%</td>
                        <td class="p-4">
                            <button onclick="event.stopPropagation(); editCommission(${row.order_id}, '${row.vendor_type}', ${row.vendor_id}, ${row.cut_percentage})" class="p-2 text-blue-500 hover:text-blue-700 rounded-lg hover:bg-blue-100 transition-colors">
                                <i data-lucide="percent" class="w-5 h-5"></i>
                            </button>
                        </td>
                    </tr>
                `).join('');
                lucide.createIcons();
            } catch (err) {
                console.error('Failed to load commissions:', err);
            }
        }

        async function editCommission(orderId, vendorType, vendorId, currentPercentage) {
            const nextPercentage = prompt('نسبة العمولة لهذا الاوردر فقط (%)', Number(currentPercentage || 0).toFixed(2));
            if (nextPercentage === null) return;

            try {
                await adminRequest(`/orders/${orderId}/commission`, {
                    method: 'PATCH',
                    body: JSON.stringify({
                        vendor_type: vendorType,
                        vendor_id: vendorId,
                        cut_percentage: parseFloat(nextPercentage) || 0,
                    }),
                });
                await loadCommissions();
                await loadOrders();
            } catch (err) {
                alert('فشل تعديل العمولة: ' + err.message);
            }
        }

        function escapeHtml(value) {
            return String(value ?? '').replace(/[&<>"']/g, (char) => ({
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;',
            }[char]));
        }

        function normalizeOrderOptionsInput(options) {
            if (typeof options === 'string') {
                try {
                    options = JSON.parse(options);
                } catch (error) {
                    options = [];
                }
            }

            if (!Array.isArray(options)) return [];

            return options.map(option => {
                const name = String(option?.name || '').trim();
                const values = Array.isArray(option?.values)
                    ? option.values.map(value => String(value).trim()).filter(Boolean)
                    : [];

                return name && values.length ? { name, values: [...new Set(values)] } : null;
            }).filter(Boolean);
        }

        function formatOrderOptionsInput(options) {
            return normalizeOrderOptionsInput(options)
                .map(option => `${option.name}: ${option.values.join(', ')}`)
                .join('\n');
        }

        function parseOrderOptionsInput(value) {
            const text = String(value || '').trim();
            if (!text) return [];

            if (text.startsWith('[')) {
                return normalizeOrderOptionsInput(JSON.parse(text));
            }

            return normalizeOrderOptionsInput(text.split('\n').map(line => {
                const separatorIndex = line.indexOf(':');
                if (separatorIndex === -1) return null;

                return {
                    name: line.slice(0, separatorIndex),
                    values: line.slice(separatorIndex + 1).split(','),
                };
            }).filter(Boolean));
        }

        async function loadExpenses() {
            try {
                const result = await adminRequest('/expenses');
                const container = document.getElementById('expenses-list');
                if (!container) return;

                const rows = result.data || [];
                container.innerHTML = rows.length ? rows.map(expense => expenseCard(expense)).join('') :
                    '<div class="bg-white dark:bg-[#162535] p-4 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 text-center text-gray-500 dark:text-gray-400">لا توجد مصروفات بعد</div>';
                lucide.createIcons();
            } catch (err) {
                console.error('Failed to load expenses:', err);
            }
        }

        function expenseCard(expense) {
            const date = expense.expense_date || (expense.created_at || '').slice(0, 10) || '-';
            const amount = formatMoney(expense.amount);

            return `
                <div class="expense-item bg-white dark:bg-[#162535] p-4 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 flex items-center justify-between cursor-pointer hover:shadow-xl transition-shadow"
                    data-title="${escapeHtml(expense.title)}"
                    data-date="${escapeHtml(date)}"
                    data-amount="${escapeHtml('-' + amount)}"
                    data-category="${escapeHtml(expense.category || '-')}"
                    data-details="${escapeHtml(expense.details || '-')}">
                    <div class="flex items-center">
                        <div class="bg-red-100 dark:bg-red-500/20 p-3 rounded-lg ml-4">
                            <i data-lucide="receipt" class="w-6 h-6 text-red-500"></i>
                        </div>
                        <div>
                            <p class="font-bold text-gray-800 dark:text-white">${escapeHtml(expense.title)}</p>
                            <p class="text-sm text-gray-500 dark:text-gray-400">${escapeHtml(date)}</p>
                        </div>
                    </div>
                    <p class="font-bold text-lg text-red-600 dark:text-red-400">-${amount}</p>
                </div>
            `;
        }

        async function loadDebts() {
            try {
                const result = await adminRequest('/debts');
                const tbody = document.getElementById('debt-table-body');
                if (!tbody) return;

                document.getElementById('total-debts-amount').textContent = formatMoney(result.totals?.total);
                document.getElementById('factory-debts-amount').textContent = formatMoney(result.totals?.factories);
                document.getElementById('seller-debts-amount').textContent = formatMoney(result.totals?.sellers);

                const rows = result.data || [];
                latestDebtRows = rows;
                tbody.innerHTML = rows.length ? rows.map(row => `
                    <tr class="debt-row hover:bg-gray-50 dark:hover:bg-gray-700/50 cursor-pointer" data-vendor-type="${row.vendor_type}" data-vendor-id="${row.vendor_id}">
                        <td class="p-4 text-gray-800 dark:text-gray-200 font-medium">
                            ${escapeHtml(row.vendor_name || '-')}
                            <div class="text-xs text-gray-500">${escapeHtml(row.phone || row.email || '')}</div>
                        </td>
                        <td class="p-4">${debtTypeBadge(row.vendor_type)}</td>
                        <td class="p-4 text-red-600 dark:text-red-400 font-bold">${formatMoney(row.amount_due)}</td>
                    </tr>
                `).join('') : '<tr><td colspan="3" class="p-4 text-center text-gray-500">لا توجد مديونيات</td></tr>';
                lucide.createIcons();
            } catch (err) {
                console.error('Failed to load debts:', err);
            }
        }

        function openDebtPayoutModal(debt) {
            const modal = document.getElementById('debt-payout-modal');
            const content = document.getElementById('debt-payout-modal-content');
            document.getElementById('debt-payout-form').reset();
            document.getElementById('debt-payout-vendor-type').value = debt.vendor_type;
            document.getElementById('debt-payout-vendor-id').value = debt.vendor_id;
            document.getElementById('debt-payout-vendor').textContent = `${debt.vendor_name} - ${debt.vendor_type === 'factory' ? 'مصنع' : 'بائع'}`;
            document.getElementById('debt-payout-due').textContent = formatMoney(debt.amount_due);
            document.getElementById('debt-payout-reserved').textContent = formatMoney(debt.reserved);
            document.getElementById('debt-payout-withdrawn').textContent = formatMoney(debt.withdrawn);
            document.getElementById('debt-payout-amount').value = Number(debt.amount_due || 0).toFixed(2);
            document.getElementById('debt-payout-amount').max = Number(debt.amount_due || 0).toFixed(2);
            document.getElementById('debt-payout-bank-name').value = debt.bank_name || '';
            document.getElementById('debt-payout-bank-account').value = debt.bank_account || '';
            document.getElementById('debt-payout-bank-iban').value = debt.bank_iban || '';
            document.getElementById('debt-payout-online-payment').value = debt.online_payment || '';
            modal.dataset.bankName = debt.bank_name || '';
            modal.dataset.bankAccount = debt.bank_account || '';
            modal.dataset.bankIban = debt.bank_iban || '';
            modal.dataset.onlinePayment = debt.online_payment || '';
            updateDebtPayoutFields();
            modal.classList.remove('hidden');
            requestAnimationFrame(() => {
                content.style.transform = 'scale(1)';
                content.style.opacity = '1';
            });
            lucide.createIcons();
        }

        function closeDebtPayoutModal() {
            const modal = document.getElementById('debt-payout-modal');
            const content = document.getElementById('debt-payout-modal-content');
            content.style.transform = 'scale(0.95)';
            content.style.opacity = '0';
            setTimeout(() => modal.classList.add('hidden'), 200);
        }

        function updateDebtPayoutFields() {
            const method = document.getElementById('debt-payout-method').value;
            const modal = document.getElementById('debt-payout-modal');
            const savedDetails = document.getElementById('debt-payout-saved-details');
            document.getElementById('debt-payout-bank-fields').classList.toggle('hidden', method !== 'custom_bank');
            document.getElementById('debt-payout-online-field').classList.toggle('hidden', method !== 'custom_online_payment');

            if (method === 'saved_bank') {
                savedDetails.textContent = [modal.dataset.bankName, modal.dataset.bankAccount, modal.dataset.bankIban].filter(Boolean).join(' / ') || 'لا توجد بيانات بنك محفوظة';
            } else if (method === 'saved_online_payment') {
                savedDetails.textContent = modal.dataset.onlinePayment || 'لا يوجد رقم دفع إلكتروني محفوظ';
            } else {
                savedDetails.textContent = 'سيتم استخدام البيانات التي تدخلها هنا لهذا الدفع فقط.';
            }
        }

        async function submitDebtPayout(e) {
            e.preventDefault();
            const proofFile = document.getElementById('debt-payout-proof').files[0];
            if (!proofFile) {
                alert('ارفع صورة إثبات التحويل أولا');
                return;
            }

            const formData = new FormData();
            formData.append('vendor_type', document.getElementById('debt-payout-vendor-type').value);
            formData.append('vendor_id', document.getElementById('debt-payout-vendor-id').value);
            formData.append('amount', document.getElementById('debt-payout-amount').value);
            formData.append('payout_method', document.getElementById('debt-payout-method').value);
            formData.append('bank_name', document.getElementById('debt-payout-bank-name').value);
            formData.append('bank_account', document.getElementById('debt-payout-bank-account').value);
            formData.append('bank_iban', document.getElementById('debt-payout-bank-iban').value);
            formData.append('online_payment', document.getElementById('debt-payout-online-payment').value);
            formData.append('admin_note', document.getElementById('debt-payout-note').value);
            formData.append('proof_image', proofFile);

            try {
                await adminRequest('/debts/pay', {
                    method: 'POST',
                    body: formData,
                });
                closeDebtPayoutModal();
                await Promise.all([loadDebts(), loadWithdrawals()]);
            } catch (err) {
                alert('فشل تسجيل الدفع: ' + err.message);
            }
        }

        function debtTypeBadge(type) {
            if (type === 'factory') {
                return '<span class="px-3 py-1 text-sm font-semibold text-blue-800 bg-blue-100 dark:bg-blue-500/20 dark:text-blue-300 rounded-full">مصنع</span>';
            }

            return '<span class="px-3 py-1 text-sm font-semibold text-green-800 bg-green-100 dark:bg-green-500/20 dark:text-green-300 rounded-full">بائع</span>';
        }

        async function loadWithdrawals() {
            try {
                const result = await adminRequest('/withdrawals');
                const tbody = document.getElementById('withdrawal-table-body');
                if (!tbody) return;

                const rows = result.data || [];
                if (!rows.length) {
                    tbody.innerHTML = '<tr><td colspan="7" class="p-4 text-center text-gray-500">لا توجد طلبات سحب</td></tr>';
                    return;
                }

                tbody.innerHTML = rows.map(row => `
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50">
                        <td class="p-4 text-gray-800 dark:text-gray-200 font-medium">
                            ${escapeHtml(row.vendor_name || row.user?.name || '-')}
                            <div class="text-xs text-gray-500">${row.vendor_type === 'factory' ? 'مصنع' : 'بائع'} - ${escapeHtml(row.user?.phone || row.user?.email || '')}</div>
                        </td>
                        <td class="p-4 text-gray-800 dark:text-gray-200 font-bold">${formatMoney(row.amount)}</td>
                        <td class="p-4 text-gray-800 dark:text-gray-200">${withdrawalSourceLabel(row.source)} - ${withdrawalMethodLabel(row.payout_method)}</td>
                        <td class="p-4 text-gray-800 dark:text-gray-200 ltr text-left">${withdrawalDetailsText(row.payout_details)}</td>
                        <td class="p-4">${withdrawalAdminStatusBadge(row.status)}</td>
                        <td class="p-4">${row.admin_proof_image ? `<a href="${row.admin_proof_image}" target="_blank" class="inline-flex items-center gap-2 text-blue-600 hover:text-blue-800"><i data-lucide="image" class="w-4 h-4"></i>عرض</a>` : '<span class="text-gray-400">لا يوجد</span>'}</td>
                        <td class="p-4">${withdrawalActions(row)}</td>
                    </tr>
                `).join('');
                lucide.createIcons();
            } catch (err) {
                console.error('Failed to load withdrawals:', err);
            }
        }

        function withdrawalActions(row) {
            if (row.status !== 'pending') {
                return '<span class="text-gray-400">تمت المراجعة</span>';
            }

            return `
                <div class="flex gap-2">
                    <button data-id="${row.id}" class="withdrawal-approve-btn p-2 text-white bg-green-500 rounded-lg hover:bg-green-600 transition-colors flex-1">
                        <i data-lucide="check" class="w-5 h-5 mx-auto"></i>
                    </button>
                    <button data-id="${row.id}" class="withdrawal-reject-btn p-2 text-white bg-red-500 rounded-lg hover:bg-red-600 transition-colors flex-1">
                        <i data-lucide="x" class="w-5 h-5 mx-auto"></i>
                    </button>
                </div>
            `;
        }

        async function approveWithdrawal(id) {
            const input = document.createElement('input');
            input.type = 'file';
            input.accept = 'image/*';
            input.onchange = async () => {
                try {
                    const formData = new FormData();
                    if (input.files[0]) formData.append('proof_image', input.files[0]);
                    await adminRequest(`/withdrawals/${id}/approve`, {
                        method: 'POST',
                        body: formData,
                    });
                    await loadWithdrawals();
                } catch (err) {
                    alert('فشل قبول طلب السحب: ' + err.message);
                }
            };

            if (confirm('هل تريد إرفاق صورة إثبات التحويل؟ اضغط موافق لاختيار صورة أو إلغاء للقبول بدون صورة.')) {
                input.click();
                return;
            }

            try {
                await adminRequest(`/withdrawals/${id}/approve`, {
                    method: 'POST',
                    body: new FormData(),
                });
                await loadWithdrawals();
            } catch (err) {
                alert('فشل قبول طلب السحب: ' + err.message);
            }
        }

        async function rejectWithdrawal(id) {
            const rejectionReason = prompt('سبب الرفض (اختياري)', '');
            if (rejectionReason === null) return;

            try {
                await adminRequest(`/withdrawals/${id}/reject`, {
                    method: 'PATCH',
                    body: JSON.stringify({ rejection_reason: rejectionReason }),
                });
                await loadWithdrawals();
            } catch (err) {
                alert('فشل رفض طلب السحب: ' + err.message);
            }
        }

        function withdrawalMethodLabel(method) {
            return {
                saved_bank: 'البنك المحفوظ',
                custom_bank: 'بنك آخر',
                saved_online_payment: 'الدفع الإلكتروني المحفوظ',
                custom_online_payment: 'دفع إلكتروني آخر',
            }[method] || method || '-';
        }

        function withdrawalSourceLabel(source) {
            return source === 'admin_payout' ? 'دفع مباشر' : 'طلب سحب';
        }

        function withdrawalDetailsText(details = {}) {
            details = details || {};
            if (details.online_payment) return escapeHtml(details.online_payment);
            return escapeHtml([details.bank_name, details.bank_account, details.bank_iban].filter(Boolean).join(' / ') || '-');
        }

        function withdrawalAdminStatusBadge(status) {
            const classes = {
                pending: 'text-orange-800 bg-orange-100 dark:bg-orange-500/20 dark:text-orange-300',
                approved: 'text-green-800 bg-green-100 dark:bg-green-500/20 dark:text-green-300',
                rejected: 'text-red-800 bg-red-100 dark:bg-red-500/20 dark:text-red-300',
            };
            const labels = { pending: 'قيد المراجعة', approved: 'تم التحويل', rejected: 'مرفوض' };
            return `<span class="px-3 py-1 text-sm font-semibold ${classes[status] || classes.pending} rounded-full">${labels[status] || status}</span>`;
        }

        // Load Factories & Sellers
        async function loadSuppliers() {
            try {
                const [factoriesData, sellersData] = await Promise.all([
                    adminRequest('/factories'),
                    adminRequest('/sellers')
                ]);
                
                const factories = factoriesData.data || [];
                const factoriesTbody = document.getElementById('factories-table-body');
                if (factoriesTbody) {
                    factoriesTbody.innerHTML = factories.length ? factories.map((s, i) => `
                        <tr class="supplier-row hover:bg-gray-50 dark:hover:bg-gray-700/50 cursor-pointer"
                            data-id="${escapeHtml(s.id)}" data-name="${escapeHtml(s.name)}" data-phone="${escapeHtml(s.phone)}"
                            data-email="${escapeHtml(s.email)}" data-description="${escapeHtml(s.description)}"
                            data-is-active="${s.is_active ? '1' : '0'}"
                            data-commission="${s.cut_percentage || 0}%" data-type="مصنع"
                            data-address="${escapeHtml(s.address)}" data-bank-name="${escapeHtml(s.bank_name)}"
                            data-bank-account="${escapeHtml(s.bank_account)}" data-bank-iban="${escapeHtml(s.bank_iban)}"
                            data-online-payment="${escapeHtml(s.online_payment || s.phone)}">
                            <td class="p-3 text-gray-800 dark:text-gray-200">F#${String(s.id).padStart(3, '0')}</td>
                            <td class="p-3 text-gray-800 dark:text-gray-200 font-medium">${escapeHtml(s.name)}</td>
                            <td class="p-3 text-gray-800 dark:text-gray-200">${escapeHtml(s.phone || '-')}</td>
                            <td class="p-3 text-gray-800 dark:text-gray-200">${s.cut_percentage || 0}%</td>
                        </tr>
                    `).join('') : '<tr><td colspan="4" class="p-3 text-center text-gray-500">لا توجد مصانع</td></tr>';
                }
                
                const sellers = sellersData.data || [];
                const sellersTbody = document.getElementById('sellers-table-body');
                if (sellersTbody) {
                    sellersTbody.innerHTML = sellers.length ? sellers.map((s, i) => `
                        <tr class="supplier-row hover:bg-gray-50 dark:hover:bg-gray-700/50 cursor-pointer"
                            data-id="${escapeHtml(s.id)}" data-name="${escapeHtml(s.name)}" data-phone="${escapeHtml(s.phone)}"
                            data-email="${escapeHtml(s.email)}" data-description="${escapeHtml(s.description)}"
                            data-is-active="${s.is_active ? '1' : '0'}"
                            data-commission="${s.cut_percentage || 0}%" data-type="بائع"
                            data-address="${escapeHtml(s.address)}" data-bank-name="${escapeHtml(s.bank_name)}"
                            data-bank-account="${escapeHtml(s.bank_account)}" data-bank-iban="${escapeHtml(s.bank_iban)}"
                            data-online-payment="${escapeHtml(s.online_payments || s.phone)}">
                            <td class="p-3 text-gray-800 dark:text-gray-200">S#${String(s.id).padStart(3, '0')}</td>
                            <td class="p-3 text-gray-800 dark:text-gray-200 font-medium">${escapeHtml(s.name)}</td>
                            <td class="p-3 text-gray-800 dark:text-gray-200">${escapeHtml(s.phone || '-')}</td>
                            <td class="p-3 text-gray-800 dark:text-gray-200">${s.cut_percentage || 0}%</td>
                        </tr>
                    `).join('') : '<tr><td colspan="4" class="p-3 text-center text-gray-500">لا توجد بائعين</td></tr>';
                }
            } catch (err) {
                console.error('Failed to load sellers/factories:', err);
            }
        }

        // Load Dashboard Stats
        async function loadDashboardStats() {
            try {
                await adminRequest('/dashboard/stats');
            } catch (err) {
                console.error('Failed to load stats:', err);
            }
        }

        async function loadSalesAnalytics() {
            try {
                const data = await adminRequest('/dashboard/sales-analytics');
                document.getElementById('sales-total-income').textContent = formatMoney(data.summary.total_sales);
                document.getElementById('sales-completed-orders').textContent = data.summary.completed_orders;
                document.getElementById('sales-new-customers').textContent = data.summary.new_customers;
                document.getElementById('sales-date-range').textContent = `${data.range.from} - ${data.range.to}`;

                renderSalesChart(data.daily_sales || []);
                renderTopCountries(data.top_countries || []);
                renderTopCustomers(data.top_customers || []);
                lucide.createIcons();
            } catch (err) {
                console.error('Failed to load sales analytics:', err);
            }
        }

        function formatMoney(value) {
            return `$${Number(value || 0).toFixed(2)}`;
        }

        function renderTopCountries(countries) {
            const container = document.getElementById('top-countries-list');
            container.innerHTML = countries.length ? countries.map(country => `
                <div class="flex items-center justify-between gap-3 p-3 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700/50">
                    <div>
                        <p class="font-medium text-gray-800 dark:text-gray-200">${escapeHtml(country.country)}</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400">${formatMoney(country.total_sales)}</p>
                    </div>
                    <span class="px-2 py-0.5 text-sm font-semibold text-rose-800 bg-rose-100 dark:bg-rose-500/20 dark:text-rose-300 rounded-full">${country.orders_count}</span>
                </div>
            `).join('') : '<p class="text-gray-500 text-center p-4">لا توجد بيانات دول بعد</p>';
        }

        function renderTopCustomers(customers) {
            const container = document.getElementById('top-customers-list');
            container.innerHTML = customers.length ? customers.map(customer => `
                <div class="flex items-center justify-between gap-3 p-3 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700/50">
                    <div>
                        <p class="font-medium text-gray-800 dark:text-gray-200">${escapeHtml(customer.name)}</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400">${escapeHtml(customer.email)} · ${customer.orders_count} orders</p>
                    </div>
                    <span class="font-bold text-gray-600 dark:text-gray-300">${formatMoney(customer.total_sales)}</span>
                </div>
            `).join('') : '<p class="text-gray-500 text-center p-4">لا توجد بيانات عملاء بعد</p>';
        }

        function renderSalesChart(points) {
            const canvas = document.getElementById('sales-chart');
            if (!canvas) return;
            const rect = canvas.getBoundingClientRect();
            const ratio = window.devicePixelRatio || 1;
            canvas.width = Math.max(rect.width * ratio, 600);
            canvas.height = Math.max(rect.height * ratio, 280);
            const ctx = canvas.getContext('2d');
            ctx.scale(ratio, ratio);
            const width = canvas.width / ratio;
            const height = canvas.height / ratio;
            const padding = { top: 20, right: 18, bottom: 34, left: 52 };
            const chartWidth = width - padding.left - padding.right;
            const chartHeight = height - padding.top - padding.bottom;
            const totals = points.map(point => Number(point.total || 0));
            const max = Math.max(...totals, 1);

            ctx.clearRect(0, 0, width, height);
            ctx.strokeStyle = document.documentElement.classList.contains('dark') ? '#4b5563' : '#e5e7eb';
            ctx.fillStyle = document.documentElement.classList.contains('dark') ? '#d1d5db' : '#4b5563';
            ctx.font = '12px Cairo, Inter, sans-serif';

            for (let i = 0; i <= 4; i++) {
                const y = padding.top + (chartHeight / 4) * i;
                ctx.beginPath();
                ctx.moveTo(padding.left, y);
                ctx.lineTo(width - padding.right, y);
                ctx.stroke();
                const value = max - (max / 4) * i;
                ctx.fillText(`$${Math.round(value)}`, 8, y + 4);
            }

            if (!points.length) {
                ctx.fillText('لا توجد بيانات مبيعات', width / 2 - 45, height / 2);
                return;
            }

            const step = points.length > 1 ? chartWidth / (points.length - 1) : chartWidth;
            const coordinates = points.map((point, index) => ({
                x: padding.left + step * index,
                y: padding.top + chartHeight - (Number(point.total || 0) / max) * chartHeight,
                point,
            }));

            const gradient = ctx.createLinearGradient(0, padding.top, 0, height - padding.bottom);
            gradient.addColorStop(0, 'rgba(244, 63, 94, 0.28)');
            gradient.addColorStop(1, 'rgba(251, 146, 60, 0.03)');
            ctx.beginPath();
            coordinates.forEach((coord, index) => index === 0 ? ctx.moveTo(coord.x, coord.y) : ctx.lineTo(coord.x, coord.y));
            ctx.lineTo(coordinates[coordinates.length - 1].x, height - padding.bottom);
            ctx.lineTo(coordinates[0].x, height - padding.bottom);
            ctx.closePath();
            ctx.fillStyle = gradient;
            ctx.fill();

            ctx.beginPath();
            coordinates.forEach((coord, index) => index === 0 ? ctx.moveTo(coord.x, coord.y) : ctx.lineTo(coord.x, coord.y));
            ctx.strokeStyle = '#f43f5e';
            ctx.lineWidth = 3;
            ctx.stroke();

            ctx.fillStyle = '#f97316';
            coordinates.forEach(coord => {
                ctx.beginPath();
                ctx.arc(coord.x, coord.y, 3, 0, Math.PI * 2);
                ctx.fill();
            });

            ctx.fillStyle = document.documentElement.classList.contains('dark') ? '#d1d5db' : '#4b5563';
            [0, 9, 19, 29].forEach(index => {
                const coord = coordinates[index];
                if (coord) ctx.fillText(coord.point.date.slice(5), coord.x - 14, height - 10);
            });
        }

        // CRUD Actions
        async function deleteProduct(id) {
            if (!confirm('هل أنت متأكد من حذف هذا المنتج؟')) return;
            try {
                await adminRequest(`/products/${id}`, { method: 'DELETE' });
                loadProducts();
            } catch (err) {
                alert('فشل حذف المنتج: ' + err.message);
            }
        }

        function editProduct(id) {
            openEditProductModalById(id);
        }

        async function editUser(id) {
            const employee = latestEmployees.find(item => Number(item.id) === Number(id));
            if (employee) openAddUserModal(employee);
        }

        async function deleteUser(id) {
            if (!confirm('هل أنت متأكد من حذف هذا الموظف؟')) return;
            try {
                await adminRequest(`/employees/${id}`, { method: 'DELETE' });
                loadUsers();
            } catch (err) {
                alert('فشل حذف الموظف: ' + err.message);
            }
        }

        function adminStatusOptions(currentStatus) {
            const statuses = ['pending', 'processing', 'shipped', 'delivered', 'cancelled', 'refunded'];
            return statuses.map(status => `<option value="${status}" ${status === currentStatus ? 'selected' : ''}>${getStatusLabel(status)}</option>`).join('');
        }

        function normalAdminNextStatuses(status) {
            return {
                pending: ['processing', 'cancelled'],
                processing: ['shipped', 'cancelled'],
                shipped: ['delivered'],
            }[status] || [];
        }

        function requiresAdminOverride(currentStatus, nextStatus) {
            if (currentStatus === nextStatus) return false;
            return !normalAdminNextStatuses(currentStatus).includes(nextStatus);
        }

        function adminTrackingTimeline(events = []) {
            const rows = [...events].reverse();
            return rows.length ? rows.map(event => `
                <div class="relative pr-7 pb-4">
                    <div class="absolute right-0 top-1 w-3 h-3 rounded-full bg-rose-500"></div>
                    <div class="text-sm">
                        <p class="font-semibold text-gray-800 dark:text-white">${escapeHtml(event.title || '-')}</p>
                        <p class="text-gray-500 dark:text-gray-400">${escapeHtml(event.message || '')}</p>
                        ${event.metadata?.product_name ? `<p class="text-xs text-rose-500 dark:text-rose-300 mt-1">${escapeHtml(event.metadata.product_name)}</p>` : ''}
                        <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">${escapeHtml((event.occurred_at || '').replace('T', ' ').slice(0, 16))}</p>
                    </div>
                </div>
            `).join('') : '<p class="text-sm text-gray-500 dark:text-gray-400">لا توجد تحديثات تتبع بعد</p>';
        }

        function openAdminModal(id, html) {
            document.getElementById(id)?.remove();
            document.body.insertAdjacentHTML('beforeend', html);
            document.getElementById(id).classList.remove('hidden');
            document.getElementById(id).classList.add('flex');
            document.body.classList.add('overflow-hidden');
            lucide.createIcons();
        }

        function closeAdminModal(id) {
            document.getElementById(id)?.remove();
            document.body.classList.remove('overflow-hidden');
        }

        function adminOrderItemActions(order, item) {
            const status = item.fulfillment_status || 'pending_review';

            if (status === 'pending_review') {
                return `
                    <div class="flex flex-wrap gap-2 mt-3">
                        <button onclick="forwardOrderItem(${order.id}, ${item.id})" class="inline-flex items-center gap-2 px-3 py-2 rounded-lg bg-green-500 text-white text-sm font-semibold hover:bg-green-600">
                            <i data-lucide="send" class="w-4 h-4"></i>
                            تحويل للبائع
                        </button>
                        <button onclick="openRejectOrderItemsModal(${order.id}, [${item.id}])" class="inline-flex items-center gap-2 px-3 py-2 rounded-lg bg-red-500 text-white text-sm font-semibold hover:bg-red-600">
                            <i data-lucide="x-circle" class="w-4 h-4"></i>
                            رفض المنتج
                        </button>
                    </div>
                `;
            }

            if (status === 'rejected') {
                return `<p class="mt-2 text-xs text-red-600 dark:text-red-300">${escapeHtml(item.rejection_reason || 'تم رفض هذا المنتج وإزالته من الفاتورة.')}</p>`;
            }

            return '<p class="mt-2 text-xs text-gray-500 dark:text-gray-400">تم التحويل. البائع فقط يمكنه تحديث حالة المنتج الآن.</p>';
        }

        async function forwardOrderItem(orderId, itemId) {
            try {
                await adminRequest(`/orders/${orderId}/items/${itemId}/forward`, { method: 'PATCH' });
                await loadOrders();
                await viewOrder(orderId);
            } catch (err) {
                alert('فشل تحويل المنتج: ' + err.message);
            }
        }

        function openRejectOrderItemsModal(orderId, itemIds) {
            openAdminModal('admin-reject-item-modal', `
                <div id="admin-reject-item-modal" class="fixed inset-0 hidden items-center justify-center bg-black/50 z-[110] p-4" onclick="if (event.target.id === 'admin-reject-item-modal') closeAdminModal('admin-reject-item-modal')">
                    <form id="admin-reject-item-form" class="w-full max-w-lg bg-white dark:bg-gray-800 rounded-xl shadow-xl p-5 space-y-4">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <h3 class="text-xl font-bold text-gray-800 dark:text-white">رفض المنتج من الطلب</h3>
                                <p class="text-sm text-gray-500 dark:text-gray-400">سيتم إزالة المنتج من الفاتورة وإبلاغ العميل بالسبب.</p>
                            </div>
                            <button type="button" onclick="closeAdminModal('admin-reject-item-modal')" class="p-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700"><i data-lucide="x" class="w-5 h-5"></i></button>
                        </div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">سبب الرفض
                            <textarea id="admin-reject-reason" rows="3" required class="mt-2 w-full p-3 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-800 dark:text-gray-100" placeholder="مثال: المنتج غير متوفر حالياً"></textarea>
                        </label>
                        <button type="submit" class="w-full p-3 rounded-lg bg-red-500 text-white font-bold hover:bg-red-600">تأكيد الرفض</button>
                    </form>
                </div>
            `);

            document.getElementById('admin-reject-item-form').addEventListener('submit', async event => {
                event.preventDefault();
                const reason = document.getElementById('admin-reject-reason').value.trim();
                if (!reason) return;

                try {
                    for (const itemId of itemIds) {
                        await adminRequest(`/orders/${orderId}/items/${itemId}/reject`, {
                            method: 'PATCH',
                            body: JSON.stringify({ rejection_reason: reason }),
                        });
                    }
                    closeAdminModal('admin-reject-item-modal');
                    await loadOrders();
                    await viewOrder(orderId);
                } catch (err) {
                    alert('فشل رفض المنتج: ' + err.message);
                }
            });
        }

        async function viewOrder(id) {
            try {
                const order = await adminRequest(`/orders/${id}`);
                const pendingItemIds = (order.items || []).filter(item => (item.fulfillment_status || 'pending_review') === 'pending_review').map(item => item.id);
                const itemsHtml = (order.items || []).map(item => `
                    <div class="p-3 rounded-lg bg-[#174B3C] text-white border border-gray-100 dark:border-gray-600">
                        <div class="flex items-start gap-3">
                            ${item.product?.image ? `<img src="${escapeHtml(item.product.image)}" class="w-14 h-14 rounded-lg object-cover">` : '<div class="w-14 h-14 bg-gray-200 dark:bg-gray-600 rounded-lg flex items-center justify-center"><i data-lucide="package" class="w-5 h-5 text-gray-400"></i></div>'}
                            <div class="flex-1 min-w-0">
                                <div class="flex flex-wrap items-start justify-between gap-2">
                                    <div>
                                        <p class="font-semibold text-gray-800 dark:text-white truncate">${escapeHtml(item.product_name || item.product?.name || '-')}</p>
                                        <p class="text-xs text-gray-500 dark:text-gray-400">${escapeHtml(item.tier_label || 'Standard')} - ${item.quantity} x ${formatMoney(item.price)}</p>
                                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">${escapeHtml(orderItemVendorName(item))}</p>
                                    </div>
                                    <div class="text-left">
                                        ${fulfillmentBadge(item.fulfillment_status || 'pending_review')}
                                        <p class="mt-2 font-bold text-gray-800 dark:text-white">${formatMoney(item.total)}</p>
                                    </div>
                                </div>
                                ${adminOrderItemActions(order, item)}
                            </div>
                        </div>
                    </div>
                `).join('');

                openAdminModal('admin-order-modal', `
                    <div id="admin-order-modal" class="fixed inset-0 hidden items-center justify-center bg-black/50 z-[100] p-4" onclick="if (event.target.id === 'admin-order-modal') closeAdminModal('admin-order-modal')">
                        <div class="w-full max-w-4xl max-h-[90vh] overflow-y-auto bg-white dark:bg-gray-800 rounded-xl shadow-xl">
                            <div class="sticky top-0 z-10 flex items-center justify-between p-4 border-b dark:border-gray-700 bg-white dark:bg-gray-800">
                                <div>
                                    <h3 class="text-xl font-bold text-gray-800 dark:text-white">${escapeHtml(order.order_number || '#' + order.id)}</h3>
                                    <p class="text-sm text-gray-500 dark:text-gray-400">${escapeHtml(order.user?.name || 'عميل')} - ${getStatusLabel(order.status)}</p>
                                </div>
                                <button onclick="closeAdminModal('admin-order-modal')" class="p-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700"><i data-lucide="x" class="w-5 h-5"></i></button>
                            </div>
                            <div class="p-4 grid md:grid-cols-[1.1fr_0.9fr] gap-4">
                                <div class="space-y-4">
                                    <div class="grid grid-cols-2 gap-3">
                                        <div class="p-3 rounded-lg bg-gray-50 dark:bg-gray-900/60"><p class="text-xs text-gray-500">الحالة</p><div class="mt-1"><span class="px-3 py-1 text-sm font-semibold ${getStatusBadgeClass(order.status)} rounded-full">${getStatusLabel(order.status)}</span></div></div>
                                        <div class="p-3 rounded-lg bg-gray-50 dark:bg-gray-900/60"><p class="text-xs text-gray-500">الإجمالي</p><p class="font-bold text-gray-800 dark:text-white">${formatMoney(order.total)}</p></div>
                                        <div class="p-3 rounded-lg bg-gray-50 dark:bg-gray-900/60"><p class="text-xs text-gray-500">الدفع</p><p class="font-bold text-gray-800 dark:text-white">${escapeHtml(order.payment_status || '-')}</p></div>
                                        <div class="p-3 rounded-lg bg-gray-50 dark:bg-gray-900/60"><p class="text-xs text-gray-500">العناصر</p><p class="font-bold text-gray-800 dark:text-white">${order.items?.length || 0}</p></div>
                                    </div>
                                    <div>
                                        <h4 class="font-bold text-gray-800 dark:text-white mb-3">المنتجات</h4>
                                        <div class="space-y-2">${itemsHtml || '<p class="text-gray-500">لا توجد منتجات</p>'}</div>
                                    </div>
                                    <div>
                                        <h4 class="font-bold text-gray-800 dark:text-white mb-2">عنوان الشحن</h4>
                                        <p class="text-sm text-gray-500 dark:text-gray-400">${escapeHtml([order.shipping_name, order.shipping_phone, order.shipping_address, order.shipping_city, order.shipping_country].filter(Boolean).join(' - ') || '-')}</p>
                                    </div>
                                </div>
                                <div class="space-y-4">
                                    ${pendingItemIds.length ? `
                                        <button onclick="openRejectOrderItemsModal(${order.id}, [${pendingItemIds.join(',')}])" class="w-full inline-flex items-center justify-center gap-2 p-3 rounded-lg bg-red-500 text-white font-semibold hover:bg-red-600">
                                            <i data-lucide="x-circle" class="w-4 h-4"></i>
                                            رفض كل المنتجات قيد المراجعة
                                        </button>
                                    ` : ''}
                                    <div class="p-3 rounded-lg bg-gray-50 dark:bg-gray-900/60 text-sm text-gray-500 dark:text-gray-400">
                                        بعد التحويل يمكن للبائع فقط تحديث حالة المنتج، والإدارة تتابع الحالة من هنا.
                                    </div>
                                    <div>
                                        <h4 class="font-bold text-gray-800 dark:text-white mb-3">تتبع الطلب</h4>
                                        <div class="border-r border-gray-100 dark:border-gray-700 pr-3">${adminTrackingTimeline(order.tracking_events || [])}</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                `);
            } catch (err) {
                alert('فشل تحميل تفاصيل الطلب: ' + err.message);
            }
        }

        async function updateOrderStatus(id) {
            try {
                const order = await adminRequest(`/orders/${id}`);
                openAdminModal('admin-status-modal', `
                    <div id="admin-status-modal" class="fixed inset-0 hidden items-center justify-center bg-black/50 z-[100] p-4" onclick="if (event.target.id === 'admin-status-modal') closeAdminModal('admin-status-modal')">
                        <form id="admin-status-form" class="w-full max-w-lg bg-white dark:bg-gray-800 rounded-xl shadow-xl p-5 space-y-4">
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <h3 class="text-xl font-bold text-gray-800 dark:text-white">تحديث حالة الطلب</h3>
                                    <p class="text-sm text-gray-500 dark:text-gray-400">${escapeHtml(order.order_number || '#' + order.id)} - الحالية: ${getStatusLabel(order.status)}</p>
                                </div>
                                <button type="button" onclick="closeAdminModal('admin-status-modal')" class="p-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700"><i data-lucide="x" class="w-5 h-5"></i></button>
                            </div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">الحالة الجديدة
                                <select id="admin-next-status" class="mt-2 w-full p-3 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-800 dark:text-gray-100">${adminStatusOptions(order.status)}</select>
                            </label>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">نقطة التتبع / المكان
                                <input id="admin-status-location" type="text" class="mt-2 w-full p-3 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-800 dark:text-gray-100" placeholder="مثال: مخزن القاهرة">
                            </label>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">رسالة للعميل
                                <textarea id="admin-status-message" rows="3" class="mt-2 w-full p-3 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-800 dark:text-gray-100" placeholder="سيتم استخدام رسالة افتراضية لو تركتها فارغة"></textarea>
                            </label>
                            <div id="admin-override-box" class="hidden p-3 rounded-lg bg-amber-50 dark:bg-amber-500/10 border border-amber-200 dark:border-amber-500/30">
                                <label class="block text-sm font-medium text-amber-800 dark:text-amber-200">سبب override مطلوب
                                    <textarea id="admin-override-reason" rows="2" class="mt-2 w-full p-3 rounded-lg border border-amber-200 dark:border-amber-500/40 bg-white dark:bg-gray-700 text-gray-800 dark:text-gray-100"></textarea>
                                </label>
                            </div>
                            <button type="submit" class="w-full p-3 rounded-lg bg-[#174B3C] text-white font-bold hover:bg-rose-600">حفظ التحديث</button>
                        </form>
                    </div>
                `);

                const statusSelect = document.getElementById('admin-next-status');
                const overrideBox = document.getElementById('admin-override-box');
                const updateOverrideBox = () => overrideBox.classList.toggle('hidden', !requiresAdminOverride(order.status, statusSelect.value));
                statusSelect.addEventListener('change', updateOverrideBox);
                updateOverrideBox();

                document.getElementById('admin-status-form').addEventListener('submit', async event => {
                    event.preventDefault();
                    const nextStatus = statusSelect.value;
                    const payload = {
                        status: nextStatus,
                        location_label: document.getElementById('admin-status-location').value.trim(),
                        message: document.getElementById('admin-status-message').value.trim(),
                    };

                    if (requiresAdminOverride(order.status, nextStatus)) {
                        const reason = document.getElementById('admin-override-reason').value.trim();
                        if (!reason) {
                            alert('اكتب سبب override أولا');
                            return;
                        }
                        payload.override = true;
                        payload.override_reason = reason;
                    }

                    await adminRequest(`/orders/${id}/status`, {
                        method: 'PATCH',
                        body: JSON.stringify(payload),
                    });
                    closeAdminModal('admin-status-modal');
                    await loadOrders();
                });
            } catch (err) {
                alert('فشل تحديث الحالة: ' + err.message);
            }
        }

        document.getElementById('commission-filter-btn')?.addEventListener('click', loadCommissions);

        // Add Product Modal
        const addProductModal = document.getElementById('add-product-modal');
        const addProductModalContent = document.getElementById('add-product-modal-content');
        const closeAddProductModalBtn = document.getElementById('close-add-product-modal');
        const addProductForm = document.getElementById('add-product-form');
        const addProductSuccess = document.getElementById('add-product-success');
        const cancelAddProductBtn = document.getElementById('cancel-add-product');

        async function openAddProductModal() {
            addProductForm.reset();
            addProductSuccess.classList.add('hidden');
            
            // Load categories and sellers
            try {
                const [cats, sellers] = await Promise.all([
                    adminRequest('/categories'),
                    adminRequest('/sellers')
                ]);
                
                const catSelect = document.getElementById('product-category-select');
                const sellerSelect = document.getElementById('product-seller-select');
                
                catSelect.innerHTML = categoryOptionsHtml(cats.data || cats, 'اختر الفئة');
                
                sellerSelect.innerHTML = '<option value="">اختر البائع</option>' + 
                    (sellers.data || []).map(s => `<option value="${s.id}">${s.name}</option>`).join('');
            } catch (err) {
                console.error('Failed to load categories/sellers:', err);
            }
            
            addProductModal.classList.remove('hidden');
            requestAnimationFrame(() => {
                addProductModalContent.style.transform = 'scale(1)';
                addProductModalContent.style.opacity = '1';
            });
            lucide.createIcons();
        }

        function closeAddProductModal() {
            addProductModalContent.style.transform = 'scale(0.95)';
            addProductModalContent.style.opacity = '0';
            setTimeout(() => {
                addProductModal.classList.add('hidden');
            }, 200);
        }

        // Pricing Tiers functionality
        const tiersContainer = document.getElementById('pricing-tiers-container');
        const addTierBtn = document.getElementById('add-tier-btn');
        let tierCounter = 0;

        function createTierRow() {
            tierCounter++;
            const tierId = `tier-${tierCounter}`;
            const row = document.createElement('div');
            row.className = 'p-3 bg-[#174B3C] text-white/50 rounded-lg';
            row.innerHTML = `
                <div class="grid grid-cols-1 md:grid-cols-6 gap-2 items-end">
                    <div class="md:col-span-2">
                        <label class="block text-xs text-gray-600 dark:text-gray-400 mb-1">الفئة (عرض)</label>
                        <input type="text" name="tier_label_${tierCounter}" placeholder="مثال: 100-500 وحدة" class="w-full p-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-800 dark:text-gray-200 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs text-gray-600 dark:text-gray-400 mb-1">الكمية min</label>
                        <input type="number" name="tier_min_${tierCounter}" min="1" class="w-full p-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-800 dark:text-gray-200 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs text-gray-600 dark:text-gray-400 mb-1">الكمية max</label>
                        <input type="number" name="tier_max_${tierCounter}" min="1" placeholder="فارغ = غير محدود" class="w-full p-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-800 dark:text-gray-200 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs text-gray-600 dark:text-gray-400 mb-1">سعر المصنع ($)</label>
                        <input type="number" name="tier_factory_${tierCounter}" step="0.01" class="w-full p-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-800 dark:text-gray-200 text-sm">
                    </div>
                    <div class="flex items-center gap-2">
                        <input type="number" name="tier_seller_${tierCounter}" step="0.01" placeholder="سعر البائع" class="w-full p-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-800 dark:text-gray-200 text-sm">
                        <button type="button" onclick="this.closest('.p-3').remove()" class="p-2 text-red-500 hover:text-red-700 hover:bg-red-100 dark:hover:bg-red-900/50 rounded-lg">
                            <i data-lucide="trash-2" class="w-4 h-4"></i>
                        </button>
                    </div>
                </div>
            `;
            return row;
        }

        addTierBtn?.addEventListener('click', () => {
            const row = createTierRow();
            tiersContainer.appendChild(row);
            lucide.createIcons();
        });

        closeAddProductModalBtn?.addEventListener('click', closeAddProductModal);
        cancelAddProductBtn?.addEventListener('click', closeAddProductModal);
        addProductModal?.addEventListener('click', (e) => {
            if (e.target === addProductModal) closeAddProductModal();
        });

        addProductForm?.addEventListener('submit', async (e) => {
            e.preventDefault();
            const formData = new FormData(addProductForm);
            let orderOptions = [];
            try {
                orderOptions = parseOrderOptionsInput(formData.get('order_options_input'));
            } catch (error) {
                alert('صيغة خيارات الطلب غير صحيحة');
                return;
            }

            const data = {
                name: formData.get('name'),
                sku: formData.get('sku'),
                description: formData.get('description'),
                price: formData.get('price'),
                factory_price: formData.get('factory_price') || null,
                seller_price: formData.get('seller_price') || null,
                moq: formData.get('moq') || 1,
                stock: formData.get('stock'),
                category_id: formData.get('category_id'),
                seller_id: formData.get('seller_id'),
                image: formData.get('image') || null,
                is_featured: formData.has('is_featured'),
                is_bestseller: formData.has('is_bestseller'),
                is_age_restricted: formData.has('is_age_restricted'),
                order_options: orderOptions,
            };
            
            // Collect pricing tiers
            const pricingTiers = [];
            const tierRows = tiersContainer.querySelectorAll('.bg-gray-50, .dark\\:bg-gray-700\\/50');
            tierRows.forEach((row, index) => {
                const label = row.querySelector('input[name^="tier_label"]')?.value;
                const minQty = row.querySelector('input[name^="tier_min"]')?.value;
                const maxQty = row.querySelector('input[name^="tier_max"]')?.value;
                const factoryPrice = row.querySelector('input[name^="tier_factory"]')?.value;
                const sellerPrice = row.querySelector('input[name^="tier_seller"]')?.value;
                
                if (label || minQty || factoryPrice) {
                    pricingTiers.push({
                        tier_label: label,
                        min_qty: parseInt(minQty) || 1,
                        max_qty: maxQty ? parseInt(maxQty) : null,
                        factory_price_usd: factoryPrice ? parseFloat(factoryPrice) : null,
                        seller_price_usd: sellerPrice ? parseFloat(sellerPrice) : null,
                    });
                }
            });
            
            if (pricingTiers.length > 0) {
                data.pricing_tiers = pricingTiers;
            }
            
            try {
                await adminRequest('/products', {
                    method: 'POST',
                    body: JSON.stringify(data),
                });
                addProductSuccess.classList.remove('hidden');
                setTimeout(() => {
                    closeAddProductModal();
                    loadProducts();
                }, 1500);
            } catch (err) {
                alert('فشل إضافة المنتج: ' + err.message);
            }
        });

        // Load data when page loads
        async function initAdminPage() {
            applyEmployeePermissions();

            const loaders = [];
            if (canAccessPage('customers-page')) {
                loaders.push(loadDashboardStats(), loadCustomers());
            }
            if (currentUser?.role === 'admin') {
                loaders.push(loadUsers());
            }
            if (canAccessPage('products-page')) loaders.push(loadProducts());
            if (canAccessPage('categories-page')) loaders.push(loadCategoriesPage());
            if (canAccessPage('currencies-page')) loaders.push(loadCurrenciesPage());
            if (canAccessPage('orders-page')) loaders.push(loadOrders());
            if (canAccessPage('messages-page')) loaders.push(loadAdminMessages());
            if (canAccessPage('suppliers-page')) loaders.push(loadSuppliers());
            if (canAccessPage('sales-page')) loaders.push(loadSalesAnalytics());
            if (canAccessPage('commissions-page')) loaders.push(loadCommissions());
            if (canAccessPage('withdrawal-requests-page')) loaders.push(loadWithdrawals());
            if (canAccessPage('card-generator-page')) loaders.push(loadCardGenerator());
            if (canAccessPage('expenses-page')) loaders.push(loadExpenses());
            if (canAccessPage('debts-page')) loaders.push(loadDebts());
            if (canAccessPage('ads-page')) loaders.push(loadHomeContentSettings());

            await Promise.allSettled(loaders);
        }

        // Initialize on load
        initAdminPage();

    </script>
</body>

</html>
