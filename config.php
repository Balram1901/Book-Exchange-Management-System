```php
<?php
$host = "localhost";
$dbname = "book_exchange";
$username = "root";
$password = "";

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );
} catch (PDOException $e) {
    die("Database connection failed: " . htmlspecialchars($e->getMessage()));
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function logged_in() {
    return !empty($_SESSION['user_id']);
}

function require_login() {
    if (!logged_in()) {
        header("Location: login.php");
        exit;
    }
}

function require_admin() {
    require_login();

    if (($_SESSION['role'] ?? '') !== 'admin') {
        http_response_code(403);
        exit("Access Denied: Only Admin can access this page.");
    }
}

function require_student() {
    require_login();

    if (($_SESSION['role'] ?? '') !== 'user') {
        http_response_code(403);
        exit("Access Denied: Student only.");
    }
}