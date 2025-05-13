<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Signup</title>
    <style> 
    body {
      margin: 0;
      padding: 0;
    }

    .container {
      display: flex;
      align-items: center;
      justify-content: center;
      height: 80vh;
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
      <h2>Admin Sign Up</h2>

      <label for="name">Username:</label>
      <input type="text" name="username" id="name" required autocomplete="off"/>
        <!-- Email needed here-->
      <label for="pass">Password:</label>
      <input type="password" name="password" id="pass" required />
        <label for="C_pass">Confirm Password:</label>
      <input type="password" name="Confirm_password" id="C_pass" required />
      <input id="submit" type="submit" name="signup"value="Signup" />
    </form>
  </div>
    <?php
    $pattern = "/^(?=.*[0-9])(?=.*[_#@%\*\-!])[A-Z][A-Za-z0-9_#@%\*\-!]{7,24}$/";
     if (isset($_POST['signup'])){
            $uname =  trim($_POST['username']);  //htmlspecialchar ???
            $pass = trim($_POST['password']); 
            $Cpass = trim($_POST['Confirm_password']);
            if ($uname=="" || $pass=="" || $Cpass=="")
                echo "<p style='color:red;text-align:center;font-size:18px;'>Missing field! </p>";
            else if ($pass != $Cpass)
                 echo "<p style='color:red;text-align:center;font-size:18px;'>Passwords doesn't match! </p>";
            else if (!preg_match($pattern,$pass)) //max?
                echo "<p style='color:red;text-align:center;font-size:18px;'>Weak Password: password should be at least 8 characters, must start with a capital letter, contains at least 1 digit, and 1 special character (_#@%\*\-!). </p>";
            else{
                try{
                require("DB_Connection.php");
                $hashedpass = password_hash($pass,PASSWORD_DEFAULT);
                $sql = "insert into Admins(Username,Password)
                        values('$uname','$hashedpass')";
                $db ->exec($sql);
                $db = null;  
                echo "<p style='color:green;text-align:center;font-size:18px;'>Account created successfully!</p>";
                }
                catch (PDOException $ex){
                    die($ex->getMessage());
                }      
            }
        }
        ?>
        <p style="text-align:center;font-size:18px;">Go back to <a href="AdminLogin.php">Admin Login</a></p>;
    <?php    
    include("Includes/footer.php");
    ?>
</body>
</html>