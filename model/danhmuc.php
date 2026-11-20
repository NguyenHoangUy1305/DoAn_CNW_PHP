<?php
class DANHMUC{
    private $id;
    private $tendanhmuc;
    private $thuonghieu_id;

    public function getid(){
        return $this->id;
    }

    public function setid($value){
        $this->id = $value;
    }

    public function gettendanhmuc(){
        return $this->tendanhmuc;
    }

    public function settendanhmuc($value){
        $this->tendanhmuc = $value;
    }

    public function getthuonghieuid(){
        return $this->thuonghieu_id;
    }

    public function setthuonghieuid($value){
        $this->thuonghieu_id = $value;
    }

    public function laydanhmuc(){
        $dbcon = DATABASE::connect();
        try{
            $sql = "SELECT d.*, t.tenthuonghieu, COUNT(m.id) AS tongsosanpham 
                    FROM danhmuc d 
                    LEFT JOIN thuonghieu t ON d.thuonghieu_id = t.id 
                    LEFT JOIN mathang m ON d.id = m.danhmuc_id
                    GROUP BY d.id, d.tendanhmuc, d.thuonghieu_id, t.tenthuonghieu
                    ORDER BY d.id ASC";
            $cmd = $dbcon->prepare($sql);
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

    public function laydanhmuctheoid($id){
        $dbcon = DATABASE::connect();
        try{
            $sql = "SELECT d.*, t.tenthuonghieu 
                    FROM danhmuc d 
                    LEFT JOIN thuonghieu t ON d.thuonghieu_id = t.id 
                    WHERE d.id=:id";
            $cmd = $dbcon->prepare($sql);
            $cmd->bindValue(":id", $id);
            $cmd->execute();
            $result = $cmd->fetch();             
            return $result;
        }
        catch(PDOException $e){
            $error_message = $e->getMessage();
            echo "<p>Lỗi truy vấn: $error_message</p>";
            exit();
        }
    }

    public function laydanhmuctheothuonghieu($thuonghieu_id){
        $dbcon = DATABASE::connect();
        try{
            $sql = "SELECT * FROM danhmuc WHERE thuonghieu_id=:thid ORDER BY tendanhmuc ASC";
            $cmd = $dbcon->prepare($sql);
            $cmd->bindValue(":thid", $thuonghieu_id);
            $cmd->execute();
            return $cmd->fetchAll();
        }
        catch(PDOException $e){
            $error_message = $e->getMessage();
            echo "<p>Lỗi truy vấn: $error_message</p>";
            exit();
        }
    }

    public function themdanhmuc($danhmuc){
        $dbcon = DATABASE::connect();
        try{
            $th_id = isset($danhmuc->thuonghieu_id) && $danhmuc->thuonghieu_id > 0 ? $danhmuc->thuonghieu_id : 1;
            $sql = "INSERT INTO danhmuc(tendanhmuc, thuonghieu_id) VALUES(:tendanhmuc, :thid)";
            $cmd = $dbcon->prepare($sql);
            $cmd->bindValue(":tendanhmuc", $danhmuc->tendanhmuc);
            $cmd->bindValue(":thid", $th_id);
            $result = $cmd->execute();
            return $result;
        }
        catch(PDOException $e){
            $error_message = $e->getMessage();
            echo "<p>Lỗi truy vấn: $error_message</p>";
            exit();
        }
    }

    public function xoadanhmuc($danhmuc){
        $dbcon = DATABASE::connect();
        try{
            $sql = "DELETE FROM danhmuc WHERE id=:id";
            $cmd = $dbcon->prepare($sql);
            $cmd->bindValue(":id", $danhmuc->id);
            $result = $cmd->execute();
            return $result;
        }
        catch(PDOException $e){
            $error_message = $e->getMessage();
            echo "<p>Lỗi truy vấn: $error_message</p>";
            exit();
        }
    }

    public function suadanhmuc($danhmuc){
        $dbcon = DATABASE::connect();
        try{
            $th_id = isset($danhmuc->thuonghieu_id) && $danhmuc->thuonghieu_id > 0 ? $danhmuc->thuonghieu_id : 1;
            $sql = "UPDATE danhmuc SET tendanhmuc=:tendanhmuc, thuonghieu_id=:thid WHERE id=:id";
            $cmd = $dbcon->prepare($sql);
            $cmd->bindValue(":tendanhmuc", $danhmuc->tendanhmuc);
            $cmd->bindValue(":thid", $th_id);
            $cmd->bindValue(":id", $danhmuc->id);
            $result = $cmd->execute();
            return $result;
        }
        catch(PDOException $e){
            $error_message = $e->getMessage();
            echo "<p>Lỗi truy vấn: $error_message</p>";
            exit();
        }
    }
}
?>