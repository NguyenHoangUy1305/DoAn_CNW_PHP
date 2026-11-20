<?php 
include("../inc/top.php"); 
?>

<div class="mb-4">
    <a href="index.php" class="btn btn-sm btn-outline-secondary">&larr; Quay lại danh sách thiết bị</a>
</div>

<div class="card border-0 shadow-sm rounded-3 p-4">
    <div class="row g-4">
        <div class="col-md-5 text-center">
            <?php if(!empty($m["hinhanh"]) && file_exists("../../" . $m["hinhanh"])){ ?>
                <img src="../../<?php echo $m["hinhanh"]; ?>" class="img-fluid rounded border p-2" style="max-height: 350px;">
            <?php } else { ?>
                <div class="p-5 border rounded bg-light text-primary">
                    <i class="align-middle" data-feather="package" style="width: 100px; height: 100px;"></i>
                </div>
            <?php } ?>
        </div>
        <div class="col-md-7">
            <h3 class="fw-bold mb-3"><?php echo $m["tenmathang"]; ?></h3>
            <div class="mb-3">
                <span class="fs-4 fw-bold text-primary"><?php echo number_format($m["giaban"]); ?> đ</span>
                <?php if(!empty($m["gianiemyet"]) && $m["gianiemyet"] > $m["giaban"]): ?>
                    <span class="text-muted text-decoration-line-through ms-2"><?php echo number_format($m["gianiemyet"]); ?> đ</span>
                <?php endif; ?>
                <?php if($_SESSION["nguoidung"]["loai"] == 1): ?>
                    <div class="small text-danger mt-1">
                        <strong>Giá vốn (COGS):</strong> <?php echo number_format($m["giagoc"]); ?> đ
                    </div>
                <?php endif; ?>
            </div>
            <div class="row g-2 mb-3 small">
                <div class="col-6"><strong>Tồn kho:</strong> <?php echo $m["soluongton"]; ?> thiết bị</div>
                <div class="col-6"><strong>Lượt xem:</strong> <?php echo $m["luotxem"]; ?></div>
                <div class="col-6"><strong>Lượt mua:</strong> <?php echo $m["luotmua"]; ?></div>
            </div>
            <div class="p-3 bg-light rounded border mb-4 small text-secondary">
                <h6 class="fw-bold text-dark">Thông số & Mô tả:</h6>
                <?php echo $m["mota"]; ?>
            </div>
            <div class="d-flex gap-2 align-items-center">
                <?php if($_SESSION["nguoidung"]["loai"] == 1): ?>
                    <a class="btn btn-warning" href="index.php?action=sua&id=<?php echo $m["id"]; ?>">
                        <i class="align-middle me-1" data-feather="edit-2"></i> Chỉnh sửa
                    </a> 
                    <button type="button" class="btn btn-danger" onclick="xacNhanXoa('<?php echo $m["id"]; ?>', '<?php echo htmlspecialchars(addslashes($m["tenmathang"])); ?>', 'index.php')">
                        <i class="align-middle me-1" data-feather="trash-2"></i> Xóa
                    </button>
                <?php else: ?>
                    <div class="alert alert-secondary py-2 px-3 small border-0 mb-0 d-inline-flex align-items-center rounded-3">
                        <i class="align-middle me-2 text-primary" data-feather="shield"></i> 
                        <span><strong>Quyền hạn Nhân viên:</strong> Bạn đang ở chế độ xem thông số & tồn kho thiết bị (Không có quyền Sửa/Xóa dữ liệu).</span>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php 
include("../inc/bottom.php"); 
?>
