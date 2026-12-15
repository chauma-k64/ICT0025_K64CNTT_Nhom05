<?php
declare(strict_types=1);

function gui_email_ma_xac_thuc_dat_lai_mat_khau(string $email, string $code): bool
{
    $from_address = trim((string)(getenv('MAIL_FROM_ADDRESS') ?: ''));
    if (
        filter_var($from_address, FILTER_VALIDATE_EMAIL) === false
        || filter_var($email, FILTER_VALIDATE_EMAIL) === false
        || preg_match('/^\d{6}$/D', $code) !== 1
    ) {
        error_log('Chưa cấu hình MAIL_FROM_ADDRESS hợp lệ để gửi email đặt lại mật khẩu.');
        return false;
    }

    $from_name = trim(str_replace(["\r", "\n"], '', (string)(getenv('MAIL_FROM_NAME') ?: APP_NAME)));
    $subject = mb_encode_mimeheader(APP_NAME . ' - Mã xác thực đặt lại mật khẩu', 'UTF-8');
    $headers = [
        'From: ' . mb_encode_mimeheader($from_name, 'UTF-8') . ' <' . $from_address . '>',
        'MIME-Version: 1.0',
        'Content-Type: text/plain; charset=UTF-8',
        'Content-Transfer-Encoding: 8bit',
    ];
    $message = "Xin chào,\n\n"
        . "Mã xác thực đặt lại mật khẩu của bạn là: " . $code . "\n"
        . "Mã có hiệu lực trong 10 phút và chỉ sử dụng được một lần.\n\n"
        . "Nếu bạn không yêu cầu thao tác này, hãy bỏ qua email.\n";

    return mail($email, $subject, $message, implode("\r\n", $headers));
}
