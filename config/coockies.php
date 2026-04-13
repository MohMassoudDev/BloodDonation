
<?php

$cookie_lang = "Lang";
$cookie_value = "en";
setcookie($cookie_lang, $cookie_value, time() + (86400 * 30), "/"); // 86400 = 1 day

if(count($_COOKIE) > 0) {
    //echo "Cookies are enabled.";
} else {
   // echo "Cookies are disabled.";
}

?>