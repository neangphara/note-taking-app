# How to Build a Note-Taking App with PHP and MySQL

A complete step-by-step guide to building a clean, minimalist note-taking application from scratch.

---

## Table of Contents
1. [Project Overview](#project-overview)
2. [Prerequisites](#prerequisites)
3. [Step 1: Database Setup](#step-1-database-setup)
4. [Step 2: Project Structure](#step-2-project-structure)
5. [Step 3: Database Connection](#step-3-database-connection)
6. [Step 4: User Authentication](#step-4-user-authentication)
7. [Step 5: Note Management](#step-5-note-management)
8. [Step 6: User Interface](#step-6-user-interface)
9. [Step 7: Styling](#step-7-styling)
10. [Step 8: Testing](#step-8-testing)

---

## Project Overview

**What we're building:**
- A web-based note-taking application
- User authentication (login/register)
- CRUD operations (Create, Read, Update, Delete notes)
- Search functionality
- Clean, minimalist design

**Tech Stack:**
- **Backend**: PHP (Object-Oriented Programming)
- **Database**: MySQL
- **Frontend**: HTML5, CSS3
- **Icons**: Google Material Icons

---

## Prerequisites

Before starting, make sure you have:
- **PHP** (version 7.4 or higher)
- **MySQL** database
- **Web server** (Apache/Nginx) or Laravel Herd
- Basic knowledge of:
  - PHP
  - MySQL
  - HTML/CSS
  - Object-Oriented Programming

---

## Step 1: Database Setup

### 1.1 Create Database

Open your MySQL client and run:

```sql
CREATE DATABASE note_app;
USE note_app;
```

### 1.2 Create Users Table

```sql
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

**Explanation:**
- `id`: Unique identifier for each user
- `username`: User's login name (must be unique)
- `password`: Hashed password (never store plain text!)
- `created_at`: Account creation timestamp

### 1.3 Create Notes Table

```sql
CREATE TABLE notes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    title VARCHAR(255) NOT NULL,
    content TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);
```

**Explanation:**
- `id`: Unique identifier for each note
- `user_id`: Links note to its owner
- `title`: Note title
- `content`: Note content (can be long)
- `FOREIGN KEY`: Ensures data integrity (deleting user deletes their notes)

---

## Step 2: Project Structure

Create this folder structure:

```
note-taking-app/
├── index.php              # Login page
├── register.php           # Registration page
├── dashboard.php          # Main dashboard
├── create_note.php        # Create new note
├── view_note.php          # View single note
├── edit_note.php          # Edit/delete note
├── logout.php             # Logout handler
├── config/
│   └── Database.php       # Database connection
├── classes/
│   ├── User.php          # User authentication
│   └── Note.php          # Note operations
├── layouts/
│   ├── header.php        # Common header
│   └── footer.php        # Common footer
└── assets/
    └── css/
        └── style.css     # Styles
```

---

## Step 3: Database Connection

### 3.1 Create Database Class

**File:** `config/Database.php`

```php
<?php
class Database {
    private $host = 'localhost';
    private $db_name = 'note_app';
    private $username = 'root';
    private $password = '';
    private $conn;

    public function getConnection() {
        $this->conn = null;

        try {
            $this->conn = new PDO(
                "mysql:host=" . $this->host . ";dbname=" . $this->db_name,
                $this->username,
                $this->password
            );
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->conn->exec("set names utf8");
        } catch(PDOException $e) {
            echo "Connection Error: " . $e->getMessage();
        }

        return $this->conn;
    }
}
?>
```

**Key Points:**
- Uses PDO (PHP Data Objects) for database access
- PDO is more secure than mysqli
- UTF-8 encoding for international characters
- Error handling with try-catch

---

## Step 4: User Authentication

### 4.1 Create User Class

**File:** `classes/User.php`

```php
<?php
class User {
    private $conn;
    private $table = 'users';

    public function __construct($db) {
        $this->conn = $db;
    }

    // Register new user
    public function register($username, $password) {
        $query = "INSERT INTO " . $this->table . " (username, password) VALUES (:username, :password)";
        $stmt = $this->conn->prepare($query);

        // Hash password for security
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        $stmt->bindParam(':username', $username);
        $stmt->bindParam(':password', $hashed_password);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Login user
    public function login($username, $password) {
        $query = "SELECT id, username, password FROM " . $this->table . " WHERE username = :username";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':username', $username);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);

            // Verify password
            if (password_verify($password, $row['password'])) {
                session_start();
                $_SESSION['user_id'] = $row['id'];
                $_SESSION['username'] = $row['username'];
                return true;
            }
        }
        return false;
    }

    // Check if user is logged in
    public function isLoggedIn() {
        return isset($_SESSION['user_id']);
    }

    // Logout user
    public function logout() {
        session_destroy();
    }
}
?>
```

**Security Features:**
- Password hashing with `password_hash()`
- Password verification with `password_verify()`
- Prepared statements prevent SQL injection
- Session-based authentication

---

## Step 5: Note Management

### 5.1 Create Note Class

**File:** `classes/Note.php`

```php
<?php
class Note {
    private $conn;
    private $table = 'notes';

    public function __construct($db) {
        $this->conn = $db;
    }

    // Create new note
    public function create($user_id, $title, $content) {
        $query = "INSERT INTO " . $this->table . " (user_id, title, content) VALUES (:user_id, :title, :content)";
        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':user_id', $user_id);
        $stmt->bindParam(':title', $title);
        $stmt->bindParam(':content', $content);

        return $stmt->execute();
    }

    // Get all notes for user
    public function readAll($user_id) {
        $query = "SELECT * FROM " . $this->table . " WHERE user_id = :user_id ORDER BY created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':user_id', $user_id);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Get single note by ID
    public function getNoteById($note_id, $user_id) {
        $query = "SELECT * FROM " . $this->table . " WHERE id = :id AND user_id = :user_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $note_id);
        $stmt->bindParam(':user_id', $user_id);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Update note
    public function update($note_id, $user_id, $title, $content) {
        $query = "UPDATE " . $this->table . " SET title = :title, content = :content WHERE id = :id AND user_id = :user_id";
        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':title', $title);
        $stmt->bindParam(':content', $content);
        $stmt->bindParam(':id', $note_id);
        $stmt->bindParam(':user_id', $user_id);

        return $stmt->execute();
    }

    // Delete note
    public function delete($note_id, $user_id) {
        $query = "DELETE FROM " . $this->table . " WHERE id = :id AND user_id = :user_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $note_id);
        $stmt->bindParam(':user_id', $user_id);

        return $stmt->execute();
    }

    // Search notes
    public function searchNotes($user_id, $keyword) {
        $query = "SELECT * FROM " . $this->table . " WHERE user_id = :user_id AND (title LIKE :keyword OR content LIKE :keyword) ORDER BY created_at DESC";
        $stmt = $this->conn->prepare($query);

        $search = "%{$keyword}%";
        $stmt->bindParam(':user_id', $user_id);
        $stmt->bindParam(':keyword', $search);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>
```

**CRUD Operations Explained:**
- **Create**: Insert new note
- **Read**: Get all notes or single note
- **Update**: Modify existing note
- **Delete**: Remove note
- **Search**: Find notes by keyword

**Security:**
- Always check `user_id` to prevent users accessing others' notes
- Use prepared statements

---

## Step 6: User Interface

### 6.1 Create Header Layout

**File:** `layouts/header.php`

```php
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Note Taking App</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
    <link rel="stylesheet" href="assets/css/style.css?v=<?= time() ?>">
</head>
<body>
    <div class="nav-bar">
        <h2>Hello, <?= htmlspecialchars($_SESSION['username']) ?>!</h2>
        <a href="logout.php">Logout</a>
    </div>
```

**Note:** The `?v=<?= time() ?>` prevents browser caching issues.

### 6.2 Create Footer Layout

**File:** `layouts/footer.php`

```php
    <div class="footer">
        <p>&copy; 2024 Note Taking App. Built with PHP & MySQL.</p>
    </div>
</body>
</html>
```

### 6.3 Create Login Page

**File:** `index.php`

```php
<?php
session_start();
require_once 'config/Database.php';
require_once 'classes/User.php';

$database = new Database();
$db = $database->getConnection();
$user = new User($db);

// Redirect if already logged in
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
        $error = "Invalid username or password!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login - Note App</title>
    <link rel="stylesheet" href="assets/css/style.css?v=<?= time() ?>">
</head>
<body>
    <div class="auth-box">
        <h2>Welcome to Note Taking App!</h2>
        <p>Please enter your username and password to continue</p>

        <?php if($error): ?>
            <p class="error-message"><?= $error ?></p>
        <?php endif; ?>

        <form method="POST">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Login</button>
        </form>

        <p>Not yet have account? <a href="register.php">Register</a></p>
    </div>
</body>
</html>
```

### 6.4 Create Registration Page

**File:** `register.php`

```php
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
        $error = "Username already exists!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register - Note App</title>
    <link rel="stylesheet" href="assets/css/style.css?v=<?= time() ?>">
</head>
<body>
    <div class="auth-box">
        <h2>Register</h2>
        <p>Create your account with new username and password</p>

        <?php if($error): ?>
            <p class="error-message"><?= $error ?></p>
        <?php endif; ?>

        <form method="POST">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Create account</button>
        </form>

        <p>Already have an account? <a href="index.php">Login</a></p>
    </div>
</body>
</html>
```

### 6.5 Create Dashboard

**File:** `dashboard.php`

```php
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

// Check authentication
if (!$user->isLoggedIn()) {
    header("Location: index.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Search functionality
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
        <a href="create_note.php" style="display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.75rem 1.5rem; background: #333; color: #fff; text-decoration: none; border-radius: 4px;">
            <span class="material-symbols-outlined">add</span>
            Create Note
        </a>
    </div>

    <!-- Search Bar -->
    <form method="GET" class="search-form" action="dashboard.php">
        <input type="text" name="search" placeholder="Search notes..." value="<?= htmlspecialchars($search_keyword) ?>">
        <button type="submit">Search</button>
        <?php if (!empty($search_keyword)): ?>
            <a href="dashboard.php" class="clear-search">Clear</a>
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

                <small><?= date('M d, Y', strtotime($note['created_at'])) ?></small>
            </div>
        <?php endforeach; ?>

        <?php if(count($notes) === 0): ?>
            <p class="empty-state">
                <?php echo !empty($search_keyword) ? "No notes found" : "You don't have any notes yet. Create one!"; ?>
            </p>
        <?php endif; ?>
    </div>
</div>

<?php include 'layouts/footer.php'; ?>
```

### 6.6 Create Note Page

**File:** `create_note.php`

```php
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

// Handle form submission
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
            <button type="submit" name="add_note">Save Note</button>
        </form>
    </div>
</div>

<?php include 'layouts/footer.php'; ?>
```

### 6.7 View Note Page

**File:** `view_note.php`

```php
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
$note_id = $_GET['id'] ?? null;

if (!$note_id) {
    header("Location: dashboard.php");
    exit;
}

$note = $noteObj->getNoteById($note_id, $user_id);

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

    <div class="view-note-container">
        <h1 class="view-note-title"><?= htmlspecialchars($note['title']) ?></h1>
        <small>Created: <?= date('M d, Y', strtotime($note['created_at'])) ?></small>

        <div class="view-note-content">
            <?= nl2br(htmlspecialchars($note['content'])) ?>
        </div>

        <a href="edit_note.php?id=<?= $note['id'] ?>" class="edit-btn">Edit</a>
    </div>
</div>

<?php include 'layouts/footer.php'; ?>
```

### 6.8 Edit Note Page

**File:** `edit_note.php`

```php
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
$note_id = $_GET['id'] ?? null;

if (!$note_id) {
    header("Location: dashboard.php");
    exit;
}

$note = $noteObj->getNoteById($note_id, $user_id);

if (!$note) {
    header("Location: dashboard.php");
    exit;
}

// Handle form submissions
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['update_note'])) {
        $title = $_POST['title'];
        $content = $_POST['content'];

        if ($noteObj->update($note_id, $user_id, $title, $content)) {
            header("Location: dashboard.php");
            exit;
        }
    }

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
            <input type="text" name="title" value="<?= htmlspecialchars($note['title']) ?>" required>
            <textarea name="content" rows="8" required><?= htmlspecialchars($note['content']) ?></textarea>

            <div style="display: flex; gap: 0.75rem; margin-top: 1rem;">
                <button type="submit" name="update_note" style="flex: 1;">Save Changes</button>
                <button type="submit" name="delete_note" style="flex: 1; background: #d32f2f;" onclick="return confirm('Are you sure?')">Delete</button>
            </div>
        </form>
    </div>
</div>

<?php include 'layouts/footer.php'; ?>
```

### 6.9 Logout Handler

**File:** `logout.php`

```php
<?php
session_start();
session_destroy();
header("Location: index.php");
exit;
?>
```

---

## Step 7: Styling

### 7.1 Create CSS File

**File:** `assets/css/style.css`

```css
/* Clean Minimalist Design */

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Arial, sans-serif;
    background: #fafafa;
    color: #333;
    line-height: 1.6;
}

/* Navigation Bar */
.nav-bar {
    background: #fff;
    border-bottom: 1px solid #e0e0e0;
    padding: 1rem 2rem;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.nav-bar h2 {
    font-size: 1.2rem;
    font-weight: 600;
}

.nav-bar a {
    color: red;
    padding: 0.5rem 1rem;
    border-radius: 4px;
    text-decoration: none;
}

/* Container */
.container {
    max-width: 900px;
    margin: 2rem auto;
    padding: 0 1.5rem;
}

/* Auth Box */
.auth-box {
    background: #fff;
    max-width: 400px;
    margin: 4rem auto;
    padding: 2.5rem;
    border-radius: 8px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.08);
}

/* Forms */
input[type="text"],
input[type="password"],
textarea {
    width: 100%;
    padding: 0.75rem;
    margin: 0.5rem 0;
    border: 1px solid #ddd;
    border-radius: 4px;
    font-size: 0.95rem;
}

input:focus,
textarea:focus {
    outline: none;
    border-color: #333;
}

button {
    width: 100%;
    padding: 0.75rem;
    background: #333;
    color: #fff;
    border: none;
    border-radius: 4px;
    cursor: pointer;
}

button:hover {
    background: #000;
}

/* Note Grid */
.note-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 1.5rem;
}

.note-card {
    background: #fff;
    padding: 1.5rem;
    border-radius: 6px;
    box-shadow: 0 1px 4px rgba(0,0,0,0.08);
    position: relative;
}

.note-card:hover {
    box-shadow: 0 4px 12px rgba(0,0,0,0.12);
}

/* Responsive */
@media (max-width: 768px) {
    .note-grid {
        grid-template-columns: 1fr;
    }
}
```

---

## Step 8: Testing

### 8.1 Test Checklist

**Authentication:**
- [ ] Register new user
- [ ] Login with correct credentials
- [ ] Login fails with wrong password
- [ ] Logout works

**Note Operations:**
- [ ] Create new note
- [ ] View all notes
- [ ] View single note
- [ ] Edit note
- [ ] Delete note
- [ ] Search notes

**Security:**
- [ ] Cannot access dashboard without login
- [ ] Cannot view other users' notes
- [ ] SQL injection prevention works
- [ ] XSS prevention works

### 8.2 Common Issues & Solutions

**Issue:** Database connection fails
**Solution:** Check database credentials in `config/Database.php`

**Issue:** CSS not loading
**Solution:** Add `?v=<?= time() ?>` to CSS link

**Issue:** Session not working
**Solution:** Make sure `session_start()` is at the top of every protected page

**Issue:** Notes not displaying
**Solution:** Check if user is logged in and user_id is set in session

---

## Conclusion

You now have a fully functional note-taking app! 🎉

**What you learned:**
- PHP OOP (Object-Oriented Programming)
- MySQL database design
- User authentication & sessions
- CRUD operations
- Security best practices
- Clean UI design

**Next Steps:**
- Add categories/tags
- Add rich text editor
- Add note sharing
- Add export to PDF
- Add mobile app version

---

## Additional Resources

- [PHP Documentation](https://www.php.net/docs.php)
- [MySQL Documentation](https://dev.mysql.com/doc/)
- [PDO Tutorial](https://www.php.net/manual/en/book.pdo.php)
- [Material Icons](https://fonts.google.com/icons)

---

**Author:** Built with ❤️ using PHP & MySQL
**License:** MIT
