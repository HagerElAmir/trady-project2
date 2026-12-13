<?php

use App\Http\Controllers\Api\V1\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Api\V1\Admin\CardTierController as AdminCardTierController;
use App\Http\Controllers\Api\V1\Admin\CurrencyController as AdminCurrencyController;
use App\Http\Controllers\Api\V1\Admin\DashboardController;
use App\Http\Controllers\Api\V1\Admin\EmployeeController;
use App\Http\Controllers\Api\V1\Admin\FactoryController;
use App\Http\Controllers\Api\V1\Admin\FinancialController;
use App\Http\Controllers\Api\V1\Admin\HomeContentController as AdminHomeContentController;
use App\Http\Controllers\Api\V1\Admin\MessageThreadController as AdminMessageThreadController;
use App\Http\Controllers\Api\V1\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Api\V1\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Api\V1\Admin\NotificationController as AdminNotificationController;
use App\Http\Controllers\Api\V1\Admin\RechargeCardBatchController as AdminRechargeCardBatchController;
use App\Http\Controllers\Api\V1\Admin\RechargeCardController as AdminRechargeCardController;
use App\Http\Controllers\Api\V1\Admin\RewardSettingController as AdminRewardSettingController;
use App\Http\Controllers\Api\V1\Admin\SellerController;
use App\Http\Controllers\Api\V1\Admin\UserController;
use App\Http\Controllers\Api\V1\Admin\WithdrawalRequestController as AdminWithdrawalRequestController;
use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\CartController;
use App\Http\Controllers\Api\V1\CategoryController;
use App\Http\Controllers\Api\V1\CurrencyController;
use App\Http\Controllers\Api\V1\HomeContentController;
use App\Http\Controllers\Api\V1\MessageController;
use App\Http\Controllers\Api\V1\NotificationController;
use App\Http\Controllers\Api\V1\OrderController;
use App\Http\Controllers\Api\V1\ProductController;
use App\Http\Controllers\Api\V1\ProductInteractionController;
use App\Http\Controllers\Api\V1\RewardController;
use App\Http\Controllers\Api\V1\VendorController;
use App\Http\Controllers\Api\V1\WishlistController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::get('/home-content', [HomeContentController::class, 'show']);
    Route::get('/products/featured', [ProductController::class, 'featured']);
    Route::get('/products/bestsellers', [ProductController::class, 'bestsellers']);
    Route::get('/products/check-tier', [ProductController::class, 'getApplicableTier']);
    Route::get('/products/{identifier}', [ProductController::class, 'show']);
    Route::get('/products/{productId}/reactions', [ProductInteractionController::class, 'getReactions']);
    Route::get('/products/{productId}/comments', [ProductInteractionController::class, 'getComments']);
    Route::get('/products/{productId}/stats', [ProductInteractionController::class, 'getProductStats']);
    Route::get('/products', [ProductController::class, 'index']);
    
    Route::get('/categories/{slug}', [CategoryController::class, 'show']);
    Route::get('/categories', [CategoryController::class, 'index']);
    Route::get('/currencies', [CurrencyController::class, 'index']);

    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::get('/user', [AuthController::class, 'user']);
        Route::put('/user/profile', [AuthController::class, 'updateProfile']);

        Route::get('/cart', [CartController::class, 'index']);
        Route::post('/cart/add', [CartController::class, 'add']);
        Route::put('/cart/{id}', [CartController::class, 'update']);
        Route::delete('/cart/{id}', [CartController::class, 'remove']);
        Route::delete('/cart', [CartController::class, 'clear']);

        Route::get('/orders', [OrderController::class, 'index']);
        Route::post('/orders', [OrderController::class, 'store']);
        Route::get('/orders/{id}/tracking', [OrderController::class, 'tracking']);
        Route::get('/orders/{id}', [OrderController::class, 'show']);

        Route::get('/notifications', [NotificationController::class, 'index']);
        Route::get('/notifications/unread-count', [NotificationController::class, 'unreadCount']);
        Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsRead']);
        Route::post('/notifications/read-all', [NotificationController::class, 'markAllAsRead']);

        Route::get('/messages/threads', [MessageController::class, 'threads']);
        Route::post('/messages/threads', [MessageController::class, 'createThread']);
        Route::post('/messages/special-orders', [MessageController::class, 'createSpecialOrder']);
        Route::get('/messages/threads/{thread}', [MessageController::class, 'showThread']);
        Route::post('/messages/threads/{thread}/messages', [MessageController::class, 'sendThreadMessage']);
        Route::get('/messages', [MessageController::class, 'index']);
        Route::get('/messages/conversation/{userId}', [MessageController::class, 'conversation']);
        Route::post('/messages/send', [MessageController::class, 'send']);
        Route::get('/messages/unread-count', [MessageController::class, 'unreadCount']);

        Route::get('/wishlists', [WishlistController::class, 'index']);
        Route::post('/wishlists/add', [WishlistController::class, 'add']);
        Route::delete('/wishlists/{productId}', [WishlistController::class, 'remove']);
        Route::get('/wishlists/check/{productId}', [WishlistController::class, 'check']);

        Route::middleware('role:customer,seller,factory')->group(function () {
            Route::get('/rewards/wallet', [RewardController::class, 'wallet']);
            Route::post('/rewards/redeem-card', [RewardController::class, 'redeemCard']);
            Route::post('/rewards/discount-preview', [RewardController::class, 'discountPreview']);
        });
        
        Route::post('/products/{productId}/reactions', [ProductInteractionController::class, 'toggleReaction']);
        Route::post('/products/{productId}/comments', [ProductInteractionController::class, 'addComment']);
        Route::post('/products/{productId}/shares', [ProductInteractionController::class, 'recordShare']);
        Route::delete('/products/{productId}/comments/{commentId}', [ProductInteractionController::class, 'deleteComment']);
    });

    Route::prefix('admin')->middleware(['auth:sanctum', 'role:admin,employee'])->group(function () {
        Route::get('/dashboard/stats', [DashboardController::class, 'stats'])->middleware('admin.permission:customers-page');
        Route::get('/dashboard/sales-analytics', [DashboardController::class, 'salesAnalytics'])->middleware('admin.permission:sales-page');

        Route::post('/products/{id}', [AdminProductController::class, 'update'])->middleware('admin.permission:products-page');
        Route::apiResource('/products', AdminProductController::class)->middleware('admin.permission:products-page');
        Route::apiResource('/categories', AdminCategoryController::class)->middleware('admin.permission:products-page,categories-page');
        Route::get('/currencies', [AdminCurrencyController::class, 'index'])->middleware('admin.permission:currencies-page');
        Route::post('/currencies', [AdminCurrencyController::class, 'store'])->middleware('admin.permission:currencies-page');
        Route::get('/currencies/{id}', [AdminCurrencyController::class, 'show'])->middleware('admin.permission:currencies-page');
        Route::patch('/currencies/{id}', [AdminCurrencyController::class, 'update'])->middleware('admin.permission:currencies-page');
        Route::post('/currencies/{id}', [AdminCurrencyController::class, 'update'])->middleware('admin.permission:currencies-page');
        Route::get('/sellers', [SellerController::class, 'index'])->middleware('admin.permission:suppliers-page,products-page');
        Route::get('/sellers/{id}', [SellerController::class, 'show'])->middleware('admin.permission:suppliers-page');
        Route::post('/sellers', [SellerController::class, 'store'])->middleware('admin.permission:suppliers-page');
        Route::put('/sellers/{id}', [SellerController::class, 'update'])->middleware('admin.permission:suppliers-page');
        Route::patch('/sellers/{id}', [SellerController::class, 'update'])->middleware('admin.permission:suppliers-page');
        Route::delete('/sellers/{id}', [SellerController::class, 'destroy'])->middleware('admin.permission:suppliers-page');
        Route::get('/factories', [FactoryController::class, 'index'])->middleware('admin.permission:suppliers-page,products-page');
        Route::get('/factories/{id}', [FactoryController::class, 'show'])->middleware('admin.permission:suppliers-page');
        Route::post('/factories', [FactoryController::class, 'store'])->middleware('admin.permission:suppliers-page');
        Route::put('/factories/{id}', [FactoryController::class, 'update'])->middleware('admin.permission:suppliers-page');
        Route::patch('/factories/{id}', [FactoryController::class, 'update'])->middleware('admin.permission:suppliers-page');
        Route::delete('/factories/{id}', [FactoryController::class, 'destroy'])->middleware('admin.permission:suppliers-page');
        Route::apiResource('/orders', AdminOrderController::class)->middleware('admin.permission:orders-page');
        Route::get('/commissions', [AdminOrderController::class, 'commissions'])->middleware('admin.permission:commissions-page');
        Route::patch('/orders/{id}/commission', [AdminOrderController::class, 'updateCommission'])->middleware('admin.permission:commissions-page');
        Route::patch('/orders/{id}/items/{itemId}/forward', [AdminOrderController::class, 'forwardItem'])->middleware('admin.permission:orders-page');
        Route::patch('/orders/{id}/items/{itemId}/reject', [AdminOrderController::class, 'rejectItem'])->middleware('admin.permission:orders-page');
        Route::patch('/orders/{id}/status', [AdminOrderController::class, 'updateStatus'])->middleware('admin.permission:orders-page');
        Route::patch('/orders/{id}/payment', [AdminOrderController::class, 'updatePaymentStatus'])->middleware('admin.permission:orders-page');
        Route::get('/withdrawals', [AdminWithdrawalRequestController::class, 'index'])->middleware('admin.permission:withdrawal-requests-page');
        Route::post('/withdrawals/{id}/approve', [AdminWithdrawalRequestController::class, 'approve'])->middleware('admin.permission:withdrawal-requests-page');
        Route::patch('/withdrawals/{id}/reject', [AdminWithdrawalRequestController::class, 'reject'])->middleware('admin.permission:withdrawal-requests-page');
        Route::get('/expenses', [FinancialController::class, 'expenses'])->middleware('admin.permission:expenses-page');
        Route::post('/expenses', [FinancialController::class, 'storeExpense'])->middleware('admin.permission:expenses-page');
        Route::get('/debts', [FinancialController::class, 'debts'])->middleware('admin.permission:debts-page');
        Route::post('/debts/pay', [FinancialController::class, 'payDebt'])->middleware('admin.permission:debts-page');
        Route::apiResource('/users', UserController::class)->middleware('admin.permission:customers-page');
        Route::post('/notifications/broadcast', [AdminNotificationController::class, 'broadcast'])->middleware('admin.permission:customers-page');
        Route::post('/notifications/user/{id}', [AdminNotificationController::class, 'sendToUser'])->middleware('admin.permission:customers-page');
        Route::get('/home-content', [AdminHomeContentController::class, 'show'])->middleware('admin.permission:ads-page');
        Route::put('/home-content', [AdminHomeContentController::class, 'update'])->middleware('admin.permission:ads-page');
        Route::get('/message-threads', [AdminMessageThreadController::class, 'index'])->middleware('admin.permission:messages-page');
        Route::get('/message-threads/{thread}', [AdminMessageThreadController::class, 'show'])->middleware('admin.permission:messages-page');
        Route::patch('/message-threads/{thread}/accept', [AdminMessageThreadController::class, 'accept'])->middleware('admin.permission:messages-page');
        Route::patch('/message-threads/{thread}/decline', [AdminMessageThreadController::class, 'decline'])->middleware('admin.permission:messages-page');
        Route::patch('/message-threads/{thread}/resolve', [AdminMessageThreadController::class, 'resolve'])->middleware('admin.permission:messages-page');
        Route::post('/message-threads/{thread}/messages', [AdminMessageThreadController::class, 'reply'])->middleware('admin.permission:messages-page');
        Route::get('/reward-settings', [AdminRewardSettingController::class, 'show'])->middleware('admin.permission:card-generator-page');
        Route::put('/reward-settings', [AdminRewardSettingController::class, 'update'])->middleware('admin.permission:card-generator-page');
        Route::apiResource('/card-tiers', AdminCardTierController::class)
            ->only(['index', 'store', 'update', 'destroy'])
            ->middleware('admin.permission:card-generator-page');
        Route::get('/recharge-card-batches', [AdminRechargeCardBatchController::class, 'index'])->middleware('admin.permission:card-generator-page');
        Route::post('/recharge-card-batches', [AdminRechargeCardBatchController::class, 'store'])->middleware('admin.permission:card-generator-page');
        Route::get('/recharge-cards', [AdminRechargeCardController::class, 'index'])->middleware('admin.permission:card-generator-page');
        Route::patch('/recharge-cards/{id}/revoke', [AdminRechargeCardController::class, 'revoke'])->middleware('admin.permission:card-generator-page');
    });

    Route::prefix('admin')->middleware(['auth:sanctum', 'role:admin'])->group(function () {
        Route::get('/employees', [EmployeeController::class, 'index']);
        Route::post('/employees', [EmployeeController::class, 'store']);
        Route::put('/employees/{id}', [EmployeeController::class, 'update']);
        Route::patch('/employees/{id}', [EmployeeController::class, 'update']);
        Route::delete('/employees/{id}', [EmployeeController::class, 'destroy']);
    });

    Route::prefix('vendor')->middleware(['auth:sanctum', 'role:seller,factory'])->group(function () {
        Route::get('/profile', [VendorController::class, 'profile']);
        Route::post('/profile', [VendorController::class, 'updateProfile']);
        Route::get('/dashboard', [VendorController::class, 'dashboard']);
        Route::get('/products', [VendorController::class, 'products']);
        Route::post('/products', [VendorController::class, 'storeProduct']);
        Route::post('/products/{id}/seller-offer', [VendorController::class, 'storeSellerOffer']);
        Route::get('/products/{id}', [VendorController::class, 'showProduct']);
        Route::post('/products/{id}', [VendorController::class, 'updateProduct']);
        Route::delete('/products/{id}', [VendorController::class, 'destroyProduct']);
        Route::get('/orders', [VendorController::class, 'orders']);
        Route::patch('/orders/{id}/status', [VendorController::class, 'updateOrderStatus']);
        Route::patch('/orders/{id}/items/{itemId}/status', [VendorController::class, 'updateOrderItemStatus']);
        Route::get('/earnings', [VendorController::class, 'earnings']);
        Route::get('/withdrawals', [VendorController::class, 'withdrawals']);
        Route::post('/withdrawals', [VendorController::class, 'storeWithdrawal']);
    });
});
