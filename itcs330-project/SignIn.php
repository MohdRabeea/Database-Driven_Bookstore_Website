<?php
try {
    session_start();
    require("connection.php");

    $reg_cpr = "/^((2[0-3])|((1|0|9|8|7)\d))(0[1-9]|1[0-2])(\d{5})$/";
    $reg_ps = "/^(?=.*[A-Za-z])(?=.*\d)(?=.*[@$!%*?&#])[A-Za-z\d@$!%*?&#]{8,}$/";

    $cprError = $passError = $loginError = '';

    if (isset($_POST['btn'])) {
        $cpr = $_POST["cprNumber"];
        $ps = $_POST["password"];

        // Check if admin is logging in or not before go to checking the user login
        $sql_admin = "SELECT * FROM users WHERE CPR = 123456789";
        $stmt_admin = $db->prepare($sql_admin);
        $stmt_admin->execute();

        if ($row_admin = $stmt_admin->fetch(PDO::FETCH_ASSOC)) {
          if ($cpr == '123456789' && $ps == "@Admin123") {
            $_SESSION['admin'] = true;
            $_SESSION['CPR'] = '123456789';  
            $_SESSION['first_admin'] = 'Admin';  
            $_SESSION['last_admin'] = 'User';  
            header("location: Home.php");
            exit();
        }
      }


        if (empty($cpr) && empty($ps)) {
            echo "CPR and Password are required to login.<br>";
        } elseif (empty($cpr)) {
            echo "CPR is required to login.<br>";
        } elseif (empty($ps)) {
            echo "Password is required to login.<br>";
        } else {
            if (preg_match($reg_cpr, $cpr) && preg_match($reg_ps, $ps)) {
                $sql = "SELECT * FROM users WHERE CPR = :cpr";
                $stmt = $db->prepare($sql);
                $stmt->bindParam(':cpr', $cpr);
                $stmt->execute();

                if ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                    if (password_verify($ps, $row['password'])) {
                        $_SESSION['admin'] = false;
                        $_SESSION['CPR'] = $row['CPR'];
                        $_SESSION['first_name'] = $row['first_name'];
                        $_SESSION['last_name'] = $row['last_name'];
                        header("location:Home.php");
                        exit();
                    } else {
                        $passError = "Wrong Password";
                    }
                } else {
                    $cprError = "Wrong CPR";
                }
            } else {
                $loginError = "Invalid CPR or Password format";
            }
        }
    }

    if (isset($_GET['action']) && $_GET['action'] == 'guest') {
        $_SESSION['guest'] = true;
        header("location: Home.php");
        exit();
    }
} catch (PDOException $e) {
    die("Error : " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Sign In</title>
    <link rel="stylesheet" href="style.css">

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: flex-start; /* Aligns the form a bit down from the top */
            height: 100vh;
        }

        .signin-container {
            margin-top: 100px; /* Adjust as needed for spacing from the top */
        }

        .form-field {
            margin-bottom: 10px; /* Spacing between form fields */
        }

        .error-border {
            border: 1px solid red;
        }
    </style>
</head>
<body>

<div style="width: 300px; margin: auto; margin-top: 50px;" class="box">
    <h2>Sign In</h2>
    <form method="post">
        <div class="form-field">
            <label for="cprNumber">CPR Number:</label><br>
            <input type="text" id="cprNumber" name="cprNumber" maxlength="9">
            <span style="color: red;"><?php echo $cprError; ?></span><br>
        </div>
        <div class="form-field">
            <label for="password">Password:</label><br>
            <input type="password" id="password" name="password">
            <span style="color: red;"><?php echo $passError; ?></span><br>
        </div>
        <div class="form-field">
            <input type="submit" name="btn" value="Sign In">
            <span style="color: red;"><?php echo $loginError; ?></span>
            <a href="Register.php" class="links">New User? Register Now</a><br>
            <?php echo "<a href='?action=guest' id='guest' class='links'>Continue as a Guest?</a>"; ?>
        </div>
    </form>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        var cprInput = document.getElementById("cprNumber");

        cprInput.addEventListener("blur", function() {
            var cprValue = cprInput.value.trim();
            var cprRe = /^(2[0-3]|(1|0|9|8|7)\d)(0[1-9]|1[0-2])\d{5}$/;

            if (cprValue === "") {

                cprInput.style.border = "2px solid black";
            } else if (cprRe.test(cprValue)) {

                cprInput.style.border = "2px solid green";
            } else {

                cprInput.style.border = "2px solid red";
            }
        });
    });

</script>

</body>
</html>
