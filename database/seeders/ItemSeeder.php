<?php

namespace Database\Seeders;

use App\Models\Item;
use Illuminate\Database\Seeder;

class ItemSeeder extends Seeder
{
    public function run(): void
    {
        Item::create(['name' => 'Notebook', 'price' => 2.5, 'stock' => 120]);
        Item::create(['name' => 'Pen', 'price' => 0.75, 'stock' => 500]);
        Item::create(['name' => 'Backpack', 'price' => 24.9, 'stock' => 35]);
        Item::create(['name' => 'Water bottle', 'price' => 8, 'stock' => 80]);
        Item::create(['name' => 'Desk lamp', 'price' => 15.25, 'stock' => 20]);
    }
}
