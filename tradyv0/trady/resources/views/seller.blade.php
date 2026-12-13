<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vendor Panel - TradyB</title>
    <script src="{{ asset('js/api.js') }}"></script>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700&family=Inter:wght@300;400;500;600;700&family=Cairo:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: { extend: { fontFamily: { sans: ['Cairo', 'Inter', 'sans-serif'], display: ['Space Grotesk', 'Cairo', 'sans-serif'] } } },
        };
    </script>
    <style>
        ::-webkit-scrollbar { width: 8px; height: 8px; }
        ::-webkit-scrollbar-track { background: #f1f5f9; border-radius: 10px; }
        .dark ::-webkit-scrollbar-track { background: #172822; }
        ::-webkit-scrollbar-thumb { background: #94a3b8; border-radius: 10px; }
        .dark ::-webkit-scrollbar-thumb { background: #52635B; }
        .modal-content { animation: slideUp .25s ease; }
        @keyframes slideUp { from { transform: translateY(18px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
    </style>
    <link rel="stylesheet" href="{{ asset('css/Trady.css') }}">
</head>

<body data-page="seller" class="bg-[#F3F1E9] dark:bg-[#172822] text-[#172822] dark:text-gray-100 font-sans antialiased">
    <div class="flex h-screen overflow-hidden">
        <aside class="w-64 bg-white dark:bg-[#172822] border-l border-teal-50 dark:border-teal-900 flex flex-col h-screen sticky top-0 flex-shrink-0 shadow-sm">
            <div class="p-5 border-b border-gray-100 dark:border-gray-800">
                <h1 id="panel-title" class="text-2xl font-bold text-[#174B3C] dark:text-teal-400" style="font-family:'Cairo',sans-serif">TradyB Seller</h1>
                <p class="text-xs text-[#7E8B83] mt-0.5">لوحة تحكم البائع</p>
            </div>
            <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto">
                <a href="#" class="nav-link active flex items-center gap-3 px-4 py-2.5 bg-[#174B3C] text-white rounded-xl font-medium text-sm shadow-sm transition-all duration-200" data-page="dashboard-page">
                    <i data-lucide="layout-dashboard" class="w-5 h-5 flex-shrink-0"></i><span>لوحة التحكم</span>
                </a>
                <a href="#" class="nav-link flex items-center gap-3 px-4 py-2.5 text-[#52635B] dark:text-gray-400 hover:bg-teal-50 hover:text-[#174B3C] dark:hover:bg-teal-900/30 rounded-xl transition-all duration-200 font-medium text-sm" data-page="products-page">
                    <i data-lucide="package" class="w-5 h-5 flex-shrink-0"></i><span>المنتجات</span>
                </a>
                <a href="#" class="nav-link flex items-center gap-3 px-4 py-2.5 text-[#52635B] dark:text-gray-400 hover:bg-teal-50 hover:text-[#174B3C] dark:hover:bg-teal-900/30 rounded-xl transition-all duration-200 font-medium text-sm" data-page="orders-page">
                    <i data-lucide="clipboard-list" class="w-5 h-5 flex-shrink-0"></i><span>الاوردرات</span>
                </a>
                <a href="#" class="nav-link flex items-center gap-3 px-4 py-2.5 text-[#52635B] dark:text-gray-400 hover:bg-teal-50 hover:text-[#174B3C] dark:hover:bg-teal-900/30 rounded-xl transition-all duration-200 font-medium text-sm" data-page="earnings-page">
                    <i data-lucide="wallet" class="w-5 h-5 flex-shrink-0"></i><span>الأرباح</span>
                </a>
                <a href="{{ url('/card-recharge') }}" class="flex items-center gap-3 px-4 py-2.5 text-[#52635B] dark:text-gray-400 hover:bg-teal-50 hover:text-[#174B3C] dark:hover:bg-teal-900/30 rounded-xl transition-all duration-200 font-medium text-sm">
                    <i data-lucide="credit-card" class="w-5 h-5 flex-shrink-0"></i><span>شحن الكارت</span>
                </a>
                <a href="#" class="nav-link flex items-center gap-3 px-4 py-2.5 text-[#52635B] dark:text-gray-400 hover:bg-teal-50 hover:text-[#174B3C] dark:hover:bg-teal-900/30 rounded-xl transition-all duration-200 font-medium text-sm" data-page="settings-page">
                    <i data-lucide="store" class="w-5 h-5 flex-shrink-0"></i><span>إعدادات المتجر</span>
                </a>
                <a href="{{ url('/') }}" class="flex items-center gap-3 px-4 py-2.5 text-[#52635B] dark:text-gray-400 hover:bg-teal-50 hover:text-[#174B3C] dark:hover:bg-teal-900/30 rounded-xl transition-all duration-200 font-medium text-sm">
                    <i data-lucide="shopping-bag" class="w-5 h-5 flex-shrink-0"></i><span>المتجر</span>
                </a>
            </nav>
            <div class="p-4 border-t border-gray-100 dark:border-gray-800">
                <div class="flex items-center justify-between p-2 text-[#172822] dark:text-gray-200 text-sm font-medium">
                    <div class="flex items-center gap-2.5"><i data-lucide="moon" class="w-5 h-5 text-[#174B3C] dark:text-[#66752A]"></i><span>Dark Mode</span></div>
                    <label for="dark-mode-toggle" class="inline-flex relative items-center cursor-pointer">
                        <input type="checkbox" id="dark-mode-toggle" class="sr-only peer">
                        <div class="w-11 h-6 bg-teal-100 rounded-full peer dark:bg-[#1A2E3B] peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-teal-200 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-[#174B3C]"></div>
                    </label>
                </div>
            </div>
        </aside>

        <main class="flex-1 bg-[#F3F1E9] dark:bg-[#172822] overflow-y-auto">
            <div class="p-6 md:p-8 max-w-7xl mx-auto">
            <section id="dashboard-page" class="page-content">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-8">
                    <div>
                        <h1 class="text-2xl font-bold text-[#172822] dark:text-white" style="font-family:'Cairo',sans-serif">لوحة التحكم</h1>
                        <p id="business-name" class="text-sm text-[#7E8B83] mt-0.5"></p>
                        <div class="w-10 h-1 bg-[#D7E875] rounded-full mt-2"></div>
                    </div>
                </div>
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
                    <div class="bg-white dark:bg-[#162535] rounded-2xl p-5 border border-gray-100 dark:border-gray-700 shadow-sm hover:shadow-md transition-shadow">
                        <div class="flex items-center justify-between mb-3">
                            <p class="text-sm font-medium text-[#52635B] dark:text-gray-400">إجمالي الأرباح</p>
                            <div class="w-10 h-10 rounded-xl bg-green-50 dark:bg-green-900/20 flex items-center justify-center"><i data-lucide="dollar-sign" class="w-5 h-5 text-green-600 dark:text-green-400"></i></div>
                        </div>
                        <p id="stat-earnings" class="text-2xl font-bold text-green-600 dark:text-green-400">$0.00</p>
                        <div class="flex items-center gap-1 mt-2">
                            <i data-lucide="trending-up" class="w-4 h-4 text-green-500"></i>
                            <span class="text-xs text-green-600 dark:text-green-400">↑ صافي الأرباح</span>
                        </div>
                    </div>
                    <div class="bg-white dark:bg-[#162535] rounded-2xl p-5 border border-gray-100 dark:border-gray-700 shadow-sm hover:shadow-md transition-shadow">
                        <div class="flex items-center justify-between mb-3">
                            <p class="text-sm font-medium text-[#52635B] dark:text-gray-400">اوردرات جديدة</p>
                            <div class="w-10 h-10 rounded-xl bg-amber-50 dark:bg-amber-900/20 flex items-center justify-center"><i data-lucide="shopping-bag" class="w-5 h-5 text-[#66752A]"></i></div>
                        </div>
                        <p id="stat-new-orders" class="text-2xl font-bold text-[#172822] dark:text-white">0</p>
                        <p class="text-xs text-[#7E8B83] mt-2">بانتظار التجهيز</p>
                    </div>
                    <div class="bg-white dark:bg-[#162535] rounded-2xl p-5 border border-gray-100 dark:border-gray-700 shadow-sm hover:shadow-md transition-shadow">
                        <div class="flex items-center justify-between mb-3">
                            <p class="text-sm font-medium text-[#52635B] dark:text-gray-400">إجمالي المنتجات</p>
                            <div class="w-10 h-10 rounded-xl bg-teal-50 dark:bg-teal-900/30 flex items-center justify-center"><i data-lucide="package" class="w-5 h-5 text-[#174B3C] dark:text-teal-400"></i></div>
                        </div>
                        <p id="stat-products" class="text-2xl font-bold text-[#172822] dark:text-white">0</p>
                        <p class="text-xs text-[#7E8B83] mt-2">منتجات متجرك</p>
                    </div>
                    <div class="bg-white dark:bg-[#162535] rounded-2xl p-5 border border-gray-100 dark:border-gray-700 shadow-sm hover:shadow-md transition-shadow">
                        <div class="flex items-center justify-between mb-3">
                            <p class="text-sm font-medium text-[#52635B] dark:text-gray-400">التفاعل</p>
                            <div class="w-10 h-10 rounded-xl bg-teal-50 dark:bg-teal-900/30 flex items-center justify-center"><i data-lucide="sparkles" class="w-5 h-5 text-[#36715D] dark:text-teal-300"></i></div>
                        </div>
                        <p id="stat-engagement" class="text-2xl font-bold text-[#172822] dark:text-white">0</p>
                        <p class="text-xs text-[#7E8B83] mt-2">إعجابات وتعليقات ومشاركات</p>
                    </div>
                </div>
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <div class="lg:col-span-2 bg-white dark:bg-[#162535] p-6 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700">
                        <div class="flex items-center justify-between pb-4 mb-4 border-b border-gray-100 dark:border-gray-700">
                            <h2 class="text-lg font-bold text-[#172822] dark:text-white" style="font-family:'Cairo',sans-serif">آخر الاوردرات</h2>
                            <i data-lucide="clipboard-list" class="w-5 h-5 text-[#174B3C] dark:text-teal-400"></i>
                        </div>
                        <div id="recent-orders" class="space-y-3 text-gray-600 dark:text-gray-300"></div>
                    </div>
                    <div class="bg-white dark:bg-[#162535] p-6 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700">
                        <div class="flex items-center justify-between pb-4 mb-4 border-b border-gray-100 dark:border-gray-700">
                            <h2 class="text-lg font-bold text-[#172822] dark:text-white" style="font-family:'Cairo',sans-serif">المنتجات الأكثر تفاعلاً</h2>
                            <i data-lucide="flame" class="w-5 h-5 text-[#66752A]"></i>
                        </div>
                        <div id="top-products" class="space-y-4"></div>
                    </div>
                </div>
            </section>

            <section id="products-page" class="page-content hidden">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
                    <div>
                        <h1 class="text-2xl font-bold text-[#172822] dark:text-white" style="font-family:'Cairo',sans-serif">المنتجات</h1>
                        <p class="text-xs text-[#7E8B83] mt-0.5">إدارة المخزون، الأسعار وشرائح الجملة</p>
                        <div class="w-8 h-1 bg-[#D7E875] rounded-full mt-2"></div>
                    </div>
                    <div class="flex flex-col sm:flex-row gap-2.5">
                        <button id="sell-existing-product-btn" class="hidden items-center justify-center gap-2 px-5 py-2.5 bg-teal-50 text-[#174B3C] border border-teal-200 rounded-xl hover:bg-teal-100 dark:bg-[#162535] dark:text-teal-300 dark:border-teal-800 dark:hover:bg-[#1A2E3B] font-semibold text-sm transition-all">
                            <i data-lucide="badge-dollar-sign" class="w-4 h-4"></i>إضافة سعر لمنتج موجود
                        </button>
                        <button id="add-product-btn" class="flex items-center justify-center gap-2 bg-[#174B3C] hover:bg-[#36715D] text-white rounded-xl px-5 py-2.5 text-sm font-semibold transition-all shadow-sm">
                            <i data-lucide="plus" class="w-4 h-4"></i>إضافة منتج جديد
                        </button>
                    </div>
                </div>
                <div class="mb-5 relative">
                    <input type="text" id="product-search" placeholder="ابحث عن منتج بالاسم أو الكود..." class="rounded-xl border border-gray-200 dark:border-gray-600 focus:border-[#174B3C] focus:ring-2 focus:ring-teal-100/50 bg-white dark:bg-[#162535] dark:text-white pr-10 pl-4 py-3 text-sm w-full transition focus:outline-none">
                    <i data-lucide="search" class="w-5 h-5 text-[#52635B] absolute right-3 top-3"></i>
                </div>
                <div class="bg-white dark:bg-[#162535] rounded-2xl border border-gray-100 dark:border-gray-700 overflow-hidden shadow-sm">
                    <div class="overflow-x-auto">
                        <table class="w-full text-right">
                            <thead class="bg-[#174B3C]">
                                <tr>
                                    <th class="px-5 py-3.5 text-right text-xs font-semibold text-white/90 uppercase tracking-wider">صورة</th>
                                    <th class="px-5 py-3.5 text-right text-xs font-semibold text-white/90 uppercase tracking-wider">كود</th>
                                    <th class="px-5 py-3.5 text-right text-xs font-semibold text-white/90 uppercase tracking-wider">الاسم</th>
                                    <th class="px-5 py-3.5 text-right text-xs font-semibold text-white/90 uppercase tracking-wider">السعر</th>
                                    <th class="px-5 py-3.5 text-right text-xs font-semibold text-white/90 uppercase tracking-wider">المخزون</th>
                                    <th class="px-5 py-3.5 text-right text-xs font-semibold text-white/90 uppercase tracking-wider">الإحصائيات</th>
                                    <th class="px-5 py-3.5 text-right text-xs font-semibold text-white/90 uppercase tracking-wider">الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody id="product-table-body" class="divide-y divide-gray-50 dark:divide-gray-700"></tbody>
                        </table>
                    </div>
                </div>
            </section>

            <section id="orders-page" class="page-content hidden">
                <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-3 mb-6">
                    <div>
                        <h1 class="text-2xl font-bold text-[#172822] dark:text-white" style="font-family:'Cairo',sans-serif">الاوردرات</h1>
                        <p class="mt-1 text-sm text-[#7E8B83]">تابع المنتجات المحولة لك وحدث حالة كل منتج بالترتيب.</p>
                        <div class="w-10 h-1 bg-[#D7E875] rounded-full mt-2"></div>
                    </div>
                </div>
                <div id="seller-order-summary" class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6"></div>
                <div id="seller-orders-list" class="space-y-4"></div>
            </section>

            <section id="earnings-page" class="page-content hidden">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
                    <div>
                        <h1 class="text-2xl font-bold text-[#172822] dark:text-white" style="font-family:'Cairo',sans-serif">الأرباح</h1>
                        <p class="text-xs text-[#7E8B83] mt-0.5">متابعة الأرصدة والمعاملات وطلبات السحب</p>
                        <div class="w-8 h-1 bg-[#D7E875] rounded-full mt-2"></div>
                    </div>
                    <button id="open-withdrawal-modal" class="flex items-center justify-center gap-2 px-5 py-2.5 bg-[#174B3C] text-white rounded-xl hover:bg-[#36715D] font-semibold text-sm shadow-sm transition-all">
                        <i data-lucide="wallet-cards" class="w-4 h-4"></i>طلب سحب رصيد
                    </button>
                </div>
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
                    <div class="bg-white dark:bg-[#162535] p-5 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700">
                        <div class="flex items-center justify-between mb-2"><p class="text-sm text-[#52635B] dark:text-gray-400">الرصيد المتاح</p><div class="w-9 h-9 rounded-xl bg-green-50 dark:bg-green-900/20 flex items-center justify-center"><i data-lucide="check-circle" class="w-4 h-4 text-green-600 dark:text-green-400"></i></div></div>
                        <p id="available-earnings" class="text-2xl lg:text-3xl font-bold text-green-600 dark:text-green-400">$0.00</p>
                    </div>
                    <div class="bg-white dark:bg-[#162535] p-5 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700">
                        <div class="flex items-center justify-between mb-2"><p class="text-sm text-[#52635B] dark:text-gray-400">الرصيد المعلق</p><div class="w-9 h-9 rounded-xl bg-teal-50 dark:bg-teal-900/30 flex items-center justify-center"><i data-lucide="clock" class="w-4 h-4 text-[#174B3C] dark:text-teal-400"></i></div></div>
                        <p id="pending-earnings" class="text-2xl lg:text-3xl font-bold text-[#172822] dark:text-white">$0.00</p>
                    </div>
                    <div class="bg-white dark:bg-[#162535] p-5 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700">
                        <div class="flex items-center justify-between mb-2"><p class="text-sm text-[#52635B] dark:text-gray-400">محجوز للسحب</p><div class="w-9 h-9 rounded-xl bg-amber-50 dark:bg-amber-900/20 flex items-center justify-center"><i data-lucide="lock" class="w-4 h-4 text-[#66752A]"></i></div></div>
                        <p id="reserved-earnings" class="text-2xl lg:text-3xl font-bold text-[#66752A]">$0.00</p>
                    </div>
                    <div class="bg-white dark:bg-[#162535] p-5 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700">
                        <div class="flex items-center justify-between mb-2"><p class="text-sm text-[#52635B] dark:text-gray-400">تم سحبه</p><div class="w-9 h-9 rounded-xl bg-teal-50 dark:bg-teal-900/30 flex items-center justify-center"><i data-lucide="arrow-up-right" class="w-4 h-4 text-[#36715D] dark:text-teal-300"></i></div></div>
                        <p id="withdrawn-earnings" class="text-2xl lg:text-3xl font-bold text-[#36715D] dark:text-teal-300">$0.00</p>
                    </div>
                </div>
                <div class="mb-4">
                    <h2 class="text-lg font-bold text-[#172822] dark:text-white" style="font-family:'Cairo',sans-serif">سجل المعاملات</h2>
                    <div class="w-8 h-1 bg-[#D7E875] rounded-full mt-1"></div>
                </div>
                <div class="bg-white dark:bg-[#162535] rounded-2xl shadow-sm overflow-hidden border border-gray-100 dark:border-gray-700 mb-8">
                    <div class="overflow-x-auto">
                        <table class="w-full text-right">
                            <thead class="bg-[#174B3C]"><tr><th class="px-5 py-3.5 text-right text-xs font-semibold text-white/90 uppercase tracking-wider">التاريخ</th><th class="px-5 py-3.5 text-right text-xs font-semibold text-white/90 uppercase tracking-wider">الوصف</th><th class="px-5 py-3.5 text-right text-xs font-semibold text-white/90 uppercase tracking-wider">الحالة</th><th class="px-5 py-3.5 text-right text-xs font-semibold text-white/90 uppercase tracking-wider">الإجمالي</th><th class="px-5 py-3.5 text-right text-xs font-semibold text-white/90 uppercase tracking-wider">الخصم</th><th class="px-5 py-3.5 text-right text-xs font-semibold text-white/90 uppercase tracking-wider">الصافي</th></tr></thead>
                            <tbody id="earnings-table-body" class="divide-y divide-gray-50 dark:divide-gray-700"></tbody>
                        </table>
                    </div>
                </div>
                <div class="mb-4">
                    <h2 class="text-lg font-bold text-[#172822] dark:text-white" style="font-family:'Cairo',sans-serif">طلبات السحب</h2>
                    <div class="w-8 h-1 bg-[#D7E875] rounded-full mt-1"></div>
                </div>
                <div class="bg-white dark:bg-[#162535] rounded-2xl shadow-sm overflow-hidden border border-gray-100 dark:border-gray-700">
                    <div class="overflow-x-auto">
                        <table class="w-full text-right">
                            <thead class="bg-[#174B3C]"><tr><th class="px-5 py-3.5 text-right text-xs font-semibold text-white/90 uppercase tracking-wider">التاريخ</th><th class="px-5 py-3.5 text-right text-xs font-semibold text-white/90 uppercase tracking-wider">المبلغ</th><th class="px-5 py-3.5 text-right text-xs font-semibold text-white/90 uppercase tracking-wider">الطريقة</th><th class="px-5 py-3.5 text-right text-xs font-semibold text-white/90 uppercase tracking-wider">الحالة</th><th class="px-5 py-3.5 text-right text-xs font-semibold text-white/90 uppercase tracking-wider">إثبات التحويل</th></tr></thead>
                            <tbody id="withdrawals-table-body" class="divide-y divide-gray-50 dark:divide-gray-700"></tbody>
                        </table>
                    </div>
                </div>
            </section>

            <section id="settings-page" class="page-content hidden">
                <div class="mb-6">
                    <h1 class="text-2xl font-bold text-[#172822] dark:text-white" style="font-family:'Cairo',sans-serif">إعدادات المتجر</h1>
                    <p class="text-xs text-[#7E8B83] mt-0.5">تحديث بيانات المتجر ومعلومات التحويل البنكي</p>
                    <div class="w-10 h-1 bg-[#D7E875] rounded-full mt-2"></div>
                </div>
                <form id="settings-form" class="space-y-6">
                    <div class="bg-white dark:bg-[#162535] rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-6 space-y-5">
                        <div class="pb-3 border-b border-gray-100 dark:border-gray-700 flex items-center justify-between">
                            <h2 class="text-base font-bold text-[#172822] dark:text-white">البيانات الأساسية</h2>
                            <i data-lucide="store" class="w-4 h-4 text-[#174B3C] dark:text-teal-400"></i>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <label class="block text-sm font-medium text-[#52635B] dark:text-gray-300">اسم المتجر<input type="text" id="store-name" class="mt-2 rounded-xl border border-gray-200 dark:border-gray-600 focus:border-[#174B3C] focus:ring-2 focus:ring-teal-100/50 bg-white dark:bg-[#1A2E3B] dark:text-white px-4 py-2.5 text-sm w-full transition focus:outline-none"></label>
                            <label class="block text-sm font-medium text-[#52635B] dark:text-gray-300">البريد<input type="email" id="store-email" class="mt-2 rounded-xl border border-gray-200 dark:border-gray-600 focus:border-[#174B3C] focus:ring-2 focus:ring-teal-100/50 bg-white dark:bg-[#1A2E3B] dark:text-white px-4 py-2.5 text-sm w-full transition focus:outline-none"></label>
                            <label class="block text-sm font-medium text-[#52635B] dark:text-gray-300">الهاتف<input type="tel" id="store-phone" class="mt-2 rounded-xl border border-gray-200 dark:border-gray-600 focus:border-[#174B3C] focus:ring-2 focus:ring-teal-100/50 bg-white dark:bg-[#1A2E3B] dark:text-white px-4 py-2.5 text-sm w-full transition focus:outline-none"></label>
                            <label class="block text-sm font-medium text-[#52635B] dark:text-gray-300">الدفع الإلكتروني<input type="tel" id="store-online-payment" class="mt-2 rounded-xl border border-gray-200 dark:border-gray-600 focus:border-[#174B3C] focus:ring-2 focus:ring-teal-100/50 bg-white dark:bg-[#1A2E3B] dark:text-white px-4 py-2.5 text-sm w-full transition focus:outline-none"></label>
                        </div>
                        <label class="block text-sm font-medium text-[#52635B] dark:text-gray-300">العنوان<input type="text" id="store-address" class="mt-2 rounded-xl border border-gray-200 dark:border-gray-600 focus:border-[#174B3C] focus:ring-2 focus:ring-teal-100/50 bg-white dark:bg-[#1A2E3B] dark:text-white px-4 py-2.5 text-sm w-full transition focus:outline-none"></label>
                        <label class="block text-sm font-medium text-[#52635B] dark:text-gray-300">الوصف<textarea id="store-description" rows="4" class="mt-2 rounded-xl border border-gray-200 dark:border-gray-600 focus:border-[#174B3C] focus:ring-2 focus:ring-teal-100/50 bg-white dark:bg-[#1A2E3B] dark:text-white px-4 py-2.5 text-sm w-full transition focus:outline-none"></textarea></label>
                    </div>

                    <div class="bg-white dark:bg-[#162535] rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-6 space-y-5">
                        <div class="pb-3 border-b border-gray-100 dark:border-gray-700 flex items-center justify-between">
                            <h2 class="text-base font-bold text-[#172822] dark:text-white">بيانات الحساب البنكي والشعار</h2>
                            <i data-lucide="landmark" class="w-4 h-4 text-[#174B3C] dark:text-teal-400"></i>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                            <label class="block text-sm font-medium text-[#52635B] dark:text-gray-300">اسم البنك<input type="text" id="store-bank-name" class="mt-2 rounded-xl border border-gray-200 dark:border-gray-600 focus:border-[#174B3C] focus:ring-2 focus:ring-teal-100/50 bg-white dark:bg-[#1A2E3B] dark:text-white px-4 py-2.5 text-sm w-full transition focus:outline-none"></label>
                            <label class="block text-sm font-medium text-[#52635B] dark:text-gray-300">رقم الحساب<input type="text" id="store-bank-account" class="mt-2 rounded-xl border border-gray-200 dark:border-gray-600 focus:border-[#174B3C] focus:ring-2 focus:ring-teal-100/50 bg-white dark:bg-[#1A2E3B] dark:text-white px-4 py-2.5 text-sm w-full transition focus:outline-none"></label>
                            <label class="block text-sm font-medium text-[#52635B] dark:text-gray-300">IBAN<input type="text" id="store-bank-iban" class="mt-2 rounded-xl border border-gray-200 dark:border-gray-600 focus:border-[#174B3C] focus:ring-2 focus:ring-teal-100/50 bg-white dark:bg-[#1A2E3B] dark:text-white px-4 py-2.5 text-sm w-full transition focus:outline-none"></label>
                        </div>
                        <label class="block text-sm font-medium text-[#52635B] dark:text-gray-300">الشعار<input type="file" id="store-logo" accept="image/*" class="mt-2 w-full text-sm text-[#52635B] file:ml-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-teal-50 file:text-[#174B3C] hover:file:bg-teal-100 dark:file:bg-teal-900/30 dark:file:text-teal-300"></label>
                        <div class="text-left border-t border-gray-100 dark:border-gray-700 pt-5"><button type="submit" class="bg-[#174B3C] hover:bg-[#36715D] text-white rounded-xl px-6 py-2.5 font-semibold text-sm transition-all">حفظ التغييرات</button></div>
                    </div>
                </form>
            </section>
            </div>
        </main>
    </div>

    <div id="product-modal" class="fixed inset-0 bg-black/60 backdrop-blur-sm hidden items-center justify-center z-50 p-4">
        <div class="modal-content bg-white dark:bg-[#162535] rounded-2xl shadow-2xl border border-gray-100 dark:border-gray-700 max-w-5xl w-full max-h-[92vh] overflow-y-auto">
            <div class="flex justify-between items-center px-6 py-5 border-b border-gray-100 dark:border-gray-700">
                <h2 id="product-modal-title" class="text-lg font-bold text-[#172822] dark:text-white" style="font-family:'Cairo',sans-serif">إضافة منتج</h2>
                <button id="close-product-modal" class="text-[#52635B] hover:text-[#172822] dark:text-gray-400 dark:hover:text-white p-2 rounded-xl hover:bg-teal-50 dark:hover:bg-gray-700 transition"><i data-lucide="x" class="w-5 h-5"></i></button>
            </div>
            <form id="product-form" class="px-6 py-5 space-y-5">
                <input type="hidden" id="product-id">
                <div id="seller-offer-panel" class="hidden rounded-xl border border-teal-200 dark:border-teal-700/50 bg-teal-50/70 dark:bg-teal-900/20 p-4">
                    <label class="text-sm font-medium text-[#52635B] dark:text-gray-300">اختر المنتج
                        <select id="source-product-select" class="mt-2 rounded-xl border border-gray-200 dark:border-gray-600 focus:border-[#174B3C] focus:ring-2 focus:ring-teal-100/50 bg-white dark:bg-[#1A2E3B] dark:text-white px-4 py-2.5 text-sm w-full transition focus:outline-none"></select>
                    </label>
                    <p id="source-product-summary" class="mt-2 text-sm text-[#52635B] dark:text-gray-300"></p>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <label class="product-full-field text-sm font-medium text-[#52635B] dark:text-gray-300">اسم المنتج<input id="product-name" required class="mt-2 rounded-xl border border-gray-200 dark:border-gray-600 focus:border-[#174B3C] focus:ring-2 focus:ring-teal-100/50 bg-white dark:bg-[#1A2E3B] dark:text-white px-4 py-2.5 text-sm w-full transition focus:outline-none"></label>
                    <label class="product-full-field text-sm font-medium text-[#52635B] dark:text-gray-300">SKU<input id="product-sku" required class="mt-2 rounded-xl border border-gray-200 dark:border-gray-600 focus:border-[#174B3C] focus:ring-2 focus:ring-teal-100/50 bg-white dark:bg-[#1A2E3B] dark:text-white px-4 py-2.5 text-sm w-full transition focus:outline-none"></label>
                    <label class="product-full-field text-sm font-medium text-[#52635B] dark:text-gray-300">القسم<select id="product-category" required class="mt-2 rounded-xl border border-gray-200 dark:border-gray-600 focus:border-[#174B3C] focus:ring-2 focus:ring-teal-100/50 bg-white dark:bg-[#1A2E3B] dark:text-white px-4 py-2.5 text-sm w-full transition focus:outline-none"></select></label>
                </div>
                <textarea id="product-description" rows="4" placeholder="وصف المنتج" class="product-full-field rounded-xl border border-gray-200 dark:border-gray-600 focus:border-[#174B3C] focus:ring-2 focus:ring-teal-100/50 bg-white dark:bg-[#1A2E3B] dark:text-white px-4 py-2.5 text-sm w-full transition focus:outline-none"></textarea>
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <label class="factory-price-field text-sm font-medium text-[#52635B] dark:text-gray-300">سعر المصنع USD<input type="number" step="0.01" min="0" id="product-factory-price" class="mt-2 rounded-xl border border-gray-200 dark:border-gray-600 focus:border-[#174B3C] focus:ring-2 focus:ring-teal-100/50 bg-white dark:bg-[#1A2E3B] dark:text-white px-4 py-2.5 text-sm w-full transition focus:outline-none"></label>
                    <label class="seller-price-field text-sm font-medium text-[#52635B] dark:text-gray-300">سعر البائع USD<input type="number" step="0.01" min="0" id="product-seller-price" class="mt-2 rounded-xl border border-gray-200 dark:border-gray-600 focus:border-[#174B3C] focus:ring-2 focus:ring-teal-100/50 bg-white dark:bg-[#1A2E3B] dark:text-white px-4 py-2.5 text-sm w-full transition focus:outline-none"></label>
                    <label class="text-sm font-medium text-[#52635B] dark:text-gray-300">المخزون<input type="number" min="0" id="product-stock" required class="mt-2 rounded-xl border border-gray-200 dark:border-gray-600 focus:border-[#174B3C] focus:ring-2 focus:ring-teal-100/50 bg-white dark:bg-[#1A2E3B] dark:text-white px-4 py-2.5 text-sm w-full transition focus:outline-none"></label>
                    <label class="text-sm font-medium text-[#52635B] dark:text-gray-300">MOQ<input type="number" min="1" id="product-moq" value="1" class="mt-2 rounded-xl border border-gray-200 dark:border-gray-600 focus:border-[#174B3C] focus:ring-2 focus:ring-teal-100/50 bg-white dark:bg-[#1A2E3B] dark:text-white px-4 py-2.5 text-sm w-full transition focus:outline-none"></label>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <label class="product-full-field flex items-center gap-2 text-sm text-[#172822] dark:text-gray-300"><input type="checkbox" id="product-active" checked class="w-4 h-4 accent-[#174B3C] text-[#174B3C] rounded focus:ring-[#174B3C]">نشط</label>
                    <label class="product-full-field flex items-center gap-2 text-sm text-[#172822] dark:text-gray-300"><input type="checkbox" id="product-age-restricted" class="w-4 h-4 accent-[#174B3C] text-[#174B3C] rounded focus:ring-[#174B3C]">مناسب لعمر 18+</label>
                </div>
                <label class="product-full-field block text-sm font-medium text-[#52635B] dark:text-gray-300">خيارات الطلب
                    <textarea id="product-order-options" rows="3" placeholder="Color: Red, Blue&#10;Size: S, M, L" class="mt-2 rounded-xl border border-gray-200 dark:border-gray-600 focus:border-[#174B3C] focus:ring-2 focus:ring-teal-100/50 bg-white dark:bg-[#1A2E3B] dark:text-white px-4 py-2.5 text-sm w-full transition focus:outline-none ltr text-left"></textarea>
                </label>
                <div id="product-image-fields" class="grid grid-cols-1 md:grid-cols-2 gap-5 border-t border-gray-100 dark:border-gray-700 pt-5">
                    <label class="text-sm font-medium text-[#52635B] dark:text-gray-300">الصورة الرئيسية (صورة واحدة فقط)<input type="file" id="product-hero-image" accept="image/*" class="mt-2 w-full text-sm text-[#52635B] file:ml-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:font-semibold file:bg-teal-50 file:text-[#174B3C] hover:file:bg-teal-100 dark:file:bg-teal-900/30 dark:file:text-teal-300"></label>
                    <label class="text-sm font-medium text-[#52635B] dark:text-gray-300">صور المعرض (يمكن اختيار أكثر من صورة)<input type="file" id="product-gallery-images" accept="image/*" multiple class="mt-2 w-full text-sm text-[#52635B] file:ml-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:font-semibold file:bg-teal-50 file:text-[#174B3C] hover:file:bg-teal-100 dark:file:bg-teal-900/30 dark:file:text-teal-300"></label>
                </div>
                <div id="image-manager" class="grid grid-cols-2 md:grid-cols-5 gap-3"></div>
                <div class="border-t border-gray-100 dark:border-gray-700 pt-5">
                    <div class="flex justify-between items-center mb-3">
                        <h3 class="text-base font-semibold text-[#172822] dark:text-white">شرائح الأسعار</h3>
                        <button type="button" id="add-tier-btn" class="flex items-center text-sm px-3.5 py-2 bg-teal-50 text-[#174B3C] rounded-xl hover:bg-teal-100 dark:bg-teal-900/30 dark:text-teal-300 dark:hover:bg-teal-900/50 font-semibold transition"><i data-lucide="plus" class="w-4 h-4 ml-1"></i>إضافة شريحة</button>
                    </div>
                    <div id="price-tiers-container" class="space-y-3"></div>
                </div>
                <div class="flex justify-between gap-3 pt-4 border-t border-gray-100 dark:border-gray-700">
                    <button type="button" id="delete-product-from-modal" class="hidden px-4 py-2 bg-red-500 text-white rounded-xl hover:bg-red-600 font-semibold text-sm transition">حذف المنتج</button>
                    <div class="flex gap-3 mr-auto">
                        <button type="button" id="cancel-product" class="px-5 py-2.5 bg-teal-50 hover:bg-teal-100 text-[#174B3C] dark:bg-gray-700 dark:text-gray-200 dark:hover:bg-gray-600 rounded-xl font-semibold text-sm transition">إلغاء</button>
                        <button type="submit" class="px-5 py-2.5 bg-[#174B3C] text-white rounded-xl hover:bg-[#36715D] font-semibold text-sm transition">حفظ المنتج</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div id="withdrawal-modal" class="fixed inset-0 bg-black/60 backdrop-blur-sm hidden items-center justify-center z-50 p-4">
        <div class="modal-content bg-white dark:bg-[#162535] rounded-2xl shadow-2xl border border-gray-100 dark:border-gray-700 max-w-lg w-full">
            <div class="flex justify-between items-center px-6 py-5 border-b border-gray-100 dark:border-gray-700">
                <div>
                    <h2 class="text-lg font-bold text-[#172822] dark:text-white" style="font-family:'Cairo',sans-serif">طلب سحب رصيد</h2>
                    <p class="text-xs text-[#52635B] dark:text-gray-400 mt-1">المتاح للسحب: <span id="withdrawable-balance-label" class="font-semibold text-[#174B3C] dark:text-teal-300">$0.00</span></p>
                </div>
                <button id="close-withdrawal-modal" class="text-[#52635B] hover:text-[#172822] dark:text-gray-400 dark:hover:text-white p-2 rounded-xl hover:bg-teal-50 dark:hover:bg-gray-700 transition"><i data-lucide="x" class="w-5 h-5"></i></button>
            </div>
            <form id="withdrawal-form" class="px-6 py-5 space-y-5">
                <label class="block text-sm font-medium text-[#52635B] dark:text-gray-300">المبلغ
                    <input type="number" step="0.01" min="0" id="withdrawal-amount" required class="mt-2 rounded-xl border border-gray-200 dark:border-gray-600 focus:border-[#174B3C] focus:ring-2 focus:ring-teal-100/50 bg-white dark:bg-[#1A2E3B] dark:text-white px-4 py-2.5 text-sm w-full transition focus:outline-none">
                </label>
                <label class="block text-sm font-medium text-[#52635B] dark:text-gray-300">طريقة التحويل
                    <select id="withdrawal-method" required class="mt-2 rounded-xl border border-gray-200 dark:border-gray-600 focus:border-[#174B3C] focus:ring-2 focus:ring-teal-100/50 bg-white dark:bg-[#1A2E3B] dark:text-white px-4 py-2.5 text-sm w-full transition focus:outline-none">
                        <option value="saved_bank">بيانات البنك المحفوظة</option>
                        <option value="custom_bank">بيانات بنك أخرى</option>
                        <option value="saved_online_payment">رقم الدفع الإلكتروني المحفوظ</option>
                        <option value="custom_online_payment">رقم دفع إلكتروني آخر</option>
                    </select>
                </label>
                <div id="withdrawal-bank-fields" class="hidden grid grid-cols-1 md:grid-cols-3 gap-4">
                    <label class="text-sm font-medium text-[#52635B] dark:text-gray-300">اسم البنك<input type="text" id="withdrawal-bank-name" class="mt-2 rounded-xl border border-gray-200 dark:border-gray-600 focus:border-[#174B3C] focus:ring-2 focus:ring-teal-100/50 bg-white dark:bg-[#1A2E3B] dark:text-white px-4 py-2.5 text-sm w-full transition focus:outline-none"></label>
                    <label class="text-sm font-medium text-[#52635B] dark:text-gray-300">رقم الحساب<input type="text" id="withdrawal-bank-account" class="mt-2 rounded-xl border border-gray-200 dark:border-gray-600 focus:border-[#174B3C] focus:ring-2 focus:ring-teal-100/50 bg-white dark:bg-[#1A2E3B] dark:text-white px-4 py-2.5 text-sm w-full transition focus:outline-none"></label>
                    <label class="text-sm font-medium text-[#52635B] dark:text-gray-300">IBAN<input type="text" id="withdrawal-bank-iban" class="mt-2 rounded-xl border border-gray-200 dark:border-gray-600 focus:border-[#174B3C] focus:ring-2 focus:ring-teal-100/50 bg-white dark:bg-[#1A2E3B] dark:text-white px-4 py-2.5 text-sm w-full transition focus:outline-none"></label>
                </div>
                <label id="withdrawal-online-field" class="hidden block text-sm font-medium text-[#52635B] dark:text-gray-300">رقم الدفع الإلكتروني
                    <input type="text" id="withdrawal-online-payment" class="mt-2 rounded-xl border border-gray-200 dark:border-gray-600 focus:border-[#174B3C] focus:ring-2 focus:ring-teal-100/50 bg-white dark:bg-[#1A2E3B] dark:text-white px-4 py-2.5 text-sm w-full transition focus:outline-none">
                </label>
                <div class="flex justify-end gap-3 pt-4 border-t border-gray-100 dark:border-gray-700">
                    <button type="button" id="cancel-withdrawal" class="px-5 py-2.5 bg-teal-50 hover:bg-teal-100 text-[#174B3C] dark:bg-gray-700 dark:text-gray-200 dark:hover:bg-gray-600 rounded-xl font-semibold text-sm transition">إلغاء</button>
                    <button type="submit" class="px-5 py-2.5 bg-[#174B3C] text-white rounded-xl hover:bg-[#36715D] font-semibold text-sm transition">إرسال الطلب</button>
                </div>
            </form>
        </div>
    </div>

    <div id="success-toast" class="fixed top-4 left-1/2 -translate-x-1/2 bg-green-500 text-white px-6 py-4 rounded-2xl shadow-xl hidden items-center gap-3 z-50">
        <i data-lucide="check-circle" class="w-6 h-6"></i><span id="toast-message">تمت العملية بنجاح</span>
    </div>

    <script>
        const state = { profile: null, categories: [], products: [], sourceProducts: [], editingProduct: null, sellerOfferProductId: null, existingImages: [], heroFromGallery: null, balances: { withdrawable: 0 } };
        const money = value => `$${Number(value || 0).toFixed(2)}`;
        const byId = id => document.getElementById(id);

        if (!api.isAuthenticated() || !['seller', 'factory'].includes(api.user?.role)) {
            window.location.href = '{{ url('/') }}';
        }

        function showToast(message, type = 'success') {
            const toast = byId('success-toast');
            byId('toast-message').textContent = message;
            toast.classList.toggle('bg-red-500', type === 'error');
            toast.classList.toggle('bg-green-500', type !== 'error');
            toast.classList.remove('hidden');
            toast.classList.add('flex');
            setTimeout(() => toast.classList.add('hidden'), 2500);
            lucide.createIcons();
        }

        async function vendorRequest(endpoint, options = {}) {
            try {
                const response = await fetch(`${window.location.origin}/api/v1/vendor${endpoint}`, {
                    ...options,
                    headers: {
                        Accept: 'application/json',
                        Authorization: `Bearer ${api.token}`,
                        ...(options.body instanceof FormData ? {} : { 'Content-Type': 'application/json' }),
                        ...options.headers,
                    },
                });
                const data = await response.json();
                if (!response.ok) throw new Error(data.message || 'Request failed');
                return data;
            } catch (error) {
                showToast(error.message, 'error');
                throw error;
            }
        }

        function setDarkMode() {
            const toggle = byId('dark-mode-toggle');
            if (localStorage.getItem('darkMode') === 'enabled') {
                document.documentElement.classList.add('dark');
                toggle.checked = true;
            }
            toggle.addEventListener('change', () => {
                document.documentElement.classList.toggle('dark', toggle.checked);
                localStorage.setItem('darkMode', toggle.checked ? 'enabled' : 'disabled');
            });
        }

        function setupNavigation() {
            document.querySelectorAll('.nav-link').forEach(link => {
                link.addEventListener('click', e => {
                    e.preventDefault();
                    document.querySelectorAll('.nav-link').forEach(item => {
                        item.classList.remove('active', 'bg-[#174B3C]', 'text-white', 'shadow-sm');
                        item.classList.add('text-[#52635B]', 'dark:text-gray-400', 'hover:bg-teal-50', 'hover:text-[#174B3C]', 'dark:hover:bg-teal-900/30');
                    });
                    link.classList.add('active', 'bg-[#174B3C]', 'text-white', 'shadow-sm');
                    link.classList.remove('text-[#52635B]', 'dark:text-gray-400', 'hover:bg-teal-50', 'hover:text-[#174B3C]', 'dark:hover:bg-teal-900/30');
                    document.querySelectorAll('.page-content').forEach(page => page.classList.toggle('hidden', page.id !== link.dataset.page));
                });
            });
        }

        async function init() {
            setDarkMode();
            setupNavigation();
            lucide.createIcons();
            await Promise.all([loadProfile(), loadCategories()]);
            await Promise.all([loadDashboard(), loadProducts(), loadOrders(), loadEarnings()]);
            bindForms();
        }

        async function loadProfile() {
            const profile = await vendorRequest('/profile');
            state.profile = profile;
            const isFactory = profile.role === 'factory';
            byId('panel-title').textContent = isFactory ? 'TradyB Factory' : 'TradyB Seller';
            byId('business-name').textContent = profile.business?.name || api.getUserName();
            const business = profile.business || {};
            byId('store-name').value = business.name || '';
            byId('store-email').value = business.email || '';
            byId('store-phone').value = business.phone || '';
            byId('store-online-payment').value = business.online_payment || business.online_payments || '';
            byId('store-address').value = business.address || '';
            byId('store-description').value = business.description || '';
            byId('store-bank-name').value = business.bank_name || '';
            byId('store-bank-account').value = business.bank_account || '';
            byId('store-bank-iban').value = business.bank_iban || '';
            updateRoleUi();
        }

        function role() {
            return state.profile?.role || api.user?.role;
        }

        function isSeller() {
            return role() === 'seller';
        }

        function isFactory() {
            return role() === 'factory';
        }

        function updateRoleUi() {
            const sellExistingBtn = byId('sell-existing-product-btn');
            sellExistingBtn.classList.toggle('hidden', !isSeller());
            sellExistingBtn.classList.toggle('flex', isSeller());
        }

        async function loadCategories() {
            state.categories = await api.getCategories();
            byId('product-category').innerHTML = '<option value="">اختر القسم</option>' + state.categories.map(cat => `<option value="${cat.id}">${categoryLabel(cat)}</option>`).join('');
        }

        function categoryLabel(category) {
            const labels = {
                electronics: 'الإلكترونيات',
                fashion: 'الأزياء',
                'home-garden': 'المنزل والحديقة',
                sports: 'الرياضة',
                books: 'الكتب',
                other: 'أخرى',
            };

            return escapeHtml(labels[category.slug] || category.name || '');
        }

        async function loadDashboard() {
            const data = await vendorRequest('/dashboard');
            byId('stat-earnings').textContent = money(data.earnings);
            byId('stat-new-orders').textContent = data.new_orders_count || 0;
            byId('stat-products').textContent = data.products_count || 0;
            byId('stat-engagement').textContent = (data.reactions_count || 0) + (data.comments_count || 0) + (data.shares_count || 0);
            byId('recent-orders').innerHTML = (data.recent_orders || []).length ? data.recent_orders.map(order => `
                <div class="flex justify-between items-center p-3 rounded-xl bg-[#F3F1E9] dark:bg-gray-800/60 border border-gray-100 dark:border-gray-700">
                    <span class="font-semibold text-[#172822] dark:text-white">${order.order_number}</span><span class="text-sm text-[#52635B] dark:text-gray-300">${order.status}</span><span class="font-semibold text-[#174B3C] dark:text-teal-300">${money(order.total)}</span>
                </div>`).join('') : '<p class="text-[#52635B]">لا توجد اوردرات بعد</p>';
            byId('top-products').innerHTML = (data.top_products || []).length ? data.top_products.map(product => `
                <div class="flex items-center justify-between">
                    <div><p class="font-medium text-[#172822] dark:text-white">${product.name}</p><p class="text-sm text-[#52635B] dark:text-gray-400">${product.sku || ''}</p></div>
                    <div class="flex gap-2 text-sm text-[#52635B] dark:text-gray-300">
                        <span><i data-lucide="heart" class="inline w-4 h-4 text-red-500"></i> ${product.reactions_count}</span>
                        <span><i data-lucide="message-circle" class="inline w-4 h-4 text-[#36715D]"></i> ${product.comments_count}</span>
                        <span><i data-lucide="share-2" class="inline w-4 h-4 text-green-500"></i> ${product.shares_count}</span>
                    </div>
                </div>`).join('') : '<p class="text-[#52635B]">لا توجد منتجات بعد</p>';
            lucide.createIcons();
        }

        async function loadProducts(search = '') {
            const result = await vendorRequest(`/products${search ? `?search=${encodeURIComponent(search)}` : ''}`);
            state.products = result.data || [];
            byId('product-table-body').innerHTML = state.products.length ? state.products.map(product => `
                <tr class="hover:bg-teal-50 dark:hover:bg-teal-900/20 transition-colors">
                    <td class="p-4"><img src="${product.image || 'https://placehold.co/80x80/0f4c5c/fff?text=P'}" class="w-16 h-16 rounded-xl object-cover border border-gray-100 dark:border-gray-700" alt=""></td>
                    <td class="p-4 text-[#52635B] dark:text-gray-300">${product.sku || '-'}</td>
                    <td class="p-4 text-[#172822] dark:text-gray-200 font-medium">${product.name}</td>
                    <td class="p-4 text-[#172822] dark:text-gray-200 font-semibold">${productPriceLabel(product)}</td>
                    <td class="p-4 text-[#172822] dark:text-gray-200">${product.stock ?? 0}</td>
                    <td class="p-4 text-[#52635B] dark:text-gray-300">
                        <div class="flex gap-3">
                            <span title="Reactions"><i data-lucide="heart" class="inline w-4 h-4 text-red-500"></i> ${product.reactions_count || 0}</span>
                            <span title="Comments"><i data-lucide="message-circle" class="inline w-4 h-4 text-[#36715D]"></i> ${product.comments_count || 0}</span>
                            <span title="Shares"><i data-lucide="share-2" class="inline w-4 h-4 text-green-500"></i> ${product.shares_count || 0}</span>
                            <span title="Views"><i data-lucide="eye" class="inline w-4 h-4 text-gray-500"></i> ${product.view_count || 0}</span>
                        </div>
                    </td>
                    <td class="p-4">
                        <button class="edit-product-btn text-[#174B3C] hover:text-[#36715D] dark:text-teal-300 dark:hover:text-teal-200 ml-2 transition" data-id="${product.id}"><i data-lucide="edit-2" class="w-5 h-5"></i></button>
                        <button class="delete-product-btn text-red-500 hover:text-red-700 transition" data-id="${product.id}"><i data-lucide="trash-2" class="w-5 h-5"></i></button>
                    </td>
                </tr>`).join('') : '<tr><td colspan="7" class="p-6 text-center text-[#52635B]">لا توجد منتجات</td></tr>';
            lucide.createIcons();
        }

        function productPriceLabel(product) {
            if (isFactory()) return money(product.factory_price);
            if (isSeller()) return money(product.seller_price);

            return `${money(product.factory_price)} / ${money(product.seller_price)}`;
        }

        function vendorAllowedItemStatuses(status) {
            return {
                forwarded: ['processing'],
                processing: ['shipped'],
                shipped: ['delivered'],
            }[status] || [];
        }

        function vendorFulfillmentBadge(status) {
            const classes = {
                pending: 'bg-amber-100 text-amber-800 dark:bg-amber-500/20 dark:text-amber-300',
                pending_review: 'bg-amber-100 text-amber-800 dark:bg-amber-500/20 dark:text-amber-300',
                forwarded: 'bg-teal-100 text-[#174B3C] dark:bg-teal-500/20 dark:text-teal-300',
                processing: 'bg-amber-100 text-amber-800 dark:bg-amber-500/20 dark:text-amber-300',
                shipped: 'bg-teal-50 text-[#36715D] dark:bg-teal-500/20 dark:text-teal-300',
                delivered: 'bg-green-100 text-green-800 dark:bg-green-500/20 dark:text-green-300',
                cancelled: 'bg-red-100 text-red-800 dark:bg-red-500/20 dark:text-red-300',
                rejected: 'bg-red-100 text-red-800 dark:bg-red-500/20 dark:text-red-300',
            };

            return `<span class="inline-flex items-center px-3 py-1 text-xs font-semibold rounded-full ${classes[status] || 'bg-gray-100 text-gray-700 dark:bg-gray-700 dark:text-gray-200'}">${statusLabel(status)}</span>`;
        }

        function renderSellerOrderSummary(orders) {
            const items = orders.flatMap(order => order.items || []);
            const countByStatus = status => items.filter(item => item.fulfillment_status === status).length;
            const activeCount = items.filter(item => ['processing', 'shipped'].includes(item.fulfillment_status)).length;
            const cards = [
                { label: 'إجمالي الاوردرات', value: orders.length, icon: 'clipboard-list', tone: 'text-[#174B3C] dark:text-teal-300' },
                { label: 'بانتظار البدء', value: countByStatus('forwarded'), icon: 'send', tone: 'text-[#66752A] dark:text-amber-300' },
                { label: 'قيد التنفيذ', value: activeCount, icon: 'truck', tone: 'text-[#36715D] dark:text-teal-300' },
                { label: 'تم التسليم', value: countByStatus('delivered'), icon: 'check-circle-2', tone: 'text-green-600 dark:text-green-300' },
            ];

            byId('seller-order-summary').innerHTML = cards.map(card => `
                <div class="bg-white dark:bg-[#162535] rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-5">
                    <div class="flex items-center justify-between gap-3">
                        <div>
                            <p class="text-sm text-[#52635B] dark:text-gray-400">${card.label}</p>
                            <p class="mt-1 text-2xl font-bold text-[#172822] dark:text-white">${card.value}</p>
                        </div>
                        <div class="w-10 h-10 rounded-xl bg-teal-50 dark:bg-gray-700 flex items-center justify-center ${card.tone}">
                            <i data-lucide="${card.icon}" class="w-5 h-5"></i>
                        </div>
                    </div>
                </div>
            `).join('');
        }

        function vendorItemProgress(status) {
            const steps = ['forwarded', 'processing', 'shipped', 'delivered'];
            const currentIndex = steps.indexOf(status);

            return `
                <div class="mt-3 flex flex-wrap gap-2">
                    ${steps.map((step, index) => `
                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-semibold ${currentIndex >= index ? 'bg-teal-50 text-[#174B3C] dark:bg-teal-500/20 dark:text-teal-300' : 'bg-gray-100 text-gray-500 dark:bg-gray-700 dark:text-gray-400'}">
                            ${currentIndex >= index ? '<i data-lucide="check" class="w-3 h-3"></i>' : ''}
                            ${statusLabel(step)}
                        </span>
                    `).join('')}
                </div>
            `;
        }

        function vendorItemStatusAction(order, item) {
            const allowed = vendorAllowedItemStatuses(item.fulfillment_status);
            if (!allowed.length) {
                return `<p class="text-sm text-[#52635B] dark:text-gray-400">${item.fulfillment_status === 'delivered' ? 'تم اكتمال التسليم' : 'لا يوجد تحديث متاح حالياً'}</p>`;
            }

            const nextStatus = allowed[0];
            return `
                <button type="button" class="vendor-item-status-btn w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-[#174B3C] text-white text-sm font-semibold hover:bg-[#36715D] transition"
                    data-order-id="${order.id}"
                    data-item-id="${item.id}"
                    data-item-name="${escapeHtml(item.product_name || item.product?.name || 'Product')}"
                    data-order="${escapeHtml(order.order_number || order.id)}"
                    data-current-status="${escapeHtml(item.fulfillment_status || '')}"
                    data-allowed-statuses="${allowed.join(',')}">
                    <i data-lucide="clipboard-check" class="w-4 h-4"></i>
                    تحديث إلى ${statusLabel(nextStatus)}
                </button>
            `;
        }

        function vendorOrderItems(order) {
            const items = order.items || [];
            if (!items.length) {
                return '<div class="p-5 text-center text-[#52635B] dark:text-gray-400">لا توجد منتجات مرتبطة بهذا الاوردر حالياً</div>';
            }

            return items.map(item => `
                <div class="p-4 md:p-5 grid gap-4 lg:grid-cols-[minmax(0,1fr)_220px] lg:items-center">
                    <div class="flex items-start gap-4 min-w-0">
                        ${item.product?.image ? `<img src="${escapeHtml(item.product.image)}" class="w-16 h-16 rounded-xl object-cover border border-gray-100 dark:border-gray-700" alt="">` : '<div class="w-16 h-16 rounded-xl bg-teal-50 dark:bg-gray-700 flex items-center justify-center flex-shrink-0"><i data-lucide="package" class="w-6 h-6 text-[#174B3C] dark:text-teal-300"></i></div>'}
                        <div class="min-w-0 flex-1">
                            <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-2">
                                <div class="min-w-0">
                                    <p class="font-semibold text-[#172822] dark:text-white truncate">${escapeHtml(item.product_name || item.product?.name || 'Product')}</p>
                                    <p class="mt-1 text-sm text-[#52635B] dark:text-gray-400">${item.quantity} x ${money(item.price)}</p>
                                </div>
                                <div class="flex flex-col items-start sm:items-end gap-2">
                                    ${vendorFulfillmentBadge(item.fulfillment_status)}
                                    <span class="font-bold text-[#172822] dark:text-white whitespace-nowrap">${money(item.total)}</span>
                                </div>
                            </div>
                            ${vendorItemProgress(item.fulfillment_status)}
                        </div>
                    </div>
                    <div class="rounded-xl border border-gray-100 dark:border-gray-700 bg-[#F3F1E9] dark:bg-gray-900/40 p-3">
                        <p class="mb-2 text-xs font-semibold uppercase text-[#52635B]">تحديث الحالة</p>
                        ${vendorItemStatusAction(order, item)}
                    </div>
                </div>
            `).join('');
        }

        function vendorOrderCard(order) {
            return `
                <article class="bg-white dark:bg-[#162535] rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
                    <div class="p-4 md:p-5 border-b border-gray-100 dark:border-gray-700 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <h2 class="text-xl font-bold text-[#172822] dark:text-white">${escapeHtml(order.order_number || '#' + order.id)}</h2>
                                ${vendorFulfillmentBadge(order.status)}
                            </div>
                            <div class="mt-2 flex flex-wrap gap-x-5 gap-y-1 text-sm text-[#52635B] dark:text-gray-400">
                                <span class="inline-flex items-center gap-1"><i data-lucide="user" class="w-4 h-4"></i>${escapeHtml(order.shipping_name || order.user?.name || '-')}</span>
                                <span class="inline-flex items-center gap-1"><i data-lucide="calendar" class="w-4 h-4"></i>${escapeHtml((order.created_at || '').slice(0, 10) || '-')}</span>
                                <span class="inline-flex items-center gap-1"><i data-lucide="package" class="w-4 h-4"></i>${(order.items || []).length} منتجات</span>
                            </div>
                        </div>
                        <div class="lg:text-left">
                            <p class="text-sm text-[#52635B] dark:text-gray-400">الإجمالي</p>
                            <p class="text-2xl font-bold text-[#172822] dark:text-white">${money(order.total)}</p>
                        </div>
                    </div>
                    <div class="divide-y divide-gray-100 dark:divide-gray-700">${vendorOrderItems(order)}</div>
                </article>
            `;
        }

        async function loadOrders() {
            const result = await vendorRequest('/orders');
            const orders = result.data || [];
            renderSellerOrderSummary(orders);
            byId('seller-orders-list').innerHTML = orders.length ? orders.map(vendorOrderCard).join('') : `
                <div class="bg-white dark:bg-[#162535] rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-8 text-center">
                    <i data-lucide="clipboard-list" class="w-10 h-10 mx-auto text-teal-200 dark:text-gray-600"></i>
                    <p class="mt-3 text-[#52635B] dark:text-gray-400">لا توجد اوردرات حالياً</p>
                </div>
            `;
            lucide.createIcons();
        }

        async function loadEarnings() {
            const data = await vendorRequest('/earnings');
            state.balances = data;
            byId('available-earnings').textContent = money(data.available);
            byId('pending-earnings').textContent = money(data.pending);
            byId('reserved-earnings').textContent = money(data.reserved);
            byId('withdrawn-earnings').textContent = money(data.withdrawn);
            byId('withdrawable-balance-label').textContent = money(data.withdrawable);
            byId('withdrawal-amount').max = Number(data.withdrawable || 0).toFixed(2);
            byId('earnings-table-body').innerHTML = (data.transactions || []).length ? data.transactions.map(row => `
                <tr class="hover:bg-teal-50 dark:hover:bg-teal-900/20 transition-colors">
                    <td class="p-4 text-[#172822] dark:text-gray-200">${row.date || '-'}</td>
                    <td class="p-4 text-[#172822] dark:text-gray-200">${escapeHtml(row.description || '-')}</td>
                    <td class="p-4 text-[#172822] dark:text-gray-200">${statusLabel(row.status)}</td>
                    <td class="p-4 text-[#172822] dark:text-gray-200">${money(row.gross)}</td>
                    <td class="p-4 text-red-600 font-bold">${money(row.cut)}</td>
                    <td class="p-4 text-green-600 font-bold">${money(row.amount)}</td>
                </tr>
            `).join('') : '<tr><td colspan="6" class="p-6 text-center text-[#52635B]">لا توجد معاملات</td></tr>';
            byId('withdrawals-table-body').innerHTML = (data.withdrawals || []).length ? data.withdrawals.map(row => `
                <tr class="hover:bg-teal-50 dark:hover:bg-teal-900/20 transition-colors">
                    <td class="p-4 text-[#172822] dark:text-gray-200">${(row.created_at || '').slice(0, 10) || '-'}</td>
                    <td class="p-4 text-[#172822] dark:text-gray-200 font-bold">${money(row.amount)}</td>
                    <td class="p-4 text-[#172822] dark:text-gray-200">${withdrawalSourceLabel(row.source)} - ${payoutMethodLabel(row.payout_method)}<div class="text-xs text-[#52635B] ltr text-left">${payoutDetailsText(row.payout_details)}</div></td>
                    <td class="p-4">${withdrawalStatusBadge(row.status)}</td>
                    <td class="p-4">${row.admin_proof_image ? `<a href="${row.admin_proof_image}" target="_blank" class="inline-flex items-center gap-2 text-[#174B3C] hover:text-[#36715D] dark:text-teal-300 font-medium"><i data-lucide="image" class="w-4 h-4"></i>عرض الصورة</a>` : '<span class="text-gray-400">لا يوجد</span>'}</td>
                </tr>
            `).join('') : '<tr><td colspan="5" class="p-6 text-center text-[#52635B]">لا توجد طلبات سحب</td></tr>';
            lucide.createIcons();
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

        function statusLabel(status) {
            const labels = { pending_review: 'قيد مراجعة الإدارة', forwarded: 'تم التحويل', pending: 'معلق', processing: 'قيد التجهيز', shipped: 'تم الشحن', delivered: 'تم التسليم', cancelled: 'ملغي', refunded: 'مسترد', rejected: 'مرفوض' };
            return labels[status] || status || '-';
        }

        function openVendorStatusModal({ orderId, itemId, allowedStatuses, currentStatus, orderNumber, itemName }) {
            allowedStatuses = Array.isArray(allowedStatuses) ? allowedStatuses.filter(Boolean) : [];
            if (!allowedStatuses.length) {
                showToast('لا يوجد تحديث متاح لهذا المنتج', 'error');
                return;
            }

            document.getElementById('vendor-status-modal')?.remove();
            document.body.classList.add('overflow-hidden');
            document.body.insertAdjacentHTML('beforeend', `
                <div id="vendor-status-modal" class="fixed inset-0 z-[100] flex items-center justify-center bg-black/60 backdrop-blur-sm p-4" onclick="if (event.target.id === 'vendor-status-modal') closeVendorStatusModal()">
                    <form id="vendor-status-form" class="w-full max-w-lg bg-white dark:bg-[#162535] rounded-2xl shadow-2xl border border-gray-100 dark:border-gray-700 p-6 space-y-4">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <h3 class="text-xl font-bold text-[#172822] dark:text-white">تحديث حالة الاوردر</h3>
                                <p class="text-sm text-[#52635B] dark:text-gray-400">${escapeHtml(orderNumber)} - ${escapeHtml(itemName)}</p>
                            </div>
                            <button type="button" onclick="closeVendorStatusModal()" class="p-2 rounded-xl text-[#52635B] hover:bg-teal-50 hover:text-[#174B3C] dark:hover:bg-gray-700 transition"><i data-lucide="x" class="w-5 h-5"></i></button>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div class="rounded-xl border border-gray-100 dark:border-gray-700 bg-[#F3F1E9] dark:bg-gray-900/40 p-3">
                                <p class="text-xs text-[#52635B] dark:text-gray-400">الحالة الحالية</p>
                                <p class="mt-1 font-semibold text-[#172822] dark:text-white">${statusLabel(currentStatus)}</p>
                            </div>
                            <label class="block text-sm font-medium text-[#172822] dark:text-gray-300">الحالة التالية
                                <select id="vendor-status-next" required class="mt-2 w-full p-3 rounded-xl border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-700 text-[#172822] dark:text-gray-100 focus:outline-none focus:border-[#174B3C] focus:ring-2 focus:ring-teal-100 dark:focus:ring-teal-900/40">
                                    ${allowedStatuses.map(status => `<option value="${escapeHtml(status)}">${statusLabel(status)}</option>`).join('')}
                                </select>
                            </label>
                        </div>
                        <label class="block text-sm font-medium text-[#172822] dark:text-gray-300">نقطة التتبع / المكان
                            <input id="vendor-status-location" type="text" class="mt-2 w-full p-3 rounded-xl border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-700 text-[#172822] dark:text-gray-100 focus:outline-none focus:border-[#174B3C] focus:ring-2 focus:ring-teal-100 dark:focus:ring-teal-900/40" placeholder="مثال: مخزن المورد">
                        </label>
                        <label class="block text-sm font-medium text-[#172822] dark:text-gray-300">رسالة للعميل
                            <textarea id="vendor-status-message" rows="3" class="mt-2 w-full p-3 rounded-xl border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-700 text-[#172822] dark:text-gray-100 focus:outline-none focus:border-[#174B3C] focus:ring-2 focus:ring-teal-100 dark:focus:ring-teal-900/40" placeholder="سيتم استخدام رسالة افتراضية لو تركتها فارغة"></textarea>
                        </label>
                        <div class="flex flex-col sm:flex-row gap-2 pt-2">
                            <button type="submit" id="vendor-status-submit" class="flex-1 p-3 rounded-xl bg-[#174B3C] text-white font-bold hover:bg-[#36715D] transition">حفظ التحديث</button>
                            <button type="button" onclick="closeVendorStatusModal()" class="px-5 py-3 rounded-xl bg-teal-50 hover:bg-teal-100 text-[#174B3C] dark:bg-gray-700 dark:text-gray-200 font-semibold dark:hover:bg-gray-600 transition">إلغاء</button>
                        </div>
                    </form>
                </div>
            `);
            lucide.createIcons();

            document.getElementById('vendor-status-form').addEventListener('submit', async event => {
                event.preventDefault();
                const nextStatus = document.getElementById('vendor-status-next').value;
                const submitBtn = document.getElementById('vendor-status-submit');
                if (!nextStatus) {
                    showToast('اختر الحالة التالية أولاً', 'error');
                    return;
                }

                try {
                    submitBtn.disabled = true;
                    submitBtn.textContent = 'جار الحفظ...';
                    await vendorRequest(`/orders/${orderId}/items/${itemId}/status`, {
                        method: 'PATCH',
                        body: JSON.stringify({
                            status: nextStatus,
                            location_label: document.getElementById('vendor-status-location').value.trim(),
                            message: document.getElementById('vendor-status-message').value.trim(),
                        }),
                    });
                    closeVendorStatusModal();
                    showToast('تم تحديث حالة الاوردر');
                    await loadDashboard();
                    await loadOrders();
                    await loadEarnings();
                } catch (err) {
                    alert('فشل تحديث حالة الاوردر: ' + err.message);
                    submitBtn.disabled = false;
                    submitBtn.textContent = 'حفظ التحديث';
                }
            });
        }

        function closeVendorStatusModal() {
            document.getElementById('vendor-status-modal')?.remove();
            document.body.classList.remove('overflow-hidden');
        }

        function payoutMethodLabel(method) {
            return {
                saved_bank: 'البنك المحفوظ',
                custom_bank: 'بنك آخر',
                saved_online_payment: 'الدفع الإلكتروني المحفوظ',
                custom_online_payment: 'دفع إلكتروني آخر',
            }[method] || method || '-';
        }

        function payoutDetailsText(details = {}) {
            details = details || {};
            if (details.online_payment) return escapeHtml(details.online_payment);
            return escapeHtml([details.bank_name, details.bank_account, details.bank_iban].filter(Boolean).join(' / ') || '-');
        }

        function withdrawalStatusBadge(status) {
            const classes = {
                pending: 'bg-amber-100 text-amber-800 dark:bg-amber-500/20 dark:text-amber-300',
                approved: 'bg-green-100 text-green-800 dark:bg-green-500/20 dark:text-green-300',
                rejected: 'bg-red-100 text-red-800 dark:bg-red-500/20 dark:text-red-300',
            };
            const labels = { pending: 'قيد المراجعة', approved: 'تم التحويل', rejected: 'مرفوض' };
            return `<span class="px-3 py-1 text-sm font-semibold ${classes[status] || classes.pending} rounded-full">${labels[status] || status}</span>`;
        }

        function withdrawalSourceLabel(source) {
            return source === 'admin_payout' ? 'دفع من الإدارة' : 'طلب سحب';
        }

        function bindForms() {
            byId('product-search').addEventListener('input', e => loadProducts(e.target.value.trim()));
            byId('add-product-btn').addEventListener('click', () => openProductModal());
            byId('sell-existing-product-btn').addEventListener('click', openSellerOfferModal);
            byId('source-product-select').addEventListener('change', e => selectSourceProduct(Number(e.target.value || 0)));
            byId('close-product-modal').addEventListener('click', closeProductModal);
            byId('cancel-product').addEventListener('click', closeProductModal);
            byId('product-form').addEventListener('submit', saveProduct);
            byId('add-tier-btn').addEventListener('click', () => addTierRow());
            byId('delete-product-from-modal').addEventListener('click', () => state.editingProduct && deleteProduct(state.editingProduct.id));
            byId('settings-form').addEventListener('submit', saveSettings);
            byId('open-withdrawal-modal').addEventListener('click', openWithdrawalModal);
            byId('close-withdrawal-modal').addEventListener('click', closeWithdrawalModal);
            byId('cancel-withdrawal').addEventListener('click', closeWithdrawalModal);
            byId('withdrawal-method').addEventListener('change', updateWithdrawalFields);
            byId('withdrawal-form').addEventListener('submit', submitWithdrawal);

            document.addEventListener('click', e => {
                const editBtn = e.target.closest('.edit-product-btn');
                const deleteBtn = e.target.closest('.delete-product-btn');
                const removeTier = e.target.closest('.remove-tier-btn');
                const removeImage = e.target.closest('.remove-image-btn');
                const heroBtn = e.target.closest('.make-hero-btn');
                if (editBtn) openProductModal(state.products.find(product => product.id === Number(editBtn.dataset.id)));
                if (deleteBtn) deleteProduct(Number(deleteBtn.dataset.id));
                if (removeTier) removeTier.closest('.tier-row').remove();
                if (removeImage) {
                    state.existingImages = state.existingImages.filter(image => image !== removeImage.dataset.image);
                    renderImageManager();
                }
                if (heroBtn) {
                    state.heroFromGallery = heroBtn.dataset.image;
                    renderImageManager();
                }
            });

            document.addEventListener('click', e => {
                const statusBtn = e.target.closest('.vendor-item-status-btn');
                if (statusBtn) {
                    openVendorStatusModal({
                        orderId: statusBtn.dataset.orderId,
                        itemId: statusBtn.dataset.itemId,
                        orderNumber: statusBtn.dataset.order,
                        itemName: statusBtn.dataset.itemName,
                        currentStatus: statusBtn.dataset.currentStatus,
                        allowedStatuses: (statusBtn.dataset.allowedStatuses || '').split(',').filter(Boolean),
                    });
                }
            });
        }

        function openWithdrawalModal() {
            byId('withdrawal-form').reset();
            byId('withdrawal-amount').max = Number(state.balances.withdrawable || 0).toFixed(2);
            byId('withdrawal-amount').value = Number(state.balances.withdrawable || 0).toFixed(2);
            byId('withdrawable-balance-label').textContent = money(state.balances.withdrawable);
            updateWithdrawalFields();
            byId('withdrawal-modal').classList.remove('hidden');
            byId('withdrawal-modal').classList.add('flex');
            lucide.createIcons();
        }

        function closeWithdrawalModal() {
            byId('withdrawal-modal').classList.add('hidden');
            byId('withdrawal-modal').classList.remove('flex');
        }

        function updateWithdrawalFields() {
            const method = byId('withdrawal-method').value;
            byId('withdrawal-bank-fields').classList.toggle('hidden', method !== 'custom_bank');
            byId('withdrawal-online-field').classList.toggle('hidden', method !== 'custom_online_payment');
        }

        async function submitWithdrawal(e) {
            e.preventDefault();
            const payload = {
                amount: Number(byId('withdrawal-amount').value || 0),
                payout_method: byId('withdrawal-method').value,
                bank_name: byId('withdrawal-bank-name').value,
                bank_account: byId('withdrawal-bank-account').value,
                bank_iban: byId('withdrawal-bank-iban').value,
                online_payment: byId('withdrawal-online-payment').value,
            };

            await vendorRequest('/withdrawals', {
                method: 'POST',
                body: JSON.stringify(payload),
            });
            showToast('تم إرسال طلب السحب');
            closeWithdrawalModal();
            await Promise.all([loadEarnings(), loadDashboard()]);
        }

        async function openSellerOfferModal() {
            if (!isSeller()) return;

            try {
                await loadSourceProducts();
                openProductModal(null, true);
            } catch (error) {
                showToast(error.message || 'تعذر تحميل المنتجات', 'error');
            }
        }

        async function loadSourceProducts() {
            const result = await api.getProducts({ per_page: 100, sort: 'name', direction: 'asc' });
            state.sourceProducts = result.data || result || [];
            byId('source-product-select').innerHTML = '<option value="">اختر منتج</option>' + state.sourceProducts.map(product => `
                <option value="${product.id}">${escapeHtml(product.name)} ${product.sku ? `- ${escapeHtml(product.sku)}` : ''}</option>
            `).join('');
        }

        function selectSourceProduct(id) {
            const product = state.sourceProducts.find(item => Number(item.id) === id);
            state.sellerOfferProductId = product ? product.id : 0;
            byId('source-product-summary').textContent = product
                ? `${product.name} - ${money(product.factory_price || product.seller_price || product.price)}`
                : '';

            byId('product-name').value = product?.name || '';
            byId('product-sku').value = product?.sku || '';
            byId('product-category').value = product?.category_id || '';
            byId('product-description').value = product?.description || '';
            byId('product-seller-price').value = Number(product?.seller_id || 0) === Number(state.profile?.business?.id || 0) ? product?.seller_price || '' : '';
            byId('product-stock').value = product?.stock ?? 0;
            byId('product-moq').value = product?.moq || 1;
            byId('price-tiers-container').innerHTML = '';

            (product?.pricing_tiers || product?.all_pricing_tiers || []).forEach(tier => addTierRow({
                tier_label: tier.tier_label,
                min_qty: tier.min_qty,
                max_qty: tier.max_qty,
                seller_price_usd: Number(product?.seller_id || 0) === Number(state.profile?.business?.id || 0) ? tier.seller_price_usd : '',
            }));

            updateProductFormMode();
        }

        function openProductModal(product = null, sellerOffer = false) {
            state.editingProduct = product || null;
            state.sellerOfferProductId = sellerOffer ? 0 : null;
            state.existingImages = product?.images ? [...product.images] : [];
            state.heroFromGallery = null;
            byId('product-modal-title').textContent = sellerOffer ? 'إضافة سعر لمنتج موجود' : (product ? 'تعديل المنتج' : 'إضافة منتج');
            byId('product-form').reset();
            byId('source-product-summary').textContent = '';
            byId('source-product-select').value = '';
            byId('product-id').value = product?.id || '';
            byId('product-name').value = product?.name || '';
            byId('product-sku').value = product?.sku || '';
            byId('product-category').value = product?.category_id || '';
            byId('product-description').value = product?.description || '';
            byId('product-factory-price').value = product?.factory_price || '';
            byId('product-seller-price').value = product?.seller_price || '';
            byId('product-stock').value = product?.stock ?? 0;
            byId('product-moq').value = product?.moq || 1;
            byId('product-active').checked = product ? !!product.is_active : true;
            byId('product-age-restricted').checked = product ? !!product.is_age_restricted : false;
            byId('product-order-options').value = formatOrderOptionsInput(product?.order_options || []);
            byId('price-tiers-container').innerHTML = '';
            (product?.all_pricing_tiers || []).forEach(tier => addTierRow(tier));
            renderImageManager();
            updateProductFormMode();
            byId('product-modal').classList.remove('hidden');
            byId('product-modal').classList.add('flex');
            lucide.createIcons();
        }

        function updateProductFormMode() {
            const sellerOffer = state.sellerOfferProductId !== null;
            byId('seller-offer-panel').classList.toggle('hidden', !sellerOffer);
            byId('delete-product-from-modal').classList.toggle('hidden', sellerOffer || !state.editingProduct);

            document.querySelectorAll('.factory-price-field, .tier-factory-field').forEach(element => {
                element.classList.toggle('hidden', !isFactory());
            });
            document.querySelectorAll('.seller-price-field, .tier-seller-field').forEach(element => {
                element.classList.toggle('hidden', !isSeller());
            });
            document.querySelectorAll('.product-full-field').forEach(element => {
                element.classList.toggle('hidden', sellerOffer);
            });

            byId('product-image-fields').classList.toggle('hidden', sellerOffer);
            byId('image-manager').classList.toggle('hidden', sellerOffer);

            ['product-name', 'product-sku', 'product-category'].forEach(id => {
                byId(id).required = !sellerOffer;
                byId(id).disabled = sellerOffer;
            });
            ['product-description', 'product-order-options', 'product-active', 'product-age-restricted', 'product-hero-image', 'product-gallery-images'].forEach(id => {
                byId(id).disabled = sellerOffer;
            });

            byId('product-factory-price').required = isFactory() && !sellerOffer;
            byId('product-factory-price').disabled = !isFactory();
            byId('product-seller-price').required = isSeller();
            byId('product-seller-price').disabled = !isSeller();
        }

        function closeProductModal() {
            byId('product-modal').classList.add('hidden');
            byId('product-modal').classList.remove('flex');
        }

        function renderImageManager() {
            const product = state.editingProduct;
            const hero = state.heroFromGallery || product?.image;
            const images = [hero, ...state.existingImages].filter(Boolean);
            byId('image-manager').innerHTML = images.length ? images.map((image, index) => `
                <div class="relative border border-gray-200 dark:border-gray-700 rounded-xl p-2 bg-[#F3F1E9] dark:bg-gray-800/60">
                    <img src="${image}" class="w-full aspect-square object-cover rounded-lg" alt="">
                    <div class="mt-2 flex gap-1 justify-between">
                        <span class="text-xs ${image === hero ? 'text-[#174B3C] dark:text-[#66752A] font-bold' : 'text-[#52635B]'}">${image === hero ? 'Hero' : 'Gallery'}</span>
                        ${image !== hero ? `<button type="button" class="make-hero-btn text-xs text-[#174B3C] hover:text-[#36715D] dark:text-teal-300 font-medium" data-image="${image}">Hero</button>` : ''}
                        ${index > 0 ? `<button type="button" class="remove-image-btn text-xs text-red-600 font-medium" data-image="${image}">حذف</button>` : ''}
                    </div>
                </div>`).join('') : '<p class="text-sm text-[#52635B]">لا توجد صور محفوظة بعد</p>';
        }

        function addTierRow(tier = {}) {
            const row = document.createElement('div');
            row.className = 'tier-row grid grid-cols-1 md:grid-cols-6 gap-3 items-end';
            row.innerHTML = `
                <label class="text-xs text-[#52635B] dark:text-gray-300">الاسم<input value="${tier.tier_label || ''}" class="tier-label mt-1 w-full p-2 border border-gray-200 dark:border-gray-600 rounded-xl bg-white dark:bg-gray-700 text-[#172822] dark:text-gray-200 focus:outline-none focus:border-[#174B3C] focus:ring-2 focus:ring-teal-100"></label>
                <label class="text-xs text-[#52635B] dark:text-gray-300">من<input type="number" min="1" value="${tier.min_qty || ''}" class="tier-min mt-1 w-full p-2 border border-gray-200 dark:border-gray-600 rounded-xl bg-white dark:bg-gray-700 text-[#172822] dark:text-gray-200 focus:outline-none focus:border-[#174B3C] focus:ring-2 focus:ring-teal-100"></label>
                <label class="text-xs text-[#52635B] dark:text-gray-300">إلى<input type="number" min="1" value="${tier.max_qty || ''}" class="tier-max mt-1 w-full p-2 border border-gray-200 dark:border-gray-600 rounded-xl bg-white dark:bg-gray-700 text-[#172822] dark:text-gray-200 focus:outline-none focus:border-[#174B3C] focus:ring-2 focus:ring-teal-100"></label>
                <label class="tier-factory-field text-xs text-[#52635B] dark:text-gray-300">مصنع USD<input type="number" step="0.01" min="0" value="${tier.factory_price_usd || ''}" class="tier-factory mt-1 w-full p-2 border border-gray-200 dark:border-gray-600 rounded-xl bg-white dark:bg-gray-700 text-[#172822] dark:text-gray-200 focus:outline-none focus:border-[#174B3C] focus:ring-2 focus:ring-teal-100"></label>
                <label class="tier-seller-field text-xs text-[#52635B] dark:text-gray-300">بائع USD<input type="number" step="0.01" min="0" value="${tier.seller_price_usd || ''}" class="tier-seller mt-1 w-full p-2 border border-gray-200 dark:border-gray-600 rounded-xl bg-white dark:bg-gray-700 text-[#172822] dark:text-gray-200 focus:outline-none focus:border-[#174B3C] focus:ring-2 focus:ring-teal-100"></label>
                <button type="button" class="remove-tier-btn p-2 text-red-500 hover:text-red-700 transition"><i data-lucide="x-circle" class="w-5 h-5"></i></button>`;
            byId('price-tiers-container').appendChild(row);
            updateProductFormMode();
            lucide.createIcons();
        }

        async function saveProduct(e) {
            e.preventDefault();
            const sellerOffer = state.sellerOfferProductId !== null;
            let orderOptions = [];

            if (!sellerOffer) {
                try {
                    orderOptions = parseOrderOptionsInput(byId('product-order-options').value);
                } catch (error) {
                    showToast('صيغة خيارات الطلب غير صحيحة', 'error');
                    return;
                }
            } else if (!state.sellerOfferProductId) {
                showToast('اختر المنتج أولاً', 'error');
                return;
            }

            const formData = new FormData();
            const rolePriceFields = isFactory()
                ? { factory_price: byId('product-factory-price').value }
                : { seller_price: byId('product-seller-price').value };
            const fields = sellerOffer ? {
                seller_price: byId('product-seller-price').value,
                stock: byId('product-stock').value,
                moq: byId('product-moq').value,
                pricing_tiers: JSON.stringify(collectTiers()),
            } : {
                name: byId('product-name').value,
                sku: byId('product-sku').value,
                category_id: byId('product-category').value,
                description: byId('product-description').value,
                ...rolePriceFields,
                price: isFactory() ? byId('product-factory-price').value || 0 : byId('product-seller-price').value || 0,
                stock: byId('product-stock').value,
                moq: byId('product-moq').value,
                is_active: byId('product-active').checked ? 1 : 0,
                is_age_restricted: byId('product-age-restricted').checked ? 1 : 0,
                existing_images: JSON.stringify(state.existingImages),
                order_options: JSON.stringify(orderOptions),
                pricing_tiers: JSON.stringify(collectTiers()),
            };
            Object.entries(fields).forEach(([key, value]) => formData.append(key, value ?? ''));

            if (!sellerOffer) {
                if (state.heroFromGallery) formData.append('hero_from_gallery', state.heroFromGallery);
                if (byId('product-hero-image').files[0]) formData.append('hero_image', byId('product-hero-image').files[0]);
                Array.from(byId('product-gallery-images').files).forEach(file => formData.append('gallery_images[]', file));
            }

            const id = byId('product-id').value;
            await vendorRequest(
                sellerOffer ? `/products/${state.sellerOfferProductId}/seller-offer` : (id ? `/products/${id}` : '/products'),
                { method: 'POST', body: formData }
            );
            closeProductModal();
            showToast('تم حفظ المنتج بنجاح');
            await Promise.all([loadProducts(), loadDashboard()]);
        }

        function collectTiers() {
            return Array.from(document.querySelectorAll('.tier-row')).map(row => ({
                tier_label: row.querySelector('.tier-label').value || 'Tier',
                min_qty: Number(row.querySelector('.tier-min').value || 1),
                max_qty: row.querySelector('.tier-max').value ? Number(row.querySelector('.tier-max').value) : null,
                factory_price_usd: isFactory() ? row.querySelector('.tier-factory')?.value || null : null,
                seller_price_usd: isSeller() ? row.querySelector('.tier-seller')?.value || null : null,
            }));
        }

        async function deleteProduct(id) {
            if (!confirm('هل أنت متأكد من حذف هذا المنتج؟')) return;
            await vendorRequest(`/products/${id}`, { method: 'DELETE' });
            closeProductModal();
            showToast('تم حذف المنتج');
            await Promise.all([loadProducts(), loadDashboard()]);
        }

        async function saveSettings(e) {
            e.preventDefault();
            const formData = new FormData();
            ['name','email','phone','address','description','bank_name','bank_account','bank_iban'].forEach(key => {
                const inputId = `store-${key.replaceAll('_', '-')}`;
                formData.append(key, byId(inputId).value || '');
            });
            const onlineKey = state.profile.role === 'factory' ? 'online_payment' : 'online_payments';
            formData.append(onlineKey, byId('store-online-payment').value || '');
            if (byId('store-logo').files[0]) formData.append('logo_file', byId('store-logo').files[0]);
            await vendorRequest('/profile', { method: 'POST', body: formData });
            showToast('تم حفظ إعدادات المتجر');
            await loadProfile();
        }

        init();
    </script>
</body>

</html>
