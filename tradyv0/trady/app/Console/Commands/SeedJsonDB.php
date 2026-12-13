<?php

namespace App\Console\Commands;

use App\Services\JsonDB;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

class SeedJsonDB extends Command
{
    protected $signature = 'db:seed-json';
    protected $description = 'Seed the JSON database with initial data';

    protected JsonDB $db;

    public function __construct(JsonDB $db)
    {
        parent::__construct();
        $this->db = $db;
    }

    public function handle(): int
    {
        $this->info('Seeding JSON database...');

        $this->seedUsers();
        $this->seedCategories();
        $this->seedFactories();
        $this->seedSellers();
        $this->seedProducts();

        $this->info('Database seeded successfully!');
        return Command::SUCCESS;
    }

    protected function seedUsers(): void
    {
        $users = $this->db->read('users');
        if (!empty($users)) {
            $this->warn('Users already exist, skipping...');
            return;
        }

        $data = [
            [
                'id' => Str::uuid()->toString(),
                'name' => 'Admin',
                'email' => 'admin@Trady.com',
                'password' => password_hash('password', PASSWORD_DEFAULT),
                'role' => 'admin',
                'phone' => null,
                'address' => null,
                'avatar' => null,
                'is_active' => true,
            ],
            [
                'id' => Str::uuid()->toString(),
                'name' => 'Customer',
                'email' => 'customer@Trady.com',
                'password' => password_hash('password', PASSWORD_DEFAULT),
                'role' => 'customer',
                'phone' => null,
                'address' => null,
                'avatar' => null,
                'is_active' => true,
            ],
        ];

        $indexed = [];
        foreach ($data as $user) {
            $indexed[$user['id']] = array_merge($user, [
                'created_at' => now()->toISOString(),
                'updated_at' => now()->toISOString(),
            ]);
        }

        $this->db->write('users', $indexed);
        $this->info('Seeded 2 users');
    }

    protected function seedCategories(): void
    {
        $categories = $this->db->read('categories');
        if (!empty($categories)) {
            $this->warn('Categories already exist, skipping...');
            return;
        }

        $data = [
            ['name' => 'Electronics', 'slug' => 'electronics', 'icon' => 'cpu', 'description' => 'Electronic devices and accessories'],
            ['name' => 'Fashion', 'slug' => 'fashion', 'icon' => 'shirt', 'description' => 'Clothing and fashion items'],
            ['name' => 'Home & Garden', 'slug' => 'home-garden', 'icon' => 'home', 'description' => 'Home and garden products'],
            ['name' => 'Sports', 'slug' => 'sports', 'icon' => 'dumbbell', 'description' => 'Sports and fitness equipment'],
            ['name' => 'Books', 'slug' => 'books', 'icon' => 'book-open', 'description' => 'Books and publications'],
        ];

        $indexed = [];
        foreach ($data as $cat) {
            $id = Str::uuid()->toString();
            $indexed[$id] = array_merge($cat, [
                'id' => $id,
                'parent_id' => null,
                'is_active' => true,
                'sort_order' => 0,
                'created_at' => now()->toISOString(),
                'updated_at' => now()->toISOString(),
            ]);
        }

        $this->db->write('categories', $indexed);
        $this->info('Seeded ' . count($data) . ' categories');
    }

    protected function seedFactories(): void
    {
        $factories = $this->db->read('factories');
        if (!empty($factories)) {
            $this->warn('Factories already exist, skipping...');
            return;
        }

        $data = [
            [
                'name' => 'Tech Factory',
                'email' => 'factory@tech.com',
                'phone' => '+1234567890',
                'online_payment' => '+1234567890',
                'address' => '123 Tech Street',
                'logo' => null,
                'description' => 'High-quality electronics manufacturer',
                'is_verified' => true,
                'cut_percentage' => 15.00,
                'bank_name' => null,
                'bank_account' => null,
                'bank_iban' => null,
            ],
        ];

        $indexed = [];
        foreach ($data as $factory) {
            $id = Str::uuid()->toString();
            $indexed[$id] = array_merge($factory, [
                'id' => $id,
                'is_active' => true,
                'created_at' => now()->toISOString(),
                'updated_at' => now()->toISOString(),
            ]);
        }

        $this->db->write('factories', $indexed);
        $this->info('Seeded ' . count($data) . ' factories');
    }

    protected function seedSellers(): void
    {
        $sellers = $this->db->read('sellers');
        if (!empty($sellers)) {
            $this->warn('Sellers already exist, skipping...');
            return;
        }

        $data = [
            [
                'name' => 'Global Supplies',
                'email' => 'contact@globalsupplies.com',
                'phone' => '+0987654321',
                'online_payments' => '+0987654321',
                'address' => '456 Supply Ave',
                'logo' => null,
                'description' => 'Reliable global seller',
                'is_verified' => true,
                'cut_percentage' => 10.00,
                'bank_name' => null,
                'bank_account' => null,
                'bank_iban' => null,
            ],
        ];

        $indexed = [];
        foreach ($data as $seller) {
            $id = Str::uuid()->toString();
            $indexed[$id] = array_merge($seller, [
                'id' => $id,
                'is_active' => true,
                'created_at' => now()->toISOString(),
                'updated_at' => now()->toISOString(),
            ]);
        }

        $this->db->write('sellers', $indexed);
        $this->info('Seeded ' . count($data) . ' sellers');
    }

    protected function seedProducts(): void
    {
        $products = $this->db->read('products');
        if (!empty($products)) {
            $this->warn('Products already exist, skipping...');
            return;
        }

        $categories = $this->db->read('categories');
        $sellers = $this->db->read('sellers');
        $catIds = array_keys($categories);
        $sellerIds = array_keys($sellers);

        $data = [
            [
                'name' => 'Wireless Headphones',
                'slug' => 'wireless-headphones',
                'description' => 'High-quality wireless headphones with noise cancellation.',
                'price' => 99.99,
                'factory_price' => 49.99,
                'seller_price' => 74.99,
                'stock' => 100,
                'sku' => 'WH-001',
                'category_id' => $catIds[0] ?? null,
                'seller_id' => $sellerIds[0] ?? null,
                'image' => 'https://placehold.co/300x300/f6416c/fff?text=Headphones',
                'images' => null,
                'price_type' => 'both',
                'is_featured' => true,
                'is_bestseller' => true,
                'is_active' => true,
                'view_count' => 0,
            ],
            [
                'name' => 'Smart Watch',
                'slug' => 'smart-watch',
                'description' => 'Feature-rich smart watch with health tracking.',
                'price' => 199.99,
                'factory_price' => 89.99,
                'seller_price' => 149.99,
                'stock' => 50,
                'sku' => 'SW-001',
                'category_id' => $catIds[0] ?? null,
                'seller_id' => $sellerIds[0] ?? null,
                'image' => 'https://placehold.co/300x300/4285f4/fff?text=SmartWatch',
                'images' => null,
                'price_type' => 'both',
                'is_featured' => true,
                'is_bestseller' => false,
                'is_active' => true,
                'view_count' => 0,
            ],
            [
                'name' => 'Running Shoes',
                'slug' => 'running-shoes',
                'description' => 'Comfortable running shoes for all terrains.',
                'price' => 79.99,
                'factory_price' => 34.99,
                'seller_price' => 59.99,
                'stock' => 200,
                'sku' => 'RS-001',
                'category_id' => $catIds[3] ?? null,
                'seller_id' => $sellerIds[0] ?? null,
                'image' => 'https://placehold.co/300x300/22c55e/fff?text=Shoes',
                'images' => null,
                'price_type' => 'both',
                'is_featured' => false,
                'is_bestseller' => true,
                'is_active' => true,
                'view_count' => 0,
            ],
        ];

        $indexed = [];
        foreach ($data as $prod) {
            $id = Str::uuid()->toString();
            $indexed[$id] = array_merge($prod, [
                'id' => $id,
                'created_at' => now()->toISOString(),
                'updated_at' => now()->toISOString(),
            ]);
        }

        $this->db->write('products', $indexed);
        $this->info('Seeded ' . count($data) . ' products');
    }
}
