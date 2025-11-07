DELIMITER $$

DROP PROCEDURE IF EXISTS sp_Checkout$$

CREATE PROCEDURE sp_Checkout(
    IN in_user_id INT,
    IN in_order_type VARCHAR(10),
    IN in_cart_json TEXT
)
BEGIN
    DECLARE new_order_id INT;
    DECLARE v_item_id INT;
    DECLARE v_quantity INT;
    DECLARE v_price DECIMAL(10,2);
    DECLARE done INT DEFAULT 0;
    
    DECLARE cart_cursor CURSOR FOR 
        SELECT 
            JSON_UNQUOTE(JSON_EXTRACT(item, '$.item_id')) AS item_id,
            JSON_UNQUOTE(JSON_EXTRACT(item, '$.quantity')) AS quantity
        FROM JSON_TABLE(
            in_cart_json,
            '$[*]' COLUMNS(
                item JSON PATH '$'
            )
        ) AS items;
    
    DECLARE CONTINUE HANDLER FOR NOT FOUND SET done = 1;
    
    DECLARE EXIT HANDLER FOR SQLEXCEPTION
    BEGIN
        ROLLBACK;
        RESIGNAL;
    END;
    
    START TRANSACTION;
    
    INSERT INTO ```Order``` (user_id, order_date, status, type)
    VALUES (in_user_id, NOW(), 'Pending', in_order_type);
    
    SET new_order_id = LAST_INSERT_ID();
    
    OPEN cart_cursor;
    
    cart_loop: LOOP
        FETCH cart_cursor INTO v_item_id, v_quantity;
        
        IF done THEN
            LEAVE cart_loop;
        END IF;
        
        SELECT price INTO v_price 
        FROM MenuItem 
        WHERE item_id = v_item_id;
        
        INSERT INTO OrderDetail (order_id, item_id, quantity, price_at_sale)
        VALUES (new_order_id, v_item_id, v_quantity, v_price);
        
    END LOOP cart_loop;
    
    CLOSE cart_cursor;
    
    COMMIT;
    
END$$

DELIMITER ;
