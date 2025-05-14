<?php
session_start();
if (!isset($_SESSION['UserCart']) || empty($_SESSION['UserCart']))
    echo "<p style='text-align:center;font-size:22px;'>Your Cart is Empty!</p>";
else{
    try{
        require("DB_Connection.php");
    }
    catch(PDOException $ex){
        $ex->getMessage();
    }
    if (isset($_POST['remove'])){
        $isbn = $_POST['isbn'];
        unset($_SESSION['UserCart'][$isbn]);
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
          a {
              text-decoration:none;
              color:white;
              font-size:20px;
          }
          a:hover{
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
    if (isset($_SESSION['UserCart']) && !empty($_SESSION['UserCart'])){ 
    ?>
    <table border="1" align="center">
        <caption>Cart</caption>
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
                <?php echo $qty?>  <!-- This needs to be changed-->
            </td>
            <td>
                <form method="post">
                    <input type="hidden" name="isbn" value="<?php echo $ISBN?>">
                    <input type="submit" name="remove" value="Remove">
                </form>
            </td>
           </tr>
          <?php  
          } //for the loop
          ?>
          
    </table>
    <?php
    } //for if statement 
    $db =null;
    include("footer.php");
    ?>
</body>
</html>