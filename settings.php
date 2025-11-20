<?php
session_start();
require "config.php";
include "header.php";

// 1️⃣ GET ADMIN (For SQLite version, assume admin_id = 1)
$stmt = $pdo->query("SELECT * FROM admins WHERE id = 1");
$admin = $stmt->fetch(PDO::FETCH_ASSOC);

// Prevent errors
if (!$admin) {
    die("<div class='alert alert-danger m-5'>Admin table missing. Create admin first.</div>");
}

// 2️⃣ HANDLE FORM SUBMISSION
$success = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $full_name = trim($_POST["full_name"]);
    $username  = trim($_POST["username"]);
    $password  = trim($_POST["password"]);

    if ($full_name === "" || $username === "") {
        $error = "Name and username cannot be empty.";
    } else {
        // Update password only if entered
        if ($password !== "") {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("
                UPDATE admins SET full_name = ?, username = ?, password = ? WHERE id = 1
            ");
            $stmt->execute([$full_name, $username, $hashed]);
        } else {
            $stmt = $pdo->prepare("
                UPDATE admins SET full_name = ?, username = ? WHERE id = 1
            ");
            $stmt->execute([$full_name, $username]);
        }

        $success = "Settings updated successfully!";
        
        // Refresh data
        $stmt = $pdo->query("SELECT * FROM admins WHERE id = 1");
        $admin = $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
?>

<div class="container mt-4">
    <div class="card shadow p-4" style="border-left:6px solid #4CAF50;">
        <h3 class="mb-3" style="color:#2E7D32;">⚙ System Settings</h3>

        <?php if ($success): ?>
            <div class="alert alert-success"><?= $success ?></div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label fw-semibold">Full Name</label>
                <input type="text" name="full_name" class="form-control"
                       value="<?= htmlspecialchars($admin['full_name']) ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Username</label>
                <input type="text" name="username" class="form-control"
                       value="<?= htmlspecialchars($admin['username']) ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">
                    New Password (leave blank to keep old password)
                </label>
                <input type="password" name="password" class="form-control" placeholder="Enter new password">
            </div>

            <button class="btn btn-success px-4">Save Changes</button>
        </form>
    </div>
</div>

<?php include "footer.php"; ?>
