<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/connect.php';
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../includes/chung_tu_helpers.php';
yeu_cau_vai_tro(['Admin', 'NhanVien']);

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$row = null;
if ($id !== null && $id !== false) {
    $stmt = $pdo->prepare('SELECT * FROM don_hang_tu_do WHERE id_don_hang_tu_do = :id AND trang_thai = 1');
    $stmt->execute([':id' => $id]);
    $row = $stmt->fetch();
    if (!$row) {
        http_response_code(404);
        exit('Không tìm thấy đơn hàng đang hoạt động.');
    }
}

$sp_list = $pdo->query(
    'SELECT id_san_pham, ma_san_pham, ten_san_pham, don_vi_tinh, gia_ban
     FROM san_pham WHERE trang_thai = 1 ORDER BY ten_san_pham'
)->fetchAll();
$flash = chung_tu_lay_flash();
$old_input = chung_tu_lay_old_input();
$form_values = array_merge($row ?? [], $flash !== null && $flash['type'] === 'error' ? $old_input : []);
$selected_unit = '';
foreach ($sp_list as $sp) {
    if ((int)($form_values['id_san_pham'] ?? 0) === (int)$sp['id_san_pham']) {
        $selected_unit = (string)$sp['don_vi_tinh'];
        break;
    }
}
$page_title = $row ? 'Sửa đơn hàng tự do' : 'Tạo đơn hàng tự do';
$active_menu = 'don_hang_tu_do';
require_once __DIR__ . '/../../includes/admin_header.php';
?>

<div class="page-header">
    <h2><?= $row ? 'Sửa đơn hàng tự do' : 'Tạo đơn hàng tự do' ?></h2>
    <a class="btn btn-secondary" href="index.php">← Quay lại danh sách</a>
</div>
<?php if ($flash !== null): ?>
    <div class="alert alert-error"><?= chung_tu_esc($flash['message']) ?></div>
<?php endif; ?>
<?php if ($sp_list === []): ?>
    <div class="alert alert-error">Cần có ít nhất một sản phẩm đang hoạt động trước khi tạo đơn.</div>
<?php else: ?>
<div class="card-panel">
    <form method="post" action="save.php">
        <input type="hidden" name="csrf_token" value="<?= chung_tu_esc(tao_csrf_token()) ?>">
        <input type="hidden" name="id_don_hang_tu_do" value="<?= (int)($row['id_don_hang_tu_do'] ?? 0) ?>">
        <div class="form-grid">
            <div class="form-group">
                <label for="ma_don">Mã đơn (*)</label>
                <input id="ma_don" name="ma_don" maxlength="30" required
                       value="<?= chung_tu_esc($form_values['ma_don'] ?? '') ?>" placeholder="Ví dụ: DT001">
            </div>
            <div class="form-group">
                <label for="ten_khach_hang">Tên khách hàng (*)</label>
                <input id="ten_khach_hang" name="ten_khach_hang" maxlength="150" required
                       value="<?= chung_tu_esc($form_values['ten_khach_hang'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label for="so_dien_thoai">Số điện thoại (*)</label>
                <input id="so_dien_thoai" name="so_dien_thoai" type="tel" maxlength="20" required
                       value="<?= chung_tu_esc($form_values['so_dien_thoai'] ?? '') ?>" placeholder="Ví dụ: 0912345678">
            </div>
            <div class="form-group">
                <label for="dia_chi">Địa chỉ giao hàng</label>
                <input id="dia_chi" name="dia_chi" maxlength="255"
                       value="<?= chung_tu_esc($form_values['dia_chi'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label for="id_san_pham">Sản phẩm (*)</label>
                <select id="id_san_pham" name="id_san_pham" required>
                    <option value="">-- Chọn sản phẩm --</option>
                    <?php foreach ($sp_list as $sp): ?>
                        <option value="<?= (int)$sp['id_san_pham'] ?>"
                                data-unit="<?= chung_tu_esc($sp['don_vi_tinh']) ?>"
                                data-price="<?= chung_tu_esc($sp['gia_ban']) ?>"
                                <?= (int)($form_values['id_san_pham'] ?? 0) === (int)$sp['id_san_pham'] ? 'selected' : '' ?>>
                            <?= chung_tu_esc($sp['ma_san_pham'] . ' - ' . $sp['ten_san_pham'] . ' (' . $sp['don_vi_tinh'] . ')') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="so_luong">Số lượng (*)</label>
                <div class="quantity-unit-input">
                    <input id="so_luong" name="so_luong" type="number" min="0.01" step="0.01" required
                           value="<?= chung_tu_esc($form_values['so_luong'] ?? '') ?>">
                    <span id="don_vi_tinh_hien_thi" class="quantity-unit-label">
                        <?= chung_tu_esc($selected_unit !== '' ? $selected_unit : 'Đơn vị') ?>
                    </span>
                </div>
            </div>
            <div class="form-group">
                <label for="don_gia">Đơn giá (đồng) (*)</label>
                <input id="don_gia" name="don_gia" type="number" min="0" step="0.01" required
                       value="<?= chung_tu_esc($form_values['don_gia'] ?? '') ?>">
                <div id="don_gia_help" class="form-help">Chọn sản phẩm để tự điền giá bán; bạn vẫn có thể điều chỉnh đơn giá.</div>
            </div>
            <div class="form-group">
                <label for="da_thanh_toan">Đã thanh toán (đồng)</label>
                <input id="da_thanh_toan" name="da_thanh_toan" type="number" min="0" step="0.01"
                       value="<?= chung_tu_esc($form_values['da_thanh_toan'] ?? '0.00') ?>">
            </div>
            <div class="form-group">
                <label for="ngay_dat">Ngày đặt (*)</label>
                <input id="ngay_dat" name="ngay_dat" type="date" required
                       value="<?= chung_tu_esc($form_values['ngay_dat'] ?? date('Y-m-d')) ?>">
            </div>
            <div class="form-group">
                <label for="ngay_giao_du_kien">Ngày giao dự kiến</label>
                <input id="ngay_giao_du_kien" name="ngay_giao_du_kien" type="date"
                       value="<?= chung_tu_esc($form_values['ngay_giao_du_kien'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label for="tien_do">Tiến độ (*)</label>
                <select id="tien_do" name="tien_do" required>
                    <?php
                    $progress_options = [
                        'CHO_XAC_NHAN' => 'Chờ xác nhận',
                        'DANG_GIAO_NHAN' => 'Đang giao/nhận',
                        'HOAN_THANH' => 'Hoàn thành',
                        'DA_HUY' => 'Đã hủy',
                    ];
                    foreach ($progress_options as $value => $label):
                    ?>
                        <option value="<?= $value ?>" <?= ($form_values['tien_do'] ?? 'CHO_XAC_NHAN') === $value ? 'selected' : '' ?>>
                            <?= $label ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="ghi_chu">Ghi chú</label>
                <textarea id="ghi_chu" name="ghi_chu" rows="3"><?= chung_tu_esc($form_values['ghi_chu'] ?? '') ?></textarea>
            </div>
        </div>
        <p class="form-help">Thành tiền và trạng thái thanh toán được hệ thống tự tính.</p>
        <div data-css="u-margin-top-18px-82e88f">
            <button type="submit" class="btn btn-primary">Lưu đơn hàng</button>
            <a class="btn btn-secondary" href="index.php">Hủy</a>
        </div>
    </form>
</div>
<script>
const productSelect = document.getElementById('id_san_pham');
const unitLabel = document.getElementById('don_vi_tinh_hien_thi');
const unitPriceInput = document.getElementById('don_gia');
const unitPriceHelp = document.getElementById('don_gia_help');

function updateProductDetails(setPrice) {
    const option = productSelect.options[productSelect.selectedIndex];
    unitLabel.textContent = option && option.dataset.unit ? option.dataset.unit : 'Đơn vị';

    if (!setPrice) return;

    const price = option ? option.dataset.price : '';
    if (price !== '' && Number(price) > 0) {
        unitPriceInput.value = price;
        unitPriceHelp.textContent = 'Đã điền giá bán hiện tại của sản phẩm; bạn vẫn có thể điều chỉnh.';
    } else {
        unitPriceInput.value = '';
        unitPriceHelp.textContent = 'Sản phẩm chưa có giá bán; vui lòng nhập đơn giá.';
    }
}

productSelect.addEventListener('change', function() {
    updateProductDetails(true);
});
updateProductDetails(false);
</script>
<?php endif; ?>

<?php require_once __DIR__ . '/../../includes/admin_footer.php'; ?>
