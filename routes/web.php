<?php

use Illuminate\Support\Facades\Route;



// Fronted Routes 

Route::get('/test', function () {
    return view('welcome');
});


Route::get('/', function () {
    return view('index');
});

Route::get('/about', function () {
    return view('about');
});


Route::get('/checkout', function () {
    return view('checkout');
});


Route::get('/shop', function () {
    return view('lether');
});


Route::get('/contact', function () {
    return view('contact');
});


// Extra Routes Start

Route::get('/offer', function () {
    return view('offer');
});

Route::get('/track-order', function () {
    return view('tracking');
});

Route::get('/blog', function () {
    return view('blog');
});

Route::get('/blog-details', function () {
    return view('blog-details');
});

Route::get('/sitemap', function () {
    return view('sitemap');
});

Route::get('/career', function () {
    return view('career');
});

// Extra Route End

// Policy Routes Start

Route::get('/terms-&-condition', function () {
    return view('terms');
});

Route::get('/refund', function () {
    return view('refund');
});

Route::get('/cancellation', function () {
    return view('cancellation');
});

Route::get('/privacy', function () {
    return view('privacy');
});

// Policy Routes End

// Fronted Route End

// Backend Route Start
Route::get('/Dashboard', function () {
    return view('admin.index');
});

Route::get('/admin_panel', function () {
    return view('admin.logout');
});

Route::get('/home-form', function () {
    return view('admin.enquiry.home');
});

Route::get('/contact-form', function () {
    return view('admin.enquiry.contact');
});

Route::get('/blog-form', function () {
    return view('admin.enquiry.blog');
});

Route::get('/career-form', function () {
    return view('admin.enquiry.career');
});

Route::get('/career-add', function () {
    return view('admin.website.career');
});

Route::get('/blog-add', function () {
    return view('admin.website.blog');
});

Route::get('/offer-add', function () {
    return view('admin.website.offer');
});

Route::get('/contact-add', function () {
    return view('admin.website.contact');
});

Route::get('/faq-add', function () {
    return view('admin.website.faq');
});

Route::get('/about-add', function () {
    return view('admin.website.about');
});

Route::get('/track-add', function () {
    return view('admin.website.track');
});
// Backend Route End