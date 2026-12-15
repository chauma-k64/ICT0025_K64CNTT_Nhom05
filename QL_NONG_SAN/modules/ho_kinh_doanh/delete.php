<?php
require_once __DIR__ . '/../../config/connect.php';
require_once __DIR__ . '/../../config/auth.php';
yeu_cau_vai_tro(['Admin', 'NhanVien']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_ho = filter_input(INPUT_POST, 'id_ho', FILTER_VALIDATE_INT);

    if ($id_ho) {
        $stmt = $pdo->prepare(
            'UPDATE ho_kinh_doanh
             SET trang_thai = 0
             WHERE id_ho = :id'
        );
        $stmt->execute([':id' => $id_ho]);

        if ($stmt->rowCount() > 0) {
            ghi_log($pdo, 'XOA_MEM', 'ho_kinh_doanh', (string)$id_ho, 'Chuyển hộ kinh doanh vào thùng rác');
        }
    }
}

header('Location: index.php');
