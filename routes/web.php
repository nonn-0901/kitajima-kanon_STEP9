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

// 12/11 Modelできたんじゃないかな？！？！　次やるときは一旦ピノに確認してプッシュしようかな、一旦ね、
//　で、model大丈夫だったら、一旦全部テーブル作っちゃうか、また違うページ作りながら進めていくか相談！
// わかんなくなる前にやっちゃいたい気持ちもあるけど、ViewとかControllerも忘れそうだから順番順番追いかけてくのがいいかなぁ、要相談！！
