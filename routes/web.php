<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

//ログイン後にlaravelのデフォルトで表示されてたページ
Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');


//マイページ表示
Route::get('/mypage', [App\Http\Controllers\MypageController::class, 'mypage'])->name('mypage');


//アカウント編集画面表示
Route::get('/account/edit', [App\Http\Controllers\AccountController::class, 'editAccount'])->name('edit.account');

//アカウント情報の更新
Route::put('/account/update', [App\Http\Controllers\AccountController::class, 'updateAccount'])->name('update.account');


//商品一覧ページの表示
Route::get('/products', [App\Http\Controllers\ProductController::class, 'products'])->name('products');

//商品の検索
//Route::get('/search', [ProductController::class, 'search'])->name('search');


//出品商品一覧の表示
Route::get('/myproducts', [App\Http\Controllers\MyproductController::class, 'myproducts'])->name('myproducts');


//商品詳細ページの表示

//お気に入りに追加

//お気に入りから削除


//商品購入ページの表示

// 12/12　likesとsalesテーブル作ってモデルの作成までしてある！次やるときはモデルの中身の整理から！