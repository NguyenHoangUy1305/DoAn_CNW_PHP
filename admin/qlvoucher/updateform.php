<?php include("../inc/top.php"); ?>

<div class="container-fluid p-0">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1 text-dark fw-bold">Chỉnh sửa Voucher: <?php echo htmlspecialchars($voucher["mavoucher"]); ?></h1>
            <p class="text-muted small mb-0">Điều chỉnh ngân sách chiết khấu, hạn mức và thời gian triển khai</p>
        </div>
        <a href="index.php" class="btn btn-outline-secondary rounded-3 px-3 d-flex align-items-center gap-2">
            <i data-feather="arrow-left" style="width: 16px; height: 16px;"></i>
            <span>Quay lại danh sách</span>
        </a>
    </div>

    <?php if(isset($_SESSION["tb_loi"])){ ?>
        <div class="alert alert-danger alert-dismissible fade show rounded-3 mb-4 shadow-sm" role="alert">
            <div class="d-flex align-items-center gap-2">
                <i data-feather="alert-triangle" style="width: 18px; height: 18px;"></i>
                <div><?php echo $_SESSION["tb_loi"]; unset($_SESSION["tb_loi"]); ?></div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php } ?>

    <div class="row">
        <div class="col-lg-8 mx-auto">
            <div class="card border-0 shadow-sm rounded-4 bg-white p-4">
                <form action="index.php" method="post">
                    <input type="hidden" name="action" value="xlsua">
                    <input type="hidden" name="txtid" value="<?php echo $voucher["id"]; ?>">

                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-dark">Mã Voucher (Code) *</label>
                        <input type="text" name="txtmavoucher" class="form-control font-monospace text-uppercase fw-bold" value="<?php echo htmlspecialchars($voucher["mavoucher"]); ?>" required autocomplete="off">
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-dark">Tên chiến dịch / Mô tả ưu đãi *</label>
                        <input type="text" name="txtmota" class="form-control" value="<?php echo htmlspecialchars($voucher["mota"]); ?>" required>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold text-dark">Loại hình chiết khấu *</label>
                            <select name="optloai" id="optloai" class="form-select" onchange="doiLoaiChietKhau(this.value)">
                                <option value="phantram" <?php echo ($voucher["loai"] == "phantram") ? "selected" : ""; ?>>Giảm theo phần trăm (%)</option>
                                <option value="tien" <?php echo ($voucher["loai"] == "tien") ? "selected" : ""; ?>>Giảm số tiền cố định (VNĐ)</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-semibold text-dark" id="labelGiaTri">
                                <?php echo ($voucher["loai"] == "phantram") ? "Mức giảm (%) *" : "Số tiền giảm trực tiếp (VNĐ) *"; ?>
                            </label>
                            <div class="input-group">
                                <input type="number" name="txtgiatri" id="txtgiatri" class="form-control" value="<?php echo $voucher["giatri"]; ?>" min="1" step="any" required>
                                <span class="input-group-text" id="unitGiaTri"><?php echo ($voucher["loai"] == "phantram") ? "%" : "đ"; ?></span>
                            </div>
                        </div>
                    </div>

                    <div class="row g-3 mb-3" id="rowGiamToiDa" style="<?php echo ($voucher["loai"] == "phantram") ? "" : "display:none;"; ?>">
                        <div class="col-md-12">
                            <label class="form-label small fw-semibold text-dark">Mức giảm tối đa (Trần ngân sách VNĐ)</label>
                            <div class="input-group">
                                <input type="number" name="txtgiam_toida" class="form-control" value="<?php echo $voucher["giam_toida"] ?? 0; ?>" min="0" step="10000">
                                <span class="input-group-text">đ</span>
                            </div>
                            <div class="form-text small">Điền 0 nếu không áp trần giảm giá.</div>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold text-dark">Điều kiện giá trị đơn tối thiểu *</label>
                            <div class="input-group">
                                <input type="number" name="txtdieukien" class="form-control" value="<?php echo $voucher["dieukien"]; ?>" min="0" step="50000" required>
                                <span class="input-group-text">đ</span>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-semibold text-dark">Tổng số lượng phát hành *</label>
                            <input type="number" name="txtsoluong" class="form-control" value="<?php echo $voucher["soluong"]; ?>" min="<?php echo $voucher["dasudung"]; ?>" required>
                            <div class="form-text small">Đã dùng: <?php echo $voucher["dasudung"]; ?> lượt.</div>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold text-dark">Ngày bắt đầu hiệu lực</label>
                            <input type="date" name="txtngaybatdau" class="form-control" value="<?php echo $voucher["ngaybatdau"] ?? ""; ?>">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-semibold text-dark">Ngày hết hạn</label>
                            <input type="date" name="txtngayketthuc" class="form-control" value="<?php echo $voucher["ngayketthuc"] ?? ""; ?>">
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label small fw-semibold text-dark">Trạng thái phát hành *</label>
                        <select name="opttrangthai" class="form-select">
                            <option value="1" <?php echo ($voucher["trangthai"] == 1) ? "selected" : ""; ?>>1 - Đang kích hoạt sử dụng</option>
                            <option value="0" <?php echo ($voucher["trangthai"] == 0) ? "selected" : ""; ?>>0 - Tạm dừng kích hoạt</option>
                        </select>
                    </div>

                    <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                        <a href="index.php" class="btn btn-secondary rounded-pill px-4">Hủy bỏ</a>
                        <button type="submit" class="btn btn-primary rounded-pill px-4">Lưu thay đổi</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function doiLoaiChietKhau(loai){
    var label = document.getElementById('labelGiaTri');
    var unit = document.getElementById('unitGiaTri');
    var rowToiDa = document.getElementById('rowGiamToiDa');

    if(loai === 'phantram'){
        label.innerText = 'Mức giảm (%) *';
        unit.innerText = '%';
        rowToiDa.style.display = 'flex';
    } else {
        label.innerText = 'Số tiền giảm trực tiếp (VNĐ) *';
        unit.innerText = 'đ';
        rowToiDa.style.display = 'none';
    }
}
</script>

<?php include("../inc/bottom.php"); ?>
