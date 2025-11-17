<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header('Location: login.php');
    exit();
}

$totalSales = $pdo->query("SELECT SUM(total) as total FROM sales")->fetch()['total'] ?? 0;
$todayTransactions = $pdo->query("SELECT COUNT(*) as count FROM sales WHERE DATE(created_at) = CURDATE()")->fetch()['count'] ?? 0;
$topProducts = $pdo->query("
    SELECT p.product_name, SUM(si.quantity) as total_quantity
    FROM sale_items si
    JOIN products p ON si.product_id = p.id
    GROUP BY p.id
    ORDER BY total_quantity DESC
    LIMIT 5
")->fetchAll();

$allTransactions = $pdo->query("SELECT * FROM sales ORDER BY created_at DESC")->fetchAll();
$allProducts = $pdo->query("SELECT * FROM products ORDER BY product_name ASC")->fetchAll();

$reportData = [];
if (isset($_POST['generate_report'])) {
    $startDate = $_POST['start_date'];
    $endDate = $_POST['end_date'];

    $stmt = $pdo->prepare("
        SELECT s.*, GROUP_CONCAT(CONCAT(p.product_name, ' (', si.quantity, ')') SEPARATOR ', ') as items
        FROM sales s
        LEFT JOIN sale_items si ON s.id = si.sale_id
        LEFT JOIN products p ON si.product_id = p.id
        WHERE DATE(s.created_at) BETWEEN ? AND ?
        GROUP BY s.id
        ORDER BY s.created_at DESC
    ");
    $stmt->execute([$startDate, $endDate]);
    $reportData = $stmt->fetchAll();
}

if (isset($_POST['update_stock'])) {
    $productId = $_POST['product_id'];
    $newStock = $_POST['stock'];

    $stmt = $pdo->prepare("UPDATE products SET stock = ? WHERE id = ?");
    $stmt->execute([$newStock, $productId]);

    echo json_encode(['success' => true]);
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard</title>
<style>
   
body {
    font-family: 'Arial', sans-serif;
    margin: 0;
    padding: 0;
    background: linear-gradient(135deg, #3B2F2F 0%, #654321 100%);
    color: #F5F5DC;
    min-height: 100vh;
}

.container {
    display: flex;
    min-height: 100vh;
}

.hidden {
    display: none;
}


.sidebar {
    width: 250px;
    background: linear-gradient(180deg, #DEB887 0%, #D2B48C 100%);
    padding: 20px;
    box-shadow: 2px 0 8px rgba(0,0,0,0.2);
    border-right: 3px solid #8B4513;
}

.sidebar h2 {
    color: #3B2F2F;
    margin-bottom: 20px;
    font-weight: bold;
    text-shadow: 1px 1px 2px rgba(0,0,0,0.1);
}

.sidebar ul {
    list-style: none;
    padding: 0;
}

.sidebar li {
    margin-bottom: 10px;
}

.sidebar a {
    color: #3B2F2F;
    text-decoration: none;
    padding: 12px 15px;
    display: block;
    border-radius: 6px;
    transition: all 0.3s ease;
    font-weight: 500;
}

.sidebar a:hover,
.sidebar a.active {
    background: linear-gradient(90deg, #8B4513 0%, #A0522D 100%);
    color: #F5F5DC;
    transform: translateX(5px);
    box-shadow: 0 2px 4px rgba(0,0,0,0.2);
}


.main-content {
    flex: 1;
    padding: 20px;
    background: rgba(255,255,255,0.05);
    backdrop-filter: blur(10px);
}


.header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
    padding: 15px;
    background: rgba(222,184,135,0.8);
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}


.analytics {
    display: flex;
    gap: 20px;
    margin-bottom: 30px;
}

.card {
    background: linear-gradient(135deg, #F5F5DC 0%, #DEB887 100%);
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0 4px 8px rgba(0,0,0,0.15);
    flex: 1;
    color: #3B2F2F;
    border: 2px solid #8B4513;
    transition: transform 0.3s ease;
}

.card:hover {
    transform: translateY(-5px);
}


.content-section {
    background: linear-gradient(135deg, #F5F5DC 0%, #DEB887 100%);
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 4px 8px rgba(0,0,0,0.15);
    margin-bottom: 20px;
    color: #3B2F2F;
    border: 2px solid #8B4513;
}


table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
    background: rgba(255,255,255,0.8);
    border-radius: 8px;
    overflow: hidden;
}

th {
    background: linear-gradient(90deg, #8B4513 0%, #A0522D 100%);
    color: #F5F5DC;
    padding: 12px;
    text-align: left;
    font-weight: bold;
}

td {
    padding: 12px;
    text-align: left;
    border-bottom: 1px solid #DEB887;
    color: #3B2F2F;
}


.btn {
    background: linear-gradient(90deg, #8B4513 0%, #A0522D 100%);
    color: #F5F5DC;
    padding: 10px 15px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    text-decoration: none;
    display: inline-block;
    font-weight: 500;
    transition: all 0.3s ease;
}

.btn:hover {
    background: linear-gradient(90deg, #A0522D 0%, #8B4513 100%);
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.2);
}

.logout {
    background: linear-gradient(90deg, #8B0000 0%, #B22222 100%);
}

.logout:hover {
    background: linear-gradient(90deg, #B22222 0%, #8B0000 100%);
}


h1, h2, h3 {
    color: #3B2F2F;
    text-shadow: 1px 1px 2px rgba(0,0,0,0.1);
}


input[type="date"],
input[type="number"] {
    background-color: #F5F5DC;
    border: 2px solid #8B4513;
    padding: 8px;
    border-radius: 6px;
    color: #3B2F2F;
}

input[type="date"]:focus,
input[type="number"]:focus {
    outline: none;
    border-color: #A0522D;
    box-shadow: 0 0 5px rgba(139,69,19,0.3);
}

</style>
</head>
<body>
<div class="container">
    <div class="sidebar">
        <h2>Makakap Cafe</h2>
        <ul>
            <li><a href="#sales" class="nav-link active" onclick="showSection('sales', event)">SALES</a></li>
            <li><a href="#stocks" class="nav-link" onclick="showSection('stocks', event)">STOCKS</a></li>
            <li><a href="#transactions" class="nav-link" onclick="showSection('transactions', event)">TRANSACTIONS</a></li>
            <li><a href="#reports" class="nav-link" onclick="showSection('reports', event)">REPORTS</a></li>
        </ul>
    </div>

    <div class="main-content">
        <div class="header">
            <h1>Admin Dashboard</h1>
            <a href="logout.php" class="btn logout">Logout</a>
        </div>

        
        <div id="sales" class="content-section">
            <h2>Sales Overview</h2>
            <div class="analytics">
                <div class="card">
                    <h3>Total Sales</h3>
                    <p>₱<?= number_format($totalSales,2); ?></p>
                </div>
                <div class="card">
                    <h3>Today's Transactions</h3>
                    <p><?= $todayTransactions; ?></p>
                </div>
                <div class="card">
                    <h3>Top Selling Products</h3>
                    <ul>
                        <?php foreach ($topProducts as $product): ?>
                            <li><?= htmlspecialchars($product['product_name']); ?> (<?= $product['total_quantity']; ?> sold)</li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        </div>

        
        <div id="stocks" class="content-section hidden">
            <h2>Product Stocks</h2>
            <table>
                <thead>
                    <tr>
                        <th>Product Name</th>
                        <th>Current Stock</th>
                        <th>Update Stock</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($allProducts as $product): ?>
                        <tr>
                            <td><?= htmlspecialchars($product['product_name']); ?></td>
                            <td id="stock-<?= $product['id']; ?>"><?= htmlspecialchars($product['stock']); ?></td>
                            <td><input type="number" id="input-<?= $product['id']; ?>" value="<?= htmlspecialchars($product['stock']); ?>" min="0"></td>
                            <td><button class="btn update-stock" data-product-id="<?= $product['id']; ?>">Update</button></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        
        <div id="transactions" class="content-section hidden">
            <h2>Transactions</h2>
            <table>
                <thead>
                    <tr>
                        <th>Order #</th>
                        <th>Date</th>
                        <th>Total</th>
                        <th>Payment Method</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($allTransactions as $transaction): ?>
                        <tr>
                            <td><?= htmlspecialchars($transaction['order_number']); ?></td>
                            <td><?= htmlspecialchars($transaction['created_at']); ?></td>
                            <td>₱<?= number_format($transaction['total'],2); ?></td>
                            <td><?= htmlspecialchars($transaction['payment_method']); ?></td>
                            <td><a href="receipt.php?order=<?= urlencode($transaction['order_number']); ?>" class="btn" target="_blank">Print Receipt</a></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

      
        <div id="reports" class="content-section hidden">
            <h2>Reports</h2>
            <form method="POST">
                <label>Start Date: <input type="date" name="start_date" required></label>
                <label>End Date: <input type="date" name="end_date" required></label>
                <button type="submit" name="generate_report" class="btn">Generate Report</button>
            </form>

            <?php if (!empty($reportData)): ?>
                <button onclick="downloadReportPDF()" class="btn">Download PDF</button>
                <div id="reportArea">
                    <table>
                        <thead>
                            <tr>
                                <th>Order #</th>
                                <th>Date</th>
                                <th>Items</th>
                                <th>Total</th>
                                <th>Payment</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($reportData as $sale): ?>
                                <tr>
                                    <td><?= htmlspecialchars($sale['order_number']); ?></td>
                                    <td><?= htmlspecialchars($sale['created_at']); ?></td>
                                    <td><?= htmlspecialchars($sale['items']); ?></td>
                                    <td>₱<?= number_format($sale['total'],2); ?></td>
                                    <td><?= htmlspecialchars($sale['payment_method']); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>

    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script>
function downloadReportPDF() {
    const report = document.getElementById("reportArea");
    html2canvas(report, { scale: 2 }).then(canvas => {
        const img = canvas.toDataURL("image/png");
        const { jsPDF } = window.jspdf;
        let pdf = new jsPDF('p','mm','a4');
        let width = pdf.internal.pageSize.getWidth();
        let height = (canvas.height * width)/canvas.width;
        pdf.addImage(img,'PNG',0,0,width,height);
        pdf.save("Sales_Report.pdf");
    });
}

function showSection(sectionId, event) {
    const sections = document.querySelectorAll('.content-section');
    sections.forEach(section => section.classList.add('hidden'));
    const navLinks = document.querySelectorAll('.nav-link');
    navLinks.forEach(link => link.classList.remove('active'));
    document.getElementById(sectionId).classList.remove('hidden');
    event.currentTarget.classList.add('active');
}

document.addEventListener('DOMContentLoaded', function() {
    const updateButtons = document.querySelectorAll('.update-stock');
    updateButtons.forEach(button => {
        button.addEventListener('click', function() {
            const productId = this.getAttribute('data-product-id');
            const newStock = document.getElementById('input-' + productId).value;
            fetch('admin_dashboard.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: 'update_stock=1&product_id=' + productId + '&stock=' + newStock
            })
            .then(response => response.json())
            .then(data => {
                if(data.success) {
                    document.getElementById('stock-'+productId).textContent = newStock;
                    alert('Stock updated successfully!');
                } else { alert('Failed to update stock.'); }
            })
            .catch(error => { console.error(error); alert('Error updating stock.'); });
        });
    });
});
</script>
</body>
</html>
