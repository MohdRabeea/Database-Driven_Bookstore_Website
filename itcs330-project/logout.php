<?php
try{
    require('connection.php');
    
    session_start();
    session_destroy();
    header("Location:Home.php");

}catch(PDOException $e)
{
    die("error:".$e->getMessage());
}

?>