<?php
//require("CheckAdminLoggedIn.php");
    $msg="";
    $Image = $ISBN = $Title = $Author = $Description = $Price = $Quantity = "";
        try{
        require("DB_Connection.php");
        if (isset($_POST['update'])){
            $ISBN = $_POST['ISBN'];
            $sql = "SELECT * FROM books WHERE ISBN = '$ISBN'";
            $row = $db->query($sql);
            $bookInfo = $row->fetch(PDO::FETCH_ASSOC);
            $Image = $bookInfo['Image'];
            $ISBN = $bookInfo['ISBN'];
            $Title = $bookInfo['Title'];
            $Author = $bookInfo['Author'];
            $Description = $bookInfo['Description'];
            $Price = $bookInfo['Price'];
            $Quantity = $bookInfo['Quantity'];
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
                header("Location: AdminDashboard.php");
                $db = null;
                exit();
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
    <title>Update book</title>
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

        #update {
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

        #update:hover {
        background-color: gold;
        }
    </style>
</head>
<body>
    <header>
        <a href="AdminDashboard.php">Dashboard</a>
        <a href="">Add a Book</a>
        <a href="AdminLogOut.php">Logout</a>
     </header>
    <div class="container">    
    <form method="post">
        <h2>Update Book Details</h2>
        <p style="font-size:18px">Update book: <?php echo $Title?></p>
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
        <input type="number" name="New_price" id="price" value="<?php echo $Price?>" step="0.01" required>
        <label for="qty">Quantity: </label>
        <input type="number" name="New_quantity" id="qty" value="<?php echo $Quantity?>" step="1" required>
        <input type="submit" name="updateBook" value="Update Details" id="update">
    </form>
    </div>
        <?php
        echo"<p style='color:red;text-align:center;font-size:18px;'>$msg</p>";
    include("footer.php");
?>
</body>
</html>