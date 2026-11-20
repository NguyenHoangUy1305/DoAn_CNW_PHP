<?php 
include("../inc/top.php"); 
?>

<div class="row">
    <div class="col-12 col-lg-9 mx-auto">
        <div class="card border-0 shadow-sm rounded-4 bg-white overflow-hidden">
            <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0 text-dark">Thêm thiết bị mới vào kho</h5>
                <span class="badge bg-light text-dark border">Cấu trúc 3 cấp: Hãng &rarr; Danh mục &rarr; Sản phẩm</span>
            </div>
            <div class="card-body p-4">
                <form method="post" enctype="multipart/form-data" action="index.php">
                    <input type="hidden" name="action" value="xulythem">
                    
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">1. Hãng sản xuất (Thương hiệu)</label>
                            <select class="form-select" name="optthuonghieu" id="optthuonghieu" onchange="locDanhMucTheoHang()" required>
                                <?php foreach($dsthuonghieu as $th): ?>
                                    <option value="<?php echo $th["id"]; ?>"><?php echo $th["tenthuonghieu"]; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">2. Danh mục thiết bị (Tự động lọc theo Hãng)</label>
                            <select class="form-select" name="optdanhmuc" id="optdanhmuc" required>
                                <?php foreach($dsdanhmuc as $d): ?>
                                    <option value="<?php echo $d["id"]; ?>" data-brand="<?php echo $d["thuonghieu_id"] ?? 1; ?>">
                                        <?php echo $d["tendanhmuc"]; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold">3. Tên thiết bị chi tiết</label>
                        <input class="form-control" type="text" name="txttenmathang" placeholder="Ví dụ: UniFi Switch Pro 48 PoE Enterprise" required>
                    </div>

                    <div class="row g-3 mb-3">
                        <?php if($_SESSION["nguoidung"]["loai"] == 1): ?>
                            <div class="col-md-3">
                                <label class="form-label small fw-bold text-danger">Giá vốn nhập kho (Admin)</label>
                                <input class="form-control font-monospace fw-bold" type="number" id="txtgianhap" name="txtgianhap" value="0" oninput="tinhLoiNhuan()" required>
                                <small class="text-muted" style="font-size: 11px;">Chỉ Admin mới thấy giá vốn.</small>
                            </div>
                        <?php else: ?>
                            <input type="hidden" id="txtgianhap" name="txtgianhap" value="0">
                        <?php endif; ?>

                        <div class="col-md-<?php echo ($_SESSION["nguoidung"]["loai"] == 1) ? '3' : '4'; ?>">
                            <label class="form-label small fw-bold text-secondary">Giá niêm yết thị trường (MSRP)</label>
                            <input class="form-control font-monospace" type="number" id="txtgianiemyet" name="txtgianiemyet" placeholder="Ví dụ: 16500000" oninput="tinhGiamGia();">
                            <small class="text-muted" style="font-size: 11px;" id="lbl_giamgia_preview">Gạch ngang nếu có giảm giá</small>
                        </div>

                        <div class="col-md-<?php echo ($_SESSION["nguoidung"]["loai"] == 1) ? '3' : '4'; ?>">
                            <label class="form-label small fw-bold text-primary">Giá bán ưu đãi (VND)</label>
                            <input class="form-control font-monospace fw-bold" type="number" id="txtgiaban" name="txtgiaban" value="0" oninput="tinhLoiNhuan(); tinhGiamGia();" required>
                        </div>

                        <div class="col-md-<?php echo ($_SESSION["nguoidung"]["loai"] == 1) ? '3' : '4'; ?>">
                            <label class="form-label small fw-bold">Số lượng nhập kho ban đầu</label>
                            <input class="form-control font-monospace" type="number" name="txtsoluong" value="10" min="0" required>
                        </div>
                    </div>

                    <?php if($_SESSION["nguoidung"]["loai"] == 1): ?>
                        <div id="box_loinhuan" class="p-3 mb-3 rounded-3 border bg-light d-flex align-items-center justify-content-between">
                            <div>
                                <small class="text-muted d-block">Dự toán Lợi nhuận gộp & Biên lợi nhuận:</small>
                                <strong id="lbl_loinhuan" class="fs-6 text-success">Lãi: 0 đ</strong>
                            </div>
                            <div>
                                <span id="lbl_margin" class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2 rounded-pill fs-6 font-monospace">Margin: 0%</span>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="p-2 mb-3 rounded-3 border bg-light small text-muted">
                            <i class="align-middle me-1" data-feather="shield"></i> <em>Bảo mật tài chính: Thông tin giá vốn nhập kho và tỷ suất lợi nhuận chỉ hiển thị với Quản trị viên cấp cao.</em>
                        </div>
                    <?php endif; ?>

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Thông số kỹ thuật & Mô tả chi tiết</label>
                        <textarea class="form-control" rows="5" name="txtmota" placeholder="Nhập chuẩn kết nối, băng thông, cổng PoE, thời hạn bảo hành 24 tháng..." required></textarea>
                    </div>

                    <div class="mb-4">
                        <label class="form-label small fw-bold">Hình ảnh sản phẩm</label>
                        <input class="form-control" type="file" name="filehinhanh">
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="index.php" class="btn btn-light border px-4">Hủy bỏ</a>
                        <button type="submit" class="btn btn-primary px-4 fw-semibold">
                            <i class="align-middle me-1" data-feather="plus-circle"></i> Nhập kho thiết bị
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function locDanhMucTheoHang() {
    var brandSelect = document.getElementById("optthuonghieu");
    var catSelect = document.getElementById("optdanhmuc");
    var selectedBrand = brandSelect.value;
    var options = catSelect.options;
    var firstVisible = null;

    for (var i = 0; i < options.length; i++) {
        var opt = options[i];
        var brandId = opt.getAttribute("data-brand");
        if (!brandId || brandId == selectedBrand) {
            opt.style.display = "";
            if (!firstVisible) firstVisible = opt;
        } else {
            opt.style.display = "none";
        }
    }
    if (firstVisible) {
        catSelect.value = firstVisible.value;
    }
}

function tinhLoiNhuan() {
    var nhapEl = document.getElementById("txtgianhap");
    var banEl = document.getElementById("txtgiaban");
    var lblLoiNhuan = document.getElementById("lbl_loinhuan");
    var lblMargin = document.getElementById("lbl_margin");

    if (!nhapEl || !banEl || !lblLoiNhuan || !lblMargin) return;

    var nhap = parseFloat(nhapEl.value) || 0;
    var ban = parseFloat(banEl.value) || 0;
    var lai = ban - nhap;
    var margin = (ban > 0) ? ((lai / ban) * 100).toFixed(1) : 0;

    if (lai >= 0) {
        lblLoiNhuan.innerHTML = "Lợi nhuận: +" + lai.toLocaleString("vi-VN") + " đ/sản phẩm";
        lblLoiNhuan.className = "fs-6 text-success fw-bold";
        lblMargin.className = "badge bg-success-subtle text-success border border-success-subtle px-3 py-2 rounded-pill fs-6 font-monospace";
        lblMargin.innerHTML = "Tỷ suất Margin: " + margin + "%";
    } else {
        lblLoiNhuan.innerHTML = "Cảnh báo Lỗ: " + lai.toLocaleString("vi-VN") + " đ/sản phẩm";
        lblLoiNhuan.className = "fs-6 text-danger fw-bold";
        lblMargin.className = "badge bg-danger-subtle text-danger border border-danger-subtle px-3 py-2 rounded-pill fs-6 font-monospace";
        lblMargin.innerHTML = "Margin âm: " + margin + "%";
    }
}

function tinhGiamGia() {
    var niemYetEl = document.getElementById("txtgianiemyet");
    var banEl = document.getElementById("txtgiaban");
    var lbl = document.getElementById("lbl_giamgia_preview");
    if (!niemYetEl || !banEl || !lbl) return;

    var ny = parseFloat(niemYetEl.value) || 0;
    var ban = parseFloat(banEl.value) || 0;
    if (ny > ban && ban > 0) {
        var pt = Math.round(((ny - ban) / ny) * 100);
        lbl.innerHTML = "<span class='text-danger fw-bold'>Giảm -" + pt + "% (Tiết kiệm " + (ny - ban).toLocaleString("vi-VN") + " đ)</span>";
    } else {
        lbl.innerHTML = "Gạch ngang nếu có giảm giá";
    }
}

document.addEventListener("DOMContentLoaded", function() {
    locDanhMucTheoHang();
    tinhLoiNhuan();
    tinhGiamGia();
});
</script>

<?php 
include("../inc/bottom.php"); 
?>