<?php

namespace Tests\Feature;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class SupplierProfileRoutingTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->createProfileSchema();
    }

    protected function tearDown(): void
    {
        Schema::dropIfExists('products');
        Schema::dropIfExists('factories');
        Schema::dropIfExists('sellers');
        parent::tearDown();
    }

    public function test_factory_profile_route_shows_the_factory_selected_by_its_id(): void
    {
        DB::table('factories')->insert([
            ['name' => 'Delta Metalworks', 'is_active' => true, 'is_verified' => false, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Nile Home Textiles', 'is_active' => true, 'is_verified' => true, 'created_at' => now(), 'updated_at' => now()],
        ]);
        $factoryId = DB::table('factories')->where('name', 'Nile Home Textiles')->value('id');

        $this->get("/factories/{$factoryId}")
            ->assertOk()
            ->assertSee('Nile Home Textiles')
            ->assertSee('data-supplier-record-id="' . $factoryId . '"', false)
            ->assertSee('Verified supplier');
    }

    public function test_store_profile_keeps_the_selected_seller_record_behind_the_public_brand(): void
    {
        DB::table('sellers')->insert([
            ['name' => 'Northstar Trading', 'is_active' => true, 'is_verified' => false, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Harbor Supply Co', 'is_active' => true, 'is_verified' => false, 'created_at' => now(), 'updated_at' => now()],
        ]);
        $sellerId = DB::table('sellers')->where('name', 'Harbor Supply Co')->value('id');

        $this->get("/stores/{$sellerId}")
            ->assertOk()
            ->assertSee('TradyB Store')
            ->assertSee('data-supplier-record-id="' . $sellerId . '"', false)
            ->assertDontSee('Harbor Supply Co')
            ->assertDontSee('Verified supplier');
    }

    private function createProfileSchema(): void
    {
        Schema::dropIfExists('products');
        Schema::dropIfExists('factories');
        Schema::dropIfExists('sellers');

        foreach (['factories', 'sellers'] as $table) {
            Schema::create($table, function (Blueprint $blueprint) {
                $blueprint->id();
                $blueprint->string('name');
                $blueprint->boolean('is_active')->default(true);
                $blueprint->boolean('is_verified')->default(false);
                $blueprint->string('logo')->nullable();
                $blueprint->text('address')->nullable();
                $blueprint->text('description')->nullable();
                $blueprint->timestamps();
            });
        }

        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('factory_id')->nullable();
            $table->unsignedBigInteger('seller_id')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }
}
