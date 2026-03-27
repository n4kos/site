@extends('layouts.admin')

@section('content')
<h1>Редактирование: {{ $product->title }}</h1>

<div class="card p-4">
    <form action="{{ route('admin.products.update', $product->id) }}" method="POST">
        @csrf
        @method('PUT') <div class="mb-3">
            <label class="form-label">Название товара</label>
            <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" 
                   value="{{ old('title', $product->title) }}">
            @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Цена</label>
            <input type="number" step="0.01" name="price" class="form-control @error('price') is-invalid @enderror" 
                   value="{{ old('price', $product->price) }}">
            @error('price') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mt-4">
            <button type="submit" class="btn btn-primary">Обновить данные</button>
            <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary">Отмена</a>
        </div>
    </form>
</div>

@endsection