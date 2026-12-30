<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MypageController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\MyproductController;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

//ログイン後にlaravelのデフォルトで表示されてたページ
Route::get('/home', [HomeController::class, 'index'])
    ->name('home');



//マイページ表示
Route::get('/mypage', [MypageController::class, 'mypage'])
    ->name('mypage');



//アカウント編集画面表示
Route::get('/account/edit', [AccountController::class, 'editAccount'])
    ->name('edit.account');

//アカウント情報の更新
Route::put('/account/update', [AccountController::class, 'updateAccount'])
    ->name('update.account');



//商品一覧ページの表示
Route::get('/products', [ProductController::class, 'products'])
    ->name('products');

//商品の検索
//Route::get('/search', [ProductController::class, 'search'])->name('search');



//商品詳細ページの表示
Route::get('/products/{id}', [ProductController::class, 'show'])
    ->name('products.show');

//お気に入りに追加

//お気に入りから削除



//商品購入ページの表示
Route::get('/products/{id}/buy', [ProductController::class, 'buy'])
    ->name('products.buy');

//商品購入処理
Route::post('/products/{id}', [ProductController::class, 'purchase'])
    ->name('products.purchase');




// 商品登録画面の表示
Route::get('/myproducts/create', [MyproductController::class, 'create'])
    ->name('myproducts.create');

// 商品登録処理
Route::post('/myproducts', [MyproductController::class, 'store'])
    ->name('myproducts.store');



// 12/28 ひとまず購入処理周辺終了！gitに保存してあるからそっちはOK
//       出品商品関係で、マイページの一覧表示はOK、登録ページの項目作りとルート作成までできてるから、次は登録処理！
//       もう一個の方でブログの登録に似たようなフォーマット使ってたからそれ参考にしながら作成する！


/*
後回しリスト
・アカウント編集画面の戻るとか、灰色背景のボタンのcss設定
    →ひとまずclassにbtnだけ指定してるけど、共通レイアウト部分ではないからブートストラップ設定できないし、こべつにcss設定するときclass作ってあげた方がいいかも
・商品一覧の詳細ボタン（緑）は一旦btn-primaryで設定してるけど、多分class作った方がいい
*/
