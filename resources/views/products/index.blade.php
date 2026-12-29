@extends('layouts.member')

@section('title','商品一覧')

@section('content')
    <h2>商品一覧</h2>

    {{-- 検索欄 --}}
    <div>
        <form action="{{ route('products') }}" method="GET">
            <input type="text" name="product_name" placeholder="商品名を入力" value="{{ request('product_name') }}">
            <input type="number" name="min_price" placeholder="最低価格" value="{{ request('min_price') }}">
            <p>~</p>
            <input type="number" name="max_price" placeholder="最高価格" value="{{ request('max_price') }}">
            <button type="submit" class="btn btn-primary">検索</button>
        </form>
    </div>

    {{-- 商品一覧部分 --}}
    <div>
        <table>
            <thead>
                <tr>
                    <th>商品番号</th>
                    <th>商品名</th>
                    <th>商品説明</th>
                    <th>画像</th>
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
                <td>
                    @if($product->img_path)
                    <img src ="{{ asset('storage/'.$product->img_path)}}" alt="{{ $product->product_name}}">
                    @else
                    画像なし
                    @endif
                </td>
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

@endsection