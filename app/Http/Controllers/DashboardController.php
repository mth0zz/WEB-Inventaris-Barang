<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Store;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Count total products from database
        $productCount = Product::count();
        
        // Count total stores from database
        $storeCount = Store::count();
        
        // Count products with stock > 0 (active stock)
        $stockCount = Product::where('stock', '>', 0)->count();
        
        return view('dashboard', compact('productCount', 'storeCount', 'stockCount'));
    }
}
