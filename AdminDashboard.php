<?php
//require("CheckAdminLoggedIn.php");
try{
    require("DB_Connection.php");
    $sql = "select * from pendingusers";
    $pendingUsers = $db->query($sql);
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
        <a href="">Logout</a>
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
  <?php
  include("footer.php"); 
  ?>
</body>
</html>