<?php
// 1. Nạp kết nối PDO và kiểm tra quyền
require_once __DIR__ . '/../../config/connect.php';
require_once __DIR__ . '/../../config/auth.php';
yeu_cau_vai_tro(['Admin', 'NhanVien']);

// 2. CHỐT CHẶN BẢO MẬT: Chỉ nhận yêu cầu xóa mềm qua POST
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_vung_trong'])) {
    $id_vung_trong = (int)$_POST['id_vung_trong'];

    // Cập nhật trang_thai = 0 (chuyển vào thùng rác)
    $sql  = "UPDATE vung_trong SET trang_thai = 0 WHERE id_vung_trong = :id_vung_trong";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id_vung_trong' => $id_vung_trong]);
    if ($stmt->rowCount() > 0) {
        ghi_log($pdo, 'XOA_MEM', 'vung_trong', (string)$id_vung_trong, 'Chuyển vùng trồng vào thùng rác');
    }
}

// 3. Quay trở lại trang danh sách chính
header('Location: index.php');
exit;