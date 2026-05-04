@extends('layouts.master')

@section('title', 'Cập nhật danh mục')
@section('subtitle', 'Cập nhật danh mục')

@section('header_actions')
    <a class="ghost-btn" href="{{ route('categories.index') }}">Quay lại danh sách</a>
@endsection

@section('content')
    <div class="page-panel">
        <form method="POST" action="{{ route('categories.update', $category) }}" class="admin-form" enctype="multipart/form-data">
            @method('PUT')
            @include('categories.form')
        </form>
    </div>
@endsection