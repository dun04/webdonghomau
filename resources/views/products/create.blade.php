@extends('layouts.master')

@section('title', 'Thêm sản phẩm')
@section('subtitle', 'Tạo sản phẩm đồng hồ mới')

@section('header_actions')
    <a class="ghost-btn" href="{{ route('products.index') }}">Quay lại danh sách</a>
@endsection

@section('content')
    <div class="page-panel">
        <form method="POST" action="{{ route('products.store') }}" enctype="multipart/form-data" class="admin-form">
            @include('products.form')
        </form>
    </div>
@endsection