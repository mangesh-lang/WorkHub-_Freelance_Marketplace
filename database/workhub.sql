CREATE DATABASE IF NOT EXISTS workhub;
USE workhub;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('client','freelancer','admin') NOT NULL DEFAULT 'client',
    status ENUM('active','blocked') NOT NULL DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE gigs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    freelancer_id INT NOT NULL,
    title VARCHAR(200) NOT NULL,
    category VARCHAR(100) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    description TEXT NOT NULL,
    image VARCHAR(255) DEFAULT NULL,
    status ENUM('active','pending','blocked') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (freelancer_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE projects (
    id INT AUTO_INCREMENT PRIMARY KEY,
    client_id INT NOT NULL,
    title VARCHAR(200) NOT NULL,
    category VARCHAR(100) NOT NULL,
    budget DECIMAL(10,2) NOT NULL,
    description TEXT NOT NULL,
    status ENUM('open','closed','completed') DEFAULT 'open',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (client_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE proposals (
    id INT AUTO_INCREMENT PRIMARY KEY,
    project_id INT NOT NULL,
    freelancer_id INT NOT NULL,
    cover_letter TEXT NOT NULL,
    bid_amount DECIMAL(10,2) NOT NULL DEFAULT 0,
    status ENUM('pending','accepted','rejected') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (project_id) REFERENCES projects(id) ON DELETE CASCADE,
    FOREIGN KEY (freelancer_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    client_id INT NOT NULL,
    freelancer_id INT NOT NULL,
    gig_id INT DEFAULT NULL,
    amount DECIMAL(10,2) NOT NULL,
    status ENUM('pending','in_progress','completed','cancelled') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (client_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (freelancer_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (gig_id) REFERENCES gigs(id) ON DELETE SET NULL
);

CREATE TABLE messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    sender_id INT NOT NULL,
    receiver_id INT NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (sender_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (receiver_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    client_id INT NOT NULL,
    freelancer_id INT NOT NULL,
    rating INT NOT NULL,
    review TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
);

CREATE TABLE payments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    payment_status ENUM('pending','paid','failed') DEFAULT 'pending',
    payment_method VARCHAR(50) DEFAULT 'manual',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
);

INSERT INTO users(name,email,password,role,status) VALUES
('Admin User','admin@workhub.com','$2y$12$zTQyJZDnKPGyouTNAP6d2uGu1FhQYQuwRqnykC/zuC/alboCWH2xi','admin','active'),
('Rahul Client','client@workhub.com','$2y$12$zTQyJZDnKPGyouTNAP6d2uGu1FhQYQuwRqnykC/zuC/alboCWH2xi','client','active'),
('Mangesh Developer','freelancer@workhub.com','$2y$12$zTQyJZDnKPGyouTNAP6d2uGu1FhQYQuwRqnykC/zuC/alboCWH2xi','freelancer','active');

INSERT INTO gigs(freelancer_id,title,category,price,description,status) VALUES
(3,'I will build a responsive PHP website with admin panel','Web Development',4999,'Complete dynamic PHP and MySQL website with clean responsive design, login system and admin panel.','active'),
(3,'I will design a modern landing page UI','UI Design',1499,'Beautiful landing page design using HTML, CSS and JavaScript with mobile responsive layout.','active'),
(3,'I will fix PHP and MySQL bugs','Bug Fixing',999,'I will debug your PHP project, fix database errors and improve code quality.','active');

INSERT INTO projects(client_id,title,category,budget,description,status) VALUES
(2,'Need a restaurant website with admin panel','Web Development',7000,'I need a complete restaurant website where admin can manage menu, gallery and orders.','open'),
(2,'Portfolio website for freelancer','Web Design',2500,'Need a modern responsive portfolio website with contact form.','open');
