<?php

namespace App\Http\Controllers;

use App\Http\Requests\loginrequest; // Убедитесь, что имя Request правильное
use App\Http\Requests\ReqistrRequest;
use App\Models\Contact;
use Illuminate\Support\Facades\Hash; // Для хеширования пароля

class logincontroller extends Controller
{
    public function submit(loginrequest $req)
    {
        $contact = new Contact();
        $contact->name = $req->input('name');
        $contact->email = $req->input('email');
        $contact->phone = $req->input('phone');

        // Хеширование пароля перед сохранением в базу данных (ВАЖНО!)
        $contact->password = Hash::make($req->input('password'));

        $contact->save();

        return redirect()->route('home');
    }
}
