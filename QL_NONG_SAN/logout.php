<?php
declare(strict_types=1);

require_once __DIR__ . '/config/connect.php';
require_once __DIR__ . '/config/auth.php';

if (isset($_SESSION['user']) && is_array($_SESSION['user'])) {
    ghi_log($pdo, 'DANG_XUAT', 'tai_khoan', (string)($_SESSION['user']['ten_dang_nhap'] ?? ''), 'Đăng xuất khỏi hệ thống quản trị');
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 1. Xóa sạch toàn bộ biến trong mảng $_SESSION
$_SESSION = [];

// 2. Xóa cookie phiên làm việc trên trình duyệt (nếu có)
if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params['path'],
        $params['domain'],
        $params['secure'],
        $params['httponly']
    );
}

// 3. Hủy hoàn toàn phiên làm việc trên máy chủ
session_destroy();

// 4. Chuyển hướng về trang đăng nhập
header('Location: ' . BASE_URL . '/login.php');
exit;