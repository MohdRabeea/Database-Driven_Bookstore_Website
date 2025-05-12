<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>UserLogin</title>
  <style>
    body {
      margin: 0;
      padding: 0;
    }

    .container {
      display: flex;
      align-items: center;
      justify-content: center;
      height: 100vh;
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
      background-color: rgb(219, 109, 109);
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
    <form action="index.php" method="post">
      <h2>User Login</h2>

      <label for="name">Username:</label>
      <input type="text" name="username" id="name" required />

      <label for="pass">Password:</label>
      <input type="password" name="password" id="pass" required />

      <label for="confirm">Confirm Password:</label>
      <input type="password" name="Confirm_password" id="confirm" required />

      <input id="submit" type="submit" value="Login" />
    </form>
  </div>
  <p style="text-align:center">Don't have an account? <a href="UserSignUp.php">Sign up</a></p>
</body>
<?php include("Includes/footer.php"); ?>
</html>