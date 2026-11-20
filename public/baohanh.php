<?php 
include("inc/top.php"); 
?>

<div class="mb-4">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.php" class="text-decoration-none">Cửa hàng</a></li>
            <li class="breadcrumb-item active" aria-current="page">Tra cứu bảo hành điện tử</li>
        </ol>
    </nav>
    <h2 class="fw-bold">Tra cứu bảo hành điện tử chính hãng UniFi</h2>
    <p class="text-secondary">Nhập số điện thoại đặt hàng, mã Serial thiết bị hoặc mã đơn hàng để kiểm tra thời hạn bảo hành 24 tháng.</p>
</div>

<div class="card p-4 border rounded-3 bg-white mb-5 shadow-sm">
    <form method="get" action="index.php">
        <input type="hidden" name="action" value="baohanh">
        <div class="row g-2">
            <div class="col-md-9">
                <input type="text" class="form-control form-control-lg" name="tukhoa" value="<?php echo htmlspecialchars($tukhoa ?? ''); ?>" placeholder="Nhập mã Serial (ví dụ: UI-UDM-SE-...), số điện thoại hoặc mã đơn hàng..." required>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-ui-black btn-lg w-100">
                    Tra cứu ngay
                </button>
            </div>
        </div>
    </form>
</div>

<?php if(isset($ketquabaohanh)){ ?>
    <div class="card border rounded-3 bg-white overflow-hidden shadow-sm mb-5">
        <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
            <h5 class="fw-bold mb-0 text-dark">Kết quả tra cứu cho từ khóa: "<?php echo htmlspecialchars($tukhoa); ?>"</h5>
            <span class="badge bg-light text-dark border">Tìm thấy <?php echo count($ketquabaohanh); ?> thiết bị</span>
        </div>
        
        <?php if(count($ketquabaohanh) > 0){ ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Tên thiết bị</th>
                            <th>Mã Serial</th>
                            <th>Khách hàng</th>
                            <th>Ngày kích hoạt</th>
                            <th>Ngày hết hạn</th>
                            <th class="text-center pe-4">Trạng thái bảo hành</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($ketquabaohanh as $bh): 
                            $conHan = (strtotime($bh["ngayhethan"]) >= time());
                        ?>
                            <tr>
                                <td class="ps-4">
                                    <div class="fw-bold text-dark"><?php echo $bh["tenmathang"]; ?></div>
                                    <small class="text-muted">Đơn hàng #DH<?php echo str_pad($bh["donhang_id"], 6, "0", STR_PAD_LEFT); ?></small>
                                </td>
                                <td><span class="badge bg-dark font-monospace fs-6"><?php echo $bh["maserial"]; ?></span></td>
                                <td>
                                    <div><?php echo $bh["hoten"]; ?></div>
                                    <small class="text-muted"><?php echo $bh["sodienthoai"]; ?></small>
                                </td>
                                <td class="text-muted small"><?php echo date("d/m/Y", strtotime($bh["ngaykichhoat"])); ?></td>
                                <td class="fw-bold text-primary small"><?php echo date("d/m/Y", strtotime($bh["ngayhethan"])); ?></td>
                                <td class="text-center pe-4">
                                    <?php if($bh["trangthai"] == 1 && $conHan){ ?>
                                        <span class="badge bg-success-subtle text-success px-3 py-2">Chính hãng (Đang hiệu lực)</span>
                                    <?php } elseif($bh["trangthai"] == 2){ ?>
                                        <span class="badge bg-warning-subtle text-warning-emphasis px-3 py-2">Đang tiếp nhận xử lý kỹ thuật</span>
                                    <?php } else { ?>
                                        <span class="badge bg-danger-subtle text-danger px-3 py-2">Đã hết hạn bảo hành</span>
                                    <?php } ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php } else { ?>
            <div class="p-5 text-center text-secondary">
                <h5 class="fw-bold mt-3">Không tìm thấy thông tin bảo hành</h5>
                <p class="small text-muted">Vui lòng kiểm tra lại mã Serial hoặc số điện thoại đã dùng khi đặt hàng.</p>
            </div>
        <?php } ?>
    </div>
<?php } ?>

<?php 
include("inc/bottom.php"); 
?>