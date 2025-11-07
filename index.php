<?php
include 'nav.php';
include 'db_connect.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Canteen Menu</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 1000px;
            margin: 20px auto;
            padding: 20px;
            background-color: #f4f4f4;
        }
        .menu-item {
            background-color: white;
            padding: 15px;
            margin-bottom: 15px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .menu-item h3 {
            margin-top: 0;
            color: #333;
        }
        .price {
            color: #4CAF50;
            font-size: 18px;
            font-weight: bold;
        }
        .message {
            padding: 10px;
            border-radius: 4px;
            margin-bottom: 15px;
        }
        .error {
            background-color: #f8d7da;
            color: #721c24;
        }
        .success {
            background-color: #d4edda;
            color: #155724;
        }
        button {
            background-color: #4CAF50;
            color: white;
            padding: 8px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        button:hover {
            background-color: #45a049;
        }
        h1 {
            background-color: white;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>
    <h1>Canteen Menu</h1>

    <?php
    if (isset($_GET['error'])) {
        echo '<div class="message error">ERROR: ' . htmlspecialchars($_GET['error']) . '</div>';
    }
    if (isset($_GET['message'])) {
        echo '<div class="message success">Success! Your order has been placed.</div>';
    }

    if (isset($_SESSION['user_id'])) {
        $sql = "SELECT item_id, item_name, description, category, price FROM MenuItem WHERE is_available = TRUE";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                echo '<div class="menu-item">';
                echo '<h3>' . htmlspecialchars($row["item_name"]) . '</h3>';
                echo '<p class="price">$' . htmlspecialchars($row["price"]) . '</p>';

                echo '<form action="add_to_cart.php" method="POST">';
                echo '  <input type="hidden" name="item_id" value="' . $row["item_id"] . '">';
                echo '  <input type="number" name="quantity" value="1" min="1" style="width: 50px;">';
                echo '  <button type="submit">Add to Cart</button>';
                echo '</form>';
                echo '</div>';
            }
        }
    } else {
        echo '<p>Please <a href="login.php">log in</a> to place an order.</p>';
    }
    $conn->close();
    ?>
</body>
</html>