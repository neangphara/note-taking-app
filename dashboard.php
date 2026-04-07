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

// Search Logic
$search_keyword = '';
if (isset($_GET['search']) && !empty(trim($_GET['search']))) {
    $search_keyword = trim($_GET['search']);
    $notes = $noteObj->searchNotes($user_id, $search_keyword);
} else {
    $notes = $noteObj->readAll($user_id);
}
?>

    <div class="container">
        <!-- Create Note Button -->
        <div style="margin-bottom: 2rem;">
            <a href="create_note.php" style="display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.75rem 1.5rem; background: #333; color: #fff; text-decoration: none; border-radius: 4px; font-size: 0.95rem;">
                <span class="material-symbols-outlined" style="font-size: 20px;">add</span>
                Create Note
            </a>
        </div>

        <!-- Search Bar -->
        <form method="GET" class="search-form" action="dashboard.php">
            <input type="text" name="search" placeholder="Search notes (title or content)..." value="<?= htmlspecialchars($search_keyword) ?>">
            <button type="submit" style="display: inline-flex; align-items: center; gap: 0.5rem;">
                <span class="material-symbols-outlined" style="font-size: 20px;">search</span>
                Search
            </button>
            <?php if (!empty($search_keyword)): ?>
                <a href="dashboard.php" class="clear-search" style="display: inline-flex; align-items: center; gap: 0.5rem;">
                    <span class="material-symbols-outlined" style="font-size: 18px;">close</span>
                    Clear
                </a>
            <?php endif; ?>
        </form>

        <!-- Notes Grid -->
        <div class="note-grid">
            <?php foreach($notes as $note): ?>
                <div class="note-card">
                    <div class="note-actions">
                        <a href="view_note.php?id=<?= $note['id'] ?>" class="edit-btn">View</a>
                    </div>

                    <h3><?= htmlspecialchars($note['title']) ?></h3>

                    <div class="note-preview">
                        <?= nl2br(htmlspecialchars($note['content'])) ?>
                    </div>

                    <small>
                        <?= date('M d, Y \a\t h:i A', strtotime($note['created_at'])) ?>
                    </small>
                </div>
            <?php endforeach; ?>

            <?php if(count($notes) === 0): ?>
                <p class="empty-state">
                    <?php echo !empty($search_keyword) ? "No notes found for '<b>" . htmlspecialchars($search_keyword) . "</b>'" : "You don't have any notes yet. Create one!"; ?>
                </p>
            <?php endif; ?>
        </div>
    </div>

<?php include 'layouts/footer.php'; ?>
