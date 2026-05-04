<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class SimpleWebTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Kiểm thử 1: Kiểm tra trang chủ có hoạt động không
     */
    public function test_homepage_is_accessible(): void
    {
        // 1. Mở trình duyệt (mô phỏng) và truy cập địa chỉ web
        $response = $this->get('/');

        // 2. Kiểm tra kết quả: HTTP 200 (OK)
        $response->assertStatus(200);

        // 3. Kiểm tra xem có hiện tên shop không
        $response->assertSee('Watch Store');
    }

    /**
     * Kiểm thử 2 (80%): Kiểm thử đăng nhập thành công
     * "Người dùng ma" tự điền user/pass và nhấn nút
     */
    public function test_user_can_login_with_correct_credentials(): void
    {
        // Tạo một người dùng mẫu trong database để test
        $user = User::factory()->create([
            'username' => 'testuser',
            'password' => Hash::make('password123'),
        ]);

        // 1. "Người dùng ma" đi tới trang đăng nhập
        // 2. Tự điền user/pass và nhấn nút Đăng nhập (gửi request POST)
        $response = $this->post('/login', [
            'username' => 'testuser',
            'password' => 'password123',
        ]);

        // 3. Kiểm tra kết quả
        // Sau khi đăng nhập xong thường sẽ redirect về trang chủ
        $response->assertRedirect('/');

        // Kiểm tra xem đã đăng nhập thành công chưa
        $this->assertAuthenticatedAs($user);

        // Truy cập trang chủ sau khi đăng nhập để xem nút Đăng xuất (xác nhận đã login)
        $this->get('/')->assertSee('Đăng xuất');
    }

    /**
     * Kiểm thử 3 (20%): Kiểm thử đăng nhập thất bại
     * "Người dùng ma" điền sai mật khẩu
     */
    public function test_user_cannot_login_with_incorrect_password(): void
    {
        // Tạo người dùng mẫu
        User::factory()->create([
            'username' => 'wronguser',
            'password' => Hash::make('correct_password'),
        ]);

        // 1. "Người dùng ma" điền sai mật khẩu
        $response = $this->post('/login', [
            'username' => 'wronguser',
            'password' => 'incorrect_password',
        ]);

        // 2. Kiểm tra kết quả: Không được đăng nhập (vẫn là guest)
        $this->assertGuest();

        // 3. Kiểm tra xem có hiện thông báo lỗi không (tùy vào cách bạn xử lý lỗi)
        // Thông thường Laravel sẽ redirect lại trang login với lỗi trong session
        $response->assertSessionHasErrors('username');
    }
}
