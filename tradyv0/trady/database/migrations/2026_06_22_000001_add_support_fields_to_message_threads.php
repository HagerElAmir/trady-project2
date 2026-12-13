<?php

use App\Models\MessageThread;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('message_threads', function (Blueprint $table) {
            if (!Schema::hasColumn('message_threads', 'type')) {
                $table->string('type', 40)->default(MessageThread::TYPE_SPECIAL_ORDER)->after('subject')->index();
            }

            if (!Schema::hasColumn('message_threads', 'resolved_by')) {
                $table->foreignId('resolved_by')->nullable()->after('declined_by')->constrained('users')->nullOnDelete();
            }

            if (!Schema::hasColumn('message_threads', 'resolution_note')) {
                $table->text('resolution_note')->nullable()->after('decline_reason');
            }

            if (!Schema::hasColumn('message_threads', 'resolved_at')) {
                $table->timestamp('resolved_at')->nullable()->after('declined_at');
            }
        });

        DB::table('message_threads')
            ->whereNull('type')
            ->update(['type' => MessageThread::TYPE_SPECIAL_ORDER]);
    }

    public function down(): void
    {
        if (!Schema::hasTable('message_threads')) {
            return;
        }

        if (Schema::hasColumn('message_threads', 'resolved_by')) {
            Schema::table('message_threads', function (Blueprint $table) {
                $table->dropForeign(['resolved_by']);
            });
        }

        Schema::table('message_threads', function (Blueprint $table) {
            $columns = array_values(array_filter([
                Schema::hasColumn('message_threads', 'type') ? 'type' : null,
                Schema::hasColumn('message_threads', 'resolved_by') ? 'resolved_by' : null,
                Schema::hasColumn('message_threads', 'resolution_note') ? 'resolution_note' : null,
                Schema::hasColumn('message_threads', 'resolved_at') ? 'resolved_at' : null,
            ]));

            if ($columns) {
                $table->dropColumn($columns);
            }
        });
    }
};
