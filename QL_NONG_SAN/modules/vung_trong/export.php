<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/connect.php';
require_once __DIR__ . '/../../config/auth.php';
yeu_cau_vai_tro(['Admin', 'NhanVien']);

$tu_khoa = trim((string)($_GET['q'] ?? ''));

$where  = ['trang_thai = 1'];
$params = [];

if ($tu_khoa !== '') {
    $where[]  = '(ma_vung_trong LIKE ? OR ten_vung_trong LIKE ? OR ban LIKE ? OR xa LIKE ?)';
    $kw = '%' . $tu_khoa . '%';
    $params[] = $kw;
    $params[] = $kw;
    $params[] = $kw;
    $params[] = $kw;
}

$sql = 'SELECT ma_vung_trong, ten_vung_trong, ban, xa, tinh, mo_ta
        FROM vung_trong
        WHERE ' . implode(' AND ', $where) . '
        ORDER BY id_vung_trong DESC';
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$rows = $stmt->fetchAll();

if (function_exists('ghi_log')) {
    ghi_log($pdo, 'THEM_MOI', 'vung_trong', 'EXPORT_CSV', 'Xuất danh sách ' . count($rows) . ' vùng trồng ra tệp CSV UTF-8');
}

$filename = 'danh_sach_vung_trong_' . date('Ymd_His') . '.csv';

header('Content-Type: text/csv; charset=UTF-8');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Pragma: no-cache');
header('Expires: 0');

$output = fopen('php://output', 'w');
fwrite($output, "\xEF\xBB\xBF");

fputcsv($output, [
    'Mã vùng trồng',
    'Tên vùng trồng',
    'Bản / Tiểu khu',
    'Xã / Phường',
    'Tỉnh',
    'Mô tả',
], ';');

foreach ($rows as $row) {
    fputcsv($output, [
        $row['ma_vung_trong'],
        $row['ten_vung_trong'],
        (string)($row['ban'] ?? ''),
        $row['xa'],
        $row['tinh'],
        (string)($row['mo_ta'] ?? ''),
    ], ';');
}

fclose($output);
exit;
