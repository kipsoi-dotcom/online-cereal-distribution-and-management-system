<?php
session_start();
require "config.php"; // SQLite connection

// ----- GET ADMIN DATA -----
$admin = $pdo->query("SELECT * FROM admins WHERE username = 'admin' LIMIT 1")
             ->fetch(PDO::FETCH_ASSOC);

if (!$admin) {
    die("Admin profile not found. Create admins table first.");
}

// ----- HANDLE SAVE -----
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $full_name = trim($_POST['full_name']);
    $email     = trim($_POST['email']);
    $photoPath = $admin['photo']; // keep old photo if not uploaded

    // ---- Upload photo if selected ----
    if (!empty($_FILES['photo']['name'])) {
        $ext  = pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);
        $file = "uploads/profile_" . uniqid() . "." . $ext;
        move_uploaded_file($_FILES['photo']['tmp_name'], $file);
        $photoPath = $file;
    }

    // ---- Save updates ----
    $stmt = $pdo->prepare("
        UPDATE admins SET full_name = ?, email = ?, photo = ? WHERE id = ?
    ");
    $stmt->execute([$full_name, $email, $photoPath, $admin['id']]);

    header("Location: profile.php?saved=1");
    exit;
}

include "header.php";
?>

<div class="container mt-4">
    <div class="card shadow p-4" style="border-radius:12px; background:#f5fff0;">
        <h3 class="mb-3" style="color:#2d6a4f;">👤 Profile Settings</h3>

        <?php if(isset($_GET['saved'])): ?>
            <div class="alert alert-success">Profile updated successfully!</div>
        <?php endif; ?>

        <div class="row">
            <div class="col-md-4 text-center">
                <?php if ($admin['photo']): ?>
                    <img src="<?= $admin['photo'] ?>" 
                         class="rounded-circle mb-3"
                         width="160" height="160" 
                         style="object-fit:cover; border:3px solid #2d6a4f;">
                <?php else: ?>
                    <div style="
                        width:160px; height:160px; 
                        background:#d8f3dc; 
                        border-radius:50%;
                        border:3px solid #2d6a4f;
                        display:flex; align-items:center; justify-content:center;
                        font-size:50px; color:#2d6a4f;
                    ">👤</div>
                <?php endif; ?>

                <form method="POST" enctype="multipart/form-data">
                    <input type="file" name="photo" class="form-control mt-3">
            </div>

            <div class="col-md-8">
                <label class="fw-bold">Full Name</label>
                <input type="text" name="full_name" class="form-control mb-3"
                       value="<?= htmlspecialchars($admin['full_name']) ?>" required>

                <label class="fw-bold">Email</label>
                <input type="email" name="email" class="form-control mb-3"
                       value="<?= htmlspecialchars($admin['email']) ?>" required>

                <button class="btn btn-success px-4" style="background:#2d6a4f;">Save Changes</button>
                </form>
            </div>
        </div>

    </div>
</div>

<?php include "footer.php"; ?>