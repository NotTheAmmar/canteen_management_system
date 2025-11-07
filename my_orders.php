<?php
include 'nav.php'; 
include 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = (int)$_SESSION['user_id'];

$sql = "SELECT O.order_id, O.order_date, O.status, OD.quantity, OD.price_at_sale, M.item_name 
        FROM `Order` O 
        JOIN OrderDetail OD ON O.order_id = OD.order_id 
        JOIN MenuItem M ON OD.item_id = M.item_id 
        WHERE O.user_id = ? 
        ORDER BY O.order_date DESC, O.order_id DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Orders - Canteen Management</title>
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
        .order-card {
            background-color: white;
            padding: 20px;
            margin-bottom: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .order-header {
            border-bottom: 2px solid #2196F3;
            padding-bottom: 10px;
            margin-bottom: 15px;
        }
        .order-header h2 {
            margin: 0 0 5px 0;
            color: #2196F3;
        }
        .order-meta {
            color: #666;
            font-size: 14px;
        }
        .status {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 4px;
            font-weight: bold;
            font-size: 12px;
            margin-left: 10px;
        }
        .status.pending {
            background-color: #fff3cd;
            color: #856404;
        }
        .status.completed {
            background-color: #d4edda;
            color: #155724;
        }
        .status.cancelled {
            background-color: #f8d7da;
            color: #721c24;
        }
        .order-items {
            margin-top: 15px;
        }
        .order-item {
            display: flex;
            justify-content: space-between;
            padding: 10px;
            border-bottom: 1px solid #eee;
        }
        .order-item:last-child {
            border-bottom: none;
        }
        .item-name {
            flex: 1;
            color: #333;
        }
        .item-quantity {
            color: #666;
            margin: 0 15px;
        }
        .item-price {
            color: #4CAF50;
            font-weight: bold;
        }
        .order-total {
            text-align: right;
            margin-top: 15px;
            padding-top: 15px;
            border-top: 2px solid #ddd;
            font-size: 18px;
            font-weight: bold;
            color: #4CAF50;
        }
        .no-orders {
            background-color: white;
            padding: 40px;
            text-align: center;
            border-radius: 8px;
            color: #999;
        }
        .no-orders a {
            color: #2196F3;
            text-decoration: none;
        }
        .no-orders a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <h1>My Order History</h1>

    <?php
    if ($result->num_rows > 0) {
        $current_order = null;
        $order_total = 0;
        
        while($row = $result->fetch_assoc()) {
            if ($row['order_id'] != $current_order) {
                if ($current_order !== null) {
                    echo '<div class="order-total">Order Total: $' . number_format($order_total, 2) . '</div>';
                    echo '</div>'; 
                }
                
                $current_order = $row['order_id'];
                $order_total = 0;
                
                $status_class = strtolower($row['status']);
                
                echo '<div class="order-card">';
                echo '<div class="order-header">';
                echo '<h2>Order #' . htmlspecialchars($row['order_id']) . 
                     '<span class="status ' . $status_class . '">' . htmlspecialchars($row['status']) . '</span></h2>';
                echo '<div class="order-meta">Placed on ' . htmlspecialchars(date('F j, Y, g:i a', strtotime($row['order_date']))) . '</div>';
                echo '</div>';
                echo '<div class="order-items">';
            }
            
            $item_total = $row['quantity'] * $row['price_at_sale'];
            $order_total += $item_total;
            
            echo '<div class="order-item">';
            echo '<span class="item-name">' . htmlspecialchars($row['item_name']) . '</span>';
            echo '<span class="item-quantity">x' . htmlspecialchars($row['quantity']) . '</span>';
            echo '<span class="item-price">$' . number_format($item_total, 2) . '</span>';
            echo '</div>';
        }
        
        if ($current_order !== null) {
            echo '<div class="order-total">Order Total: $' . number_format($order_total, 2) . '</div>';
            echo '</div>'; 
        }
    } else {
        echo '<div class="no-orders">';
        echo '<h2>No Orders Yet</h2>';
        echo '<p>You haven\'t placed any orders yet.</p>';
        echo '<p><a href="index.php">Browse the menu to place your first order!</a></p>';
        echo '</div>';
    }
    
    $stmt->close();
    $conn->close();
    ?>
</body>
</html>
