# TaskManager (MyTM)

A beautiful, user-friendly weekly task planner web application built with PHP, JavaScript, and MySQL. Track your tasks across the week, manage reminders, and keep notes all in one place.

![TaskManager](https://img.shields.io/badge/PHP-8.0+-777BB4?style=flat&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-5.7+-4479A1?style=flat&logo=mysql&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-ES6+-F7DF1E?style=flat&logo=javascript&logoColor=black)

## Features

- ✅ **Weekly Task Tracking**: Create tasks and track completion across days of the week
- 📅 **Flexible Scheduling**: Choose which days to track for each task
- 🔔 **Reminders**: Add reminders with optional due dates and priority flags
- 📝 **Notes Section**: Keep general notes and thoughts
- 👤 **User Authentication**: Secure login and registration system
- 💾 **Auto-save**: Changes are automatically saved to the database
- 🎨 **Modern UI**: Clean, mint-green themed interface with smooth interactions

## Screenshots

The application features a modern, minimalist design with:
- Weekly grid layout for task tracking
- Color-coded day cells (green when completed)
- Priority reminders pinned to the top
- Responsive design for mobile and desktop

## Requirements

- PHP 7.4 or higher
- MySQL 5.7 or higher (or MariaDB)
- Apache/Nginx web server (or PHP built-in server)
- Modern web browser with JavaScript enabled

## Quick Setup Guide

**Before you start, make sure to complete these two essential steps:**

1. **Create the database configuration file:**
   - Copy `db.php.example` to `db.php`
   - Edit `db.php` and add your database credentials (host, username, password, database name)

2. **Set up the database:**
   - Run the `schema.sql` file in your MySQL client to create the required database and tables
   - You can do this via command line: `mysql -u root -p < schema.sql`
   - Or import it through phpMyAdmin/MySQL Workbench

**Without these steps, the application will not work!** See the detailed Installation section below for step-by-step instructions.

## Installation

### 1. Clone the Repository

```bash
git clone https://github.com/yourusername/TaskManager.git
cd TaskManager
```

### 2. Set Up Database

**⚠️ IMPORTANT: You must run `schema.sql` to create the database and tables before the application will work.**

1. Create a MySQL database (or use phpMyAdmin/MySQL Workbench)
2. Run the SQL schema file to create the required tables:

```bash
mysql -u root -p < schema.sql
```

Or manually execute the SQL commands from `schema.sql` in your MySQL client.

This will create:
- The `mylogin_db` database
- The `users` table for authentication
- The `planner_state` table for storing user planner data

### 3. Configure Database Connection

**⚠️ IMPORTANT: You must create `db.php` from `db.php.example` before the application will work.**

1. Copy the example database configuration file:
   ```bash
   cp db.php.example db.php
   ```

2. Edit `db.php` and update the database credentials with your actual values:
   ```php
   $host = "localhost";
   $user = "your_username";
   $pass = "your_password";
   $db   = "mylogin_db";
   ```

   **Note**: If you're using MAMP/WAMP with a custom port, uncomment and modify the connection line:
   ```php
   $conn = mysqli_connect($host, $user, $pass, $db, 8889);
   ```

### 4. Set Up Web Server

#### Option A: Using PHP Built-in Server (Development)

```bash
php -S localhost:8000
```

Then open `http://localhost:8000` in your browser.

#### Option B: Using Apache/Nginx

1. Place the project in your web server's document root (e.g., `htdocs`, `www`, or `/var/www/html`)
2. Ensure PHP and MySQL extensions are enabled
3. Access via `http://localhost/TaskManager` (or your configured domain)

### 5. Create Your Account

1. Navigate to the registration page
2. Create an account with your name, username, and password
3. Log in and start using your planner!

## Project Structure

```
TaskManager/
├── db.php              # Database connection (not in repo - create from db.php.example)
├── db.php.example      # Database configuration template
├── schema.sql          # Database schema
├── login.php           # Login page
├── register.php        # Registration page
├── logout.php          # Logout handler
├── planner.php         # Main planner interface
├── planner_load.php    # API endpoint to load planner data
├── planner_save.php    # API endpoint to save planner data
├── script.js           # Frontend JavaScript logic
├── style.css           # Stylesheet
└── README.md           # This file
```

## Usage

### Creating Tasks

1. Click the "+ Add Task" button
2. Enter a task name
3. Select which days of the week to track (uncheck days you don't want)
4. Click "Save Task"

### Tracking Task Completion

- Click on a day cell (Monday-Sunday) to mark a task as complete
- Completed days show in a darker green color
- Days that aren't tracked for a task appear grayed out

### Managing Reminders

1. Click "+ Add Reminder" to create a new reminder
2. Enter reminder text
3. Optionally set a due date
4. Mark as priority to pin it to the top
5. Check off reminders when completed

### Notes

- Type directly in the notes section
- Changes are automatically saved

## Security Features

- Passwords are hashed using PHP's `password_hash()` function
- SQL injection protection via prepared statements
- XSS protection with `htmlspecialchars()` for user output
- Session-based authentication
- Input validation on both client and server side

## Technologies Used

- **Backend**: PHP 7.4+
- **Database**: MySQL/MariaDB
- **Frontend**: Vanilla JavaScript (ES6+)
- **Styling**: CSS3 with modern features (flexbox, CSS variables)
- **Authentication**: PHP sessions with password hashing

## Browser Support

- Chrome (latest)
- Firefox (latest)
- Safari (latest)
- Edge (latest)

## Contributing

Contributions are welcome! Please feel free to submit a Pull Request.

1. Fork the repository
2. Create your feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

## License

This project is open source and available under the [MIT License](LICENSE).

## Troubleshooting

### Database Connection Issues

- Verify your MySQL server is running
- Check that the database name, username, and password in `db.php` are correct
- Ensure the database exists (run `schema.sql` if you haven't)
- For MAMP/WAMP, check if you need to specify a port number

### Session Issues

- Make sure PHP sessions are enabled
- Check that the `session_start()` calls are present in all PHP files that need sessions
- Clear browser cookies if you experience login issues

### JavaScript Not Working

- Check browser console for errors (F12 → Console)
- Ensure JavaScript is enabled in your browser
- Verify all files are being served correctly (check Network tab)

## Author

Created with ❤️ for better task management.

---

**Note**: Remember to never commit `db.php` to version control as it contains sensitive database credentials. Always use `db.php.example` as a template.
