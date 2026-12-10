<?php

use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\ContentController;
use App\Http\Controllers\Api\ProductController;
use Illuminate\Support\Facades\Route;

/*
| Public API for the Vue site. Every URL starts with /api.
| The language comes from ?lang=tk|ru|en (default tk).
*/

Route::get('/categories', [CategoryController::class, 'index']);
Route::get('/categories/{slug}', [CategoryController::class, 'show']);
Route::get('/products', [ProductController::class, 'index']);
Route::get('/products/{slug}', [ProductController::class, 'show']);
Route::post('/products/{slug}/view', [ContentController::class, 'productView'])->middleware('throttle:60,1');

Route::get('/banners', [ContentController::class, 'banners']);
