<?php
class DONHANG{
    public function themdonhang($nguoidung_id,$diachi_id,$tongtien,$phuongthuctt="COD",$trangthaitt=0,$tragop_kyhan=0,$voucher_giam=0,$mavoucher=null){
        $db = DATABASE::connect();
        try{
            $mavandon = "UI-EXP-" . rand(100000, 999999);
            $sql = "INSERT INTO donhang(nguoidung_id, diachi_id, tongtien, voucher_giam, mavoucher, phuongthuctt, trangthaitt, tragop_kyhan, mavandon) 
                    VALUES(:nguoidung_id,:diachi_id,:tongtien,:voucher_giam,:mavoucher,:phuongthuctt,:trangthaitt,:tragop_kyhan,:mavandon)";
            $cmd = $db->prepare($sql);
            $cmd->bindValue(':nguoidung_id',$nguoidung_id);			
            $cmd->bindValue(':diachi_id',$diachi_id);
            $cmd->bindValue(':tongtien',$tongtien);
            $cmd->bindValue(':voucher_giam',$voucher_giam);
            $cmd->bindValue(':mavoucher',!empty($mavoucher) ? strtoupper(trim($mavoucher)) : null);
            $cmd->bindValue(':phuongthuctt',$phuongthuctt);
            $cmd->bindValue(':trangthaitt',$trangthaitt);
            $cmd->bindValue(':tragop_kyhan',$tragop_kyhan);
            $cmd->bindValue(':mavandon',$mavandon);
            $cmd->execute();
            $id = $db->lastInsertId();
            if(!empty($mavoucher)){
                require_once(__DIR__ . "/voucher.php");
                $vc_mgr = new VOUCHER();
                $vc_mgr->tangsoluongdasudung($mavoucher);
            }
            return $id;
        }
        catch(PDOException $e){
            $error_message=$e->getMessage();
            echo "<p>Lỗi truy vấn: $error_message</p>";
            exit();
        }
    }

    public function capnhattrangthaithanhtoan($donhang_id, $trangthaitt, $lydohuy = "", $mavandon = "", $shipper_ten = "", $shipper_sdt = ""){
        $db = DATABASE::connect();
        try{
            $cur_sql = "SELECT trangthaitt, mavandon, shipper_ten, shipper_sdt, mavoucher FROM donhang WHERE id = :id";
            $cur_cmd = $db->prepare($cur_sql);
            $cur_cmd->bindValue(':id', $donhang_id);
            $cur_cmd->execute();
            $current_order = $cur_cmd->fetch();

            if($current_order){
                $old_status = intval($current_order["trangthaitt"]);
                $new_status = intval($trangthaitt);

                if($old_status != 4 && $new_status == 4){
                    require_once(__DIR__ . "/donhangct.php");
                    require_once(__DIR__ . "/mathang.php");
                    require_once(__DIR__ . "/baohanh.php");

                    $dhct = new DONHANGCT();
                    $mh = new MATHANG();
                    $bh = new BAOHANH();

                    $items = $dhct->laychitietdonhang($donhang_id);
                    foreach($items as $it){
                        $mh->hoantrakho($it["mathang_id"], $it["soluong"]);
                    }
                    $bh->huybaohanhdonhang($donhang_id);

                    if(!empty($current_order["mavoucher"])){
                        require_once(__DIR__ . "/voucher.php");
                        $vc_mgr = new VOUCHER();
                        $vc_mgr->hoansoluongdasudung($current_order["mavoucher"]);
                    }
                }
                elseif($old_status == 4 && $new_status != 4){
                    require_once(__DIR__ . "/donhangct.php");
                    require_once(__DIR__ . "/mathang.php");
                    require_once(__DIR__ . "/baohanh.php");

                    $dhct = new DONHANGCT();
                    $mh = new MATHANG();
                    $bh = new BAOHANH();

                    $items = $dhct->laychitietdonhang($donhang_id);
                    foreach($items as $it){
                        $mh->capnhatsoluong($it["mathang_id"], $it["soluong"]);
                    }
                    $bh->kichhoatlaibaohanh($donhang_id);

                    if(!empty($current_order["mavoucher"])){
                        require_once(__DIR__ . "/voucher.php");
                        $vc_mgr = new VOUCHER();
                        $vc_mgr->tangsoluongdasudung($current_order["mavoucher"]);
                    }
                }
            }

            $sql = "UPDATE donhang SET trangthaitt = :trangthaitt";
            if($lydohuy !== ""){
                $sql .= ", lydohuy = :lydohuy";
    }
            if($mavandon !== ""){
                $sql .= ", mavandon = :mavandon";
    }
            if($shipper_ten !== ""){
                $sql .= ", shipper_ten = :shipper_ten";
    }
            if($shipper_sdt !== ""){
                $sql .= ", shipper_sdt = :shipper_sdt";
    }
            $sql .= " WHERE id = :id";

            $cmd = $db->prepare($sql);
            $cmd->bindValue(':trangthaitt', $trangthaitt);
            $cmd->bindValue(':id', $donhang_id);
            if($lydohuy !== ""){
                $cmd->bindValue(':lydohuy', $lydohuy);
    }
            if($mavandon !== ""){
                $cmd->bindValue(':mavandon', $mavandon);
    }
            if($shipper_ten !== ""){
                $cmd->bindValue(':shipper_ten', $shipper_ten);
    }
            if($shipper_sdt !== ""){
                $cmd->bindValue(':shipper_sdt', $shipper_sdt);
    }
            $ketqua = $cmd->execute();
            if($ketqua && isset($old_status) && $old_status != $new_status){
                require_once(__DIR__ . "/mail.php");
                MAILSERVICE::guiemailcapnhatdonhang($donhang_id, $new_status, $mavandon, $shipper_ten, $shipper_sdt, $lydohuy);
            }
            return $ketqua;
}
        catch(PDOException $e){
            $error_message=$e->getMessage();
            echo "<p>Lỗi truy vấn: $error_message</p>";
            exit();
}
    }

    public function huydonhangkhachhang($donhang_id, $khachhang_id, $lydohuy = "Khách hàng yêu cầu hủy đơn"){
        $db = DATABASE::connect();
        try{
            $check_sql = "SELECT id, trangthaitt FROM donhang WHERE id = :id AND nguoidung_id = :khid";
            $cmd = $db->prepare($check_sql);
            $cmd->bindValue(':id', $donhang_id);
            $cmd->bindValue(':khid', $khachhang_id);
            $cmd->execute();
            $order = $cmd->fetch();

            if($order && intval($order["trangthaitt"]) == 0){
                return $this->capnhattrangthaithanhtoan($donhang_id, 4, $lydohuy);
    }
            return false;
}
        catch(PDOException $e){
            $error_message=$e->getMessage();
            echo "<p>Lỗi truy vấn: $error_message</p>";
            exit();
}
    }

    public function laydonhangtheoid($id){
        $dbcon = DATABASE::connect();
        try{
            $sql = "SELECT d.*, n.hoten, n.sodienthoai, n.email, n.nhanvien_id, a.diachi, nv.hoten AS ten_nhanvien 
                    FROM donhang d 
                    LEFT JOIN nguoidung n ON d.nguoidung_id=n.id 
                    LEFT JOIN nguoidung nv ON n.nhanvien_id=nv.id
                    LEFT JOIN diachi a ON d.diachi_id=a.id 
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


    public function laydanhsachdonhangtheokh($id){
        $dbcon = DATABASE::connect();
        try{
            $sql = "SELECT * FROM donhang WHERE nguoidung_id=:id ORDER BY ngay DESC";
            $cmd = $dbcon->prepare($sql);
            $cmd->bindValue(":id", $id);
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


    public function laytatcadonhang($nhanvien_id = null){
        $dbcon = DATABASE::connect();
        try{
            $sql = "SELECT d.*, n.hoten, n.sodienthoai, n.email, n.nhanvien_id, a.diachi, nv.hoten AS ten_nhanvien 
                    FROM donhang d 
                    LEFT JOIN nguoidung n ON d.nguoidung_id=n.id 
                    LEFT JOIN nguoidung nv ON n.nhanvien_id=nv.id
                    LEFT JOIN diachi a ON d.diachi_id=a.id";
            if(!empty($nhanvien_id)){
                $sql .= " WHERE n.nhanvien_id = :nvid";
    }
            $sql .= " ORDER BY d.ngay DESC";
            $cmd = $dbcon->prepare($sql);
            if(!empty($nhanvien_id)){
                $cmd->bindValue(":nvid", $nhanvien_id, PDO::PARAM_INT);
    }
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


    public function thongkedoanhthu($nhanvien_id = null){
        $dbcon = DATABASE::connect();
        try{
            $sql = "SELECT 
                        COUNT(d.id) AS tong_don,
                        COALESCE(SUM(d.tongtien), 0) AS tong_doanhthu,
                        COALESCE(SUM(CASE WHEN d.trangthaitt = 1 THEN d.tongtien ELSE 0 END), 0) AS doanhthu_dathanhtoan
                    FROM donhang d
                    LEFT JOIN nguoidung n ON d.nguoidung_id = n.id
                    WHERE d.trangthaitt != 4";
            if(!empty($nhanvien_id)){
                $sql .= " AND n.nhanvien_id = :nvid";
    }
            $cmd = $dbcon->prepare($sql);
            if(!empty($nhanvien_id)){
                $cmd->bindValue(":nvid", $nhanvien_id, PDO::PARAM_INT);
    }
            $cmd->execute();
            return $cmd->fetch();
}
        catch(PDOException $e){
            $error_message = $e->getMessage();
            echo "<p>Lỗi truy vấn: $error_message</p>";
            exit();
}
    }


    public function xoadonhang($id){
        $dbcon = DATABASE::connect();
        try{
            $sql1 = "DELETE FROM donhangct WHERE donhang_id=:id";
            $cmd1 = $dbcon->prepare($sql1);
            $cmd1->bindValue(":id", $id);
            $cmd1->execute();

            $sql2 = "DELETE FROM donhang WHERE id=:id";
            $cmd2 = $dbcon->prepare($sql2);
            $cmd2->bindValue(":id", $id);
            return $cmd2->execute();
}
        catch(PDOException $e){
            $error_message = $e->getMessage();
            echo "<p>Lỗi truy vấn: $error_message</p>";
            exit();
}
    }


    public function thongkedoanhthutheongay($songay = 7){
        $dbcon = DATABASE::connect();
        try{
            $sql = "SELECT DATE(ngay) as ngay_dat, 
                           COUNT(id) as so_don, 
                           COALESCE(SUM(tongtien), 0) as doanhthu 
                    FROM donhang 
                    WHERE trangthaitt != 4 
                      AND ngay >= DATE_SUB(CURDATE(), INTERVAL :songay DAY)
                    GROUP BY DATE(ngay) 
                    ORDER BY DATE(ngay) ASC";
            $cmd = $dbcon->prepare($sql);
            $cmd->bindValue(":songay", $songay, PDO::PARAM_INT);
            $cmd->execute();
            $rows = $cmd->fetchAll(PDO::FETCH_ASSOC);
            
            $dateMap = [];
            foreach($rows as $r){
                $dateMap[$r["ngay_dat"]] = $r;
    }
            
            $result = [];
            for($i = $songay - 1; $i >= 0; $i--){
                $d = date("Y-m-d", strtotime("-$i days"));
                $label = date("d/m", strtotime($d));
                if(isset($dateMap[$d])){
                    $result[] = [
                        "ngay" => $label,
                        "so_don" => intval($dateMap[$d]["so_don"]),
                        "doanhthu" => floatval($dateMap[$d]["doanhthu"])
                    ];
        } else {
                    $result[] = [
                        "ngay" => $label,
                        "so_don" => 0,
                        "doanhthu" => 0
                    ];
        }
    }
            return $result;
}
        catch(PDOException $e){
            $error_message = $e->getMessage();
            echo "<p>Lỗi truy vấn: $error_message</p>";
            exit();
}
    }


    public function thongkedoanhthutheohang(){
        $dbcon = DATABASE::connect();
        try{
            $sql = "SELECT t.id, t.tenthuonghieu, 
                           COALESCE(SUM(ct.thanhtien), 0) AS doanhthu,
                           COUNT(DISTINCT d.id) AS sodon
                    FROM thuonghieu t
                    LEFT JOIN mathang m ON t.id = m.thuonghieu_id
                    LEFT JOIN donhangct ct ON m.id = ct.mathang_id
                    LEFT JOIN donhang d ON ct.donhang_id = d.id AND d.trangthaitt != 4
                    GROUP BY t.id, t.tenthuonghieu
                    ORDER BY doanhthu DESC";
            $cmd = $dbcon->prepare($sql);
            $cmd->execute();
            return $cmd->fetchAll(PDO::FETCH_ASSOC);
}
        catch(PDOException $e){
            $error_message = $e->getMessage();
            echo "<p>Lỗi truy vấn: $error_message</p>";
            exit();
}
    }


    public function laydonhangchitiettheoid($id){
        require_once(__DIR__ . "/donhangct.php");
        $dhct = new DONHANGCT();
        return $dhct->laychitietdonhang($id);
    }
}
