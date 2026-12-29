<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH"
        crossorigin="anonymous">
    <link rel="stylesheet" href="{{ asset('css/common.css') }}">
    @yield('styles')
</head>


<body>
    <!--ヘッダー部-->
    <header>
        <h1>Cytech EC</h1>
        <a href= "{{ route('products') }}">Home</a>
        <a href= "{{ route('mypage') }}">マイページ</a>
        <div>ログインユーザー： {{ auth()->user()->name }}</div>
        <div>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
                @csrf
            </form>
            <a class="btn btn-outline-danger" href="{{ route('logout') }}"
                onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                ログアウト
            </a>
        </div>
    </header>

    <!--コンテンツ部-->
    <div>
        <!-- 各画面の中身　-->
        <div class="col-8">
            @yield('content')
            
            <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

            <script src="{{ asset('js/common.js') }}"></script>

            @yield('scripts')
        </div>
    </div>


    <!--フッター部-->
    <footer>
        <a class="btn btn-primary" href="{{ route('home') }}">
            お問い合わせ
        </a>
        <a href= "{{ route('products') }}">Home</a>
        <a href= "{{ route('mypage') }}">マイページ</a>
        <div>©︎ 2024 company, Inc</div>
    </footer>
</body>
</html>