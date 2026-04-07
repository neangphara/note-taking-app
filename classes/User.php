<?php
class User {
    private $conn;
    private $table = 'users';

    public function __construct($db) {
        $this->conn = $db;
    }

    // Method ចុះឈ្មោះ (Register)
    public function register($username, $password) {
        // ឆែកមើលថាតើឈ្មោះនេះមានហើយឬនៅ
        $stmt = $this->conn->prepare("SELECT id FROM " . $this->table . " WHERE username = ?");
        $stmt->execute([$username]);
        if ($stmt->rowCount() > 0) {
            return false; // ឈ្មោះមានរួចហើយ
        }

        // បញ្ចូលទិន្នន័យ
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $this->conn->prepare("INSERT INTO " . $this->table . " (username, password) VALUES (?, ?)");
        return $stmt->execute([$username, $hashed_password]);
    }

    // Method ចូលប្រើប្រាស់ (Login)
    public function login($username, $password) {
        $stmt = $this->conn->prepare("SELECT * FROM " . $this->table . " WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            return true;
        }
        return false;
    }

    // Method ឆែកមើលការ Login
    public function isLoggedIn() {
        return isset($_SESSION['user_id']);
    }
}
?>