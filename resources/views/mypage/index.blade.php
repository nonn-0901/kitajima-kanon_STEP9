@extends('layouts.member')

@section('title', 'マイページ')

@section('content')
    <h2>マイページ</h2>

    <!--上部：アカウント編集-->
    <div>
        <a class="btn btn-primary" href="{{ route('edit.account') }}">
            アカウント編集
        </a>
        <div>ユーザー名： {{ auth()->user()->name }} </div>
        <div>Eメール： {{ auth()->user()->email }} </div>
        <div>名前： {{ auth()->user()->name_kanji }} </div>
        <div>カナ： {{ auth()->user()->name_kana }} </div>
    </div>

    <!--中部：出品商品-->
    <div>
        <h3>＜出品商品＞</h3>
        <a class="btn btn-primary" href="{{ route('myproducts.create') }}">
            新規登録
        </a>

        <!--ここに出品商品のテーブル用意-->
        <div>
            <table>
                <thead>
                    <tr>
                        <th>商品番号</th>
                        <th>商品名</th>
                        <th>商品説明</th>
                        <th>料金(¥)</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                @forelse($products as $product)
                <tr>
                    <td>{{ $product->id }}</td>
                    <td>{{ $product->product_name }}</td>
                    <td>{{ $product->description }}</td>
                    <td>{{ $product->price }}</td>
                    <td>
                        <a class="btn btn-primary background-color:green" href="{{ route('products.show', $product->id) }}">詳細</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center">該当する商品はありません。</td>
                </tr>
                @endforelse
            </tbody>
            </table>
        </div>

    </div>


    <!--下部：購入商品-->
    <div>
        <h3>＜購入した商品＞</h3>
        
        <!--ここに購入した商品のテーブル用意-->
        <div>
            <table>
                <thead>
                    <tr>
                        <th>商品名</th>
                        <th>商品説明</th>
                        <th>料金(¥)</th>
                        <th>個数</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($sales as $sale)
                <tr>
                    <td>{{ $sale->product->product_name }}</td>
                    <td>{{ $sale->product->description }}</td>
                    <td>{{ $sale->product->price }}</td>
                    <td>{{ $sale->quantity }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center">該当する商品はありません。</td>
                </tr>
                @endforelse
            </tbody>
            </table>
        </div>

    </div>

@endsection