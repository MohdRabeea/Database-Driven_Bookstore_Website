<?php
try {
    require('connection.php');
           
    if (isset($_GET['q'])) {
        $cpr = $_GET['q'];
 
        $sql= "SELECT DISTINCT CPR FROM users WHERE CPR =:cpr";
        $stmt=$db->prepare($sql);
        $stmt->bindParam(':cpr',$cpr);
        $stmt->execute();
        $count = $stmt->rowCount();
 
        if ($count > 0) {
            echo "taken";
        } else {
            echo "free";
        }
 
        $db = null;
    }
} catch (PDOException $ex) {
    die($ex->getMessage());
}
?>