<?php

namespace App\Http\Controllers;

use App\Services\ProductFetchService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class StorefrontController extends Controller
{
    //
    public function render()
    {
        $deliveryMan = new ProductFetchService;
        $storefrontItems = $deliveryMan->fetchRandom(4);
        $storefrontDetails = $storefrontItems['details'];
        $storefrontThumbs = $storefrontItems['thumb'];

        //Log::debug(['items' => ['details' => $storefrontDetails, 'thumbs' => $storefrontThumbs]]);
        return view('dashboard', ['items' => ['details' => $storefrontDetails, 'thumbs' => $storefrontThumbs]]);
    }
}
