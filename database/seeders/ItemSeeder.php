<?php

namespace Database\Seeders;

use App\Models\Item;
use Illuminate\Database\Seeder;

class ItemSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'category_id' => 1,
                'name' => 'Laptop ASUS ROG',
                'price' => 15000000,
                'quantity' => 10,
                'image' => null,
            ],
            [
                'category_id' => 1,
                'name' => 'Mouse Wireless Logitech',
                'price' => 250000,
                'quantity' => 50,
                'image' => null,
            ],
            [
                'category_id' => 2,
                'name' => 'Kaos Polos Cotton Combed',
                'price' => 50000,
                'quantity' => 100,
                'image' => null,
            ],
            [
                'category_id' => 2,
                'name' => 'Kemeja Flannel',
                'price' => 150000,
                'quantity' => 30,
                'image' => null,
            ],
            [
                'category_id' => 3,
                'name' => 'Biskuit Roma Kelapa',
                'price' => 12000,
                'quantity' => 200,
                'image' => null,
            ],
            [
                'category_id' => 4,
                'name' => 'Air Mineral Aqua 600ml',
                'price' => 3500,
                'quantity' => 500,
                'image' => null,
            ],
            [
                'category_id' => 5,
                'name' => 'Buku Tulis Sinar Dunia',
                'price' => 35000,
                'quantity' => 150,
                'image' => null,
            ],
            [
                'category_id' => 1,
                'name' => 'Keyboard Mechanical RGB',
                'price' => 450000,
                'quantity' => 20,
                'image' => null,
            ],
            [
                'category_id' => 1,
                'name' => 'Monitor IPS 24 Inch',
                'price' => 2100000,
                'quantity' => 15,
                'image' => null,
            ],
            [
                'category_id' => 2,
                'name' => 'Celana Jeans Denim Slim Fit',
                'price' => 250000,
                'quantity' => 40,
                'image' => null,
            ],
            [
                'category_id' => 2,
                'name' => 'Jaket Hoodie Hitam',
                'price' => 180000,
                'quantity' => 25,
                'image' => null,
            ],
            [
                'category_id' => 3,
                'name' => 'Cokelat SilverQueen 62g',
                'price' => 15000,
                'quantity' => 100,
                'image' => null,
            ],
            [
                'category_id' => 4,
                'name' => 'Kopi Kenangan Mantan Botol',
                'price' => 9000,
                'quantity' => 80,
                'image' => null,
            ],
            [
                'category_id' => 5,
                'name' => 'Pulpen Hitam Faster (1 Pack)',
                'price' => 25000,
                'quantity' => 60,
                'image' => null,
            ],
            [
                'category_id' => 5,
                'name' => 'Tas Ransel Laptop Eiger',
                'price' => 400000,
                'quantity' => 10,
                'image' => null,
            ],
        ];

        foreach ($items as $item) {
            Item::create($item);
        }
    }
}
