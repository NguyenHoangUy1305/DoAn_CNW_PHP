<?php 
include("inc/top.php"); 
?>

<div class="row justify-content-center py-4">
    <div class="col-lg-9 text-center">
        <div class="p-4 p-md-5 bg-white border rounded-4 shadow-sm text-start">
            <div class="text-center mb-4">
                <div class="mb-3">
                    <svg width="56" height="56" viewBox="0 0 24 24" fill="none" stroke="#10b981" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                </div>
                <h3 class="fw-bold mt-2">Đặt Hàng & Kích Hoạt Thành Công!</h3>
                <p class="text-secondary">Cảm ơn quý khách <strong><?php echo $hoten; ?></strong>. Đơn hàng của bạn đã được ghi nhận vào hệ thống UI Store.</p>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <div class="p-3 bg-light rounded border text-center">
                        <small class="text-muted d-block">Mã đơn hàng</small>
                        <strong class="fs-5 text-dark">#DH<?php echo str_pad($donhang_id, 6, "0", STR_PAD_LEFT); ?></strong>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-3 bg-light rounded border text-center">
                        <small class="text-muted d-block">Tổng thanh toán</small>
                        <strong class="fs-5 text-danger"><?php echo number_format($tongtien); ?> đ</strong>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-3 bg-light rounded border text-center">
                        <small class="text-muted d-block">Phương thức</small>
                        <strong class="fs-5 text-primary">
                            <?php 
                            if($phuongthuctt == "VNPAY") echo "Cổng VNPAY";
                            elseif($phuongthuctt == "TRAGOP") echo "Trả góp " . $tragop_kyhan . " tháng";
                            else echo "COD & VietQR";
                            ?>
                        </strong>
                    </div>
                </div>
            </div>

            <?php if($phuongthuctt == "COD"){ 
                $ndChuyenKhoan = "DH" . str_pad($donhang_id, 6, "0", STR_PAD_LEFT);
                $vietqrUrl = "https://img.vietqr.io/image/MB-0912345678-compact2.png?amount=" . $tongtien . "&addInfo=" . urlencode($ndChuyenKhoan) . "&accountName=" . urlencode("UI STORE VIETNAM");
            ?>
                <div class="p-4 border rounded-3 bg-light mb-4">
                    <div class="row align-items-center">
                        <div class="col-md-4 text-center mb-3 mb-md-0">
                            <img src="<?php echo $vietqrUrl; ?>" alt="VietQR" class="img-fluid rounded border bg-white p-2 shadow-sm" style="max-height: 230px;">
                            <div class="small text-muted mt-1">Mã VietQR tự động Napas 24/7</div>
                        </div>
                        <div class="col-md-8">
                            <h5 class="fw-bold text-dark mb-2">Thanh toán qua quét mã VietQR</h5>
                            <p class="small text-secondary mb-2">Bạn có thể dùng bất kỳ ứng dụng ngân hàng nào (Vietcombank, MB, Techcombank, VPBank...) để quét mã thanh toán ngay mà không cần nhập số tài khoản:</p>
                            <ul class="list-unstyled small mb-2 text-dark">
                                <li><strong>Ngân hàng:</strong> MBBank (Ngân hàng Quân Đội)</li>
                                <li><strong>Số tài khoản:</strong> 0912345678</li>
                                <li><strong>Chủ tài khoản:</strong> UI STORE VIETNAM</li>
                                <li><strong>Số tiền:</strong> <span class="text-danger fw-bold"><?php echo number_format($tongtien); ?> đ</span></li>
                                <li><strong>Nội dung:</strong> <span class="badge bg-secondary"><?php echo $ndChuyenKhoan; ?></span></li>
                            </ul>
                            <div class="small text-muted">Hoặc bạn có thể chọn thanh toán tiền mặt trực tiếp cho nhân viên giao hàng khi nhận thiết bị.</div>
                        </div>
                    </div>
                </div>
            <?php } elseif($phuongthuctt == "VNPAY") { ?>
                <div class="p-4 border rounded-3 bg-primary-subtle mb-4">
                    <div>
                        <h5 class="fw-bold text-dark mb-1">Giao dịch qua cổng thanh toán VNPAY</h5>
                        <p class="small text-secondary mb-0">Hệ thống đã kết nối tới API cổng thanh toán VNPAY. Giao dịch mã <strong>DH<?php echo str_pad($donhang_id, 6, "0", STR_PAD_LEFT); ?></strong> đã được bảo mật thành công.</p>
                    </div>
                </div>
            <?php } elseif($phuongthuctt == "TRAGOP") { ?>
                <div class="p-4 border rounded-3 bg-warning-subtle mb-4">
                    <div>
                        <h5 class="fw-bold text-dark mb-1">Hồ sơ trả góp 0% lãi suất</h5>
                        <p class="small text-secondary mb-0">
                            Kỳ hạn đăng ký: <strong><?php echo $tragop_kyhan; ?> tháng</strong> | Trả trước: <strong>0 đ</strong> | Ước tính thanh toán mỗi tháng: <strong class="text-danger"><?php echo number_format(round($tongtien / $tragop_kyhan)); ?> đ/tháng</strong>.<br>
                            Chuyên viên tài chính của UI Store sẽ liên hệ trong vòng 15 phút để hoàn tất thủ tục online.
                        </p>
                    </div>
                </div>
            <?php } ?>

            <div class="card border rounded-3 overflow-hidden mb-4">
                <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0 text-success">Bảo hành điện tử đã kích hoạt tự động (24 tháng)</h5>
                    <span class="badge bg-success">Chính hãng Ubiquiti</span>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light small">
                            <tr>
                                <th class="ps-3">Tên thiết bị</th>
                                <th>Mã Serial bảo hành</th>
                                <th>Ngày kích hoạt</th>
                                <th>Hạn bảo hành</th>
                                <th class="text-center">Trạng thái</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(!empty($dsbaohanh)){ 
                                foreach($dsbaohanh as $bh): ?>
                                <tr>
                                    <td class="ps-3 fw-semibold text-dark"><?php echo $bh["tenmathang"]; ?></td>
                                    <td><span class="badge bg-dark font-monospace"><?php echo $bh["maserial"]; ?></span></td>
                                    <td class="small text-muted"><?php echo date("d/m/Y", strtotime($bh["ngaykichhoat"])); ?></td>
                                    <td class="small fw-bold text-primary"><?php echo date("d/m/Y", strtotime($bh["ngayhethan"])); ?></td>
                                    <td class="text-center"><span class="badge bg-success-subtle text-success">Đang hiệu lực</span></td>
                                </tr>
                            <?php endforeach; 
                            } ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                <a href="index.php?action=baohanh" class="btn btn-outline-dark">
                    Tra cứu bảo hành điện tử
                </a>
                <div class="d-flex gap-2">
                    <a href="index.php" class="btn btn-ui-outline">Tiếp tục mua hàng</a>
                    <a href="index.php?action=thongtin" class="btn btn-ui-black">Xem chi tiết đơn hàng</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php 
include("inc/bottom.php"); 
?>