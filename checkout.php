<?php
include 'nav.php';
include 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if (empty($_SESSION['cart'])) {
    header("Location: cart.php?error=Cart_is_empty");
    exit();
}

$user_id = (int)$_SESSION['user_id'];
$order_type = 'Online';

// Prepare cart data for stored procedure
// Convert cart to array format for JSON
$cart_for_db = [];
foreach ($_SESSION['cart'] as $item_id => $quantity) {
    $cart_for_db[] = [
        'item_id' => (int)$item_id,
        'quantity' => (int)$quantity
    ];
}

$cart_json = json_encode($cart_for_db);

$stmt = $conn->prepare("CALL sp_Checkout(?, ?, ?)");
$stmt->bind_param("iss", $user_id, $order_type, $cart_json);

if ($stmt->execute()) {
    unset($_SESSION['cart']);
    
    $stmt->close();
    $conn->close();
    
    header("Location: my_orders.php?message=Order_placed_successfully");
    exit();
} else {
    $error_message = $stmt->error;
    
    $stmt->close();
    $conn->close();
    
    header("Location: cart.php?error=" . urlencode($error_message));
    exit();
}
?>
