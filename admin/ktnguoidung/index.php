<?php 
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
require("../../model/database.php");
require("../../model/nguoidung.php");
require("../../model/nhatky.php");
require("../../model/donhang.php");
require("../../model/mathang.php");
require("../../model/danhgia.php");

$isLogin = isset($_SESSION["nguoidung"]);

if(isset($_REQUEST["action"])){
    $action = $_REQUEST["action"];
}
elseif($isLogin == false){
    header("location:../../public/index.php?action=dangnhap");
    exit();
}
else{
    $action = "macdinh";
}

$nd = new NGUOIDUNG();

switch($action){
    case "macdinh":
        $is_admin = ($_SESSION["nguoidung"]["loai"] == 1);
        $current_staff_id = $is_admin ? null : intval($_SESSION["nguoidung"]["id"]);
        $dh = new DONHANG();
        $mh = new MATHANG();
        $dg = new DANHGIA();
        $thongke_dh = $dh->thongkedoanhthu($current_staff_id);
        $tong_mathang = count($mh->laymathang());
        $donhang_moi = array_slice($dh->laytatcadonhang($current_staff_id), 0, 5);
        $danhgia_cho = count(array_filter($dg->laytatcadanhgia(), function($x){ return $x['trangthai'] == 0; }));
        $so_khach_phutrach = $nd->demsokhachhangtheonhanvien($_SESSION["nguoidung"]["id"]);
        $ds_saphethang = $mh->laymathangsaphethang(10);
        $ds_banchay = $mh->laymathangbanchay(5);
        $bieudo_ngay = $dh->thongkedoanhthutheongay(7);
        $bieudo_hang = $dh->thongkedoanhthutheohang();
        include("main.php");
        break;
    case "dangnhap":
        header("location:../../public/index.php?action=dangnhap");
        exit();
        break;
    case "xldangnhap":
        $email = $_REQUEST["txtemail"];
        $matkhau = $_REQUEST["txtmatkhau"];
        if($nd->kiemtranguoidunghople($email, $matkhau) == true){
            $thongtin = $nd->laythongtinnguoidung($email);
            if($thongtin["loai"] == 1 || $thongtin["loai"] == 2){
                $_SESSION["nguoidung"] = $thongtin;
                NHATKY::ghi("Đăng nhập Admin", "Cán bộ quản lý đăng nhập hệ thống: " . $thongtin["hoten"], $thongtin["id"]);
                $dh = new DONHANG();
                $mh = new MATHANG();
                $dg = new DANHGIA();
                $thongke_dh = $dh->thongkedoanhthu();
                $tong_mathang = count($mh->laymathang());
                $donhang_moi = array_slice($dh->laytatcadonhang(), 0, 5);
                $danhgia_cho = count(array_filter($dg->laytatcadanhgia(), function($x){ return $x['trangthai'] == 0; }));
                $so_khach_phutrach = $nd->demsokhachhangtheonhanvien($thongtin["id"]);
                $ds_saphethang = $mh->laymathangsaphethang(10);
                $ds_banchay = $mh->laymathangbanchay(5);
                $bieudo_ngay = $dh->thongkedoanhthutheongay(7);
                $bieudo_hang = $dh->thongkedoanhthutheohang();
                include("main.php");
            }
            else{
                $tb = "Tài khoản của bạn không có quyền truy cập hệ thống quản trị!";
                include("login.php");
            }
        }
        else{
            $tb = "Sai email hoặc mật khẩu đăng nhập!";
            include("login.php");
        }
        break;
    case "dangxuat":
        unset($_SESSION["nguoidung"]);
        header("location:../../index.php");
        break;  
    case "hoso":               
        include("profile.php");
        break; 
    case "xlhoso":
        $ndcapnhat = new NGUOIDUNG();
        $ndcapnhat->setid($_POST["txtid"]);
        $ndcapnhat->setemail($_POST["txtemail"]);        
        $ndcapnhat->setsodienthoai(substr(preg_replace('/[^0-9]/', '', $_POST["txtdienthoai"] ?? ""), 0, 10));
        $ndcapnhat->sethoten($_POST["txthoten"]);
        $ndcapnhat->sethinhanh($_POST["txthinhanh"]);

        if(!empty($_FILES["fhinh"]["name"])){
            $ext = strtolower(pathinfo($_FILES["fhinh"]["name"], PATHINFO_EXTENSION));
            $filename = "user_" . intval($_POST["txtid"]) . "_" . time() . "." . $ext;
            $duongdan = "../../images/users/" . $filename;
            if(move_uploaded_file($_FILES["fhinh"]["tmp_name"], $duongdan)){
                $ndcapnhat->sethinhanh($filename);
            }
        }
        
        $nd->capnhatnguoidung($ndcapnhat);
        $_SESSION["nguoidung"] = $nd->laythongtinnguoidung($ndcapnhat->getemail());
        NHATKY::ghi("Cập nhật hồ sơ", "Cán bộ cập nhật thông tin và ảnh thẻ cá nhân", $_SESSION["nguoidung"]["id"]);
        $_SESSION["tb_thanhcong"] = "Cập nhật hồ sơ cá nhân và ảnh thẻ thành công!";
        header("location:index.php?action=hoso");
        exit();
        break;
    case "matkhau":               
        include("changepass.php");
        break; 
    case "doimatkhau":
        $ndcapnhat = new NGUOIDUNG();
        $ndcapnhat->setemail($_POST["txtemail"]);
        $ndcapnhat->setmatkhau($_POST["txtmatkhaumoi"]);
        $nd->doimatkhau($ndcapnhat);
        include("main.php");
        break; 
    default:
        include("main.php");
        break;
}
?>
