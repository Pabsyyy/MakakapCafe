<?php
session_start();
require_once 'config.php';

if (!isset($_GET['order'])) {
    header('Location: cashier_menu.php');
    exit();
}

$orderNumber = $_GET['order'];

$stmt = $pdo->prepare("SELECT * FROM sales WHERE order_number = ?");
$stmt->execute([$orderNumber]);
$sale = $stmt->fetch();

if (!$sale) {
    die("Order not found");
}

$stmt = $pdo->prepare("
    SELECT si.*, p.product_name
    FROM sale_items si
    JOIN products p ON si.product_id = p.id
    WHERE si.sale_id = ?
");
$stmt->execute([$sale['id']]);
$saleItems = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Receipt - <?php echo htmlspecialchars($orderNumber); ?></title>
    <style>
        body {
            font-family: 'Courier New', monospace;
            margin: 0;
            padding: 20px;
            background-color: #F5F5DC;
            color: #F5DEB3;
        }

        .receipt {
            background: #D2B48C;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            max-width: 400px;
            margin: 0 auto;
            color: #8B4513;
        }

        .header {
            text-align: center;
            border-bottom: 1px dashed #8B4513;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }

        .header h1 {
            margin: 0;
            font-size: 24px;
            color: #8B4513;
        }

        .header p {
            margin: 5px 0;
            color: #8B4513;
        }

        .order-info { margin-bottom: 20px; color: #8B4513; }

        .item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 5px;
        }

        .item-name { flex: 2; }
        .item-qty { flex: 1; text-align: center; }
        .item-price { flex: 1; text-align: right; }

        .total {
            border-top: 1px solid #8B4513;
            padding-top: 10px;
            margin-top: 10px;
            font-weight: bold;
            color: #8B4513;
        }

        .payment-info {
            margin-top: 20px;
            border-top: 1px dashed #8B4513;
            padding-top: 10px;
            color: #8B4513;
        }

        .footer {
            text-align: center;
            margin-top: 20px;
            border-top: 1px dashed #8B4513;
            padding-top: 10px;
            font-size: 12px;
            color: #8B4513;
        }

        .btn {
            background: #8B4513;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            margin: 10px 5px;
        }

        .btn:hover { background: #A0522D; }
    </style>
</head>
<body>

    <div class="receipt" id="receipt">
        <div class="header">
            <h1>Makakap Cafe</h1>
            <p>KAPE STREET</p>
            <p>Phone: 0991234345423</p>
        </div>

        <div class="order-info">
            <p><strong>Order #:</strong> <?php echo htmlspecialchars($orderNumber); ?></p>
            <p><strong>Date:</strong> <?php echo date('M d, Y H:i', strtotime($sale['created_at'])); ?></p>
        </div>

        <div class="items">
            <?php foreach ($saleItems as $item): ?>
                <div class="item">
                    <span class="item-name"><?php echo htmlspecialchars($item['product_name']); ?></span>
                    <span class="item-qty"><?php echo $item['quantity']; ?>x</span>
                    <span class="item-price">₱<?php echo number_format($item['price'] * $item['quantity'], 2); ?></span>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="total">
            <div class="item">
                <span class="item-name"><strong>Total:</strong></span>
                <span></span>
                <span class="item-price">₱<?php echo number_format($sale['total'], 2); ?></span>
            </div>
        </div>

        <div class="payment-info">
            <p><strong>Payment Method:</strong> <?php echo htmlspecialchars($sale['payment_method']); ?></p>
            <p><strong>Amount Paid:</strong> ₱<?php echo number_format($sale['payment_amount'], 2); ?></p>
            <p><strong>Change:</strong> ₱<?php echo number_format($sale['change_amount'], 2); ?></p>
        </div>

        <div class="footer">
            <p>Thank you for your purchase!</p>
            <p>Please come again.</p>
        </div>
    </div>

    <div style="text-align: center; margin-top: 20px;">
        <button onclick="downloadPDF()" class="btn">Print Reciept</button>
        <a href="cashier_menu.php" class="btn">Back to Menu</a>
    </div>

    <!-- html2canvas & jsPDF CDN -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>

    <script>
        function downloadPDF() {
            const receipt = document.getElementById("receipt");

            html2canvas(receipt, { scale: 2 }).then(canvas => {
                const imgData = canvas.toDataURL("image/png");
                const { jsPDF } = window.jspdf;

                const pdf = new jsPDF({
                    orientation: "portrait",
                    unit: "px",
                    format: [400, canvas.height * 0.75]
                });

                pdf.addImage(imgData, "PNG", 10, 10, 380, 0);
                pdf.save("receipt_<?php echo $orderNumber; ?>.pdf");
            });
        }
    </script>

</body>
</html>
