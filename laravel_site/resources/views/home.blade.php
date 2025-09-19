<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Недвижимость | Главная страница</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}"> <!-- Подключите ваш файл стилей -->
    <style>
        body {
            background-image: url('{{ asset('https://i.pinimg.com/originals/7a/1c/f8/7a1cf83455da46d470d078083e49f3f9.jpg') }}');
            background-size: cover;
            background-color: #f0f0f0;
        }
        .property-card {
            border: 1px solid #964e02;
            margin-bottom: 20px;
            padding: 15px;
            border-radius: 8px;
            background-color: #964e02; /* Semi-transparent background */

        }

        .property-card img {
            width: 100%;
            height: 500px;
            object-fit: cover;
            border-radius: 5px;
            margin-bottom: 10px;
        }
        .dropdown-container {
            position: relative;
            display: inline-block;
        }

        .dropdown-button {
            background-color: #964e02;
            color: white;
            padding: 10px 15px;
            border: none;
            cursor: pointer;
            border-radius: 5px;
            display: flex;
            align-items: center;
        }

        .dropdown-icon {
            margin-left: 5px;
            border-left: 5px solid transparent;
            border-right: 5px solid transparent;
            border-top: 5px solid white;
            height: 0;
            width: 0;
        }

        .dropdown-content {
            display: none;
            position: absolute;
            background-color: #964e02;
            min-width: 160px;
            box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
            z-index: 1;
            border-radius: 5px;
            padding: 5px 0;
            right: 0; /* Выпадающий список справа */
        }

        .dropdown-content a {
            color: white;
            padding: 8px 16px;
            text-decoration: none;
            display: block;
        }

        .dropdown-content a:hover {
            background-color: #000000;
        }

        /* Показать выпадающий список при наведении */
        .dropdown-container:hover .dropdown-content {
            display: block;
        }

        /* Добавляем небольшой отступ между элементами */
        .dropdown-content a {
            margin-bottom: 5px;
        }
        .price-range-container {
            display: flex;
            align-items: center;
            margin-bottom: 25px; /* Отступ снизу */
        }

        .price-label {
            margin-right: 10px;
            font-weight: bold;

        }

        .price-input {
            width: 120px;
            padding: 8px 12px;
            border: 1px solid #964e02;
            border-radius: 4px;
            margin-right: 10px; /* Отступ справа */
        }

        .price-button {
            padding: 8px 16px;
            background-color: #28a745;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        .price-button:hover {
            background-color: #964e02;
        }
        .navbar-brand {
            font-weight: bold;
        }
    </style>
</head>
<body>

<header class="bg-light py-3">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-6">
                <a class="navbar-brand" href="/">
                    <img src="https://avatars.mds.yandex.net/i?id=7baf36cac60dd70124023989842e21b6c42bf351-5291510-images-thumbs&n=13" alt="Логотип компании" width="200" height="100">
                </a>
            </div>
            <div class="col-6 text-end">
                <a href="/contacts" class="me-3 link-dark text-decoration-none">Компания</a>
                <a href="/plans" class="me-3 link-dark text-decoration-none">Планировки</a>
                <a href="/about" class="link-dark text-decoration-none">Новостройки</a>
                <a href="/" class="me-3 link-dark text-decoration-none">Цены</a>
                <a href="/login" class="btn btn-danger me-2">Вход</a>
                <a href="/welcome" class="btn btn-success">Регистрация</a>
            </div>
        </div>
        </div>
        <div class="registr-vhod">  <!-- Блок для кнопок -->
            @guest  <!-- Blade directive для проверки, не аутентифицирован ли пользователь -->
            @endguest

            @auth  <!-- Blade directive для отображения, если пользователь аутентифицирован -->
            <span>Привет, {{ Auth::user()->name }}!</span>
            <a href="" class="btn btn-secondary ms-2">Выход</a> <!-- Кнопка выхода -->
            @endauth
        </div>
    </div>
    <style>
        header.bg-light {
            background-color: #a0aec0 !important;
            height: 100px;
        }
        .navbar-brand img {
            width: 100px;
            height: 70px;
            object-fit: fill; /* Или cover, fill, scale-down, none */
        }
        .col-6.text-end a {
            font-weight: bold;
            color: white;
        }
        .registr-vhod {
            width: fit-content;
            margin: 0 auto;
            text-align: -webkit-right;
        }
    </style>
</header>

<main class="container py-5">
    <h2>Предложения недвижимости</h2>

    <!-- Кнопка "Купить квартиру" по центру -->
    <div class="d-flex align-items-center mb-2">
        <!-- Кнопка "Район" -->
        <div class="dropdown-container me-3"> <!-- Добавляем отступ справа -->
            <button class="dropdown-button">
                Район
                <span class="dropdown-icon"></span>
            </button>
            <div class="dropdown-content">
                <a href="#">Север</a>
                <a href="#">Засвияжье</a>
                <a href="#">Центр</a>
            </div>
        </div>

        <!-- Кнопка "Купить квартиру" -->
        <div class="dropdown-container">
            <button class="dropdown-button">
                Купить квартиру
                <span class="dropdown-icon"></span>
            </button>
            <div class="dropdown-content">
                <a href="#">Однокомнатные</a>
                <a href="#">Двухкомнатные</a>
                <a href="#">Трехкомнатные</a>
            </div>
        </div>
        <div class="dropdown-container me-3 ms-3"> <!-- Добавляем отступ справа и слева -->
            <button class="dropdown-button">
                Площадь
                <span class="dropdown-icon"></span>
            </button>
            <div class="dropdown-content">
                <a href="#">Север</a>
                <a href="#">Засвияжье</a>
                <a href="#">Центр</a>
            </div>
        </div>
        <div class="dropdown-container me-3 ms-3"> <!-- Добавляем отступ справа и слева -->
            <button class="dropdown-button">
                Этаж
                <span class="dropdown-icon"></span>
            </button>
            <div class="dropdown-content">
                <a href="#">Север</a>
                <a href="#">Засвияжье</a>
                <a href="#">Центр</a>
            </div>
        </div>
    </div>
    <div class="container">
        <h2>Фильтр по цене</h2>

        <div class="price-range-container">
            <span class="price-label">Цена от:</span>
            <input type="number" class="price-input" id="minPrice" placeholder="От">
            <span class="price-label">до:</span>
            <input type="number" class="price-input" id="maxPrice" placeholder="До">
            <button class="price-button" onclick="applyPriceFilter()">Применить</button>
        </div>



        <!-- Пример карточки недвижимости в левом углу -->
    <div class="row">
        <div class="col-md-6">
            <div class="property-card">
                <img src="https://i.pinimg.com/736x/71/f4/3b/71f43b78244b5522440a2198cf604f50.jpg" alt="Квартира 1">
                <h3>Купить Квартиру</h3>
                <ul class="room-list">
                    <li><a href="/1-komnatnye">1-комнатные</a></li>
                    <li><a href="/2-komnatnye">2-комнатные</a></li>
                    <li><a href="/1-komnatnye">3-комнатные</a></li>
                    <li><a href="/2-komnatnye">Студии</a></li>
                </ul>
                <a href="" class="btn btn-primary">Подробнее</a>
                <button class="btn btn-success">Забронировать</button>

            </div>
        </div>
        <div class="col-md-6">
            <div class="property-card">
                <img src="https://avatars.mds.yandex.net/get-verba/3587101/2a000001898d50995e71b37f12e09206778a/housearch_thumb_1830x1152" alt="Квартира 2">
               <h3>Снять Квартиру</h3>
                <ul class="room-list">
                    <li><a href="/1-komnatnye">1-комнатные</a></li>
                    <li><a href="/2-komnatnye">2-комнатные</a></li>
                    <li><a href="/1-komnatnye">3-комнатные</a></li>
                    <li><a href="/2-komnatnye">Студии</a></li>
                </ul>
                <a href="/property/2" class="btn btn-primary">Подробнее</a>
                <button class="btn btn-success">Забронировать</button>
            </div>
        </div>
        <div class="col-md-15">
        <div class="another-stydia">
            <div class="property-card">
                <img src="https://i0.wp.com/newizv.ru/attachments/b5c977e6be3cc23e812f5379bb432ec28f14cf7e/store/crop/0/0/1800/1200/1920/0/0/fb759b68fdca6ccca4c5fac117a5b396720595ca855add9482eee9b21030/0a232df81908dcc9db123f53ae2c2b2049546ed4c1d35c5f156993c19682?ssl=1" alt="Квартира 2">
                <ul class="room-list">
                    <li><a href="/1-komnatnye">Загородная недвижимость/a></li>
                    <li><a href="/2-komnatnye">2-комнатные</a></li>
                    <li><a href="/1-komnatnye">3-комнатные</a></li>
                    <li><a href="/2-komnatnye">Студии</a></li>
                </ul>
                <a href="/property/2" class="btn btn-primary">Подробнее</a>
                <button class="btn btn-success">Забронировать</button>
            </div>
        </div>
    </div>
    <style>
        .container{
            font-weight: bold;
            color: black;
            height: 100%;
        }
        .d-flex {
            display: flex;
            justify-content: flex-start; /* Размещает кнопку слева */
            align-items: center;       /* Центрирует кнопку по вертикали */
        }
        .property-card {
            background: #e2e8f0 ;
            color: black; /* Цвет текста (чтобы был виден на фоне) */
            padding: 20px; /* Добавьте отступы, чтобы текст не прилипал к краям */
        }
        .room-list li a {
            color: #007bff;  /* Синий цвет ссылок */
            text-decoration: none;  /* Убирает подчеркивание */
        }

        .room-list li a:hover {
            text-decoration: underline;  /* Подчеркивает при наведении */
        }
    </style>

</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
