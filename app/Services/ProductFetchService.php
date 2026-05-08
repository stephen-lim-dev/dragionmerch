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
        $details = Product::inRandomOrder()->with('seller:id,name')->limit($itemCount)->get();


        $arrayDetails = $details->toArray();
        $thumb = [];
        foreach ($details as $item) {
            $thumb[] = $item->getFirstMediaUrl();
        }
        Log::debug($details);
        return [
            'details' => $arrayDetails,
            'thumb' => $thumb
        ];
    }
}
