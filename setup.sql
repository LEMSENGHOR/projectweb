-- Create database
CREATE DATABASE IF NOT EXISTS book_management;
USE book_management;

-- Create books table
CREATE TABLE IF NOT EXISTS books (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    isbn VARCHAR(50) NOT NULL,
    category VARCHAR(100) NOT NULL,
    page_number INT NOT NULL,
    unit_price DECIMAL(10, 2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Insert sample data
INSERT INTO books (title, isbn, category, page_number, unit_price) VALUES
('Web Development', 'isbn001', 'IT', 155, 3.00),
('Web Development backend with PHP and MySQL', 'isbn002', 'IT', 250, 2.50),
('c program', '20202', 'IT', 100, 2.50),
('C++', 'isb003', 'Programming', 134, 12.50),
('Learning SQL Basics', '978000000001', 'Database', 220, 19.99),
('Mastering MySQL', '978000000002', 'Database', 350, 29.50),
('PHP for Beginners', '978000000003', 'Programming', 280, 24.00),
('Advanced PHP Techniques', '978000000004', 'Programming', 410, 34.75),
('JavaScript Essentials', '978000000005', 'Programming', 300, 22.90),
('Modern Web Design', '978000000006', 'Web', 260, 21.50),
('Python Programming', '978000000007', 'Programming', 320, 27.50),
('Data Structures in Java', '978000000008', 'Programming', 450, 39.99),
('React.js Fundamentals', '978000000009', 'Web', 280, 29.00),
('Node.js Backend Development', '978000000010', 'Web', 340, 32.50),
('MongoDB Essentials', '978000000011', 'Database', 290, 26.75),
('Docker for Developers', '978000000012', 'DevOps', 310, 28.90),
('Kubernetes Guide', '978000000013', 'DevOps', 380, 35.00),
('Machine Learning Basics', '978000000014', 'AI', 420, 45.00),
('Deep Learning with TensorFlow', '978000000015', 'AI', 520, 55.00),
('Web Security Best Practices', '978000000016', 'IT', 270, 30.00),
('RESTful API Design', '978000000017', 'Web', 240, 24.50),
('GraphQL in Action', '978000000018', 'Web', 300, 31.00),
('Git Version Control', '978000000019', 'DevOps', 200, 19.99),
('Linux System Administration', '978000000020', 'IT', 450, 38.50),
('Cloud Computing with AWS', '978000000021', 'Cloud', 390, 42.00),
('Azure Cloud Services', '978000000022', 'Cloud', 370, 40.50),
('Google Cloud Platform Guide', '978000000023', 'Cloud', 360, 39.75),
('Microservices Architecture', '978000000024', 'Programming', 410, 44.00),
('Test Driven Development', '978000000025', 'Programming', 290, 27.90);
