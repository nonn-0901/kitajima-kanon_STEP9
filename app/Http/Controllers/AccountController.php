<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class AccountController extends Controller implements HasMiddleware
{
    //auth設定
    public static function middleware(): array
    {
        return [
            new Middleware('auth'), 
        ];
    }

    //アカウント編集画面表示
    public function editAccount(Request $request)
    {
        $user = $request->user();

        return view('accounts.edit', compact('user'));
    }


    //アカウント情報更新処理
    public function updateAccount(Request $request)
    {
        $user = $request->user();

        //アカウント更新画面で入力されたデータに関するバリデーション
        $request->validate([
            'name' => 'required|max:255|regex:/^[a-zA-Z0-9\p{Han}\p{Hiragana}\p{Katakana}\x{3000}ー]+$/u',
            'email' => 'required|max:255|email',
            'name_kanji' => 'required|max:255|regex:/^[\p{Han}\p{Hiragana}\p{Katakana}\x{3000}ー]+$/u',
            'name_kana' => 'required|max:255|regex:/^[\p{Han}\p{Hiragana}\p{Katakana}\x{3000}ー]+$/u',
        ]);

        //アカウント更新画面で入力された項目の更新処理
        $user->name = $request->input('name');
        $user->email = $request->input('email');
        $user->name_kanji = $request->input('name_kanji');
        $user->name_kana = $request->input('name_kana');

        //更新内容の保存
        $user->save();

        //マイページにリダイレクト
        return redirect()->route('mypage');


    }
}
