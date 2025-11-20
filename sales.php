<?php
require "config.php";
include "header.php";

// Fetch all sales with product name
$stmt = $pdo->query("
    SELECT 
        sales.id,
        sales.customer,
        sales.quantity,
        sales.total_price,
        sales.created_at,
        products.name AS product_name
    FROM sales
    JOIN products ON sales.product_id = products.id
    ORDER BY sales.created_at DESC
");

$sales = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container mt-4">
    <div class="card shadow-sm p-4">
        <h3 class="mb-3">📑 Sales Records</h3>

        <table class="table table-bordered table-hover">
            <thead class="table-success">
                <tr>
                    <th>Date</th>
                    <th>Customer</th>
                    <th>Product</th>
                    <th>Qty</th>
                    <th>Total (KES)</th>
                </tr>
            </thead>

            <tbody>
            <?php foreach ($sales as $s): ?>
                <tr>
                    <td><?= $s['created_at'] ?></td>
                    <td><?= htmlspecialchars($s['customer']) ?></td>
                    <td><?= htmlspecialchars($s['product_name']) ?></td>
                    <td><?= $s['quantity'] ?></td>
                    <td><?= number_format($s['total_price'], 2) ?></td>
                </tr>
            <?php endforeach; ?>

            <?php if (count($sales) === 0): ?>
                <tr>
                    <td colspan="5" class="text-center text-muted">No sales recorded yet.</td>
                </tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include "footer.php"; ?>
