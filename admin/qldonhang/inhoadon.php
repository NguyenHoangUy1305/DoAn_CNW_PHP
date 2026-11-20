<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <title>Hóa Đơn Bán Hàng DH<?php echo str_pad($donhang["id"], 6, "0", STR_PAD_LEFT); ?> - UI Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f8fafc; font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; color: #0f172a; }
        .invoice-card { max-width: 800px; margin: 30px auto; background: #fff; padding: 40px; border-radius: 8px; box-shadow: 0 4px 20px rgba(0,0,0,0.06); }
        @media print {
            body { background: #fff; }
            .invoice-card { box-shadow: none; padding: 0; margin: 0; max-width: 100%; }
            .no-print { display: none !important; }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="text-center py-3 no-print">
            <button onclick="window.print()" class="btn btn-primary btn-sm me-2">In hóa đơn / Phiếu xuất kho</button>
            <a href="index.php?action=chitiet&id=<?php echo $donhang["id"]; ?>" class="btn btn-outline-secondary btn-sm">Quay lại</a>
        </div>

        <div class="invoice-card border">
            <div class="d-flex justify-content-between align-items-start border-bottom pb-4 mb-4">
                <div>
                    <h3 class="fw-bold mb-1" style="letter-spacing: -0.5px;">UI STORE VIETNAM</h3>
                    <p class="text-secondary small mb-0">Hệ thống phân phối thiết bị mạng viễn thông Ubiquiti UniFi chính hãng</p>
                    <p class="text-secondary small mb-0">Hotline: 1900-1234 | Email: contact@ui.com</p>
                </div>
                <div class="text-end">
                    <h4 class="fw-bold text-primary mb-1">HÓA ĐƠN BÁN HÀNG</h4>
                    <div class="font-monospace fw-bold fs-6">Mã đơn: DH<?php echo str_pad($donhang["id"], 6, "0", STR_PAD_LEFT); ?></div>
                    <div class="small text-muted">Ngày: <?php echo date("d/m/Y H:i", strtotime($donhang["ngay"])); ?></div>
                </div>
            </div>

            <div class="row mb-4">
                <div class="col-6">
                    <h6 class="fw-bold text-muted small text-uppercase mb-2">Thông tin người mua:</h6>
                    <div class="fw-bold fs-6"><?php echo htmlspecialchars($donhang["hoten"] ?? "Khách hàng"); ?></div>
                    <div class="small text-secondary">SĐT: <?php echo htmlspecialchars($donhang["sodienthoai"] ?? "---"); ?></div>
                    <div class="small text-secondary">Email: <?php echo htmlspecialchars($donhang["email"] ?? "---"); ?></div>
                </div>
                <div class="col-6 text-end">
                    <h6 class="fw-bold text-muted small text-uppercase mb-2">Địa chỉ nhận hàng:</h6>
                    <div class="small text-dark"><?php echo htmlspecialchars($donhang["diachi"] ?? "Nhận tại cửa hàng"); ?></div>
                    <div class="small text-muted mt-1">Phương thức: <strong><?php echo $donhang["phuongthuctt"]; ?></strong></div>
                </div>
            </div>

            <table class="table table-bordered mb-4 align-middle">
                <thead class="table-light small">
                    <tr>
                        <th style="width: 40px;" class="text-center">STT</th>
                        <th>Tên thiết bị / Dịch vụ</th>
                        <th class="text-end" style="width: 140px;">Đơn giá</th>
                        <th class="text-center" style="width: 70px;">SL</th>
                        <th class="text-end" style="width: 140px;">Thành tiền</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $stt = 1;
                    foreach($chitiet as $item): ?>
                        <tr>
                            <td class="text-center"><?php echo $stt++; ?></td>
                            <td>
                                <div class="fw-semibold"><?php echo $item["tenmathang"]; ?></div>
                                <small class="text-muted">Bảo hành 24 tháng chính hãng</small>
                            </td>
                            <td class="text-end"><?php echo number_format($item["dongia"]); ?> đ</td>
                            <td class="text-center"><?php echo $item["soluong"]; ?></td>
                            <td class="text-end fw-bold"><?php echo number_format($item["thanhtien"]); ?> đ</td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <?php if($donhang["voucher_giam"] > 0){ ?>
                        <tr>
                            <td colspan="4" class="text-end">Voucher giảm giá:</td>
                            <td class="text-end text-success fw-bold">-<?php echo number_format($donhang["voucher_giam"]); ?> đ</td>
                        </tr>
                    <?php } ?>
                    <tr>
                        <td colspan="4" class="text-end fw-bold fs-6">Tổng tiền thanh toán:</td>
                        <td class="text-end fw-bold text-danger fs-5"><?php echo number_format($donhang["tongtien"]); ?> đ</td>
                    </tr>
                </tfoot>
            </table>

            <?php if(!empty($dsbaohanh)){ ?>
                <div class="p-3 bg-light rounded border mb-4 small">
                    <strong class="d-block mb-1 text-success">Danh sách mã Serial bảo hành điện tử chính hãng kích hoạt kèm theo đơn:</strong>
                    <div class="row g-2">
                        <?php foreach($dsbaohanh as $bh): ?>
                            <div class="col-6">
                                &bull; <?php echo $bh["tenmathang"]; ?>: <span class="font-monospace fw-bold text-dark"><?php echo $bh["maserial"]; ?></span> (đến <?php echo date("d/m/Y", strtotime($bh["ngayhethan"])); ?>)
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php } ?>

            <div class="row mt-5 pt-3 text-center small text-secondary">
                <div class="col-4">
                    <p class="fw-bold mb-5">Người lập phiếu</p>
                    <p class="mb-0"><?php echo $_SESSION["nguoidung"]["hoten"] ?? "Nhân viên bán hàng"; ?></p>
                </div>
                <div class="col-4">
                    <p class="fw-bold mb-5">Thủ kho giao nhận</p>
                    <p class="mb-0">(Ký & ghi rõ họ tên)</p>
                </div>
                <div class="col-4">
                    <p class="fw-bold mb-5">Khách hàng nhận hàng</p>
                    <p class="mb-0">(Ký & ghi rõ họ tên)</p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>