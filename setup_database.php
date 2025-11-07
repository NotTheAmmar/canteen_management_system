<?php
include 'db_connect.php';

echo "<h1>Database Setup</h1>";
echo "<pre>";

$statements = [
    "CREATE TABLE IF NOT EXISTS User (
        user_id INT AUTO_INCREMENT PRIMARY KEY,
        user_name VARCHAR(100) NOT NULL,
        type VARCHAR(10) NOT NULL CHECK (type IN ('Customer', 'Staff')),
        email VARCHAR(100) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        phone_number VARCHAR(10) NOT NULL UNIQUE
    ) ENGINE=InnoDB",

    "CREATE TABLE IF NOT EXISTS MenuItem (
        item_id INT AUTO_INCREMENT PRIMARY KEY,
        item_name VARCHAR(100) NOT NULL,
        description TEXT,
        category VARCHAR(50) DEFAULT 'Vegetarian' CHECK (category IN ('Vegetarian', 'Non-Vegetarian', 'Beverage')),
        price DECIMAL(10, 2) NOT NULL CHECK (price > 0),
        is_available BOOLEAN DEFAULT TRUE
    ) ENGINE=InnoDB",

    "CREATE TABLE IF NOT EXISTS Inventory (
        inventory_id INT AUTO_INCREMENT PRIMARY KEY,
        item_name VARCHAR(100) NOT NULL,
        quantity_in_stock DECIMAL(10, 2) NOT NULL,
        reorder_level DECIMAL(10, 2),
        supplier VARCHAR(100)
    ) ENGINE=InnoDB",

    "CREATE TABLE IF NOT EXISTS Recipe (
        item_id INT NOT NULL,
        inventory_id INT NOT NULL,
        quantity_required DECIMAL(10, 2) NOT NULL,
        PRIMARY KEY (item_id, inventory_id),
        FOREIGN KEY (item_id) REFERENCES MenuItem(item_id),
        FOREIGN KEY (inventory_id) REFERENCES Inventory(inventory_id)
    ) ENGINE=InnoDB",

    "CREATE TABLE IF NOT EXISTS `Order` (
        order_id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        order_date DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        status VARCHAR(10) NOT NULL CHECK (status IN ('Pending', 'Completed', 'Cancelled')),
        type VARCHAR(10) NOT NULL CHECK (type IN ('Online', 'Offline')),
        FOREIGN KEY (user_id) REFERENCES User(user_id)
    ) ENGINE=InnoDB",

    "CREATE TABLE IF NOT EXISTS OrderDetail (
        order_id INT NOT NULL,
        item_id INT NOT NULL,
        quantity INT NOT NULL,
        price_at_sale DECIMAL(10, 2) NOT NULL,
        PRIMARY KEY (order_id, item_id),
        FOREIGN KEY (order_id) REFERENCES `Order`(order_id),
        FOREIGN KEY (item_id) REFERENCES MenuItem(item_id)
    ) ENGINE=InnoDB",

    "CREATE TABLE IF NOT EXISTS Payment (
        payment_id INT AUTO_INCREMENT PRIMARY KEY,
        order_id INT NOT NULL,
        payment_date DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        method VARCHAR(20) NOT NULL CHECK (method IN ('UPI', 'Cash', 'Card')),
        amount DECIMAL(10, 2) NOT NULL,
        status VARCHAR(10) NOT NULL CHECK (status IN ('Success', 'Failed')),
        FOREIGN KEY (order_id) REFERENCES `Order`(order_id)
    ) ENGINE=InnoDB"
];

foreach ($statements as $index => $sql) {
    if ($conn->query($sql)) {
        echo "Statement " . ($index + 1) . " executed successfully\n";
    } else {
        echo "Error in statement " . ($index + 1) . ": " . $conn->error . "\n";
    }
}

echo "\n--- Creating Triggers ---\n";

$conn->query("DROP TRIGGER IF EXISTS CheckStockBeforeSale");
$conn->query("DROP TRIGGER IF EXISTS UpdateInventoryAfterSale");

$trigger1 = "CREATE TRIGGER CheckStockBeforeSale
BEFORE INSERT ON OrderDetail
FOR EACH ROW
BEGIN
    DECLARE insufficient_stock_count INT;

    SELECT COUNT(*) INTO insufficient_stock_count
    FROM Recipe R
    JOIN Inventory I ON R.inventory_id = I.inventory_id
    WHERE R.item_id = NEW.item_id
      AND I.quantity_in_stock < (R.quantity_required * NEW.quantity);

    IF insufficient_stock_count > 0 THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Insufficient stock to fulfill this order.';
    END IF;
END";

if ($conn->query($trigger1)) {
    echo "✓ Trigger 'CheckStockBeforeSale' created\n";
} else {
    echo "✗ Error creating CheckStockBeforeSale: " . $conn->error . "\n";
}

$trigger2 = "CREATE TRIGGER UpdateInventoryAfterSale
AFTER INSERT ON OrderDetail
FOR EACH ROW
BEGIN
    UPDATE Inventory I
    JOIN Recipe R ON I.inventory_id = R.inventory_id
    SET I.quantity_in_stock = I.quantity_in_stock - (R.quantity_required * NEW.quantity)
    WHERE R.item_id = NEW.item_id;
END";

if ($conn->query($trigger2)) {
    echo "Trigger 'UpdateInventoryAfterSale' created\n";
} else {
    echo "Error creating UpdateInventoryAfterSale: " . $conn->error . "\n";
}

echo "\n--- Creating View ---\n";

$conn->query("DROP VIEW IF EXISTS V_Sales_Summary");
$view = "CREATE VIEW V_Sales_Summary AS
SELECT
    O.order_id,
    U.user_name,
    O.order_date,
    O.status,
    (SELECT SUM(price_at_sale * quantity)
     FROM OrderDetail OD
     WHERE OD.order_id = O.order_id) AS total_amount
FROM `Order` O
JOIN User U ON O.user_id = U.user_id
WHERE O.status = 'Completed'";

if ($conn->query($view)) {
    echo "✓ View 'V_Sales_Summary' created\n";
} else {
    echo "✗ Error creating view: " . $conn->error . "\n";
}

echo "\n--- Creating Stored Procedures ---\n";

$conn->query("DROP PROCEDURE IF EXISTS PlaceNewOrder");
$proc1 = "CREATE PROCEDURE PlaceNewOrder(
    IN in_user_id INT,
    IN in_item_id INT,
    IN in_quantity INT,
    IN in_order_type VARCHAR(10)
)
BEGIN
    DECLARE item_price DECIMAL(10, 2);
    DECLARE new_order_id INT;

    DECLARE EXIT HANDLER FOR SQLEXCEPTION
    BEGIN
        ROLLBACK;
        RESIGNAL;
    END;

    START TRANSACTION;

    SELECT price INTO item_price FROM MenuItem
    WHERE item_id = in_item_id;

    INSERT INTO `Order` (user_id, status, type, order_date)
    VALUES (in_user_id, 'Pending', in_order_type, NOW());

    SET new_order_id = LAST_INSERT_ID();

    INSERT INTO OrderDetail (order_id, item_id, quantity, price_at_sale)
    VALUES (new_order_id, in_item_id, in_quantity, item_price);

    COMMIT;
END";

if ($conn->query($proc1)) {
    echo "Stored procedure 'PlaceNewOrder' created\n";
} else {
    echo "Error creating PlaceNewOrder: " . $conn->error . "\n";
}

$conn->query("DROP PROCEDURE IF EXISTS sp_Checkout");
$proc2 = "CREATE PROCEDURE sp_Checkout(
    IN in_user_id INT,
    IN in_order_type VARCHAR(10),
    IN in_cart_json JSON
)
BEGIN
    DECLARE new_order_id INT;
    DECLARE v_index INT DEFAULT 0;
    DECLARE v_length INT;
    DECLARE v_item_id INT;
    DECLARE v_quantity INT;
    DECLARE v_price DECIMAL(10,2);

    DECLARE EXIT HANDLER FOR SQLEXCEPTION
    BEGIN
        ROLLBACK;
        RESIGNAL;
    END;

    START TRANSACTION;

    INSERT INTO `Order` (user_id, order_date, status, type)
    VALUES (in_user_id, NOW(), 'Pending', in_order_type);

    SET new_order_id = LAST_INSERT_ID();

    SET v_length = JSON_LENGTH(in_cart_json);

    WHILE v_index < v_length DO
        SET v_item_id = JSON_UNQUOTE(JSON_EXTRACT(in_cart_json, CONCAT('$[', v_index, '].item_id')));
        SET v_quantity = JSON_UNQUOTE(JSON_EXTRACT(in_cart_json, CONCAT('$[', v_index, '].quantity')));

        SELECT price INTO v_price
        FROM MenuItem
        WHERE item_id = v_item_id;

        INSERT INTO OrderDetail (order_id, item_id, quantity, price_at_sale)
        VALUES (new_order_id, v_item_id, v_quantity, v_price);

        SET v_index = v_index + 1;
    END WHILE;

    COMMIT;
END";

if ($conn->query($proc2)) {
    echo "✓ Stored procedure 'sp_Checkout' created\n";
} else {
    echo "✗ Error creating sp_Checkout: " . $conn->error . "\n";
}

echo "\n--- Inserting Sample Menu Items ---\n";

$result = $conn->query("SELECT COUNT(*) as count FROM MenuItem");
$row = $result->fetch_assoc();

if ($row['count'] == 0) {
    $menu_items = [
        "INSERT INTO MenuItem (item_name, description, category, price, is_available) VALUES
        ('Vegetable Burger', 'Fresh veggie patty with lettuce, tomato, and special sauce', 'Vegetarian', 5.99, 1),
        ('Margherita Pizza', 'Classic pizza with tomato sauce, mozzarella, and fresh basil', 'Vegetarian', 8.50, 1),
        ('Garden Salad', 'Mixed greens with cucumber, tomato, carrots, and vinaigrette', 'Vegetarian', 4.50, 1),
        ('Vegetable Pasta', 'Penne pasta with mixed vegetables in tomato sauce', 'Vegetarian', 7.25, 1)",
        
        "INSERT INTO MenuItem (item_name, description, category, price, is_available) VALUES
        ('Chicken Burger', 'Grilled chicken breast with lettuce, tomato, and mayo', 'Non-Vegetarian', 6.99, 1),
        ('Beef Sandwich', 'Tender beef slices with cheese and BBQ sauce', 'Non-Vegetarian', 7.50, 1),
        ('Chicken Wings', '6 pieces of crispy fried chicken wings with dipping sauce', 'Non-Vegetarian', 8.99, 1)",
        
        "INSERT INTO MenuItem (item_name, description, category, price, is_available) VALUES
        ('Fresh Orange Juice', 'Freshly squeezed orange juice', 'Beverage', 3.50, 1),
        ('Coffee', 'Hot brewed coffee', 'Beverage', 2.50, 1),
        ('Iced Tea', 'Refreshing iced tea with lemon', 'Beverage', 2.99, 1)"
    ];

    foreach ($menu_items as $sql) {
        if ($conn->query($sql)) {
            echo "✓ Menu items inserted\n";
        } else {
            echo "✗ Error inserting menu items: " . $conn->error . "\n";
        }
    }
} else {
    echo "ℹ Menu items already exist, skipping insertion\n";
}

echo "\n</pre>";
echo "<h2 style='color: green;'>Database setup complete!</h2>";
echo "<p><a href='register.php'>Register an account</a> | <a href='login.php'>Login</a> | <a href='index.php'>Go to Menu</a></p>";

$conn->close();
?>
