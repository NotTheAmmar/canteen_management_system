<?php
include 'nav.php';
include 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Shopping Cart - Canteen Management</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 1000px;
            margin: 20px auto;
            padding: 20px;
            background-color: #f4f4f4;
        }
        h1 {
            background-color: white;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .cart-container {
            background-color: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th {
            background-color: #2196F3;
            color: white;
            padding: 15px;
            text-align: left;
        }
        td {
            padding: 12px 15px;
            border-bottom: 1px solid #ddd;
        }
        tr:hover {
            background-color: #f5f5f5;
        }
        .total-row {
            font-weight: bold;
            font-size: 18px;
            background-color: #f0f0f0;
        }
        .total-row td {
            border-bottom: none;
            padding: 20px 15px;
        }
        .cart-actions {
            display: flex;
            justify-content: space-between;
            margin-top: 20px;
        }
        .btn {
            padding: 12px 25px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            text-decoration: none;
            display: inline-block;
        }
        .btn-checkout {
            background-color: #4CAF50;
            color: white;
        }
        .btn-checkout:hover {
            background-color: #45a049;
        }
        .btn-empty {
            background-color: #f44336;
            color: white;
        }
        .btn-empty:hover {
            background-color: #da190b;
        }
        .btn-continue {
            background-color: #2196F3;
            color: white;
        }
        .btn-continue:hover {
            background-color: #0b7dda;
        }
        .empty-cart {
            text-align: center;
            padding: 60px 20px;
            color: #999;
        }
        .empty-cart h2 {
            color: #666;
        }
        .empty-cart a {
            color: #2196F3;
            text-decoration: none;
        }
        .empty-cart a:hover {
            text-decoration: underline;
        }
        .price {
            color: #4CAF50;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <h1>Shopping Cart</h1>

    <?php if (isset($_GET['error'])): ?>
        <div style="background-color: #f8d7da; color: #721c24; padding: 10px; border-radius: 4px; margin-bottom: 15px;">
            ERROR: <?php echo htmlspecialchars($_GET['error']); ?>
        </div>
    <?php endif; ?>

    <div class="cart-container">
        <?php
        // Check if cart is empty
        if (empty($_SESSION['cart'])) {
            echo '<div class="empty-cart">';
            echo '<h2>Your cart is empty</h2>';
            echo '<p>Add some delicious items from our menu!</p>';
            echo '<p><a href="index.php">Browse Menu</a></p>';
            echo '</div>';
        } else {
            $item_ids = array_keys($_SESSION['cart']);
            $placeholders = implode(',', array_fill(0, count($item_ids), '?'));
            
            $sql = "SELECT item_id, item_name, price FROM MenuItem WHERE item_id IN ($placeholders)";
            $stmt = $conn->prepare($sql);
            
            $types = str_repeat('i', count($item_ids));
            $stmt->bind_param($types, ...$item_ids);
            $stmt->execute();
            $result = $stmt->get_result();
            
            $items = [];
            while ($row = $result->fetch_assoc()) {
                $items[$row['item_id']] = $row;
            }
            
            echo '<table>';
            echo '<thead>';
            echo '<tr>';
            echo '<th>Item Name</th>';
            echo '<th>Price</th>';
            echo '<th>Quantity</th>';
            echo '<th>Subtotal</th>';
            echo '</tr>';
            echo '</thead>';
            echo '<tbody>';
            
            $total_amount = 0;
            
            foreach ($_SESSION['cart'] as $item_id => $quantity) {
                if (isset($items[$item_id])) {
                    $item = $items[$item_id];
                    $subtotal = $item['price'] * $quantity;
                    $total_amount += $subtotal;
                    
                    echo '<tr>';
                    echo '<td>' . htmlspecialchars($item['item_name']) . '</td>';
                    echo '<td class="price">$' . number_format($item['price'], 2) . '</td>';
                    echo '<td>' . htmlspecialchars($quantity) . '</td>';
                    echo '<td class="price">$' . number_format($subtotal, 2) . '</td>';
                    echo '</tr>';
                }
            }
            
            echo '<tr class="total-row">';
            echo '<td colspan="3" style="text-align: right;">Total:</td>';
            echo '<td class="price">$' . number_format($total_amount, 2) . '</td>';
            echo '</tr>';
            
            echo '</tbody>';
            echo '</table>';
            
            echo '<div class="cart-actions">';
            echo '<div>';
            echo '<a href="index.php" class="btn btn-continue">Continue Shopping</a>';
            echo '</div>';
            echo '<div>';
            echo '<a href="empty_cart.php" class="btn btn-empty">Empty Cart</a>';
            echo '<form method="POST" action="checkout.php" style="display: inline; margin-left: 10px;">';
            echo '<button type="submit" class="btn btn-checkout">Proceed to Checkout</button>';
            echo '</form>';
            echo '</div>';
            echo '</div>';
            
            $stmt->close();
        }
        
        $conn->close();
        ?>
    </div>
</body>
</html>
