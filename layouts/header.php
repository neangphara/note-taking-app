<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - OOP Note App</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" />
    <link rel="stylesheet" href="assets/css/style.css?v=<?= time() ?>">
</head>
<body>
    <div class="nav-bar">
        <h2>Hello, <?= htmlspecialchars($_SESSION['username']) ?>!</h2>
        <a href="logout.php">Logout</a>
    </div>

      
    