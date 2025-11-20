<?php
session_start();
require "config.php";
include "header.php";

// Secure: Only logged in users
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit;
}

// Fetch only LOGIN activities
$stmt = $pdo->query("
    SELECT * FROM activity_logs
    WHERE action='Login'
    ORDER BY id DESC
    LIMIT 100
");
$logs = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container mt-4">

    <div class="card bg-dark text-white shadow-lg p-4 border-0" style="border-radius:12px;">
        <h3 class="mb-4" style="color:gold;">🟨 Login Activity Logs</h3>

        <table class="table table-dark table-hover">
            <thead style="color:gold;">
                <tr>
                    <th>Admin</th>
                    <th>Action</th>
                    <th>Details</th>
                    <th>Time</th>
                </tr>
            </thead>
            <tbody>

                <?php if(count($logs) === 0): ?>
                    <tr>
                        <td colspan="4" class="text-center text-muted py-3">No login activity yet.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach($logs as $log): ?>
                        <tr>
                            <td><?= htmlspecialchars($log['admin_name']) ?></td>
                            <td><span class="badge bg-warning text-dark"><?= $log['action'] ?></span></td>
                            <td><?= htmlspecialchars($log['details']) ?></td>
                            <td><?= date("Y-m-d H:i", strtotime($log['created_at'])) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>

            </tbody>
        </table>
    </div>

</div>

<?php include "footer.php"; ?>
