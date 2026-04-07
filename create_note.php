<?php
session_start();
require_once 'config/Database.php';
require_once 'classes/User.php';
require_once 'classes/Note.php';

include 'layouts/header.php';

$database = new Database();
$db = $database->getConnection();

$user = new User($db);
$noteObj = new Note($db);

if (!$user->isLoggedIn()) {
    header("Location: index.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Create new note
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_note'])) {
    $title = $_POST['title'];
    $content = $_POST['content'];
    $noteObj->create($user_id, $title, $content);
    header("Location: dashboard.php");
    exit;
}
?>

    <div class="container">
        <div class="page-header">
            <a href="dashboard.php" class="back-link">
                <span class="material-symbols-outlined">arrow_back</span>
                Back
            </a>
            <h1>Create New Note</h1>
        </div>

        <div class="note-form">
            <form method="POST">
                <input type="text" name="title" placeholder="Note title..." required>
                <textarea name="content" rows="8" placeholder="Write your note here..." required></textarea>
                <button type="submit" name="add_note" style="display: inline-flex; align-items: center; justify-content: center; gap: 0.5rem;">
                    <span class="material-symbols-outlined" style="font-size: 20px;">add</span>
                    Save Note
                </button>
            </form>
        </div>
    </div>

<?php include 'layouts/footer.php'; ?>
