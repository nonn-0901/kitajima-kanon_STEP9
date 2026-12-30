<?php

namespace App\Http\Controllers;

use App\Models\Products;
use App\Models\Sales;

use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

use Illuminate\Support\Facades\Auth;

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
        $products = Products::where('user_id', '=', auth()->id())->get();

        $sales = Sales::with('product')
                        ->where('user_id', '=', auth()->id())
                        ->orderBy('created_at', 'asc')
                        ->get();

        return view('mypage.index', compact('products', 'sales'));
    }

}
