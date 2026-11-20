<?php 
include("../inc/top.php"); 
?>

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<div class="row mb-3 align-items-center">
    <div class="col-md-6">
        <h3 class="fw-bold mb-1">Chi tiết Đơn hàng DH<?php echo str_pad($donhang["id"], 6, "0", STR_PAD_LEFT); ?></h3>
        <p class="text-secondary small mb-0">Thời gian tạo: <?php echo date("d/m/Y H:i:s", strtotime($donhang["ngay"])); ?> &bull; Mã vận đơn: <strong class="text-primary font-monospace"><?php echo $donhang["mavandon"] ?? ("UI-EXP-" . $donhang["id"]); ?></strong></p>
    </div>
    <div class="col-md-6 text-md-end">
        <a href="index.php?action=in&id=<?php echo $donhang["id"]; ?>" target="_blank" class="btn btn-outline-dark btn-sm me-1 rounded-pill px-3">
            <i class="align-middle me-1" data-feather="printer"></i> In phiếu xuất kho
        </a>
        <a href="index.php" class="btn btn-light border btn-sm rounded-pill px-3">
            &larr; Về danh sách đơn
        </a>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4 bg-white p-4 mb-4">
    <h6 class="fw-bold text-dark mb-3">Lộ trình giao hàng thực tế (Logistics Tracking):</h6>
    <?php if($donhang["trangthaitt"] == 4): ?>
        <div class="alert alert-danger mb-0 rounded-4 d-flex align-items-center p-3 border-danger bg-white">
            <i class="align-middle text-danger me-3" data-feather="alert-octagon" style="width: 28px; height: 28px;"></i>
            <div>
                <strong class="d-block text-danger">ĐƠN HÀNG ĐÃ BỊ HỦY BỎ</strong>
                <span class="small text-secondary">Lý do: <?php echo htmlspecialchars($donhang["lydohuy"] ?: 'Hủy theo yêu cầu'); ?> &bull; Hệ thống đã tự động kích hoạt tiến trình <strong>Hoàn trả tồn kho (Rollback)</strong> và vô hiệu hóa các mã Serial bảo hành!</span>
            </div>
        </div>
    <?php else: ?>
        <div class="row text-center position-relative g-2">
            <div class="col-3">
                <div class="p-3 rounded-3 <?php echo ($donhang["trangthaitt"] >= 0) ? 'bg-primary-subtle text-primary border border-primary-subtle' : 'bg-light text-muted'; ?>">
                    <span class="badge rounded-circle <?php echo ($donhang["trangthaitt"] >= 0) ? 'bg-primary text-white' : 'bg-secondary text-white'; ?> mb-2" style="width: 26px; height: 26px; line-height: 20px;">1</span>
                    <strong class="d-block small">Đã tiếp nhận</strong>
                    <span class="small text-muted" style="font-size: 11px;">Đơn tạo thành công</span>
                </div>
            </div>
            <div class="col-3">
                <div class="p-3 rounded-3 <?php echo ($donhang["trangthaitt"] >= 1) ? 'bg-primary-subtle text-primary border border-primary-subtle' : 'bg-light text-muted'; ?>">
                    <span class="badge rounded-circle <?php echo ($donhang["trangthaitt"] >= 1) ? 'bg-primary text-white' : 'bg-secondary text-white'; ?> mb-2" style="width: 26px; height: 26px; line-height: 20px;">2</span>
                    <strong class="d-block small">Đang đóng gói</strong>
                    <span class="small text-muted" style="font-size: 11px;">Soạn kho & dán tem</span>
                </div>
            </div>
            <div class="col-3">
                <div class="p-3 rounded-3 <?php echo ($donhang["trangthaitt"] >= 2) ? 'bg-info-subtle text-info border border-info-subtle' : 'bg-light text-muted'; ?>">
                    <span class="badge rounded-circle <?php echo ($donhang["trangthaitt"] >= 2) ? 'bg-info text-white' : 'bg-secondary text-white'; ?> mb-2" style="width: 26px; height: 26px; line-height: 20px;">3</span>
                    <strong class="d-block small">Đang giao hàng</strong>
                    <span class="small text-muted" style="font-size: 11px;">Shipper đang vận chuyển</span>
                </div>
            </div>
            <div class="col-3">
                <div class="p-3 rounded-3 <?php echo ($donhang["trangthaitt"] >= 3) ? 'bg-success-subtle text-success border border-success-subtle' : 'bg-light text-muted'; ?>">
                    <span class="badge rounded-circle <?php echo ($donhang["trangthaitt"] >= 3) ? 'bg-success text-white' : 'bg-secondary text-white'; ?> mb-2" style="width: 26px; height: 26px; line-height: 20px;">4</span>
                    <strong class="d-block small">Giao thành công</strong>
                    <span class="small text-muted" style="font-size: 11px;">Khách ký nhận thiết bị</span>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<div class="row g-4 mb-4">
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm rounded-4 p-4 bg-white mb-4">
            <h5 class="fw-bold mb-3 border-bottom pb-2">Thông tin khách hàng</h5>
            <div class="mb-2">
                <small class="text-muted d-block">Họ và tên người nhận:</small>
                <strong><?php echo htmlspecialchars($donhang["hoten"] ?? "Khách vãng lai"); ?></strong>
            </div>
            <div class="mb-2">
                <small class="text-muted d-block">Số điện thoại liên hệ:</small>
                <span class="font-monospace fw-bold"><?php echo htmlspecialchars($donhang["sodienthoai"] ?? "Chưa cung cấp"); ?></span>
            </div>
            <div class="mb-2">
                <small class="text-muted d-block">Email gửi hóa đơn:</small>
                <span><?php echo htmlspecialchars($donhang["email"] ?? "Chưa cung cấp"); ?></span>
            </div>
            <div class="mb-2">
                <small class="text-muted d-block">Địa chỉ giao hàng:</small>
                <div class="small text-secondary"><?php echo htmlspecialchars($donhang["diachi"] ?? "Nhận tại showroom"); ?></div>
            </div>
            <div class="mb-2">
                <small class="text-muted d-block">Phương thức thanh toán:</small>
                <span class="badge bg-dark"><?php echo $donhang["phuongthuctt"]; ?></span>
            </div>
        </div>

        <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
            <h5 class="fw-bold mb-3 border-bottom pb-2">Điều phối & Trạng thái</h5>
            <?php if($_SESSION["nguoidung"]["loai"] == 1): ?>
                <div class="alert alert-info border-0 rounded-3 small p-3 mb-3">
                    <i class="align-middle me-1" data-feather="info"></i>
                    <strong>Chế độ Giám sát:</strong> Quản trị viên chỉ có quyền theo dõi đơn hàng. Nghiệp vụ điều phối, duyệt xuất kho và giao hàng thuộc trách nhiệm của Nhân viên kinh doanh.
                </div>
                <div class="p-3 bg-light rounded-3 border small mb-3">
                    <div class="mb-2"><strong>Trạng thái:</strong> 
                        <?php 
                        if($donhang["trangthaitt"] == 1) echo '<span class="badge bg-success-subtle text-success">Đã xác nhận</span>';
                        elseif($donhang["trangthaitt"] == 2) echo '<span class="badge bg-info-subtle text-info">Đang giao hàng</span>';
                        elseif($donhang["trangthaitt"] == 3) echo '<span class="badge bg-primary-subtle text-primary">Đã giao thành công</span>';
                        elseif($donhang["trangthaitt"] == 4) echo '<span class="badge bg-danger-subtle text-danger">Đã hủy đơn</span>';
                        else echo '<span class="badge bg-warning-subtle text-warning-emphasis">Chờ xác nhận</span>';
                        ?>
                    </div>
                    <div class="mb-2"><strong>Mã vận đơn:</strong> <span class="font-monospace text-primary"><?php echo htmlspecialchars($donhang["mavandon"] ?? "Chưa cấp"); ?></span></div>
                    <div class="mb-2"><strong>Shipper:</strong> <?php echo htmlspecialchars($donhang["shipper_ten"] ?? "Chưa phân công"); ?> (<?php echo htmlspecialchars($donhang["shipper_sdt"] ?? "-"); ?>)</div>
                    <?php if($donhang["trangthaitt"] == 4): ?>
                        <div class="text-danger"><strong>Lý do hủy:</strong> <?php echo htmlspecialchars($donhang["lydohuy"] ?? "Không có"); ?></div>
                    <?php endif; ?>
                </div>
            <?php else: ?>
            <form method="post" action="index.php">
                <input type="hidden" name="action" value="capnhattrangthai">
                <input type="hidden" name="donhang_id" value="<?php echo $donhang["id"]; ?>">

                <div class="mb-3">
                    <label class="form-label small fw-bold">Trạng thái vận đơn:</label>
                    <select name="trangthaitt" id="trangthaitt" class="form-select" onchange="kiemTraTrangThaiHuy()">
                        <option value="0" <?php if($donhang["trangthaitt"] == 0) echo "selected"; ?>>0 - Chờ xác nhận (COD) / Chưa thanh toán</option>
                        <option value="1" <?php if($donhang["trangthaitt"] == 1) echo "selected"; ?>>1 - Đã xác nhận / Đang đóng gói</option>
                        <option value="2" <?php if($donhang["trangthaitt"] == 2) echo "selected"; ?>>2 - Đang giao hàng (In Transit)</option>
                        <option value="3" <?php if($donhang["trangthaitt"] == 3) echo "selected"; ?>>3 - Đã giao thành công (Hoàn tất)</option>
                        <option value="4" <?php if($donhang["trangthaitt"] == 4) echo "selected"; ?>>4 - HỦY ĐƠN (Tự động hoàn trả tồn kho)</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-bold">Đối tác vận chuyển (Chọn nhanh):</label>
                    <div class="row g-2">
                        <div class="col-6">
                            <button type="button" class="btn btn-outline-primary btn-sm w-100 rounded-3 text-start p-2" onclick="chonDoiTacVanChuyen('UI_EXP')">
                                <div class="fw-bold small">UI Express 2H</div>
                                <div class="text-muted" style="font-size: 11px;">Hỏa tốc nội thành</div>
                            </button>
                        </div>
                        <div class="col-6">
                            <button type="button" class="btn btn-outline-danger btn-sm w-100 rounded-3 text-start p-2" onclick="chonDoiTacVanChuyen('VTP')">
                                <div class="fw-bold small">Viettel Post</div>
                                <div class="text-muted" style="font-size: 11px;">Toàn quốc / Bưu cục</div>
                            </button>
                        </div>
                        <div class="col-6">
                            <button type="button" class="btn btn-outline-warning btn-sm w-100 rounded-3 text-start p-2" onclick="chonDoiTacVanChuyen('GHN')">
                                <div class="fw-bold small">Giao Hàng Nhanh</div>
                                <div class="text-muted" style="font-size: 11px;">Tuyến chuẩn GHN</div>
                            </button>
                        </div>
                        <div class="col-6">
                            <button type="button" class="btn btn-outline-secondary btn-sm w-100 rounded-3 text-start p-2" onclick="chonDoiTacVanChuyen('STORE')">
                                <div class="fw-bold small">Nhận tại quầy</div>
                                <div class="text-muted" style="font-size: 11px;">Showroom trực tiếp</div>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-bold">Mã vận đơn bưu cục:</label>
                    <input type="text" class="form-control font-monospace" name="txtmavandon" id="txtmavandon" value="<?php echo htmlspecialchars($donhang["mavandon"] ?? ("UI-EXP-" . $donhang["id"])); ?>">
                </div>

                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <label class="form-label small fw-bold">Tên Shipper:</label>
                        <input type="text" class="form-control" name="txtshipper_ten" id="txtshipper_ten" value="<?php echo htmlspecialchars($donhang["shipper_ten"] ?? "Nguyễn Văn Giao (UI Express)"); ?>">
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-bold">SĐT Shipper:</label>
                        <input type="tel" class="form-control font-monospace" name="txtshipper_sdt" id="txtshipper_sdt" value="<?php echo htmlspecialchars($donhang["shipper_sdt"] ?? "0988112233"); ?>" maxlength="10" pattern="0[0-9]{9}" title="Số điện thoại gồm 10 số">
                    </div>
                </div>

                <div class="mb-3" id="box_lydohuy" style="<?php echo ($donhang["trangthaitt"] == 4) ? '' : 'display:none;'; ?>">
                    <label class="form-label small fw-bold text-danger">Lý do hủy đơn hàng:</label>
                    <input type="text" class="form-control border-danger" name="txtlydohuy" value="<?php echo htmlspecialchars($donhang["lydohuy"] ?? ""); ?>" placeholder="Ví dụ: Khách đổi ý, Sai địa chỉ, Bom hàng...">
                </div>

                <button type="submit" class="btn btn-primary w-100 rounded-pill fw-semibold">
                    <i class="align-middle me-1" data-feather="check"></i> Lưu điều phối đơn
                </button>
            </form>
            <?php endif; ?>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white mb-4 p-4">
            <h5 class="fw-bold mb-2">Bản đồ lộ trình shipper (Live GPS Simulator)</h5>
            <p class="text-secondary small mb-3">Tuyến đường xuất phát từ Kho tổng UI Store (Q.1, TP.HCM) đến địa chỉ nhận hàng của khách.</p>
            <div id="tracking_map" style="height: 250px; width: 100%; border-radius: 12px;" class="border"></div>
        </div>

        <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white mb-4">
            <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0">Thiết bị trong đơn hàng</h5>
                <span class="badge bg-light text-dark border">
                    Số lượng mặt hàng: <?php echo count($chitiet); ?>
                </span>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light small">
                        <tr>
                            <th class="ps-3">Sản phẩm</th>
                            <th class="text-end">Đơn giá</th>
                            <th class="text-center">Số lượng</th>
                            <th class="text-end pe-3">Thành tiền</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($chitiet as $item): ?>
                            <tr>
                                <td class="ps-3">
                                    <div class="d-flex align-items-center gap-2">
                                        <?php if(!empty($item["hinhanh"]) && file_exists("../../" . $item["hinhanh"])){ ?>
                                            <img src="../../<?php echo $item["hinhanh"]; ?>" style="width: 44px; height: 44px; object-fit: contain;" class="rounded border p-1 bg-light">
                                        <?php } ?>
                                        <div>
                                            <div class="fw-semibold text-dark"><?php echo $item["tenmathang"]; ?></div>
                                            <small class="text-muted">Mã SP: #MH<?php echo $item["mhid"]; ?></small>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-end font-monospace"><?php echo number_format($item["dongia"]); ?> đ</td>
                                <td class="text-center font-monospace">&times; <?php echo $item["soluong"]; ?></td>
                                <td class="text-end pe-3 fw-bold text-dark font-monospace"><?php echo number_format($item["thanhtien"]); ?> đ</td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot class="border-top">
                        <?php if($donhang["voucher_giam"] > 0){ ?>
                            <tr class="text-success small">
                                <td colspan="3" class="text-end ps-3">Voucher giảm giá:</td>
                                <td class="text-end pe-3 fw-bold">-<?php echo number_format($donhang["voucher_giam"]); ?> đ</td>
                            </tr>
                        <?php } ?>
                        <tr>
                            <td colspan="3" class="text-end ps-3 fw-bold fs-6">Tổng tiền thanh toán:</td>
                            <td class="text-end pe-3 fw-bold text-danger fs-5 font-monospace"><?php echo number_format($donhang["tongtien"]); ?> đ</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <?php if(!empty($dsbaohanh)){ ?>
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white">
                <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0 text-success">Mã Serial bảo hành điện tử chính hãng 24 tháng</h5>
                    <span class="badge bg-success">Đã kích hoạt</span>
                </div>
                <div class="table-responsive">
                    <table class="table table-sm table-hover align-middle mb-0 small">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">Tên thiết bị</th>
                                <th>Mã Serial duy nhất</th>
                                <th>Ngày kích hoạt</th>
                                <th>Hạn bảo hành</th>
                                <th class="text-center pe-3">Trạng thái</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($dsbaohanh as $bh): ?>
                                <tr>
                                    <td class="ps-3 fw-semibold text-dark"><?php echo $bh["tenmathang"]; ?></td>
                                    <td><span class="badge bg-dark font-monospace"><?php echo $bh["maserial"]; ?></span></td>
                                    <td class="text-muted"><?php echo date("d/m/Y", strtotime($bh["ngaykichhoat"])); ?></td>
                                    <td class="fw-bold text-primary"><?php echo date("d/m/Y", strtotime($bh["ngayhethan"])); ?></td>
                                    <td class="text-center pe-3">
                                        <?php if($bh["trangthai"] == 1): ?>
                                            <span class="badge bg-success-subtle text-success">Đang hiệu lực</span>
                                        <?php else: ?>
                                            <span class="badge bg-danger-subtle text-danger">Đã vô hiệu do hủy</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php } ?>
    </div>
</div>

<script>
function chonDoiTacVanChuyen(type) {
    var donhangId = '<?php echo $donhang["id"]; ?>';
    var txtMavd = document.getElementById("txtmavandon");
    var txtTen = document.getElementById("txtshipper_ten");
    var txtSdt = document.getElementById("txtshipper_sdt");
    var selTrangThai = document.getElementById("trangthaitt");

    var rand6 = Math.floor(100000 + Math.random() * 900000);

    if (type === 'UI_EXP') {
        txtMavd.value = 'UI-EXP-' + donhangId;
        txtTen.value = 'Nguyễn Văn Giao (UI Express)';
        txtSdt.value = '0988112233';
    } else if (type === 'VTP') {
        txtMavd.value = 'VTP' + rand6;
        txtTen.value = 'Bưu tá Viettel Post';
        txtSdt.value = '0989123456';
    } else if (type === 'GHN') {
        txtMavd.value = 'GHN' + rand6;
        txtTen.value = 'Tài xế GHN Express';
        txtSdt.value = '0908765432';
    } else if (type === 'STORE') {
        txtMavd.value = 'STORE-PICKUP-' + donhangId;
        txtTen.value = 'Showroom UI Store Tân Bình';
        txtSdt.value = '0901234567';
    }

    if (selTrangThai.value == '0' || selTrangThai.value == '1') {
        selTrangThai.value = '2';
        kiemTraTrangThaiHuy();
    }
}

function kiemTraTrangThaiHuy() {
    var val = document.getElementById("trangthaitt").value;
    var box = document.getElementById("box_lydohuy");
    if (val == "4") {
        box.style.display = "block";
    } else {
        box.style.display = "none";
    }
}

document.addEventListener("DOMContentLoaded", function() {
    var khoLat = 10.7769;
    var khoLng = 106.7009;
    var khachLat = 10.8231;
    var khachLng = 106.6297;

    var map = L.map('tracking_map').setView([10.8000, 106.6653], 12);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 18,
        attribution: '&copy; OpenStreetMap'
    }).addTo(map);

    var khoMarker = L.marker([khoLat, khoLng]).addTo(map)
        .bindPopup("<strong>Kho tổng UI Store</strong><br>Q.1, TP.Hồ Chí Minh").openPopup();

    var khachMarker = L.marker([khachLat, khachLng]).addTo(map)
        .bindPopup("<strong>Điểm nhận hàng</strong><br><?php echo htmlspecialchars(addslashes($donhang['diachi'] ?? 'Nhà khách hàng')); ?>");

    var latlngs = [
        [khoLat, khoLng],
        [10.7920, 106.6800],
        [10.8080, 106.6500],
        [khachLat, khachLng]
    ];
    var polyline = L.polyline(latlngs, {color: '#0284c7', weight: 4, dashArray: '8, 8'}).addTo(map);
    map.fitBounds(polyline.getBounds(), {padding: [30, 30]});
});
</script>

<?php 
include("../inc/bottom.php"); 
?>