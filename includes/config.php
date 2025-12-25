<?php
// DATABASE CONFIG
$host = 'localhost';
$dbname = 'portfolio_db';
$username = 'root';
$password = 'root';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

// BASE URL CONFIG
// Change '/port/' to your project folder if needed
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https://" : "http://";
$hostName = $_SERVER['HTTP_HOST'] ?? 'localhost';
$projectFolder = '/port/'; // replace with your project folder name
$baseUrl = $protocol . $hostName . $projectFolder;

// UPLOADS DIRECTORY
$uploadsDir = __DIR__ . '/../uploads/';
if (!is_dir($uploadsDir)) {
    mkdir($uploadsDir, 0777, true);
}

// CREATE TABLES IF NOT EXISTS
$sql = "
-- Admin table
CREATE TABLE IF NOT EXISTS admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- About section
CREATE TABLE IF NOT EXISTS about (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title TEXT NOT NULL,
    content TEXT NOT NULL,
    image_path VARCHAR(255),
    cv_path VARCHAR(255),
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
";

// Uncomment if you want to execute table creation automatically
// $pdo->exec($sql);

// INSERT DEFAULT ADMIN IF NOT EXISTS
$checkAdmin = $pdo->query("SELECT COUNT(*) FROM admin")->fetchColumn();
if ($checkAdmin == 0) {
    $hashedPassword = password_hash('admin123', PASSWORD_DEFAULT);
    $pdo->exec("INSERT INTO admin (username, password, email) VALUES ('admin', '$hashedPassword', 'admin@example.com')");
}
?>
