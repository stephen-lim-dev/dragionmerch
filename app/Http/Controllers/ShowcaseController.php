<?php

namespace App\Http\Controllers;

use App\Services\ProductFetchService;
use Illuminate\Http\Request;

class ShowcaseController extends Controller
{
    public function render(int $product_id)
    {
        $deliveryMan = new ProductFetchService();
        $product = $deliveryMan->fetchOne($product_id);
        return view('show-product', ['product' => $product]);
    }
}
