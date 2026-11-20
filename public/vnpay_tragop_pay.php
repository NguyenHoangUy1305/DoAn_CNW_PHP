<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cổng thanh toán điện tử VNPAY - Thanh toán kỳ trả góp</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { 
            background-color: #f8fafc; 
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; 
            color: #0f172a;
        }
        .vnpay-header { 
            background: #ffffff; 
            border-bottom: 2px solid #005baa; 
            padding: 1.25rem 0; 
            box-shadow: 0 2px 10px rgba(0,0,0,0.04);
        }
        .vnpay-card { 
            border: 1px solid #e2e8f0; 
            border-radius: 16px; 
            background: #ffffff; 
            box-shadow: 0 10px 25px -5px rgba(0,0,0,0.05); 
        }
        .btn-vnpay { 
            background-color: #005baa; 
            color: #ffffff; 
            font-weight: 600; 
            border-radius: 10px; 
            transition: all 0.2s ease;
        }
        .btn-vnpay:hover { 
            background-color: #004580; 
            color: #ffffff; 
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(0,91,170,0.25);
        }
        .bank-badge { 
            border: 2px solid #e2e8f0; 
            border-radius: 12px; 
            padding: 12px; 
            cursor: pointer; 
            transition: all 0.2s; 
        }
        .bank-badge.active { 
            border-color: #005baa; 
            background-color: #f0f7ff; 
        }
    </style>
</head>
<body>
    <header class="vnpay-header mb-4">
        <div class="container d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-2">
                <span class="fs-4 fw-bold" style="letter-spacing: -1px;"><span style="color: #005baa;">VN</span><span style="color: #e31837;">PAY</span></span>
                <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill px-3 py-2 ms-2 fw-semibold">
                    <i class="bi bi-shield-check me-1"></i> CỔNG THANH TOÁN THỬ NGHIỆM ĐỒ ÁN (SANDBOX)
                </span>
            </div>
            <div class="text-secondary small">
                <?php if(!empty($ky_ids_bulk)): ?>
                    Kỳ trả góp: <strong class="text-dark font-monospace"><?php echo htmlspecialchars($ky_text); ?></strong> - HĐ: <strong class="text-dark font-monospace">#TG<?php echo str_pad($tg_id, 6, "0", STR_PAD_LEFT); ?></strong>
                <?php else: ?>
                    Kỳ trả góp: <strong class="text-dark font-monospace">Kỳ <?php echo $ky_thu; ?></strong> - HĐ: <strong class="text-dark font-monospace">#TG<?php echo str_pad($tg_id, 6, "0", STR_PAD_LEFT); ?></strong>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <div class="container py-3">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="vnpay-card p-4 p-md-5 mb-4">
                    <div class="d-flex justify-content-between align-items-baseline border-bottom pb-3 mb-4">
                        <div>
                            <?php if(!empty($ky_ids_bulk)): ?>
                                <h5 class="fw-bold mb-1">Thanh toán gộp các kỳ trả góp (<?php echo htmlspecialchars($ky_text); ?>)</h5>
                            <?php else: ?>
                                <h5 class="fw-bold mb-1">Thanh toán kỳ trả góp số <?php echo $ky_thu; ?></h5>
                            <?php endif; ?>
                            <p class="text-secondary small mb-0">Hợp đồng #TG<?php echo str_pad($tg_id, 6, "0", STR_PAD_LEFT); ?> &bull; Đơn hàng liên kết #DH<?php echo str_pad($dh_id, 6, "0", STR_PAD_LEFT); ?></p>
                        </div>
                        <div class="text-end">
                            <small class="text-muted d-block">Tổng số tiền thanh toán:</small>
                            <h3 class="fw-bold text-danger mb-0 font-monospace"><?php echo number_format($sotien); ?> đ</h3>
                        </div>
                    </div>

                    <div class="alert alert-success d-flex align-items-center gap-2 py-3 px-3 rounded-3 mb-4">
                        <i class="bi bi-check-circle-fill text-success fs-5"></i>
                        <div class="small">
                            <strong>Trang thanh toán VNPAY Sandbox cho kỳ trả góp.</strong> Bấm nút xác nhận thanh toán bên dưới để hệ thống cập nhật tự động trạng thái kỳ này thành <em>Đã thanh toán</em> qua chữ ký bảo mật SHA-512.
                        </div>
                    </div>

                    <ul class="nav nav-pills nav-fill mb-4 border rounded-3 p-1 bg-light" id="pills-tab">
                        <li class="nav-item">
                            <button class="nav-link active fw-semibold py-2" id="tab-atm-btn" data-bs-toggle="pill" data-bs-target="#tab-atm" type="button">
                                <i class="bi bi-credit-card me-1"></i> Thẻ ATM nội địa (NCB Test)
                            </button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link fw-semibold py-2" id="tab-qr-btn" data-bs-toggle="pill" data-bs-target="#tab-qr" type="button">
                                <i class="bi bi-qr-code me-1"></i> VNPAY-QR Code
                            </button>
                        </li>
                    </ul>

                    <div class="tab-content" id="pills-tabContent">
                        <div class="tab-pane fade show active" id="tab-atm">
                            <div class="mb-3">
                                <label class="form-label small fw-bold text-muted">Ngân hàng phát hành thẻ:</label>
                                <div class="row g-2">
                                    <div class="col-4">
                                        <div class="bank-badge active text-center fw-bold text-primary">
                                            <i class="bi bi-bank fs-4 d-block mb-1"></i> NCB Bank
                                        </div>
                                    </div>
                                    <div class="col-4">
                                        <div class="bank-badge text-center text-muted">
                                            <i class="bi bi-bank fs-4 d-block mb-1"></i> Vietcombank
                                        </div>
                                    </div>
                                    <div class="col-4">
                                        <div class="bank-badge text-center text-muted">
                                            <i class="bi bi-bank fs-4 d-block mb-1"></i> Techcombank
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="p-3 bg-light rounded-3 border mb-4">
                                <h6 class="fw-bold small mb-2 text-dark"><i class="bi bi-info-circle me-1"></i> Thông tin thẻ thử nghiệm VNPAY cấp sẵn:</h6>
                                <div class="mb-2">
                                    <label class="form-label small text-muted mb-1">Số thẻ ATM:</label>
                                    <input type="text" class="form-control font-monospace fw-bold bg-white" value="9704198526191432198" readonly>
                                </div>
                                <div class="row g-2 mb-2">
                                    <div class="col-6">
                                        <label class="form-label small text-muted mb-1">Tên chủ thẻ:</label>
                                        <input type="text" class="form-control fw-bold bg-white" value="NGUYEN VAN A" readonly>
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label small text-muted mb-1">Ngày phát hành:</label>
                                        <input type="text" class="form-control font-monospace bg-white" value="07/15" readonly>
                                    </div>
                                </div>
                                <div>
                                    <label class="form-label small text-muted mb-1">Mã xác thực OTP:</label>
                                    <input type="text" class="form-control font-monospace text-danger fw-bold bg-white" value="123456" readonly>
                                </div>
                            </div>

                            <?php 
                            $vnp_ref = !empty($ky_ids_bulk) ? ("TGBULK_" . str_replace(",", "_", $ky_ids_bulk)) : ("TG" . $ky_id);
                            $urlThanhToanThanhCong = VNPAY::taourlreturn($vnp_ref, $sotien, "NCB", "00", "vnpay_tragop_return");
                            $urlHuyThanhToan = "index.php?action=tragop&id=" . $tg_id;
                            ?>

                            <div class="d-grid gap-2 mb-3">
                                <a href="<?php echo $urlThanhToanThanhCong; ?>" class="btn btn-vnpay py-3 fs-6">
                                    <i class="bi bi-check-circle-fill me-2"></i> Xác nhận thanh toán <?php echo !empty($ky_ids_bulk) ? htmlspecialchars($ky_text) : ("kỳ " . $ky_thu); ?> thành công (VNPAY Sandbox)
                                </a>
                            </div>
                        </div>

                        <div class="tab-pane fade text-center py-3" id="tab-qr">
                            <div class="p-4 bg-white border rounded-3 d-inline-block shadow-sm mb-3">
                                <img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=<?php echo urlencode("VNPAY_SANDBOX_" . $vnp_ref . "_" . $sotien); ?>" alt="VNPAY-QR" class="img-fluid rounded">
                            </div>
                            <p class="small text-secondary mb-3">Mở ứng dụng Mobile Banking quét mã VNPAY-QR để xác thực thanh toán kỳ trả góp này.</p>
                            <div class="d-grid gap-2">
                                <a href="<?php echo $urlThanhToanThanhCong; ?>" class="btn btn-vnpay py-3 fs-6">
                                    <i class="bi bi-qr-code-scan me-2"></i> Giả lập quét mã QR thành công (Sandbox)
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center pt-3 border-top mt-3">
                        <a href="<?php echo $urlHuyThanhToan; ?>" class="text-danger small text-decoration-none">
                            <i class="bi bi-x-circle me-1"></i> Quay lại hợp đồng trả góp
                        </a>
                        <span class="small text-muted">
                            <i class="bi bi-shield-lock me-1"></i> Mã hóa bảo mật SHA-512
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
