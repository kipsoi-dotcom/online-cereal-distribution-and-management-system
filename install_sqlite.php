<?php
try {
    $pdo = new PDO("sqlite:cereal.db");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // CREATE PRODUCTS TABLE
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS products (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            name TEXT NOT NULL,
            price REAL NOT NULL,
            quantity INTEGER NOT NULL,
            image TEXT,
            created_at TEXT DEFAULT CURRENT_TIMESTAMP
        );
    ");

    // CREATE SALES TABLE
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS sales (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            product_id INTEGER NOT NULL,
            customer TEXT NOT NULL,
            quantity INTEGER NOT NULL,
            total_price REAL NOT NULL,
            created_at TEXT DEFAULT CURRENT_TIMESTAMP
        );
    ");

    // CREATE ADMINS TABLE
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS admins (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            username TEXT NOT NULL,
            password TEXT NOT NULL,
            full_name TEXT,
            email TEXT,
            role TEXT,
            created_at TEXT DEFAULT CURRENT_TIMESTAMP
        );
    ");

    echo "SQLite database setup completed successfully!";

} catch (Exception $e) {
    die("ERROR: " . $e->getMessage());
}
?>
