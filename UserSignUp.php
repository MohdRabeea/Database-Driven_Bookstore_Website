<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign up</title>
    <link rel="stylesheet" href="style/style.css">
</head>
<body>
     <div class="center-hero">
    <form method="post" class="card auth-card">
      <h2 class="card-title">User Sign Up</h2>

      <label for="name">Username:</label>
      <input type="text" name="username" id="name" required autocomplete="off"/>
      <label for="pass">Password:</label>
      <input type="password" name="password" id="pass" required />
        <label for="C_pass">Confirm Password:</label>
      <input type="password" name="Confirm_password" id="C_pass" required />
      <input id="submit" type="submit" name="signup"value="Signup" />
    </form>
  </div>
    <?php
$pattern = "/^(?=.*[0-9])(?=.*[_#@%\*\-!])[A-Z][A-Za-z0-9_#@%\*\-!]{7,}$/";

if (isset($_POST['signup'])) {
    $uname = clear_input($_POST['username']);
    $pass = clear_input($_POST['password']);
    $Cpass = clear_input($_POST['Confirm_password']);

    if ($uname == "" || $pass == "" || $Cpass == "") {
        echo "<p class='alert alert-error'>Missing field!</p>";
    } else if ($pass !== $Cpass) {
        echo "<p class='alert alert-error'>Passwords don't match!</p>";
    } else if (!preg_match($pattern, $pass)) {
        echo "<p class='alert alert-error'>Weak Password: password should be at least 8 characters, start with a capital letter, contain at least 1 digit, and 1 special character (_#@%*-!).</p>";
    } else {
        try {
            require("DB_Connection.php");
            $hashedpass = password_hash($pass, PASSWORD_DEFAULT);

            $sql = "SELECT * FROM users WHERE username = :un UNION SELECT * FROM pendingusers WHERE username = :un";
            $stmt = $db->prepare($sql);
            $stmt->bindValue(':un', $uname);
            $stmt->execute();

            if ($stmt->rowCount() == 0) {
                $sql = "INSERT INTO pendingusers (Username, Password) VALUES (:un, :pw)";
                $stmt = $db->prepare($sql);
                $stmt->bindValue(':un', $uname);
                $stmt->bindValue(':pw', $hashedpass);
                $stmt->execute();

                echo "<p class='alert alert-success'>Request sent to admin</p>";
            } else {
                echo "<p class='alert alert-error'>Username already taken!</p>";
            }

            $db = null;
        } catch (PDOException $ex) {
            die($ex->getMessage());
        }
    }
}
?>

        <p class="form-links">Go back to <a href="UserLogin.php">Login</a></p>
    <?php    
    include("footer.php");
    function clear_input($x){  
    return htmlspecialchars(trim($x));
}
    ?>
</body>
</html>