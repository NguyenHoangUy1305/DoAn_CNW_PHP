<?php 
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
if(!isset($_SESSION["nguoidung"])){
    header("Location: ../ktnguoidung/index.php");
    exit();
}

require("../../model/database.php");
require("../../model/baiviet.php");
require("../../model/nhatky.php");
require_once("../../model/nguoidung.php");

$bv = new BAIVIET();

if(isset($_REQUEST["action"])){
    $action = $_REQUEST["action"];
}
else{
    $action = "null"; 
}

switch($action){
    case "null": 
        $baiviet = $bv->laytatcabaivietadmin();
        include("main.php");
        break;
    case "them":
        include("addform.php");
        break;
    case "xlthem":
        $tieude = $_POST["txttieude"];
        $tomtat = $_POST["txttomtat"];
        $noidung = $_POST["txtnoidung"];
        $hinhanh = "images/products/udm-se.png";

        if(isset($_FILES["filehinhanh"]) && $_FILES["filehinhanh"]["name"] != ""){
            $duongdan = "../../images/products/" . basename($_FILES["filehinhanh"]["name"]);
            if(move_uploaded_file($_FILES["filehinhanh"]["tmp_name"], $duongdan)){
                $hinhanh = "images/products/" . basename($_FILES["filehinhanh"]["name"]);
            }
        }

        $bv->thembaiviet($tieude, $tomtat, $noidung, $hinhanh);
        NHATKY::ghi("Thêm bài viết", "Thêm bài viết mới: " . $tieude);
        header("Location: index.php");
        break;
    case "sua":
        if(isset($_GET["id"])){
            $id = intval($_GET["id"]);
            $baiviet = $bv->laybaiviettheoid($id);
            include("updateform.php");
        }
        break;
    case "xlsua":
        $id = intval($_POST["txtid"]);
        $tieude = $_POST["txttieude"];
        $tomtat = $_POST["txttomtat"];
        $noidung = $_POST["txtnoidung"];
        $hinhanh = $_POST["txthinhanhcu"];
        $trangthai = intval($_POST["opttrangthai"]);

        if(isset($_FILES["filehinhanh"]) && $_FILES["filehinhanh"]["name"] != ""){
            $duongdan = "../../images/products/" . basename($_FILES["filehinhanh"]["name"]);
            if(move_uploaded_file($_FILES["filehinhanh"]["tmp_name"], $duongdan)){
                $hinhanh = "images/products/" . basename($_FILES["filehinhanh"]["name"]);
            }
        }

        $bv->suabaiviet($id, $tieude, $tomtat, $noidung, $hinhanh, $trangthai);
        NHATKY::ghi("Sửa bài viết", "Cập nhật bài viết ID: " . $id);
        header("Location: index.php");
        break;
    case "xoa":
        if($_SESSION["nguoidung"]["loai"] != 1){
            $_SESSION["tb_loi"] = "Quyền truy cập bị từ chối: Chỉ Quản trị viên mới có quyền xóa bài viết!";
            header("Location: index.php");
            exit();
        }
        $id = intval($_POST["id"] ?? ($_GET["id"] ?? 0));
        $mk = $_POST["admin_password"] ?? ($_GET["admin_password"] ?? "");
        $nd = new NGUOIDUNG();
        if(!$nd->kiemtranguoidunghople($_SESSION["nguoidung"]["email"], $mk)){
            $_SESSION["tb_loi"] = "Mật khẩu xác nhận quản trị viên không chính xác. Thao tác xóa bài viết bị từ chối!";
        } else {
            if($id > 0){
                $bv->xoabaiviet($id);
                NHATKY::ghi("Xóa bài viết", "Xóa bài viết ID: " . $id);
                $_SESSION["tb_thanhcong"] = "Đã xóa bài viết thành công.";
            }
        }
        header("Location: index.php");
        break;
    default:
        $baiviet = $bv->laytatcabaivietadmin();
        include("main.php");
        break;
}
?>