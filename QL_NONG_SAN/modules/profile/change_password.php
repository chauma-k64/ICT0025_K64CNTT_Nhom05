<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/connect.php';
require_once __DIR__ . '/../../config/auth.php';
yeu_cau_vai_tro(['Admin', 'NhanVien']);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Phương thức không hợp lệ.');
}

yeu_cau_csrf_token();

$account_id = (int)($_SESSION['user']['id_tai_khoan'] ?? 0);
$current_password = is_string($_POST['mat_khau_hien_tai'] ?? null) ? $_POST['mat_khau_hien_tai'] : '';
$new_password = is_string($_POST['mat_khau_moi'] ?? null) ? $_POST['mat_khau_moi'] : '';
$confirm_password = is_string($_POST['xac_nhan_mat_khau'] ?? null) ? $_POST['xac_nhan_mat_khau'] : '';
$errors = [];

if ($current_password === '') {
    $errors[] = 'Vui lòng nhập mật khẩu hiện tại.';
}
if (mb_strlen($new_password, 'UTF-8') < 8 || strlen($new_password) > 72) {
    $errors[] = 'Mật khẩu mới cần ít nhất 8 ký tự và không vượt quá 72 byte UTF-8.';
}
if ($new_password !== $confirm_password) {
    $errors[] = 'Mật khẩu xác nhận không khớp.';
}

if ($errors === []) {
    $password_stmt = $pdo->prepare(
        'SELECT mat_khau
         FROM tai_khoan
         WHERE id_tai_khoan = :id AND trang_thai = 1
         LIMIT 1'
    );
    $password_stmt->execute([':id' => $account_id]);
    $current_hash = $password_stmt->fetchColumn();

    if (!is_string($current_hash) || !password_verify($current_password, $current_hash)) {
        $errors[] = 'Mật khẩu hiện tại không chính xác.';
    } elseif (password_verify($new_password, $current_hash)) {
        $errors[] = 'Mật khẩu mới phải khác mật khẩu hiện tại.';
    }
}

if ($errors === []) {
    try {
        $update_stmt = $pdo->prepare(
            'UPDATE tai_khoan
             SET mat_khau = :mat_khau
             WHERE id_tai_khoan = :id AND trang_thai = 1'
        );
        $update_stmt->execute([
            ':mat_khau' => password_hash($new_password, PASSWORD_DEFAULT),
            ':id' => $account_id,
        ]);

        session_regenerate_id(true);
        ghi_log($pdo, 'CAP_NHAT', 'tai_khoan', (string)$account_id, 'Đổi mật khẩu cá nhân');
        $_SESSION['profile_password_notice'] = [
            'type' => 'success',
            'message' => 'Đổi mật khẩu thành công.',
        ];
    } catch (PDOException $e) {
        error_log('Không thể đổi mật khẩu: ' . $e->getMessage());
        $errors[] = 'Không thể đổi mật khẩu lúc này. Vui lòng thử lại.';
    }
}

if ($errors !== []) {
    $_SESSION['profile_password_notice'] = [
        'type' => 'error',
        'message' => implode(' ', $errors),
    ];
}

header('Location: index.php#doi-mat-khau');
exit;
