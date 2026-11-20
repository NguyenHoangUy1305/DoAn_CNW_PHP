<?php
class VNPAY{
    private static $vnp_TmnCode = "CGXZLS0Z";
    private static $vnp_HashSecret = "XNBCJFAKAZQSGTARRLGCHVZWCIOIGSHN";
    private static $vnp_Url = "https://sandbox.vnpayment.vn/paymentv2/vpcpay.html";
    private static $vnp_Returnurl = "http://localhost/DoAnCongNgheWeb/public/index.php?action=vnpay_return";

    public static function taourlthanhtoan($madonhang, $tongtien, $noidung){
        $vnp_TxnRef = $madonhang;
        $vnp_OrderInfo = $noidung;
        $vnp_OrderType = "billpayment";
        $vnp_Amount = $tongtien * 100;
        $vnp_Locale = "vn";
        $vnp_IpAddr = $_SERVER['REMOTE_ADDR'] ?? "127.0.0.1";
        
        $inputData = array(
            "vnp_Version" => "2.1.0",
            "vnp_TmnCode" => self::$vnp_TmnCode,
            "vnp_Amount" => $vnp_Amount,
            "vnp_Command" => "pay",
            "vnp_CreateDate" => date('YmdHis'),
            "vnp_CurrCode" => "VND",
            "vnp_IpAddr" => $vnp_IpAddr,
            "vnp_Locale" => $vnp_Locale,
            "vnp_OrderInfo" => $vnp_OrderInfo,
            "vnp_OrderType" => $vnp_OrderType,
            "vnp_ReturnUrl" => self::$vnp_Returnurl,
            "vnp_TxnRef" => $vnp_TxnRef
        );

        ksort($inputData);
        $query = "";
        $i = 0;
        $hashdata = "";
        foreach ($inputData as $key => $value) {
            if ($i == 1) {
                $hashdata .= '&' . urlencode($key) . "=" . urlencode($value);
            } else {
                $hashdata .= urlencode($key) . "=" . urlencode($value);
                $i = 1;
            }
            $query .= urlencode($key) . "=" . urlencode($value) . '&';
        }

        $vnp_Url = self::$vnp_Url . "?" . $query;
        $vnpSecureHash = hash_hmac('sha512', $hashdata, self::$vnp_HashSecret);
        $vnp_Url .= 'vnp_SecureHash=' . $vnpSecureHash;
        return $vnp_Url;
    }

    public static function taourlreturn($madonhang, $tongtien, $nganhang="NCB", $trangthai="00", $action="vnpay_return"){
        $vnp_Amount = $tongtien * 100;
        $inputData = array(
            "vnp_Amount" => $vnp_Amount,
            "vnp_BankCode" => $nganhang,
            "vnp_CardType" => "ATM",
            "vnp_OrderInfo" => "Thanh toan " . $madonhang,
            "vnp_PayDate" => date('YmdHis'),
            "vnp_ResponseCode" => $trangthai,
            "vnp_TmnCode" => self::$vnp_TmnCode,
            "vnp_TransactionNo" => "VNP" . rand(10000000, 99999999),
            "vnp_TransactionStatus" => $trangthai,
            "vnp_TxnRef" => $madonhang
        );

        ksort($inputData);
        $hashData = "";
        $i = 0;
        $query = "action=" . urlencode($action) . "&";
        foreach ($inputData as $key => $value) {
            if ($i == 1) {
                $hashData .= '&' . urlencode($key) . "=" . urlencode($value);
            } else {
                $hashData .= urlencode($key) . "=" . urlencode($value);
                $i = 1;
            }
            $query .= urlencode($key) . "=" . urlencode($value) . '&';
        }

        $vnpSecureHash = hash_hmac('sha512', $hashData, self::$vnp_HashSecret);
        $query .= 'vnp_SecureHash=' . $vnpSecureHash;
        return "index.php?" . $query;
    }

    public static function kiemtrachuky($params){
        if(!isset($params['vnp_SecureHash'])){
            return false;
        }
        $vnp_SecureHash = $params['vnp_SecureHash'];
        $inputData = array();
        foreach ($params as $key => $value) {
            if (substr($key, 0, 4) == "vnp_" && $key != "vnp_SecureHash" && $key != "vnp_SecureHashType") {
                $inputData[$key] = $value;
            }
        }
        ksort($inputData);
        $hashData = "";
        $i = 0;
        foreach ($inputData as $key => $value) {
            if ($i == 1) {
                $hashData = $hashData . '&' . urlencode($key) . "=" . urlencode($value);
            } else {
                $hashData = $hashData . urlencode($key) . "=" . urlencode($value);
                $i = 1;
            }
        }
        $secureHash = hash_hmac('sha512', $hashData, self::$vnp_HashSecret);
        return ($secureHash == $vnp_SecureHash);
    }
}
?>
