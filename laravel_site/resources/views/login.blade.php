<!DOCTYPE html>
<html>
<head>
    <title>Добро пожаловать</title>
    <style>
        body{
            background-image: url('https://fulcrum-spb.ru/upload/iblock/62e/n3kji7sxapr4tbrq1cnq9roaiu9xqhqz.jpg');
            background-size: cover;
            background-color:#f7fafc;
            font-family: sans-serif; /* Добавлено для лучшей читаемости */
        }
        .container {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .login-container {
            color: black;
            width: 900px;
            padding: 20px;
            background-color: rgba(255, 255, 255, 0.8);
            border: 1px solid #964e02;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
        }

        .form-group {
            margin-bottom: 15px;
        }

        .forgot-password,
        .back {
            text-align: center;
            margin-top: 10px;
        }
        .bg-red{
            background-color: #cbd5e0;
        }
        input[type="text"],
        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 8px;
            margin-bottom: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box; /* Важно для правильной ширины */
        }
        button[type="submit"] {
            background-color: #2d3748;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            width: 100%;
        }
        button[type="submit"]:hover {
            background-color: #7c3a01;
        }
        .alert-success {
            background-color: #d4edda; /* Green */
            color: #155724;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #c3e6cb;
            border-radius: 4px;
        }
        label {
            display: block;
            margin-bottom: 5px;
        }

    </style>
</head>
<body>
<div class="container">
    <div class="login-container">
        <h1>Добро пожаловать!</h1>

        @if($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{$error}}</li>
                    @endforeach
                </ul>
            </div>

        @endif

        @if(session('success'))
            <div class="alert alert-success">
                {{session('success')}}
            </div>

        @endif


        <form method="POST" action="{{ route('contact.submit') }}">
            @csrf

            <div class="form-group">
                <label for="name">Имя:</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}">
            </div>

            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}">
            </div>

            <div class="form-group">
                <label for="phone">Телефон:</label>
                <input type="text" id="phone" name="phone" value="{{ old('phone') }}">
            </div>

            <div class="form-group">
                <label for="password">Пароль:</label>
                <input type="password" id="password" name="password">
            </div>

            <button type="submit">Отправить</button>
            <div class="back">
                <a href="/">Забыли пароль?</a>
            </div>
            <div class="back">
                <a href="/">Вернуться на главную страницу</a>
            </div>
        </form>
    </div>
</div>
</body>
</html>
