<?php 
include("../inc/top.php"); 
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-1">Chi tiết hồ sơ trả góp #TG-<?php echo $hoso["id"]; ?></h3>
        <p class="text-secondary small mb-0">Đơn hàng liên kết: <a href="../qldonhang/index.php?action=chitiet&id=<?php echo $hoso["donhang_id"]; ?>" class="text-primary fw-semibold">#DH<?php echo $hoso["donhang_id"]; ?></a> &bull; Đặt ngày <?php echo date("d/m/Y H:i", strtotime($hoso["ngaydathang"])); ?></p>
    </div>
    <a href="index.php" class="btn btn-light border rounded-pill px-3">
        <i class="align-middle me-1" data-feather="arrow-left"></i> Quay lại danh sách
    </a>
</div>

<?php if(!$is_senior): ?>
    <div class="alert alert-warning border-warning shadow-sm rounded-4 p-3 mb-4 d-flex align-items-center">
        <div class="me-3"><i data-feather="shield-off" class="text-warning" style="width: 32px; height: 32px;"></i></div>
        <div>
            <h6 class="fw-bold mb-1 text-warning-emphasis">Cán bộ Nhân viên mới (&lt; 1 năm): Giới hạn quyền Thao tác</h6>
            <p class="mb-0 small text-dark">
                Bạn chỉ được cấp quyền tra cứu hồ sơ. Các nút Duyệt hồ sơ, Thu tiền kỳ và Chế tài công nợ đã được khóa tự động để bảo vệ an toàn tín dụng doanh nghiệp.
            </p>
        </div>
    </div>
<?php endif; ?>

<div class="row g-4 mb-4">
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm rounded-4 bg-white h-100 p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold text-dark mb-0">Hồ sơ thẩm định CCCD</h5>
                <?php 
                switch($hoso["trangthai"]){
                    case 0:
                        echo '<span class="badge bg-warning text-dark px-3 py-1 rounded-pill">Chờ duyệt CCCD</span>';
                        break;
                    case 1:
                        echo '<span class="badge bg-primary px-3 py-1 rounded-pill">Đang trả góp</span>';
                        break;
                    case 2:
                        echo '<span class="badge bg-success px-3 py-1 rounded-pill">Đã tất toán</span>';
                        break;
                    case 3:
                        echo '<span class="badge bg-secondary px-3 py-1 rounded-pill">Bị từ chối</span>';
                        break;
                    case 4:
                        echo '<span class="badge bg-danger px-3 py-1 rounded-pill">Nợ xấu (Blacklist)</span>';
                        break;
                }
                ?>
            </div>

            <div class="border-top pt-3 small">
                <div class="d-flex justify-content-between py-2 border-bottom">
                    <span class="text-muted">Họ tên trên CCCD:</span>
                    <span class="fw-bold text-dark"><?php echo htmlspecialchars($hoso["hoten"]); ?></span>
                </div>
                <div class="d-flex justify-content-between py-2 border-bottom">
                    <span class="text-muted">Số CCCD (12 số):</span>
                    <span class="font-monospace fw-bold text-primary"><?php echo $hoso["cccd"]; ?></span>
                </div>
                <div class="d-flex justify-content-between py-2 border-bottom">
                    <span class="text-muted">Ngày sinh:</span>
                    <span class="fw-semibold text-dark"><?php echo !empty($hoso["ngaysinh"]) ? date("d/m/Y", strtotime($hoso["ngaysinh"])) : 'Chưa cập nhật'; ?></span>
                </div>
                <div class="d-flex justify-content-between py-2 border-bottom">
                    <span class="text-muted">Nghề nghiệp:</span>
                    <span class="fw-semibold text-dark"><?php echo htmlspecialchars($hoso["nghenghiep"] ?: 'Tự do'); ?></span>
                </div>
                <div class="d-flex justify-content-between py-2 border-bottom">
                    <span class="text-muted">Thu nhập tháng:</span>
                    <span class="fw-semibold text-dark"><?php echo htmlspecialchars($hoso["thunhap"] ?: 'Chưa rõ'); ?></span>
                </div>
                <div class="d-flex justify-content-between py-2 border-bottom">
                    <span class="text-muted">SĐT bảo lãnh:</span>
                    <span class="fw-bold text-danger"><?php echo htmlspecialchars($hoso["sodt_nguoithan"] ?: 'Chưa có'); ?></span>
                </div>
                <div class="d-flex justify-content-between py-2">
                    <span class="text-muted">Email liên hệ:</span>
                    <span class="fw-semibold text-dark"><?php echo $hoso["email"]; ?></span>
                </div>
            </div>

            <h6 class="fw-bold text-dark mt-3 mb-2 small">Ảnh chụp CCCD 2 mặt:</h6>
            <div class="row g-2">
                <div class="col-6">
                    <div class="p-2 border rounded-3 text-center bg-light">
                        <small class="text-muted d-block mb-1">Mặt trước</small>
                        <a href="../../images/cccd/<?php echo $hoso["anh_cccd_truoc"]; ?>" target="_blank">
                            <img src="../../images/cccd/<?php echo $hoso["anh_cccd_truoc"]; ?>" class="img-fluid rounded border shadow-sm" style="max-height: 120px; object-fit: cover;" onerror="this.src='../../images/products/udm-se.png'">
                        </a>
                    </div>
                </div>
                <div class="col-6">
                    <div class="p-2 border rounded-3 text-center bg-light">
                        <small class="text-muted d-block mb-1">Mặt sau</small>
                        <a href="../../images/cccd/<?php echo $hoso["anh_cccd_sau"]; ?>" target="_blank">
                            <img src="../../images/cccd/<?php echo $hoso["anh_cccd_sau"]; ?>" class="img-fluid rounded border shadow-sm" style="max-height: 120px; object-fit: cover;" onerror="this.src='../../images/products/udm-se.png'">
                        </a>
                    </div>
                </div>
            </div>

            <div class="mt-4 pt-3 border-top">
                <?php if($hoso["trangthai"] == 0): ?>
                    <?php if($_SESSION["nguoidung"]["loai"] == 1): ?>
                        <div class="alert alert-secondary py-2 small mb-0 rounded-3 border">
                            <i class="align-middle me-1" data-feather="shield"></i>
                            Chế độ giám sát: Quản trị viên không can thiệp thẩm định trả góp. Quyền phê duyệt thuộc thẩm quyền Cán bộ Nhân viên thâm niên.
                        </div>
                    <?php elseif($is_senior): ?>
                        <div class="d-flex gap-2">
                            <a href="index.php?action=duyet&id=<?php echo $hoso["id"]; ?>" class="btn btn-success flex-grow-1 rounded-pill fw-semibold" onclick="return confirm('Xác nhận thông tin CCCD hợp lệ và phê duyệt hợp đồng trả góp này?');">
                                <i class="align-middle me-1" data-feather="check-circle"></i> Duyệt hồ sơ trả góp
                            </a>
                            <a href="index.php?action=tuchoi&id=<?php echo $hoso["id"]; ?>" class="btn btn-outline-danger rounded-pill fw-semibold" onclick="return confirm('Xác nhận từ chối hồ sơ trả góp này?');">
                                Từ chối
                            </a>
                        </div>
                    <?php else: ?>
                        <button class="btn btn-secondary w-100 rounded-pill disabled" disabled>
                            <i class="align-middle me-1" data-feather="lock"></i> Yêu cầu Thâm niên &gt; 1 năm để duyệt hồ sơ
                        </button>
                    <?php endif; ?>
                <?php endif; ?>

                <?php if($hoso["is_blacklist"] == 1 || $hoso["trangthai"] == 4): ?>
                    <div class="alert alert-danger p-3 rounded-3 small mb-2 border-danger">
                        <strong>CẢNH BÁO TÍN DỤNG:</strong> Khách hàng này đã bị đưa vào DANH SÁCH ĐEN (Blacklist) do nợ xấu quá hạn! Toàn bộ quyền mua hàng trả góp đã bị khóa.
                    </div>
                    <?php if($is_senior): ?>
                        <a href="index.php?action=goblacklist&khid=<?php echo $hoso["khachhang_id"]; ?>&tg_id=<?php echo $hoso["id"]; ?>" class="btn btn-outline-warning w-100 rounded-pill fw-semibold" onclick="return confirm('Khách hàng đã thanh toán xong nợ xấu? Xác nhận gỡ Blacklist và khôi phục quyền mua hàng?');">
                            <i class="align-middle me-1" data-feather="unlock"></i> Gỡ Blacklist cho khách hàng
                        </a>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <?php if($hoso["trangthai"] == 0): ?>
            <div class="card border-0 shadow-sm rounded-4 bg-white h-100 p-4">
                <div class="text-center py-5">
                    <div class="p-3 bg-warning-subtle text-warning-emphasis rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 72px; height: 72px;">
                        <i data-feather="clock" style="width: 36px; height: 36px;"></i>
                    </div>
                    <h5 class="fw-bold text-dark mb-2">Hồ sơ đang chờ duyệt thẩm định CCCD</h5>
                    <p class="text-secondary small mx-auto mb-4" style="max-width: 480px;">
                        Theo chuẩn nghiệp vụ tín dụng doanh nghiệp, <strong>Lịch thanh toán từng kỳ</strong>, <strong>Chức năng thu ngân</strong> và <strong>Công cụ gửi nhắc nợ</strong> được ẩn hoàn toàn để đảm bảo tính logic và tránh spam khách hàng trước khi đơn được phê duyệt.
                    </p>
                    
                    <div class="p-3 bg-light rounded-3 border text-start mx-auto mb-4" style="max-width: 500px;">
                        <h6 class="fw-bold text-dark small text-uppercase mb-2" style="font-size: 11px; letter-spacing: 0.05em;">Thông số hợp đồng dự kiến (Kích hoạt sau khi duyệt):</h6>
                        <div class="d-flex justify-content-between py-1 small border-bottom">
                            <span class="text-muted">Tổng giá trị đơn hàng trả góp:</span>
                            <strong class="font-monospace text-dark"><?php echo number_format($hoso["tongtien"]); ?> đ</strong>
                        </div>
                        <div class="d-flex justify-content-between py-1 small border-bottom">
                            <span class="text-muted">Kỳ hạn vay 0% lãi suất:</span>
                            <strong class="text-primary"><?php echo $hoso["sothang"]; ?> tháng</strong>
                        </div>
                        <div class="d-flex justify-content-between py-1 small border-bottom">
                            <span class="text-muted">Dự kiến tiền góp định kỳ mỗi tháng:</span>
                            <strong class="font-monospace text-danger"><?php echo number_format($hoso["tiengop_hangthang"]); ?> đ/tháng</strong>
                        </div>
                        <div class="d-flex justify-content-between py-1 small">
                            <span class="text-muted">Trạng thái kích hoạt lịch trả góp:</span>
                            <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle">Tạm khóa &bull; Chờ duyệt CCCD</span>
                        </div>
                    </div>

                    <div class="small text-muted">
                        <i class="align-middle me-1 text-primary" data-feather="info"></i>
                        Vui lòng đối chiếu kỹ ảnh CCCD 2 mặt bên trái. Khi bấm <strong>"Duyệt hồ sơ trả góp"</strong>, lịch thanh toán và các tính năng thu tiền sẽ được mở khóa tức thì.
                    </div>
                </div>
            </div>
        <?php elseif($hoso["trangthai"] == 3): ?>
            <div class="card border-0 shadow-sm rounded-4 bg-white h-100 p-4">
                <div class="text-center py-5">
                    <div class="p-3 bg-danger-subtle text-danger rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 72px; height: 72px;">
                        <i data-feather="x-circle" style="width: 36px; height: 36px;"></i>
                    </div>
                    <h5 class="fw-bold text-dark mb-2">Hồ sơ đã bị từ chối thẩm định</h5>
                    <p class="text-secondary small mx-auto mb-0" style="max-width: 480px;">
                        Hồ sơ trả góp này không đáp ứng tiêu chuẩn thẩm định tín dụng hoặc thông tin CCCD không hợp lệ. Đơn hàng liên kết đã được hủy và hoàn trả tồn kho thiết bị. Toàn bộ lịch thanh toán và chức năng nhắc nợ đã bị vô hiệu hóa hoàn toàn.
                    </p>
                </div>
            </div>
        <?php else: ?>
            <?php 
            $has_due = false;
            $tong_chua_dong = 0;
            foreach($ds_ky as $k_item){
                if($k_item["trangthai"] == 0){
                    $tong_chua_dong++;
                    if(strtotime($k_item["ngay_denhan"]) <= strtotime("+3 days")){
                        $has_due = true;
                    }
                }
            }
            ?>
            <div class="card border-0 shadow-sm rounded-4 bg-white h-100 p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h5 class="fw-bold text-dark mb-1">Lịch thanh toán từng kỳ (<?php echo $hoso["sothang"]; ?> tháng)</h5>
                        <small class="text-secondary">Định kỳ mỗi tháng: <strong class="text-danger"><?php echo number_format($hoso["tiengop_hangthang"]); ?> đ/tháng</strong> &bull; Tổng nợ: <strong class="text-dark"><?php echo number_format($hoso["tongtien"]); ?> đ</strong></small>
                    </div>

                    <div class="d-flex align-items-center gap-2">
                        <?php if($hoso["trangthai"] == 2): ?>
                            <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-1.5 fw-semibold">
                                <i class="align-middle me-1" data-feather="check-circle" style="width: 13px; height: 13px;"></i> Hợp đồng đã tất toán 100%
                            </span>
                        <?php else: ?>
                            <span class="badge <?php echo ($hoso["so_lan_nhac"] >= 3) ? 'bg-danger' : 'bg-warning text-dark'; ?> px-2 py-1">
                                Đã nhắc nợ: <?php echo $hoso["so_lan_nhac"]; ?> / 3 lần
                            </span>
                            <?php if($is_senior): ?>
                                <?php if($has_due): ?>
                                    <a href="index.php?action=nhacno&id=<?php echo $hoso["id"]; ?>" class="btn btn-outline-danger btn-sm rounded-pill fw-semibold" onclick="return confirm('Xác nhận gửi thông báo nhắc nợ (Lần <?php echo $hoso["so_lan_nhac"] + 1; ?>) đến email khách hàng?');">
                                        <i class="align-middle me-1" data-feather="bell"></i> Gửi nhắc nợ
                                    </a>
                                <?php else: ?>
                                    <span class="badge bg-light text-secondary border px-2.5 py-1.5" title="Khách hàng chưa có kỳ trả góp nào đến hạn hoặc trễ hạn. Chức năng nhắc nợ được tạm ẩn để tránh làm phiền khách.">
                                        <i class="align-middle me-1" data-feather="check" style="width: 12px; height: 12px;"></i> Đúng hạn (Tránh spam)
                                    </span>
                                <?php endif; ?>
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="table-responsive mt-3">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th scope="col" class="ps-3">Kỳ thanh toán</th>
                                <th scope="col" class="text-end">Số tiền</th>
                                <th scope="col" class="text-center">Hạn nộp</th>
                                <th scope="col" class="text-center">Ngày đóng</th>
                                <th scope="col" class="text-center">Trạng thái</th>
                                <th scope="col" class="text-center pe-3">Thu tiền</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($ds_ky as $ky): ?>
                                <tr>
                                    <td class="ps-3 fw-bold text-dark">
                                        Kỳ <?php echo $ky["ky_thu"]; ?> / <?php echo $hoso["sothang"]; ?>
                                    </td>
                                    <td class="text-end fw-bold text-primary">
                                        <?php echo number_format($ky["sotien"]); ?> đ
                                    </td>
                                    <td class="text-center">
                                        <span class="text-muted small"><?php echo date("d/m/Y", strtotime($ky["ngay_denhan"])); ?></span>
                                    </td>
                                    <td class="text-center">
                                        <?php echo !empty($ky["ngay_thanhtoan"]) ? date("d/m/Y H:i", strtotime($ky["ngay_thanhtoan"])) : '<span class="text-muted small">-</span>'; ?>
                                    </td>
                                    <td class="text-center">
                                        <?php if($ky["trangthai"] == 1): ?>
                                            <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1">Đã đóng</span>
                                        <?php else: ?>
                                            <?php if(strtotime($ky["ngay_denhan"]) < time()): ?>
                                                <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1">Quá hạn nộp</span>
                                            <?php else: ?>
                                                <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle px-2 py-1">Chưa đóng</span>
                                            <?php endif; ?>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center pe-3">
                                        <?php if($ky["trangthai"] == 0): ?>
                                            <?php if($is_senior): ?>
                                                <a href="index.php?action=dongky&ky_id=<?php echo $ky["id"]; ?>&tg_id=<?php echo $hoso["id"]; ?>" class="btn btn-outline-success btn-sm rounded-pill" onclick="return confirm('Xác nhận thu ngân đã nhận đủ tiền cho Kỳ <?php echo $ky["ky_thu"]; ?>?');">
                                                    Thu tiền
                                                </a>
                                            <?php else: ?>
                                                <button class="btn btn-outline-secondary btn-sm rounded-pill disabled" disabled title="Yêu cầu thâm niên > 1 năm">
                                                    <i class="align-middle" data-feather="lock"></i>
                                                </button>
                                            <?php endif; ?>
                                        <?php else: ?>
                                            <i class="align-middle text-success" data-feather="check"></i>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <div class="alert alert-light border rounded-3 p-3 mt-4 small text-secondary">
                    <i class="align-middle text-info me-1" data-feather="info"></i>
                    <strong>Cơ chế chế tài công nợ:</strong> Khi khách trễ hạn, bấm nút <em>"Gửi nhắc nợ"</em> để gửi email cảnh báo. Nếu nhân viên nhắc đến <strong>Lần 3</strong>, hệ thống sẽ tự động chuyển hồ sơ sang <strong>Nợ xấu (Blacklist)</strong> và khóa vĩnh viễn quyền mua hàng của khách hàng này.
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php 
include("../inc/bottom.php"); 
?>