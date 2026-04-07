# Note-Taking App

A clean, minimalist note-taking application built with PHP and MySQL.

![PHP](https://img.shields.io/badge/PHP-7.4+-blue)
![MySQL](https://img.shields.io/badge/MySQL-5.7+-orange)
![License](https://img.shields.io/badge/license-MIT-green)

## Features

✅ **User Authentication**
- Secure login & registration
- Password hashing
- Session management

✅ **Note Management**
- Create, Read, Update, Delete notes
- Search functionality
- User-specific notes

✅ **Clean Design**
- Minimalist UI
- Responsive layout
- Material Design icons

## Quick Start

### Prerequisites

- PHP 7.4 or higher
- MySQL 5.7 or higher
- Web server (Apache/Nginx) or Laravel Herd

### Installation

1. **Clone the repository**
   ```bash
   git clone <your-repo-url>
   cd note-taking-app
   ```

2. **Create database**
   ```sql
   CREATE DATABASE note_app;
   ```

3. **Import database schema**
   ```sql
   USE note_app;

   CREATE TABLE users (
       id INT AUTO_INCREMENT PRIMARY KEY,
       username VARCHAR(50) UNIQUE NOT NULL,
       password VARCHAR(255) NOT NULL,
       created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
   );

   CREATE TABLE notes (
       id INT AUTO_INCREMENT PRIMARY KEY,
       user_id INT NOT NULL,
       title VARCHAR(255) NOT NULL,
       content TEXT NOT NULL,
       created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
       FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
   );
   ```

4. **Configure database connection**

   Edit `config/Database.php`:
   ```php
   private $host = 'localhost';
   private $db_name = 'note_app';
   private $username = 'root';
   private $password = '';
   ```

5. **Start your web server**

   Using Laravel Herd:
   ```bash
   # Already running if in ~/Herd directory
   # Access at: http://note-taking-app.test
   ```

   Using PHP built-in server:
   ```bash
   php -S localhost:8000
   ```

6. **Access the app**

   Open your browser:
   ```
   http://localhost:8000  (PHP built-in)
   http://note-taking-app.test  (Laravel Herd)
   ```

## Project Structure

```
note-taking-app/
├── index.php              # Login page
├── register.php           # Registration page
├── dashboard.php          # Main dashboard
├── create_note.php        # Create note page
├── view_note.php          # View note page
├── edit_note.php          # Edit note page
├── logout.php             # Logout handler
├── config/
│   └── Database.php       # Database connection
├── classes/
│   ├── User.php          # User authentication class
│   └── Note.php          # Note management class
├── layouts/
│   ├── header.php        # Common header
│   └── footer.php        # Common footer
├── assets/
│   └── css/
│       └── style.css     # Stylesheet
├── README.md             # This file
└── TUTORIAL.md           # Step-by-step tutorial
```

## Usage

### Register a New Account
1. Navigate to the login page
2. Click "Register"
3. Enter username and password
4. Click "Create account"

### Create a Note
1. Login to your account
2. Click "Create Note" button
3. Enter note title and content
4. Click "Save Note"

### Search Notes
1. Use the search bar on dashboard
2. Enter keywords from title or content
3. Click "Search"
4. Click "Clear" to show all notes

### Edit/Delete Notes
1. Click "View" on any note card
2. Click "Edit" button
3. Modify the note or click "Delete"

## Technology Stack

- **Backend**: PHP (OOP)
- **Database**: MySQL with PDO
- **Frontend**: HTML5, CSS3
- **Icons**: Google Material Icons
- **Security**: Password hashing, prepared statements, session management

## Security Features

🔒 **Password Security**
- Passwords hashed with `password_hash()`
- Uses PASSWORD_DEFAULT algorithm (bcrypt)

🔒 **SQL Injection Prevention**
- PDO prepared statements
- Parameter binding

🔒 **XSS Prevention**
- `htmlspecialchars()` on all user output
- Input sanitization

🔒 **Session Security**
- Session-based authentication
- User isolation (users only see their own notes)

## Screenshots

### Login Page
Clean, minimalist login interface with simple form.

### Dashboard
Grid layout displaying all your notes with search functionality.

### Create/Edit Note
Simple forms for creating and editing notes.

## API Reference

### User Class Methods

```php
register($username, $password)  // Register new user
login($username, $password)     // Login user
isLoggedIn()                    // Check if logged in
logout()                        // Logout user
```

### Note Class Methods

```php
create($user_id, $title, $content)           // Create note
readAll($user_id)                             // Get all user notes
getNoteById($note_id, $user_id)              // Get single note
update($note_id, $user_id, $title, $content) // Update note
delete($note_id, $user_id)                   // Delete note
searchNotes($user_id, $keyword)              // Search notes
```

## Contributing

Contributions are welcome! Please feel free to submit a Pull Request.

1. Fork the repository
2. Create your feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

## Future Enhancements

- [ ] Rich text editor
- [ ] Note categories/tags
- [ ] Note sharing
- [ ] Export to PDF
- [ ] Dark mode
- [ ] Mobile app
- [ ] Email verification
- [ ] Password reset
- [ ] Note attachments

## Troubleshooting

**Problem:** Can't connect to database
- **Solution**: Check credentials in `config/Database.php`

**Problem:** CSS not loading
- **Solution**: Clear browser cache or add `?v=timestamp` to CSS link

**Problem:** Session errors
- **Solution**: Ensure `session_start()` is at the top of protected pages

**Problem:** Cannot create notes
- **Solution**: Check database permissions and foreign key constraints

## Learning Resources

For a complete step-by-step tutorial, see [TUTORIAL.md](TUTORIAL.md)

### External Resources
- [PHP Manual](https://www.php.net/manual/)
- [MySQL Documentation](https://dev.mysql.com/doc/)
- [PDO Tutorial](https://phpdelusions.net/pdo)
- [Web Security Basics](https://owasp.org/www-project-top-ten/)

## License

This project is licensed under the MIT License - see the LICENSE file for details.

## Author

Built with ❤️ using PHP & MySQL

## Acknowledgments

- Google Material Icons for beautiful icons
- PHP community for excellent documentation
- Open source community for inspiration

---

**Need help?** Check out the detailed [TUTORIAL.md](TUTORIAL.md) for step-by-step instructions!
