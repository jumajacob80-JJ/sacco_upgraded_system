-- Create database
CREATE DATABASE IF NOT EXISTS sacco_loans;
USE sacco_loans;

-- Members table
CREATE TABLE members (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    shares DECIMAL(10,2),
    email VARCHAR(100),
    password VARCHAR(255)
);

-- Insert sample members
INSERT INTO members (name, shares, email, password) VALUES
('Esther Samita',81800,'esther@example.com',PASSWORD('pass123')),
('Brian Makata',60000,'brian@example.com',PASSWORD('pass123')),
('Silas Makata',250300,'silas@example.com',PASSWORD('pass123')),
('Miriam Makata',147000,'miriam@example.com',PASSWORD('pass123')),
('Demian Okiya',57800,'demian@example.com',PASSWORD('pass123'));

-- Loans table
CREATE TABLE loans (
    loan_id INT AUTO_INCREMENT PRIMARY KEY,
    member_id INT,
    guarantor_id INT,
    loan_amount DECIMAL(10,2),
    interest DECIMAL(10,2),
    total DECIMAL(10,2),
    loan_date DATE,
    due_date DATE,
    status VARCHAR(20),
    FOREIGN KEY (member_id) REFERENCES members(id),
    FOREIGN KEY (guarantor_id) REFERENCES members(id)
);

-- Payments table
CREATE TABLE payments (
    payment_id INT AUTO_INCREMENT PRIMARY KEY,
    loan_id INT,
    amount DECIMAL(10,2),
    payment_type VARCHAR(20),
    payment_date DATE,
    FOREIGN KEY (loan_id) REFERENCES loans(loan_id)
);
