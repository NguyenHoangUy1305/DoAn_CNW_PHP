<?php 
include("../inc/top.php"); 
$u = $_SESSION["nguoidung"];
$anh_the = (!empty($u["hinhanh"]) && file_exists("../../images/users/" . $u["hinhanh"])) 
    ? "../../images/users/" . $u["hinhanh"] 
    : "../../images/users/admin.png";
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-1">Hồ sơ cá nhân & Thẻ nhân sự</h3>
        <p class="text-secondary small mb-0">Quản lý thông tin định danh và ảnh thẻ cán bộ quản trị</p>
    </div>
    <a href="index.php" class="btn btn-light border rounded-pill px-3">
        <i class="align-middle me-1" data-feather="arrow-left"></i> Quay lại
    </a>
</div>

<form method="post" enctype="multipart/form-data" action="index.php">
    <input type="hidden" name="action" value="xlhoso">
    <input type="hidden" name="txtid" value="<?php echo $u["id"]; ?>">
    <input type="hidden" name="txthinhanh" value="<?php echo htmlspecialchars($u["hinhanh"] ?? ""); ?>">

    <div class="row g-4">
        <div class="col-lg-4 col-md-5">
            <div class="card border-0 shadow-sm rounded-4 text-center p-4 bg-white h-100">
                <div class="badge <?php echo ($u["loai"] == 1) ? 'bg-danger' : 'bg-primary'; ?> rounded-pill mb-3 py-2 px-3 fw-semibold">
                    <?php echo ($u["loai"] == 1) ? 'QUẢN TRỊ VIÊN HỆ THỐNG' : 'NHÂN VIÊN QUẢN LÝ'; ?>
                </div>

                <div class="d-flex justify-content-center mb-3">
                    <div class="position-relative" style="width: 170px; height: 210px; border-radius: 14px; overflow: hidden; border: 3px solid #e2e8f0; box-shadow: 0 10px 25px -5px rgba(0,0,0,0.1); background-color: #f8fafc;">
                        <img id="previewAnhThe" src="<?php echo $anh_the; ?>" alt="Ảnh thẻ nhân viên" style="width: 100%; height: 100%; object-fit: cover;">
                        <div class="position-absolute bottom-0 start-0 end-0 bg-dark bg-opacity-75 text-white py-1 small fw-semibold" style="font-size: 0.72rem; letter-spacing: 0.05em;">
                            ẢNH THẺ ĐỊNH DANH
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <input type="file" name="fhinh" id="inputAnhThe" class="d-none" accept="image/*" onchange="previewImage(this)">
                    <label for="inputAnhThe" class="btn btn-outline-primary btn-sm rounded-pill px-3 fw-semibold">
                        <i class="align-middle me-1" data-feather="camera"></i> Chọn ảnh thẻ mới
                    </label>
                </div>
                
                <p class="text-muted small mb-3" style="font-size: 0.78rem;">
                    Hỗ trợ file JPG, PNG, WEBP.<br>Khuyến nghị tỉ lệ ảnh thẻ 3x4 hoặc 4x6 rõ mặt.
                </p>

                <div class="border-top pt-3 text-start small">
                    <div class="d-flex justify-content-between py-1">
                        <span class="text-muted">Mã nhân sự:</span>
                        <span class="fw-bold font-monospace text-dark">UI-EMP-<?php echo str_pad($u["id"], 4, "0", STR_PAD_LEFT); ?></span>
                    </div>
                    <div class="d-flex justify-content-between py-1">
                        <span class="text-muted">Trạng thái:</span>
                        <span class="badge bg-success-subtle text-success border border-success-subtle">Đang công tác</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-8 col-md-7">
            <div class="card border-0 shadow-sm rounded-4 bg-white h-100">
                <div class="card-header bg-white border-bottom py-3 px-4">
                    <h5 class="fw-bold mb-0 text-dark">Thông tin chi tiết cán bộ</h5>
                </div>
                <div class="card-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold text-secondary">Mã định danh cán bộ</label>
                            <input class="form-control bg-light font-monospace" type="text" value="UI-EMP-<?php echo str_pad($u["id"], 4, "0", STR_PAD_LEFT); ?>" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold text-secondary">Phân quyền tài khoản</label>
                            <input class="form-control bg-light fw-semibold text-primary" type="text" value="<?php echo ($u["loai"] == 1) ? 'Quản trị viên toàn quyền (Admin)' : 'Nhân viên nghiệp vụ (Staff)'; ?>" readonly>
                        </div>

                        <div class="col-12">
                            <label class="form-label small fw-semibold text-secondary">Email công vụ</label>
                            <input class="form-control bg-light" type="email" name="txtemail" value="<?php echo htmlspecialchars($u["email"]); ?>" readonly>
                            <div class="form-text small text-muted">Email công vụ do phòng IT cấp, không thể tự ý thay đổi.</div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Họ và tên cán bộ *</label>
                            <input class="form-control" type="text" name="txthoten" value="<?php echo htmlspecialchars($u["hoten"]); ?>" required placeholder="Nhập họ và tên...">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Số điện thoại liên hệ *</label>
                            <input class="form-control font-monospace" type="tel" name="txtdienthoai" value="<?php echo htmlspecialchars($u["sodienthoai"]); ?>" maxlength="10" pattern="0[0-9]{9}" title="Số điện thoại gồm 10 số" required placeholder="09xxxxxxxx">
                        </div>
                    </div>

                    <div class="p-3 bg-light rounded-3 border mt-4 mb-4">
                        <div class="d-flex align-items-center gap-2 mb-1">
                            <i class="align-middle text-primary" data-feather="shield"></i>
                            <span class="fw-semibold small text-dark">Bảo mật tài khoản</span>
                        </div>
                        <p class="text-secondary small mb-2">Để thay đổi mật khẩu quản trị, vui lòng truy cập chức năng đổi mật khẩu chuyên dụng.</p>
                        <a href="index.php?action=matkhau" class="btn btn-outline-secondary btn-sm rounded-pill">
                            <i class="align-middle me-1" data-feather="key"></i> Đổi mật khẩu tài khoản
                        </a>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary rounded-pill px-4 fw-semibold">
                            <i class="align-middle me-1" data-feather="check"></i> Lưu cập nhật hồ sơ & Ảnh thẻ
                        </button>
                        <a href="index.php" class="btn btn-light border rounded-pill px-3">Hủy bỏ</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>

<script>
function previewImage(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
            var img = document.getElementById('previewAnhThe');
            if (img) img.src = e.target.result;
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>

<?php 
include("../inc/bottom.php"); 
?>