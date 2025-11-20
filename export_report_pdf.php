<?php
require 'config.php';
if (!isset($_SESSION)) session_start();
if (!isset($_SESSION['admin_logged_in'])) { header('Location: login.php'); exit; }

$from = $_GET['from'] ?? date('Y-m-01');
$to   = $_GET['to']   ?? date('Y-m-d');

// fetch summary & rows (same as report.php)
$stmt = $pdo->prepare("SELECT COUNT(*) as orders, COALESCE(SUM(total_price),0) as revenue FROM sales WHERE DATE(created_at) BETWEEN ? AND ?");
$stmt->execute([$from, $to]); $summary = $stmt->fetch(PDO::FETCH_ASSOC);
$rows = $pdo->prepare("SELECT created_at, customer_name, product_name, quantity, total_price, status FROM sales WHERE DATE(created_at) BETWEEN ? AND ? ORDER BY created_at DESC");
$rows->execute([$from, $to]); $sales = $rows->fetchAll(PDO::FETCH_ASSOC);

// build HTML for PDF
$html = '<h2>Sales Report</h2>';
$html .= "<p>Period: $from → $to</p>";
$html .= "<p>Total Orders: ".(int)$summary['orders']." &nbsp; &nbsp; Total Revenue: KES ".number_format($summary['revenue'],2)."</p>";
$html .= '<table border="1" cellpadding="6" cellspacing="0" style="border-collapse:collapse;width:100%">';
$html .= '<thead><tr><th>Date</th><th>Customer</th><th>Product</th><th>Qty</th><th>Total (KES)</th><th>Status</th></tr></thead><tbody>';
if(empty($sales)){
    $html .= '<tr><td colspan="6" style="text-align:center">No sales</td></tr>';
} else {
    foreach($sales as $s){
        $html .= '<tr>';
        $html .= '<td>'.htmlspecialchars($s['created_at']).'</td>';
        $html .= '<td>'.htmlspecialchars($s['customer_name']).'</td>';
        $html .= '<td>'.htmlspecialchars($s['product_name']).'</td>';
        $html .= '<td>'.(int)$s['quantity'].'</td>';
        $html .= '<td>'.number_format($s['total_price'],2).'</td>';
        $html .= '<td>'.htmlspecialchars($s['status']).'</td>';
        $html .= '</tr>';
    }
}
$html .= '</tbody></table>';
$html .= '<p style="font-size:10px;color:#666;margin-top:12px">Generated: '.date('Y-m-d H:i').'</p>';

// Try to use mPDF
if (file_exists(__DIR__ . '/vendor/autoload.php')) {
    require_once __DIR__ . '/vendor/autoload.php';
    try {
        $mpdf = new \Mpdf\Mpdf(['tempDir' => __DIR__ . '/tmp']);
        $mpdf->WriteHTML('<style>body{font-family: sans-serif; font-size:12px;} table{font-size:12px}</style>');
        $mpdf->WriteHTML($html);
        $filename = "sales_report_{$from}_{$to}.pdf";
        $mpdf->Output($filename, 'D'); // download
        exit;
    } catch (\Exception $e) {
        // fallback to HTML output
        echo "<h3>PDF generation failed: ".$e->getMessage()."</h3>";
        echo $html;
        exit;
    }
} else {
    // mPDF not installed -> fallback to printable HTML
    header('Content-Type: text/html; charset=utf-8');
    echo "<p><strong>mPDF not installed.</strong> Use the browser Print (Save as PDF) button on the report page.</p>";
    echo $html;
    exit;
}
