<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Cart;
use App\Models\Factory as SupplierFactory;
use App\Models\Product;
use App\Models\Seller;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class OrderApiTest extends TestCase
{
    private bool $schemaCreated = false;

    protected function setUp(): void
    {
        parent::setUp();

        if (!in_array('sqlite', \PDO::getAvailableDrivers(), true)) {
            $this->markTestSkipped('The SQLite PDO driver is required for order API tests.');
        }

        $this->createOrderSchema();
        $this->schemaCreated = true;
    }

    protected function tearDown(): void
    {
        if ($this->schemaCreated) {
            Schema::dropIfExists('reward_settings');
            Schema::dropIfExists('recharge_cards');
            Schema::dropIfExists('notifications');
            Schema::dropIfExists('order_tracking_events');
            Schema::dropIfExists('order_items');
            Schema::dropIfExists('orders');
            Schema::dropIfExists('carts');
            Schema::dropIfExists('product_pricing_tiers');
            Schema::dropIfExists('products');
            Schema::dropIfExists('factories');
            Schema::dropIfExists('sellers');
            Schema::dropIfExists('users');
        }

        parent::tearDown();
    }

    public function test_user_only_receives_their_own_orders(): void
    {
        $user = $this->createUser();
        $otherUser = $this->createUser();
        $olderOrder = $this->createOrder($user, ['order_number' => 'TRD-OLDER', 'created_at' => now()->subDay()]);
        $newerOrder = $this->createOrder($user, ['order_number' => 'TRD-NEWER']);
        $this->createOrder($otherUser, ['order_number' => 'TRD-OTHER']);

        Sanctum::actingAs($user);

        $response = $this->getJson('/api/v1/orders');

        $response
            ->assertOk()
            ->assertJsonCount(2, 'data')
            ->assertJsonPath('data.0.id', $newerOrder->id)
            ->assertJsonPath('data.1.id', $olderOrder->id);
    }

    public function test_order_list_supports_pagination(): void
    {
        $user = $this->createUser();
        $this->createOrder($user, ['order_number' => 'TRD-1']);
        $this->createOrder($user, ['order_number' => 'TRD-2']);
        $this->createOrder($user, ['order_number' => 'TRD-3']);

        Sanctum::actingAs($user);

        $this->getJson('/api/v1/orders?per_page=2')
            ->assertOk()
            ->assertJsonCount(2, 'data')
            ->assertJsonPath('per_page', 2)
            ->assertJsonPath('total', 3);
    }

    public function test_order_list_filters_by_status_and_on_the_way(): void
    {
        $user = $this->createUser();
        $pending = $this->createOrder($user, ['status' => 'pending']);
        $processing = $this->createOrder($user, ['status' => 'processing']);
        $shipped = $this->createOrder($user, ['status' => 'shipped']);
        $this->createOrder($user, ['status' => 'delivered']);

        Sanctum::actingAs($user);

        $this->getJson('/api/v1/orders?status=pending')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $pending->id);

        $response = $this->getJson('/api/v1/orders?status=on-the-way')
            ->assertOk()
            ->assertJsonCount(2, 'data');

        $this->assertEqualsCanonicalizing(
            [$processing->id, $shipped->id],
            collect($response->json('data'))->pluck('id')->all()
        );
    }

    public function test_order_list_searches_order_number_and_item_name(): void
    {
        $user = $this->createUser();
        $numberMatch = $this->createOrder($user, ['order_number' => 'TRD-SPECIAL-100']);
        $itemMatch = $this->createOrder($user, ['order_number' => 'TRD-REGULAR-200']);
        $this->createOrderItem($itemMatch, ['product_name' => 'Blue Headphones']);
        $this->createOrder($user, ['order_number' => 'TRD-NOMATCH-300']);

        Sanctum::actingAs($user);

        $this->getJson('/api/v1/orders?search=SPECIAL')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $numberMatch->id);

        $this->getJson('/api/v1/orders?search=Headphones')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $itemMatch->id);
    }

    public function test_user_cannot_fetch_another_users_order_detail(): void
    {
        $user = $this->createUser();
        $otherUser = $this->createUser();
        $order = $this->createOrder($otherUser);

        Sanctum::actingAs($user);

        $this->getJson("/api/v1/orders/{$order->id}")
            ->assertNotFound();
    }

    public function test_user_can_fetch_tracking_for_their_order(): void
    {
        $user = $this->createUser();
        $order = $this->createOrder($user, ['status' => 'processing']);
        $this->createTrackingEvent($order, [
            'status' => 'processing',
            'title' => 'Order is being prepared',
            'message' => 'The order moved to processing.',
        ]);

        Sanctum::actingAs($user);

        $this->getJson("/api/v1/orders/{$order->id}/tracking")
            ->assertOk()
            ->assertJsonPath('order.id', $order->id)
            ->assertJsonPath('summary.status', 'processing')
            ->assertJsonPath('timeline.0.title', 'Order is being prepared');
    }

    public function test_user_cannot_fetch_tracking_for_another_users_order(): void
    {
        $user = $this->createUser();
        $otherUser = $this->createUser();
        $order = $this->createOrder($otherUser);

        Sanctum::actingAs($user);

        $this->getJson("/api/v1/orders/{$order->id}/tracking")
            ->assertNotFound();
    }

    public function test_admin_forwards_item_before_seller_can_see_and_update_it(): void
    {
        $admin = $this->createUser('admin');
        $sellerUser = $this->createUser('seller');
        $customer = $this->createUser();
        $seller = Seller::create([
            'user_id' => $sellerUser->id,
            'name' => 'Forward Seller',
            'email' => uniqid('forward_seller_', true) . '@example.com',
            'is_active' => true,
            'cut_percentage' => 10,
        ]);
        $product = $this->createStockProduct([
            'seller_id' => $seller->id,
            'stock' => 10,
        ]);
        $order = $this->createOrder($customer);
        $item = $order->items()->firstOrFail();
        $item->update([
            'product_id' => $product->id,
            'product_name' => $product->name,
            'commission_vendor_type' => 'seller',
            'commission_vendor_id' => $seller->id,
            'fulfillment_status' => 'pending_review',
        ]);

        Sanctum::actingAs($sellerUser);

        $this->getJson('/api/v1/vendor/orders')
            ->assertOk()
            ->assertJsonCount(0, 'data');

        Sanctum::actingAs($admin);

        $this->patchJson("/api/v1/admin/orders/{$order->id}/items/{$item->id}/forward")
            ->assertOk()
            ->assertJsonPath('order.items.0.fulfillment_status', 'forwarded');

        Sanctum::actingAs($sellerUser);

        $this->getJson('/api/v1/vendor/orders')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.items.0.id', $item->id);

        $this->patchJson("/api/v1/vendor/orders/{$order->id}/items/{$item->id}/status", [
            'status' => 'shipped',
        ])->assertUnprocessable();

        $this->patchJson("/api/v1/vendor/orders/{$order->id}/items/{$item->id}/status", [
            'status' => 'processing',
            'message' => 'Preparing your item now.',
            'location_label' => 'Seller warehouse',
        ])->assertOk()
            ->assertJsonPath('order.status', 'processing');

        $this->assertDatabaseHas('order_tracking_events', [
            'order_id' => $order->id,
            'order_item_id' => $item->id,
            'status' => 'processing',
            'message' => 'Preparing your item now.',
            'location_label' => 'Seller warehouse',
        ]);

        $this->assertDatabaseHas('notifications', [
            'user_id' => $customer->id,
            'type' => 'order',
            'title' => 'Item is being prepared',
        ]);
    }

    public function test_admin_rejects_item_and_removes_it_from_bill(): void
    {
        $admin = $this->createUser('admin');
        $customer = $this->createUser();
        $product = $this->createStockProduct(['stock' => 5]);
        $order = $this->createOrder($customer, [
            'subtotal' => 20,
            'total' => 20,
        ]);
        $item = $order->items()->firstOrFail();
        $item->update([
            'product_id' => $product->id,
            'product_name' => $product->name,
            'quantity' => 2,
            'price' => 10,
            'total' => 20,
            'cut_amount' => 2,
            'fulfillment_status' => 'pending_review',
        ]);

        Sanctum::actingAs($admin);

        $this->patchJson("/api/v1/admin/orders/{$order->id}/items/{$item->id}/reject", [
            'rejection_reason' => 'Out of stock.',
        ])->assertOk()
            ->assertJsonPath('order.items.0.fulfillment_status', 'rejected')
            ->assertJsonPath('order.total', '0.00');

        $this->assertSame(7, $product->fresh()->stock);
        $this->assertSame(0.0, (float) $item->fresh()->total);
        $this->assertSame(0.0, (float) $item->fresh()->cut_amount);
        $this->assertSame('cancelled', $order->fresh()->status);

        $this->assertDatabaseHas('notifications', [
            'user_id' => $customer->id,
            'type' => 'order',
            'title' => 'Item rejected and removed from bill',
        ]);
    }

    public function test_order_creation_does_not_add_vendor_cut_to_customer_total(): void
    {
        $user = $this->createUser();
        $seller = Seller::create([
            'name' => 'Test Seller',
            'email' => uniqid('seller_', true) . '@example.com',
            'is_active' => true,
            'cut_percentage' => 10,
        ]);
        $product = Product::create([
            'name' => 'Commission Product',
            'slug' => 'commission-product',
            'price' => 10,
            'seller_price' => 10,
            'stock' => 5,
            'sku' => 'COMMISSION-1',
            'seller_id' => $seller->id,
            'price_type' => 'supplier',
            'is_active' => true,
        ]);

        Cart::create([
            'user_id' => $user->id,
            'product_id' => $product->id,
            'quantity' => 1,
            'unit_price' => 10,
            'price_type' => 'supplier',
        ]);

        Sanctum::actingAs($user);

        $response = $this->postJson('/api/v1/orders', [
            'shipping_name' => 'Test User',
            'shipping_phone' => '01000000000',
            'shipping_address' => 'Test Address',
            'shipping_city' => 'Cairo',
            'shipping_country' => 'Egypt',
        ]);

        $response->assertCreated();

        $order = Order::with('items')->findOrFail($response->json('order.id'));
        $item = $order->items->first();

        $this->assertSame(10.0, (float) $order->subtotal);
        $this->assertSame(0.0, (float) $order->tax);
        $this->assertSame(10.0, (float) $order->total);
        $this->assertSame('seller', $item->commission_vendor_type);
        $this->assertSame($seller->id, $item->commission_vendor_id);
        $this->assertSame(10.0, (float) $item->cut_percentage);
        $this->assertSame(1.0, (float) $item->cut_amount);
        $this->assertSame(0, Cart::where('user_id', $user->id)->count());
        $this->assertSame(4, $product->fresh()->stock);
    }

    public function test_cart_add_rejects_quantity_above_product_stock(): void
    {
        $user = $this->createUser();
        $product = $this->createStockProduct(['stock' => 2]);

        Sanctum::actingAs($user);

        $this->postJson('/api/v1/cart/add', [
            'product_id' => $product->id,
            'quantity' => 3,
            'price_type' => 'supplier',
        ])->assertStatus(422)
            ->assertJsonPath('product_id', $product->id)
            ->assertJsonPath('available_stock', 2)
            ->assertJsonPath('requested_quantity', 3);

        $this->assertSame(0, Cart::where('user_id', $user->id)->count());
        $this->assertSame(2, $product->fresh()->stock);
    }

    public function test_cart_add_counts_existing_product_quantity_against_stock(): void
    {
        $user = $this->createUser();
        $product = $this->createStockProduct(['stock' => 5]);

        Cart::create([
            'user_id' => $user->id,
            'product_id' => $product->id,
            'quantity' => 4,
            'unit_price' => 10,
            'price_type' => 'supplier',
        ]);

        Sanctum::actingAs($user);

        $this->postJson('/api/v1/cart/add', [
            'product_id' => $product->id,
            'quantity' => 2,
            'price_type' => 'supplier',
        ])->assertStatus(422)
            ->assertJsonPath('available_stock', 5)
            ->assertJsonPath('requested_quantity', 6);

        $this->assertSame(4, Cart::where('user_id', $user->id)->where('product_id', $product->id)->sum('quantity'));
    }

    public function test_supplier_availability_is_checked_independently_for_factory_and_store_offers(): void
    {
        $buyer = $this->createUser();
        Sanctum::actingAs($buyer);

        $suspendedSeller = $this->createSeller(false);
        $openFactory = $this->createFactory(true);
        $sellerSuspendedProduct = $this->createStockProduct([
            'price_type' => 'both',
            'seller_price' => 10,
            'factory_price' => 8,
            'seller_id' => $suspendedSeller->id,
            'factory_id' => $openFactory->id,
        ]);

        $this->postJson('/api/v1/cart/add', [
            'product_id' => $sellerSuspendedProduct->id,
            'quantity' => 1,
            'price_type' => 'supplier',
        ])->assertUnprocessable()
            ->assertJsonPath('supplier_status', 'sales_suspended')
            ->assertJsonPath('message', 'This supplier is not accepting orders currently.');

        $this->postJson('/api/v1/cart/add', [
            'product_id' => $sellerSuspendedProduct->id,
            'quantity' => 1,
            'price_type' => 'factory',
        ])->assertOk();

        $openSeller = $this->createSeller(true);
        $suspendedFactory = $this->createFactory(false);
        $factorySuspendedProduct = $this->createStockProduct([
            'price_type' => 'both',
            'seller_price' => 11,
            'factory_price' => 9,
            'seller_id' => $openSeller->id,
            'factory_id' => $suspendedFactory->id,
        ]);

        $this->postJson('/api/v1/cart/add', [
            'product_id' => $factorySuspendedProduct->id,
            'quantity' => 1,
            'price_type' => 'factory',
        ])->assertUnprocessable()
            ->assertJsonPath('supplier_status', 'sales_suspended');

        $this->postJson('/api/v1/cart/add', [
            'product_id' => $factorySuspendedProduct->id,
            'quantity' => 1,
            'price_type' => 'supplier',
        ])->assertOk();

        $this->assertSame(2, Cart::where('user_id', $buyer->id)->count());
    }

    public function test_factory_and_store_cart_lines_keep_their_selected_supplier_ids(): void
    {
        $buyer = $this->createUser();
        $factory = $this->createFactory(true);
        $this->createSeller(true);
        $seller = $this->createSeller(true);
        $product = $this->createStockProduct([
            'price_type' => 'both',
            'factory_price' => 8,
            'seller_price' => 10,
            'factory_id' => $factory->id,
            'seller_id' => $seller->id,
        ]);
        Sanctum::actingAs($buyer);

        $this->postJson('/api/v1/cart/add', [
            'product_id' => $product->id,
            'quantity' => 1,
            'price_type' => 'factory',
            'supplier_id' => $factory->id,
        ])->assertOk();

        $this->postJson('/api/v1/cart/add', [
            'product_id' => $product->id,
            'quantity' => 1,
            'price_type' => 'supplier',
            'supplier_id' => $seller->id,
        ])->assertOk();

        $items = Cart::where('user_id', $buyer->id)->get()->keyBy('price_type');
        $this->assertCount(2, $items);
        $this->assertSame((int) $factory->id, (int) $items['factory']->supplier_id);
        $this->assertSame((int) $seller->id, (int) $items['supplier']->supplier_id);

        $this->postJson('/api/v1/orders', [
            'shipping_name' => 'Test User',
            'shipping_phone' => '01000000000',
            'shipping_address' => 'Test Address',
            'shipping_city' => 'Cairo',
            'shipping_country' => 'Egypt',
        ])->assertCreated();

        $orderItems = OrderItem::orderBy('id')->get()->keyBy('price_type');
        $this->assertSame('factory', $orderItems['factory']->commission_vendor_type);
        $this->assertSame((int) $factory->id, (int) $orderItems['factory']->commission_vendor_id);
        $this->assertSame('seller', $orderItems['supplier']->commission_vendor_type);
        $this->assertSame((int) $seller->id, (int) $orderItems['supplier']->commission_vendor_id);
    }

    public function test_cart_rejects_a_supplier_id_that_does_not_match_the_selected_offer(): void
    {
        $buyer = $this->createUser();
        $factory = $this->createFactory(true);
        $this->createSeller(true);
        $seller = $this->createSeller(true);
        $product = $this->createStockProduct([
            'price_type' => 'both',
            'factory_price' => 8,
            'seller_price' => 10,
            'factory_id' => $factory->id,
            'seller_id' => $seller->id,
        ]);
        Sanctum::actingAs($buyer);

        $this->postJson('/api/v1/cart/add', [
            'product_id' => $product->id,
            'quantity' => 1,
            'price_type' => 'factory',
            'supplier_id' => $seller->id,
        ])->assertUnprocessable()
            ->assertJsonPath('message', 'The selected supplier offer has changed and is no longer available.');

        $this->assertSame(0, Cart::where('user_id', $buyer->id)->count());
    }

    public function test_checkout_will_not_replace_a_cart_supplier_if_the_product_link_changes(): void
    {
        $buyer = $this->createUser();
        $factory = $this->createFactory(true);
        $product = $this->createStockProduct([
            'price_type' => 'factory',
            'factory_price' => 8,
            'factory_id' => $factory->id,
        ]);
        Sanctum::actingAs($buyer);

        $this->postJson('/api/v1/cart/add', [
            'product_id' => $product->id,
            'quantity' => 1,
            'price_type' => 'factory',
            'supplier_id' => $factory->id,
        ])->assertOk();

        $replacementFactory = $this->createFactory(true);
        $product->update(['factory_id' => $replacementFactory->id]);

        $this->postJson('/api/v1/orders', [
            'shipping_name' => 'Test User',
            'shipping_phone' => '01000000000',
            'shipping_address' => 'Test Address',
            'shipping_city' => 'Cairo',
            'shipping_country' => 'Egypt',
        ])->assertUnprocessable()
            ->assertJsonPath('message', 'The selected supplier offer has changed and is no longer available.');

        $this->assertSame(0, Order::count());
        $this->assertSame(1, Cart::where('user_id', $buyer->id)->count());
    }

    public function test_admin_restricted_supplier_cannot_be_added_to_cart(): void
    {
        $buyer = $this->createUser();
        $owner = $this->createUser('seller');
        $owner->update(['is_active' => false]);
        $seller = $this->createSeller(true, $owner);
        $product = $this->createStockProduct(['seller_id' => $seller->id]);
        Sanctum::actingAs($buyer);

        $this->postJson('/api/v1/cart/add', [
            'product_id' => $product->id,
            'quantity' => 1,
            'price_type' => 'supplier',
        ])->assertUnprocessable()
            ->assertJsonPath('supplier_status', 'admin_restricted')
            ->assertJsonPath('message', 'Ordering is unavailable due to an administrative restriction.');
    }

    public function test_checkout_rechecks_supplier_status_after_an_item_was_added_to_cart(): void
    {
        $buyer = $this->createUser();
        $seller = $this->createSeller(true);
        $product = $this->createStockProduct(['seller_id' => $seller->id]);
        Cart::create([
            'user_id' => $buyer->id,
            'product_id' => $product->id,
            'quantity' => 1,
            'unit_price' => 10,
            'price_type' => 'supplier',
        ]);
        $seller->update(['is_active' => false]);
        Sanctum::actingAs($buyer);

        $this->postJson('/api/v1/orders', [
            'shipping_name' => 'Test User',
            'shipping_phone' => '01000000000',
            'shipping_address' => 'Test Address',
            'shipping_city' => 'Cairo',
            'shipping_country' => 'Egypt',
        ])->assertUnprocessable()
            ->assertJsonPath('supplier_status', 'sales_suspended');

        $this->assertSame(0, Order::count());
        $this->assertSame(1, Cart::where('user_id', $buyer->id)->count());
    }

    public function test_open_supplier_does_not_make_an_out_of_stock_product_purchasable(): void
    {
        $buyer = $this->createUser();
        $seller = $this->createSeller(true);
        $product = $this->createStockProduct(['seller_id' => $seller->id, 'stock' => 0]);
        Sanctum::actingAs($buyer);

        $this->postJson('/api/v1/cart/add', [
            'product_id' => $product->id,
            'quantity' => 1,
            'price_type' => 'supplier',
        ])->assertUnprocessable()
            ->assertJsonPath('message', 'Only 0 units available for Stock Product.');

        $this->assertSame(0, Cart::count());
    }

    public function test_cart_update_rejects_quantity_above_product_stock_and_preserves_quantity(): void
    {
        $user = $this->createUser();
        $product = $this->createStockProduct(['stock' => 3]);
        $cartItem = Cart::create([
            'user_id' => $user->id,
            'product_id' => $product->id,
            'quantity' => 2,
            'unit_price' => 10,
            'price_type' => 'supplier',
        ]);

        Sanctum::actingAs($user);

        $this->putJson("/api/v1/cart/{$cartItem->id}", [
            'quantity' => 4,
        ])->assertStatus(422)
            ->assertJsonPath('available_stock', 3)
            ->assertJsonPath('requested_quantity', 4);

        $this->assertSame(2, $cartItem->fresh()->quantity);
        $this->assertSame(3, $product->fresh()->stock);
    }

    public function test_order_creation_rejects_cart_quantity_above_product_stock(): void
    {
        $user = $this->createUser();
        $product = $this->createStockProduct(['stock' => 2]);

        Cart::create([
            'user_id' => $user->id,
            'product_id' => $product->id,
            'quantity' => 3,
            'unit_price' => 10,
            'price_type' => 'supplier',
        ]);

        Sanctum::actingAs($user);

        $this->postJson('/api/v1/orders', [
            'shipping_name' => 'Test User',
            'shipping_phone' => '01000000000',
            'shipping_address' => 'Test Address',
            'shipping_city' => 'Cairo',
            'shipping_country' => 'Egypt',
        ])->assertStatus(422)
            ->assertJsonPath('available_stock', 2)
            ->assertJsonPath('requested_quantity', 3);

        $this->assertSame(0, Order::count());
        $this->assertSame(1, Cart::where('user_id', $user->id)->count());
        $this->assertSame(2, $product->fresh()->stock);
    }

    public function test_order_creation_allows_quantity_equal_to_product_stock(): void
    {
        $user = $this->createUser();
        $product = $this->createStockProduct(['stock' => 2]);

        Cart::create([
            'user_id' => $user->id,
            'product_id' => $product->id,
            'quantity' => 2,
            'unit_price' => 10,
            'price_type' => 'supplier',
        ]);

        Sanctum::actingAs($user);

        $this->postJson('/api/v1/orders', [
            'shipping_name' => 'Test User',
            'shipping_phone' => '01000000000',
            'shipping_address' => 'Test Address',
            'shipping_city' => 'Cairo',
            'shipping_country' => 'Egypt',
        ])->assertCreated();

        $this->assertSame(1, Order::count());
        $this->assertSame(0, Cart::where('user_id', $user->id)->count());
        $this->assertSame(0, $product->fresh()->stock);
    }

    private function createOrderSchema(): void
    {
        Schema::dropIfExists('carts');
        Schema::dropIfExists('product_pricing_tiers');
        Schema::dropIfExists('products');
        Schema::dropIfExists('factories');
        Schema::dropIfExists('sellers');
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('order_tracking_events');
        Schema::dropIfExists('notifications');
        Schema::dropIfExists('orders');
        Schema::dropIfExists('users');

        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->string('role')->default('customer');
            $table->string('phone')->nullable();
            $table->text('address')->nullable();
            $table->string('avatar')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('points_balance')->default(0);
            $table->rememberToken();
            $table->timestamps();
        });

        // Order creation checks for due recurring rewards even when the test
        // user has no cards. Keep this focused schema in sync with that query.
        Schema::create('recharge_cards', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('redeemed_by')->nullable();
            $table->string('status', 30)->default('unused');
            $table->unsignedInteger('recurring_points')->default(0);
            $table->timestamp('next_grant_at')->nullable();
        });

        Schema::create('reward_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->json('value')->nullable();
        });

        Schema::create('sellers', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('phone')->nullable();
            $table->string('online_payments', 30)->nullable();
            $table->text('address')->nullable();
            $table->string('logo')->nullable();
            $table->text('description')->nullable();
            $table->boolean('is_verified')->default(false);
            $table->boolean('is_active')->default(true);
            $table->decimal('cut_percentage', 5, 2)->default(0);
            $table->string('bank_name')->nullable();
            $table->string('bank_account')->nullable();
            $table->string('bank_iban')->nullable();
            $table->timestamps();
        });

        Schema::create('factories', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('phone')->nullable();
            $table->string('online_payment', 30)->nullable();
            $table->text('address')->nullable();
            $table->string('logo')->nullable();
            $table->text('description')->nullable();
            $table->boolean('is_verified')->default(false);
            $table->boolean('is_active')->default(true);
            $table->decimal('cut_percentage', 5, 2)->default(0);
            $table->string('bank_name')->nullable();
            $table->string('bank_account')->nullable();
            $table->string('bank_iban')->nullable();
            $table->timestamps();
        });

        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->decimal('price', 10, 2);
            $table->decimal('factory_price', 10, 2)->nullable();
            $table->decimal('seller_price', 10, 2)->nullable();
            $table->integer('moq')->default(1);
            $table->integer('stock')->default(0);
            $table->string('sku')->unique();
            $table->unsignedBigInteger('category_id')->nullable();
            $table->unsignedBigInteger('seller_id')->nullable();
            $table->unsignedBigInteger('factory_id')->nullable();
            $table->string('image')->nullable();
            $table->json('images')->nullable();
            $table->json('order_options')->nullable();
            $table->string('price_type')->default('both');
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_bestseller')->default(false);
            $table->boolean('is_active')->default(true);
            $table->boolean('is_age_restricted')->default(false);
            $table->integer('view_count')->default(0);
            $table->timestamps();
        });

        Schema::create('product_pricing_tiers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->string('tier_label');
            $table->integer('min_qty');
            $table->integer('max_qty')->nullable();
            $table->integer('moq')->default(1);
            $table->decimal('factory_price_usd', 10, 2)->default(0);
            $table->decimal('seller_price_usd', 10, 2)->default(0);
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('carts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->foreignId('pricing_tier_id')->nullable()->constrained('product_pricing_tiers')->nullOnDelete();
            $table->integer('quantity')->default(1);
            $table->decimal('unit_price', 10, 2)->nullable();
            $table->string('price_type')->default('supplier');
            $table->unsignedBigInteger('supplier_id')->nullable();
            $table->json('selected_options')->nullable();
            $table->timestamps();
            $table->unique(['user_id', 'product_id', 'price_type'], 'carts_user_product_price_type_unique');
        });

        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('order_number')->unique();
            $table->string('status')->default('pending');
            $table->string('payment_status')->default('pending');
            $table->decimal('subtotal', 10, 2);
            $table->decimal('shipping_cost', 10, 2)->default(0);
            $table->decimal('tax', 10, 2)->default(0);
            $table->decimal('total', 10, 2);
            $table->unsignedInteger('points_used')->default(0);
            $table->decimal('points_discount_usd', 10, 2)->default(0);
            $table->string('shipping_name')->nullable();
            $table->string('shipping_phone')->nullable();
            $table->text('shipping_address')->nullable();
            $table->string('shipping_city')->nullable();
            $table->string('shipping_country')->nullable();
            $table->text('notes')->nullable();
            $table->timestamp('shipped_at')->nullable();
            $table->timestamp('delivered_at')->nullable();
            $table->timestamps();
        });

        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('type');
            $table->string('title');
            $table->text('message');
            $table->json('data')->nullable();
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
        });

        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->unsignedBigInteger('product_id')->nullable();
            $table->string('product_name');
            $table->decimal('price', 10, 2);
            $table->integer('quantity');
            $table->decimal('total', 10, 2);
            $table->string('tier_label')->nullable();
            $table->string('price_type')->nullable();
            $table->json('selected_options')->nullable();
            $table->string('commission_vendor_type')->nullable();
            $table->unsignedBigInteger('commission_vendor_id')->nullable();
            $table->decimal('cut_percentage', 10, 2)->default(0);
            $table->decimal('cut_amount', 10, 2)->default(0);
            $table->string('fulfillment_status', 30)->default('pending_review');
            $table->timestamp('forwarded_at')->nullable();
            $table->unsignedBigInteger('forwarded_by')->nullable();
            $table->timestamp('rejected_at')->nullable();
            $table->unsignedBigInteger('rejected_by')->nullable();
            $table->text('rejection_reason')->nullable();
            $table->timestamp('status_updated_at')->nullable();
            $table->timestamps();
        });

        Schema::create('order_tracking_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->unsignedBigInteger('order_item_id')->nullable();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('actor_type', 30)->default('system');
            $table->string('event_type', 40);
            $table->string('status', 30)->nullable();
            $table->string('payment_status', 30)->nullable();
            $table->string('title');
            $table->text('message')->nullable();
            $table->string('location_label')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamp('occurred_at')->nullable();
            $table->timestamps();
        });
    }

    private function createUser(string $role = 'customer'): User
    {
        return User::create([
            'name' => 'Test User',
            'email' => uniqid('user_', true) . '@example.com',
            'password' => 'password',
            'role' => $role,
            'is_active' => true,
        ]);
    }

    private function createSeller(bool $isActive, ?User $owner = null): Seller
    {
        $owner ??= $this->createUser('seller');

        return Seller::create([
            'user_id' => $owner->id,
            'name' => 'Test Store ' . uniqid(),
            'email' => uniqid('seller_', true) . '@example.com',
            'is_active' => $isActive,
            'is_verified' => false,
            'cut_percentage' => 0,
        ]);
    }

    private function createFactory(bool $isActive): SupplierFactory
    {
        $owner = $this->createUser('factory');

        return SupplierFactory::create([
            'user_id' => $owner->id,
            'name' => 'Test Factory ' . uniqid(),
            'email' => uniqid('factory_', true) . '@example.com',
            'is_active' => $isActive,
            'is_verified' => false,
            'cut_percentage' => 0,
        ]);
    }

    private function createStockProduct(array $overrides = []): Product
    {
        $attributes = array_merge([
            'name' => 'Stock Product',
            'slug' => str_replace('.', '-', uniqid('stock-product-', true)),
            'price' => 10,
            'seller_price' => 10,
            'moq' => 1,
            'stock' => 5,
            'sku' => uniqid('STOCK-', true),
            'price_type' => 'supplier',
            'is_active' => true,
        ], $overrides);

        if (in_array($attributes['price_type'], ['factory', 'both'], true)
            && (float) ($attributes['factory_price'] ?? 0) > 0
            && empty($attributes['factory_id'])) {
            $attributes['factory_id'] = $this->createFactory(true)->id;
        }

        if (in_array($attributes['price_type'], ['supplier', 'both'], true)
            && (float) ($attributes['seller_price'] ?? 0) > 0
            && empty($attributes['seller_id'])) {
            $attributes['seller_id'] = $this->createSeller(true)->id;
        }

        return Product::create($attributes);
    }

    private function createOrder(User $user, array $overrides = []): Order
    {
        $order = Order::create(array_merge([
            'user_id' => $user->id,
            'order_number' => uniqid('TRD-', true),
            'status' => 'pending',
            'payment_status' => 'pending',
            'subtotal' => 20,
            'shipping_cost' => 0,
            'tax' => 2,
            'total' => 22,
            'shipping_name' => 'Test User',
            'shipping_phone' => '01000000000',
            'shipping_address' => 'Test Address',
            'shipping_city' => 'Cairo',
            'shipping_country' => 'Egypt',
            'created_at' => now(),
            'updated_at' => now(),
        ], $overrides));

        $timestampOverrides = array_intersect_key($overrides, ['created_at' => true, 'updated_at' => true]);
        if ($timestampOverrides !== []) {
            $order->timestamps = false;
            $order->forceFill($timestampOverrides)->save();
        }

        if (!$order->items()->exists()) {
            $this->createOrderItem($order);
        }

        return $order;
    }

    private function createOrderItem(Order $order, array $overrides = []): OrderItem
    {
        return OrderItem::create(array_merge([
            'order_id' => $order->id,
            'product_id' => null,
            'product_name' => 'Test Product',
            'price' => 20,
            'quantity' => 1,
            'total' => 20,
            'tier_label' => null,
            'price_type' => 'supplier',
            'selected_options' => null,
            'commission_vendor_type' => null,
            'commission_vendor_id' => null,
            'cut_percentage' => 0,
            'cut_amount' => 0,
            'fulfillment_status' => 'pending_review',
            'forwarded_at' => null,
            'forwarded_by' => null,
            'rejected_at' => null,
            'rejected_by' => null,
            'rejection_reason' => null,
            'status_updated_at' => null,
        ], $overrides));
    }

    private function createTrackingEvent(Order $order, array $overrides = []): void
    {
        $order->trackingEvents()->create(array_merge([
            'user_id' => $order->user_id,
            'actor_type' => 'system',
            'event_type' => 'status_changed',
            'order_item_id' => null,
            'status' => 'pending',
            'payment_status' => null,
            'title' => 'Order placed',
            'message' => 'Order received.',
            'location_label' => 'Cairo',
            'metadata' => null,
            'occurred_at' => now(),
        ], $overrides));
    }
}
