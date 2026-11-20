<?php 
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
if(!isset($_SESSION["nguoidung"]) || $_SESSION["nguoidung"]["loai"] != 1){
    header("Location: ../ktnguoidung/index.php");
    exit();
}

require("../../model/database.php");
require("../../model/backup.php");
require("../../model/nguoidung.php");
require("../../model/nhatky.php");

$bk = new BACKUP();

if(isset($_REQUEST["action"])){
    $action = $_REQUEST["action"];
}
else{
    $action = "null"; 
}

switch($action){
    case "null": 
        $danhsach = $bk->laydanhsach();
        include("main.php");
        break;
    case "taobackup":
        $filename = $bk->taobackup();
        NHATKY::ghi("Sao lưu dữ liệu", "Tạo thành công bản sao lưu: " . $filename);
        header("Location: index.php?msg=backup_ok");
        break;
    case "taive":
        if(isset($_GET["file"])){
            $filename = basename($_GET["file"]);
            $filepath = dirname(__DIR__, 2) . DIRECTORY_SEPARATOR . "data" . DIRECTORY_SEPARATOR . "backups" . DIRECTORY_SEPARATOR . $filename;
            if(file_exists($filepath)){
                header('Content-Description: File Transfer');
                header('Content-Type: application/octet-stream');
                header('Content-Disposition: attachment; filename="' . $filename . '"');
                header('Expires: 0');
                header('Cache-Control: must-revalidate');
                header('Pragma: public');
                header('Content-Length: ' . filesize($filepath));
                readfile($filepath);
                exit();
            }
        }
        header("Location: index.php");
        break;
    case "khoiphuc":
        if(isset($_GET["file"])){
            $filename = basename($_GET["file"]);
            $bk->khoiphuc($filename);
            NHATKY::ghi("Khôi phục dữ liệu", "Khôi phục dữ liệu thành công từ file: " . $filename);
            header("Location: index.php?msg=restore_ok");
            exit();
        }
        header("Location: index.php");
        break;
    case "xoa":
        $filename = basename($_POST["id"] ?? ($_GET["file"] ?? ""));
        $mk = $_POST["admin_password"] ?? ($_GET["admin_password"] ?? "");
        $nd = new NGUOIDUNG();
        if(!$nd->kiemtranguoidunghople($_SESSION["nguoidung"]["email"], $mk) && !$nd->kiemtramatkhauadmin($mk)){
            $_SESSION["tb_loi"] = "Mật khẩu xác nhận quản trị viên không chính xác. Thao tác xóa bản sao lưu bị từ chối!";
            header("Location: index.php");
            exit();
        }
        if(!empty($filename)){
            $bk->xoa($filename);
            NHATKY::ghi("Xóa bản sao lưu", "Xóa file sao lưu: " . $filename);
            $_SESSION["tb_thanhcong"] = "Đã xóa bản sao lưu " . $filename . " thành công.";
            header("Location: index.php?msg=delete_ok");
            exit();
        }
        header("Location: index.php");
        break;
    default:
        $danhsach = $bk->laydanhsach();
        include("main.php");
        break;
}
?>