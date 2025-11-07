<?php
include 'admin_check.php';
include '../db_connect.php';

// Handle Create New Item form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['create_item'])) {
    $item_name = trim($_POST['item_name']);
    $description = trim($_POST['description']);
    $category = trim($_POST['category']);
    $price = (float)$_POST['price'];
    $is_available = 1; // Default to available
    
    if (empty($item_name) || empty($category) || $price <= 0) {
        $error = "Item name, category, and valid price are required.";
    } else {
        $stmt = $conn->prepare("INSERT INTO MenuItem (item_name, description, category, price, is_available) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssdi", $item_name, $description, $category, $price, $is_available);
        
        if ($stmt->execute()) {
            $success = "Menu item created successfully!";
        } else {
            $error = "Failed to create item: " . $stmt->error;
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Menu - Admin Panel</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 1200px;
            margin: 20px auto;
            padding: 20px;
            background-color: #f4f4f4;
        }
        .header {
            background-color: white;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .form-container {
            background-color: white;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .form-group {
            margin-bottom: 15px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            color: #555;
            font-weight: bold;
        }
        input[type="text"],
        input[type="number"],
        textarea,
        select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
        }
        textarea {
            resize: vertical;
            min-height: 80px;
        }
        button {
            background-color: #4CAF50;
            color: white;
            padding: 12px 25px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
        }
        button:hover {
            background-color: #45a049;
        }
        table {
            width: 100%;
            background-color: white;
            border-collapse: collapse;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            border-radius: 8px;
            overflow: hidden;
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
        .action-links a {
            margin-right: 10px;
            padding: 5px 10px;
            background-color: #FF9800;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            font-size: 14px;
        }
        .action-links a:hover {
            background-color: #e68900;
        }
        .action-links a.toggle {
            background-color: #9C27B0;
        }
        .action-links a.toggle:hover {
            background-color: #7B1FA2;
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
        .available-yes {
            color: #4CAF50;
            font-weight: bold;
        }
        .available-no {
            color: #f44336;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Admin Panel - Manage Menu</h1>
        <?php include 'admin_nav.php'; ?>
    </div>

    <?php if (isset($error)): ?>
        <div class="message error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>
    
    <?php if (isset($success)): ?>
        <div class="message success"><?php echo htmlspecialchars($success); ?></div>
    <?php endif; ?>

    <?php if (isset($_GET['message'])): ?>
        <div class="message success"><?php echo htmlspecialchars($_GET['message']); ?></div>
    <?php endif; ?>

    <div class="form-container">
        <h2>Create New Menu Item</h2>
        <form method="POST" action="manage_menu.php">
            <div class="form-group">
                <label for="item_name">Item Name:</label>
                <input type="text" id="item_name" name="item_name" required>
            </div>
            
            <div class="form-group">
                <label for="description">Description:</label>
                <textarea id="description" name="description"></textarea>
            </div>
            
            <div class="form-group">
                <label for="category">Category:</label>
                <select id="category" name="category" required>
                    <option value="">-- Select Category --</option>
                    <option value="Vegetarian">Vegetarian</option>
                    <option value="Non-Vegetarian">Non-Vegetarian</option>
                    <option value="Beverage">Beverage</option>
                </select>
            </div>
            
            <div class="form-group">
                <label for="price">Price ($):</label>
                <input type="number" id="price" name="price" step="0.01" min="0.01" required>
            </div>
            
            <button type="submit" name="create_item">Create Item</button>
        </form>
    </div>

    <h2 style="background-color: white; padding: 15px; border-radius: 8px;">All Menu Items</h2>
    <table>
        <thead>
            <tr>
                <th>Item Name</th>
                <th>Category</th>
                <th>Price</th>
                <th>Available</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $sql = "SELECT * FROM MenuItem ORDER BY category, item_name";
            $result = $conn->query($sql);
            
            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo '<tr>';
                    echo '<td>' . htmlspecialchars($row['item_name']) . '</td>';
                    echo '<td>' . htmlspecialchars($row['category']) . '</td>';
                    echo '<td>$' . htmlspecialchars(number_format($row['price'], 2)) . '</td>';
                    
                    $available = $row['is_available'] ? 'Yes' : 'No';
                    $available_class = $row['is_available'] ? 'available-yes' : 'available-no';
                    echo '<td class="' . $available_class . '">' . $available . '</td>';
                    
                    echo '<td class="action-links">';
                    echo '<a href="edit_menu_item.php?id=' . $row['item_id'] . '">Edit</a>';
                    echo '<a href="toggle_availability.php?id=' . $row['item_id'] . '&status=' . $row['is_available'] . '" class="toggle">Toggle</a>';
                    echo '</td>';
                    echo '</tr>';
                }
            } else {
                echo '<tr><td colspan="5" style="text-align: center; padding: 30px; color: #999;">No menu items found.</td></tr>';
            }
            
            $conn->close();
            ?>
        </tbody>
    </table>
</body>
</html>
