<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/connect.php';
require_once __DIR__ . '/../../config/auth.php';

yeu_cau_vai_tro(['Admin', 'NhanVien']);
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'errors' => ['Phương thức không hợp lệ.']], JSON_UNESCAPED_UNICODE);
    exit;
}

yeu_cau_csrf_token();

// Chỉ nhận chuỗi từ form; dữ liệu gửi dạng mảng sẽ được xem là không hợp lệ.
$id = filter_var($_POST['id_dau_moi'] ?? '', FILTER_VALIDATE_INT);
$ma_dau_moi = isset($_POST['ma_dau_moi']) && is_string($_POST['ma_dau_moi'])
    ? strtoupper(trim($_POST['ma_dau_moi']))
    : '';
$ten_dau_moi = isset($_POST['ten_dau_moi']) && is_string($_POST['ten_dau_moi'])
    ? trim($_POST['ten_dau_moi'])
    : '';
$loai_dau_moi = isset($_POST['loai_dau_moi']) && is_string($_POST['loai_dau_moi'])
    ? trim($_POST['loai_dau_moi'])
    : '';
$nguoi_lien_he = isset($_POST['nguoi_lien_he']) && is_string($_POST['nguoi_lien_he'])
    ? trim($_POST['nguoi_lien_he'])
    : '';
$so_dien_thoai = isset($_POST['so_dien_thoai']) && is_string($_POST['so_dien_thoai'])
    ? trim($_POST['so_dien_thoai'])
    : '';
$dia_chi = isset($_POST['dia_chi']) && is_string($_POST['dia_chi'])
    ? trim($_POST['dia_chi'])
    : '';
$id_san_pham = $_POST['id_san_pham'] ?? '';
$id_san_pham = is_string($id_san_pham) ? trim($id_san_pham) : '';
$ghi_chu = isset($_POST['ghi_chu']) && is_string($_POST['ghi_chu'])
    ? trim($_POST['ghi_chu'])
    : '';
$errors = [];

if ($id === false || $id <= 0) {
    $errors[] = 'ID đầu mối không hợp lệ.';
}
if (preg_match('/^[A-Z0-9_-]{1,30}$/', $ma_dau_moi) !== 1) {
    $errors[] = 'Mã đầu mối chỉ gồm chữ cái, chữ số, dấu gạch ngang hoặc gạch dưới; tối đa 30 ký tự.';
}
if ($ten_dau_moi === '' || mb_strlen($ten_dau_moi, 'UTF-8') > 150
    || preg_match('/[\p{L}\p{N}]/u', $ten_dau_moi) !== 1) {
    $errors[] = 'Tên đầu mối không được để trống, chỉ gồm ký tự đặc biệt hoặc quá 150 ký tự.';
}
if (!in_array($loai_dau_moi, ['THU_MUA', 'XUAT_BAN'], true)) {
    $errors[] = 'Loại đầu mối không hợp lệ.';
}
if ($nguoi_lien_he === '' || mb_strlen($nguoi_lien_he, 'UTF-8') > 100
    || preg_match('/[\p{L}\p{N}]/u', $nguoi_lien_he) !== 1) {
    $errors[] = 'Tên người liên hệ không hợp lệ.';
}
if (preg_match('/^0[35789][0-9]{8}$/', $so_dien_thoai) !== 1) {
    $errors[] = 'Số điện thoại phải là số di động Việt Nam gồm 10 chữ số.';
}
if ($dia_chi === '' || mb_strlen($dia_chi, 'UTF-8') > 255
    || preg_match('/[\p{L}\p{N}]/u', $dia_chi) !== 1) {
    $errors[] = 'Địa chỉ không được để trống, chỉ gồm ký tự đặc biệt hoặc quá 255 ký tự.';
}
if ($ghi_chu !== '' && (mb_strlen($ghi_chu, 'UTF-8') > 5000
    || preg_match('/[\p{L}\p{N}]/u', $ghi_chu) !== 1)) {
    $errors[] = 'Ghi chú không hợp lệ hoặc quá 5.000 ký tự.';
}

$id_san_pham_db = null;
if ($id_san_pham !== '') {
    $id_san_pham_db = filter_var($id_san_pham, FILTER_VALIDATE_INT);
    if ($id_san_pham_db === false || $id_san_pham_db <= 0) {
        $errors[] = 'Sản phẩm quan tâm không hợp lệ.';
    }
}

if ($errors !== []) {
    echo json_encode(['ok' => false, 'errors' => $errors], JSON_UNESCAPED_UNICODE);
    exit;
}

try {
    // Kiểm tra đầu mối trước khi sửa và tránh trùng mã.
    $check = $pdo->prepare(
        'SELECT id_dau_moi FROM dau_moi
         WHERE id_dau_moi = :id AND trang_thai = 1'
    );
    $check->execute([':id' => $id]);
    if ($check->fetchColumn() === false) {
        http_response_code(404);
        echo json_encode(['ok' => false, 'errors' => ['Đầu mối không tồn tại hoặc đã vào thùng rác.']], JSON_UNESCAPED_UNICODE);
        exit;
    }

    $check = $pdo->prepare(
        'SELECT id_dau_moi FROM dau_moi
         WHERE ma_dau_moi = :ma AND id_dau_moi <> :id'
    );
    $check->execute([':ma' => $ma_dau_moi, ':id' => $id]);
    if ($check->fetchColumn() !== false) {
        echo json_encode(['ok' => false, 'errors' => ['Mã đầu mối đã tồn tại. Vui lòng nhập mã khác.']], JSON_UNESCAPED_UNICODE);
        exit;
    }

    if ($id_san_pham_db !== null) {
        $check = $pdo->prepare(
            'SELECT id_san_pham FROM san_pham
             WHERE id_san_pham = :id AND trang_thai = 1'
        );
        $check->execute([':id' => $id_san_pham_db]);
        if ($check->fetchColumn() === false) {
            echo json_encode(['ok' => false, 'errors' => ['Sản phẩm quan tâm không tồn tại hoặc đã ngừng hoạt động.']], JSON_UNESCAPED_UNICODE);
            exit;
        }
    }

    $update = $pdo->prepare(
        'UPDATE dau_moi
         SET ma_dau_moi = :ma, ten_dau_moi = :ten, loai_dau_moi = :loai,
             nguoi_lien_he = :nguoi_lien_he, so_dien_thoai = :so_dien_thoai,
             dia_chi = :dia_chi, id_san_pham = :id_san_pham, ghi_chu = :ghi_chu
         WHERE id_dau_moi = :id AND trang_thai = 1'
    );
    $update->execute([
        ':ma' => $ma_dau_moi,
        ':ten' => $ten_dau_moi,
        ':loai' => $loai_dau_moi,
        ':nguoi_lien_he' => $nguoi_lien_he,
        ':so_dien_thoai' => $so_dien_thoai,
        ':dia_chi' => $dia_chi,
        ':id_san_pham' => $id_san_pham_db,
        ':ghi_chu' => $ghi_chu !== '' ? $ghi_chu : null,
        ':id' => $id,
    ]);

    ghi_log($pdo, 'CAP_NHAT', 'dau_moi', (string)$id, 'Cập nhật đầu mối ' . $ma_dau_moi);
    echo json_encode(['ok' => true], JSON_UNESCAPED_UNICODE);
} catch (PDOException $e) {
    error_log('Lỗi cập nhật đầu mối: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['ok' => false, 'errors' => ['Không thể cập nhật đầu mối. Vui lòng thử lại.']], JSON_UNESCAPED_UNICODE);
}
