<?php

namespace App\Http\Controllers;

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

        return view('store-proper', ['items' => [
            'details' => $storeDetails,
            'thumbs' => $storeThumbs
        ]]);
    }
}
