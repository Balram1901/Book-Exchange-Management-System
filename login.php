```php
<?php
require 'config.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';

    $s = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $s->execute([$email]);
    $u = $s->fetch();

    if ($u && password_verify($password, $u['password'])) {

        session_regenerate_id(true);

        $_SESSION['user_id'] = $u['id'];
        $_SESSION['user_name'] = $u['name'];
        $_SESSION['role'] = $u['role'];

        if ($u['role'] === 'admin') {
            header("Location: admin_dashboard.php");
        } else {
            header("Location: dashboard.php");
        }
        exit;

    } else {
        $error = "Invalid email or password.";
    }
}
?>

<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <link rel="stylesheet" href="style.css">
    <title>Login</title>
</head>
<body>

<header>
    <a class="brand" href="index.php">📚 Book Exchange</a>
</header>

<main class="container">
    <div class="card">

        <h1>Login</h1>

        <?php if ($error): ?>
            <p class="notice error"><?= h($error) ?></p>
        <?php endif; ?>

        <form method="post">
            <label>Email</label>
            <input type="email" name="email" required>

            <label>Password</label>
            <input type="password" name="password" required>

            <button type="submit">Login</button>
        </form>

        <p>New here? <a href="register.php">Create account</a></p>

    </div>
</main>

</body>
</html>