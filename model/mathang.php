<?php
class MATHANG{
    private $id;
    private $tenmathang;
    private $mota;
    private $giagoc;
    private $gianiemyet;
    private $giaban;
    private $soluongton;
    private $hinhanh;
    private $danhmuc_id;
    private $thuonghieu_id;
    private $luotxem;
    private $luotmua;

    public function getid(){ return $this->id; }
    public function setid($value){ $this->id = $value; }
    public function gettenmathang(){ return $this->tenmathang; }
    public function settenmathang($value){ $this->tenmathang = $value; }
    public function getmota(){ return $this->mota; }
    public function setmota($value){ $this->mota = $value; }
    public function getgiagoc(){ return $this->giagoc; }
    public function setgiagoc($value){ $this->giagoc = $value; }
    public function getgianiemyet(){ return $this->gianiemyet; }
    public function setgianiemyet($value){ $this->gianiemyet = $value; }
    public function getgiaban(){ return $this->giaban; }
    public function setgiaban($value){ $this->giaban = $value; }
    public function getsoluongton(){ return $this->soluongton; }
    public function setsoluongton($value){ $this->soluongton = $value; }
    public function gethinhanh(){ return $this->hinhanh; }
    public function sethinhanh($value){ $this->hinhanh = $value; }
    public function getdanhmuc_id(){ return $this->danhmuc_id; }
    public function setdanhmuc_id($value){ $this->danhmuc_id = $value; }
    public function getthuonghieu_id(){ return $this->thuonghieu_id; }
    public function setthuonghieu_id($value){ $this->thuonghieu_id = $value; }
    public function getluotxem(){ return $this->luotxem; }
    public function setluotxem($value){ $this->luotxem = $value; }
    public function getluotmua(){ return $this->luotmua; }
    public function setluotmua($value){ $this->luotmua = $value; }

    public function laymathang(){
        $dbcon = DATABASE::connect();
        try{
            $sql = "SELECT m.*, d.tendanhmuc, t.tenthuonghieu 
                    FROM mathang m 
                    LEFT JOIN danhmuc d ON m.danhmuc_id = d.id 
                    LEFT JOIN thuonghieu t ON m.thuonghieu_id = t.id 
                    ORDER BY m.id DESC";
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

    public function laymathangtheodanhmuc($danhmuc_id){
        $dbcon = DATABASE::connect();
        try{
            $sql = "SELECT m.*, d.tendanhmuc, t.tenthuonghieu 
                    FROM mathang m 
                    LEFT JOIN danhmuc d ON m.danhmuc_id = d.id 
                    LEFT JOIN thuonghieu t ON m.thuonghieu_id = t.id 
                    WHERE m.danhmuc_id=:madm";
            $cmd = $dbcon->prepare($sql);
            $cmd->bindValue(":madm", $danhmuc_id);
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

    public function laymathangtheothuonghieu($thuonghieu_id){
        $dbcon = DATABASE::connect();
        try{
            $sql = "SELECT m.*, d.tendanhmuc, t.tenthuonghieu 
                    FROM mathang m 
                    LEFT JOIN danhmuc d ON m.danhmuc_id = d.id 
                    LEFT JOIN thuonghieu t ON m.thuonghieu_id = t.id 
                    WHERE m.thuonghieu_id=:thid";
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

    public function laymathangtheoid($id){
        $dbcon = DATABASE::connect();
        try{
            $sql = "SELECT m.*, d.tendanhmuc, t.tenthuonghieu 
                    FROM mathang m 
                    LEFT JOIN danhmuc d ON m.danhmuc_id = d.id 
                    LEFT JOIN thuonghieu t ON m.thuonghieu_id = t.id 
                    WHERE m.id=:id";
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

    public function tangluotxem($id){
        $dbcon = DATABASE::connect();
        try{
            $sql = "UPDATE mathang SET luotxem=luotxem+1 WHERE id=:id";
            $cmd = $dbcon->prepare($sql);
            $cmd->bindValue(":id", $id);
            $result = $cmd->execute();            
            return $result;
        }
        catch(PDOException $e){
            $error_message = $e->getMessage();
            echo "<p>Lỗi truy vấn: $error_message</p>";
            exit();
        }
    }

    public function laymathangxemnhieu(){
        $dbcon = DATABASE::connect();
        try{
            $sql = "SELECT m.*, d.tendanhmuc, t.tenthuonghieu 
                    FROM mathang m 
                    LEFT JOIN danhmuc d ON m.danhmuc_id = d.id 
                    LEFT JOIN thuonghieu t ON m.thuonghieu_id = t.id 
                    ORDER BY m.luotxem DESC LIMIT 4";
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

    public function themmathang($mathang){
        $dbcon = DATABASE::connect();
        try{
            $th_id = isset($mathang->thuonghieu_id) && $mathang->thuonghieu_id > 0 ? $mathang->thuonghieu_id : 1;
            $sql = "INSERT INTO mathang(tenmathang,mota,giagoc,gianiemyet,giaban,soluongton,danhmuc_id,thuonghieu_id,hinhanh,luotxem,luotmua) 
                VALUES(:tenmathang,:mota,:giagoc,:gianiemyet,:giaban,:soluongton,:danhmuc_id,:thuonghieu_id,:hinhanh,0,0)";
            $cmd = $dbcon->prepare($sql);
            $cmd->bindValue(":tenmathang", $mathang->tenmathang);
            $cmd->bindValue(":mota", $mathang->mota);
            $cmd->bindValue(":giagoc", $mathang->giagoc);
            $cmd->bindValue(":gianiemyet", $mathang->gianiemyet);
            $cmd->bindValue(":giaban", $mathang->giaban);
            $cmd->bindValue(":soluongton", $mathang->soluongton);
            $cmd->bindValue(":danhmuc_id", $mathang->danhmuc_id);
            $cmd->bindValue(":thuonghieu_id", $th_id);
            $cmd->bindValue(":hinhanh", $mathang->hinhanh);
            $result = $cmd->execute();            
            return $result;
        }
        catch(PDOException $e){
            $error_message = $e->getMessage();
            echo "<p>Lỗi truy vấn: $error_message</p>";
            exit();
        }
    }

    public function xoamathang($mathang){
        $dbcon = DATABASE::connect();
        try{
            $sql = "DELETE FROM mathang WHERE id=:id";
            $cmd = $dbcon->prepare($sql);
            $cmd->bindValue(":id", $mathang->id);
            $result = $cmd->execute();            
            return $result;
        }
        catch(PDOException $e){
            $error_message = $e->getMessage();
            echo "<p>Lỗi truy vấn: $error_message</p>";
            exit();
        }
    }

    public function suamathang($mathang){
        $dbcon = DATABASE::connect();
        try{
            $th_id = isset($mathang->thuonghieu_id) && $mathang->thuonghieu_id > 0 ? $mathang->thuonghieu_id : 1;
            $sql = "UPDATE mathang SET tenmathang=:tenmathang,
                                        mota=:mota,
                                        giagoc=:giagoc,
                                        gianiemyet=:gianiemyet,
                                        giaban=:giaban,
                                        soluongton=:soluongton,
                                        danhmuc_id=:danhmuc_id,
                                        thuonghieu_id=:thuonghieu_id,
                                        hinhanh=:hinhanh,
                                        luotxem=:luotxem,
                                        luotmua=:luotmua
                                        WHERE id=:id";
            $cmd = $dbcon->prepare($sql);
            $cmd->bindValue(":tenmathang", $mathang->tenmathang);
            $cmd->bindValue(":mota", $mathang->mota);
            $cmd->bindValue(":giagoc", $mathang->giagoc);
            $cmd->bindValue(":gianiemyet", $mathang->gianiemyet);
            $cmd->bindValue(":giaban", $mathang->giaban);
            $cmd->bindValue(":soluongton", $mathang->soluongton);
            $cmd->bindValue(":danhmuc_id", $mathang->danhmuc_id);
            $cmd->bindValue(":thuonghieu_id", $th_id);
            $cmd->bindValue(":hinhanh", $mathang->hinhanh);
            $cmd->bindValue(":luotxem", $mathang->luotxem);
            $cmd->bindValue(":luotmua", $mathang->luotmua);
            $cmd->bindValue(":id", $mathang->id);
            $result = $cmd->execute();            
            return $result;
        }
        catch(PDOException $e){
            $error_message = $e->getMessage();
            echo "<p>Lỗi truy vấn: $error_message</p>";
            exit();
        }
    }

    public function capnhatsoluong($id, $soluong){
        $dbcon = DATABASE::connect();
        try{
            $sql = "UPDATE mathang SET soluongton=soluongton - :soluong WHERE id=:id";
            $cmd = $dbcon->prepare($sql);
            $cmd->bindValue(":soluong", $soluong);
            $cmd->bindValue(":id", $id);
            $result = $cmd->execute();            
            return $result;
        }
        catch(PDOException $e){
            $error_message = $e->getMessage();
            echo "<p>Lỗi truy vấn: $error_message</p>";
            exit();
        }
    }

    public function hoantrakho($id, $soluong){
        $dbcon = DATABASE::connect();
        try{
            $sql = "UPDATE mathang SET soluongton=soluongton + :soluong WHERE id=:id";
            $cmd = $dbcon->prepare($sql);
            $cmd->bindValue(":soluong", $soluong);
            $cmd->bindValue(":id", $id);
            $result = $cmd->execute();            
            return $result;
        }
        catch(PDOException $e){
            $error_message = $e->getMessage();
            echo "<p>Lỗi truy vấn: $error_message</p>";
            exit();
        }
    }

    public function timkiemnhanh($tukhoa, $limit = 6){
        $dbcon = DATABASE::connect();
        try{
            $sql = "SELECT id, tenmathang, giaban, gianiemyet, hinhanh FROM mathang WHERE tenmathang LIKE :tukhoa LIMIT " . intval($limit);
            $cmd = $dbcon->prepare($sql);
            $cmd->bindValue(":tukhoa", "%" . $tukhoa . "%");
            $cmd->execute();
            return $cmd->fetchAll();
        }
        catch(PDOException $e){
            $error_message = $e->getMessage();
            echo "<p>Lỗi truy vấn: $error_message</p>";
            exit();
        }
    }

    public function timkiemnangcao($tukhoa = "", $danhmuc_id = 0, $mucgia = "", $sapxep = "", $thuonghieu_id = 0){
        $dbcon = DATABASE::connect();
        try{
            $sql = "SELECT m.*, d.tendanhmuc, t.tenthuonghieu 
                    FROM mathang m 
                    LEFT JOIN danhmuc d ON m.danhmuc_id = d.id 
                    LEFT JOIN thuonghieu t ON m.thuonghieu_id = t.id 
                    WHERE 1=1";
            if(!empty($tukhoa)){
                $sql .= " AND (m.tenmathang LIKE :tukhoa OR m.mota LIKE :tukhoa)";
            }
            if(!empty($danhmuc_id) && $danhmuc_id > 0){
                $sql .= " AND m.danhmuc_id = :danhmuc_id";
            }
            if(!empty($thuonghieu_id) && $thuonghieu_id > 0){
                $sql .= " AND m.thuonghieu_id = :thuonghieu_id";
            }
            if($mucgia == "duoi5tr"){
                $sql .= " AND m.giaban < 5000000";
            }
            elseif($mucgia == "5tr-10tr"){
                $sql .= " AND m.giaban >= 5000000 AND m.giaban <= 10000000";
            }
            elseif($mucgia == "tren10tr"){
                $sql .= " AND m.giaban > 10000000";
            }
            
            if($sapxep == "giatang"){
                $sql .= " ORDER BY m.giaban ASC";
            }
            elseif($sapxep == "giagiam"){
                $sql .= " ORDER BY m.giaban DESC";
            }
            elseif($sapxep == "xemnhieu"){
                $sql .= " ORDER BY m.luotxem DESC";
            }
            elseif($sapxep == "muanhieu"){
                $sql .= " ORDER BY m.luotmua DESC";
            }
            else{
                $sql .= " ORDER BY m.id DESC";
            }
            
            $cmd = $dbcon->prepare($sql);
            if(!empty($tukhoa)){
                $cmd->bindValue(":tukhoa", "%" . $tukhoa . "%");
            }
            if(!empty($danhmuc_id) && $danhmuc_id > 0){
                $cmd->bindValue(":danhmuc_id", $danhmuc_id);
            }
            if(!empty($thuonghieu_id) && $thuonghieu_id > 0){
                $cmd->bindValue(":thuonghieu_id", $thuonghieu_id);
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

    public function laymathangsaphethang($gioihan = 10){
        $dbcon = DATABASE::connect();
        try{
            $sql = "SELECT m.*, d.tendanhmuc, t.tenthuonghieu 
                    FROM mathang m 
                    LEFT JOIN danhmuc d ON m.danhmuc_id = d.id 
                    LEFT JOIN thuonghieu t ON m.thuonghieu_id = t.id 
                    WHERE m.soluongton < :gioihan 
                    ORDER BY m.soluongton ASC, m.id ASC";
            $cmd = $dbcon->prepare($sql);
            $cmd->bindValue(":gioihan", $gioihan, PDO::PARAM_INT);
            $cmd->execute();
            return $cmd->fetchAll();
        }
        catch(PDOException $e){
            $error_message = $e->getMessage();
            echo "<p>Lỗi truy vấn: $error_message</p>";
            exit();
        }
    }

    public function laymathangbanchay($top = 5){
        $dbcon = DATABASE::connect();
        try{
            $sql = "SELECT m.id, m.tenmathang, m.giaban, m.soluongton, m.hinhanh, d.tendanhmuc, t.tenthuonghieu,
                           COALESCE(SUM(ct.soluong), m.luotmua) AS tong_daban,
                           COALESCE(SUM(ct.thanhtien), m.luotmua * m.giaban) AS tong_doanhthu
                    FROM mathang m 
                    LEFT JOIN danhmuc d ON m.danhmuc_id = d.id 
                    LEFT JOIN thuonghieu t ON m.thuonghieu_id = t.id 
                    LEFT JOIN donhangct ct ON m.id = ct.mathang_id
                    GROUP BY m.id, m.tenmathang, m.giaban, m.soluongton, m.hinhanh, d.tendanhmuc, t.tenthuonghieu
                    ORDER BY tong_daban DESC, m.luotxem DESC 
                    LIMIT :top";
            $cmd = $dbcon->prepare($sql);
            $cmd->bindValue(":top", $top, PDO::PARAM_INT);
            $cmd->execute();
            return $cmd->fetchAll();
        }
        catch(PDOException $e){
            $error_message = $e->getMessage();
            echo "<p>Lỗi truy vấn: $error_message</p>";
            exit();
        }
    }
}
?>