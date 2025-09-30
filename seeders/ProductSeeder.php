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
                'name'        => 'Laptop ASUS ROG',
                'description' => 'Laptop gaming dengan spesifikasi tinggi.',
                'price'       => 25000000,
                'stock'       => 10,
            ],
            [
                'name'        => 'Keyboard Mechanical',
                'description' => 'Keyboard RGB untuk gaming dan mengetik.',
                'price'       => 750000,
                'stock'       => 50,
            ],
            [
                'name'        => 'Mouse Wireless Logitech',
                'description' => 'Mouse wireless dengan sensor presisi tinggi.',
                'price'       => 350000,
                'stock'       => 40,
            ],
            [
                'name'        => 'Monitor 27 Inch',
                'description' => 'Monitor full HD 144Hz untuk gaming.',
                'price'       => 3000000,
                'stock'       => 15,
            ],
            [
                'name'        => 'Headset Gaming HyperX',
                'description' => 'Headset dengan suara jernih dan bass mantap.',
                'price'       => 1200000,
                'stock'       => 25,
            ],
        ]);
    }
}
