<?php
class VOUCHER{
    private $id;
    private $mavoucher;
    private $mota;
    private $loai;
    private $giatri;
    private $dieukien;
    private $giam_toida;
    private $soluong;
    private $dasudung;
    private $ngaybatdau;
    private $ngayketthuc;
    private $trangthai;
    private $nhanvien_id;

    public function getid(){ return $this->id; }
    public function setid($value){ $this->id = $value; }
    public function getmavoucher(){ return $this->mavoucher; }
    public function setmavoucher($value){ $this->mavoucher = strtoupper(trim($value)); }
    public function getmota(){ return $this->mota; }
    public function setmota($value){ $this->mota = $value; }
    public function getloai(){ return $this->loai; }
    public function setloai($value){ $this->loai = $value; }
    public function getgiatri(){ return $this->giatri; }
    public function setgiatri($value){ $this->giatri = $value; }
    public function getdieukien(){ return $this->dieukien; }
    public function setdieukien($value){ $this->dieukien = $value; }
    public function getgiam_toida(){ return $this->giam_toida; }
    public function setgiam_toida($value){ $this->giam_toida = $value; }
    public function getsoluong(){ return $this->soluong; }
    public function setsoluong($value){ $this->soluong = $value; }
    public function getdasudung(){ return $this->dasudung; }
    public function setdasudung($value){ $this->dasudung = $value; }
    public function getngaybatdau(){ return $this->ngaybatdau; }
    public function setngaybatdau($value){ $this->ngaybatdau = $value; }
    public function getngayketthuc(){ return $this->ngayketthuc; }
    public function setngayketthuc($value){ $this->ngayketthuc = $value; }
    public function gettrangthai(){ return $this->trangthai; }
    public function settrangthai($value){ $this->trangthai = $value; }
    public function getnhanvien_id(){ return $this->nhanvien_id; }
    public function setnhanvien_id($value){ $this->nhanvien_id = $value; }

    public function kiemtravoucher($mavoucher, $tongtien){
        $db = DATABASE::connect();
        try{
            $code = strtoupper(trim($mavoucher));
            $sql = "SELECT * FROM voucher WHERE mavoucher = :code LIMIT 1";
            $cmd = $db->prepare($sql);
            $cmd->bindValue(':code', $code);
            $cmd->execute();
            $vc = $cmd->fetch();
            $cmd->closeCursor();

            if(!$vc){
                return array("hople" => false, "thongbao" => "Mã voucher không tồn tại trong hệ thống!");
            }

            if(intval($vc["trangthai"]) !== 1){
                return array("hople" => false, "thongbao" => "Mã voucher này đang bị tạm dừng kích hoạt!");
            }

            $today = date("Y-m-d");
            if(!empty($vc["ngaybatdau"]) && $today < $vc["ngaybatdau"]){
                return array("hople" => false, "thongbao" => "Voucher chưa đến đợt áp dụng (Bắt đầu từ: " . date("d/m/Y", strtotime($vc["ngaybatdau"])) . ")!");
            }

            if(!empty($vc["ngayketthuc"]) && $today > $vc["ngayketthuc"]){
                return array("hople" => false, "thongbao" => "Voucher đã hết hạn sử dụng vào ngày " . date("d/m/Y", strtotime($vc["ngayketthuc"])) . "!");
            }

            $soluong = intval($vc["soluong"]);
            $dasudung = intval($vc["dasudung"]);
            if($soluong > 0 && $dasudung >= $soluong){
                return array("hople" => false, "thongbao" => "Voucher ưu đãi này đã hết lượt sử dụng!");
            }

            $dieukien = floatval($vc["dieukien"]);
            if($tongtien < $dieukien){
                return array("hople" => false, "thongbao" => "Đơn hàng tối thiểu " . number_format($dieukien) . " đ để kích hoạt voucher này!");
            }

            $tiengiam = 0;
            if($vc["loai"] == "phantram"){
                $tiengiam = round(($tongtien * floatval($vc["giatri"])) / 100);
                $giam_toida = floatval($vc["giam_toida"] ?? 0);
                if($giam_toida > 0 && $tiengiam > $giam_toida){
                    $tiengiam = $giam_toida;
                }
            } else {
                $tiengiam = floatval($vc["giatri"]);
            }

            if($tiengiam > $tongtien){
                $tiengiam = $tongtien;
            }

            return array(
                "hople" => true,
                "voucher" => $vc,
                "tiengiam" => $tiengiam,
                "thongbao" => "Áp dụng thành công voucher " . $vc["mavoucher"] . " (-" . number_format($tiengiam) . " đ)"
            );
        }
        catch(PDOException $e){
            return array("hople" => false, "thongbao" => "Lỗi kiểm tra voucher: " . $e->getMessage());
        }
    }

    public function tangsoluongdasudung($mavoucher){
        $db = DATABASE::connect();
        try{
            $code = strtoupper(trim($mavoucher));
            $sql = "UPDATE voucher SET dasudung = dasudung + 1 WHERE mavoucher = :code";
            $cmd = $db->prepare($sql);
            $cmd->bindValue(':code', $code);
            return $cmd->execute();
        }
        catch(PDOException $e){
            return false;
        }
    }

    public function hoansoluongdasudung($mavoucher){
        $db = DATABASE::connect();
        try{
            $code = strtoupper(trim($mavoucher));
            $sql = "UPDATE voucher SET dasudung = GREATEST(0, dasudung - 1) WHERE mavoucher = :code";
            $cmd = $db->prepare($sql);
            $cmd->bindValue(':code', $code);
            return $cmd->execute();
        }
        catch(PDOException $e){
            return false;
        }
    }

    public function laydanhsachvoucher($loc_trangthai = "tatca", $nhanvien_id = null){
        $db = DATABASE::connect();
        try{
            $sql = "SELECT v.*, nv.hoten AS ten_nhanvien 
                    FROM voucher v 
                    LEFT JOIN nguoidung nv ON v.nhanvien_id = nv.id 
                    WHERE 1=1";
            $params = [];

            if($nhanvien_id !== null && intval($nhanvien_id) > 0){
                $sql .= " AND v.nhanvien_id = :nvid";
                $params[':nvid'] = intval($nhanvien_id);
            }

            $today = date("Y-m-d");
            if($loc_trangthai === "dangchay"){
                $sql .= " AND v.trangthai = 1 AND (v.ngaybatdau IS NULL OR v.ngaybatdau <= :today) AND (v.ngayketthuc IS NULL OR v.ngayketthuc >= :today) AND (v.soluong = 0 OR v.dasudung < v.soluong)";
                $params[':today'] = $today;
            } elseif($loc_trangthai === "hethan"){
                $sql .= " AND (v.ngayketthuc < :today OR (v.soluong > 0 AND v.dasudung >= v.soluong))";
                $params[':today'] = $today;
            } elseif($loc_trangthai === "tamdung"){
                $sql .= " AND v.trangthai = 0";
            }

            $sql .= " ORDER BY v.id DESC";
            $cmd = $db->prepare($sql);
            foreach($params as $k => $v){
                $cmd->bindValue($k, $v);
            }
            $cmd->execute();
            return $cmd->fetchAll();
        }
        catch(PDOException $e){
            return [];
        }
    }

    public function layvouchertheoid($id){
        $db = DATABASE::connect();
        try{
            $sql = "SELECT v.*, nv.hoten AS ten_nhanvien FROM voucher v LEFT JOIN nguoidung nv ON v.nhanvien_id = nv.id WHERE v.id = :id";
            $cmd = $db->prepare($sql);
            $cmd->bindValue(':id', intval($id));
            $cmd->execute();
            return $cmd->fetch();
        }
        catch(PDOException $e){
            return null;
        }
    }

    public function layvouchertheoma($mavoucher){
        $db = DATABASE::connect();
        try{
            $sql = "SELECT * FROM voucher WHERE mavoucher = :code LIMIT 1";
            $cmd = $db->prepare($sql);
            $cmd->bindValue(':code', strtoupper(trim($mavoucher)));
            $cmd->execute();
            return $cmd->fetch();
        }
        catch(PDOException $e){
            return null;
        }
    }

    public function themvoucher($mavoucher, $mota, $loai, $giatri, $dieukien, $giam_toida = 0, $soluong = 100, $ngaybatdau = null, $ngayketthuc = null, $nhanvien_id = null){
        $db = DATABASE::connect();
        try{
            $code = strtoupper(trim($mavoucher));
            $sql = "INSERT INTO voucher(mavoucher, mota, loai, giatri, dieukien, giam_toida, soluong, dasudung, ngaybatdau, ngayketthuc, trangthai, nhanvien_id) 
                    VALUES(:code, :mota, :loai, :giatri, :dieukien, :giam_toida, :soluong, 0, :ngaybatdau, :ngayketthuc, 1, :nvid)";
            $cmd = $db->prepare($sql);
            $cmd->bindValue(':code', $code);
            $cmd->bindValue(':mota', trim($mota));
            $cmd->bindValue(':loai', $loai);
            $cmd->bindValue(':giatri', floatval($giatri));
            $cmd->bindValue(':dieukien', floatval($dieukien));
            $cmd->bindValue(':giam_toida', floatval($giam_toida));
            $cmd->bindValue(':soluong', intval($soluong));
            $cmd->bindValue(':ngaybatdau', !empty($ngaybatdau) ? $ngaybatdau : null);
            $cmd->bindValue(':ngayketthuc', !empty($ngayketthuc) ? $ngayketthuc : null);
            $cmd->bindValue(':nvid', !empty($nhanvien_id) ? intval($nhanvien_id) : null);
            $cmd->execute();
            return $db->lastInsertId();
        }
        catch(PDOException $e){
            return false;
        }
    }

    public function capnhatvoucher($id, $mavoucher, $mota, $loai, $giatri, $dieukien, $giam_toida, $soluong, $ngaybatdau, $ngayketthuc, $trangthai){
        $db = DATABASE::connect();
        try{
            $sql = "UPDATE voucher 
                    SET mavoucher = :code, mota = :mota, loai = :loai, giatri = :giatri, dieukien = :dieukien, 
                        giam_toida = :giam_toida, soluong = :soluong, ngaybatdau = :ngaybatdau, ngayketthuc = :ngayketthuc, trangthai = :trangthai 
                    WHERE id = :id";
            $cmd = $db->prepare($sql);
            $cmd->bindValue(':code', strtoupper(trim($mavoucher)));
            $cmd->bindValue(':mota', trim($mota));
            $cmd->bindValue(':loai', $loai);
            $cmd->bindValue(':giatri', floatval($giatri));
            $cmd->bindValue(':dieukien', floatval($dieukien));
            $cmd->bindValue(':giam_toida', floatval($giam_toida));
            $cmd->bindValue(':soluong', intval($soluong));
            $cmd->bindValue(':ngaybatdau', !empty($ngaybatdau) ? $ngaybatdau : null);
            $cmd->bindValue(':ngayketthuc', !empty($ngayketthuc) ? $ngayketthuc : null);
            $cmd->bindValue(':trangthai', intval($trangthai));
            $cmd->bindValue(':id', intval($id));
            return $cmd->execute();
        }
        catch(PDOException $e){
            return false;
        }
    }

    public function doitrangthai($id, $trangthai){
        $db = DATABASE::connect();
        try{
            $sql = "UPDATE voucher SET trangthai = :trangthai WHERE id = :id";
            $cmd = $db->prepare($sql);
            $cmd->bindValue(':trangthai', intval($trangthai));
            $cmd->bindValue(':id', intval($id));
            return $cmd->execute();
        }
        catch(PDOException $e){
            return false;
        }
    }

    public function xoavoucher($id){
        $db = DATABASE::connect();
        try{
            $sql = "DELETE FROM voucher WHERE id = :id";
            $cmd = $db->prepare($sql);
            $cmd->bindValue(':id', intval($id));
            return $cmd->execute();
        }
        catch(PDOException $e){
            return false;
        }
    }

    public function layvoucherdanghieuluc($tongtien = 0){
        $db = DATABASE::connect();
        try{
            $today = date("Y-m-d");
            $sql = "SELECT * FROM voucher 
                    WHERE trangthai = 1 
                      AND (ngaybatdau IS NULL OR ngaybatdau <= :today) 
                      AND (ngayketthuc IS NULL OR ngayketthuc >= :today) 
                      AND (soluong = 0 OR dasudung < soluong)";
            if($tongtien > 0){
                $sql .= " AND dieukien <= :tongtien";
            }
            $sql .= " ORDER BY dieukien ASC, id DESC";
            $cmd = $db->prepare($sql);
            $cmd->bindValue(':today', $today);
            if($tongtien > 0){
                $cmd->bindValue(':tongtien', floatval($tongtien));
            }
            $cmd->execute();
            return $cmd->fetchAll();
        }
        catch(PDOException $e){
            return [];
        }
    }

    public function thongkevoucher($nhanvien_id = null){
        $db = DATABASE::connect();
        try{
            $today = date("Y-m-d");
            $where = " WHERE 1=1";
            $params = [];
            if($nhanvien_id !== null && intval($nhanvien_id) > 0){
                $where .= " AND nhanvien_id = :nvid";
                $params[':nvid'] = intval($nhanvien_id);
            }

            $sql = "SELECT 
                        COUNT(*) AS tong_so,
                        SUM(CASE WHEN trangthai = 1 AND (ngaybatdau IS NULL OR ngaybatdau <= '$today') AND (ngayketthuc IS NULL OR ngayketthuc >= '$today') AND (soluong = 0 OR dasudung < soluong) THEN 1 ELSE 0 END) AS dang_chay,
                        SUM(dasudung) AS tong_dasudung,
                        SUM(soluong) AS tong_soluong
                    FROM voucher" . $where;
            $cmd = $db->prepare($sql);
            foreach($params as $k => $v){
                $cmd->bindValue($k, $v);
            }
            $cmd->execute();
            $res = $cmd->fetch();

            if($nhanvien_id !== null && intval($nhanvien_id) > 0){
                $sql_budget = "SELECT COALESCE(SUM(d.voucher_giam), 0) 
                               FROM donhang d 
                               JOIN voucher v ON d.mavoucher = v.mavoucher 
                               WHERE d.voucher_giam > 0 AND v.nhanvien_id = :nvid";
                $cmd_b = $db->prepare($sql_budget);
                $cmd_b->bindValue(':nvid', intval($nhanvien_id));
                $cmd_b->execute();
                $budget = $cmd_b->fetchColumn();
            } else {
                $sql_budget = "SELECT COALESCE(SUM(voucher_giam), 0) FROM donhang WHERE voucher_giam > 0";
                $st_b = $db->query($sql_budget);
                $budget = $st_b->fetchColumn();
            }

            return [
                "tong_so" => intval($res["tong_so"] ?? 0),
                "dang_chay" => intval($res["dang_chay"] ?? 0),
                "tong_dasudung" => intval($res["tong_dasudung"] ?? 0),
                "tong_soluong" => intval($res["tong_soluong"] ?? 0),
                "tong_ngansach_giam" => floatval($budget ?? 0)
            ];
        }
        catch(PDOException $e){
            return [
                "tong_so" => 0,
                "dang_chay" => 0,
                "tong_dasudung" => 0,
                "tong_soluong" => 0,
                "tong_ngansach_giam" => 0
            ];
        }
    }
}
?>
