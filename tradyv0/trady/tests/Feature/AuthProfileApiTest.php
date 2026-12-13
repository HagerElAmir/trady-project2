<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class AuthProfileApiTest extends TestCase
{
    private bool $schemaCreated = false;

    protected function setUp(): void
    {
        parent::setUp();

        if (!in_array('sqlite', \PDO::getAvailableDrivers(), true)) {
            $this->markTestSkipped('The SQLite PDO driver is required for auth profile API tests.');
        }

        $this->createUserSchema();
        $this->schemaCreated = true;
    }

    protected function tearDown(): void
    {
        if ($this->schemaCreated) {
            Schema::dropIfExists('employees');
            Schema::dropIfExists('users');
        }

        parent::tearDown();
    }

    public function test_user_can_update_name_without_current_password(): void
    {
        $user = $this->createUser();
        Sanctum::actingAs($user);

        $this->putJson('/api/v1/user/profile', [
            'name' => 'Updated Admin',
        ])->assertOk()
            ->assertJsonPath('user.name', 'Updated Admin')
            ->assertJsonPath('user.email', $user->email);

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Updated Admin',
        ]);
    }

    public function test_email_change_requires_current_password(): void
    {
        $user = $this->createUser();
        Sanctum::actingAs($user);

        $this->putJson('/api/v1/user/profile', [
            'email' => 'new-admin@example.com',
        ])->assertStatus(422)
            ->assertJsonValidationErrors('current_password');

        $this->assertSame($user->email, $user->fresh()->email);
    }

    public function test_email_change_rejects_incorrect_current_password(): void
    {
        $user = $this->createUser();
        Sanctum::actingAs($user);

        $this->putJson('/api/v1/user/profile', [
            'email' => 'new-admin@example.com',
            'current_password' => 'wrong-password',
        ])->assertStatus(422)
            ->assertJsonValidationErrors('current_password');

        $this->assertSame($user->email, $user->fresh()->email);
    }

    public function test_user_can_update_email_and_password_with_current_password(): void
    {
        $user = $this->createUser();
        Sanctum::actingAs($user);

        $this->putJson('/api/v1/user/profile', [
            'email' => 'new-admin@example.com',
            'current_password' => 'secret-password',
            'password' => 'new-secret-password',
            'password_confirmation' => 'new-secret-password',
        ])->assertOk()
            ->assertJsonPath('user.email', 'new-admin@example.com');

        $freshUser = $user->fresh();
        $this->assertSame('new-admin@example.com', $freshUser->email);
        $this->assertTrue(Hash::check('new-secret-password', $freshUser->password));
    }

    private function createUserSchema(): void
    {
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
    }

    private function createUser(array $overrides = []): User
    {
        return User::create(array_merge([
            'name' => 'Admin User',
            'email' => uniqid('admin_', true) . '@example.com',
            'password' => Hash::make('secret-password'),
            'role' => 'admin',
            'is_active' => true,
        ], $overrides));
    }
}
