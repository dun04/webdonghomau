<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Kiểm thử API 2.1: Kiểm tra lỗi khi gọi API Chat mà không truyền tin nhắn
     */
    public function test_ai_chat_api_requires_message(): void
    {
        // Gửi request POST đến API mà không có dữ liệu
        $response = $this->postJson('/ai/chat', []);

        // Kiểm tra lỗi Validation (thường trả về 422 Unprocessable Entity)
        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['message']);
    }

    /**
     * Kiểm thử API 2.2: Kiểm tra phản hồi thành công từ AI Chat
     */
    public function test_ai_chat_api_returns_success_response(): void
    {
        // Giả lập người dùng đã đăng nhập (vì API chat thường yêu cầu auth)
        $user = User::factory()->create();
        $this->actingAs($user);

        // Gửi tin nhắn đến API
        $response = $this->postJson('/ai/chat', [
            'message' => 'Chào bạn, shop có đồng hồ nam không?'
        ]);

        // Kiểm tra kết quả: HTTP 200 và có cấu trúc JSON mong muốn
        $response->assertStatus(200);
        $response->assertJsonStructure([
            'reply'
        ]);
    }
}
