<?php

namespace App\Http\Controllers;

use App\Models\Products;

use Illuminate\Http\Request;

use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class ProductController extends Controller implements HasMiddleware
{
    //auth設定
    public static function middleware(): array
    {
        return [
            new Middleware('auth'), 
        ];
    }

    //商品一覧ページの表示
    public function products(Request $request)
    {

        //商品の検索
        $query = Products::query();
            //商品名の入力欄に入力された値を変数に代入
            $product_nameSearch = $request->input('product_name');
            //最低価格の入力欄に入力された値を変数に代入
            $min_priceSearch = $request->input('min_price');
            //最高価格の入力欄に入力された値を変数に代入
            $max_priceSearch = $request->input('max_price');

        //検索する商品名のキーワードが入力された場合
        if ($request->filled('product_name')) {
            //部分一致条件追加して検索
            $query->where('product_name','like','%' . $product_nameSearch . '%');
        }
        
        //検索する価格帯が入力された場合
        //if ($request->filled('min_price') || $request->filled('max_price')) {
            //範囲条件追加して検索
                // 最低価格が入力されている場合
                if ($request->filled('min_price')) 
                {
                    $query->where('price', '>=', $min_priceSearch);
                }

                // 最高価格が入力されている場合
                if ($request->filled('max_price')) 
                {
                    $query->where('price', '<=', $max_priceSearch);
                }
        //}

        //ログインしているユーザー以外の商品を表示する
        $query->where('user_id', '!=', auth()->id());

        $products = $query->get();
        return view('products.index',compact('products'));
    }
}
