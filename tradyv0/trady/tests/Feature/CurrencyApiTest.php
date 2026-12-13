<?php

namespace Tests\Feature;

use App\Models\Currency;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class CurrencyApiTest extends TestCase
{
    private bool $schemaCreated = false;

    protected function setUp(): void
    {
        parent::setUp();

        if (!in_array('sqlite', \PDO::getAvailableDrivers(), true)) {
            $this->markTestSkipped('The SQLite PDO driver is required for currency API tests.');
        }

        $this->createSchema();
        $this->schemaCreated = true;
    }

    protected function tearDown(): void
    {
        if ($this->schemaCreated) {
            Schema::dropIfExists('currencies');
            Schema::dropIfExists('employees');
            Schema::dropIfExists('users');
        }

        parent::tearDown();
    }

    public function test_public_currency_list_only_returns_active_currencies(): void
    {
        $egypt = $this->createCurrency([
            'country_name' => 'Egypt',
            'country_code' => 'eg',
            'currency_code' => 'EGP',
            'usd_rate' => 50,
            'is_default' => true,
            'is_active' => true,
        ]);
        $this->createCurrency([
            'country_name' => 'Hidden',
            'country_code' => 'hidden',
            'is_active' => false,
        ]);

        $this->getJson('/api/v1/currencies')
            ->assertOk()
            ->assertJsonCount(1)
            ->assertJsonPath('0.id', $egypt->id)
            ->assertJsonPath('0.currency_code', 'EGP')
            ->assertJsonPath('0.usd_rate', 50)
            ->assertJsonPath('0.is_default', true);
    }

    public function test_admin_can_create_currency_with_uploaded_flag(): void
    {
        Storage::fake('public');
        Sanctum::actingAs($this->createUser(['role' => 'admin']));

        $response = $this->post('/api/v1/admin/currencies', [
            'country_name' => 'Kuwait',
            'country_code' => 'KW',
            'currency_code' => 'kwd',
            'usd_rate' => 3.25,
            'decimal_places' => 3,
            'sort_order' => 9,
            'is_active' => true,
            'flag_image' => UploadedFile::fake()->image('kuwait.png'),
        ], ['Accept' => 'application/json']);

        $response->assertCreated()
            ->assertJsonPath('currency.country_code', 'kw')
            ->assertJsonPath('currency.currency_code', 'KWD')
            ->assertJsonPath('currency.decimal_places', 3);

        $this->assertStringStartsWith('/storage/currencies/', $response->json('currency.flag_image'));
    }

    public function test_admin_can_change_default_currency(): void
    {
        $egypt = $this->createCurrency([
            'country_name' => 'Egypt',
            'country_code' => 'eg',
            'is_default' => true,
            'is_active' => true,
        ]);
        $uae = $this->createCurrency([
            'country_name' => 'United Arab Emirates',
            'country_code' => 'ae',
            'currency_code' => 'AED',
            'is_default' => false,
            'is_active' => true,
        ]);

        Sanctum::actingAs($this->createUser(['role' => 'admin']));

        $this->patchJson("/api/v1/admin/currencies/{$uae->id}", [
            'is_default' => true,
        ])
            ->assertOk()
            ->assertJsonPath('currency.is_default', true)
            ->assertJsonPath('currency.is_active', true);

        $this->assertFalse($egypt->fresh()->is_default);
        $this->assertTrue($uae->fresh()->is_default);
    }

    public function test_employee_needs_currencies_permission(): void
    {
        $this->createCurrency(['country_name' => 'Egypt', 'country_code' => 'eg']);

        Sanctum::actingAs($this->createEmployee(['categories-page']));
        $this->getJson('/api/v1/admin/currencies')->assertForbidden();

        Sanctum::actingAs($this->createEmployee(['currencies-page']));
        $this->getJson('/api/v1/admin/currencies')
            ->assertOk()
            ->assertJsonCount(1);
    }

    private function createSchema(): void
    {
        Schema::dropIfExists('currencies');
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

        Schema::create('currencies', function (Blueprint $table) {
            $table->id();
            $table->string('country_name');
            $table->string('country_code', 16)->unique();
            $table->string('currency_code', 16);
            $table->decimal('usd_rate', 12, 4)->default(1);
            $table->unsignedTinyInteger('decimal_places')->default(2);
            $table->string('flag_image')->nullable();
            $table->boolean('is_usd_only')->default(false);
            $table->boolean('is_default')->default(false)->index();
            $table->boolean('is_active')->default(true)->index();
            $table->integer('sort_order')->default(0)->index();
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

    private function createCurrency(array $overrides = []): Currency
    {
        return Currency::create(array_merge([
            'country_name' => 'Currency Country',
            'country_code' => uniqid('cc', false),
            'currency_code' => 'USD',
            'usd_rate' => 1,
            'decimal_places' => 2,
            'flag_image' => null,
            'is_usd_only' => false,
            'is_default' => false,
            'is_active' => true,
            'sort_order' => 0,
        ], $overrides));
    }
}
