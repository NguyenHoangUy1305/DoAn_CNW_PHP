<?php 
include("../inc/top.php"); 
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-1">Quản lý Đội ngũ Nhân sự & Cán bộ</h3>
        <p class="text-secondary small mb-0">Hồ sơ định danh điện tử, phân quyền Admin/Nhân viên, thâm niên và quyền thẩm định trả góp</p>
    </div>
    <a href="index.php?action=them" class="btn btn-primary rounded-pill px-3">
        <i class="align-middle me-1" data-feather="user-plus"></i> Thêm cán bộ nhân sự
    </a>
</div>

<?php if(isset($tb)){ ?>  
    <div class="alert alert-danger alert-dismissible fade show mb-4 rounded-3">
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        <?php echo $tb; ?>
    </div>
<?php } ?>

<div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th scope="col" class="ps-4"><a href="index.php?sort=email" class="text-dark text-decoration-none">Cán bộ / Email <i class="align-middle" data-feather="chevron-down" style="width: 14px;"></i></a></th>
                    <th scope="col"><a href="index.php?sort=hoten" class="text-dark text-decoration-none">Họ và tên</a></th>
                    <th scope="col">Chức vụ / Vị trí</th>
                    <th scope="col">Thâm niên công tác</th>
                    <th scope="col" class="text-center">Khách phụ trách</th>
                    <th scope="col"><a href="index.php?sort=loai" class="text-dark text-decoration-none">Cấp bậc</a></th>
                    <th scope="col" class="text-center">Trạng thái</th>
                    <th scope="col" class="text-center pe-4" style="width: 160px;">Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($ds_nhanvien as $nd): ?>
                <?php 
                $sn = NGUOIDUNG::tinhtrangthamnien($nd["ngayvaolam"] ?? "");
                $avatar_u = (!empty($nd["hinhanh"]) && file_exists("../../images/users/" . $nd["hinhanh"])) 
                    ? "../../images/users/" . $nd["hinhanh"] 
                    : "../../images/users/user.png";
                $db_sub = DATABASE::connect();
                $st_sub = $db_sub->prepare("SELECT COUNT(*) FROM nguoidung WHERE loai = 3 AND nhanvien_id = :nvid");
                $st_sub->bindValue(':nvid', $nd["id"]);
                $st_sub->execute();
                $so_kh = $st_sub->fetchColumn();
                ?>
                <tr>
                    <td class="ps-4">
                        <div class="d-flex align-items-center gap-2">
                            <img src="<?php echo $avatar_u; ?>" class="rounded-2 border shadow-sm" style="width: 38px; height: 48px; object-fit: cover;" alt="Ảnh thẻ">
                            <div>
                                <a href="index.php?action=chitiet&id=<?php echo $nd["id"]; ?>" class="fw-semibold text-dark text-decoration-none d-block">
                                    <?php echo $nd["email"]; ?>
                                </a>
                                <small class="text-muted font-monospace">UI-EMP-<?php echo str_pad($nd["id"], 4, "0", STR_PAD_LEFT); ?></small>
                            </div>
                        </div>
                    </td>
                    <td>
                        <div class="fw-bold text-dark"><?php echo $nd["hoten"]; ?></div>
                        <small class="text-muted"><?php echo $nd["sodienthoai"]; ?></small>
                    </td>
                    <td>
                        <span class="badge bg-light text-dark border"><?php echo htmlspecialchars($nd["chucvu"] ?? 'Nhân viên kinh doanh'); ?></span>
                    </td>
                    <td>
                        <div><strong><?php echo $sn["chuoithamnien"]; ?></strong></div>
                        <?php if($nd["loai"] == 1 || $sn["dudieukientragop"]): ?>
                            <small class="text-success fw-semibold"><i class="align-middle me-1" data-feather="check" style="width:12px;"></i>Đủ quyền duyệt trả góp</small>
                        <?php elseif($nd["loai"] == 2): ?>
                            <small class="text-warning-emphasis fw-semibold"><i class="align-middle me-1" data-feather="clock" style="width:12px;"></i>Nhân viên mới (&lt; 1 năm)</small>
                        <?php else: ?>
                            <small class="text-muted">-</small>
                        <?php endif; ?>
                    </td>
                    <td class="text-center">
                        <span class="badge bg-primary-subtle text-primary fw-bold"><?php echo $so_kh; ?> khách</span>
                    </td>
                    <td>
                        <?php 
                        if($nd["loai"] == 1) 
                            echo '<span class="badge bg-danger">Quản trị viên</span>';
                        elseif($nd["loai"] == 2) 
                            echo '<span class="badge bg-primary">Nhân viên</span>';
                        else 
                            echo '<span class="badge bg-secondary">Khách hàng</span>';
                        ?>
                    </td>
                    <td class="text-center">
                        <?php 
                        if($nd["loai"] != 1){
                            if($nd["trangthai"] == 1) 
                                echo '<span class="badge bg-success-subtle text-success">Hoạt động</span>';
                            else 
                                echo '<span class="badge bg-danger-subtle text-danger">Bị khóa</span>';
                        } else {
                            echo '<span class="badge bg-light text-muted border">Toàn quyền</span>';
                        }
                        ?>
                    </td>
                    <td class="text-center pe-4">
                        <div class="btn-group btn-group-sm">
                            <a href="index.php?action=chitiet&id=<?php echo $nd["id"]; ?>" class="btn btn-outline-primary" title="Xem hồ sơ thẻ nhân sự">
                                <i class="align-middle" data-feather="user"></i>
                            </a>
                            <?php if($nd["loai"] != 1): ?>
                                <?php if($nd["trangthai"] == 1): ?>
                                    <a href="index.php?action=khoa&mand=<?php echo $nd["id"]; ?>&trangthai=0" class="btn btn-outline-warning" title="Khóa tài khoản" onclick="return confirm('Bạn có chắc muốn tạm khóa nhân viên này không?');">
                                        <i class="align-middle" data-feather="lock"></i>
                                    </a>
                                <?php else: ?>
                                    <a href="index.php?action=khoa&mand=<?php echo $nd["id"]; ?>&trangthai=1" class="btn btn-outline-success" title="Mở khóa tài khoản">
                                        <i class="align-middle" data-feather="unlock"></i>
                                    </a>
                                <?php endif; ?>
                                <button type="button" class="btn btn-outline-danger" title="Xóa nhân sự" onclick="xacNhanXoa(<?php echo $nd['id']; ?>, '<?php echo htmlspecialchars(addslashes($nd['hoten'])); ?> (<?php echo $nd['email']; ?>)', 'index.php')">
                                    <i class="align-middle" data-feather="trash-2"></i>
                                </button>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php 
include("../inc/bottom.php"); 
?>