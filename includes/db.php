<?php
// db.php - Database connection setup using PDO

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', ''); // Default empty password for XAMPP MySQL
define('DB_NAME', 'travelgo');

// Dynamic base URL definition to ensure links resolve properly from root and admin subdirectories
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https://" : "http://";
$host = $_SERVER['HTTP_HOST'];
$script_name = $_SERVER['SCRIPT_NAME'];
$project_folder = str_replace(basename($script_name), '', $script_name);
if (strpos($project_folder, '/admin/') !== false) {
    $project_folder = str_replace('admin/', '', $project_folder);
}
define('BASE_URL', $protocol . $host . $project_folder);

try {
    // Establish connection with UTF-8 character encoding support
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Error mode exception
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // Associative array fetches
            PDO::ATTR_EMULATE_PREPARES   => false,                  // Disable emulation for better SQL injection protection
        ]
    );
} catch (PDOException $e) {
    // Stop execution and display a simple connection error
    die("Connection failed: " . $e->getMessage());
}
?>
