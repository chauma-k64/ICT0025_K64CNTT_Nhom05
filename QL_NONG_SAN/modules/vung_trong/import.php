<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/connect.php';
require_once __DIR__ . '/../../config/auth.php';

// Phân quyền: Chỉ Admin mới được phép nhập hàng loạt từ CSV
yeu_cau_vai_tro(['Admin']);
yeu_cau_csrf_token();

header('Content-Type: application/json; charset=utf-8');

if (empty($_FILES['file_csv']['name']) || $_FILES['file_csv']['error'] !== UPLOAD_ERR_OK) {
    echo json_encode(['ok' => false, 'errors' => ['Vui lòng chọn tệp .csv hợp lệ để tải lên.']], JSON_UNESCAPED_UNICODE);
    exit;
}

$ext = strtolower(pathinfo((string)$_FILES['file_csv']['name'], PATHINFO_EXTENSION));
if ($ext !== 'csv') {
    echo json_encode(['ok' => false, 'errors' => ['Chỉ chấp nhận tệp có định dạng .csv (UTF-8).']], JSON_UNESCAPED_UNICODE);
    exit;
}

if ((int)$_FILES['file_csv']['size'] > 2 * 1024 * 1024) {
    echo json_encode(['ok' => false, 'errors' => ['Dung lượng tệp CSV không được vượt quá 2MB.']], JSON_UNESCAPED_UNICODE);
    exit;
}

$raw_content = file_get_contents($_FILES['file_csv']['tmp_name']);
if ($raw_content === false || trim($raw_content) === '') {
    echo json_encode(['ok' => false, 'errors' => ['Tệp CSV rỗng, không có dữ liệu.']], JSON_UNESCAPED_UNICODE);
    exit;
}

// Loại bỏ UTF-8 BOM ở đầu file nếu có
$raw_content = preg_replace('/^\xEF\xBB\xBF/', '', $raw_content);

if (!mb_check_encoding($raw_content, 'UTF-8')) {
    echo json_encode([
        'ok'     => false,
        'errors' => ['Tệp chưa đúng bảng mã UTF-8. Trong Excel hãy chọn lưu dưới dạng "CSV UTF-8 (Comma delimited) (*.csv)".'],
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

// Tự động nhận diện dấu phân cách cột (, hoặc ;)
$first_line = strtok($raw_content, "\r\n");
$delimiter  = (substr_count((string)$first_line, ';') > substr_count((string)$first_line, ',')) ? ';' : ',';

$stream = fopen('php://temp', 'r+');
fwrite($stream, $raw_content);
rewind($stream);

// Đọc dòng tiêu đề cột (dòng 1)
$header = fgetcsv($stream, 0, $delimiter);
$required_header = [
    'ma_vung_trong',
    'ten_vung_trong',
    'ban',
    'xa',
    'tinh',
    'mo_ta',
];

if (!$header) {
    fclose($stream);
    echo json_encode([
        'ok'     => false,
        'errors' => ['Cấu trúc cột không khớp tệp mẫu. Cần đủ các cột: ma_vung_trong, ten_vung_trong, ban, xa, tinh, mo_ta.'],
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

$header = array_map(static fn($name) => mb_strtolower(trim((string)$name), 'UTF-8'), $header);
$header_aliases = [
    'ma_vung_trong'  => ['ma_vung_trong', 'mã vùng trồng'],
    'ten_vung_trong' => ['ten_vung_trong', 'tên vùng trồng'],
    'ban'            => ['ban', 'bản', 'bản / tiểu khu'],
    'xa'             => ['xa', 'xã', 'xã / phường'],
    'tinh'           => ['tinh', 'tỉnh'],
    'mo_ta'           => ['mo_ta', 'mô tả'],
];
$column_map = [];
foreach ($required_header as $required_name) {
    $index = false;
    foreach ($header_aliases[$required_name] as $alias) {
        $index = array_search($alias, $header, true);
        if ($index !== false) {
            break;
        }
    }

    if ($index === false) {
        fclose($stream);
        echo json_encode([
            'ok'     => false,
            'errors' => ['Cấu trúc cột không khớp tệp mẫu. Thiếu cột bắt buộc: ' . $header_aliases[$required_name][1] . '.'],
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }
    $column_map[$required_name] = $index;
}

// Lấy toàn bộ mã vùng trồng đã tồn tại trong CSDL để kiểm tra trùng
$existing_codes = array_map(
    static fn($code) => strtoupper(trim((string)$code)),
    $pdo->query('SELECT ma_vung_trong FROM vung_trong')->fetchAll(PDO::FETCH_COLUMN)
);
$existing_map   = array_flip($existing_codes);

$seen_in_file = [];
$valid_rows   = [];
$errors       = [];
$line_num     = 1;

while (($cols = fgetcsv($stream, 0, $delimiter)) !== false) {
    $line_num++;

    // Bỏ qua các dòng trống hoàn toàn
    if (count(array_filter($cols, static fn($v) => trim((string)$v) !== '')) === 0) {
        continue;
    }

    $ma_vt  = strtoupper(trim((string)($cols[$column_map['ma_vung_trong']] ?? '')));
    $ten_vt = trim((string)($cols[$column_map['ten_vung_trong']] ?? ''));
    $ban    = trim((string)($cols[$column_map['ban']] ?? ''));
    $xa     = trim((string)($cols[$column_map['xa']] ?? ''));
    $tinh   = trim((string)($cols[$column_map['tinh']] ?? ''));
    $mo_ta  = trim((string)($cols[$column_map['mo_ta']] ?? ''));

    $row_errs = [];

    // Kiểm tra mã vùng trồng
    if ($ma_vt === '') {
        $row_errs[] = 'thiếu mã vùng trồng';
    } elseif (!preg_match('/^[A-Z0-9_\-]{2,30}$/', $ma_vt)) {
        $row_errs[] = 'mã vùng trồng chỉ gồm chữ, số, dấu gạch ngang/dưới (2-30 ký tự)';
    } elseif (isset($existing_map[$ma_vt])) {
        $row_errs[] = "mã vùng trồng '{$ma_vt}' đã tồn tại trong hệ thống";
    } elseif (isset($seen_in_file[$ma_vt])) {
        $row_errs[] = "mã vùng trồng '{$ma_vt}' bị trùng với dòng {$seen_in_file[$ma_vt]} trong tệp";
    }

    // Kiểm tra các trường bắt buộc
    if ($ten_vt === '') {
        $row_errs[] = 'thiếu tên vùng trồng';
    }
    if ($xa === '') {
        $row_errs[] = 'thiếu Xã / Phường';
    }
    if ($tinh === '') {
        $row_errs[] = 'thiếu Tỉnh';
    }

    if (!empty($row_errs)) {
        $errors[] = "Dòng {$line_num}: " . implode(', ', $row_errs) . '.';
    } else {
        $seen_in_file[$ma_vt] = $line_num;
        $valid_rows[] = [
            'ma_vung_trong'  => $ma_vt,
            'ten_vung_trong' => $ten_vt,
            'ban'            => $ban !== '' ? $ban : null,
            'xa'             => $xa,
            'tinh'           => $tinh,
            'mo_ta'          => $mo_ta !== '' ? $mo_ta : null,
        ];
    }
}
fclose($stream);

if (!empty($errors)) {
    echo json_encode(['ok' => false, 'errors' => $errors], JSON_UNESCAPED_UNICODE);
    exit;
}

if (empty($valid_rows)) {
    echo json_encode(['ok' => false, 'errors' => ['Không tìm thấy dòng dữ liệu hợp lệ nào trong tệp CSV.']], JSON_UNESCAPED_UNICODE);
    exit;
}

try {
    $pdo->beginTransaction();

    $sql = 'INSERT INTO vung_trong (ma_vung_trong, ten_vung_trong, ban, xa, tinh, mo_ta, trang_thai)
            VALUES (?, ?, ?, ?, ?, ?, 1)';
    $stmt = $pdo->prepare($sql);

    foreach ($valid_rows as $r) {
        $stmt->execute([
            $r['ma_vung_trong'],
            $r['ten_vung_trong'],
            $r['ban'],
            $r['xa'],
            $r['tinh'],
            $r['mo_ta'],
        ]);
    }

    $pdo->commit();

    if (function_exists('ghi_log')) {
        ghi_log($pdo, 'THEM_MOI', 'vung_trong', 'IMPORT_CSV', 'Nhập thành công ' . count($valid_rows) . ' vùng trồng từ tệp CSV');
    }

    echo json_encode([
        'ok'      => true,
        'message' => 'Đã nhập thành công ' . count($valid_rows) . ' vùng trồng từ tệp CSV!',
    ], JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    echo json_encode(['ok' => false, 'errors' => ['Lỗi CSDL khi nhập CSV: ' . $e->getMessage()]], JSON_UNESCAPED_UNICODE);
}