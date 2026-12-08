@extends('layouts.member')

@section('title', 'マイページ')

@section('content')
    <h2>マイページ</h2>

    <!--上部：アカウント編集-->
    <div>
        <a class="btn btn-primary" href="{{ route('edit.account') }}">
            アカウント編集
        </a>
        </div>
        <div>ユーザー名： {{ auth()->user()->name }} </div>
        <div>Eメール： {{ auth()->user()->email }} </div>
        <div>名前： {{ auth()->user()->name_kanji }} </div>
        <div>カナ： {{ auth()->user()->name_kana }} </div>
    </div>

    <!--中部：出品商品-->
    <div>
        <h3>＜出品商品＞</h3>
        <a class="btn btn-primary" href="{{ route('home') }}">
            新規登録
        </a>
        <!--ここに出品商品のテーブル用意-->

    </div>


    <!--下部：購入商品-->
    <div>
        <h3>＜購入した商品＞</h3>
        
        <!--ここに購入した商品のテーブル用意-->
        
    </div>

@endsection