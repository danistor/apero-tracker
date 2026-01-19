<?php

use Illuminate\Support\Facades\Route;
use Statamic\Facades\User;
use Statamic\Facades\Entry;

Route::get('/', function () {
    return view('welcome');
});
