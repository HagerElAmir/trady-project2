<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('message_threads', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('accepted_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('declined_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('subject')->default('Special Order');
            $table->string('status')->default('pending')->index();
            $table->text('decline_reason')->nullable();
            $table->timestamp('customer_read_at')->nullable();
            $table->timestamp('admin_read_at')->nullable();
            $table->timestamp('accepted_at')->nullable();
            $table->timestamp('declined_at')->nullable();
            $table->timestamp('last_message_at')->nullable()->index();
            $table->timestamps();
        });

        Schema::create('message_thread_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('message_thread_id')->constrained('message_threads')->cascadeOnDelete();
            $table->foreignId('sender_id')->constrained('users')->cascadeOnDelete();
            $table->text('content');
            $table->timestamps();

            $table->index(['message_thread_id', 'created_at']);
        });

        $this->backfillLegacyMessages();
    }

    public function down(): void
    {
        Schema::dropIfExists('message_thread_messages');
        Schema::dropIfExists('message_threads');
    }

    private function backfillLegacyMessages(): void
    {
        if (!Schema::hasTable('messages')) {
            return;
        }

        $messages = DB::table('messages')->orderBy('id')->get();
        if ($messages->isEmpty()) {
            return;
        }

        $userIds = $messages
            ->flatMap(fn ($message) => [$message->sender_id, $message->receiver_id])
            ->unique()
            ->values();

        $roles = DB::table('users')
            ->whereIn('id', $userIds)
            ->pluck('role', 'id');

        $threads = [];

        foreach ($messages as $message) {
            $senderRole = $roles[$message->sender_id] ?? null;
            $receiverRole = $roles[$message->receiver_id] ?? null;
            $customerId = $senderRole === 'customer'
                ? $message->sender_id
                : ($receiverRole === 'customer' ? $message->receiver_id : $message->sender_id);
            $otherId = $customerId === $message->sender_id ? $message->receiver_id : $message->sender_id;
            $otherRole = $roles[$otherId] ?? null;
            $key = $customerId . ':' . $otherId;
            $createdAt = $message->created_at ?? now();
            $updatedAt = $message->updated_at ?? $createdAt;

            if (!isset($threads[$key])) {
                $threads[$key] = DB::table('message_threads')->insertGetId([
                    'customer_id' => $customerId,
                    'accepted_by' => in_array($otherRole, ['admin', 'employee'], true) ? $otherId : null,
                    'subject' => 'Legacy conversation',
                    'status' => 'accepted',
                    'customer_read_at' => $message->read_at,
                    'admin_read_at' => $message->read_at,
                    'accepted_at' => $createdAt,
                    'last_message_at' => $createdAt,
                    'created_at' => $createdAt,
                    'updated_at' => $updatedAt,
                ]);
            }

            DB::table('message_thread_messages')->insert([
                'message_thread_id' => $threads[$key],
                'sender_id' => $message->sender_id,
                'content' => $message->content,
                'created_at' => $createdAt,
                'updated_at' => $updatedAt,
            ]);

            DB::table('message_threads')
                ->where('id', $threads[$key])
                ->update([
                    'last_message_at' => $createdAt,
                    'updated_at' => $updatedAt,
                ]);
        }
    }
};
