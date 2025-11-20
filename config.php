<?php
try {
    $pdo = new PDO("sqlite:cereal.db", null, null, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_TIMEOUT => 5  // prevents "database locked"
    ]);
} catch (Exception $e) {
    die("DATABASE ERROR: " . $e->getMessage());
}
?>
