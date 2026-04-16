@extends('layouts.master')

@section('title', 'Thêm thương hiệu')
@section('subtitle', 'Tạo thương hiệu mới')

@section('header_actions')
    <a class="ghost-btn" href="{{ route('brands.index') }}">Quay lại danh sách</a>
@endsection

@section('content')
    <div class="page-panel">
        <form method="POST" action="{{ route('brands.store') }}" enctype="multipart/form-data" class="admin-form">
            @include('brands.form')
        </form>
    </div>
@endsection
