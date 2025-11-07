# Canteen Ordering System - Agent Guidelines

## Environment
- **Stack**: PHP, MySQL
- **Server**: XAMPP (Apache + MySQL on Windows)
- **Database**: `canteen_db` (localhost, user: root, no password)

## Running/Testing
- Access via: `http://localhost/canteen/canteen/index.php` (note: double `/canteen/`)
- Test manually through browser - no automated test framework
- Check MySQL logs/errors in XAMPP control panel or via phpMyAdmin

## Architecture
- **Core Pages**: `index.php` (menu), `cart.php` (shopping cart), `checkout.php`, `my_orders.php`, `login.php`, `register.php`
- **Admin Panel**: `/admin/` directory with `manage_menu.php`, `manage_orders.php`, `view_payments.php`
- **Order Processing**: Single orders via `place_order.php` (calls `PlaceNewOrder`), cart checkout via `checkout.php` (calls `sp_Checkout` with JSON cart)
- **Cart System**: Session-based (`$_SESSION['cart']`), format: `$_SESSION['cart'][$item_id] = $quantity`
- **Database Tables**: `User`, `MenuItem`, `Order`, `OrderDetail`, `Payment`, `Inventory`, `Recipe` (see `pre-requisties-queries.txt`)
- **Stored Procedures**: `PlaceNewOrder(user_id, item_id, quantity, order_type)`, `sp_Checkout(user_id, order_type, cart_json)`
- **Triggers**: `CheckStockBeforeSale` (validates inventory), `UpdateInventoryAfterSale` (updates stock after order)
- **Session**: User auth via `$_SESSION['user_id']`, `$_SESSION['user_name']`, `$_SESSION['user_type']` (Customer/Staff)
- **DB Connection**: `db_connect.php` provides `$conn` variable (mysqli)

## Code Style
- **Security**: Use `htmlspecialchars()` for all output; prepared statements (`$stmt->prepare()`, `bind_param()`) for SQL
- **Input Validation**: Cast inputs: `(int)$_POST['field']` for IDs/numbers, validate before use
- **Error Handling**: Redirect with URL params (`?error=...`, `?message=...`), display with `$_GET['error']`
- **Sessions**: Always `session_start()` at file top (or use `nav.php` which handles it)
- **Resource Management**: Close with `$stmt->close()` and `$conn->close()` before redirects/exits
- **Stored Proc Calls**: Use `CALL ProcName(?, ?, ?)` with prepared statements, handle errors via `$stmt->error`
