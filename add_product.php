<?php 
session_start();
require 'config.php';
include 'header.php';
?>

<div class="container mt-4">
    <div class="card shadow-sm p-4">
        <h3 class="mb-3">➕ Add New Product</h3>
        <p class="text-muted mb-4">Fill the form to add a new cereal product into the system.</p>

        <form action="save_product.php" method="POST" enctype="multipart/form-data">
            <div class="row g-3">

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Product Name</label>
                    <input type="text" name="name" class="form-control" required placeholder="Eg: Maize, Rice, Wheat">
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Price (KES)</label>
                    <input type="number" step="0.01" name="price" class="form-control" required placeholder="Eg: 4500">
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Quantity (Kg/Bags)</label>
                    <input type="number" name="quantity" class="form-control" required placeholder="Eg: 1000">
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Product Image (optional)</label>
                    <input type="file" name="image" accept="image/*" class="form-control">
                </div>

            </div>

            <div class="mt-4 d-flex gap-2">
                <button class="btn btn-primary px-4">Save Product</button>
                <a href="products.php" class="btn btn-secondary px-4">Cancel</a>
            </div>
        </form>
    </div>
</div>

<?php include 'footer.php'; ?>
