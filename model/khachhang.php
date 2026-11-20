<?php
class KHACHHANG{
    private function laynhanvienphutrachmacdinh(){
        $db = DATABASE::connect();
        try{
            $sql = "SELECT id FROM nguoidung WHERE loai = 2 AND trangthai = 1 ORDER BY RAND() LIMIT 1";
            $st = $db->query($sql);
            $r = $st->fetch();
            return $r ? intval($r["id"]) : null;
        } catch(PDOException $e){
            return null;
        }
    }

    public function themkhachhang($email,$sodt,$hoten){
        $db = DATABASE::connect();
        try{
            $nvid = $this->laynhanvienphutrachmacdinh();
            $sql = "INSERT INTO nguoidung(email,matkhau,sodienthoai,hoten,loai,trangthai,nhanvien_id) VALUES(:email,:matkhau,:sodt,:hoten,3,1,:nvid)";
            $cmd = $db->prepare($sql);
            $cmd->bindValue(':email',$email);
            $cmd->bindValue(':matkhau',password_hash($sodt, PASSWORD_DEFAULT));
            $cmd->bindValue(':sodt',$sodt);
            $cmd->bindValue(':hoten',$hoten);			
            $cmd->bindValue(':nvid',$nvid);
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

    public function dangky($email, $matkhau, $sodt, $hoten, $diachi = ""){
        $db = DATABASE::connect();
        try{
            $nvid = $this->laynhanvienphutrachmacdinh();
            $sql = "INSERT INTO nguoidung(email, matkhau, sodienthoai, hoten, loai, trangthai, nhanvien_id) VALUES(:email, :matkhau, :sodt, :hoten, 3, 1, :nvid)";
            $cmd = $db->prepare($sql);
            $cmd->bindValue(':email', $email);
            $cmd->bindValue(':matkhau', password_hash($matkhau, PASSWORD_DEFAULT));
            $cmd->bindValue(':sodt', $sodt);
            $cmd->bindValue(':hoten', $hoten);
            $cmd->bindValue(':nvid', $nvid);
            $cmd->execute();
            $id = $db->lastInsertId();

            if(!empty($diachi) && $id > 0){
                $sql_dc = "INSERT INTO diachi(nguoidung_id, diachi, macdinh) VALUES(:uid, :diachi, 1)";
                $cmd_dc = $db->prepare($sql_dc);
                $cmd_dc->bindValue(':uid', $id);
                $cmd_dc->bindValue(':diachi', $diachi);
                $cmd_dc->execute();
            }

            return $id;
        }
        catch(PDOException $e){
            $error_message = $e->getMessage();
            echo "<p>Lỗi truy vấn: $error_message</p>";
            exit();
        }
    }

    public function kiemtraemailtontai($email){
        $db = DATABASE::connect();
        try{
            $sql = "SELECT id FROM nguoidung WHERE email = :email LIMIT 1";
            $cmd = $db->prepare($sql);
            $cmd->bindValue(':email', $email);
            $cmd->execute();
            $exists = ($cmd->rowCount() > 0);
            $cmd->closeCursor();
            return $exists;
        }
        catch(PDOException $e){
            $error_message = $e->getMessage();
            echo "<p>Lỗi truy vấn: $error_message</p>";
            exit();
        }
    }

    public function kiemtrakhachhanghople($email,$matkhau){
        $db = DATABASE::connect();
        try{
            $sql = "SELECT id, matkhau FROM nguoidung WHERE email=:email AND trangthai=1 AND loai=3";
            $cmd = $db->prepare($sql);
            $cmd->bindValue(":email", $email);
            $cmd->execute();
            $user = $cmd->fetch();
            $cmd->closeCursor();
            if(!$user){
                return false;
            }
            $hash = $user["matkhau"];
            if(password_verify($matkhau, $hash)){
                if(password_needs_rehash($hash, PASSWORD_DEFAULT)){
                    $new_hash = password_hash($matkhau, PASSWORD_DEFAULT);
                    $up = $db->prepare("UPDATE nguoidung SET matkhau = :mk WHERE id = :id");
                    $up->execute([":mk" => $new_hash, ":id" => $user["id"]]);
                }
                return true;
            }
            if(strlen($hash) === 32 && md5($matkhau) === $hash){
                $new_hash = password_hash($matkhau, PASSWORD_DEFAULT);
                $up = $db->prepare("UPDATE nguoidung SET matkhau = :mk WHERE id = :id");
                $up->execute([":mk" => $new_hash, ":id" => $user["id"]]);
                return true;
            }
            return false;			
        }
        catch(PDOException $e){
            $error_message=$e->getMessage();
            echo "<p>Lỗi truy vấn: $error_message</p>";
            exit();
        }
    }

    public function kiemtradangnhaptaikhoan($taikhoan, $matkhau){
        $db = DATABASE::connect();
        try{
            $sql = "SELECT * FROM nguoidung WHERE (email = :tk OR sodienthoai = :tk) AND trangthai = 1 LIMIT 1";
            $cmd = $db->prepare($sql);
            $cmd->bindValue(":tk", $taikhoan);
            $cmd->execute();
            $user = $cmd->fetch();
            $cmd->closeCursor();
            if(!$user){
                return false;
            }
            $hash = $user["matkhau"];
            $matched = false;
            if(password_verify($matkhau, $hash)){
                $matched = true;
                if(password_needs_rehash($hash, PASSWORD_DEFAULT)){
                    $new_hash = password_hash($matkhau, PASSWORD_DEFAULT);
                    $up = $db->prepare("UPDATE nguoidung SET matkhau = :mk WHERE id = :id");
                    $up->execute([":mk" => $new_hash, ":id" => $user["id"]]);
                    $user["matkhau"] = $new_hash;
                }
            } elseif(strlen($hash) === 32 && md5($matkhau) === $hash){
                $matched = true;
                $new_hash = password_hash($matkhau, PASSWORD_DEFAULT);
                $up = $db->prepare("UPDATE nguoidung SET matkhau = :mk WHERE id = :id");
                $up->execute([":mk" => $new_hash, ":id" => $user["id"]]);
                $user["matkhau"] = $new_hash;
            }
            return $matched ? $user : false;
        }
        catch(PDOException $e){
            $error_message = $e->getMessage();
            echo "<p>Lỗi truy vấn: $error_message</p>";
            exit();
        }
    }
    
    public function laythongtinkhachhang($email){
        $db = DATABASE::connect();
        try{
            $sql = "SELECT * FROM nguoidung WHERE email=:email AND loai=3";
            $cmd = $db->prepare($sql);
            $cmd->bindValue(":email", $email);
            $cmd->execute();
            $ketqua = $cmd->fetch();
            $cmd->closeCursor();
            return $ketqua;
        }
        catch(PDOException $e){
            $error_message=$e->getMessage();
            echo "<p>Lỗi truy vấn: $error_message</p>";
            exit();
        }
    }

    public function laythongtinkhachhangtheoid($id){
        $db = DATABASE::connect();
        try{
            $sql = "SELECT * FROM nguoidung WHERE id=:id AND loai=3";
            $cmd = $db->prepare($sql);
            $cmd->bindValue(":id", $id);
            $cmd->execute();
            $ketqua = $cmd->fetch();
            $cmd->closeCursor();
            return $ketqua;
        }
        catch(PDOException $e){
            $error_message=$e->getMessage();
            echo "<p>Lỗi truy vấn: $error_message</p>";
            exit();
        }
    }

    public function capnhathoso($id, $hoten, $sodt, $cccd = null){
        $db = DATABASE::connect();
        try{
            $sql = "UPDATE nguoidung SET hoten = :hoten, sodienthoai = :sodt, cccd = :cccd WHERE id = :id AND loai = 3";
            $cmd = $db->prepare($sql);
            $cmd->bindValue(":hoten", $hoten);
            $cmd->bindValue(":sodt", $sodt);
            $cmd->bindValue(":cccd", $cccd);
            $cmd->bindValue(":id", $id);
            return $cmd->execute();
        }
        catch(PDOException $e){
            return false;
        }
    }

    public function capnhathinhdaidien($id, $hinhanh){
        $db = DATABASE::connect();
        try{
            $sql = "UPDATE nguoidung SET hinhanh = :hinhanh WHERE id = :id";
            $cmd = $db->prepare($sql);
            $cmd->bindValue(":hinhanh", $hinhanh);
            $cmd->bindValue(":id", $id);
            return $cmd->execute();
        }
        catch(PDOException $e){
            return false;
        }
    }

    public function kiemtramatkhau($id, $matkhau){
        $db = DATABASE::connect();
        try{
            $sql = "SELECT id, matkhau FROM nguoidung WHERE id = :id LIMIT 1";
            $cmd = $db->prepare($sql);
            $cmd->bindValue(":id", $id);
            $cmd->execute();
            $user = $cmd->fetch();
            $cmd->closeCursor();
            if(!$user){
                return false;
            }
            $hash = $user["matkhau"];
            if(password_verify($matkhau, $hash)){
                if(password_needs_rehash($hash, PASSWORD_DEFAULT)){
                    $new_hash = password_hash($matkhau, PASSWORD_DEFAULT);
                    $up = $db->prepare("UPDATE nguoidung SET matkhau = :mk WHERE id = :id");
                    $up->execute([":mk" => $new_hash, ":id" => $user["id"]]);
                }
                return true;
            }
            if(strlen($hash) === 32 && md5($matkhau) === $hash){
                $new_hash = password_hash($matkhau, PASSWORD_DEFAULT);
                $up = $db->prepare("UPDATE nguoidung SET matkhau = :mk WHERE id = :id");
                $up->execute([":mk" => $new_hash, ":id" => $user["id"]]);
                return true;
            }
            return false;
        }
        catch(PDOException $e){
            return false;
        }
    }

    public function doimatkhau($id, $matkhaumoi){
        $db = DATABASE::connect();
        try{
            $sql = "UPDATE nguoidung SET matkhau = :matkhau WHERE id = :id";
            $cmd = $db->prepare($sql);
            $cmd->bindValue(":matkhau", password_hash($matkhaumoi, PASSWORD_DEFAULT));
            $cmd->bindValue(":id", $id);
            return $cmd->execute();
        }
        catch(PDOException $e){
            return false;
        }
    }

    public function doiemail($id, $email_moi){
        $db = DATABASE::connect();
        try{
            $sql = "UPDATE nguoidung SET email = :email WHERE id = :id";
            $cmd = $db->prepare($sql);
            $cmd->bindValue(":email", $email_moi);
            $cmd->bindValue(":id", $id);
            return $cmd->execute();
        }
        catch(PDOException $e){
            return false;
        }
    }

    public function taianhdaidienGoogle($url, $user_id){
        if(empty($url) || strpos($url, "http") !== 0) return $url;
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_USERAGENT, "Mozilla/5.0 (Windows NT 10.0; Win64; x64)");
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);
        $data = curl_exec($ch);
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if($http_code == 200 && strlen($data) > 0){
            $filename = "google_avatar_" . $user_id . ".jpg";
            $save_dir = __DIR__ . "/../images/users/";
            if(!is_dir($save_dir)){
                mkdir($save_dir, 0777, true);
            }
            file_put_contents($save_dir . $filename, $data);
            $db = DATABASE::connect();
            $st = $db->prepare("UPDATE nguoidung SET hinhanh = :h WHERE id = :id");
            $st->execute([":h" => $filename, ":id" => $user_id]);
            return $filename;
        }
        return $url;
    }

    public function luuNguoidungGoogle($email, $hoten, $hinhanh = ""){
        $db = DATABASE::connect();
        try{
            $st = $db->prepare("SELECT * FROM nguoidung WHERE email = :email LIMIT 1");
            $st->execute([":email" => $email]);
            $user = $st->fetch();
            if($user){
                $cached_avatar = $this->taianhdaidienGoogle($hinhanh, $user["id"]);
                if(empty($cached_avatar) && !empty($user["hinhanh"])){
                    $cached_avatar = $user["hinhanh"];
                }
                $up = $db->prepare("UPDATE nguoidung SET hoten = :hoten, hinhanh = :hinhanh WHERE id = :id");
                $up->execute([":hoten" => $hoten, ":hinhanh" => $cached_avatar, ":id" => $user["id"]]);
                $st_fresh = $db->prepare("SELECT * FROM nguoidung WHERE id = :id LIMIT 1");
                $st_fresh->execute([":id" => $user["id"]]);
                $res = $st_fresh->fetch();
                if($res){
                    $res["is_new"] = false;
                }
                return $res;
            } else {
                $nvid = $this->laynhanvienphutrachmacdinh();
                $random_pwd = password_hash(bin2hex(random_bytes(16)), PASSWORD_DEFAULT);
                $sql_in = "INSERT INTO nguoidung(email, matkhau, sodienthoai, hoten, loai, trangthai, hinhanh, nhanvien_id) VALUES(:email, :matkhau, '0900000000', :hoten, 3, 1, :hinhanh, :nvid)";
                $cmd_in = $db->prepare($sql_in);
                $cmd_in->bindValue(":email", $email);
                $cmd_in->bindValue(":matkhau", $random_pwd);
                $cmd_in->bindValue(":hoten", $hoten);
                $cmd_in->bindValue(":hinhanh", $hinhanh);
                $cmd_in->bindValue(":nvid", $nvid);
                $cmd_in->execute();
                $new_id = $db->lastInsertId();
                $cached_avatar = $this->taianhdaidienGoogle($hinhanh, $new_id);
                $res = $this->laythongtinkhachhangtheoid($new_id);
                if($res){
                    $res["is_new"] = true;
                }
                return $res;
            }
        }
        catch(PDOException $e){
            return false;
        }
    }
}
?>