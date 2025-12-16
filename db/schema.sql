-- Database Schema for Preacher Invitation Management System

CREATE DATABASE IF NOT EXISTS preacher_invitation_db;
USE preacher_invitation_db;

-- Users Table (Admins and Pastors)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'pastor', 'preacher') NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Districts Table
CREATE TABLE IF NOT EXISTS districts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Local Churches Table
CREATE TABLE IF NOT EXISTS local_churches (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    district_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (district_id) REFERENCES districts(id) ON DELETE CASCADE
);

-- Pastor Assignment (Linking Pastors to Districts)
CREATE TABLE IF NOT EXISTS pastor_assignments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    district_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (district_id) REFERENCES districts(id) ON DELETE CASCADE,
    UNIQUE(user_id) -- A pastor can only be assigned to one district
);

-- Preachers Table
CREATE TABLE IF NOT EXISTS preachers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    district_id INT NOT NULL,
    local_church_id INT, -- Optional: Assign to a specific local church
    phone VARCHAR(20),
    email VARCHAR(100),
    user_id INT, -- Link to users table for login
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (district_id) REFERENCES districts(id) ON DELETE CASCADE,
    FOREIGN KEY (local_church_id) REFERENCES local_churches(id) ON DELETE SET NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

-- Invitations Table
CREATE TABLE IF NOT EXISTS invitations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    inviting_church_id INT NOT NULL,
    invited_church_id INT NOT NULL,
    preacher_id INT NOT NULL,
    invitation_date DATE NOT NULL,
    purpose TEXT NOT NULL,
    status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
    rejection_reason TEXT,
    created_by INT NOT NULL, -- Pastor who created the invitation
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (inviting_church_id) REFERENCES local_churches(id) ON DELETE CASCADE,
    FOREIGN KEY (invited_church_id) REFERENCES local_churches(id) ON DELETE CASCADE,
    FOREIGN KEY (preacher_id) REFERENCES preachers(id) ON DELETE CASCADE,
    FOREIGN KEY (created_by) REFERENCES users(id)
);

-- Seed Initial Admin User (Password: admin123)
-- Ideally, use password_hash('admin123', PASSWORD_DEFAULT) in PHP, but for setup we might need a script.
-- For now, we will assume the setup script handles the seed or the user creates it.
