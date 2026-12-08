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

//edit.blade.phpの編集中！一旦ブラウザで表示させてみたらなんか@contentの位置おかしいからぴのに確認！！１２/7）
