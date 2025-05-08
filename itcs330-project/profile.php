<?php
session_start();
$signin = false;


if (isset($_SESSION['CPR']) && isset($_SESSION['first_name']) && isset($_SESSION['last_name'])) {
    $userCPR = $_SESSION['CPR'];
    $Fname = $_SESSION['first_name'];
    $Lname = $_SESSION['last_name'];
    $signin = true;
} 

?>
<!DOCTYPE html>
<html lang="en">
<link rel="stylesheet" href="style.css">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile</title>
</head>

<body>
    

<header>
  <div style="background-color: rgba(0, 0, 0, 0.5); padding: 10px;">
    <nav>
      

     <img src="Logo1.png" alt="logo" class="logo">


      <ul style="list-style: none; display: flex; justify-content: start; align-items: center; font-size: 18px; margin: 0; padding-left: 20px;">
        
        <li style="margin-right: 20px;"><a href="Home.php" class="links">Home</a></li>

        <li style="margin-right: 20px;"><a href="FAQ.php" class="links">FAQ</a></li>
        
          <a href="about.php" class="links">About</a>
          <ul style="list-style: none;">
            <li style="margin-left: 10px;"><a href="service.php" class="links">Service</a></li>
            <li style="margin-left: 10px;"><a href="contact.php" class="links">Contact</a></li>
          </ul>
        </li>
        

        <li style="flex-grow: 1;"></li>
        

        <li><a href="cart.php" class="links">Cart</a></li>


          <ul style="list-style: none;">
          <?php
    if ($signin){
      if(isset($_SESSION['CPR']) && isset($_SESSION['first_name']) && isset($_SESSION['last_name'])){
        echo "<li>Welcome, $Fname $Lname</li>";
        echo "<li style='margin-left: 10px;'><a href='profile.php' class='links'>Profile</a></li>";
        echo "<li><a href='logout.php' class='links'>Log out</a></li>";
      } elseif(isset($_SESSION['admin']) && isset($_SESSION['first_admin']) && isset($_SESSION['last_admin'])){
        echo "<li>Welcome, $admin_fn $admin_ln</li>";
        echo "<li style='margin-left: 10px;'><a href='admin.php' class='links'>Admin</a></li>";
        echo "<li><a href='logout.php' class='links'>Log out</a></li>";
      }
      elseif(isset($_SESSION['guest'])) {
        echo "<li>Welcome, $userName </li>";
        echo "<li><a href='SignIn.php' class='links'>Sign In</a></li>";
        echo "<li><a href='Register.php' class='links'>Register</a></li>";
      }
    } else{
      echo "<li><a href='SignIn.php' class='links'>Sign In</a></li>";
      echo "<li><a href='Register.php' class='links'>Register</a></li>";
    }
  ?>
          </ul>
        </li>
      </ul>
    </nav>
  </div>
</header>


    <div class="book-container">

<?php
    try {
        require('connection.php');        
        $sql_user = "SELECT * FROM users WHERE CPR = :userCPR";
        $stmt_user = $db->prepare($sql_user);
        $stmt_user->bindParam(':userCPR', $userCPR);
        $stmt_user->execute();

        if ($userRow = $stmt_user->fetch(PDO::FETCH_ASSOC)) {
            echo "User Details:<br>";
            echo "CPR: " . $userRow['CPR'] . "<br>";
            echo "First Name: " . $userRow['first_name'] . "<br>";
            echo "Last Name: " . $userRow['last_name'] . "<br>";
            echo "Gender: " . $userRow['gender'] . "<br>";
            echo "Address: " . $userRow['address'] . "<br>";
            echo "Email: " . $userRow['email'] . "<br>";
            echo "<br>";
        } else {
            echo "No Information for this CPR.";
        }

        $sql_borrow = "SELECT * FROM borrow 
                       JOIN books ON borrow.ISBN = books.ISBN 
                       WHERE borrow.CPR = :userCPR AND borrow.returned = 0";
        $stmt_borrow = $db->prepare($sql_borrow);
        $stmt_borrow->bindParam(':userCPR', $userCPR);
        $stmt_borrow->execute();
        $borrowCount = $stmt_borrow->rowCount();
        if($borrowCount>0){
            while ($borrowRow = $stmt_borrow->fetch(PDO::FETCH_ASSOC)){
            echo "Borrow Details:<br>";
            echo "ISBN: " . $borrowRow['ISBN'] . "<br>";
            echo "Title: " . $borrowRow['Title'] . "<br>";
            echo "Genre: " . $borrowRow['Genre'] . "<br>";
            echo "Author: " . $borrowRow['Author'] . "<br>";
            echo "Language: " . $borrowRow['Language'] . "<br>";
            echo "Description: " . $borrowRow['Description'] . "<br>";
            echo "Borrowed On: " . $borrowRow['borrowed_on'] . "<br>";
            echo "Due Date: " . $borrowRow['due_date'] . "<br>";
            echo "<form method='post' action='verifyReturnUser.php?ISBN=" . $borrowRow['ISBN'] ."'>";
            echo "<img src='img/placeholder" . $borrowRow['Bid'] . ".jpg' alt='Book " . $borrowRow['Bid'] . "' style='width: 100px; height: 150px;'>";
            echo "<input type='hidden' name='book_id' value='" . $borrowRow['ISBN'] . "'>";
            echo "<input type='submit' name='return' value='Return'><br><br>";
            } 
        } else {
            echo "No books Borrowed for this CPR.<br>";
        }
        echo "</form>";

} catch (PDOException $e) {
        die("error:" . $e->getMessage());
}
 
?>
<br>
<form method='post' action='Home.php'>
<input type='submit' name='btn2' value='Home Page'><br><br>
</form>

</body>
</html>
</div>


