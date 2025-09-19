<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Сайт недвижимости</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        /* Общие стили */
        body {
            background-image: url('{{ asset('https://i.pinimg.com/originals/35/3c/97/353c97c81b0b306c2015e2468e1b0420.jpg') }}');
            background-size: cover;
            background-color: #f0f0f0;
            height: 70vh;


        }

        /* Шапка сайта */
        .navbar {
            background-color: #718096;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            height: 100px;
        }

        .navbar-brand {
            font-weight: bold;
        }

        .navbar-nav .nav-link {
            color: #dee2e6;
            padding: 10px 15px;
        }

        .navbar-nav .nav-link:hover {
            color: #007bff;
        }

        /* Карточки планировок */
        .property-card {
            width: 1300px;
            height: 400px;
            object-fit: cover;
            background-color: rgba(250, 255, 255, 0.7);
            border-radius: 10px;
            box-shadow: 0 0 10px #964e02;
            margin-bottom: 20px;
            overflow: hidden;
        }

        .property-card-image {
            width: 700px;       /* Задайте желаемую ширину картинки */
            height: 300px;      /* Задайте желаемую высоту картинки */
            object-fit: cover;  /* Обрезает или масштабирует изображение для заполнения области */
            margin-right: 20px; /* Отступ между картинкой и текстом */
        }

        .property-card-body {
            display: flex;         /* Чтобы разместить заголовок и текст вертикально */
            flex-direction: column; /* Расположить элементы в столбец */
        }

        .property-card-title {/* это для больших букв в планировке*/
            font-size: 1.5rem;
            margin-bottom: 10px;
            color:#1e7e34;
        }

        .property-card-text {/* это для букв в карточки планировки*/
            color: #000000;
        }

        .btn-primary {
            background-color: #007bff;
            border-color: #007bff;
        }

        .btn-primary:hover {
            background-color: #0056b3;
            border-color: #0056b3;
        }
        .text-shadow {
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.2); /* Горизонтальное смещение, вертикальное смещение, размытие, цвет */
        }
    </style>
</head>
<body>

<!-- Шапка сайта -->
<nav class="navbar navbar-expand-lg navbar-danger">
    <div class="container">
        <a class="navbar-brand" href="">
            <img src="https://avatars.mds.yandex.net/i?id=7baf36cac60dd70124023989842e21b6c42bf351-5291510-images-thumbs&n=13" alt="Логотип компании" width="100" height="70"></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link fw-bold text-shadow" href="#">Редкие форматы</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link fw-bold text-shadow" href="#">2-комнатные квартиры</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link fw-bold text-shadow" href="/about">Другое</a>

                </li>
                <a href="/" class="btn btn-secondary back-button">Назад</a>
            </ul>
        </div>
    </div>
</nav>
<!-- Контент сайта -->
<div class="container py-5">
    <div class="row">
        <!-- Карточка 1 -->
        <div class="col-md-4">
            <div class="property-card d-flex flex-column"> <!-- flex-column для вертикального расположения элементов -->
                <div class="d-flex">  <!-- flex-контейнер для картинки и текста -->
                    <img src="https://kirov-portal.ru/upload/resize_cache/site_news_detail_1/624_1280_0/3d1/3d1995e99cfedb67318e8617ef79fc29.jpg"  class="property-card-image"> <!-- Класс для стилизации картинки -->
                    <div class="property-card-body">
                        <h5 class="property-card-title">Редкие форматы</h5>
                        <ul class="room-list">
                            <li><a href="/1-komnatnye">Разнесенные спальни</a></li>
                            <li><a href="/2-komnatnye">просторная кухня-гостиная</a></li>
                        </ul>
                        <p class="property-card-text">Площадь 76,2 м^2</p>
                        <p class="property-card-text">Квартира №55,дом 5</p>
                    </div>
                </div>
                <a href="/about" class="btn btn-primary mt-3">Узнать подробнее</a>
                <!-- mt-3 добавляет отступ сверху -->
            </div>
        </div>
    </div>
</div>

        <!-- Карточка 2 -->
        <<div class="container py-5">
    <div class="row">
        <!-- Карточка 1 -->
        <div class="col-md-4">
            <div class="property-card d-flex flex-column"> <!-- flex-column для вертикального расположения элементов -->
                <div class="d-flex">  <!-- flex-контейнер для картинки и текста -->
                    <img src="https://avatars.mds.yandex.net/i?id=d0b9e848c41a543fb884ebf9094a896cf30c2b62-8497195-images-thumbs&ref=rim&n=33&w=480&h=198"  class="property-card-image"> <!-- Класс для стилизации картинки -->
                    <div class="property-card-body">
                        <h5 class="property-card-title">Редкие форматы</h5>
                        <ul class="room-list">
                            <li><a href="/1-komnatnye">спальня с гардеробом</a></li>
                            <li><a href="/2-komnatnye">просторная кухня-гостиная</a></li>
                        </ul>
                        <p class="property-card-text">Площадь 50 м^2</p>
                        <p class="property-card-text">Квартира №177,дом77</p>
                    </div>
                </div>
                <a href="#" class="btn btn-primary mt-3">Узнать подробнее</a>  <!-- mt-3 добавляет отступ сверху -->
            </div>
        </div>
    </div>
</div>
<!-- Карточка 2 -->
<<div class="container py-5">
    <div class="row">
        <!-- Карточка 1 -->
        <div class="col-md-4">
            <div class="property-card d-flex flex-column"> <!-- flex-column для вертикального расположения элементов -->
                <div class="d-flex">  <!-- flex-контейнер для картинки и текста -->
                    <img src="https://avatars.mds.yandex.net/i?id=98c55d2e44967c3983cf9b4ba0ee600d_l-4969143-images-thumbs&n=13"  class="property-card-image"> <!-- Класс для стилизации картинки -->
                    <div class="property-card-body">
                        <h5 class="property-card-title">Уникальные форматы</h5>
                        <ul class="room-list">
                            <li><a href="/1-komnatnye">душевая с джакузи</a></li>
                            <li><a href="/2-komnatnye">просторная кухня-гостиная</a></li>
                        </ul>
                        <p class="property-card-text">Площадь 500 м^2</p>
                        <p class="property-card-text">Квартира №189,дом77</p>
                    </div>
                </div>
                <a href="#" class="btn btn-primary mt-3">Узнать подробнее</a>  <!-- mt-3 добавляет отступ сверху -->
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
