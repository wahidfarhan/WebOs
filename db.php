<?php
// api/db.php
$dbPath = __DIR__ . '/app.sqlite';
$dsn = 'sqlite:' . $dbPath;

try {
    $db = new PDO($dsn);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Create users table if it doesn't exist
    $query = "CREATE TABLE IF NOT EXISTS users (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        username TEXT UNIQUE NOT NULL,
        password TEXT NOT NULL,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )";
    $db->exec($query);

    // Create public_links table
    $query = "CREATE TABLE IF NOT EXISTS public_links (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        user_id INTEGER,
        file_path TEXT NOT NULL,
        token TEXT UNIQUE NOT NULL,
        expires_at DATETIME,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id)
    )";
    $db->exec($query);

    // Create user_apps table (pins on desktop)
    $query = "CREATE TABLE IF NOT EXISTS user_apps (
        user_id INTEGER,
        app_id TEXT NOT NULL,
        PRIMARY KEY (user_id, app_id)
    )";
    $db->exec($query);
    
} catch (PDOException $e) {
    // If the error is about a missing table, we can try to handle it or at least report it clearly
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'error' => 'Database error: ' . $e->getMessage()]);
    exit;
}
?>
