<?php
if (isset($_POST['btn2'])){
    header('location:Home.php');
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Results - The Gateway of Knowledge</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div style="text-align: center; margin-top: 20px;" class="Search">
        <form method="post">
            <input type="text" name="query" placeholder="Search the library...">
            <input type="submit" name='btn' value="Search">
            <input type="submit" name='btn2' value="Return To Home Page">
        </form>
    </div>
    <main>
        <div class="book-container">
            <?php
            try {
                require('connection.php');
                if (isset($_POST['btn']) && isset($_POST['query'])) {
                    $searchQuery = $_POST['query'];
                    $sql = "SELECT Bid,ISBN,Title FROM books WHERE Title LIKE :query";
                    $stmt = $db->prepare($sql);
                    $stmt->bindValue(':query', '%' . $searchQuery . '%', PDO::PARAM_STR);
                    $stmt->execute();
                } else {
                    $sql = "SELECT Bid,ISBN,Title FROM books";
                    $stmt = $db->prepare($sql);
                    $stmt->execute();
                }
                if ($stmt->rowCount() > 0) {
                    while($row = $stmt->fetch(PDO::FETCH_ASSOC)){
                        echo "<div class='book'>";
                        echo "<a href='book.php?ISBN=".$row['ISBN']."&num=".$row['Bid']."'><img src='img/placeholder".$row['Bid'].".jpg' alt='Book ".$row['Bid']."' style='width: 100px; height: 150px;'></a><br>";
                        echo "<span>".$row['Title']."</span>";
                        echo "</div>";
                      }
                    } else {
                      echo "<div class='book'>";
                      echo "There is No Books Available Now!";
                      echo "</div>";
                    }
                
            } catch (PDOException $e) {
                die($e->getMessage());
            }
            
            ?>
        </div>
    </main>
</body>

</html>
