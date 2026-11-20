<?php 
include("../inc/top.php"); 
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-1">Quản lý bảo hành điện tử</h3>
        <p class="text-secondary small mb-0">Hệ thống kích hoạt và quản lý Serial thiết bị chính hãng</p>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-3 p-3 mb-4 bg-white">
    <form method="get" action="index.php">
        <div class="row g-2">
            <div class="col-md-9">
                <input type="text" class="form-control" name="tukhoa" value="<?php echo htmlspecialchars($tukhoa ?? ''); ?>" placeholder="Tìm theo mã Serial, số điện thoại khách hàng hoặc mã đơn hàng...">
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary w-100">Tìm kiếm</button>
            </div>
        </div>
    </form>
</div>

<div class="card border-0 shadow-sm rounded-3 overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th scope="col" class="ps-4">Mã Serial</th>
                    <th scope="col">Thiết bị</th>
                    <th scope="col">Khách hàng</th>
                    <th scope="col">Kích hoạt</th>
                    <th scope="col">Hết hạn</th>
                    <th scope="col" class="text-center">Trạng thái</th>
                    <th scope="col" class="text-center pe-4" style="width: 140px;">Cập nhật</th>
                </tr>
            </thead>
            <tbody>
                <?php if(!empty($dsbaohanh)){ 
                    foreach($dsbaohanh as $bh): 
                        $conHan = (strtotime($bh["ngayhethan"]) >= time());
                ?>
                <tr>
                    <td class="ps-4">
                        <span class="badge bg-dark font-monospace"><?php echo $bh["maserial"]; ?></span>
                    </td>
                    <td>
                        <div class="fw-semibold text-dark"><?php echo $bh["tenmathang"]; ?></div>
                        <small class="text-muted">Đơn #DH<?php echo str_pad($bh["donhang_id"], 6, "0", STR_PAD_LEFT); ?></small>
                    </td>
                    <td>
                        <div><?php echo $bh["hoten"]; ?></div>
                        <small class="text-muted"><?php echo $bh["sodienthoai"]; ?></small>
                    </td>
                    <td class="small text-muted"><?php echo date("d/m/Y", strtotime($bh["ngaykichhoat"])); ?></td>
                    <td class="small fw-bold text-primary"><?php echo date("d/m/Y", strtotime($bh["ngayhethan"])); ?></td>
                    <td class="text-center">
                        <?php if($bh["trangthai"] == 1 && $conHan){ ?>
                            <span class="badge bg-success-subtle text-success">Đang hiệu lực</span>
                        <?php } elseif($bh["trangthai"] == 2){ ?>
                            <span class="badge bg-warning-subtle text-warning-emphasis">Đang bảo hành/sửa chữa</span>
                        <?php } else { ?>
                            <span class="badge bg-danger-subtle text-danger">Hết hạn</span>
                        <?php } ?>
                    </td>
                    <td class="text-center pe-4">
                        <div class="dropdown">
                            <button class="btn btn-outline-secondary btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                Trạng thái
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                                <li><a class="dropdown-item text-success" href="index.php?action=doitrangthai&id=<?php echo $bh["id"]; ?>&trangthai=1">Kích hoạt hiệu lực</a></li>
                                <li><a class="dropdown-item text-warning" href="index.php?action=doitrangthai&id=<?php echo $bh["id"]; ?>&trangthai=2">Tiếp nhận bảo hành</a></li>
                                <li><a class="dropdown-item text-danger" href="index.php?action=doitrangthai&id=<?php echo $bh["id"]; ?>&trangthai=0">Đóng / Hết hạn</a></li>
                            </ul>
                        </div>
                    </td>
                </tr>
                <?php endforeach; 
                } else { ?>
                    <tr>
                        <td colspan="7" class="p-4 text-center text-muted">Không có dữ liệu bảo hành nào.</td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

<?php 
include("../inc/bottom.php"); 
?>
