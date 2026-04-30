# Library Management System

A complete full-stack Library Management System built with PHP and MySQL, featuring a responsive admin interface for managing books, students, and library operations.

## Features

- **Admin Authentication**: Secure login system with session management
- **Dashboard**: Real-time statistics and recent activity overview
- **Book Management**: Add, edit, delete, and search books
- **Student Management**: Add, edit, delete, and search students
- **Book Issue System**: Issue books to students with due dates
- **Book Return System**: Mark books as returned and update availability
- **Reports**: Comprehensive reports with filtering options
- **Responsive Design**: Mobile-friendly interface using Bootstrap 5

## Technology Stack

- **Backend**: PHP (Core PHP, no frameworks)
- **Database**: MySQL
- **Frontend**: HTML5, CSS3, Bootstrap 5
- **Icons**: Bootstrap Icons
- **JavaScript**: Vanilla JavaScript with Bootstrap components

## Project Structure

```
library-management/
|-- admin/                    # Admin panel pages
|   |-- dashboard.php        # Admin dashboard
|   |-- add_book.php        # Add new book
|   |-- manage_books.php     # View/edit/delete books
|   |-- edit_book.php        # Edit existing book
|   |-- add_student.php      # Add new student
|   |-- manage_students.php  # View/edit/delete students
|   |-- edit_student.php     # Edit existing student
|   |-- issue_book.php       # Issue book to student
|   |-- return_book.php      # Return issued book
|   |-- reports.php          # Library reports
|   |-- logout.php           # Admin logout
|-- assets/                   # Static assets
|   |-- css/
|   |   |-- style.css        # Custom styles
|   |-- js/
|   |   |-- script.js        # Custom JavaScript
|   |-- images/              # Image assets
|-- includes/                # Reusable components
|   |-- config.php           # Database connection & functions
|   |-- header.php           # HTML header
|   |-- footer.php           # HTML footer
|-- database/                # Database files
|   |-- library_management.sql  # SQL database schema
|-- index.php                # Login page
|-- README.md                # This file
```

## Database Schema

### Tables

1. **admins** - Administrator accounts
   - id, name, email, password, created_at

2. **books** - Book inventory
   - id, title, author, category, isbn, quantity, available_quantity, added_date

3. **students** - Student records
   - id, name, email, phone, created_at

4. **issued_books** - Book issuance tracking
   - id, book_id, student_id, issue_date, return_date, status, issued_at, returned_at

## Installation Instructions

### Prerequisites

- XAMPP (or equivalent PHP/MySQL environment)
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Modern web browser

### Step 1: Setup XAMPP

1. Download and install XAMPP from [https://www.apachefriends.org/](https://www.apachefriends.org/)
2. Start Apache and MySQL services from XAMPP Control Panel

### Step 2: Create Database

1. Open phpMyAdmin (http://localhost/phpmyadmin)
2. Create a new database named `library_management`
3. Import the SQL file:
   - Click on "Import" tab
   - Choose `database/library_management.sql` from the project
   - Click "Go" to import

### Step 3: Deploy the Application

1. Copy the entire `aashish` folder to:
   ```
   C:\xampp\htdocs\ (Windows)
   /Applications/XAMPP/xamppfiles/htdocs/ (Mac)
   /opt/lampp/htdocs/ (Linux)
   ```

### Step 4: Configure Database

The database connection is already configured in `includes/config.php`:
- Host: localhost
- Username: root
- Password: (empty)
- Database: library_management

If your MySQL credentials differ, update them in `includes/config.php`.

### Step 5: Access the Application

1. Open your web browser
2. Navigate to: `http://localhost/aashish/`
3. Login with default credentials:
   - Email: `admin@library.com`
   - Password: `admin123`

## Default Login Credentials

- **Email**: admin@library.com
- **Password**: admin123

## Usage Guide

### Admin Dashboard

The dashboard provides:
- Total books count
- Total students count
- Issued books count
- Returned books count
- Available books count
- Recent issued books
- Recent returned books
- Quick action buttons

### Book Management

1. **Add Book**: Navigate to "Add Book" from the sidebar
2. **Manage Books**: View all books, search, edit, or delete
3. **Edit Book**: Update book details and quantities
4. **Delete Book**: Remove books (only if not currently issued)

### Student Management

1. **Add Student**: Register new students
2. **Manage Students**: View all students, search, edit, or delete
3. **Edit Student**: Update student information
4. **Delete Student**: Remove students (only if no books issued)

### Book Operations

1. **Issue Book**: Select student and book, set issue and return dates
2. **Return Book**: Mark issued books as returned
3. **Reports**: View issued, returned, and overdue books with filters

## Security Features

- Prepared statements to prevent SQL injection
- Input sanitization and validation
- Session-based authentication
- Password hashing (bcrypt)
- XSS protection with htmlspecialchars()

## Responsive Design

The system is fully responsive and works on:
- Desktop computers
- Tablets
- Mobile phones
- All modern browsers

## Customization

### Adding New Categories

Edit the category dropdown in `add_book.php` and `edit_book.php`:

```php
<option value="New Category">New Category</option>
```

### Changing Theme Colors

Modify the CSS variables in `assets/css/style.css`:

```css
:root {
    --primary-color: #4e73df;
    --success-color: #1cc88a;
    --info-color: #36b9cc;
    --warning-color: #f6c23e;
}
```

### Adding New Features

1. Create new PHP files in the `admin/` folder
2. Add navigation links in `includes/header.php`
3. Update the sidebar menu
4. Follow the existing code structure and patterns

## Troubleshooting

### Common Issues

1. **Database Connection Error**
   - Ensure MySQL service is running in XAMPP
   - Check database credentials in `includes/config.php`
   - Verify database exists and is imported

2. **404 Not Found Error**
   - Ensure XAMPP Apache is running
   - Check the folder structure in htdocs
   - Verify the URL is correct: `http://localhost/aashish/`

3. **Login Issues**
   - Verify database import was successful
   - Check the admin table has the default user
   - Clear browser cookies and cache

4. **Permission Errors**
   - Ensure XAMPP has proper file permissions
   - On Mac/Linux: `chmod -R 755 /Applications/XAMPP/xamppfiles/htdocs/aashish`

### Debug Mode

To enable error reporting for development, add this to the top of any PHP file:

```php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
```

## Support

For issues and questions:
1. Check the troubleshooting section
2. Verify your XAMPP installation
3. Ensure all steps were followed correctly
4. Test with default credentials first

## License

This project is open-source and available for educational and commercial use.

---

**Note**: This system is designed for educational purposes and small libraries. For large-scale implementations, consider additional security measures and performance optimizations.
