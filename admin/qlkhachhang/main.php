<?php 
include("../inc/top.php"); 
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-1">Quản lý Khách hàng & Hồ sơ người mua</h3>
        <p class="text-secondary small mb-0">
            <?php if($is_admin): ?>
                Giám sát toàn bộ khách hàng và nhân viên phụ trách chăm sóc trong hệ thống
            <?php else: ?>
                Danh sách khách hàng do bạn (<strong><?php echo htmlspecialchars($current_user["hoten"]); ?></strong>) trực tiếp chăm sóc & quản lý
            <?php endif; ?>
        </p>
    </div>
    <?php if(!$is_admin): ?>
        <a href="index.php?action=them" class="btn btn-primary rounded-pill px-3">
            <i class="align-middle me-1" data-feather="user-plus"></i> Thêm khách hàng mới
        </a>
    <?php endif; ?>
</div>

<?php if($is_admin): ?>
    <div class="alert alert-info border-0 rounded-4 shadow-sm mb-4 d-flex align-items-center bg-white p-3 border-start border-4 border-info">
        <div class="me-3">
            <i data-feather="shield" class="text-info" style="width: 28px; height: 28px;"></i>
        </div>
        <div>
            <h6 class="fw-bold mb-1 text-dark">Chế độ Giám sát của Quản trị viên (Read-Only)</h6>
            <p class="small mb-0 text-secondary">
                Theo mô hình vận hành doanh nghiệp chuẩn, Quản trị viên cấp cao giữ vai trò giám sát tổng thể và không can thiệp thêm/sửa/xóa khách hàng bán lẻ. Nghiệp vụ chăm sóc thuộc về Nhân viên kinh doanh được phân công. Mọi lệnh xóa khách hàng từ nhân viên đều cần bạn cấp mật khẩu phê duyệt.
            </p>
        </div>
    </div>
<?php endif; ?>

<div class="card border-0 shadow-sm rounded-4 mb-4 bg-white">
    <div class="card-body p-3">
        <form method="get" action="index.php" class="row g-2 align-items-center">
            <div class="col-md-6 col-lg-5">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-light border-end-0"><i data-feather="search" style="width: 14px; height: 14px;"></i></span>
                    <input type="text" class="form-control border-start-0" name="tukhoa" value="<?php echo htmlspecialchars($_GET["tukhoa"] ?? ''); ?>" placeholder="Tìm tên khách hàng, email, số điện thoại...">
                </div>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-sm btn-primary rounded-pill px-3">Tìm kiếm</button>
                <?php if(!empty($_GET["tukhoa"])): ?>
                    <a href="index.php" class="btn btn-sm btn-light border rounded-pill px-3 ms-1">Xóa lọc</a>
                <?php endif; ?>
            </div>
            <div class="col-md-3 col-lg-4 text-md-end text-muted small">
                Tổng số: <strong><?php echo count($dskhachhang); ?></strong> khách hàng
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th scope="col" class="ps-4">Mã KH</th>
                    <th scope="col">Họ và tên khách hàng</th>
                    <th scope="col">Email & Liên hệ</th>
                    <th scope="col">Số CCCD</th>
                    <?php if($is_admin): ?>
                        <th scope="col">Nhân viên phụ trách</th>
                    <?php endif; ?>
                    <th scope="col" class="text-center">Đơn hàng đã đặt</th>
                    <th scope="col" class="text-center">Tín dụng / Nợ xấu</th>
                    <th scope="col" class="text-center pe-4" style="width: 140px;">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php if(empty($dskhachhang)): ?>
                    <tr>
                        <td colspan="<?php echo $is_admin ? 8 : 7; ?>" class="text-center py-5 text-muted">
                            <i data-feather="users" style="width: 36px; height: 36px;" class="mb-2 d-block mx-auto text-secondary"></i>
                            Chưa tìm thấy khách hàng nào trong danh sách phụ trách.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($dskhachhang as $k): ?>
                    <?php 
                    $db_sub = DATABASE::connect();
                    $st_dh = $db_sub->prepare("SELECT COUNT(*) FROM donhang WHERE nguoidung_id = :khid");
                    $st_dh->bindValue(':khid', $k["id"]);
                    $st_dh->execute();
                    $sodon = $st_dh->fetchColumn();
                    ?>
                    <tr>
                        <td class="ps-4 font-monospace text-primary fw-bold"><span>#KH-<?php echo str_pad($k["id"], 5, "0", STR_PAD_LEFT); ?></span></td>
                        <td>
                            <div class="fw-bold text-dark"><?php echo htmlspecialchars($k["hoten"]); ?></div>
                            <small class="text-muted">Đăng ký: Thành viên bán lẻ</small>
                        </td>
                        <td>
                            <div><i class="align-middle me-1 text-secondary" data-feather="mail" style="width:12px;"></i><?php echo htmlspecialchars($k["email"]); ?></div>
                            <small class="text-muted"><i class="align-middle me-1" data-feather="phone" style="width:12px;"></i><?php echo htmlspecialchars($k["sodienthoai"]); ?></small>
                        </td>
                        <td>
                            <?php if(!empty($k["cccd"])): ?>
                                <span class="font-monospace text-dark fw-semibold"><?php echo htmlspecialchars($k["cccd"]); ?></span>
                            <?php else: ?>
                                <span class="text-muted small">Chưa cập nhật</span>
                            <?php endif; ?>
                        </td>
                        <?php if($is_admin): ?>
                            <td>
                                <?php if(!empty($k["ten_nhanvien"])): ?>
                                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle">
                                        <i class="align-middle me-1" data-feather="user-check" style="width:12px;"></i><?php echo htmlspecialchars($k["ten_nhanvien"]); ?>
                                    </span>
                                <?php else: ?>
                                    <span class="badge bg-light text-muted border">Chưa chỉ định</span>
                                <?php endif; ?>
                            </td>
                        <?php endif; ?>
                        <td class="text-center">
                            <span class="badge bg-light text-dark border"><?php echo $sodon; ?> đơn</span>
                        </td>
                        <td class="text-center">
                            <?php if(!empty($k["is_blacklist"]) && $k["is_blacklist"] == 1): ?>
                                <span class="badge bg-danger-subtle text-danger">Blacklist (Nợ xấu)</span>
                            <?php else: ?>
                                <span class="badge bg-success-subtle text-success">Uy tín tốt</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-center pe-4">
                            <?php if($is_admin): ?>
                                <a href="index.php?action=chitiet&id=<?php echo $k["id"]; ?>" class="btn btn-outline-primary btn-sm rounded-pill px-2.5" title="Xem hồ sơ khách hàng chi tiết">
                                    <i class="align-middle me-1" data-feather="eye" style="width: 14px; height: 14px;"></i> Chi tiết
                                </a>
                            <?php else: ?>
                                <div class="btn-group btn-group-sm">
                                    <a href="index.php?action=chitiet&id=<?php echo $k["id"]; ?>" class="btn btn-outline-info" title="Xem hồ sơ chi tiết">
                                        <i class="align-middle" data-feather="eye"></i>
                                    </a>
                                    <a href="index.php?action=sua&id=<?php echo $k["id"]; ?>" class="btn btn-outline-primary" title="Sửa thông tin khách hàng">
                                        <i class="align-middle" data-feather="edit-2"></i>
                                    </a>
                                    <button type="button" class="btn btn-outline-danger" title="Xóa khách hàng (Yêu cầu Mật khẩu Admin)" onclick="xacNhanXoa(<?php echo $k['id']; ?>, 'Khách hàng: <?php echo htmlspecialchars(addslashes($k['hoten'])); ?> (<?php echo $k['email']; ?>)', 'index.php')">
                                        <i class="align-middle" data-feather="trash-2"></i>
                                    </button>
                                </div>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php 
include("../inc/bottom.php"); 
?>