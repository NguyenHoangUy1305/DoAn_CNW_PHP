<?php include("../inc/top.php"); ?>

<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h3 class="fw-bold mb-0 text-dark">Nhật ký hoạt động hệ thống (System Audit Logs)</h3>
                <p class="text-muted small mb-0">Theo dõi toàn bộ lịch sử đăng nhập, tạo đơn hàng, sửa đổi dữ liệu và sao lưu hệ thống.</p>
            </div>
            <?php if($_SESSION["nguoidung"]["loai"] == 1): ?>
                <button type="button" class="btn btn-outline-danger btn-sm" onclick="xacNhanXoa('all', 'Toàn bộ lịch sử nhật ký an ninh hệ thống', 'index.php')">
                    <i class="align-middle me-1" data-feather="trash-2"></i> Xóa sạch nhật ký
                </button>
            <?php endif; ?>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 60px;">ID</th>
                                <th style="width: 180px;">Thời gian</th>
                                <th style="width: 180px;">Tài khoản thực hiện</th>
                                <th style="width: 170px;">Hành động</th>
                                <th>Chi tiết thao tác</th>
                                <th style="width: 120px;">Địa chỉ IP</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(empty($nhatky)): ?>
                                <tr>
                                    <td colspan="6" class="text-center py-4 text-muted">Chưa có bản ghi nhật ký nào.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach($nhatky as $k): ?>
                                    <tr>
                                        <td><strong>#<?php echo $k["id"]; ?></strong></td>
                                        <td>
                                            <span class="small text-muted"><?php echo date("d/m/Y H:i:s", strtotime($k["thoigian"])); ?></span>
                                        </td>
                                        <td>
                                            <?php if(!empty($k["hoten"])): ?>
                                                <div class="fw-bold small"><?php echo htmlspecialchars($k["hoten"]); ?></div>
                                                <div class="text-muted" style="font-size: 0.75rem;">
                                                    <?php 
                                                    if($k["loai"] == 1) echo '<span class="text-danger fw-semibold">Quản trị viên</span>';
                                                    elseif($k["loai"] == 2) echo '<span class="text-warning fw-semibold">Nhân viên</span>';
                                                    else echo '<span class="text-primary fw-semibold">Khách hàng</span>';
                                                    ?>
                                                </div>
                                            <?php else: ?>
                                                <span class="badge bg-light text-secondary">Hệ thống / Vãng lai</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php 
                                            $actionText = $k["hanhdong"];
                                            $badgeClass = "bg-info";
                                            if(strpos($actionText, "Đăng nhập") !== false) $badgeClass = "bg-primary";
                                            elseif(strpos($actionText, "Đặt hàng") !== false) $badgeClass = "bg-success";
                                            elseif(strpos($actionText, "Xóa") !== false) $badgeClass = "bg-danger";
                                            elseif(strpos($actionText, "Sửa") !== false || strpos($actionText, "Duyệt") !== false) $badgeClass = "bg-warning text-dark";
                                            elseif(strpos($actionText, "Sao lưu") !== false || strpos($actionText, "Khôi phục") !== false) $badgeClass = "bg-purple text-white bg-dark";
                                            ?>
                                            <span class="badge <?php echo $badgeClass; ?>"><?php echo htmlspecialchars($actionText); ?></span>
                                        </td>
                                        <td>
                                            <span class="small text-dark"><?php echo htmlspecialchars($k["chitiet"]); ?></span>
                                        </td>
                                        <td>
                                            <code class="small text-secondary"><?php echo htmlspecialchars($k["ip"]); ?></code>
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