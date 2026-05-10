<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Facades\Log;

class ProductFetchService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function fetchRandom(int $itemCount)
    {
        $productModel = Product::inRandomOrder()->with('seller:id,name')->limit($itemCount)->get();

        $arrayDetails = $productModel->toArray();
        $thumb = [];
        foreach ($productModel as $item) {
            $thumb[] = $item->getFirstMediaUrl();
        }
        // Log::debug($details);
        return [
            'details' => $arrayDetails,
            'thumb' => $thumb
        ];
    }

    public function fetchAll()
    {
        $productModel = Product::with('seller:id,name')->with('categories:c_name')->get();

        $arrayDetails = $productModel->toArray();
        $thumb = [];
        foreach ($productModel as $item) {
            $thumb[] = $item->getFirstMediaUrl();
        }
        // Log::debug($details);
        return [
            'details' => $arrayDetails,
            'thumb' => $thumb
        ];
    }

    public function fetchOne(int $productId)
    {
        $productModel = Product::with('seller:id,name')->with('categories:c_name')->findOrFail($productId);
        $productData = $productModel->toArray();
        $productData['image_url'] = $productModel->getFirstMediaUrl();

        return $productData;
    }
}
