<?php 
include("../inc/top.php"); 
?>

<div class="row mb-3">
    <div class="col-md-6">
        <h3 class="fw-bold">Quản lý Đơn đặt hàng</h3>
        <p class="text-secondary small">Theo dõi, xử lý và in phiếu giao hàng cho khách hàng UI Store.</p>
    </div>
    <div class="col-md-6 text-md-end">
        <a href="index.php" class="btn btn-outline-secondary btn-sm">
            <i class="align-middle me-1" data-feather="refresh-cw"></i> Làm mới danh sách
        </a>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-3 mb-4 p-3 bg-white">
    <form method="get" action="index.php" class="row g-2 align-items-center">
        <div class="col-md-5">
            <div class="input-group input-group-sm">
                <span class="input-group-text bg-light"><i class="align-middle" data-feather="search"></i></span>
                <input type="text" class="form-control" name="tukhoa" value="<?php echo htmlspecialchars($tukhoa ?? ''); ?>" placeholder="Mã đơn hàng, tên khách, số điện thoại...">
            </div>
        </div>
        <div class="col-md-4">
            <select name="trangthai" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="all" <?php if(($loc_trangthai ?? '') === 'all') echo 'selected'; ?>>Tất cả trạng thái</option>
                <option value="0" <?php if(($loc_trangthai ?? '') === '0') echo 'selected'; ?>>Chờ thanh toán / Mới đặt</option>
                <option value="1" <?php if(($loc_trangthai ?? '') === '1') echo 'selected'; ?>>Đã thanh toán / Đã xác nhận</option>
                <option value="2" <?php if(($loc_trangthai ?? '') === '2') echo 'selected'; ?>>Đang giao hàng</option>
                <option value="3" <?php if(($loc_trangthai ?? '') === '3') echo 'selected'; ?>>Hoàn tất đơn hàng</option>
                <option value="4" <?php if(($loc_trangthai ?? '') === '4') echo 'selected'; ?>>Đã hủy</option>
            </select>
        </div>
        <div class="col-md-3 d-flex gap-1">
            <button type="submit" class="btn btn-primary btn-sm w-100">Lọc đơn hàng</button>
            <?php if(!empty($tukhoa) || ($loc_trangthai ?? 'all') !== 'all'){ ?>
                <a href="index.php" class="btn btn-light btn-sm text-secondary">Xóa lọc</a>
            <?php } ?>
        </div>
    </form>
</div>

<div class="card border-0 shadow-sm rounded-3 overflow-hidden bg-white">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light small">
                <tr>
                    <th class="ps-3">Mã đơn</th>
                    <th>Khách hàng</th>
                    <th>Thời gian đặt</th>
                    <th>Phương thức</th>
                    <th>Tổng tiền</th>
                    <th class="text-center">Trạng thái</th>
                    <th class="text-end pe-3">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php if(!empty($danhsach)){ 
                    foreach($danhsach as $d): ?>
                    <tr>
                        <td class="ps-3 fw-bold font-monospace text-primary">
                            DH<?php echo str_pad($d["id"], 6, "0", STR_PAD_LEFT); ?>
                        </td>
                        <td>
                            <div class="fw-semibold text-dark"><?php echo htmlspecialchars($d["hoten"] ?? "Khách lẻ"); ?></div>
                            <small class="text-muted d-block"><?php echo htmlspecialchars($d["sodienthoai"] ?? ""); ?></small>
                            <?php if($is_admin): ?>
                                <span class="badge bg-light text-secondary border rounded-pill mt-1" style="font-size: 10px;">
                                    Phụ trách: <?php echo htmlspecialchars($d["ten_nhanvien"] ?? "Chưa gán"); ?>
                                </span>
                            <?php endif; ?>
                        </td>
                        <td class="small text-muted">
                            <?php echo date("d/m/Y H:i", strtotime($d["ngay"])); ?>
                        </td>
                        <td>
                            <?php 
                            if($d["phuongthuctt"] == "VNPAY") 
                                echo '<span class="badge bg-primary">VNPAY</span>';
                            elseif($d["phuongthuctt"] == "TRAGOP") 
                                echo '<span class="badge bg-warning text-dark">Trả góp ' . $d["tragop_kyhan"] . 'T</span>';
                            else 
                                echo '<span class="badge bg-secondary">COD / VietQR</span>';
                            ?>
                        </td>
                        <td class="fw-bold text-danger">
                            <?php echo number_format($d["tongtien"]); ?> đ
                        </td>
                        <td class="text-center">
                            <?php 
                            switch($d["trangthaitt"]){
                                case 1:
                                    echo '<span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1">Đã thanh toán / Xác nhận</span>';
                                    break;
                                case 2:
                                    echo '<span class="badge bg-info-subtle text-info border border-info-subtle px-2 py-1">Đang giao hàng</span>';
                                    break;
                                case 3:
                                    echo '<span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-1">Hoàn tất</span>';
                                    break;
                                case 4:
                                    echo '<span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1">Đã hủy</span>';
                                    break;
                                default:
                                    echo '<span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle px-2 py-1">Chờ xác nhận</span>';
                                    break;
                            }
                            ?>
                        </td>
                        <td class="text-end pe-3">
                            <div class="btn-group btn-group-sm">
                                <a href="index.php?action=chitiet&id=<?php echo $d["id"]; ?>" class="btn btn-outline-primary" title="Xem chi tiết đơn">
                                    <i class="align-middle" data-feather="eye"></i>
                                </a>
                                <a href="index.php?action=in&id=<?php echo $d["id"]; ?>" target="_blank" class="btn btn-outline-secondary" title="In phiếu đóng gói">
                                    <i class="align-middle" data-feather="printer"></i>
                                </a>
                                <?php if(isset($_SESSION["nguoidung"]) && $_SESSION["nguoidung"]["loai"] == 1){ ?>
                                    <button type="button" class="btn btn-outline-danger" title="Xóa đơn hàng" onclick="xacNhanXoa('<?php echo $d["id"]; ?>', 'Đơn hàng #<?php echo $d["id"]; ?> - <?php echo htmlspecialchars(addslashes($d["hoten"] ?? "")); ?>', 'index.php')">
                                        <i class="align-middle" data-feather="trash-2"></i>
                                    </button>
                                <?php } ?>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; 
                } else { ?>
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">
                            Chưa có đơn hàng nào phù hợp với điều kiện tìm kiếm.
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

<?php 
include("../inc/bottom.php"); 
?>