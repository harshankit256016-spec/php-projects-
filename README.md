Simple 3-Page PHP Website (Login & Registration)

This is a basic PHP + Bootstrap web project that includes three main pages:

Home Page

Registration Page

Login Page

It is designed for beginners to understand how to connect frontend forms with backend PHP and a database.

📌 Features

Responsive design using Bootstrap

User Registration with PHP

User Login Authentication

Password hashing for security

Simple and clean UI

📁 Project Structure
project-folder/
│── index.php          # Home Page
│── register.php       # Registration Page
│── login.php          # Login Page
│── dashboard.php      # User Dashboard (after login)
│── logout.php         # Logout Script
│── config.php         # Database Connection
│── css/
│     └── style.css
│── assets/
🏠 Pages Overview
Home Page (index.php)

Landing page of the website

Navigation links to Login and Registration

Registration Page (register.php)

Allows new users to create an account

Fields included:

Name

Email

Password

Login Page (login.php)

Allows existing users to log in

Fields included:

Email

Password

Dashboard (dashboard.php)

Visible only after login

Displays welcome message

🛠️ Technologies Used

HTML5

CSS3

Bootstrap 5

PHP

MySQL

⚙️ Setup Instructions
1. Install Requirements

Install XAMPP / WAMP / LAMP

2. Start Server

Start Apache and MySQL

3. Create Database

Open phpMyAdmin and create a database:

Database Name: user_system

Create a table:

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    email VARCHAR(100) UNIQUE,
    password VARCHAR(255)
);
🔌 Database Configuration (config.php)
<?php
$conn = mysqli_connect("localhost", "root", "", "user_system");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
🔐 Authentication Flow

User registers via register.php

Data is stored securely in MySQL database

User logs in via login.php

Session is created

User is redirected to dashboard

Logout destroys session

🚀 How to Run

Copy project folder into:

htdocs (for XAMPP)

Start Apache & MySQL

Open browser and go to:

http://localhost/project-folder/
💡 Future Improvements

Add form validation (frontend + backend)

Use prepared statements for better security

Add password reset functionality

Improve UI design

Add user profile page

⚠️ Note

This is a beginner-level project. For production use:

Use prepared statements (PDO / MySQLi)

Validate and sanitize inputs

Implement advanced authentication security

📜 License

This project is open-source and free to use.
