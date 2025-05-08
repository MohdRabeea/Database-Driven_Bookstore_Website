<?php
    try{
        require('connection.php');
        if(isset($_POST['btn']))
        {
        
            $reg_cpr = "/^((2[0-3])|((1|0|9|8|7)\d))(0[1-9]|1[0-2])(\d{5})$/";
            $reg_fn= "/^[a-zA-Z][a-zA-Z]+$/";
            $reg_ln= "/^[a-zA-Z][a-zA-Z]+$/";
            $reg_em= "/^(?=.{1,256}$)[a-zA-Z0-9._-]+@[a-zA-Z0-9]+\.[a-zA-Z]{2,}$/";
            $reg_ps = "/^(?=.*[A-Za-z])(?=.*\d)(?=.*[@$!%*?&#])[A-Za-z\d@$!%*?&#]{8,}$/";
            $reg_cps = "/^(?=.*[A-Za-z])(?=.*\d)(?=.*[@$!%*?&#])[A-Za-z\d@$!%*?&#]{8,}$/";
               
            $msgFname = $msgLname = $msgEmail = $msgCPR = $msgPass = $msgCpass = $msgAddress = $msgGender = '';
            
            if(!preg_match($reg_fn,$_POST['firstName'])){
                $msgFname = "Invalid firstName format";
            } else {
                $fn = $_POST['firstName'];
            }

            if(!preg_match($reg_ln,$_POST['lastName'])){
                $msgLname = "Invalid lastName format";
            } else {
                $ln = $_POST['lastName'];
            }

            if(!preg_match($reg_em,$_POST['email'])){
                $msgEmail = "Invalid email format";
            } else {
                $em = $_POST['email'];
            }

            if (empty($_POST['gender'])){
                $msgGender = "Choose your gender";
            } else {
                $gender = $_POST['gender'];
            }

            if(empty($_POST['address'])){
                $msgAddress = "Write your address please!";
            } else {
                $address = $_POST['address'];
            }

            if(!preg_match($reg_cpr,$_POST['cpr'])){
                $msgCPR = "Invalid CPR format";
            } else {
                $cpr = $_POST['cpr'];

                // Check if the CPR are taken or not in PHP but we also use javascript 
                $sql= "SELECT DISTINCT CPR FROM users WHERE CPR =:cpr";
                $stmt=$db->prepare($sql);
                $stmt->bindParam(':cpr',$cpr);
                $stmt->execute();
                $count = $stmt->rowCount();

                if ($count > 0){
                    echo "CPR already taken. Please choose another CPR";
                } else {
                    if (!preg_match($reg_ps,$_POST['password'])){
                        $msgPass = "Invalid Password format";
                    } else {
                        $ps = $_POST['password'];
                    }

                    if (!preg_match($reg_cps,$_POST['cpassword'])){
                        $msgPass = "Invalid Password format";
                    } else {
                        $cps = $_POST['cpassword'];

                        if ($ps !== $cps){
                            $msgCpass = "Password do not match";
                        }

                    }

                    if (empty($msgFname) && empty($msgLname) && empty($msgEmail) && empty($msgPass) && empty($msgCpass) && empty($msgGender) && empty($msgAddress)) {
                        $db->beginTransaction();
                        $hpassword = password_hash($_POST['password'], PASSWORD_DEFAULT);
    
                        $sql = "INSERT INTO users(CPR, first_name, last_name,gender,address, email, password) 
                                VALUES ('$cpr','$fn','$ln','$gender','$address','$em','$hpassword')";
                        $result = $db->exec($sql);
                        $db->commit();
                        header("Location:SignIn.php");
                    }
                }
            }
        }
    }
catch(PDOException $e){
    die("Error :" .$e->getMessage());
}
?>

<!DOCTYPE html>
<html>
<head>
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
  <title>Register</title>
  <link rel="stylesheet" href="style.css">

    <style>
        .error-message {
            color: red;
        }
    </style>
    
</head>
<body>

<div style="width: 300px; margin: auto; margin-top: 50px;" class="box">
  <h2>Register</h2>
  <form method="post">
    <p>
      <label for="cpr">CPR Number:</label><br>
      <input type="text" id="cpr" name="cpr" maxlength="9" placeholder="Enter your CPR Number" onkeyup="checkCPR(this.value)">
      <span id="cprMessage" class="error-message"><?php echo isset($msgCPR) ? $msgCPR : ''; ?></span> <br>
    </p>
    <p>
      <label for="firstName">First Name:</label><br>
      <input type="text" id="firstName" name="firstName" placeholder="Enter your first name">
      <span class="error-message"><?php echo isset($msgFname) ? $msgFname : ''; ?></span> <br>

    </p>
    <p>
      <label for="lastName">Last Name:</label><br>
      <input type="text" id="lastName" name="lastName" placeholder="Enter your last name">
      <span class="error-message"><?php echo isset($msgLname) ? $msgLname : ''; ?></span> <br>
    </p>
    <p>
      <label for="gender">Gender:</label><br>
      <select id="gender" name="gender">
        <option value="male">Male</option>
        <option value="female">Female</option>
        <span class="error-message"><?php echo isset($msgGender) ? $msgGender : ''; ?></span> <br>
      </select>
    </p>
    <p>
      <label for="address">Address:</label><br>
      <textarea type="text" id="address" name="address" placeholder="Enter your Address" rows="4" cols="20"></textarea>
      <span class="error-message"><?php echo isset($msgAddress) ? $msgAddress : ''; ?></span> <br>
    </p>
    <p>
      <label for="email">Email:</label><br>
      <input type="text" id="email" name="email" placeholder="Enter your Email">
      <span class="error-message"><?php echo isset($msgEmail) ? $msgEmail : ''; ?></span> <br>

    </p>
    <p>
      <label for="password">Password:</label><br>
      <input type="password" id="password" name="password" placeholder="Enter your password">
      <span class="error-message"><?php echo isset($msgPass) ? $msgPass : ''; ?></span> <br>
    </p>
    <p>
      <label for="cpassword">Confirm Password:</label><br>
      <input type="password" id="cpassword" name="cpassword" placeholder="Confirm your password">
      <span class="error-message"><?php echo isset($msgCpass) ? $msgCpass : ''; ?></span> <br>
    </p>
    <p>
      <input type="submit" name="btn" value="Register">
    </p>
    <a href="SignIn.php" class="links">Already a User?</a>
  </form>
</div>


<script>
function checkCPR(str) {
    if (str.length < 9) {
        document.getElementById("cprMessage").innerHTML = "Type 9 Digits";
        document.getElementById('cprMessage').style.color = "orange";
        return;
    }
    const xhttp = new XMLHttpRequest();
    xhttp.onload = myAJAXFunctionEmail;
    xhttp.open("GET", "checkCPR.php?q=" + str);
    xhttp.send();
}

function myAJAXFunctionEmail() {
    if (this.responseText == "taken") {
        document.getElementById('cprMessage').style.color = "red";
        document.getElementById("cprMessage").innerHTML = "CPR already taken. Please choose another CPR.";
    } else {
        document.getElementById('cprMessage').style.color = "green";
        document.getElementById("cprMessage").innerHTML = "CPR available";
    }
}
</script>
</body>
</html>