<?php
// 1. Nạp kết nối PDO và kiểm tra phân quyền truy cập
require_once __DIR__ . '/../../config/connect.php';
require_once __DIR__ . '/../../config/auth.php';
yeu_cau_vai_tro(['Admin', 'NhanVien']); // CHỐT CHẶN BẢO MẬT: Chỉ Admin và Nhân viên được truy cập
$csrf_token = tao_csrf_token();

$tu_khoa = isset($_GET['q']) && is_string($_GET['q']) ? trim($_GET['q']) : '';

// Chỉ hiển thị vùng trồng đang hoạt động; từ khóa được tìm bằng câu lệnh chuẩn bị.
$sql = 'SELECT id_vung_trong, ma_vung_trong, ten_vung_trong, ban, xa, tinh, mo_ta
        FROM vung_trong
        WHERE trang_thai = 1';
$params = [];

if ($tu_khoa !== '') {
    $sql .= ' AND (
        ma_vung_trong LIKE ? OR ten_vung_trong LIKE ? OR ban LIKE ?
        OR xa LIKE ? OR tinh LIKE ? OR mo_ta LIKE ?
    )';
    $gia_tri_tim = '%' . $tu_khoa . '%';
    $params = array_fill(0, 6, $gia_tri_tim);
}

$sql .= ' ORDER BY id_vung_trong DESC';
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$ds_vung_trong = $stmt->fetchAll();
$stt = 1; // Biến đánh số thứ tự

$page_title  = 'Quản lý Vùng trồng nông sản';
$active_menu = 'vung_trong';
require_once __DIR__ . '/../../includes/admin_header.php';
?>

<div class="page-header">
    <h2>Danh sách Vùng trồng nông sản</h2>
    <div data-css="u-display-flex-gap-8px-flex-wrap-wrap-eff7cd">
        <form method="get" data-css="u-display-flex-gap-6px-flex-wrap-wrap-47aa33">
            <input type="text" name="q" value="<?= htmlspecialchars($tu_khoa, ENT_QUOTES, 'UTF-8') ?>"
                placeholder="Tìm mã, tên, bản, xã..."
                data-css="u-padding-8px-12px-border-1px-solid-cbd5e1-border-ea07c5">
            <button type="submit" class="btn btn-secondary">Tìm</button>
            <?php if ($tu_khoa !== ''): ?>
            <a href="index.php" class="btn btn-secondary">Xóa lọc</a>
            <?php endif; ?>
        </form>
        <button type="button" class="btn btn-primary" onclick="moModal('modalThem')">
            + Thêm vùng trồng mới
        </button>
        <a href="export.php?q=<?= urlencode($tu_khoa ?? '') ?>" class="btn btn-secondary">Xuất CSV</a>
        <a href="mau_csv.php" class="btn btn-secondary">Tải Mẫu</a>

        <?php if (co_quyen(['Admin'])): ?>
        <button type="button" class="btn btn-secondary" onclick="moModalImportCsvVt()">Nhập</button>
        <?php endif; ?>
        <a href="thung_rac.php" class="btn btn-secondary">Thùng rác</a>
    </div>
</div>

<!-- 3. Kiểm tra danh sách có rỗng hay không -->
<?php if (count($ds_vung_trong) === 0): ?>
<div class="empty">Danh sách vùng trồng hiện đang rỗng.</div>
<?php else: ?>
<div class="card-panel table-scroll-panel">
    <table>
        <thead>
            <tr>
                <th data-css="u-width-55px-a7436d">STT</th>
                <th>Mã vùng trồng</th>
                <th>Tên vùng trồng</th>
                <th>Bản / Tiểu khu</th>
                <th>Xã / Phường</th>
                <th data-css="u-min-width-90px-white-space-nowrap-9e3e23">Tỉnh</th>
                <th>Mô tả</th>
                <th class="action-column">Thao tác</th>
            </tr>
        </thead>
        <tbody>
            <!-- 4. Duyệt từng dòng dữ liệu và bọc htmlspecialchars chống tấn công XSS -->
            <?php foreach ($ds_vung_trong as $row): ?>
            <tr>
                <td><?= $stt++ ?></td>
                <td><?= htmlspecialchars((string)$row['ma_vung_trong'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($row['ten_vung_trong'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars((string)$row['ban'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars((string)$row['xa'], ENT_QUOTES, 'UTF-8') ?></td>
                <td data-css="u-white-space-nowrap-0ca503">
                    <?= htmlspecialchars((string)$row['tinh'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars((string)$row['mo_ta'], ENT_QUOTES, 'UTF-8') ?></td>
                <td class="action-cell">
                    <!-- Gắn dữ liệu vào thuộc tính data-* để JS đổ vào Modal Sửa an toàn -->
                    <button type="button" class="link-edit"
                        data-id="<?= htmlspecialchars((string)$row['id_vung_trong'], ENT_QUOTES, 'UTF-8') ?>"
                        data-ma="<?= htmlspecialchars((string)$row['ma_vung_trong'], ENT_QUOTES, 'UTF-8') ?>"
                        data-ten="<?= htmlspecialchars($row['ten_vung_trong'], ENT_QUOTES, 'UTF-8') ?>"
                        data-ban="<?= htmlspecialchars((string)$row['ban'], ENT_QUOTES, 'UTF-8') ?>"
                        data-xa="<?= htmlspecialchars((string)$row['xa'], ENT_QUOTES, 'UTF-8') ?>"
                        data-tinh="<?= htmlspecialchars((string)$row['tinh'], ENT_QUOTES, 'UTF-8') ?>"
                        data-mota="<?= htmlspecialchars((string)$row['mo_ta'], ENT_QUOTES, 'UTF-8') ?>"
                        onclick="moModalSua(this)">Sửa</button>

                    <button type="button" class="link-delete"
                        data-id="<?= htmlspecialchars((string)$row['id_vung_trong'], ENT_QUOTES, 'UTF-8') ?>"
                        data-ten="<?= htmlspecialchars($row['ten_vung_trong'], ENT_QUOTES, 'UTF-8') ?>"
                        onclick="moModalXoa(this)">Xóa</button>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php endif; ?>

<!-- ==================== 1. MODAL THÊM VÙNG TRỒNG ==================== -->
<div id="modalThem" class="modal-overlay" onclick="if(event.target === this) dongModal('modalThem')">
    <div class="modal-dialog">
        <div class="modal-header">
            <h3>Thêm vùng trồng nông sản mới</h3>
            <button type="button" class="modal-close" onclick="dongModal('modalThem')">&times;</button>
        </div>

        <form method="POST" action="insert.php" onsubmit="return guiFormModal(event, this, 'loi_them')">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token, ENT_QUOTES, 'UTF-8') ?>">
            <div class="modal-body">
                <!-- Khung hiển thị danh sách lỗi trả về từ insert.php ngay trong Modal -->
                <div id="loi_them" class="alert alert-error" data-css="u-display-none-93b8ea"></div>

                <div class="form-group">
                    <label>Mã vùng trồng (*):</label>
                    <input type="text" name="ma_vung_trong" maxlength="30" required placeholder="Ví dụ: VT_XOAI_CP"
                        data-css="u-text-transform-uppercase-39ddb5">
                </div>
                <div class="form-group">
                    <label>Tên vùng trồng (*):</label>
                    <input type="text" name="ten_vung_trong" required
                        placeholder="Ví dụ: Vùng chuyên canh Xoài Chiềng Pằn">
                </div>
                <div class="form-group">
                    <label>Bản / Tiểu khu (*):</label>
                    <input type="text" name="ban" required placeholder="Ví dụ: Bản Khoóng, Tiểu khu Pa Khen">
                </div>
                <div class="form-group">
                    <label>Xã / Phường (*):</label>
                    <input type="text" name="xa" required placeholder="Ví dụ: Chiềng Pằn, Tân Lập">
                </div>
                <div class="form-group">
                    <label>Tỉnh (*):</label>
                    <input type="text" name="tinh" required placeholder="Ví dụ: Sơn La">
                </div>
                <div class="form-group">
                    <label>Mô tả (*):</label>
                    <textarea name="mo_ta" rows="3" required
                        placeholder="Đặc điểm vùng trồng, tiêu chuẩn VietGAP..."></textarea>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="dongModal('modalThem')">Hủy</button>
                <button type="submit" class="btn btn-primary">Lưu lại</button>
            </div>
        </form>
    </div>
</div>

<!-- ==================== 2. MODAL SỬA VÙNG TRỒNG ==================== -->
<div id="modalSua" class="modal-overlay" onclick="if(event.target === this) dongModal('modalSua')">
    <div class="modal-dialog">
        <div class="modal-header">
            <h3>Sửa thông tin vùng trồng</h3>
            <button type="button" class="modal-close" onclick="dongModal('modalSua')">&times;</button>
        </div>

        <form method="POST" action="update.php" onsubmit="return guiFormModal(event, this, 'loi_sua')">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token, ENT_QUOTES, 'UTF-8') ?>">
            <input type="hidden" name="id_vung_trong" id="sua_id">
            <div class="modal-body">
                <!-- Khung hiển thị danh sách lỗi trả về từ update.php ngay trong Modal -->
                <div id="loi_sua" class="alert alert-error" data-css="u-display-none-93b8ea"></div>

                <div class="form-group">
                    <label>Mã vùng trồng (*):</label>
                    <input type="text" name="ma_vung_trong" required maxlength="30" id="sua_ma"
                        data-css="u-text-transform-uppercase-39ddb5">
                </div>
                <div class="form-group">
                    <label>Tên vùng trồng (*):</label>
                    <input type="text" name="ten_vung_trong" required id="sua_ten">
                </div>
                <div class="form-group">
                    <label>Bản / Tiểu khu (*):</label>
                    <input type="text" name="ban" required id="sua_ban">
                </div>
                <div class="form-group">
                    <label>Xã / Phường (*):</label>
                    <input type="text" name="xa" required id="sua_xa">
                </div>
                <div class="form-group">
                    <label>Tỉnh (*):</label>
                    <input type="text" name="tinh" required id="sua_tinh">
                </div>
                <div class="form-group">
                    <label>Mô tả (*):</label>
                    <textarea name="mo_ta" required id="sua_mota" rows="3"></textarea>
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
            <input type="hidden" name="id_vung_trong" id="id_xoa_input">
            <div class="modal-body">
                <p data-css="u-line-height-1-6-374aad">Bạn có chắc chắn muốn xóa vùng trồng: <strong
                        id="ten_xoa_hien_thi" data-css="u-color-dc2626-610bd2"></strong>?</p>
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
    document.getElementById('sua_ban').value = nut.getAttribute('data-ban');
    document.getElementById('sua_xa').value = nut.getAttribute('data-xa');
    document.getElementById('sua_tinh').value = nut.getAttribute('data-tinh');
    document.getElementById('sua_mota').value = nut.getAttribute('data-mota');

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
<?php if (co_quyen(['Admin'])): ?>
<div id="modalImportCsvVt" data-css="u-display-none-position-fixed-inset-0-background-r-419952">
    <div data-css="u-background-fff-width-100-max-width-520px-border-f302f1">
        <div data-css="u-display-flex-justify-content-space-between-align-d4d70c">
            <h3 data-css="u-color-14532d-41e5a9">Nhập danh sách vùng trồng từ CSV (UTF-8)</h3>
            <button type="button" onclick="dongModalImportCsvVt()"
                data-css="u-background-none-border-none-font-size-22px-curso-7306fb">&times;</button>
        </div>

        <div data-css="u-background-f0fdf4-border-1px-solid-bbf7d0-paddin-2c89b2">
            • Tải tệp mẫu chuẩn: <a href="mau_csv.php"
                data-css="u-color-15803d-font-weight-700-text-decoration-und-1bb36d">Tải mẫu CSV vùng trồng</a><br>
            • Tệp CSV đã xuất dùng đúng cấu trúc để nhập lại; mã vùng trồng đã tồn tại sẽ bị từ chối.<br>
            • Khi lưu từ Excel, chọn định dạng <strong>CSV UTF-8 (Comma delimited) (*.csv)</strong>.<br>
            • Hệ thống tự động kiểm tra dữ liệu thiếu và trùng mã vùng trồng trước khi lưu.
        </div>

        <div id="csvVtErrorBox" data-css="u-display-none-background-fef2f2-color-b91c1c-bord-ac82d7">
        </div>

        <form id="formImportCsvVt" enctype="multipart/form-data">
            <input type="hidden" name="csrf_token"
                value="<?= htmlspecialchars(tao_csrf_token(), ENT_QUOTES, 'UTF-8') ?>">

            <div data-css="u-margin-bottom-14px-157a9c">
                <label for="file_csv_vt" data-css="u-display-block-font-size-13px-font-weight-600-mar-4b61dd">Chọn
                    tệp CSV cần nhập <span data-css="u-color-red-10b06b">*</span></label>
                <input type="file" id="file_csv_vt" name="file_csv" accept=".csv,text/csv" required>
            </div>

            <div data-css="u-display-flex-justify-content-flex-end-gap-10px-6640ac">
                <button type="button" class="btn btn-secondary" onclick="dongModalImportCsvVt()">Hủy</button>
                <button type="submit" id="btnSubmitCsvVt" class="btn btn-primary">Kiểm tra & Nhập dữ liệu</button>
            </div>
        </form>
    </div>
</div>

<script>
function moModalImportCsvVt() {
    const modal = document.getElementById('modalImportCsvVt');
    document.getElementById('formImportCsvVt').reset();
    const err = document.getElementById('csvVtErrorBox');
    err.style.display = 'none';
    err.innerHTML = '';
    modal.style.display = 'flex';
}

function dongModalImportCsvVt() {
    document.getElementById('modalImportCsvVt').style.display = 'none';
}

document.getElementById('formImportCsvVt').addEventListener('submit', async function(e) {
    e.preventDefault();
    const errBox = document.getElementById('csvVtErrorBox');
    const btn = document.getElementById('btnSubmitCsvVt');

    errBox.style.display = 'none';
    errBox.innerHTML = '';
    btn.disabled = true;
    btn.textContent = 'Đang kiểm tra tệp...';

    try {
        const res = await fetch('import.php', {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: new FormData(this)
        });
        const data = await res.json();

        if (data.ok) {
            alert(data.message);
            window.location.reload();
        } else {
            errBox.innerHTML = (data.errors || ['Có lỗi xảy ra khi nhập CSV.']).map(x => '• ' + x).join(
                '<br>');
            errBox.style.display = 'block';
        }
    } catch (err) {
        errBox.textContent = 'Không thể kết nối máy chủ.';
        errBox.style.display = 'block';
    } finally {
        btn.disabled = false;
        btn.textContent = 'Kiểm tra & Nhập dữ liệu';
    }
});
</script>
<?php endif; ?>
<?php require_once __DIR__ . '/../../includes/admin_footer.php'; ?>