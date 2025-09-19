<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Контакты - Сайт Недвижимости</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body {
            background-image: url('{{ asset('https://do-slez.com/uploads/posts/2018-11/1541417528_pdibpipi.jpg') }}');
            background-size: cover;
            background-color: #f0f0f0;
        }

        /* Шапка */
        .header {
            background-color: #3A1F04; /* Синий цвет шапки */
            color: #000000;
            padding: 20px;           /* Увеличил padding для лучшего отображения */
            text-align: center;
            margin-bottom: 30px;
            position: relative;      /* Для позиционирования кнопки "Назад" */
        }

        .back-button {
            position: absolute;     /* Абсолютное позиционирование */
            top: 50%;               /* Вертикальное выравнивание по центру */
            right: 20px;            /* Отступ от правого края */
            transform: translateY(-50%); /* Точная центровка по вертикали */
        }

        .contact-info {
            position: fixed; /* Фиксированное положение */
            bottom: 100px;   /* Отступ от нижнего края */
            left: 100px;     /* Отступ от левого края */
            background-color: rgba(255, 255, 255, 0.7); /* Полупрозрачный белый фон */
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px #964e02;
            height: 500px;
            width: 500px;     /* Автоматическая ширина, чтобы контент не выходил за пределы */
            max-width: 1000px; /* Максимальная ширина, чтобы окно не занимало слишком много места */
        }
        .container {
            position: relative; /* Чтобы фиксированный элемент был относительно контейнера */
        }
        .company-info1 {
            text-align: center; /* Выравнивание текста по центру */
        }

        .company-title {
            font-weight: bold; /* Жирный шрифт */
            color: #f0f0f0; /* Черный цвет текста */
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.2); /* Тень текста */
        }

        .company-description {
            font-weight: bold; /* Жирный шрифт */
            color:#f0f0f0; /* Черный цвет текста */
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.2); /* Тень текста */
        }
    </style>
</head>
<body>

<!-- Шапка сайта -->
<header class="header">
    <h1>Контакты</h1>
    <a href="/" class="btn btn-secondary back-button">Назад</a>
</header>

<!-- Контент страницы -->
<div class="container">
    <div class="contact-container">
        <!-- Контактная информация -->
        <div class="contact-info">
            <h2>Контактная информация</h2>
            <p><strong>Адрес:</strong> г. Москва, ул. Ленина, д. 1</p>
            <p><strong>Телефон:</strong> +7 (495) 123-45-67</p>
            <p><strong>Email:</strong> info@example.com</p>
            <p><strong>Время работы:</strong> Пн-Пт, 9:00 - 18:00</p>
        </div>

        <!-- Информация о компании -->
        <div class="company-info">
            <h2 class="company-title">
                •Мы-компания"HOMESPACE"</h2>
            <p class="company-description">HOMESPACE"-Одна из лучших компаний Ульяноска .</p>
            <p class="company-description">За 7 лет беспрерывного развития и стремительного роста мы точно определили своё предназначение:</p>
            <p class="company-description">с любовью и уважением к человеку создавать города будущего, меняя мир и жизнь людей к лучшему.</p>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
