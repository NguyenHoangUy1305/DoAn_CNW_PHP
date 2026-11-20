<?php 
include("inc/top.php"); 
require_once("../model/tragop.php");
$tongtam = tinhtiengiohang();
$tiengiam = isset($_SESSION['voucher']) ? $_SESSION['voucher']['tiengiam'] : 0;
$tongtien = max(0, $tongtam - $tiengiam);
$duDieuKienTraGop = ($tongtien >= 3000000);

$tg_model = new TRAGOP();
$is_blacklisted = (isset($_SESSION["khachhang"])) ? $tg_model->kiemtrablacklist($_SESSION["khachhang"]["id"]) : false;
?>

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<div class="mb-4">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.php" class="text-decoration-none">Cửa hàng</a></li>
            <li class="breadcrumb-item"><a href="index.php?action=giohang" class="text-decoration-none">Giỏ hàng</a></li>
            <li class="breadcrumb-item active" aria-current="page">Xác nhận thanh toán & Bảo hành</li>
        </ol>
    </nav>
    <h2 class="fw-bold">Thanh toán đơn hàng</h2>
</div>

<form method="post" enctype="multipart/form-data" action="index.php" id="formCheckout" onsubmit="return kiemTraForm()">
    <input type="hidden" name="action" value="luudonhang">
    <input type="hidden" name="txtvouchergiam" value="<?php echo $tiengiam; ?>">

    <div class="row g-5">
        <div class="col-lg-7">
            <div class="card p-4 border rounded-3 bg-white mb-4 shadow-sm">
                <h5 class="fw-bold mb-3 text-dark">1. Thông tin giao nhận thiết bị</h5>
                
                <?php if(isset($_SESSION["khachhang"])){ ?>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Họ và tên</label>
                        <input type="text" class="form-control" name="txthoten" value="<?php echo $_SESSION["khachhang"]["hoten"]; ?>" readonly>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Email nhận hóa đơn & bảo hành</label>
                            <input type="email" class="form-control" name="txtemail" value="<?php echo $_SESSION["khachhang"]["email"]; ?>" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Số điện thoại</label>
                            <input type="text" class="form-control" name="txtsodienthoai" value="<?php echo $_SESSION["khachhang"]["sodienthoai"]; ?>" readonly>
                        </div>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Địa chỉ giao thiết bị *</label>
                        <textarea class="form-control" rows="2" id="txtdiachi" name="txtdiachi" required placeholder="Nhập địa chỉ nhận hàng chi tiết"><?php echo $diachi["diachi"] ?? ""; ?></textarea>
                    </div>
                <?php } else { ?>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Họ và tên người nhận *</label>
                        <input type="text" class="form-control" name="txthoten" required placeholder="Ví dụ: Nguyễn Văn A">
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Email nhận hóa đơn & bảo hành *</label>
                            <input type="email" class="form-control" name="txtemail" required placeholder="name@example.com">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Số điện thoại liên hệ *</label>
                            <input type="tel" class="form-control font-monospace" name="txtsodienthoai" maxlength="10" pattern="0[0-9]{9}" title="Số điện thoại gồm 10 chữ số" required placeholder="0912345678">
                        </div>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Địa chỉ giao hàng chi tiết *</label>
                        <textarea class="form-control" rows="2" id="txtdiachi" name="txtdiachi" required placeholder="Số nhà, tên đường, phường/xã, quận/huyện, tỉnh/thành phố"></textarea>
                    </div>
                <?php } ?>

                <div class="my-3">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <label class="form-label small fw-semibold text-dark mb-0">
                            Định vị vị trí giao hàng qua Bản đồ (OpenStreetMap):
                        </label>
                        <small class="text-muted fst-italic">Nhấp vào bản đồ để tự động điền địa chỉ</small>
                    </div>
                    <div id="mapDelivery" style="height: 240px; border-radius: 8px; border: 1px solid #cbd5e1;"></div>
                </div>

                <div class="mb-0">
                    <label class="form-label small fw-semibold">Ghi chú đơn hàng (nếu có)</label>
                    <input type="text" class="form-control" name="txtghichu" placeholder="Yêu cầu cấu hình IP trước, giờ giao nhận...">
                </div>
            </div>

            <div class="card p-4 border rounded-3 bg-white shadow-sm">
                <h5 class="fw-bold mb-3 text-dark">2. Chọn phương thức thanh toán</h5>
                
                <div class="list-group mb-3">
                    <label class="list-group-item list-group-item-action p-3 d-flex align-items-start gap-3">
                        <input class="form-check-input mt-1" type="radio" name="optphuongthuc" id="radCOD" value="COD" checked onchange="chonPhuongThuc('COD')">
                        <div class="w-100">
                            <div class="d-flex justify-content-between align-items-center">
                                <strong class="text-dark">Thanh toán khi nhận hàng (COD & VietQR)</strong>
                                <span class="badge bg-success-subtle text-success">Khuyên dùng</span>
                            </div>
                            <p class="small text-secondary mb-2 mt-1">Trả tiền mặt khi nhận hàng hoặc quét mã chuẩn VietQR Napas 24/7 tự động sinh theo đơn hàng.</p>
                            <div id="boxVietQR" class="p-3 bg-light rounded border mt-2 small">
                                <div>
                                    <strong>Mã VietQR tự động:</strong>
                                    <div class="text-muted">Hệ thống tạo sẵn mã QR chính xác số tiền <strong><?php echo number_format($tongtien); ?> đ</strong> kèm mã đơn hàng ngay sau khi bấm hoàn tất.</div>
                                </div>
                            </div>
                        </div>
                    </label>

                    <label class="list-group-item list-group-item-action p-3 d-flex align-items-start gap-3 mt-2">
                        <input class="form-check-input mt-1" type="radio" name="optphuongthuc" id="radVNPAY" value="VNPAY" onchange="chonPhuongThuc('VNPAY')">
                        <div class="w-100">
                            <div class="d-flex justify-content-between align-items-center">
                                <strong class="text-dark">Cổng thanh toán điện tử VNPAY (Sandbox Test)</strong>
                                <span class="badge bg-primary">VNPAY-QR / ATM / Visa</span>
                            </div>
                            <p class="small text-secondary mb-0 mt-1">Kết nối trực tiếp tới cổng VNPAY để quét mã hoặc thanh toán qua thẻ ngân hàng.</p>
                            <div id="boxVNPAY" class="p-3 bg-primary-subtle rounded border mt-2 small d-none">
                                Sau khi bấm "Hoàn tất đơn hàng", bạn sẽ được chuyển hướng tới cổng kiểm thử VNPAY Sandbox để hoàn tất thanh toán.
                            </div>
                        </div>
                    </label>

                    <label class="list-group-item list-group-item-action p-3 d-flex align-items-start gap-3 mt-2 <?php if(!$duDieuKienTraGop || $is_blacklisted) echo "opacity-75"; ?>">
                        <input class="form-check-input mt-1" type="radio" name="optphuongthuc" id="radTRAGOP" value="TRAGOP" <?php if(!$duDieuKienTraGop || $is_blacklisted) echo "disabled"; ?> onchange="chonPhuongThuc('TRAGOP')">
                        <div class="w-100">
                            <div class="d-flex justify-content-between align-items-center">
                                <strong class="text-dark">Trả góp 0% Lãi suất qua thẩm định CCCD</strong>
                                <?php if($is_blacklisted){ ?>
                                    <span class="badge bg-danger">Bị cấm trả góp (Nợ xấu)</span>
                                <?php } elseif($duDieuKienTraGop){ ?>
                                    <span class="badge bg-warning text-dark">Lãi suất 0%</span>
                                <?php } else { ?>
                                    <span class="badge bg-secondary">Đơn hàng tối thiểu 3.000.000 đ</span>
                                <?php } ?>
                            </div>
                            <?php if($is_blacklisted){ ?>
                                <p class="small text-danger mb-0 mt-1">Tài khoản hoặc CCCD này đang bị khóa quyền trả góp do quá hạn thanh toán nhiều lần!</p>
                            <?php } else { ?>
                                <p class="small text-secondary mb-2 mt-1">Dành cho thiết bị mạng UniFi, duyệt hồ sơ thẩm định CCCD trong 30 phút.</p>
                            <?php } ?>
                            
                            <div id="boxTraGop" class="p-3 bg-light rounded border mt-2 d-none">
                                <label class="form-label small fw-bold">1. Chọn kỳ hạn trả góp:</label>
                                <div class="row g-2 text-center mb-3">
                                    <div class="col-3">
                                        <input type="radio" class="btn-check" name="optkyhan" id="kyhan3" value="3" checked onchange="tinhTraGop(3)">
                                        <label class="btn btn-outline-primary btn-sm w-100 py-2" for="kyhan3">
                                            <strong>3 Tháng</strong><br>
                                            <small class="text-danger fw-bold"><?php echo number_format(round($tongtien / 3)); ?> đ/tháng</small>
                                        </label>
                                    </div>
                                    <div class="col-3">
                                        <input type="radio" class="btn-check" name="optkyhan" id="kyhan6" value="6" onchange="tinhTraGop(6)">
                                        <label class="btn btn-outline-primary btn-sm w-100 py-2" for="kyhan6">
                                            <strong>6 Tháng</strong><br>
                                            <small class="text-danger fw-bold"><?php echo number_format(round($tongtien / 6)); ?> đ/tháng</small>
                                        </label>
                                    </div>
                                    <div class="col-3">
                                        <input type="radio" class="btn-check" name="optkyhan" id="kyhan12" value="12" onchange="tinhTraGop(12)">
                                        <label class="btn btn-outline-primary btn-sm w-100 py-2" for="kyhan12">
                                            <strong>12 Tháng</strong><br>
                                            <small class="text-danger fw-bold"><?php echo number_format(round($tongtien / 12)); ?> đ/tháng</small>
                                        </label>
                                    </div>
                                    <div class="col-3">
                                        <input type="radio" class="btn-check" name="optkyhan" id="kyhan18" value="18" onchange="tinhTraGop(18)">
                                        <label class="btn btn-outline-primary btn-sm w-100 py-2" for="kyhan18">
                                            <strong>18 Tháng</strong><br>
                                            <small class="text-danger fw-bold"><?php echo number_format(round($tongtien / 18)); ?> đ/tháng</small>
                                        </label>
                                    </div>
                                </div>

                                <h6 class="fw-bold text-primary small mb-2">2. Thông tin thẩm định căn cước (CCCD):</h6>
                                <div class="row g-2 mb-3">
                                    <div class="col-md-6">
                                        <label class="form-label small fw-semibold">Số CCCD gắn chip (12 số) *</label>
                                        <input type="text" class="form-control font-monospace" name="txtcccd" id="txtcccd" maxlength="12" placeholder="0xxxxxxxxxxx">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small fw-semibold">Họ và tên trên CCCD *</label>
                                        <input type="text" class="form-control" name="txtcccd_hoten" id="txtcccd_hoten" value="<?php echo $_SESSION['khachhang']['hoten'] ?? ''; ?>" placeholder="Nguyễn Văn A">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small fw-semibold">Ngày sinh trên CCCD *</label>
                                        <input type="date" class="form-control" name="txtcccd_ngaysinh" id="txtcccd_ngaysinh">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small fw-semibold">Nghề nghiệp / Cơ quan *</label>
                                        <input type="text" class="form-control" name="txtnghenghiep" id="txtnghenghiep" placeholder="Ví dụ: Kỹ sư IT, Nhân viên...">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small fw-semibold">Thu nhập bình quân hàng tháng</label>
                                        <select class="form-select" name="txtthunhap">
                                            <option value="Dưới 10 triệu">Dưới 10 triệu / tháng</option>
                                            <option value="10 - 20 triệu" selected>10 - 20 triệu / tháng</option>
                                            <option value="Trên 20 triệu">Trên 20 triệu / tháng</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small fw-semibold">SĐT người thân bảo lãnh *</label>
                                        <input type="tel" class="form-control font-monospace" name="txtsodt_nguoithan" id="txtsodt_nguoithan" maxlength="10" pattern="0[0-9]{9}" placeholder="09xxxxxxxx">
                                    </div>
                                </div>

                                <h6 class="fw-bold text-primary small mb-2">3. Ảnh chụp CCCD 2 mặt rõ nét:</h6>
                                <div class="row g-2 mb-3">
                                    <div class="col-md-6">
                                        <label class="form-label small text-secondary">Ảnh mặt trước CCCD *</label>
                                        <input type="file" class="form-control form-control-sm" name="file_cccd_truoc" id="file_cccd_truoc" accept="image/*">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small text-secondary">Ảnh mặt sau CCCD *</label>
                                        <input type="file" class="form-control form-control-sm" name="file_cccd_sau" id="file_cccd_sau" accept="image/*">
                                    </div>
                                </div>

                                <div class="alert alert-warning p-3 small mb-3 border-warning">
                                    <h6 class="fw-bold text-dark mb-2">QUY CHẾ THẨM ĐỊNH & CHẾ TÀI CÔNG NỢ DOANH NGHIỆP:</h6>
                                    <ul class="mb-1 ps-3 text-secondary">
                                        <li>Khách hàng từ đủ 18 tuổi, có CCCD hợp lệ và cam kết thanh toán đúng hạn vào ngày 10 hàng tháng.</li>
                                        <li><strong>Cấp độ 1:</strong> Hệ thống gửi email nhắc nợ lịch sự trước ngày đến hạn 3 ngày.</li>
                                        <li><strong>Cấp độ 2:</strong> Trễ hạn quá 7 ngày sẽ bị tính phí chậm trả và nhân viên gọi điện nhắc nhở.</li>
                                        <li><strong>Cấp độ 3:</strong> Nhắc nợ quá 3 lần sẽ <strong>đưa vào Blacklist, cấm mua hàng trả góp toàn hệ thống</strong> và khóa tài khoản mua sắm!</li>
                                    </ul>
                                </div>

                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="chkdongytragop" name="chkdongytragop" value="1">
                                    <label class="form-check-label small fw-semibold text-dark" for="chkdongytragop">
                                        Tôi cam kết thông tin CCCD là chính xác và đồng ý toàn bộ điều khoản hợp đồng trả góp.
                                    </label>
                                </div>
                            </div>
                        </div>
                    </label>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card p-4 border rounded-3 bg-white sticky-top shadow-sm" style="top: 100px;">
                <h5 class="fw-bold mb-3">Đơn hàng (<?php echo demhangtronggio(); ?> thiết bị)</h5>
                
                <div class="table-responsive">
                    <table class="table table-sm align-middle">
                        <tbody>
                            <?php foreach($giohang as $id => $mh): ?>
                                <tr>
                                    <td>
                                        <div class="fw-semibold text-truncate" style="max-width: 220px;"><?php echo $mh["tenmathang"]; ?></div>
                                        <small class="text-muted">SL: <?php echo $mh["soluong"]; ?> &times; <?php echo number_format($mh["giaban"]); ?> đ</small>
                                    </td>
                                    <td class="text-end fw-semibold"><?php echo number_format($mh["thanhtien"]); ?> đ</td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot class="border-top">
                            <tr>
                                <td class="pt-3">Tạm tính:</td>
                                <td class="pt-3 text-end fw-semibold"><?php echo number_format($tongtam); ?> đ</td>
                            </tr>
                            <?php if($tiengiam > 0){ ?>
                                <tr class="text-success">
                                    <td>Voucher giảm:</td>
                                    <td class="text-end fw-bold">-<?php echo number_format($tiengiam); ?> đ</td>
                                </tr>
                            <?php } ?>
                            <tr>
                                <td>Vận chuyển:</td>
                                <td class="text-end text-success fw-semibold">Miễn phí</td>
                            </tr>
                            <tr>
                                <td class="fw-bold fs-6">Tổng thanh toán:</td>
                                <td class="text-end text-danger fw-bold fs-5"><?php echo number_format($tongtien); ?> đ</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <div class="p-3 bg-success-subtle rounded border border-success-subtle mt-2 mb-3 small text-success-emphasis">
                    <strong>Bảo hành điện tử tự động:</strong>
                    Tất cả thiết bị sẽ được kích hoạt Serial bảo hành 24 tháng và gửi email xác nhận ngay sau khi đặt hàng.
                </div>

                <button type="submit" class="btn btn-ui-black w-100 py-3 fw-bold fs-6">
                    Xác nhận & Hoàn tất đơn hàng &rarr;
                </button>
            </div>
        </div>
    </div>
</form>

<script>
function chonPhuongThuc(pt){
    document.getElementById("boxVietQR").classList.toggle("d-none", pt !== "COD");
    document.getElementById("boxVNPAY").classList.toggle("d-none", pt !== "VNPAY");
    document.getElementById("boxTraGop").classList.toggle("d-none", pt !== "TRAGOP");
}

function tinhTraGop(thang){
    let tong = <?php echo $tongtien; ?>;
    let moiThang = Math.round(tong / thang);
}

function kiemTraForm(){
    let pt = document.querySelector('input[name="optphuongthuc"]:checked').value;
    if(pt === "TRAGOP"){
        let cccd = document.getElementById("txtcccd").value.trim();
        if(cccd.length !== 12 || !/^\d{12}$/.test(cccd)){
            alert("Vui lòng nhập đúng 12 chữ số Căn cước công dân (CCCD) gắn chip!");
            document.getElementById("txtcccd").focus();
            return false;
        }
        let hoten = document.getElementById("txtcccd_hoten").value.trim();
        if(hoten === ""){
            alert("Vui lòng nhập Họ và tên trên CCCD!");
            document.getElementById("txtcccd_hoten").focus();
            return false;
        }
        let ngaysinh = document.getElementById("txtcccd_ngaysinh").value;
        if(!ngaysinh){
            alert("Vui lòng chọn Ngày sinh theo CCCD!");
            document.getElementById("txtcccd_ngaysinh").focus();
            return false;
        }
        let sodtNt = document.getElementById("txtsodt_nguoithan").value.trim();
        if(sodtNt === ""){
            alert("Vui lòng nhập Số điện thoại người thân bảo lãnh!");
            document.getElementById("txtsodt_nguoithan").focus();
            return false;
        }
        let chk = document.getElementById("chkdongytragop");
        if(!chk.checked){
            alert("Vui lòng tích chọn cam kết đồng ý với quy chế và điều khoản trả góp!");
            chk.focus();
            return false;
        }
    }
    return true;
}

document.addEventListener("DOMContentLoaded", function() {
    let defaultLat = 10.7769;
    let defaultLng = 106.7009;
    let map = L.map('mapDelivery').setView([defaultLat, defaultLng], 13);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    let marker = L.marker([defaultLat, defaultLng], {draggable: true}).addTo(map);
    marker.bindPopup("<b>Showroom UI Store</b><br>Nhấp vào bản đồ để chọn vị trí giao hàng.").openPopup();

    function capNhatDiaChi(lat, lng){
        let url = "https://nominatim.openstreetmap.org/reverse?format=json&lat=" + lat + "&lon=" + lng;
        fetch(url)
            .then(res => res.json())
            .then(data => {
                if(data && data.display_name){
                    document.getElementById("txtdiachi").value = data.display_name;
                } else {
                    document.getElementById("txtdiachi").value = "Tọa độ: " + lat.toFixed(5) + ", " + lng.toFixed(5);
                }
            })
            .catch(() => {
                document.getElementById("txtdiachi").value = "Tọa độ đã chọn: " + lat.toFixed(5) + ", " + lng.toFixed(5);
            });
    }

    map.on('click', function(e) {
        let lat = e.latlng.lat;
        let lng = e.latlng.lng;
        marker.setLatLng([lat, lng]);
        marker.bindPopup("Điểm giao hàng đã chọn!").openPopup();
        capNhatDiaChi(lat, lng);
    });

    marker.on('dragend', function(e) {
        let latLng = marker.getLatLng();
        capNhatDiaChi(latLng.lat, latLng.lng);
    });
});
</script>

<?php 
include("inc/bottom.php"); 
?>