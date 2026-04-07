<?php
class Database {
    private $host = 'localhost';
    private $dbname = 'note_app';
    private $username = 'root';
    private $password = '';
    public $conn;

    // Method សម្រាប់ភ្ជាប់ Database
    public function getConnection() {
        $this->conn = null;
        try {
            $this->conn = new PDO("mysql:host=" . $this->host . ";dbname=" . $this->dbname, $this->username, $this->password);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch(PDOException $e) {
            echo "បរាជ័យក្នុងការភ្ជាប់ Database: " . $e->getMessage();
        }
        return $this->conn;
    }
}
?>