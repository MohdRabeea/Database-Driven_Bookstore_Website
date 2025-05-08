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




<link rel="stylesheet" href="style.css">


<div class="book-container">


<?php
$borrowMsg = "";
$borrowAllowed = false;
if(isset($_GET['ISBN']) && !empty($_GET['ISBN'])){
    $ISBN = $_GET['ISBN'];
    $num = $_GET['num'];
    if (isset($_SESSION['CPR']) && isset($_SESSION['first_name']) && isset($_SESSION['last_name'])) {
        $userCPR = $_SESSION['CPR'];
        $Fname = $_SESSION['first_name'];
        $Lname = $_SESSION['last_name'];
        $borrowAllowed = true;
    } else{
            $userName = 'Guest';
            $borrowAllowed = false;
            $borrowMsg = "<a href='SignIn.php'>Login First to be able to Borrow a Book</a>";
    }

} else {
    echo "<a href='Home.php'>Please Select Book first from the home page .. Click Here</a>";
}

    try{
      require('connection.php');
      $sql = "SELECT * FROM books WHERE ISBN = :ISBN";
      $stmt= $db->prepare($sql);
      $stmt->bindParam(':ISBN',$ISBN);
      $stmt->execute();
  
      $count = $stmt->rowCount();
      if ($count > 0){
          if($row = $stmt->fetch(PDO::FETCH_ASSOC)){
              $_SESSION['ISBN']= $row['ISBN'];
              $_SESSION['num'] = $row['Bid'];
              if($row['qty'] > 0){
                echo "<h1>Book Title: ".$row['Title']."</h1><br>";
                echo "<img src='img/placeholder".$row['Bid'].".jpg' alt='Book ".$row['Bid']."' style='width: 100px; height: 150px;'><br>";
                echo "<p>ISBN: ".$row['ISBN']."</p><br>";
                echo "<p>Author: ".$row['Author']."</p><br>";
                echo "<p>Genre: ".$row['Genre']."</p><br>";
                echo "<p>Language: ".$row['Language']."</p><br>";
                echo "<p>Description: ".$row['Description']."</p><br>";
                echo "<p>Quantity: ".$row['qty']."</p><br>";
  
              echo "<form action='verifyBorrow.php' method='post'>";
              if ($borrowAllowed){
                  echo "<label for='period'>Due Date:</label><br>";
                  echo "One Week:<input type='radio' id='period' name='period' value='oneWeek'>&nbsp;&nbsp;";
                  echo "One Month:<input type='radio' id='period' name='period' value='oneMonth'>&nbsp;&nbsp;";
                  echo "Six Month:<input type='radio' id='period' name='period' value='sixMonth'><br><br>";
                  echo "<input type='submit' name='btn' value='Borrow'><br><br>";
                  echo "<input type='submit' name='btn2' value='Home Page'><br><br>";
              } else {
                  echo "<input type='submit' name='btn' value='Borrow' disabled><span> $borrowMsg</span><br><br>";
                  echo "<input type='submit' name='btn2' value='Home Page'><br><br>";
              } 
              echo "</form>";
          }
          else {
              echo "The book you want is out of stock";
          }
      }
      else {
          echo "The Book you searched for it is not available Now!";
      }
  }
       
    }
    catch(PDOException $e){
        die("Error :".$e->getMessage());
    }
    
    
    
?>
</div>