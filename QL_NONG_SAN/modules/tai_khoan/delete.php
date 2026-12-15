<?php
require_once __DIR__ . '/../../config/connect.php';
require_once __DIR__ . '/../../config/auth.php';
yeu_cau_vai_tro(['Admin']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_tai_khoan = filter_input(INPUT_POST, 'id_tai_khoan', FILTER_VALIDATE_INT);
    $trang_thai = filter_input(INPUT_POST, 'trang_thai', FILTER_VALIDATE_INT);
    $current_admin_id = (int)$_SESSION['user']['id_tai_khoan'];

    if (
        $id_tai_khoan &&
        $id_tai_khoan !== $current_admin_id &&
        $trang_thai !== false &&
        in_array($trang_thai, [0, 1], true)
    ) {
        $stmt = $pdo->prepare(
            'UPDATE tai_khoan SET trang_thai = :trang_thai
             WHERE id_tai_khoan = :id_tai_khoan'
        );
        $stmt->execute([
            ':trang_thai' => $trang_thai,
            ':id_tai_khoan' => $id_tai_khoan,
        ]);
        if ($stmt->rowCount() > 0) {
            ghi_log(
                $pdo,
                'CAP_NHAT',
                'tai_khoan',
                (string)$id_tai_khoan,
                $trang_thai === 1 ? 'Mở khóa tài khoản' : 'Khóa tài khoản'
            );
        }
    }
}

header('Location: index.php');
exit;
