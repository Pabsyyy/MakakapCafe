<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'cashier') {
    header('Location: login.php');
    exit();
}


if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}


if (isset($_POST['add_to_cart'])) {
    $productId = $_POST['product_id'];
    $quantity = (int)$_POST['quantity'];

    if ($quantity > 0) {
        if (isset($_SESSION['cart'][$productId])) {
            $_SESSION['cart'][$productId] += $quantity;
        } else {
            $_SESSION['cart'][$productId] = $quantity;
        }
    }
}


if (isset($_POST['update_cart'])) {
    foreach ($_POST['quantities'] as $productId => $quantity) {
        $quantity = (int)$quantity;
        if ($quantity > 0) {
            $_SESSION['cart'][$productId] = $quantity;
        } else {
            unset($_SESSION['cart'][$productId]);
        }
    }
}


if (isset($_GET['remove'])) {
    $productId = $_GET['remove'];
    unset($_SESSION['cart'][$productId]);
}


$products = $pdo->query("SELECT * FROM products ORDER BY product_name")->fetchAll();


$cartTotal = 0;
$cartItems = [];
if (!empty($_SESSION['cart'])) {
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
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cashier Menu</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 20px;
            background: linear-gradient(135deg, #3B2F2F 0%, #654321 100%);
            color: #F5F5DC;
            min-height: 100vh;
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

        .container {
            display: flex;
            gap: 20px;
        }

        .products, .cart {
            background: linear-gradient(135deg, #F5F5DC 0%, #DEB887 100%);
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.15);
            color: #3B2F2F;
            border: 2px solid #8B4513;
        }

        .products {
            flex: 2;
        }

        .cart {
            flex: 1;
        }

        .product-navbar {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }

        .product-nav-btn {
            background: linear-gradient(90deg, #8B4513 0%, #A0522D 100%);
            color: #F5F5DC;
            padding: 10px 15px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.3s ease;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .product-nav-btn:hover, .product-nav-btn.active {
            background: linear-gradient(90deg, #A0522D 0%, #8B4513 100%);
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
        }

        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 20px;
        }

        .product {
            border: 2px solid #8B4513;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            background: linear-gradient(135deg, #F5F5DC 0%, #DEB887 100%);
            transition: all 0.3s ease;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .product:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 12px rgba(0,0,0,0.2);
        }

        .product[data-category] {
            display: block;
        }

        .product.hidden {
            display: none;
        }

        .product h3 {
            margin: 0 0 10px 0;
            color: #3B2F2F;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.1);
            font-weight: bold;
        }

        .product p {
            margin: 5px 0;
            color: #3B2F2F;
            font-weight: 500;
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
            margin: 3px;
            font-weight: 500;
            transition: all 0.3s ease;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .btn:hover {
            background: linear-gradient(90deg, #A0522D 0%, #8B4513 100%);
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
        }

        .btn-danger {
            background: linear-gradient(90deg, #8B0000 0%, #B22222 100%);
        }

        .btn-danger:hover {
            background: linear-gradient(90deg, #B22222 0%, #8B0000 100%);
        }

        .btn-primary {
            background: linear-gradient(90deg, #8B4513 0%, #A0522D 100%);
        }

        .btn-primary:hover {
            background: linear-gradient(90deg, #A0522D 0%, #8B4513 100%);
        }

        .logout {
            background: linear-gradient(90deg, #8B0000 0%, #B22222 100%);
        }

        .logout:hover {
            background: linear-gradient(90deg, #B22222 0%, #8B0000 100%);
        }

        table {
            width: 100%;
            border-collapse: collapse;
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

        .total {
            font-weight: bold;
            font-size: 20px;
            margin-top: 20px;
            color: #3B2F2F;
            background: rgba(222,184,135,0.8);
            padding: 15px;
            border-radius: 8px;
            text-align: center;
            border: 2px solid #8B4513;
        }

        input[type="number"] {
            width: 60px;
            padding: 8px;
            background-color: #F5F5DC;
            border: 2px solid #8B4513;
            border-radius: 4px;
            color: #3B2F2F;
            transition: all 0.3s ease;
        }

        input[type="number"]:focus {
            outline: none;
            border-color: #A0522D;
            box-shadow: 0 0 5px rgba(139,69,19,0.3);
        }

        h1, h2 {
            color: #3B2F2F;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.1);
        }
    </style>
    <script>
        function filterProducts(category) {
            const products = document.querySelectorAll('.product');
            const buttons = document.querySelectorAll('.product-nav-btn');

            // Update active button
            buttons.forEach(btn => btn.classList.remove('active'));
            event.target.classList.add('active');

            // Filter products
            products.forEach(product => {
                if (product.getAttribute('data-category') === category) {
                    product.classList.remove('hidden');
                } else {
                    product.classList.add('hidden');
                }
            });
        }
    </script>
</head>
<body>
    <div class="header">
        <h1>Cashier Menu</h1>
        <a href="logout.php" class="btn logout">Logout</a>
    </div>

    <div class="container">
        <div class="products">
            <h2>Products</h2>
            <div class="product-navbar">
                <button class="product-nav-btn active" onclick="filterProducts('espresso')">Espresso-Based Drinks</button>
                <button class="product-nav-btn" onclick="filterProducts('brewed')">Brewed</button>
                <button class="product-nav-btn" onclick="filterProducts('flavored')">Flavored / Specialty Coffees</button>
                <button class="product-nav-btn" onclick="filterProducts('iced')">Iced & Blended Drinks</button>
                <button class="product-nav-btn" onclick="filterProducts('noncoffee')">Non-Coffee Beverages</button>
                <button class="product-nav-btn" onclick="filterProducts('pastries')">Pastries & Snacks</button>
                <button class="product-nav-btn" onclick="filterProducts('desserts')">Desserts</button>
            </div>
            <div class="product-grid">
                <?php
                $categories = [
                    'espresso' => ['Espresso (Single)', 'Espresso (Double)', 'Americano', 'Cappuccino', 'Café Latte', 'Flat White', 'Macchiato', 'Mocha', 'Cortado', 'Affogato'],
                    'brewed' => ['Brewed Coffee (Hot)', 'Brewed Coffee (Iced)', 'Pour-Over Coffee', 'French Press', 'Cold Brew'],
                    'flavored' => ['Caramel Latte', 'Vanilla Latte', 'Hazelnut Latte', 'White Mocha', 'Spanish Latte', 'Honey Almond Latte', 'Salted Caramel Mocha'],
                    'iced' => ['Iced Americano', 'Iced Latte', 'Iced Mocha', 'Iced Caramel Macchiato', 'Iced Vanilla Latte', 'Frappé Mocha', 'Frappé Caramel', 'Frappé Vanilla', 'Frappé Matcha', 'Cold Brew with Milk', 'Nitro Cold Brew'],
                    'noncoffee' => ['Matcha Latte (Hot)', 'Matcha Latte (Iced)', 'Chai Latte', 'Hot Chocolate', 'Milk Tea', 'Thai Milk Tea', 'Iced Lemon Tea', 'Fruit Tea (Peach)', 'Fruit Tea (Lychee)', 'Fruit Tea (Mango)', 'Smoothie (Strawberry)', 'Smoothie (Mango)', 'Smoothie (Banana)', 'Fresh Orange Juice', 'Fresh Apple Juice'],
                    'pastries' => ['Croissant (Butter)', 'Croissant (Chocolate)', 'Croissant (Ham & Cheese)', 'Muffin (Blueberry)', 'Muffin (Chocolate)', 'Muffin (Banana)', 'Donut', 'Chocolate Chip Cookie', 'Oatmeal Raisin Cookie', 'Brownie', 'Cinnamon Roll', 'Bagel (Plain)', 'Bagel with Cream Cheese', 'Bagel with Smoked Salmon', 'BLT Sandwich', 'Chicken Panini', 'Avocado Toast', 'Garlic Bread', 'Cheese Toast'],
                    'desserts' => ['Cheesecake (Classic)', 'Cheesecake (Blueberry)', 'Cheesecake (Oreo)', 'Tiramisu', 'Chocolate Cake', 'Carrot Cake', 'Vanilla Cupcake', 'Chocolate Cupcake', 'Chocolate Pudding', 'Vanilla Mousse']
                ];

                foreach ($products as $product):
                    $category = 'other';
                    foreach ($categories as $cat => $items) {
                        if (in_array($product['product_name'], $items)) {
                            $category = $cat;
                            break;
                        }
                    }
                ?>
                    <div class="product" data-category="<?php echo $category; ?>">
                        <h3><?php echo htmlspecialchars($product['product_name']); ?></h3>
                        <p>Price: ₱<?php echo number_format($product['price'], 2); ?></p>
                        <p>Stock: <?php echo $product['stock']; ?></p>
                        <form method="POST" style="display: inline;">
                            <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                            <input type="number" name="quantity" value="1" min="1" max="<?php echo $product['stock']; ?>" required>
                            <button type="submit" name="add_to_cart" class="btn">Add to Cart</button>
                        </form>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="cart">
            <h2>Cart</h2>
            <?php if (empty($cartItems)): ?>
                <p>Cart is empty</p>
            <?php else: ?>
                <form method="POST">
                    <table>
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Qty</th>
                                <th>Price</th>
                                <th>Subtotal</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($cartItems as $item): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($item['name']); ?></td>
                                    <td><input type="number" name="quantities[<?php echo $item['id']; ?>]" value="<?php echo $item['quantity']; ?>" min="1" required></td>
                                    <td>₱<?php echo number_format($item['price'], 2); ?></td>
                                    <td>₱<?php echo number_format($item['subtotal'], 2); ?></td>
                                    <td><a href="?remove=<?php echo $item['id']; ?>" class="btn btn-danger">Remove</a></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    <div class="total">Total: ₱<?php echo number_format($cartTotal, 2); ?></div>
                    <button type="submit" name="update_cart" class="btn">Update Cart</button>
                    <a href="payment.php" class="btn btn-primary">Proceed to Payment</a>
                </form>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
