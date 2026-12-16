<?php
require_once __DIR__ . '/../../config/connect.php';
require_once __DIR__ . '/../../config/auth.php';
yeu_cau_vai_tro(['Admin', 'NhanVien']);

$gia_list = $pdo->query(
    'SELECT g.*, s.ma_san_pham, s.ten_san_pham
     FROM gia_nong_san g
     JOIN san_pham s ON s.id_san_pham = g.id_san_pham
     ORDER BY g.ngay_ap_dung DESC, g.id_gia DESC'
)->fetchAll();

$san_pham_list = $pdo->query(
    'SELECT id_san_pham, ma_san_pham, ten_san_pham
     FROM san_pham
     WHERE trang_thai = 1
     ORDER BY ten_san_pham'
)->fetchAll();

$e = static function ($value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
};

$csrf_token = tao_csrf_token();
$page_title = 'Giá nông sản tham khảo';
$active_menu = 'gia_nong_san';
require_once __DIR__ . '/../../includes/admin_header.php';
?>

<div class="page-header">
    <h2>Giá nông sản tham khảo</h2>
    <button class="btn btn-primary" onclick="moModal('them')">+ Thêm giá</button>
</div>
<div class="alert alert-success">
    Bảng này dùng để lưu giá mua/bán tham khảo theo ngày và theo dõi biến động giá; không tự cập nhật giá niêm yết trên
    trang khách hàng hoặc đơn giá mặc định của đơn hàng.
    Muốn thay đổi giá bán hiện hành, hãy cập nhật trong
    <a href="<?= $e(BASE_URL) ?>/modules/san_pham/index.php"><strong>Quản lý sản phẩm</strong></a>.
</div>

<?php if (empty($gia_list)): ?>
<div class="empty">Chưa có dữ liệu giá.</div>
<?php else: ?>
<div class="card-panel table-scroll-panel">
    <table>
        <thead>
            <tr>
                <th>STT</th>
                <th>Sản phẩm</th>
                <th>Loại giá</th>
                <th>Giá</th>
                <th>Ngày áp dụng</th>
                <th>Ngày kết thúc</th>
                <th>Ghi chú</th>
                <th class="action-column">Thao tác</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($gia_list as $index => $gia): ?>
            <tr>
                <td><?= $index + 1 ?></td>
                <td><?= $e($gia['ma_san_pham'] . ' - ' . $gia['ten_san_pham']) ?></td>
                <td><?= $gia['loai_gia'] === 'MUA' ? 'Giá mua' : 'Giá bán' ?></td>
                <td><?= number_format((float)$gia['gia'], 0, ',', '.') ?> đ</td>
                <td><?= $e($gia['ngay_ap_dung']) ?></td>
                <td><?= $e($gia['ngay_ket_thuc'] ?: 'Không xác định') ?></td>
                <td><?= $e($gia['ghi_chu']) ?></td>
                <td class="action-cell">
                    <button type="button" class="link-edit"
                        data-row='<?= $e(json_encode($gia, JSON_UNESCAPED_UNICODE)) ?>' onclick="sua(this)">Sửa</button>
                    <form class="action-form" method="post" action="delete.php"
                        data-confirm="Xóa bản ghi giá nông sản này?" data-confirm-title="Xác nhận xóa giá"
                        data-confirm-button="Xóa">
                        <input type="hidden" name="id_gia" value="<?= (int)$gia['id_gia'] ?>">
                        <button type="submit" class="link-delete">Xóa</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php endif; ?>

<div id="them" class="modal-overlay" onclick="if (event.target === this) dongModal('them')">
    <div class="modal-dialog">
        <div class="modal-header">
            <h3>Thêm giá nông sản</h3>
            <button class="modal-close" onclick="dongModal('them')">&times;</button>
        </div>
        <form method="post" action="insert.php" onsubmit="return gui(event, this, 'loi_them')">
            <input type="hidden" name="csrf_token" value="<?= $e($csrf_token) ?>">
            <div class="modal-body">
                <div id="loi_them" class="alert alert-error " data-css="u-display-none-cb4589"></div>
                <div class="form-group">
                    <label>Sản phẩm (*)</label>
                    <select name="id_san_pham" required>
                        <option value="">-- Chọn --</option>
                        <?php foreach ($san_pham_list as $san_pham): ?>
                        <option value="<?= (int)$san_pham['id_san_pham'] ?>">
                            <?= $e($san_pham['ma_san_pham'] . ' - ' . $san_pham['ten_san_pham']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Loại giá (*)</label>
                    <select name="loai_gia" required>
                        <option value="MUA">Giá mua</option>
                        <option value="BAN">Giá bán</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Giá (*)</label>
                    <input type="number" name="gia" min="0" step="0.01" required>
                </div>
                <div class="form-group">
                    <label>Ngày áp dụng (*)</label>
                    <input type="date" name="ngay_ap_dung" required>
                </div>
                <div class="form-group">
                    <label>Ngày kết thúc</label>
                    <input type="date" name="ngay_ket_thuc">
                </div>
                <div class="form-group">
                    <label>Ghi chú</label>
                    <textarea name="ghi_chu"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="dongModal('them')">Hủy</button>
                <button class="btn btn-primary">Lưu</button>
            </div>
        </form>
    </div>
</div>

<div id="sua" class="modal-overlay" onclick="if (event.target === this) dongModal('sua')">
    <div class="modal-dialog">
        <div class="modal-header">
            <h3>Sửa giá nông sản</h3>
            <button class="modal-close" onclick="dongModal('sua')">&times;</button>
        </div>
        <form method="post" action="update.php" onsubmit="return gui(event, this, 'loi_sua')">
            <input type="hidden" name="csrf_token" value="<?= $e($csrf_token) ?>">
            <input type="hidden" name="id_gia" id="id_gia">
            <div class="modal-body">
                <div id="loi_sua" class="alert alert-error " data-css="u-display-none-cb4589"></div>
                <div class="form-group">
                    <label>Sản phẩm (*)</label>
                    <select name="id_san_pham" id="id_san_pham" required>
                        <?php foreach ($san_pham_list as $san_pham): ?>
                        <option value="<?= (int)$san_pham['id_san_pham'] ?>">
                            <?= $e($san_pham['ma_san_pham'] . ' - ' . $san_pham['ten_san_pham']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Loại giá (*)</label>
                    <select name="loai_gia" id="loai_gia" required>
                        <option value="MUA">Giá mua</option>
                        <option value="BAN">Giá bán</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Giá (*)</label>
                    <input type="number" name="gia" id="gia" min="0" step="0.01" required>
                </div>
                <div class="form-group">
                    <label>Ngày áp dụng (*)</label>
                    <input type="date" name="ngay_ap_dung" id="ngay_ap_dung" required>
                </div>
                <div class="form-group">
                    <label>Ngày kết thúc</label>
                    <input type="date" name="ngay_ket_thuc" id="ngay_ket_thuc">
                </div>
                <div class="form-group">
                    <label>Ghi chú</label>
                    <textarea name="ghi_chu" id="ghi_chu"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="dongModal('sua')">Hủy</button>
                <button class="btn btn-primary">Lưu</button>
            </div>
        </form>
    </div>
</div>

<script>
function moModal(id) {
    document.getElementById(id).classList.add('show');
}

function dongModal(id) {
    document.getElementById(id).classList.remove('show');
}

function sua(button) {
    const gia = JSON.parse(button.dataset.row);
    const fields = [
        'id_gia',
        'id_san_pham',
        'loai_gia',
        'gia',
        'ngay_ap_dung',
        'ngay_ket_thuc',
        'ghi_chu'
    ];

    fields.forEach(function(field) {
        document.getElementById(field).value = gia[field] || '';
    });

    moModal('sua');
}

async function gui(event, form, errorId) {
    event.preventDefault();

    const response = await fetch(form.action, {
        method: 'POST',
        body: new FormData(form)
    });
    const result = await response.json();
    const errorBox = document.getElementById(errorId);

    if (result.ok) {
        window.location.reload();
        return false;
    }

    errorBox.replaceChildren();
    const errorList = document.createElement('ul');
    result.errors.forEach(function(message) {
        const item = document.createElement('li');
        item.textContent = message;
        errorList.appendChild(item);
    });
    errorBox.appendChild(errorList);
    errorBox.style.display = 'block';
    return false;
}
</script>

<?php require_once __DIR__ . '/../../includes/admin_footer.php'; ?>