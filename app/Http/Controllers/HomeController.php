<?php

namespace App\Http\Controllers;

use App\Models\ClearanceProduct;
use App\Models\Product;
use App\Models\SecondHandProduct;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        try {
            // Sell Scrap products from SELL PRODUCTS
            $scrapProducts = Product::with(['category', 'subCategory', 'attribute', 'brand'])
                ->where('status', 'active')
                ->latest()
                ->take(8)
                ->get();

            // Refurbished + Clearance Stock products from BUY PRODUCTS
            $secondHand = SecondHandProduct::where('status', 'active')
                ->latest()
                ->take(4)
                ->get()
                ->map(function ($item) {
                    $item->buy_type = 'second_hand';
                    return $item;
                });

            $clearance = ClearanceProduct::where('status', 'active')
                ->latest()
                ->take(4)
                ->get()
                ->map(function ($item) {
                    $item->buy_type = 'clearance';
                    return $item;
                });

            $refurbishedProducts = $secondHand->concat($clearance)->take(8);
        } catch (\Exception $e) {
            $scrapProducts = collect();
            $refurbishedProducts = collect();
        }

        return view('pages.home', compact('scrapProducts', 'refurbishedProducts'));
    }
}
