<?php
declare(strict_types=1);

function du_lieu_chuoi_post(string $key): string
{
    $value = $_POST[$key] ?? '';

    return is_string($value) || is_numeric($value) ? trim((string)$value) : '';
}

function du_lieu_text_hop_le(string $value, int $max_length, bool $required = true): bool
{
    if ($value === '') {
        return !$required;
    }

    return mb_strlen($value, 'UTF-8') <= $max_length
        && preg_match('/[\p{L}\p{N}]/u', $value) === 1;
}

function du_lieu_ma_hop_le(string $value, int $max_length = 30): bool
{
    return preg_match('/^[A-Z0-9_-]{1,' . $max_length . '}$/', $value) === 1;
}

function du_lieu_email_hop_le(string $value, int $max_length = 100): bool
{
    return $value !== ''
        && mb_strlen($value, 'UTF-8') <= $max_length
        && filter_var($value, FILTER_VALIDATE_EMAIL) !== false;
}

function du_lieu_sdt_di_dong_hop_le(string $value): bool
{
    return preg_match('/^0[35789][0-9]{8}$/', $value) === 1;
}

function du_lieu_so_thap_phan_hop_le(string $value, int $max_integer_digits, int $max_decimal_digits = 2): bool
{
    return preg_match(
        '/^[0-9]{1,' . $max_integer_digits . '}(?:\.[0-9]{1,' . $max_decimal_digits . '})?$/',
        $value
    ) === 1;
}

function du_lieu_ngay_hop_le(string $value): bool
{
    $date = DateTime::createFromFormat('!Y-m-d', $value);
    $errors = DateTime::getLastErrors();

    return $date !== false
        && ($errors === false || ($errors['warning_count'] === 0 && $errors['error_count'] === 0))
        && $date->format('Y-m-d') === $value;
}
