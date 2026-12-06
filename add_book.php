```php
<?php
require 'config.php';

// Only Admin can add books
require_admin();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title = trim($_POST['title'] ?? '');
    $author = trim($_POST['author'] ?? '');
    $cat = trim($_POST['category'] ?? '');
    $cond = $_POST['condition_status'] ?? 'Good';
    $desc = trim($_POST['description'] ?? '');

    if ($title === '' || $author === '' || $cat === '') {

        $error = "Please fill all required fields.";

    } else {

        $s = $pdo->prepare(
            "INSERT INTO books(user_id, title, author, category, condition_status, description)
             VALUES(?,?,?,?,?,?)"
        );

        $s->execute([
            $_SESSION['user_id'],
            $title,
            $author,
            $cat,
            $cond,
            $desc
        ]);

        header("Location: admin_dashboard.php");
        exit;
    }
}
?>

<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <link rel="stylesheet" href="style.css">
    <title>Add Book</title>
</head>
<body>

<header>
    <a class="brand" href="index.php">📚 Book Exchange</a>
</header>

<main class="container">
    <div class="card">

        <h1>List a Book</h1>

        <?php if ($error): ?>
            <p class="notice error"><?= h($error) ?></p>
        <?php endif; ?>

        <form method="post">

            <label>Book Title *</label>
            <input name="title" required>

            <label>Author *</label>
            <input name="author" required>

            <label>Category *</label>
            <input name="category" required>

            <label>Condition</label>
            <select name="condition_status">
                <option>New</option>
                <option>Like New</option>
                <option selected>Good</option>
                <option>Fair</option>
            </select>

            <label>Description</label>
            <textarea name="description" rows="4"></textarea>

            <button type="submit">Publish Book</button>

        </form>

    </div>
</main>

</body>
</html>