<?php
declare(strict_types=1);

function chung_tu_esc($value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function chung_tu_flash(string $type, string $message): void
{
    $_SESSION['chung_tu_flash'] = ['type' => $type, 'message' => $message];

    if ($type === 'error' && ($_POST['action'] ?? 'save') === 'save') {
        $old_input = $_POST;
        unset($old_input['csrf_token']);
        $_SESSION['chung_tu_old_input'] = $old_input;
    }
}

function chung_tu_lay_flash(): ?array
{
    $flash = $_SESSION['chung_tu_flash'] ?? null;
    unset($_SESSION['chung_tu_flash']);

    return is_array($flash) ? $flash : null;
}

function chung_tu_lay_old_input(): array
{
    $old_input = $_SESSION['chung_tu_old_input'] ?? [];
    unset($_SESSION['chung_tu_old_input']);

    return is_array($old_input) ? $old_input : [];
}

function chung_tu_ngay_hop_le(string $value): bool
{
    $date = DateTime::createFromFormat('!Y-m-d', $value);
    $errors = DateTime::getLastErrors();

    return $date !== false
        && ($errors === false || ($errors['warning_count'] === 0 && $errors['error_count'] === 0))
        && $date->format('Y-m-d') === $value;
}

function chung_tu_so_thap_phan($value, int $max_integer_digits, bool $must_be_positive = false): ?string
{
    if (!is_string($value) && !is_int($value) && !is_float($value)) {
        return null;
    }

    $value = trim((string)$value);
    if (preg_match('/^([0-9]+)(?:\.([0-9]{1,2}))?$/', $value, $matches) !== 1) {
        return null;
    }

    $integer = ltrim($matches[1], '0');
    $integer = $integer === '' ? '0' : $integer;
    if (strlen($integer) > $max_integer_digits) {
        return null;
    }

    $fraction = str_pad($matches[2] ?? '', 2, '0');
    $normalized = $integer . '.' . $fraction;

    if ($must_be_positive && chung_tu_tien_sang_xu($normalized) <= 0) {
        return null;
    }

    return $normalized;
}

function chung_tu_tien_sang_xu(string $amount): int
{
    $parts = explode('.', $amount, 2);
    $integer = (int)($parts[0] ?? 0);
    $fraction = (int)str_pad($parts[1] ?? '0', 2, '0');

    return $integer * 100 + $fraction;
}

function chung_tu_tinh_thanh_tien(PDO $pdo, string $quantity, string $unit_price): string
{
    $stmt = $pdo->prepare(
        'SELECT CAST(ROUND(CAST(:quantity AS DECIMAL(10,2)) * CAST(:unit_price AS DECIMAL(12,2)), 2) AS CHAR)'
    );
    $stmt->execute([':quantity' => $quantity, ':unit_price' => $unit_price]);
    $total = (string)$stmt->fetchColumn();

    if (preg_match('/^[0-9]{1,12}\.[0-9]{2}$/', $total) !== 1) {
        throw new RuntimeException('Thành tiền vượt quá giới hạn lưu trữ.');
    }

    return $total;
}

function chung_tu_trang_thai_thanh_toan(string $total, string $paid): string
{
    $total_cents = chung_tu_tien_sang_xu($total);
    $paid_cents = chung_tu_tien_sang_xu($paid);

    if ($total_cents === 0 || $paid_cents >= $total_cents) {
        return 'DA_THANH_TOAN';
    }

    if ($paid_cents === 0) {
        return 'CHUA_THANH_TOAN';
    }

    return 'THANH_TOAN_MOT_PHAN';
}

function chung_tu_hien_thi_tien($amount): string
{
    $formatted = number_format((float)$amount, 2, ',', '.');

    return rtrim(rtrim($formatted, '0'), ',') . ' đ';
}

function chung_tu_hien_thi_so_luong($quantity): string
{
    $formatted = number_format((float)$quantity, 2, ',', '.');

    return rtrim(rtrim($formatted, '0'), ',');
}
