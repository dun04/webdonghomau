@extends('layouts.master')

@php
    $isSelfEdit = (bool) ($is_self_edit ?? false);
    $shouldShowPasswordPanel = $isSelfEdit
        && (
            $errors->has('current_password')
            || $errors->has('password')
            || $errors->has('password_confirmation')
        );
@endphp

@section('title', $isSelfEdit ? 'Thông tin cá nhân' : 'Sửa thông tin người dùng')
@section('subtitle', $managed_user->username)

@section('header_actions')
    @if ($isSelfEdit)
        <a class="ghost-btn" href="{{ route('dashboard') }}">Quay lại trang chủ</a>
    @else
        <a class="ghost-btn" href="{{ route('users.index') }}">Quay lại danh sách</a>
    @endif
@endsection

@section('content')
    <div class="page-panel">
        <form method="POST" action="{{ route('users.update', $managed_user) }}" class="admin-form">
            @csrf
            @method('PUT')

            @if ($isSelfEdit)
                <input type="text" name="auth_trap_username" autocomplete="username" style="position:absolute;left:-9999px;opacity:0;pointer-events:none;">
                <input type="password" name="auth_trap_password" autocomplete="current-password" style="position:absolute;left:-9999px;opacity:0;pointer-events:none;">
            @endif

            <div class="admin-form-columns">
                <x-form-input label="Họ tên" name="name" :value="$managed_user->name" />
                <x-form-input label="Tên đăng nhập" name="username" :value="$managed_user->username" />
                <x-form-input label="Thư điện tử" name="email" type="email" :value="$managed_user->email" />
                <x-form-input label="Số điện thoại" name="phone" :value="$managed_user->phone" />

                @if (! $isSelfEdit)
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
                @else
                    <input type="hidden" name="role" value="{{ old('role', $managed_user->role) }}">
                @endif

                @if ($isSelfEdit)
                    <div class="form-group" style="grid-column:1 / -1;">
                        <button
                            class="ghost-btn"
                            type="button"
                            data-password-toggle
                            data-label-open="Hủy đổi mật khẩu"
                            data-label-close="Đổi mật khẩu"
                            aria-expanded="{{ $shouldShowPasswordPanel ? 'true' : 'false' }}"
                        >
                            {{ $shouldShowPasswordPanel ? 'Hủy đổi mật khẩu' : 'Đổi mật khẩu' }}
                        </button>
                        <p class="muted-note" style="margin-top:8px;">Nhấn nút Đổi mật khẩu để hiển thị các ô nhập mật khẩu.</p>
                    </div>

                    <div style="grid-column:1 / -1;" data-password-panel @if (! $shouldShowPasswordPanel) hidden @endif>
                        <div class="admin-form-columns">
                            <div class="form-group">
                                <label for="current_password">Mật khẩu cũ</label>
                                <input id="current_password" name="current_password" type="password" value="" autocomplete="off" data-current-password-field>
                                <p class="muted-note" style="margin-top:8px;">Nhập mật khẩu cũ để mở ô mật khẩu mới.</p>
                                @error('current_password')
                                    <div class="alert alert-danger" style="margin-top:10px;">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="password">Mật khẩu mới</label>
                                <input id="password" name="password" type="password" value="" autocomplete="new-password" data-new-password-field disabled>
                                @error('password')
                                    <div class="alert alert-danger" style="margin-top:10px;">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="password_confirmation">Nhập lại mật khẩu mới</label>
                                <input id="password_confirmation" name="password_confirmation" type="password" value="" autocomplete="new-password" data-new-password-field disabled>
                                @error('password_confirmation')
                                    <div class="alert alert-danger" style="margin-top:10px;">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                @else
                    <x-form-input label="Mật khẩu mới (không bắt buộc)" name="password" type="password" value="" autocomplete="new-password" />
                    <x-form-input label="Nhập lại mật khẩu mới" name="password_confirmation" type="password" value="" autocomplete="new-password" />
                @endif
            </div>

            <div class="summary-actions">
                <button class="ghost-btn" type="submit">{{ $isSelfEdit ? 'Cập nhật thông tin' : 'Cập nhật thông tin người dùng' }}</button>
            </div>
        </form>
    </div>

    @if ($isSelfEdit)
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const toggleButton = document.querySelector('button[data-password-toggle]');
                const passwordPanel = document.querySelector('[data-password-panel]');
                const currentPasswordInput = document.querySelector('input[data-current-password-field]');
                const newPasswordInputs = Array.from(document.querySelectorAll('input[data-new-password-field]'));

                if (!toggleButton || !passwordPanel || !currentPasswordInput || newPasswordInputs.length === 0) {
                    return;
                }

                const openLabel = toggleButton.dataset.labelOpen || 'Hủy đổi mật khẩu';
                const closeLabel = toggleButton.dataset.labelClose || 'Đổi mật khẩu';

                const syncPasswordStep = () => {
                    const hasCurrentPassword = currentPasswordInput.value.trim().length > 0;

                    newPasswordInputs.forEach((input) => {
                        input.disabled = !hasCurrentPassword;
                    });
                };

                const setPanelState = (isOpen) => {
                    passwordPanel.hidden = !isOpen;
                    toggleButton.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
                    toggleButton.textContent = isOpen ? openLabel : closeLabel;

                    if (!isOpen) {
                        currentPasswordInput.value = '';

                        newPasswordInputs.forEach((input) => {
                            input.value = '';
                            input.disabled = true;
                        });

                        return;
                    }

                    syncPasswordStep();
                    currentPasswordInput.focus();
                };

                syncPasswordStep();
                window.setTimeout(syncPasswordStep, 250);
                currentPasswordInput.addEventListener('input', syncPasswordStep);

                toggleButton.addEventListener('click', () => {
                    setPanelState(passwordPanel.hidden);
                });
            });
        </script>
    @endif
@endsection