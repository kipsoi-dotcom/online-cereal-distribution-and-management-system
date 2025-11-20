<?php
session_start();

// ----------------------------
// SQLite Connection
// ----------------------------
try {
    $pdo = new PDO("sqlite:cereal.db");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (Exception $e) {
    die("DATABASE ERROR: " . $e->getMessage());
}

// ----------------------------
// Handle Login
// ----------------------------
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"]);
    $password = trim($_POST["password"]);

    // Check admin
    $stmt = $pdo->prepare("SELECT * FROM admins WHERE username = ?");
    $stmt->execute([$username]);
    $admin = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($admin && password_verify($password, $admin["password"])) {
        $_SESSION["admin_id"] = $admin["id"];
        $_SESSION["admin_name"] = $admin["full_name"];

        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Invalid username or password!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>🌾 Cereal System Login</title>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">

    <style>
        body {
            background: url('https://images.unsplash.com/photo-1501004318641-b39e6451bec6?auto=format&fit=crop&w=1400&q=80') no-repeat center center/cover;
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
        }

        .overlay {
            background: rgba(0,0,0,0.55);
            position: fixed;
            width: 100%;
            height: 100%;
        }

        .login-box {
            width: 380px;
            padding: 30px;
            background: #ffffffdd;
            border-radius: 12px;
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            box-shadow: 0 4px 20px rgba(0,0,0,0.3);
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #2E7D32;
            font-weight: 700;
        }

        label {
            font-weight: 600;
            color: #2e572c;
        }

        input[type="text"], input[type="password"] {
            width: 100%;
            padding: 12px;
            border-radius: 8px;
            border: 1px solid #8BC34A;
            margin-top: 5px;
            margin-bottom: 15px;
        }

        .btn {
            width: 100%;
            padding: 12px;
            background: #2E7D32;
            border: none;
            border-radius: 8px;
            color: white;
            font-weight: 600;
            cursor: pointer;
            font-size: 16px;
        }

        .btn:hover {
            background: #256528;
        }

        .error {
            background: #ffdddd;
            padding: 10px;
            color: #b30000;
            border-left: 4px solid red;
            margin-bottom: 15px;
        }

        .footer {
            text-align: center;
            margin-top: 12px;
            color: #fff;
            font-size: 14px;
        }
    </style>
</head>

<body>
<div class="overlay"></div>

<div class="login-box">

    <h2>🌾 Cereal System</h2>

    <?php if($error): ?>
        <div class="error"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST">

        <label>Username</label>
        <input type="text" name="username" placeholder="Enter username" required>

        <label>Password</label>
        <input type="password" name="password" placeholder="Enter password" required>

        <button class="btn">Login</button>
    </form>

    <div class="footer">© 2025 Cereal System - Agriculture Edition 🌱</div>

</div>

</body>
</html>
