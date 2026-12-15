<?php
require_once __DIR__ . '/../../config/connect.php';
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../includes/input_validation.php';
yeu_cau_vai_tro(['Admin']);
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'errors' => ['Phương thức không hợp lệ.']], JSON_UNESCAPED_UNICODE);
    exit;
}
yeu_cau_csrf_token();

$id_tai_khoan = filter_input(INPUT_POST, 'id_tai_khoan', FILTER_VALIDATE_INT);
$ten_dang_nhap = strtolower(du_lieu_chuoi_post('ten_dang_nhap'));
$mat_khau = is_string($_POST['mat_khau'] ?? null) ? $_POST['mat_khau'] : '';
$ho_ten = du_lieu_chuoi_post('ho_ten');
$email = strtolower(du_lieu_chuoi_post('email'));
$so_dien_thoai = du_lieu_chuoi_post('so_dien_thoai');
$vai_tro = du_lieu_chuoi_post('vai_tro');
$errors = [];

$current_admin_id = (int)$_SESSION['user']['id_tai_khoan'];
if ($id_tai_khoan === false || $id_tai_khoan === null || $id_tai_khoan <= 0) {
    $errors[] = 'ID tài khoản không hợp lệ.';
} elseif ($id_tai_khoan === $current_admin_id) {
    $errors[] = 'Không thể sửa tài khoản đang đăng nhập tại trang quản lý.';
}
if (!preg_match('/^[a-z0-9._-]{1,50}$/', $ten_dang_nhap)) {
    $errors[] = 'Tên đăng nhập không hợp lệ.';
}
if ($mat_khau !== '' && (strlen($mat_khau) < 6 || strlen($mat_khau) > 255)) {
    $errors[] = 'Mật khẩu mới phải có từ 6 đến 255 ký tự.';
}
if (!du_lieu_text_hop_le($ho_ten, 100)) {
    $errors[] = 'Họ tên không được để trống, chỉ chứa ký tự đặc biệt hoặc vượt quá 100 ký tự.';
}
if (!du_lieu_email_hop_le($email)) {
    $errors[] = 'Email không hợp lệ.';
}
if (!du_lieu_sdt_di_dong_hop_le($so_dien_thoai)) {
    $errors[] = 'Số điện thoại phải là số di động Việt Nam gồm 10 chữ số.';
}
if (!in_array($vai_tro, ['Admin', 'NhanVien'], true)) {
    $errors[] = 'Vai trò không hợp lệ.';
}
if ($errors !== []) {
    echo json_encode(['ok' => false, 'errors' => $errors], JSON_UNESCAPED_UNICODE);
    exit;
}

try {
    $check = $pdo->prepare(
        'SELECT 1 FROM tai_khoan
         WHERE (ten_dang_nhap = :ten_dang_nhap OR email = :email)
           AND id_tai_khoan <> :id_tai_khoan
         LIMIT 1'
    );
    $check->execute([
        ':ten_dang_nhap' => $ten_dang_nhap,
        ':email' => $email,
        ':id_tai_khoan' => $id_tai_khoan,
    ]);
    if ($check->fetchColumn() !== false) {
        echo json_encode(['ok' => false, 'errors' => ['Tên đăng nhập hoặc email đã tồn tại.']], JSON_UNESCAPED_UNICODE);
        exit;
    }

    if ($mat_khau !== '') {
        $sql = 'UPDATE tai_khoan
                SET ten_dang_nhap = :ten_dang_nhap,
                    mat_khau = :mat_khau,
                    ho_ten = :ho_ten,
                    email = :email,
                    so_dien_thoai = :so_dien_thoai,
                    vai_tro = :vai_tro
                WHERE id_tai_khoan = :id_tai_khoan';
        $params = [
            ':ten_dang_nhap' => $ten_dang_nhap,
            ':mat_khau' => password_hash($mat_khau, PASSWORD_DEFAULT),
            ':ho_ten' => $ho_ten,
            ':email' => $email,
            ':so_dien_thoai' => $so_dien_thoai,
            ':vai_tro' => $vai_tro,
            ':id_tai_khoan' => $id_tai_khoan,
        ];
    } else {
        $sql = 'UPDATE tai_khoan
                SET ten_dang_nhap = :ten_dang_nhap,
                    ho_ten = :ho_ten,
                    email = :email,
                    so_dien_thoai = :so_dien_thoai,
                    vai_tro = :vai_tro
                WHERE id_tai_khoan = :id_tai_khoan';
        $params = [
            ':ten_dang_nhap' => $ten_dang_nhap,
            ':ho_ten' => $ho_ten,
            ':email' => $email,
            ':so_dien_thoai' => $so_dien_thoai,
            ':vai_tro' => $vai_tro,
            ':id_tai_khoan' => $id_tai_khoan,
        ];
    }

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    ghi_log($pdo, 'CAP_NHAT', 'tai_khoan', (string)$id_tai_khoan, 'Cập nhật tài khoản ' . $ten_dang_nhap);
    echo json_encode(['ok' => true], JSON_UNESCAPED_UNICODE);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'errors' => ['Không thể cập nhật tài khoản.']], JSON_UNESCAPED_UNICODE);
}
