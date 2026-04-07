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

// Check if user is logged in
if (!$user->isLoggedIn()) {
    header("Location: index.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$note_id = $_GET['id'] ?? null;

// If no ID, redirect to dashboard
if (!$note_id) {
    header("Location: dashboard.php");
    exit;
}

// Get note data
$note = $noteObj->getNoteById($note_id, $user_id);

// If note doesn't exist or doesn't belong to user
if (!$note) {
    header("Location: dashboard.php");
    exit;
}

// Handle form submissions
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Update note
    if (isset($_POST['update_note'])) {
        $title = $_POST['title'];
        $content = $_POST['content'];

        if ($noteObj->update($note_id, $user_id, $title, $content)) {
            header("Location: dashboard.php");
            exit;
        }
    }

    // Delete note
    if (isset($_POST['delete_note'])) {
        if ($noteObj->delete($note_id, $user_id)) {
            header("Location: dashboard.php");
            exit;
        }
    }
}
?>
    <div class="container">
        <div class="page-header">
            <a href="dashboard.php" class="back-link">
                <span class="material-symbols-outlined">arrow_back</span>
                Back
            </a>
            <h1>Edit Note</h1>
        </div>

        <div class="note-form">
            <form method="POST">
                <input type="text" name="title" value="<?= htmlspecialchars($note['title']) ?>" placeholder="Note title..." required>
                <textarea name="content" rows="8" placeholder="Write your note here..." required><?= htmlspecialchars($note['content']) ?></textarea>

                <div style="display: flex; gap: 0.75rem; margin-top: 1rem;">
                    <button type="submit" name="update_note" style="flex: 1; display: inline-flex; align-items: center; justify-content: center; gap: 0.5rem;">
                        <span class="material-symbols-outlined" style="font-size: 20px;">save</span>
                        Save Changes
                    </button>
                    <button type="submit" name="delete_note" style="flex: 1; background: #d32f2f; display: inline-flex; align-items: center; justify-content: center; gap: 0.5rem;" onclick="return confirm('Are you sure you want to delete this note? This action cannot be undone.')">
                        <span class="material-symbols-outlined" style="font-size: 20px;">delete</span>
                        Delete Note
                    </button>
                </div>
            </form>
        </div>
    </div>

<?php include 'layouts/footer.php'; ?>
