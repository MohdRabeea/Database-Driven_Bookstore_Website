<link rel="stylesheet" href="style.css">
<div class="book-container">

<?php
session_start();
if (isset($_SESSION['admin']) && $_SESSION['admin'] == true) {
    $_SESSION['admin'] = '123456789';  
    $_SESSION['first_admin'] = 'Admin';  
    $_SESSION['last_admin'] = 'User';  

    if (isset($_POST['btn2'])) {
        header('location:Home.php');
        exit();
    } elseif (isset($_POST['btn3'])) {
        if (isset($_SESSION['CPR']) && !empty($_SESSION['CPR'])) {
            header('location:admin.php');
            exit();
        }
    } else {
        if (isset($_POST['pay'])) {
            if (isset($_POST['fees']) && isset($_POST['user_cpr']) && isset($_POST['book_isbn'])) {
                $fees = $_POST['fees'];
                $userCPR = $_POST['user_cpr'];
                $ISBN = $_POST['book_isbn'];

                if ($fees <= 0) {
                    $fees = 0;
                    echo "No Fees";
                } else {
                    echo "The fees: BD " . $fees . "<br>";
                }

                try {
                    require('connection.php');
                    $db->beginTransaction();

                    $sql = "INSERT INTO pay(payment_id, amount, date, CPR, ISBN) 
                            VALUES (NULL, :fees, NOW(), :userCPR, :ISBN)";
                    $stmt = $db->prepare($sql);
                    $stmt->bindParam(':fees', $fees);
                    $stmt->bindParam(':userCPR', $userCPR);
                    $stmt->bindParam(':ISBN', $ISBN);
                    $stmt->execute();

                    $sql_update_books = "UPDATE books SET qty = 1 WHERE ISBN = :ISBN";
                    $stmt_update_books = $db->prepare($sql_update_books);
                    $stmt_update_books->bindParam(':ISBN', $ISBN);
                    $stmt_update_books->execute();

                    if($fees > 0){
                    $sql_update_borrow = "UPDATE borrow SET 
                        late_fee = :fees, late_fee_applied = 1
                        WHERE ISBN = :ISBN AND CPR = :userCPR";
                    $stmt_update_borrow = $db->prepare($sql_update_borrow);
                    $stmt_update_borrow->bindParam(':fees', $fees);
                    $stmt_update_borrow->bindParam(':ISBN', $ISBN);
                    $stmt_update_borrow->bindParam(':userCPR', $userCPR);
                    $stmt_update_borrow->execute();
                    }
                    else {
                        $sql_update_borrow = "UPDATE borrow SET 
                        late_fee = :fees, late_fee_applied = 0
                        WHERE ISBN = :ISBN AND CPR = :userCPR";
                    $stmt_update_borrow = $db->prepare($sql_update_borrow);
                    $stmt_update_borrow->bindParam(':fees', $fees);
                    $stmt_update_borrow->bindParam(':ISBN', $ISBN);
                    $stmt_update_borrow->bindParam(':userCPR', $userCPR);
                    $stmt_update_borrow->execute();
                    }
                    $db->commit();
                    echo "<h1>Successful Return</h1>";
                    echo "<a href='Home.php'>Back to Home Page</a><br>";
                    echo "<a href='admin.php'>Back to Admin Page</a>";
                } catch (PDOException $e) {
                    $db->rollBack();
                    die("Error: " . $e->getMessage());
                }
            } else {
                echo "<h1>Invalid payment information</h1>";
                echo "<a href='cart.php' class='button'>Back to cart page</a>";
            }
        }
    }
} else {
    echo "<h1>You do not have permission to perform these actions.</h1>";
    echo '<a href="Home.php" class="button">Back to Home page</a>';
}
?>
</div>