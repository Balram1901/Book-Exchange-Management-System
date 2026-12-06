```php
<?php
require 'config.php';

$id = (int)($_GET['id'] ?? 0);

$s = $pdo->prepare(
    "SELECT b.*, u.name AS owner
     FROM books b
     JOIN users u ON u.id = b.user_id
     WHERE b.id = ?"
);

$s->execute([$id]);
$b = $s->fetch();

if (!$b) {
    http_response_code(404);
    die("Book not found.");
}

$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    require_student();

    if ($b['status'] !== 'Available') {

        $msg = "This book is not available.";

    } elseif ($b['user_id'] == $_SESSION['user_id']) {

        $msg = "You cannot request your own book.";

    } else {

        $check = $pdo->prepare(
            "SELECT COUNT(*) FROM exchange_requests
             WHERE book_id = ?
             AND requester_id = ?
             AND status = 'Pending'"
        );

        $check->execute([$id, $_SESSION['user_id']]);

        if ($check->fetchColumn() > 0) {

            $msg = "You already have a pending request for this book.";

        } else {

            $message = trim($_POST['message'] ?? '');

            $s = $pdo->prepare(
                "INSERT INTO exchange_requests
                 (book_id, requester_id, message)
                 VALUES (?, ?, ?)"
            );

            $s->execute([
                $id,
                $_SESSION['user_id'],
                $message
            ]);

            $msg = "Your exchange request has been sent.";
        }
    }
}
?>

<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <link rel="stylesheet" href="style.css">
    <title><?= h($b['title']) ?></title>
</head>

<body>

<header>
    <a class="brand" href="index.php">📚 Book Exchange</a>

    <nav>
        <a href="index.php">Home</a>

        <?php if (logged_in()): ?>
            <?php if ($_SESSION['role'] === 'admin'): ?>
                <a href="admin_dashboard.php">Dashboard</a>
            <?php else: ?>
                <a href="dashboard.php">Dashboard</a>
            <?php endif; ?>

            <a href="logout.php">Logout</a>
        <?php else: ?>
            <a href="login.php">Login</a>
        <?php endif; ?>
    </nav>
</header>

<main class="container">

    <div class="card">

        <h1><?= h($b['title']) ?></h1>

        <p>Author: <?= h($b['author']) ?></p>

        <p>Category: <?= h($b['category']) ?></p>

        <p>Condition: <?= h($b['condition_status']) ?></p>

        <p><?= h($b['description']) ?></p>

        <p class="muted">
            Owner: <?= h($b['owner']) ?>
            · Status: <?= h($b['status']) ?>
        </p>

        <?php if ($msg): ?>
            <p class="notice"><?= h($msg) ?></p>
        <?php endif; ?>

        <?php if (!logged_in()): ?>

            <a class="btn" href="login.php">Login to request</a>

        <?php elseif ($_SESSION['role'] === 'user' && $b['status'] === 'Available' && $b['user_id'] != $_SESSION['user_id']): ?>

            <form method="post">

                <label>Message to owner (optional)</label>

                <textarea name="message"></textarea>

                <button type="submit">Send Exchange Request</button>

            </form>

        <?php elseif ($_SESSION['role'] === 'admin'): ?>

            <p>Admin cannot send exchange requests.</p>

        <?php elseif ($b['user_id'] == $_SESSION['user_id']): ?>

            <p>This is your own book.</p>

        <?php else: ?>

            <p>This book is currently unavailable.</p>

        <?php endif; ?>

    </div>

</main>

</body>
</html>