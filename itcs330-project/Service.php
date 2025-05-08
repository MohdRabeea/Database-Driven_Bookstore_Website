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
<html>

<head>
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
  <title>Library Services - The Gateway of Knowledge</title>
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

<div style="width: 800px; margin: auto; margin-top: 50px;">
  <h1>Library Services</h1>
  
  <h2>Borrowing Service</h2>
  <p>At The Gateway of Knowledge, our borrowing service is designed with our community in mind. Registered users have the privilege of borrowing any available book from our collection for periods of 6 months, 1 month, or one week. Whether you're delving into a voluminous epic or enjoying a brief novella, we offer flexible timeframes to suit your reading pace.</p>

  <p>To borrow a book, simply log in to your account, browse through our catalog, and click the 'Borrow' button located beneath the book of your choice. Follow the prompts to select your desired borrowing period, and you'll receive a confirmation of your loan. We ask that you honor the return date to ensure that other members of our community can enjoy our books as well.</p>

  <p>Should you be unable to return a book on time, a late fee of 0.2 BHD per day will be applied to your account. These fees go towards maintaining the integrity of our collection and services. We appreciate your understanding and prompt returns.</p>
  
  <h2>Purchasing Books</h2>
  <p>In addition to borrowing, we also offer the option to purchase books directly from our website. Whether to own a beloved story or gift a meaningful work, our purchasing process is straightforward and secure. Next to each listing, along with the 'Borrow' option, you'll find a 'Buy' button. Selecting this option will take you to a secure checkout process where you can complete your purchase and choose to have the book delivered to your home or held for pickup at the library.</p>

  <p>Each book purchased is a contribution to the sustainability of our library services, and we thank you for your support. Our collection is carefully curated, and we take pride in providing high-quality copies for your personal libraries.</p>

  <p>For any assistance with borrowing or purchasing, or to inquire about our latest additions and services, please visit our <a href="contact.html" class="button">contact page</a>. Our dedicated staff is always here to support your literary journey.</p>

  <div style="text-align: center; margin-top: 30px;">
    <button onclick="window.location.href='Home.php';">Explore Our Collection</button>
  </div>
</div>
</div>
</body>
</html>