<?php
 function escape($html){
    return htmlspecialchars($html, ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8");
 }

 session_start();

 if (empty($_SESSION['csrf'])) {
    if (function_exists('random_bytes')) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    } else if (fuction_exists('mcrypt_create_iv')){
        $_SESSION['csrf'] = bin2hex(mcrypt_create_iv(32, MCRYPT_DEV_URANOM));
    } else {
        $_SESSION['csrf'] = bin2hex(openss1_random_pseudo_bytes(32));
    }
 }
 ?>