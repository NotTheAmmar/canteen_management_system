<?php
include 'admin_check.php';
include '../db_connect.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Payments - Admin Panel</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 1400px;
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
        .amount {
            color: #4CAF50;
            font-weight: bold;
            font-size: 16px;
        }
        .status-badge {
            padding: 5px 12px;
            border-radius: 4px;
            font-weight: bold;
            font-size: 12px;
            display: inline-block;
        }
        .status-badge.success {
            background-color: #d4edda;
            color: #155724;
        }
        .status-badge.failed {
            background-color: #f8d7da;
            color: #721c24;
        }
        .payment-id {
            font-weight: bold;
            color: #2196F3;
        }
        .order-link {
            color: #FF9800;
            text-decoration: none;
            font-weight: bold;
        }
        .order-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>View Payments</h1>
        <?php include 'admin_nav.php'; ?>
    </div>

    <table>
        <thead>
            <tr>
                <th>Payment ID</th>
                <th>Payment Date</th>
                <th>Order ID</th>
                <th>Customer Name</th>
                <th>Amount</th>
                <th>Method</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $sql = "SELECT P.*, U.user_name 
                    FROM Payment P 
                    JOIN `Order` O ON P.order_id = O.order_id 
                    JOIN User U ON O.user_id = U.user_id 
                    ORDER BY P.payment_date DESC";
            
            $result = $conn->query($sql);
            
            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo '<tr>';
                    echo '<td class="payment-id">#' . htmlspecialchars($row['payment_id']) . '</td>';
                    echo '<td>' . htmlspecialchars(date('M j, Y g:i A', strtotime($row['payment_date']))) . '</td>';
                    echo '<td><a href="manage_orders.php" class="order-link">#' . htmlspecialchars($row['order_id']) . '</a></td>';
                    echo '<td>' . htmlspecialchars($row['user_name']) . '</td>';
                    echo '<td class="amount">$' . number_format($row['amount'], 2) . '</td>';
                    echo '<td>' . htmlspecialchars($row['method']) . '</td>';
                    
                    // Status badge
                    $status = $row['status'];
                    $status_class = strtolower($status);
                    echo '<td><span class="status-badge ' . $status_class . '">' . htmlspecialchars($status) . '</span></td>';
                    
                    echo '</tr>';
                }
            } else {
                echo '<tr><td colspan="7" style="text-align: center; padding: 30px; color: #999;">No payments found.</td></tr>';
            }
            
            $conn->close();
            ?>
        </tbody>
    </table>
</body>
</html>
