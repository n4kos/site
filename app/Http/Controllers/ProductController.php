<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index() {
        $products = Product::all();
        return view('admin.products.index', compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.products.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
  public function store(Request $request)
{
    // 1. Валидация
    $data = $request->validate([
        'title' => 'required|max:255',
        'price' => 'required|numeric',
        'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', 
    ]);

    // 2. Логика прямого сохранения файла
    if ($request->hasFile('image')) {
        $file = $request->file('image');
        // Генерируем уникальное имя файла
        $fileName = time() . '_' . $file->getClientOriginalName();
        
        // Копируем файл ПРЯМО в public/storage/products
        // Если папки нет, Laravel попробует её создать сам через move
        $file->move(public_path('storage/products'), $fileName);
        
        // Записываем в базу путь, который потом подставится в asset()
        $data['image'] = 'products/' . $fileName;
    }

    // 3. Создание записи в базе
    Product::create($data);

    return redirect()->back()->with('success', 'Товар добавлен, картинка на месте!');
}

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Product  $product
     * @return \Illuminate\Http\Response
     */
    public function show(Product $product)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Product  $product
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $product = Product::findOrFail($id); // Находим или выдаем 404
        return view('admin.products.edit', compact('product'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Product  $product
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        // Валидация — копия из store, это нормально для студента
        $data = $request->validate([
            'title' => 'required|max:255',
            'price' => 'required|numeric|min:0',
        ]);

        $product = Product::findOrFail($id);
        $product->update($data);

        return redirect()->route('admin.products.index')->with('success', 'Товар успешно обновлен!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Product  $product
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $product->delete();

        return redirect()->route('admin.products.index')->with('success', 'Товар удален');
    }


    
}




