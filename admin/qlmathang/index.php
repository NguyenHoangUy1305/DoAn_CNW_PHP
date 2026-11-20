<?php 
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
if(!isset($_SESSION["nguoidung"])){
    header("location:../index.php");
    exit();
}

require_once("../../model/database.php");
require_once("../../model/danhmuc.php");
require_once("../../model/thuonghieu.php");
require_once("../../model/mathang.php");
require_once("../../model/nguoidung.php");
require_once("../../model/nhatky.php");

if(isset($_REQUEST["action"])){
    $action = $_REQUEST["action"];
}
else{
    $action = "xem";
}

$dm = new DANHMUC();
$th = new THUONGHIEU();
$mh = new MATHANG();

switch($action){
    case "xem":
        $dsthuonghieu = $th->laytatcathuonghieu();
        $dsdanhmuc = $dm->laydanhmuc();
        $loc_th = isset($_GET["thuonghieu_id"]) ? intval($_GET["thuonghieu_id"]) : 0;
        $loc_dm = isset($_GET["danhmuc_id"]) ? intval($_GET["danhmuc_id"]) : 0;

        $is_admin = ($_SESSION["nguoidung"]["loai"] == 1);
        $sapxep = $_GET["sapxep"] ?? ($is_admin ? "loinhuan_desc" : "moinhat");

        $mathang = $mh->laymathang();
        if($loc_th > 0){
            $mathang = array_filter($mathang, function($item) use ($loc_th){
                return ($item["thuonghieu_id"] == $loc_th);
            });
        }
        if($loc_dm > 0){
            $mathang = array_filter($mathang, function($item) use ($loc_dm){
                return ($item["danhmuc_id"] == $loc_dm);
            });
        }

        if($sapxep == "loinhuan_desc"){
            usort($mathang, function($a, $b){
                $marginA = ($a["giaban"] > 0) ? (($a["giaban"] - $a["giagoc"]) / $a["giaban"]) : 0;
                $marginB = ($b["giaban"] > 0) ? (($b["giaban"] - $b["giagoc"]) / $b["giaban"]) : 0;
                if(abs($marginA - $marginB) < 0.0001){
                    $laiA = $a["giaban"] - $a["giagoc"];
                    $laiB = $b["giaban"] - $b["giagoc"];
                    return $laiB <=> $laiA;
                }
                return ($marginB > $marginA) ? 1 : -1;
            });
        } elseif($sapxep == "loinhuan_asc"){
            usort($mathang, function($a, $b){
                $marginA = ($a["giaban"] > 0) ? (($a["giaban"] - $a["giagoc"]) / $a["giaban"]) : 0;
                $marginB = ($b["giaban"] > 0) ? (($b["giaban"] - $b["giagoc"]) / $b["giaban"]) : 0;
                return ($marginA > $marginB) ? 1 : -1;
            });
        } elseif($sapxep == "tienlai_desc"){
            usort($mathang, function($a, $b){
                $laiA = $a["giaban"] - $a["giagoc"];
                $laiB = $b["giaban"] - $b["giagoc"];
                return $laiB <=> $laiA;
            });
        } elseif($sapxep == "giaban_desc"){
            usort($mathang, function($a, $b){
                return $b["giaban"] <=> $a["giaban"];
            });
        } elseif($sapxep == "giaban_asc"){
            usort($mathang, function($a, $b){
                return $a["giaban"] <=> $b["giaban"];
            });
        } elseif($sapxep == "tonkho_asc"){
            usort($mathang, function($a, $b){
                return $a["soluongton"] <=> $b["soluongton"];
            });
        }

        include("main.php");
        break;

    case "them":
        if($_SESSION["nguoidung"]["loai"] != 1){
            $_SESSION["tb_loi"] = "Quyền hạn từ chối: Nghiệp vụ thêm mặt hàng mới chỉ thuộc thẩm quyền của Quản trị viên (Admin)!";
            header("location:index.php");
            exit();
        }
        $dsthuonghieu = $th->laytatcathuonghieu();
        $dsdanhmuc = $dm->laydanhmuc();
        include("addform.php");
        break;

    case "xulythem":	
        if($_SESSION["nguoidung"]["loai"] != 1){
            $_SESSION["tb_loi"] = "Quyền hạn từ chối: Thao tác thêm sản phẩm chỉ thuộc thẩm quyền của Quản trị viên (Admin)!";
            header("location:index.php");
            exit();
        }
        $hinhanh = "images/products/" . basename($_FILES["filehinhanh"]["name"]);
        $duongdan = "../../" . $hinhanh;
        if(!empty($_FILES["filehinhanh"]["name"])){
            move_uploaded_file($_FILES["filehinhanh"]["tmp_name"], $duongdan);
        } else {
            $hinhanh = "images/products/udm-se.png";
        }
        
        $gianhap = ($_SESSION["nguoidung"]["loai"] == 1) ? floatval($_POST["txtgianhap"] ?? 0) : 0;
        $gianiemyet = !empty($_POST["txtgianiemyet"]) ? floatval($_POST["txtgianiemyet"]) : null;
        $giaban = floatval($_POST["txtgiaban"] ?? 0);

        $mathanghh = new MATHANG();
        $mathanghh->settenmathang(trim($_POST["txttenmathang"]));
        $mathanghh->setmota(trim($_POST["txtmota"]));
        $mathanghh->setgiagoc($gianhap);
        $mathanghh->setgianiemyet($gianiemyet);
        $mathanghh->setgiaban($giaban);
        $mathanghh->setsoluongton(intval($_POST["txtsoluong"]));
        $mathanghh->setdanhmuc_id(intval($_POST["optdanhmuc"]));
        $mathanghh->setthuonghieu_id(intval($_POST["optthuonghieu"] ?? 1));
        $mathanghh->sethinhanh($hinhanh);
        $mh->themmathang($mathanghh);
        
        NHATKY::ghi("Thêm thiết bị", "Thêm sản phẩm mới: " . $_POST["txttenmathang"] . " (" . number_format($giaban) . " đ)", $_SESSION["nguoidung"]["id"]);
        $_SESSION["tb_thanhcong"] = "Đã thêm thiết bị mới vào kho thành công!";
        header("location:index.php");
        break;

    case "xoa":
        if($_SESSION["nguoidung"]["loai"] != 1){
            $_SESSION["tb_loi"] = "Quyền truy cập bị từ chối: Chỉ Quản trị viên cấp cao mới có quyền xóa thiết bị khỏi hệ thống!";
            header("location:index.php");
            exit();
        }
        $id = intval($_POST["id"] ?? ($_GET["id"] ?? 0));
        $mk = $_POST["admin_password"] ?? ($_GET["admin_password"] ?? "");
        $nd = new NGUOIDUNG();
        if(!$nd->kiemtranguoidunghople($_SESSION["nguoidung"]["email"], $mk)){
            $_SESSION["tb_loi"] = "Mật khẩu xác nhận quản trị viên không chính xác. Thao tác xóa thiết bị bị từ chối!";
        } else {
            if($id > 0){
                $mathanghh = new MATHANG();        
                $mathanghh->setid($id);
                $mh->xoamathang($mathanghh);
                NHATKY::ghi("Xóa thiết bị", "Quản trị viên xóa mặt hàng ID #" . $id, $_SESSION["nguoidung"]["id"]);
                $_SESSION["tb_thanhcong"] = "Đã xóa thiết bị thành công.";
            }
        }
        header("location:index.php");
        break;	

    case "chitiet":
        if(isset($_GET["id"])){ 
            $m = $mh->laymathangtheoid($_GET["id"]);            
            include("detail.php");
        }
        else{
            header("location:index.php");
        }
        break;

    case "sua":
        if($_SESSION["nguoidung"]["loai"] != 1){
            $_SESSION["tb_loi"] = "Quyền hạn từ chối: Nghiệp vụ chỉnh sửa thông số và giá bán mặt hàng chỉ thuộc thẩm quyền của Quản trị viên (Admin)!";
            header("location:index.php");
            exit();
        }
        if(isset($_GET["id"])){ 
            $m = $mh->laymathangtheoid($_GET["id"]);
            $dsthuonghieu = $th->laytatcathuonghieu();
            $dsdanhmuc = $dm->laydanhmuc(); 
            include("updateform.php");
        }
        else{
            header("location:index.php");
        }
        break;

    case "xulysua":
        if($_SESSION["nguoidung"]["loai"] != 1){
            $_SESSION["tb_loi"] = "Quyền hạn từ chối: Thao tác cập nhật thiết bị chỉ thuộc thẩm quyền của Quản trị viên (Admin)!";
            header("location:index.php");
            exit();
        }
        $id = intval($_POST["txtid"]);
        $m_cu = $mh->laymathangtheoid($id);

        $gianhap = ($_SESSION["nguoidung"]["loai"] == 1) ? floatval($_POST["txtgiagoc"] ?? 0) : floatval($m_cu["giagoc"] ?? 0);
        $gianiemyet = !empty($_POST["txtgianiemyet"]) ? floatval($_POST["txtgianiemyet"]) : null;
        $giaban = floatval($_POST["txtgiaban"] ?? 0);

        $mathanghh = new MATHANG();
        $mathanghh->setid($id);
        $mathanghh->setthuonghieu_id(intval($_POST["optthuonghieu"] ?? 1));
        $mathanghh->setdanhmuc_id(intval($_POST["optdanhmuc"]));
        $mathanghh->settenmathang(trim($_POST["txttenhang"]));
        $mathanghh->setmota(trim($_POST["txtmota"]));
        $mathanghh->setgiagoc($gianhap);
        $mathanghh->setgianiemyet($gianiemyet);
        $mathanghh->setgiaban($giaban);
        $soluong_cu = intval($_POST["soluongton_cu"] ?? ($m_cu["soluongton"] ?? 0));
        $soluong_moi = max(0, intval($_POST["txtsoluongton"] ?? 0));
        $lydo_kho = trim($_POST["txtlydo_kho"] ?? "");

        $mathanghh->setsoluongton($soluong_moi);
        $mathanghh->setluotxem(intval($m_cu["luotxem"] ?? 0));
        $mathanghh->setluotmua(intval($m_cu["luotmua"] ?? 0));
        $mathanghh->sethinhanh($_POST["txthinhcu"]);

        if(!empty($_FILES["filehinhanh"]["name"])){
            $hinhanh = "images/products/" . basename($_FILES["filehinhanh"]["name"]);
            $mathanghh->sethinhanh($hinhanh);
            $duongdan = "../../" . $hinhanh;
            move_uploaded_file($_FILES["filehinhanh"]["tmp_name"], $duongdan);
        }
        
        $mh->suamathang($mathanghh);

        if($soluong_moi != $soluong_cu){
            $diff = $soluong_moi - $soluong_cu;
            $sign = ($diff > 0) ? "+{$diff}" : "{$diff}";
            $loai_bien_dong = ($diff > 0) ? "Nhập thêm hàng" : "Xuất / Giảm kho kiểm kê";
            $log_kho = "Điều chỉnh tồn kho sản phẩm '" . $_POST["txttenhang"] . "' từ {$soluong_cu} sang {$soluong_moi} ({$sign} chiếc) - Phân loại: {$loai_bien_dong}";
            if(!empty($lydo_kho)){
                $log_kho .= " - Ghi chú: {$lydo_kho}";
            }
            NHATKY::ghi("Điều chỉnh tồn kho", $log_kho, $_SESSION["nguoidung"]["id"]);
        }

        NHATKY::ghi("Cập nhật thiết bị", "Cập nhật sản phẩm: " . $_POST["txttenhang"], $_SESSION["nguoidung"]["id"]);
        $_SESSION["tb_thanhcong"] = "Cập nhật thiết bị thành công!";
        header("location:index.php");
        break;

    default:
        header("location:index.php");
        break;
}
?>