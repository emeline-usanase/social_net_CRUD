## PHP Simple Product Management System

A simple CRUD (Create, Read, Update, Delete) web application built in PHP and MySQL to manage products.
Users can add, edit, delete, and view products with attributes like name, category, price, and expiration date. The system also includes user signup/login with session management.

## 🐂 Features
User Management

User signup with email, name, and password

Passwords are hashed for security

Login with email and password

Session-based authentication to protect pages

Logout functionality

Product Management

Add new products with:

Product ID

Name

Category

Price

Expiration date

Edit/update existing products

Delete products with confirmation

View all products in a styled, responsive table

Styling

Modern, clean design with CSS

Gradient background for login/signup pages

Centered and shadowed forms

Rounded input fields and buttons

Styled table with hover effects

Consistent color theme across all pages

## 🛠️ Requirements

PHP >= 7.4

MySQL / MariaDB

Web server like XAMPP, WAMP, or MAMP

Browser

 ### ⚙️ Setup Instructions

Clone or download this project into your local server folder (e.g., htdocs for XAMPP).

Create the database:

CREATE DATABASE hotel_management;
USE hotel_management;


## -- Users table
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(50) NOT NULL UNIQUE,
    name VARCHAR(50) NOT NULL,
    passwrod VARCHAR(255) NOT NULL
);


### -- Products table
CREATE TABLE products (
    productId INT PRIMARY KEY,
    productName VARCHAR(100) NOT NULL,
    productCategory VARCHAR(50) NOT NULL,
    productPrice DECIMAL(10,2) NOT NULL,
    productExDate DATE NOT NULL
);

Configure database connection (connect.php):

<?php
$host = "localhost";
$user = "root"; // your DB username
$pass = "";     // your DB password
$dbname = "hotel_management";


$dbconn = mysqli_connect($host, $user, $pass, $dbname);


if (!$dbconn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>

Place project files in your server folder:

signup.php → User signup

login.php → User login

home.php → Dashboard / Product list

insert.php → Add new product

update.php → Edit product

logout.php → Logout

connect.php → Database connection

Run the project:

Start Apache & MySQL in your server (e.g., XAMPP)

Open browser → http://localhost/your_project_folder/signup.php

Create a user, login, and start managing products

## 👁️ Pages Overview
Page	Purpose
signup.php	Register new users
login.php	Authenticate users
home.php	Display product list & manage products
insert.php	Add new products
update.php	Edit/update product
logout.php	Logout user and destroy session
## 🔒 Security Features

Passwords hashed with password_hash()

Session management to prevent unauthorized access

Confirmation prompts before deleting products

Input sanitization using mysqli_real_escape_string()

## 🎨 Styling

Gradient backgrounds for login/signup pages

Centered and shadowed forms

Rounded inputs and buttons

Styled tables with hover effects

Consistent color theme across all pages

🖼️ Screenshot




### 👨‍💻 Future Improvements

Add search/filter functionality

Implement pagination for product table

Add user roles (admin vs regular users)

Mobile-first responsive design improvements

Use prepared statements to prevent SQL injection