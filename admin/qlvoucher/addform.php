<?php include("../inc/top.php"); ?>

<div class="container-fluid p-0">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1 text-dark fw-bold">Khởi tạo Chiến dịch Voucher Mới</h1>
            <p class="text-muted small mb-0">Thiết lập tham số ngân sách ưu đãi và điều kiện kích hoạt mã</p>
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
                <form action="index.php" method="post" id="formThemVoucher">
                    <input type="hidden" name="action" value="xlthem">

                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-dark">Mã Voucher (Code) *</label>
                        <div class="input-group">
                            <input type="text" name="txtmavoucher" id="txtmavoucher" class="form-control font-monospace text-uppercase fw-bold" placeholder="VÍ DỤ: UNIFI10, VIP500K..." required autocomplete="off">
                            <button type="button" class="btn btn-outline-dark" onclick="sinhMaNgauNhien()">
                                <i data-feather="shuffle" style="width: 14px; height: 14px;" class="me-1"></i>
                                Sinh mã tự động
                            </button>
                        </div>
                        <div class="form-text small">Mã sẽ tự động chuyển thành chữ in hoa và không dấu.</div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-dark">Tên chiến dịch / Mô tả ưu đãi *</label>
                        <input type="text" name="txtmota" class="form-control" placeholder="Ví dụ: Giảm 10% thiết bị Switch UniFi cho đơn hàng từ 5 triệu" required>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold text-dark">Loại hình chiết khấu *</label>
                            <select name="optloai" id="optloai" class="form-select" onchange="doiLoaiChietKhau(this.value)">
                                <option value="phantram">Giảm theo phần trăm (%)</option>
                                <option value="tien">Giảm số tiền cố định (VNĐ)</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-semibold text-dark" id="labelGiaTri">Mức giảm (%) *</label>
                            <div class="input-group">
                                <input type="number" name="txtgiatri" id="txtgiatri" class="form-control" placeholder="10" min="1" step="any" required>
                                <span class="input-group-text" id="unitGiaTri">%</span>
                            </div>
                        </div>
                    </div>

                    <div class="row g-3 mb-3" id="rowGiamToiDa">
                        <div class="col-md-12">
                            <label class="form-label small fw-semibold text-dark">Mức giảm tối đa (Trần ngân sách VNĐ)</label>
                            <div class="input-group">
                                <input type="number" name="txtgiam_toida" class="form-control" placeholder="0" min="0" step="10000" value="0">
                                <span class="input-group-text">đ</span>
                            </div>
                            <div class="form-text small">Điền 0 nếu không giới hạn mức trần. Khuyên dùng đặt trần để kiểm soát chi phí chiết khấu đơn giá trị cao.</div>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold text-dark">Điều kiện giá trị đơn tối thiểu *</label>
                            <div class="input-group">
                                <input type="number" name="txtdieukien" class="form-control" placeholder="0" min="0" step="50000" value="0" required>
                                <span class="input-group-text">đ</span>
                            </div>
                            <div class="form-text small">Đơn hàng phải đạt từ giá trị này mới được áp dụng mã.</div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-semibold text-dark">Tổng số lượng phát hành *</label>
                            <input type="number" name="txtsoluong" class="form-control" placeholder="100" min="1" value="100" required>
                            <div class="form-text small">Voucher sẽ tự động đóng khi khách hàng sử dụng hết số lượng này.</div>
                        </div>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold text-dark">Ngày bắt đầu hiệu lực</label>
                            <input type="date" name="txtngaybatdau" class="form-control" value="<?php echo date("Y-m-d"); ?>">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-semibold text-dark">Ngày hết hạn</label>
                            <input type="date" name="txtngayketthuc" class="form-control" value="<?php echo date("Y-m-d", strtotime("+30 days")); ?>">
                        </div>
                    </div>

                    <?php if($_SESSION["nguoidung"]["loai"] != 1): ?>
                        <div class="alert alert-info border-0 rounded-3 small mb-4">
                            <strong>Chính sách phân quyền nhân viên:</strong> Voucher tạo bởi Nhân viên sẽ tự động gắn mã phụ trách cá nhân, tối đa chiết khấu 15% hoặc 500.000 đ nhằm bảo vệ biên lợi nhuận của doanh nghiệp.
                        </div>
                    <?php endif; ?>

                    <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                        <a href="index.php" class="btn btn-secondary rounded-pill px-4">Hủy bỏ</a>
                        <button type="submit" class="btn btn-primary rounded-pill px-4">Hoàn tất khởi tạo</button>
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
    var inputGiaTri = document.getElementById('txtgiatri');

    if(loai === 'phantram'){
        label.innerText = 'Mức giảm (%) *';
        unit.innerText = '%';
        rowToiDa.style.display = 'flex';
        inputGiaTri.placeholder = '10';
        inputGiaTri.max = '100';
    } else {
        label.innerText = 'Số tiền giảm trực tiếp (VNĐ) *';
        unit.innerText = 'đ';
        rowToiDa.style.display = 'none';
        inputGiaTri.placeholder = '500000';
        inputGiaTri.removeAttribute('max');
    }
}

function sinhMaNgauNhien(){
    var prefixes = ['UI', 'SALE', 'VIP', 'PROMO', 'ENTERPRISE'];
    var pref = prefixes[Math.floor(Math.random() * prefixes.length)];
    var rand = Math.floor(1000 + Math.random() * 9000);
    document.getElementById('txtmavoucher').value = pref + rand;
}
</script>

<?php include("../inc/bottom.php"); ?>
