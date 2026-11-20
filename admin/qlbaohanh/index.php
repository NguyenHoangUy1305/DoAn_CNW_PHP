<?php 
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
if(!isset($_SESSION["nguoidung"])){
    header("location:../index.php");
}

require("../../model/database.php");
require("../../model/baohanh.php");

if(isset($_REQUEST["action"])){
    $action = $_REQUEST["action"];
}
else{
    $action = "macdinh"; 
}

$bh = new BAOHANH();

switch($action){
    case "macdinh":
        if(isset($_GET["tukhoa"]) && trim($_GET["tukhoa"]) != ""){
            $tukhoa = trim($_GET["tukhoa"]);
            $dsbaohanh = $bh->tracuubaohanh($tukhoa);
        }
        else{
            $dsbaohanh = $bh->laytatcabaohanh();
        }
        include("main.php");
        break;
    case "doitrangthai":
        if(isset($_GET["id"]) && isset($_GET["trangthai"])){
            $id = $_GET["id"];
            $trangthai = $_GET["trangthai"];
            $bh->capnhattrangthai($id, $trangthai);
        }
        $dsbaohanh = $bh->laytatcabaohanh();
        include("main.php");
        break;
    default:
        $dsbaohanh = $bh->laytatcabaohanh();
        include("main.php");
        break;
}
?>
