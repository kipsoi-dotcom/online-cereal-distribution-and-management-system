<?php
require "config.php";

if (!isset($_POST['product_id'], $_POST['customer'], $_POST['quantity'])) {
    die("Invalid sale data.");
}

$product_id = intval($_POST['product_id']);
$customer   = trim($_POST['customer']);
$quantity   = intval($_POST['quantity']);

// 1️⃣ Get product info
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$product_id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$product) {
    die("Product not found.");
}

if ($quantity <= 0) {
    die("Invalid quantity.");
}

if ($quantity > $product['quantity']) {
    die("Not enough stock available.");
}

// 2️⃣ Calculate total price
$total_price = $product['price'] * $quantity;

// 3️⃣ Insert sale into SQLite
$stmt = $pdo->prepare("
    INSERT INTO sales (product_id, customer, quantity, total_price, created_at)
    VALUES (?, ?, ?, ?, datetime('now'))
");
$stmt->execute([$product_id, $customer, $quantity, $total_price]);

// 4️⃣ Update product stock
$new_stock = $product['quantity'] - $quantity;

$stmt = $pdo->prepare("UPDATE products SET quantity = ? WHERE id = ?");
$stmt->execute([$new_stock, $product_id]);

header("Location: sales.php");
exit();
?>
