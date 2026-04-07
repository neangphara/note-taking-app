<?php
class Note {
    private $conn;
    private $table = 'notes';

    public function __construct($db) {
        $this->conn = $db;
    }

    // Method បង្កើត Note ថ្មី
    public function create($user_id, $title, $content) {
        $stmt = $this->conn->prepare("INSERT INTO " . $this->table . " (user_id, title, content) VALUES (?, ?, ?)");
        return $stmt->execute([$user_id, $title, $content]);
    }

    // Method ទាញយក Note ទាំងអស់របស់អ្នកប្រើប្រាស់
    public function readAll($user_id) {
        $stmt = $this->conn->prepare("SELECT * FROM " . $this->table . " WHERE user_id = ? ORDER BY created_at DESC");
        $stmt->execute([$user_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Method លុប Note
    public function delete($note_id, $user_id) {
        $stmt = $this->conn->prepare("DELETE FROM " . $this->table . " WHERE id = ? AND user_id = ?");
        return $stmt->execute([$note_id, $user_id]);
    }

    // Method សម្រាប់ទាញយក Note តែមួយ (ដើម្បីយកទិន្នន័យចាស់មកបង្ហាញក្នុង Form)
    public function getNoteById($note_id, $user_id) {
        $stmt = $this->conn->prepare("SELECT * FROM " . $this->table . " WHERE id = ? AND user_id = ?");
        $stmt->execute([$note_id, $user_id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Method សម្រាប់កែប្រែទិន្នន័យ Note (Update)
    public function update($note_id, $user_id, $title, $content) {
        $stmt = $this->conn->prepare("UPDATE " . $this->table . " SET title = ?, content = ? WHERE id = ? AND user_id = ?");
        return $stmt->execute([$title, $content, $note_id, $user_id]);
    }

    // Method សម្រាប់ស្វែងរកកំណត់ត្រា (Search Notes)
    public function searchNotes($user_id, $keyword) {
        // ប្រើសញ្ញា % ទាំងសងខាង ដើម្បីស្វែងរកពាក្យដែលនៅកណ្តាល ដើម ឬចុង
        $searchTerm = "%{$keyword}%"; 
        
        $stmt = $this->conn->prepare("SELECT * FROM " . $this->table . " WHERE user_id = ? AND (title LIKE ? OR content LIKE ?) ORDER BY created_at DESC");
        $stmt->execute([$user_id, $searchTerm, $searchTerm]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>