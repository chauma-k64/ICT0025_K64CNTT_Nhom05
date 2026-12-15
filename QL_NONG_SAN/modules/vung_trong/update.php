<?php
// 1. Nạp kết nối PDO và kiểm tra quyền
require_once __DIR__ . '/../../config/connect.php';
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../includes/input_validation.php';
yeu_cau_vai_tro(['Admin', 'NhanVien']);

// 2. Chỉ tiếp nhận dữ liệu gửi qua phương thức POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit;
}
yeu_cau_csrf_token();

$errors         = [];
$id_vung_trong  = (int)($_POST['id_vung_trong'] ?? 0);
$ma_vung_trong  = strtoupper(du_lieu_chuoi_post('ma_vung_trong'));
$ten_vung_trong = du_lieu_chuoi_post('ten_vung_trong');
$ban            = du_lieu_chuoi_post('ban');
$xa             = du_lieu_chuoi_post('xa');
$tinh           = du_lieu_chuoi_post('tinh');
$mo_ta          = du_lieu_chuoi_post('mo_ta');

// 3. Kiểm tra ID và dữ liệu từng trường
if ($id_vung_trong <= 0) {
    $errors[] = "ID vùng trồng không hợp lệ.";
}
if (!du_lieu_ma_hop_le($ma_vung_trong)) {
    $errors[] = 'Mã vùng trồng chỉ được chứa chữ cái, chữ số, dấu gạch ngang hoặc dấu gạch dưới, tối đa 30 ký tự.';
}
if (!du_lieu_text_hop_le($ten_vung_trong, 150)) {
    $errors[] = "Tên vùng trồng không được để trống hoặc chỉ nhập ký tự đặc biệt.";
}
if (!du_lieu_text_hop_le($ban, 100)) {
    $errors[] = "Tên bản / tiểu khu không được để trống hoặc chỉ nhập ký tự đặc biệt.";
}
if (!du_lieu_text_hop_le($xa, 100)) {
    $errors[] = "Tên xã / phường không được để trống hoặc chỉ nhập ký tự đặc biệt.";
}
if (!du_lieu_text_hop_le($tinh, 100)) {
    $errors[] = "Tên tỉnh không được để trống hoặc chỉ nhập ký tự đặc biệt.";
}
if (!du_lieu_text_hop_le($mo_ta, 5000)) {
    $errors[] = "Mô tả vùng trồng không được để trống hoặc chỉ nhập ký tự đặc biệt.";
}

// 4. Nếu !empty($errors): trả về JSON để hiển thị lỗi ngay trên Modal Sửa
if (!empty($errors)) {
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode([
        'ok'     => false,
        'errors' => $errors,
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

header('Content-Type: application/json; charset=utf-8');

try {
    $check = $pdo->prepare(
        'SELECT 1 FROM vung_trong
         WHERE ma_vung_trong = :ma_vung_trong
           AND id_vung_trong <> :id_vung_trong
         LIMIT 1'
    );
    $check->execute([
        ':ma_vung_trong' => $ma_vung_trong,
        ':id_vung_trong' => $id_vung_trong,
    ]);
    if ($check->fetchColumn() !== false) {
        echo json_encode(['ok' => false, 'errors' => ['Mã vùng trồng đã tồn tại. Vui lòng nhập mã khác.']], JSON_UNESCAPED_UNICODE);
        exit;
    }

$sql = "UPDATE vung_trong
        SET ma_vung_trong  = :ma_vung_trong,
            ten_vung_trong = :ten_vung_trong,
            ban            = :ban,
            xa             = :xa,
            tinh           = :tinh,
            mo_ta          = :mo_ta
        WHERE id_vung_trong = :id_vung_trong AND trang_thai = 1";
$stmt = $pdo->prepare($sql);
$stmt->execute([
    ':ma_vung_trong'  => $ma_vung_trong,
    ':ten_vung_trong' => $ten_vung_trong,
    ':ban'            => $ban,
    ':xa'             => $xa,
    ':tinh'           => $tinh,
    ':mo_ta'          => $mo_ta,
    ':id_vung_trong'  => $id_vung_trong,
]);

if ($stmt->rowCount() === 0) {
    http_response_code(404);
    echo json_encode(['ok' => false, 'errors' => ['Vùng trồng không tồn tại hoặc đã được chuyển vào thùng rác.']], JSON_UNESCAPED_UNICODE);
    exit;
}

ghi_log($pdo, 'CAP_NHAT', 'vung_trong', (string)$id_vung_trong, 'Cập nhật vùng trồng ' . $ma_vung_trong);
echo json_encode(['ok' => true], JSON_UNESCAPED_UNICODE);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'errors' => ['Không thể cập nhật vùng trồng. Vui lòng kiểm tra mã và thử lại.']], JSON_UNESCAPED_UNICODE);
}