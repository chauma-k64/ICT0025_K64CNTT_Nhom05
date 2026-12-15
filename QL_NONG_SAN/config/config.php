<?php
declare(strict_types=1); // Bật chế độ kiểm tra kiểu dữ liệu nghiêm ngặt của PHP hiện đại

// 1. Thông tin hiển thị chung của hệ thống
define('APP_NAME', 'HỢP TÁC XÃ NHÓM 05');
define('BASE_URL', '/QL_NONG_SAN'); // Tên thư mục dự án trong htdocs (nếu đổi tên thư mục thì sửa ở đây)
define('APP_ORIGIN', rtrim((string)(getenv('APP_ORIGIN') ?: 'http://localhost'), '/'));

// 2. Thông số kết nối Cơ sở dữ liệu MySQL (XAMPP mặc định)
define('DB_HOST', 'localhost');
define('DB_NAME', 'quanly_nong_san');   // Tên CSDL bạn đã tạo trong phpMyAdmin
define('DB_USER', 'root');          // Tài khoản mặc định của XAMPP
define('DB_PASS', '');              // Mật khẩu mặc định của XAMPP (để trống)
define('DB_CHARSET', 'utf8mb4');    // Bảng mã hỗ trợ đầy đủ tiếng Việt có dấu và biểu tượng