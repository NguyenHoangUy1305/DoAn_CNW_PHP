<?php 
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
if(!isset($_SESSION["nguoidung"])){
    header("location:../index.php");
    exit();
}
if($_SESSION["nguoidung"]["loai"] == 1){
    header("location:../qlnhanvien/index.php");
} else {
    header("location:../qlkhachhang/index.php");
}
exit();
?>