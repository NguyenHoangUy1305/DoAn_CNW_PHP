<?php 
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
if(!isset($_SESSION["nguoidung"])){
    header("Location: ../ktnguoidung/index.php");
    exit();
}
if($_SESSION["nguoidung"]["loai"] != 1){
    $_SESSION["tb_loi"] = "Quyền truy cập bị từ chối: Chỉ Quản trị viên mới được quyền truy cập Nhật ký hệ thống!";
    header("Location: ../ktnguoidung/index.php");
    exit();
}

require("../../model/database.php");
require("../../model/nguoidung.php");
require("../../model/nhatky.php");

$nk = new NHATKY();

if(isset($_REQUEST["action"])){
    $action = $_REQUEST["action"];
}
else{
    $action = "null"; 
}

switch($action){
    case "null": 
        $nhatky = $nk->laydanhsachnhatky(100);
        include("main.php");
        break;
    case "xoa":
        if($_SESSION["nguoidung"]["loai"] == 1){
            $mk = $_POST["admin_password"] ?? ($_GET["admin_password"] ?? "");
            $nd = new NGUOIDUNG();
            if(!$nd->kiemtranguoidunghople($_SESSION["nguoidung"]["email"], $mk) && !$nd->kiemtramatkhauadmin($mk)){
                $_SESSION["tb_loi"] = "Mật khẩu xác nhận quản trị viên không chính xác. Thao tác dọn dẹp nhật ký bị từ chối!";
            } else {
                $nk->xoatatca();
                NHATKY::ghi("Dọn dẹp nhật ký", "Quản trị viên đã xóa toàn bộ nhật ký hệ thống");
                $_SESSION["tb_thanhcong"] = "Đã dọn dẹp toàn bộ lịch sử nhật ký hệ thống thành công.";
            }
        }
        header("Location: index.php");
        break;
    default:
        $nhatky = $nk->laydanhsachnhatky(100);
        include("main.php");
        break;
}
?>