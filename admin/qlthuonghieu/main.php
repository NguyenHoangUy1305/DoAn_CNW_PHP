<?php 
include("../inc/top.php"); 
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-1">Quản lý đối tác & Hãng sản xuất</h3>
        <p class="text-secondary small mb-0">Hệ sinh thái thương hiệu công nghệ &bull; Thiết lập hãng thiết bị phần cứng mạng</p>
    </div>
    <button class="btn btn-primary rounded-pill px-3" type="button" data-bs-toggle="collapse" data-bs-target="#boxThem">
        <i class="align-middle me-1" data-feather="plus-circle"></i> Thêm hãng sản xuất mới
    </button>
</div>

<?php if(isset($_SESSION["tb_thanhcong"])): ?>
    <div class="alert alert-success alert-dismissible fade show rounded-3 border-0 shadow-sm" role="alert">
        <i class="align-middle me-2" data-feather="check-circle"></i><?php echo $_SESSION["tb_thanhcong"]; unset($_SESSION["tb_thanhcong"]); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<?php if(isset($_SESSION["tb_loi"])): ?>
    <div class="alert alert-danger alert-dismissible fade show rounded-3 border-0 shadow-sm" role="alert">
        <i class="align-middle me-2" data-feather="alert-triangle"></i><?php echo $_SESSION["tb_loi"]; unset($_SESSION["tb_loi"]); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<div id="boxThem" class="collapse mb-4">
    <div class="card border-0 shadow-sm rounded-4 p-4 bg-light">
        <h5 class="fw-bold mb-3 text-primary">Tạo mới đối tác hãng sản xuất</h5>
        <form method="post" action="index.php"> 
            <input type="hidden" name="action" value="them">
            <div class="row g-3">	
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Tên hãng sản xuất *</label>
                    <input type="text" class="form-control" name="ten" placeholder="Ví dụ: Fortinet Networks" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Xuất xứ / Mô tả ngắn</label>
                    <input type="text" class="form-control" name="mota" placeholder="Ví dụ: Hoa Kỳ - Bảo mật doanh nghiệp Enterprise">
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold">Trạng thái</label>
                    <select class="form-select" name="trangthai">
                        <option value="1">Đang phân phối</option>
                        <option value="0">Tạm ngưng</option>
                    </select>
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100 rounded-pill">Lưu đối tác</button>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th scope="col" style="width: 70px;" class="ps-4">ID</th>
                    <th scope="col">Tên thương hiệu & Hãng</th>
                    <th scope="col">Xuất xứ & Mô tả</th>
                    <th scope="col" style="width: 140px;" class="text-center">Số thiết bị</th>
                    <th scope="col" style="width: 160px;" class="text-center">Trạng thái</th>
                    <th scope="col" style="width: 100px;" class="text-center">Sửa</th>
                    <th scope="col" style="width: 100px;" class="text-center pe-4">Xóa</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                foreach ($thuonghieu as $t): 
                    if($t["id"] == $idsua){
                ?>
                    <tr class="table-warning">
                        <form method="post" action="index.php">
                            <input type="hidden" name="action" value="capnhat">
                            <input type="hidden" name="id" value="<?php echo $t["id"]; ?>">
                            <td class="ps-4 fw-bold"><?php echo $t["id"]; ?></td>
                            <td>
                                <input class="form-control form-control-sm" name="ten" type="text" value="<?php echo htmlspecialchars($t["tenthuonghieu"]); ?>" required>
                            </td>
                            <td>
                                <input class="form-control form-control-sm" name="mota" type="text" value="<?php echo htmlspecialchars($t["mota"] ?? ""); ?>">
                            </td>
                            <td class="text-center text-muted small">
                                <?php echo $t["tongsosanpham"] ?? 0; ?> SP
                            </td>
                            <td class="text-center">
                                <select class="form-select form-select-sm" name="trangthai">
                                    <option value="1" <?php if(($t["trangthai"] ?? 1) == 1) echo "selected"; ?>>Đang phân phối</option>
                                    <option value="0" <?php if(($t["trangthai"] ?? 1) == 0) echo "selected"; ?>>Tạm ngưng</option>
                                </select>
                            </td>
                            <td class="text-center">
                                <button class="btn btn-success btn-sm rounded-pill px-3" type="submit">Lưu</button>
                            </td>
                            <td class="text-center pe-4">
                                <a href="index.php" class="btn btn-light btn-sm border rounded-pill px-3">Hủy</a>
                            </td>
                        </form>
                    </tr>
                <?php 
                    } 
                    else {
                ?>
                    <tr>
                        <td class="ps-4 text-muted fw-bold">#<?php echo $t["id"]; ?></td>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="bg-light border rounded-3 p-2 me-3 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                    <i class="align-middle text-dark" data-feather="briefcase"></i>
                                </div>
                                <div>
                                    <div class="fw-bold text-dark"><?php echo htmlspecialchars($t["tenthuonghieu"]); ?></div>
                                    <div class="small text-muted">Mã định danh: OEM-0<?php echo $t["id"]; ?></div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="text-secondary small">
                                <?php echo !empty($t["mota"]) ? htmlspecialchars($t["mota"]) : "Đối tác phân phối thiết bị mạng chính hãng"; ?>
                            </span>
                        </td>
                        <td class="text-center">
                            <a href="../qlmathang/index.php?thuonghieu_id=<?php echo $t["id"]; ?>" class="badge bg-light text-primary border text-decoration-none rounded-pill px-3 py-1">
                                <?php echo intval($t["tongsosanpham"] ?? 0); ?> thiết bị
                            </a>
                        </td>
                        <td class="text-center">
                            <?php if(($t["trangthai"] ?? 1) == 1): ?>
                                <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-3 py-1">
                                    <i class="align-middle me-1" data-feather="check" style="width: 12px; height: 12px;"></i> Phân phối chính hãng
                                </span>
                            <?php else: ?>
                                <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle rounded-pill px-3 py-1">
                                    Tạm ngưng
                                </span>
                            <?php endif; ?>
                        </td>
                        <td class="text-center">
                            <a href="index.php?action=sua&id=<?php echo $t["id"]; ?>" class="btn btn-outline-warning btn-sm rounded-circle p-1" title="Sửa thương hiệu">
                                <i class="align-middle" data-feather="edit-2"></i>
                            </a>
                        </td>
                        <td class="text-center pe-4">
                            <button type="button" class="btn btn-outline-danger btn-sm rounded-circle p-1" onclick="xacNhanXoa('<?php echo $t["id"]; ?>', '<?php echo htmlspecialchars(addslashes($t["tenthuonghieu"])); ?>', 'index.php')" title="Xóa thương hiệu">
                                <i class="align-middle" data-feather="trash-2"></i>
                            </button>
                        </td>
                    </tr>
                <?php 
                    }
                endforeach; 
                ?>
            </tbody>
        </table>
    </div>
</div>

<?php 
include("../inc/bottom.php"); 
?>
