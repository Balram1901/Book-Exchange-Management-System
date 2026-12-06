```php
<?php
require 'config.php';

// Only Admin can access this dashboard
require_admin();

// Total books
$booksCount = $pdo->query("SELECT COUNT(*) FROM books")->fetchColumn();

// Total students
$usersCount = $pdo->query("SELECT COUNT(*) FROM users WHERE role='user'")->fetchColumn();

// Total requests
$requestsCount = $pdo->query("SELECT COUNT(*) FROM exchange_requests")->fetchColumn();

// Latest books
$s = $pdo->query("SELECT books.*, users.name AS owner FROM books JOIN users ON users.id=books.user_id ORDER BY books.created_at DESC LIMIT 5");
$books = $s->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style.css">
    <title>Admin Dashboard</title>
</head>
<body>

<header>
    <a class="brand" href="index.php">📚 Book Exchange - Admin</a>

    <nav>
        <a href="index.php">Home</a>
        <a href="add_book.php">Add Book</a>
        <a href="requests.php">Manage Requests</a>
        <a href="logout.php">Logout</a>
    </nav>
</header>

<main class="container">

    <div class