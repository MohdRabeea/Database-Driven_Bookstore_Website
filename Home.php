<?php
require("CheckUserLoggedIn.php");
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
    <h1 class="page-title">Browse Books</h1>
    <div class="book-grid">
    <?php
    while($details=$Books->fetch(PDO::FETCH_ASSOC)){
      extract($details);
     ?>
      <article class="book-card">
        <div class="book-cover">
          <img src='<?php echo $Image;?>' alt="<?php echo htmlspecialchars($Title)?>" />
        </div>
        <div class="book-body">
          <p class="book-title"><?php echo $Title?></p>
          <p class="book-author">by <?php echo $Author?></p>
          <p class="book-desc"><?php echo $Description?></p>
          <p class="book-meta">ISBN: <?php echo $ISBN?></p>
          <p class="book-price">BD <?php echo $Price?></p>
          <?php
          if ($Quantity==0)
            echo "<p class='out-of-stock'>Out of Stock</p>";
          else {
           ?>
            <form method='post' action="addtocart.php">
              <select name='qty'>
                <?php
                  for($i=1;$i<=$Quantity;++$i)
                    echo "<option>$i</option>\n";
                 ?>
              </select>
              <span class="book-meta"><?php echo $Quantity?> in stock</span>
              <input type="hidden" name="isbn" value="<?php echo $ISBN?>">
              <input type='submit' name="addtocart" value='Add To Cart' />
            </form>
          <?php
        }
          ?>
        </div>
      </article>
      <?php
    }
       ?>
    </div>
  </div>
  <?php
  include("footer.php");
  ?>
</body>
</html>
