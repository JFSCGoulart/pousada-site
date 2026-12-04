<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/quartos', function () {
    $rooms = config('rooms.list');
    return view('rooms.index', compact('rooms'));
})->name('rooms.index');

Route::get('/quarto/{slug}', function ($slug) {
    $rooms = collect(config('rooms.list'));
    $room = $rooms->firstWhere('slug', $slug);
    abort_if(!$room, 404);
    return view('rooms.show', compact('room'));
})->name('rooms.show');

Route::get('/galeria', function () {
    return view('gallery');
})->name('gallery');

Route::get('/sobre', function () {
    return view('about');
})->name('about');

Route::get('/contato', function () {
    return view('contact');
})->name('contact');
