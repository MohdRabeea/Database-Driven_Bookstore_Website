<?php
require("CheckUserLoggedIn.php");
if (!isset($_SESSION['UserCart']) || empty($_SESSION['UserCart']))
    echo "<p style='text-align:center;font-size:22px;'>Your Cart is Empty!</p>";
else{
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
    <style>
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
          header a {
              text-decoration:none;
              color:white;
              font-size:20px;
          }
          header a:hover{
              background-color:rgb(38, 84, 143);
          }
          body{
            margin-top: 30px;
          }
          table{
            border-collapse: collapse;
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
    <?php
    if(isset($_GET['status'])){
    switch($_GET['status']){
        case 1: echo "<p style='color:green;text-align:center;font-size:18px;'>Cart Updated Successfully!</p>"; break;
        case 2: echo "<p style='color:green;text-align:center;font-size:18px;'>Item Removed Successfully!</p>"; break;
    }   
    }
    if (isset($_SESSION['UserCart']) && !empty($_SESSION['UserCart'])){ 
    ?>
    <table border="1" align="center">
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
            <td><img src="<?php echo $Image ?>" alt="BookImage" width='100' height='125'></td>
            <td width="400">
                <b>Title:</b> <?php echo $Title?> <br>
                <b>ISBN:</b> <?php echo $ISBN?> <br>
                <b>Author:</b> <?php echo $Author?><br>
                <b>Description:</b> <?php echo $Description?>
            </td>
            <td align="center">
                BD <?php echo $Price?>
            </td>
            <td align="center">
            <select name='qty[]'> <!-- ???-->
              <?php
                for ($i = 1; $i <= $Quantity; $i++) {
                $selected = ($i == $qty) ? "selected" : ""; //????
                echo "<option value='$i' $selected>$i</option>"; 
                }
               ?>
            </select>
            <input type="hidden" name="isbn[]" value="<?php echo $isbn?>"> <!-- ???-->
            </td>
            <td>
                <a href='RemoveCart.php?isbn=<?php echo $isbn ?>'>Remove</a>
            </td>
           </tr>
          <?php  
          } //for the loop
          ?>
          <tr>
            <td colspan="5" align="center">
                <input type="submit" name="updateAll" value="Update All">
                <input type="submit" name="checkout" value="Proceed to Checkout">
            </td>
          </tr>  
          </form>
    </table>
    <?php
    } //for if statement 
    $db =null;
    include("footer.php");
    ?>
</body>
</html>