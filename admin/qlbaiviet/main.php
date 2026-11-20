<?php include("../inc/top.php"); ?>

<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3 class="fw-bold mb-0 text-dark">Quản lý Tin tức & Bài viết công nghệ</h3>
            <a href="index.php?action=them" class="btn btn-primary">
                <i class="align-middle me-1" data-feather="plus-circle"></i> Thêm bài viết mới
            </a>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 50px;">ID</th>
                                <th style="width: 100px;">Hình ảnh</th>
                                <th>Tiêu đề bài viết</th>
                                <th style="width: 130px;">Ngày đăng</th>
                                <th style="width: 100px;">Lượt xem</th>
                                <th style="width: 120px;">Trạng thái</th>
                                <th style="width: 140px;" class="text-end">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(empty($baiviet)): ?>
                                <tr>
                                    <td colspan="7" class="text-center py-4 text-muted">Chưa có bài viết nào được đăng.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach($baiviet as $b): ?>
                                    <tr>
                                        <td><strong>#<?php echo $b["id"]; ?></strong></td>
                                        <td>
                                            <img src="../../<?php echo $b["hinhanh"]; ?>" style="width: 70px; height: 50px; object-fit: cover;" class="rounded border">
                                        </td>
                                        <td>
                                            <div class="fw-bold text-dark"><?php echo htmlspecialchars($b["tieude"]); ?></div>
                                            <div class="small text-muted text-truncate" style="max-width: 450px;">
                                                <?php echo htmlspecialchars($b["tomtat"]); ?>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="small text-muted"><?php echo date("d/m/Y", strtotime($b["ngaydang"])); ?></span>
                                        </td>
                                        <td>
                                            <span class="badge bg-secondary"><?php echo $b["luotxem"]; ?></span>
                                        </td>
                                        <td>
                                            <?php if($b["trangthai"] == 1): ?>
                                                <span class="badge bg-success">Công khai</span>
                                            <?php else: ?>
                                                <span class="badge bg-secondary">Nháp</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-end">
                                            <a href="index.php?action=sua&id=<?php echo $b["id"]; ?>" class="btn btn-sm btn-outline-primary" title="Sửa">
                                                <i class="align-middle" data-feather="edit-2"></i>
                                            </a>
                                            <button type="button" class="btn btn-sm btn-outline-danger" onclick="xacNhanXoa('<?php echo $b["id"]; ?>', 'Bài viết: <?php echo htmlspecialchars(addslashes($b["tieude"])); ?>', 'index.php')" title="Xóa">
                                                <i class="align-middle" data-feather="trash-2"></i>
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include("../inc/bottom.php"); ?>