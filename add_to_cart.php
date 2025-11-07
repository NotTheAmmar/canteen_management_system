<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if (!isset($_POST['item_id']) || !isset($_POST['quantity'])) {
    header("Location: index.php?error=Invalid_request");
    exit();
}

$item_id = (int)$_POST['item_id'];
$quantity = (int)$_POST['quantity'];

if ($quantity <= 0) {
    header("Location: index.php?error=Invalid_quantity");
    exit();
}

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

if (isset($_SESSION['cart'][$item_id])) {
    $_SESSION['cart'][$item_id] += $quantity;
} else {
    $_SESSION['cart'][$item_id] = $quantity;
}

header("Location: index.php?message=Item_added_to_cart");
exit();
?>
