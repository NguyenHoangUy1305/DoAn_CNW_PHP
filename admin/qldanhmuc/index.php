<?php 
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
if(!isset($_SESSION["nguoidung"])){
    header("location:../index.php");
    exit();
}
if($_SESSION["nguoidung"]["loai"] != 1){
    $_SESSION["tb_loi"] = "Quyền truy cập bị từ chối: Chỉ Quản trị viên mới được quyền quản lý Danh mục hàng hóa!";
    header("location:../ktnguoidung/index.php");
    exit();
}

require_once("../../model/database.php");
require_once("../../model/danhmuc.php");
require_once("../../model/thuonghieu.php");
require_once("../../model/nguoidung.php");

if(isset($_REQUEST["action"])){
    $action = $_REQUEST["action"];
}
else{
    $action = "xem";
}

$dm = new DANHMUC();
$th = new THUONGHIEU();
$dsthuonghieu = $th->laytatcathuonghieu();
$idsua = 0;
$loc_th = isset($_GET["thuonghieu_id"]) ? intval($_GET["thuonghieu_id"]) : 0;

switch($action){
    case "xem":
        $danhmuc = $dm->laydanhmuc();
        if($loc_th > 0){
            $danhmuc = array_filter($danhmuc, function($item) use ($loc_th){
                return ($item["thuonghieu_id"] == $loc_th);
            });
        }
        include("main.php");
        break;
    case "sua":
        $idsua = intval($_GET["id"] ?? 0);
        $danhmuc = $dm->laydanhmuc();
        if($loc_th > 0){
            $danhmuc = array_filter($danhmuc, function($item) use ($loc_th){
                return ($item["thuonghieu_id"] == $loc_th);
            });
        }
        include("main.php");
        break;
    case "capnhat":
        $dmmoi = new DANHMUC();
        $dmmoi->setid(intval($_POST["id"]));
        $dmmoi->settendanhmuc(trim($_POST["ten"]));
        $dmmoi->setthuonghieuid(intval($_POST["thuonghieu_id"] ?? 1));
        $dm->suadanhmuc($dmmoi);
        $redirectUrl = "index.php" . ($loc_th > 0 ? "?thuonghieu_id=" . $loc_th : "");
        header("location:" . $redirectUrl);
        exit();
        break;
    case "them":
        $dmmoi = new DANHMUC();
        $dmmoi->settendanhmuc(trim($_POST["ten"]));
        $dmmoi->setthuonghieuid(intval($_POST["thuonghieu_id"] ?? 1));
        $dm->themdanhmuc($dmmoi);
        $redirectUrl = "index.php" . ($loc_th > 0 ? "?thuonghieu_id=" . $loc_th : "");
        header("location:" . $redirectUrl);
        exit();
        break;
    case "xoa":
        $id = intval($_POST["id"] ?? ($_GET["id"] ?? 0));
        $mk = $_POST["admin_password"] ?? ($_GET["admin_password"] ?? "");
        $nd = new NGUOIDUNG();
        if(!$nd->kiemtranguoidunghople($_SESSION["nguoidung"]["email"], $mk)){
            $_SESSION["tb_loi"] = "Mật khẩu xác nhận quản trị viên không chính xác. Thao tác xóa danh mục bị từ chối!";
        } else {
            if($id > 0){
                $dmxoa = new DANHMUC();
                $dmxoa->setid($id);
                $dm->xoadanhmuc($dmxoa);
                $_SESSION["tb_thanhcong"] = "Đã xóa danh mục thành công.";
            }
        }
        $redirectUrl = "index.php" . ($loc_th > 0 ? "?thuonghieu_id=" . $loc_th : "");
        header("location:" . $redirectUrl);
        exit();
        break;
    default:
        $danhmuc = $dm->laydanhmuc();
        if($loc_th > 0){
            $danhmuc = array_filter($danhmuc, function($item) use ($loc_th){
                return ($item["thuonghieu_id"] == $loc_th);
            });
        }
        include("main.php");
        break;
}
?>
