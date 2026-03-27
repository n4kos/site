@extends('layouts.app')

@section('content')
 <div id="carouselExampleCaptions" class="carousel slide">
  <div class="carousel-indicators">
    <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
    <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="1" aria-label="Slide 2"></button>
    <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="2" aria-label="Slide 3"></button>
  </div>
  <div class="carousel-inner">
    <div class="carousel-item active">
      <img src="public/img/1.jpg" class="d-block w-100" alt="...">
      <div class="carousel-caption d-none d-md-block">
        <h5>First slide label</h5>
        <p>Some representative placeholder content for the first slide.</p>
      </div>
    </div>
    <div class="carousel-item">
      <img src="public/img/2.jpg" class="d-block w-100" alt="...">
      <div class="carousel-caption d-none d-md-block">
        <h5>Second slide label</h5>
        <p>Some representative placeholder content for the second slide.</p>
      </div>
    </div>
    <div class="carousel-item">
      <img src="public/img/3.jpg" class="d-block w-100" alt="...">
      <div class="carousel-caption d-none d-md-block">
        <h5>Third slide label</h5>
        <p>Some representative placeholder content for the third slide.</p>
      </div>
    </div>
  </div>
  <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Previous</span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Next</span>
  </button>
</div>

<h1>NEW DROPS</h1>

</div>
  <p class="card-text" style="margin-left: 100px;">Some quick example text to build on the card title and  of the card’s content.</p>
</div>

<div class="container-slider">
  <div class="row g-4">
    <div class="col-md-4">
      <div class="card h-100">
        <div id="productCarousel1" class="carousel slide" data-bs-ride="carousel">
          <div class="carousel-inner" style="height: 400px">
            <div class="carousel-item active">
              <img src="public/img/s1.jpg" class="d-block w-100 card-img-top" alt="Товар 1" style="height: 450px; object-fit: cover;">
            </div>
            <div class="carousel-item">
              <img src="public/img/02.jpg" class="d-block w-100 card-img-top" alt="Товар 1" style="height: 450px; object-fit: cover;">
            </div>
            <div class="carousel-item active">
              <img src="public/img/01.jpg" class="d-block w-100 card-img-top" alt="Товар 1" style="height: 450px; object-fit: cover;">
            </div>
          </div>
          <button class="carousel-control-prev" type="button" data-bs-target="#productCarousel1" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
          </button>
          <button class="carousel-control-next" type="button" data-bs-target="#productCarousel1" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
          </button>
        </div>
        <div class="card-body">
          <h5 class="card-title">Teen Spirit</h5>
          <p class="card-text">SMALL GEMINI BAG</p>
          <p class="card-text"><small class="text-muted">9 990 ₽</small></p>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card h-100">
        <div id="productCarousel2" class="carousel slide" data-bs-ride="carousel">
          <div class="carousel-inner" style="height: 400px">
            <div class="carousel-item active">
              <img src="public/img/s2.jpg" class="d-block w-100 card-img-top" alt="Товар 2" style="height: 450px; object-fit: cover;">
            </div>
            <div class="carousel-item">
              <img src="public/img/03.jpg" class="d-block w-100 card-img-top" alt="Товар 2" style="height: 450px; object-fit: cover;">
            </div>
            <div class="carousel-item active">
              <img src="public/img/04.jpg" class="d-block w-100 card-img-top" alt="Товар 2" style="height: 450px; object-fit: cover;">
            </div>
          </div>
          <button class="carousel-control-prev" type="button" data-bs-target="#productCarousel2" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
          </button>
          <button class="carousel-control-next" type="button" data-bs-target="#productCarousel2" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
          </button>
        </div>
        <div class="card-body">
          <h5 class="card-title">Teen Spirit</h5>
          <p class="card-text">CREEP SNEAKERS</p>
          <p class="card-text"><small class="text-muted">58 890 ₽</small></p>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card h-100">
        <div id="productCarousel3" class="carousel slide" data-bs-ride="carousel">
          <div class="carousel-inner" style="height: 400px">
            <div class="carousel-item active">
              <img src="public/img/s3.jpg" class="d-block w-100 card-img-top" alt="Товар 3" style="height: 450px; object-fit: cover;">
            </div>
            <div class="carousel-item">
              <img src="public/img/06.jpg" class="d-block w-100 card-img-top" alt="Товар 3" style="height: 450px; object-fit: cover;">
            </div>
            <div class="carousel-item active">
              <img src="public/img/05.jpg" class="d-block w-100 card-img-top" alt="Товар 3" style="height: 450px; object-fit: cover;">
            </div>
          </div>
          <button class="carousel-control-prev" type="button" data-bs-target="#productCarousel3" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
          </button>
          <button class="carousel-control-next" type="button" data-bs-target="#productCarousel3" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
          </button>
        </div>
        <div class="card-body">
          <h5 class="card-title">Teen Spirit</h5>
          <p class="card-text">GIMP HOODIE</p>
          <p class="card-text"><small class="text-muted">34 490 ₽</small></p>
        </div>
      </div>
    </div>
  </div>

@endsection