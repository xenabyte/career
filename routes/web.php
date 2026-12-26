<?php

use App\Http\Controllers\WelcomeController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [WelcomeController::class, 'welcome'])
    ->middleware('throttle:career-pages')
    ->name('welcome');

Route::get('/jobVacancy/{slug}', [WelcomeController::class, 'jobVacancy'])
    ->where('slug', '[A-Za-z0-9\-_]+')
    ->middleware('throttle:career-pages')
    ->name('jobVacancy');

Route::get('/jobVacancy/{slug}/preview', [WelcomeController::class, 'preview'])
    ->where('slug', '[A-Za-z0-9\-_]+')
    ->middleware('throttle:career-preview')
    ->name('jobVacancy.preview');

Route::get('/sitemap.xml', [WelcomeController::class, 'sitemap'])
    ->middleware('throttle:career-sitemap')
    ->name('sitemap');
