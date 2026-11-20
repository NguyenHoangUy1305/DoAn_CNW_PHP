<?php 
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
if(!isset($_SESSION["nguoidung"])){
    header("Location: ../ktnguoidung/index.php");
    exit();
}

require("../../model/database.php");
require("../../model/danhgia.php");
require("../../model/nhatky.php");
require_once("../../model/nguoidung.php");

$dg = new DANHGIA();

if(isset($_REQUEST["action"])){
    $action = $_REQUEST["action"];
}
else{
    $action = "null"; 
}

switch($action){
    case "null": 
        $danhgia = $dg->laytatcadanhgia();
        include("main.php");
        break;
    case "duyet":
        if(isset($_GET["id"])){
            $id = intval($_GET["id"]);
            $dg->duyetdanhgia($id, 1);
            NHATKY::ghi("Duyệt đánh giá", "Phê duyệt hiển thị đánh giá ID: " . $id);
        }
        header("Location: index.php");
        break;
    case "huyduyet":
        if(isset($_GET["id"])){
            $id = intval($_GET["id"]);
            $dg->duyetdanhgia($id, 0);
            NHATKY::ghi("Ẩn đánh giá", "Hủy hiển thị đánh giá ID: " . $id);
        }
        header("Location: index.php");
        break;
    case "xoa":
        if($_SESSION["nguoidung"]["loai"] != 1){
            $_SESSION["tb_loi"] = "Quyền truy cập bị từ chối: Chỉ Quản trị viên mới có quyền xóa đánh giá của khách hàng!";
            header("Location: index.php");
            exit();
        }
        $id = intval($_POST["id"] ?? ($_GET["id"] ?? 0));
        $mk = $_POST["admin_password"] ?? ($_GET["admin_password"] ?? "");
        $nd = new NGUOIDUNG();
        if(!$nd->kiemtranguoidunghople($_SESSION["nguoidung"]["email"], $mk)){
            $_SESSION["tb_loi"] = "Mật khẩu xác nhận quản trị viên không chính xác. Thao tác xóa đánh giá bị từ chối!";
        } else {
            if($id > 0){
                $dg->xoadanhgia($id);
                NHATKY::ghi("Xóa đánh giá", "Xóa vĩnh viễn đánh giá ID: " . $id);
                $_SESSION["tb_thanhcong"] = "Đã xóa đánh giá thành công.";
            }
        }
        header("Location: index.php");
        break;
    default:
        $danhgia = $dg->laytatcadanhgia();
        include("main.php");
        break;
}
?>