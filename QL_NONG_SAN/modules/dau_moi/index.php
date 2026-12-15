<?php
// 1. Nạp kết nối PDO và kiểm tra phân quyền truy cập
require_once __DIR__ . '/../../config/connect.php';
require_once __DIR__ . '/../../config/auth.php';
yeu_cau_vai_tro(['Admin', 'NhanVien']); // CHỐT CHẶN BẢO MẬT: Chỉ Admin và Nhân viên được truy cập
$csrf_token = tao_csrf_token();

$tu_khoa = isset($_GET['q']) && is_string($_GET['q']) ? trim($_GET['q']) : '';

// Lọc danh sách bằng các trường thường dùng để tìm đầu mối.
$sql = 'SELECT dm.*, sp.ten_san_pham
        FROM dau_moi dm
        LEFT JOIN san_pham sp ON dm.id_san_pham = sp.id_san_pham
        WHERE dm.trang_thai = 1';
$params = [];

if ($tu_khoa !== '') {
    $sql .= ' AND (
        dm.ma_dau_moi LIKE ? OR dm.ten_dau_moi LIKE ? OR dm.nguoi_lien_he LIKE ?
        OR dm.so_dien_thoai LIKE ? OR dm.dia_chi LIKE ? OR dm.ghi_chu LIKE ?
        OR sp.ten_san_pham LIKE ?
    )';
    $gia_tri_tim = '%' . $tu_khoa . '%';
    $params = array_fill(0, 7, $gia_tri_tim);
}

$sql .= ' ORDER BY dm.id_dau_moi DESC';
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$ds_dau_moi = $stmt->fetchAll();
$stt = 1; // Biến đánh số thứ tự

// 3. Lấy danh sách sản phẩm đang hoạt động để đổ vào ô chọn (Select) trong Modal Thêm & Sửa
$stmt_sp = $pdo->query("SELECT id_san_pham, ten_san_pham FROM san_pham WHERE trang_thai = 1 ORDER BY ten_san_pham ASC");
$ds_san_pham = $stmt_sp->fetchAll();

$page_title  = 'Quản lý Đầu mối Thu mua & Xuất bán';
$active_menu = 'dau_moi';
require_once __DIR__ . '/../../includes/admin_header.php';
?>

<div class="page-header">
    <h2>Danh sách Đầu mối Thu mua & Xuất bán</h2>
    <div data-css="u-display-flex-gap-8px-flex-wrap-wrap-eff7cd">
        <form method="get" data-css="u-display-flex-gap-6px-flex-wrap-wrap-47aa33">
            <input
                type="text"
                name="q"
                value="<?= htmlspecialchars($tu_khoa, ENT_QUOTES, 'UTF-8') ?>"
                placeholder="Tìm mã, tên, số điện thoại..."
                data-css="u-padding-8px-12px-border-1px-solid-cbd5e1-border-ea07c5">
            <button type="submit" class="btn btn-secondary">Tìm</button>
            <?php if ($tu_khoa !== ''): ?>
                <a href="index.php" class="btn btn-secondary">Xóa lọc</a>
            <?php endif; ?>
        </form>
        <button type="button" class="btn btn-primary" onclick="moModal('modalThem')">
            + Thêm đầu mối mới
        </button>
        <a href="thung_rac.php" class="btn btn-secondary">Thùng rác</a>
    </div>
</div>

<!-- 4. Kiểm tra danh sách có rỗng hay không -->
<?php if (count($ds_dau_moi) === 0): ?>
<div class="empty">Danh sách đầu mối hiện đang rỗng.</div>
<?php else: ?>
<div class="card-panel table-scroll-panel">
    <table>
        <thead>
            <tr>
                <th data-css="u-width-50px-ae1f13">STT</th>
                <th>Mã đầu mối</th>
                <th>Tên đầu mối</th>
                <th data-css="u-width-105px-620196">Loại</th>
                <th>Người liên hệ</th>
                <th data-css="u-width-115px-ba3a98">Số điện thoại</th>
                <th>Địa chỉ</th>
                <th>Sản phẩm quan tâm</th>
                <th>Ghi chú</th>
                <th class="action-column">Thao tác</th>
            </tr>
        </thead>
        <tbody>
            <!-- 5. Duyệt từng dòng và bọc htmlspecialchars chống tấn công XSS -->
            <?php foreach ($ds_dau_moi as $row): ?>
            <tr>
                <td><?= $stt++ ?></td>
                <td><?= htmlspecialchars((string)$row['ma_dau_moi'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($row['ten_dau_moi'], ENT_QUOTES, 'UTF-8') ?></td>
                <td>
                    <?php if ($row['loai_dau_moi'] === 'THU_MUA'): ?>
                    <span data-css="u-color-15803d-font-weight-600-7c4877">Thu mua</span>
                    <?php else: ?>
                    <span data-css="u-color-1d4ed8-font-weight-600-513861">Xuất bán</span>
                    <?php endif; ?>
                </td>
                <td><?= htmlspecialchars($row['nguoi_lien_he'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($row['so_dien_thoai'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($row['dia_chi'], ENT_QUOTES, 'UTF-8') ?></td>
                <td>
                    <?php if ($row['id_san_pham'] !== null): ?>
                    <?= htmlspecialchars($row['ten_san_pham'] ?? ('Mã #' . $row['id_san_pham']), ENT_QUOTES, 'UTF-8') ?>
                    <?php else: ?>
                    <span data-css="u-color-94a3b8-470671">Chưa gắn</span>
                    <?php endif; ?>
                </td>
                <td><?= htmlspecialchars((string)$row['ghi_chu'], ENT_QUOTES, 'UTF-8') ?></td>
                <td class="action-cell">
                    <!-- Gắn dữ liệu vào thuộc tính data-* để JS đổ vào Modal Sửa an toàn -->
                    <button type="button" class="link-edit"
                        data-id="<?= htmlspecialchars((string)$row['id_dau_moi'], ENT_QUOTES, 'UTF-8') ?>"
                        data-ma="<?= htmlspecialchars((string)$row['ma_dau_moi'], ENT_QUOTES, 'UTF-8') ?>"
                        data-ten="<?= htmlspecialchars($row['ten_dau_moi'], ENT_QUOTES, 'UTF-8') ?>"
                        data-loai="<?= htmlspecialchars($row['loai_dau_moi'], ENT_QUOTES, 'UTF-8') ?>"
                        data-lienhe="<?= htmlspecialchars($row['nguoi_lien_he'], ENT_QUOTES, 'UTF-8') ?>"
                        data-sdt="<?= htmlspecialchars($row['so_dien_thoai'], ENT_QUOTES, 'UTF-8') ?>"
                        data-diachi="<?= htmlspecialchars($row['dia_chi'], ENT_QUOTES, 'UTF-8') ?>"
                        data-masp="<?= htmlspecialchars((string)($row['id_san_pham'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                        data-ghichu="<?= htmlspecialchars((string)($row['ghi_chu'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                        onclick="moModalSua(this)">Sửa</button>

                    <button type="button" class="link-delete"
                        data-id="<?= htmlspecialchars((string)$row['id_dau_moi'], ENT_QUOTES, 'UTF-8') ?>"
                        data-ten="<?= htmlspecialchars($row['ten_dau_moi'], ENT_QUOTES, 'UTF-8') ?>"
                        onclick="moModalXoa(this)">Xóa</button>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php endif; ?>

<!-- ==================== 1. MODAL THÊM ĐẦU MỐI MỚI ==================== -->
<div id="modalThem" class="modal-overlay" onclick="if(event.target === this) dongModal('modalThem')">
    <div class="modal-dialog">
        <div class="modal-header">
            <h3>Thêm đầu mối thu mua / tiêu thụ</h3>
            <button type="button" class="modal-close" onclick="dongModal('modalThem')">&times;</button>
        </div>

        <form method="POST" action="insert.php" onsubmit="return guiFormModal(event, this, 'loi_them')">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token, ENT_QUOTES, 'UTF-8') ?>">
            <div class="modal-body">
                <!-- Khung hiển thị danh sách lỗi trả về từ insert.php ngay trong Modal -->
                <div id="loi_them" class="alert alert-error" data-css="u-display-none-93b8ea"></div>

                <div class="form-group">
                    <label>Mã đầu mối (*):</label>
                    <input type="text" name="ma_dau_moi" maxlength="30" required placeholder="Ví dụ: DM005"
                        data-css="u-text-transform-uppercase-39ddb5">
                </div>
                <div class="form-group">
                    <label>Tên đầu mối (*):</label>
                    <input type="text" name="ten_dau_moi" maxlength="150" required
                        placeholder="Ví dụ: Công ty Nông sản Tây Bắc">
                </div>
                <div class="form-group">
                    <label>Loại đầu mối (*):</label>
                    <select name="loai_dau_moi" required>
                        <option value="THU_MUA">Thu mua</option>
                        <option value="XUAT_BAN">Xuất bán</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Người liên hệ (*):</label>
                    <input type="text" name="nguoi_lien_he" maxlength="100" required
                        placeholder="Ví dụ: Nguyễn Văn A">
                </div>
                <div class="form-group">
                    <label>Số điện thoại (*):</label>
                    <input type="tel" name="so_dien_thoai" maxlength="10" pattern="0[35789][0-9]{8}" required
                        placeholder="Số di động Việt Nam gồm 10 chữ số">
                </div>
                <div class="form-group">
                    <label>Địa chỉ (*):</label>
                    <input type="text" name="dia_chi" maxlength="255" required
                        placeholder="Ví dụ: TP. Sơn La, Tỉnh Sơn La">
                </div>
                <div class="form-group">
                    <label>Sản phẩm quan tâm (không bắt buộc):</label>
                    <select name="id_san_pham">
                        <option value="">-- Không chọn cụ thể --</option>
                        <?php foreach ($ds_san_pham as $sp): ?>
                        <option value="<?= htmlspecialchars((string)$sp['id_san_pham'], ENT_QUOTES, 'UTF-8') ?>">
                            <?= htmlspecialchars($sp['ten_san_pham'], ENT_QUOTES, 'UTF-8') ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Ghi chú:</label>
                    <textarea name="ghi_chu" rows="2" placeholder="Yêu cầu chất lượng, sản lượng thu mua..."></textarea>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="dongModal('modalThem')">Hủy</button>
                <button type="submit" class="btn btn-primary">Lưu lại</button>
            </div>
        </form>
    </div>
</div>

<!-- ==================== 2. MODAL SỬA ĐẦU MỐI ==================== -->
<div id="modalSua" class="modal-overlay" onclick="if(event.target === this) dongModal('modalSua')">
    <div class="modal-dialog">
        <div class="modal-header">
            <h3>Sửa thông tin đầu mối</h3>
            <button type="button" class="modal-close" onclick="dongModal('modalSua')">&times;</button>
        </div>

        <form method="POST" action="update.php" onsubmit="return guiFormModal(event, this, 'loi_sua')">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token, ENT_QUOTES, 'UTF-8') ?>">
            <input type="hidden" name="id_dau_moi" id="sua_id">
            <div class="modal-body">
                <!-- Khung hiển thị danh sách lỗi trả về từ update.php ngay trong Modal -->
                <div id="loi_sua" class="alert alert-error" data-css="u-display-none-93b8ea"></div>

                <div class="form-group">
                    <label>Mã đầu mối (*):</label>
                    <input type="text" name="ma_dau_moi" maxlength="30" required id="sua_ma"
                        data-css="u-text-transform-uppercase-39ddb5">
                </div>
                <div class="form-group">
                    <label>Tên đầu mối (*):</label>
                    <input type="text" name="ten_dau_moi" id="sua_ten" maxlength="150" required>
                </div>
                <div class="form-group">
                    <label>Loại đầu mối (*):</label>
                    <select name="loai_dau_moi" id="sua_loai" required>
                        <option value="THU_MUA">Thu mua</option>
                        <option value="XUAT_BAN">Xuất bán</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Người liên hệ (*):</label>
                    <input type="text" name="nguoi_lien_he" id="sua_nguoi_lien_he" maxlength="100" required>
                </div>
                <div class="form-group">
                    <label>Số điện thoại (*):</label>
                    <input type="tel" name="so_dien_thoai" id="sua_so_dien_thoai" maxlength="10"
                        pattern="0[35789][0-9]{8}" required>
                </div>
                <div class="form-group">
                    <label>Địa chỉ (*):</label>
                    <input type="text" name="dia_chi" id="sua_dia_chi" maxlength="255" required>
                </div>
                <div class="form-group">
                    <label>Sản phẩm quan tâm (không bắt buộc):</label>
                    <select name="id_san_pham" id="sua_id_san_pham">
                        <option value="">-- Không chọn cụ thể --</option>
                        <?php foreach ($ds_san_pham as $sp): ?>
                        <option value="<?= htmlspecialchars((string)$sp['id_san_pham'], ENT_QUOTES, 'UTF-8') ?>">
                            <?= htmlspecialchars($sp['ten_san_pham'], ENT_QUOTES, 'UTF-8') ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Ghi chú:</label>
                    <textarea name="ghi_chu" id="sua_ghi_chu" rows="2"></textarea>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="dongModal('modalSua')">Hủy</button>
                <button type="submit" class="btn btn-primary">Lưu lại</button>
            </div>
        </form>
    </div>
</div>

<!-- ==================== 3. MODAL XÓA MỀM ==================== -->
<div id="modalXoa" class="modal-overlay" onclick="if(event.target === this) dongModal('modalXoa')">
    <div class="modal-dialog">
        <div class="modal-header">
            <h3 data-css="u-color-dc2626-610bd2">Xác nhận chuyển vào thùng rác</h3>
            <button type="button" class="modal-close" onclick="dongModal('modalXoa')">&times;</button>
        </div>

        <form method="POST" action="delete.php">
            <input type="hidden" name="id_dau_moi" id="id_xoa_input">
            <div class="modal-body">
                <p data-css="u-line-height-1-6-374aad">Bạn có chắc chắn muốn xóa đầu mối: <strong id="ten_xoa_hien_thi"
                        data-css="u-color-dc2626-610bd2"></strong>?</p>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="dongModal('modalXoa')">Hủy</button>
                <button type="submit" class="btn btn-danger">Đồng ý</button>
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

function moModalSua(nut) {
    document.getElementById('loi_sua').style.display = 'none';

    document.getElementById('sua_id').value = nut.getAttribute('data-id');
    document.getElementById('sua_ma').value = nut.getAttribute('data-ma');
    document.getElementById('sua_ten').value = nut.getAttribute('data-ten');
    document.getElementById('sua_loai').value = nut.getAttribute('data-loai');
    document.getElementById('sua_nguoi_lien_he').value = nut.getAttribute('data-lienhe');
    document.getElementById('sua_so_dien_thoai').value = nut.getAttribute('data-sdt');
    document.getElementById('sua_dia_chi').value = nut.getAttribute('data-diachi');
    document.getElementById('sua_id_san_pham').value = nut.getAttribute('data-masp');
    document.getElementById('sua_ghi_chu').value = nut.getAttribute('data-ghichu');

    moModal('modalSua');
}

function moModalXoa(nut) {
    document.getElementById('id_xoa_input').value = nut.getAttribute('data-id');
    document.getElementById('ten_xoa_hien_thi').innerText = nut.getAttribute('data-ten');

    moModal('modalXoa');
}

// CHỐT CHẶN UX: Gửi form ngầm; nếu có lỗi thì dừng lại ngay trên Modal để sửa trực tiếp
async function guiFormModal(event, form, idKhungLoi) {
    event.preventDefault();

    let khungLoi = document.getElementById(idKhungLoi);
    let formData = new FormData(form);

    let res = await fetch(form.action, {
        method: 'POST',
        body: formData
    });
    let data = await res.json();

    if (!data.ok) {
        khungLoi.innerHTML = '';
        let ul = document.createElement('ul');
        ul.style.marginLeft = '18px';
        data.errors.forEach(function(err) {
            let li = document.createElement('li');
            li.textContent = err;
            ul.appendChild(li);
        });
        khungLoi.appendChild(ul);
        khungLoi.style.display = 'block';
    } else {
        window.location.href = 'index.php';
    }
    return false;
}
</script>

<?php require_once __DIR__ . '/../../includes/admin_footer.php'; ?>