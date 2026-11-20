<?php 
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
if(!isset($_SESSION["nguoidung"])){
    header("location:../index.php");
    exit();
}

require_once("../../model/database.php");
require_once("../../model/nguoidung.php");
require_once("../../model/nhatky.php");
require_once("../../model/donhang.php");
require_once("../../model/tragop.php");
require_once("../../model/diachi.php");

if(isset($_REQUEST["action"])){
    $action = $_REQUEST["action"];
}
else{
    $action = "macdinh"; 
}

$nguoidung = new NGUOIDUNG();
$current_user = $_SESSION["nguoidung"];
$is_admin = ($current_user["loai"] == 1);
$current_staff_id = $is_admin ? null : intval($current_user["id"]);

switch($action){
    case "macdinh":
        $dskhachhang = $nguoidung->laydanhsachkhachhang($current_staff_id);
        if(isset($_GET["tukhoa"]) && trim($_GET["tukhoa"]) != ""){
            $kw = strtolower(trim($_GET["tukhoa"]));
            $dskhachhang = array_filter($dskhachhang, function($k) use ($kw){
                return (strpos(strtolower($k["hoten"]), $kw) !== false) ||
                       (strpos(strtolower($k["email"]), $kw) !== false) ||
                       (strpos(strtolower($k["sodienthoai"]), $kw) !== false);
            });
        }
        include("main.php");
        break;

    case "them":
        if($is_admin){
            $_SESSION["tb_loi"] = "Quản trị viên chỉ có quyền giám sát. Nghiệp vụ thêm khách hàng thuộc thẩm quyền của Nhân viên phụ trách!";
            header("location:index.php");
            exit();
        }
        include("addform.php");
        break;

    case "xlthem":
        if($is_admin){
            $_SESSION["tb_loi"] = "Quản trị viên không được phép tạo khách hàng trực tiếp!";
            header("location:index.php");
            exit();
        }
        $email = trim($_POST["txtemail"] ?? "");
        $matkhau = trim($_POST["txtmatkhau"] ?? "123456");
        $hoten = trim($_POST["txthoten"] ?? "");
        $sodt = substr(preg_replace('/[^0-9]/', '', $_POST["txtdienthoai"] ?? ""), 0, 10);
        $cccd = substr(preg_replace('/[^0-9]/', '', $_POST["txtcccd"] ?? ""), 0, 12);

        if(empty($email) || empty($hoten) || empty($sodt)){
            $tb = "Vui lòng nhập đầy đủ các trường thông tin bắt buộc!";
            include("addform.php");
            exit();
        }

        if($nguoidung->laythongtinnguoidung($email)){
            $tb = "Email này đã tồn tại trong hệ thống. Vui lòng chọn email khác!";
            include("addform.php");
            exit();
        }

        $new_kh_id = $nguoidung->themkhachhang($hoten, $email, $sodt, $matkhau, $current_user["id"], $cccd);
        NHATKY::ghi("Thêm khách hàng", "Nhân viên " . $current_user["hoten"] . " tạo khách hàng mới: " . $hoten . " (" . $email . ")", $current_user["id"]);
        $_SESSION["tb_thanhcong"] = "Thêm khách hàng thành công và tự động gán vào danh sách phụ trách của bạn!";
        header("location:index.php");
        break;

    case "sua":
        if($is_admin){
            $_SESSION["tb_loi"] = "Quản trị viên chỉ có quyền giám sát. Không thể chỉnh sửa dữ liệu khách hàng!";
            header("location:index.php");
            exit();
        }
        $id = intval($_GET["id"] ?? 0);
        $kh = $nguoidung->laynguoidungtheoid($id);
        if(!$kh || $kh["loai"] != 3 || ($kh["nhanvien_id"] != $current_user["id"] && !empty($kh["nhanvien_id"]))){
            $_SESSION["tb_loi"] = "Khách hàng không tồn tại hoặc không thuộc quyền phụ trách của bạn!";
            header("location:index.php");
            exit();
        }
        include("editform.php");
        break;

    case "xlsua":
        if($is_admin){
            $_SESSION["tb_loi"] = "Quản trị viên không được phép sửa khách hàng!";
            header("location:index.php");
            exit();
        }
        $id = intval($_POST["id"] ?? 0);
        $kh = $nguoidung->laynguoidungtheoid($id);
        if(!$kh || $kh["loai"] != 3 || ($kh["nhanvien_id"] != $current_user["id"] && !empty($kh["nhanvien_id"]))){
            $_SESSION["tb_loi"] = "Khách hàng không thuộc quyền phụ trách của bạn!";
            header("location:index.php");
            exit();
        }
        $hoten = trim($_POST["txthoten"] ?? "");
        $sodt = substr(preg_replace('/[^0-9]/', '', $_POST["txtdienthoai"] ?? ""), 0, 10);
        $cccd = substr(preg_replace('/[^0-9]/', '', $_POST["txtcccd"] ?? ""), 0, 12);

        $nguoidung->capnhatkhachhang($id, $hoten, $sodt, $cccd);
        NHATKY::ghi("Cập nhật khách hàng", "Nhân viên " . $current_user["hoten"] . " cập nhật hồ sơ khách hàng #" . $id . " (" . $hoten . ")", $current_user["id"]);
        $_SESSION["tb_thanhcong"] = "Cập nhật thông tin khách hàng thành công!";
        header("location:index.php");
        break;

    case "xoa":
        $id = intval($_POST["id"] ?? ($_GET["id"] ?? 0));
        $admin_pwd = $_POST["admin_password"] ?? ($_GET["admin_password"] ?? "");
        
        $kh = $nguoidung->laynguoidungtheoid($id);
        if(!$kh || $kh["loai"] != 3){
            $_SESSION["tb_loi"] = "Khách hàng không tồn tại!";
            header("location:index.php");
            exit();
        }

        if(!$is_admin && !empty($kh["nhanvien_id"]) && $kh["nhanvien_id"] != $current_user["id"]){
            $_SESSION["tb_loi"] = "Khách hàng không thuộc quyền phụ trách của bạn!";
            header("location:index.php");
            exit();
        }

        if(!$nguoidung->kiemtramatkhauadmin($admin_pwd) && !$nguoidung->kiemtranguoidunghople($current_user["email"], $admin_pwd)){
            $_SESSION["tb_loi"] = "Mật khẩu Quản trị viên (Admin) không chính xác! Thao tác xóa khách hàng bị từ chối.";
            header("location:index.php");
            exit();
        }

        $nguoidung->xoanguoidung($id);
        NHATKY::ghi("Xóa khách hàng", $current_user["hoten"] . " đã xóa tài khoản khách hàng #" . $id . " (" . $kh["hoten"] . " - " . $kh["email"] . ") có xác thực mật khẩu Admin", $current_user["id"]);
        $_SESSION["tb_thanhcong"] = "Đã xác thực Quản trị viên và xóa khách hàng thành công!";
        header("location:index.php");
        break;

    case "chitiet":
        $id = intval($_GET["id"] ?? 0);
        $kh = $nguoidung->laynguoidungtheoid($id);
        if(!$kh || $kh["loai"] != 3){
            $_SESSION["tb_loi"] = "Khách hàng không tồn tại!";
            header("location:index.php");
            exit();
        }
        if(!$is_admin && !empty($kh["nhanvien_id"]) && $kh["nhanvien_id"] != $current_staff_id){
            $_SESSION["tb_loi"] = "Bạn không có quyền xem thông tin của khách hàng thuộc nhân viên khác phụ trách!";
            header("location:index.php");
            exit();
        }
        $dh = new DONHANG();
        $tg = new TRAGOP();
        $diachi = new DIACHI();
        $ds_donhang = $dh->laydanhsachdonhangtheokh($id);
        $ds_tragop = $tg->laydanhsachtragoptheokh($id);
        $ds_diachi = $diachi->laytatcadiachikhachhang($id);
        
        $nhanvien_phutrach = null;
        if(!empty($kh["nhanvien_id"])){
            $nhanvien_phutrach = $nguoidung->laynguoidungtheoid($kh["nhanvien_id"]);
        }

        $tong_chi_tieu = 0;
        foreach($ds_donhang as $d_item){
            if($d_item["trangthaitt"] == 4 || $d_item["trangthaitt"] == 1 || $d_item["trangthaitt"] == 2){
                $tong_chi_tieu += $d_item["tongtien"];
            }
        }
        include("chitiet.php");
        break;

    case "toggle_blacklist":
        if(!$is_admin){
            $_SESSION["tb_loi"] = "Chỉ Quản trị viên cấp cao mới có thẩm quyền điều chỉnh danh sách Blacklist nợ xấu!";
            header("location:index.php");
            exit();
        }
        $id = intval($_GET["id"] ?? 0);
        $kh = $nguoidung->laynguoidungtheoid($id);
        if($kh){
            $new_bl = ($kh["is_blacklist"] == 1) ? 0 : 1;
            $db_b = DATABASE::connect();
            $st = $db_b->prepare("UPDATE nguoidung SET is_blacklist = :bl WHERE id = :id");
            $st->bindValue(':bl', $new_bl);
            $st->bindValue(':id', $id);
            $st->execute();
            NHATKY::ghi("Cập nhật Blacklist", "Quản trị viên " . $current_user["hoten"] . " cập nhật Blacklist cho khách hàng #" . $id . " thành " . ($new_bl ? "Nợ xấu" : "Bình thường"), $current_user["id"]);
            $_SESSION["tb_thanhcong"] = "Đã cập nhật trạng thái Blacklist tín dụng thành công!";
            header("location:index.php?action=chitiet&id=" . $id);
            exit();
        }
        header("location:index.php");
        break;

    default:
        header("location:index.php");
        break;
}
?>