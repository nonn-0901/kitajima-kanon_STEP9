@extends('layouts.member')

@section('title','商品新規登録')

@section('content')
    <h2>商品登録</h2>

    <!--登録フォーム-->
    <div>
        <form method="POST" 
                action="{{ route('myproducts.store') }}"
                enctype="multipart/form-data">
            @csrf

            
        <!--商品名-->
            <div class="row mb-3">
                <label for="product_name" class="col-md-4 col-form-label text-md-end">{{ __('商品名') }}</label>

                <div class="col-md-6">
                    <input id="product_name" type="text" class="form-control @error('product_name') is-invalid @enderror" name="product_name" value="{{ old('product_name') }}" required autocomplete="name">

                    @error('product_name')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>
            </div>

        <!--価格-->
            <div class="row mb-3">
                <label for="price" class="col-md-4 col-form-label text-md-end">{{ __('価格') }}</label>

                <div class="col-md-6">
                    <input id="price" type="number" min="0" class="form-control @error('price') is-invalid @enderror" name="price" value="{{ old('price') }}" required autocomplete="off">

                    @error('price')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>
            </div>

        <!--商品説明-->
            <div class="row mb-3">
                <label for="description" class="col-md-4 col-form-label text-md-end">{{ __('商品説明') }}</label>

                <div class="col-md-6">
                    <input id="description" type="text" class="form-control @error('description') is-invalid @enderror" name="description" value="{{ old('description') }}" required autocomplete="off">

                    @error('description')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>
            </div>

        <!--在庫数-->
            <div class="row mb-3">
                <label for="stock" class="col-md-4 col-form-label text-md-end">{{ __('在庫数') }}</label>

                <div class="col-md-6">
                    <input id="stock" type="number" min="0" class="form-control @error('stock') is-invalid @enderror" name="stock" value="{{ old('stock') }}" required autocomplete="off">

                    @error('stock')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>
            </div>

        <!--商品画像-->
            <div class="row mb-3">
                <label for="img_path" class="col-md-4 col-form-label text-md-end">{{ __('商品画像') }}</label>

                <div class="col-md-6">
                    <input id="img_path" type="file" name="img_path" class="form-control" accept="image/*" >
                    
                    @error('img_path')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>
            </div>
        
        <!--登録ボタン-->
            <button type="submit" class="btn btn-primary">
                登録
            </button>

        </form>
    </div>
@endsection