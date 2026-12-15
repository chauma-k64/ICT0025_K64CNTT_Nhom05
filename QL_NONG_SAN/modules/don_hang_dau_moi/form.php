<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/connect.php';
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../includes/chung_tu_helpers.php';
yeu_cau_vai_tro(['Admin', 'NhanVien']);

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$row = null;
if ($id !== null && $id !== false) {
    $stmt = $pdo->prepare('SELECT * FROM don_hang_dau_moi WHERE id_don_hang = :id AND trang_thai = 1');
    $stmt->execute([':id' => $id]);
    $row = $stmt->fetch();
    if (!$row) {
        http_response_code(404);
        exit('Không tìm thấy đơn hàng đang hoạt động.');
    }
}

$dau_moi_list = $pdo->query(
    'SELECT id_dau_moi, ma_dau_moi, ten_dau_moi, loai_dau_moi
     FROM dau_moi WHERE trang_thai = 1 ORDER BY ten_dau_moi'
)->fetchAll();
$sp_list = $pdo->query('SELECT id_san_pham, ma_san_pham, ten_san_pham, don_vi_tinh FROM san_pham WHERE trang_thai = 1 ORDER BY ten_san_pham')->fetchAll();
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
$page_title = $row ? 'Sửa đơn hàng đầu mối' : 'Tạo đơn hàng đầu mối';
$active_menu = 'don_hang_dau_moi';
require_once __DIR__ . '/../../includes/admin_header.php';
?>

<div class="page-header">
    <h2><?= $row ? 'Sửa đơn hàng' : 'Tạo đơn hàng mới' ?></h2>
    <a class="btn btn-secondary" href="index.php">← Quay lại danh sách</a>
</div>
<?php if ($flash !== null): ?>
    <div class="alert alert-error"><?= chung_tu_esc($flash['message']) ?></div>
<?php endif; ?>
<?php if ($dau_moi_list === [] || $sp_list === []): ?>
    <div class="alert alert-error">Cần có ít nhất một đầu mối và một sản phẩm đang hoạt động trước khi tạo đơn.</div>
<?php else: ?>
<div class="card-panel">
    <form method="post" action="save.php">
        <input type="hidden" name="csrf_token" value="<?= chung_tu_esc(tao_csrf_token()) ?>">
        <input type="hidden" name="id_don_hang" value="<?= (int)($row['id_don_hang'] ?? 0) ?>">
        <div class="form-grid">
            <div class="form-group">
                <label for="ma_don">Mã đơn (*)</label>
                <input id="ma_don" name="ma_don" maxlength="30" required
                       value="<?= chung_tu_esc($form_values['ma_don'] ?? '') ?>" placeholder="Ví dụ: DH002">
            </div>
            <div class="form-group">
                <label for="loai_don">Loại đơn (*)</label>
                <select id="loai_don" name="loai_don" required>
                    <option value="XUAT_BAN" <?= ($form_values['loai_don'] ?? 'XUAT_BAN') === 'XUAT_BAN' ? 'selected' : '' ?>>Xuất bán cho đầu mối xuất bán</option>
                    <option value="MUA_VE" <?= ($form_values['loai_don'] ?? '') === 'MUA_VE' ? 'selected' : '' ?>>Mua về từ đầu mối thu mua</option>
                </select>
            </div>
            <div class="form-group">
                <label for="id_dau_moi">Đầu mối (*)</label>
                <select id="id_dau_moi" name="id_dau_moi" required>
                    <option value="">-- Chọn đầu mối phù hợp với loại đơn --</option>
                    <?php foreach ($dau_moi_list as $dm): ?>
                        <option value="<?= (int)$dm['id_dau_moi'] ?>"
                                data-kind="<?= chung_tu_esc($dm['loai_dau_moi']) ?>"
                                <?= (int)($form_values['id_dau_moi'] ?? 0) === (int)$dm['id_dau_moi'] ? 'selected' : '' ?>>
                            <?= chung_tu_esc($dm['ma_dau_moi'] . ' - ' . $dm['ten_dau_moi'] . ($dm['loai_dau_moi'] === 'XUAT_BAN' ? ' (Xuất bán)' : ' (Thu mua)')) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <div class="form-help">Xuất bán chọn đầu mối loại xuất bán; mua về chọn đầu mối thu mua.</div>
            </div>
            <div class="form-group">
                <label for="id_san_pham">Sản phẩm (*)</label>
                <select id="id_san_pham" name="id_san_pham" required>
                    <option value="">-- Chọn sản phẩm --</option>
                    <?php foreach ($sp_list as $sp): ?>
                        <option value="<?= (int)$sp['id_san_pham'] ?>" data-unit="<?= chung_tu_esc($sp['don_vi_tinh']) ?>" <?= (int)($form_values['id_san_pham'] ?? 0) === (int)$sp['id_san_pham'] ? 'selected' : '' ?>>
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
            </div>
            <div class="form-group">
                <label for="da_thanh_toan">Đã thanh toán lũy kế (đồng)</label>
                <input id="da_thanh_toan" name="da_thanh_toan" type="number" min="0" step="0.01"
                       value="<?= chung_tu_esc($form_values['da_thanh_toan'] ?? '0.00') ?>">
                <div class="form-help">Với đơn xuất bán: số đã thu. Với đơn mua về: số đã trả.</div>
            </div>
            <div class="form-group">
                <label for="ngay_dat">Ngày đặt (*)</label>
                <input id="ngay_dat" name="ngay_dat" type="date" required
                       value="<?= chung_tu_esc($form_values['ngay_dat'] ?? date('Y-m-d')) ?>">
            </div>
            <div class="form-group">
                <label for="ngay_giao_du_kien">Ngày giao/nhận dự kiến</label>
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
const orderType = document.getElementById('loai_don');
const contact = document.getElementById('id_dau_moi');
const productSelect = document.getElementById('id_san_pham');
const unitLabel = document.getElementById('don_vi_tinh_hien_thi');

function updateQuantityUnit() {
    const option = productSelect.options[productSelect.selectedIndex];
    unitLabel.textContent = option && option.dataset.unit ? option.dataset.unit : 'Đơn vị';
}

function filterContacts() {
    const requiredKind = orderType.value === 'XUAT_BAN' ? 'XUAT_BAN' : 'THU_MUA';
    let selectedAllowed = false;
    Array.from(contact.options).forEach(function(option) {
        if (option.value === '') return;
        const allowed = option.dataset.kind === requiredKind;
        option.hidden = !allowed;
        if (option.selected && allowed) selectedAllowed = true;
    });
    if (!selectedAllowed) contact.value = '';
}
orderType.addEventListener('change', filterContacts);
productSelect.addEventListener('change', updateQuantityUnit);
filterContacts();
updateQuantityUnit();
</script>
<?php endif; ?>

<?php require_once __DIR__ . '/../../includes/admin_footer.php'; ?>
