<?php
class NHATKY{
    public static function ghi($hanhdong, $chitiet = "", $nguoidung_id = null){
        $dbcon = DATABASE::connect();
        try{
            if($nguoidung_id === null && isset($_SESSION["nguoidung"]["id"])){
                $nguoidung_id = $_SESSION["nguoidung"]["id"];
            }
            $ip = $_SERVER["REMOTE_ADDR"] ?? "127.0.0.1";
            $sql = "INSERT INTO nhatky(nguoidung_id, hanhdong, chitiet, ip, thoigian) 
                    VALUES(:nguoidung_id, :hanhdong, :chitiet, :ip, NOW())";
            $cmd = $dbcon->prepare($sql);
            $cmd->bindValue(":nguoidung_id", $nguoidung_id);
            $cmd->bindValue(":hanhdong", $hanhdong);
            $cmd->bindValue(":chitiet", $chitiet);
            $cmd->bindValue(":ip", $ip);
            return $cmd->execute();
        }
        catch(PDOException $e){
            return false;
        }
    }

    public function laydanhsachnhatky($limit = 100){
        $dbcon = DATABASE::connect();
        try{
            $sql = "SELECT k.*, n.hoten, n.email, n.loai 
                    FROM nhatky k 
                    LEFT JOIN nguoidung n ON k.nguoidung_id = n.id 
                    ORDER BY k.id DESC 
                    LIMIT " . intval($limit);
            $cmd = $dbcon->prepare($sql);
            $cmd->execute();
            return $cmd->fetchAll();
        }
        catch(PDOException $e){
            $error_message = $e->getMessage();
            echo "<p>Lỗi truy vấn: $error_message</p>";
            exit();
        }
    }

    public function xoatatca(){
        $dbcon = DATABASE::connect();
        try{
            $sql = "DELETE FROM nhatky";
            $cmd = $dbcon->prepare($sql);
            return $cmd->execute();
        }
        catch(PDOException $e){
            $error_message = $e->getMessage();
            echo "<p>Lỗi truy vấn: $error_message</p>";
            exit();
        }
    }
}
?>