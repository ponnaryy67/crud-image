<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('products')->insert([
            [
                'name' => 'Laptop Dell',
                'price' => 899.99,
                'qty' => 10,
                'image' => 'laptop.jpg',
                'description' => 'Dell laptop with high performance.',
            ],
            [
                'name' => 'iPhone 15',
                'price' => 999.99,
                'qty' => 15,
                'image' => 'iphone15.jpg',
                'description' => 'Apple iPhone 15 smartphone.',
            ],
            [
                'name' => 'Samsung Galaxy S24',
                'price' => 850.00,
                'qty' => 20,
                'image' => 'samsung-s24.jpg',
                'description' => 'Samsung Galaxy S24 smartphone.',
            ],
            [
                'name' => 'Wireless Mouse',
                'price' => 25.50,
                'qty' => 50,
                'image' => 'mouse.jpg',
                'description' => 'Wireless mouse for computer.',
            ],
            [
                'name' => 'Mechanical Keyboard',
                'price' => 75.00,
                'qty' => 30,
                'image' => 'keyboard.jpg',
                'description' => 'RGB mechanical gaming keyboard.',
            ],
            [
                'name' => 'Monitor Samsung',
                'price' => 250.00,
                'qty' => 12,
                'image' => 'monitor.jpg',
                'description' => 'Samsung Full HD computer monitor.',
            ],
            [
                'name' => 'Headphones',
                'price' => 49.99,
                'qty' => 40,
                'image' => 'headphones.jpg',
                'description' => 'High quality wireless headphones.',
            ],
            [
                'name' => 'USB Flash Drive',
                'price' => 15.00,
                'qty' => 100,
                'image' => 'usb.jpg',
                'description' => '64GB USB flash drive.',
            ],
            [
                'name' => 'Bluetooth Speaker',
                'price' => 39.99,
                'qty' => 25,
                'image' => 'speaker.jpg',
                'description' => 'Portable Bluetooth speaker.',
            ],
            [
                'name' => 'Tablet Samsung',
                'price' => 399.00,
                'qty' => 8,
                'image' => 'tablet.jpg',
                'description' => 'Samsung tablet for work and entertainment.',
            ],
        ]);
    }
}


