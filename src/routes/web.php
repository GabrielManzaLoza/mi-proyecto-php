<?php
Route::view('/', 'landing.index')-> name('home');
Route::view('/about', 'landing.about')-> name('about');
Route::view('/servicios', 'landing.services')->name('servicios');
Route::view('/contacto', 'landing.contact')->name('contactoS');
Route::view('/mateoTittle', 'landing.mateoTitulo')->name('mateoTittle');
Route::view('/MateoImg', 'landing.mateoImagen')->name('MateoImg');