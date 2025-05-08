<link rel="stylesheet" href="style.css">
<div class="book-container">


<?php

session_start();
if (isset($_SESSION['admin']) && $_SESSION['admin'] == true) {
    $_SESSION['admin'] = '123456789';  
    $_SESSION['first_admin'] = 'Admin';  
    $_SESSION['last_admin'] = 'User';  

    if (isset($_POST['wipe_fees']) && isset($_POST['user_cpr']) && isset($_POST['payment_id'])) {
        try {
            require('connection.php');

            $userCPR = $_POST['user_cpr'];
            $paymentId = $_POST['payment_id'];

            $db->beginTransaction();
            $sql_update_amount = "UPDATE pay SET paid = 1 WHERE CPR = :userCPR AND payment_id = :paymentId";
            $stmt = $db->prepare($sql_update_amount);
            $stmt->bindParam(':userCPR', $userCPR);
            $stmt->bindParam(':paymentId', $paymentId);
            $stmt->execute();
            $db->commit();

            echo "<h1>Successful Wipe</h1>";
            echo "<a href='Home.php'>Back to Home Page</a><br>";
            echo "<a href='admin.php'>Back to Admin Page</a>";
        } catch (PDOException $e) {
            $db->rollBack();
            die("Error: " . $e->getMessage());
        }
    } else {
        header('Location: Home.php');
        exit();
    }
}
?>
</div>
