<?php

use Illuminate\Support\Facades\Route;
use App\Models\Artist;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/katalog-musik', function () {
    $artists = Artist::with('albums.songs')->get();
    return view('katalog', ['artists' => $artists]);
});