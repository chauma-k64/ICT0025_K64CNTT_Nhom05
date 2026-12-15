<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/connect.php';
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../includes/input_validation.php';
yeu_cau_vai_tro(['Admin', 'NhanVien']);
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'errors' => ['Phương thức không hợp lệ.']], JSON_UNESCAPED_UNICODE);
    exit;
}
yeu_cau_csrf_token();

$id = filter_var(du_lieu_chuoi_post('id_ho'), FILTER_VALIDATE_INT);
$ma = strtoupper(du_lieu_chuoi_post('ma_ho'));
$ten = du_lieu_chuoi_post('ten_ho');
$chu_ho = du_lieu_chuoi_post('ten_chu_ho');
$phone = du_lieu_chuoi_post('so_dien_thoai');
$dia_chi = du_lieu_chuoi_post('dia_chi_chi_tiet');
$id_vung = filter_var(du_lieu_chuoi_post('id_vung_trong'), FILTER_VALIDATE_INT);
$ngay = du_lieu_chuoi_post('ngay_tham_gia');
$errors = [];

if ($id === false || $id <= 0) {
    $errors[] = 'ID hộ kinh doanh không hợp lệ.';
}
if (!du_lieu_ma_hop_le($ma)) {
    $errors[] = 'Mã hộ chỉ được chứa chữ cái, chữ số, dấu gạch ngang hoặc dấu gạch dưới, tối đa 30 ký tự.';
}
if (!du_lieu_text_hop_le($ten, 150)) {
    $errors[] = 'Tên hộ không hợp lệ hoặc chỉ chứa ký tự đặc biệt.';
}
if (!du_lieu_text_hop_le($chu_ho, 100)) {
    $errors[] = 'Tên chủ hộ không hợp lệ hoặc chỉ chứa ký tự đặc biệt.';
}
if (!du_lieu_sdt_di_dong_hop_le($phone)) {
    $errors[] = 'Số điện thoại phải là số di động Việt Nam gồm 10 chữ số.';
}
if (!du_lieu_text_hop_le($dia_chi, 255)) {
    $errors[] = 'Địa chỉ không hợp lệ hoặc chỉ chứa ký tự đặc biệt.';
}
if ($id_vung === false || $id_vung <= 0) {
    $errors[] = 'Vùng trồng không hợp lệ.';
}
if (!du_lieu_ngay_hop_le($ngay)) {
    $errors[] = 'Ngày tham gia không hợp lệ.';
}
if ($errors !== []) {
    echo json_encode(['ok' => false, 'errors' => $errors], JSON_UNESCAPED_UNICODE);
    exit;
}

try {
    $duplicate = $pdo->prepare(
        'SELECT 1 FROM ho_kinh_doanh WHERE ma_ho = :code AND id_ho <> :id LIMIT 1'
    );
    $duplicate->execute([':code' => $ma, ':id' => $id]);
    if ($duplicate->fetchColumn() !== false) {
        echo json_encode(['ok' => false, 'errors' => ['Mã hộ đã tồn tại.']], JSON_UNESCAPED_UNICODE);
        exit;
    }

    $vung = $pdo->prepare('SELECT 1 FROM vung_trong WHERE id_vung_trong = :id AND trang_thai = 1');
    $vung->execute([':id' => $id_vung]);
    if ($vung->fetchColumn() === false) {
        echo json_encode(['ok' => false, 'errors' => ['Vùng trồng không tồn tại hoặc đã ngừng hoạt động.']], JSON_UNESCAPED_UNICODE);
        exit;
    }

    $stmt = $pdo->prepare(
        'UPDATE ho_kinh_doanh
         SET ma_ho = :code, ten_ho = :name, ten_chu_ho = :owner,
             so_dien_thoai = :phone, dia_chi_chi_tiet = :address,
             id_vung_trong = :area, ngay_tham_gia = :joined
         WHERE id_ho = :id AND trang_thai = 1'
    );
    $stmt->execute([
        ':code' => $ma,
        ':name' => $ten,
        ':owner' => $chu_ho,
        ':phone' => $phone,
        ':address' => $dia_chi,
        ':area' => $id_vung,
        ':joined' => $ngay,
        ':id' => $id,
    ]);

    $exists = $pdo->prepare('SELECT 1 FROM ho_kinh_doanh WHERE id_ho = :id AND trang_thai = 1');
    $exists->execute([':id' => $id]);
    if ($exists->fetchColumn() === false) {
        http_response_code(404);
        echo json_encode(['ok' => false, 'errors' => ['Hộ kinh doanh không tồn tại hoặc đã ngừng hoạt động.']], JSON_UNESCAPED_UNICODE);
        exit;
    }

    ghi_log($pdo, 'CAP_NHAT', 'ho_kinh_doanh', (string)$id, 'Cập nhật hộ kinh doanh ' . $ma);
    echo json_encode(['ok' => true], JSON_UNESCAPED_UNICODE);
} catch (PDOException $e) {
    error_log('Không thể cập nhật hộ kinh doanh: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['ok' => false, 'errors' => ['Không thể cập nhật hộ kinh doanh.']], JSON_UNESCAPED_UNICODE);
}
