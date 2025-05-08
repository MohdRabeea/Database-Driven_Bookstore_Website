<?php
session_start();

if (isset($_POST['btn2'])) {
    header('location:Home.php');
    exit();
} elseif (isset($_POST['btn3'])) {
    header('location:profile.php');
    exit();
 } else {
    $ISBN = '';

    if (isset($_POST['return'])) {
        $ISBN = isset($_GET['ISBN']) ? $_GET['ISBN'] : '';
        $_SESSION['ISBN'] = $ISBN;

        if (isset($_SESSION['CPR']) && isset($_SESSION['first_name']) && isset($_SESSION['last_name'])) {
            $userCPR = $_SESSION['CPR'];
            $Fname = $_SESSION['first_name'];
            $Lname = $_SESSION['last_name'];
        } else {
            $userName = 'Guest';
        }
    } else {
        echo "<a href='profile.php'>Please Click on return for button you want to return it .. Click Here</a>";
    }
}

try {
    require('connection.php');

    if (!empty($userCPR) && empty($userName)) {
        $db->beginTransaction();

        $sql_return = "UPDATE borrow SET returned = 1, returned_on = NOW() WHERE ISBN = :ISBN AND CPR = :CPR";
        $stmt_return = $db->prepare($sql_return);
        $stmt_return->bindParam(':ISBN', $ISBN);
        $stmt_return->bindParam(':CPR', $userCPR);
        
        $stmt_return->execute();

        $db->commit();

        echo "<form method='post'>";
        echo "<h2>Your return in Progress </h2>";
        echo "<h3>Admin Will confirm your Return Soon ..!</h3>";
        echo "<input type='submit' name='btn2' value='Home Page'><br><br>";
        echo "<input type='submit' name='btn3' value='Profile Page'><br><br>";
    } else {
        echo "No books Borrowed for this CPR and ISBN combination.<br>";
        echo "<input type='submit' name='btn2' value='Home Page'><br><br>";
        echo "<input type='submit' name='btn3' value='Profile Page'><br><br>";
    }

    echo "</form>";
} catch (PDOException $e) {
    $db->rollBack();
    die("Error: " . $e->getMessage());
}
?>
