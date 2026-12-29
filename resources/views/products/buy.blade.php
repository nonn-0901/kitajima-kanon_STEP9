@extends('layouts.member')

@section('title','購入画面')

@section('scripts')
    <script src="{{ asset('js/buy.js') }}"></script>
@endsection

@section('content')
    <h2>購入画面</h2>

    <!--商品情報-->
    <div>
        <div>商品名： {{ $product->product_name }}</div>
        <div>説明： {{ $product->description }}</div>
        <div>
            @if($product->img_path)
            <img src="{{ asset('storage/'.$product->img_path) }}" alt="{{ $product->product_name }}">
            @else
            画像なし
            @endif
        </div>
        <div>金額： {{ $product->price }}</div>
        <div>残り： {{ $product->stock }}</div>
        <div>会社： {{ $product->company->company_name }}</div>
    </div>

    

    <!--フォーム・ボタン-->
    <div>
        <div>
            <form action="{{ route('products.purchase', $product->id) }}" method="POST">
                @csrf
                <!--数量入力欄-->
                <input
                    type="number"
                    name="quantity"
                    id="quantity"
                    min="1"
                    max="{{ $product->stock }}"
                    required
                >

                <!--確認（モーダル表示）ボタン-->
                <button
                    type="button"
                    class="btn btn-primary"
                    data-bs-toggle="modal"
                    data-bs-target="#purchaseModal"
                >
                購入
                </button>

                                
                <!-- モーダル本体 -->
                <div class="modal fade" id="purchaseModal" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">

                            <!-- モーダルのヘッダー -->
                            <div class="modal-header">
                                <h5 class="modal-title">購入確認</h5>
                                <button type="button" class="btn-close"
                                    data-bs-dismiss="modal" aria-label="閉じる">
                                </button>
                            </div>

                            <!-- モーダルの本文 -->
                            <div class="modal-body">
                                <p>こちらの商品を購入します。よろしいですか？</p>

                                <div>商品名：{{ $product->product_name }}</div>
                                <div>金額：{{ $product->price }}</div>

                                <p>
                                    購入数量：
                                    <span id="confirmQuantity">1</span>個
                                </p>
                            </div>

                            <!-- モーダルのフッター -->
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary"
                                    data-bs-dismiss="modal">
                                    キャンセル
                                </button>

                                <button type="submit" class="btn btn-primary">
                                    購入する
                                </button>
                            </div>

                        </div>
                    </div>
                </div>

            </form>
        </div>
        <div>
            <a class="btn" href="{{ route('products.show', $product->id) }}">戻る</a>
        </div>
    </div>

@endsection