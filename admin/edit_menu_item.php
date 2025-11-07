<?php
include 'admin_check.php';
include '../db_connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $item_id = (int)$_POST['item_id'];
    $item_name = trim($_POST['item_name']);
    $description = trim($_POST['description']);
    $category = trim($_POST['category']);
    $price = (float)$_POST['price'];
    
    if (empty($item_name) || empty($category) || $price <= 0) {
        $error = "Item name, category, and valid price are required.";
    } else {
        $stmt = $conn->prepare("UPDATE MenuItem SET item_name = ?, description = ?, category = ?, price = ? WHERE item_id = ?");
        $stmt->bind_param("sssdi", $item_name, $description, $category, $price, $item_id);
        
        if ($stmt->execute()) {
            $stmt->close();
            $conn->close();
            header("Location: manage_menu.php?message=Item_updated_successfully");
            exit();
        } else {
            $error = "Failed to update item: " . $stmt->error;
        }
        $stmt->close();
    }
}

if (!isset($_GET['id'])) {
    header("Location: manage_menu.php");
    exit();
}

$item_id = (int)$_GET['id'];

$stmt = $conn->prepare("SELECT * FROM MenuItem WHERE item_id = ?");
$stmt->bind_param("i", $item_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    $stmt->close();
    $conn->close();
    header("Location: manage_menu.php");
    exit();
}

$item = $result->fetch_assoc();
$item_name = $item['item_name'];
$description = $item['description'];
$category = $item['category'];
$price = $item['price'];

$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Menu Item - Admin Panel</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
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
            padding: 30px;
            border-radius: 8px;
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
        .cancel-btn {
            background-color: #f44336;
            margin-left: 10px;
        }
        .cancel-btn:hover {
            background-color: #da190b;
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
    </style>
</head>
<body>
    <div class="header">
        <h1>Edit Menu Item</h1>
        <?php include 'admin_nav.php'; ?>
    </div>

    <?php if (isset($error)): ?>
        <div class="message error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <div class="form-container">
        <h2>Update Item Details</h2>
        <form method="POST" action="edit_menu_item.php">
            <input type="hidden" name="item_id" value="<?php echo $item_id; ?>">
            
            <div class="form-group">
                <label for="item_name">Item Name:</label>
                <input type="text" id="item_name" name="item_name" value="<?php echo htmlspecialchars($item_name); ?>" required>
            </div>
            
            <div class="form-group">
                <label for="description">Description:</label>
                <textarea id="description" name="description"><?php echo htmlspecialchars($description); ?></textarea>
            </div>
            
            <div class="form-group">
                <label for="category">Category:</label>
                <select id="category" name="category" required>
                    <option value="">-- Select Category --</option>
                    <option value="Vegetarian" <?php echo ($category == 'Vegetarian') ? 'selected' : ''; ?>>Vegetarian</option>
                    <option value="Non-Vegetarian" <?php echo ($category == 'Non-Vegetarian') ? 'selected' : ''; ?>>Non-Vegetarian</option>
                    <option value="Beverage" <?php echo ($category == 'Beverage') ? 'selected' : ''; ?>>Beverage</option>
                </select>
            </div>
            
            <div class="form-group">
                <label for="price">Price ($):</label>
                <input type="number" id="price" name="price" step="0.01" min="0.01" value="<?php echo htmlspecialchars($price); ?>" required>
            </div>
            
            <button type="submit">Update Item</button>
            <a href="manage_menu.php"><button type="button" class="cancel-btn">Cancel</button></a>
        </form>
    </div>
</body>
</html>
