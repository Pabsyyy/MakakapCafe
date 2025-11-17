<?php
session_start();
require_once 'config.php';

$recentOrders = $pdo->query("
    SELECT s.order_number, s.created_at, GROUP_CONCAT(CONCAT(p.product_name, ' (', si.quantity, ')') SEPARATOR ', ') as items
    FROM sales s
    LEFT JOIN sale_items si ON s.id = si.sale_id
    LEFT JOIN products p ON si.product_id = p.id
    GROUP BY s.id
    ORDER BY s.created_at DESC
    LIMIT 10
")->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kitchen Display</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background-color: #8B4513;
            color: #F5DEB3;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
        }

        .orders {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
        }

        .order {
            background: #D2B48C;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            color: #8B4513;
        }

        .order-header {
            border-bottom: 2px solid #8B4513;
            padding-bottom: 10px;
            margin-bottom: 15px;
        }

        .order-number {
            font-size: 18px;
            font-weight: bold;
            color: #8B4513;
        }

        .order-time {
            color: #A0522D;
            font-size: 14px;
        }

        .order-items {
            margin-top: 15px;
        }

        .item {
            margin-bottom: 5px;
            padding: 5px;
            background-color: #F5DEB3;
            border-radius: 4px;
            color: #8B4513;
        }

        .no-orders {
            text-align: center;
            font-size: 18px;
            color: #F5DEB3;
            grid-column: 1 / -1;
        }

        .refresh-btn {
            position: fixed;
            top: 20px;
            right: 20px;
            background: #8B4513;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        .refresh-btn:hover {
            background: #A0522D;
        }

        h1 {
            color: #F5DEB3;
        }

        p {
            color: #F5DEB3;
        }
    </style>
    <script>
        function refreshPage() {
            location.reload();
        }

        
        setInterval(refreshPage, 30000);
    </script>
</head>
<body>
    <div class="header">
        <h1>Kitchen Display System</h1>
        <p>Recent Orders</p>
    </div>

    <button class="refresh-btn" onclick="refreshPage()">Refresh</button>

    <div class="orders">
        <?php if (empty($recentOrders)): ?>
            <div class="no-orders">No recent orders</div>
        <?php else: ?>
            <?php foreach ($recentOrders as $order): ?>
                <div class="order">
                    <div class="order-header">
                        <div class="order-number"><?php echo htmlspecialchars($order['order_number']); ?></div>
                        <div class="order-time"><?php echo date('M d, H:i', strtotime($order['created_at'])); ?></div>
                    </div>
                    <div class="order-items">
                        <?php
                        $items = explode(', ', $order['items']);
                        foreach ($items as $item):
                        ?>
                            <div class="item"><?php echo htmlspecialchars($item); ?></div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</body>
</html>
