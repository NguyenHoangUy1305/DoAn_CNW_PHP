<?php
class DIACHI{
    public function themdiachi($nguoidung_id,$diachi){
        $db = DATABASE::connect();
        try{
            $sql = "INSERT INTO diachi(nguoidung_id, diachi) VALUES(:nguoidung_id,:diachi)";
            $cmd = $db->prepare($sql);
            $cmd->bindValue(':nguoidung_id',$nguoidung_id);			
            $cmd->bindValue(':diachi',$diachi);			
            $cmd->execute();
            $id = $db->lastInsertId();
            return $id;
        }
        catch(PDOException $e){
            $error_message=$e->getMessage();
            echo "<p>Lỗi truy vấn: $error_message</p>";
            exit();
        }
    }

    public function laydiachikhachhang($id){
        $dbcon = DATABASE::connect();
        try{
            $sql = "SELECT * FROM diachi WHERE nguoidung_id=:id AND macdinh=1 LIMIT 1";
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

    public function laytatcadiachikhachhang($id){
        $dbcon = DATABASE::connect();
        try{
            $sql = "SELECT * FROM diachi WHERE nguoidung_id=:id ORDER BY macdinh DESC, id DESC";
            $cmd = $dbcon->prepare($sql);
            $cmd->bindValue(":id", $id);
            $cmd->execute();
            $result = $cmd->fetchAll(PDO::FETCH_ASSOC);             
            return $result ?: [];
        }
        catch(PDOException $e){
            return [];
        }
    }

    public function capnhatdiachimacdinh($nguoidung_id, $diachi){
        $db = DATABASE::connect();
        try{
            $check = $db->prepare("SELECT id FROM diachi WHERE nguoidung_id = :uid AND macdinh = 1 LIMIT 1");
            $check->execute([":uid" => $nguoidung_id]);
            if($check->rowCount() > 0){
                $cmd = $db->prepare("UPDATE diachi SET diachi = :diachi WHERE nguoidung_id = :uid AND macdinh = 1");
                return $cmd->execute([":diachi" => $diachi, ":uid" => $nguoidung_id]);
            } else {
                $cmd = $db->prepare("INSERT INTO diachi(nguoidung_id, diachi, macdinh) VALUES(:uid, :diachi, 1)");
                return $cmd->execute([":uid" => $nguoidung_id, ":diachi" => $diachi]);
            }
        }
        catch(PDOException $e){
            return false;
        }
    }
}
?>