<?php

namespace App\Http\Controllers;

use App\Models\Products;

use Illuminate\Http\Request;

use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class MyproductController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('auth'), 
        ];
    }

    //商品登録画面表示
    public function create()
    {
        return view('myproducts.create');
    }

    //商品登録処理
    public function store(Request $request)
    {
        //バリデーションを行う
        $validatedData = $request->validate([
            'product_name' => 'required|max:255',
            'price' => 'required|integer|min:0',
            'description' => 'required|max:255',
            'stock' => 'required|integer|min:0',
            'img_path' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        //画像を保存する
        if ($request->hasFile('img_path')){
            $imagePath = $request->file('img_path')->store('images','public');
            $validatedData['img_path'] = $imagePath;
        }

        //Productsテーブルに商品情報を登録する
            //登録に必要な要素の取得
        $validatedData['user_id'] = auth()->id();
        $validatedData['company_id'] = auth()->user()->company_id;
            //登録
        Products::create($validatedData);

        //マイページにリダイレクト
        return redirect()->route('mypage');
    }
}
