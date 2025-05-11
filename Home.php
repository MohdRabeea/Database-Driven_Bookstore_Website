<?php
//session_start();
//if (!isset($_SESSION['ActiveUser']))
//    header("Location: login.php");
//else{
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
//}
?>
<html>
<body>
  <table align='center' width='500'>
    <caption><a href='viewcart.php'>View Cart</caption>
  <?php
  while($details=$Books->fetch(PDO::FETCH_ASSOC)){
    extract($details);
   ?>
    <tr>
      <td>
        <img src='<?php echo $Image;?>' width='100' height='100' />
      </td>
      <td>
        Book Title: <?php echo $Title;?> <br />
        Book Price: BD <?php echo $Price;?>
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
</body>
</html>
