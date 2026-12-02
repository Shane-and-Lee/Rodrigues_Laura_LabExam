<?php
require 'functions.php';

if (isset($_SESSION['user'])) { header('Location: dashboard.php'); exit; }

$errors = [];
$email = '';

// flash msg from register, shows once
$success = $_SESSION['success'] ?? '';
unset($_SESSION['success']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '')    $errors[] = 'Email is required.';
    if ($password === '') $errors[] = 'Password is required.';

    if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    }

    if (!$errors) {
        $user = find_user($email);
        if ($user && password_verify($password, $user['password'])) {
            session_regenerate_id(true);
            $_SESSION['user'] = $user['name'];
            header('Location: dashboard.php');
            exit;
        }
        $errors[] = 'Wrong email or password.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="card">
        <h1>Welcome back</h1>
        <p class="sub">Log in to your account</p>

        <?php if ($success): ?>
            <div class="alert success"><?= e($success) ?></div>
        <?php endif; ?>

        <?php if ($errors): ?>
            <div class="alert error">
                <?php foreach ($errors as $err): ?>
                    <div><?= e($err) ?></div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form method="post" novalidate>
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="<?= e($email) ?>" placeholder="you@example.com">

            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="Your password">

            <button type="submit">Log In</button>
        </form>

        <p class="switch">No account yet? <a href="register.php">Register here</a></p>
    </div>
</body>
</html>
