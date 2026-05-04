describe('Hệ thống kiểm thử Đăng nhập (Cypress)', () => {
  const baseUrl = 'http://localhost:8000'; // Đảm bảo bạn đã chạy php artisan serve

  it('Kiểm thử 2 (80%): Đăng nhập thành công với tài khoản đúng', () => {
    cy.visit(`${baseUrl}/login`);

    // Điền thông tin đăng nhập
    // Lưu ý: Bạn cần thay đổi đúng 'username' và 'password' của tài khoản thật trong DB
    cy.get('input[name="username"]').type('testuser');
    cy.get('input[name="password"]').type('password123');

    // Nhấn nút Đăng nhập
    cy.get('button[type="submit"]').click();

    // Kiểm tra xem có chuyển hướng về trang chủ không
    cy.url().should('eq', `${baseUrl}/`);

    // Kiểm tra xem có hiển thị nút Đăng xuất không (xác nhận đã login)
    cy.contains('Đăng xuất').should('be.visible');
  });
});
