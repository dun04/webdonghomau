@extends('layouts.master')

@section('title', 'Thêm danh mục')
@section('subtitle', 'Tạo danh mục mới')

@section('header_actions')
    <a class="ghost-btn" href="{{ route('categories.index') }}">Quay lại danh sách</a>
@endsection

@section('content')
    <div class="page-panel">
        <form method="POST" action="{{ route('categories.store') }}" class="admin-form" enctype="multipart/form-data">
            @include('categories.form')
        </form>
    </div>
@endsection