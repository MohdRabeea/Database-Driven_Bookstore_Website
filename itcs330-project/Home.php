<?php
session_start();
$signin = false;


if (isset($_SESSION['CPR']) && isset($_SESSION['first_name']) && isset($_SESSION['last_name'])) {
    $userCPR = $_SESSION['CPR'];
    $Fname = $_SESSION['first_name'];
    $Lname = $_SESSION['last_name'];
    $signin = true;
} 
$admin_fn = '';
$admin_ln = '';

if(isset($_SESSION['admin']) && $_SESSION['admin'] == true){
    $admin = $_SESSION['admin'];
    $admin_fn = isset($_SESSION['first_admin']) ? $_SESSION['first_admin'] : '';
    $admin_ln = isset($_SESSION['last_admin']) ? $_SESSION['last_admin'] : '';
    $signin = true;
} else {}

if (isset($_SESSION['guest']) && $_SESSION['guest'] !== ''){
    $userName = 'Guest';
    $signin = true;
}

?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Library Homepage</title>
  <link rel="stylesheet" href="style.css">
  
  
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
        

          <ul style="list-style: none;">
          <?php
    if ($signin){
      if(isset($_SESSION['CPR']) && isset($_SESSION['first_name']) && isset($_SESSION['last_name'])){
        echo "<li><a href='cart.php' class='links'>Cart</a></li>";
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



<div style="text-align: center; margin-top: 20px;" class="Search">
  <form action="result.php" method="post"> 
    <input type="text" name="query" placeholder="Search the library...">
    <input type="submit" name='btn' value="Search">
  </form>
</div>



<div style="text-align: center; margin-top: 20px;">
  <h1 class="title">Welcome to The Gateway of Knowledge</h1>
</div>
  

  <main>
  <div class="book-container">
  <?php
  try {
    require('connection.php');
    $sql = "SELECT Bid,ISBN, Title FROM books";
    $stmt = $db->prepare($sql);
    $stmt->execute();
   
    if($stmt->rowCount()>0){
      while($row = $stmt->fetch(PDO::FETCH_ASSOC)){
        echo "<div class='book'>";
        echo "<a href='book.php?ISBN=".$row['ISBN']."&num=".$row['Bid']."'><img src='img/placeholder".$row['Bid'].".jpg' alt='Book ".$row['Bid']."' style='width: 100px; height: 150px;'></a><br>";
        echo "<span>".$row['Title']."</span>";
        echo "</div>";
      }
    } else {
      echo "<div class='book'>";
      echo "There is No Books Available Now!";
      echo "</div>";
    }

} catch (PDOException $e) {
    die($e->getMessage());
}
    ?>
   
</div>
</main>


</body>
</html>