<?php 
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
if(!isset($_SESSION["nguoidung"])){
    header("location:../index.php");
    exit();
}
if($_SESSION["nguoidung"]["loai"] != 1){
    $_SESSION["tb_loi"] = "Quyền truy cập bị từ chối: Chỉ Quản trị viên cấp cao mới có quyền Quản lý Nhân sự!";
    header("location:../ktnguoidung/index.php");
    exit();
}

require_once("../../model/database.php");
require_once("../../model/nguoidung.php");
require_once("../../model/nhatky.php");

if(isset($_REQUEST["action"])){
    $action = $_REQUEST["action"];
}
else{
    $action = "macdinh"; 
}

$nguoidung = new NGUOIDUNG();

switch($action){
    case "macdinh":   
        $ds_nhanvien = $nguoidung->laydanhsachnhanvien();   
        if(isset($_GET["sort"])){
            $sort = $_GET["sort"];
            switch($sort){
                case 'email':
                    usort($ds_nhanvien, function($a, $b){ return strcmp($a["email"], $b["email"]); });
                    break;
                case 'sodienthoai':
                    usort($ds_nhanvien, function($a, $b){ return strcmp($b["sodienthoai"], $a["sodienthoai"]); });
                    break;
                case 'hoten':
                    usort($ds_nhanvien, function($a, $b){ return strcmp($b["hoten"], $a["hoten"]); });
                    break;
                case 'loai':
                    usort($ds_nhanvien, function($a, $b){ return $a["loai"] - $b["loai"]; });
                    break;
                default:
                    ksort($ds_nhanvien);
                    break;
            }
        }
        include("main.php");
        break;

    case "chitiet":
        if(isset($_GET["id"])){
            $id = intval($_GET["id"]);
            $user = $nguoidung->laynguoidungtheoid($id);
            if(!$user || $user["loai"] == 3){
                header("location:index.php");
                exit();
            }
            $db = DATABASE::connect();
            $stmt1 = $db->prepare("SELECT COUNT(*) FROM nguoidung WHERE loai = 3 AND nhanvien_id = :id");
            $stmt1->bindValue(':id', $id);
            $stmt1->execute();
            $thongke_khachhang = $stmt1->fetchColumn();

            $stmt2 = $db->prepare("SELECT COUNT(*) FROM nhatky WHERE nguoidung_id = :id");
            $stmt2->bindValue(':id', $id);
            $stmt2->execute();
            $thongke_nhatky = $stmt2->fetchColumn();

            include("chitiet.php");
        } else {
            header("location:index.php");
        }
        break;

    case "capnhathoso":
        if(isset($_POST["id"])){
            $id = intval($_POST["id"]);
            $chucvu = trim($_POST["txtchucvu"] ?? "Nhân viên kinh doanh");
            $ngayvaolam = $_POST["txtngayvaolam"] ?? date("Y-m-d");
            $loai = intval($_POST["optloai"] ?? 2);
            $trangthai = intval($_POST["opttrangthai"] ?? 1);

            $nguoidung->capnhatngayvaolamvachucvu($id, $ngayvaolam, $chucvu);
            $user_obj = new stdClass();
            $user_obj->email = ($nguoidung->laynguoidungtheoid($id))["email"];
            $user_obj->loai = $loai;
            $nguoidung->doiloainguoidung($user_obj);
            $nguoidung->doitrangthai($id, $trangthai);

            NHATKY::ghi("Cập nhật nhân sự", "Admin cập nhật hồ sơ cán bộ ID #" . $id . " (" . $chucvu . ")", $_SESSION["nguoidung"]["id"]);
            $_SESSION["tb_thanhcong"] = "Cập nhật hồ sơ cán bộ thành công!";
            header("location:index.php?action=chitiet&id=" . $id);
        } else {
            header("location:index.php");
        }
        break;

    case "khoa":   
        $mand = intval($_GET["mand"] ?? 0);
        $trangthai = intval($_GET["trangthai"] ?? 0);
        if($mand == $_SESSION["nguoidung"]["id"]){
            $_SESSION["tb_loi"] = "Bạn không thể tự khóa tài khoản của chính mình!";
        } else {
            $nguoidung->doitrangthai($mand, $trangthai);
            $_SESSION["tb_thanhcong"] = "Thay đổi trạng thái nhân sự thành công.";
        }
        header("location:index.php");
        break;

    case "xoa":
        $id = intval($_POST["id"] ?? ($_GET["id"] ?? 0));
        $mk = $_POST["admin_password"] ?? ($_GET["admin_password"] ?? "");
        if(!$nguoidung->kiemtranguoidunghople($_SESSION["nguoidung"]["email"], $mk)){
            $_SESSION["tb_loi"] = "Mật khẩu xác nhận quản trị viên không chính xác. Thao tác xóa nhân sự bị từ chối!";
        } else {
            if($id == $_SESSION["nguoidung"]["id"]){
                $_SESSION["tb_loi"] = "Bạn không thể tự xóa tài khoản quản trị viên đang đăng nhập!";
            } elseif($id > 0){
                $nguoidung->xoanguoidung($id);
                NHATKY::ghi("Xóa nhân sự", "Admin đã xóa tài khoản nhân sự ID #" . $id, $_SESSION["nguoidung"]["id"]);
                $_SESSION["tb_thanhcong"] = "Đã xóa tài khoản nhân sự thành công.";
            }
        }
        header("location:index.php");
        break;

    case "them":        
        include("addform.php");        
        break;

    case "xlthem":
        $ndmoi = new NGUOIDUNG();
        $ndmoi->setemail(trim($_POST["txtemail"]));
        $ndmoi->setmatkhau(trim($_POST["txtmatkhau"]));
        $ndmoi->setsodienthoai(substr(preg_replace('/[^0-9]/', '', $_POST["txtdienthoai"] ?? ""), 0, 10));
        $ndmoi->sethoten(trim($_POST["txthoten"]));
        $ndmoi->setloai(intval($_POST["optloaind"] ?? 2));
        $ndmoi->setngayvaolam($_POST["txtngayvaolam"] ?? date("Y-m-d"));
        $ndmoi->setchucvu(trim($_POST["txtchucvu"] ?? "Nhân viên kinh doanh"));
        if($nguoidung->laythongtinnguoidung($ndmoi->getemail())){
            $tb = "Email này đã được cấp tài khoản nhân sự!";
            include("addform.php");
        }
        else{
            $new_id = $nguoidung->themnguoidung($ndmoi);
            NHATKY::ghi("Thêm nhân sự", "Admin thêm nhân viên mới: " . $ndmoi->gethoten() . " (" . $ndmoi->getemail() . ")", $_SESSION["nguoidung"]["id"]);
            $_SESSION["tb_thanhcong"] = "Thêm cán bộ nhân sự mới thành công!";
            header("location:index.php");
        }       
        break;

    default:
        header("location:index.php");
        break;
}
?>