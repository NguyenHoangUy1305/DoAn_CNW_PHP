<?php
class THUONGHIEU{
    public function laytatcathuonghieu(){
        $db = DATABASE::connect();
        try{
            $sql = "SELECT t.*, COUNT(m.id) AS tongsosanpham 
                    FROM thuonghieu t 
                    LEFT JOIN mathang m ON t.id = m.thuonghieu_id 
                    GROUP BY t.id 
                    ORDER BY t.id ASC";
            $cmd = $db->prepare($sql);
            $cmd->execute();
            return $cmd->fetchAll();
        }
        catch(PDOException $e){
            $error_message = $e->getMessage();
            echo "<p>Lỗi truy vấn: $error_message</p>";
            exit();
        }
    }

    public function laythuonghieutheoid($id){
        $db = DATABASE::connect();
        try{
            $sql = "SELECT * FROM thuonghieu WHERE id = :id";
            $cmd = $db->prepare($sql);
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

    public function themthuonghieu($tenthuonghieu, $logo = "", $mota = "", $trangthai = 1){
        $db = DATABASE::connect();
        try{
            $sql = "INSERT INTO thuonghieu(tenthuonghieu, logo, mota, trangthai) VALUES(:ten, :logo, :mota, :trangthai)";
            $cmd = $db->prepare($sql);
            $cmd->bindValue(":ten", $tenthuonghieu);
            $cmd->bindValue(":logo", $logo);
            $cmd->bindValue(":mota", $mota);
            $cmd->bindValue(":trangthai", $trangthai);
            $cmd->execute();
            return $db->lastInsertId();
        }
        catch(PDOException $e){
            $error_message = $e->getMessage();
            echo "<p>Lỗi truy vấn: $error_message</p>";
            exit();
        }
    }

    public function suathuonghieu($id, $tenthuonghieu, $logo, $mota, $trangthai){
        $db = DATABASE::connect();
        try{
            $sql = "UPDATE thuonghieu SET tenthuonghieu = :ten, logo = :logo, mota = :mota, trangthai = :trangthai WHERE id = :id";
            $cmd = $db->prepare($sql);
            $cmd->bindValue(":ten", $tenthuonghieu);
            $cmd->bindValue(":logo", $logo);
            $cmd->bindValue(":mota", $mota);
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

    public function xoathuonghieu($id){
        $db = DATABASE::connect();
        try{
            $sql = "DELETE FROM thuonghieu WHERE id = :id";
            $cmd = $db->prepare($sql);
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
