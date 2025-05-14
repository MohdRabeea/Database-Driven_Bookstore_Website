<?php
//require("CheckAdminLoggedIn.php");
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
      $ISPN = $_POST['ISPN'];
      $sql = "DELETE FROM books WHERE ISPN = '$ISPN'";
      $db->exec($sql);
    }
    $sql = "select * from books";
    $Books = $db->query($sql);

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
        td{
            text-align:center;
        }
        header{
            margin:0;
            display:flex;
            flex-direction:row;
            justify-content:space-around;
            background-color:rgb(244, 92, 92);
        }
        a {
            text-decoration:none;
            color:white;
            font-size:20px;
          }
          a:hover{
            background-color:rgb(147, 30, 30);
          }
    </style>
</head>
<body>
     <header>
        <a href="">Pending Users</a>
        <a href="">Pending Orders</a>
        <a href="">Manage Books</a>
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
    extract($Userinfo);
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
        
  <table border="1" align="center">
    <caption>Manage Books</caption>
    <tr>
      <th>Image</th>
      <th>ISPN</th>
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
      <td width='120'><img src='<?php echo $Image ?>' width='75'></td>
      <td width='25'><?php echo $ISPN ?></td>
      <td width='80'><?php echo $Title ?></td>
      <td width='80'><?php echo $Author ?></td>
      <td width='300'><?php echo $Description ?></td>
      <td width='20'><?php echo $Price ?></td>
      <td width='10'><?php echo $Quantity ?></td>
      <td width='200'>
        <form action="AdminUpdateDetails.php" method="post">
        <input type="hidden" value="<?php echo $ISPN?>" name="ISPN">
        <input type='submit' value='Update' name='update'>
        </form>
        <form method="post">
        <input type="hidden" value="<?php echo $ISPN?>" name="ISPN">
        <input type='submit' value='Delete' name='delete'>
        </form> </td>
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