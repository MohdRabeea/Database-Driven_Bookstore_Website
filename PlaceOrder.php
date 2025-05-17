<?php
require("checkUserLoggedIn.php");
if (isset($_POST['placeOrder'])){
    $user = $_SESSION['ActiveUser'];
    $Total = $_POST['total'];
    $ISBNs = $_POST['isbn'];
    $qtys = $_POST['qty'];
    $Shipping_address = $_POST['shipping_address'];
    $payment_method = $_POST['payment_method'];
    try{
        require("DB_Connection.php");
        $db->beginTransaction();
        $sql = "INSERT INTO orders (Username, Total_amount, Order_date, Shipping_address, Payment_method, status)
        VALUES (:user, :total, NOW(), :addr, :payment_method, 'Pending Approval')";
        $stmt = $db->prepare($sql);
        $stmt->bindValue(':user', $user);
        $stmt->bindValue(':total', $Total);
        $stmt->bindValue(':addr', $Shipping_address);
        $stmt->bindValue(':payment_method', $payment_method);
        $stmt->execute(); 
        $Order_ID = $db->lastInsertId();
        foreach($ISBNs as $index => $isbn){
            $sql = "SELECT Price,Quantity FROM books WHERE ISBN = '$isbn'";
            $row = $db->query($sql);
            $BookInfo = $row->fetch(PDO::FETCH_ASSOC);
            extract($BookInfo);
            $sql = "INSERT INTO orderdetails(Order_ID,ISBN,Price_per_unit,Quantity)
                    VALUES ('$Order_ID','$isbn','$Price','$qtys[$index]')";
            $db->exec($sql);
            $Quantity -=$qtys[$index]; //Updating quantities in books table
            $sql = "UPDATE Books SET Quantity = '$Quantity'
                    WHERE ISBN='$isbn'";
            $db->exec($sql);        
        }
        $db->commit();
        unset($_SESSION['UserCart']);
        $db = null;
    }
    catch(PDOException $ex){
        $db->rollBack();
        die($ex->getMessage());
    }
    echo "<p style='color:green;text-align:center;font-size:24px'>Order Request Sent to Admin!</p><br>";
    echo "<p style='text-align:center;font-size:24px'>Thank you for ordering!</p><br>";
    echo "<p style='text-align:center;font-size:24px'> Return to <a href='Home.php'>Home page</a></p><br>";
    include("footer.php");
}
?>