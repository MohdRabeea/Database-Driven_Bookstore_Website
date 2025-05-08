<link rel="stylesheet" href="style.css">
<div class="book-container">

<?php

session_start();
if (isset($_SESSION['CPR']) && isset($_SESSION['first_name']) && isset($_SESSION['last_name'])) {
    $userCPR = $_SESSION['CPR'];
    $Fname = $_SESSION['first_name'];
    $Lname = $_SESSION['last_name'];
    try {
        require('connection.php');

        $sql = "SELECT DISTINCT users.CPR, users.first_name, users.last_name, pay.amount, pay.payment_id 
        FROM users 
        JOIN pay ON users.CPR = pay.CPR 
        JOIN borrow ON users.CPR = borrow.CPR
        WHERE users.CPR = :userCPR AND pay.amount != 0.0 AND borrow.late_fee_applied = 1 AND pay.paid = 0";

        $stmt = $db->prepare($sql);
        $stmt->bindParam(':userCPR', $userCPR, PDO::PARAM_STR);
        $stmt->execute();
        $count = $stmt->rowCount();

        if ($count > 0) {
            echo "<h2>$userCPR with Fees:</h2>";
            echo "<table border='1' cellpadding='5'>";
            echo "<tr><th>CPR</th><th>First Name</th><th>Last Name</th><th>Amount</th><th>Action</th></tr>";

            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                echo "<tr>";
                echo "<td>{$row['CPR']}</td>";
                echo "<td>{$row['first_name']}</td>";
                echo "<td>{$row['last_name']}</td>";
                echo "<td>BD " . number_format($row['amount'], 2) . "</td>";
                echo "<td valign='middle'><form method='post' action='verifycart.php'>";
                echo "<input type='hidden' name='user_cpr' value='{$row['CPR']}'>";
                echo "<input type='hidden' name='payment_id' value='{$row['payment_id']}'>";
                echo "<input type='submit' name='pay_fees' value='Pay Fees'>";
                echo "</form></td>";
                echo "</tr>";
            }

            echo "</table>";
        } else {
            echo "<h4>There are no late fees for $userCPR user.</h4>";
            echo "<a href='profile.php'>Profile Page</a>";
        }
    } catch (PDOException $e) {
        die("Error: " . $e->getMessage());
    }
} else {
    echo "<h1>You do not have permission to perform these actions.</h1>";
    echo "<a href='Home.php'>Back to Home page</a>";
}

?>
</div>
