<?php
class CAPTCHA{
    public static function taoma(){
        if(session_status() == PHP_SESSION_NONE){
            session_start();
        }
        $chars = "23456789ABCDEFGHJKLMNPQRSTUVWXYZ";
        $code = "";
        for($i = 0; $i < 5; $i++){
            $code .= $chars[rand(0, strlen($chars) - 1)];
        }
        $_SESSION['captcha_code'] = strtolower($code);
        return $code;
    }

    public static function xuatHinhAnh(){
        if(session_status() == PHP_SESSION_NONE){
            session_start();
        }
        $code = self::taoma();

        $width = 130;
        $height = 42;
        $image = imagecreatetruecolor($width, $height);

        $bg = imagecolorallocate($image, 241, 245, 249);
        $text_color = imagecolorallocate($image, 15, 23, 42);
        $line_color = imagecolorallocate($image, 203, 213, 225);
        $accent_color = imagecolorallocate($image, 0, 111, 255);

        imagefilledrectangle($image, 0, 0, $width, $height, $bg);

        for($i = 0; $i < 4; $i++){
            imageline($image, rand(0, $width), rand(0, $height), rand(0, $width), rand(0, $height), $line_color);
        }

        for($i = 0; $i < 50; $i++){
            imagesetpixel($image, rand(0, $width), rand(0, $height), $accent_color);
        }

        $font_size = 5;
        $x = 18;
        for($i = 0; $i < strlen($code); $i++){
            $y = rand(10, 14);
            $char_color = ($i % 2 == 0) ? $text_color : $accent_color;
            imagechar($image, $font_size, $x, $y, $code[$i], $char_color);
            $x += 20;
        }

        header("Content-Type: image/png");
        header("Cache-Control: no-cache, no-store, must-revalidate");
        imagepng($image);
        imagedestroy($image);
        exit();
    }

    public static function kiemtra($nhap){
        if(session_status() == PHP_SESSION_NONE){
            session_start();
        }
        if(!isset($_SESSION['captcha_code'])) return false;
        $dung = (strtolower(trim($nhap)) === strtolower(trim($_SESSION['captcha_code'])));
        unset($_SESSION['captcha_code']);
        return $dung;
    }
}
?>