<?php

require_once __DIR__ . '/../config/database.php';

$pdo = getDBConnection();

$query = "
CREATE TABLE IF NOT EXISTS tasks (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    title TEXT NOT NULL,
    description TEXT,
    is_completed INTEGER DEFAULT 0,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
);
";

try {
    $pdo->exec($query);
    echo "Tabel 'tasks' berhasil dibuat atau sudah ada.\n";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
