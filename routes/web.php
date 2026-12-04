<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SiteController;
use App\Http\Controllers\FlightController;
use App\Http\Controllers\CountryController;
use App\Http\Controllers\StatsController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\FilterController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProfileController;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/blog/admin', [BlogController::class, 'admin'])
        ->name('blog.admin');
    Route::get('/blog/{blog}/tags', [BlogController::class, 'tags'])
        ->name('blog.tags');
    Route::post('/blog/{blog}/tags', [BlogController::class, 'tagsStore'])
        ->name('blog.tags.store');
    Route::resource('blog', BlogController::class)
        ->except(['index', 'show']);

    Route::resource('filters', FilterController::class)
        ->except(['show']);
    Route::get('/users', [UserController::class, 'index'])
        ->name('users.index');
    Route::view('/dashboard', 'dashboard')->name('dashboard');

    Route::get('/flight/admin', [FlightController::class, 'admin'])
        ->name('flight.admin');
    Route::resource('flight', FlightController::class)
        ->except(['index', 'show']);

    Route::resource('country', CountryController::class)
        ->except(['index', 'show']);
    Route::get('/stats', [StatsController::class, 'pages'])->name('stats.pages');
    Route::get('/stats/detail', [StatsController::class, 'detail'])->name('stats.detail');
});

Route::resource('blog', BlogController::class)
    ->only(['index', 'show']);

Route::get('/say/{message?}', [SiteController::class, 'say'])->name('site.say');
Route::get('/entry', [SiteController::class, 'entry'])->name('entry.form');
Route::post('/entry', [SiteController::class, 'entryStore'])->name('entry.store');
Route::view('/about', 'site.about')->name('site.about');
Route::view('/contact', 'site.contact')->name('site.contact');

Route::resource('flight', FlightController::class)->only(['index', 'show']);
Route::resource('country', CountryController::class)->only(['index', 'show']);

Route::get('/stats/flights', [StatsController::class, 'flights'])->name('stats.flights');

require __DIR__ . '/auth.php';

