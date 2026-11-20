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
require_once("../../model/donhang.php");
require_once("../../model/donhangct.php");
require_once("../../model/baohanh.php");
require_once("../../model/nhatky.php");
require_once("../../model/nguoidung.php");

$dh = new DONHANG();
$dhct = new DONHANGCT();
$bh = new BAOHANH();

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
        $danhsach = $dh->laytatcadonhang($current_staff_id);
        $loc_trangthai = $_GET["trangthai"] ?? "all";
        $tukhoa = trim($_GET["tukhoa"] ?? "");
        
        if($loc_trangthai !== "all"){
            $danhsach = array_filter($danhsach, function($item) use ($loc_trangthai){
                return $item["trangthaitt"] == $loc_trangthai;
            });
        }
        if($tukhoa !== ""){
            $danhsach = array_filter($danhsach, function($item) use ($tukhoa){
                return (strpos(strval($item["id"]), $tukhoa) !== false) || 
                       (mb_stripos($item["hoten"] ?? "", $tukhoa) !== false) || 
                       (strpos($item["sodienthoai"] ?? "", $tukhoa) !== false);
            });
        }
        include("main.php");
        break;

    case "chitiet":
        if(isset($_GET["id"])){
            $id = intval($_GET["id"]);
            $donhang = $dh->laydonhangtheoid($id);
            if(!$donhang){
                header("location:index.php");
                exit();
            }
            $chitiet = $dhct->laychitietdonhang($id);
            $dsbaohanh = $bh->laybaohanhtheodonhang($id);
            include("chitiet.php");
        } else {
            header("location:index.php");
        }
        break;

    case "capnhattrangthai":
        if($_SESSION["nguoidung"]["loai"] == 1){
            $_SESSION["tb_loi"] = "Quản trị viên chỉ có quyền giám sát, không trực tiếp thao tác xử lý bán hàng và xuất kho!";
            header("location:index.php?action=chitiet&id=" . intval($_POST["donhang_id"] ?? 0));
            exit();
        }
        if(isset($_POST["donhang_id"]) && isset($_POST["trangthaitt"])){
            $donhang_id = intval($_POST["donhang_id"]);
            $trangthaitt = intval($_POST["trangthaitt"]);
            $lydohuy = trim($_POST["txtlydohuy"] ?? "");
            $mavandon = trim($_POST["txtmavandon"] ?? "");
            $shipper_ten = trim($_POST["txtshipper_ten"] ?? "");
            $shipper_sdt = substr(preg_replace('/[^0-9]/', '', $_POST["txtshipper_sdt"] ?? ""), 0, 10);

            $dh->capnhattrangthaithanhtoan($donhang_id, $trangthaitt, $lydohuy, $mavandon, $shipper_ten, $shipper_sdt);
            NHATKY::ghi("Cập nhật đơn hàng", "Cập nhật trạng thái đơn hàng DH" . $donhang_id . " thành mã " . $trangthaitt . ($trangthaitt == 4 ? " (Đã hoàn kho)" : ""), $_SESSION["nguoidung"]["id"]);
            $_SESSION["tb_thanhcong"] = "Cập nhật trạng thái đơn hàng thành công!";
            header("location:index.php?action=chitiet&id=" . $donhang_id . "&msg=thanhcong");
        } else {
            header("location:index.php");
        }
        break;

    case "in":
        if(isset($_GET["id"])){
            $id = intval($_GET["id"]);
            $donhang = $dh->laydonhangtheoid($id);
            if(!$donhang){
                header("location:index.php");
                exit();
            }
            $chitiet = $dhct->laychitietdonhang($id);
            $dsbaohanh = $bh->laybaohanhtheodonhang($id);
            include("inhoadon.php");
        } else {
            header("location:index.php");
        }
        break;

    case "xoa":
        $id = intval($_POST["id"] ?? ($_GET["id"] ?? 0));
        $mk = $_POST["admin_password"] ?? ($_GET["admin_password"] ?? "");
        $nd = new NGUOIDUNG();
        if(!$nd->kiemtranguoidunghople($_SESSION["nguoidung"]["email"], $mk)){
            $_SESSION["tb_loi"] = "Mật khẩu xác nhận quản trị viên không chính xác. Thao tác xóa đơn hàng bị từ chối!";
        } else {
            if($id > 0 && $_SESSION["nguoidung"]["loai"] == 1){
                $dh->xoadonhang($id);
                NHATKY::ghi("Xóa đơn hàng", "Quản trị viên xóa đơn hàng DH" . $id, $_SESSION["nguoidung"]["id"]);
                $_SESSION["tb_thanhcong"] = "Đã xóa đơn hàng #" . $id . " thành công.";
            } else {
                $_SESSION["tb_loi"] = "Chỉ Quản trị viên cấp cao mới có quyền xóa đơn hàng.";
            }
        }
        header("location:index.php");
        break;

    default:
        header("location:index.php");
        break;
}
?>