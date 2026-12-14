<?php
require("CheckUserLoggedIn.php");
if (!isset($_SESSION['UserCart']) || empty($_SESSION['UserCart']))
    $emptyCart = true;
else{
    $emptyCart = false;
    try{
        require("DB_Connection.php");
    }
    catch(PDOException $ex){
        $ex->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cart</title>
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
    <div class="page">
    <h1 class="page-title">Your Cart</h1>
    <?php
    if(isset($_GET['status'])){
    switch($_GET['status']){
        case 1: echo "<p class='alert alert-success'>Cart Updated Successfully!</p>"; break;
        case 2: echo "<p class='alert alert-success'>Item Removed Successfully!</p>"; break;
    }
    }
    if ($emptyCart) {
        echo "<p class='alert-empty'>Your Cart is Empty!</p>";
    }
    if (!$emptyCart){
    ?>
    <div class="table-section">
    <table>
        <caption>Cart</caption>
        <form action="ProcessCart.php" method="post">
          <tr>
            <th>Image</th>
            <th>Details</th>
            <th>Price</th>
            <th>Quantity</th>
            <th>Remove</th>
          </tr>
          <?php
          foreach($_SESSION['UserCart'] as $isbn=>$qty){
            $sql = "SELECT * FROM books WHERE ISBN='$isbn'";
            $row = $db->query($sql);
            $BookInfo = $row->fetch(PDO::FETCH_ASSOC);
            extract($BookInfo);
           ?>
           <tr>
            <td><img src="<?php echo $Image ?>" alt="BookImage" width='80' height='100'></td>
            <td class="cart-book-cell">
                <b>Title:</b> <?php echo $Title?> <br>
                <b>ISBN:</b> <?php echo $ISBN?> <br>
                <b>Author:</b> <?php echo $Author?><br>
                <b>Description:</b> <?php echo $Description?>
            </td>
            <td>
                BD <?php echo $Price?>
            </td>
            <td>
            <select name='qty[]'>
              <?php
                for ($i = 1; $i <= $Quantity; $i++) {
                $selected = ($i == $qty) ? "selected" : "";
                echo "<option value='$i' $selected>$i</option>";
                }
               ?>
            </select>
            <input type="hidden" name="isbn[]" value="<?php echo $isbn?>">
            </td>
            <td>
                <a href='RemoveCart.php?isbn=<?php echo $isbn ?>'>Remove</a>
            </td>
           </tr>
          <?php
          } //for the loop
          ?>
          <tr>
            <td colspan="5">
                <input type="submit" name="updateAll" value="Update All">
                <input type="submit" name="checkout" value="Proceed to Checkout">
            </td>
          </tr>
          </form>
    </table>
    </div>
    <?php
    } //for if statement
    $db =null;
    include("footer.php");
    ?>
    </div>
</body>
</html>
