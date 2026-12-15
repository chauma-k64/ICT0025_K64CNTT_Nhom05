<?php
declare(strict_types=1);

require_once __DIR__ . '/config/connect.php';
require_once __DIR__ . '/config/auth.php';
require_once __DIR__ . '/includes/input_validation.php';
require_once __DIR__ . '/includes/password_reset_mailer.php';

$email = is_string($_SESSION['password_reset_email'] ?? null)
    ? $_SESSION['password_reset_email']
    : '';
$error = '';
$csrf_token = tao_csrf_token();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    yeu_cau_csrf_token();
    $email = strtolower(du_lieu_chuoi_post('email'));

    if (!du_lieu_email_hop_le($email)) {
        $error = 'Vui lòng nhập địa chỉ email hợp lệ.';
    } else {
        unset($_SESSION['password_reset_verified_email'], $_SESSION['password_reset_verified_at']);
        $_SESSION['password_reset_email'] = $email;
        $code_to_send = null;
        $account_id_to_send = null;
        $code_hash_to_send = null;
        try {
            $pdo->beginTransaction();
            $account_stmt = $pdo->prepare(
                'SELECT id_tai_khoan, email
                 FROM tai_khoan
                 WHERE email = :email AND trang_thai = 1
                 LIMIT 1
                 FOR UPDATE'
            );
            $account_stmt->execute([':email' => $email]);
            $account = $account_stmt->fetch();

            if ($account) {
                $recent_stmt = $pdo->prepare(
                    'SELECT 1
                     FROM password_reset_codes
                     WHERE id_tai_khoan = :id
                       AND created_at >= DATE_SUB(NOW(), INTERVAL 1 MINUTE)
                     LIMIT 1'
                );
                $recent_stmt->execute([':id' => (int)$account['id_tai_khoan']]);

                if (!$recent_stmt->fetchColumn()) {
                    $code = str_pad((string)random_int(0, 999999), 6, '0', STR_PAD_LEFT);
                    $code_hash = password_hash($code, PASSWORD_DEFAULT);
                    $delete_stmt = $pdo->prepare(
                        'DELETE FROM password_reset_codes WHERE id_tai_khoan = :id'
                    );
                    $delete_stmt->execute([':id' => (int)$account['id_tai_khoan']]);

                    $insert_stmt = $pdo->prepare(
                        'INSERT INTO password_reset_codes (id_tai_khoan, code_hash, expires_at)
                         VALUES (:id, :code_hash, DATE_ADD(NOW(), INTERVAL 10 MINUTE))'
                    );
                    $insert_stmt->execute([
                        ':id' => (int)$account['id_tai_khoan'],
                        ':code_hash' => $code_hash,
                    ]);
                    $code_to_send = $code;
                    $code_hash_to_send = $code_hash;
                    $account_id_to_send = (int)$account['id_tai_khoan'];
                }
            }
            $pdo->commit();
        } catch (PDOException $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            error_log('Không thể tạo mã xác thực đặt lại mật khẩu: ' . $e->getMessage());
        }

        if ($code_to_send !== null && $account_id_to_send !== null && $code_hash_to_send !== null) {
            $email_sent = gui_email_ma_xac_thuc_dat_lai_mat_khau($email, $code_to_send);
            if (!$email_sent) {
                try {
                    $remove_code = $pdo->prepare(
                        'DELETE FROM password_reset_codes
                         WHERE id_tai_khoan = :id AND code_hash = :code_hash'
                    );
                    $remove_code->execute([
                        ':id' => $account_id_to_send,
                        ':code_hash' => $code_hash_to_send,
                    ]);
                } catch (PDOException $e) {
                    error_log('Không thể hủy mã đặt lại mật khẩu chưa gửi được: ' . $e->getMessage());
                }
                error_log('Không thể gửi email mã đặt lại mật khẩu cho tài khoản ID ' . $account_id_to_send);
            }
        }

        header('Location: ' . BASE_URL . '/dat_lai_mat_khau.php', true, 303);
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quên mật khẩu - <?= htmlspecialchars(APP_NAME, ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="stylesheet" href="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>/assets/css/pages/quen-mat-khau.css?v=<?= (int)filemtime(__DIR__ . '/assets/css/pages/quen-mat-khau.css') ?>">
    <link rel="stylesheet" href="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>/assets/css/utilities.css?v=<?= (int)filemtime(__DIR__ . '/assets/css/utilities.css') ?>">
</head>

<body>
    <main class="card">
        <h1>Quên mật khẩu</h1>
        <p>Nhập email đã đăng ký. Nếu email thuộc tài khoản đang hoạt động, chúng tôi sẽ gửi mã xác thực để đặt lại mật khẩu.</p>

        <?php if ($error !== ''): ?>
            <div class="message error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
        <?php endif; ?>

        <form method="post">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token, ENT_QUOTES, 'UTF-8') ?>">
            <label for="email">Email tài khoản</label>
            <input id="email" name="email" type="email" maxlength="100" required
                value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>">
            <button type="submit">Gửi mã xác thực</button>
        </form>

        <a class="back" href="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>/login.php">Quay lại đăng nhập</a>
    </main>
</body>

</html>
