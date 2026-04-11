@extends('layouts.master')

@section('title', 'Tạo đơn hàng')
@section('subtitle', 'Tạo đơn hàng mới')

@section('header_actions')
    <a class="ghost-btn" href="{{ route('orders.index') }}">Quay lại danh sách</a>
@endsection

@section('content')
    <div class="page-panel">
    <p class="muted-note" style="margin-top:0;">Tạo nhanh một đơn hàng từ sản phẩm đang có trong kho.</p>
    <form method="POST" action="{{ route('orders.store') }}" class="admin-form">
        @csrf
        <div class="admin-form-columns">
            <x-form-input label="Customer name" name="customer_name" />
            <x-form-input label="Customer email" name="customer_email" type="email" />
            <div class="form-group">
                <label for="product_id">Product</label>
                <select id="product_id" name="product_id">
                    @foreach ($products as $product)
                        <option value="{{ $product->id }}" @selected(old('product_id') == $product->id)>{{ $product->name }} - {{ number_format($product->price, 0, ',', '.') }} đ</option>
                    @endforeach
                </select>
                @error('product_id')
                    <div class="alert alert-danger" style="margin-top:10px;">{{ $message }}</div>
                @enderror
            </div>
            <x-form-input label="Quantity" name="quantity" type="number" value="1" />
            <x-form-input label="Shipping fee" name="shipping_fee" type="number" value="0" />
        </div>
        <div class="summary-actions">
            <button class="ghost-btn" type="submit">Lưu đơn hàng</button>
        </div>
    </form>
    </div>
@endsection