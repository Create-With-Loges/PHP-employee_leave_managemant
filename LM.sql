 -- Create the database
CREATE DATABASE staff_leave;

-- Use the database
USE staff_leave;

-- Create employees table
CREATE TABLE admin (
    id INT primary key  ,
    username VARCHAR(50) NOT NULL,
    password VARCHAR(100) NOT NULL,
    role   VARCHAR(10)NOT NULL 
);
CREATE TABLE staff (
    id INT primary key ,
    username VARCHAR(50) NOT NULL,
    password VARCHAR(100) NOT NULL,
    role   VARCHAR(10)NOT NULL 
);

-- Create leave_applications table
CREATE TABLE leave_applications (
    id INT auto_increment primary key  ,
    username VARCHAR(20) NOT NULL,
    leave_type VARCHAR(50) NOT NULL,
    start_date DATE NOT NULL,
    end_date DATE NOT NULL,
    status ENUM('Pending', 'Approved', 'Rejected') DEFAULT 'Pending'
    
);

-- Insert initial data
INSERT INTO admin (username, password, role) VALUES ('admin', 'admin123', 'admin');
INSERT INTO staff (username, password, role) VALUES ('Loges', 'loges2005', 'employee');
