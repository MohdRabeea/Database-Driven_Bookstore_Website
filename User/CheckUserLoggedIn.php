<?php
session_start();
    if (!isset($_SESSION['ActiveUser'])){
        header("Location: UserLogin.php");
        exit();
    }
?>            