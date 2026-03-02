# Mini E-Commerce Web Application
Module 8 – Capstone Project  
PHP & MySQL (PDO)

---

## 1. Project Overview

This project is a secure mini e-commerce web application developed using PHP (PDO) and MySQL.  
It demonstrates backend development concepts including database interaction, session management, transactional processing, and web security best practices.

The application allows users to:

- Browse products
- View product details
- Add items to cart
- Update or remove cart items
- Complete checkout
- Store orders in database
- View order confirmation

---

## 2. System Architecture

The application follows a simple MVC-inspired structure:

- `config.php` → Database connection + security configuration
- `index.php` → Product listing
- `product_detail.php` → Product details page
- `add_to_cart.php` → Cart logic (session-based)
- `cart.php` → Cart management
- `checkout.php` → Customer information form
- `process_order.php` → Transactional order processing
- `order_confirmation.php` → Order summary display

Database tables:

- `products`
- `orders`
- `order_items`

---

## 3. Technologies Used

- PHP 8+
- MySQL
- PDO (Prepared Statements)
- HTML5
- CSS3
- Session Handling

---

## 4. Security Implementation

Security was a major focus of this project.

### SQL Injection Protection
All database operations use **PDO prepared statements** with parameter binding.

### Cross-Site Scripting (XSS) Prevention
All dynamic outputs are sanitized using:
```php
htmlspecialchars()