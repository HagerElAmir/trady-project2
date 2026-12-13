<?php

namespace Tests\Feature;

use App\Models\Notification;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class NotificationApiTest extends TestCase
{
    private bool $schemaCreated = false;

    protected function setUp(): void
    {
        parent::setUp();

        if (!in_array('sqlite', \PDO::getAvailableDrivers(), true)) {
            $this->markTestSkipped('The SQLite PDO driver is required for notification API tests.');
        }

        $this->createNotificationSchema();
        $this->schemaCreated = true;
    }

    protected function tearDown(): void
    {
        if ($this->schemaCreated) {
            Schema::dropIfExists('notifications');
            Schema::dropIfExists('users');
        }

        parent::tearDown();
    }

    public function test_user_only_receives_their_own_notifications(): void
    {
        $user = $this->createUser();
        $otherUser = $this->createUser();
        $oldNotification = $this->createNotification($user, ['title' => 'Older update', 'created_at' => now()->subDay()]);
        $newNotification = $this->createNotification($user, ['title' => 'Newest update']);
        $this->createNotification($otherUser, ['title' => 'Private other update']);

        Sanctum::actingAs($user);

        $response = $this->getJson('/api/v1/notifications');

        $response->assertOk()
            ->assertJsonCount(2, 'data')
            ->assertJsonPath('data.0.id', $newNotification->id)
            ->assertJsonPath('data.1.id', $oldNotification->id);
    }

    public function test_unread_count_only_counts_unread_notifications_for_current_user(): void
    {
        $user = $this->createUser();
        $otherUser = $this->createUser();
        $this->createNotification($user);
        $this->createNotification($user, ['read_at' => now()]);
        $this->createNotification($otherUser);

        Sanctum::actingAs($user);

        $this->getJson('/api/v1/notifications/unread-count')
            ->assertOk()
            ->assertJsonPath('count', 1);
    }

    public function test_user_can_mark_one_notification_as_read(): void
    {
        $user = $this->createUser();
        $notification = $this->createNotification($user);

        Sanctum::actingAs($user);

        $this->postJson("/api/v1/notifications/{$notification->id}/read")
            ->assertOk()
            ->assertJsonPath('message', 'Notification marked as read');

        $this->assertNotNull($notification->fresh()->read_at);
    }

    public function test_user_can_mark_all_notifications_as_read(): void
    {
        $user = $this->createUser();
        $this->createNotification($user);
        $this->createNotification($user);

        Sanctum::actingAs($user);

        $this->postJson('/api/v1/notifications/read-all')
            ->assertOk()
            ->assertJsonPath('message', 'All notifications marked as read');

        $this->assertSame(0, Notification::where('user_id', $user->id)->whereNull('read_at')->count());
    }

    public function test_user_cannot_mark_another_users_notification_as_read(): void
    {
        $user = $this->createUser();
        $otherUser = $this->createUser();
        $notification = $this->createNotification($otherUser);

        Sanctum::actingAs($user);

        $this->postJson("/api/v1/notifications/{$notification->id}/read")
            ->assertNotFound();

        $this->assertNull($notification->fresh()->read_at);
    }

    private function createNotificationSchema(): void
    {
        Schema::dropIfExists('notifications');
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
    }

    private function createUser(): User
    {
        return User::create([
            'name' => 'Test User',
            'email' => uniqid('user_', true) . '@example.com',
            'password' => 'password',
            'role' => 'customer',
            'is_active' => true,
        ]);
    }

    private function createNotification(User $user, array $overrides = []): Notification
    {
        $notification = Notification::create(array_merge([
            'user_id' => $user->id,
            'type' => 'admin',
            'title' => 'Account update',
            'message' => 'A new notification is available.',
            'data' => null,
            'read_at' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ], $overrides));

        $timestampOverrides = array_intersect_key($overrides, ['created_at' => true, 'updated_at' => true]);
        if ($timestampOverrides !== []) {
            $notification->timestamps = false;
            $notification->forceFill($timestampOverrides)->save();
        }

        return $notification;
    }
}
