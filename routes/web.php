<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ApiController;
use App\Http\Controllers\PageController;
use App\Models\Product;

Route::match(['get', 'post'],   '/',            [PageController::class, 'index']);
Route::match(['get', 'post'],   'api/products', [ApiController::class, 'index']);
Route::get('products/{product}', function (Product $product) {
    return view('products.view', compact('product'));
});
