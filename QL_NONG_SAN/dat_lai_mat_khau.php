<?php
declare(strict_types=1);

require_once __DIR__ . '/config/connect.php';
require_once __DIR__ . '/config/auth.php';

header('Cache-Control: no-store, private');
header('Referrer-Policy: no-referrer');

$email = is_string($_SESSION['password_reset_email'] ?? null)
    ? $_SESSION['password_reset_email']
    : '';
$verified_email = is_string($_SESSION['password_reset_verified_email'] ?? null)
    ? $_SESSION['password_reset_verified_email']
    : '';
$verified_at = (int)($_SESSION['password_reset_verified_at'] ?? 0);
$reset_verified = $email !== ''
    && $verified_email !== ''
    && hash_equals($email, $verified_email)
    && $verified_at > 0
    && (time() - $verified_at) <= 600;
$verification_expired = $verified_at > 0 && (time() - $verified_at) > 600;
$errors = [];
$success = '';
$csrf_token = tao_csrf_token();

if (!$reset_verified && ($verified_email !== '' || $verified_at > 0)) {
    unset($_SESSION['password_reset_verified_email'], $_SESSION['password_reset_verified_at']);
}
if ($verification_expired) {
    unset($_SESSION['password_reset_email']);
    $email = '';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    yeu_cau_csrf_token();

    if ($reset_verified) {
        $new_password = is_string($_POST['mat_khau_moi'] ?? null) ? $_POST['mat_khau_moi'] : '';
        $confirm_password = is_string($_POST['xac_nhan_mat_khau'] ?? null) ? $_POST['xac_nhan_mat_khau'] : '';

        if ($email === '' || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            $errors[] = 'Phiên đặt lại mật khẩu không hợp lệ. Vui lòng yêu cầu mã mới.';
        }
        if (mb_strlen($new_password, 'UTF-8') < 8 || strlen($new_password) > 72) {
            $errors[] = 'Mật khẩu mới cần ít nhất 8 ký tự và không vượt quá 72 byte UTF-8.';
        }
        if ($new_password !== $confirm_password) {
            $errors[] = 'Mật khẩu xác nhận không khớp.';
        }

        if ($errors === []) {
            try {
                $pdo->beginTransaction();
                $account_stmt = $pdo->prepare(
                    'SELECT id_tai_khoan
                     FROM tai_khoan
                     WHERE email = :email AND trang_thai = 1
                     LIMIT 1
                     FOR UPDATE'
                );
                $account_stmt->execute([':email' => $email]);
                $account = $account_stmt->fetch();

                if (!$account) {
                    $pdo->rollBack();
                    $errors[] = 'Không thể đặt lại mật khẩu cho tài khoản này. Vui lòng yêu cầu mã mới.';
                } else {
                    $account_id = (int)$account['id_tai_khoan'];
                    $update_stmt = $pdo->prepare(
                        'UPDATE tai_khoan SET mat_khau = :mat_khau
                         WHERE id_tai_khoan = :id AND trang_thai = 1'
                    );
                    $update_stmt->execute([
                        ':mat_khau' => password_hash($new_password, PASSWORD_DEFAULT),
                        ':id' => $account_id,
                    ]);

                    $delete_stmt = $pdo->prepare(
                        'DELETE FROM password_reset_codes WHERE id_tai_khoan = :id'
                    );
                    $delete_stmt->execute([':id' => $account_id]);
                    $pdo->commit();

                    unset(
                        $_SESSION['password_reset_email'],
                        $_SESSION['password_reset_verified_email'],
                        $_SESSION['password_reset_verified_at']
                    );
                    ghi_log($pdo, 'CAP_NHAT', 'tai_khoan', (string)$account_id, 'Đặt lại mật khẩu qua email');
                    $success = 'Mật khẩu đã được đặt lại. Bạn có thể đăng nhập bằng mật khẩu mới.';
                }
            } catch (PDOException $e) {
                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }
                error_log('Không thể đặt lại mật khẩu: ' . $e->getMessage());
                $errors[] = 'Không thể đặt lại mật khẩu lúc này. Vui lòng thử lại sau.';
            }
        }
    } else {
        $code = is_string($_POST['code'] ?? null) ? trim($_POST['code']) : '';

        if ($email === '' || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            $errors[] = 'Phiên đặt lại mật khẩu không hợp lệ. Vui lòng yêu cầu mã mới.';
        }
        if (preg_match('/^\d{6}$/D', $code) !== 1) {
            $errors[] = 'Vui lòng nhập mã xác thực gồm 6 chữ số.';
        }

        if ($errors === []) {
            try {
                $pdo->beginTransaction();
                $account_stmt = $pdo->prepare(
                    'SELECT id_tai_khoan
                     FROM tai_khoan
                     WHERE email = :email AND trang_thai = 1
                     LIMIT 1
                     FOR UPDATE'
                );
                $account_stmt->execute([':email' => $email]);
                $account = $account_stmt->fetch();

                if (!$account) {
                    $pdo->rollBack();
                    $errors[] = 'Mã xác thực không hợp lệ hoặc đã hết hạn. Vui lòng kiểm tra mã hoặc yêu cầu mã mới.';
                } else {
                    $account_id = (int)$account['id_tai_khoan'];
                    $code_stmt = $pdo->prepare(
                        'SELECT id_reset_code, code_hash, attempt_count
                         FROM password_reset_codes
                         WHERE id_tai_khoan = :id AND expires_at > NOW()
                         LIMIT 1
                         FOR UPDATE'
                    );
                    $code_stmt->execute([':id' => $account_id]);
                    $reset = $code_stmt->fetch();

                    if (!$reset || (int)$reset['attempt_count'] >= 5) {
                        $pdo->rollBack();
                        $errors[] = 'Mã xác thực không hợp lệ hoặc đã hết hạn. Vui lòng kiểm tra mã hoặc yêu cầu mã mới.';
                    } elseif (!password_verify($code, (string)$reset['code_hash'])) {
                        $attempt_count = (int)$reset['attempt_count'] + 1;
                        $attempt_stmt = $pdo->prepare(
                            'UPDATE password_reset_codes
                             SET attempt_count = :attempt_count
                             WHERE id_reset_code = :id'
                        );
                        $attempt_stmt->execute([
                            ':attempt_count' => $attempt_count,
                            ':id' => (int)$reset['id_reset_code'],
                        ]);
                        $pdo->commit();
                        $errors[] = 'Mã xác thực không hợp lệ hoặc đã hết hạn. Vui lòng kiểm tra mã hoặc yêu cầu mã mới.';
                    } elseif (!session_regenerate_id(true)) {
                        $pdo->rollBack();
                        $errors[] = 'Không thể xác nhận phiên làm việc. Vui lòng thử lại.';
                    } else {
                        $consume_stmt = $pdo->prepare(
                            'UPDATE password_reset_codes
                             SET attempt_count = 5
                             WHERE id_reset_code = :id'
                        );
                        $consume_stmt->execute([':id' => (int)$reset['id_reset_code']]);
                        $pdo->commit();

                        $_SESSION['password_reset_verified_email'] = $email;
                        $_SESSION['password_reset_verified_at'] = time();
                        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
                        header('Location: ' . BASE_URL . '/dat_lai_mat_khau.php', true, 303);
                        exit;
                    }
                }
            } catch (PDOException $e) {
                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }
                error_log('Không thể xác thực mã đặt lại mật khẩu: ' . $e->getMessage());
                $errors[] = 'Không thể xác thực mã lúc này. Vui lòng thử lại sau.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đặt lại mật khẩu - <?= htmlspecialchars(APP_NAME, ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="stylesheet" href="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>/assets/css/pages/dat-lai-mat-khau.css?v=<?= (int)filemtime(__DIR__ . '/assets/css/pages/dat-lai-mat-khau.css') ?>">
    <link rel="stylesheet" href="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>/assets/css/utilities.css?v=<?= (int)filemtime(__DIR__ . '/assets/css/utilities.css') ?>">
</head>

<body>
    <main class="card">
        <h1>Đặt lại mật khẩu</h1>

        <?php foreach ($errors as $error): ?>
            <div class="message error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
        <?php endforeach; ?>

        <?php if ($success !== ''): ?>
            <div class="message success"><?= htmlspecialchars($success, ENT_QUOTES, 'UTF-8') ?></div>
            <a class="back" href="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>/login.php">Đến trang đăng nhập</a>
        <?php elseif ($reset_verified): ?>
            <p>Mã đã được xác thực. Bây giờ bạn có thể tạo mật khẩu mới.</p>
            <form method="post">
                <input type="hidden" name="csrf_token"
                    value="<?= htmlspecialchars($csrf_token, ENT_QUOTES, 'UTF-8') ?>">
                <label for="mat_khau_moi">Mật khẩu mới</label>
                <input id="mat_khau_moi" name="mat_khau_moi" type="password" minlength="8" maxlength="72"
                    autocomplete="new-password" required>
                <label for="xac_nhan_mat_khau">Nhập lại mật khẩu mới</label>
                <input id="xac_nhan_mat_khau" name="xac_nhan_mat_khau" type="password" minlength="8" maxlength="72"
                    autocomplete="new-password" required>
                <button type="submit">Đặt lại mật khẩu</button>
            </form>
        <?php elseif ($email !== ''): ?>
            <p>Nếu email thuộc tài khoản đang hoạt động, mã xác thực đã được gửi. Mã có hiệu lực 10 phút và tối đa 5 lần nhập.</p>
            <form method="post">
                <input type="hidden" name="csrf_token"
                    value="<?= htmlspecialchars($csrf_token, ENT_QUOTES, 'UTF-8') ?>">
                <label for="code">Mã xác thực gồm 6 chữ số</label>
                <input id="code" name="code" type="text" inputmode="numeric" pattern="[0-9]{6}"
                    maxlength="6" autocomplete="one-time-code" required>
                <button type="submit">Xác thực mã</button>
            </form>
        <?php else: ?>
            <p><?= $verification_expired
                ? 'Phiên xác thực đã hết hạn. Hãy yêu cầu mã xác thực mới.'
                : 'Hãy yêu cầu mã xác thực trước khi đặt lại mật khẩu.' ?></p>
        <?php endif; ?>

        <?php if ($success === ''): ?>
            <a class="back" href="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>/quen_mat_khau.php">
                <?= $email !== '' ? 'Gửi lại mã hoặc đổi email' : 'Yêu cầu mã xác thực' ?>
            </a>
        <?php endif; ?>
    </main>
</body>

</html>
