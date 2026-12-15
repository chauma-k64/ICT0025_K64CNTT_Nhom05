<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/connect.php';
require_once __DIR__ . '/../../config/auth.php';
yeu_cau_vai_tro(['Admin', 'NhanVien']);

$csrf_token = tao_csrf_token();
$tu_khoa    = trim((string)($_GET['q'] ?? ''));

$where  = ['sp.trang_thai = 1'];
$params = [];

if ($tu_khoa !== '') {
    $where[]  = '(sp.ma_san_pham LIKE ? OR sp.ten_san_pham LIKE ? OR sp.mo_ta LIKE ?)';
    $kw = '%' . $tu_khoa . '%';
    $params[] = $kw;
    $params[] = $kw;
    $params[] = $kw;
}

// Lấy danh sách sản phẩm đang hoạt động kèm số lượng ảnh phụ
$sql = 'SELECT sp.*, 
               (SELECT COUNT(*) FROM san_pham_hinh_anh ha WHERE ha.id_san_pham = sp.id_san_pham) AS so_anh_phu
        FROM san_pham sp
        WHERE ' . implode(' AND ', $where) . '
        ORDER BY sp.id_san_pham DESC';
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$ds_san_pham = $stmt->fetchAll();

// Gom danh sách ảnh chi tiết theo từng id_san_pham để truyền sang JS khi bấm nút Sửa
$ds_anh_theo_sp = [];
if (!empty($ds_san_pham)) {
    $ids = array_column($ds_san_pham, 'id_san_pham');
    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    $stmt_img = $pdo->prepare("SELECT id_hinh_anh, id_san_pham, duong_dan FROM san_pham_hinh_anh WHERE id_san_pham IN ($placeholders) ORDER BY thu_tu ASC, id_hinh_anh ASC");
    $stmt_img->execute($ids);
    foreach ($stmt_img->fetchAll() as $img) {
        $ds_anh_theo_sp[(int)$img['id_san_pham']][] = [
            'id_hinh_anh' => (int)$img['id_hinh_anh'],
            'url'         => BASE_URL . '/' . ltrim((string)$img['duong_dan'], '/'),
        ];
    }
}

$page_title  = 'Quản lý sản phẩm nông sản';
$active_menu = 'san_pham';
$page_stylesheet = 'pages/admin-san-pham.css';
require_once __DIR__ . '/../../includes/admin_header.php';
?>



<div class="card-panel">
    <div
        data-css="u-display-flex-justify-content-space-between-align-d1dceb">
        <h2>Danh mục sản phẩm nông sản (<span id="soLuongSanPham"><?= count($ds_san_pham) ?></span>)</h2>

        <div data-css="u-display-flex-gap-8px-flex-wrap-wrap-eff7cd">
            <form method="GET" data-css="u-display-flex-gap-6px-f8a59a">
                <input type="text" name="q" value="<?= htmlspecialchars($tu_khoa, ENT_QUOTES, 'UTF-8') ?>"
                    placeholder="Tìm mã, tên nông sản..."
                    data-css="u-padding-8px-12px-border-1px-solid-cbd5e1-border-ea07c5">
                <button type="submit" class="btn btn-secondary">Tìm</button>
                <?php if ($tu_khoa !== ''): ?>
                <a href="index.php" class="btn btn-secondary">Xóa lọc</a>
                <?php endif; ?>
            </form>
            <button type="button" class="btn btn-primary" onclick="moModalThem()">Thêm sản phẩm</button>
            <a href="thung_rac.php" class="btn btn-secondary">Thùng rác</a>

        </div>
    </div>

    <div class="admin-table-scroll">
        <table>
            <thead>
                <tr>
                    <th data-css="u-width-55px-38b61d">STT</th>
                    <th>Ảnh</th>
                    <th>Mã sản phẩm</th>
                    <th>Tên nông sản</th>
                    <th>Loại nông sản</th>
                    <th>Đơn vị tính</th>
                    <th>Giá bán</th>
                    <th>Album ảnh</th>
                    <th>Mô tả</th>
                    <th class="action-column" data-css="u-width-150px-ed5b9a">Thao tác</th>
                </tr>
            </thead>
            <tbody id="dsSanPhamBody">
                <?php if (empty($ds_san_pham)): ?>
                <tr>
                    <td class="empty-san-pham" colspan="10" data-css="u-text-align-center-padding-24px-color-64748b-a392fa">
                        Chưa có sản phẩm nông sản nào.
                    </td>
                </tr>
                <?php else: ?>
                <?php foreach ($ds_san_pham as $index => $sp): ?>
                <?php
                        $id_sp = (int)$sp['id_san_pham'];
                        $anh_url = !empty($sp['anh_dai_dien'])
                            ? BASE_URL . '/' . ltrim((string)$sp['anh_dai_dien'], '/')
                            : BASE_URL . '/assets/images/logo_nhom05.png';
                        $du_lieu_sua = [
                            'id_san_pham'  => $id_sp,
                            'ma_san_pham'  => $sp['ma_san_pham'],
                            'ten_san_pham' => $sp['ten_san_pham'],
                            'loai_nong_san' => $sp['loai_nong_san'],
                            'don_vi_tinh'  => $sp['don_vi_tinh'],
                            'gia_ban'      => (float)$sp['gia_ban'],
                            'mo_ta'        => (string)($sp['mo_ta'] ?? ''),
                            'anh_dai_dien' => $anh_url,
                            'anh_phu'      => $ds_anh_theo_sp[$id_sp] ?? [],
                        ];
                        ?>
                <tr id="sanPham-<?= $id_sp ?>" data-san-pham-row>
                    <td><?= $index + 1 ?></td>
                    <td>
                        <img src="<?= htmlspecialchars($anh_url, ENT_QUOTES, 'UTF-8') ?>" alt="Ảnh SP"
                            class="sp-thumb-cell">
                    </td>
                    <td><strong><?= htmlspecialchars($sp['ma_san_pham'], ENT_QUOTES, 'UTF-8') ?></strong></td>
                    <td><?= htmlspecialchars($sp['ten_san_pham'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars((string)($sp['loai_nong_san'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($sp['don_vi_tinh'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td data-css="u-font-weight-600-color-15803d-abb641">
                        <?= (float)$sp['gia_ban'] > 0 ? number_format((float)$sp['gia_ban']) . ' đ' : 'Liên hệ' ?>
                    </td>
                    <td>
                        <span data-css="u-background-f1f5f9-padding-3px-8px-border-radius-909880">
                            +<?= (int)$sp['so_anh_phu'] ?> ảnh chi tiết
                        </span>
                    </td>
                    <td data-css="u-max-width-240px-white-space-nowrap-overflow-hidd-cfade5">
                        <?= htmlspecialchars((string)($sp['mo_ta'] ?? ''), ENT_QUOTES, 'UTF-8') ?>
                    </td>
                    <td class="action-cell">
                        <button type="button" class="link-edit"
                            onclick='moModalSua(<?= htmlspecialchars(json_encode($du_lieu_sua, JSON_UNESCAPED_UNICODE), ENT_QUOTES, "UTF-8") ?>)'>
                            Sửa
                        </button>
                        <button type="button" class="link-delete"
                            onclick="xoaMemSanPham(<?= $id_sp ?>)">
                            Xóa
                        </button>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- MODAL THÊM / SỬA SẢN PHẨM -->
<div id="modalSanPham" class="modal-overlay" onclick="if(event.target === this) dongModal()">
    <div class="modal-dialog">
        <div
            data-css="u-display-flex-justify-content-space-between-align-419c10">
            <h3 id="modalTitle" data-css="u-color-14532d-41e5a9">Thêm sản phẩm nông sản</h3>
            <button type="button" onclick="dongModal()"
                data-css="u-background-none-border-none-font-size-22px-curso-7306fb">&times;</button>
        </div>

        <div id="modalErrorBox" class="alert-box"></div>

        <form id="formSanPham" enctype="multipart/form-data">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token, ENT_QUOTES, 'UTF-8') ?>">
            <input type="hidden" name="id_san_pham" id="id_san_pham" value="">

            <div class="form-grid-2">
                <div class="fg">
                    <label for="ma_san_pham">Mã sản phẩm <span data-css="u-color-red-10b06b">*</span></label>
                    <input type="text" id="ma_san_pham" name="ma_san_pham" placeholder="VD: SP001" required>
                </div>

                <div class="fg">
                    <label for="ten_san_pham">Tên nông sản <span data-css="u-color-red-10b06b">*</span></label>
                    <input type="text" id="ten_san_pham" name="ten_san_pham" placeholder="VD: Mận hậu Mộc Châu"
                        required>
                </div>
            </div>

            <div class="fg">
                <label for="loai_nong_san">Loại nông sản <span data-css="u-color-red-10b06b">*</span></label>
                <input type="text" id="loai_nong_san" name="loai_nong_san" maxlength="100"
                    placeholder="VD: Cây ăn quả, Cây công nghiệp" required>
            </div>

            <div class="form-grid-2">
                <div class="fg">
                    <label for="don_vi_tinh">Đơn vị tính <span data-css="u-color-red-10b06b">*</span></label>
                    <input type="text" id="don_vi_tinh" name="don_vi_tinh" placeholder="VD: Kg, Hộp, Túi 500g" required>
                </div>

                <div class="fg">
                    <label for="gia_ban">Giá bán niêm yết (VNĐ)</label>
                    <input type="number" id="gia_ban" name="gia_ban" min="0" step="500" value="0">
                </div>
            </div>

            <!-- 1 ẢNH ĐẠI DIỆN -->
            <div class="fg">
                <label for="anh_dai_dien">Ảnh đại diện sản phẩm (Hiển thị ngoài danh sách)</label>
                <input type="file" id="anh_dai_dien" name="anh_dai_dien" accept="image/jpeg,image/png,image/webp">
                <div id="previewAnhDaiDien" class="preview-box"></div>
            </div>

            <!-- NHIỀU ẢNH CHI TIẾT -->
            <div class="fg">
                <label for="anh_chi_tiet">Ảnh chi tiết sản phẩm (Có thể giữ Ctrl để chọn nhiều ảnh)</label>
                <input type="file" id="anh_chi_tiet" name="anh_chi_tiet[]" accept="image/jpeg,image/png,image/webp"
                    multiple>
                <div id="previewAnhChiTiet" class="preview-box"></div>

                <!-- Khu vực hiển thị ảnh phụ cũ khi Sửa -->
                <div id="khuVucAnhCu" data-css="u-display-none-margin-top-10px-e71a13">
                    <div data-css="u-font-size-12px-color-475569-margin-bottom-6px-70d69d">Ảnh chi tiết đã lưu (tích vào ô nếu
                        muốn xóa bớt):</div>
                    <div id="danhSachAnhCu" class="preview-box"></div>
                </div>
            </div>

            <div class="fg">
                <label for="mo_ta">Mô tả chi tiết (Nguồn gốc, quy trình sản xuất, bảo quản...)</label>
                <textarea id="mo_ta" name="mo_ta" rows="4"
                    placeholder="Nhập mô tả đầy đủ để khách hàng xem ở trang chi tiết..."></textarea>
            </div>

            <div data-css="u-display-flex-justify-content-flex-end-gap-10px-m-d8194e">
                <button type="button" class="btn btn-secondary" onclick="dongModal()">Hủy</button>
                <button type="submit" id="btnLuuSp" class="btn btn-primary">Lưu sản phẩm</button>
            </div>
        </form>
    </div>
</div>

<script>
const BASE_URL_JS = <?= json_encode(BASE_URL, JSON_UNESCAPED_SLASHES) ?>;
const CSRF_TOKEN = <?= json_encode($csrf_token) ?>;
let cheDoForm = 'insert';

function moModalThem() {
    cheDoForm = 'insert';
    document.getElementById('modalTitle').textContent = 'Thêm sản phẩm nông sản mới';
    document.getElementById('formSanPham').reset();
    document.getElementById('id_san_pham').value = '';
    document.getElementById('previewAnhDaiDien').innerHTML = '';
    document.getElementById('previewAnhChiTiet').innerHTML = '';
    document.getElementById('khuVucAnhCu').style.display = 'none';
    document.getElementById('danhSachAnhCu').innerHTML = '';
    anLoiModal();
    document.getElementById('modalSanPham').classList.add('show');
}

function moModalSua(sp) {
    cheDoForm = 'update';
    document.getElementById('modalTitle').textContent = 'Cập nhật sản phẩm: ' + sp.ma_san_pham;
    document.getElementById('formSanPham').reset();
    document.getElementById('id_san_pham').value = sp.id_san_pham;
    document.getElementById('ma_san_pham').value = sp.ma_san_pham;
    document.getElementById('ten_san_pham').value = sp.ten_san_pham;
    document.getElementById('loai_nong_san').value = sp.loai_nong_san || '';
    document.getElementById('don_vi_tinh').value = sp.don_vi_tinh;
    document.getElementById('gia_ban').value = sp.gia_ban;
    document.getElementById('mo_ta').value = sp.mo_ta;

    // Hiển thị ảnh đại diện hiện tại
    document.getElementById('previewAnhDaiDien').innerHTML = `
        <div class="preview-item" title="Ảnh đại diện hiện tại">
            <img src="${sp.anh_dai_dien}" alt="Ảnh đại diện">
        </div>
    `;
    document.getElementById('previewAnhChiTiet').innerHTML = '';

    // Hiển thị danh sách ảnh chi tiết cũ (nếu có)
    const khuVucCu = document.getElementById('khuVucAnhCu');
    const dsCu = document.getElementById('danhSachAnhCu');
    dsCu.innerHTML = '';
    if (Array.isArray(sp.anh_phu) && sp.anh_phu.length > 0) {
        khuVucCu.style.display = 'block';
        sp.anh_phu.forEach(img => {
            const div = document.createElement('div');
            div.className = 'old-img-card';
            div.innerHTML = `
                <img src="${img.url}" alt="Ảnh chi tiết">
                <label><input type="checkbox" name="xoa_anh_cu[]" value="${img.id_hinh_anh}"> Xóa</label>
            `;
            dsCu.appendChild(div);
        });
    } else {
        khuVucCu.style.display = 'none';
    }

    anLoiModal();
    document.getElementById('modalSanPham').classList.add('show');
}

function dongModal() {
    document.getElementById('modalSanPham').classList.remove('show');
}

function anLoiModal() {
    const box = document.getElementById('modalErrorBox');
    box.style.display = 'none';
    box.replaceChildren();
}

function hienLoiModal(errors) {
    const box = document.getElementById('modalErrorBox');
    box.replaceChildren();
    errors.forEach((error, index) => {
        if (index > 0) {
            box.appendChild(document.createElement('br'));
        }
        box.appendChild(document.createTextNode('• ' + error));
    });
    box.style.display = 'block';
}

function taoHangSanPham(sp) {
    const row = document.createElement('tr');
    row.id = 'sanPham-' + sp.id_san_pham;
    row.dataset.sanPhamRow = '';

    const addCell = (text, className) => {
        const cell = document.createElement('td');
        cell.textContent = text;
        if (className) {
            cell.className = className;
        }
        row.appendChild(cell);
        return cell;
    };

    addCell('');
    const imageCell = document.createElement('td');
    const image = document.createElement('img');
    image.src = sp.anh_dai_dien || BASE_URL_JS + '/assets/images/logo_nhom05.png';
    image.alt = 'Ảnh SP';
    image.className = 'sp-thumb-cell';
    imageCell.appendChild(image);
    row.appendChild(imageCell);

    const codeCell = addCell(sp.ma_san_pham);
    const code = document.createElement('strong');
    code.textContent = sp.ma_san_pham;
    codeCell.textContent = '';
    codeCell.appendChild(code);
    addCell(sp.ten_san_pham);
    addCell(sp.loai_nong_san);
    addCell(sp.don_vi_tinh);
    addCell(Number(sp.gia_ban) > 0
        ? Number(sp.gia_ban).toLocaleString('en-US', { maximumFractionDigits: 0 }) + ' đ'
        : 'Liên hệ',
    'product-price-cell');

    const albumCell = document.createElement('td');
    const albumCount = document.createElement('span');
    albumCount.className = 'product-album-count';
    albumCount.textContent = '+' + Number(sp.so_anh_phu) + ' ảnh chi tiết';
    albumCell.appendChild(albumCount);
    row.appendChild(albumCell);

    addCell(sp.mo_ta || '', 'product-description-cell');
    const actions = document.createElement('td');
    actions.className = 'action-cell';

    const editButton = document.createElement('button');
    editButton.type = 'button';
    editButton.className = 'link-edit';
    editButton.textContent = 'Sửa';
    editButton.addEventListener('click', () => moModalSua(sp));
    actions.appendChild(editButton);

    const deleteButton = document.createElement('button');
    deleteButton.type = 'button';
    deleteButton.className = 'link-delete';
    deleteButton.textContent = 'Xóa';
    deleteButton.addEventListener('click', () => xoaMemSanPham(sp.id_san_pham));
    actions.appendChild(deleteButton);
    row.appendChild(actions);

    return row;
}

function capNhatDanhSachSanPham(sp, laMoi) {
    const body = document.getElementById('dsSanPhamBody');
    const currentRow = document.getElementById('sanPham-' + sp.id_san_pham);
    const searchTerm = document.querySelector('input[name="q"]').value.trim().toLocaleLowerCase('vi');
    const matchesSearch = !searchTerm || [
        sp.ma_san_pham,
        sp.ten_san_pham,
        sp.mo_ta
    ].some(value => String(value || '').toLocaleLowerCase('vi').includes(searchTerm));

    if (!matchesSearch) {
        if (currentRow) {
            currentRow.remove();
        } else if (!laMoi) {
            return false;
        }
    } else {
        const updatedRow = taoHangSanPham(sp);
        if (currentRow) {
            currentRow.replaceWith(updatedRow);
        } else if (laMoi) {
            const emptyRow = body.querySelector('.empty-san-pham');
            if (emptyRow) {
                emptyRow.closest('tr').remove();
            }
            body.prepend(updatedRow);
        } else {
            return false;
        }
    }

    const rows = body.querySelectorAll('[data-san-pham-row]');
    rows.forEach((productRow, index) => {
        productRow.cells[0].textContent = index + 1;
    });
    document.getElementById('soLuongSanPham').textContent = rows.length;

    if (rows.length === 0 && !body.querySelector('.empty-san-pham')) {
        const emptyRow = document.createElement('tr');
        const emptyCell = document.createElement('td');
        emptyCell.className = 'empty-san-pham';
        emptyCell.colSpan = 10;
        emptyCell.textContent = 'Chưa có sản phẩm nông sản nào.';
        emptyRow.appendChild(emptyCell);
        body.appendChild(emptyRow);
    }

    return true;
}

// Xem trước 1 ảnh đại diện ngay khi chọn file
document.getElementById('anh_dai_dien').addEventListener('change', function() {
    const box = document.getElementById('previewAnhDaiDien');
    box.innerHTML = '';
    if (this.files && this.files[0]) {
        const reader = new FileReader();
        reader.onload = e => {
            box.innerHTML = `<div class="preview-item"><img src="${e.target.result}" alt="Preview"></div>`;
        };
        reader.readAsDataURL(this.files[0]);
    }
});

// Xem trước nhiều ảnh chi tiết ngay khi chọn file
document.getElementById('anh_chi_tiet').addEventListener('change', function() {
    const box = document.getElementById('previewAnhChiTiet');
    box.innerHTML = '';
    if (this.files && this.files.length > 0) {
        Array.from(this.files).forEach(file => {
            const reader = new FileReader();
            reader.onload = e => {
                const div = document.createElement('div');
                div.className = 'preview-item';
                div.innerHTML = `<img src="${e.target.result}" alt="Preview chi tiết">`;
                box.appendChild(div);
            };
            reader.readAsDataURL(file);
        });
    }
});

// Gửi FormData (bao gồm cả file ảnh) qua Fetch API
document.getElementById('formSanPham').addEventListener('submit', async function(e) {
    e.preventDefault();
    anLoiModal();

    const btn = document.getElementById('btnLuuSp');
    btn.disabled = true;
    btn.textContent = 'Đang lưu...';

    const url = cheDoForm === 'insert' ? 'insert.php' : 'update.php';
    const formData = new FormData(this);

    try {
        const res = await fetch(url, {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: formData
        });
        const data = await res.json();

        if (data.ok && data.product) {
            const laMoi = cheDoForm === 'insert';
            if (!capNhatDanhSachSanPham(data.product, laMoi)) {
                hienLoiModal(['Đã lưu sản phẩm nhưng không tìm thấy dòng cần cập nhật. Vui lòng tải lại trang.']);
                return;
            }

            this.reset();
            document.getElementById('previewAnhDaiDien').replaceChildren();
            document.getElementById('previewAnhChiTiet').replaceChildren();
            document.getElementById('khuVucAnhCu').style.display = 'none';
            document.getElementById('danhSachAnhCu').replaceChildren();
            cheDoForm = 'insert';
            dongModal();
        } else {
            hienLoiModal(data.errors || ['Có lỗi xảy ra khi lưu dữ liệu.']);
        }
    } catch (err) {
        hienLoiModal(['Không thể kết nối đến máy chủ. Vui lòng thử lại.']);
    } finally {
        btn.disabled = false;
        btn.textContent = 'Lưu sản phẩm';
    }
});

// Xóa mềm sản phẩm (đồng thời ẩn khỏi trang khách hàng)
async function xoaMemSanPham(id) {
    const confirmed = await window.hienThiModalXacNhan({
        title: 'Xác nhận chuyển sản phẩm vào thùng rác',
        message: 'Chuyển sản phẩm này vào thùng rác? Sản phẩm cũng sẽ ẩn khỏi trang khách hàng.',
        confirmText: 'Chuyển vào thùng rác'
    });
    if (!confirmed) {
        return;
    }
    const fd = new FormData();
    fd.append('csrf_token', CSRF_TOKEN);
    fd.append('id_san_pham', id);

    try {
        const res = await fetch('delete.php', {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: fd
        });
        const data = await res.json();
        if (data.ok) {
            const row = document.getElementById('sanPham-' + id);
            if (!row) {
                alert('Đã xóa sản phẩm nhưng không tìm thấy dòng dữ liệu để cập nhật. Vui lòng tải lại trang.');
                return;
            }

            row.remove();
            const rows = document.querySelectorAll('#dsSanPhamBody [data-san-pham-row]');
            rows.forEach((productRow, index) => {
                productRow.cells[0].textContent = index + 1;
            });
            document.getElementById('soLuongSanPham').textContent = rows.length;

            if (rows.length === 0) {
                const emptyRow = document.createElement('tr');
                const emptyCell = document.createElement('td');
                emptyCell.className = 'empty-san-pham';
                emptyCell.colSpan = 10;
                emptyCell.textContent = 'Chưa có sản phẩm nông sản nào.';
                emptyRow.appendChild(emptyCell);
                document.getElementById('dsSanPhamBody').appendChild(emptyRow);
            }
        } else {
            alert((data.errors || ['Không thể xóa sản phẩm.']).join('\n'));
        }
    } catch (err) {
        alert('Lỗi kết nối máy chủ.');
    }
}
</script>

<?php require_once __DIR__ . '/../../includes/admin_footer.php'; ?>
