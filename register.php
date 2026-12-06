```php
<?php
require 'config.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim($_POST['name'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $pass = $_POST['password'] ?? '';

    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($pass) < 6) {

        $error = "Enter a name, valid email and password of at least 6 characters.";

    } else {

        try {
            $s = $pdo->prepare(
                "INSERT INTO users(name, email, password, role) VALUES(?,?,?,?)"
            );

            $s->execute([
                $name,
                $email,
                password_hash($pass, PASSWORD_DEFAULT),
                'user'
            ]);

            session_regenerate_id(true);

            $_SESSION['user_id'] = $pdo->lastInsertId();
            $_SESSION['user_name'] = $name;
            $_SESSION['role'] = 'user';

            header("Location: dashboard.php");
            exit;

        } catch (PDOException $e) {
            $error = "This email may already be registered.";
        }
    }
}
?>

<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <link rel="stylesheet" href="style.css">
    <title>Register</title>
</head>
<body>

<header>
    <a class="brand" href="index.php">📚 Book Exchange</a>
</header>

<main class="container">
    <div class="card">

        <h1>Create account</h1>

        <?php if ($error): ?>
            <p class="notice error"><?= h($error) ?></p>
        <?php endif; ?>

        <form method="post">

            <label>Full name</label>
            <input name="name" required>

            <label>Email</label>
            <input type="email" name="email" required>

            <label>Password (minimum 6 characters)</label>
            <input type="password" name="password" minlength="6" required>

            <button type="submit">Register</button>

        </form>

        <p>Already registered? <a href="login.php">Login</a></p>

    </div>
</main>

</body>
</html>
