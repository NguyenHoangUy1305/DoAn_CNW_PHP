<?php
require_once("api_config.php");

class MAILSERVICE{
    public static function guiquasmtp($to, $subject, $htmlMessage){
        if(!APICONFIG::hasSmtpApi()) return false;

        $host = APICONFIG::$SMTP_HOST;
        $port = APICONFIG::$SMTP_PORT;
        $user = APICONFIG::$SMTP_USER;
        $pass = APICONFIG::$SMTP_PASS;
        $fromName = APICONFIG::$SMTP_FROM_NAME;

        $socket = @stream_socket_client("ssl://{$host}:{$port}", $errno, $errstr, 10);
        if(!$socket) return false;

        $res = fgets($socket, 512);

        fputs($socket, "EHLO " . ($_SERVER['SERVER_NAME'] ?? 'localhost') . "\r\n");
        while($line = fgets($socket, 512)){
            if(substr($line, 3, 1) == " ") break;
        }

        fputs($socket, "AUTH LOGIN\r\n");
        fgets($socket, 512);
        fputs($socket, base64_encode($user) . "\r\n");
        fgets($socket, 512);
        fputs($socket, base64_encode($pass) . "\r\n");
        $auth_res = fgets($socket, 512);
        if(substr($auth_res, 0, 3) != "235"){
            fclose($socket);
            return false;
        }

        fputs($socket, "MAIL FROM: <{$user}>\r\n");
        fgets($socket, 512);
        fputs($socket, "RCPT TO: <{$to}>\r\n");
        fgets($socket, 512);

        if(!empty($user) && strtolower($to) !== strtolower($user)){
            fputs($socket, "RCPT TO: <{$user}>\r\n");
            fgets($socket, 512);
        }

        fputs($socket, "DATA\r\n");
        fgets($socket, 512);

        $headers = "MIME-Version: 1.0\r\n";
        $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
        $headers .= "From: =?UTF-8?B?" . base64_encode($fromName) . "?= <{$user}>\r\n";
        $headers .= "Reply-To: <{$user}>\r\n";
        $headers .= "To: <{$to}>\r\n";
        $headers .= "Subject: =?UTF-8?B?" . base64_encode($subject) . "?=\r\n";
        $headers .= "Date: " . date("r") . "\r\n";
        $headers .= "Message-ID: <" . time() . "." . md5(uniqid($to, true)) . "@gmail.com>\r\n";
        $headers .= "X-Mailer: UI-Store-ECommerce/1.0\r\n";

        fputs($socket, $headers . "\r\n" . $htmlMessage . "\r\n.\r\n");
        fgets($socket, 512);
        fputs($socket, "QUIT\r\n");
        fclose($socket);
        return true;
    }

    public static function guiemaildangky($email, $hoten){
        $tieude = "Chào mừng bạn đến với UI Store Vietnam";
        $noidung = "<html><body style='font-family: Arial, sans-serif; color: #0f172a;'>";
        $noidung .= "<div style='max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #e2e8f0; border-radius: 8px;'>";
        $noidung .= "<h2 style='color: #006fff;'>Xin chào và chào mừng bạn đến với UI Store!</h2>";
        $noidung .= "<p>Xin chào <strong>" . htmlspecialchars($hoten) . "</strong>,</p>";
        $noidung .= "<p>Tài khoản của bạn đã được kết nối thành công tại hệ thống <strong>UI Store Vietnam</strong>.</p>";
        $noidung .= "<p>Email đăng nhập: <strong>" . htmlspecialchars($email) . "</strong></p>";
        $noidung .= "<p>Bạn có thể đăng nhập ngay để theo dõi tiến độ đơn hàng và thông tin bảo hành thiết bị.</p>";
        $noidung .= "<hr style='border: none; border-top: 1px solid #e2e8f0;'>";
        $noidung .= "<p style='font-size: 12px; color: #64748b;'>UI Store - Nhà phân phối thiết bị mạng Ubiquiti UniFi chính hãng.</p>";
        $noidung .= "</div></body></html>";

        self::guiquasmtp($email, $tieude, $noidung);

        $headers = "MIME-Version: 1.0\r\n";
        $headers .= "Content-type: text/html; charset=UTF-8\r\n";
        $headers .= "From: UI Store <no-reply@ui.com>\r\n";
        @mail($email, $tieude, $noidung, $headers);

        $fileLuu = dirname(__DIR__) . "/data/emails/dangky_" . preg_replace('/[^a-zA-Z0-9]/', '_', $email) . ".html";
        file_put_contents($fileLuu, $noidung);
        return true;
    }

    public static function guiemaildonhang($email, $hoten, $donhang_id, $tongtien, $dsbaohanh, $phuongthuctt){
        $tieude = "Xác nhận đơn hàng #DH" . str_pad($donhang_id, 6, "0", STR_PAD_LEFT) . " và Kích hoạt bảo hành điện tử";
        $noidung = "<html><body style='font-family: Arial, sans-serif; color: #0f172a;'>";
        $noidung .= "<div style='max-width: 650px; margin: 0 auto; padding: 20px; border: 1px solid #e2e8f0; border-radius: 8px;'>";
        $noidung .= "<h2 style='color: #006fff;'>Xác nhận đơn hàng #DH" . str_pad($donhang_id, 6, "0", STR_PAD_LEFT) . "</h2>";
        $noidung .= "<p>Cảm ơn quý khách <strong>" . htmlspecialchars($hoten) . "</strong> đã tin tưởng mua sắm thiết bị tại <strong>UI Store</strong>.</p>";
        $noidung .= "<p>Tổng giá trị đơn hàng: <strong style='color: #dc2626; font-size: 18px;'>" . number_format($tongtien) . " đ</strong></p>";
        $noidung .= "<p>Hình thức thanh toán: <strong>" . htmlspecialchars($phuongthuctt) . "</strong></p>";
        $noidung .= "<h3 style='color: #16a34a; margin-top: 25px;'>Danh sách Serial bảo hành chính hãng 24 tháng:</h3>";
        $noidung .= "<table style='width: 100%; border-collapse: collapse; margin-top: 10px;'>";
        $noidung .= "<tr style='background: #f1f5f9;'><th style='padding: 8px; border: 1px solid #cbd5e1; text-align: left;'>Thiết bị</th><th style='padding: 8px; border: 1px solid #cbd5e1;'>Mã Serial</th><th style='padding: 8px; border: 1px solid #cbd5e1;'>Hạn bảo hành</th></tr>";
        
        if(!empty($dsbaohanh)){
            foreach($dsbaohanh as $bh){
                $noidung .= "<tr>";
                $noidung .= "<td style='padding: 8px; border: 1px solid #cbd5e1;'>" . htmlspecialchars($bh["tenmathang"]) . "</td>";
                $noidung .= "<td style='padding: 8px; border: 1px solid #cbd5e1; text-align: center; font-family: monospace; font-weight: bold;'>" . htmlspecialchars($bh["maserial"]) . "</td>";
                $noidung .= "<td style='padding: 8px; border: 1px solid #cbd5e1; text-align: center; color: #006fff;'>" . date("d/m/Y", strtotime($bh["ngayhethan"])) . "</td>";
                $noidung .= "</tr>";
            }
        }
        $noidung .= "</table>";
        $noidung .= "<p style='margin-top: 20px;'>Quý khách có thể tra cứu bảo hành bất kỳ lúc nào tại: <a href='http://localhost/DoAnCongNgheWeb/public/index.php?action=baohanh'>Tra cứu bảo hành UI Store</a></p>";
        $noidung .= "<hr style='border: none; border-top: 1px solid #e2e8f0; margin-top: 30px;'>";
        $noidung .= "<p style='font-size: 12px; color: #64748b;'>UI Store Vietnam - Hotline hỗ trợ kỹ thuật 24/7: 1900-UI-UNIFI</p>";
        $noidung .= "</div></body></html>";

        self::guiquasmtp($email, $tieude, $noidung);

        $headers = "MIME-Version: 1.0\r\n";
        $headers .= "Content-type: text/html; charset=UTF-8\r\n";
        $headers .= "From: UI Store <no-reply@ui.com>\r\n";
        @mail($email, $tieude, $noidung, $headers);

        $fileLuu = dirname(__DIR__) . "/data/emails/donhang_" . $donhang_id . ".html";
        file_put_contents($fileLuu, $noidung);
        return true;
    }

    public static function guiemailotp($email, $hoten, $otp){
        $tieude = "Mã xác thực 2 bước (OTP 2FA) - UI Store";
        $noidung = "<html><body style='font-family: Arial, sans-serif; color: #0f172a;'>";
        $noidung .= "<div style='max-width: 500px; margin: 0 auto; padding: 25px; border: 1px solid #e2e8f0; border-radius: 8px; text-align: center;'>";
        $noidung .= "<h2 style='color: #006fff;'>Xác thực đăng nhập 2 bước</h2>";
        $noidung .= "<p>Xin chào <strong>" . htmlspecialchars($hoten) . "</strong>,</p>";
        $noidung .= "<p>Mã OTP xác thực cấp 2 để đăng nhập vào tài khoản UI Store của bạn là:</p>";
        $noidung .= "<div style='display: inline-block; padding: 12px 28px; background: #f1f5f9; border-radius: 6px; font-size: 28px; font-weight: bold; letter-spacing: 5px; color: #0f172a; margin: 15px 0;'>" . $otp . "</div>";
        $noidung .= "<p style='color: #dc2626; font-size: 13px;'>Mã có hiệu lực trong 5 phút. Tuyệt đối không chia sẻ mã này cho bất kỳ ai.</p>";
        $noidung .= "<hr style='border: none; border-top: 1px solid #e2e8f0; margin-top: 25px;'>";
        $noidung .= "<p style='font-size: 12px; color: #64748b;'>Bảo mật tài khoản UI Store & Google</p>";
        $noidung .= "</div></body></html>";

        self::guiquasmtp($email, $tieude, $noidung);

        $headers = "MIME-Version: 1.0\r\n";
        $headers .= "Content-type: text/html; charset=UTF-8\r\n";
        $headers .= "From: UI Store Security <security@ui.com>\r\n";
        @mail($email, $tieude, $noidung, $headers);

        $fileLuu = dirname(__DIR__) . "/data/emails/otp_" . preg_replace('/[^a-zA-Z0-9]/', '_', $email) . ".html";
        file_put_contents($fileLuu, $noidung);
        return true;
    }

    public static function guiemailcapnhatdonhang($donhang_id, $new_status, $mavandon = "", $shipper_ten = "", $shipper_sdt = "", $lydohuy = ""){
        require_once(__DIR__ . "/database.php");
        $db = DATABASE::connect();
        try{
            $sql = "SELECT d.*, n.email, n.hoten, n.sodienthoai as kh_sdt, dc.diachi 
                    FROM donhang d 
                    LEFT JOIN nguoidung n ON d.nguoidung_id = n.id 
                    LEFT JOIN diachi dc ON d.diachi_id = dc.id 
                    WHERE d.id = :id";
            $cmd = $db->prepare($sql);
            $cmd->bindValue(':id', $donhang_id);
            $cmd->execute();
            $order = $cmd->fetch();
            if(!$order || empty($order["email"])){
                return false;
            }

            $email = $order["email"];
            $hoten = $order["hoten"] ?: "Quý khách hàng";
            $tongtien = $order["tongtien"];
            $phuongthuctt = $order["phuongthuctt"] ?: "COD";
            $diachi_full = !empty($order["diachi"]) ? $order["diachi"] : "Địa chỉ đã đăng ký trên hệ thống";
            $mavandon = $mavandon ?: ($order["mavandon"] ?: ("UI-EXP-" . str_pad($donhang_id, 6, "0", STR_PAD_LEFT)));
            $shipper_ten = $shipper_ten ?: ($order["shipper_ten"] ?: "Nguyễn Văn Giao (UI Express)");
            $shipper_sdt = $shipper_sdt ?: ($order["shipper_sdt"] ?: "0988112233");
            $dh_code = "DH" . str_pad($donhang_id, 6, "0", STR_PAD_LEFT);

            $items_cmd = $db->prepare("SELECT ct.*, m.tenmathang FROM donhangct ct LEFT JOIN mathang m ON ct.mathang_id = m.id WHERE ct.donhang_id = :id");
            $items_cmd->bindValue(':id', $donhang_id);
            $items_cmd->execute();
            $items = $items_cmd->fetchAll();

            $tieude = "";
            $status_title = "";
            $status_color = "#006fff";
            $badge_text = "";
            $status_desc = "";

            switch(intval($new_status)){
                case 1:
                    $tieude = "[UI Store] Đơn hàng #" . $dh_code . " đã xác nhận và đang đóng gói kiểm định";
                    $status_title = "Đơn hàng đang đóng gói kiểm định chất lượng";
                    $status_color = "#0284c7";
                    $badge_text = "ĐANG ĐÓNG GÓI";
                    $status_desc = "Kho tổng UI Store (Tân Bình, TP.HCM) đang hoàn tất kiểm định chất lượng, dán tem bảo hành 24 tháng chính hãng và niêm phong kiện hàng để sẵn sàng bàn giao cho đối tác vận chuyển hỏa tốc.";
                    break;
                case 2:
                    $tieude = "[UI Store] Đơn hàng #" . $dh_code . " đang trên đường giao đến bạn - Shipper: " . $shipper_ten;
                    $status_title = "Kiện hàng đang giao hỏa tốc đến bạn";
                    $status_color = "#f59e0b";
                    $badge_text = "ĐANG VẬN CHUYỂN";
                    $status_desc = "Kiện hàng đã được bàn giao cho đối tác giao vận hỏa tốc UI Express. Shipper đang trên tuyến đường di chuyển đến địa chỉ của bạn. Quý khách vui lòng để ý điện thoại để nhận hàng.";
                    break;
                case 3:
                    $tieude = "[UI Store] Đơn hàng #" . $dh_code . " đã giao thành công - Kích hoạt bảo hành điện tử 24 tháng";
                    $status_title = "Giao hàng thành công & Hoàn tất nghiệm thu";
                    $status_color = "#16a34a";
                    $badge_text = "GIAO THÀNH CÔNG";
                    $status_desc = "Đơn hàng #" . $dh_code . " đã được giao đến bạn nguyên vẹn thành công. Toàn bộ thiết bị trong đơn hàng đã được tự động kích hoạt bảo hành điện tử chính hãng 24 tháng theo số Serial.";
                    break;
                case 4:
                    $tieude = "[UI Store] Thông báo hủy đơn hàng #" . $dh_code;
                    $status_title = "Đơn hàng đã được hủy thành công";
                    $status_color = "#dc2626";
                    $badge_text = "ĐÃ HỦY ĐƠN";
                    $status_desc = "Đơn hàng #" . $dh_code . " đã được hủy trên hệ thống. Lý do: " . ($lydohuy ?: ($order["lydohuy"] ?: "Khách hàng yêu cầu hủy đơn")) . ". Toàn bộ số lượng tồn kho của thiết bị đã được tự động hoàn trả lại hệ thống.";
                    break;
                default:
                    $tieude = "[UI Store] Cập nhật tiến độ đơn hàng #" . $dh_code;
                    $status_title = "Cập nhật tiến trình đơn hàng";
                    $status_color = "#475569";
                    $badge_text = "TIẾP NHẬN";
                    $status_desc = "Đơn hàng #" . $dh_code . " vừa được cập nhật trên hệ thống quản lý.";
                    break;
            }

            $bh_list = [];
            if(intval($new_status) == 3){
                $bh_cmd = $db->prepare("SELECT b.*, m.tenmathang FROM baohanh b LEFT JOIN mathang m ON b.mathang_id = m.id WHERE b.donhang_id = :id");
                $bh_cmd->bindValue(':id', $donhang_id);
                $bh_cmd->execute();
                $bh_list = $bh_cmd->fetchAll();
            }

            $noidung = "<html><body style='font-family: Arial, Helvetica, sans-serif; color: #0f172a; background-color: #f8fafc; margin: 0; padding: 20px 0;'>";
            $noidung .= "<div style='max-width: 650px; margin: 0 auto; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px; overflow: hidden;'>";
            
            $noidung .= "<div style='background: #0f172a; padding: 22px 28px;'>";
            $noidung .= "<table style='width: 100%; border-collapse: collapse;'><tr>";
            $noidung .= "<td><h1 style='color: #ffffff; margin: 0; font-size: 22px; font-weight: 800; letter-spacing: -0.03em;'>UI <span style='color: #006fff;'>STORE</span></h1></td>";
            $noidung .= "<td style='text-align: right; color: #94a3b8; font-size: 13px;'>Hệ sinh thái mạng doanh nghiệp</td>";
            $noidung .= "</tr></table>";
            $noidung .= "</div>";

            $noidung .= "<div style='padding: 28px;'>";
            $noidung .= "<div style='display: inline-block; padding: 4px 12px; border-radius: 9999px; background: " . $status_color . "15; color: " . $status_color . "; font-size: 12px; font-weight: 700; margin-bottom: 12px; text-transform: uppercase; border: 1px solid " . $status_color . "30;'>" . $badge_text . "</div>";
            $noidung .= "<h2 style='color: #0f172a; margin: 0 0 12px 0; font-size: 20px; font-weight: 700;'>" . $status_title . "</h2>";
            $noidung .= "<p style='font-size: 14px; line-height: 1.6; color: #334155; margin-bottom: 20px;'>" . $status_desc . "</p>";

            $noidung .= "<div style='background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 18px; margin-bottom: 24px;'>";
            $noidung .= "<table style='width: 100%; border-collapse: collapse; font-size: 14px;'>";
            $noidung .= "<tr><td style='padding: 6px 0; color: #64748b; width: 140px;'>Mã đơn hàng:</td><td style='padding: 6px 0; font-weight: 700; color: #0f172a;'>#" . $dh_code . "</td></tr>";
            $noidung .= "<tr><td style='padding: 6px 0; color: #64748b;'>Mã vận đơn:</td><td style='padding: 6px 0; font-family: monospace; font-weight: 700; color: #006fff;'>" . htmlspecialchars($mavandon) . "</td></tr>";
            
            if(intval($new_status) == 2 || intval($new_status) == 3){
                $noidung .= "<tr><td style='padding: 6px 0; color: #64748b;'>Shipper giao hàng:</td><td style='padding: 6px 0; font-weight: 600; color: #0f172a;'>" . htmlspecialchars($shipper_ten) . "</td></tr>";
                $noidung .= "<tr><td style='padding: 6px 0; color: #64748b;'>Điện thoại Shipper:</td><td style='padding: 6px 0; font-weight: 700; color: #16a34a;'><a href='tel:" . htmlspecialchars($shipper_sdt) . "' style='color: #16a34a; text-decoration: none;'>" . htmlspecialchars($shipper_sdt) . "</a></td></tr>";
            }
            
            $noidung .= "<tr><td style='padding: 6px 0; color: #64748b;'>Địa chỉ nhận hàng:</td><td style='padding: 6px 0; color: #0f172a;'>" . htmlspecialchars($diachi_full) . "</td></tr>";
            $noidung .= "<tr><td style='padding: 6px 0; color: #64748b;'>Tổng tiền thanh toán:</td><td style='padding: 6px 0; font-weight: 800; color: #dc2626; font-size: 16px;'>" . number_format($tongtien) . " đ (" . htmlspecialchars($phuongthuctt) . ")</td></tr>";
            $noidung .= "</table>";
            $noidung .= "</div>";

            if(!empty($items)){
                $noidung .= "<h3 style='font-size: 15px; font-weight: 700; color: #0f172a; margin: 0 0 10px 0;'>Chi tiết thiết bị trong kiện hàng:</h3>";
                $noidung .= "<table style='width: 100%; border-collapse: collapse; font-size: 13px; margin-bottom: 24px;'>";
                $noidung .= "<tr style='background: #f1f5f9; color: #475569;'><th style='padding: 10px; text-align: left; border: 1px solid #e2e8f0;'>Sản phẩm</th><th style='padding: 10px; text-align: center; border: 1px solid #e2e8f0; width: 60px;'>SL</th><th style='padding: 10px; text-align: right; border: 1px solid #e2e8f0; width: 110px;'>Đơn giá</th><th style='padding: 10px; text-align: right; border: 1px solid #e2e8f0; width: 120px;'>Thành tiền</th></tr>";
                foreach($items as $it){
                    $noidung .= "<tr>";
                    $noidung .= "<td style='padding: 10px; border: 1px solid #e2e8f0; font-weight: 600; color: #1e293b;'>" . htmlspecialchars($it["tenmathang"]) . "</td>";
                    $noidung .= "<td style='padding: 10px; border: 1px solid #e2e8f0; text-align: center;'>" . $it["soluong"] . "</td>";
                    $noidung .= "<td style='padding: 10px; border: 1px solid #e2e8f0; text-align: right;'>" . number_format($it["dongia"]) . " đ</td>";
                    $noidung .= "<td style='padding: 10px; border: 1px solid #e2e8f0; text-align: right; font-weight: 600; color: #0f172a;'>" . number_format($it["thanhtien"]) . " đ</td>";
                    $noidung .= "</tr>";
                }
                $noidung .= "</table>";
            }

            if(!empty($bh_list)){
                $noidung .= "<div style='background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 8px; padding: 18px; margin-bottom: 24px;'>";
                $noidung .= "<h3 style='color: #16a34a; font-size: 15px; font-weight: 700; margin: 0 0 10px 0;'>Danh sách Serial kích hoạt bảo hành điện tử chính hãng 24 tháng:</h3>";
                $noidung .= "<table style='width: 100%; border-collapse: collapse; font-size: 13px;'>";
                $noidung .= "<tr style='background: #dcfce7; color: #15803d;'><th style='padding: 8px; border: 1px solid #bbf7d0; text-align: left;'>Thiết bị</th><th style='padding: 8px; border: 1px solid #bbf7d0; text-align: center;'>Mã Serial</th><th style='padding: 8px; border: 1px solid #bbf7d0; text-align: center;'>Hạn bảo hành</th></tr>";
                foreach($bh_list as $bh){
                    $noidung .= "<tr>";
                    $noidung .= "<td style='padding: 8px; border: 1px solid #bbf7d0; color: #166534; font-weight: 600;'>" . htmlspecialchars($bh["tenmathang"]) . "</td>";
                    $noidung .= "<td style='padding: 8px; border: 1px solid #bbf7d0; text-align: center; font-family: monospace; font-weight: 700; color: #0f172a;'>" . htmlspecialchars($bh["maserial"]) . "</td>";
                    $noidung .= "<td style='padding: 8px; border: 1px solid #bbf7d0; text-align: center; font-weight: 700; color: #006fff;'>" . date("d/m/Y", strtotime($bh["ngayhethan"])) . "</td>";
                    $noidung .= "</tr>";
                }
                $noidung .= "</table>";
                $noidung .= "</div>";
            }

            $noidung .= "<div style='text-align: center; margin-top: 25px; margin-bottom: 10px;'>";
            $noidung .= "<a href='http://localhost/DoAnCongNgheWeb/public/index.php?action=thongtin&dhid=" . $donhang_id . "' style='display: inline-block; background: #006fff; color: #ffffff; text-decoration: none; padding: 12px 28px; border-radius: 9999px; font-weight: 700; font-size: 14px;'>Theo dõi lộ trình giao hàng trực tuyến</a>";
            $noidung .= "</div>";

            $noidung .= "</div>";
            $noidung .= "<div style='background: #f1f5f9; padding: 18px 28px; font-size: 12px; color: #64748b; border-top: 1px solid #e2e8f0; text-align: center;'>";
            $noidung .= "<p style='margin: 0 0 4px 0;'><strong>UI Store Vietnam</strong> - Nhà phân phối chính hãng Ubiquiti UniFi, Cisco, MikroTik, Aruba, Ruijie.</p>";
            $noidung .= "<p style='margin: 0;'>Hotline hỗ trợ kỹ thuật: <strong>1900-UI-UNIFI (1900 8486)</strong> &bull; Email: support@ui.com</p>";
            $noidung .= "</div>";
            $noidung .= "</div></body></html>";

            self::guiquasmtp($email, $tieude, $noidung);

            $headers = "MIME-Version: 1.0\r\n";
            $headers .= "Content-type: text/html; charset=UTF-8\r\n";
            $headers .= "From: UI Store <no-reply@ui.com>\r\n";
            @mail($email, $tieude, $noidung, $headers);

            $fileLuu = dirname(__DIR__) . "/data/emails/capnhat_dh" . $donhang_id . "_st" . $new_status . ".html";
            file_put_contents($fileLuu, $noidung);
            return true;
        }
        catch(Exception $e){
            return false;
        }
    }

    public static function guiemailbienlaitragop($tragop_id, $ky_ids_dong, $phuongthuc = "VIETQR", $phi_phat = 0){
        require_once(__DIR__ . "/database.php");
        $db = DATABASE::connect();
        try{
            $sql = "SELECT tg.*, n.email, n.hoten, n.sodienthoai, d.tongtien as tongtien_donhang 
                    FROM tragop tg 
                    LEFT JOIN nguoidung n ON tg.khachhang_id = n.id 
                    LEFT JOIN donhang d ON tg.donhang_id = d.id 
                    WHERE tg.id = :tgid";
            $cmd = $db->prepare($sql);
            $cmd->bindValue(':tgid', $tragop_id);
            $cmd->execute();
            $hs = $cmd->fetch(PDO::FETCH_ASSOC);
            if(!$hs || empty($hs["email"])){
                return false;
            }

            $email = $hs["email"];
            $hoten = $hs["hoten"] ?: "Quý khách hàng";
            $donhang_id = $hs["donhang_id"];

            $ct_cmd = $db->prepare("SELECT ct.*, m.tenmathang FROM donhangct ct LEFT JOIN mathang m ON ct.mathang_id = m.id WHERE ct.donhang_id = :dhid");
            $ct_cmd->bindValue(':dhid', $donhang_id);
            $ct_cmd->execute();
            $items = $ct_cmd->fetchAll(PDO::FETCH_ASSOC);
            $ten_thietbi = !empty($items) ? $items[0]["tenmathang"] : "Thiết bị mạng UI Store";

            if(!is_array($ky_ids_dong)){
                $ky_ids_dong = [intval($ky_ids_dong)];
            }
            $ky_ids_dong = array_map('intval', $ky_ids_dong);

            $all_ky_cmd = $db->prepare("SELECT * FROM tragop_ky WHERE tragop_id = :tgid ORDER BY ky_thu ASC");
            $all_ky_cmd->bindValue(':tgid', $tragop_id);
            $all_ky_cmd->execute();
            $all_kys = $all_ky_cmd->fetchAll(PDO::FETCH_ASSOC);

            $tong_ky = count($all_kys);
            $soky_dadong = 0;
            $duno_conlai = 0;
            $sotien_kydong = 0;
            $ky_thu_str = [];
            $ky_tieptheo = null;

            foreach($all_kys as $k){
                if(in_array(intval($k["id"]), $ky_ids_dong)){
                    $sotien_kydong += floatval($k["sotien"]);
                    $ky_thu_str[] = "Kỳ " . $k["ky_thu"];
                }
                if($k["trangthai"] == 1){
                    $soky_dadong++;
                } else {
                    $duno_conlai += floatval($k["sotien"]);
                    if($ky_tieptheo === null && !in_array(intval($k["id"]), $ky_ids_dong)){
                        $ky_tieptheo = $k;
                    }
                }
            }

            $is_tattoan = ($duno_conlai <= 0 || $soky_dadong >= $tong_ky);
            $tong_thu = $sotien_kydong + floatval($phi_phat);
            $ky_display = implode(", ", $ky_thu_str);
            if(empty($ky_display)) $ky_display = "Kỳ trả góp";

            $pt_text = "Chuyển khoản VietQR (Napas247)";
            if(strtoupper($phuongthuc) == "VNPAY") $pt_text = "Cổng thanh toán điện tử VNPAY Sandbox";
            elseif(strtoupper($phuongthuc) == "TIENMAT") $pt_text = "Tiền mặt trực tiếp tại quầy giao dịch";

            $tieude = $is_tattoan 
                ? "[UI Store] Xác nhận TẤT TOÁN 100% hợp đồng trả góp #TG" . $tragop_id . " - Cấp chứng nhận Hạng A" 
                : "[UI Store] Biên lai xác nhận thanh toán " . $ky_display . " - Hợp đồng trả góp #TG" . $tragop_id;

            $status_color = $is_tattoan ? "#16a34a" : "#0284c7";
            $badge_text = $is_tattoan ? "TẤT TOÁN THÀNH CÔNG 100%" : "ĐÃ THANH TOÁN KỲ NỢ";

            $noidung = "<html><body style='font-family: Arial, Helvetica, sans-serif; color: #0f172a; background-color: #f8fafc; margin: 0; padding: 20px 0;'>";
            $noidung .= "<div style='max-width: 650px; margin: 0 auto; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px; overflow: hidden;'>";

            $noidung .= "<div style='background: #0f172a; padding: 22px 28px;'>";
            $noidung .= "<table style='width: 100%; border-collapse: collapse;'><tr>";
            $noidung .= "<td><h1 style='color: #ffffff; margin: 0; font-size: 22px; font-weight: 800; letter-spacing: -0.03em;'>UI <span style='color: #006fff;'>STORE</span></h1></td>";
            $noidung .= "<td style='text-align: right; color: #94a3b8; font-size: 13px;'>Hệ thống tài chính số 0% lãi suất</td>";
            $noidung .= "</tr></table>";
            $noidung .= "</div>";

            $noidung .= "<div style='padding: 28px;'>";
            $noidung .= "<div style='display: inline-block; padding: 4px 12px; border-radius: 9999px; background: " . $status_color . "15; color: " . $status_color . "; font-size: 12px; font-weight: 700; margin-bottom: 12px; text-transform: uppercase; border: 1px solid " . $status_color . "30;'>" . $badge_text . "</div>";
            $noidung .= "<h2 style='color: #0f172a; margin: 0 0 12px 0; font-size: 20px; font-weight: 700;'>" . ($is_tattoan ? "Chúc mừng quý khách đã tất toán 100% hợp đồng!" : "Biên lai thu tiền kỳ trả góp thiết bị mạng") . "</h2>";
            $noidung .= "<p style='font-size: 14px; line-height: 1.6; color: #334155; margin-bottom: 20px;'>UI Store xác nhận đã ghi nhận thanh toán thành công cho " . htmlspecialchars($ky_display) . " thuộc Hợp đồng trả góp <strong>#TG" . $tragop_id . "</strong> của quý khách <strong>" . htmlspecialchars($hoten) . "</strong>.</p>";

            $noidung .= "<div style='background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 18px; margin-bottom: 24px;'>";
            $noidung .= "<table style='width: 100%; border-collapse: collapse; font-size: 14px;'>";
            $noidung .= "<tr><td style='padding: 6px 0; color: #64748b; width: 170px;'>Mã hợp đồng trả góp:</td><td style='padding: 6px 0; font-weight: 700; color: #006fff;'>#TG" . $tragop_id . " (Đơn hàng #DH" . str_pad($donhang_id, 6, "0", STR_PAD_LEFT) . ")</td></tr>";
            $noidung .= "<tr><td style='padding: 6px 0; color: #64748b;'>Thiết bị hợp đồng:</td><td style='padding: 6px 0; font-weight: 600; color: #0f172a;'>" . htmlspecialchars($ten_thietbi) . "</td></tr>";
            $noidung .= "<tr><td style='padding: 6px 0; color: #64748b;'>Kỳ thanh toán:</td><td style='padding: 6px 0; font-weight: 700; color: #0f172a;'>" . htmlspecialchars($ky_display) . " (" . $tong_ky . " tháng 0% lãi suất)</td></tr>";
            $noidung .= "<tr><td style='padding: 6px 0; color: #64748b;'>Hình thức thanh toán:</td><td style='padding: 6px 0; color: #0f172a;'>" . htmlspecialchars($pt_text) . "</td></tr>";
            $noidung .= "<tr><td style='padding: 6px 0; color: #64748b;'>Tiền gốc kỳ đóng:</td><td style='padding: 6px 0; font-weight: 600; color: #0f172a;'>" . number_format($sotien_kydong) . " đ</td></tr>";
            if($phi_phat > 0){
                $noidung .= "<tr><td style='padding: 6px 0; color: #dc2626;'>Phí phạt chậm trả:</td><td style='padding: 6px 0; font-weight: 600; color: #dc2626;'>+" . number_format($phi_phat) . " đ</td></tr>";
            }
            $noidung .= "<tr><td style='padding: 8px 0; color: #0f172a; font-weight: 700; border-top: 1px dashed #cbd5e1;'>Tổng tiền đã thu:</td><td style='padding: 8px 0; font-weight: 800; color: #16a34a; font-size: 17px; border-top: 1px dashed #cbd5e1;'>" . number_format($tong_thu) . " đ</td></tr>";
            $noidung .= "<tr><td style='padding: 6px 0; color: #64748b;'>Thời gian ghi nhận:</td><td style='padding: 6px 0; color: #64748b; font-size: 13px;'>" . date("H:i:s d/m/Y") . "</td></tr>";
            $noidung .= "</table>";
            $noidung .= "</div>";

            if($is_tattoan){
                $noidung .= "<div style='background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 8px; padding: 20px; margin-bottom: 24px; text-align: center;'>";
                $noidung .= "<h3 style='color: #15803d; font-size: 16px; font-weight: 800; margin: 0 0 8px 0;'>CHỨNG NHẬN TẤT TOÁN HỢP ĐỒNG 100%</h3>";
                $noidung .= "<p style='color: #166534; font-size: 13px; margin: 0 0 10px 0;'>Quý khách đã hoàn tất nghĩa vụ thanh toán toàn bộ " . $tong_ky . " kỳ trả góp. Dư nợ hợp đồng hiện tại là <strong>0 đ</strong>.</p>";
                $noidung .= "<div style='display: inline-block; padding: 6px 16px; background: #dcfce7; border-radius: 9999px; font-weight: 700; color: #15803d; font-size: 13px;'>Khách hàng Uy tín Hạng A &bull; Khóa toàn bộ thông báo nhắc nợ</div>";
                $noidung .= "</div>";
            } else {
                $noidung .= "<div style='background: #eff6ff; border: 1px solid #bfdbfe; border-radius: 8px; padding: 18px; margin-bottom: 24px;'>";
                $noidung .= "<h4 style='color: #1e40af; font-size: 14px; font-weight: 700; margin: 0 0 8px 0;'>Tình trạng hợp đồng sau thanh toán:</h4>";
                $noidung .= "<p style='font-size: 13px; color: #1e3a8a; margin: 0 0 6px 0;'>Tiến độ: Đã thanh toán <strong>" . $soky_dadong . " / " . $tong_ky . " kỳ</strong>. Dư nợ còn lại: <strong style='color: #dc2626;'>" . number_format($duno_conlai) . " đ</strong>.</p>";
                if($ky_tieptheo !== null){
                    $ngay_denhan_str = !empty($ky_tieptheo["ngay_denhan"]) ? date("d/m/Y", strtotime($ky_tieptheo["ngay_denhan"])) : "Đang cập nhật";
                    $noidung .= "<p style='font-size: 13px; color: #1e3a8a; margin: 0;'>Kỳ tiếp theo: <strong>Kỳ " . $ky_tieptheo["ky_thu"] . "</strong> &bull; Số tiền: <strong>" . number_format($ky_tieptheo["sotien"]) . " đ</strong> &bull; Hạn đóng: <strong>" . $ngay_denhan_str . "</strong>.</p>";
                }
                $noidung .= "</div>";
            }

            $noidung .= "<div style='text-align: center; margin-top: 25px; margin-bottom: 10px;'>";
            $noidung .= "<a href='http://localhost/DoAnCongNgheWeb/public/index.php?action=tragop&id=" . $tragop_id . "' style='display: inline-block; background: #006fff; color: #ffffff; text-decoration: none; padding: 12px 28px; border-radius: 9999px; font-weight: 700; font-size: 14px;'>Tra cứu hồ sơ trả góp trực tuyến &rarr;</a>";
            $noidung .= "</div>";

            $noidung .= "</div>";
            $noidung .= "<div style='background: #f1f5f9; padding: 18px 28px; font-size: 12px; color: #64748b; border-top: 1px solid #e2e8f0; text-align: center;'>";
            $noidung .= "<p style='margin: 0 0 4px 0;'><strong>UI Store Vietnam</strong> - Dịch vụ tài chính số mua sắm thiết bị mạng trả góp 0% lãi suất.</p>";
            $noidung .= "<p style='margin: 0;'>Hotline hỗ trợ trả góp: <strong>1900-UI-UNIFI (1900 8486)</strong> &bull; Email: support@ui.com</p>";
            $noidung .= "</div>";
            $noidung .= "</div></body></html>";

            self::guiquasmtp($email, $tieude, $noidung);

            $headers = "MIME-Version: 1.0\r\n";
            $headers .= "Content-type: text/html; charset=UTF-8\r\n";
            $headers .= "From: UI Store <no-reply@ui.com>\r\n";
            @mail($email, $tieude, $noidung, $headers);

            $fileLuu = dirname(__DIR__) . "/data/emails/tragop_tg" . $tragop_id . "_ky" . preg_replace('/[^0-9]/', '_', $ky_display) . ".html";
            file_put_contents($fileLuu, $noidung);
            return true;
        }
        catch(Exception $e){
            return false;
        }
    }
}
?>