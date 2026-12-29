<?php

namespace App\Http\Controllers;

use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class MypageController extends Controller implements HasMiddleware
{
    //コンストラクタ？
    public static function middleware(): array
    {
        return [
            new Middleware('auth'), 
        ];
    }
    
    //マイページ表示
    public function mypage()
    {
        return view('mypage.index');
    }
}
