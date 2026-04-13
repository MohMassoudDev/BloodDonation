<?php

if(!function_exists("trans")) {
    function trans($key)
    {
       if ( $_COOKIE['language'] === 'ar' ){

           $lang = include ('lang/ar.php');
           echo "language is arabic";
           
       } else {

           $lang = include ('lang/en.php');
           echo "language is english";
       }
       return $lang[$key];
    }
}

if(!function_exists("setLang")) {
    function setLang($lang) {
        setcookie('language',$lang);
        return $lang;

    }
}

if(!function_exists("getLang")) {
    function getLang() {
        if (!isset($_COOKIE['language'])) {
            $app = require ('../config/app.php');
            setcookie('language',$app['defaultLang']);
        }
        return $_COOKIE['language'];
    }
}

?>