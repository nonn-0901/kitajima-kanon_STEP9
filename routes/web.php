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



//商品詳細ページの表示
Route::get('/products/{id}', [App\Http\Controllers\ProductController::class, 'show'])->name('products.show');

//お気に入りに追加

//お気に入りから削除



//商品購入ページの表示
Route::get('/products/{id}/buy', [App\Http\Controllers\ProductController::class, 'buy'])->name('products.buy');

//商品購入処理
Route::post('/products/{id}', [App\Http\Controllers\ProductController::class, 'purchase'])->name('products.purchase');



//出品商品一覧の表示
Route::get('/myproducts', [App\Http\Controllers\MyproductController::class, 'myproducts'])->name('myproducts');




// 12/16 showとbuyのblade作成中、一緒にrouteも確認しながらやってるけど、混乱してきた．．．
//       とりあえず、step８の見様見真似で進めてるから、いいね機能以外できたら一回ぴのに確認入れようかな、今日の夜はそこまでやりたい


/*
後回しリスト
・アカウント編集画面の戻るとか、灰色背景のボタンのcss設定
    →ひとまずclassにbtnだけ指定してるけど、共通レイアウト部分ではないからブートストラップ設定できないし、こべつにcss設定するときclass作ってあげた方がいいかも
*/
