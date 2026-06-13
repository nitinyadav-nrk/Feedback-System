<?php
session_start();
if(!empty($_SESSION['student'])){
    unset($_SESSION['student']);
    session_destroy();
    header('location: login.php');
}
unset($_SESSION['student']);
session_destroy();
header('location: login.php');
?>
