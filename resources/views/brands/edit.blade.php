@extends('layouts.master')

@section('title', 'Cập nhật thương hiệu')
@section('subtitle', 'Cập nhật thông tin thương hiệu')

@section('header_actions')
    <a class="ghost-btn" href="{{ route('brands.index') }}">Quay lại danh sách</a>
@endsection

@section('content')
    <div class="page-panel">
        <form method="POST" action="{{ route('brands.update', $brand) }}" enctype="multipart/form-data" class="admin-form">
            @method('PUT')
            @include('brands.form')
        </form>
    </div>
@endsection
