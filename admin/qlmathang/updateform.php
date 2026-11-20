<?php 
include("../inc/top.php"); 
?>

<div class="row">
    <div class="col-12 col-lg-9 mx-auto">
        <div class="card border-0 shadow-sm rounded-4 bg-white overflow-hidden">
            <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0 text-dark">Cập nhật thiết bị mạng</h5>
                <span class="badge bg-light text-dark border">Mã thiết bị: #SP-<?php echo $m["id"]; ?></span>
            </div>
            <div class="card-body p-4">
                <form method="post" action="index.php" enctype="multipart/form-data">
                    <input type="hidden" name="action" value="xulysua">
                    <input type="hidden" name="txtid" value="<?php echo $m["id"]; ?>">
                    <input type="hidden" name="txthinhcu" value="<?php echo $m["hinhanh"]; ?>">

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">1. Hãng sản xuất (Thương hiệu)</label>
                            <select class="form-select" name="optthuonghieu" id="optthuonghieu" onchange="locDanhMucTheoHang()" required>
                                <?php foreach($dsthuonghieu as $th): ?>
                                    <option value="<?php echo $th["id"]; ?>" <?php if(($m["thuonghieu_id"] ?? 1) == $th["id"]) echo "selected"; ?>>
                                        <?php echo $th["tenthuonghieu"]; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">2. Danh mục thiết bị</label>
                            <select class="form-select" name="optdanhmuc" id="optdanhmuc" required>
                                <?php foreach ($dsdanhmuc as $dm): ?>
                                    <option value="<?php echo $dm["id"]; ?>" data-brand="<?php echo $dm["thuonghieu_id"] ?? 1; ?>" <?php if($dm["id"] == $m["danhmuc_id"]) echo "selected"; ?>>
                                        <?php echo $dm["tendanhmuc"]; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">    
                        <label class="form-label small fw-bold">3. Tên thiết bị chi tiết</label>    
                        <input class="form-control" type="text" name="txttenhang" required value="<?php echo htmlspecialchars($m["tenmathang"]); ?>">
                    </div> 

                    <div class="row g-3 mb-3">    
                        <?php if($_SESSION["nguoidung"]["loai"] == 1): ?>
                            <div class="col-md-3">
                                <label class="form-label small fw-bold text-danger">Giá vốn nhập kho (Admin)</label>    
                                <input class="form-control font-monospace fw-bold" type="number" id="txtgiagoc" name="txtgiagoc" value="<?php echo $m["giagoc"]; ?>" oninput="tinhLoiNhuan()" required>
                                <small class="text-muted" style="font-size: 11px;">Chỉ Admin xem giá vốn.</small>
                            </div> 
                        <?php else: ?>
                            <input type="hidden" id="txtgiagoc" name="txtgiagoc" value="<?php echo $m["giagoc"]; ?>">
                        <?php endif; ?>

                        <div class="col-md-<?php echo ($_SESSION["nguoidung"]["loai"] == 1) ? '3' : '4'; ?>">
                            <label class="form-label small fw-bold text-secondary">Giá niêm yết thị trường (MSRP)</label>    
                            <input class="form-control font-monospace" type="number" id="txtgianiemyet" name="txtgianiemyet" value="<?php echo $m["gianiemyet"] ?? ''; ?>" placeholder="Ví dụ: 16500000" oninput="tinhGiamGia()">
                            <small class="text-muted" style="font-size: 11px;" id="lbl_giamgia_preview">Gạch ngang nếu có giảm giá</small>
                        </div> 

                        <div class="col-md-<?php echo ($_SESSION["nguoidung"]["loai"] == 1) ? '3' : '4'; ?>">
                            <label class="form-label small fw-bold text-primary">Giá bán ưu đãi (VND)</label>    
                            <input class="form-control font-monospace fw-bold" type="number" id="txtgiaban" name="txtgiaban" value="<?php echo $m["giaban"]; ?>" oninput="tinhLoiNhuan(); tinhGiamGia();" required>
                        </div> 

                        <div class="col-md-<?php echo ($_SESSION["nguoidung"]["loai"] == 1) ? '3' : '4'; ?>">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <label class="form-label small fw-bold mb-0">Số lượng tồn kho *</label>
                                <?php if($m["soluongton"] <= 0): ?>
                                    <span class="badge bg-danger text-white" style="font-size: 10px;">Hết hàng</span>
                                <?php elseif($m["soluongton"] <= 5): ?>
                                    <span class="badge bg-warning text-dark" style="font-size: 10px;">Sắp hết (≤ 5)</span>
                                <?php else: ?>
                                    <span class="badge bg-success-subtle text-success border border-success-subtle" style="font-size: 10px;">Còn hàng</span>
                                <?php endif; ?>
                            </div>
                            <input class="form-control font-monospace fw-bold" type="number" name="txtsoluongton" min="0" value="<?php echo $m["soluongton"]; ?>" required>
                            <input type="hidden" name="soluongton_cu" value="<?php echo $m["soluongton"]; ?>">
                        </div>
                    </div>

                    <div class="p-3 mb-3 rounded-3 border bg-light">
                        <label class="form-label small fw-bold text-secondary mb-1">Lý do điều chỉnh tồn kho / Đợt hàng nhập (Nếu có thay đổi)</label>
                        <input type="text" class="form-control" name="txtlydo_kho" placeholder="Ví dụ: Nhập bổ sung lô hàng mới đợt 2, hoặc kiểm kê cân đối kho...">
                        <div class="text-secondary mt-1" style="font-size: 11px;">Mọi thay đổi số lượng tồn kho đều được tự động lưu vết kiểm toán vào nhật ký hệ thống.</div>
                    </div>

                    <?php if($_SESSION["nguoidung"]["loai"] == 1): ?>
                        <div id="box_loinhuan" class="p-3 mb-3 rounded-3 border bg-light d-flex align-items-center justify-content-between">
                            <div>
                                <small class="text-muted d-block">Lợi nhuận gộp & Biên lợi nhuận hiện tại:</small>
                                <strong id="lbl_loinhuan" class="fs-6 text-success">Lãi: 0 đ</strong>
                            </div>
                            <div>
                                <span id="lbl_margin" class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2 rounded-pill fs-6 font-monospace">Margin: 0%</span>
                            </div>
                        </div>
                    <?php endif; ?>

                    <div class="card border rounded-3 bg-light p-3 mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="small fw-bold text-dark text-uppercase" style="font-size: 11px; letter-spacing: 0.05em;">
                                <i class="align-middle me-1 text-primary" data-feather="bar-chart-2" style="width: 14px; height: 14px;"></i>
                                Chỉ số hiệu suất kinh doanh (Tự động ghi nhận)
                            </span>
                            <span class="badge bg-white text-secondary border" style="font-size: 10px;">Hệ số thực tế &bull; Chỉ đọc</span>
                        </div>
                        <div class="row g-2">
                            <div class="col-md-4">
                                <div class="p-2.5 bg-white rounded-2 border">
                                    <div class="text-muted small" style="font-size: 11px;">Lượt xem sản phẩm:</div>
                                    <div class="fw-bold font-monospace text-primary fs-6"><?php echo number_format($m["luotxem"]); ?> lượt</div>
                                    <small class="text-secondary" style="font-size: 10px;">Khách xem tự động tăng</small>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="p-2.5 bg-white rounded-2 border">
                                    <div class="text-muted small" style="font-size: 11px;">Lượt mua thành công:</div>
                                    <div class="fw-bold font-monospace text-success fs-6"><?php echo number_format($m["luotmua"]); ?> thiết bị</div>
                                    <small class="text-secondary" style="font-size: 10px;">Tích lũy từ đơn đặt hàng</small>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="p-2.5 bg-white rounded-2 border">
                                    <div class="text-muted small" style="font-size: 11px;">Tỷ lệ chuyển đổi (CR):</div>
                                    <?php 
                                    $cr = ($m["luotxem"] > 0) ? round(($m["luotmua"] / $m["luotxem"]) * 100, 2) : 0;
                                    ?>
                                    <div class="fw-bold font-monospace text-dark fs-6"><?php echo $cr; ?>%</div>
                                    <small class="text-secondary" style="font-size: 10px;">Hiệu suất mua / Lượt xem</small>
                                </div>
                            </div>
                        </div>
                    </div> 

                    <div class="mb-3">    
                        <label class="form-label small fw-bold">Thông số kỹ thuật & Mô tả chi tiết</label>    
                        <textarea class="form-control" rows="5" name="txtmota" required><?php echo htmlspecialchars($m["mota"]); ?></textarea>
                    </div> 

                    <div class="mb-4">
                        <label class="form-label small fw-bold">Hình ảnh sản phẩm</label>
                        <div class="d-flex align-items-center gap-3">
                            <?php if(!empty($m["hinhanh"]) && file_exists("../../" . $m["hinhanh"])){ ?>
                                <img src="../../<?php echo $m["hinhanh"]; ?>" width="75" class="rounded border p-1 bg-light">
                            <?php } ?>
                            <input type="file" class="form-control" name="filehinhanh">
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="index.php" class="btn btn-light border px-4">Hủy bỏ</a>
                        <button type="submit" class="btn btn-primary px-4 fw-semibold">
                            <i class="align-middle me-1" data-feather="check"></i> Lưu thay đổi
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
    var currentVal = catSelect.value;
    var currentStillValid = false;

    for (var i = 0; i < options.length; i++) {
        var opt = options[i];
        var brandId = opt.getAttribute("data-brand");
        if (!brandId || brandId == selectedBrand) {
            opt.style.display = "";
            if (opt.value == currentVal) currentStillValid = true;
        } else {
            opt.style.display = "none";
        }
    }
    if (!currentStillValid) {
        for (var j = 0; j < options.length; j++) {
            if (options[j].style.display !== "none") {
                catSelect.value = options[j].value;
                break;
            }
        }
    }
}

function tinhLoiNhuan() {
    var nhapEl = document.getElementById("txtgiagoc");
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