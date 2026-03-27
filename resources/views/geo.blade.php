@extends('layouts.app')

@section('content')
    
    <title>Where to Find Us</title>
    <style>
        body {
            font-family: Helvetica, Arial, sans-serif;
            background-color: #fff;
            color: #000;
            margin: 0;
        }

        .title {
            font-family: Georgia, serif;
            font-weight: normal;
            font-size: 24px;
            margin-bottom: 10px;
        }

        .subtitle {
            font-size: 13px;
            color: #666;
            max-width: 400px;
            margin-bottom: 50px;
            line-height: 1.4;
        }
        
        .content-grid {
            display: flex;
            gap: 40px;
            flex-wrap: wrap;
        }

        .item {
            flex: 1;
            min-width: 250px;
        }

        img {
            width: 100%;
            height: auto;
            filter: grayscale(100%);
            margin-bottom: 20px;
        }

        
        .caption-bold {
            font-size: 12px;
            font-weight: bold;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .caption-gray {
            font-size: 12px;
            color: #999;
            margin-top: 10px;
            line-height: 1.5;
        }

        
        .address-block {
            margin-top: 40px;
            border-top: 1px solid #eee;
            padding-top: 20px;
            font-size: 14px;
        }
    </style>
<body>

    <h1 class="title">find us here</h1>
    <p class="subtitle">Наше пространство — это не просто точка на карте. Это место, где эстетика встречается с функциональностью.</p>

    <div class="content-grid">
        
        <div class="item">
            <img src="public/img/g1.jpg" alt="Location">
            <p class="caption-bold">SHOWROOM NO. 1</p>
        </div>

        <div class="item">
            <img src="public/img/g2.jpg" alt="Architecture">
            <p class="caption-gray">Мы находимся в индустриальном квартале. Вход через черные ворота, второй этаж.</p>
        </div>

        <div class="item">
            <div class="address-block">
                <strong>АДРЕС:</strong><br>
                Москва, ул. Ткацкая, 5<br><br>
                <strong>ГРАФИК:</strong><br>
                12:00 — 21:00 ежедневно
            </div>
        </div>

    </div>

</body>
</html>
@endsection