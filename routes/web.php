<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/stream', '\App\Http\Controllers\EventStreamController@eventStream');
