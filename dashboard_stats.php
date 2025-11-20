<?php
// dashboard_stats.php - returns JSON data for dashboard charts
require 'config.php';

// 14 days sales totals
$days = 14;
$labels = [];
$data = [];
for ($i = $days-1; $i >= 0; $i--) {
    $d = date('Y-m-d', strtotime("-$i days"));
    $labels[] = date('M j', strtotime($d));
    $stmt = $pdo->prepare("SELECT COALESCE(SUM(total_price),0) as tot FROM sales WHERE DATE(created_at) = ?");
    $stmt->execute([$d]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    $data[] = (float)$row['tot'];
}

// stock top 8 products by quantity
$stockLabels = [];
$stockData = [];
$stmt2 = $pdo->query("SELECT name, quantity FROM products ORDER BY quantity DESC LIMIT 8");
$rows = $stmt2->fetchAll(PDO::FETCH_ASSOC);
foreach ($rows as $r) {
    $stockLabels[] = $r['name'];
    $stockData[] = (int)$r['quantity'];
}

header('Content-Type: application/json');
echo json_encode([
    'sales' => ['labels' => $labels, 'data' => $data],
    'stock' => ['labels' => $stockLabels, 'data' => $stockData]
], JSON_NUMERIC_CHECK);
