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
?>

    <div class="container">
        <div class="page-header">
            <a href="dashboard.php" class="back-link">
                <span class="material-symbols-outlined">arrow_back</span>
                Back
            </a>
            <h1>View Note</h1>
        </div>

        <!-- Note Display -->
        <div class="view-note-container">
            <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 1rem;">
                <div>
                    <h1 class="view-note-title" style="margin-bottom: 0.5rem; border: none; padding: 0;"><?= htmlspecialchars($note['title']) ?></h1>
                    <small>
                        Created: <?= date('M d, Y \a\t h:i A', strtotime($note['created_at'])) ?>
                    </small>
                </div>
                <a href="edit_note.php?id=<?= $note['id'] ?>" style="display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.5rem 1rem; background: #333; color: #fff; border-radius: 4px; text-decoration: none; font-size: 0.9rem;">
                    <span class="material-symbols-outlined" style="font-size: 18px;">edit</span>
                    Edit
                </a>
            </div>

            <div class="view-note-content">
                <?= nl2br(htmlspecialchars($note['content'])) ?>
            </div>
        </div>
    </div>

<?php include 'layouts/footer.php'; ?>
