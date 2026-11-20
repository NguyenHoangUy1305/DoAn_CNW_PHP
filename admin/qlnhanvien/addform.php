<?php 
include("../inc/top.php"); 
?>

<div class="row">
    <div class="col-12 col-md-8 mx-auto">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="fw-bold mb-1">Thêm Cán bộ Nhân sự mới</h3>
                <p class="text-secondary small mb-0">Cấp tài khoản nội bộ và phân quyền cho nhân viên</p>
            </div>
            <a href="index.php" class="btn btn-light border rounded-pill px-3">
                <i class="align-middle me-1" data-feather="arrow-left"></i> Quay lại
            </a>
        </div>

        <?php if(isset($tb)){ ?>
            <div class="alert alert-danger mb-4 rounded-3"><?php echo $tb; ?></div>
        <?php } ?>

        <div class="card border-0 shadow-sm rounded-4 bg-white">
            <div class="card-body p-4">
                <form method="post" action="index.php">
                    <input type="hidden" name="action" value="xlthem">
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Email công việc *</label>
                            <input class="form-control" type="email" name="txtemail" placeholder="ten.nv@ui.com" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Mật khẩu ban đầu *</label>
                            <input class="form-control" type="password" name="txtmatkhau" placeholder="Nhập mật khẩu..." required value="123456">
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Họ và tên nhân sự *</label>
                            <input class="form-control" type="text" name="txthoten" placeholder="Nguyễn Văn A" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Số điện thoại *</label>
                            <input class="form-control font-monospace" type="tel" name="txtdienthoai" placeholder="0901234567" maxlength="10" pattern="0[0-9]{9}" title="Số điện thoại gồm 10 số" required>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Chức danh / Vị trí *</label>
                            <input class="form-control" type="text" name="txtchucvu" placeholder="Nhân viên kinh doanh" value="Nhân viên kinh doanh" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Ngày vào làm (Tính thâm niên) *</label>
                            <input class="form-control" type="date" name="txtngayvaolam" value="<?php echo date('Y-m-d'); ?>" required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label small fw-semibold">Cấp bậc phân quyền *</label>
                        <select class="form-select" name="optloaind">
                            <option value="2" selected>Nhân viên (Xử lý đơn, chăm sóc khách hàng)</option>
                            <option value="1">Quản trị viên (Toàn quyền quản trị nhân sự & hệ thống)</option>
                        </select>
                        <div class="form-text small text-muted">Nhân viên thâm niên trên 1 năm sẽ được tự động mở quyền thẩm định hồ sơ trả góp 0%.</div>
                    </div>

                    <div class="d-flex gap-2">
                        <button class="btn btn-primary rounded-pill px-4" type="submit">
                            <i class="align-middle me-1" data-feather="check"></i> Lưu & Tạo tài khoản
                        </button>
                        <a href="index.php" class="btn btn-light border rounded-pill px-3">Hủy bỏ</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php 
include("../inc/bottom.php"); 
?>