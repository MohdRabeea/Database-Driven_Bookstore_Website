<?php
session_start();
    if (!isset($_SESSION['ActiveUser']))
        die("Please login first <br>
            <a href='login.php'> Click here to login </a>");
?>            