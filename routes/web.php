<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('pages.home');
});

Route::get('/features', function () {
    return view('pages.features');
});

Route::get('/how-it-works', function () {
    return view('pages.how-it-works');
});

Route::get('/app', function () {
    return view('pages.app');
});

Route::get('/testimonials', function () {
    return view('pages.testimonials', [
        'testimonials' => \App\Models\Testimonial::where('is_visible', true)->get()
    ]);
});

Route::get('/pricing', function () {
    return view('pages.pricing', [
        'plans' => \App\Models\PricingPlan::orderBy('price')->get(),
        'faqs' => \App\Models\Faq::where('is_visible', true)->orderBy('sort_order')->get()
    ]);
});

Route::get('/download', function () {
    return view('pages.download', [
        'downloadLinks' => \App\Models\DownloadLink::where('is_active', true)->orderBy('sort_order')->get()
    ]);
});

Route::get('/contact', function () {
    return view('pages.contact');
});

Route::get('/about', function () {
    return view('pages.about');
});

// Legal
Route::get('/legal/privacy', function () {
    return view('pages.legal.privacy');
});

Route::get('/legal/terms', function () {
    return view('pages.legal.terms');
});
