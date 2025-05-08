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
  <title>FAQ - Library Services</title>
</head>
<body>

<link rel="stylesheet" href="style.css">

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

<body>
<div class="book-container">

<div style="width: 800px; margin: auto; margin-top: 50px;">


  <h1>Frequently Asked Questions (FAQs)</h1>

  <h3>Using the Library</h3>
  <p><strong>Q: How can I view the available books in the library?</strong><br>
  A: Public users can view available books by accessing our online catalog. Simply navigate to the <a href="Home.php" class="button">homepage</a> section of our website.</p>


  <p><strong>Q: As a registered user, how long can I borrow books?</strong><br>
  A: Registered users can borrow books for one of the following periods: 6 months, 1 month, or one week.</p>

  <p><strong>Q: Is there a fine for late returns?</strong><br>
  A: Yes, a fine of 0.2 BHD per day will be charged for delays in returning borrowed books.</p>

  <h3>Library Management</h3>
  <p><strong>Q: What can the library staff help me with?</strong><br>
  A: The library manager can help process returned books, clear fees from the system, and add new books to the library's collection.</p>

  <p><strong>Q: How can I return a borrowed book?</strong><br>
  A: Please visit the library with the book, and our staff will assist you with the return process.</p>

  <p><strong>Q: What should I do if I've incurred a fine?</strong><br>
  A: If you have incurred a fine, please visit the library to settle your account. Our staff can assist you with payment and any questions you may have.</p>

  <p><strong>Q: How can I suggest a new book for the library?</strong><br>
  A: If you would like to suggest a new book for our collection, please contact the library manager by clicking <a href="contact.php" class="button">here</a> with your recommendations.</p>

</div>
</div>
</body>
</html>