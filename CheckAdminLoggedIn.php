<?php
session_start();
if (!isset($_SESSION['ActiveAdmin'])){
    header("Location: AdminLogin.php");
    exit();
}
?>