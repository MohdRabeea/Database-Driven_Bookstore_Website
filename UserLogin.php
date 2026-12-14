<?php
session_start();
if (isset($_SESSION['ActiveUser']))
  session_unset();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>UserLogin</title>
  <link rel="stylesheet" href="style/style.css">
</head>
<body>
  <div class="center-hero">
    <form method="post" class="card auth-card">
      <h2 class="card-title">User Login</h2>

      <label for="name">Username:</label>
      <input type="text" name="username" id="name" required autocomplete="off"/>

      <label for="pass">Password:</label>
      <input type="password" name="password" id="pass" required />
      <input id="submit" type="submit" name="login"value="Login" />
    </form>
  </div>
    <?php
        if (isset($_POST['login'])){
          $uname =  clear_input($_POST['username']);
          $pass = clear_input($_POST['password']); 
          if ($uname=="" || $pass=="")
              echo "<p class='alert alert-error'>Missing field!</p>";
          else{
              try{
                  require("DB_Connection.php");
                  $sql = "select * from users where Username = '$uname'";
                  $rs = $db->query($sql);
              }
              catch (PDOException $ex){
                  die($ex->getMessage());
              }
              if ($UserInfo = $rs->fetch(PDO::FETCH_ASSOC)){
                $CorrectHashedPass = $UserInfo['Password'];
                if(password_verify($pass,$CorrectHashedPass)){
                  $_SESSION['ActiveUser'] = $uname;
                  header("Location: Home.php");
                }
                else
                  echo "<p class='alert alert-error'>Invalid password!</p>";
              }
            else
              echo "<p class='alert alert-error'>Invalid username or password!</p>";
          }
      }
    ?>
  <p class="form-links">Don't have an account? <a href="UserSignUp.php">Sign up</a></p>
  <p class="form-links">An admin? <a href="AdminLogin.php">Admin Login</a></p>
</body>
<?php include("footer.php"); 
function clear_input($x){  
  return htmlspecialchars(trim($x));
}
?>
</html>