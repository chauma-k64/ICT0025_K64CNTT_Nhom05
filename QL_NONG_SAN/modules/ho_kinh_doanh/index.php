<?php
require_once __DIR__ . '/../../config/connect.php';
require_once __DIR__ . '/../../config/auth.php';
yeu_cau_vai_tro(['Admin', 'NhanVien']);
$csrf_token = tao_csrf_token();

$tu_khoa = isset($_GET['q']) && is_string($_GET['q']) ? trim($_GET['q']) : '';
$sql = 'SELECT h.*, v.ma_vung_trong, v.ten_vung_trong
        FROM ho_kinh_doanh h
        JOIN vung_trong v ON v.id_vung_trong = h.id_vung_trong
        WHERE h.trang_thai = 1';
$params = [];

if ($tu_khoa !== '') {
    $sql .= ' AND (
        h.ma_ho LIKE ? OR h.ten_ho LIKE ? OR h.ten_chu_ho LIKE ?
        OR h.so_dien_thoai LIKE ? OR h.dia_chi_chi_tiet LIKE ?
        OR v.ma_vung_trong LIKE ? OR v.ten_vung_trong LIKE ?
    )';
    $gia_tri_tim = '%' . $tu_khoa . '%';
    $params = array_fill(0, 7, $gia_tri_tim);
}

$sql .= ' ORDER BY h.id_ho DESC';
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$ds = $stmt->fetchAll();
$ds_vung = $pdo->query(
    'SELECT id_vung_trong, ma_vung_trong, ten_vung_trong
     FROM vung_trong WHERE trang_thai = 1 ORDER BY ten_vung_trong'
)->fetchAll();
$escape = static fn($v): string => htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
$page_title = 'Quản lý Hộ kinh doanh'; $active_menu = 'ho_kinh_doanh';
require_once __DIR__ . '/../../includes/admin_header.php';
?>
<div class="page-header">
    <h2>Danh sách Hộ kinh doanh</h2>
    <div data-css="u-display-flex-gap-8px-flex-wrap-wrap-eff7cd">
        <form method="get" data-css="u-display-flex-gap-6px-flex-wrap-wrap-47aa33">
            <input
                type="text"
                name="q"
                value="<?= $escape($tu_khoa) ?>"
                placeholder="Tìm mã hộ, tên, số điện thoại..."
                data-css="u-padding-8px-12px-border-1px-solid-cbd5e1-border-ea07c5">
            <button type="submit" class="btn btn-secondary">Tìm</button>
            <?php if ($tu_khoa !== ''): ?>
                <a href="index.php" class="btn btn-secondary">Xóa lọc</a>
            <?php endif; ?>
        </form>
        <button type="button" class="btn btn-primary" onclick="moModal('them')">
            + Thêm hộ kinh doanh mới
        </button>
        <a href="thung_rac.php" class="btn btn-secondary">Thùng rác</a>
    </div>
</div>
<?php if (!$ds): ?><div class="empty">Chưa có hộ kinh doanh hoạt động.</div><?php else: ?>
<div class="card-panel table-scroll-panel">
    <table>
        <thead>
            <tr>
                <th>STT</th>
                <th>Mã hộ</th>
                <th>Tên hộ</th>
                <th>Chủ hộ</th>
                <th>Số điện thoại</th>
                <th>Địa chỉ</th>
                <th>Vùng trồng</th>
                <th>Ngày tham gia</th>
                <th class="action-column">Thao tác</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($ds as $i => $r): ?><tr>
                <td><?= $i + 1 ?></td>
                <td><?= $escape($r['ma_ho']) ?></td>
                <td><?= $escape($r['ten_ho']) ?></td>
                <td><?= $escape($r['ten_chu_ho']) ?></td>
                <td><?= $escape($r['so_dien_thoai']) ?></td>
                <td><?= $escape($r['dia_chi_chi_tiet']) ?></td>
                <td><?= $escape($r['ma_vung_trong'] . ' - ' . $r['ten_vung_trong']) ?></td>
                <td><?= $escape($r['ngay_tham_gia']) ?></td>
                <td class="action-cell"><button type="button" class="link-edit"
                        data-row='<?= $escape(json_encode($r, JSON_UNESCAPED_UNICODE)) ?>'
                        onclick="sua(this)">Sửa</button>
                    <form class="action-form" method="post" action="delete.php"
                        data-confirm="Chuyển hộ kinh doanh này vào thùng rác?"
                        data-confirm-title="Xác nhận chuyển vào thùng rác"
                        data-confirm-button="Chuyển vào thùng rác"><input type="hidden"
                            name="id_ho" value="<?= (int)$r['id_ho'] ?>"><button type="submit"
                            class="link-delete">Xóa</button></form>
                </td>
            </tr><?php endforeach; ?></tbody>
    </table>
</div><?php endif; ?>

<div id="them" class="modal-overlay" onclick="if(event.target === this) dongModal('them')">
    <div class="modal-dialog">
        <div class="modal-header">
            <h3>Thêm hộ kinh doanh</h3><button class="modal-close" onclick="dongModal('them')">&times;</button>
        </div>
        <form method="post" action="insert.php" onsubmit="return gui(event,this,'loi_them')">
            <input type="hidden" name="csrf_token" value="<?= $escape($csrf_token) ?>">
            <div class="modal-body">
                <div id="loi_them" class="alert alert-error" data-css="u-display-none-cb4589"></div>
                <div class="form-group"><label>Mã hộ (*)</label><input name="ma_ho" maxlength="30" required></div>
                <div class="form-group"><label>Tên hộ (*)</label><input name="ten_ho" maxlength="150" required></div>
                <div class="form-group"><label>Chủ hộ (*)</label><input name="ten_chu_ho" maxlength="100" required>
                </div>
                <div class="form-group"><label>Số điện thoại (*)</label><input type="tel" name="so_dien_thoai"
                        maxlength="10" pattern="0[35789][0-9]{8}" required></div>
                <div class="form-group"><label>Địa chỉ (*)</label><input name="dia_chi_chi_tiet" maxlength="255"
                        required></div>
                <div class="form-group"><label>Vùng trồng (*)</label><select name="id_vung_trong" required>
                        <option value="">-- Chọn vùng trồng --</option><?php foreach ($ds_vung as $v): ?><option
                            value="<?= (int)$v['id_vung_trong'] ?>">
                            <?= $escape($v['ma_vung_trong'].' - '.$v['ten_vung_trong']) ?></option><?php endforeach; ?>
                    </select></div>
                <div class="form-group"><label>Ngày tham gia (*)</label><input type="date" name="ngay_tham_gia"
                        required></div>
            </div>
            <div class="modal-footer"><button type="button" class="btn btn-secondary"
                    onclick="dongModal('them')">Hủy</button><button class="btn btn-primary">Lưu</button></div>
        </form>
    </div>
</div>

<div id="sua" class="modal-overlay" onclick="if(event.target === this) dongModal('sua')">
    <div class="modal-dialog">
        <div class="modal-header">
            <h3>Sửa hộ kinh doanh</h3><button class="modal-close" onclick="dongModal('sua')">&times;</button>
        </div>
        <form method="post" action="update.php" onsubmit="return gui(event,this,'loi_sua')"><input type="hidden"
                name="id_ho" id="id_ho"><input type="hidden" name="csrf_token" value="<?= $escape($csrf_token) ?>">
            <div class="modal-body">
                <div id="loi_sua" class="alert alert-error" data-css="u-display-none-cb4589"></div>
                <div class="form-group"><label>Mã hộ (*)</label><input name="ma_ho" id="ma_ho" maxlength="30" required>
                </div>
                <div class="form-group"><label>Tên hộ (*)</label><input name="ten_ho" id="ten_ho" maxlength="150"
                        required></div>
                <div class="form-group"><label>Chủ hộ (*)</label><input name="ten_chu_ho" id="ten_chu_ho"
                        maxlength="100" required></div>
                <div class="form-group"><label>Số điện thoại (*)</label><input type="tel" name="so_dien_thoai"
                        id="so_dien_thoai" maxlength="10" pattern="0[35789][0-9]{8}" required></div>
                <div class="form-group"><label>Địa chỉ (*)</label><input name="dia_chi_chi_tiet" id="dia_chi_chi_tiet"
                        maxlength="255" required></div>
                <div class="form-group"><label>Vùng trồng (*)</label><select name="id_vung_trong" id="id_vung_trong"
                        required><?php foreach ($ds_vung as $v): ?><option value="<?= (int)$v['id_vung_trong'] ?>">
                            <?= $escape($v['ma_vung_trong'].' - '.$v['ten_vung_trong']) ?></option>
                        <?php endforeach; ?></select></div>
                <div class="form-group"><label>Ngày tham gia (*)</label><input type="date" name="ngay_tham_gia"
                        id="ngay_tham_gia" required></div>
            </div>
            <div class="modal-footer"><button type="button" class="btn btn-secondary"
                    onclick="dongModal('sua')">Hủy</button><button class="btn btn-primary">Lưu</button></div>
        </form>
    </div>
</div>
<script>
function moModal(id) {
    document.getElementById(id).classList.add('show')
}

function dongModal(id) {
    document.getElementById(id).classList.remove('show')
}

function sua(b) {
    const r = JSON.parse(b.dataset.row);
    for (const k of ['id_ho', 'ma_ho', 'ten_ho', 'ten_chu_ho', 'so_dien_thoai', 'dia_chi_chi_tiet', 'id_vung_trong',
            'ngay_tham_gia'
        ]) document.getElementById(k).value = r[k];
    moModal('sua')
}
async function gui(e, f, id) {
    e.preventDefault();
    const box = document.getElementById(id);
    const r = await fetch(f.action, {
        method: 'POST',
        body: new FormData(f)
    });
    const d = await r.json();
    if (!d.ok) {
        box.innerHTML = '<ul>' + d.errors.map(x => '<li>' + x.replace(/[&<>"']/g, c => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        } [c])) + '</li>').join('') + '</ul>';
        box.style.display = 'block'
    } else location.reload();
    return false
}
</script>
<?php require_once __DIR__ . '/../../includes/admin_footer.php'; ?>