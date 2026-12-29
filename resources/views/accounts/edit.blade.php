@extends('layouts.member')

@section('title','アカウント編集')

@section('content')
    <h2>アカウント情報編集</h2>
    
    <div>
        <form method="POST" action="{{ route('update.account') }}">
            @csrf
            @method('PUT')
            <div>
                <label for="name">ユーザー名</label>
                <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}">
            </div>
            <div>
                <label for="email">Eメール</label>
                <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}">
            </div>
            <div>
                <label for="name_kanji">名前</label>
                <input id="name_kanji" type="text" name="name_kanji" value="{{ old('name_kanji', $user->name_kanji) }}">
            </div>
            <div>
                <label for="name_kana">カナ</label>
                <input id="name_kana" type="text" name="name_kana" value="{{ old('name_kana', $user->name_kana) }}">
            </div>
            <a class="btn" href="{{ route('mypage') }}">戻る</a>
            <button type="submit" class="btn btn-primary">更新</button>
        </form>
    </div>
    
@endsection
