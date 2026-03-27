<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class KatalogController extends Controller
{
    /**
     * Show the "About us" page.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    
    // public function katalog()
    // {
    //     return view('katalog');
    // }

    public function katalog()
    {
        $products = \App\Models\Product::all(); // Проверьте, что переменная называется $products
        
        // ВАЖНО: имя в кавычках должно совпадать с именем переменной
        return view('katalog', compact('products')); 
    }
    // public function show($id)
    // {
    //     $product = \App\Models\Product::findOrFail($id);
    //     return view('product-details', compact('product')); // файл resources/views/product-details.blade.php
    // }
}

