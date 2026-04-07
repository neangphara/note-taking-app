<?php
require_once 'config/Database.php';
require_once 'classes/User.php';

$database = new Database();
$db = $database->getConnection();
$user = new User($db);

$error = '';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    if ($user->register($username, $password)) {
        header("Location: index.php");
        exit;
    } else {
        $error = "ឈ្មោះនេះមានគេប្រើប្រាស់ហើយ!";
    }
}
?>

<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="UTF-8">
    <title>Register - OOP Note App</title>
    <link rel="stylesheet" href="assets/css/style.css?v=<?= time() ?>">
</head>
<body>
    <div class="auth-box">
        <h2>Register</h2>
        <p>Create your account with new <br> username and password</p>
        <?php if($error): ?> <p style="color:red; text-align:center;"><?= $error ?></p> <?php endif; ?>
        <form method="POST">
            <label for="">Username</label>
            <input type="text" name="username" placeholder="Enter your username" required>
            <label for="">Password</label>
            <input type="password" name="password" placeholder="Enter your password" required>
            <button type="submit">Create account</button>
        </form>
        <p>Already have an account? <a href="index.php">Login</a></p>
    </div>
</body>
</html>