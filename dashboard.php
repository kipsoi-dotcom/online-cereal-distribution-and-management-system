<?php
session_start();
require "config.php";
include "header.php";

// ---- FETCH STATISTICS ----

// Total products
$totalProducts = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();

// Total stock
$totalStock = $pdo->query("SELECT COALESCE(SUM(quantity),0) FROM products")->fetchColumn();

// Total sales count
$totalSales = $pdo->query("SELECT COUNT(*) FROM sales")->fetchColumn();

// Revenue
$revenue = $pdo->query("SELECT COALESCE(SUM(total_price),0) FROM sales")->fetchColumn();

// Last 14 days sales (for bar chart)
$chartData = $pdo->query("
    SELECT substr(created_at,1,10) AS day, SUM(total_price) AS total
    FROM sales
    GROUP BY day
    ORDER BY day DESC
    LIMIT 14
")->fetchAll(PDO::FETCH_ASSOC);

// Stock distribution (pie chart)
$stockDist = $pdo->query("
    SELECT name, quantity FROM products
")->fetchAll(PDO::FETCH_ASSOC);

// Recent activity
$activity = $pdo->query("
    SELECT * FROM sales ORDER BY created_at DESC LIMIT 6
")->fetchAll(PDO::FETCH_ASSOC);

// Recent sales table
$recentSales = $pdo->query("
    SELECT * FROM sales ORDER BY created_at DESC LIMIT 5
")->fetchAll(PDO::FETCH_ASSOC);
?>

<style>
/* Agriculture Theme */
body {
    background: #f2f7f1; /* soft farm green */
}

.navbar-agri {
    background: #2e7d32; /* deep green */
    padding: 12px;
}
.navbar-agri a {
    color: white;
    margin-right: 20px;
    font-weight: 600;
    text-decoration: none;
}

/* Cards */
.agri-card {
    background: white;
    border-left: 5px solid #2e7d32;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
}

/* Section title */
h3 {
    color: #2e7d32;
    font-weight: bold;
    margin-bottom: 15px;
}
</style>

<!-- TOP NAVIGATION -->
<div class="navbar-agri mb-4">
    <a href="dashboard.php">🌾 Dashboard</a>
    <a href="products.php">📦 Products</a>
    <a href="new_sale.php">🛒 New Sale</a>
    <a href="sales.php">💰 Sales</a>
    <a href="reports.php">📊 Reports</a>
</div>


<div class="container">

    <h2 class="mb-4">🌾 Cereal Distribution Dashboard</h2>

    <!-- STAT CARDS -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="agri-card">
                <h5>Total Products</h5>
                <h3><?= $totalProducts ?></h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="agri-card">
                <h5>Total Stock</h5>
                <h3><?= number_format($totalStock) ?></h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="agri-card">
                <h5>Total Sales</h5>
                <h3><?= $totalSales ?></h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="agri-card">
                <h5>Revenue</h5>
                <h3>KES <?= number_format($revenue,2) ?></h3>
            </div>
        </div>
    </div>


    <!-- CHARTS -->
    <div class="row">
        <div class="col-md-6">
            <h3>📈 Sales - Last 14 Days</h3>
            <canvas id="salesChart"></canvas>
        </div>

        <div class="col-md-6">
            <h3>🥧 Stock Distribution</h3>
            <canvas id="stockChart"></canvas>
        </div>
    </div>


    <!-- RECENT ACTIVITY -->
    <div class="mt-5">
        <h3>🔔 Recent Activity</h3>
        <ul class="list-group">
            <?php foreach($activity as $a): ?>
                <li class="list-group-item">
                    <?= $a["created_at"] ?> — Sale: <?= $a["quantity"] ?> units
                </li>
            <?php endforeach; ?>
        </ul>
    </div>

    <!-- RECENT SALES -->
    <div class="mt-5">
        <h3>🧾 Recent Sales</h3>
        <table class="table table-bordered">
            <thead class="table-success">
                <tr>
                    <th>Date</th>
                    <th>Customer</th>
                    <th>Qty</th>
                    <th>Total (KES)</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($recentSales as $s): ?>
                <tr>
                    <td><?= $s['created_at'] ?></td>
                    <td><?= $s['customer'] ?></td>
                    <td><?= $s['quantity'] ?></td>
                    <td><?= number_format($s['total_price'],2) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

</div>


<!-- CHART JS -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
// ---- Sales Chart (Bar) ----
new Chart(document.getElementById('salesChart'), {
    type: 'bar',
    data: {
        labels: <?= json_encode(array_column($chartData, "day")) ?>,
        datasets: [{
            label: 'Sales (KES)',
            data: <?= json_encode(array_column($chartData, "total")) ?>,
        }]
    }
});

// ---- Stock Pie Chart ----
new Chart(document.getElementById('stockChart'), {
    type: 'pie',
    data: {
        labels: <?= json_encode(array_column($stockDist, "name")) ?>,
        datasets: [{
            data: <?= json_encode(array_column($stockDist, "quantity")) ?>,
        }]
    }
});
</script>

<?php include "footer.php"; ?>
