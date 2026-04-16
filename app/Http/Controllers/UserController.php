<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class UserController extends Controller
{
    public function profile(): View
    {
        $currentUser = Auth::user();
        abort_unless($currentUser instanceof User, 403);

        return view('users.profile', [
            'profile_user' => $currentUser,
        ]);
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $currentUser = Auth::user();
        abort_unless($currentUser instanceof User, 403);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:255', 'unique:users,username,' . $currentUser->id],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,' . $currentUser->id],
            'phone' => ['nullable', 'string', 'max:255'],
            'shipping_city' => ['nullable', 'in:ha_noi,ho_chi_minh,da_nang'],
            'shipping_ward' => ['nullable', 'string', 'max:255'],
            'shipping_street' => ['nullable', 'string', 'max:255'],
            'shipping_note' => ['nullable', 'string', 'max:500'],
            'current_password' => ['nullable', 'required_with:password', 'current_password'],
            'password' => ['nullable', 'string', 'min:6', 'confirmed'],
        ]);

        $payload = [
            'name' => $data['name'],
            'username' => $data['username'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?: null,
            'shipping_city' => $data['shipping_city'] ?: null,
            'shipping_ward' => $data['shipping_ward'] ?: null,
            'shipping_street' => $data['shipping_street'] ?: null,
            'shipping_note' => $data['shipping_note'] ?: null,
        ];

        if (! empty($data['password'])) {
            $payload['password'] = Hash::make($data['password']);
        }

        $currentUser->update($payload);

        return redirect()->route('profile')->with('success', 'Đã cập nhật thông tin cá nhân.');
    }

    public function index(Request $request): View
    {
        $this->ensureAdmin();

        $query = User::query()->latest();

        if ($request->boolean('trashed')) {
            $query->withTrashed()->onlyTrashed();
        }

        if ($request->filled('search')) {
            $search = $request->string('search')->toString();

            $query->where(function ($builder) use ($search): void {
                $builder->where('name', 'like', "%{$search}%")
                    ->orWhere('username', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        return view('users.index', [
            'users' => $query->paginate(6)->withQueryString(),
        ]);
    }

    public function destroy(User $user): RedirectResponse
    {
        $this->ensureAdmin();

        $currentUser = Auth::user();

        if ($currentUser instanceof User && $currentUser->is($user)) {
            return redirect()
                ->route('users.index')
                ->with('error', 'Không thể xóa tài khoản đang đăng nhập.');
        }

        $user->delete();

        return redirect()->route('users.index')->with('success', 'Đã xóa mềm người dùng.');
    }

    public function edit(User $user): View
    {
        $this->ensureAdmin();

        abort_if($user->trashed(), 404);

        $currentUser = Auth::user();
        $isSelfEdit = $currentUser instanceof User && $currentUser->is($user);

        return view('users.edit', [
            'managed_user' => $user,
            'is_self_edit' => $isSelfEdit,
        ]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $this->ensureAdmin();

        abort_if($user->trashed(), 404);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:255', 'unique:users,username,' . $user->id],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'phone' => ['nullable', 'string', 'max:255'],
            'role' => ['required', 'in:user,admin'],
            'password' => ['nullable', 'string', 'min:6', 'confirmed'],
        ]);

        $currentUser = Auth::user();
        $isSelfEdit = $currentUser instanceof User && $currentUser->is($user);

        if ($isSelfEdit && ! empty($data['password'])) {
            $request->validate([
                'current_password' => ['required', 'current_password'],
            ]);
        }

        if ($isSelfEdit && $data['role'] !== 'admin') {
            return back()->withErrors([
                'role' => 'Không thể tự chuyển tài khoản hiện tại thành người dùng thường.',
            ])->withInput();
        }

        $payload = [
            'name' => $data['name'],
            'username' => $data['username'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?: null,
            'role' => $data['role'],
        ];

        if (! empty($data['password'])) {
            $payload['password'] = Hash::make($data['password']);
        }

        $user->update($payload);

        if ($isSelfEdit) {
            return redirect()
                ->route('users.edit', $user)
                ->with('success', 'Đã cập nhật thông tin cá nhân.');
        }

        return redirect()->route('users.index')->with('success', 'Đã cập nhật người dùng.');
    }

    public function restore(int $userId): RedirectResponse
    {
        $this->ensureAdmin();

        User::withTrashed()->whereKey($userId)->restore();

        return redirect()->route('users.index')->with('success', 'Đã khôi phục người dùng.');
    }

    private function ensureAdmin(): void
    {
        $currentUser = Auth::user();

        abort_unless($currentUser instanceof User && $currentUser->isAdmin(), 403);
    }
}