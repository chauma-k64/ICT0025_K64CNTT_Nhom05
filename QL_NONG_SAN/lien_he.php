<?php
declare(strict_types=1);

require_once __DIR__ . '/config/connect.php';
require_once __DIR__ . '/config/auth.php';
require_once __DIR__ . '/includes/input_validation.php';

$page_title = 'Liên hệ';
$sdt_mua_hang = '0842892085';
$thong_tin_lien_he = [
    'ho_ten' => '',
    'so_dien_thoai' => '',
    'noi_dung' => '',
];
$loi_lien_he = '';
$gui_lien_he_thanh_cong = ($_GET['contact'] ?? '') === 'success';

// Xử lý form tư vấn: kiểm tra CSRF và dữ liệu trước khi lưu vào cơ sở dữ liệu.
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['gui_lien_he'])) {
    yeu_cau_csrf_token();

    foreach ($thong_tin_lien_he as $field => $value) {
        $posted_value = $_POST[$field] ?? '';
        $thong_tin_lien_he[$field] = is_string($posted_value) ? trim($posted_value) : '';
    }

    $errors = [];
    if (!du_lieu_text_hop_le($thong_tin_lien_he['ho_ten'], 100)) {
        $errors[] = 'Vui lòng nhập họ tên hợp lệ, không chỉ gồm ký tự đặc biệt và không quá 100 ký tự.';
    }
    if (!du_lieu_sdt_di_dong_hop_le($thong_tin_lien_he['so_dien_thoai'])) {
        $errors[] = 'Vui lòng nhập số di động Việt Nam gồm 10 chữ số.';
    }
    if (!du_lieu_text_hop_le($thong_tin_lien_he['noi_dung'], 2000)) {
        $errors[] = 'Vui lòng nhập nội dung hợp lệ, không chỉ gồm ký tự đặc biệt và không quá 2.000 ký tự.';
    }

    if ($errors !== []) {
        $loi_lien_he = implode(' ', $errors);
        http_response_code(422);
    } else {
        try {
            $stmt_lien_he = $pdo->prepare(
                'INSERT INTO lien_he_tu_van (ho_ten, so_dien_thoai, noi_dung)
                 VALUES (:ho_ten, :so_dien_thoai, :noi_dung)'
            );
            $stmt_lien_he->execute([
                ':ho_ten' => $thong_tin_lien_he['ho_ten'],
                ':so_dien_thoai' => $thong_tin_lien_he['so_dien_thoai'],
                ':noi_dung' => $thong_tin_lien_he['noi_dung'],
            ]);

            // Chuyển hướng sau khi lưu để tránh gửi lặp khi tải lại trang.
            header('Location: lien_he.php?contact=success#lien-he', true, 303);
            exit;
        } catch (PDOException $e) {
            error_log('Không thể lưu yêu cầu tư vấn: ' . $e->getMessage());
            $loi_lien_he = 'Chưa thể gửi yêu cầu lúc này. Vui lòng thử lại sau.';
            http_response_code(500);
        }
    }
}
?>
<?php require __DIR__ . '/includes/site_header.php'; ?>

<section class="home-section home-contact" id="lien-he">
                <div>
                    <iframe
                        class="contact-map"
                        src="https://maps.google.com/maps?q=B%E1%BA%A3n%20D%E1%BB%ADn%2C%20ph%C6%B0%E1%BB%9Dng%20Chi%E1%BB%81ng%20Sinh%2C%20S%C6%A1n%20La&output=embed"
                        title="Bản đồ địa chỉ liên hệ tại Bản Dửn, Sơn La"
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                    <div class="contact-details">
                        <h2>Liên hệ với chúng tôi</h2>
                        <p>Địa chỉ: Bản Dửn, phường Chiềng Sinh, tỉnh Sơn La</p>
                        <p>Điện thoại:
                            <a href="tel:<?= htmlspecialchars($sdt_mua_hang, ENT_QUOTES, 'UTF-8') ?>">
                                <?= htmlspecialchars($sdt_mua_hang, ENT_QUOTES, 'UTF-8') ?>
                            </a>
                        </p>
                        <p>Zalo:
                            <a href="https://zalo.me/<?= htmlspecialchars($sdt_mua_hang, ENT_QUOTES, 'UTF-8') ?>"
                                target="_blank" rel="noopener noreferrer">
                                https://zalo.me/<?= htmlspecialchars($sdt_mua_hang, ENT_QUOTES, 'UTF-8') ?>
                            </a>
                        </p>
                    </div>
                </div>

                <div class="contact-form-card">
                    <div class="contact-form-heading">
                        <h2>Đăng ký tư vấn</h2>
                        <p>Vui lòng nhập thông tin vào form dưới đây</p>
                    </div>
                    <form class="contact-form" method="post"
                        action="lien_he.php#lien-he">
                        <?php if ($gui_lien_he_thanh_cong): ?>
                        <p class="contact-notice" role="status">Cảm ơn bạn! Yêu cầu tư vấn đã được gửi thành công.</p>
                        <?php endif; ?>
                        <?php if ($loi_lien_he !== ''): ?>
                        <p class="contact-notice contact-notice-error" role="alert">
                            <?= htmlspecialchars($loi_lien_he, ENT_QUOTES, 'UTF-8') ?>
                        </p>
                        <?php endif; ?>
                        <input type="hidden" name="csrf_token"
                            value="<?= htmlspecialchars(tao_csrf_token(), ENT_QUOTES, 'UTF-8') ?>">
                        <input type="hidden" name="gui_lien_he" value="1">
                        <label class="sr-only" for="contact-name">Họ và tên</label>
                        <input id="contact-name" name="ho_ten" type="text" maxlength="100" required
                            placeholder="Họ và tên"
                            value="<?= htmlspecialchars($thong_tin_lien_he['ho_ten'], ENT_QUOTES, 'UTF-8') ?>">
                        <label class="sr-only" for="contact-phone">Số điện thoại</label>
                        <input id="contact-phone" name="so_dien_thoai" type="tel" maxlength="10"
                            pattern="0[35789][0-9]{8}" required placeholder="Số di động Việt Nam gồm 10 chữ số"
                            value="<?= htmlspecialchars($thong_tin_lien_he['so_dien_thoai'], ENT_QUOTES, 'UTF-8') ?>">
                        <label class="sr-only" for="contact-message">Nội dung lời nhắn</label>
                        <textarea id="contact-message" name="noi_dung" maxlength="2000" required
                            placeholder="Nội dung lời nhắn"><?= htmlspecialchars($thong_tin_lien_he['noi_dung'], ENT_QUOTES, 'UTF-8') ?></textarea>
                        <button class="contact-submit" type="submit">ĐĂNG KÝ</button>
                    </form>
                </div>
            </section>

<?php require __DIR__ . '/includes/site_footer.php'; ?>
