<?php
require 'config.php';
require_login();

$isAdmin = ($_SESSION['role'] === 'admin');

// Handle Admin and Student actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id = (int)($_POST['id'] ?? 0);
    $action = $_POST['action'] ?? '';

    $s = $pdo->prepare(
        "SELECT r.*, b.user_id AS owner_id
         FROM exchange_requests r
         JOIN books b ON b.id = r.book_id
         WHERE r.id = ?"
    );

    $s->execute([$id]);
    $r = $s->fetch();

    if ($r && $r['status'] === 'Pending') {

        if ($isAdmin && in_array($action, ['Accepted', 'Rejected'], true)) {

            $pdo->prepare(
                "UPDATE exchange_requests SET status = ? WHERE id = ?"
            )->execute([$action, $id]);

            if ($action === 'Accepted') {
                $pdo->prepare(
                    "UPDATE books SET status = 'Reserved' WHERE id = ?"
                )->execute([$r['book_id']]);
            }

        } elseif (
            !$isAdmin &&
            $action === 'cancel' &&
            $r['requester_id'] == $_SESSION['user_id']
        ) {

            $pdo->prepare(
                "UPDATE exchange_requests SET status = 'Cancelled' WHERE id = ?"
            )->execute([$id]);
        }
    }

    header("Location: requests.php");
    exit;
}

// Fetch requests
if ($isAdmin) {

    $sql = "SELECT r.*, b.title,
            u.name AS requester,
            owner.name AS owner
            FROM exchange_requests r
            JOIN books b ON b.id = r.book_id
            JOIN users u ON u.id = r.requester_id
            JOIN users owner ON owner.id = b.user_id
            ORDER BY r.created_at DESC";

    $s = $pdo->query($sql);

} else {

    $sql = "SELECT r.*, b.title,
            u.name AS requester,
            owner.name AS owner
            FROM exchange_requests r
            JOIN books b ON b.id = r.book_id
            JOIN users u ON u.id = r.requester_id
            JOIN users owner ON owner.id = b.user_id
            WHERE r.requester_id = ?
            ORDER BY r.created_at DESC";

    $s = $pdo->prepare($sql);
    $s->execute([$_SESSION['user_id']]);
}

$rows = $s->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style.css">
    <title>Exchange Requests</title>
</head>

<body>

<header>
    <a class="brand" href="index.php">📚 Book Exchange</a>

    <nav>
        <?php if ($isAdmin): ?>
            <a href="admin_dashboard.php">Admin Dashboard</a>
        <?php else: ?>
            <a href="dashboard.php">Student Dashboard</a>
        <?php endif; ?>

        <a href="logout.php">Logout</a>
    </nav>
</header>

<main class="container">

    <div class="card">
        <h1>
            <?php echo $isAdmin ? 'Manage Exchange Requests' : 'My Requests'; ?>
        </h1>

        <?php if (count($rows) > 0): ?>

            <?php foreach ($rows as $row): ?>

                <div class="card">

                    <h3><?php echo h($row['title']); ?></h3>

                    <p>
                        Requester:
                        <?php echo h($row['requester']); ?>
                    </p>

                    <p>
                        Book Owner:
                        <?php echo h($row['owner']); ?>
                    </p>

                    <p>
                        Status:
                        <?php echo h($row['status']); ?>
                    </p>

                    <?php if ($isAdmin && $row['status'] === 'Pending'): ?>

                        <form method="post">
                            <input type="hidden" name="id"
                                   value="<?php echo h($row['id']); ?>">

                            <button type="submit" name="action"
                                    value="Accepted">
                                Accept
                            </button>

                            <button type="submit" name="action"
                                    value="Rejected">
                                Reject
                            </button>
                        </form>

                    <?php elseif (!$isAdmin && $row['status'] === 'Pending'): ?>

                        <form method="post">
                            <input type="hidden" name="id"
                                   value="<?php echo h($row['id']); ?>">

                            <button type="submit" name="action"
                                    value="cancel">
                                Cancel Request
                            </button>
                        </form>

                    <?php endif; ?>

                </div>

            <?php endforeach; ?>

        <?php else: ?>

            <p>No Exchange Requests Found.</p>

        <?php endif; ?>

    </div>

</main>

</body>
</html>