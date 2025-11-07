<div class="nav-links">
    <a href="../index.php" class="home">Back to Menu</a>
    <a href="index.php">Dashboard</a>
    <a href="manage_orders.php">Manage Orders <span id="order-notify-badge" style="display:none;"></span></a>
    <a href="manage_menu.php">Manage Menu</a>
</div>

<style>
    .nav-links {
        margin-bottom: 20px;
    }
    .nav-links a {
        margin-right: 10px;
        padding: 10px 20px;
        background-color: #2196F3;
        color: white;
        text-decoration: none;
        border-radius: 4px;
        display: inline-block;
    }
    .nav-links a:hover {
        background-color: #0b7dda;
    }
    .nav-links a.home {
        background-color: #4CAF50;
    }
    .nav-links a.home:hover {
        background-color: #45a049;
    }
    #order-notify-badge {
        background-color: red;
        color: white;
        border-radius: 50%;
        padding: 2px 6px;
        font-size: 12px;
        font-weight: bold;
        vertical-align: top;
        margin-left: 5px;
    }
</style>

<script>
function checkNewOrders() {
    fetch('check_new_orders.php')
        .then(response => response.json())
        .then(data => {
            const badge = document.getElementById('order-notify-badge');
            if (data.pending_count > 0) {
                badge.textContent = data.pending_count;
                badge.style.display = 'inline-block';
            } else {
                badge.style.display = 'none';
            }
        })
        .catch(error => console.error('Error checking for new orders:', error));
}

checkNewOrders();

setInterval(checkNewOrders, 30000);
</script>
