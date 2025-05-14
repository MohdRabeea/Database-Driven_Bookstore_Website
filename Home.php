<?php
// require("CheckUserLoggedIn.php");
    try{
    require("DB_Connection.php");
    $sql = "select * from Books";
    $Books = $db->query($sql);
    if (isset($_POST['AddToCart'])){
      
    }
    $db=null;
    }
    catch(PDOException $ex){
    echo "Error occured!";
    die($ex->getMessage());
    }
?>
<html>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Home</title>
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
        </style>
    </head>
<body> 
  <header>
        <a href="Home.php">Home</a>
        <a href="UserCart.php">View Cart</a>
        <a href="UserLogout.php">Logout</a>
        <!-- Admin login maybe? -->
  </header>
  <table align='center' width='600'>
  <?php
  while($details=$Books->fetch(PDO::FETCH_ASSOC)){
    extract($details);
   ?>
    <tr>
      <td>
        <img src='<?php echo $Image;?>' width='100' height='125' />
      </td>
      <td>
        Title: <?php echo $Title;?> <br>
        ISBN: <?php echo $ISBN?> <br>
        Price: BD <?php echo $Price;?> <br>
        Description: <?php echo $Description?>
      </td>
      <td>
        <?php
        if ($Quantity==0)
          echo "<h3 style='color:red'>Out of Stock</h3>";
        else {
         ?>
          <form method='post'>
            Quantity:
            <select name='qty'>
              <?php
                for($i=1;$i<=$Quantity;++$i)
                  echo "<option>$i</option>\n";
               ?>
            </select><br />
            in Stock: <?php echo $Quantity?>
            <input type='submit' value='AddToCart' />
          </form>
            
        <?php
      }
        ?>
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
