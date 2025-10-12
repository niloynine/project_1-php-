# project_1-php-
Basic sign in, log in, log out pages with navigation bar ( session added )
# PHP Authentication System

A minimalist PHP project demonstrating a secure user authentication workflow — including registration, login, logout, and session management.  
Designed for learning and as a foundation for larger PHP applications.

---

## Overview

This project implements a basic authentication system using **core PHP**, without external frameworks.  
It focuses on clarity, maintainability, and proper session handling while keeping the structure lightweight and modular.

---

## Features

- User registration with form validation  
- Secure login with session management  
- Logout functionality  
- Dynamic navigation bar reflecting user state  
- Password hashing for secure storage  
- Organized folder structure for scalability  

---

## Project Structure
project_1-php-
├── client/ # Frontend pages (forms, views)
├── common/ # Shared utilities (database, config, functions)
├── public/ # Assets (CSS, JS, images)
├── server/ # Backend logic (authentication, session control)
└── index.php # Home page / entry point

---

## Installation

1. **Clone the repository**
   ```bash
   git clone https://github.com/niloynine/project_1-php-.git
   cd project_1-php-
2. **Set up the database**
CREATE DATABASE project_1;
USE project_1;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);
3. **Configure database connection**
Update your credentials in the configuration file (e.g., common/config.php).

4. **Run the project locally**
Place the project folder in your server’s root directory (htdocs for XAMPP, www for WAMP)
and open in your browser:
http://localhost/project_1-php-
5. **Usage**

  1. Register a new user via the Sign Up page

  2. Log in using valid credentials

  3. Access protected pages and session-aware navigation

  4. Log out to end the session
6. **Security Practices**

  1. Passwords are hashed using password_hash()

  2. Inputs are validated and sanitized

  3. Prepared statements prevent SQL injection

  4. Sessions are properly managed and terminated upon logout




