<?php
session_start();

// Check if user is logged in (uncomment when you implement CheckUserLoggedIn.php)
// require("CheckUserLoggedIn.php");

try {
    require("DB_Connection.php");
    
    // Validate input
    if (!isset($_POST['qty']) || !isset($_POST['book_id'])) {
        throw new Exception("Invalid request parameters");
    }
    
    $book_id = $_POST['book_id'];
    $quantity = (int)$_POST['qty'];
    
    if ($quantity <= 0) {
        throw new Exception("Invalid quantity");
    }
    
    // Check book availability
    $stmt = $db->prepare("SELECT * FROM Books WHERE BookID = ?");
    $stmt->execute([$book_id]);
    $book = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$book) {
        throw new Exception("Book not found");
    }
    
    if ($book['Quantity'] < $quantity) {
        throw new Exception("Not enough stock available");
    }
    
    // Initialize cart if not exists
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
    
    // Add item to cart or update quantity
    if (isset($_SESSION['cart'][$book_id])) {
        $_SESSION['cart'][$book_id] += $quantity;
    } else {
        $_SESSION['cart'][$book_id] = $quantity;
    }
    
    // Redirect to cart page
    header("Location: UserCart.php");
    exit();
    
} catch (Exception $ex) {
    // Handle errors
    die("Error: " . $ex->getMessage());
}