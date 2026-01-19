<?php

use Illuminate\Support\Facades\Route;
use App\Models\Siswa;


Route::get('/', function () {
    return view('welcome');
});
