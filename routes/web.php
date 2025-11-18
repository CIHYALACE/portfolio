<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('pages.home');
})->name('home');

Route::get('/aboutme', function () {
    return view('pages.about_me');
})->name('aboutme');

Route::get('/resume', function () {
    return view('pages.resume');
})->name('resume');

Route::get('/protfolio', function () {
    return view('pages.protfolio');
})->name('protfolio');

Route::get('/testimonials', function () {
    return view('pages.testimonials');
})->name('testimonials');

Route::get('/contact', function () {
    return view('pages.contact');
})->name('contact');

