<link rel="stylesheet" href="style.css">
<div class="book-container">

<?php
session_start();

try {
    if (isset($_SESSION['admin']) && $_SESSION['admin'] == '123456789') {
        $_SESSION['first_admin'] = 'Admin';  
        $_SESSION['last_admin'] = 'User';  

        if(isset($_POST['btn2'])){
            header('location:admin.php');
            exit();
        }
        else {
        if (isset($_POST['submit'])) {
            require('connection.php');

            $reg_ISBN = '/^(978|979)\d{10}$/';
            $reg_Title = '/^[\w\s.,;:\'"()\-!?]+$/';
            $reg_Genre = '/\b(action|adventure|art|biography|business|children|comedy|comic|cookbook|crime|drama|education|fantasy|fiction|graphic novel|health|history|horror|humor|journal|math|mystery|philosophy|poetry|politics|religion|romance|science|science fiction|self-help|spirituality|sports|technology|thriller|travel|true crime)\b/i';
            $reg_Author = '/^[A-Za-z]+(?: [A-Za-z]+)?(?: [A-Za-z]+)?(?: [A-Za-z]+)?$/';
            $reg_Lang = '/^[a-zA-Z]+$/';
            $reg_Desc = '/^[a-zA-Z0-9\s.,!?()\'"-]{10,255}$/';
            $reg_Qty = '/^[1-9]\d*$/';

            $msgISBN = $msgTitle = $msgGenre = $msgAuthor = $msgLang = $msgDesc = $msgQty = '';

            if (!preg_match($reg_ISBN, $_POST['isbn'])) {
                $msgISBN = "Invalid ISBN format";
            } else {
                $isbn = $_POST['isbn'];
            }

            if (!preg_match($reg_Title, $_POST['title'])) {
                $msgTitle = "Invalid title format";
            } else {
                $title = $_POST['title'];
            }

            if (!preg_match($reg_Genre, $_POST['genre'])) {
                $msgGenre = "Invalid genre format";
            } else {
                $genre = $_POST['genre'];
            }

            if (!preg_match($reg_Author, $_POST['author'])) {
                $msgAuthor = "Invalid author format";
            } else {
                $author = $_POST['author'];
            }

            if (!preg_match($reg_Lang, $_POST['language'])) {
                $msgLang = "Invalid language format";
            } else {
                $language = $_POST['language'];
            }

            if (!preg_match($reg_Desc, $_POST['description'])) {
                $msgDesc = "Invalid description format";
            } else {
                $description = $_POST['description'];
            }

            if (!preg_match($reg_Qty, $_POST['quantity'])) {
                $msgQty = "Invalid quantity format";
            } else {
                $quantity = $_POST['quantity'];
            }

            if (empty($msgISBN) && empty($msgTitle) && empty($msgGenre) && empty($msgAuthor) && empty($msgLang) && empty($msgDesc) && empty($msgQty)) {
                $db->beginTransaction();
                try {
                    $sql = "INSERT INTO books (Bid,ISBN, Title, Genre, Author, Language, Description, Qty) 
                            VALUES (NULL,:isbn, :title, :genre, :author, :language, :description, :quantity)";
                    $stmt = $db->prepare($sql);
                    $stmt->bindParam(':isbn', $isbn);
                    $stmt->bindParam(':title', $title);
                    $stmt->bindParam(':genre', $genre);
                    $stmt->bindParam(':author', $author);
                    $stmt->bindParam(':language', $language);
                    $stmt->bindParam(':description', $description);
                    $stmt->bindParam(':quantity', $quantity);
                    $stmt->execute();

                    $db->commit();
                    echo "<h1>Book added successfully</h1>";
                    echo "<a href='Home.php' >Back to Home Page</a>";
                    echo "<a href='Admin.php' >Back to Admin Page</a>";
                } catch (PDOException $e) {
                    $db->rollBack();
                    throw $e;
                }
            }
            
        } else {
            echo "<h2>Fill the form to add the book ...</h2>";
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Book</title>
    <style>
        .error-message {
            color: red;
        }
    </style>
</head>
<body>

<h1>Add New Book</h1>

<form method="post">
    <label for="isbn">ISBN:</label>
    <input type="text" name="isbn" maxlength="13">
    <span class="error-message"><?php echo isset($msgISBN) ? $msgISBN : ''; ?></span><br>

    <label for="title">Title:</label>
    <input type="text" name="title">
    <span class="error-message"><?php echo isset($msgTitle) ? $msgTitle : ''; ?></span><br>

    <label for="genre">Genre:</label>
    <input type="text" name="genre">
    <span class="error-message"><?php echo isset($msgGenre) ? $msgGenre : ''; ?></span><br>

    <label for="author">Author:</label>
    <input type="text" name="author">
    <span class="error-message"><?php echo isset($msgAuthor) ? $msgAuthor : ''; ?></span><br>

    <label for="language">Language:</label>
    <input type="text" name="language">
    <span class="error-message"><?php echo isset($msgLang) ? $msgLang : ''; ?></span><br>

    <label for="description">Description:</label>
    <textarea name="description"></textarea>
    <span class="error-message"><?php echo isset($msgDesc) ? $msgDesc : ''; ?></span><br>

    <label for="quantity">Quantity:</label>
    <input type="number" name="quantity">
    <span class="error-message"><?php echo isset($msgQty) ? $msgQty : ''; ?></span><br>

    <input type="submit" name="submit" value="Add Book">
    <input type="submit" name="btn2" value="Admin Page">
</form>

</body>
</html>
<?php
    } else {
        echo "<h1>You do not have permission to perform these actions.</h1>";
        echo "<a href='Home.php'>Back to Home page</a>";
    
    }
} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}
?>
</div>