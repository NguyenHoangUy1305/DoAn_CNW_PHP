<?php
class DANHGIA{
    public function laydanhgiatheomathang($mathang_id){
        $dbcon = DATABASE::connect();
        try{
            $sql = "SELECT d.*, n.hoten AS tennguoidung, n.hinhanh AS avatar 
                    FROM danhgia d 
                    LEFT JOIN nguoidung n ON d.nguoidung_id = n.id 
                    WHERE d.mathang_id = :mathang_id AND d.trangthai = 1 
                    ORDER BY d.id DESC";
            $cmd = $dbcon->prepare($sql);
            $cmd->bindValue(":mathang_id", $mathang_id);
            $cmd->execute();
            return $cmd->fetchAll();
        }
        catch(PDOException $e){
            $error_message = $e->getMessage();
            echo "<p>Lỗi truy vấn: $error_message</p>";
            exit();
        }
    }

    public function laytatcadanhgia(){
        $dbcon = DATABASE::connect();
        try{
            $sql = "SELECT d.*, m.tenmathang, m.hinhanh AS hinhmathang, n.email 
                    FROM danhgia d 
                    JOIN mathang m ON d.mathang_id = m.id 
                    LEFT JOIN nguoidung n ON d.nguoidung_id = n.id 
                    ORDER BY d.id DESC";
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

    public function themdanhgia($mathang_id, $nguoidung_id, $hoten, $sosa, $noidung){
        $dbcon = DATABASE::connect();
        try{
            $sql = "INSERT INTO danhgia(mathang_id, nguoidung_id, hoten, sosa, noidung, ngay, trangthai) 
                    VALUES(:mathang_id, :nguoidung_id, :hoten, :sosa, :noidung, NOW(), 0)";
            $cmd = $dbcon->prepare($sql);
            $cmd->bindValue(":mathang_id", $mathang_id);
            $cmd->bindValue(":nguoidung_id", $nguoidung_id);
            $cmd->bindValue(":hoten", $hoten);
            $cmd->bindValue(":sosa", $sosa);
            $cmd->bindValue(":noidung", $noidung);
            return $cmd->execute();
        }
        catch(PDOException $e){
            $error_message = $e->getMessage();
            echo "<p>Lỗi truy vấn: $error_message</p>";
            exit();
        }
    }

    public function kiemtradangmuahang($nguoidung_id, $mathang_id){
        if(empty($nguoidung_id)) return false;
        $dbcon = DATABASE::connect();
        try{
            $sql = "SELECT COUNT(*) FROM donhang d 
                    INNER JOIN donhangct ct ON d.id = ct.donhang_id 
                    WHERE d.nguoidung_id = :uid AND ct.mathang_id = :mid AND d.trangthaitt IN (1, 2, 4)";
            $cmd = $dbcon->prepare($sql);
            $cmd->bindValue(":uid", $nguoidung_id);
            $cmd->bindValue(":mid", $mathang_id);
            $cmd->execute();
            return ($cmd->fetchColumn() > 0);
        }
        catch(PDOException $e){
            return false;
        }
    }

    public function duyetdanhgia($id, $trangthai){
        $dbcon = DATABASE::connect();
        try{
            $sql = "UPDATE danhgia SET trangthai = :trangthai WHERE id = :id";
            $cmd = $dbcon->prepare($sql);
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

    public function xoadanhgia($id){
        $dbcon = DATABASE::connect();
        try{
            $sql = "DELETE FROM danhgia WHERE id = :id";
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

    public function tinhtrungbinhsa($mathang_id){
        $dbcon = DATABASE::connect();
        try{
            $sql = "SELECT AVG(sosa) as diemsa, COUNT(*) as tongdanhgia 
                    FROM danhgia 
                    WHERE mathang_id = :mathang_id AND trangthai = 1";
            $cmd = $dbcon->prepare($sql);
            $cmd->bindValue(":mathang_id", $mathang_id);
            $cmd->execute();
            $row = $cmd->fetch();
            $diem = $row["diemsa"] ? round($row["diemsa"], 1) : 5.0;
            $tong = $row["tongdanhgia"] ? intval($row["tongdanhgia"]) : 0;
            return ["diem" => $diem, "tong" => $tong];
        }
        catch(PDOException $e){
            $error_message = $e->getMessage();
            echo "<p>Lỗi truy vấn: $error_message</p>";
            exit();
        }
    }
}
?>