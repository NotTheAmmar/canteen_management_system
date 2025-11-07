<?php
// This script creates the sp_Checkout stored procedure
// Run this ONCE by visiting: http://localhost/canteen/install_procedure.php

include 'db_connect.php';

$sql = "
DROP PROCEDURE IF EXISTS sp_Checkout;

CREATE PROCEDURE sp_Checkout(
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

    -- Create new order
    INSERT INTO \`Order\` (user_id, order_date, status, type)
    VALUES (in_user_id, NOW(), 'Pending', in_order_type);

    SET new_order_id = LAST_INSERT_ID();

    -- Get JSON array length
    SET v_length = JSON_LENGTH(in_cart_json);

    WHILE v_index < v_length DO
        SET v_item_id = JSON_UNQUOTE(JSON_EXTRACT(in_cart_json, CONCAT('\$[', v_index, '].item_id')));
        SET v_quantity = JSON_UNQUOTE(JSON_EXTRACT(in_cart_json, CONCAT('\$[', v_index, '].quantity')));

        SELECT price INTO v_price
        FROM MenuItem
        WHERE item_id = v_item_id;

        INSERT INTO OrderDetail (order_id, item_id, quantity, price_at_sale)
        VALUES (new_order_id, v_item_id, v_quantity, v_price);

        SET v_index = v_index + 1;
    END WHILE;

    COMMIT;
END
";

if ($conn->multi_query($sql)) {
    do {
        if ($result = $conn->store_result()) {
            $result->free();
        }
    } while ($conn->more_results() && $conn->next_result());
    
    echo "<h1>Success!</h1>";
    echo "<p>The sp_Checkout stored procedure has been created successfully.</p>";
    echo "<p><a href='index.php'>Go to Menu</a></p>";
} else {
    echo "<h1>Error</h1>";
    echo "<p>Failed to create stored procedure: " . $conn->error . "</p>";
}

$conn->close();
?>
