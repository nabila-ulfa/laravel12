<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        return view('products.index');
    }

    public function apiData()
    {
        $products = Product::latest()->get();
        return response()->json($products);
    }
}