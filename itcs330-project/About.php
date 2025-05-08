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
  <title>About - The Gateway of Knowledge</title>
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

  <style>
    .home-button-container {
      text-align: center;
      margin-top: 30px;
    }
  </style>
</head>
<body>

<div class="book-container">
<div style="width: 800px; margin: auto; margin-top: 50px;">

  <h1>About The Gateway of Knowledge Library</h1>
  
  <p>Welcome to The Gateway of Knowledge, a sanctuary of learning and a treasury of knowledge. Our library is dedicated to bringing a vast and varied collection of literature to the hands and homes of our community. From the timeless classics to contemporary bestsellers, our shelves and digital archives are filled with stories and studies from every corner of literature.</p>

  <p>Among our collections are works of profound literature across all genres: the reflective musings found in philosophical tales like Antoine de Saint-Exupéry's "The Little Prince", the gripping narratives of historical fiction such as "The Book Thief" by Markus Zusak, and the transformative experiences of novels like "One Hundred Years of Solitude" by Gabriel García Márquez. Our selection spans the globe and the spectrum of human experience, narrated in many tongues, from English to Arabic, French to Spanish, and beyond.</p>
  
  <p>Our mission is to cultivate a space where curiosity is sated and imagination flourished. "The Gateway of Knowledge" is not just our name; it is our promise. We aim to deliver not just books, but gateways to new worlds, ideas, and perspectives. It is our belief that every book holds an adventure, every page a chance to learn, and every word an opportunity to see the world through different eyes.</p>

  <p>Should you wish to suggest new titles, discuss literature, or simply express your ideas, we welcome your thoughts with open arms. Please feel free to reach out through our <a href="contact.php" class="button">contact page</a> Our staff is always eager to engage with fellow bibliophiles and assist you in any way possible.</p>

  <p>From Dostoevsky's introspective explorations to Hosseini's poignant narratives, from the dystopian foresight of Orwell's "1984" to the romantic encounters in Austen's "Pride and Prejudice", each book at The Gateway of Knowledge is a portal waiting to be opened. We invite you to cross the threshold and explore all that we have to offer.</p>
  
  <p>Thank you for being a part of our journey at The Gateway of Knowledge. Together, we turn the pages of the past, present, and future.</p>
	
	<div class="home-button-container">
    <p>Discover a title that speaks to you in our diverse collection. Explore, enjoy, and be enlightened.</p>
    <button onclick="window.location.href='Home.php';" >Browse Our Collection</button>
  </div>
</div>
</div>
</body>
</html>