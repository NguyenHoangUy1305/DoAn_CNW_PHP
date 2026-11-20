<?php include("../inc/top.php"); ?>

<div class="row">
    <div class="col-12 col-xl-10 mx-auto">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3 class="fw-bold mb-0 text-dark">Cập nhật bài viết #<?php echo $baiviet["id"]; ?></h3>
            <a href="index.php" class="btn btn-outline-secondary">
                <i class="align-middle me-1" data-feather="arrow-left"></i> Quay lại
            </a>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <form action="index.php" method="post" enctype="multipart/form-data">
                    <input type="hidden" name="action" value="xlsua">
                    <input type="hidden" name="txtid" value="<?php echo $baiviet["id"]; ?>">
                    <input type="hidden" name="txthinhanhcu" value="<?php echo $baiviet["hinhanh"]; ?>">

                    <div class="mb-3">
                        <label class="form-label fw-bold">Tiêu đề bài viết</label>
                        <input type="text" name="txttieude" class="form-control" required value="<?php echo htmlspecialchars($baiviet["tieude"]); ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Hình ảnh đại diện</label>
                        <?php if(!empty($baiviet["hinhanh"])): ?>
                            <div class="mb-2">
                                <img src="../../<?php echo $baiviet["hinhanh"]; ?>" style="width: 120px; height: 80px; object-fit: cover;" class="rounded border">
                            </div>
                        <?php endif; ?>
                        <input type="file" name="filehinhanh" class="form-control" accept="image/*">
                        <small class="text-muted">Để trống nếu không muốn thay đổi ảnh đại diện.</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Tóm tắt ngắn</label>
                        <textarea name="txttomtat" rows="3" class="form-control" required><?php echo htmlspecialchars($baiviet["tomtat"]); ?></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Nội dung chi tiết (HTML)</label>
                        <textarea name="txtnoidung" rows="10" class="form-control" required><?php echo htmlspecialchars($baiviet["noidung"]); ?></textarea>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">Trạng thái bài viết</label>
                        <select name="opttrangthai" class="form-select">
                            <option value="1" <?php if($baiviet["trangthai"] == 1) echo "selected"; ?>>Công khai</option>
                            <option value="0" <?php if($baiviet["trangthai"] == 0) echo "selected"; ?>>Lưu nháp (Ẩn)</option>
                        </select>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="index.php" class="btn btn-secondary">Hủy bỏ</a>
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="align-middle me-1" data-feather="save"></i> Cập nhật bài viết
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include("../inc/bottom.php"); ?>