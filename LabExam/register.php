<?php
require 'functions.php';

if (isset($_SESSION['user'])) { header('Location: dashboard.php'); exit; }

$errors = [];
$name = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm'] ?? '';

    if ($name === '')     $errors[] = 'Full name is required.';
    if ($email === '')    $errors[] = 'Email is required.';
    if ($password === '') $errors[] = 'Password is required.';
    if ($confirm === '')  $errors[] = 'Please confirm your password.';

    if ($name !== '' && !preg_match("/^[A-Za-z .'-]{2,50}$/", $name)) {
        $errors[] = 'Name must be 2-50 letters only.';
    }

    if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    }

    // 8+ chars, at least 1 letter and 1 number
    if ($password !== '') {
        if (strlen($password) < 8) {
            $errors[] = 'Password must be at least 8 characters.';
        } elseif (!preg_match('/[A-Za-z]/', $password) || !preg_match('/[0-9]/', $password)) {
            $errors[] = 'Password needs at least one letter and one number.';
        }
    }

    if ($password !== '' && $confirm !== '' && $password !== $confirm) {
        $errors[] = 'Passwords do not match.';
    }

    if (!$errors && find_user($email)) {
        $errors[] = 'That email is already registered.';
    }

    if (!$errors) {
        $users = get_users();
        $users[] = [
            'name' => $name,
            'email' => $email,
            'password' => password_hash($password, PASSWORD_DEFAULT),
        ];
        save_users($users);
        $_SESSION['success'] = 'Account created! You can log in now.';
        header('Location: index.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="card">
        <h1>Create account</h1>
        <p class="sub">It only takes a minute</p>

        <?php if ($errors): ?>
            <div class="alert error">
                <?php foreach ($errors as $err): ?>
                    <div><?= e($err) ?></div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form method="post" novalidate>
            <label for="name">Full name</label>
            <input type="text" id="name" name="name" value="<?= e($name) ?>" placeholder="Juan Dela Cruz">

            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="<?= e($email) ?>" placeholder="you@example.com">

            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="At least 8 characters">

            <label for="confirm">Confirm password</label>
            <input type="password" id="confirm" name="confirm" placeholder="Type it again">

            <button type="submit">Register</button>
        </form>

        <p class="switch">Already have an account? <a href="index.php">Log in</a></p>
    </div>
</body>
</html>
