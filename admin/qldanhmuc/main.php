<?php 
include("../inc/top.php"); 
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-1">Quản lý danh mục thiết bị</h3>
        <p class="text-secondary small mb-0">Phân loại cấu trúc thiết bị theo Hãng sản xuất &bull; Kiểm soát danh mục giải pháp mạng</p>
    </div>
    <button class="btn btn-primary rounded-pill px-3" type="button" data-bs-toggle="collapse" data-bs-target="#boxThem">
        <i class="align-middle me-1" data-feather="plus-circle"></i> Thêm danh mục mới
    </button>
</div>

<div id="boxThem" class="collapse mb-4">
    <div class="card border-0 shadow-sm rounded-4 p-4 bg-light">
        <h5 class="fw-bold mb-3 text-primary">Tạo mới danh mục thiết bị</h5>
        <form method="post" action="index.php"> 
            <input type="hidden" name="action" value="them">
            <div class="row g-3">	
                <div class="col-md-6">
                    <label class="form-label small fw-semibold">Tên danh mục *</label>
                    <input type="text" class="form-control" name="ten" placeholder="Ví dụ: UniFi Accessories & Cabling" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Trực thuộc hãng sản xuất *</label>
                    <select class="form-select" name="thuonghieu_id" required>
                        <?php foreach($dsthuonghieu as $th): ?>
                            <option value="<?php echo $th["id"]; ?>"><?php echo $th["tenthuonghieu"]; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100 rounded-pill">Lưu danh mục</button>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4 mb-4 bg-white">
    <div class="card-body p-3">
        <form method="get" action="index.php" class="row g-2 align-items-center">
            <input type="hidden" name="action" value="xem">
            <div class="col-md-6">
                <select class="form-select form-select-sm" name="thuonghieu_id" onchange="this.form.submit()">
                    <option value="0">-- Tất cả hãng sản xuất --</option>
                    <?php foreach($dsthuonghieu as $th): ?>
                        <option value="<?php echo $th["id"]; ?>" <?php if(($loc_th ?? 0) == $th["id"]) echo "selected"; ?>>
                            <?php echo $th["tenthuonghieu"]; ?> (<?php echo $th["tongsosanpham"]; ?> SP)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-6 text-end">
                <span class="badge bg-light text-dark border px-3 py-2 rounded-pill me-2">
                    Tổng: <?php echo count($danhmuc); ?> danh mục
                </span>
                <?php if(($loc_th ?? 0) > 0): ?>
                    <a href="index.php" class="btn btn-sm btn-light border rounded-pill">
                        <i class="align-middle me-1" data-feather="rotate-ccw"></i> Bỏ lọc hãng
                    </a>
                <?php endif; ?>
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
                    <th scope="col">Tên danh mục</th>
                    <th scope="col" style="width: 220px;">Hãng sản xuất</th>
                    <th scope="col" style="width: 140px;" class="text-center">Số thiết bị</th>
                    <th scope="col" style="width: 100px;" class="text-center">Sửa</th>
                    <th scope="col" style="width: 100px;" class="text-center pe-4">Xóa</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                foreach ($danhmuc as $d): 
                    if($d["id"] == $idsua){
                ?>
                    <tr class="table-warning">
                        <form method="post" action="index.php">
                            <input type="hidden" name="action" value="capnhat">
                            <input type="hidden" name="id" value="<?php echo $d["id"]; ?>">
                            <td class="ps-4 fw-bold"><?php echo $d["id"]; ?></td>
                            <td>
                                <input class="form-control form-control-sm" name="ten" type="text" value="<?php echo htmlspecialchars($d["tendanhmuc"]); ?>" required>
                            </td>
                            <td>
                                <select class="form-select form-select-sm" name="thuonghieu_id">
                                    <?php foreach($dsthuonghieu as $th): ?>
                                        <option value="<?php echo $th["id"]; ?>" <?php if($d["thuonghieu_id"] == $th["id"]) echo "selected"; ?>>
                                            <?php echo $th["tenthuonghieu"]; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </td>
                            <td class="text-center text-muted small">
                                <?php echo $d["tongsosanpham"] ?? 0; ?> SP
                            </td>
                            <td class="text-center">
                                <button class="btn btn-success btn-sm rounded-pill px-3" type="submit">Lưu</button>
                            </td>
                            <td class="text-center pe-4">
                                <a href="index.php<?php if(($loc_th ?? 0) > 0) echo "?thuonghieu_id=" . $loc_th; ?>" class="btn btn-light btn-sm border rounded-pill px-3">Hủy</a>
                            </td>
                        </form>
                    </tr>
                <?php 
                    } 
                    else {
                ?>
                    <tr>
                        <td class="ps-4 text-muted fw-bold">#<?php echo $d["id"]; ?></td>
                        <td>
                            <span class="fw-semibold text-dark"><?php echo htmlspecialchars($d["tendanhmuc"]); ?></span>
                        </td>
                        <td>
                            <?php 
                            $th_name = $d["tenthuonghieu"] ?? "Chưa gán";
                            $badge_class = "bg-secondary";
                            if(strpos($th_name, "Ubiquiti") !== false) $badge_class = "bg-dark text-white";
                            else if(strpos($th_name, "Cisco") !== false) $badge_class = "bg-primary text-white";
                            else if(strpos($th_name, "MikroTik") !== false) $badge_class = "bg-secondary text-white";
                            else if(strpos($th_name, "Aruba") !== false) $badge_class = "bg-info text-dark";
                            else if(strpos($th_name, "Ruijie") !== false) $badge_class = "bg-danger text-white";
                            ?>
                            <span class="badge <?php echo $badge_class; ?> rounded-pill px-3 py-1">
                                <?php echo htmlspecialchars($th_name); ?>
                            </span>
                        </td>
                        <td class="text-center">
                            <span class="badge bg-light text-dark border rounded-pill px-2 py-1">
                                <?php echo intval($d["tongsosanpham"] ?? 0); ?> thiết bị
                            </span>
                        </td>
                        <td class="text-center">
                            <a href="index.php?action=sua&id=<?php echo $d["id"]; ?><?php if(($loc_th ?? 0) > 0) echo "&thuonghieu_id=" . $loc_th; ?>" class="btn btn-outline-warning btn-sm rounded-circle p-1" title="Sửa danh mục">
                                <i class="align-middle" data-feather="edit-2"></i>
                            </a>
                        </td>
                        <td class="text-center pe-4">
                            <button type="button" class="btn btn-outline-danger btn-sm rounded-circle p-1" onclick="xacNhanXoa('<?php echo $d["id"]; ?>', '<?php echo htmlspecialchars(addslashes($d["tendanhmuc"])); ?>', 'index.php')" title="Xóa danh mục">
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
