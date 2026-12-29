@extends('layouts.member')

@section('title','商品詳細')

@section('content')
    <h2>商品詳細</h2>

    <!--商品情報-->
    <div>
        <div>商品名： {{ $product->product_name }}</div>
        <div>説明： {{ $product->description }}</div>
        <div>画像： 
            @if($product->img_path)
            <img src="{{ asset('storage/'.$product->img_path) }}" alt="{{ $product->product_name }}">
            @else
            画像なし
            @endif
        </div>
        <div>金額： {{ $product->price }}</div>
        <div>会社： {{ $product->company->company_name }}</div>
    </div>

    <!--いいねボタン-->
    <div>

    </div>

    <!--ボタン-->
    <div>
        <a class="btn btn-primary" href="{{ route('products.buy', $product->id) }}">カートに入れる</a>
        <a class="btn" href="{{ route('products') }}">戻る</a>

    </div>

@endsection