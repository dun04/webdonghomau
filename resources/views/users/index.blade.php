@extends('layouts.master')

@section('title', 'Quản lý người dùng')
@section('subtitle', 'Danh sách tài khoản và trạng thái hoạt động')

@section('content')
    @php
        $isTrashedView = request()->boolean('trashed');
    @endphp

    <div class="summary-actions" style="margin-bottom: 12px;">
        <a class="ghost-btn" href="{{ route('users.index') }}">Đang hiển thị</a>
        <a class="ghost-btn" href="{{ route('users.index', ['trashed' => 1]) }}">Đã xóa mềm</a>
    </div>

    <div class="page-panel" style="margin-bottom: 12px;">
        <form method="GET" action="{{ route('users.index') }}" class="admin-form">
            @if ($isTrashedView)
                <input type="hidden" name="trashed" value="1">
            @endif
            <div class="admin-form-columns">
                <div class="field">
                    <label for="search">Tìm kiếm người dùng</label>
                    <input id="search" type="text" name="search" value="{{ request('search') }}" placeholder="Tên, username, email, số điện thoại">
                </div>
                <div class="field" style="display: flex; align-items: end; gap: 8px;">
                    <button class="ghost-btn" type="submit">Tìm</button>
                    <a class="ghost-btn" href="{{ $isTrashedView ? route('users.index', ['trashed' => 1]) : route('users.index') }}">Xóa lọc</a>
                </div>
            </div>
        </form>
    </div>

    <div class="table-card">
        <x-table :headers="['Họ tên', 'Username', 'Email', 'Số điện thoại', 'Vai trò', 'Trạng thái', 'Hành động']">
            @forelse ($users as $user)
                <tr>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->username }}</td>
                    <td>{{ $user->email }}</td>
                    <td>{{ $user->phone ?: '-' }}</td>
                    <td>{{ $user->isAdmin() ? 'Quản trị viên' : 'Người dùng' }}</td>
                    <td>{{ $user->trashed() ? 'Đã xóa mềm' : 'Đang hoạt động' }}</td>
                    <td>
                        <div class="admin-inline-actions">
                            @if ($user->trashed())
                                <form method="POST" action="{{ route('users.restore', $user->id) }}">
                                    @csrf
                                    <button class="ghost-btn" type="submit">Khôi phục</button>
                                </form>
                            @else
                                <a class="ghost-btn" href="{{ route('users.edit', $user) }}">Sửa</a>
                                <form method="POST" action="{{ route('users.destroy', $user) }}" onsubmit="return confirm('Xóa mềm người dùng này?');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="danger-btn" type="submit">Xóa</button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="muted-note">Không có người dùng phù hợp.</td>
                </tr>
            @endforelse
        </x-table>
    </div>

    <div class="pagination">
        {{ $users->links() }}
    </div>
@endsection