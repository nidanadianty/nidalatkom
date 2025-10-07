<?php

use App\Http\Controllers\BeritaController;
use App\Http\Controllers\EkstrakulikulerController;
use App\Http\Controllers\GaleriController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('beranda');
 });
Route::get('/profil', function () {
    return view('profil');
 });
Route::get('/ekstrakulikuler', function () {
    return view('ekstrakulikuler');
 });

Route::get('/galeri', function () {
    return view('galeri');
 });
