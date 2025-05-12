<?php
session_start();

// Check if user is logged in (uncomment when you implement CheckUserLoggedIn.php)
// require("CheckUserLoggedIn.php");

try {
    require("DB_Connection.php");
    
    // Initialize variables
    $cart_items = [];
    $total = 0;
    
    // Process cart if items exist
    if (!empty($_SESSION['cart'])) {
        // Get book details for items in cart
        $book_ids = array_keys($_SESSION['cart']);
        $placeholders = rtrim(str_repeat('?,', count($book_ids)), ',');
        
        $stmt = $db->prepare("SELECT * FROM Books WHERE BookID IN ($placeholders)");
        $stmt->execute($book_ids);
        $books = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Prepare cart items with details
        foreach ($books as $book) {
            $book_id = $book['BookID'];
            $quantity = $_SESSION['cart'][$book_id];
            $subtotal = $book['Price'] * $quantity;
            
            $cart_items[] = [
                'id' => $book_id,
                'title' => $book['Title'],
                'price' => $book['Price'],
                'quantity' => $quantity,
                'subtotal' => $subtotal,
                'image' => $book['Image']
            ];
            
            $total += $subtotal;
        }
    }
    
} catch (PDOException $ex) {
    die("Database error: " . $ex->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Shopping Cart</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }
        .container {
            width: 80%;
            margin: 20px auto;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background-color: #f2f2f2;
        }
        .cart-item-image {
            width: 80px;
            height: 100px;
            object-fit: cover;
        }
        .total {
            font-size: 1.2em;
            font-weight: bold;
            text-align: right;
        }
        .actions {
            margin-top: 20px;
            text-align: right;
        }
        .btn {
            padding: 10px 15px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }
        .btn-danger {
            background-color: #f44336;
        }
        .btn:hover {
            opacity: 0.8;
        }
    </style>
</head>
<body>
    <?php include("Includes/header.php"); ?>
    
    <div class="container">
        <h1>Your Shopping Cart</h1>
        
        <?php if (empty($cart_items)): ?>
            <p>Your cart is empty.</p>
            <a href="Home.php" class="btn">Continue Shopping</a>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Subtotal</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($cart_items as $item): ?>
                    <tr>
                        <td>
                            <img src="<?php echo htmlspecialchars($item['image']); ?>" class="cart-item-image">
                            <?php echo htmlspecialchars($item['title']); ?>
                        </td>
                        <td>BD <?php echo number_format($item['price'], 2); ?></td>
                        <td><?php echo $item['quantity']; ?></td>
                        <td>BD <?php echo number_format($item['subtotal'], 2); ?></td>
                        <td>
                            <a href="removefromcart.php?id=<?php echo $item['id']; ?>" class="btn btn-danger">Remove</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            
            <div class="total">
                Total: BD <?php echo number_format($total, 2); ?>
            </div>
            
            <div class="actions">
                <a href="Home.php" class="btn">Continue Shopping</a>
                <a href="checkout.php" class="btn">Proceed to Checkout</a>
            </div>
        <?php endif; ?>
    </div>
    
    <?php include("Includes/footer.php"); ?>
</body>
</html>