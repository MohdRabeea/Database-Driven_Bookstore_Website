<?php
require("DB_Connection.php");
try{
    if (isset($_POST['approve'])){
        $Order_ID = $_POST['order_ID'];
        $sql = "UPDATE orders SET status = 'Approved' WHERE Order_ID = '$Order_ID'";
        $db -> exec($sql);
        $db = null;
        header("Location: AdminDashboard.php");
    }
    else if (isset($_POST['deny'])){
        $Order_ID = $_POST['order_ID'];
        $db->beginTransaction();
        $sql = "DELETE FROM orders WHERE Order_ID = '$Order_ID'";
        $db->exec($sql);
        
        $sql = "SELECT * FROM orderdetails WHERE Order_ID ='$Order_ID'";
        $row = $db->query($sql);
        while($details = $row->fetch(PDO::FETCH_ASSOC)){
            extract($details);
            $sql = "SELECT Quantity FROM books WHERE ISBN='$ISBN'";
            $Row = $db->query($sql);
            $Original_qty = $Row ->fetchColumn();
            $new_qty = $Original_qty + $Quantity;
            $sql = "UPDATE books SET Quantity = '$new_qty' WHERE ISBN = '$ISBN'";
            $db ->exec($sql);
        }
        $sql = "DELETE FROM orderdetails WHERE Order_ID = '$Order_ID'";
        $db->exec($sql);

        $db ->commit();
        $db = null;
        header("Location: AdminDashboard.php");
    }
    $db =null;
}
catch(PDOException $ex){
    $db->rollBack();
    $ex->getMessage();
}
?>