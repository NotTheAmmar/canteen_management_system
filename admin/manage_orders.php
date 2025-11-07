<?php
include 'admin_check.php';
include '../db_connect.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Orders - Admin Panel</title>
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
        .message {
            padding: 10px;
            border-radius: 4px;
            margin-bottom: 15px;
        }
        .error {
            background-color: #f8d7da;
            color: #721c24;
        }
        .success {
            background-color: #d4edda;
            color: #155724;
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
        .status-badge {
            padding: 5px 12px;
            border-radius: 4px;
            font-weight: bold;
            font-size: 12px;
            display: inline-block;
        }
        .status-badge.pending {
            background-color: #fff3cd;
            color: #856404;
        }
        .status-badge.completed {
            background-color: #d4edda;
            color: #155724;
        }
        .status-badge.cancelled {
            background-color: #f8d7da;
            color: #721c24;
        }
        .status-form {
            display: flex;
            gap: 5px;
            align-items: center;
        }
        .status-form select {
            padding: 5px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        .status-form button {
            background-color: #4CAF50;
            color: white;
            padding: 5px 12px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 12px;
        }
        .status-form button:hover {
            background-color: #45a049;
        }
        .order-id {
            font-weight: bold;
            color: #2196F3;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Manage Orders</h1>
        <?php include 'admin_nav.php'; ?>
    </div>

    <?php if (isset($_GET['error'])): ?>
        <div class="message error"><?php echo htmlspecialchars($_GET['error']); ?></div>
    <?php endif; ?>
    
    <?php if (isset($_GET['message'])): ?>
        <div class="message success"><?php echo htmlspecialchars($_GET['message']); ?></div>
    <?php endif; ?>

    <table>
        <thead>
            <tr>
                <th>Order ID</th>
                <th>Customer Name</th>
                <th>Order Date</th>
                <th>Type</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $sql = "SELECT O.*, U.user_name 
                    FROM `Order` O 
                    JOIN User U ON O.user_id = U.user_id 
                    ORDER BY O.order_date DESC";
            
            $result = $conn->query($sql);
            
            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo '<tr>';
                    echo '<td class="order-id">#' . htmlspecialchars($row['order_id']) . '</td>';
                    echo '<td>' . htmlspecialchars($row['user_name']) . '</td>';
                    echo '<td>' . htmlspecialchars(date('M j, Y g:i A', strtotime($row['order_date']))) . '</td>';
                    echo '<td>' . htmlspecialchars($row['type']) . '</td>';
                    
                    $status = $row['status'];
                    $status_class = strtolower($status);
                    echo '<td><span class="status-badge ' . $status_class . '">' . htmlspecialchars($status) . '</span></td>';
                    
                    echo '<td>';
                    echo '<form method="POST" action="update_order_status.php" class="status-form">';
                    echo '<input type="hidden" name="order_id" value="' . $row['order_id'] . '">';
                    echo '<select name="new_status">';
                    
                    $statuses = ['Pending', 'Completed', 'Cancelled'];
                    foreach ($statuses as $s) {
                        $selected = ($s == $status) ? 'selected' : '';
                        echo '<option value="' . $s . '" ' . $selected . '>' . $s . '</option>';
                    }
                    
                    echo '</select>';
                    echo '<button type="submit">Update</button>';
                    echo '</form>';
                    echo '</td>';
                    
                    echo '</tr>';
                }
            } else {
                echo '<tr><td colspan="6" style="text-align: center; padding: 30px; color: #999;">No orders found.</td></tr>';
            }
            
            $conn->close();
            ?>
        </tbody>
    </table>
</body>
</html>
