<?php
declare(strict_types=1);

require_once __DIR__ . '/config/connect.php';
require_once __DIR__ . '/config/auth.php';

// Nếu đã đăng nhập và phiên còn hạn thì chuyển thẳng vào trang quản trị
if (da_dang_nhap()) {
    header('Location: ' . BASE_URL . '/admin.php');
    exit;
}

$error = '';
$ten_dang_nhap = '';

// Hiển thị thông báo nếu người dùng vừa bị tự động đăng xuất do quá 30 phút không thao tác
if (isset($_GET['timeout']) && $_GET['timeout'] === '1') {
    $error = 'Phiên làm việc đã tự động đăng xuất do không thao tác quá 30 phút.';
}

// Chỉ xử lý khi người dùng bấm nút Đăng nhập (gửi dữ liệu bằng POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ten_dang_nhap = trim((string)($_POST['ten_dang_nhap'] ?? ''));
    $mat_khau      = (string)($_POST['mat_khau'] ?? '');

    if ($ten_dang_nhap === '' || $mat_khau === '') {
        $error = 'Vui lòng nhập đầy đủ tên đăng nhập và mật khẩu.';
    } else {
        // Truy vấn tài khoản bằng Prepared Statement (chống SQL Injection)
        $sql  = 'SELECT id_tai_khoan, ten_dang_nhap, mat_khau, ho_ten, email, so_dien_thoai, anh_dai_dien, vai_tro, trang_thai 
                 FROM tai_khoan 
                 WHERE ten_dang_nhap = ? 
                 LIMIT 1';
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$ten_dang_nhap]);
        $user = $stmt->fetch();

        // Kiểm tra tồn tại và đối chiếu mật khẩu băm (password_verify)
        if (!$user || !password_verify($mat_khau, (string)$user['mat_khau'])) {
            $error = 'Tên đăng nhập hoặc mật khẩu không chính xác.';
            ghi_log($pdo, 'DANG_NHAP', 'tai_khoan', mb_substr($ten_dang_nhap, 0, 50, 'UTF-8'), 'Đăng nhập thất bại');
        } elseif ((int)$user['trang_thai'] !== 1) {
            $error = 'Tài khoản của bạn hiện đang bị khóa. Vui lòng liên hệ Quản trị viên.';
            ghi_log($pdo, 'DANG_NHAP', 'tai_khoan', mb_substr($ten_dang_nhap, 0, 50, 'UTF-8'), 'Từ chối đăng nhập do tài khoản bị khóa');
        } else {
            // Đổi ID phiên mới để chống tấn công chiếm đoạt phiên (Session Fixation)
            session_regenerate_id(true);

            // Lưu thông tin cần thiết vào $_SESSION (tuyệt đối không lưu mật khẩu)
            $_SESSION['user'] = [
                'id_tai_khoan'  => (int)$user['id_tai_khoan'],
                'ten_dang_nhap' => $user['ten_dang_nhap'],
                'ho_ten'        => $user['ho_ten'],
                'email'         => $user['email'],
                'so_dien_thoai' => $user['so_dien_thoai'],
                'anh_dai_dien'  => $user['anh_dai_dien'],
                'vai_tro'       => $user['vai_tro'],
            ];

            // Ghi nhận mốc thời gian bắt đầu phiên làm việc
            $_SESSION['last_activity'] = time();
            ghi_log($pdo, 'DANG_NHAP', 'tai_khoan', $user['ten_dang_nhap'], 'Đăng nhập vào hệ thống quản trị');

            header('Location: ' . BASE_URL . '/admin.php');
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập - <?= htmlspecialchars(APP_NAME, ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="icon" type="image/png"
        href="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>/assets/images/logo_nhom05.png">
    <link rel="stylesheet" href="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>/assets/css/pages/login.css?v=<?= (int)filemtime(__DIR__ . '/assets/css/pages/login.css') ?>">
    <link rel="stylesheet" href="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>/assets/css/utilities.css?v=<?= (int)filemtime(__DIR__ . '/assets/css/utilities.css') ?>">
</head>

<body>
    <div class="login-card">
        <div class="login-header">
            <img src="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>/assets/images/logo_nhom05.png"
                alt="Logo HTX Nhóm 5">
            <h1><?= htmlspecialchars(APP_NAME, ENT_QUOTES, 'UTF-8') ?></h1>
            <p>Đăng nhập hệ thống quản lý nông sản</p>
        </div>

        <?php if ($error !== ''): ?>
        <div class="alert-error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label for="ten_dang_nhap">Tên đăng nhập</label>
                <input type="text" id="ten_dang_nhap" name="ten_dang_nhap"
                    value="<?= htmlspecialchars($ten_dang_nhap, ENT_QUOTES, 'UTF-8') ?>"
                    placeholder="Nhập tên đăng nhập..." required autofocus>
            </div>

            <div class="form-group">
                <label for="mat_khau">Mật khẩu</label>
                <input type="password" id="mat_khau" name="mat_khau" placeholder="Nhập mật khẩu..." required>
            </div>

            <button type="submit" class="btn-submit">Đăng nhập</button>
        </form>

        <div class="back-home">
            <a href="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>/quen_mat_khau.php">Quên mật khẩu?</a>
        </div>

        <div class="back-home">
            <a href="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>/index.php">← Quay lại trang tra cứu nông
                sản</a>
        </div>
    </div>
</body>

</html>