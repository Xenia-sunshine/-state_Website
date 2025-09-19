<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Квартиры с отделкой</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body {
            background-image: url('{{ asset('https://i.pinimg.com/originals/7a/1c/f8/7a1cf83455da46d470d078083e49f3f9.jpg') }}');
            background-size: cover;
            background-color: #f0f0f0;
        }

        /* Шапка */
        .header {
            background-color: #a67c52; /* Коричневый цвет шапки */
            color: #fff;
            padding: 20px;
            text-align: center;
            margin-bottom: 20px;
            position: relative; /* Для позиционирования кнопки "Назад" */

        }
        .back-button {
            position: absolute; /* Абсолютное позиционирование */
            top: 20px;  /* Отступ от верхнего края */
            right: 20px; /* Отступ от правого края */
        }

        /* Окошки с квартирами */
        .apartment-container {
            display: flex;
            height: 100%;
            flex-direction: column;

        }

        .apartment-window {
            display: flex;
            height: 300px;
            background-color: #ffffff;
            border-radius: 10px;
            box-shadow: 0 0 10px #964e02;
            margin-bottom: 2px; /* Расстояние между окошками */
            width: 90%; /* Ширина окошек */
            overflow: hidden; /* Обрезает содержимое, выходящее за границы */
        }

        .apartment-image {
            width: 400px; /* Фиксированная ширина для изображения */
            height: 300px; /* Фиксированная высота для изображения */
            object-fit: cover; /* Обрезает или масштабирует изображение для заполнения области */
        }

        .apartment-description {
            padding: 20px;
            flex: 1; /* Занимает оставшееся пространство */
        }
        .custom-button {
            display: inline-block;
            padding: 10px 20px;
            background-color: #007bff; /* Синий цвет */
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }

        .custom-button:hover {
            background-color: #0056b3; /* Цвет фона при наведении - можно изменить */
        }
    </style>
</head>
<body>

<!-- Шапка сайта -->
<header class="header">
    <h1>Квартиры с отделкой</h1>
    <p>Вы сами можете выбрать, какой будет квартира Вашей мечты, потому что мы подготовили 4 вида отделки квартир</p>
    <a href="/plans" class="btn btn-secondary back-button">Назад</a>
</header>

<!-- Окошки с квартирами -->
<div class="container apartment-container">
    <!-- Окошко 1 -->
    <div class="apartment-window">
        <img src="https://avatars.mds.yandex.net/i?id=52416950489151134051b32698c5c5a5_l-12011291-images-thumbs&n=13" alt="Квартира 1" class="apartment-image">
        <div class="apartment-description">
            <h2>Квартира в центре города</h2>
            <p>С базовой отделкой вы сможете воплотить любые дизайнерские решения.
                В квартире уже установлена качественная входная дверь комфорт-класса и
                выполнено остекление лоджии и стяжка пола.</p>
            <a href="#" class="custom-button">Узнать подробнее</a>
        </div>
    </div>

    <!-- Окошко 2 -->
    <div class="apartment-window">
        <img src="https://wallpaper.forfun.com/fetch/74/74d284f0c690b68138f5f7fb6246d2d8.jpeg?w=2500" alt="Квартира 2" class="apartment-image">
        <div class="apartment-description">
            <h2>Квартира в тихом районе</h2>
            <p>Чистовая отделка STONЕ– готовый интерьер в светло-серых тонах с акцентом на красоту природного камня.</p>
            <a href="#" class="custom-button">Узнать подробнее</a>
        </div>
    </div>

    <div class="apartment-window">
        <img src="https://avatars.mds.yandex.net/i?id=de13808d26bb2d814a87487ba1786c2f_l-5245014-images-thumbs&n=13" alt="Квартира 3" class="apartment-image">
        <div class="apartment-description">
            <h2>Квартира с видом на парк</h2>
            <p>Получистовая отделка WHITE BOХ- чистый холст для вашего будущего ремонта.
                Все черновые работы уже выполнены – вам остается только выбрать обои и напольное покрытие.</p>
            <a href="#" class="custom-button">Узнать подробнее</a>
        </div>
    </div>


</div>
<a href="#" class="custom-button">Узнать подробнее</a>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
