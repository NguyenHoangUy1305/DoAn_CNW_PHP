<?php include("../inc/top.php"); ?>

<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3 class="fw-bold mb-0 text-dark">Kiểm duyệt Đánh giá & Bình luận</h3>
            <span class="badge bg-primary fs-6">Tổng: <?php echo count($danhgia); ?> đánh giá</span>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 50px;">ID</th>
                                <th style="width: 220px;">Sản phẩm</th>
                                <th style="width: 160px;">Khách hàng</th>
                                <th style="width: 120px;">Đánh giá</th>
                                <th>Nội dung nhận xét</th>
                                <th style="width: 140px;">Thời gian</th>
                                <th style="width: 120px;">Trạng thái</th>
                                <th style="width: 140px;" class="text-end">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(empty($danhgia)): ?>
                                <tr>
                                    <td colspan="8" class="text-center py-4 text-muted">Chưa có đánh giá hoặc bình luận nào trong hệ thống.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach($danhgia as $d): ?>
                                    <tr>
                                        <td><strong>#<?php echo $d["id"]; ?></strong></td>
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                <img src="../../<?php echo $d["hinhmathang"]; ?>" style="width: 40px; height: 40px; object-fit: contain;" class="rounded border p-1">
                                                <div class="small fw-semibold text-truncate" style="max-width: 150px;" title="<?php echo $d["tenmathang"]; ?>">
                                                    <?php echo $d["tenmathang"]; ?>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="fw-bold small"><?php echo htmlspecialchars($d["hoten"]); ?></div>
                                            <div class="text-muted" style="font-size: 0.75rem;"><?php echo htmlspecialchars($d["email"] ?? "Khách vãng lai"); ?></div>
                                        </td>
                                        <td>
                                            <div class="text-warning small">
                                                <?php
                                                for($i=1; $i<=5; $i++){
                                                    if($i <= $d["sosa"]) echo '<i class="align-middle" data-feather="star" style="fill: #f59e0b; color: #f59e0b; width: 14px; height: 14px;"></i>';
                                                    else echo '<i class="align-middle" data-feather="star" style="width: 14px; height: 14px; color: #cbd5e1;"></i>';
                                                }
                                                ?>
                                            </div>
                                            <span class="small fw-bold text-secondary"><?php echo $d["sosa"]; ?> sao</span>
                                        </td>
                                        <td>
                                            <div class="small text-secondary">
                                                <?php echo nl2br(htmlspecialchars($d["noidung"])); ?>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="small text-muted"><?php echo date("d/m/Y H:i", strtotime($d["ngay"])); ?></span>
                                        </td>
                                        <td>
                                            <?php if($d["trangthai"] == 1): ?>
                                                <span class="badge bg-success">Đã duyệt</span>
                                            <?php else: ?>
                                                <span class="badge bg-warning text-dark">Chờ duyệt</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-end">
                                            <?php if($d["trangthai"] == 0): ?>
                                                <a href="index.php?action=duyet&id=<?php echo $d["id"]; ?>" class="btn btn-sm btn-success" title="Duyệt hiển thị">
                                                    <i class="align-middle" data-feather="check"></i> Duyệt
                                                </a>
                                            <?php else: ?>
                                                <a href="index.php?action=huyduyet&id=<?php echo $d["id"]; ?>" class="btn btn-sm btn-warning" title="Ẩn bình luận">
                                                    <i class="align-middle" data-feather="eye-off"></i> Ẩn
                                                </a>
                                            <?php endif; ?>
                                            <button type="button" class="btn btn-sm btn-outline-danger" onclick="xacNhanXoa('<?php echo $d["id"]; ?>', 'Đánh giá #<?php echo $d["id"]; ?> của <?php echo htmlspecialchars(addslashes($d["hoten"])); ?>', 'index.php')" title="Xóa">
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