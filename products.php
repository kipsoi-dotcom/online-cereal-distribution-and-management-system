<?php
session_start();
require "config.php";
include "header.php";

// Fetch all products
$products = $pdo->query("SELECT * FROM products ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="fw-bold text-success">🌾 Products Inventory</h3>

        <div>
            <a href="add_product.php" class="btn btn-success fw-bold px-4">➕ Add Product</a>
        </div>
    </div>

    <div class="row g-4">

        <?php foreach($products as $p): ?>
        <div class="col-md-4">
            <div class="card shadow-sm border-0" style="border-radius:12px;">

                <!-- Product Image -->
                <?php if($p['image']): ?>
                    <img src="<?= $p['image'] ?>" 
                         class="card-img-top" 
                         style="height:200px; object-fit:cover; border-radius:12px 12px 0 0;">
                <?php else: ?>
                    <div class="d-flex justify-content-center align-items-center bg-light"
                         style="height:200px; border-radius:12px 12px 0 0;">
                        <span class="text-muted">No Image</span>
                    </div>
                <?php endif; ?>

                <!-- Card Body -->
                <div class="card-body">

                    <h5 class="card-title text-success fw-semibold">
                        <?= htmlspecialchars($p['name']) ?>
                    </h5>

                    <p class="mb-1"><strong>Price:</strong> KES <?= number_format($p['price'], 2) ?></p>
                    <p class="mb-1"><strong>Stock:</strong> <?= $p['quantity'] ?> units</p>

                    <!-- Buttons -->
                    <div class="d-flex gap-2 mt-3">

                        <!-- Sell -->
                        <a href="new_sale.php?product_id=<?= $p['id'] ?>" 
                           class="btn btn-warning w-50 fw-bold">
                           Sell →
                        </a>

                        <!-- Delete -->
                        <a href="delete_product.php?id=<?= $p['id'] ?>"
                           class="btn btn-danger w-50 fw-bold"
                           onclick="return confirm('Are you sure you want to delete this product?');">
                           🗑 Delete
                        </a>

                    </div>

                </div>

            </div>
        </div>
        <?php endforeach; ?>

        <?php if(count($products) === 0): ?>
        <div class="text-center text-muted py-5">
            <h5>No products added yet.</h5>
        </div>
        <?php endif; ?>

    </div>
</div>

<?php include "footer.php"; ?>
