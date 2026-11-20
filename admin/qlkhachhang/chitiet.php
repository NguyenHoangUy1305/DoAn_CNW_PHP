<?php 
include("../inc/top.php"); 
$avatar_k = (!empty($kh["hinhanh"]) && file_exists("../../images/users/" . $kh["hinhanh"])) 
    ? "../../images/users/" . $kh["hinhanh"] 
    : "../../images/users/user.png";
?>

<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
    <div>
        <h3 class="fw-bold mb-1">Hồ sơ khách hàng 360 độ (Customer Profile)</h3>
        <p class="text-secondary small mb-0">Theo dõi lịch sử đơn hàng, tiến độ thanh toán trả góp & phân hạng tín dụng</p>
    </div>
    <div class="d-flex align-items-center gap-2">
        <?php if($is_admin): ?>
            <a href="index.php?action=toggle_blacklist&id=<?php echo $kh['id']; ?>" class="btn btn-sm <?php echo ($kh['is_blacklist'] == 1) ? 'btn-outline-success' : 'btn-outline-danger'; ?> rounded-pill px-3" onclick="return confirm('Bạn có chắc muốn thay đổi trạng thái Blacklist tín dụng của khách hàng này?')">
                <i class="align-middle me-1" data-feather="shield-alert"></i>
                <?php echo ($kh['is_blacklist'] == 1) ? 'Gỡ khỏi Blacklist' : 'Đưa vào Blacklist nợ xấu'; ?>
            </a>
        <?php endif; ?>
        <a href="index.php" class="btn btn-sm btn-light border rounded-pill px-3">
            <i class="align-middle me-1" data-feather="arrow-left"></i> Quay lại danh sách
        </a>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="p-3 bg-white rounded-4 border shadow-sm h-100">
            <span class="text-secondary small fw-medium d-block mb-1">Tổng chi tiêu tích lũy</span>
            <h4 class="fw-bold text-primary mb-0 font-monospace"><?php echo number_format($tong_chi_tieu); ?> đ</h4>
            <span class="text-success small fw-medium" style="font-size: 11px;">Giá trị vòng đời (LTV)</span>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="p-3 bg-white rounded-4 border shadow-sm h-100">
            <span class="text-secondary small fw-medium d-block mb-1">Tổng số đơn hàng</span>
            <h4 class="fw-bold text-dark mb-0 font-monospace"><?php echo count($ds_donhang); ?> đơn</h4>
            <span class="text-secondary small" style="font-size: 11px;">Bao gồm cả COD & VNPAY</span>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="p-3 bg-white rounded-4 border shadow-sm h-100">
            <span class="text-secondary small fw-medium d-block mb-1">Hợp đồng trả góp 0%</span>
            <h4 class="fw-bold text-danger mb-0 font-monospace"><?php echo count($ds_tragop); ?> hợp đồng</h4>
            <span class="text-secondary small" style="font-size: 11px;">Duyệt qua CCCD định danh</span>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="p-3 bg-white rounded-4 border shadow-sm h-100">
            <span class="text-secondary small fw-medium d-block mb-1">Xếp hạng tín dụng</span>
            <?php if(!empty($kh["is_blacklist"]) && $kh["is_blacklist"] == 1): ?>
                <h4 class="fw-bold text-danger mb-0">Hạng C (Nợ xấu)</h4>
                <span class="text-danger small fw-medium" style="font-size: 11px;">Nằm trong Blacklist</span>
            <?php else: ?>
                <h4 class="fw-bold text-success mb-0">Hạng A (Chuẩn - Tốt)</h4>
                <span class="text-success small fw-medium" style="font-size: 11px;">Lịch sử uy tín cao</span>
            <?php endif; ?>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm rounded-4 bg-white p-4 mb-4 text-center">
            <div class="mb-3">
                <span class="badge bg-dark text-white font-monospace px-3 py-1 rounded-pill mb-3">
                    MÃ KH: #KH-<?php echo str_pad($kh["id"], 5, "0", STR_PAD_LEFT); ?>
                </span>
                <div class="mx-auto border p-1 rounded-circle shadow-sm bg-light" style="width: 100px; height: 100px;">
                    <img src="<?php echo $avatar_k; ?>" class="rounded-circle w-100 h-100" style="object-fit: cover;" alt="Avatar">
                </div>
            </div>

            <h5 class="fw-bold text-dark mb-1"><?php echo htmlspecialchars($kh["hoten"]); ?></h5>
            <p class="text-secondary small mb-3"><?php echo htmlspecialchars($kh["email"]); ?></p>

            <div class="p-3 bg-light rounded-3 text-start small border">
                <div class="d-flex justify-content-between py-1 border-bottom">
                    <span class="text-muted">Số điện thoại:</span>
                    <strong class="text-dark font-monospace"><?php echo htmlspecialchars($kh["sodienthoai"]); ?></strong>
                </div>
                <div class="d-flex justify-content-between py-1 border-bottom">
                    <span class="text-muted">Số CCCD định danh:</span>
                    <strong class="text-dark font-monospace"><?php echo !empty($kh["cccd"]) ? htmlspecialchars($kh["cccd"]) : "Chưa cập nhật"; ?></strong>
                </div>
                <div class="d-flex justify-content-between py-1 border-bottom">
                    <span class="text-muted">Nhân viên phụ trách:</span>
                    <strong class="text-primary"><?php echo !empty($nhanvien_phutrach) ? htmlspecialchars($nhanvien_phutrach["hoten"]) : "Chưa chỉ định"; ?></strong>
                </div>
                <div class="d-flex justify-content-between py-1">
                    <span class="text-muted">Trạng thái tín dụng:</span>
                    <?php if(!empty($kh["is_blacklist"]) && $kh["is_blacklist"] == 1): ?>
                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle">Blacklist</span>
                    <?php else: ?>
                        <span class="badge bg-success-subtle text-success border border-success-subtle">Bình thường</span>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm rounded-4 bg-white p-4">
            <h6 class="fw-bold text-dark mb-3">Sổ địa chỉ nhận hàng:</h6>
            <?php 
            $list_dc = [];
            if(!empty($ds_diachi)){
                if(isset($ds_diachi["diachi"])){
                    $list_dc = [$ds_diachi];
                } elseif(is_array($ds_diachi)){
                    $list_dc = $ds_diachi;
                }
            }
            if(empty($list_dc)): ?>
                <p class="text-secondary small mb-0">Khách hàng chưa lưu sổ địa chỉ nào.</p>
            <?php else: ?>
                <div class="d-flex flex-column gap-2 small">
                    <?php foreach($list_dc as $dc): 
                        if(!is_array($dc) || empty($dc["diachi"])) continue;
                    ?>
                        <div class="p-2.5 rounded-3 border bg-light">
                            <div class="fw-semibold text-dark"><?php echo htmlspecialchars($dc["diachi"]); ?></div>
                            <?php if(!empty($dc["macdinh"]) && $dc["macdinh"] == 1): ?>
                                <span class="badge bg-primary-subtle text-primary mt-1" style="font-size: 10px;">Địa chỉ mặc định</span>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-4 bg-white p-4 mb-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold text-dark mb-0">Lịch sử đơn hàng đã đặt</h5>
                <span class="badge bg-light text-muted border"><?php echo count($ds_donhang); ?> đơn hàng</span>
            </div>

            <?php if(empty($ds_donhang)): ?>
                <div class="text-center py-4 text-muted small">
                    Khách hàng chưa có đơn hàng nào trong hệ thống.
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover table-sm align-middle mb-0 small">
                        <thead class="table-light">
                            <tr>
                                <th>Mã đơn</th>
                                <th>Ngày đặt</th>
                                <th>Phương thức</th>
                                <th class="text-end">Tổng tiền</th>
                                <th class="text-center">Trạng thái</th>
                                <th class="text-center">Chi tiết</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($ds_donhang as $dh_item): ?>
                                <tr>
                                    <td class="font-monospace fw-bold text-primary">#DH<?php echo str_pad($dh_item["id"], 6, "0", STR_PAD_LEFT); ?></td>
                                    <td><?php echo date("d/m/Y", strtotime($dh_item["ngay"])); ?></td>
                                    <td>
                                        <?php 
                                        if($dh_item["phuongthuctt"] == "VNPAY") echo '<span class="badge bg-info-subtle text-info border">VNPAY</span>';
                                        elseif($dh_item["phuongthuctt"] == "TRAGOP") echo '<span class="badge bg-warning-subtle text-warning-emphasis border">Trả góp 0%</span>';
                                        else echo '<span class="badge bg-light text-dark border">COD</span>';
                                        ?>
                                    </td>
                                    <td class="text-end fw-bold font-monospace"><?php echo number_format($dh_item["tongtien"]); ?> đ</td>
                                    <td class="text-center">
                                        <?php 
                                        switch($dh_item["trangthaitt"]){
                                            case 0: echo '<span class="badge bg-warning-subtle text-warning-emphasis">Chờ xác nhận</span>'; break;
                                            case 1: echo '<span class="badge bg-info-subtle text-info">Đang xử lý</span>'; break;
                                            case 2: echo '<span class="badge bg-primary-subtle text-primary">Đang giao</span>'; break;
                                            case 3: echo '<span class="badge bg-danger-subtle text-danger">Đã hủy</span>'; break;
                                            case 4: echo '<span class="badge bg-success-subtle text-success">Đã giao</span>'; break;
                                            default: echo '<span class="badge bg-light text-dark">Khác</span>'; break;
                                        }
                                        ?>
                                    </td>
                                    <td class="text-center">
                                        <a href="../qldonhang/index.php?action=chitiet&id=<?php echo $dh_item["id"]; ?>" class="btn btn-outline-secondary btn-sm rounded-pill px-2.5 py-0.5" title="Xem chi tiết đơn hàng">
                                            Xem
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>

        <div class="card border-0 shadow-sm rounded-4 bg-white p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold text-dark mb-0">Hợp đồng & Lịch trả góp 0%</h5>
                <span class="badge bg-light text-muted border"><?php echo count($ds_tragop); ?> hồ sơ</span>
            </div>

            <?php if(empty($ds_tragop)): ?>
                <div class="text-center py-4 text-muted small">
                    Khách hàng chưa có hợp đồng trả góp nào.
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover table-sm align-middle mb-0 small">
                        <thead class="table-light">
                            <tr>
                                <th>Mã HĐ</th>
                                <th>Đơn liên kết</th>
                                <th class="text-center">Kỳ hạn</th>
                                <th class="text-end">Góp / tháng</th>
                                <th class="text-end">Tổng nợ</th>
                                <th class="text-center">Trạng thái</th>
                                <th class="text-center">Thẩm định</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($ds_tragop as $tg_item): ?>
                                <tr>
                                    <td class="font-monospace fw-bold text-primary">#TG<?php echo str_pad($tg_item["id"], 6, "0", STR_PAD_LEFT); ?></td>
                                    <td><a href="../qldonhang/index.php?action=chitiet&id=<?php echo $tg_item["donhang_id"]; ?>" class="text-decoration-none font-monospace">#DH<?php echo str_pad($tg_item["donhang_id"], 6, "0", STR_PAD_LEFT); ?></a></td>
                                    <td class="text-center"><span class="badge bg-light text-dark border"><?php echo $tg_item["sothang"]; ?> tháng</span></td>
                                    <td class="text-end fw-bold font-monospace text-primary"><?php echo number_format($tg_item["tiengop_hangthang"]); ?> đ</td>
                                    <td class="text-end fw-bold font-monospace text-dark"><?php echo number_format($tg_item["tongtien"]); ?> đ</td>
                                    <td class="text-center">
                                        <?php 
                                        switch($tg_item["trangthai"]){
                                            case 0: echo '<span class="badge bg-warning-subtle text-warning-emphasis">Chờ duyệt</span>'; break;
                                            case 1: echo '<span class="badge bg-primary-subtle text-primary">Đang trả góp</span>'; break;
                                            case 2: echo '<span class="badge bg-success-subtle text-success">Đã tất toán</span>'; break;
                                            case 3: echo '<span class="badge bg-danger-subtle text-danger">Từ chối</span>'; break;
                                            default: echo '<span class="badge bg-light text-dark">Khác</span>'; break;
                                        }
                                        ?>
                                    </td>
                                    <td class="text-center">
                                        <a href="../qltragop/index.php?action=chitiet&id=<?php echo $tg_item["id"]; ?>" class="btn btn-outline-primary btn-sm rounded-pill px-2.5 py-0.5">
                                            Hồ sơ
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php 
include("../inc/bottom.php"); 
?>
