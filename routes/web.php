<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    die('hi, friend!');
})->name('home');
