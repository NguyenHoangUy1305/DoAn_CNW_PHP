<?php
class APICONFIG{
    public static $GOOGLE_CLIENT_ID = "378598240712-hkvbrl46viokfm6stjg46a4qo35dmbs5.apps.googleusercontent.com";
    public static $GOOGLE_CLIENT_SECRET = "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";
    public static $GOOGLE_REDIRECT_URI = "http://localhost/DoAnCongNgheWeb/public/index.php?action=google_callback";

    public static $SMTP_HOST = "smtp.gmail.com";
    public static $SMTP_PORT = 465;
    public static $SMTP_USER = "13hoanguy@gmail.com";
    public static $SMTP_PASS = "appjbwujqfzbzlol";
    public static $SMTP_FROM_NAME = "UI Store Vietnam";

    public static function hasGoogleApi(){
        return (!empty(self::$GOOGLE_CLIENT_ID) && strpos(self::$GOOGLE_CLIENT_ID, "YOUR_GOOGLE_CLIENT_ID") === false);
    }

    public static function hasSmtpApi(){
        return (!empty(self::$SMTP_USER) && !empty(self::$SMTP_PASS));
    }
}
?>