<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'cashier' || empty($_SESSION['cart'])) {
    header('Location: cashier_menu.php');
    exit();
}


$cartTotal = 0;
$cartItems = [];
$productIds = array_keys($_SESSION['cart']);
$placeholders = str_repeat('?,', count($productIds) - 1) . '?';
$stmt = $pdo->prepare("SELECT * FROM products WHERE id IN ($placeholders)");
$stmt->execute($productIds);
$cartProducts = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach ($cartProducts as $product) {
    $quantity = $_SESSION['cart'][$product['id']];
    $subtotal = $product['price'] * $quantity;
    $cartTotal += $subtotal;
    $cartItems[] = [
        'id' => $product['id'],
        'name' => $product['product_name'],
        'price' => $product['price'],
        'quantity' => $quantity,
        'subtotal' => $subtotal
    ];
}


if (isset($_POST['process_payment'])) {
    $paymentMethod = $_POST['payment_method'];
    $paymentAmount = (float)$_POST['payment_amount'];

    if ($paymentAmount >= $cartTotal) {
        $change = $paymentAmount - $cartTotal;

       
        $orderNumber = 'ORD-' . date('Ymd') . '-' . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);

        $stmt = $pdo->prepare("INSERT INTO sales (order_number, total, payment_method, payment_amount, change_amount) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$orderNumber, $cartTotal, $paymentMethod, $paymentAmount, $change]);
        $saleId = $pdo->lastInsertId();

        
        foreach ($cartItems as $item) {
            $stmt = $pdo->prepare("INSERT INTO sale_items (sale_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
            $stmt->execute([$saleId, $item['id'], $item['quantity'], $item['price']]);

            
            $stmt = $pdo->prepare("UPDATE products SET stock = stock - ? WHERE id = ?");
            $stmt->execute([$item['quantity'], $item['id']]);
        }

  
        unset($_SESSION['cart']);

      
        header("Location: receipt.php?order=$orderNumber");
        exit();
    } else {
        $error = "Payment amount is insufficient.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background-color: #F5F5DC;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            color: #F5DEB3;
        }

        .container {
            background: #D2B48C;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 600px;
            color: #8B4513;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
        }

        .order-summary {
            margin-bottom: 30px;
        }

        .payment-form {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
        }

        label {
            font-weight: bold;
            margin-bottom: 5px;
            color: #8B4513;
        }

        select, input[type="number"] {
            padding: 10px;
            border: 1px solid #A0522D;
            border-radius: 4px;
            font-size: 16px;
            background-color: #F5DEB3;
        }

        .btn {
            background: #8B4513;
            color: white;
            padding: 12px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            margin-top: 10px;
        }

        .btn:hover {
            background: #A0522D;
        }

        .btn-secondary {
            background: #8B4513;
        }

        .btn-secondary:hover {
            background: #A0522D;
        }

        .error {
            color: #8B0000;
            margin-top: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        th, td {
            padding: 10px;
            text-align: left;
            border-bottom: 1px solid #A0522D;
            color: #8B4513;
        }

        .total {
            font-weight: bold;
            font-size: 18px;
            text-align: right;
            margin-top: 20px;
            color: #8B4513;
        }

        h1, h2 {
            color: #8B4513;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Payment</h1>
        </div>

        <div class="order-summary">
            <h2>Order Summary</h2>
            <table>
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Qty</th>
                        <th>Price</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($cartItems as $item): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($item['name']); ?></td>
                            <td><?php echo $item['quantity']; ?></td>
                            <td>₱<?php echo number_format($item['price'], 2); ?></td>
                            <td>₱<?php echo number_format($item['subtotal'], 2); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <div class="total">Total: ₱<?php echo number_format($cartTotal, 2); ?></div>
        </div>

        <form method="POST" class="payment-form">
            <div class="form-group">
                <label for="payment_method">Payment Method:</label>
                <select name="payment_method" id="payment_method" required>
                    <option value="Cash">Cash</option>
                    <option value="GCash">GCash</option>
                    <option value="Card">Card</option>
                </select>
            </div>

            <div class="form-group">
                <label for="payment_amount">Payment Amount:</label>
                <input type="number" name="payment_amount" id="payment_amount" step="0.01" min="<?php echo $cartTotal; ?>" required>
            </div>

            <button type="submit" name="process_payment" class="btn">Process Payment</button>
            <a href="cashier_menu.php" class="btn btn-secondary" style="text-align: center; text-decoration: none;">Back to Menu</a>
        </form>

        <?php if (isset($error)): ?>
            <p class="error"><?php echo $error; ?></p>
        <?php endif; ?>
    </div>
</body>
</html>
