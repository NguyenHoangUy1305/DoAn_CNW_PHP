<?php 
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
require("../model/database.php");
require("../model/danhmuc.php");
require("../model/mathang.php");
require("../model/giohang.php");
require("../model/khachhang.php");
require("../model/diachi.php");
require("../model/donhang.php");
require("../model/donhangct.php");
require("../model/baohanh.php");
require("../model/vnpay.php");
require("../model/mail.php");
require("../model/voucher.php");
require("../model/danhgia.php");
require("../model/baiviet.php");
require("../model/nhatky.php");
require_once("../model/api_config.php");
require_once("../model/google_oauth.php");
require_once("../model/captcha.php");
require_once("../model/tragop.php");

$dm = new DANHMUC();
$danhmuc = $dm->laydanhmuc();
$mh = new MATHANG();

if(!isset($_SESSION['yeuthich'])){
    $_SESSION['yeuthich'] = array();
}
if(!isset($_SESSION['sosanh'])){
    $_SESSION['sosanh'] = array();
}

if(isset($_REQUEST["action"])){
    $action = $_REQUEST["action"];
}
else{
    $action = "null"; 
}

switch($action){
    case "null": 	
        require_once("../model/thuonghieu.php");
        $th_model = new THUONGHIEU();
        $dsthuonghieu = $th_model->laytatcathuonghieu();
        $thuonghieu_id = intval($_GET["thuonghieu_id"] ?? 0);
        $danhmuc_id = intval($_GET["danhmuc_id"] ?? 0);
        $mucgia = $_GET["mucgia"] ?? "";
        $sapxep = $_GET["sapxep"] ?? "";
        $giamgia = intval($_GET["giamgia"] ?? 0);
        $mathang = $mh->timkiemnangcao("", $danhmuc_id, $mucgia, $sapxep, $thuonghieu_id);
        if($giamgia == 1){
            $mathang = array_filter($mathang, function($m){
                return (!empty($m["gianiemyet"]) && $m["gianiemyet"] > $m["giaban"]);
            });
        }
        include("main.php");
        break;
    case "group": 
        if(isset($_REQUEST["id"])){
            $madm = $_REQUEST["id"];
            $dmuc = $dm->laydanhmuctheoid($madm);
            $tendm = $dmuc["tendanhmuc"];   
            $mathang = $mh->laymathangtheodanhmuc($madm);
            include("group.php");
        }
        else{
            include("main.php");
        }
        break;
    case "detail": 
        if(isset($_GET["id"])){
            $mahang = $_GET["id"];
            $mh->tangluotxem($mahang);
            $mhct = $mh->laymathangtheoid($mahang);
            $madm = $mhct["danhmuc_id"];
            $dmuc = $dm->laydanhmuctheoid($madm);
            $tendm = $dmuc["tendanhmuc"];
            $mathang = $mh->laymathangtheodanhmuc($madm);
            $dg = new DANHGIA();
            $dsdanhgia = $dg->laydanhgiatheomathang($mahang);
            $thongkedanhgia = $dg->tinhtrungbinhsa($mahang);
            $mathang_xemnhieu = $mh->laymathangxemnhieu();
            include("detail.php");
        }
        break;
    case "timkiem_ajax":
        $tukhoa = $_GET["tukhoa"] ?? "";
        $ketqua = $mh->timkiemnhanh($tukhoa, 6);
        header("Content-Type: application/json; charset=UTF-8");
        echo json_encode($ketqua);
        exit();
    case "timkiem":
        $tukhoa = $_GET["tukhoa"] ?? "";
        $danhmuc_id = isset($_GET["danhmuc_id"]) ? intval($_GET["danhmuc_id"]) : 0;
        $mucgia = $_GET["mucgia"] ?? "";
        $sapxep = $_GET["sapxep"] ?? "";
        $mathang = $mh->timkiemnangcao($tukhoa, $danhmuc_id, $mucgia, $sapxep);
        include("search.php");
        break;
    case "guidanhgia":
        $mathang_id = intval($_POST["mathang_id"] ?? ($_GET["id"] ?? 0));
        if(!isset($_SESSION["khachhang"])){
            $_SESSION["login_notice"] = "Vui lòng đăng nhập tài khoản để gửi đánh giá và nhận xét sản phẩm!";
            if($mathang_id > 0){
                $_SESSION["redirect_after_login"] = "index.php?action=detail&id=" . $mathang_id;
            }
            header("Location: index.php?action=dangnhap");
            exit();
        }
        $hoten = !empty($_SESSION["khachhang"]["hoten"]) ? $_SESSION["khachhang"]["hoten"] : "Khách hàng";
        $sosa = intval($_POST["sosa"] ?? 5);
        $noidung = trim($_POST["noidung"] ?? "");
        $nguoidung_id = intval($_SESSION["khachhang"]["id"]);
        
        if(!empty($noidung) && $mathang_id > 0){
            $dg = new DANHGIA();
            $dg->themdanhgia($mathang_id, $nguoidung_id, $hoten, $sosa, $noidung);
            NHATKY::ghi("Gửi đánh giá", "Đánh giá " . $sosa . " sao cho sản phẩm ID " . $mathang_id, $nguoidung_id);
            header("Location: index.php?action=detail&id=" . $mathang_id . "&msg=danhgia_thanhcong");
            exit();
        }
        header("Location: index.php?action=detail&id=" . $mathang_id);
        exit();
    case "baiviet":
        $bv = new BAIVIET();
        $dsbaiviet = $bv->laydanhsachbaiviet();
        $baiviet_noibat = $bv->laybaivietnoibat(4);
        include("baiviet.php");
        break;
    case "baiviet_chitiet":
        $id = isset($_GET["id"]) ? intval($_GET["id"]) : 1;
        $bv = new BAIVIET();
        $bv->tangluotxem($id);
        $baiviet = $bv->laybaiviettheoid($id);
        $baiviet_khac = $bv->laybaivietnoibat(5);
        include("baiviet_chitiet.php");
        break;
    case "chovaogio":    
        $id = $_REQUEST["id"];
        $soluong = isset($_REQUEST["soluong"]) ? intval($_REQUEST["soluong"]) : 1;
        if(isset($_SESSION['giohang'][$id])){
            $soluong += $_SESSION['giohang'][$id];
            $_SESSION['giohang'][$id] = $soluong;
        }
        else{
            themhangvaogio($id, $soluong);
        }
        $giohang = laygiohang();   
        include("cart.php");
        break;
    case "giohang":  
        $giohang = laygiohang();   
        include("cart.php");
        break;
    case "capnhatgio":
        if(isset($_REQUEST["mh"])){
            $ds = $_REQUEST["mh"];
            foreach ($ds as $id => $soluong) {
                if($soluong > 0)
                    capnhatsoluong($id, $soluong);
                else 
                    xoamotmathang($id);                
            }
        }  
        $giohang = laygiohang();   
        include("cart.php");
        break;
    case "xoagiohang":  
        xoagiohang();
        unset($_SESSION['voucher']);
        $giohang = laygiohang();   
        include("cart.php");
        break;
    case "apdungvoucher":
        $mavoucher = $_POST["txtvoucher"] ?? "";
        $vc = new VOUCHER();
        $kq = $vc->kiemtravoucher($mavoucher, tinhtiengiohang());
        $_SESSION['voucher_tb'] = $kq;
        if($kq["hople"]){
            $_SESSION['voucher'] = array(
                "mavoucher" => $kq["voucher"]["mavoucher"],
                "mota" => $kq["voucher"]["mota"],
                "tiengiam" => $kq["tiengiam"]
            );
        }
        $giohang = laygiohang();
        include("cart.php");
        break;
    case "xoavoucher":
        unset($_SESSION['voucher']);
        $giohang = laygiohang();
        include("cart.php");
        break;
    case "themyeuthich":
        $id = $_REQUEST["id"];
        if(!in_array($id, $_SESSION['yeuthich'])){
            $_SESSION['yeuthich'][] = $id;
        }
        $dsyeuthich = array();
        foreach($_SESSION['yeuthich'] as $idyt){
            $item = $mh->laymathangtheoid($idyt);
            if($item) $dsyeuthich[] = $item;
        }
        include("wishlist.php");
        break;
    case "xoayeuthich":
        $id = $_REQUEST["id"];
        if(($key = array_search($id, $_SESSION['yeuthich'])) !== false){
            unset($_SESSION['yeuthich'][$key]);
        }
        $dsyeuthich = array();
        foreach($_SESSION['yeuthich'] as $idyt){
            $item = $mh->laymathangtheoid($idyt);
            if($item) $dsyeuthich[] = $item;
        }
        include("wishlist.php");
        break;
    case "yeuthich":
        $dsyeuthich = array();
        foreach($_SESSION['yeuthich'] as $idyt){
            $item = $mh->laymathangtheoid($idyt);
            if($item) $dsyeuthich[] = $item;
        }
        include("wishlist.php");
        break;
    case "themsosanh":
        $id = $_REQUEST["id"];
        if(!in_array($id, $_SESSION['sosanh'])){
            if(count($_SESSION['sosanh']) >= 4){
                array_shift($_SESSION['sosanh']);
            }
            $_SESSION['sosanh'][] = $id;
        }
        $dssosanh = array();
        foreach($_SESSION['sosanh'] as $idss){
            $item = $mh->laymathangtheoid($idss);
            if($item) $dssosanh[] = $item;
        }
        include("compare.php");
        break;
    case "xoasosanh":
        $id = $_REQUEST["id"];
        if(($key = array_search($id, $_SESSION['sosanh'])) !== false){
            unset($_SESSION['sosanh'][$key]);
        }
        $dssosanh = array();
        foreach($_SESSION['sosanh'] as $idss){
            $item = $mh->laymathangtheoid($idss);
            if($item) $dssosanh[] = $item;
        }
        include("compare.php");
        break;
    case "xoatatsosanh":
        $_SESSION['sosanh'] = array();
        $dssosanh = array();
        include("compare.php");
        break;
    case "sosanh":
        $dssosanh = array();
        foreach($_SESSION['sosanh'] as $idss){
            $item = $mh->laymathangtheoid($idss);
            if($item) $dssosanh[] = $item;
        }
        include("compare.php");
        break;
    case "thanhtoan":        
        $giohang = laygiohang();
        if(count($giohang) == 0){
            $mathang = $mh->laymathang();
            include("main.php");
            break;
        }
        if(!isset($_SESSION["khachhang"])){
            $_SESSION["redirect_after_login"] = "index.php?action=thanhtoan";
            $_SESSION["login_notice"] = "Vui lòng đăng nhập hoặc đăng ký tài khoản để tiếp tục thanh toán đơn hàng.";
            include("loginform.php");
            break;
        }
        $dc = new DIACHI();
        $diachi = $dc->laydiachikhachhang($_SESSION["khachhang"]["id"]);
        include("checkout.php");
        break;
    case "luudonhang": 
        $diachi = $_POST["txtdiachi"];
        $phuongthuctt = isset($_POST["optphuongthuc"]) ? $_POST["optphuongthuc"] : "COD";
        $tragop_kyhan = ($phuongthuctt == "TRAGOP" && isset($_POST["optkyhan"])) ? intval($_POST["optkyhan"]) : 0;
        $voucher_giam = isset($_POST["txtvouchergiam"]) ? floatval($_POST["txtvouchergiam"]) : 0;
        $trangthaitt = 0;
        
        if(!isset($_SESSION["khachhang"])){
            $email = trim($_POST["txtemail"] ?? "");
            $hoten = trim($_POST["txthoten"] ?? "");
            $sodienthoai = substr(preg_replace('/[^0-9]/', '', $_POST["txtsodienthoai"] ?? ""), 0, 10);
            
            $kh = new KHACHHANG();
            if($kh->laythongtinkhachhang($email) == null){
                $khachhang_id = $kh->themkhachhang($email, $sodienthoai, $hoten);
                $dc = new DIACHI();
                $diachi_id = $dc->themdiachi($khachhang_id, $diachi);
                MAILSERVICE::guiemaildangky($email, $hoten);
            }
            else{
                $khachhang = $kh->laythongtinkhachhang($email);
                $khachhang_id = $khachhang["id"];
                $dc = new DIACHI();
                $diachi_info = $dc->laydiachikhachhang($khachhang_id);            
                if($diachi_info != null){
                    $diachi_id = $diachi_info["id"];
                }
                else{
                    $diachi_id = $dc->themdiachi($khachhang_id, $diachi);
                }
            }
            $kh_login = $kh->laythongtinkhachhang($email);
            if($kh_login){
                $_SESSION["khachhang"] = $kh_login;
            }
        }
        else{
            $khachhang_id = $_SESSION["khachhang"]["id"];           
            $hoten = $_SESSION["khachhang"]["hoten"];
            $email = $_SESSION["khachhang"]["email"];
            $dc = new DIACHI();
            $diachi_info = $dc->laydiachikhachhang($khachhang_id);            
            if($diachi_info != null){
                $diachi_id = $diachi_info["id"];
            }
            else{
                $diachi_id = $dc->themdiachi($khachhang_id, $diachi);
            }
        }
        
        $dh = new DONHANG();
        $tg = new TRAGOP();
        $cccd = trim($_POST["txtcccd"] ?? "");
        if($phuongthuctt == "TRAGOP"){
            if($tg->kiemtrablacklist($khachhang_id, $cccd)){
                $_SESSION["login_notice"] = "Tài khoản hoặc số CCCD này đang nằm trong danh sách nợ xấu quá hạn! Đơn hàng trả góp bị từ chối.";
                header("Location: index.php?action=thanhtoan");
                exit();
            }
        }

        $tongtam = tinhtiengiohang();
        $tongtien = max(0, $tongtam - $voucher_giam);
        $mavoucher_applied = isset($_SESSION['voucher']['mavoucher']) ? $_SESSION['voucher']['mavoucher'] : null;
        $donhang_id = $dh->themdonhang($khachhang_id, $diachi_id, $tongtien, $phuongthuctt, $trangthaitt, $tragop_kyhan, $voucher_giam, $mavoucher_applied);

        if($phuongthuctt == "TRAGOP"){
            $cccd_hoten = trim($_POST["txtcccd_hoten"] ?? $hoten);
            $cccd_ngaysinh = $_POST["txtcccd_ngaysinh"] ?? date("Y-m-d");
            $nghenghiep = trim($_POST["txtnghenghiep"] ?? "");
            $thunhap = trim($_POST["txtthunhap"] ?? "");
            $sodt_nguoithan = substr(preg_replace('/[^0-9]/', '', $_POST["txtsodt_nguoithan"] ?? ""), 0, 10);

            $anh_truoc = "default_cccd.png";
            $anh_sau = "default_cccd.png";

            if(!empty($_FILES["file_cccd_truoc"]["name"])){
                $ext = strtolower(pathinfo($_FILES["file_cccd_truoc"]["name"], PATHINFO_EXTENSION));
                $anh_truoc = "cccd_front_" . $donhang_id . "_" . time() . "." . $ext;
                move_uploaded_file($_FILES["file_cccd_truoc"]["tmp_name"], "../images/cccd/" . $anh_truoc);
            }
            if(!empty($_FILES["file_cccd_sau"]["name"])){
                $ext = strtolower(pathinfo($_FILES["file_cccd_sau"]["name"], PATHINFO_EXTENSION));
                $anh_sau = "cccd_back_" . $donhang_id . "_" . time() . "." . $ext;
                move_uploaded_file($_FILES["file_cccd_sau"]["tmp_name"], "../images/cccd/" . $anh_sau);
            }

            $tg_id = $tg->taohosotragop($donhang_id, $khachhang_id, $cccd, $cccd_hoten, $cccd_ngaysinh, $anh_truoc, $anh_sau, $nghenghiep, $thunhap, $sodt_nguoithan, $tongtien, $tragop_kyhan);
            NHATKY::ghi("Hồ sơ trả góp", "Tạo hồ sơ trả góp #" . $tg_id . " cho đơn hàng DH" . $donhang_id . " (" . $tragop_kyhan . " tháng)", $khachhang_id);
        }
        
        $ct = new DONHANGCT();      
        $bh = new BAOHANH();
        $giohang = laygiohang();
        $ngayhethan = date("Y-m-d H:i:s", strtotime("+24 months"));

        foreach($giohang as $id => $mh_item){
            $dongia = $mh_item["giaban"];
            $soluong = $mh_item["soluong"];
            $thanhtien = $mh_item["thanhtien"];
            $ct->themchitietdonhang($donhang_id, $id, $dongia, $soluong, $thanhtien);
            $mh->capnhatsoluong($id, $soluong);

            for($k = 0; $k < $soluong; $k++){
                $prefix = strtoupper(substr(preg_replace('/[^A-Za-z0-9]/', '', $mh_item["tenmathang"]), 0, 6));
                $maserial = "UI-" . $prefix . "-" . rand(100000, 999999);
                $bh->taobaohanh($donhang_id, $id, $khachhang_id, $maserial, $ngayhethan);
            }
        }
        
        $dsbaohanh = $bh->laybaohanhtheodonhang($donhang_id);
        MAILSERVICE::guiemaildonhang($email, $hoten, $donhang_id, $tongtien, $dsbaohanh, $phuongthuctt);
        NHATKY::ghi("Đặt hàng", "Đơn hàng #" . $donhang_id . " thành công (" . $phuongthuctt . ") - Tổng tiền: " . number_format($tongtien) . " đ", $khachhang_id);
        unset($_SESSION['voucher']);

        if($phuongthuctt == "VNPAY"){
            $vnpayLiveUrl = VNPAY::taourlthanhtoan($donhang_id, $tongtien, "Thanh toan don hang DH" . $donhang_id);
            include("vnpay_pay.php");
            exit();
        }
        
        xoagiohang();
        include("message.php");
        break;
    case "vnpay_return":
        $vnp_SecureHash = $_GET['vnp_SecureHash'] ?? "";
        $vnp_TxnRef = $_GET['vnp_TxnRef'] ?? 0;
        $vnp_Amount = $_GET['vnp_Amount'] ?? 0;
        $vnp_ResponseCode = $_GET['vnp_ResponseCode'] ?? "";
        $vnp_TransactionNo = $_GET['vnp_TransactionNo'] ?? "";
        $vnp_BankCode = $_GET['vnp_BankCode'] ?? "";

        $dh = new DONHANG();
        $bh = new BAOHANH();
        $dsbaohanh = $bh->laybaohanhtheodonhang($vnp_TxnRef);

        if(VNPAY::kiemtrachuky($_GET) && $vnp_ResponseCode == '00'){
            $vnpay_success = true;
            $dh->capnhattrangthaithanhtoan($vnp_TxnRef, 1);
            xoagiohang();
        }
        else{
            $vnpay_success = false;
            if($vnp_ResponseCode != '00'){
                $vnpay_message = "Khách hàng đã hủy giao dịch hoặc thanh toán không thành công (Mã phản hồi VNPAY: " . $vnp_ResponseCode . ").";
                $dh->capnhattrangthaithanhtoan($vnp_TxnRef, 4, "Giao dịch VNPAY thất bại hoặc bị khách hủy (Mã " . $vnp_ResponseCode . ")");
            }
            else{
                $vnpay_message = "Chữ ký bảo mật VNPAY không hợp lệ.";
            }
        }
        include("vnpay_return.php");
        break;
    case "baohanh":
        if(isset($_REQUEST["tukhoa"]) && trim($_REQUEST["tukhoa"]) != ""){
            $tukhoa = trim($_REQUEST["tukhoa"]);
            $bh = new BAOHANH();
            $ketquabaohanh = $bh->tracuubaohanh($tukhoa);
        }
        include("baohanh.php");
        break;
    case "dangky":
        include("register.php");
        break;
    case "xldangky":
        $hoten = trim($_POST["txthoten"] ?? "");
        $email = trim($_POST["txtemail"] ?? "");
        $sodt = preg_replace('/[^0-9]/', '', $_POST["txtsodienthoai"] ?? "");
        $matkhau = $_POST["txtmatkhau"] ?? "";
        $nhaplaimatkhau = $_POST["txtnhaplaimatkhau"] ?? "";
        $diachi = trim($_POST["txtdiachi"] ?? "");

        $kh = new KHACHHANG();
        if(empty($hoten) || empty($email) || empty($sodt) || empty($matkhau)){
            $tb_dangky = "Vui lòng điền đầy đủ các thông tin bắt buộc (*)";
            include("register.php");
        } elseif(strlen($sodt) !== 10 || substr($sodt, 0, 1) !== '0'){
            $tb_dangky = "Số điện thoại phải gồm đúng 10 chữ số bắt đầu bằng số 0!";
            include("register.php");
        } elseif($matkhau !== $nhaplaimatkhau){
            $tb_dangky = "Mật khẩu xác nhận không trùng khớp!";
            include("register.php");
        } elseif(strlen($matkhau) < 6){
            $tb_dangky = "Mật khẩu phải có độ dài tối thiểu 6 ký tự!";
            include("register.php");
        } elseif($kh->kiemtraemailtontai($email)){
            $tb_dangky = "Địa chỉ email này đã được đăng ký tài khoản. Vui lòng đăng nhập!";
            include("register.php");
        } else {
            $new_id = $kh->dangky($email, $matkhau, $sodt, $hoten, $diachi);
            MAILSERVICE::guiemaildangky($email, $hoten);
            NHATKY::ghi("Đăng ký tài khoản", "Khách hàng " . $hoten . " (" . $email . ") đăng ký thành công", $new_id);

            $_SESSION["login_notice"] = "Đăng ký tài khoản thành công! Vui lòng đăng nhập bằng tài khoản và mật khẩu vừa tạo để bắt đầu mua sắm.";
            header("Location: index.php?action=dangnhap&email=" . urlencode($email));
            exit();
        }
        break;
    case "dangnhap":
        if(isset($_GET["redirect"])){
            $_SESSION["redirect_after_login"] = $_GET["redirect"];
        }
        include("loginform.php");
        break;
    case "dangnhap_google":
        $google_url = GOOGLE_OAUTH::layurldangnhap();
        header("Location: " . $google_url);
        exit();
        break;
    case "google_callback":
        if(isset($_GET["code"])){
            $code = $_GET["code"];
            $user_info = GOOGLE_OAUTH::laythongtinnguoidung($code);
            if($user_info && isset($user_info["email"])){
                $email = $user_info["email"];
                $hoten = $user_info["name"] ?? "Khách hàng Google";
                $picture = $user_info["picture"] ?? "";
                
                $kh = new KHACHHANG();
                $user = $kh->luuNguoidungGoogle($email, $hoten, $picture);
                if($user){
                    $_SESSION["khachhang"] = $user;
                    if(!empty($user["is_new"])){
                        MAILSERVICE::guiemaildangky($email, $hoten);
                    }
                    NHATKY::ghi("Đăng nhập Google API", "Khách hàng " . $hoten . " (" . $email . ") đăng nhập qua Google OAuth 2.0", $user["id"]);
                    
                    if(isset($_SESSION["redirect_after_login"])){
                        $redirect = $_SESSION["redirect_after_login"];
                        unset($_SESSION["redirect_after_login"]);
                        header("Location: " . $redirect);
                        exit();
                    } else {
                        header("Location: index.php?action=hoso");
                        exit();
                    }
                } else {
                    $tb = "Không thể đồng bộ tài khoản Google. Vui lòng thử lại!";
                    include("loginform.php");
                }
            } else {
                $tb = "Không thể lấy thông tin xác thực từ Google. Vui lòng thử lại!";
                include("loginform.php");
            }
        } else {
            header("Location: index.php?action=dangnhap");
            exit();
        }
        break;
    case "hoso":
        if(!isset($_SESSION["khachhang"])){
            header("Location: index.php?action=dangnhap");
            exit();
        }
        $kh = new KHACHHANG();
        $user_fresh = $kh->laythongtinkhachhangtheoid($_SESSION["khachhang"]["id"]);
        if($user_fresh){
            if(!empty($user_fresh["hinhanh"]) && strpos($user_fresh["hinhanh"], "http") === 0){
                $cached_file = $kh->taianhdaidienGoogle($user_fresh["hinhanh"], $user_fresh["id"]);
                $user_fresh["hinhanh"] = $cached_file;
            }
            $_SESSION["khachhang"] = $user_fresh;
        }
        $dc = new DIACHI();
        $diachi_macdinh = $dc->laydiachikhachhang($_SESSION["khachhang"]["id"]);
        $dh = new DONHANG();
        $ds_don = $dh->laydanhsachdonhangtheokh($_SESSION["khachhang"]["id"]);
        $tong_donhang = count($ds_don);
        include("profile.php");
        break;
    case "xlcapnhathoso":
        if(!isset($_SESSION["khachhang"])){
            header("Location: index.php?action=dangnhap");
            exit();
        }
        $id = intval($_SESSION["khachhang"]["id"]);
        $hoten = trim($_POST["txthoten"] ?? "");
        $sodt = substr(preg_replace('/[^0-9]/', '', $_POST["txtsodienthoai"] ?? ""), 0, 10);
        $cccd = substr(preg_replace('/[^0-9]/', '', $_POST["txtcccd"] ?? ""), 0, 12);
        $diachi = trim($_POST["txtdiachi"] ?? "");

        if(empty($hoten) || empty($sodt)){
            header("Location: index.php?action=hoso&err=thieu_thongtin");
            exit();
        }

        $kh = new KHACHHANG();
        $kh->capnhathoso($id, $hoten, $sodt, $cccd);

        if(!empty($diachi)){
            $dc = new DIACHI();
            $dc->capnhatdiachimacdinh($id, $diachi);
        }

        $user_fresh = $kh->laythongtinkhachhangtheoid($id);
        if($user_fresh){
            $_SESSION["khachhang"] = $user_fresh;
        }

        NHATKY::ghi("Cập nhật hồ sơ", "Khách hàng " . $hoten . " cập nhật thông tin cá nhân", $id);
        header("Location: index.php?action=hoso&msg=capnhat_thanhcong");
        exit();
        break;
    case "xlcapnhathinhdaidien":
        if(!isset($_SESSION["khachhang"])){
            header("Location: index.php?action=dangnhap");
            exit();
        }
        $id = intval($_SESSION["khachhang"]["id"]);
        if(isset($_FILES["fhinhanh"]) && $_FILES["fhinhanh"]["error"] == 0){
            $file_tmp = $_FILES["fhinhanh"]["tmp_name"];
            $file_name = $_FILES["fhinhanh"]["name"];
            $file_size = $_FILES["fhinhanh"]["size"];
            $ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
            $allowed = ["jpg", "jpeg", "png", "webp"];

            if(in_array($ext, $allowed) && $file_size <= 3 * 1024 * 1024){
                $new_filename = "avatar_" . $id . "_" . time() . "." . $ext;
                $target_dir = "../images/users/";
                if(!is_dir($target_dir)){
                    mkdir($target_dir, 0777, true);
                }
                $target_path = $target_dir . $new_filename;
                if(move_uploaded_file($file_tmp, $target_path)){
                    $kh = new KHACHHANG();
                    $kh->capnhathinhdaidien($id, $new_filename);
                    $user_fresh = $kh->laythongtinkhachhangtheoid($id);
                    if($user_fresh){
                        $_SESSION["khachhang"] = $user_fresh;
                    }
                    NHATKY::ghi("Đổi ảnh đại diện", "Khách hàng cập nhật ảnh đại diện mới", $id);
                    header("Location: index.php?action=hoso&msg=avatar_thanhcong");
                    exit();
                }
            }
        }
        header("Location: index.php?action=hoso&err=file_khonghople");
        exit();
        break;
    case "xldoimatkhau":
        if(!isset($_SESSION["khachhang"])){
            header("Location: index.php?action=dangnhap");
            exit();
        }
        $id = intval($_SESSION["khachhang"]["id"]);
        $matkhaucu = $_POST["txtmatkhaucu"] ?? "";
        $matkhaumoi = $_POST["txtmatkhaumoi"] ?? "";
        $nhaplaimatkhau = $_POST["txtnhaplaimatkhau"] ?? "";

        $kh = new KHACHHANG();
        if(!$kh->kiemtramatkhau($id, $matkhaucu)){
            header("Location: index.php?action=hoso&err=matkhaucu_sai");
            exit();
        }

        if(strlen($matkhaumoi) < 6){
            header("Location: index.php?action=hoso&err=matkhau_ngan");
            exit();
        }

        if($matkhaumoi !== $nhaplaimatkhau){
            header("Location: index.php?action=hoso&err=matkhaumoi_khongkhop");
            exit();
        }

        $kh->doimatkhau($id, $matkhaumoi);
        NHATKY::ghi("Đổi mật khẩu", "Khách hàng đổi mật khẩu tài khoản thành công", $id);
        header("Location: index.php?action=hoso&msg=doimatkhau_thanhcong");
        exit();
        break;
    case "xldoiemail":
        if(!isset($_SESSION["khachhang"])){
            header("Location: index.php?action=dangnhap");
            exit();
        }
        $id = intval($_SESSION["khachhang"]["id"]);
        $matkhau_xacthuc = $_POST["txtmatkhau_xacthuc"] ?? "";
        $email_moi = trim($_POST["txtemail_moi"] ?? "");

        $kh = new KHACHHANG();
        if(!$kh->kiemtramatkhau($id, $matkhau_xacthuc)){
            header("Location: index.php?action=hoso&err=matkhau_xacthuc_sai");
            exit();
        }

        if(empty($email_moi) || !filter_var($email_moi, FILTER_VALIDATE_EMAIL)){
            header("Location: index.php?action=hoso&err=email_khonghople");
            exit();
        }

        if(strtolower($email_moi) === strtolower($_SESSION["khachhang"]["email"])){
            header("Location: index.php?action=hoso&err=email_trung_cu");
            exit();
        }

        if($kh->kiemtraemailtontai($email_moi)){
            header("Location: index.php?action=hoso&err=email_datontai");
            exit();
        }

        $old_email = $_SESSION["khachhang"]["email"];
        $kh->doiemail($id, $email_moi);
        $_SESSION["khachhang"]["email"] = $email_moi;

        $tieude_tb = "[UI Store] Cảnh báo an ninh: Thay đổi địa chỉ email tài khoản";
        $nd_tb = "<html><body style='font-family: Arial, sans-serif; color: #0f172a;'><div style='padding: 20px; border: 1px solid #e2e8f0; border-radius: 8px;'>";
        $nd_tb .= "<h3 style='color: #0284c7;'>THAY ĐỔI ĐỊA CHỈ EMAIL TÀI KHOẢN THÀNH CÔNG</h3>";
        $nd_tb .= "<p>Xin chào <strong>" . htmlspecialchars($_SESSION["khachhang"]["hoten"]) . "</strong>,</p>";
        $nd_tb .= "<p>Hệ thống UI Store vừa ghi nhận địa chỉ email đăng nhập của quý khách đã được chuyển từ <code>" . htmlspecialchars($old_email) . "</code> sang <code>" . htmlspecialchars($email_moi) . "</code>.</p>";
        $nd_tb .= "<p>Thời gian thay đổi: <strong>" . date("H:i:s d/m/Y") . "</strong></p>";
        $nd_tb .= "<p style='color: #dc2626;'>Nếu không phải bạn thực hiện thao tác này, vui lòng liên hệ ngay với Hotline UI Store: 1900 8486 để được hỗ trợ khóa tài khoản khẩn cấp.</p>";
        $nd_tb .= "</div></body></html>";
        MAILSERVICE::guiquasmtp($old_email, $tieude_tb, $nd_tb);
        MAILSERVICE::guiquasmtp($email_moi, $tieude_tb, $nd_tb);

        NHATKY::ghi("Đổi địa chỉ email", "Khách hàng đổi email từ {$old_email} sang {$email_moi}", $id);
        header("Location: index.php?action=hoso&msg=doiemail_thanhcong");
        exit();
        break;
    case "xldangnhap_taikhoan":
    case "xldangnhap":
        $taikhoan = trim($_POST["txttaikhoan"] ?? ($_POST["txtemail"] ?? ""));
        $matkhau = $_POST["txtmatkhau"] ?? "";
        $kh = new KHACHHANG();
        $user = $kh->kiemtradangnhaptaikhoan($taikhoan, $matkhau);
        if($user){
            if($user["loai"] == 1 || $user["loai"] == 2){
                $_SESSION["nguoidung"] = $user;
                $vaitro = ($user["loai"] == 1) ? "Quản trị viên" : "Nhân viên";
                NHATKY::ghi("Đăng nhập hệ thống", $vaitro . " " . $user["hoten"] . " đăng nhập qua cổng thống nhất", $user["id"]);
                header("Location: ../admin/ktnguoidung/index.php");
                exit();
            }
            else{
                $_SESSION["khachhang"] = $user;
                NHATKY::ghi("Đăng nhập tài khoản", "Khách hàng " . $user["hoten"] . " đăng nhập", $user["id"]);
                if(isset($_SESSION["redirect_after_login"])){
                    $redirect = $_SESSION["redirect_after_login"];
                    unset($_SESSION["redirect_after_login"]);
                    header("Location: " . $redirect);
                    exit();
                } else {
                    header("Location: index.php?action=thongtin");
                    exit();
                }
            }
        } else {
            $tb = "Tài khoản hoặc mật khẩu không chính xác!";
            include("loginform.php");
        }
        break;
    case "xlotp":
        if(isset($_POST["txtotp"]) && isset($_SESSION["temp_otp"])){
            $otp_nhap = trim($_POST["txtotp"]);
            if($otp_nhap == $_SESSION["temp_otp"]){
                $_SESSION["khachhang"] = $_SESSION["temp_user"];
                NHATKY::ghi("Đăng nhập OTP", "Khách hàng xác thực 2FA thành công", $_SESSION["khachhang"]["id"]);
                unset($_SESSION["temp_user"]);
                unset($_SESSION["temp_otp"]);
                if(isset($_SESSION["redirect_after_login"])){
                    $redirect = $_SESSION["redirect_after_login"];
                    unset($_SESSION["redirect_after_login"]);
                    header("Location: " . $redirect);
                    exit();
                } else {
                    $dh = new DONHANG();
                    $donhang = $dh->laydanhsachdonhangtheokh($_SESSION["khachhang"]["id"]);
                    include("info.php");
                }
            }
            else{
                $tb_otp = "Mã xác thực OTP cấp 2 không chính xác. Vui lòng thử lại!";
                include("otp.php");
            }
        }
        else{
            include("loginform.php");
        }
        break;
    case "thongtin":
        $dh = new DONHANG();
        $dhct = new DONHANGCT();
        $bh = new BAOHANH();
        $donhang = [];
        $donhangct = [];
        $dsbaohanh = [];
        $donhang_tracuu = null;

        if(isset($_SESSION["khachhang"])){
            $donhang = $dh->laydanhsachdonhangtheokh($_SESSION["khachhang"]["id"]);
            foreach($donhang as &$d_item){
                $d_item["items"] = $dhct->laychitietdonhang($d_item["id"]);
            }
            unset($d_item);

            $dhid = isset($_REQUEST["dhid"]) ? intval($_REQUEST["dhid"]) : 0;
            if($dhid > 0){
                $donhangct = $dhct->laychitietdonhang($dhid);
                $dsbaohanh = $bh->laybaohanhtheodonhang($dhid);
                $donhang_tracuu = $dh->laydonhangtheoid($dhid);
            }
        }

        if(isset($_REQUEST["txtmadon"]) || isset($_REQUEST["txtsodt"])){
            $madon = intval(preg_replace('/[^0-9]/', '', $_REQUEST["txtmadon"] ?? "0"));
            $sodt = trim($_REQUEST["txtsodt"] ?? "");
            if($madon > 0){
                $dh_tim = $dh->laydonhangtheoid($madon);
                if($dh_tim && ($sodt == "" || $dh_tim["sodienthoai"] == $sodt)){
                    $donhang_tracuu = $dh_tim;
                    $donhangct = $dhct->laychitietdonhang($madon);
                    $dsbaohanh = $bh->laybaohanhtheodonhang($madon);
                }
            } elseif($sodt != "") {
                $all_dh = $dh->laytatcadonhang();
                $donhang = array_filter($all_dh, function($item) use ($sodt){
                    return ($item["sodienthoai"] == $sodt);
                });
                if(count($donhang) > 0){
                    $first = reset($donhang);
                    $donhangct = $dhct->laychitietdonhang($first["id"]);
                    $dsbaohanh = $bh->laybaohanhtheodonhang($first["id"]);
                    $donhang_tracuu = $first;
                }
            }
        }

        $ds_ky_tragop = [];
        if($donhang_tracuu != null && ($donhang_tracuu["phuongthuctt"] ?? "") == "TRAGOP"){
            $tg_temp = new TRAGOP();
            $hs_tg = $tg_temp->laychitiettheodonhang($donhang_tracuu["id"]);
            if($hs_tg){
                $ds_ky_tragop = $tg_temp->laydanhsachky($hs_tg["id"]);
            }
        }

        include("info.php");
        break;
    case "huydon":
        if(isset($_POST["txtdonhang_id"]) && isset($_SESSION["khachhang"])){
            $dh_id = intval($_POST["txtdonhang_id"]);
            $lydo = trim($_POST["txtlydohuy"] ?? "Khách hàng yêu cầu hủy đơn");
            $dh = new DONHANG();
            if($dh->huydonhangkhachhang($dh_id, $_SESSION["khachhang"]["id"], $lydo)){
                NHATKY::ghi("Khách hủy đơn", "Khách hàng hủy đơn hàng DH" . $dh_id . " (Đã hoàn kho)", $_SESSION["khachhang"]["id"]);
                $_SESSION["login_notice"] = "Đã hủy đơn hàng DH" . str_pad($dh_id, 6, "0", STR_PAD_LEFT) . " thành công! Toàn bộ số lượng tồn kho đã được hoàn trả lại hệ thống.";
            } else {
                $_SESSION["login_notice"] = "Không thể hủy đơn hàng này do đơn đã được đóng gói hoặc đang vận chuyển.";
            }
            header("Location: index.php?action=thongtin&dhid=" . $dh_id);
            exit();
        }
        header("Location: index.php?action=thongtin");
        exit();
        break;
    case "khach_danhanhang":
        if(isset($_POST["txtdonhang_id"]) && isset($_SESSION["khachhang"])){
            $dh_id = intval($_POST["txtdonhang_id"]);
            $dh = new DONHANG();
            $d_info = $dh->laydonhangtheoid($dh_id);
            if($d_info && $d_info["nguoidung_id"] == $_SESSION["khachhang"]["id"]){
                if($d_info["trangthaitt"] == 2 || $d_info["trangthaitt"] == 1){
                    $dh->capnhattrangthaithanhtoan($dh_id, 3, "", $d_info["mavandon"] ?: ("UI-EXP-" . $dh_id), $d_info["shipper_ten"] ?: "Nguyễn Văn Giao (UI Express)", $d_info["shipper_sdt"] ?: "0988112233");
                    NHATKY::ghi("Khách nhận hàng", "Khách hàng xác nhận đã nhận kiện hàng nguyên vẹn đơn hàng #DH" . $dh_id, $_SESSION["khachhang"]["id"]);
                    $_SESSION["login_notice"] = "Xác nhận nhận hàng thành công! Đơn hàng #DH" . str_pad($dh_id, 6, "0", STR_PAD_LEFT) . " đã hoàn tất giao hàng. Cảm ơn quý khách đã tin dùng sản phẩm tại UI Store.";
                }
            }
            header("Location: index.php?action=thongtin&dhid=" . $dh_id);
            exit();
        }
        header("Location: index.php?action=thongtin");
        exit();
        break;
    case "giadap_giaohang":
        if(isset($_GET["dhid"]) && (isset($_SESSION["khachhang"]) || isset($_SESSION["nguoidung"]))){
            $dh_id = intval($_GET["dhid"]);
            $dh = new DONHANG();
            $d_info = $dh->laydonhangtheoid($dh_id);
            if($d_info){
                $target_st = intval($_GET["target"] ?? 2);
                $dh->capnhattrangthaithanhtoan($dh_id, $target_st, "", $d_info["mavandon"] ?: ("UI-EXP-" . $dh_id), $d_info["shipper_ten"] ?: "Nguyễn Văn Giao (UI Express)", $d_info["shipper_sdt"] ?: "0988112233");
                $ten_trangthai = ($target_st == 2) ? "Đang giao hàng (In Transit)" : (($target_st == 3) ? "Giao thành công (Hoàn tất)" : "Đã xác nhận / Đang đóng gói");
                $_SESSION["login_notice"] = "Mô phỏng vận đơn: Đã chuyển đơn hàng DH" . str_pad($dh_id, 6, "0", STR_PAD_LEFT) . " sang trạng thái " . $ten_trangthai;
            }
            header("Location: index.php?action=thongtin&dhid=" . $dh_id);
            exit();
        }
        header("Location: index.php?action=thongtin");
        exit();
        break;
    case "khach_thanhtoanky":
        if(isset($_SESSION["khachhang"])){
            $tg = new TRAGOP();
            $pt = $_POST["phuongthuc"] ?? "VIETQR";
            $tg_id_check = intval($_POST["tg_id"] ?? 0);
            if($tg_id_check > 0){
                $hs_check = $tg->laychitiet($tg_id_check);
                if($hs_check && $hs_check["trangthai"] == 0){
                    $_SESSION["login_notice"] = "Hồ sơ trả góp đang trong quá trình xét duyệt thẩm định CCCD. Quý khách vui lòng chờ phê duyệt trước khi thanh toán!";
                    header("Location: index.php?action=tragop&id=" . $tg_id_check);
                    exit();
                }
            }
            if(!empty($_POST["ky_ids_bulk"])){
                $raw_ids = explode(",", $_POST["ky_ids_bulk"]);
                $ky_ids = array_filter(array_map('intval', $raw_ids));
                if(!empty($ky_ids)){
                    $phi_phat = floatval($_POST["phi_phat"] ?? 0);
                    $tg->xacnhandongnhieuky($ky_ids, $phi_phat, $pt);
                    if($pt == "TIENMAT"){
                        NHATKY::ghi("Khách thanh toán gộp tiền mặt", "Khách nộp tiền mặt gộp " . count($ky_ids) . " kỳ trả góp", $_SESSION["khachhang"]["id"]);
                        $_SESSION["login_notice"] = "Đã xác nhận thanh toán tiền mặt gộp " . count($ky_ids) . " kỳ trả góp thành công!";
                    } else {
                        NHATKY::ghi("Khách thanh toán gộp VietQR", "Khách hàng xác nhận thanh toán VietQR gộp " . count($ky_ids) . " kỳ trả góp", $_SESSION["khachhang"]["id"]);
                        $_SESSION["login_notice"] = "Đã ghi nhận thanh toán gộp " . count($ky_ids) . " kỳ trả góp thành công qua VietQR!";
                    }
                }
            } elseif(isset($_POST["ky_id"])){
                $ky_id = intval($_POST["ky_id"]);
                $phi_phat = floatval($_POST["phi_phat"] ?? 0);
                $tg->xacnhandongky($ky_id, $pt, $phi_phat);
                if($pt == "TIENMAT"){
                    NHATKY::ghi("Khách thanh toán tiền mặt", "Khách nộp tiền mặt tại quầy kỳ trả góp #" . $ky_id, $_SESSION["khachhang"]["id"]);
                    $_SESSION["login_notice"] = "Đã xác nhận thanh toán tiền mặt tại quầy cho kỳ trả góp #" . $ky_id . " thành công!";
                } else {
                    NHATKY::ghi("Khách thanh toán trả góp VietQR", "Khách hàng xác nhận thanh toán VietQR kỳ #" . $ky_id, $_SESSION["khachhang"]["id"]);
                    $_SESSION["login_notice"] = "Đã ghi nhận thanh toán kỳ trả góp thành công qua VietQR!";
                }
            }
            if(isset($_POST["redirect"]) && $_POST["redirect"] == "tragop"){
                header("Location: index.php?action=tragop" . (isset($_POST["tg_id"]) ? "&id=" . intval($_POST["tg_id"]) : ""));
                exit();
            }
            header("Location: index.php?action=thongtin&dhid=" . intval($_POST["dhid"] ?? 0));
            exit();
        }
        header("Location: index.php?action=thongtin");
        exit();
        break;
    case "vnpay_tragop_pay":
        if(!isset($_SESSION["khachhang"])){
            header("Location: index.php?action=dangnhap");
            exit();
        }
        $ky_id = intval($_POST["ky_id"] ?? $_GET["ky_id"] ?? 0);
        $tg_id = intval($_POST["tg_id"] ?? $_GET["tg_id"] ?? 0);
        if($tg_id > 0){
            $tg_inst = new TRAGOP();
            $hs_vnp = $tg_inst->laychitiet($tg_id);
            if($hs_vnp && $hs_vnp["trangthai"] == 0){
                $_SESSION["login_notice"] = "Hồ sơ trả góp đang trong quá trình xét duyệt thẩm định CCCD. Không thể thanh toán trước khi đơn được phê duyệt!";
                header("Location: index.php?action=tragop&id=" . $tg_id);
                exit();
            }
        }
        $dh_id = intval($_POST["dh_id"] ?? $_GET["dh_id"] ?? 0);
        $sotien = floatval($_POST["sotien"] ?? $_GET["sotien"] ?? 0);
        $ky_thu = intval($_POST["ky_thu"] ?? $_GET["ky_thu"] ?? 1);
        $ky_ids_bulk = trim($_POST["ky_ids_bulk"] ?? $_GET["ky_ids_bulk"] ?? "");
        $ky_text = trim($_POST["ky_text"] ?? $_GET["ky_text"] ?? "");
        include("vnpay_tragop_pay.php");
        break;
    case "vnpay_tragop_return":
        if(!isset($_SESSION["khachhang"])){
            header("Location: index.php?action=dangnhap");
            exit();
        }
        $vnp_ResponseCode = $_GET['vnp_ResponseCode'] ?? "";
        $vnp_TxnRef = $_GET['vnp_TxnRef'] ?? "";
        
        if(VNPAY::kiemtrachuky($_GET) && $vnp_ResponseCode == '00'){
            $tg = new TRAGOP();
            if(strpos($vnp_TxnRef, "TGBULK_") === 0){
                $raw_bulk = substr($vnp_TxnRef, strlen("TGBULK_"));
                $parts = explode("_", $raw_bulk);
                $ky_ids = array_filter(array_map('intval', $parts));
                if(!empty($ky_ids)){
                    $tg->xacnhandongnhieuky($ky_ids, 0, "VNPAY");
                    NHATKY::ghi("Thanh toán gộp VNPAY Sandbox", "Thanh toán thành công gộp " . count($ky_ids) . " kỳ qua VNPAY Sandbox", $_SESSION["khachhang"]["id"]);
                    $_SESSION["login_notice"] = "Đã thanh toán gộp " . count($ky_ids) . " kỳ trả góp thành công qua VNPAY Sandbox!";
                }
            } else {
                $ky_id = intval(str_replace("TG", "", $vnp_TxnRef));
                if($ky_id > 0){
                    $tg->xacnhandongky($ky_id, "VNPAY", 0);
                    NHATKY::ghi("Thanh toán trả góp VNPAY Sandbox", "Thanh toán thành công kỳ trả góp #" . $ky_id . " qua cổng VNPAY Sandbox", $_SESSION["khachhang"]["id"]);
                    $_SESSION["login_notice"] = "Đã thanh toán kỳ trả góp thành công qua cổng điện tử VNPAY (Sandbox Test)!";
                }
            }
            header("Location: index.php?action=tragop");
            exit();
        } else {
            $_SESSION["login_notice"] = "Giao dịch thanh toán kỳ trả góp qua cổng VNPAY không thành công hoặc đã bị hủy.";
            header("Location: index.php?action=tragop");
            exit();
        }
        break;
    case "tragop":
        if(!isset($_SESSION["khachhang"])){
            $_SESSION["redirect_after_login"] = "index.php?action=tragop";
            header("Location: index.php?action=dangnhap");
            exit();
        }
        $kh_id = $_SESSION["khachhang"]["id"];
        $tg = new TRAGOP();
        $dhct = new DONHANGCT();
        $dstragop = $tg->laydanhsachtragoptheokh($kh_id);
        
        $selected_tg_id = isset($_GET["id"]) ? intval($_GET["id"]) : ($dstragop[0]["id"] ?? 0);
        $hs_hientai = null;
        $ds_ky = [];
        $mathang_tragop = [];
        
        if($selected_tg_id > 0){
            $hs_hientai = $tg->laychitiet($selected_tg_id);
            if($hs_hientai && $hs_hientai["khachhang_id"] == $kh_id){
                $ds_ky = $tg->laydanhsachky($selected_tg_id);
                $mathang_tragop = $dhct->laychitietdonhang($hs_hientai["donhang_id"]);
            }
        }
        include("tragop.php");
        break;
    case "hang":
        if(isset($_REQUEST["id"])){
            $th_id = intval($_REQUEST["id"]);
            require_once("../model/thuonghieu.php");
            $th_model = new THUONGHIEU();
            $th_info = $th_model->laythuonghieutheoid($th_id);
            $tenth = $th_info["tenthuonghieu"] ?? "Hãng sản xuất";
            $mathang = $mh->laymathangtheothuonghieu($th_id);
            $tendm = $tenth;
            include("group.php");
        } else {
            $mathang = $mh->laymathang();
            include("main.php");
        }
        break;
    case "dangxuat":
        unset($_SESSION["khachhang"]);
        header("Location: index.php");
        exit();    
    default:
        require_once("../model/thuonghieu.php");
        $th_model = new THUONGHIEU();
        $dsthuonghieu = $th_model->laytatcathuonghieu();
        $mathang = $mh->laymathang();   
        include("main.php");
        break;
}
?>
