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
        $shirtCategory = Category::factory(10)->create();
        $bananaProduct = Product::factory(10)->create();
        // $seeleOrders = Order::factory(10)->create();
        $natlanAddress = Address::factory(10)->create();

        $count = 1;
        $filePath = base_path('images/');
        foreach ($bananaProduct as $product) {
            $randomCat = $shirtCategory->random(rand(1, 3))->pluck('id');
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
