<?php
$pdo = new PDO("sqlite:cereal.db");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$pass = password_hash("admin123", PASSWORD_DEFAULT);

$pdo->exec("INSERT INTO admins (username, password, full_name) 
            VALUES ('admin', '$pass', 'System Admin')");

echo "Admin created!";
?>
