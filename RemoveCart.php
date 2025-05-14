<?php
session_start();
$isbn = $_GET['isbn'];
unset($_SESSION['UserCart'][$isbn]);
header("Location: ViewCart.php?status=2");
?>