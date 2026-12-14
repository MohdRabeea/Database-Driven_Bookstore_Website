<?php
require("CheckAdminLoggedIn.php");
$msg="";
$exist = false;
try{
    require("DB_Connection.php");
    if (isset($_POST['add'])){
        $image = trim($_POST['image']);
        $isbn = trim($_POST['isbn']);
        $title = trim($_POST['title']);
        $author = trim($_POST['author']);
        $description = trim($_POST['description']);
        $price = trim($_POST['price']);
        $quantity = trim($_POST['quantity']);
        if ($image =="" || $isbn =="" || $title =="" || $author =="" 
            || $description =="" || $price =="" || $quantity=="")
        $msg = "Missing field!";
        else if (!preg_match("/^[0-9]{13}$/",$isbn))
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
            $sql = "INSERT INTO  books(ISBN,Title,Author,Description,Image,Price,Quantity)
                    VALUES (:isbn,:title,:author,:desc,:img,:price,:qty)";
            $stmt = $db->prepare($sql);
            $stmt ->bindValue(':isbn',$isbn);
            $stmt ->bindValue(':title',$title);    
            $stmt ->bindValue(':author',$author);    
            $stmt ->bindValue(':desc',$description);    
            $stmt ->bindValue(':img',$image);            
            $stmt ->bindValue(':price',$price);
            $stmt ->bindValue(':qty',$quantity);
            $stmt ->execute();
            header("Location: AdminDashboard.php");
            $db = null;
            exit();
        }
    }
    }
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
    <title>Add Book</title>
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
        <h2 class="card-title">Add a Book</h2>
        <label for="image">Image (path): </label>
        <input type="text" name="image" id="image" required>
        <label for="isbn">ISBN: </label>
        <input type="text" name="isbn" id="isbn" required>
        <label for="title">Title: </label>
        <input type="text" name="title" id="title" required>
        <label for="author">Author: </label>
        <input type="text" name="author" id="author" required>     
        <label for="description">Description: </label>
        <textarea name="description" id="description" required></textarea>
        <label for="price">Price: </label>
        <input type="number" name="price" id="price" step="0.01" min="0" required>
        <label for="qty">Quantity: </label>
        <input type="number" name="quantity" id="qty" step="1" min="0" required>
        <input type="submit" name="add" value="Add Book" id="add">
    </form>
    </div>
        <?php
        if ($msg != "")
            echo "<p class='alert alert-error'>$msg</p>";
    include("footer.php");
?>
</body>
</html>