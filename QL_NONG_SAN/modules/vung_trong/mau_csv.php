<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/auth.php';
yeu_cau_vai_tro(['Admin']);

$filename = 'mau_vung_trong.csv';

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

fclose($output);
