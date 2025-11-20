<?php
session_start();
require "config.php";
include "header.php";

// Default filter dates (last 30 days)
$start = $_GET['start'] ?? date("Y-m-d", strtotime("-30 days"));
$end   = $_GET['end']   ?? date("Y-m-d");

// Fetch filtered sales
$stmt = $pdo->prepare("
    SELECT * FROM sales 
    WHERE DATE(created_at) BETWEEN ? AND ?
    ORDER BY created_at DESC
");
$stmt->execute([$start, $end]);
$sales = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Totals
$totalOrders = count($sales);
$totalRevenue = 0;
foreach($sales as $s){ $totalRevenue += $s['total_price']; }
?>

<style>
.report-container {
    background: #f5f7f0;
    padding: 30px;
    border-radius: 12px;
}
.card-summary {
    background: linear-gradient(135deg, #0f5132, #198754);
    color: white;
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.15);
}
.table thead {
    background: #0f5132;
    color: white;
}
.btn-print {
    background: #198754;
    color: white;
}
.btn-excel {
    background: #ffc107;
    color: black;
    font-weight: bold;
}
.section-title {
    font-size: 1.6rem;
    font-weight: 700;
    color: #14532d;
}
</style>

<div class="container mt-4 report-container">

    <h2 class="section-title">📊 Sales Report</h2>
    <p class="text-muted">Generate, filter and print sales performance reports.</p>

    <!-- FILTER FORM -->
    <form class="row g-3 mb-4">
        <div class="col-md-4">
            <label class="form-label fw-semibold">Start Date</label>
            <input type="date" name="start" value="<?= $start ?>" class="form-control">
        </div>
        <div class="col-md-4">
            <label class="form-label fw-semibold">End Date</label>
            <input type="date" name="end" value="<?= $end ?>" class="form-control">
        </div>
        <div class="col-md-4 d-flex align-items-end">
            <button class="btn btn-success px-4 fw-bold">Filter</button>
        </div>
    </form>

    <!-- SUMMARY CARDS -->
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card-summary">
                <h5>Total Orders</h5>
                <div style="font-size:2rem;"><?= number_format($totalOrders) ?></div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card-summary" style="background: linear-gradient(135deg,#b68b00,#e5c100);">
                <h5>Total Revenue</h5>
                <div style="font-size:2rem;">KES <?= number_format($totalRevenue,2) ?></div>
            </div>
        </div>
    </div>

    <!-- ACTION BUTTONS -->
    <div class="mb-3">
        <button onclick="window.print()" class="btn btn-print px-4 fw-bold">🖨 Print / Save PDF</button>
        <a href="export_report_excel.php?start=<?= $start ?>&end=<?= $end ?>" 
           class="btn btn-excel px-4">📄 Export Excel</a>
    </div>

    <!-- REPORT TABLE -->
    <table class="table table-bordered table-hover">
        <thead>
            <tr>
                <th>Date</th>
                <th>Customer</th>
                <th>Product</th>
                <th>Qty</th>
                <th>Total (KES)</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($sales as $s): ?>
            <tr>
                <td><?= $s['created_at'] ?></td>
                <td><?= htmlspecialchars($s['customer_name']) ?></td>
                <td><?= htmlspecialchars($s['product_name']) ?></td>
                <td><?= $s['quantity'] ?></td>
                <td><?= number_format($s['total_price'],2) ?></td>
                <td>
                    <span class="badge bg-success"><?= $s['status'] ?></span>
                </td>
            </tr>
            <?php endforeach; ?>

            <?php if($totalOrders == 0): ?>
            <tr>
                <td colspan="6" class="text-center text-muted">
                    No sales found for selected period.
                </td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <div class="text-muted text-end mt-3">
        Generated on: <?= date('Y-m-d H:i:s') ?>
    </div>
</div>

<?php include "footer.php"; ?>