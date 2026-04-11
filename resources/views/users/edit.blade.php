@extends('layouts.master')

@section('title', 'Sửa người dùng')
@section('subtitle', $managed_user->username)

@section('header_actions')
    <a class="ghost-btn" href="{{ route('users.index') }}">Quay lại danh sách</a>
@endsection

@section('content')
    <div class="page-panel">
        <form method="POST" action="{{ route('users.update', $managed_user) }}" class="admin-form">
            @csrf
            @method('PUT')

            <div class="admin-form-columns">
                <x-form-input label="Họ tên" name="name" :value="$managed_user->name" />
                <x-form-input label="Tên đăng nhập" name="username" :value="$managed_user->username" />
                <x-form-input label="Email" name="email" type="email" :value="$managed_user->email" />
                <x-form-input label="Số điện thoại" name="phone" :value="$managed_user->phone" />
                <div class="form-group">
                    <label for="role">Vai trò</label>
                    <select id="role" name="role">
                        <option value="user" @selected(old('role', $managed_user->role) === 'user')>Người dùng</option>
                        <option value="admin" @selected(old('role', $managed_user->role) === 'admin')>Quản trị viên</option>
                    </select>
                    @error('role')
                        <div class="alert alert-danger" style="margin-top:10px;">{{ $message }}</div>
                    @enderror
                </div>
                <x-form-input label="Mật khẩu mới (không bắt buộc)" name="password" type="password" value="" autocomplete="new-password" />
                <x-form-input label="Nhập lại mật khẩu mới" name="password_confirmation" type="password" value="" autocomplete="new-password" />
            </div>

            <div class="summary-actions">
                <button class="ghost-btn" type="submit">Cập nhật người dùng</button>
            </div>
        </form>
    </div>
@endsection