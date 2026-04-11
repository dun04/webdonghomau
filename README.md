# Website quản lý bán đồng hồ

Đây là dự án website quản lý bán đồng hồ được xây dựng bằng Laravel, phục vụ quản lý sản phẩm, danh mục, thương hiệu, khách hàng, đơn hàng và thống kê tổng quan.

## Thành viên nhóm

| STT | Họ và tên | Mã sinh viên |
| --- | --- | --- |
| 1 | Nguyễn Tấn Dũng | 20221006 |
| 2 | Nguyễn Thành Đạt | 20221080 |
| 3 | Quàng Văn Thiêm | 20221002 |
| 4 | Ngô Anh Quân | 20221071 |
| 5 | Trần Thị Hoàng Quỳnh | 20221008 |

## Chức năng chính

- Quản lý sản phẩm đồng hồ
- Quản lý danh mục và thương hiệu
- Quản lý khách hàng
- Quản lý đơn hàng và chi tiết đơn hàng
- Đánh giá sản phẩm
- Thống kê dashboard
- Tìm kiếm, lọc, sắp xếp dữ liệu
- Hỗ trợ xóa mềm và khôi phục dữ liệu

## Công nghệ sử dụng

- PHP 8.2+
- Laravel 11
- MySQL/MariaDB (hoặc hệ quản trị CSDL khác được cấu hình trong file .env)

## Hướng dẫn chạy dự án

1. Cài đặt thư viện PHP qua Composer.

```bash
composer install
```

2. Tạo file cấu hình môi trường từ mẫu.

```bash
copy .env.example .env
```

3. Cập nhật thông tin kết nối cơ sở dữ liệu trong file .env.

4. Tạo khóa ứng dụng Laravel.

```bash
php artisan key:generate
```

5. Chạy migration để tạo bảng dữ liệu.

```bash
php artisan migrate
```

6. Tạo liên kết thư mục lưu trữ (nếu dùng ảnh sản phẩm từ storage).

```bash
php artisan storage:link
```

7. Khởi chạy server phát triển.

```bash
php artisan serve
```

8. Mở trình duyệt và truy cập địa chỉ hiển thị trên terminal (thường là http://127.0.0.1:8000).

## Ghi chú

- Nếu bạn đã import sẵn dữ liệu từ file webbandongho.sql, có thể gặp lỗi bảng đã tồn tại khi chạy migrate.
- Trong trường hợp đó, hãy kiểm tra trạng thái CSDL trước khi migrate toàn bộ.