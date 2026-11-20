<?php
include("inc/top.php");
$tongtam = tinhtiengiohang();
$tiengiam = 0;
if(isset($_SESSION['voucher'])){
    $tiengiam = $_SESSION['voucher']['tiengiam'];
}
$tongthanhtoan = max(0, $tongtam - $tiengiam);
?>

<div class="mb-4">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.php" class="text-decoration-none">Cửa hàng</a></li>
            <li class="breadcrumb-item active" aria-current="page">Giỏ hàng của bạn</li>
        </ol>
    </nav>
    <h2 class="fw-bold">Giỏ hàng thiết bị</h2>
</div>

<?php if(demhangtronggio() == 0){ ?>
    <div class="p-5 text-center bg-white rounded-3 border">
        <h4 class="fw-bold mt-3">Giỏ hàng đang trống</h4>
        <p class="text-secondary">Chưa có thiết bị nào được chọn trong giỏ hàng của bạn.</p>
        <a href="index.php" class="btn btn-ui-black mt-2">Khám phá sản phẩm</a>
    </div>
<?php } else { ?>

    <?php if(isset($_SESSION['voucher_tb'])){ ?>
        <div class="alert <?php echo ($_SESSION['voucher_tb']['hople'] ?? false) ? 'alert-success' : 'alert-danger'; ?> alert-dismissible fade show mb-3">
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            <?php echo $_SESSION['voucher_tb']['thongbao']; unset($_SESSION['voucher_tb']); ?>
        </div>
    <?php } ?>

    <form action="index.php" method="post" id="formCart">
        <div class="card border rounded-3 mb-4 overflow-hidden">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th scope="col" class="py-3 ps-4">Sản phẩm</th>
                            <th scope="col" class="py-3">Đơn giá</th>
                            <th scope="col" class="py-3 text-center" style="width: 140px;">Số lượng</th>
                            <th scope="col" class="py-3 text-end pe-4">Thành tiền</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($giohang as $id => $mh): ?>
                            <tr>
                                <td class="ps-4">
                                    <div class="d-flex align-items-center gap-3">
                                        <?php if(!empty($mh["hinhanh"]) && file_exists("../" . $mh["hinhanh"])){ ?>
                                            <img width="60" class="rounded border p-1" src="../<?php echo $mh["hinhanh"]; ?>">
                                        <?php } else { ?>
                                            <div class="border rounded p-2 text-primary">UI</div>
                                        <?php } ?>
                                        <span class="fw-semibold text-dark"><?php echo $mh["tenmathang"]; ?></span>
                                    </div>
                                </td>
                                <td class="fw-semibold"><?php echo number_format($mh["giaban"]); ?> đ</td>
                                <td class="text-center">
                                    <input type="number" min="0" class="form-control text-center mx-auto" style="max-width: 90px;" name="mh[<?php echo $id; ?>]" value="<?php echo $mh["soluong"]; ?>">
                                </td>
                                <td class="text-end pe-4 fw-bold text-primary"><?php echo number_format($mh["thanhtien"]); ?> đ</td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot class="table-light">
                        <tr>
                            <td colspan="2" class="ps-4 text-muted small">(Nhập số lượng = 0 để xóa thiết bị)</td>
                            <td class="text-center fw-semibold">Tạm tính:</td>
                            <td class="text-end pe-4 fw-bold"><?php echo number_format($tongtam); ?> đ</td>
                        </tr>
                        <?php if($tiengiam > 0){ ?>
                            <tr class="table-success">
                                <td colspan="2" class="ps-4">
                                    <span class="badge bg-success me-1">Voucher <?php echo $_SESSION['voucher']['mavoucher']; ?></span>
                                    <span class="small text-secondary"><?php echo $_SESSION['voucher']['mota']; ?></span>
                                    <a href="index.php?action=xoavoucher" class="text-danger small ms-2 text-decoration-none">[Xóa]</a>
                                </td>
                                <td class="text-center text-success fw-bold">Giảm giá:</td>
                                <td class="text-end pe-4 text-success fw-bold">-<?php echo number_format($tiengiam); ?> đ</td>
                            </tr>
                        <?php } ?>
                        <tr>
                            <td colspan="2" class="ps-4"></td>
                            <td class="text-center fw-bold">Tổng thanh toán:</td>
                            <td class="text-end pe-4 text-danger fw-bold fs-5"><?php echo number_format($tongthanhtoan); ?> đ</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <a href="index.php?action=xoagiohang" class="btn btn-outline-danger btn-sm">
                Xóa tất cả giỏ hàng
            </a>
            <div class="d-flex gap-2">
                <input type="hidden" name="action" value="capnhatgio">
                <button type="submit" class="btn btn-ui-outline">
                    Cập nhật giỏ hàng
                </button>
                <a href="index.php?action=thanhtoan" class="btn btn-ui-black">
                    Tiến hành thanh toán &rarr;
                </a>
            </div>
        </div>
    </form>

    <div class="card p-3 border rounded-3 bg-white mb-4 shadow-sm" style="max-width: 550px;">
        <h6 class="fw-bold mb-2 text-dark">Mã giảm giá / Voucher ưu đãi:</h6>
        <form action="index.php" method="post" class="d-flex gap-2" id="formVoucher">
            <input type="hidden" name="action" value="apdungvoucher">
            <input type="text" class="form-control text-uppercase font-monospace fw-bold" name="txtvoucher" id="txtvoucher_input" placeholder="Ví dụ: UNIFI10, GIAM500K..." required>
            <button type="submit" class="btn btn-dark text-nowrap">Áp dụng</button>
        </form>
        <?php 
        $vc_obj = new VOUCHER();
        $ds_vc_active = $vc_obj->layvoucherdanghieuluc();
        if(!empty($ds_vc_active)): ?>
            <div class="small text-muted mt-2">
                <span>Voucher khả dụng:</span>
                <div class="d-flex flex-wrap gap-1 mt-1">
                    <?php foreach($ds_vc_active as $vc_item): ?>
                        <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-2 font-monospace" onclick="document.getElementById('txtvoucher_input').value='<?php echo $vc_item['mavoucher']; ?>'; document.getElementById('formVoucher').submit();">
                            <?php echo $vc_item['mavoucher']; ?>
                            <span class="text-muted fw-normal" style="font-size: 11px;">(<?php echo ($vc_item['loai'] == 'phantram') ? ('-' . $vc_item['giatri'] . '%') : ('-' . number_format($vc_item['giatri'] / 1000) . 'k'); ?>)</span>
                        </button>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
<?php } ?>

<?php
include("inc/bottom.php");
?>