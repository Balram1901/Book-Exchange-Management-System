```php
<?php
require 'config.php';

$q = trim($_GET['q'] ?? '');

$sql = "SELECT books.*, users.name AS owner
        FROM books
        JOIN users ON users.id = books.user_id
        WHERE books.status = 'Available'";

$params = [];

if ($q !== '') {
    $sql .= " AND (books.title LIKE ? OR books.author LIKE ? OR books.category LIKE ?)";
    $like = "%$q%";
    $params = [$like, $like, $like];
}

$sql .= " ORDER BY books.created_at DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$books = $stmt->fetchAll();
?>

<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Book Exchange</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<header>

    <a class="brand" href="index.php">📚 Book Exchange</a>

    <nav>

        <a href="index.php">Home</a>

        <?php if (logged_in()): ?>

            <?php if ($_SESSION['role'] === 'admin'): ?>

                <a href="admin_dashboard.php">Admin Dashboard</a>
                <a href="add_book.php">Add Book</a>
                <a href="requests.php">Manage Requests</a>

            <?php else: ?>

                <a href="dashboard.php">Student Dashboard</a>
                <a href="requests.php">My Requests</a>

            <?php endif; ?>

            <a href="logout.php">Logout</a>

        <?php else: ?>

            <a href="login.php">Login</a>
            <a href="register.php">Register</a>

        <?php endif; ?>

    </nav>

</header>

<main class="container">

    <section class="card">

        <h1>Find a Book. Share a Story.</h1>

        <p class="muted">
            Discover books listed by other readers and request an exchange.
        </p>

        <form method="get">

            <input
                name="q"
                placeholder="Search by title, author or category"
                value="<?= h($q) ?>"
            >

            <button type="submit">Search Books</button>

        </form>

    </section>

    <h2>Available Books</h2>

    <div class="grid">

        <?php foreach ($books as $b): ?>

            <article class="card book">

                <h3><?= h($b['title']) ?></h3>

                <p>By <?= h($b['author']) ?></p>

                <p class="muted">
                    <?= h($b['category']) ?>
                    · Condition: <?= h($b['condition_status']) ?>
                </p>

                <p><?= h($b['description']) ?></p>

                <p class="muted">
                    Listed by <?= h($b['owner']) ?>
                </p>

                <a class="btn" href="book.php?id=<?= h($b['id']) ?>">
                    View / Request
                </a>

            </article>

        <?php endforeach; ?>

    </div>

    <?php if (!$books): ?>

        <p class="card">
            No available books found. Try another search.
        </p>

    <?php endif; ?>

</main>

<footer>
    Book Exchange Management System · Minor Project
</footer>

</body>
</html>