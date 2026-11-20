<?php 
include("../inc/top.php"); 
?>

<div class="row">
    <div class="col-12 col-md-8 mx-auto">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="fw-bold mb-1">Cập nhật Thông tin Khách hàng</h3>
                <p class="text-secondary small mb-0">Mã khách hàng: #KH-<?php echo str_pad($kh["id"], 5, "0", STR_PAD_LEFT); ?></p>
            </div>
            <a href="index.php" class="btn btn-light border rounded-pill px-3">
                <i class="align-middle me-1" data-feather="arrow-left"></i> Quay lại
            </a>
        </div>

        <div class="card border-0 shadow-sm rounded-4 bg-white">
            <div class="card-body p-4">
                <form method="post" action="index.php">
                    <input type="hidden" name="action" value="xlsua">
                    <input type="hidden" name="id" value="<?php echo $kh["id"]; ?>">

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Email tài khoản</label>
                            <input class="form-control bg-light" type="email" value="<?php echo htmlspecialchars($kh["email"]); ?>" readonly>
                            <div class="form-text small text-muted">Email định danh không thể thay đổi.</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Họ và tên khách hàng *</label>
                            <input class="form-control" type="text" name="txthoten" value="<?php echo htmlspecialchars($kh["hoten"]); ?>" required>
                        </div>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Số điện thoại *</label>
                            <input class="form-control font-monospace" type="tel" name="txtdienthoai" value="<?php echo htmlspecialchars($kh["sodienthoai"]); ?>" maxlength="10" pattern="0[0-9]{9}" title="Số điện thoại gồm 10 số" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Số CCCD</label>
                            <input class="form-control font-monospace" type="text" name="txtcccd" value="<?php echo htmlspecialchars($kh["cccd"] ?? ""); ?>" placeholder="Nhập 12 số CCCD..." maxlength="12" pattern="[0-9]{12}">
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <button class="btn btn-primary rounded-pill px-4" type="submit">
                            <i class="align-middle me-1" data-feather="save"></i> Cập nhật thay đổi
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