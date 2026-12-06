```php
<?php
require 'config.php';

// Only Student can access this dashboard
require_student();

$s = $pdo->prepare(
    "SELECT * FROM books WHERE user_id=? ORDER BY created_at DESC"
);
$s->execute([$_SESSION['user_id']]);
$books = $s->fetchAll();

$r = $pdo->prepare(
    "SELECT COUNT(*) FROM exchange_requests WHERE requester_id=? AND status='Pending'"
);
$r->execute([$_SESSION['user_id']]);
$pending = $r->fetchColumn();
?>

<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <link rel="stylesheet" href="style.css">
    <title>Student Dashboard</title>
</head>
<body>

<header>
    <a class="brand" href="index.php">📚 Book Exchange</a>

    <nav>
        <a href="index.php">Home</a>
        <a href="requests.php">My Requests</a>
        <a href="logout.php">Logout</a>
    </nav>
</header>

<main class="container">

    <div class="card">
        <h1>Welcome, <?= h($_SESSION['user_name']) ?></h1>

        <p>You have <?= h($pending) ?> pending request(s).</p>

        <a class="btn" href="index.php">Explore Books</a>
    </div>

    <h2>Your Listed Books</h2>

    <div class="grid">

        <?php foreach ($books as $b): ?>

            <div class="card">
                <h3><?= h($b['title']) ?></h3>

                <p class="muted">
                    <?= h($b['author']) ?> · <?= h($b['status']) ?>
                </p>
            </div>

        <?php endforeach; ?>

    </div>

    <?php if (!$books): ?>
        <div class="card">
            You have not listed any books yet.
        </div>
    <?php endif; ?>

</main>

</body>
</html>
