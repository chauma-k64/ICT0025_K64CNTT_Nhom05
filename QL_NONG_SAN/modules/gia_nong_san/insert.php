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

$id_san_pham = filter_var(du_lieu_chuoi_post('id_san_pham'), FILTER_VALIDATE_INT);
$loai_gia = du_lieu_chuoi_post('loai_gia');
$gia_raw = du_lieu_chuoi_post('gia');
$ngay_ap_dung = du_lieu_chuoi_post('ngay_ap_dung');
$ngay_ket_thuc = du_lieu_chuoi_post('ngay_ket_thuc');
$ghi_chu = du_lieu_chuoi_post('ghi_chu');
$errors = [];

if ($id_san_pham === false || $id_san_pham <= 0) {
    $errors[] = 'Sản phẩm không hợp lệ.';
}
if (!in_array($loai_gia, ['MUA', 'BAN'], true)) {
    $errors[] = 'Loại giá không hợp lệ.';
}
if (!du_lieu_so_thap_phan_hop_le($gia_raw, 10)) {
    $errors[] = 'Giá phải là số không âm, tối đa 10 chữ số nguyên và 2 chữ số thập phân.';
}
if (!du_lieu_ngay_hop_le($ngay_ap_dung)) {
    $errors[] = 'Ngày áp dụng không hợp lệ.';
}
if ($ngay_ket_thuc !== '' && !du_lieu_ngay_hop_le($ngay_ket_thuc)) {
    $errors[] = 'Ngày kết thúc không hợp lệ.';
} elseif ($ngay_ket_thuc !== '' && $ngay_ket_thuc < $ngay_ap_dung) {
    $errors[] = 'Ngày kết thúc phải bằng hoặc sau ngày áp dụng.';
}
if (!du_lieu_text_hop_le($ghi_chu, 5000, false)) {
    $errors[] = 'Ghi chú không hợp lệ.';
}
if ($errors !== []) {
    echo json_encode(['ok' => false, 'errors' => $errors], JSON_UNESCAPED_UNICODE);
    exit;
}

try {
    $product = $pdo->prepare('SELECT 1 FROM san_pham WHERE id_san_pham = :id AND trang_thai = 1');
    $product->execute([':id' => $id_san_pham]);
    if ($product->fetchColumn() === false) {
        echo json_encode(['ok' => false, 'errors' => ['Sản phẩm không tồn tại hoặc đã ngừng hoạt động.']], JSON_UNESCAPED_UNICODE);
        exit;
    }

    $duplicate = $pdo->prepare(
        'SELECT 1 FROM gia_nong_san
         WHERE id_san_pham = :product AND loai_gia = :type AND ngay_ap_dung = :date
         LIMIT 1'
    );
    $duplicate->execute([
        ':product' => $id_san_pham,
        ':type' => $loai_gia,
        ':date' => $ngay_ap_dung,
    ]);
    if ($duplicate->fetchColumn() !== false) {
        echo json_encode(['ok' => false, 'errors' => ['Đã có giá cùng loại cho sản phẩm vào ngày áp dụng này.']], JSON_UNESCAPED_UNICODE);
        exit;
    }

    $stmt = $pdo->prepare(
        'INSERT INTO gia_nong_san
         (id_san_pham, loai_gia, gia, ngay_ap_dung, ngay_ket_thuc, id_tai_khoan, ghi_chu)
         VALUES (:product, :type, :price, :start_date, :end_date, :account, :note)'
    );
    $stmt->execute([
        ':product' => $id_san_pham,
        ':type' => $loai_gia,
        ':price' => $gia_raw,
        ':start_date' => $ngay_ap_dung,
        ':end_date' => $ngay_ket_thuc !== '' ? $ngay_ket_thuc : null,
        ':account' => (int)$_SESSION['user']['id_tai_khoan'],
        ':note' => $ghi_chu !== '' ? $ghi_chu : null,
    ]);

    ghi_log($pdo, 'THEM_MOI', 'gia_nong_san', (string)$pdo->lastInsertId(), 'Thêm giá nông sản mới');
    echo json_encode(['ok' => true], JSON_UNESCAPED_UNICODE);
} catch (PDOException $e) {
    error_log('Không thể thêm giá nông sản: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['ok' => false, 'errors' => ['Không thể lưu giá nông sản.']], JSON_UNESCAPED_UNICODE);
}
