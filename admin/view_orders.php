<?php
include 'admin_check.php';
include '../db_connect.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Orders - Admin Panel</title>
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
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .nav-links {
            margin-top: 10px;
        }
        .nav-links a {
            margin-right: 15px;
            padding: 8px 15px;
            background-color: #2196F3;
            color: white;
            text-decoration: none;
            border-radius: 4px;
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
        .total {
            color: #4CAF50;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Admin Panel - View Orders</h1>
        <?php include 'admin_nav.php'; ?>
    </div>

    <table>
        <thead>
            <tr>
                <th>Customer Name</th>
                <th>Order Date</th>
                <th>Total Amount</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $sql = "SELECT user_name, order_date, total_amount FROM V_Sales_Summary ORDER BY order_date DESC";
            $result = $conn->query($sql);
            
            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo '<tr>';
                    echo '<td>' . htmlspecialchars($row['user_name']) . '</td>';
                    echo '<td>' . htmlspecialchars($row['order_date']) . '</td>';
                    echo '<td class="total">$' . htmlspecialchars(number_format($row['total_amount'], 2)) . '</td>';
                    echo '</tr>';
                }
            } else {
                echo '<tr><td colspan="3" style="text-align: center; padding: 30px; color: #999;">No orders found.</td></tr>';
            }
            
            $conn->close();
            ?>
        </tbody>
    </table>
</body>
</html>
