@extends('layouts.master')

@section('title', 'Cập nhật sản phẩm')
@section('subtitle', 'Cập nhật thông tin sản phẩm')

@section('header_actions')
    <a class="ghost-btn" href="{{ route('products.index') }}">Quay lại danh sách</a>
@endsection

@section('content')
    <div class="page-panel">
        <form method="POST" action="{{ route('products.update', $product) }}" enctype="multipart/form-data" class="admin-form">
            @method('PUT')
            <input type="hidden" name="page" value="{{ request('page') }}">
            @include('products.form')
        </form>
    </div>
@endsection