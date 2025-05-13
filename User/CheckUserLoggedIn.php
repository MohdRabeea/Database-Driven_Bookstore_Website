<?php
session_start();
    if (!isset($_SESSION['ActiveUser'])){
        header("Location: User/UserLogin.php");
        exit();
    }
?>            