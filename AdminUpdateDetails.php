<?php
require("CheckAdminLoggedIn.php");
$msg="";
$exist = false;
    try{
    require("DB_Connection.php");
    if (isset($_POST['update'])){
        $ISBN = $_POST['ISBN'];
        $sql = "SELECT * FROM books WHERE ISBN = '$ISBN'";
        $row = $db->query($sql);
        $_SESSION['bookInfo'] = $row->fetch(PDO::FETCH_ASSOC);
    }    
    if (isset($_POST['updateBook'])){
        $new_image = trim($_POST['New_image']);
        $new_isbn = trim($_POST['New_isbn']);
        $new_title = trim($_POST['New_title']);
        $new_author = trim($_POST['New_author']);
        $new_description = trim($_POST['New_description']);
        $new_price = trim($_POST['New_price']);
        $new_quantity = trim($_POST['New_quantity']);
        if ($new_image =="" || $new_isbn =="" || $new_title =="" || $new_author =="" 
            || $new_description =="" || $new_price =="" || $new_quantity=="")
        $msg = "Missing field!";
        else if (!preg_match("/^[0-9]{13}$/",$new_isbn))
        $msg = "ISBN should be 13 digits!";
        else{
            $sql = "SELECT ISBN FROM books";
            $row = $db->query($sql);
            while (($ISBN = $row->fetchColumn()) && !$exist){
            if ($isbn == $ISBN){
                $msg = "Book already exists!";
                $exist = true;
            }
            }
        if (!$exist){
            $sql = "UPDATE books SET ISBN = :isbn,Title=:title,Author=:author
                    ,Description = :desc,Image=:img,Price =:price,Quantity=:qty
                    WHERE ISBN = :isbn";
            $stmt = $db->prepare($sql);
            $stmt ->bindValue(':isbn',$new_isbn);
            $stmt ->bindValue(':title',$new_title);    
            $stmt ->bindValue(':author',$new_author);    
            $stmt ->bindValue(':desc',$new_description);    
            $stmt ->bindValue(':img',$new_image);            
            $stmt ->bindValue(':price',$new_price);
            $stmt ->bindValue(':qty',$new_quantity);
            $stmt ->execute();
            unset($_SESSION['$bookInfo']);
            header("Location: AdminDashboard.php");
            $db = null;
            exit();
        }
    }
    }
    if (isset($_SESSION['bookInfo']))
        extract($_SESSION['bookInfo']);
    $db = null;    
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
    <title>Update book</title>
    <link rel="stylesheet" href="style/style.css">
</head>
<body class="theme-admin">
    <header class="site-header">
        <span class="brand">Bookstore Admin</span>
        <nav>
          <a class="nav-link" href="AdminDashboard.php">Dashboard</a>
          <a class="nav-link" href="AdminAddBook.php">Add a Book</a>
          <a class="nav-link" href="AdminLogOut.php">Logout</a>
        </nav>
     </header>
    <div class="center-hero">
    <form method="post" class="card auth-card">
        <h2 class="card-title">Update Book Details</h2>
        <p>Update book: <?php echo $Title?></p>
        <label for="image">Image (path): </label>
        <input type="text" name="New_image" id="image" value="<?php echo $Image?>" required>
        <label for="isbn">ISBN: </label>
        <input type="text" name="New_isbn" id="isbn" value="<?php echo $ISBN?>" required>
        <label for="title">Title: </label>
        <input type="text" name="New_title" id="title" value="<?php echo $Title?>" required>
        <label for="author">Author: </label>
        <input type="text" name="New_author" id="author" value="<?php echo $Author?>" required>     
        <label for="description">Description: </label>
        <textarea name="New_description" id="description" required><?php echo $Description?></textarea>
        <label for="price">Price: </label>
        <input type="number" name="New_price" id="price" value="<?php echo $Price?>" step="0.01" min="0" required>
        <label for="qty">Quantity: </label>
        <input type="number" name="New_quantity" id="qty" value="<?php echo $Quantity?>" step="1" min="0"required>
        <input type="submit" name="updateBook" value="Update Details" id="update">
    </form>
    </div>
        <?php
        if ($msg != "")
            echo "<p class='alert alert-error'>$msg</p>";
    include("footer.php");
?>
</body>
</html>