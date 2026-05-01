# Student Management System

A simple PHP-based student management web application with admin and student portals.

## Features

- Student sign up, login, and profile editing
- Admin login and announcement management
- Comment approval and student management
- Course, blog, contact, and website pages

## Requirements

- PHP 7.4 or higher
- MySQL / MariaDB
- Web server such as Apache or Nginx
- PHP extensions: mysqli

## Installation

1. Copy the project files to your web server document root.
2. Create a MySQL database named `project`.
3. Update database credentials in `includes/db_connection.php` if needed.
4. Import the required tables into the `project` database.
5. Open the site in your browser.

## Database

The application uses MySQL via `includes/db_connection.php`.

### Default connection settings

- Host: `localhost`
- Port: `3306`
- Username: `root`
- Password: ``
- Database: `project`

## Notes

- This project does not use Composer or external PHP package dependencies.
- For production, secure the database credentials and use strong passwords.
- Consider using environment variables or a configuration file for credentials instead of hard-coding them.
