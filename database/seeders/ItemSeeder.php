<?php

namespace Database\Seeders;

use App\Models\Item;
use Illuminate\Database\Seeder;

class ItemSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['name' => 'Notebook', 'price' => 3.50, 'stock' => 50],
            ['name' => 'Pen', 'price' => 1.25, 'stock' => 200],
            ['name' => 'Backpack', 'price' => 25.00, 'stock' => 15],
            ['name' => 'Eraser', 'price' => 0.75, 'stock' => 100],
            ['name' => 'Ruler', 'price' => 1.50, 'stock' => 80],
            ['name' => 'Stapler', 'price' => 6.00, 'stock' => 30],
        ];

        foreach ($items as $item) {
            Item::create($item);
        }
    }
}