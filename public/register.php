<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/users.php';
require_once __DIR__ . '/../src/csrf.php';

session_start();

$token = csrf_token();
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!csrf_validate($_POST['csrf_token'] ?? null)) {
        http_response_code(403);
        $error = 'Invalid CSRF token';
    } elseif ($username === '' || $password === '' || strlen($username) > 50) {
        $error = 'Invalid username or password.';
    } elseif (user_create($username, $password)) {
        header('Location: login.php', true, 302);
        exit;
    } else {
        $error = 'Registration failed.';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Register</title>
</head>
<body>
    <h1>Register</h1>

    <?php if ($error !== ''): ?>
        <p><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="post" action="register.php">
        <input type="hidden" name="csrf_token"
               value="<?= htmlspecialchars($token) ?>">

        <label>Username
            <input name="username" required>
        </label>
        <br>

        <label>Password
            <input type="password" name="password" required>
        </label>
        <br>

        <button type="submit">Register</button>
    </form>
</body>
</html>
