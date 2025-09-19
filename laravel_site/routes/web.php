<?php

use Illuminate\Support\Facades\Route;

Route::get('/', [\App\Http\Controllers\PropertyController::class, 'index']);//Главная страница
Route::get('/home', function () {
    return view('home');
})->name('home');
// Другие маршруты
Route::get('/login', function () {
return view('login'); //Вход
});

Route::get('/welcome', function () {
return view('welcome');//Регистрация
})->name('welcome') ;

Route::get('/property/{id}', function ($id) {
return view('property', ['id' => $id]); // Создайте view для отдельной недвижимости
});

Route::get('/plans', function () {
    return view('plans'); // Планировка
});
Route::get('/contacts', function () {
    return view('contacts'); // Контакты
});
Route::get('/about', function () {
    return view('about'); //информация
});
Route::post('/submit', [\App\Http\Controllers\logincontroller::class, 'submit'])->name('contact.submit');


