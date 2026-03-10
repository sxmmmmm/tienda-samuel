<?php

use Illuminate\Support\Facades\Route;
use App\Models\User;

Route::get('/', function () {
    return view('welcome');
});

Route::get('consultar', function () {

   $users = User::all();

   return dd($users);

});

Route::get('insertar', function () {

  $user = new User();
  $user->name = 'Samuel';
  $user->email = 'samueltxl201@gmail.com';
  $user->password = '123456';
  $user->save();

  return dd($user);
});