<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class PublicProductController extends Controller
{
    public function index()
    {
        // Берем все товары из базы
        $products = Product::all();
        
        // Отправляем их в файл resources/views/welcome.blade.php (или любой другой)
        return view('welcome', compact('products'));
    }
}
