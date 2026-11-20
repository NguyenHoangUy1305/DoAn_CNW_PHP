<?php
class BAOHANH{
    private $id;
    private $donhang_id;
    private $mathang_id;
    private $nguoidung_id;
    private $maserial;
    private $ngaykichhoat;
    private $ngayhethan;
    private $trangthai;

    public function getid(){ return $this->id; }
    public function setid($value){ $this->id = $value; }
    public function getdonhang_id(){ return $this->donhang_id; }
    public function setdonhang_id($value){ $this->donhang_id = $value; }
    public function getmathang_id(){ return $this->mathang_id; }
    public function setmathang_id($value){ $this->mathang_id = $value; }
    public function getnguoidung_id(){ return $this->nguoidung_id; }
    public function setnguoidung_id($value){ $this->nguoidung_id = $value; }
    public function getmaserial(){ return $this->maserial; }
    public function setmaserial($value){ $this->maserial = $value; }
    public function getngaykichhoat(){ return $this->ngaykichhoat; }
    public function setngaykichhoat($value){ $this->ngaykichhoat = $value; }
    public function getngayhethan(){ return $this->ngayhethan; }
    public function setngayhethan($value){ $this->ngayhethan = $value; }
    public function gettrangthai(){ return $this->trangthai; }
    public function settrangthai($value){ $this->trangthai = $value; }

    public function taobaohanh($donhang_id, $mathang_id, $nguoidung_id, $maserial, $ngayhethan){
        $db = DATABASE::connect();
        try{
            $sql = "INSERT INTO baohanh(donhang_id, mathang_id, nguoidung_id, maserial, ngaykichhoat, ngayhethan, trangthai) 
                    VALUES(:donhang_id, :mathang_id, :nguoidung_id, :maserial, NOW(), :ngayhethan, 1)";
            $cmd = $db->prepare($sql);
            $cmd->bindValue(':donhang_id', $donhang_id);
            $cmd->bindValue(':mathang_id', $mathang_id);
            $cmd->bindValue(':nguoidung_id', $nguoidung_id);
            $cmd->bindValue(':maserial', $maserial);
            $cmd->bindValue(':ngayhethan', $ngayhethan);
            $cmd->execute();
            return $db->lastInsertId();
        }
        catch(PDOException $e){
            $error_message = $e->getMessage();
            echo "<p>Lỗi truy vấn: $error_message</p>";
            exit();
        }
    }

    public function laybaohanhtheodonhang($donhang_id){
        $db = DATABASE::connect();
        try{
            $sql = "SELECT b.*, m.tenmathang, m.hinhanh FROM baohanh b 
                    JOIN mathang m ON b.mathang_id = m.id 
                    WHERE b.donhang_id = :donhang_id";
            $cmd = $db->prepare($sql);
            $cmd->bindValue(':donhang_id', $donhang_id);
            $cmd->execute();
            $result = $cmd->fetchAll();
            return $result;
        }
        catch(PDOException $e){
            $error_message = $e->getMessage();
            echo "<p>Lỗi truy vấn: $error_message</p>";
            exit();
        }
    }

    public function tracuubaohanh($tukhoa){
        $db = DATABASE::connect();
        try{
            $sql = "SELECT b.*, m.tenmathang, m.hinhanh, n.hoten, n.sodienthoai, n.email 
                    FROM baohanh b 
                    JOIN mathang m ON b.mathang_id = m.id 
                    JOIN nguoidung n ON b.nguoidung_id = n.id 
                    WHERE b.maserial LIKE :tk OR n.sodienthoai LIKE :tk OR b.donhang_id = :dhid 
                    ORDER BY b.id DESC";
            $cmd = $db->prepare($sql);
            $cmd->bindValue(':tk', '%' . $tukhoa . '%');
            $cmd->bindValue(':dhid', intval($tukhoa));
            $cmd->execute();
            $result = $cmd->fetchAll();
            return $result;
        }
        catch(PDOException $e){
            $error_message = $e->getMessage();
            echo "<p>Lỗi truy vấn: $error_message</p>";
            exit();
        }
    }

    public function laytatcabaohanh(){
        $db = DATABASE::connect();
        try{
            $sql = "SELECT b.*, m.tenmathang, n.hoten, n.sodienthoai 
                    FROM baohanh b 
                    JOIN mathang m ON b.mathang_id = m.id 
                    JOIN nguoidung n ON b.nguoidung_id = n.id 
                    ORDER BY b.id DESC";
            $cmd = $db->prepare($sql);
            $cmd->execute();
            $result = $cmd->fetchAll();
            return $result;
        }
        catch(PDOException $e){
            $error_message = $e->getMessage();
            echo "<p>Lỗi truy vấn: $error_message</p>";
            exit();
        }
    }

    public function capnhattrangthai($id, $trangthai){
        $db = DATABASE::connect();
        try{
            $sql = "UPDATE baohanh SET trangthai = :trangthai WHERE id = :id";
            $cmd = $db->prepare($sql);
            $cmd->bindValue(':trangthai', $trangthai);
            $cmd->bindValue(':id', $id);
            $result = $cmd->execute();
            return $result;
        }
        catch(PDOException $e){
            $error_message = $e->getMessage();
            echo "<p>Lỗi truy vấn: $error_message</p>";
            exit();
        }
    }

    public function huybaohanhdonhang($donhang_id){
        $db = DATABASE::connect();
        try{
            $sql = "UPDATE baohanh SET trangthai = 0 WHERE donhang_id = :dh_id";
            $cmd = $db->prepare($sql);
            $cmd->bindValue(':dh_id', $donhang_id);
            return $cmd->execute();
        }
        catch(PDOException $e){
            $error_message = $e->getMessage();
            echo "<p>Lỗi truy vấn: $error_message</p>";
            exit();
        }
    }

    public function kichhoatlaibaohanh($donhang_id){
        $db = DATABASE::connect();
        try{
            $sql = "UPDATE baohanh SET trangthai = 1 WHERE donhang_id = :dh_id";
            $cmd = $db->prepare($sql);
            $cmd->bindValue(':dh_id', $donhang_id);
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