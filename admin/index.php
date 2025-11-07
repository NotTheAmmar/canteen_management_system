<?php
include 'admin_check.php';
include '../db_connect.php';
?>

<!DOCTYPE html>
<html>

<head>
    <title>Admin Dashboard - Canteen Management</title>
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
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        .stats-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-box {
            background-color: white;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        .stat-box h3 {
            margin: 0 0 10px 0;
            color: #666;
            font-size: 14px;
            text-transform: uppercase;
        }

        .stat-box .stat-value {
            font-size: 36px;
            font-weight: bold;
            color: #2196F3;
            margin: 0;
        }

        .stat-box.revenue .stat-value {
            color: #4CAF50;
        }

        .stat-box.warning .stat-value {
            color: #FF9800;
        }

        .stat-box.warning a {
            color: #FF9800;
            text-decoration: none;
        }

        .stat-box.warning a:hover {
            text-decoration: underline;
        }

        .section {
            background-color: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }

        .section h2 {
            margin-top: 0;
            color: #333;
            border-bottom: 2px solid #2196F3;
            padding-bottom: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background-color: #2196F3;
            color: white;
            padding: 12px;
            text-align: left;
        }

        td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
        }

        tr:hover {
            background-color: #f5f5f5;
        }

        .rank {
            background-color: #FF9800;
            color: white;
            padding: 5px 10px;
            border-radius: 50%;
            font-weight: bold;
            display: inline-block;
            width: 25px;
            height: 25px;
            text-align: center;
            line-height: 25px;
        }

        .quantity {
            color: #4CAF50;
            font-weight: bold;
            font-size: 18px;
        }
    </style>
</head>

<body>
    <div class="header">
        <h1>Admin Dashboard</h1>
        <?php include 'admin_nav.php'; ?>
    </div>

    <div class="stats-container">
        <?php
        // Query 1: Sales Today
        $sql_today = "SELECT 
            SUM(OD.price_at_sale * OD.quantity) AS today_revenue,
            COUNT(DISTINCT O.order_id) AS today_orders
        FROM `Order` O
        JOIN OrderDetail OD ON O.order_id = OD.order_id
        WHERE DATE(O.order_date) = CURDATE() 
        AND O.status = 'Completed'";

        $result_today = $conn->query($sql_today);
        $today_stats = $result_today->fetch_assoc();
        $today_revenue = $today_stats['today_revenue'] ?? 0;
        $today_orders = $today_stats['today_orders'] ?? 0;
        ?>

        <div class="stat-box revenue">
            <h3>Today's Revenue</h3>
            <p class="stat-value">$<?php echo number_format($today_revenue, 2); ?></p>
        </div>

        <div class="stat-box">
            <h3>Today's Orders</h3>
            <p class="stat-value"><?php echo $today_orders; ?></p>
        </div>

        <?php
        $sql_low_stock = "SELECT COUNT(*) AS low_stock_count 
        FROM Inventory 
        WHERE quantity_in_stock <= reorder_level";

        $result_low_stock = $conn->query($sql_low_stock);
        $low_stock = $result_low_stock->fetch_assoc();
        $low_stock_count = $low_stock['low_stock_count'];
        ?>

        <div class="stat-box warning">
            <h3>Items Needing Reorder</h3>
            <p class="stat-value">
                <a href="manage_inventory.php"><?php echo $low_stock_count; ?></a>
            </p>
        </div>
    </div>

    <div class="section">
        <h2>Top 5 Items (By Quantity Sold)</h2>

        <?php
        $sql_top_items = "SELECT M.item_name, SUM(OD.quantity) AS total_sold
        FROM OrderDetail OD
        JOIN MenuItem M ON OD.item_id = M.item_id
        GROUP BY M.item_name
        ORDER BY total_sold DESC
        LIMIT 5";

        $result_top_items = $conn->query($sql_top_items);

        if ($result_top_items->num_rows > 0) {
            echo '<table>';
            echo '<thead>';
            echo '<tr>';
            echo '<th>Rank</th>';
            echo '<th>Item Name</th>';
            echo '<th>Total Quantity Sold</th>';
            echo '</tr>';
            echo '</thead>';
            echo '<tbody>';

            $rank = 1;
            while ($row = $result_top_items->fetch_assoc()) {
                echo '<tr>';
                echo '<td><span class="rank">' . $rank . '</span></td>';
                echo '<td>' . htmlspecialchars($row['item_name']) . '</td>';
                echo '<td class="quantity">' . htmlspecialchars($row['total_sold']) . '</td>';
                echo '</tr>';
                $rank++;
            }

            echo '</tbody>';
            echo '</table>';
        } else {
            echo '<p style="text-align: center; color: #999; padding: 20px;">No sales data available yet.</p>';
        }

        $conn->close();
        ?>
    </div>
</body>

</html>