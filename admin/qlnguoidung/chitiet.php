<?php 
include("../inc/top.php"); 
$seniority = NGUOIDUNG::tinhtrangthamnien($user["ngayvaolam"] ?? "");
$avatar_u = (!empty($user["hinhanh"]) && file_exists("../../images/users/" . $user["hinhanh"])) 
    ? "../../images/users/" . $user["hinhanh"] 
    : "../../images/users/user.png";
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-1">Hồ sơ Cán bộ Nhân sự Điện tử (Digital Employee Profile)</h3>
        <p class="text-secondary small mb-0">Hồ sơ định danh, ảnh thẻ, phân định thâm niên công tác và điều kiện thẩm định tín dụng</p>
    </div>
    <a href="index.php" class="btn btn-light border rounded-pill px-3">
        <i class="align-middle me-1" data-feather="arrow-left"></i> Quay lại danh sách
    </a>
</div>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm rounded-4 bg-white p-4 text-center">
            <div class="mb-3">
                <span class="badge bg-dark text-white font-monospace px-3 py-1 rounded-pill mb-3">
                    MÃ THẺ: UI-EMP-<?php echo str_pad($user["id"], 4, "0", STR_PAD_LEFT); ?>
                </span>
                <div class="mx-auto border p-1 rounded-3 shadow-sm bg-light" style="width: 140px; height: 180px; position: relative;">
                    <img src="<?php echo $avatar_u; ?>" class="rounded-2 w-100 h-100" style="object-fit: cover;" alt="Ảnh thẻ">
                    <span class="badge bg-primary position-absolute bottom-0 start-50 translate-middle-x mb-1 shadow-sm" style="font-size: 10px;">
                        ẢNH THẺ 3x4
                    </span>
                </div>
            </div>

            <h5 class="fw-bold text-dark mb-1"><?php echo htmlspecialchars($user["hoten"]); ?></h5>
            <p class="text-primary fw-semibold small mb-2"><?php echo htmlspecialchars($user["chucvu"] ?? "Nhân viên"); ?></p>
            
            <div class="mb-3">
                <?php 
                if($user["loai"] == 1) 
                    echo '<span class="badge bg-danger px-3 py-1 rounded-pill">Quản trị viên (Admin)</span>';
                elseif($user["loai"] == 2) 
                    echo '<span class="badge bg-primary px-3 py-1 rounded-pill">Nhân viên chính thức</span>';
                else 
                    echo '<span class="badge bg-secondary px-3 py-1 rounded-pill">Khách hàng</span>';
                ?>
            </div>

            <div class="p-3 bg-light rounded-3 text-start small border">
                <div class="d-flex justify-content-between py-1 border-bottom">
                    <span class="text-muted">Ngày vào làm:</span>
                    <strong class="text-dark"><?php echo !empty($user["ngayvaolam"]) ? date("d/m/Y", strtotime($user["ngayvaolam"])) : 'Chưa cập nhật'; ?></strong>
                </div>
                <div class="d-flex justify-content-between py-1 border-bottom">
                    <span class="text-muted">Thâm niên công tác:</span>
                    <strong class="text-primary"><?php echo $seniority["chuoithamnien"]; ?></strong>
                </div>
                <div class="d-flex justify-content-between py-1 border-bottom">
                    <span class="text-muted">Điện thoại:</span>
                    <span class="font-monospace fw-semibold"><?php echo $user["sodienthoai"]; ?></span>
                </div>
                <div class="d-flex justify-content-between py-1">
                    <span class="text-muted">Email công việc:</span>
                    <span class="fw-semibold text-truncate ms-2" style="max-width: 170px;" title="<?php echo $user["email"]; ?>"><?php echo $user["email"]; ?></span>
                </div>
            </div>

            <div class="mt-3">
                <?php if($user["loai"] == 1 || $seniority["dudieukientragop"]): ?>
                    <div class="badge bg-success-subtle text-success border border-success-subtle p-2 rounded-3 w-100 text-wrap">
                        <i class="align-middle me-1" data-feather="check-circle"></i> Đủ điều kiện Thẩm định Trả góp (&ge; 1 năm)
                    </div>
                <?php else: ?>
                    <div class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle p-2 rounded-3 w-100 text-wrap">
                        <i class="align-middle me-1" data-feather="alert-triangle"></i> Nhân viên mới (&lt; 1 năm) - Chưa cấp quyền duyệt trả góp
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-4 bg-white p-4 mb-4">
            <h5 class="fw-bold text-dark mb-3">Hiệu suất công tác & Thống kê hoạt động</h5>
            <div class="row g-3">
                <div class="col-md-4">
                    <div class="p-3 bg-light rounded-3 border">
                        <span class="text-muted small d-block mb-1">Đơn hàng liên quan</span>
                        <h3 class="fw-bold text-primary mb-0"><?php echo number_format($thongke_donhang ?? 0); ?></h3>
                        <small class="text-muted">Đơn tạo hoặc xử lý</small>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-3 bg-light rounded-3 border">
                        <span class="text-muted small d-block mb-1">Lịch sử thao tác Audit</span>
                        <h3 class="fw-bold text-success mb-0"><?php echo number_format($thongke_nhatky ?? 0); ?></h3>
                        <small class="text-muted">Lần ghi nhật ký hệ thống</small>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-3 bg-light rounded-3 border">
                        <span class="text-muted small d-block mb-1">Trạng thái tài khoản</span>
                        <h3 class="fw-bold <?php echo ($user["trangthai"] == 1) ? 'text-success' : 'text-danger'; ?> mb-0">
                            <?php echo ($user["trangthai"] == 1) ? 'Hoạt động' : 'Bị khóa'; ?>
                        </h3>
                        <small class="text-muted"><?php echo ($user["trangthai"] == 1) ? 'Bình thường' : 'Tạm dừng truy cập'; ?></small>
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm rounded-4 bg-white p-4">
            <h5 class="fw-bold text-dark mb-3">Cập nhật Quyền hạn & Thông tin nhân sự (Admin Only)</h5>
            <form method="post" action="index.php">
                <input type="hidden" name="action" value="capnhathoso">
                <input type="hidden" name="id" value="<?php echo $user["id"]; ?>">

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">Chức danh / Vị trí công tác</label>
                        <input type="text" class="form-control" name="txtchucvu" value="<?php echo htmlspecialchars($user["chucvu"] ?? 'Nhân viên kinh doanh'); ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">Ngày chính thức vào làm việc</label>
                        <input type="date" class="form-control" name="txtngayvaolam" value="<?php echo $user["ngayvaolam"] ?? date('Y-m-d'); ?>" required>
                        <small class="text-muted" style="font-size: 11px;">Hệ thống tự động tính thâm niên để phân quyền duyệt trả góp (&ge; 1 năm).</small>
                    </div>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">Cấp bậc / Quyền hạn hệ thống</label>
                        <select class="form-select" name="optloai">
                            <option value="1" <?php if($user["loai"] == 1) echo 'selected'; ?>>Quản trị viên Cấp cao (Admin)</option>
                            <option value="2" <?php if($user["loai"] == 2) echo 'selected'; ?>>Nhân viên (Staff)</option>
                            <option value="3" <?php if($user["loai"] == 3) echo 'selected'; ?>>Khách hàng (User)</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">Trạng thái tài khoản</label>
                        <select class="form-select" name="opttrangthai">
                            <option value="1" <?php if($user["trangthai"] == 1) echo 'selected'; ?>>Hoạt động (Active)</option>
                            <option value="0" <?php if($user["trangthai"] == 0) echo 'selected'; ?>>Khóa tài khoản (Disabled)</option>
                        </select>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="index.php" class="btn btn-light border px-4">Hủy bỏ</a>
                    <button type="submit" class="btn btn-primary px-4 fw-semibold">
                        <i class="align-middle me-1" data-feather="save"></i> Lưu thông tin cán bộ
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php 
include("../inc/bottom.php"); 
?>