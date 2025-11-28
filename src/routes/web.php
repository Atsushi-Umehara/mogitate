<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

Route::get('/', function () {
    return view('welcome');
});

/* PG01 商品一覧（検索・ソートもここで処理） */
Route::get('/products', [ProductController::class, 'index'])
    ->name('products.index');

/* PG02 商品詳細 */
Route::get('/products/detail/{product}', [ProductController::class, 'detail'])
    ->name('products.detail');

/* PG03 商品更新（仕様どおり /products/{productId}/update） */
Route::post('/products/{product}/update', [ProductController::class, 'update'])
    ->name('products.update');

/* PG04 商品登録（画面表示） */
Route::get('/products/register', [ProductController::class, 'create'])
    ->name('products.create');

/* PG04 商品登録（保存処理） */
Route::post('/products/register', [ProductController::class, 'store'])
    ->name('products.store');

/* PG05 検索（パスは /products/search、中身は index を使い回し） */
Route::get('/products/search', [ProductController::class, 'index'])
    ->name('products.search');

/* PG06 削除 */
Route::post('/products/{product}/delete', [ProductController::class, 'destroy'])
    ->name('products.destroy');