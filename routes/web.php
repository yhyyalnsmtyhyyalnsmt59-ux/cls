<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
   return view('welcome');
});
//route::get ('/hello', 'App\Http\Controllers\UserController@index' );
//route::get ('/z','App\Http\Controllers\SingleController');
//Route::resource('postman', '\App\Http\Controllers\PostmanController');
Route::resource('postman', '\App\Http\Controllers\PostmanController')->only('index');
