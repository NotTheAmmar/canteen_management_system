<?php
session_start();
?>

<div class="main-nav">
    <div class="nav-container">
        <div class="nav-left">
            <h2 style="margin: 0; color: #333;">Canteen System</h2>
        </div>
        <div class="nav-right">
            <?php if (isset($_SESSION['user_id'])): ?>
                <span class="welcome-text">Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</span>
                <a href="index.php" class="nav-link">Menu</a>
                <?php 
                $cart_count = isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0;
                ?>
                <a href="cart.php" class="nav-link cart-link">
                    View Cart <?php if ($cart_count > 0): ?>(<?php echo $cart_count; ?>)<?php endif; ?>
                </a>
                <a href="my_orders.php" class="nav-link">My Orders</a>
                
                <?php if ($_SESSION['user_type'] == 'Staff'): ?>
                    <a href="admin/index.php" class="nav-link admin-link">Admin Panel</a>
                <?php endif; ?>
                
                <a href="logout.php" class="nav-link logout-link">Logout</a>
            <?php else: ?>
                <a href="login.php" class="nav-link">Login</a>
                <a href="register.php" class="nav-link">Register</a>
            <?php endif; ?>
        </div>
    </div>
</div>

<style>
    .main-nav {
        background-color: white;
        padding: 15px 20px;
        border-radius: 8px;
        margin-bottom: 20px;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }
    .nav-container {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .nav-left {
        flex: 1;
    }
    .nav-right {
        display: flex;
        align-items: center;
        gap: 15px;
    }
    .welcome-text {
        color: #555;
        margin-right: 10px;
    }
    .nav-link {
        padding: 8px 16px;
        background-color: #2196F3;
        color: white;
        text-decoration: none;
        border-radius: 4px;
        font-size: 14px;
    }
    .nav-link:hover {
        background-color: #0b7dda;
    }
    .nav-link.admin-link {
        background-color: #FF9800;
    }
    .nav-link.admin-link:hover {
        background-color: #e68900;
    }
    .nav-link.logout-link {
        background-color: #f44336;
    }
    .nav-link.logout-link:hover {
        background-color: #da190b;
    }
    .nav-link.cart-link {
        background-color: #4CAF50;
        font-weight: bold;
    }
    .nav-link.cart-link:hover {
        background-color: #45a049;
    }
</style>
