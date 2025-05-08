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
  <title>Contact Us - The Gateway of Knowledge</title>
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








<div class="book-container">

<div style="width: 800px; margin: auto; margin-top: 50px;">
  <h1>Contact Us</h1>
  
  <p>If you have any questions or need assistance, we encourage you to first visit our <a href="FAQ.php" class="button">Frequently Asked Questions (FAQ)</a> page. Many common inquiries are addressed there, providing you with immediate answers.</p>

  <p>If you do not find the information you need in our FAQ, our staff at The Gateway of Knowledge is ready to assist you. You can reach us through the following methods:</p>

  <p><strong>Email:</strong> contact@gatewayofknowledge.lib</p>
  <p><strong>Phone:</strong> +973 17330827</p>

  <p>Our customer service team is available from Sunday to Thursday, 8 AM to 5 PM. We strive to provide prompt and attentive support, whether it's finding a book, navigating our resources, or answering any questions you may have.</p>
  
  <p>If you prefer a more immediate response, please call us during our working hours. For less urgent matters or feedback, sending us an email is the best option, and we will get back to you as soon as possible.</p>

  <p>We are here to support your journey of knowledge and discovery at The Gateway of Knowledge. We look forward to serving you.</p>
</div>
</div>
</body>
</html>