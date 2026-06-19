<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/chat', function () {
    return view('chat');
});
Route::get('/user', function () {
    return view('user');
});