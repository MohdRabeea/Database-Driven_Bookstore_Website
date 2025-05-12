<?php
$db = new PDO('mysql:host=localhost;dbname=bookstore;charset=utf8', 'root', '');
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); // Should be removed later
?>

