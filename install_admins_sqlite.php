<?php
$db = new PDO("sqlite:cereal.db");
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$sql = "
CREATE TABLE IF NOT EXISTS admins (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    username TEXT NOT NULL,
    password TEXT NOT NULL,
    full_name TEXT NOT NULL,
    role TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);
";

$db->exec($sql);

// Insert default admin if not exists
$check = $db->query("SELECT COUNT(*) FROM admins")->fetchColumn();

if ($check == 0) {
    $password = password_hash("admin123", PASSWORD_DEFAULT);
    $db->prepare("INSERT INTO admins (username, password, full_name, role) VALUES (?, ?, ?, ?)")
       ->execute(["admin", $password, "System Admin", "Administrator"]);
}

echo "Admins table created & default admin added!";
