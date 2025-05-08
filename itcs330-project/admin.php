
</div>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin</title>
</head>
<body>
<link rel="stylesheet" href="style.css">
<div class="book-container">

<?php
session_start();
if (isset($_SESSION['admin']) && $_SESSION['admin'] == true) {
    echo '<div style="text-align: center; margin-top: 20px;">';
 
    echo '<a href="return.php" class="button">Proceed the Return</a><br>';
    echo '<a href="wipe.php" class="button">Wipe Fees</a><br>';
    echo '<a href="addNewBook.php" class="button">Add New Book</a><br>';
    echo '<a href="Home.php" class="button">Home</a><br>';
    echo '</div>';
} else {
    echo '<div style="text-align: center; margin-top: 20px;">';
    echo 'You do not have permission to perform these actions.';
    echo '</div>';
    echo '</div>';

}
?>
</body>

</html>
