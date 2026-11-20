<?php
require_once("api_config.php");

class GOOGLE_OAUTH{
    public static function layurldangnhap(){
        if(!APICONFIG::hasGoogleApi()){
            return "index.php?action=dangnhap_google_test";
        }
        $params = array(
            "response_type" => "code",
            "client_id" => APICONFIG::$GOOGLE_CLIENT_ID,
            "redirect_uri" => APICONFIG::$GOOGLE_REDIRECT_URI,
            "scope" => "openid email profile",
            "access_type" => "online",
            "prompt" => "select_account"
        );
        return "https://accounts.google.com/o/oauth2/v2/auth?" . http_build_query($params);
    }

    public static function laythongtinnguoidung($code){
        $token_url = "https://oauth2.googleapis.com/token";
        $post_fields = array(
            "code" => $code,
            "client_id" => APICONFIG::$GOOGLE_CLIENT_ID,
            "client_secret" => APICONFIG::$GOOGLE_CLIENT_SECRET,
            "redirect_uri" => APICONFIG::$GOOGLE_REDIRECT_URI,
            "grant_type" => "authorization_code"
        );

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $token_url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($post_fields));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_TIMEOUT, 15);
        $response = curl_exec($ch);
        curl_close($ch);

        if(!$response) return false;
        $token_data = json_decode($response, true);
        if(!isset($token_data["access_token"])) return false;

        $access_token = $token_data["access_token"];
        $user_url = "https://www.googleapis.com/oauth2/v2/userinfo";

        $ch_user = curl_init();
        curl_setopt($ch_user, CURLOPT_URL, $user_url);
        curl_setopt($ch_user, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch_user, CURLOPT_HTTPHEADER, array("Authorization: Bearer " . $access_token));
        curl_setopt($ch_user, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch_user, CURLOPT_TIMEOUT, 15);
        $user_response = curl_exec($ch_user);
        curl_close($ch_user);

        if(!$user_response) return false;
        return json_decode($user_response, true);
    }
}
?>