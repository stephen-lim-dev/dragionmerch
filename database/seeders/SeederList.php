<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\Order;
use App\Models\Address;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SeederList extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        [
            Category::create(['c_name' => 'Clothing', 'c_description' => 'Clothes and such.']),
            Category::create(['c_name' => 'Food', 'c_description' => 'Foods and such.']),
            Category::create(['c_name' => 'Beverage', 'c_description' => 'Drinks and such.']),
            Category::create(['c_name' => 'Electronics', 'c_description' => 'Computers and such.'])
        ];

        $shirtCategory = Category::all();
        $bananaProduct = Product::factory(10)->create();
        // $seeleOrders = Order::factory(10)->create();
        $natlanAddress = Address::factory(10)->create();

        $count = 1;
        $filePath = base_path('images/');
        foreach ($bananaProduct as $product) {
            $randomCat = $shirtCategory->random(1)->pluck('id');
            $product->categories()->attach($randomCat);
            $product->addMedia($filePath . $count++ . '.jpg')->preservingOriginal()->toMediaCollection();
        }

        // foreach ($seeleOrders as $order) {
        //     $product = $bananaProduct->random();
        //     $order->products()->attach($product->id, [
        //         'qty' => rand(1, 3),
        //         'price_at_purchase' => $product->base_price
        //     ]);
        // }
    }
}
