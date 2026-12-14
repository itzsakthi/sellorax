<?php

namespace App\Http\Controllers;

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

            // Refurbished products from BUY PRODUCTS (second_hand_products)
            $refurbishedProducts = SecondHandProduct::where('status', 'active')
                ->latest()
                ->take(4)
                ->get();
        } catch (\Exception $e) {
            $scrapProducts = collect();
            $refurbishedProducts = collect();
        }

        return view('pages.home', compact('scrapProducts', 'refurbishedProducts'));
    }
}
