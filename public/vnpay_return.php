<?php 
include("inc/top.php"); 
?>

<div class="row justify-content-center py-4">
    <div class="col-lg-8">
        <div class="p-4 p-md-5 bg-white border rounded-4 shadow-sm">
            <?php if($vnpay_success){ ?>
                <div class="text-center mb-4">
                    <div class="mb-3">
                        <svg width="56" height="56" viewBox="0 0 24 24" fill="none" stroke="#10b981" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                    </div>
                    <h3 class="fw-bold mt-2 text-success">Thanh Toán VNPAY Thành Công!</h3>
                    <p class="text-secondary">Giao dịch của bạn đã được cổng thanh toán VNPAY xác nhận thành công.</p>
                </div>

                <div class="p-4 bg-light rounded-3 border mb-4">
                    <h6 class="fw-bold mb-3 text-dark border-bottom pb-2">Chi tiết giao dịch điện tử:</h6>
                    <div class="row g-2 small">
                        <div class="col-sm-6 text-muted">Mã đơn hàng:</div>
                        <div class="col-sm-6 text-sm-end fw-bold">#DH<?php echo str_pad($vnp_TxnRef, 6, "0", STR_PAD_LEFT); ?></div>

                        <div class="col-sm-6 text-muted">Số tiền thanh toán:</div>
                        <div class="col-sm-6 text-sm-end fw-bold text-danger"><?php echo number_format($vnp_Amount / 100); ?> đ</div>

                        <div class="col-sm-6 text-muted">Mã giao dịch VNPAY:</div>
                        <div class="col-sm-6 text-sm-end font-monospace"><?php echo htmlspecialchars($vnp_TransactionNo ?? ""); ?></div>

                        <div class="col-sm-6 text-muted">Ngân hàng thanh toán:</div>
                        <div class="col-sm-6 text-sm-end fw-semibold"><?php echo htmlspecialchars($vnp_BankCode ?? "VNPAY-QR"); ?></div>

                        <div class="col-sm-6 text-muted">Thời gian thanh toán:</div>
                        <div class="col-sm-6 text-sm-end"><?php echo date("d/m/Y H:i:s"); ?></div>

                        <div class="col-sm-6 text-muted">Trạng thái:</div>
                        <div class="col-sm-6 text-sm-end"><span class="badge bg-success">Đã quyết toán</span></div>
                    </div>
                </div>

                <div class="card border rounded-3 overflow-hidden mb-4">
                    <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                        <h6 class="fw-bold mb-0 text-success">Bảo hành điện tử chính hãng 24 tháng đã kích hoạt:</h6>
                        <span class="badge bg-success">UniFi Ubiquiti</span>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0 small">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-3">Tên thiết bị</th>
                                    <th>Mã Serial</th>
                                    <th>Thời hạn</th>
                                    <th class="text-center">Trạng thái</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(!empty($dsbaohanh)){ 
                                    foreach($dsbaohanh as $bh): ?>
                                    <tr>
                                        <td class="ps-3 fw-semibold text-dark"><?php echo $bh["tenmathang"]; ?></td>
                                        <td><span class="badge bg-dark font-monospace"><?php echo $bh["maserial"]; ?></span></td>
                                        <td class="fw-bold text-primary"><?php echo date("d/m/Y", strtotime($bh["ngayhethan"])); ?></td>
                                        <td class="text-center"><span class="badge bg-success-subtle text-success">Đang hiệu lực</span></td>
                                    </tr>
                                <?php endforeach; 
                                } ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center">
                    <a href="index.php?action=baohanh" class="btn btn-outline-dark">
                        Tra cứu bảo hành
                    </a>
                    <a href="index.php" class="btn btn-ui-black">Về trang chủ</a>
                </div>

            <?php } else { ?>
                <div class="text-center mb-4">
                    <div class="mb-3">
                        <svg width="56" height="56" viewBox="0 0 24 24" fill="none" stroke="#ef4444" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
                    </div>
                    <h3 class="fw-bold mt-2 text-danger">Thanh Toán VNPAY Không Thành Công</h3>
                    <p class="text-secondary"><?php echo $vnpay_message; ?></p>
                </div>

                <div class="p-3 bg-light rounded border mb-4 small text-muted text-center">
                    Giao dịch mã <strong>#DH<?php echo str_pad($vnp_TxnRef, 6, "0", STR_PAD_LEFT); ?></strong> chưa hoàn tất. Bạn có thể chọn thanh toán lại hoặc chuyển sang hình thức COD (giao hàng trả tiền mặt/quét VietQR).
                </div>

                <div class="d-flex justify-content-center gap-2">
                    <a href="index.php?action=giohang" class="btn btn-outline-secondary">Quay lại giỏ hàng</a>
                    <a href="index.php?action=thanhtoan" class="btn btn-ui-black">Thử lại thanh toán</a>
                </div>
            <?php } ?>
        </div>
    </div>
</div>

<?php 
include("inc/bottom.php"); 
?>