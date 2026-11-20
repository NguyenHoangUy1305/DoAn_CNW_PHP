<?php 
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
if(!isset($_SESSION["nguoidung"])){
    header("location:../index.php");
    exit();
}
if($_SESSION["nguoidung"]["loai"] != 1){
    $_SESSION["tb_loi"] = "Quyền truy cập bị từ chối: Chỉ Quản trị viên mới được quyền quản lý Thương hiệu & Hãng sản xuất!";
    header("location:../ktnguoidung/index.php");
    exit();
}

require_once("../../model/database.php");
require_once("../../model/thuonghieu.php");
require_once("../../model/nguoidung.php");

if(isset($_REQUEST["action"])){
    $action = $_REQUEST["action"];
}
else{
    $action = "xem";
}

$th = new THUONGHIEU();
$idsua = 0;

switch($action){
    case "xem":
        $thuonghieu = $th->laytatcathuonghieu();
        include("main.php");
        break;
    case "sua":
        $idsua = intval($_GET["id"] ?? 0);
        $thuonghieu = $th->laytatcathuonghieu();
        include("main.php");
        break;
    case "capnhat":
        $id = intval($_POST["id"] ?? 0);
        $ten = trim($_POST["ten"] ?? "");
        $mota = trim($_POST["mota"] ?? "");
        $logo = trim($_POST["logo"] ?? "");
        $trangthai = intval($_POST["trangthai"] ?? 1);
        if($id > 0 && !empty($ten)){
            $th->suathuonghieu($id, $ten, $logo, $mota, $trangthai);
            $_SESSION["tb_thanhcong"] = "Đã cập nhật thông tin thương hiệu thành công.";
        }
        header("location:index.php");
        exit();
        break;
    case "them":
        $ten = trim($_POST["ten"] ?? "");
        $mota = trim($_POST["mota"] ?? "");
        $logo = trim($_POST["logo"] ?? "");
        $trangthai = intval($_POST["trangthai"] ?? 1);
        if(!empty($ten)){
            $th->themthuonghieu($ten, $logo, $mota, $trangthai);
            $_SESSION["tb_thanhcong"] = "Đã thêm thương hiệu hãng sản xuất mới thành công.";
        }
        header("location:index.php");
        exit();
        break;
    case "xoa":
        $id = intval($_POST["id"] ?? ($_GET["id"] ?? 0));
        $mk = $_POST["admin_password"] ?? ($_GET["admin_password"] ?? "");
        $nd = new NGUOIDUNG();
        if(!$nd->kiemtranguoidunghople($_SESSION["nguoidung"]["email"], $mk)){
            $_SESSION["tb_loi"] = "Mật khẩu xác nhận quản trị viên không chính xác. Thao tác xóa thương hiệu bị từ chối!";
        } else {
            if($id > 0){
                $th->xoathuonghieu($id);
                $_SESSION["tb_thanhcong"] = "Đã xóa thương hiệu khỏi hệ thống.";
            }
        }
        header("location:index.php");
        exit();
        break;
    default:
        $thuonghieu = $th->laytatcathuonghieu();
        include("main.php");
        break;
}
?>
