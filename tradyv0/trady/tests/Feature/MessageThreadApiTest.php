<?php

namespace Tests\Feature;

use App\Models\Employee;
use App\Models\MessageThread;
use App\Models\MessageThreadMessage;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class MessageThreadApiTest extends TestCase
{
    private bool $schemaCreated = false;

    protected function setUp(): void
    {
        parent::setUp();

        if (!in_array('sqlite', \PDO::getAvailableDrivers(), true)) {
            $this->markTestSkipped('The SQLite PDO driver is required for message thread API tests.');
        }

        $this->createMessageSchema();
        $this->schemaCreated = true;
    }

    protected function tearDown(): void
    {
        if ($this->schemaCreated) {
            Schema::dropIfExists('message_thread_messages');
            Schema::dropIfExists('message_threads');
            Schema::dropIfExists('currencies');
            Schema::dropIfExists('notifications');
            Schema::dropIfExists('employees');
            Schema::dropIfExists('users');
        }

        parent::tearDown();
    }

    public function test_customer_can_create_pending_thread_and_keep_adding_messages(): void
    {
        $customer = $this->createUser();
        Sanctum::actingAs($customer);

        $response = $this->postJson('/api/v1/messages/threads', [
            'content' => 'I need 50 custom bags.',
        ]);

        $threadId = $response->assertCreated()
            ->assertJsonPath('data.type', MessageThread::TYPE_SPECIAL_ORDER)
            ->assertJsonPath('data.status', MessageThread::STATUS_PENDING)
            ->assertJsonCount(1, 'data.messages')
            ->json('data.id');

        $this->postJson("/api/v1/messages/threads/{$threadId}/messages", [
            'content' => 'Color should be black.',
        ])->assertCreated();

        $this->getJson("/api/v1/messages/threads/{$threadId}")
            ->assertOk()
            ->assertJsonCount(2, 'messages')
            ->assertJsonPath('status', MessageThread::STATUS_PENDING);
    }

    public function test_customer_can_submit_a_special_order_that_is_stored_for_admin_review(): void
    {
        $customer = $this->createUser();
        Sanctum::actingAs($customer);
        $payload = $this->validSpecialOrderPayload();
        $response = $this->postJson('/api/v1/messages/special-orders', $payload);

        $threadId = $response->assertCreated()
            ->assertJsonPath('data.type', MessageThread::TYPE_SPECIAL_ORDER)
            ->assertJsonPath('data.status', MessageThread::STATUS_PENDING)
            ->assertJsonPath('message', 'Your special order request was received and is awaiting review.')
            ->json('data.id');

        $this->assertDatabaseHas('message_threads', [
            'id' => $threadId,
            'customer_id' => $customer->id,
            'special_order_submission_key' => $payload['submission_key'],
            'type' => MessageThread::TYPE_SPECIAL_ORDER,
            'status' => MessageThread::STATUS_PENDING,
        ]);
        $message = MessageThreadMessage::where('message_thread_id', $threadId)->sole();
        $this->assertStringContainsString('Product: Custom cotton tote bag', $message->content);
        $this->assertStringContainsString('Description: Durable everyday bag', $message->content);
        $this->assertStringNotContainsString('<b>', $message->content);

        $admin = $this->createUser(['role' => 'admin']);
        Sanctum::actingAs($admin);
        $this->getJson('/api/v1/admin/message-threads?type=special_order&status=pending')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $threadId);
    }

    public function test_special_order_submission_is_idempotent_and_validated(): void
    {
        $customer = $this->createUser();
        $this->postJson('/api/v1/messages/special-orders', $this->validSpecialOrderPayload())->assertUnauthorized();
        Sanctum::actingAs($customer);
        $payload = $this->validSpecialOrderPayload();
        $first = $this->postJson('/api/v1/messages/special-orders', $payload)
            ->assertCreated()
            ->json('data.id');

        $this->postJson('/api/v1/messages/special-orders', $payload)
            ->assertOk()
            ->assertJsonPath('duplicate', true)
            ->assertJsonPath('data.id', $first);
        $this->assertSame(1, MessageThread::where('customer_id', $customer->id)->count());
        $this->assertSame(1, MessageThreadMessage::where('message_thread_id', $first)->count());

        $invalid = $payload;
        $invalid['submission_key'] = (string) \Illuminate\Support\Str::uuid();
        $invalid['quantity'] = 0;
        $this->postJson('/api/v1/messages/special-orders', $invalid)
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['quantity']);

        $this->assertSame(1, MessageThread::where('customer_id', $customer->id)->count());
    }

    public function test_customer_can_create_support_thread_and_admin_can_mark_it_fixed(): void
    {
        $customer = $this->createUser();
        Sanctum::actingAs($customer);

        $threadId = $this->postJson('/api/v1/messages/threads', [
            'type' => MessageThread::TYPE_TECHNICAL_SUPPORT,
            'content' => 'The checkout button does not respond.',
        ])->assertCreated()
            ->assertJsonPath('data.type', MessageThread::TYPE_TECHNICAL_SUPPORT)
            ->assertJsonPath('data.subject', 'Technical Support')
            ->json('data.id');

        $admin = $this->createUser(['role' => 'admin']);
        Sanctum::actingAs($admin);

        $this->getJson('/api/v1/admin/message-threads?type=technical_support&status=pending')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $threadId);

        $this->patchJson("/api/v1/admin/message-threads/{$threadId}/accept")
            ->assertOk()
            ->assertJsonPath('data.status', MessageThread::STATUS_ACCEPTED);

        $this->patchJson("/api/v1/admin/message-threads/{$threadId}/resolve", [
            'resolution_note' => 'Checkout was fixed.',
        ])->assertOk()
            ->assertJsonPath('data.status', MessageThread::STATUS_RESOLVED)
            ->assertJsonPath('data.resolution_note', 'Checkout was fixed.');

        $this->assertDatabaseHas('notifications', [
            'user_id' => $customer->id,
            'type' => 'message',
            'title' => 'Support request fixed',
        ]);

        Sanctum::actingAs($customer);
        $this->postJson("/api/v1/messages/threads/{$threadId}/messages", [
            'content' => 'Thanks.',
        ])->assertStatus(422);
    }

    public function test_customer_cannot_read_another_customers_thread(): void
    {
        $owner = $this->createUser();
        $otherCustomer = $this->createUser();
        $thread = $this->createThread($owner);

        Sanctum::actingAs($otherCustomer);

        $this->getJson("/api/v1/messages/threads/{$thread->id}")
            ->assertNotFound();
    }

    public function test_admin_can_accept_and_reply_to_thread(): void
    {
        $customer = $this->createUser();
        $admin = $this->createUser(['role' => 'admin']);
        $thread = $this->createThread($customer);

        Sanctum::actingAs($admin);

        $this->getJson('/api/v1/admin/message-threads?status=pending')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $thread->id);

        $this->patchJson("/api/v1/admin/message-threads/{$thread->id}/accept")
            ->assertOk()
            ->assertJsonPath('data.status', MessageThread::STATUS_ACCEPTED);

        $this->travel(2)->seconds();

        $this->postJson("/api/v1/admin/message-threads/{$thread->id}/messages", [
            'content' => 'We can source this product.',
        ])->assertCreated();

        $this->assertSame(2, MessageThreadMessage::where('message_thread_id', $thread->id)->count());
        $this->assertSame(2, Notification::where('user_id', $customer->id)->where('type', 'message')->count());

        Sanctum::actingAs($customer);
        $this->getJson('/api/v1/messages/unread-count')
            ->assertOk()
            ->assertJsonPath('count', 1);
    }

    public function test_admin_can_decline_and_customer_cannot_reply_to_declined_thread(): void
    {
        $customer = $this->createUser();
        $admin = $this->createUser(['role' => 'admin']);
        $thread = $this->createThread($customer);

        Sanctum::actingAs($admin);

        $this->patchJson("/api/v1/admin/message-threads/{$thread->id}/decline", [
            'decline_reason' => 'This item is unavailable.',
        ])->assertOk()
            ->assertJsonPath('data.status', MessageThread::STATUS_DECLINED)
            ->assertJsonPath('data.decline_reason', 'This item is unavailable.');

        $this->assertDatabaseHas('notifications', [
            'user_id' => $customer->id,
            'type' => 'message',
            'title' => 'Special order declined',
        ]);

        Sanctum::actingAs($customer);

        $this->postJson("/api/v1/messages/threads/{$thread->id}/messages", [
            'content' => 'Can I add more details?',
        ])->assertStatus(422);
    }

    public function test_employee_needs_messages_permission_for_admin_inbox(): void
    {
        $customer = $this->createUser();
        $this->createThread($customer);
        $employee = $this->createEmployee(['orders-page']);

        Sanctum::actingAs($employee);

        $this->getJson('/api/v1/admin/message-threads')
            ->assertForbidden();
    }

    private function createMessageSchema(): void
    {
        Schema::dropIfExists('message_thread_messages');
        Schema::dropIfExists('message_threads');
        Schema::dropIfExists('notifications');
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

        Schema::create('message_threads', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained('users')->cascadeOnDelete();
            $table->uuid('special_order_submission_key')->nullable();
            $table->unique(['customer_id', 'special_order_submission_key'], 'message_threads_customer_submission_unique');
            $table->foreignId('accepted_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('declined_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('resolved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('subject')->default('Special Order');
            $table->string('type')->default(MessageThread::TYPE_SPECIAL_ORDER)->index();
            $table->string('status')->default('pending')->index();
            $table->text('decline_reason')->nullable();
            $table->text('resolution_note')->nullable();
            $table->timestamp('customer_read_at')->nullable();
            $table->timestamp('admin_read_at')->nullable();
            $table->timestamp('accepted_at')->nullable();
            $table->timestamp('declined_at')->nullable();
            $table->timestamp('resolved_at')->nullable();
            $table->timestamp('last_message_at')->nullable()->index();
            $table->timestamps();
        });

        Schema::create('message_thread_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('message_thread_id')->constrained('message_threads')->cascadeOnDelete();
            $table->foreignId('sender_id')->constrained('users')->cascadeOnDelete();
            $table->text('content');
            $table->timestamps();
        });

        Schema::create('currencies', function (Blueprint $table) {
            $table->id();
            $table->string('country_name');
            $table->string('country_code', 16)->unique();
            $table->string('currency_code', 16);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
        \Illuminate\Support\Facades\DB::table('currencies')->insert([
            'country_name' => 'Egypt',
            'country_code' => 'eg',
            'currency_code' => 'EGP',
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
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

    private function createThread(User $customer, array $overrides = []): MessageThread
    {
        $thread = MessageThread::create(array_merge([
            'customer_id' => $customer->id,
            'subject' => 'Special Order',
            'type' => MessageThread::TYPE_SPECIAL_ORDER,
            'status' => MessageThread::STATUS_PENDING,
            'customer_read_at' => now(),
            'last_message_at' => now(),
        ], $overrides));

        MessageThreadMessage::create([
            'message_thread_id' => $thread->id,
            'sender_id' => $customer->id,
            'content' => 'I need a special order.',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return $thread;
    }

    private function validSpecialOrderPayload(): array
    {
        return [
            'submission_key' => (string) \Illuminate\Support\Str::uuid(),
            'product_name' => 'Custom cotton tote bag',
            'product_category' => 'Fashion',
            'product_description' => '<b>Durable everyday bag</b>',
            'quantity' => 250,
            'unit' => 'pieces',
            'specifications' => 'Natural cotton, 38 cm wide',
            'destination_country_code' => 'eg',
            'destination_city' => 'Alexandria',
            'delivery_timeframe' => 'Within 8 weeks',
            'shipping_requirements' => 'Quote shipping separately',
            'budget_amount' => 3.5,
            'budget_basis' => 'per_unit',
            'budget_currency' => 'USD',
            'contact_name' => 'Test Buyer',
            'contact_email' => 'buyer@example.com',
            'contact_phone' => '+201000000000',
        ];
    }
}
