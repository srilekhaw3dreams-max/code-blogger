<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/contact', function () {
    return view('contact');
});

//this is another way to route

Route::view('/home', 'home');

//redirect the url(routing)
Route::redirect('/', '/contact', 301);


//Passing data with routing

Route::get('/ about/{name}', function ($name) {
    echo $name;
    return view('about',["name"=>$name]);
});
