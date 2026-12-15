<?php
// 1. Nạp kết nối PDO và kiểm tra quyền
require_once __DIR__ . '/../../config/connect.php';
require_once __DIR__ . '/../../config/auth.php';
yeu_cau_vai_tro(['Admin', 'NhanVien']);

// 2. CHỐT CHẶN BẢO MẬT: Chỉ xử lý khi nhận được yêu cầu POST và có id_dau_moi
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_dau_moi'])) {
    $id_dau_moi = (int)$_POST['id_dau_moi'];

    // Cập nhật trang_thai = 0 (đưa vào thùng rác của bảng dau_moi)
    $sql  = "UPDATE dau_moi SET trang_thai = 0 WHERE id_dau_moi = :id_dau_moi";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id_dau_moi' => $id_dau_moi]);
    if ($stmt->rowCount() > 0) {
        ghi_log($pdo, 'XOA_MEM', 'dau_moi', (string)$id_dau_moi, 'Chuyển đầu mối vào thùng rác');
    }
}

// 3. Quay trở lại trang danh sách chính
header('Location: index.php');
exit;