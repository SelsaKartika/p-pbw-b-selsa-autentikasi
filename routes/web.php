<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/tentang-kami', function () {
    return view('about');
});

Route::get('/kontak', function () {
    return view('kontak');
});

Route::post('/kirim-pesan', function () {
    // nanti kamu bisa isi logika untuk kirim pesan ke email atau database
    return "Pesan kamu sudah terkirim!";
});
