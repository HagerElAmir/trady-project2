<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Factory;
use App\Models\Product;
use App\Models\Seller;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class ProductSearchApiTest extends TestCase
{
    private bool $schemaCreated = false;

    protected function setUp(): void
    {
        parent::setUp();

        if (!in_array('sqlite', \PDO::getAvailableDrivers(), true)) {
            $this->markTestSkipped('The SQLite PDO driver is required for product search API tests.');
        }

        $this->createProductSchema();
        $this->schemaCreated = true;
    }

    protected function tearDown(): void
    {
        if ($this->schemaCreated) {
            Schema::dropIfExists('product_shares');
            Schema::dropIfExists('product_comments');
            Schema::dropIfExists('product_reactions');
            Schema::dropIfExists('order_items');
            Schema::dropIfExists('product_pricing_tiers');
            Schema::dropIfExists('products');
            Schema::dropIfExists('factories');
            Schema::dropIfExists('sellers');
            Schema::dropIfExists('categories');
        }

        parent::tearDown();
    }

    public function test_product_search_matches_product_and_related_vendor_fields(): void
    {
        $category = Category::create(['name' => 'Kitchen Tools', 'slug' => 'kitchen-tools']);
        $seller = Seller::create(['name' => 'Nile Seller', 'email' => 'seller@example.com']);
        $factory = Factory::create(['name' => 'Cairo Factory', 'email' => 'factory@example.com']);

        $matchedProduct = $this->createProduct([
            'name' => 'Steel Blender',
            'slug' => 'steel-blender',
            'description' => 'Heavy duty kitchen mixer',
            'sku' => 'BLEND-001',
            'category_id' => $category->id,
            'seller_id' => $seller->id,
            'factory_id' => $factory->id,
        ]);

        $this->createProduct([
            'name' => 'Hidden Nile Product',
            'slug' => 'hidden-nile-product',
            'sku' => 'HIDDEN-001',
            'is_active' => false,
        ]);

        foreach (['Steel', 'mixer', 'BLEND-001', 'Kitchen', 'Nile', 'Cairo'] as $term) {
            $response = $this->getJson('/api/v1/products?search=' . urlencode($term));

            $response->assertOk()
                ->assertJsonPath('data.0.id', $matchedProduct->id)
                ->assertJsonCount(1, 'data');
        }
    }

    private function createProductSchema(): void
    {
        Schema::dropIfExists('product_shares');
        Schema::dropIfExists('product_comments');
        Schema::dropIfExists('product_reactions');
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('product_pricing_tiers');
        Schema::dropIfExists('products');
        Schema::dropIfExists('factories');
        Schema::dropIfExists('sellers');
        Schema::dropIfExists('categories');

        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('icon')->nullable();
            $table->text('description')->nullable();
            $table->foreignId('parent_id')->nullable();
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('sellers', function (Blueprint $table) {
            $table->id();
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
            $table->decimal('price', 10, 2)->default(0);
            $table->decimal('factory_price', 10, 2)->nullable();
            $table->decimal('seller_price', 10, 2)->nullable();
            $table->integer('moq')->nullable();
            $table->integer('stock')->default(0);
            $table->string('sku')->unique();
            $table->foreignId('category_id')->nullable();
            $table->foreignId('seller_id')->nullable();
            $table->foreignId('factory_id')->nullable();
            $table->string('image')->nullable();
            $table->json('images')->nullable();
            $table->json('order_options')->nullable();
            $table->string('price_type', 20)->default('both');
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_bestseller')->default(false);
            $table->boolean('is_active')->default(true);
            $table->boolean('is_age_restricted')->default(false);
            $table->integer('view_count')->default(0);
            $table->timestamps();
        });

        Schema::create('product_pricing_tiers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id');
            $table->integer('moq')->default(1);
            $table->integer('min_qty')->default(1);
            $table->integer('max_qty')->nullable();
            $table->decimal('factory_price_usd', 10, 2)->default(0);
            $table->decimal('seller_price_usd', 10, 2)->default(0);
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->nullable();
            $table->integer('quantity')->default(1);
            $table->timestamps();
        });

        Schema::create('product_reactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id');
            $table->foreignId('user_id')->nullable();
            $table->string('type')->default('like');
            $table->timestamps();
        });

        Schema::create('product_comments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id');
            $table->foreignId('user_id')->nullable();
            $table->text('content')->nullable();
            $table->integer('likes_count')->default(0);
            $table->timestamps();
        });

        Schema::create('product_shares', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id');
            $table->foreignId('user_id')->nullable();
            $table->string('channel')->default('copy');
            $table->timestamps();
        });
    }

    private function createProduct(array $overrides = []): Product
    {
        return Product::create(array_merge([
            'name' => 'Default Product',
            'slug' => uniqid('product-', false),
            'description' => 'Default description',
            'price' => 10,
            'factory_price' => 8,
            'seller_price' => 12,
            'stock' => 10,
            'sku' => uniqid('SKU-', false),
            'price_type' => 'both',
            'is_active' => true,
        ], $overrides));
    }
}
