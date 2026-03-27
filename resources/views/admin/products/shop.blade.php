@section('content')
<div class="container">
    <h1 class="my-4">Каталог одежды</h1>
    
    <div class="row">
        @foreach($products as $product)
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <img src="{{ asset('storage/' . $product->image_path) }}" class="card-img-top" alt="{{ $product->title }}">
                    
                    <div class="card-body">
                        <h5 class="card-title">{{ $product->title }}</h5>
                        <p class="card-text">{{ $product->price }} руб.</p>
                        <a href="#" class="btn btn-success">Купить</a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection