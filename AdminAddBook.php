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
    <style> 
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
        body {
        margin-top: 30px;
        background-color: #fdfdfd;
        font-family: Arial, sans-serif;
        }

        .container {
        display: flex;
        align-items: flex-start;
        justify-content: center;
        margin-top: 50px;
        }

        form {
        background-color: rgb(255, 228, 196);
        border: 4px outset black;
        padding: 30px 40px;
        border-radius: 10px;
        box-shadow: 2px 2px 10px rgba(0, 0, 0, 0.2);
        width: 400px;
        }

        h2 {
        font-family: "Comic Sans MS", cursive, sans-serif;
        font-weight:bold;
        background-color: rgb(244, 92, 92);
        color: white;
        padding: 10px;
        text-align: center;
        margin-bottom: 20px;
        border-radius: 6px;
        }

        label {
        display: block;
        margin-bottom: 6px;
        font-weight: bold;
        }

        input[type="text"],
        input[type="password"],
        input[type="number"],
        textarea {
        width: 100%;
        padding: 10px;
        margin-bottom: 16px;
        font-size: 1rem;
        border: 1px solid #ccc;
        border-radius: 4px;
        box-sizing: border-box;
        }

        textarea {
        resize: vertical;
        min-height: 80px;
        }

        #add {
        background-color: yellow;
        padding: 12px 30px;
        font-size: 1.1rem;
        font-weight: bold;
        cursor: pointer;
        border: none;
        border-radius: 5px;
        width: 100%;
        margin-top: 10px;
        }

        #add:hover {
        background-color: gold;
        }
    </style>
</head>
<body>
    <header>
        <a href="AdminDashboard.php">Dashboard</a>
        <a href="AdminAddBook.php">Add a Book</a>
        <a href="AdminLogOut.php">Logout</a>
     </header>
    <div class="container">    
    <form method="post">
        <h2>Add a Book</h2>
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
        echo"<p style='color:red;text-align:center;font-size:18px;'>$msg</p>";
    include("footer.php");
?>
</body>
</html>