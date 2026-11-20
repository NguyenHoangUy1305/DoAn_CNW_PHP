<?php 
include("inc/top.php"); 
?>

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<div class="mb-4">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.php" class="text-decoration-none">Cửa hàng</a></li>
            <li class="breadcrumb-item active" aria-current="page">Đơn hàng & Lộ trình vận chuyển</li>
        </ol>
    </nav>
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h2 class="fw-bold mb-1">
                <?php echo ($donhang_tracuu != null) ? 'Chi tiết Đơn hàng & Lộ trình giao' : 'Đơn hàng của tôi'; ?>
            </h2>
            <p class="text-secondary small mb-0">Theo dõi lộ trình vận chuyển thực tế, tem niêm phong và bảo hành phần cứng chính hãng</p>
        </div>
        <div class="d-flex align-items-center gap-2">
            <?php if(!isset($_SESSION["khachhang"])){ ?>
                <a href="index.php?action=dangnhap" class="btn btn-ui-outline btn-sm">
                    Đăng nhập tài khoản &rarr;
                </a>
            <?php } else { ?>
                <a href="index.php?action=hoso" class="btn btn-ui-outline btn-sm d-inline-flex align-items-center gap-1">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>
                    Hồ sơ của tôi
                </a>
            <?php } ?>
        </div>
    </div>
</div>

<?php if(isset($_SESSION["login_notice"])){ ?>
    <div class="alert alert-info alert-dismissible fade show rounded-3 mb-4 border-0 shadow-sm">
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        <?php echo $_SESSION["login_notice"]; unset($_SESSION["login_notice"]); ?>
    </div>
<?php } ?>

<?php if($donhang_tracuu != null){ ?>
    <div class="mb-3">
        <a href="index.php?action=thongtin" class="btn btn-sm btn-outline-secondary rounded-pill px-3 d-inline-flex align-items-center gap-2 bg-white shadow-sm border">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m15 18-6-6 6-6"/></svg>
            Quay lại danh sách đơn hàng
        </a>
    </div>

    <div class="card border-0 shadow-sm rounded-4 bg-white mb-4 overflow-hidden">
        <div class="card-header bg-white py-3 px-4 border-bottom d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
                <span class="badge bg-light text-secondary border me-2 font-monospace">DH<?php echo str_pad($donhang_tracuu["id"], 6, "0", STR_PAD_LEFT); ?></span>
                <span class="small text-muted">Ngày đặt: <?php echo date("d/m/Y H:i", strtotime($donhang_tracuu["ngay"])); ?> &bull; Mã vận đơn: <strong class="text-primary font-monospace"><?php echo $donhang_tracuu["mavandon"] ?? ("UI-EXP-" . $donhang_tracuu["id"]); ?></strong></span>
            </div>
            <div class="d-flex align-items-center gap-2">
                <?php 
                switch($donhang_tracuu["trangthaitt"]){
                    case 1:
                        echo '<span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2 rounded-pill">Đã xác nhận / Đang đóng gói</span>';
                        break;
                    case 2:
                        echo '<span class="badge bg-info-subtle text-info border border-info-subtle px-3 py-2 rounded-pill">Đang giao hàng (In Transit)</span>';
                        break;
                    case 3:
                        echo '<span class="badge bg-primary-subtle text-primary border border-primary-subtle px-3 py-2 rounded-pill">Giao thành công (Hoàn tất)</span>';
                        break;
                    case 4:
                        echo '<span class="badge bg-danger-subtle text-danger border border-danger-subtle px-3 py-2 rounded-pill">Đã hủy đơn hàng</span>';
                        break;
                    default:
                        echo '<span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle px-3 py-2 rounded-pill">Chờ xác nhận</span>';
                        break;
                }
                ?>

                <?php if($donhang_tracuu["trangthaitt"] == 0 && isset($_SESSION["khachhang"]) && $_SESSION["khachhang"]["id"] == $donhang_tracuu["nguoidung_id"]): ?>
                    <button type="button" class="btn btn-outline-danger btn-sm rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#modalHuyDon">
                        Hủy đơn hàng
                    </button>
                <?php endif; ?>
            </div>
        </div>

        <div class="p-4 bg-light border-bottom">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                <h6 class="fw-bold text-dark mb-0">Lộ trình giao hàng trực tuyến (Tracking Timeline):</h6>
                <div class="d-flex align-items-center gap-2">
                    <span class="badge bg-secondary-subtle text-secondary border px-2 py-1" style="font-size: 11px;">Mô phỏng báo cáo:</span>
                    <?php if($donhang_tracuu["trangthaitt"] == 0 || $donhang_tracuu["trangthaitt"] == 1): ?>
                        <a href="index.php?action=giadap_giaohang&dhid=<?php echo $donhang_tracuu['id']; ?>&target=2" class="btn btn-sm btn-info text-white rounded-pill px-3 py-1 shadow-sm fw-semibold" style="font-size: 11px;">
                            Bắt đầu giao (In Transit) &rarr;
                        </a>
                    <?php elseif($donhang_tracuu["trangthaitt"] == 2): ?>
                        <a href="index.php?action=giadap_giaohang&dhid=<?php echo $donhang_tracuu['id']; ?>&target=3" class="btn btn-sm btn-success text-white rounded-pill px-3 py-1 shadow-sm fw-semibold" style="font-size: 11px;">
                            Shipper giao thành công &rarr;
                        </a>
                    <?php elseif($donhang_tracuu["trangthaitt"] == 3): ?>
                        <a href="index.php?action=giadap_giaohang&dhid=<?php echo $donhang_tracuu['id']; ?>&target=1" class="btn btn-sm btn-outline-secondary rounded-pill px-2 py-1" style="font-size: 11px;" title="Reset về trạng thái Đang đóng gói để test lại chu trình">
                            Đặt lại trạng thái đóng gói
                        </a>
                    <?php endif; ?>
                </div>
            </div>
            <?php if($donhang_tracuu["trangthaitt"] == 4): ?>
                <div class="alert alert-danger mb-0 rounded-3 d-flex align-items-center p-3 border-danger bg-white">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="me-3 text-danger"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
                    <div>
                        <strong class="d-block text-danger">ĐƠN HÀNG ĐÃ BỊ HỦY</strong>
                        <span class="small text-secondary">Lý do: <?php echo htmlspecialchars($donhang_tracuu["lydohuy"] ?: 'Khách hàng hủy'); ?> &bull; Toàn bộ số lượng tồn kho đã được tự động hoàn trả lại hệ thống.</span>
                    </div>
                </div>
            <?php else: ?>
                <div class="row text-center g-2 mb-3">
                    <div class="col-3">
                        <div class="p-3 rounded-3 <?php echo ($donhang_tracuu["trangthaitt"] >= 0) ? 'bg-white shadow-sm border border-primary text-primary' : 'bg-white text-muted border'; ?>">
                            <span class="badge rounded-circle <?php echo ($donhang_tracuu["trangthaitt"] >= 0) ? 'bg-primary text-white' : 'bg-secondary text-white'; ?> mb-2" style="width: 24px; height: 24px; line-height: 18px;">1</span>
                            <span class="small d-block fw-semibold text-dark">Tiếp nhận</span>
                            <small class="text-muted" style="font-size: 11px;">Đơn tạo thành công</small>
                        </div>
                    </div>
                    <div class="col-3">
                        <div class="p-3 rounded-3 <?php echo ($donhang_tracuu["trangthaitt"] >= 1) ? 'bg-white shadow-sm border border-primary text-primary' : 'bg-white text-muted border'; ?>">
                            <span class="badge rounded-circle <?php echo ($donhang_tracuu["trangthaitt"] >= 1) ? 'bg-primary text-white' : 'bg-secondary text-white'; ?> mb-2" style="width: 24px; height: 24px; line-height: 18px;">2</span>
                            <span class="small d-block fw-semibold text-dark">Đóng gói</span>
                            <small class="text-muted" style="font-size: 11px;">Soạn kho & dán tem</small>
                        </div>
                    </div>
                    <div class="col-3">
                        <div class="p-3 rounded-3 <?php echo ($donhang_tracuu["trangthaitt"] >= 2) ? 'bg-white shadow-sm border border-info text-info' : 'bg-white text-muted border'; ?>">
                            <span class="badge rounded-circle <?php echo ($donhang_tracuu["trangthaitt"] >= 2) ? 'bg-info text-white' : 'bg-secondary text-white'; ?> mb-2" style="width: 24px; height: 24px; line-height: 18px;">3</span>
                            <span class="small d-block fw-semibold text-dark">Đang giao</span>
                            <small class="text-muted" style="font-size: 11px;">Shipper vận chuyển</small>
                        </div>
                    </div>
                    <div class="col-3">
                        <div class="p-3 rounded-3 <?php echo ($donhang_tracuu["trangthaitt"] >= 3) ? 'bg-white shadow-sm border border-success text-success' : 'bg-white text-muted border'; ?>">
                            <span class="badge rounded-circle <?php echo ($donhang_tracuu["trangthaitt"] >= 3) ? 'bg-success text-white' : 'bg-secondary text-white'; ?> mb-2" style="width: 24px; height: 24px; line-height: 18px;">4</span>
                            <span class="small d-block fw-semibold text-dark">Hoàn tất</span>
                            <small class="text-muted" style="font-size: 11px;">Giao hàng thành công</small>
                        </div>
                    </div>
                </div>

                <?php if($donhang_tracuu["trangthaitt"] == 2): ?>
                    <div class="card border border-primary-subtle bg-primary-subtle rounded-3 p-3 mb-3 shadow-sm">
                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                            <div>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="badge bg-primary text-white">ĐANG GIAO HỎA TỐC</span>
                                    <span class="small fw-semibold text-dark">Shipper đang trên đường giao hàng đến bạn</span>
                                </div>
                                <p class="text-secondary small mb-0 mt-1">
                                    Khi shipper bàn giao thiết bị, quý khách vui lòng kiểm tra tem bảo hành chính hãng 24 tháng nguyên vẹn và bấm nút xác nhận bên cạnh để hoàn tất đơn hàng.
                                </p>
                            </div>
                            <div>
                                <form method="post" action="index.php" onsubmit="return confirm('Bạn xác nhận đã nhận được kiện hàng và tem niêm phong bảo hành nguyên vẹn?');">
                                    <input type="hidden" name="action" value="khach_danhanhang">
                                    <input type="hidden" name="txtdonhang_id" value="<?php echo $donhang_tracuu['id']; ?>">
                                    <button type="submit" class="btn btn-primary rounded-pill px-3 py-2 fw-semibold btn-sm shadow-sm">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" class="me-1"><polyline points="20 6 9 17 4 12"/></svg>
                                        Đã nhận được hàng (Xác nhận hoàn tất)
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                <?php elseif($donhang_tracuu["trangthaitt"] == 3): ?>
                    <div class="alert alert-success d-flex align-items-center justify-content-between flex-wrap gap-2 p-3 rounded-3 mb-3 border-success-subtle bg-success-subtle shadow-sm">
                        <div class="d-flex align-items-center gap-2">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" class="text-success"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                            <div>
                                <strong class="text-success-emphasis">ĐƠN HÀNG ĐÃ GIAO THÀNH CÔNG VÀ HOÀN TẤT</strong>
                                <div class="small text-secondary">Thiết bị đã được kích hoạt bảo hành điện tử 24 tháng theo số Serial bên dưới. Quý khách có thể gửi đánh giá chất lượng sản phẩm.</div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

                <div class="bg-white rounded-3 border p-3 mb-3">
                    <h6 class="fw-bold text-dark small mb-3">Nhật ký hành trình kiện hàng (Audit Timeline):</h6>
                    <ul class="list-unstyled mb-0 position-relative ps-3 border-start border-2 border-primary" style="margin-left: 10px;">
                        <li class="mb-3 position-relative">
                            <span class="position-absolute bg-primary rounded-circle" style="width: 10px; height: 10px; left: -19px; top: 4px;"></span>
                            <div class="small fw-bold text-dark"><?php echo date("d/m/Y H:i", strtotime($donhang_tracuu["ngay"])); ?></div>
                            <div class="small text-secondary">Đơn hàng được tiếp nhận và xác thực thanh toán <?php echo $donhang_tracuu["phuongthuctt"]; ?> thành công trên hệ thống UI Store.</div>
                        </li>
                        <li class="mb-3 position-relative">
                            <span class="position-absolute <?php echo ($donhang_tracuu["trangthaitt"] >= 1) ? 'bg-primary' : 'bg-secondary'; ?> rounded-circle" style="width: 10px; height: 10px; left: -19px; top: 4px;"></span>
                            <div class="small fw-bold text-dark"><?php echo date("d/m/Y H:i", strtotime($donhang_tracuu["ngay"] . " + 45 minutes")); ?></div>
                            <div class="small text-secondary">Kho tổng UI Store (Tân Bình, TP.HCM) hoàn tất kiểm định chất lượng, dán tem bảo hành 24 tháng và niêm phong kiện hàng.</div>
                        </li>
                        <li class="mb-3 position-relative">
                            <span class="position-absolute <?php echo ($donhang_tracuu["trangthaitt"] >= 2) ? 'bg-info' : 'bg-secondary'; ?> rounded-circle" style="width: 10px; height: 10px; left: -19px; top: 4px;"></span>
                            <div class="small fw-bold text-dark"><?php echo date("d/m/Y H:i", strtotime($donhang_tracuu["ngay"] . " + 90 minutes")); ?></div>
                            <div class="small text-secondary">Bàn giao đối tác giao vận hỏa tốc UI Express: <strong><?php echo htmlspecialchars($donhang_tracuu["shipper_ten"] ?: 'Nguyễn Văn Giao'); ?></strong> (Biển số xe: 59-X1 889.92). Shipper đang trên tuyến đường giao đến bạn.</div>
                        </li>
                        <?php if($donhang_tracuu["trangthaitt"] == 3): ?>
                            <li class="position-relative">
                                <span class="position-absolute bg-success rounded-circle" style="width: 10px; height: 10px; left: -19px; top: 4px;"></span>
                                <div class="small fw-bold text-dark"><?php echo date("d/m/Y H:i", strtotime($donhang_tracuu["ngay"] . " + 3 hours")); ?></div>
                                <div class="small text-success fw-medium">Giao hàng thành công. Khách hàng đã nhận nguyên vẹn tem bảo hành và ký biên bản bàn giao thiết bị.</div>
                            </li>
                        <?php endif; ?>
                    </ul>
                </div>

                <div class="p-3 bg-white rounded-3 border">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2">
                        <div>
                            <span class="text-muted small">Shipper phụ trách: </span>
                            <strong><?php echo htmlspecialchars($donhang_tracuu["shipper_ten"] ?: 'Nguyễn Văn Giao (UI Express)'); ?></strong> &bull; 
                            <a href="tel:<?php echo $donhang_tracuu['shipper_sdt'] ?: '0988112233'; ?>" class="btn btn-sm btn-outline-success rounded-pill px-3 py-0 ms-2" style="font-size: 0.8rem;">
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="me-1"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                                Gọi Shipper: <?php echo htmlspecialchars($donhang_tracuu["shipper_sdt"] ?: '0988112233'); ?>
                            </a>
                        </div>
                        <span class="badge bg-success-subtle text-success border border-success-subtle">Hỏa tốc nội thành 2H</span>
                    </div>
                    <div id="customer_tracking_map" style="height: 230px; width: 100%; border-radius: 8px;"></div>
                </div>
            <?php endif; ?>
        </div>

        <div class="card-body p-4">
            <div class="row g-3 mb-3 pb-3 border-bottom small">
                <div class="col-md-4">
                    <span class="text-muted d-block">Người nhận hàng:</span>
                    <strong><?php echo htmlspecialchars($donhang_tracuu["hoten"] ?? "Khách hàng"); ?></strong>
                </div>
                <div class="col-md-4">
                    <span class="text-muted d-block">Số điện thoại liên hệ:</span>
                    <span class="font-monospace fw-bold"><?php echo htmlspecialchars($donhang_tracuu["sodienthoai"] ?? ""); ?></span>
                </div>
                <div class="col-md-4">
                    <span class="text-muted d-block">Địa chỉ giao hàng:</span>
                    <span><?php echo htmlspecialchars($donhang_tracuu["diachi"] ?? "Nhận tại showroom"); ?></span>
                </div>
            </div>

            <h6 class="fw-bold mb-2">Danh sách thiết bị:</h6>
            <div class="table-responsive mb-3">
                <table class="table table-bordered table-sm align-middle mb-0">
                    <thead class="table-light small">
                        <tr>
                            <th>Tên sản phẩm</th>
                            <th class="text-end" style="width: 140px;">Đơn giá</th>
                            <th class="text-center" style="width: 70px;">SL</th>
                            <th class="text-end" style="width: 150px;">Thành tiền</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($donhangct as $item): ?>
                            <tr>
                                <td>
                                    <a class="text-decoration-none text-dark fw-semibold" href="index.php?action=detail&id=<?php echo $item["mhid"]; ?>">
                                        <?php echo $item["tenmathang"]; ?>
                                    </a>
                                </td>
                                <td class="text-end font-monospace"><?php echo number_format($item["dongia"]); ?> đ</td>
                                <td class="text-center font-monospace">&times; <?php echo $item["soluong"]; ?></td>
                                <td class="text-end fw-bold text-dark font-monospace"><?php echo number_format($item["thanhtien"]); ?> đ</td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot class="small">
                        <?php if($donhang_tracuu["voucher_giam"] > 0){ ?>
                            <tr class="text-success">
                                <td colspan="3" class="text-end">Voucher giảm giá:</td>
                                <td class="text-end fw-bold">-<?php echo number_format($donhang_tracuu["voucher_giam"]); ?> đ</td>
                            </tr>
                        <?php } ?>
                        <tr>
                            <td colspan="3" class="text-end fw-bold">Tổng thanh toán:</td>
                            <td class="text-end fw-bold text-danger fs-6 font-monospace"><?php echo number_format($donhang_tracuu["tongtien"]); ?> đ</td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <?php if(!empty($ds_ky_tragop)): ?>
                <?php 
                $tong_chua_dong = 0;
                $earliest_ky_thu = 999999;
                $now_ts = time();
                foreach($ds_ky_tragop as $k){
                    if($k["trangthai"] == 0){
                        $tong_chua_dong++;
                        if($k["ky_thu"] < $earliest_ky_thu){
                            $earliest_ky_thu = $k["ky_thu"];
                        }
                    }
                }
                $is_tat_toan = ($tong_chua_dong == 0 && count($ds_ky_tragop) > 0);
                ?>
                <div class="card border rounded-3 p-3 bg-light mb-3">
                    <?php if($is_tat_toan): ?>
                        <div class="alert alert-success d-flex align-items-center gap-2 py-2 px-3 rounded-3 mb-2 small fw-medium">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                            <div>Hợp đồng trả góp đã tất toán 100%. Toàn bộ thông báo nhắc nợ định kỳ đã được khóa hoàn toàn.</div>
                        </div>
                    <?php endif; ?>
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h6 class="fw-bold text-dark mb-0">Lịch trả góp định kỳ hàng tháng (Kỳ hạn <?php echo count($ds_ky_tragop); ?> tháng):</h6>
                        <span class="badge <?php echo $is_tat_toan ? 'bg-success text-white' : 'bg-warning text-dark'; ?>"><?php echo $is_tat_toan ? 'ĐÃ TẤT TOÁN 100%' : 'Lãi suất 0%'; ?></span>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-sm table-bordered bg-white align-middle mb-0 small">
                            <thead class="table-light">
                                <tr>
                                    <th>Kỳ</th>
                                    <th class="text-end">Tiền gốc kỳ</th>
                                    <th class="text-end">Phí phạt trễ</th>
                                    <th class="text-center">Hạn nộp</th>
                                    <th class="text-center">Trạng thái</th>
                                    <th class="text-center">Thanh toán</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($ds_ky_tragop as $ky): ?>
                                    <?php 
                                    $due_time = strtotime($ky["ngay_denhan"]);
                                    $diff = floor(($now_ts - $due_time) / 86400);
                                    $phi_phat_ky = 0;
                                    if($ky["trangthai"] == 0 && $diff > 3){
                                        $phi_phat_ky = ($diff > 10) ? 100000 : 50000;
                                    }
                                    $tong_ky_tien = $ky["sotien"] + $phi_phat_ky;
                                    $is_earliest = ($ky["ky_thu"] == $earliest_ky_thu);
                                    ?>
                                    <tr>
                                        <td class="fw-bold font-monospace">Kỳ <?php echo $ky["ky_thu"]; ?></td>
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
                                                <span class="badge bg-success-subtle text-success">Đã đóng</span>
                                            <?php elseif($diff > 3): ?>
                                                <span class="badge bg-danger-subtle text-danger">Quá hạn <?php echo $diff; ?> ngày</span>
                                            <?php elseif($diff > 0): ?>
                                                <span class="badge bg-warning-subtle text-warning-emphasis">Trễ <?php echo $diff; ?> ngày</span>
                                            <?php elseif($diff == 0): ?>
                                                <span class="badge bg-info-subtle text-info-emphasis">Đến hạn hôm nay</span>
                                            <?php else: ?>
                                                <span class="badge bg-secondary-subtle text-secondary">Chờ đóng tiền</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-center">
                                            <?php if($ky["trangthai"] == 1): ?>
                                                <span class="text-success small fw-semibold">&check; Đã hoàn tất</span>
                                            <?php elseif($is_earliest): ?>
                                                <button type="button" class="btn btn-outline-primary btn-sm rounded-pill px-3 fw-semibold" onclick="moThanhToanKy('<?php echo $ky['id']; ?>', '<?php echo $ky['ky_thu']; ?>', '<?php echo $tong_ky_tien; ?>', '<?php echo $donhang_tracuu['id']; ?>', '<?php echo $hs_tg['id'] ?? 0; ?>', '<?php echo $phi_phat_ky; ?>')">
                                                    Thanh toán kỳ này
                                                </button>
                                            <?php else: ?>
                                                <button type="button" class="btn btn-light border text-secondary btn-sm rounded-pill px-2.5 fw-medium disabled" title="Quy tắc FIFO: Cần hoàn tất Kỳ <?php echo $earliest_ky_thu; ?> trước">
                                                    <span style="font-size: 11px;">Khóa (Đóng Kỳ <?php echo $earliest_ky_thu; ?> trước)</span>
                                                </button>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            <?php endif; ?>

            <?php if(!empty($dsbaohanh)){ ?>
                <div class="p-3 bg-light rounded border small">
                    <strong class="text-success d-block mb-2">Mã Serial bảo hành điện tử chính hãng 24 tháng:</strong>
                    <div class="row g-2">
                        <?php foreach($dsbaohanh as $bh): ?>
                            <div class="col-md-6">
                                &bull; <?php echo $bh["tenmathang"]; ?>: <span class="badge bg-dark font-monospace"><?php echo $bh["maserial"]; ?></span> (Hạn đến <?php echo date("d/m/Y", strtotime($bh["ngayhethan"])); ?>)
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>
<?php } else { ?>
    <?php if(!isset($_SESSION["khachhang"])){ ?>
        <div class="card p-4 border rounded-4 bg-white mb-4 shadow-sm">
            <div class="d-flex align-items-center gap-2 mb-3 pb-2 border-bottom">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="text-primary"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                <h5 class="fw-bold mb-0">Tra cứu vận đơn & Lộ trình giao hàng</h5>
            </div>
            <form method="get" action="index.php">
                <input type="hidden" name="action" value="thongtin">
                <div class="row g-2 align-items-end">
                    <div class="col-md-5">
                        <label class="form-label small fw-semibold text-secondary">Mã đơn hàng (ví dụ: 1 hoặc DH000001)</label>
                        <input type="text" class="form-control" name="txtmadon" value="<?php echo htmlspecialchars($_REQUEST['txtmadon'] ?? ''); ?>" placeholder="Nhập mã đơn hàng..." required>
                    </div>
                    <div class="col-md-5">
                        <label class="form-label small fw-semibold text-secondary">Số điện thoại đặt hàng</label>
                        <input type="text" class="form-control" name="txtsodt" value="<?php echo htmlspecialchars($_REQUEST['txtsodt'] ?? ''); ?>" placeholder="Nhập số điện thoại...">
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-ui-black w-100 py-2">
                            Tra cứu đơn
                        </button>
                    </div>
                </div>
            </form>
            <div class="mt-3 p-3 bg-light rounded-3 text-secondary small d-flex align-items-center justify-content-between">
                <span>Bạn đã có tài khoản UI Store? Đăng nhập để tự động xem toàn bộ lịch sử đơn hàng.</span>
                <a href="index.php?action=dangnhap" class="btn btn-sm btn-outline-dark rounded-pill px-3">Đăng nhập ngay</a>
            </div>
        </div>
    <?php } else { ?>
        <div class="card p-4 border rounded-4 bg-white shadow-sm mb-4">
            <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom flex-wrap gap-2">
                <div class="d-flex align-items-center gap-2">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="text-primary"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/><path d="M3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
                    <h5 class="fw-bold mb-0">Quản lý Đơn hàng của bạn</h5>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <a href="index.php" class="btn btn-sm btn-ui-black rounded-pill px-3">
                        + Mua thêm thiết bị
                    </a>
                </div>
            </div>

            <?php if(!empty($donhang) && count($donhang) > 0){ ?>
                <div class="d-flex flex-column gap-3">
                    <?php foreach($donhang as $d): ?>
                        <div class="card border rounded-3 p-3 p-md-4 shadow-sm bg-white hover-shadow transition">
                            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 pb-2 mb-3 border-bottom">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="badge bg-light text-dark font-monospace border px-2 py-1">DH<?php echo str_pad($d["id"], 6, "0", STR_PAD_LEFT); ?></span>
                                    <span class="text-secondary small">&bull; Ngày đặt: <?php echo date("d/m/Y H:i", strtotime($d["ngay"])); ?></span>
                                </div>
                                <div class="d-flex align-items-center gap-2">
                                    <?php 
                                    switch($d["trangthaitt"]){
                                        case 1:
                                            echo '<span class="badge bg-success-subtle text-success border border-success-subtle px-2.5 py-1 rounded-pill">Đã xác nhận / Đóng gói</span>';
                                            break;
                                        case 2:
                                            echo '<span class="badge bg-info-subtle text-info border border-info-subtle px-2.5 py-1 rounded-pill">Đang giao hàng (In Transit)</span>';
                                            break;
                                        case 3:
                                            echo '<span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2.5 py-1 rounded-pill">Giao thành công</span>';
                                            break;
                                        case 4:
                                            echo '<span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2.5 py-1 rounded-pill">Đã hủy</span>';
                                            break;
                                        default:
                                            echo '<span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle px-2.5 py-1 rounded-pill">Chờ xử lý</span>';
                                            break;
                                    }
                                    ?>
                                </div>
                            </div>

                            <div class="row align-items-center g-3">
                                <div class="col-md-7">
                                    <?php if(isset($d["items"]) && count($d["items"]) > 0): ?>
                                        <div class="d-flex flex-column gap-2">
                                            <?php foreach($d["items"] as $it): ?>
                                                <div class="d-flex align-items-center gap-2">
                                                    <img src="../<?php echo $it['hinhanh']; ?>" class="rounded border p-1 bg-light" style="width: 44px; height: 44px; object-fit: contain;">
                                                    <div class="overflow-hidden">
                                                        <a href="index.php?action=detail&id=<?php echo $it['mhid']; ?>" class="text-decoration-none text-dark fw-semibold small d-block text-truncate">
                                                            <?php echo $it['tenmathang']; ?>
                                                        </a>
                                                        <span class="text-secondary small">&times; <?php echo $it['soluong']; ?> &bull; <strong class="text-dark font-monospace"><?php echo number_format($it['dongia']); ?> đ</strong></span>
                                                    </div>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>
                                    <?php endif; ?>
                                    <div class="text-secondary small mt-2">
                                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="me-1"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
                                        Giao đến: <?php echo htmlspecialchars($d["diachi"] ?? "Nhận tại showroom"); ?>
                                    </div>
                                </div>
                                <div class="col-md-5 text-md-end border-start-md">
                                    <div class="text-secondary small">Phương thức: 
                                        <strong>
                                            <?php 
                                            if($d["phuongthuctt"] == "VNPAY") echo "VNPAY QR";
                                            elseif($d["phuongthuctt"] == "TRAGOP") echo "Trả góp 0% (" . $d["tragop_kyhan"] . " tháng)";
                                            else echo "COD (Tiền mặt)";
                                            ?>
                                        </strong>
                                    </div>
                                    <div class="fs-5 fw-bold text-danger font-monospace my-1">
                                        <?php echo number_format($d["tongtien"]); ?> đ
                                    </div>
                                    <div class="mt-2 d-flex justify-content-md-end gap-2">
                                        <a href="index.php?action=thongtin&dhid=<?php echo $d['id']; ?>" class="btn btn-ui-black btn-sm rounded-pill px-3 py-1 fw-medium">
                                            Theo dõi lộ trình & Chi tiết &rarr;
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php } else { ?>
                <div class="py-5 text-center text-muted">
                    <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" class="mx-auto mb-3 text-secondary"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/><path d="M3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
                    <h5 class="fw-bold text-dark mb-1">Bạn chưa có đơn đặt hàng nào</h5>
                    <p class="small text-secondary mb-3">Khám phá các thiết bị mạng UniFi, Cisco, MikroTik thế hệ mới và đặt hàng ngay.</p>
                    <a href="index.php" class="btn btn-ui-black btn-sm rounded-pill px-4 py-2">
                        Khám phá kho thiết bị &rarr;
                    </a>
                </div>
            <?php } ?>
        </div>
    <?php } ?>
<?php } ?>

<div class="modal fade" id="modalHuyDon" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            <div class="modal-header border-bottom">
                <h5 class="modal-title fw-bold text-danger">Xác nhận hủy đơn hàng</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="post" action="index.php">
                <input type="hidden" name="action" value="huydon">
                <input type="hidden" name="txtdonhang_id" value="<?php echo $donhang_tracuu['id'] ?? 0; ?>">
                <div class="modal-body p-4">
                    <p class="text-dark">Bạn có chắc chắn muốn hủy đơn hàng <strong>DH<?php echo str_pad($donhang_tracuu['id'] ?? 0, 6, "0", STR_PAD_LEFT); ?></strong>?</p>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Lý do hủy đơn:</label>
                        <select class="form-select" name="txtlydohuy" required>
                            <option value="Khách muốn đổi sang thiết bị khác">Tôi muốn đổi sang thiết bị mạng khác</option>
                            <option value="Khách muốn thay đổi địa chỉ nhận hàng">Tôi muốn thay đổi địa chỉ nhận hàng</option>
                            <option value="Khách chưa có nhu cầu mua vào lúc này">Tôi tạm thời chưa có nhu cầu mua</option>
                            <option value="Khách tìm được phương án khác">Tôi tìm được phương án khác</option>
                        </select>
                    </div>
                    <div class="alert alert-light border small text-muted mb-0">
                        Khi hủy, toàn bộ số lượng thiết bị sẽ được <strong>hoàn trả tự động</strong> vào kho hàng UI Store.
                    </div>
                </div>
                <div class="modal-footer border-top">
                    <button type="button" class="btn btn-light border rounded-pill" data-bs-dismiss="modal">Không hủy</button>
                    <button type="submit" class="btn btn-danger rounded-pill fw-semibold">Xác nhận hủy đơn</button>
                </div>
            </form>
        </div>
    </div>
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
                <div class="d-flex align-items-center justify-content-between p-3 bg-light rounded-3 border mb-3">
                    <span class="text-secondary small">Số tiền cần thanh toán kỳ này:</span>
                    <strong id="lblTongTienKy" class="text-danger fs-5 font-monospace">0 đ</strong>
                </div>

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
                            <input type="hidden" name="redirect" value="thongtin">
                            <input type="hidden" name="tg_id" id="inpVietQRTgId" value="0">
                            <input type="hidden" name="ky_id" id="inpVietQRKyId" value="0">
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
                                <input type="hidden" name="redirect" value="thongtin">
                                <input type="hidden" name="tg_id" id="inpCashTgId" value="0">
                                <input type="hidden" name="ky_id" id="inpCashKyId" value="0">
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
    if (!tgId) tgId = 0;
    if (!phiPhat) phiPhat = 0;
    document.getElementById("inpVietQRKyId").value = kyId;
    document.getElementById("inpVietQRDhId").value = dhId;
    document.getElementById("inpVietQRTgId").value = tgId;

    document.getElementById("inpVnpayKyId").value = kyId;
    document.getElementById("inpVnpayTgId").value = tgId;
    document.getElementById("inpVnpayDhId").value = dhId;
    document.getElementById("inpVnpaySoTien").value = soTien;
    document.getElementById("inpVnpayKyThu").value = kyThu;

    document.getElementById("inpCashKyId").value = kyId;
    document.getElementById("inpCashTgId").value = tgId;
    document.getElementById("inpCashDhId").value = dhId;

    var formattedMoney = Number(soTien).toLocaleString("vi-VN") + " đ";
    document.getElementById("lblTongTienKy").innerText = formattedMoney;
    document.getElementById("lblModalSubtitle").innerText = "Kỳ " + kyThu + " - Đơn hàng #DH" + String(dhId).padStart(6, '0') + (phiPhat > 0 ? " (Đã gồm phí phạt trễ hạn)" : "");

    var noiDung = "DH" + dhId + " KY" + kyThu;
    document.getElementById("lblQRNoiDung").innerText = noiDung;
    document.getElementById("lblMaPhieuThu").innerText = "PT-DH" + String(dhId).padStart(6, '0') + "-K" + kyThu;

    var qrUrl = "https://img.vietqr.io/image/vietinbank-113366668888-compact2.png?amount=" + soTien + "&addInfo=" + encodeURIComponent(noiDung) + "&accountName=UI%20STORE%20VIETNAM";
    document.getElementById("imgVietQR").src = qrUrl;

    var myModal = new bootstrap.Modal(document.getElementById('modalThanhToanKy'));
    myModal.show();
}

<?php if(isset($donhang_tracuu) && $donhang_tracuu != null && $donhang_tracuu["trangthaitt"] != 4): ?>
document.addEventListener("DOMContentLoaded", function() {
    var mapEl = document.getElementById('customer_tracking_map');
    if (!mapEl) return;

    var khoLat = 10.7769;
    var khoLng = 106.7009;
    var khachLat = 10.8231;
    var khachLng = 106.6297;

    var map = L.map('customer_tracking_map').setView([10.8000, 106.6653], 12);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 18,
        attribution: '&copy; OpenStreetMap'
    }).addTo(map);

    L.marker([khoLat, khoLng]).addTo(map)
        .bindPopup("<strong>Kho tổng UI Store</strong><br>Q.1, TP.HCM").openPopup();

    L.marker([khachLat, khachLng]).addTo(map)
        .bindPopup("<strong>Địa chỉ giao của bạn</strong><br><?php echo htmlspecialchars(addslashes($donhang_tracuu['diachi'] ?? 'Nhà khách hàng')); ?>");

    var latlngs = [
        [khoLat, khoLng],
        [10.7920, 106.6800],
        [10.8080, 106.6500],
        [khachLat, khachLng]
    ];
    var polyline = L.polyline(latlngs, {color: '#2563eb', weight: 4, dashArray: '6, 6'}).addTo(map);
    map.fitBounds(polyline.getBounds(), {padding: [30, 30]});
});
<?php endif; ?>
</script>

<?php 
include("inc/bottom.php"); 
?>