<?php
session_start();
require_once 'config/Database.php';
require_once 'classes/User.php';

$database = new Database();
$db = $database->getConnection();
$user = new User($db);

if ($user->isLoggedIn()) {
    header("Location: dashboard.php");
    exit;
}

$error = '';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    if ($user->login($username, $password)) {
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "ឈ្មោះ ឬលេខសម្ងាត់មិនត្រឹមត្រូវ!";
    }
}
?>

<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="UTF-8">
    <title>Login - OOP Note App</title>
    <link rel="stylesheet" href="assets/css/style.css?v=<?= time() ?>">
</head>
<body>
    <div class="auth-box">
        <h2>Welcome to Note Taking</h2>
        <p>Login to continue</p>
        <?php if($error): ?> <p style="color:red; text-align:center;"><?= $error ?></p> <?php endif; ?>
        <form method="POST">
            <label for="">Username</label>
            <input type="text" name="username" placeholder="Enter your username" required>
            <label for="">Password</label>
            <input type="password" name="password" placeholder="Enter your password" required>
            <button type="submit">Login</button>
        </form>
        <p>Not yet have account? <a href="register.php">Register</a></p>
    </div>
</body>
</html>