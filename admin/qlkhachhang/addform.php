<?php 
include("../inc/top.php"); 
?>

<div class="row">
    <div class="col-12 col-md-8 mx-auto">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="fw-bold mb-1">Thêm Khách hàng mới</h3>
                <p class="text-secondary small mb-0">Hồ sơ khách hàng sẽ tự động gán vào danh sách phụ trách của bạn</p>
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
                            <label class="form-label small fw-semibold">Họ và tên khách hàng *</label>
                            <input class="form-control" type="text" name="txthoten" placeholder="Nguyễn Văn A" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Số điện thoại liên hệ *</label>
                            <input class="form-control font-monospace" type="tel" name="txtdienthoai" placeholder="0912345678" maxlength="10" pattern="0[0-9]{9}" title="Số điện thoại gồm 10 số" required>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Email tài khoản *</label>
                            <input class="form-control" type="email" name="txtemail" placeholder="khachhang@domain.com" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Số CCCD (Dùng khi mua trả góp)</label>
                            <input class="form-control font-monospace" type="text" name="txtcccd" placeholder="12 số CCCD" maxlength="12" pattern="[0-9]{12}" title="CCCD gồm 12 số">
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label small fw-semibold">Mật khẩu ban đầu *</label>
                        <input class="form-control" type="password" name="txtmatkhau" placeholder="Nhập mật khẩu..." value="123456" required>
                        <div class="form-text small text-muted">Mặc định là 123456. Khách hàng có thể đổi lại sau khi đăng nhập.</div>
                    </div>

                    <div class="p-3 bg-light rounded-3 border mb-4 small text-secondary">
                        <i class="align-middle me-1 text-primary" data-feather="info"></i>
                        Nhân viên phụ trách: <strong><?php echo htmlspecialchars($current_user["hoten"]); ?></strong> (Tài khoản hiện tại)
                    </div>

                    <div class="d-flex gap-2">
                        <button class="btn btn-primary rounded-pill px-4" type="submit">
                            <i class="align-middle me-1" data-feather="check"></i> Lưu thông tin khách hàng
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