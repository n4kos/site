@extends('layouts.app') {{-- Или ваш основной шаблон --}}

@section('content')
<div class="container">
    <h1>Каталог товаров</h1>
    <div class="row">
        @foreach($products as $product)
            <div class="col-md-4 mb-4">
                <div class="card">
                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->title }}" class="w-20 h-20 object-cover">
                    
                    <div class="card-body">
                        <h5>{{ $product->title }}</h5>
                        <p>{{ $product->price }} руб.</p>
                        <a href="{{ route('products.show', $product->id) }}" class="btn btn-primary">Посмотреть</a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection 