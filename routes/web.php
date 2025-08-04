<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\BannerController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\InfoController;
use App\Http\Controllers\IntroController;
use App\Http\Controllers\SubbannerController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/login', [LoginController::class, 'index'])->name('login');
Route::get('/logout', [LoginController::class, 'logout']);
Route::post('/login/check', [LoginController::class, 'login'])->name('authenticate');
Route::group(['middleware' => ['auth']], function () {

    Route::get('/admin', [AdminController::class, 'index']);
    // Gallery Part
    Route::get('/gallery-add', [GalleryController::class, 'index']);
    Route::post('/gallery-add/store', [GalleryController::class, 'store'])->name('gallery-store');
    Route::get('/gallery-list', [GalleryController::class, 'show']);
    Route::get('/gallery-edit/delete/{id}', [GalleryController::class, 'destroy']);

    // Services
    Route::get('/service-add', [ServiceController::class, 'index']);
    Route::post('/service-add/store', [ServiceController::class, 'store'])->name('service-store');
    Route::get('/service-list', [ServiceController::class, 'show']);
    Route::get('/service-edit/delete/{id}', [ServiceController::class, 'destroy']);

    // Events
    Route::get('/event-add', [EventController::class, 'index']);
    Route::post('/event-add/store', [EventController::class, 'store'])->name('event-store');
    Route::get('/event-list', [EventController::class, 'show']);
    Route::get('/event-edit/delete/{id}', [EventController::class, 'destroy']);

    // Banners
    Route::get('/banner-add', [BannerController::class, 'index']);
    Route::post('/banner-add/store', [BannerController::class, 'store'])->name('banner-store');
    Route::get('/banner-list', [BannerController::class, 'show']);
    Route::get('/banner-edit/delete/{id}', [BannerController::class, 'destroy']);

    // About us
    Route::get('/about-add', [AboutController::class, 'index']);
    Route::post('/about-add/store', [AboutController::class, 'store'])->name('about-store');
    Route::get('/about-list', [AboutController::class, 'show']);
    Route::get('/about-edit/delete/{id}', [AboutController::class, 'destroy']);

    // Intro section
    Route::get('/intro-add', [IntroController::class, 'index']);
    Route::post('/intro-add/store', [IntroController::class, 'store'])->name('intro-store');
    Route::get('/intro-list', [IntroController::class, 'show']);
    Route::get('/intro-edit/delete/{id}', [IntroController::class, 'destroy']);

    // Information
    Route::get('/info-add', [InfoController::class, 'index']);
    Route::post('/info-add/store', [InfoController::class, 'store'])->name('info-store');
    Route::get('/info-show', [InfoController::class, 'create']);
    Route::get('/info-list', [InfoController::class, 'show']);
    Route::get('/info-edit/delete/{id}', [InfoController::class, 'destroy']);

    // subbanner
    Route::get('/subbaner-add', [SubbannerController::class, 'index']);
    Route::post('/subbaner-add/store', [SubbannerController::class, 'store'])->name('subbaner-store');
    Route::get('/subbaner-show', [SubbannerController::class, 'create']);
    Route::get('/subbaner-list', [SubbannerController::class, 'show']);
    Route::get('/subbaner-edit/delete/{id}', [SubbannerController::class, 'destroy']);
});

Route::get('/subbaner-showsubbaner', [SubbannerController::class, 'showsubbaner']);
Route::get('/info-showcontact', [InfoController::class, 'showContact']);
Route::get('/intro-show', [IntroController::class, 'create']);
Route::get('/about-show', [AboutController::class, 'create']);
Route::get('/banner-show', [BannerController::class, 'create']);
Route::get('/event-show', [EventController::class, 'create']);
Route::get('/service-show', [ServiceController::class, 'create']);
Route::get('/gallery-show', [GalleryController::class, 'create']);

// contact us
Route::post('/contact-submit', [ContactController::class, 'submit'])->name('submit-contact');

Route::get('/', function () {
    return view(view: 'pages.index');
});
Route::get('/about', function () {
    return view(view: 'pages.aboutus');
});
Route::get('/event', function () {
    return view(view: 'pages.events');
});
Route::get('/event-details', function () {
    return view(view: 'pages.eventdetails');
});
Route::get('/gallery', function () {
    return view(view: 'pages.gallery');
});
Route::get('/blog-details', function () {
    return view(view: 'pages.blogdetails');
});
Route::get('/service-details', function () {
    return view(view: 'pages.servicedetails');
});
Route::get('/blog', function () {
    return view(view: 'pages.blogs');
});
Route::get('/contact', function () {
    return view(view: 'pages.contact');
});
Route::get('/live', function () {
    return view(view: 'pages.live');
});
