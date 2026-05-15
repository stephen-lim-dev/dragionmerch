<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use App\Services\ProductFetchService;

class StoreProperController extends Controller
{
    //
    public function render()
    {
        $deliveryMan = new ProductFetchService;
        $storeItems = $deliveryMan->fetchAll();
        $storeDetails = $storeItems['details'];
        $storeThumbs = $storeItems['thumb'];
        $categories = Category::all();

        return view('store-proper', ['items' => [
            'details' => $storeDetails,
            'thumbs' => $storeThumbs,
            'categories' => $categories
        ]]);
    }
}
