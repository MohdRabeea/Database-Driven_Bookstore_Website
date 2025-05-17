<?php
require("CheckAdminLoggedIn.php");
try{
    require("DB_Connection.php");
    if (isset($_POST['approve'])){
    $uname = $_POST['username'];
    $sql = "select * from pendingusers where username = '$uname'";
    $user = $db->query($sql);
    $userInfo = $user->fetch(PDO::FETCH_ASSOC);
    $hashedpass = $userInfo['Password'];

    $sql = "INSERT INTO Users(Username,Password) VALUES('$uname','$hashedpass')";
    $db->exec($sql);

    $sql = "DELETE FROM pendingusers where username ='$uname'";
    $db->exec($sql);
    }
    else if (isset($_POST['deny'])){
    $uname = $_POST['username'];
    $sql = "DELETE FROM pendingusers where username ='$uname'";
    $db->exec($sql);
    }
    $sql = "select * from pendingusers";
    $pendingUsers = $db->query($sql);
     
    if (isset($_POST['delete'])){
      $ISBN = $_POST['ISBN'];
      $sql = "DELETE FROM books WHERE ISBN = '$ISBN'";
      $db->exec($sql);
    }
    $sql = "select * from books";
    $Books = $db->query($sql);

    $sql = "SELECT * FROM orders WHERE status='Pending Approval'";
    $Orders = $db->query($sql);
    $db=null;
}
catch (PDOException $ex){
    die($ex->getMessage());
}      
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <style>
        body{
            margin-top: 30px;
          }
        td{
            text-align:center;
        }
        header{
            margin:0;
            display:flex;
            flex-direction:row;
            justify-content:space-around;
            background-color:rgb(244, 92, 92);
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
          background-color:rgb(147, 30, 30);
        }
        table{
        margin-top:20px;
        border-collapse: collapse;
        }
    </style>
</head>
<body>
     <header>
        <a href="AdminDashboard.php">Dashboard</a>
        <a href="AdminAddBook.php">Add a Book</a>
        <a href="AdminLogOut.php">Logout</a>
     </header>
     <table border="1" align='center' width='400'>
     <caption>Pending Users requests for account creation</caption>   
     <tr>
        <th>Username</th>
        <th>Decision</th>
     </tr>   
  <?php
  while($Userinfo=$pendingUsers->fetch(PDO::FETCH_ASSOC)){
      ?>
        <tr>
            <td><?php echo $Userinfo['Username']?></td>
            <td><form method="post">
            <input type="hidden" name="username" value="<?php echo $Userinfo['Username']?>">
            <input type="submit" name="approve" value="Approve">
            <input type="submit" name="deny" value="Deny">
        </form></td>
        </tr>
    <?php
      }
    ?>
      </td>
    </tr>
  </table>
  <table border="1" align='center' width='900'>
     <caption>Pending User Orders for approval</caption>   
     <tr>
        <th>Order ID</th>
        <th>Username</th>
        <th>Total Amount</th>
        <th>Order Date</th>
        <th>Shipping Address</th>
        <th>Payment Method</th>
        <th>Decision</th>
     </tr>   
  <?php
  while($details=$Orders->fetch(PDO::FETCH_ASSOC)){
    extract($details);
      ?>
        <tr>
            <td><?php echo $Order_ID?></td>
            <td><?php echo $Username?></td>
            <td><?php echo $Total_amount?></td>
            <td><?php echo $Order_date?></td>
            <td><?php echo $Shipping_address?></td>
            <td><?php echo $Payment_method?></td>
            <td><form method="post" action="AdminManageOrders.php">
            <input type="hidden" name="order_ID" value="<?php echo $Order_ID?>">
            <input type="submit" name="approve" value="Approve">
            <input type="submit" name="deny" value="Deny">
        </form></td>
        </tr>
    <?php
      }
    ?>
      </td>
    </tr>
  </table>
  <table border="1" align="center">
    <caption>Manage Books</caption>
    <tr>
      <th>Image</th>
      <th>ISBN</th>
      <th>Title</th>
      <th>Author</th>
      <th>Description</th>
      <th>Price</th>
      <th>Quantity</th>
      <th>Manage</th>
    </tr>
    <?php
      while ($details = $Books->fetch(PDO::FETCH_ASSOC)){
        extract($details); 
        ?>
      <tr>
        <td width='100'><img src='<?php echo $Image ?>' width='75'></td>
        <td width='100'><?php echo $ISBN ?></td>
        <td width='180'><?php echo $Title ?></td>
        <td width='150'><?php echo $Author ?></td>
        <td width='300'><?php echo $Description ?></td>
        <td width='80'>BD <?php echo $Price ?></td>
        <td width='60'><?php echo $Quantity ?></td>
        <td width='180'>
          <form action="AdminUpdateDetails.php" method="post" style="display:inline;">
            <input type="hidden" value="<?php echo $ISBN ?>" name="ISBN">
            <input type='submit' value='Update' name='update'>
          </form>
          <form method="post" style="display:inline;">
            <input type="hidden" value="<?php echo $ISBN ?>" name="ISBN">
            <input type='submit' value='Delete' name='delete'>
          </form>
        </td>
    </tr>

        <?php
      }
    ?>
  </table>
  <?php
  include("footer.php"); 
  ?>
</body>
</html>