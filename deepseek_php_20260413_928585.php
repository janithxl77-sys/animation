<?php
// Database
$db = new SQLite3('shop.db');

// Create tables
$db->exec("CREATE TABLE IF NOT EXISTS products (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT,
    description TEXT,
    price TEXT,
    image TEXT,
    likes INTEGER DEFAULT 0
)");

$db->exec("CREATE TABLE IF NOT EXISTS comments (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    product_id INTEGER,
    comment TEXT,
    is_fake INTEGER DEFAULT 0
)");

$db->exec("CREATE TABLE IF NOT EXISTS users (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    email TEXT UNIQUE,
    password TEXT,
    reset_token TEXT
)");

$db->exec("CREATE TABLE IF NOT EXISTS settings (
    key TEXT PRIMARY KEY,
    value TEXT
)");

// Insert default admin if not exists
$check = $db->querySingle("SELECT COUNT(*) FROM users");
if($check == 0) {
    $hash = password_hash('admin123', PASSWORD_DEFAULT);
    $db->exec("INSERT INTO users (email, password) VALUES ('admin@example.com', '$hash')");
}

// Default location
$loc = $db->querySingle("SELECT value FROM settings WHERE key='location'");
if(!$loc) {
    $db->exec("INSERT INTO settings (key, value) VALUES ('location', 'Nagolla')");
}

// OpenWeatherMap API Key (Free from https://openweathermap.org/api)
$weather_api_key = "YOUR_API_KEY_HERE";  // <-- ඔයාගේ API key එක දාන්න
?>