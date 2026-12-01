<?php
session_start();

if( !isset($_SESSION["email_conn"]) && !isset($_SESSION["email_regist"] )){
    header('Location: /Mini_tchat/index.php');
    exit();
}

session_destroy();

header('Location: /Mini_tchat/index.php');
?>