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

$id_san_pham = filter_var($_POST['id_san_pham'] ?? null, FILTER_VALIDATE_INT);
if ($id_san_pham === false || $id_san_pham === null || $id_san_pham <= 0) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'errors' => ['Mã sản phẩm không hợp lệ.']], JSON_UNESCAPED_UNICODE);
    exit;
}

try {
    $stmt = $pdo->prepare(
        'UPDATE san_pham SET trang_thai = 0
         WHERE id_san_pham = :id_san_pham AND trang_thai = 1'
    );
    $stmt->execute([':id_san_pham' => $id_san_pham]);

    if ($stmt->rowCount() === 0) {
        http_response_code(404);
        echo json_encode(['ok' => false, 'errors' => ['Không tìm thấy sản phẩm hoặc sản phẩm đã được xóa.']], JSON_UNESCAPED_UNICODE);
        exit;
    }

    ghi_log($pdo, 'XOA_MEM', 'san_pham', (string)$id_san_pham, 'Chuyển sản phẩm vào thùng rác');

    echo json_encode(['ok' => true], JSON_UNESCAPED_UNICODE);
} catch (PDOException $e) {
    error_log('Lỗi xóa mềm sản phẩm: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['ok' => false, 'errors' => ['Không thể xóa sản phẩm do lỗi cơ sở dữ liệu.']], JSON_UNESCAPED_UNICODE);
}
