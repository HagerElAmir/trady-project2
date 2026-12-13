<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Employee;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class AdminCategoryApiTest extends TestCase
{
    private bool $schemaCreated = false;

    protected function setUp(): void
    {
        parent::setUp();

        if (!in_array('sqlite', \PDO::getAvailableDrivers(), true)) {
            $this->markTestSkipped('The SQLite PDO driver is required for admin category API tests.');
        }

        $this->createSchema();
        $this->schemaCreated = true;
    }

    protected function tearDown(): void
    {
        if ($this->schemaCreated) {
            Schema::dropIfExists('product_pricing_tiers');
            Schema::dropIfExists('products');
            Schema::dropIfExists('categories');
            Schema::dropIfExists('employees');
            Schema::dropIfExists('users');
        }

        parent::tearDown();
    }

    public function test_public_categories_are_active_roots_with_product_counts(): void
    {
        $phones = $this->createCategory(['name' => 'Phones', 'slug' => 'phones', 'sort_order' => 1]);
        $child = $this->createCategory(['name' => 'Cases', 'slug' => 'cases', 'parent_id' => $phones->id]);
        $this->createCategory(['name' => 'Hidden', 'slug' => 'hidden', 'is_active' => false]);
        $this->createProduct($phones, ['name' => 'Smart Phone']);
        $this->createProduct($phones, ['name' => 'Fold Phone']);
        $this->createProduct($child, ['name' => 'Leather Case']);

        $this->getJson('/api/v1/categories')
            ->assertOk()
            ->assertJsonCount(1)
            ->assertJsonPath('0.id', $phones->id)
            ->assertJsonPath('0.products_count', 2)
            ->assertJsonPath('0.children.0.id', $child->id)
            ->assertJsonPath('0.children.0.products_count', 1);

        $this->getJson('/api/v1/categories/phones')
            ->assertOk()
            ->assertJsonPath('id', $phones->id)
            ->assertJsonPath('products_count', 2);

        $this->getJson('/api/v1/categories/hidden')
            ->assertNotFound();
    }

    public function test_admin_can_search_categories_with_product_counts(): void
    {
        $admin = $this->createUser(['role' => 'admin']);
        $phones = $this->createCategory(['name' => 'Phones', 'slug' => 'phones']);
        $books = $this->createCategory(['name' => 'Books', 'slug' => 'books']);
        $this->createProduct($phones, ['name' => 'Smart Phone']);
        $this->createProduct($phones, ['name' => 'Fold Phone']);
        $this->createProduct($books, ['name' => 'Notebook']);

        Sanctum::actingAs($admin);

        $this->getJson('/api/v1/admin/categories?search=phone')
            ->assertOk()
            ->assertJsonCount(1)
            ->assertJsonPath('0.id', $phones->id)
            ->assertJsonPath('0.products_count', 2);
    }

    public function test_admin_category_creation_generates_unique_slug(): void
    {
        $admin = $this->createUser(['role' => 'admin']);
        $this->createCategory(['name' => 'Phones', 'slug' => 'phones']);
        Storage::fake('public');

        Sanctum::actingAs($admin);

        $response = $this->post('/api/v1/admin/categories', [
            'name' => 'Phones',
            'icon_image' => UploadedFile::fake()->image('phones.png'),
            'sort_order' => 5,
            'is_active' => true,
        ], ['Accept' => 'application/json']);

        $response->assertCreated()
            ->assertJsonPath('category.slug', 'phones-2');

        $this->assertStringStartsWith('/storage/categories/', $response->json('category.icon'));
    }

    public function test_admin_can_edit_existing_category_with_new_photo(): void
    {
        $admin = $this->createUser(['role' => 'admin']);
        $category = $this->createCategory([
            'name' => 'Old Category',
            'slug' => 'old-category',
            'icon' => 'folder',
            'is_active' => true,
        ]);
        Storage::fake('public');

        Sanctum::actingAs($admin);

        $response = $this->post("/api/v1/admin/categories/{$category->id}", [
            '_method' => 'PATCH',
            'name' => 'Updated Category',
            'icon_image' => UploadedFile::fake()->image('updated.png'),
            'description' => 'Updated description',
            'sort_order' => 12,
            'is_active' => false,
        ], ['Accept' => 'application/json']);

        $response->assertOk()
            ->assertJsonPath('category.name', 'Updated Category')
            ->assertJsonPath('category.slug', 'updated-category')
            ->assertJsonPath('category.is_active', false);

        $this->assertStringStartsWith('/storage/categories/', $response->json('category.icon'));
    }

    public function test_products_can_be_filtered_by_category_and_search(): void
    {
        $admin = $this->createUser(['role' => 'admin']);
        $phones = $this->createCategory(['name' => 'Phones', 'slug' => 'phones']);
        $books = $this->createCategory(['name' => 'Books', 'slug' => 'books']);
        $match = $this->createProduct($phones, ['name' => 'Smart Phone', 'sku' => 'PHONE-1']);
        $this->createProduct($phones, ['name' => 'Phone Case', 'sku' => 'CASE-1']);
        $this->createProduct($books, ['name' => 'Smart Book', 'sku' => 'BOOK-1']);

        Sanctum::actingAs($admin);

        $this->getJson("/api/v1/admin/products?category_id={$phones->id}&search=smart")
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $match->id);
    }

    public function test_employee_with_products_permission_can_load_categories(): void
    {
        $employee = $this->createEmployee(['products-page']);
        $this->createCategory(['name' => 'Phones', 'slug' => 'phones']);

        Sanctum::actingAs($employee);

        $this->getJson('/api/v1/admin/categories')
            ->assertOk()
            ->assertJsonCount(1);
    }

    private function createSchema(): void
    {
        Schema::dropIfExists('product_pricing_tiers');
        Schema::dropIfExists('products');
        Schema::dropIfExists('categories');
        Schema::dropIfExists('employees');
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
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('email')->unique();
            $table->json('permissions')->nullable();
            $table->boolean('is_active')->default(true);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('icon')->nullable();
            $table->text('description')->nullable();
            $table->foreignId('parent_id')->nullable()->constrained('categories')->nullOnDelete();
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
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
            $table->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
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
    }

    private function createUser(array $overrides = []): User
    {
        return User::create(array_merge([
            'name' => 'Test User',
            'email' => uniqid('user_', true) . '@example.com',
            'password' => 'password',
            'role' => 'customer',
            'is_active' => true,
        ], $overrides));
    }

    private function createEmployee(array $permissions): User
    {
        $user = $this->createUser([
            'name' => 'Employee User',
            'role' => 'employee',
        ]);

        Employee::create([
            'user_id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'permissions' => $permissions,
            'is_active' => true,
        ]);

        return $user->fresh('employeeProfile');
    }

    private function createCategory(array $overrides = []): Category
    {
        return Category::create(array_merge([
            'name' => 'Category',
            'slug' => uniqid('category-', true),
            'icon' => 'folder',
            'description' => null,
            'parent_id' => null,
            'is_active' => true,
            'sort_order' => 0,
        ], $overrides));
    }

    private function createProduct(Category $category, array $overrides = []): Product
    {
        return Product::create(array_merge([
            'name' => 'Test Product',
            'slug' => uniqid('product-', true),
            'description' => 'Product description',
            'price' => 10,
            'factory_price' => 8,
            'seller_price' => 10,
            'moq' => 1,
            'stock' => 10,
            'sku' => uniqid('SKU-', true),
            'category_id' => $category->id,
            'price_type' => 'both',
            'is_active' => true,
        ], $overrides));
    }
}
