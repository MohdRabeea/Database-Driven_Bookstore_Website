<?php
session_start();

if (isset($_SESSION['admin']) && $_SESSION['admin'] == true) {
    $_SESSION['admin'] = '123456789';  
    $_SESSION['first_admin'] = 'Admin';  
    $_SESSION['last_admin'] = 'User';  
} else {
    echo "<h1>You do not have permission to perform these actions.</h1>";
    echo "<a href='Home.php'>Back to Home page</a>";
    exit(); 
}

try {
    require('connection.php');
    date_default_timezone_set('Asia/Bahrain');
    
    $sql_borrow = "SELECT borrow.*, users.*, books.* 
                   FROM borrow 
                   JOIN users ON borrow.CPR = users.CPR
                   JOIN books ON borrow.ISBN = books.ISBN
                   WHERE borrow.returned = 1 
                   AND borrow.late_fee IS NULL 
                   AND borrow.late_fee_applied IS NULL";
    $stmt_borrow = $db->prepare($sql_borrow);
    $stmt_borrow->execute();
    $count = $stmt_borrow->rowCount();

    if ($count > 0) {
        while ($borrowRow = $stmt_borrow->fetch(PDO::FETCH_ASSOC)) {
            echo "<h3>User Details:</h3>";
            echo "CPR: " . $borrowRow['CPR'] . "<br>";
            echo "First Name: " . $borrowRow['first_name'] . "<br>";
            echo "Last Name: " . $borrowRow['last_name'] . "<br>";
            echo "Gender: " . $borrowRow['gender'] . "<br>";
            echo "Address: " . $borrowRow['address'] . "<br>";
            echo "Email: " . $borrowRow['email'] . "<br>";
            echo "<br>";

            echo "<h3>Borrow Details:</h3>";
            echo "ISBN: " . $borrowRow['ISBN'] . "<br>";
            echo "Title: " . $borrowRow['Title'] . "<br>";
            echo "Genre: " . $borrowRow['Genre'] . "<br>";
            echo "Author: " . $borrowRow['Author'] . "<br>";
            echo "Language: " . $borrowRow['Language'] . "<br>";
            echo "Description: " . $borrowRow['Description'] . "<br>";
            echo "Borrowed On: " . $borrowRow['borrowed_on'] . "<br>";
            echo "Due Date: " . $borrowRow['due_date'] . "<br>";
            echo "Returned: " . $borrowRow['returned'] . "<br>";
            echo "Returned On: " . $borrowRow['returned_on'] . "<br>";
            
            $dueDate = new DateTime($borrowRow['due_date']);
            $returnOn = new DateTime($borrowRow['returned_on']);
            $fees = 0;
            if ($returnOn > $dueDate) {
                $difference = $returnOn->diff($dueDate);
                $days = $difference->days;
                $fees = 0.2 * $days;
                echo "Late Fee: BD" . number_format($fees, 1) . "<br>";
            } else {
                echo "No fees collected.<br>";
            }

            echo "<img src='img/placeholder" . $borrowRow['Bid'] . ".jpg' alt='Book " . $borrowRow['Bid'] . "' style='width: 100px; height: 150px;'><br>";
            echo "<form method='post' action='verifyReturnAdmin.php'>";
            echo "<br>";
            echo "<input type='submit' name='pay' value='Confirm Return'><br><br>";
            echo "<input type='hidden' name='user_cpr' value='" . $borrowRow['CPR'] . "'>";
            echo "<input type='hidden' name='book_isbn' value='" . $borrowRow['ISBN'] . "'>";
            echo "<input type='hidden' name='fees' value='" . $fees . "'>";
            echo "</form>";
        }

        echo "<form method='post' action='verifyReturnAdmin.php'>";
        echo "<input type='submit' name='btn2' value='Home Page'><br><br>";
        echo "<input type='submit' name='btn3' value='Admin Page'><br><br>";
        echo "</form>";
    } else {
        echo "<h3>No Return Waiting ...</h3><br>";
        echo "<a href='admin.php'>Admin Page</a>";
    }
} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}
?>
</div>
