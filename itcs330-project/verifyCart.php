<link rel="stylesheet" href="style.css">
<div class="book-container">


<?php
session_start();
if (isset($_SESSION['CPR']) && isset($_SESSION['first_name']) && isset($_SESSION['last_name'])) {
    $userCPR = $_SESSION['CPR'];
    $Fname = $_SESSION['first_name'];
    $Lname = $_SESSION['last_name'];

    if (isset($_POST['pay_fees']) && isset($_POST['user_cpr']) && isset($_POST['payment_id'])) {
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

            echo "<h1>Successful Payment</h1>";
            echo "<a href='Home.php'>Back to Home Page</a><br>";
            echo "<a href='profile.php'>Back to Profile Page</a>";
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
