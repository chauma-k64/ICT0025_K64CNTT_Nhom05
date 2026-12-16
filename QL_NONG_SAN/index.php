<?php
declare(strict_types=1);

require_once __DIR__ . '/config/connect.php';
require_once __DIR__ . '/config/auth.php';

$page_title = '';
$sdt_mua_hang = '0842892085';
$ds_vung = $pdo->query('SELECT * FROM vung_trong WHERE trang_thai = 1 ORDER BY ten_vung_trong ASC')->fetchAll();

$cau_chuyen_san_pham_tieu_bieu = [
    1 => [
        'vung' => 'Yên Châu',
        'cau_chuyen' => 'Mỗi mùa xoài về, những vườn cây lại rộn ràng trong nắng. Xoài tròn Yên Châu được yêu mến bởi dáng quả nhỏ, vị ngọt đậm và hương thơm đặc trưng — hương vị gợi nhớ những ngày hè ở Sơn La.',
    ],
    2 => [
        'vung' => 'Mộc Châu',
        'cau_chuyen' => 'Từ cao nguyên Mộc Châu, những trái mận tím căng mọng mang đến vị giòn và ngọt thanh. Thức quà theo mùa khiến người ta nhớ về những chuyến ghé thăm cao nguyên và buổi quây quần bên đĩa trái cây chín.',
    ],
    5 => [
        'vung' => 'Tà Xùa',
        'cau_chuyen' => 'Từ vùng cao Tà Xùa, những búp chè Shan tuyết góp nên một chén trà có hương thơm tự nhiên và nét mộc mạc riêng. Nhấp một ngụm trà ấm cũng là dịp chậm lại, thưởng thức hương vị của miền núi Sơn La.',
    ],
];
$ids_san_pham_tieu_bieu = array_keys($cau_chuyen_san_pham_tieu_bieu);
$placeholders_san_pham = implode(',', array_fill(0, count($ids_san_pham_tieu_bieu), '?'));
$stmt_san_pham_tieu_bieu = $pdo->prepare(
    'SELECT id_san_pham, ten_san_pham, mo_ta, anh_dai_dien
     FROM san_pham
     WHERE trang_thai = 1 AND id_san_pham IN (' . $placeholders_san_pham . ')'
);
$stmt_san_pham_tieu_bieu->execute($ids_san_pham_tieu_bieu);
$san_pham_theo_id = [];
foreach ($stmt_san_pham_tieu_bieu->fetchAll() as $san_pham) {
    $san_pham_theo_id[(int)$san_pham['id_san_pham']] = $san_pham;
}
$ds_san_pham_tieu_bieu = [];
foreach ($ids_san_pham_tieu_bieu as $id_san_pham) {
    if (isset($san_pham_theo_id[$id_san_pham])) {
        $ds_san_pham_tieu_bieu[] = array_merge(
            $san_pham_theo_id[$id_san_pham],
            $cau_chuyen_san_pham_tieu_bieu[$id_san_pham]
        );
    }
}
?>
<?php require __DIR__ . '/includes/site_header.php'; ?>

<section class="home-hero">
                <div class="home-hero-copy">
                    <p class="home-eyebrow">Hợp Tác Xã Nhóm 05 · Thành lập năm 2026</p>
                    <h1>Nông sản Sơn La,<br>kết nối bằng sự tận tâm</h1>
                    <p>
                        Từ những vùng trồng địa phương đến bàn ăn của bạn, Hợp Tác Xã Nhóm 05
                        mong muốn kết nối đa dạng nông sản với khách hàng bằng sự minh bạch,
                        chu đáo và thuận tiện.
                    </p>
                    <div class="home-actions">
                        <a class="home-button home-button-primary" href="san_pham.php">
                            Khám phá sản phẩm
                        </a>
                        <a class="home-button" href="gioi_thieu.php">Tìm hiểu về HTX</a>
                    </div>
                </div>
                <aside class="home-hero-note">
                    <span class="home-hero-year">2026</span>
                    <strong>Bắt đầu hành trình nông sản</strong>
                    <p>Một hợp tác xã trẻ, cùng hướng đến sự gắn kết giữa người trồng và khách hàng.</p>
                </aside>
            </section>

            <section class="home-section" id="gioi-thieu">
                <p class="home-section-kicker">Về chúng tôi</p>
                <h2>Hợp Tác Xã Nhóm 05</h2>
                <div class="home-about-grid">
                    <p class="home-about-copy">
                        Được thành lập năm 2026, Hợp Tác Xã Nhóm 05 hướng đến giới thiệu nhiều loại
                        nông sản và kết nối khách hàng với thông tin vùng trồng. Chúng tôi mong muốn
                        mỗi lựa chọn đều bắt đầu bằng thông tin rõ ràng và sự tư vấn tận tình.
                    </p>
                    <div class="home-facts">
                        <div class="home-fact">
                            <strong>2026</strong>
                            <span>Năm thành lập</span>
                        </div>
                        <div class="home-fact">
                            <strong>Đa dạng</strong>
                            <span>Các loại nông sản</span>
                        </div>
                    </div>
                </div>
            </section>

            <section class="home-section">
                <p class="home-section-kicker">Giá trị hướng đến</p>
                <h2>Đồng hành từ vùng trồng đến đơn hàng</h2>
                <p class="home-section-intro">
                    Chúng tôi xây dựng trải nghiệm mua nông sản dựa trên thông tin dễ tìm,
                    lựa chọn phong phú và hỗ trợ gần gũi.
                </p>
                <div class="home-value-grid">
                    <article class="home-value-card">
                        <h3>Quan tâm nguồn gốc</h3>
                        <p>Ưu tiên cung cấp thông tin vùng trồng để khách hàng hiểu hơn về nơi nông sản được kết nối.
                        </p>
                    </article>
                    <article class="home-value-card">
                        <h3>Nhiều lựa chọn nông sản</h3>
                        <p>Giới thiệu đa dạng mặt hàng, giúp khách dễ tìm sản phẩm phù hợp nhu cầu.</p>
                    </article>
                    <article class="home-value-card">
                        <h3>Hỗ trợ tận tình</h3>
                        <p>Khách hàng có thể liên hệ trực tiếp để trao đổi về sản phẩm, số lượng và cách đặt hàng.</p>
                    </article>
                </div>
            </section>

            <?php if (!empty($ds_san_pham_tieu_bieu)): ?>
            <section class="home-section">
                <p class="home-section-kicker">Hương vị Sơn La</p>
                <h2>Mỗi sản vật là một câu chuyện</h2>
                <p class="home-section-intro">
                    Cùng khám phá một vài sản phẩm tiêu biểu và những nét riêng gắn với vùng đất nơi sản vật được biết đến.
                </p>
                <div class="home-featured-grid">
                    <?php foreach ($ds_san_pham_tieu_bieu as $san_pham): ?>
                    <?php
                    $anh_san_pham = !empty($san_pham['anh_dai_dien'])
                        ? BASE_URL . '/' . ltrim($san_pham['anh_dai_dien'], '/')
                        : BASE_URL . '/assets/images/logo_nhom05.png';
                    ?>
                    <article class="home-featured-card">
                        <img
                            class="home-featured-image"
                            src="<?= htmlspecialchars($anh_san_pham, ENT_QUOTES, 'UTF-8') ?>"
                            alt="<?= htmlspecialchars($san_pham['ten_san_pham'], ENT_QUOTES, 'UTF-8') ?>"
                            loading="lazy">
                        <div class="home-featured-body">
                            <p class="home-featured-origin">
                                <?= htmlspecialchars($san_pham['vung'], ENT_QUOTES, 'UTF-8') ?>
                            </p>
                            <h3><?= htmlspecialchars($san_pham['ten_san_pham'], ENT_QUOTES, 'UTF-8') ?></h3>
                            <p class="home-featured-description">
                                <?= htmlspecialchars($san_pham['mo_ta'], ENT_QUOTES, 'UTF-8') ?>
                            </p>
                            <div class="home-featured-story">
                                <strong>Câu chuyện sản phẩm</strong>
                                <p><?= htmlspecialchars($san_pham['cau_chuyen'], ENT_QUOTES, 'UTF-8') ?></p>
                            </div>
                        </div>
                    </article>
                    <?php endforeach; ?>
                </div>
            </section>
            <?php endif; ?>

            <section class="home-section" id="vung-trong">
                <p class="home-section-kicker">Vùng nguyên liệu</p>
                <h2>Kết nối cùng các vùng trồng</h2>
                <p class="home-section-intro">
                    Tìm hiểu các vùng trồng đang được giới thiệu bởi Hợp Tác Xã Nhóm 05.
                    Chọn một vùng để xem các sản phẩm liên quan.
                </p>
                <?php if (!empty($ds_vung)): ?>
                <div class="home-region-grid">
                    <?php foreach ($ds_vung as $v): ?>
                    <a class="home-region-card" href="san_pham.php?vung=<?= (int)$v['id_vung_trong'] ?>">
                        <strong><?= htmlspecialchars($v['ten_vung_trong'], ENT_QUOTES, 'UTF-8') ?></strong>
                        <span>Xem sản phẩm từ vùng trồng này</span>
                    </a>
                    <?php endforeach; ?>
                </div>
                <?php else: ?>
                <p class="home-region-empty">Thông tin vùng trồng sẽ được cập nhật trong thời gian tới.</p>
                <?php endif; ?>
            </section>

            <section class="home-section">
                <p class="home-section-kicker">Cách chúng tôi kết nối</p>
                <h2>Quy trình đặt hàng đơn giản</h2>
                <div class="home-process-grid">
                    <article class="home-process-card">
                        <span class="home-step-number">01</span>
                        <h3>Chọn sản phẩm</h3>
                        <p>Tham khảo danh mục nông sản và tìm mặt hàng bạn quan tâm.</p>
                    </article>
                    <article class="home-process-card">
                        <span class="home-step-number">02</span>
                        <h3>Gửi yêu cầu</h3>
                        <p>Liên hệ HTX, cho biết sản phẩm và số lượng dự kiến cần đặt.</p>
                    </article>
                    <article class="home-process-card">
                        <span class="home-step-number">03</span>
                        <h3>Xác nhận thông tin</h3>
                        <p>Trao đổi với HTX để xác nhận tình trạng hàng và thông tin giao nhận.</p>
                    </article>
                    <article class="home-process-card">
                        <span class="home-step-number">04</span>
                        <h3>Hoàn tất đơn hàng</h3>
                        <p>Thống nhất phương thức nhận hàng và các thông tin cần thiết trước khi đặt.</p>
                    </article>
                </div>
            </section>

<?php require __DIR__ . '/includes/site_footer.php'; ?>
