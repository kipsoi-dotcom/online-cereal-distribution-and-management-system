<?php
session_start();
require "config.php";
include 'header.php';

// Validate product_id
$product = null;

if (isset($_GET['product_id']) && is_numeric($_GET['product_id'])) {
    $product_id = intval($_GET['product_id']);

    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$product_id]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>

<div class="container mt-4">
    <div class="card shadow-sm p-4">

        <h3 class="mb-3">🛒 New Sale</h3>

        <?php if(!$product): ?>
            <div class="alert alert-danger">Invalid product. Go back to the products page.</div>
            <a href="products.php" class="btn btn-secondary">Back</a>
        </div>
        <?php include 'footer.php'; exit; endif; ?>

        <form action="save_sale.php" method="POST">
            <input type="hidden" name="product_id" value="<?= $product['id'] ?>">

            <div class="row g-3">

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Product</label>
                    <input type="text" class="form-control" value="<?= htmlspecialchars($product['name']) ?>" disabled>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Price per Unit (KES)</label>
                    <input type="text" class="form-control" value="<?= number_format($product['price'],2) ?>" disabled>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Customer Name</label>
                    <input type="text" name="customer" class="form-control" required placeholder="Eg: John Trader">
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Quantity</label>
                    <input type="number" name="quantity" min="1" max="<?= $product['quantity'] ?>" class="form-control" required>
                </div>

            </div>

            <div class="mt-4 d-flex gap-2">
                <button class="btn btn-primary px-4">Record Sale</button>
                <a href="products.php" class="btn btn-secondary px-4">Cancel</a>
            </div>

        </form>
    </div>
</div>

<?php include 'footer.php'; ?>
