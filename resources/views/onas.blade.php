@extends('layouts.app')

@section('content')

  <div class="card mb-3" style="max-width: 1000px; margin-left: 335px; border: none;">
    <div class="row g-0">
      <div class="col-md-4">
        <img src="public/img/главная.jpg" class="img-fluid rounded-start" alt="...">
      </div>
      <div class="col-md-8">
        <div class="card-body">
          <h5 class="card-title" style="font-family: gothic; font-size: 2em;">about the brand</h5>
          <p class="card-text">This is a wider card with supporting text below as a natural lead-in to additional content. This content is a little bit longer.</p>
        </div>
      </div>
      <div class="content-section">
  <div class="container1">
    
    <div class="column">
      <div class="image-wrapper">
        <img src="public/img/г1.jpg" alt="Texture">
      </div>
      <h2 class="title">LOVE IS TEEN SPIRIT</h2>
    </div>

    <div class="column">
      <div class="image-wrapper">
        <img src="public/img/г2.jpg" alt="Sydney Opera">
      </div>
      <p class="description">
        Мы не продаем просто вещи. Мы создаем униформу для тех, кто гуляет по краю. Рваные края, оверсайз, в котором можно спрятать целый мир, и детали, которые говорят громче слов.
      </p>
    </div>

    <div class="column extra-text">
      <p class="description">
        Будущее уже здесь, и оно выглядит чертовски стильно. Сложный крой, технологичные ткани и силуэты из 2077 года. Мы шьем для тех, кто живет в ритме мегаполиса, но всегда остается вне системы.
      </p>
    </div>

    <style>
      body {
        margin: 0;
        padding: 0;
        font-family: 'Inter', sans-serif; 
        color: #fff;
      }

      .content-section {
        padding: 100px 20px;
        display: flex;
        justify-content: center;
      }

      .container1 {
        display: flex;
        max-width: 1200px;
        gap: 50px; 
        align-items: flex-start;
      }

      .column {
        flex: 1;
        display: flex;
        flex-direction: column;
        gap: 25px;
      }

      .image-wrapper img {
        width: 100%;
        aspect-ratio: 1 / 1; 
        object-fit: cover;
        display: block;
      }

      .title {
        font-size: 14px;
        font-weight: bold;
        letter-spacing: 1px;
        text-transform: uppercase;
        margin-top: 10px;
      }

      .description {
        font-size: 14px;
        line-height: 1.6;
        color: #757575; 
        margin: 0;
      }

      .extra-text {
        padding-top: 305px; 
      }

      @media (max-width: 768px) {
        .container {
          flex-direction: column;
          gap: 50px;
        }
        .extra-text {
          padding-top: 0;
        }
      }
    </style>

  </div>
</div>
    </div>
  </div>


@endsection
