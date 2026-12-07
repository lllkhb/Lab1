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
use App\Http\Controllers\CabinetController;
use App\Http\Controllers\TicketController;

Route::middleware('auth')->group(function () {
    Route::get('/cabinet', [CabinetController::class, 'index'])->name('cabinet');
    Route::redirect('/dashboard', '/cabinet')->name('dashboard');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::middleware('permission:tickets.buy')->group(function () {
        Route::get('/flight/{flight}/tickets/create', [TicketController::class, 'create'])->name('tickets.create');
        Route::post('/flight/{flight}/tickets', [TicketController::class, 'store'])->name('tickets.store');
    });
    Route::get('/tickets', [TicketController::class, 'index'])->name('tickets.index');
    Route::get('/tickets/{ticket}', [TicketController::class, 'show'])->name('tickets.show');
    Route::middleware('permission:flights.manage')->group(function () {
        Route::get('/flight/admin', [FlightController::class, 'admin'])->name('flight.admin');
        Route::resource('flight', FlightController::class)->except(['index', 'show']);
    });
    Route::resource('filters', FilterController::class)
        ->except(['show'])
        ->middleware('permission:manageFilters');
    Route::get('/blog/admin', [BlogController::class, 'admin'])
        ->middleware('permission:createPost|updatePost')->name('blog.admin');
    Route::get('/blog/{blog}/tags', [BlogController::class, 'tags'])->name('blog.tags');
    Route::post('/blog/{blog}/tags', [BlogController::class, 'tagsStore'])->name('blog.tags.store');
    Route::resource('blog', BlogController::class)->except(['index', 'show']);
    Route::middleware('permission:stats.view')->group(function () {
        Route::get('/stats', [StatsController::class, 'pages'])->name('stats.pages');
        Route::get('/stats/detail', [StatsController::class, 'detail'])->name('stats.detail');
    });
    Route::middleware('role:admin')->group(function () {
        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
        Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
        Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
        Route::resource('country', CountryController::class)->except(['index', 'show']);
    });
});

Route::get('/', fn () => view('welcome'))->name('home');
Route::resource('flight', FlightController::class)->only(['index', 'show']);
Route::resource('country', CountryController::class)->only(['index', 'show']);
Route::resource('blog', BlogController::class)->only(['index', 'show']);
Route::get('/stats/flights', [StatsController::class, 'flights'])->name('stats.flights');
Route::get('/say/{message?}', [SiteController::class, 'say'])->name('site.say');
Route::get('/entry', [SiteController::class, 'entry'])->name('entry.form');
Route::post('/entry', [SiteController::class, 'entryStore'])->name('entry.store');
Route::view('/about', 'site.about')->name('site.about');
Route::view('/contact', 'site.contact')->name('site.contact');

require __DIR__ . '/auth.php';
