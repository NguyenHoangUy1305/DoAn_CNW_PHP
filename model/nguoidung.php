<?php
class NGUOIDUNG{
    private $id;
    private $email;
    private $sodienthoai;
    private $matkhau;
    private $hoten;
    private $trangthai;
    private $loai;
    private $hinhanh;    
    private $ngayvaolam;
    private $chucvu;
    private $nhanvien_id;

    public function getid(){ return $this->id; }
    public function setid($value){ $this->id = $value; }
    public function getemail(){ return $this->email; }
    public function setemail($value){ $this->email = $value; }
    public function getsodienthoai(){ return $this->sodienthoai; }
    public function setsodienthoai($value){ $this->sodienthoai = $value; }
    public function getmatkhau(){ return $this->matkhau; }
    public function setmatkhau($value){ $this->matkhau = $value; }
    public function gethoten(){ return $this->hoten; }
    public function sethoten($value){ $this->hoten = $value; }
    public function gettrangthai(){ return $this->trangthai; }
    public function settrangthai($value){ $this->trangthai = $value; }
    public function getloai(){ return $this->loai; }
    public function setloai($value){ $this->loai = $value; }
    public function gethinhanh(){ return $this->hinhanh; }
    public function sethinhanh($value){ $this->hinhanh = $value; }
    public function getngayvaolam(){ return $this->ngayvaolam; }
    public function setngayvaolam($value){ $this->ngayvaolam = $value; }
    public function getchucvu(){ return $this->chucvu; }
    public function setchucvu($value){ $this->chucvu = $value; }
    public function getnhanvien_id(){ return $this->nhanvien_id; }
    public function setnhanvien_id($value){ $this->nhanvien_id = $value; }
    
    public function kiemtranguoidunghople($email,$matkhau){
        $db = DATABASE::connect();
        try{
            $sql = "SELECT id, matkhau FROM nguoidung WHERE email=:email AND trangthai=1";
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
            $error_message = $e->getMessage();
            echo "<p>Lỗi truy vấn: $error_message</p>";
            exit();
        }
    }
    
    public function laythongtinnguoidung($email){
        $db = DATABASE::connect();
        try{
            $sql = "SELECT * FROM nguoidung WHERE email=:email";
            $cmd = $db->prepare($sql);
            $cmd->bindValue(":email", $email);
            $cmd->execute();
            $ketqua = $cmd->fetch();
            $cmd->closeCursor();
            return $ketqua;
        }
        catch(PDOException $e){
            $error_message = $e->getMessage();
            echo "<p>Lỗi truy vấn: $error_message</p>";
            exit();
        }
    }

    public function laynguoidungtheoid($id){
        $db = DATABASE::connect();
        try{
            $sql = "SELECT * FROM nguoidung WHERE id=:id";
            $cmd = $db->prepare($sql);
            $cmd->bindValue(":id", $id);
            $cmd->execute();
            $ketqua = $cmd->fetch();
            $cmd->closeCursor();
            return $ketqua;
        }
        catch(PDOException $e){
            $error_message = $e->getMessage();
            echo "<p>Lỗi truy vấn: $error_message</p>";
            exit();
        }
    }

    public function laydanhsachnguoidung(){
        $db = DATABASE::connect();
        try{
            $sql = "SELECT * FROM nguoidung ORDER BY loai ASC, id ASC";
            $cmd = $db->prepare($sql);			
            $cmd->execute();
            $ketqua = $cmd->fetchAll();			
            return $ketqua;
        }
        catch(PDOException $e){
            $error_message = $e->getMessage();
            echo "<p>Lỗi truy vấn: $error_message</p>";
            exit();
        }
    }

    public function themnguoidung($nguoidung){
        $db = DATABASE::connect();
        try{
            $ngay = !empty($nguoidung->ngayvaolam) ? $nguoidung->ngayvaolam : date("Y-m-d");
            $chucvu = !empty($nguoidung->chucvu) ? $nguoidung->chucvu : "Nhân viên kinh doanh";
            $sql = "INSERT INTO nguoidung(email,matkhau,sodienthoai,hoten,loai,ngayvaolam,chucvu) 
                    VALUES(:email,:matkhau,:sodt,:hoten,:loai,:ngayvaolam,:chucvu)";
            $cmd = $db->prepare($sql);
            $cmd->bindValue(':email', $nguoidung->email);
            $cmd->bindValue(':matkhau', password_hash($nguoidung->matkhau, PASSWORD_DEFAULT));
            $cmd->bindValue(':sodt', $nguoidung->sodienthoai);
            $cmd->bindValue(':hoten', $nguoidung->hoten);
            $cmd->bindValue(':loai', $nguoidung->loai);
            $cmd->bindValue(':ngayvaolam', $ngay);
            $cmd->bindValue(':chucvu', $chucvu);
            $cmd->execute();
            $id = $db->lastInsertId();
            return $id;
        }
        catch(PDOException $e){
            $error_message = $e->getMessage();
            echo "<p>Lỗi truy vấn: $error_message</p>";
            exit();
        }
    }

    public function capnhatnguoidung($nguoidung){
        $db = DATABASE::connect();
        try{
            $sql = "UPDATE nguoidung SET hoten=:hoten, email=:email, sodienthoai=:sodt, hinhanh=:hinhanh WHERE id=:id";
            $cmd = $db->prepare($sql);
            $cmd->bindValue(':id', $nguoidung->getid());
            $cmd->bindValue(':email', $nguoidung->getemail());
            $cmd->bindValue(':sodt', $nguoidung->getsodienthoai());
            $cmd->bindValue(':hoten', $nguoidung->gethoten());
            $cmd->bindValue(':hinhanh', $nguoidung->gethinhanh());
            $ketqua = $cmd->execute();            
            return $ketqua;
        }
        catch(PDOException $e){
            $error_message = $e->getMessage();
            echo "<p>Lỗi truy vấn: $error_message</p>";
            exit();
        }
    }

    public function capnhatngayvaolamvachucvu($id, $ngayvaolam, $chucvu){
        $db = DATABASE::connect();
        try{
            $sql = "UPDATE nguoidung SET ngayvaolam=:ngay, chucvu=:chucvu WHERE id=:id";
            $cmd = $db->prepare($sql);
            $cmd->bindValue(':id', $id);
            $cmd->bindValue(':ngay', $ngayvaolam);
            $cmd->bindValue(':chucvu', $chucvu);
            return $cmd->execute();
        }
        catch(PDOException $e){
            $error_message = $e->getMessage();
            echo "<p>Lỗi truy vấn: $error_message</p>";
            exit();
        }
    }

    public function doimatkhau($nguoidung){
        $db = DATABASE::connect();
        try{
            $sql = "UPDATE nguoidung set matkhau=:matkhau where email=:email";
            $cmd = $db->prepare($sql);
            $cmd->bindValue(':email', $nguoidung->email);
            $cmd->bindValue(':matkhau', password_hash($nguoidung->matkhau, PASSWORD_DEFAULT));
            $ketqua = $cmd->execute();            
            return $ketqua;
        }
        catch(PDOException $e){
            $error_message = $e->getMessage();
            echo "<p>Lỗi truy vấn: $error_message</p>";
            exit();
        }
    }

    public function doiloainguoidung($nguoidung){
        $db = DATABASE::connect();
        try{
            $sql = "UPDATE nguoidung set loai=:loai where email=:email";
            $cmd = $db->prepare($sql);
            $cmd->bindValue(':email', $nguoidung->email);
            $cmd->bindValue(':loai', $nguoidung->loai);
            $ketqua = $cmd->execute();            
            return $ketqua;
        }
        catch(PDOException $e){
            $error_message = $e->getMessage();
            echo "<p>Lỗi truy vấn: $error_message</p>";
            exit();
        }
    }

    public function doitrangthai($id,$trangthai){
        $db = DATABASE::connect();
        try{
            $sql = "UPDATE nguoidung set trangthai=:trangthai where id=:id";
            $cmd = $db->prepare($sql);
            $cmd->bindValue(':id', $id);
            $cmd->bindValue(':trangthai', $trangthai);
            $ketqua = $cmd->execute();            
            return $ketqua;
        }
        catch(PDOException $e){
            $error_message = $e->getMessage();
            echo "<p>Lỗi truy vấn: $error_message</p>";
            exit();
        }
    }

    public function xoanguoidung($id){
        $db = DATABASE::connect();
        try{
            $sql = "DELETE FROM nguoidung WHERE id=:id";
            $cmd = $db->prepare($sql);
            $cmd->bindValue(':id', $id);
            $ketqua = $cmd->execute();            
            return $ketqua;
        }
        catch(PDOException $e){
            $error_message = $e->getMessage();
            echo "<p>Lỗi truy vấn: $error_message</p>";
            exit();
        }
    }

    public static function tinhtrangthamnien($ngayvaolam){
        if(empty($ngayvaolam)){
            return [
                "sothang" => 0,
                "chuoithamnien" => "Chưa xác định",
                "dudieukientragop" => false
            ];
        }
        $time_vao = strtotime($ngayvaolam);
        $time_hientai = time();
        $diff = max(0, $time_hientai - $time_vao);
        $months = floor($diff / (30.44 * 86400));
        $years = floor($months / 12);
        $rem_months = $months % 12;

        $chuoi = "";
        if($years > 0){
            $chuoi .= $years . " năm ";
        }
        $chuoi .= $rem_months . " tháng";

        return [
            "sothang" => $months,
            "chuoithamnien" => trim($chuoi),
            "dudieukientragop" => ($months >= 12)
        ];
    }

    public function laydanhsachnhanvien(){
        $db = DATABASE::connect();
        try{
            $sql = "SELECT * FROM nguoidung WHERE loai IN (1, 2) ORDER BY loai ASC, id ASC";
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

    public function laydanhsachkhachhang($nhanvien_id = null){
        $db = DATABASE::connect();
        try{
            if($nhanvien_id !== null && intval($nhanvien_id) > 0){
                $sql = "SELECT k.*, nv.hoten AS ten_nhanvien, nv.email AS email_nhanvien 
                        FROM nguoidung k 
                        LEFT JOIN nguoidung nv ON k.nhanvien_id = nv.id 
                        WHERE k.loai = 3 AND (k.nhanvien_id = :nvid OR k.nhanvien_id IS NULL)
                        ORDER BY k.id DESC";
                $cmd = $db->prepare($sql);
                $cmd->bindValue(":nvid", intval($nhanvien_id));
            } else {
                $sql = "SELECT k.*, nv.hoten AS ten_nhanvien, nv.email AS email_nhanvien 
                        FROM nguoidung k 
                        LEFT JOIN nguoidung nv ON k.nhanvien_id = nv.id 
                        WHERE k.loai = 3 
                        ORDER BY k.id DESC";
                $cmd = $db->prepare($sql);
            }
            $cmd->execute();
            return $cmd->fetchAll();
        }
        catch(PDOException $e){
            $error_message = $e->getMessage();
            echo "<p>Lỗi truy vấn: $error_message</p>";
            exit();
        }
    }

    public function demsokhachhangtheonhanvien($nhanvien_id){
        $db = DATABASE::connect();
        try{
            $sql = "SELECT COUNT(*) FROM nguoidung WHERE loai = 3 AND nhanvien_id = :nvid";
            $cmd = $db->prepare($sql);
            $cmd->bindValue(":nvid", intval($nhanvien_id));
            $cmd->execute();
            return $cmd->fetchColumn();
        }
        catch(PDOException $e){
            return 0;
        }
    }

    public function themkhachhang($hoten, $email, $sodienthoai, $matkhau, $nhanvien_id, $cccd = ""){
        $db = DATABASE::connect();
        try{
            $sql = "INSERT INTO nguoidung(email, matkhau, sodienthoai, hoten, loai, nhanvien_id, cccd, trangthai) 
                    VALUES(:email, :matkhau, :sodt, :hoten, 3, :nvid, :cccd, 1)";
            $cmd = $db->prepare($sql);
            $cmd->bindValue(':email', $email);
            $cmd->bindValue(':matkhau', password_hash($matkhau, PASSWORD_DEFAULT));
            $cmd->bindValue(':sodt', $sodienthoai);
            $cmd->bindValue(':hoten', $hoten);
            $cmd->bindValue(':nvid', $nhanvien_id);
            $cmd->bindValue(':cccd', $cccd);
            $cmd->execute();
            return $db->lastInsertId();
        }
        catch(PDOException $e){
            $error_message = $e->getMessage();
            echo "<p>Lỗi truy vấn: $error_message</p>";
            exit();
        }
    }

    public function capnhatkhachhang($id, $hoten, $sodienthoai, $cccd = ""){
        $db = DATABASE::connect();
        try{
            $sql = "UPDATE nguoidung SET hoten=:hoten, sodienthoai=:sodt, cccd=:cccd WHERE id=:id AND loai=3";
            $cmd = $db->prepare($sql);
            $cmd->bindValue(':id', $id);
            $cmd->bindValue(':hoten', $hoten);
            $cmd->bindValue(':sodt', $sodienthoai);
            $cmd->bindValue(':cccd', $cccd);
            return $cmd->execute();
        }
        catch(PDOException $e){
            $error_message = $e->getMessage();
            echo "<p>Lỗi truy vấn: $error_message</p>";
            exit();
        }
    }

    public function kiemtramatkhauadmin($matkhau){
        $db = DATABASE::connect();
        try{
            $sql = "SELECT id, matkhau FROM nguoidung WHERE loai = 1 AND trangthai = 1";
            $cmd = $db->prepare($sql);
            $cmd->execute();
            $admins = $cmd->fetchAll();
            $cmd->closeCursor();
            foreach($admins as $admin){
                $hash = $admin["matkhau"];
                if(password_verify($matkhau, $hash)){
                    if(password_needs_rehash($hash, PASSWORD_DEFAULT)){
                        $new_hash = password_hash($matkhau, PASSWORD_DEFAULT);
                        $up = $db->prepare("UPDATE nguoidung SET matkhau = :mk WHERE id = :id");
                        $up->execute([":mk" => $new_hash, ":id" => $admin["id"]]);
                    }
                    return true;
                }
                if(strlen($hash) === 32 && md5($matkhau) === $hash){
                    $new_hash = password_hash($matkhau, PASSWORD_DEFAULT);
                    $up = $db->prepare("UPDATE nguoidung SET matkhau = :mk WHERE id = :id");
                    $up->execute([":mk" => $new_hash, ":id" => $admin["id"]]);
                    return true;
                }
            }
            return false;
        }
        catch(PDOException $e){
            return false;
        }
    }
}
?>