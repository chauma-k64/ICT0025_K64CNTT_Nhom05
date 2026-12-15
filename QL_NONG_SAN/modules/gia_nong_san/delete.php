<?php
require_once __DIR__ . '/../../config/connect.php';
require_once __DIR__ . '/../../config/auth.php';
yeu_cau_vai_tro(['Admin', 'NhanVien']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_gia = filter_input(INPUT_POST, 'id_gia', FILTER_VALIDATE_INT);

    if ($id_gia) {
        $stmt = $pdo->prepare('DELETE FROM gia_nong_san WHERE id_gia = :id');
        $stmt->execute([':id' => $id_gia]);

        if ($stmt->rowCount() > 0) {
            ghi_log($pdo, 'XOA_VINH_VIEN', 'gia_nong_san', (string)$id_gia, 'Xóa giá nông sản');
        }
    }
}

header('Location: index.php');
