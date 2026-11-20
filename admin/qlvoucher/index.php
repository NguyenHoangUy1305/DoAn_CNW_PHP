<?php
if(session_status() == PHP_SESSION_NONE){
    session_start();
}

if(!isset($_SESSION["nguoidung"])){
    header("location:../ktnguoidung/index.php?action=dangnhap");
    exit();
}

require_once("../../model/database.php");
require_once("../../model/voucher.php");
require_once("../../model/nguoidung.php");
require_once("../../model/nhatky.php");
require_once("../../model/mail.php");

$action = $_REQUEST["action"] ?? "macdinh";
$current_user = $_SESSION["nguoidung"];
$is_admin = ($current_user["loai"] == 1);

$vc = new VOUCHER();
$nd = new NGUOIDUNG();

switch($action){
    case "macdinh":
        $loc = $_GET["loc"] ?? "tatca";
        $staff_id = $is_admin ? null : intval($current_user["id"]);
        $ds_voucher = $vc->laydanhsachvoucher($loc, $staff_id);
        $thongke = $vc->thongkevoucher($staff_id);
        $ds_khachhang = $nd->laydanhsachkhachhang($is_admin ? null : $current_user["id"]);
        include("main.php");
        break;

    case "them":
        include("addform.php");
        break;

    case "xlthem":
        $mavoucher = strtoupper(trim($_POST["txtmavoucher"] ?? ""));
        $mota = trim($_POST["txtmota"] ?? "");
        $loai = $_POST["optloai"] ?? "phantram";
        $giatri = floatval($_POST["txtgiatri"] ?? 0);
        $dieukien = floatval($_POST["txtdieukien"] ?? 0);
        $giam_toida = floatval($_POST["txtgiam_toida"] ?? 0);
        $soluong = intval($_POST["txtsoluong"] ?? 100);
        $ngaybatdau = !empty($_POST["txtngaybatdau"]) ? $_POST["txtngaybatdau"] : date("Y-m-d");
        $ngayketthuc = !empty($_POST["txtngayketthuc"]) ? $_POST["txtngayketthuc"] : date("Y-m-d", strtotime("+30 days"));

        if(empty($mavoucher)){
            $_SESSION["tb_loi"] = "Mã voucher không được để trống!";
            header("location:index.php?action=them");
            exit();
        }

        if($vc->layvouchertheoma($mavoucher)){
            $_SESSION["tb_loi"] = "Mã voucher '" . $mavoucher . "' đã tồn tại trên hệ thống!";
            header("location:index.php?action=them");
            exit();
        }

        if(!$is_admin){
            if($loai == "phantram" && $giatri > 15){
                $_SESSION["tb_loi"] = "Nhân viên chỉ được tạo voucher giảm tối đa 15% để bảo toàn biên lợi nhuận!";
                header("location:index.php?action=them");
                exit();
            }
            if($loai == "tien" && $giatri > 500000){
                $_SESSION["tb_loi"] = "Nhân viên chỉ được tạo voucher giảm trực tiếp tối đa 500.000 đ!";
                header("location:index.php?action=them");
                exit();
            }
        }

        $nhanvien_id = $is_admin ? null : intval($current_user["id"]);
        $new_id = $vc->themvoucher($mavoucher, $mota, $loai, $giatri, $dieukien, $giam_toida, $soluong, $ngaybatdau, $ngayketthuc, $nhanvien_id);

        if($new_id){
            NHATKY::ghi("Tạo voucher", "Tạo voucher mới: " . $mavoucher . " (" . $mota . ")", $current_user["id"]);
            $_SESSION["tb_thanhcong"] = "Khởi tạo mã voucher " . $mavoucher . " thành công!";
        } else {
            $_SESSION["tb_loi"] = "Không thể lưu voucher, vui lòng kiểm tra lại dữ liệu!";
        }
        header("location:index.php");
        exit();
        break;

    case "sua":
        $id = intval($_GET["id"] ?? 0);
        $voucher = $vc->layvouchertheoid($id);
        if(!$voucher){
            $_SESSION["tb_loi"] = "Voucher không tồn tại!";
            header("location:index.php");
            exit();
        }
        if(!$is_admin && !empty($voucher["nhanvien_id"]) && $voucher["nhanvien_id"] != $current_user["id"]){
            $_SESSION["tb_loi"] = "Bạn không có quyền chỉnh sửa voucher của nhân sự khác!";
            header("location:index.php");
            exit();
        }
        include("updateform.php");
        break;

    case "xlsua":
        $id = intval($_POST["txtid"] ?? 0);
        $voucher_cu = $vc->layvouchertheoid($id);
        if(!$voucher_cu){
            $_SESSION["tb_loi"] = "Voucher không tồn tại!";
            header("location:index.php");
            exit();
        }
        if(!$is_admin && !empty($voucher_cu["nhanvien_id"]) && $voucher_cu["nhanvien_id"] != $current_user["id"]){
            $_SESSION["tb_loi"] = "Quyền truy cập bị từ chối!";
            header("location:index.php");
            exit();
        }

        $mavoucher = strtoupper(trim($_POST["txtmavoucher"] ?? ""));
        $mota = trim($_POST["txtmota"] ?? "");
        $loai = $_POST["optloai"] ?? "phantram";
        $giatri = floatval($_POST["txtgiatri"] ?? 0);
        $dieukien = floatval($_POST["txtdieukien"] ?? 0);
        $giam_toida = floatval($_POST["txtgiam_toida"] ?? 0);
        $soluong = intval($_POST["txtsoluong"] ?? 100);
        $ngaybatdau = !empty($_POST["txtngaybatdau"]) ? $_POST["txtngaybatdau"] : null;
        $ngayketthuc = !empty($_POST["txtngayketthuc"]) ? $_POST["txtngayketthuc"] : null;
        $trangthai = intval($_POST["opttrangthai"] ?? 1);

        $check_trung = $vc->layvouchertheoma($mavoucher);
        if($check_trung && $check_trung["id"] != $id){
            $_SESSION["tb_loi"] = "Mã voucher '" . $mavoucher . "' đã bị trùng với voucher khác!";
            header("location:index.php?action=sua&id=" . $id);
            exit();
        }

        if(!$is_admin){
            if($loai == "phantram" && $giatri > 15){
                $_SESSION["tb_loi"] = "Nhân viên chỉ được đặt voucher giảm tối đa 15%!";
                header("location:index.php?action=sua&id=" . $id);
                exit();
            }
            if($loai == "tien" && $giatri > 500000){
                $_SESSION["tb_loi"] = "Nhân viên chỉ được đặt voucher giảm trực tiếp tối đa 500.000 đ!";
                header("location:index.php?action=sua&id=" . $id);
                exit();
            }
        }

        $vc->capnhatvoucher($id, $mavoucher, $mota, $loai, $giatri, $dieukien, $giam_toida, $soluong, $ngaybatdau, $ngayketthuc, $trangthai);
        NHATKY::ghi("Cập nhật voucher", "Cập nhật thông tin voucher ID #" . $id . " (" . $mavoucher . ")", $current_user["id"]);
        $_SESSION["tb_thanhcong"] = "Cập nhật mã voucher " . $mavoucher . " thành công!";
        header("location:index.php");
        exit();
        break;

    case "doitrangthai":
        $id = intval($_GET["id"] ?? 0);
        $voucher = $vc->layvouchertheoid($id);
        if($voucher){
            if(!$is_admin && !empty($voucher["nhanvien_id"]) && $voucher["nhanvien_id"] != $current_user["id"]){
                $_SESSION["tb_loi"] = "Bạn không có quyền đổi trạng thái voucher của nhân sự khác!";
                header("location:index.php");
                exit();
            }
            $new_st = ($voucher["trangthai"] == 1) ? 0 : 1;
            $vc->doitrangthai($id, $new_st);
            NHATKY::ghi("Đổi trạng thái voucher", "Đổi trạng thái voucher #" . $voucher["mavoucher"] . " sang " . ($new_st == 1 ? "Kích hoạt" : "Tạm dừng"), $current_user["id"]);
            $_SESSION["tb_thanhcong"] = "Đã cập nhật trạng thái voucher " . $voucher["mavoucher"] . "!";
        }
        header("location:index.php");
        exit();
        break;

    case "xoa":
        if(!$is_admin){
            $_SESSION["tb_loi"] = "Chỉ Quản trị viên cấp cao mới có thẩm quyền xóa voucher khỏi cơ sở dữ liệu!";
            header("location:index.php");
            exit();
        }

        $id = intval($_POST["id"] ?? ($_GET["id"] ?? 0));
        $mk = $_POST["admin_password"] ?? ($_GET["admin_password"] ?? "");

        if(!$nd->kiemtranguoidunghople($current_user["email"], $mk) && !$nd->kiemtramatkhauadmin($mk)){
            $_SESSION["tb_loi"] = "Mật khẩu xác nhận quản trị viên không chính xác. Thao tác xóa voucher bị từ chối!";
            header("location:index.php");
            exit();
        }

        $voucher = $vc->layvouchertheoid($id);
        if($voucher){
            $vc->xoavoucher($id);
            NHATKY::ghi("Xóa voucher", "Admin xóa vĩnh viễn voucher #" . $voucher["mavoucher"], $current_user["id"]);
            $_SESSION["tb_thanhcong"] = "Đã xóa voucher " . $voucher["mavoucher"] . " thành công.";
        }
        header("location:index.php");
        exit();
        break;

    case "guiemail":
        $voucher_id = intval($_POST["txtvoucher_id"] ?? 0);
        $email_khach = trim($_POST["txtemail_khach"] ?? "");
        $ten_khach = trim($_POST["txtten_khach"] ?? "Quý khách hàng");

        $voucher = $vc->layvouchertheoid($voucher_id);
        if(!$voucher || empty($email_khach)){
            $_SESSION["tb_loi"] = "Dữ liệu gửi voucher không hợp lệ!";
            header("location:index.php");
            exit();
        }

        if(!$is_admin && !empty($voucher["nhanvien_id"]) && $voucher["nhanvien_id"] != $current_user["id"]){
            $_SESSION["tb_loi"] = "Bạn chỉ được gửi tặng voucher do chính mình quản lý!";
            header("location:index.php");
            exit();
        }

        $mota_giam = ($voucher["loai"] == "phantram") ? ("Giảm " . $voucher["giatri"] . "% (Tối đa " . number_format($voucher["giam_toida"]) . " đ)") : ("Giảm ngay " . number_format($voucher["giatri"]) . " đ");
        $tieude = "[UI Store] Tặng bạn mã ưu đãi đặc quyền: " . $voucher["mavoucher"];

        $noidung = '<div style="font-family: Arial, sans-serif; max-width: 600px; margin: auto; padding: 25px; border: 1px solid #e2e8f0; border-radius: 12px; background-color: #ffffff;">';
        $noidung .= '<div style="text-align: center; margin-bottom: 20px;"><h2 style="color: #0f172a; margin: 0;">UI STORE ENTERPRISE</h2><p style="color: #64748b; font-size: 13px;">Hệ thống phân phối thiết bị công nghệ mạng chính hãng</p></div>';
        $noidung .= '<p>Xin chào <strong>' . htmlspecialchars($ten_khach) . '</strong>,</p>';
        $noidung .= '<p>Nhân viên phụ trách gửi tặng bạn mã ưu đãi đặc biệt để mua sắm thiết bị chính hãng tại UI Store:</p>';
        $noidung .= '<div style="background-color: #f8fafc; border: 2px dashed #3b82f6; border-radius: 8px; padding: 18px; text-align: center; margin: 20px 0;">';
        $noidung .= '<span style="font-size: 24px; font-weight: bold; letter-spacing: 2px; color: #1e40af; font-family: monospace;">' . htmlspecialchars($voucher["mavoucher"]) . '</span>';
        $noidung .= '<div style="color: #10b981; font-weight: bold; margin-top: 8px; font-size: 16px;">' . $mota_giam . '</div>';
        $noidung .= '<div style="color: #64748b; font-size: 12px; margin-top: 4px;">Đơn tối thiểu: ' . number_format($voucher["dieukien"]) . ' đ | Hạn dùng đến: ' . date("d/m/Y", strtotime($voucher["ngayketthuc"])) . '</div>';
        $noidung .= '</div>';
        $noidung .= '<p style="color: #475569; font-size: 14px;">Mô tả chương trình: ' . htmlspecialchars($voucher["mota"]) . '</p>';
        $noidung .= '<div style="text-align: center; margin-top: 25px;"><a href="http://localhost/DoAnCongNgheWeb/public/index.php" style="background-color: #0f172a; color: #ffffff; padding: 12px 28px; text-decoration: none; border-radius: 6px; font-weight: bold; display: inline-block;">Khám phá sản phẩm ngay</a></div>';
        $noidung .= '<hr style="border: none; border-top: 1px solid #f1f5f9; margin: 25px 0;">';
        $noidung .= '<p style="color: #94a3b8; font-size: 12px; text-align: center;">Mọi thắc mắc vui lòng liên hệ chuyên viên phụ trách hoặc hotline 1900-UI-STORE.</p>';
        $noidung .= '</div>';

        $gui_thanhcong = MAIL::gui($email_khach, $ten_khach, $tieude, $noidung);
        if($gui_thanhcong){
            NHATKY::ghi("Gửi voucher qua Email", "Gửi mã voucher " . $voucher["mavoucher"] . " đến khách hàng: " . $email_khach, $current_user["id"]);
            $_SESSION["tb_thanhcong"] = "Đã gửi mã voucher " . $voucher["mavoucher"] . " đến email " . $email_khach . " thành công!";
        } else {
            $_SESSION["tb_loi"] = "Không thể gửi email đến " . $email_khach . ". Vui lòng kiểm tra lại cấu hình SMTP hoặc địa chỉ người nhận!";
        }
        header("location:index.php");
        exit();
        break;

    default:
        header("location:index.php");
        exit();
        break;
}
?>
