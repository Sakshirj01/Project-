-- Library Management System Database
-- Create database if not exists
CREATE DATABASE IF NOT EXISTS library_management;
USE library_management;

-- Create admins table
CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Create books table
CREATE TABLE IF NOT EXISTS books (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    author VARCHAR(100) NOT NULL,
    category VARCHAR(50) NOT NULL,
    isbn VARCHAR(20) NOT NULL UNIQUE,
    quantity INT NOT NULL DEFAULT 1,
    available_quantity INT NOT NULL DEFAULT 1,
    added_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Create students table
CREATE TABLE IF NOT EXISTS students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    phone VARCHAR(20) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Create issued_books table
CREATE TABLE IF NOT EXISTS issued_books (
    id INT AUTO_INCREMENT PRIMARY KEY,
    book_id INT NOT NULL,
    student_id INT NOT NULL,
    issue_date DATE NOT NULL,
    return_date DATE NOT NULL,
    status ENUM('issued', 'returned') NOT NULL DEFAULT 'issued',
    issued_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    returned_at TIMESTAMP NULL,
    FOREIGN KEY (book_id) REFERENCES books(id) ON DELETE CASCADE,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE
);

-- Insert default admin account (password: admin123)
INSERT INTO admins (name, email, password) VALUES 
('Admin User', 'admin@library.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi')
ON DUPLICATE KEY UPDATE name=name;

-- Insert sample books
INSERT INTO books (title, author, category, isbn, quantity, available_quantity) VALUES 
('The Great Gatsby', 'F. Scott Fitzgerald', 'Fiction', '978-0-7432-7356-5', 5, 5),
('To Kill a Mockingbird', 'Harper Lee', 'Fiction', '978-0-06-112008-4', 3, 3),
('1984', 'George Orwell', 'Science Fiction', '978-0-452-28423-4', 4, 4),
('Pride and Prejudice', 'Jane Austen', 'Romance', '978-0-14-143951-8', 2, 2),
('The Catcher in the Rye', 'J.D. Salinger', 'Fiction', '978-0-316-76948-0', 3, 3)
ON DUPLICATE KEY UPDATE title=title;

-- Insert sample students
INSERT INTO students (name, email, phone) VALUES 
('John Smith', 'john.smith@email.com', '123-456-7890'),
('Emily Johnson', 'emily.johnson@email.com', '234-567-8901'),
('Michael Brown', 'michael.brown@email.com', '345-678-9012')
ON DUPLICATE KEY UPDATE name=name;
