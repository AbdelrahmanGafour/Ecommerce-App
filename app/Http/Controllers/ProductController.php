<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(){
        $products = Product::all();
        // dd($products);
        return view('front.products',['products'=>$products]);
    }

    public function show($id){
        $product = Product::findOrFail($id);
        $products = Product::inRandomOrder()->take(3)->get();
        return view('front.products.show',['product'=>$product, 'products'=>$products]);
    }
}
