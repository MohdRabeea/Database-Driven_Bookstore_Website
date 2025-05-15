<?php
require("CheckUserLoggedIn.php");
    if(isset($_POST['updateAll'])){
        $ISBNs = $_POST['isbn'];
        $qtys = $_POST['qty'];

        foreach($ISBNs as $index => $ISBN)
            $_SESSION['UserCart'][$ISBN] = $qtys[$index];
        header("Location: ViewCart.php?status=1");
    }
    if (isset($_POST['checkout'])){
    try{    
    require("DB_Connection.php");   
    }
    catch(PDOException $ex){
        $ex->getMessage();
    }
    $ISBNs = $_POST['isbn'];
    $qtys = $_POST['qty'];
    $Total=0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout</title>
    <style>
        body{
            margin-top:90px;
        }
        .container {
        display: flex;
        align-items: center;
        justify-content: center;
        height: 70vh;
        font-size: 1.2rem;
        }
        header{
            margin:0;
            display:flex;
            flex-direction:row;
            justify-content:space-around;
            background-color:rgb(85, 151, 237);
            position: fixed;
            top: 0;
            width: 100%;
            }
            a {
                text-decoration:none;
                color:white;
                font-size:20px;
            }
            a:hover{
                background-color:rgb(38, 84, 143);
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
            background-color: rgb(85, 151, 237);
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

            #placeOrder {
            background-color: yellow;
            padding: 12px 30px;
            font-size: 1.1rem;
            font-weight: bold;
            cursor: pointer;
            border: none;
            border-radius: 5px;
            width: 100%;
            }

            #placeOrder:hover {
            background-color: gold;
            }
    </style>
</head>
<body>
    <header>
        <a href="Home.php">Home</a>
        <a href="ViewCart.php">View Cart</a>
        <a href="UserLogout.php">Logout</a>
        <!-- Admin login maybe? -->
     </header>
    <div class="container">
    <form method="post" action="PlaceOrder.php">
      <h2>Checkout</h2>
      <p>Ordering:</p>
      <?php 
      foreach($ISBNs as $index => $ISBN){
        $sql = "SELECT * FROM books WHERE ISBN = '$ISBN'";
        $row = $db->query($sql);
        $BookInfo = $row->fetch(PDO::FETCH_ASSOC);
        extract($BookInfo);
        $Total += $Price*$qtys[$index]; 
        echo  $qtys[$index] ."x of ". $Title ."<br>";
      ?>
      <input type="hidden" name="isbn[]" value="<?php echo $ISBN?>">
      <input type="hidden" name="qty[]" value="<?php echo $qtys[$index]?>">
      <?php
        }//for the loop
      ?>
      <br>
      <label for="address">Shipping Address:</label>
      <input type="text" name="shipping_address" id="address" required />

      <label for="payment">Payment Method:</label>
      <input type="text" name="payment_method" id="payment" value="Cash on Delivery" readonly />

      <p style="font-weight:bold;">Total: BD <?php echo $Total?></p>
      <input type="hidden" name="total" value="<?php echo $Total?>">
      <input type="submit" name="placeOrder" value="Place Order" id="placeOrder">
    </form>
  </div>
</body>
</html>




<?php
    } // for the if statement
?>