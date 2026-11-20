<?php
include("inc/top.php");
?>

<div class="container-xl px-3 px-lg-4 py-4">
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item"><a href="index.php" class="text-decoration-none text-secondary">Cửa hàng</a></li>
            <li class="breadcrumb-item"><a href="index.php?action=hoso" class="text-decoration-none text-secondary">Tài khoản</a></li>
            <li class="breadcrumb-item active text-dark fw-semibold" aria-current="page">Hợp đồng trả góp 0%</li>
        </ol>
    </nav>

    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-4">
        <div>
            <h2 class="fw-bold text-dark mb-1" style="letter-spacing: -0.03em;">Hợp đồng & Lịch trả góp 0%</h2>
            <p class="text-secondary small mb-0">Theo dõi tiến độ duyệt hồ sơ CCCD, tra cứu hạn thanh toán từng kỳ và quét mã VietQR 24/7.</p>
        </div>
        <div class="d-flex align-items-center gap-2">
            <a href="index.php?action=thongtin" class="btn btn-sm btn-outline-dark rounded-pill px-3 fw-medium">
                Xem đơn hàng của tôi &rarr;
            </a>
        </div>
    </div>

    <?php if(isset($_SESSION["login_notice"])): ?>
        <div class="alert alert-success alert-dismissible fade show rounded-3 small border-0 shadow-sm d-flex align-items-center gap-2 mb-4" role="alert">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M20 6 9 17l-5-5"/></svg>
            <div class="flex-grow-1 fw-medium"><?php echo $_SESSION["login_notice"]; unset($_SESSION["login_notice"]); ?></div>
            <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if(empty($dstragop)): ?>
        <div class="card border-0 shadow-sm rounded-4 text-center p-5 bg-white mb-5">
            <div class="p-4 mx-auto mb-3 bg-light rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#64748b" stroke-width="1.8"><rect width="20" height="14" x="2" y="5" rx="2"/><line x1="2" x2="22" y1="10" y2="10"/></svg>
            </div>
            <h5 class="fw-bold text-dark mb-2">Quý khách chưa có hợp đồng trả góp nào</h5>
            <p class="text-secondary small mx-auto mb-4" style="max-width: 480px;">
                UI Store hỗ trợ chính sách trả góp 0% lãi suất với thủ tục duyệt CCCD trong 15 phút cho toàn bộ thiết bị mạng doanh nghiệp UniFi, Cisco, MikroTik, Aruba.
            </p>
            <div class="d-flex justify-content-center gap-2">
                <a href="index.php" class="btn btn-dark rounded-pill px-4 py-2 fw-semibold btn-sm">
                    Khám phá kho thiết bị trả góp 0% &rarr;
                </a>
            </div>
        </div>
    <?php else: ?>
        <?php 
        $tong_du_no = 0;
        $tong_ky_chua_dong = 0;
        $tong_ky_da_dong = 0;
        $max_late_days = 0;
        $tong_phiphat = 0;
        $earliest_unpaid_ky_thu = 999999;
        $unpaid_ids = [];
        $unpaid_subtitles = [];
        $now_time = time();

        if(!empty($ds_ky)){
            foreach($ds_ky as $k){
                if($k["trangthai"] == 0){
                    $tong_du_no += $k["sotien"];
                    $tong_ky_chua_dong++;
                    $unpaid_ids[] = $k["id"];
                    $unpaid_subtitles[] = "Kỳ " . $k["ky_thu"];
                    if($k["ky_thu"] < $earliest_unpaid_ky_thu){
                        $earliest_unpaid_ky_thu = $k["ky_thu"];
                    }
                    $due_time = strtotime($k["ngay_denhan"]);
                    $diff = floor(($now_time - $due_time) / 86400);
                    if($diff > 0 && $diff > $max_late_days){
                        $max_late_days = $diff;
                    }
                    if($diff > 3){
                        $fine = ($diff > 10) ? 100000 : 50000;
                        $tong_phiphat += $fine;
                    }
                } else {
                    $tong_ky_da_dong++;
                }
            }
        }
        $is_tat_toan = ($hs_hientai && ($hs_hientai["trangthai"] == 3 || ($tong_ky_chua_dong == 0 && count($ds_ky) > 0)));
        if($is_tat_toan){
            $tong_du_no = 0;
            $tong_phiphat = 0;
            $max_late_days = 0;
        }
        ?>

        <div class="row g-3 mb-4">
            <div class="col-6 col-lg-3">
                <div class="p-3 bg-white rounded-4 border shadow-sm h-100">
                    <span class="text-secondary small fw-medium d-block mb-1">Tổng hợp đồng</span>
                    <h4 class="fw-bold text-dark mb-0 font-monospace"><?php echo count($dstragop); ?></h4>
                    <span class="text-success small fw-semibold" style="font-size: 11px;">Chính sách 0% lãi suất</span>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="p-3 bg-white rounded-4 border shadow-sm h-100">
                    <span class="text-secondary small fw-medium d-block mb-1">Dư nợ hợp đồng này</span>
                    <h4 class="fw-bold text-danger mb-0 font-monospace"><?php echo number_format($tong_du_no + $tong_phiphat); ?> đ</h4>
                    <span class="text-muted small" style="font-size: 11px;">Còn <?php echo $tong_ky_chua_dong; ?> kỳ thanh toán</span>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="p-3 bg-white rounded-4 border shadow-sm h-100">
                    <span class="text-secondary small fw-medium d-block mb-1">Tiến độ thanh toán</span>
                    <h4 class="fw-bold text-primary mb-0 font-monospace"><?php echo $tong_ky_da_dong; ?> / <?php echo count($ds_ky); ?> kỳ</h4>
                    <span class="text-secondary small" style="font-size: 11px;">Hoàn thành kỳ theo tháng</span>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="p-3 bg-white rounded-4 border shadow-sm h-100">
                    <span class="text-secondary small fw-medium d-block mb-1">Xếp hạng tín dụng</span>
                    <?php if($max_late_days == 0): ?>
                        <h4 class="fw-bold text-success mb-0">Hạng A (Chuẩn - Tốt)</h4>
                        <span class="text-success small fw-medium" style="font-size: 11px;">Lịch sử thanh toán uy tín</span>
                    <?php elseif($max_late_days < 30): ?>
                        <h4 class="fw-bold text-warning mb-0">Hạng B (Cần chú ý)</h4>
                        <span class="text-warning small fw-medium" style="font-size: 11px;">Trễ tối đa <?php echo $max_late_days; ?> ngày</span>
                    <?php else: ?>
                        <h4 class="fw-bold text-danger mb-0">Hạng C (Nợ xấu)</h4>
                        <span class="text-danger small fw-medium" style="font-size: 11px;">Quá hạn <?php echo $max_late_days; ?> ngày</span>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="row g-4 mb-5">
            <div class="col-12 col-lg-4">
                <div class="card border-0 shadow-sm rounded-4 bg-white overflow-hidden">
                    <div class="p-3 border-bottom bg-light">
                        <span class="small fw-bold text-uppercase text-secondary" style="letter-spacing: 0.05em; font-size: 11px;">
                            Danh sách hợp đồng trả góp
                        </span>
                    </div>
                    <div class="p-2">
                        <?php foreach($dstragop as $tg_item): ?>
                            <?php 
                            $is_active = ($hs_hientai && $hs_hientai["id"] == $tg_item["id"]); 
                            ?>
                            <a href="index.php?action=tragop&id=<?php echo $tg_item['id']; ?>" class="d-block p-3 rounded-3 text-decoration-none mb-2 border transition-all <?php echo $is_active ? 'bg-light border-primary' : 'bg-white border-light-subtle'; ?>">
                                <div class="d-flex align-items-center justify-content-between mb-1">
                                    <span class="fw-bold font-monospace text-dark">#TG<?php echo str_pad($tg_item['id'], 6, "0", STR_PAD_LEFT); ?></span>
                                    <?php 
                                    if($tg_item["trangthai"] == 0) {
                                        echo '<span class="badge bg-warning-subtle text-warning-emphasis rounded-pill" style="font-size: 11px;">Chờ duyệt</span>';
                                    } elseif($tg_item["trangthai"] == 1) {
                                        echo '<span class="badge bg-primary-subtle text-primary rounded-pill" style="font-size: 11px;">Đang trả nợ</span>';
                                    } elseif($tg_item["trangthai"] == 2) {
                                        echo '<span class="badge bg-danger-subtle text-danger rounded-pill" style="font-size: 11px;">Từ chối</span>';
                                    } else {
                                        echo '<span class="badge bg-success-subtle text-success rounded-pill" style="font-size: 11px;">Đã tất toán</span>';
                                    }
                                    ?>
                                </div>
                                <div class="d-flex align-items-center justify-content-between text-secondary small">
                                    <span>Đơn hàng: #DH<?php echo str_pad($tg_item['donhang_id'], 6, "0", STR_PAD_LEFT); ?></span>
                                    <strong class="text-dark font-monospace"><?php echo number_format($tg_item['tongtien']); ?> đ</strong>
                                </div>
                                <div class="d-flex align-items-center justify-content-between text-secondary mt-1" style="font-size: 11px;">
                                    <span>Kỳ hạn: <?php echo $tg_item['sothang']; ?> tháng</span>
                                    <span>Ngày tạo: <?php echo date("d/m/Y", strtotime($tg_item['ngaybatdau'])); ?></span>
                                </div>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <div class="col-12 col-lg-8">
                <?php if($hs_hientai): ?>
                    <div class="card border-0 shadow-sm rounded-4 bg-white p-4 mb-4">
                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 pb-3 mb-3 border-bottom">
                            <div>
                                <span class="badge bg-dark font-monospace rounded-pill me-2">HỢP ĐỒNG #TG<?php echo str_pad($hs_hientai['id'], 6, "0", STR_PAD_LEFT); ?></span>
                                <span class="small text-secondary">Liên kết đơn hàng #DH<?php echo str_pad($hs_hientai['donhang_id'], 6, "0", STR_PAD_LEFT); ?></span>
                            </div>
                            <div>
                                <?php 
                                if($hs_hientai["trangthai"] == 0) {
                                    echo '<span class="badge bg-warning text-dark px-3 py-1.5 rounded-pill fw-semibold">Đang thẩm định hồ sơ</span>';
                                } elseif($hs_hientai["trangthai"] == 1) {
                                    if($is_tat_toan){
                                        echo '<span class="badge bg-success px-3 py-1.5 rounded-pill fw-semibold">Đã hoàn tất tất toán</span>';
                                    } else {
                                        echo '<span class="badge bg-primary px-3 py-1.5 rounded-pill fw-semibold">Hợp đồng đang có hiệu lực</span>';
                                    }
                                } elseif($hs_hientai["trangthai"] == 2) {
                                    echo '<span class="badge bg-danger px-3 py-1.5 rounded-pill fw-semibold">Hồ sơ bị từ chối</span>';
                                } else {
                                    echo '<span class="badge bg-success px-3 py-1.5 rounded-pill fw-semibold">Đã hoàn tất tất toán</span>';
                                }
                                ?>
                            </div>
                        </div>

                        <?php if($is_tat_toan): ?>
                            <div class="card border-0 shadow-sm rounded-4 p-4 mb-4 text-white" style="background: linear-gradient(135deg, #059669 0%, #10b981 100%);">
                                <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="p-3 bg-white bg-opacity-25 rounded-circle d-inline-flex align-items-center justify-content-center flex-shrink-0" style="width: 50px; height: 50px;">
                                            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                                        </div>
                                        <div>
                                            <h5 class="fw-bold mb-1 text-white">Hợp đồng #TG<?php echo str_pad($hs_hientai['id'], 6, "0", STR_PAD_LEFT); ?> đã hoàn tất tất toán 100%</h5>
                                            <p class="mb-0 text-white-50 small">Toàn bộ nghĩa vụ tài chính đã được thanh toán đầy đủ. Mọi thông báo nhắc nợ và chế tài đã được khóa hoàn toàn. Điểm tín dụng của quý khách đạt hạng A tối ưu.</p>
                                        </div>
                                    </div>
                                    <div>
                                        <span class="badge bg-white text-success px-3 py-2 rounded-pill fw-bold font-monospace">ĐÃ TẤT TOÁN XONG</span>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>

                        <div class="row g-3 mb-4 small">
                            <div class="col-md-4">
                                <span class="text-secondary d-block">Người đứng tên hợp đồng:</span>
                                <strong class="text-dark"><?php echo htmlspecialchars($hs_hientai['hoten']); ?></strong>
                            </div>
                            <div class="col-md-4">
                                <span class="text-secondary d-block">Số CCCD định danh:</span>
                                <strong class="text-dark font-monospace"><?php echo htmlspecialchars($hs_hientai['cccd']); ?></strong>
                            </div>
                            <div class="col-md-4">
                                <span class="text-secondary d-block">Mức góp mỗi tháng:</span>
                                <strong class="text-primary font-monospace fs-6"><?php echo number_format($hs_hientai['tiengop_hangthang']); ?> đ</strong>
                            </div>
                        </div>

                        <?php if(!empty($mathang_tragop)): ?>
                            <div class="p-3 bg-light rounded-3 border mb-4">
                                <span class="small fw-bold text-dark text-uppercase d-block mb-2" style="font-size: 11px; letter-spacing: 0.04em;">
                                    Thiết bị trong hợp đồng trả góp
                                </span>
                                <div class="d-flex flex-column gap-2">
                                    <?php foreach($mathang_tragop as $mh_item): ?>
                                        <?php 
                                        $img = (!empty($mh_item["hinhanh"]) && file_exists("../" . $mh_item["hinhanh"])) 
                                            ? "../" . $mh_item["hinhanh"] 
                                            : "../images/products/router.png";
                                        ?>
                                        <div class="d-flex align-items-center justify-content-between gap-3 bg-white p-2.5 rounded-2 border">
                                            <div class="d-flex align-items-center gap-2.5">
                                                <img src="<?php echo $img; ?>" alt="<?php echo htmlspecialchars($mh_item['tenmathang']); ?>" class="rounded" style="width: 42px; height: 42px; object-fit: contain;">
                                                <div>
                                                    <div class="fw-semibold text-dark small"><?php echo htmlspecialchars($mh_item['tenmathang']); ?></div>
                                                    <div class="text-secondary" style="font-size: 11px;">Số lượng: <?php echo $mh_item['soluong']; ?> &bull; Đơn giá: <?php echo number_format($mh_item['dongia']); ?> đ</div>
                                                </div>
                                            </div>
                                            <strong class="text-dark font-monospace small"><?php echo number_format($mh_item['thanhtien']); ?> đ</strong>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php endif; ?>

                        <?php if($hs_hientai['trangthai'] == 0): ?>
                            <div class="card border-0 shadow-sm rounded-4 p-4 mb-4" style="background: linear-gradient(135deg, #fef3c7 0%, #fffbeb 100%); border: 1px solid #fde68a !important;">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="p-3 bg-warning text-dark rounded-circle d-inline-flex align-items-center justify-content-center flex-shrink-0" style="width: 48px; height: 48px;">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                                    </div>
                                    <div>
                                        <h6 class="fw-bold mb-1 text-dark">Hồ sơ trả góp đang trong quá trình xét duyệt CCCD</h6>
                                        <p class="mb-0 text-secondary small">Bộ phận thẩm định tài chính của UI Store đang tiến hành kiểm tra hồ sơ định danh CCCD của quý khách. Lịch thanh toán từng kỳ và các kênh đóng tiền trực tuyến VietQR / VNPAY sẽ tự động mở khóa ngay sau khi đơn được phê duyệt.</p>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>

                        <?php if($tong_ky_chua_dong >= 2 && $hs_hientai['trangthai'] == 1): ?>
                            <div class="card border border-warning-subtle bg-warning-subtle rounded-3 p-3 mb-3 shadow-sm">
                                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                                    <div>
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="badge bg-warning text-dark fw-bold">THANH TOÁN GỘP NHIỀU KỲ</span>
                                            <?php if($tong_phiphat > 0): ?>
                                                <span class="badge bg-danger text-white">Bao gồm <?php echo number_format($tong_phiphat); ?> đ phí phạt trễ hạn</span>
                                            <?php endif; ?>
                                        </div>
                                        <p class="text-dark small mb-0 mt-1">
                                            Quý khách có thể đóng một lần cho toàn bộ <strong><?php echo $tong_ky_chua_dong; ?> kỳ còn lại</strong> (<?php echo implode(", ", $unpaid_subtitles); ?>) để giải phóng nợ và nâng điểm tín dụng.
                                        </p>
                                    </div>
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="text-end">
                                            <span class="text-secondary small d-block">Tổng tiền gộp:</span>
                                            <strong class="text-danger fs-5 font-monospace"><?php echo number_format($tong_du_no + $tong_phiphat); ?> đ</strong>
                                        </div>
                                        <button type="button" class="btn btn-dark rounded-pill px-3 py-2 fw-semibold btn-sm shadow-sm" onclick="moThanhToanGop('<?php echo implode(',', $unpaid_ids); ?>', '<?php echo implode(' + ', $unpaid_subtitles); ?>', '<?php echo ($tong_du_no + $tong_phiphat); ?>', '<?php echo $hs_hientai['donhang_id']; ?>', '<?php echo $hs_hientai['id']; ?>', '<?php echo $tong_phiphat; ?>')">
                                            Gộp thanh toán <?php echo $tong_ky_chua_dong; ?> kỳ &rarr;
                                        </button>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>

                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <h6 class="fw-bold text-dark mb-0">Lịch thanh toán các kỳ (Kỳ hạn <?php echo $hs_hientai['sothang']; ?> tháng):</h6>
                            <span class="badge bg-warning text-dark font-monospace">LÃI SUẤT 0%</span>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-hover table-bordered bg-white align-middle mb-0 small">
                                <thead class="table-light">
                                    <tr>
                                        <th class="text-center" style="width: 70px;">Kỳ</th>
                                        <th class="text-end">Tiền gốc kỳ</th>
                                        <th class="text-end">Phí phạt trễ</th>
                                        <th class="text-center">Hạn nộp</th>
                                        <th class="text-center">Trạng thái kỳ</th>
                                        <th class="text-center" style="width: 190px;">Thao tác</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($ds_ky as $ky): ?>
                                        <?php 
                                        $due_time = strtotime($ky["ngay_denhan"]);
                                        $diff = floor(($now_time - $due_time) / 86400);
                                        $phi_phat_ky = 0;
                                        if($ky["trangthai"] == 0 && $diff > 3){
                                            $phi_phat_ky = ($diff > 10) ? 100000 : 50000;
                                        }
                                        $tong_ky_tien = $ky["sotien"] + $phi_phat_ky;
                                        $is_earliest = ($ky["ky_thu"] == $earliest_unpaid_ky_thu);
                                        ?>
                                        <tr>
                                            <td class="text-center fw-bold font-monospace">Kỳ <?php echo $ky["ky_thu"]; ?></td>
                                            <td class="text-end fw-bold text-primary font-monospace"><?php echo number_format($ky["sotien"]); ?> đ</td>
                                            <td class="text-end font-monospace">
                                                <?php if($phi_phat_ky > 0): ?>
                                                    <span class="text-danger fw-bold">+<?php echo number_format($phi_phat_ky); ?> đ</span>
                                                <?php else: ?>
                                                    <span class="text-muted">0 đ</span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="text-center"><?php echo date("d/m/Y", strtotime($ky["ngay_denhan"])); ?></td>
                                            <td class="text-center">
                                                <?php if($ky["trangthai"] == 1): ?>
                                                    <span class="badge bg-success-subtle text-success border border-success-subtle">Đã thanh toán</span>
                                                <?php elseif($diff > 3): ?>
                                                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle">Quá hạn <?php echo $diff; ?> ngày</span>
                                                <?php elseif($diff > 0): ?>
                                                    <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle">Trong ân hạn (Trễ <?php echo $diff; ?> ngày)</span>
                                                <?php elseif($diff == 0): ?>
                                                    <span class="badge bg-info-subtle text-info-emphasis border border-info-subtle">Đến hạn hôm nay</span>
                                                <?php else: ?>
                                                    <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle">Chờ thanh toán</span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="text-center">
                                                <?php if($hs_hientai['trangthai'] == 0): ?>
                                                    <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle py-1.5 px-2.5">
                                                        Chờ duyệt hồ sơ
                                                    </span>
                                                <?php elseif($ky["trangthai"] == 1): ?>
                                                    <span class="text-success small fw-semibold d-inline-flex align-items-center gap-1">
                                                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                                                        <span>Hoàn tất</span>
                                                    </span>
                                                <?php elseif($is_earliest): ?>
                                                    <button type="button" class="btn btn-primary btn-sm rounded-pill px-3 fw-semibold d-inline-flex align-items-center gap-1 shadow-sm" onclick="moThanhToanKy('<?php echo $ky['id']; ?>', '<?php echo $ky['ky_thu']; ?>', '<?php echo $tong_ky_tien; ?>', '<?php echo $hs_hientai['donhang_id']; ?>', '<?php echo $hs_hientai['id']; ?>', '<?php echo $phi_phat_ky; ?>')">
                                                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><rect width="20" height="14" x="2" y="5" rx="2"/><line x1="2" x2="22" y1="10" y2="10"/></svg>
                                                        <span>Thanh toán kỳ này</span>
                                                    </button>
                                                <?php else: ?>
                                                    <button type="button" class="btn btn-light border text-secondary btn-sm rounded-pill px-2.5 fw-medium disabled" title="Quy tắc FIFO: Cần hoàn tất Kỳ <?php echo $earliest_unpaid_ky_thu; ?> trước">
                                                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect width="18" height="11" x="3" y="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                                                        <span style="font-size: 11px;">Khóa (Đóng Kỳ <?php echo $earliest_unpaid_ky_thu; ?> trước)</span>
                                                    </button>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="card border-0 shadow-sm rounded-4 p-5 text-center bg-white">
                        <p class="text-secondary small mb-0">Vui lòng chọn một hợp đồng bên danh sách để xem chi tiết lịch thanh toán.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>
</div>

<div class="modal fade" id="modalThanhToanKy" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header border-bottom px-4 py-3 bg-light">
                <div>
                    <h5 class="fw-bold mb-0 text-dark">Thanh toán kỳ trả góp</h5>
                    <span class="small text-secondary" id="lblModalSubtitle">Kỳ thanh toán định kỳ</span>
                </div>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="d-flex align-items-center justify-content-between p-3 bg-light rounded-3 border mb-2">
                    <span class="text-secondary small">Số tiền cần thanh toán:</span>
                    <strong id="lblTongTienKy" class="text-danger fs-5 font-monospace">0 đ</strong>
                </div>
                <div id="boxPhiPhatModal" class="alert alert-danger py-2 px-3 small rounded-3 mb-3 d-none"></div>

                <ul class="nav nav-pills nav-fill mb-3 border rounded-3 p-1 bg-light" id="tabPaymentMethods">
                    <li class="nav-item">
                        <button class="nav-link active fw-semibold small py-2" id="tab-vietqr-btn" data-bs-toggle="pill" data-bs-target="#tab-vietqr" type="button">
                            Quét mã VietQR 24/7
                        </button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link fw-semibold small py-2" id="tab-vnpay-btn" data-bs-toggle="pill" data-bs-target="#tab-vnpay" type="button">
                            Cổng VNPAY (Sandbox)
                        </button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link fw-semibold small py-2" id="tab-cash-btn" data-bs-toggle="pill" data-bs-target="#tab-cash" type="button">
                            Tiền mặt tại quầy
                        </button>
                    </li>
                </ul>

                <div class="tab-content" id="tabPaymentContent">
                    <div class="tab-pane fade show active text-center" id="tab-vietqr">
                        <p class="text-secondary small mb-2">Mở app Ngân hàng (VCB, VietinBank, Techcombank, MB, ACB...) quét mã thanh toán 24/7</p>
                        <div class="p-2 border rounded-3 bg-light d-inline-block mx-auto mb-3">
                            <img id="imgVietQR" src="" class="img-fluid rounded" style="max-width: 240px;" alt="VietQR Napas247">
                        </div>
                        <div class="p-3 bg-light rounded-3 text-start small border mb-3">
                            <div class="d-flex justify-content-between mb-1">
                                <span class="text-muted">Ngân hàng thụ hưởng:</span>
                                <strong class="text-dark">VietinBank (Napas247)</strong>
                            </div>
                            <div class="d-flex justify-content-between mb-1">
                                <span class="text-muted">Số tài khoản:</span>
                                <strong class="font-monospace text-primary">113366668888</strong>
                            </div>
                            <div class="d-flex justify-content-between mb-1">
                                <span class="text-muted">Chủ tài khoản:</span>
                                <strong class="text-dark">UI STORE VIETNAM</strong>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span class="text-muted">Nội dung chuyển khoản:</span>
                                <strong id="lblQRNoiDung" class="font-monospace text-dark">DH KY</strong>
                            </div>
                        </div>
                        <form method="post" action="index.php">
                            <input type="hidden" name="action" value="khach_thanhtoanky">
                            <input type="hidden" name="phuongthuc" value="VIETQR">
                            <input type="hidden" name="redirect" value="tragop">
                            <input type="hidden" name="tg_id" id="inpVietQRTgId" value="0">
                            <input type="hidden" name="ky_id" id="inpVietQRKyId" value="0">
                            <input type="hidden" name="ky_ids_bulk" id="inpVietQRKyIdsBulk" value="">
                            <input type="hidden" name="phi_phat" id="inpVietQRPhiPhat" value="0">
                            <input type="hidden" name="dhid" id="inpVietQRDhId" value="0">
                            <button type="submit" class="btn btn-dark w-100 rounded-pill fw-semibold py-2">
                                Tôi đã chuyển khoản xong &rarr; Xác nhận hoàn tất
                            </button>
                        </form>
                    </div>

                    <div class="tab-pane fade" id="tab-vnpay">
                        <div class="p-3 border rounded-3 bg-white mb-3 text-center">
                            <div class="d-flex align-items-center justify-content-center gap-2 mb-2">
                                <span class="fs-4 fw-bold"><span style="color: #005baa;">VN</span><span style="color: #e31837;">PAY</span></span>
                                <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill small">Sandbox Test</span>
                            </div>
                            <p class="text-secondary small mb-3">Hỗ trợ thanh toán qua Thẻ ATM nội địa (NCB Test cấp sẵn), Thẻ quốc tế Visa/Mastercard hoặc VNPAY-QR.</p>
                            <div class="p-2.5 bg-light rounded-3 text-start small border mb-3 font-monospace">
                                <div>&bull; Ngân hàng thử nghiệm: <strong>NCB Bank</strong></div>
                                <div>&bull; Số thẻ ATM cấp sẵn: <strong>9704198526191432198</strong></div>
                                <div>&bull; Tên chủ thẻ: <strong>NGUYEN VAN A</strong> (07/15) - OTP: <strong>123456</strong></div>
                            </div>
                            <form method="post" action="index.php?action=vnpay_tragop_pay">
                                <input type="hidden" name="ky_id" id="inpVnpayKyId" value="0">
                                <input type="hidden" name="ky_ids_bulk" id="inpVnpayKyIdsBulk" value="">
                                <input type="hidden" name="ky_text" id="inpVnpayKyText" value="">
                                <input type="hidden" name="tg_id" id="inpVnpayTgId" value="0">
                                <input type="hidden" name="dh_id" id="inpVnpayDhId" value="0">
                                <input type="hidden" name="sotien" id="inpVnpaySoTien" value="0">
                                <input type="hidden" name="ky_thu" id="inpVnpayKyThu" value="0">
                                <button type="submit" class="btn btn-primary w-100 rounded-pill fw-semibold py-2.5 d-inline-flex align-items-center justify-content-center gap-2 shadow-sm" style="background-color: #005baa; border-color: #005baa;">
                                    <span>Chuyển tới cổng thanh toán VNPAY (Sandbox)</span>
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                                </button>
                            </form>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="tab-cash">
                        <div class="p-3 border rounded-3 bg-white mb-3">
                            <div class="d-flex align-items-start gap-3 mb-3">
                                <div class="p-2.5 bg-light rounded-3 text-dark flex-shrink-0">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect width="20" height="12" x="2" y="6" rx="2"/><circle cx="12" cy="12" r="2"/><path d="M6 12h.01M18 12h.01"/></svg>
                                </div>
                                <div>
                                    <h6 class="fw-bold text-dark mb-1">Nộp tiền mặt trực tiếp tại quầy thu ngân UI Store</h6>
                                    <p class="text-secondary small mb-0">Quý khách có thể đến trực tiếp Showroom để đóng tiền kỳ trả góp bằng tiền mặt và nhận phiếu thu dấu đỏ.</p>
                                </div>
                            </div>

                            <div class="p-3 bg-light rounded-3 small border mb-3">
                                <div class="mb-1.5"><span class="text-muted">Địa chỉ quầy giao dịch:</span> <strong>Tòa nhà UI Store Vietnam, 123 Nam Kỳ Khởi Nghĩa, Quận 1, TP.HCM</strong></div>
                                <div class="mb-1.5"><span class="text-muted">Giờ làm việc:</span> <strong>08:00 - 21:00 (Thứ 2 - Chủ Nhật, làm việc cả ngày lễ)</strong></div>
                                <div class="mb-1.5"><span class="text-muted">Hotline hỗ trợ:</span> <strong>1900-UI-UNIFI (Nhánh 2 - Bộ phận Tín dụng)</strong></div>
                                <div><span class="text-muted">Mã phiếu nộp tiền mặt:</span> <strong id="lblMaPhieuThu" class="font-monospace text-primary">PT-DH-K</strong></div>
                            </div>

                            <form method="post" action="index.php">
                                <input type="hidden" name="action" value="khach_thanhtoanky">
                                <input type="hidden" name="phuongthuc" value="TIENMAT">
                                <input type="hidden" name="redirect" value="tragop">
                                <input type="hidden" name="tg_id" id="inpCashTgId" value="0">
                                <input type="hidden" name="ky_id" id="inpCashKyId" value="0">
                                <input type="hidden" name="ky_ids_bulk" id="inpCashKyIdsBulk" value="">
                                <input type="hidden" name="phi_phat" id="inpCashPhiPhat" value="0">
                                <input type="hidden" name="dhid" id="inpCashDhId" value="0">
                                <button type="submit" class="btn btn-dark w-100 rounded-pill fw-semibold py-2">
                                    Xác nhận nộp tiền mặt tại quầy giao dịch
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function moThanhToanKy(kyId, kyThu, soTien, dhId, tgId, phiPhat) {
    if (!phiPhat) phiPhat = 0;
    document.getElementById("inpVietQRKyId").value = kyId;
    document.getElementById("inpVietQRKyIdsBulk").value = "";
    document.getElementById("inpVietQRPhiPhat").value = phiPhat;
    document.getElementById("inpVietQRDhId").value = dhId;
    document.getElementById("inpVietQRTgId").value = tgId;

    document.getElementById("inpVnpayKyId").value = kyId;
    document.getElementById("inpVnpayKyIdsBulk").value = "";
    document.getElementById("inpVnpayKyText").value = "Kỳ " + kyThu;
    document.getElementById("inpVnpayTgId").value = tgId;
    document.getElementById("inpVnpayDhId").value = dhId;
    document.getElementById("inpVnpaySoTien").value = soTien;
    document.getElementById("inpVnpayKyThu").value = kyThu;

    document.getElementById("inpCashKyId").value = kyId;
    document.getElementById("inpCashKyIdsBulk").value = "";
    document.getElementById("inpCashPhiPhat").value = phiPhat;
    document.getElementById("inpCashTgId").value = tgId;
    document.getElementById("inpCashDhId").value = dhId;

    var formattedMoney = Number(soTien).toLocaleString("vi-VN") + " đ";
    document.getElementById("lblTongTienKy").innerText = formattedMoney;
    document.getElementById("lblModalSubtitle").innerText = "Kỳ " + kyThu + " - Hợp đồng #TG" + String(tgId).padStart(6, '0') + " (Đơn hàng #DH" + String(dhId).padStart(6, '0') + ")";

    var boxPhiPhat = document.getElementById("boxPhiPhatModal");
    if (phiPhat > 0) {
        boxPhiPhat.innerText = "Số tiền này đã bao gồm " + Number(phiPhat).toLocaleString("vi-VN") + " đ phí phạt chậm trả.";
        boxPhiPhat.classList.remove("d-none");
    } else {
        boxPhiPhat.classList.add("d-none");
    }

    var noiDung = "DH" + dhId + " KY" + kyThu;
    document.getElementById("lblQRNoiDung").innerText = noiDung;
    document.getElementById("lblMaPhieuThu").innerText = "PT-DH" + String(dhId).padStart(6, '0') + "-K" + kyThu;

    var qrUrl = "https://img.vietqr.io/image/vietinbank-113366668888-compact2.png?amount=" + soTien + "&addInfo=" + encodeURIComponent(noiDung) + "&accountName=UI%20STORE%20VIETNAM";
    document.getElementById("imgVietQR").src = qrUrl;

    var myModal = new bootstrap.Modal(document.getElementById('modalThanhToanKy'));
    myModal.show();
}

function moThanhToanGop(kyIdsBulk, kyText, soTien, dhId, tgId, phiPhat) {
    if (!phiPhat) phiPhat = 0;
    document.getElementById("inpVietQRKyId").value = 0;
    document.getElementById("inpVietQRKyIdsBulk").value = kyIdsBulk;
    document.getElementById("inpVietQRPhiPhat").value = phiPhat;
    document.getElementById("inpVietQRDhId").value = dhId;
    document.getElementById("inpVietQRTgId").value = tgId;

    document.getElementById("inpVnpayKyId").value = 0;
    document.getElementById("inpVnpayKyIdsBulk").value = kyIdsBulk;
    document.getElementById("inpVnpayKyText").value = kyText;
    document.getElementById("inpVnpayTgId").value = tgId;
    document.getElementById("inpVnpayDhId").value = dhId;
    document.getElementById("inpVnpaySoTien").value = soTien;
    document.getElementById("inpVnpayKyThu").value = 0;

    document.getElementById("inpCashKyId").value = 0;
    document.getElementById("inpCashKyIdsBulk").value = kyIdsBulk;
    document.getElementById("inpCashPhiPhat").value = phiPhat;
    document.getElementById("inpCashTgId").value = tgId;
    document.getElementById("inpCashDhId").value = dhId;

    var formattedMoney = Number(soTien).toLocaleString("vi-VN") + " đ";
    document.getElementById("lblTongTienKy").innerText = formattedMoney;
    document.getElementById("lblModalSubtitle").innerText = "Thanh toán gộp (" + kyText + ") - Hợp đồng #TG" + String(tgId).padStart(6, '0');

    var boxPhiPhat = document.getElementById("boxPhiPhatModal");
    if (phiPhat > 0) {
        boxPhiPhat.innerText = "Tổng tiền đã bao gồm " + Number(phiPhat).toLocaleString("vi-VN") + " đ phí phạt chậm trả.";
        boxPhiPhat.classList.remove("d-none");
    } else {
        boxPhiPhat.classList.add("d-none");
    }

    var noiDung = "DH" + dhId + " GOP " + kyIdsBulk.replace(/,/g, "_");
    document.getElementById("lblQRNoiDung").innerText = noiDung;
    document.getElementById("lblMaPhieuThu").innerText = "PT-DH" + String(dhId).padStart(6, '0') + "-GOP";

    var qrUrl = "https://img.vietqr.io/image/vietinbank-113366668888-compact2.png?amount=" + soTien + "&addInfo=" + encodeURIComponent(noiDung) + "&accountName=UI%20STORE%20VIETNAM";
    document.getElementById("imgVietQR").src = qrUrl;

    var myModal = new bootstrap.Modal(document.getElementById('modalThanhToanKy'));
    myModal.show();
}
</script>

<?php 
include("inc/bottom.php"); 
?>
