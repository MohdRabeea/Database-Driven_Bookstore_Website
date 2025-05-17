<?php
session_start();
if (isset($_SESSION['ActiveAdmin']))
  session_unset();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>AdminLogin</title>
  <style>
    body { 
      margin: 0;
      padding: 0;
    }

    .container {
      display: flex;
      align-items: center;
      justify-content: center;
      height: 70vh;
      font-size: 1.2rem;
    }

    form {
      background-color: rgb(255, 228, 196);
      border: 4px outset black;
      padding: 30px 40px;
      border-radius: 10px;
      box-shadow: 2px 2px 10px rgba(0, 0, 0, 0.2);
    }

    h2 {
      font-family: "Comic Sans MS", cursive, sans-serif;
      background-color: rgb(244, 92, 92);
      color: white;
      padding: 10px;
      text-align: center;
      margin-bottom: 20px;
      border-radius: 6px;
    }

    label {
      display: block;
      margin-bottom: 5px;
    }

    input[type="text"],
    input[type="password"] {
      width: 100%;
      padding: 10px;
      margin-bottom: 20px;
      font-size: 1rem;
    }

    #submit {
      background-color: yellow;
      padding: 12px 30px;
      font-size: 1.1rem;
      font-weight: bold;
      cursor: pointer;
      border: none;
      border-radius: 5px;
      width: 100%;
    }

    #submit:hover {
      background-color: gold;
    }
  </style>
</head>
<body>
  <div class="container">
    <form method="post">
      <h2>Admin Login</h2>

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
                echo "<p style='color:red;text-align:center;font-size:18px;'>Missing field! <p>";
            else{
                try{
                    require("DB_Connection.php");
                    $sql = "select * from admins where Username = '$uname'";
                    $rs = $db->query($sql);
                }
                catch (PDOException $ex){
                    die($ex->getMessage());
                }
                if ($AdminInfo = $rs->fetch(PDO::FETCH_ASSOC)){
                $CorrectHashedPass = $AdminInfo['Password'];
                if(password_verify($pass,$CorrectHashedPass)){
                  $_SESSION['ActiveAdmin'] = $uname;
                  header("Location: AdminDashboard.php");
                }
                else
                  echo "<p style='color:red;text-align:center;font-size:18px;'>Invalid password! <p>";
              } 
            else
              echo "<p style='color:red;text-align:center;font-size:18px;'>Invalid username or password! <p>";
          }
        }
    ?>
  <p style="text-align:center;font-size:18px;">Don't have an account? <a href="AdminSignUp.php">Sign up</a></p>
  <p style="text-align:center;font-size:18px;">A user? <a href="UserLogin.php">User Login</a></p>;
</body>
<?php include("footer.php"); 
function clear_input($x){  
  return htmlspecialchars(trim($x));
}
?>
</html>