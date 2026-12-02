<?php
require 'functions.php';

if (!isset($_SESSION['user'])) { header('Location: index.php'); exit; }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="card">
        <h1>Hi, <?= e($_SESSION['user']) ?>!</h1>
        <div class="alert success">Login successful. You are in.</div>
        <a class="btn" href="logout.php">Log Out</a>
    </div>
</body>
</html>
