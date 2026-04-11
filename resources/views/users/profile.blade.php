@extends('layouts.master')

@section('title', 'Trang cá nhân')
@section('subtitle', 'Cập nhật thông tin tài khoản của bạn')

@section('header_actions')
    <a class="ghost-btn" href="{{ route('orders.index') }}">Đơn hàng của tôi</a>
@endsection

@section('content')
    <div class="page-panel">
        <form method="POST" action="{{ route('profile.update') }}" class="admin-form">
            @csrf
            @method('PUT')

            <div class="admin-form-columns">
                <x-form-input label="Họ tên" name="name" :value="$profile_user->name" />
                <x-form-input label="Tên đăng nhập" name="username" :value="$profile_user->username" />
                <x-form-input label="Email" name="email" type="email" :value="$profile_user->email" />
                <x-form-input label="Số điện thoại" name="phone" :value="$profile_user->phone" />
                <div class="form-group">
                    <label for="shipping_city">Tỉnh thành nhận hàng mặc định</label>
                    <select id="shipping_city" name="shipping_city">
                        <option value="">Chọn tỉnh thành</option>
                        <option value="ha_noi" @selected(old('shipping_city', $profile_user->shipping_city) === 'ha_noi')>Hà Nội</option>
                        <option value="ho_chi_minh" @selected(old('shipping_city', $profile_user->shipping_city) === 'ho_chi_minh')>Thành phố Hồ Chí Minh</option>
                        <option value="da_nang" @selected(old('shipping_city', $profile_user->shipping_city) === 'da_nang')>Đà Nẵng</option>
                    </select>
                    @error('shipping_city')
                        <div class="alert alert-danger" style="margin-top:10px;">{{ $message }}</div>
                    @enderror
                </div>
                <x-form-input label="Phường xã nhận hàng mặc định" name="shipping_ward" :value="$profile_user->shipping_ward" />
                <x-form-input label="Tên đường số nhà nhận hàng mặc định" name="shipping_street" :value="$profile_user->shipping_street" />
                <div class="form-group">
                    <label for="shipping_note">Yêu cầu giao hàng mặc định</label>
                    <textarea id="shipping_note" name="shipping_note">{{ old('shipping_note', $profile_user->shipping_note) }}</textarea>
                    @error('shipping_note')
                        <div class="alert alert-danger" style="margin-top:10px;">{{ $message }}</div>
                    @enderror
                </div>
                <x-form-input label="Mật khẩu mới (không bắt buộc)" name="password" type="password" value="" autocomplete="new-password" />
                <x-form-input label="Nhập lại mật khẩu mới" name="password_confirmation" type="password" value="" autocomplete="new-password" />
            </div>

            <div class="summary-actions">
                <button class="ghost-btn" type="submit">Cập nhật thông tin</button>
            </div>
        </form>
    </div>
@endsection
