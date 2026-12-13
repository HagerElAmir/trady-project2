<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'points_balance')) {
                $table->unsignedInteger('points_balance')->default(0)->after('is_active');
            }
        });

        Schema::table('orders', function (Blueprint $table) {
            if (!Schema::hasColumn('orders', 'points_used')) {
                $table->unsignedInteger('points_used')->default(0)->after('total');
            }
            if (!Schema::hasColumn('orders', 'points_discount_usd')) {
                $table->decimal('points_discount_usd', 10, 2)->default(0)->after('points_used');
            }
        });

        Schema::create('card_tiers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->unsignedInteger('initial_points')->default(0);
            $table->unsignedInteger('recurring_points')->default(0);
            $table->string('recurring_interval', 30)->default('none');
            $table->unsignedInteger('recurring_interval_days')->nullable();
            $table->unsignedInteger('default_expires_in_days')->nullable();
            $table->boolean('is_nonstop')->default(false);
            $table->decimal('price_egp', 10, 2)->default(0);
            $table->decimal('price_usd', 10, 2)->default(0);
            $table->decimal('price_gbp', 10, 2)->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('recharge_card_batches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('card_tier_id')->nullable()->constrained('card_tiers')->nullOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('name');
            $table->unsignedInteger('quantity')->default(0);
            $table->unsignedInteger('generated_count')->default(0);
            $table->unsignedInteger('initial_points')->default(0);
            $table->unsignedInteger('recurring_points')->default(0);
            $table->string('recurring_interval', 30)->default('none');
            $table->unsignedInteger('recurring_interval_days')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->boolean('is_nonstop')->default(false);
            $table->decimal('price_egp', 10, 2)->default(0);
            $table->decimal('price_usd', 10, 2)->default(0);
            $table->decimal('price_gbp', 10, 2)->default(0);
            $table->json('metadata')->nullable();
            $table->timestamps();
        });

        Schema::create('recharge_cards', function (Blueprint $table) {
            $table->id();
            $table->foreignId('recharge_card_batch_id')->nullable()->constrained('recharge_card_batches')->nullOnDelete();
            $table->foreignId('card_tier_id')->nullable()->constrained('card_tiers')->nullOnDelete();
            $table->string('code')->unique();
            $table->string('name');
            $table->unsignedInteger('initial_points')->default(0);
            $table->unsignedInteger('recurring_points')->default(0);
            $table->string('recurring_interval', 30)->default('none');
            $table->unsignedInteger('recurring_interval_days')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->boolean('is_nonstop')->default(false);
            $table->decimal('price_egp', 10, 2)->default(0);
            $table->decimal('price_usd', 10, 2)->default(0);
            $table->decimal('price_gbp', 10, 2)->default(0);
            $table->string('status', 30)->default('unused');
            $table->foreignId('redeemed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('redeemed_at')->nullable();
            $table->timestamp('last_granted_at')->nullable();
            $table->timestamp('next_grant_at')->nullable();
            $table->foreignId('revoked_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('revoked_at')->nullable();
            $table->text('revocation_reason')->nullable();
            $table->timestamps();

            $table->index(['status', 'expires_at']);
            $table->index(['redeemed_by', 'next_grant_at']);
        });

        Schema::create('user_point_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('recharge_card_id')->nullable()->constrained('recharge_cards')->nullOnDelete();
            $table->foreignId('order_id')->nullable()->constrained('orders')->nullOnDelete();
            $table->string('type', 40);
            $table->integer('points');
            $table->unsignedInteger('balance_after');
            $table->string('description')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'created_at']);
        });

        Schema::create('reward_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->json('value')->nullable();
            $table->timestamps();
        });

        $now = now();

        DB::table('card_tiers')->insert([
            [
                'name' => 'Bronze',
                'description' => 'Entry recharge card with a one-time points grant.',
                'initial_points' => 50,
                'recurring_points' => 0,
                'recurring_interval' => 'none',
                'recurring_interval_days' => null,
                'default_expires_in_days' => 30,
                'is_nonstop' => false,
                'price_egp' => 100,
                'price_usd' => 2,
                'price_gbp' => 2,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Silver',
                'description' => 'Medium recharge card with daily recurring points until expiry.',
                'initial_points' => 100,
                'recurring_points' => 5,
                'recurring_interval' => 'day',
                'recurring_interval_days' => 1,
                'default_expires_in_days' => 30,
                'is_nonstop' => false,
                'price_egp' => 250,
                'price_usd' => 5,
                'price_gbp' => 4,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Gold',
                'description' => 'High-value recharge card with weekly recurring points.',
                'initial_points' => 250,
                'recurring_points' => 25,
                'recurring_interval' => 'week',
                'recurring_interval_days' => 7,
                'default_expires_in_days' => 90,
                'is_nonstop' => false,
                'price_egp' => 500,
                'price_usd' => 10,
                'price_gbp' => 8,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);

        DB::table('reward_settings')->insert([
            'key' => 'points_per_usd',
            'value' => json_encode(['points' => 100]),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('reward_settings');
        Schema::dropIfExists('user_point_transactions');
        Schema::dropIfExists('recharge_cards');
        Schema::dropIfExists('recharge_card_batches');
        Schema::dropIfExists('card_tiers');

        Schema::table('orders', function (Blueprint $table) {
            foreach (['points_discount_usd', 'points_used'] as $column) {
                if (Schema::hasColumn('orders', $column)) {
                    $table->dropColumn($column);
                }
            }
        });

        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'points_balance')) {
                $table->dropColumn('points_balance');
            }
        });
    }
};
