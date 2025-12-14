<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DefaultSeeder extends Seeder
{
    public function run()
    {
        // Create default admin user
        $this->db->table('users')->insert([
            'username'      => 'admin',
            'email'         => 'admin@pos.local',
            'password_hash' => password_hash('admin123', PASSWORD_DEFAULT),
            'full_name'     => 'Administrator',
            'role'          => 'admin',
            'status'        => 'active',
            'created_at'    => date('Y-m-d H:i:s'),
            'updated_at'    => date('Y-m-d H:i:s'),
        ]);

        // Create default cashier
        $this->db->table('users')->insert([
            'username'      => 'cashier',
            'email'         => 'cashier@pos.local',
            'password_hash' => password_hash('cashier123', PASSWORD_DEFAULT),
            'full_name'     => 'Default Cashier',
            'role'          => 'cashier',
            'status'        => 'active',
            'created_at'    => date('Y-m-d H:i:s'),
            'updated_at'    => date('Y-m-d H:i:s'),
        ]);

        // Create default categories
        $categories = [
            ['category_name' => 'Food & Beverages', 'description' => 'Food and drink items'],
            ['category_name' => 'Electronics', 'description' => 'Electronic devices and accessories'],
            ['category_name' => 'Train Tickets', 'description' => 'Train ticket products'],
            ['category_name' => 'Merchandise', 'description' => 'General merchandise'],
        ];

        foreach ($categories as $category) {
            $category['created_at'] = date('Y-m-d H:i:s');
            $category['updated_at'] = date('Y-m-d H:i:s');
            $this->db->table('categories')->insert($category);
        }

        // Create sample trains
        $trains = [
            ['train_name' => 'Express Jakarta', 'train_number' => 'EXP-001', 'capacity' => 200, 'description' => 'Express train to Jakarta'],
            ['train_name' => 'Argo Bromo', 'train_number' => 'ARG-001', 'capacity' => 300, 'description' => 'Luxury train service'],
            ['train_name' => 'Taksaka', 'train_number' => 'TAK-001', 'capacity' => 250, 'description' => 'Business class train'],
        ];

        foreach ($trains as $train) {
            $train['status'] = 'active';
            $train['created_at'] = date('Y-m-d H:i:s');
            $train['updated_at'] = date('Y-m-d H:i:s');
            $this->db->table('trains')->insert($train);
        }

        // Create sample routes
        $routes = [
            ['route_name' => 'Jakarta - Surabaya', 'origin' => 'Jakarta', 'destination' => 'Surabaya', 'distance_km' => 780],
            ['route_name' => 'Jakarta - Bandung', 'origin' => 'Jakarta', 'destination' => 'Bandung', 'distance_km' => 150],
            ['route_name' => 'Surabaya - Malang', 'origin' => 'Surabaya', 'destination' => 'Malang', 'distance_km' => 90],
        ];

        foreach ($routes as $route) {
            $route['status'] = 'active';
            $route['created_at'] = date('Y-m-d H:i:s');
            $route['updated_at'] = date('Y-m-d H:i:s');
            $this->db->table('routes')->insert($route);
        }

        // Create sample products
        $products = [
            ['name' => 'Mineral Water 500ml', 'description' => 'Fresh mineral water', 'sku' => 'BEV-001', 'price' => 5000, 'stock_quantity' => 100, 'category_id' => 1],
            ['name' => 'Instant Noodles', 'description' => 'Hot instant noodles', 'sku' => 'FOOD-001', 'price' => 15000, 'stock_quantity' => 50, 'category_id' => 1],
            ['name' => 'USB Cable', 'description' => 'USB Type-C cable', 'sku' => 'ELEC-001', 'price' => 35000, 'stock_quantity' => 30, 'category_id' => 2],
        ];

        foreach ($products as $product) {
            $product['status'] = 'active';
            $product['created_at'] = date('Y-m-d H:i:s');
            $product['updated_at'] = date('Y-m-d H:i:s');
            $this->db->table('products')->insert($product);
        }
    }
}
