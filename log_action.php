<?php
// log_action.php
require_once "config.php";

function log_action($admin_id, $admin_name, $action, $details = "") {
    global $pdo;
    $stmt = $pdo->prepare("
        INSERT INTO activity_logs (admin_id, admin_name, action, details)
        VALUES (?, ?, ?, ?)
    ");
    $stmt->execute([$admin_id, $admin_name, $action, $details]);
}
?>
