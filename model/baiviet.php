<?php
class BAIVIET{
    public function laydanhsachbaiviet(){
        $dbcon = DATABASE::connect();
        try{
            $sql = "SELECT * FROM baiviet WHERE trangthai = 1 ORDER BY id DESC";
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

    public function laybaiviettheoid($id){
        $dbcon = DATABASE::connect();
        try{
            $sql = "SELECT * FROM baiviet WHERE id = :id";
            $cmd = $dbcon->prepare($sql);
            $cmd->bindValue(":id", $id);
            $cmd->execute();
            return $cmd->fetch();
        }
        catch(PDOException $e){
            $error_message = $e->getMessage();
            echo "<p>Lỗi truy vấn: $error_message</p>";
            exit();
        }
    }

    public function tangluotxem($id){
        $dbcon = DATABASE::connect();
        try{
            $sql = "UPDATE baiviet SET luotxem = luotxem + 1 WHERE id = :id";
            $cmd = $dbcon->prepare($sql);
            $cmd->bindValue(":id", $id);
            return $cmd->execute();
        }
        catch(PDOException $e){
            $error_message = $e->getMessage();
            echo "<p>Lỗi truy vấn: $error_message</p>";
            exit();
        }
    }

    public function laybaivietnoibat($limit = 3){
        $dbcon = DATABASE::connect();
        try{
            $sql = "SELECT * FROM baiviet WHERE trangthai = 1 ORDER BY luotxem DESC LIMIT " . intval($limit);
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

    public function laytatcabaivietadmin(){
        $dbcon = DATABASE::connect();
        try{
            $sql = "SELECT * FROM baiviet ORDER BY id DESC";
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

    public function thembaiviet($tieude, $tomtat, $noidung, $hinhanh){
        $dbcon = DATABASE::connect();
        try{
            $sql = "INSERT INTO baiviet(tieude, tomtat, noidung, hinhanh, ngaydang, luotxem, trangthai) 
                    VALUES(:tieude, :tomtat, :noidung, :hinhanh, NOW(), 0, 1)";
            $cmd = $dbcon->prepare($sql);
            $cmd->bindValue(":tieude", $tieude);
            $cmd->bindValue(":tomtat", $tomtat);
            $cmd->bindValue(":noidung", $noidung);
            $cmd->bindValue(":hinhanh", $hinhanh);
            return $cmd->execute();
        }
        catch(PDOException $e){
            $error_message = $e->getMessage();
            echo "<p>Lỗi truy vấn: $error_message</p>";
            exit();
        }
    }

    public function suabaiviet($id, $tieude, $tomtat, $noidung, $hinhanh, $trangthai){
        $dbcon = DATABASE::connect();
        try{
            $sql = "UPDATE baiviet 
                    SET tieude = :tieude, tomtat = :tomtat, noidung = :noidung, hinhanh = :hinhanh, trangthai = :trangthai 
                    WHERE id = :id";
            $cmd = $dbcon->prepare($sql);
            $cmd->bindValue(":tieude", $tieude);
            $cmd->bindValue(":tomtat", $tomtat);
            $cmd->bindValue(":noidung", $noidung);
            $cmd->bindValue(":hinhanh", $hinhanh);
            $cmd->bindValue(":trangthai", $trangthai);
            $cmd->bindValue(":id", $id);
            return $cmd->execute();
        }
        catch(PDOException $e){
            $error_message = $e->getMessage();
            echo "<p>Lỗi truy vấn: $error_message</p>";
            exit();
        }
    }

    public function xoabaiviet($id){
        $dbcon = DATABASE::connect();
        try{
            $sql = "DELETE FROM baiviet WHERE id = :id";
            $cmd = $dbcon->prepare($sql);
            $cmd->bindValue(":id", $id);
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