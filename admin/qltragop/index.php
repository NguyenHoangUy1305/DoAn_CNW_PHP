<?php 
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
if(!isset($_SESSION["nguoidung"])){
    header("location:../ktnguoidung/index.php?action=dangnhap");
    exit();
}
if($_SESSION["nguoidung"]["loai"] != 1 && $_SESSION["nguoidung"]["loai"] != 2){
    header("location:../ktnguoidung/index.php?action=dangnhap");
    exit();
}

require_once("../../model/database.php");
require_once("../../model/tragop.php");
require_once("../../model/donhang.php");
require_once("../../model/nguoidung.php");
require_once("../../model/nhatky.php");
require_once("../../model/mail.php");

$tg = new TRAGOP();
$dh = new DONHANG();
$nd_check = new NGUOIDUNG();
$cur_nd = $nd_check->laynguoidungtheoid($_SESSION["nguoidung"]["id"]);
$seniority = NGUOIDUNG::tinhtrangthamnien($cur_nd["ngayvaolam"] ?? "");
$is_senior = ($_SESSION["nguoidung"]["loai"] == 2 && $seniority["dudieukientragop"]);

$is_admin = ($_SESSION["nguoidung"]["loai"] == 1);
$current_staff_id = $is_admin ? null : intval($_SESSION["nguoidung"]["id"]);

if(isset($_REQUEST["action"])){
    $action = $_REQUEST["action"];
}
else{
    $action = "xem";
}

switch($action){
    case "xem":
        $loc_trangthai = isset($_GET["trangthai"]) ? intval($_GET["trangthai"]) : -1;
        $danhsach = $tg->laytatcahoso($loc_trangthai, $current_staff_id);
        include("main.php");
        break;

    case "chitiet":
        if(isset($_GET["id"])){
            $id = intval($_GET["id"]);
            $hoso = $tg->laychitiet($id);
            if(!$hoso){
                header("location:index.php");
                exit();
            }
            if(!$is_admin){
                $kh_check = $nd_check->laynguoidungtheoid($hoso["khachhang_id"]);
                if(!$kh_check || (!empty($kh_check["nhanvien_id"]) && $kh_check["nhanvien_id"] != $current_staff_id)){
                    $_SESSION["tb_loi"] = "Bạn không có quyền xem hồ sơ trả góp của khách hàng thuộc nhân viên khác phụ trách!";
                    header("location:index.php");
                    exit();
                }
            }
            $ds_ky = $tg->laydanhsachky($id);
            include("chitiet.php");
        } else {
            header("location:index.php");
        }
        break;

    case "duyet":
        if($_SESSION["nguoidung"]["loai"] == 1){
            $_SESSION["tb_loi"] = "Quản trị viên giữ vai trò giám sát và không được quyền tham gia thẩm định hồ sơ trả góp! Quyền thẩm định tín dụng thuộc thẩm quyền độc quyền của Cán bộ Nhân viên tín dụng có thâm niên từ 1 năm trở lên.";
            header("location:index.php?action=chitiet&id=" . intval($_GET["id"] ?? 0));
            exit();
        }
        if(!$is_senior){
            $_SESSION["tb_loi"] = "Chức năng thẩm định trả góp yêu cầu cán bộ nhân viên có thâm niên từ 1 năm trở lên. Bạn hiện đang ở cấp bậc Nhân viên mới (" . $seniority["chuoithamnien"] . ") nên chưa được cấp quyền này!";
            header("location:index.php?action=chitiet&id=" . intval($_GET["id"] ?? 0));
            exit();
        }
        if(isset($_GET["id"])){
            $id = intval($_GET["id"]);
            $hoso = $tg->laychitiet($id);
            if(!$hoso){
                header("location:index.php");
                exit();
            }
            $kh_check = $nd_check->laynguoidungtheoid($hoso["khachhang_id"]);
            if(!$kh_check || (!empty($kh_check["nhanvien_id"]) && $kh_check["nhanvien_id"] != $current_staff_id)){
                $_SESSION["tb_loi"] = "Bạn không có quyền thẩm định hoặc phê duyệt hồ sơ trả góp của khách hàng thuộc nhân viên khác!";
                header("location:index.php");
                exit();
            }
            $tg->duyethoso($id);
            NHATKY::ghi("Duyệt trả góp", "Phê duyệt hồ sơ trả góp #" . $id . " cho khách hàng " . $hoso["hoten"], $_SESSION["nguoidung"]["id"]);
            $_SESSION["tb_thanhcong"] = "Đã phê duyệt hồ sơ trả góp #" . $id . " thành công!";
            header("location:index.php?action=chitiet&id=" . $id);
        } else {
            header("location:index.php");
        }
        break;

    case "tuchoi":
        if($_SESSION["nguoidung"]["loai"] == 1){
            $_SESSION["tb_loi"] = "Quản trị viên giữ vai trò giám sát và không được quyền tham gia thẩm định hồ sơ trả góp!";
            header("location:index.php?action=chitiet&id=" . intval($_GET["id"] ?? 0));
            exit();
        }
        if(!$is_senior){
            $_SESSION["tb_loi"] = "Chức năng thẩm định trả góp yêu cầu cán bộ nhân viên có thâm niên từ 1 năm trở lên. Bạn hiện đang ở cấp bậc Nhân viên mới (" . $seniority["chuoithamnien"] . ") nên chưa được cấp quyền này!";
            header("location:index.php?action=chitiet&id=" . intval($_GET["id"] ?? 0));
            exit();
        }
        if(isset($_GET["id"])){
            $id = intval($_GET["id"]);
            $hoso = $tg->laychitiet($id);
            if(!$hoso){
                header("location:index.php");
                exit();
            }
            $kh_check = $nd_check->laynguoidungtheoid($hoso["khachhang_id"]);
            if(!$kh_check || (!empty($kh_check["nhanvien_id"]) && $kh_check["nhanvien_id"] != $current_staff_id)){
                $_SESSION["tb_loi"] = "Bạn không có quyền từ chối hồ sơ trả góp của khách hàng thuộc nhân viên khác!";
                header("location:index.php");
                exit();
            }
            $tg->tuchoihoso($id);
            NHATKY::ghi("Từ chối trả góp", "Từ chối hồ sơ trả góp #" . $id . " của khách hàng " . $hoso["hoten"], $_SESSION["nguoidung"]["id"]);
            $_SESSION["tb_thanhcong"] = "Đã từ chối hồ sơ trả góp #" . $id . " và tự động hoàn trả tồn kho!";
            header("location:index.php?action=chitiet&id=" . $id);
        } else {
            header("location:index.php");
        }
        break;

    case "dongky":
        if(!$is_senior){
            $_SESSION["tb_loi"] = "Chức năng thu tiền trả góp yêu cầu cán bộ nhân viên có thâm niên từ 1 năm trở lên. Bạn hiện đang ở cấp bậc Nhân viên mới (" . $seniority["chuoithamnien"] . ") nên chưa được cấp quyền này!";
            header("location:index.php?action=chitiet&id=" . intval($_GET["tg_id"] ?? 0));
            exit();
        }
        if(isset($_GET["ky_id"]) && isset($_GET["tg_id"])){
            $ky_id = intval($_GET["ky_id"]);
            $tg_id = intval($_GET["tg_id"]);
            $hoso = $tg->laychitiet($tg_id);
            if(!$hoso){
                header("location:index.php");
                exit();
            }
            if($hoso["trangthai"] == 0){
                $_SESSION["tb_loi"] = "Hồ sơ đang chờ duyệt thẩm định CCCD. Không thể thu tiền kỳ hạn khi hợp đồng chưa được phê duyệt!";
                header("location:index.php?action=chitiet&id=" . $tg_id);
                exit();
            }
            if($hoso["trangthai"] == 2){
                $_SESSION["tb_loi"] = "Hợp đồng đã hoàn tất tất toán 100%!";
                header("location:index.php?action=chitiet&id=" . $tg_id);
                exit();
            }
            if($hoso["trangthai"] == 3){
                $_SESSION["tb_loi"] = "Hồ sơ đã bị từ chối thẩm định. Không phát sinh thanh toán!";
                header("location:index.php?action=chitiet&id=" . $tg_id);
                exit();
            }
            if(!$is_admin){
                $kh_check = $nd_check->laynguoidungtheoid($hoso["khachhang_id"]);
                if(!$kh_check || (!empty($kh_check["nhanvien_id"]) && $kh_check["nhanvien_id"] != $current_staff_id)){
                    $_SESSION["tb_loi"] = "Bạn không có quyền thu tiền kỳ trả góp của khách hàng thuộc nhân viên khác!";
                    header("location:index.php");
                    exit();
                }
            }
            $tg->xacnhandongky($ky_id, "TIENMAT", 0);
            NHATKY::ghi("Đóng tiền trả góp", "Xác nhận khách đã đóng tiền kỳ #" . $ky_id . " hồ sơ #" . $tg_id, $_SESSION["nguoidung"]["id"]);
            $_SESSION["tb_thanhcong"] = "Đã xác nhận thanh toán kỳ trả góp thành công!";
            header("location:index.php?action=chitiet&id=" . $tg_id);
        } else {
            header("location:index.php");
        }
        break;

    case "nhacno":
        if(!$is_senior){
            $_SESSION["tb_loi"] = "Chức năng nhắc nợ trả góp yêu cầu cán bộ nhân viên có thâm niên từ 1 năm trở lên!";
            header("location:index.php?action=chitiet&id=" . intval($_GET["id"] ?? 0));
            exit();
        }
        if(isset($_GET["id"])){
            $id = intval($_GET["id"]);
            $hoso = $tg->laychitiet($id);
            if(!$hoso){
                header("location:index.php");
                exit();
            }
            if($hoso["trangthai"] == 0){
                $_SESSION["tb_loi"] = "Hồ sơ trả góp đang trong trạng thái Chờ duyệt thẩm định CCCD. Nghiêm cấm gửi thông báo nhắc nợ khi chưa phê duyệt đơn!";
                header("location:index.php?action=chitiet&id=" . $id);
                exit();
            }
            if($hoso["trangthai"] == 2){
                $_SESSION["tb_loi"] = "Hợp đồng này đã tất toán 100%. Không được phép gửi thông báo nhắc nợ!";
                header("location:index.php?action=chitiet&id=" . $id);
                exit();
            }
            if($hoso["trangthai"] == 3){
                $_SESSION["tb_loi"] = "Hồ sơ trả góp này đã bị từ chối thẩm định. Không phát sinh nghĩa vụ nợ!";
                header("location:index.php?action=chitiet&id=" . $id);
                exit();
            }

            $ds_ky_check = $tg->laydanhsachky($id);
            $has_due_term = false;
            foreach($ds_ky_check as $kc){
                if($kc["trangthai"] == 0 && strtotime($kc["ngay_denhan"]) <= strtotime("+3 days")){
                    $has_due_term = true;
                    break;
                }
            }
            if(!$has_due_term){
                $_SESSION["tb_loi"] = "Khách hàng hiện không có kỳ trả góp nào đến hạn hoặc quá hạn nộp. Hệ thống từ chối gửi thông báo để tránh gây phiền hà hoặc spam khách hàng!";
                header("location:index.php?action=chitiet&id=" . $id);
                exit();
            }

            if($hoso){
                $lan = $tg->guinhacno($id);
                $tieude = "Thông báo nhắc nợ kỳ trả góp hợp đồng #" . $id . " (Lần " . $lan . ")";
                $noidung = "<html><body style='font-family: Arial, sans-serif; color: #0f172a;'><div style='padding: 20px; border: 1px solid #e2e8f0; border-radius: 8px;'>";
                $noidung .= "<h3 style='color: #dc2626;'>CẢNH BÁO NHẮC NỢ KỲ TRẢ GÓP - LẦN " . $lan . "</h3>";
                $noidung .= "<p>Xin chào <strong>" . htmlspecialchars($hoso["hoten"]) . "</strong>,</p>";
                $noidung .= "<p>Hệ thống ghi nhận kỳ trả góp thiết bị đơn hàng #DH" . $hoso["donhang_id"] . " với số tiền <strong>" . number_format($hoso["tiengop_hangthang"]) . " đ</strong> của quý khách đang đến hạn thanh toán.</p>";
                if($lan == 2){
                    $noidung .= "<p style='color: #ea580c; font-weight: bold;'>Cảnh báo: Bạn đã trễ hạn lần 2. Hệ thống áp dụng phí chậm nộp 50.000 đ nếu không thanh toán trong 24h.</p>";
                } elseif($lan >= 3){
                    $noidung .= "<p style='color: #dc2626; font-weight: bold;'>NGHIÊM TRỌNG: Đây là lần nhắc thứ 3. Tài khoản và CCCD của bạn đã bị đưa vào DANH SÁCH ĐEN (BLACKLIST), khóa toàn bộ quyền mua hàng trả góp trên hệ thống UI Store!</p>";
                }
                $noidung .= "<p>Vui lòng thanh toán sớm để đảm bảo quyền lợi tín dụng của quý khách.</p>";
                $noidung .= "</div></body></html>";
                MAILSERVICE::guiquasmtp($hoso["email"], $tieude, $noidung);
                NHATKY::ghi("Nhắc nợ trả góp", "Gửi cảnh báo nhắc nợ lần " . $lan . " cho khách hàng " . $hoso["hoten"], $_SESSION["nguoidung"]["id"]);
                $_SESSION["tb_thanhcong"] = "Đã gửi thông báo nhắc nợ Lần " . $lan . " đến email " . $hoso["email"] . "!";
            }
            header("location:index.php?action=chitiet&id=" . $id);
        } else {
            header("location:index.php");
        }
        break;

    case "goblacklist":
        if(!$is_senior){
            $_SESSION["tb_loi"] = "Chỉ nhân viên thâm niên trên 1 năm hoặc Quản trị viên mới được gỡ Blacklist!";
            header("location:index.php?action=chitiet&id=" . intval($_GET["tg_id"] ?? 0));
            exit();
        }
        if(isset($_GET["khid"]) && isset($_GET["tg_id"])){
            $khid = intval($_GET["khid"]);
            $tg_id = intval($_GET["tg_id"]);
            $tg->goblacklist($khid);
            NHATKY::ghi("Gỡ Blacklist", "Quản trị viên gỡ nợ xấu Blacklist cho khách hàng ID #" . $khid, $_SESSION["nguoidung"]["id"]);
            $_SESSION["tb_thanhcong"] = "Đã gỡ Blacklist và khôi phục quyền mua hàng cho khách hàng thành công!";
            header("location:index.php?action=chitiet&id=" . $tg_id);
        } else {
            header("location:index.php");
        }
        break;

    case "xoa":
        $id = intval($_POST["id"] ?? ($_GET["id"] ?? 0));
        $mk = $_POST["admin_password"] ?? ($_GET["admin_password"] ?? "");
        $nd = new NGUOIDUNG();
        if(!$nd->kiemtranguoidunghople($_SESSION["nguoidung"]["email"], $mk)){
            $_SESSION["tb_loi"] = "Mật khẩu xác nhận quản trị viên không chính xác. Thao tác xóa hồ sơ trả góp bị từ chối!";
        } else {
            if($id > 0 && $_SESSION["nguoidung"]["loai"] == 1){
                $tg->xoahosotragop($id);
                NHATKY::ghi("Xóa hồ sơ trả góp", "Xóa hồ sơ trả góp #" . $id, $_SESSION["nguoidung"]["id"]);
                $_SESSION["tb_thanhcong"] = "Đã xóa hồ sơ trả góp #" . $id . " thành công.";
            } else {
                $_SESSION["tb_loi"] = "Chỉ Quản trị viên cấp cao mới có quyền xóa hồ sơ trả góp.";
            }
        }
        header("location:index.php");
        break;

    default:
        header("location:index.php");
        break;
}
?>