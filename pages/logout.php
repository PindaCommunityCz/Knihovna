<?php 

session_start();

// tohle odrstrani udaje z relace
$_SESSION = [];

// tohle odstrani session cookies
if(ini_get("session.use_cookies")) {

    $params = session_get_cookie_params();

    setcookie(
        session_name(),
        "",
        [
            "expires" => time() - 42000,
            "path" =>       $params["path"],
            "domain" =>     $params["domain"],
            "secure" =>     $params["secure"],
            "httponly" =>   $params["httponly"],
            "samesite" =>   $params["samesite"] ?? "Lax"
        ]
    );

}

// tohle zrusi relaci
session_destroy();

// tohle znovu presmeruje uzivatele na uvodni stranku
header("Location: ../index.php");
exit;

?>