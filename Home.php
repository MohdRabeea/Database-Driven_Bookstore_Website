<?php
    //require("CheckUserLoggedIn.php");
    try{
    require("DB_Connection.php");
    $sql = "select * from Books";
    $Books = $db->query($sql);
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
            background-color:grey;
          }
          a {
              text-decoration:none;
              color:white;
              font-size:20px;
          }
          a:hover{
              background-color:dimgray;
          }
</style>
    </head>
<body> 
  <header>
        <a href="Home.php">Home</a>
        <a href="UserCart.php.php">View Cart</a>
        <a href="logout.php">Logout</a>
        <!-- Admin login maybe? -->
  </header>
  <table align='center' width='600'>
    <!--<caption><a href='viewcart.php'>View Cart</caption> -->
  <?php
  while($details=$Books->fetch(PDO::FETCH_ASSOC)){
    extract($details);
   ?>
    <tr>
      <td>
        <img src='<?php echo $Image;?>' width='100' height='125' />
      </td>
      <td>
        Title: <?php echo $Title;?> <br />
        Price: BD <?php echo $Price;?> <br>
        Description: <?php echo $Description?>
      </td>
      <td>
        <?php
        if ($Quantity==0)
          echo "<h3 style='color:red'>Out of Stock</h3>";
        else {
         ?>
          <form method='post' action='addtocart.php'>
            Quantity:
            <select name='qty'>
              <?php
                for($i=1;$i<=$Quantity;++$i)
                  echo "<option>$i</option>\n";
               ?>
            </select><br />
            in Stock: <?php echo $Quantity?>
        </form>
            <input type='submit' value='Add to Cart' />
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
  include("Includes/footer.php");
  ?>
</body>
</html>
