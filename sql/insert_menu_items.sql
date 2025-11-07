-- Vegetarian Items
INSERT INTO MenuItem (item_name, description, category, price, is_available) VALUES
('Vegetable Burger', 'Fresh veggie patty with lettuce, tomato, and special sauce', 'Vegetarian', 5.99, 1),
('Margherita Pizza', 'Classic pizza with tomato sauce, mozzarella, and fresh basil', 'Vegetarian', 8.50, 1),
('Garden Salad', 'Mixed greens with cucumber, tomato, carrots, and vinaigrette', 'Vegetarian', 4.50, 1),
('Vegetable Pasta', 'Penne pasta with mixed vegetables in tomato sauce', 'Vegetarian', 7.25, 1);

-- Non-Vegetarian Items
INSERT INTO MenuItem (item_name, description, category, price, is_available) VALUES
('Chicken Burger', 'Grilled chicken breast with lettuce, tomato, and mayo', 'Non-Vegetarian', 6.99, 1),
('Beef Sandwich', 'Tender beef slices with cheese and BBQ sauce', 'Non-Vegetarian', 7.50, 1),
('Chicken Wings', '6 pieces of crispy fried chicken wings with dipping sauce', 'Non-Vegetarian', 8.99, 1);

-- Beverages
INSERT INTO MenuItem (item_name, description, category, price, is_available) VALUES
('Fresh Orange Juice', 'Freshly squeezed orange juice', 'Beverage', 3.50, 1),
('Coffee', 'Hot brewed coffee', 'Beverage', 2.50, 1),
('Iced Tea', 'Refreshing iced tea with lemon', 'Beverage', 2.99, 1);
