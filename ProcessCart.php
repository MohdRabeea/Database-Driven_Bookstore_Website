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
    <link rel="stylesheet" href="style/style.css">
</head>
<body>
    <header class="site-header">
        <span class="brand">Bookstore</span>
        <nav>
          <a class="nav-link" href="Home.php">Home</a>
          <a class="nav-link" href="ViewCart.php">View Cart</a>
          <a class="nav-link" href="UserLogout.php">Logout</a>
        </nav>
     </header>
    <div class="center-hero">
    <form method="post" action="PlaceOrder.php" class="card auth-card">
      <h2 class="card-title">Checkout</h2>
      <p>Ordering:</p>
      <?php
      foreach($ISBNs as $index => $ISBN){
        $sql = "SELECT * FROM books WHERE ISBN = '$ISBN'";
        $row = $db->query($sql);
        $BookInfo = $row->fetch(PDO::FETCH_ASSOC);
        extract($BookInfo);
        $Total += $Price*$qtys[$index]; 
        echo  $qtys[$index] ."x ". $Title ."<br>";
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