<?php
require "config.php";

try {
    $pdo->beginTransaction();

    $name = $_POST["name"];
    $price = floatval($_POST["price"]);
    $qty = intval($_POST["quantity"]);

    $stmt = $pdo->prepare("INSERT INTO products (name, price, quantity) VALUES (?,?,?)");
    $stmt->execute([$name, $price, $qty]);

    $pdo->commit();
} catch(Exception $e) {
    $pdo->rollBack();
    die("Error: " . $e->getMessage());
}

$pdo = null; // CLOSE DB
header("Location: products.php");
exit();
?>
