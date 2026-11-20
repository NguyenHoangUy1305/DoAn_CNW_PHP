<?php include("../inc/top.php"); ?>

<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h3 class="fw-bold mb-0 text-dark">Sao lưu & Phục hồi cơ sở dữ liệu (Database Backup)</h3>
                <p class="text-muted small mb-0">Quản lý và xuất các bản sao lưu an toàn cho toàn bộ hệ thống cơ sở dữ liệu uistore.</p>
            </div>
            <a href="index.php?action=taobackup" class="btn btn-primary" onclick="return confirm('Tiến hành tạo bản sao lưu mới cho cơ sở dữ liệu ngay bây giờ?');">
                <i class="align-middle me-1" data-feather="database"></i> Tạo bản sao lưu mới ngay
            </a>
        </div>

        <?php if(isset($_GET['msg'])): ?>
            <?php if($_GET['msg'] == 'backup_ok'): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="align-middle me-2" data-feather="check-circle"></i> Đã tạo bản sao lưu cơ sở dữ liệu thành công!
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php elseif($_GET['msg'] == 'restore_ok'): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="align-middle me-2" data-feather="check-circle"></i> Đã khôi phục dữ liệu hệ thống thành công từ tệp sao lưu!
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php elseif($_GET['msg'] == 'delete_ok'): ?>
                <div class="alert alert-info alert-dismissible fade show" role="alert">
                    <i class="align-middle me-2" data-feather="info"></i> Đã xóa tệp sao lưu khỏi hệ thống lưu trữ!
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
        <?php endif; ?>

        <div class="card shadow-sm border-0">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Tên tệp tin sao lưu (.sql)</th>
                                <th style="width: 150px;">Dung lượng</th>
                                <th style="width: 200px;">Thời gian tạo</th>
                                <th style="width: 250px;" class="text-end">Hành động</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(empty($danhsach)): ?>
                                <tr>
                                    <td colspan="4" class="text-center py-4 text-muted">Chưa có bản sao lưu nào. Hãy bấm "Tạo bản sao lưu mới ngay" để bắt đầu!</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach($danhsach as $b): ?>
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                <i class="align-middle text-primary" data-feather="file-text"></i>
                                                <span class="fw-bold text-dark font-monospace"><?php echo $b["tentep"]; ?></span>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge bg-secondary"><?php echo $b["kichthuoc"]; ?></span>
                                        </td>
                                        <td>
                                            <span class="small text-muted"><?php echo $b["thoigian"]; ?></span>
                                        </td>
                                        <td class="text-end">
                                            <a href="index.php?action=taive&file=<?php echo urlencode($b["tentep"]); ?>" class="btn btn-sm btn-outline-primary" title="Tải về máy tính">
                                                <i class="align-middle" data-feather="download"></i> Tải về
                                            </a>
                                            <a href="index.php?action=khoiphuc&file=<?php echo urlencode($b["tentep"]); ?>" class="btn btn-sm btn-outline-warning text-dark" onclick="return confirm('CẢNH BÁO: Thao tác này sẽ ghi đè toàn bộ dữ liệu hiện tại bằng dữ liệu của bản sao lưu này. Bạn có chắc chắn muốn khôi phục?');" title="Khôi phục lại dữ liệu này">
                                                <i class="align-middle" data-feather="refresh-cw"></i> Phục hồi
                                            </a>
                                            <button type="button" class="btn btn-sm btn-outline-danger" title="Xóa file sao lưu (Yêu cầu Mật khẩu Admin)" onclick="xacNhanXoa('<?php echo htmlspecialchars(addslashes($b["tentep"])); ?>', 'File sao lưu: <?php echo htmlspecialchars(addslashes($b["tentep"])); ?>', 'index.php')">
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