<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/connect.php';
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../includes/input_validation.php';
yeu_cau_vai_tro(['Admin', 'NhanVien']);

$account_id = (int)$_SESSION['user']['id_tai_khoan'];
$account_stmt = $pdo->prepare(
    'SELECT ho_ten, email, so_dien_thoai, anh_dai_dien
     FROM tai_khoan
     WHERE id_tai_khoan = :id AND trang_thai = 1'
);
$account_stmt->execute([':id' => $account_id]);
$profile = $account_stmt->fetch();
if (!$profile) {
    http_response_code(404);
    exit('Không tìm thấy tài khoản đang đăng nhập.');
}

$errors = [];
$success = '';
$password_change_notice = $_SESSION['profile_password_notice'] ?? null;
unset($_SESSION['profile_password_notice']);
$name = (string)$profile['ho_ten'];
$email = (string)$profile['email'];
$phone = (string)$profile['so_dien_thoai'];
$avatar_path = $profile['anh_dai_dien'];
$avatar_directory = dirname(__DIR__, 2) . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . 'avatars';
$project_root = dirname(__DIR__, 2);
$max_upload_size = 2 * 1024 * 1024;
$avatar_mimes = [
    'image/jpeg' => 'jpg',
    'image/png' => 'png',
    'image/webp' => 'webp',
];
$is_managed_avatar = static function ($path): bool {
    return is_string($path)
        && preg_match('#^uploads/avatars/[a-f0-9]{32}\.(?:jpg|png|webp)$#D', $path) === 1;
};
$is_displayable_avatar = static function ($path) use ($is_managed_avatar, $project_root): bool {
    return ($is_managed_avatar($path) || $path === 'uploads/avatars/avatar.jpg')
        && is_file($project_root . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, (string)$path));
};
$remove_avatar_file = static function ($path) use ($avatar_directory, $is_managed_avatar): void {
    if (!$is_managed_avatar($path)) {
        return;
    }

    $file_path = $avatar_directory . DIRECTORY_SEPARATOR . basename($path);
    if (is_file($file_path) && !unlink($file_path)) {
        error_log('Không thể xóa ảnh đại diện cũ: ' . $file_path);
    }
};

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    yeu_cau_csrf_token();
    $name = du_lieu_chuoi_post('ho_ten');
    $email = strtolower(du_lieu_chuoi_post('email'));
    $phone = du_lieu_chuoi_post('so_dien_thoai');
    $remove_avatar = ($_POST['xoa_anh_dai_dien'] ?? '') === '1';

    if (!du_lieu_text_hop_le($name, 100)) {
        $errors[] = 'Họ tên không được để trống, chỉ chứa ký tự đặc biệt hoặc vượt quá 100 ký tự.';
    }
    if (!du_lieu_email_hop_le($email)) {
        $errors[] = 'Địa chỉ email không hợp lệ.';
    }
    if (!du_lieu_sdt_di_dong_hop_le($phone)) {
        $errors[] = 'Số điện thoại phải là số di động Việt Nam gồm 10 chữ số.';
    }

    $email_check = $pdo->prepare(
        'SELECT 1 FROM tai_khoan
         WHERE email = :email AND id_tai_khoan <> :id
         LIMIT 1'
    );
    $email_check->execute([':email' => $email, ':id' => $account_id]);
    if ($email_check->fetchColumn()) {
        $errors[] = 'Email này đã được một tài khoản khác sử dụng.';
    }

    $uploaded_file = $_FILES['anh_dai_dien'] ?? null;
    $has_upload = is_array($uploaded_file) && ($uploaded_file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE;
    $new_avatar_path = null;
    if ($has_upload) {
        if (($uploaded_file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            $errors[] = 'Không thể nhận ảnh tải lên. Vui lòng chọn lại tệp.';
        } elseif ((int)$uploaded_file['size'] > $max_upload_size) {
            $errors[] = 'Ảnh đại diện không được lớn hơn 2 MB.';
        } else {
            $file_info = finfo_open(FILEINFO_MIME_TYPE);
            $mime_type = $file_info ? finfo_file($file_info, (string)$uploaded_file['tmp_name']) : false;
            if ($file_info) {
                finfo_close($file_info);
            }

            set_error_handler(static function (int $severity, string $message, string $file, int $line): bool {
                return true;
            });
            try {
                $image_info = getimagesize((string)$uploaded_file['tmp_name']);
            } finally {
                restore_error_handler();
            }
            if (
                !is_string($mime_type)
                || !isset($avatar_mimes[$mime_type])
                || $image_info === false
                || ($image_info['mime'] ?? '') !== $mime_type
            ) {
                $errors[] = 'Định dạng ảnh không được hỗ trợ. Hãy chọn JPEG, PNG hoặc WebP.';
            } elseif ((int)$image_info[0] > 5000 || (int)$image_info[1] > 5000) {
                $errors[] = 'Kích thước ảnh tối đa là 5000 x 5000 pixel.';
            } else {
                $new_avatar_path = 'uploads/avatars/' . bin2hex(random_bytes(16)) . '.' . $avatar_mimes[$mime_type];
            }
        }
    }

    if ($errors === []) {
        $updated_avatar_path = $has_upload ? $new_avatar_path : ($remove_avatar ? null : $avatar_path);
        $uploaded_absolute_path = null;

        if ($has_upload) {
            if (!is_dir($avatar_directory) && !mkdir($avatar_directory, 0755, true) && !is_dir($avatar_directory)) {
                $errors[] = 'Không thể tạo thư mục lưu ảnh đại diện.';
            } else {
                $uploaded_absolute_path = $project_root . DIRECTORY_SEPARATOR
                    . str_replace('/', DIRECTORY_SEPARATOR, (string)$new_avatar_path);
                if (!move_uploaded_file((string)$uploaded_file['tmp_name'], $uploaded_absolute_path)) {
                    $errors[] = 'Không thể lưu ảnh đại diện. Vui lòng thử lại.';
                    $uploaded_absolute_path = null;
                }
            }
        }

        if ($errors === []) {
            try {
                $update_stmt = $pdo->prepare(
                    'UPDATE tai_khoan
                     SET ho_ten = :name, email = :email, so_dien_thoai = :phone, anh_dai_dien = :avatar
                     WHERE id_tai_khoan = :id AND trang_thai = 1'
                );
                $update_stmt->execute([
                    ':name' => $name,
                    ':email' => $email,
                    ':phone' => $phone,
                    ':avatar' => $updated_avatar_path,
                    ':id' => $account_id,
                ]);

                $_SESSION['user']['ho_ten'] = $name;
                $_SESSION['user']['email'] = $email;
                $_SESSION['user']['so_dien_thoai'] = $phone;
                $_SESSION['user']['anh_dai_dien'] = $updated_avatar_path;
                $avatar_path = $updated_avatar_path;
                if ($avatar_path !== $profile['anh_dai_dien']) {
                    $remove_avatar_file($profile['anh_dai_dien']);
                }

                ghi_log($pdo, 'CAP_NHAT', 'tai_khoan', (string)$account_id, 'Cập nhật hồ sơ cá nhân');
                $profile['ho_ten'] = $name;
                $profile['email'] = $email;
                $profile['so_dien_thoai'] = $phone;
                $profile['anh_dai_dien'] = $avatar_path;
                $success = 'Đã lưu thông tin hồ sơ.';
            } catch (PDOException $e) {
                if ($uploaded_absolute_path !== null && is_file($uploaded_absolute_path)) {
                    if (!unlink($uploaded_absolute_path)) {
                        error_log('Không thể dọn ảnh đại diện tải lên chưa được lưu: ' . $uploaded_absolute_path);
                    }
                }
                error_log('Không thể cập nhật hồ sơ: ' . $e->getMessage());
                $errors[] = 'Không thể lưu hồ sơ. Vui lòng kiểm tra thông tin và thử lại.';
            }
        }
    }
}

$page_title = 'Hồ sơ cá nhân';
$active_menu = 'profile';
$escape = static fn($value): string => htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
$avatar_url = $is_displayable_avatar($avatar_path)
    ? BASE_URL . '/' . $avatar_path
    : BASE_URL . '/assets/images/logo_nhom05.png';

require_once __DIR__ . '/../../includes/admin_header.php';
?>
<div class="page-header">
    <h2>Hồ sơ cá nhân</h2>
</div>

<?php if ($success !== ''): ?>
    <div class="alert alert-success"><?= $escape($success) ?></div>
<?php endif; ?>
<?php if ($errors): ?>
    <div class="alert alert-error">
        <ul>
            <?php foreach ($errors as $error): ?>
                <li><?= $escape($error) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<div class="card-panel" data-css="u-max-width-760px-686a9a">
    <form method="post" enctype="multipart/form-data">
        <input type="hidden" name="csrf_token" value="<?= $escape(tao_csrf_token()) ?>">
        <div data-css="u-display-flex-align-items-center-gap-20px-margin-9ccb11">
            <img src="<?= $escape($avatar_url) ?>" alt="Ảnh đại diện" width="112" height="112"
                data-css="u-width-112px-height-112px-max-width-112px-max-hei-45fe80">
            <div class="form-group" data-css="u-flex-1-margin-0-1c1322">
                <label for="anh_dai_dien">Ảnh đại diện</label>
                <input id="anh_dai_dien" type="file" name="anh_dai_dien" accept="image/jpeg,image/png,image/webp">
                <p class="form-help">JPEG, PNG hoặc WebP; tối đa 2 MB, mỗi chiều không quá 5000 px.</p>
                <?php if ($profile['anh_dai_dien']): ?>
                    <label data-css="u-margin-top-8px-font-weight-400-d449fd">
                        <input type="checkbox" name="xoa_anh_dai_dien" value="1">
                        Xóa ảnh đại diện hiện tại
                    </label>
                <?php endif; ?>
            </div>
        </div>
        <div class="form-group">
            <label for="ho_ten">Họ và tên</label>
            <input id="ho_ten" name="ho_ten" type="text" maxlength="100" required value="<?= $escape($name) ?>">
        </div>
        <div class="form-group">
            <label for="email">Email</label>
            <input id="email" name="email" type="email" maxlength="100" required value="<?= $escape($email) ?>">
        </div>
        <div class="form-group">
            <label for="so_dien_thoai">Số điện thoại</label>
            <input id="so_dien_thoai" name="so_dien_thoai" type="tel" maxlength="10"
                pattern="0[35789][0-9]{8}" required value="<?= $escape($phone) ?>">
        </div>
        <button class="btn btn-primary" type="submit">Lưu hồ sơ</button>
    </form>
</div>

<div class="card-panel" id="doi-mat-khau" data-css="u-max-width-760px-margin-top-20px-5721c7">
    <h3 data-css="u-margin-bottom-16px-5534b3">Đổi mật khẩu</h3>
    <?php if (is_array($password_change_notice)): ?>
        <div class="alert <?= ($password_change_notice['type'] ?? '') === 'success' ? 'alert-success' : 'alert-error' ?>">
            <?= $escape($password_change_notice['message'] ?? '') ?>
        </div>
    <?php endif; ?>
    <form method="post" action="change_password.php">
        <input type="hidden" name="csrf_token" value="<?= $escape(tao_csrf_token()) ?>">
        <div class="form-group">
            <label for="mat_khau_hien_tai">Mật khẩu hiện tại</label>
            <input id="mat_khau_hien_tai" name="mat_khau_hien_tai" type="password"
                autocomplete="current-password" required>
        </div>
        <div class="form-group">
            <label for="mat_khau_moi">Mật khẩu mới</label>
            <input id="mat_khau_moi" name="mat_khau_moi" type="password" minlength="8" maxlength="72"
                autocomplete="new-password" required>
            <p class="form-help">Ít nhất 8 ký tự; tối đa 72 byte UTF-8.</p>
        </div>
        <div class="form-group">
            <label for="xac_nhan_mat_khau">Nhập lại mật khẩu mới</label>
            <input id="xac_nhan_mat_khau" name="xac_nhan_mat_khau" type="password" minlength="8" maxlength="72"
                autocomplete="new-password" required>
        </div>
        <button class="btn btn-primary" type="submit">Đổi mật khẩu</button>
    </form>
</div>
<?php require_once __DIR__ . '/../../includes/admin_footer.php'; ?>
