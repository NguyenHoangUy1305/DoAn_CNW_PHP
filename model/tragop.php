<?php
class TRAGOP{
    public function taohosotragop($donhang_id, $khachhang_id, $cccd, $hoten, $ngaysinh, $anh_truoc, $anh_sau, $nghenghiep, $thunhap, $sodt_nguoithan, $tongtien, $sothang, $tientratt = 0){
        $db = DATABASE::connect();
        try{
            $sotienvay = max(0, $tongtien - $tientratt);
            $tiengop = ceil($sotienvay / $sothang);
            $ngaybatdau = date("Y-m-d");

            $sql = "INSERT INTO tragop(donhang_id, khachhang_id, cccd, hoten, ngaysinh, anh_cccd_truoc, anh_cccd_sau, nghenghiep, thunhap, sodt_nguoithan, tongtien, sothang, tiengop_hangthang, ngaybatdau, trangthai, so_lan_nhac) 
                    VALUES(:dhid, :khid, :cccd, :hoten, :ngaysinh, :anhtruoc, :anhsau, :nghe, :thunhap, :sodtnt, :tongtien, :sothang, :tiengop, :ngaybd, 0, 0)";
            $cmd = $db->prepare($sql);
            $cmd->bindValue(':dhid', $donhang_id);
            $cmd->bindValue(':khid', $khachhang_id);
            $cmd->bindValue(':cccd', $cccd);
            $cmd->bindValue(':hoten', $hoten);
            $cmd->bindValue(':ngaysinh', $ngaysinh);
            $cmd->bindValue(':anhtruoc', $anh_truoc);
            $cmd->bindValue(':anhsau', $anh_sau);
            $cmd->bindValue(':nghe', $nghenghiep);
            $cmd->bindValue(':thunhap', $thunhap);
            $cmd->bindValue(':sodtnt', $sodt_nguoithan);
            $cmd->bindValue(':tongtien', $tongtien);
            $cmd->bindValue(':sothang', $sothang);
            $cmd->bindValue(':tiengop', $tiengop);
            $cmd->bindValue(':ngaybd', $ngaybatdau);
            $cmd->execute();
            $tragop_id = $db->lastInsertId();

            for($i = 1; $i <= $sothang; $i++){
                $ngay_denhan = date("Y-m-d", strtotime("+$i month"));
                $sql_ky = "INSERT INTO tragop_ky(tragop_id, ky_thu, sotien, ngay_denhan, trangthai, phiphat) 
                           VALUES(:tgid, :ky, :sotien, :denhan, 0, 0)";
                $cmd_ky = $db->prepare($sql_ky);
                $cmd_ky->bindValue(':tgid', $tragop_id);
                $cmd_ky->bindValue(':ky', $i);
                $cmd_ky->bindValue(':sotien', $tiengop);
                $cmd_ky->bindValue(':denhan', $ngay_denhan);
                $cmd_ky->execute();
            }

            return $tragop_id;
        }
        catch(PDOException $e){
            $error_message = $e->getMessage();
            echo "<p>Lỗi tạo hồ sơ trả góp: $error_message</p>";
            exit();
        }
    }

    public function laytatcahoso($trangthai = -1, $nhanvien_id = null){
        $db = DATABASE::connect();
        try{
            $sql = "SELECT tg.*, nd.email, nd.sodienthoai, nd.is_blacklist, nd.nhanvien_id, dh.ngay as ngaydathang, nv.hoten as ten_nhanvien 
                    FROM tragop tg
                    INNER JOIN nguoidung nd ON tg.khachhang_id = nd.id
                    INNER JOIN donhang dh ON tg.donhang_id = dh.id
                    LEFT JOIN nguoidung nv ON nd.nhanvien_id = nv.id";
            $conditions = [];
            if($trangthai >= 0){
                $conditions[] = "tg.trangthai = :tt";
            }
            if(!empty($nhanvien_id)){
                $conditions[] = "nd.nhanvien_id = :nvid";
            }
            if(!empty($conditions)){
                $sql .= " WHERE " . implode(" AND ", $conditions);
            }
            $sql .= " ORDER BY tg.id DESC";
            $cmd = $db->prepare($sql);
            if($trangthai >= 0){
                $cmd->bindValue(':tt', $trangthai);
            }
            if(!empty($nhanvien_id)){
                $cmd->bindValue(':nvid', $nhanvien_id);
            }
            $cmd->execute();
            $res = $cmd->fetchAll(PDO::FETCH_ASSOC);
            $cmd->closeCursor();
            return $res;
        }
        catch(PDOException $e){
            $error_message = $e->getMessage();
            echo "<p>Lỗi truy vấn: $error_message</p>";
            exit();
        }
    }

    public function laychitiet($id){
        $db = DATABASE::connect();
        try{
            $sql = "SELECT tg.*, nd.email, nd.sodienthoai, nd.is_blacklist, dh.ngay as ngaydathang 
                    FROM tragop tg
                    INNER JOIN nguoidung nd ON tg.khachhang_id = nd.id
                    INNER JOIN donhang dh ON tg.donhang_id = dh.id
                    WHERE tg.id = :id";
            $cmd = $db->prepare($sql);
            $cmd->bindValue(':id', $id);
            $cmd->execute();
            $res = $cmd->fetch(PDO::FETCH_ASSOC);
            $cmd->closeCursor();
            return $res;
        }
        catch(PDOException $e){
            $error_message = $e->getMessage();
            echo "<p>Lỗi truy vấn: $error_message</p>";
            exit();
        }
    }

    public function laychitiettheodonhang($donhang_id){
        $db = DATABASE::connect();
        try{
            $sql = "SELECT * FROM tragop WHERE donhang_id = :dhid LIMIT 1";
            $cmd = $db->prepare($sql);
            $cmd->bindValue(':dhid', $donhang_id);
            $cmd->execute();
            $res = $cmd->fetch(PDO::FETCH_ASSOC);
            $cmd->closeCursor();
            return $res;
        }
        catch(PDOException $e){
            $error_message = $e->getMessage();
            echo "<p>Lỗi truy vấn: $error_message</p>";
            exit();
        }
    }

    public function laydanhsachtragoptheokh($khachhang_id){
        $db = DATABASE::connect();
        try{
            $sql = "SELECT tg.*, dh.ngay as ngaydathang, dh.mavandon 
                    FROM tragop tg 
                    INNER JOIN donhang dh ON tg.donhang_id = dh.id 
                    WHERE tg.khachhang_id = :khid 
                    ORDER BY tg.id DESC";
            $cmd = $db->prepare($sql);
            $cmd->bindValue(':khid', $khachhang_id);
            $cmd->execute();
            return $cmd->fetchAll(PDO::FETCH_ASSOC);
        }
        catch(PDOException $e){
            $error_message = $e->getMessage();
            echo "<p>Lỗi truy vấn: $error_message</p>";
            exit();
        }
    }

    public function laydanhsachky($tragop_id){
        $db = DATABASE::connect();
        try{
            $sql = "SELECT * FROM tragop_ky WHERE tragop_id = :tgid ORDER BY ky_thu ASC";
            $cmd = $db->prepare($sql);
            $cmd->bindValue(':tgid', $tragop_id);
            $cmd->execute();
            $res = $cmd->fetchAll(PDO::FETCH_ASSOC);
            $cmd->closeCursor();
            return $res;
        }
        catch(PDOException $e){
            $error_message = $e->getMessage();
            echo "<p>Lỗi truy vấn: $error_message</p>";
            exit();
        }
    }

    public function duyethoso($id){
        $db = DATABASE::connect();
        try{
            $sql = "UPDATE tragop SET trangthai = 1 WHERE id = :id";
            $cmd = $db->prepare($sql);
            $cmd->bindValue(':id', $id);
            $cmd->execute();

            $sql_dh = "UPDATE donhang dh INNER JOIN tragop tg ON dh.id = tg.donhang_id SET dh.trangthaitt = 1 WHERE tg.id = :id";
            $cmd_dh = $db->prepare($sql_dh);
            $cmd_dh->bindValue(':id', $id);
            $cmd_dh->execute();
            return true;
        }
        catch(PDOException $e){
            $error_message = $e->getMessage();
            echo "<p>Lỗi duyệt hồ sơ: $error_message</p>";
            exit();
        }
    }

    public function tuchoihoso($id, $lydo = "Hồ sơ trả góp không đủ điều kiện thẩm định"){
        $db = DATABASE::connect();
        try{
            $hoso = $this->laychitiet($id);
            if($hoso){
                require_once(__DIR__ . "/donhang.php");
                $dh = new DONHANG();
                $dh->capnhattrangthaithanhtoan($hoso["donhang_id"], 4, $lydo);
            }

            $sql = "UPDATE tragop SET trangthai = 3 WHERE id = :id";
            $cmd = $db->prepare($sql);
            $cmd->bindValue(':id', $id);
            return $cmd->execute();
        }
        catch(PDOException $e){
            $error_message = $e->getMessage();
            echo "<p>Lỗi từ chối hồ sơ: $error_message</p>";
            exit();
        }
    }

    public function xacnhandongky($ky_id, $phuongthuc = "VIETQR", $phi_phat = 0){
        $db = DATABASE::connect();
        try{
            $sql_tgid = "SELECT tg.id as tragop_id, tg.trangthai 
                         FROM tragop_ky k 
                         INNER JOIN tragop tg ON k.tragop_id = tg.id 
                         WHERE k.id = :kid";
            $cmd_tgid = $db->prepare($sql_tgid);
            $cmd_tgid->bindValue(':kid', $ky_id);
            $cmd_tgid->execute();
            $row = $cmd_tgid->fetch(PDO::FETCH_ASSOC);
            if(!$row || $row["trangthai"] != 1){
                return false;
            }
            $tragop_id = $row["tragop_id"] ?? 0;

            $sql = "UPDATE tragop_ky SET trangthai = 1, ngay_thanhtoan = NOW() WHERE id = :kid";
            $cmd = $db->prepare($sql);
            $cmd->bindValue(':kid', $ky_id);
            $cmd->execute();

            if($tragop_id > 0){
                $sql_check = "SELECT COUNT(*) as chua_dong FROM tragop_ky WHERE tragop_id = :tgid AND trangthai = 0";
                $cmd_check = $db->prepare($sql_check);
                $cmd_check->bindValue(':tgid', $tragop_id);
                $cmd_check->execute();
                $res_check = $cmd_check->fetch(PDO::FETCH_ASSOC);
                if($res_check["chua_dong"] == 0){
                    $sql_hoantat = "UPDATE tragop SET trangthai = 2 WHERE id = :tgid";
                    $cmd_hoantat = $db->prepare($sql_hoantat);
                    $cmd_hoantat->bindValue(':tgid', $tragop_id);
                    $cmd_hoantat->execute();
                }

                require_once(__DIR__ . "/mail.php");
                MAILSERVICE::guiemailbienlaitragop($tragop_id, [$ky_id], $phuongthuc, $phi_phat);
            }
            return true;
        }
        catch(PDOException $e){
            $error_message = $e->getMessage();
            echo "<p>Lỗi cập nhật kỳ trả góp: $error_message</p>";
            exit();
        }
    }

    public function xacnhandongnhieuky($ky_ids_array, $phi_phat_total = 0, $phuongthuc = "VIETQR"){
        $db = DATABASE::connect();
        try{
            $tragop_id = 0;
            if(!empty($ky_ids_array)){
                $first_id = intval(reset($ky_ids_array));
                $sql_chk = "SELECT tg.id as tragop_id, tg.trangthai 
                            FROM tragop_ky k 
                            INNER JOIN tragop tg ON k.tragop_id = tg.id 
                            WHERE k.id = :kid";
                $cmd_chk = $db->prepare($sql_chk);
                $cmd_chk->bindValue(':kid', $first_id);
                $cmd_chk->execute();
                $r_chk = $cmd_chk->fetch(PDO::FETCH_ASSOC);
                if(!$r_chk || $r_chk["trangthai"] != 1){
                    return false;
                }
                $tragop_id = intval($r_chk["tragop_id"]);
            }

            foreach($ky_ids_array as $kid){
                $kid = intval($kid);
                if($kid <= 0) continue;
                $sql = "UPDATE tragop_ky SET trangthai = 1, ngay_thanhtoan = NOW() WHERE id = :kid";
                $cmd = $db->prepare($sql);
                $cmd->bindValue(':kid', $kid);
                $cmd->execute();
            }

            if($tragop_id > 0){
                $sql_check = "SELECT COUNT(*) as chua_dong FROM tragop_ky WHERE tragop_id = :tgid AND trangthai = 0";
                $cmd_check = $db->prepare($sql_check);
                $cmd_check->bindValue(':tgid', $tragop_id);
                $cmd_check->execute();
                $res_check = $cmd_check->fetch(PDO::FETCH_ASSOC);
                if($res_check["chua_dong"] == 0){
                    $sql_hoantat = "UPDATE tragop SET trangthai = 2 WHERE id = :tgid";
                    $cmd_hoantat = $db->prepare($sql_hoantat);
                    $cmd_hoantat->bindValue(':tgid', $tragop_id);
                    $cmd_hoantat->execute();
                }

                require_once(__DIR__ . "/mail.php");
                MAILSERVICE::guiemailbienlaitragop($tragop_id, $ky_ids_array, $phuongthuc, $phi_phat_total);
            }
            return true;
        }
        catch(PDOException $e){
            $error_message = $e->getMessage();
            echo "<p>Lỗi cập nhật nhiều kỳ trả góp: $error_message</p>";
            exit();
        }
    }

    public function guinhacno($tragop_id){
        $db = DATABASE::connect();
        try{
            $hoso = $this->laychitiet($tragop_id);
            if(!$hoso || $hoso["trangthai"] != 1){
                return 0;
            }

            $sql_check_unpaid = "SELECT COUNT(*) as unpaid FROM tragop_ky WHERE tragop_id = :tgid AND trangthai = 0";
            $cmd_unpaid = $db->prepare($sql_check_unpaid);
            $cmd_unpaid->bindValue(':tgid', $tragop_id);
            $cmd_unpaid->execute();
            $unpaid_res = $cmd_unpaid->fetch(PDO::FETCH_ASSOC);
            if(intval($unpaid_res["unpaid"] ?? 0) <= 0){
                return 0;
            }

            $lan_moi = $hoso["so_lan_nhac"] + 1;
            $sql = "UPDATE tragop SET so_lan_nhac = :lan WHERE id = :id";
            $cmd = $db->prepare($sql);
            $cmd->bindValue(':lan', $lan_moi);
            $cmd->bindValue(':id', $tragop_id);
            $cmd->execute();

            if($lan_moi >= 3){
                $sql_bl = "UPDATE nguoidung SET is_blacklist = 1 WHERE id = :khid";
                $cmd_bl = $db->prepare($sql_bl);
                $cmd_bl->bindValue(':khid', $hoso["khachhang_id"]);
                $cmd_bl->execute();

                $sql_tg = "UPDATE tragop SET trangthai = 4 WHERE id = :tgid";
                $cmd_tg = $db->prepare($sql_tg);
                $cmd_tg->bindValue(':tgid', $tragop_id);
                $cmd_tg->execute();
            }

            return $lan_moi;
        }
        catch(PDOException $e){
            $error_message = $e->getMessage();
            echo "<p>Lỗi gửi nhắc nợ: $error_message</p>";
            exit();
        }
    }

    public function goblacklist($khachhang_id){
        $db = DATABASE::connect();
        try{
            $sql = "UPDATE nguoidung SET is_blacklist = 0 WHERE id = :khid";
            $cmd = $db->prepare($sql);
            $cmd->bindValue(':khid', $khachhang_id);
            $cmd->execute();
            return true;
        }
        catch(PDOException $e){
            $error_message = $e->getMessage();
            echo "<p>Lỗi gỡ blacklist: $error_message</p>";
            exit();
        }
    }

    public function kiemtrablacklist($khachhang_id, $cccd = ""){
        $db = DATABASE::connect();
        try{
            $sql = "SELECT id, is_blacklist FROM nguoidung WHERE id = :khid";
            $cmd = $db->prepare($sql);
            $cmd->bindValue(':khid', $khachhang_id);
            $cmd->execute();
            $user = $cmd->fetch(PDO::FETCH_ASSOC);
            if($user && $user["is_blacklist"] == 1) return true;

            if(!empty($cccd)){
                $sql_cccd = "SELECT tg.id FROM tragop tg 
                             INNER JOIN nguoidung nd ON tg.khachhang_id = nd.id 
                             WHERE tg.cccd = :cccd AND (nd.is_blacklist = 1 OR tg.trangthai = 4) LIMIT 1";
                $cmd_cccd = $db->prepare($sql_cccd);
                $cmd_cccd->bindValue(':cccd', $cccd);
                $cmd_cccd->execute();
                if($cmd_cccd->rowCount() > 0) return true;
            }
            return false;
        }
        catch(PDOException $e){
            $error_message = $e->getMessage();
            echo "<p>Lỗi kiểm tra blacklist: $error_message</p>";
            exit();
        }
    }

    public function xoahosotragop($id){
        $db = DATABASE::connect();
        try{
            $sql_ky = "DELETE FROM tragop_ky WHERE tragop_id = :id";
            $cmd_ky = $db->prepare($sql_ky);
            $cmd_ky->bindValue(':id', $id);
            $cmd_ky->execute();

            $sql = "DELETE FROM tragop WHERE id = :id";
            $cmd = $db->prepare($sql);
            $cmd->bindValue(':id', $id);
            $cmd->execute();
            return true;
        }
        catch(PDOException $e){
            $error_message = $e->getMessage();
            echo "<p>Lỗi xóa hồ sơ trả góp: $error_message</p>";
            exit();
        }
    }
}
?>