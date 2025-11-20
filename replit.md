# Pottery Clay Booking System

## Overview
A professional pottery clay e-commerce booking system built with PHP, HTML, CSS, and PostgreSQL. This website allows users to browse pottery clay products, add them to their cart, and complete orders through an intuitive checkout process.

## Features
- **User Authentication**: Secure registration and login system with password hashing
- **Product Catalog**: Interactive display of premium pottery clay products with images and descriptions
- **Shopping Cart**: Real-time cart management with add, update, and remove functionality
- **Checkout System**: Complete order processing with customer details and order confirmation
- **Responsive Design**: Mobile-friendly design that works on all devices
- **Database Integration**: PostgreSQL database for storing users, products, orders, and order items

## Technology Stack
- **Backend**: PHP 8.2
- **Database**: PostgreSQL with PDO
- **Frontend**: HTML5, CSS3, Vanilla JavaScript
- **Server**: PHP built-in development server

## Project Structure
```
├── config/
│   ├── database.php      # Database connection configuration
│   └── session.php       # Session management and authentication helpers
├── includes/
│   ├── header.php        # Global header with navigation
│   └── footer.php        # Global footer
├── css/
│   └── style.css         # Complete styling with animations and responsive design
├── images/               # Product images
├── index.php             # Home page with featured products
├── login.php             # User login page
├── register.php          # User registration page
├── logout.php            # Logout functionality
├── products.php          # Product catalog with add to cart
├── cart.php              # Shopping cart management
└── checkout.php          # Order checkout and confirmation
```

## Database Schema
- **users**: User accounts (id, username, email, password, created_at)
- **products**: Pottery clay products (id, name, description, price, image, stock, created_at)
- **orders**: Customer orders (id, user_id, total_amount, status, customer details, created_at)
- **order_items**: Individual order line items (id, order_id, product_id, quantity, price)

## How to Use
1. **Visit the website**: The PHP server is running and accessible through the webview
2. **Create an account**: Click "Register" to create a new user account
3. **Browse products**: View the pottery clay catalog on the Products page
4. **Add to cart**: Select quantity and add products to your shopping cart
5. **Checkout**: Complete your order by providing shipping information
6. **Order confirmation**: Receive confirmation after successful order placement

## Sample Products
The system comes pre-loaded with 6 pottery clay products:
- Earthenware Clay - $24.99
- Stoneware Clay - $32.99
- Porcelain Clay - $45.99
- Terracotta Clay - $19.99
- Sculpting Clay - $28.99
- Air-Dry Clay - $16.99

## Security Features
- Password hashing using PHP's password_hash()
- Prepared statements to prevent SQL injection
- Session-based authentication
- Input validation and sanitization

## Recent Changes
- **November 20, 2025**: Initial project creation with complete functionality
  - Set up PostgreSQL database with proper schema
  - Created user authentication system
  - Built product catalog with real images
  - Implemented shopping cart functionality
  - Developed checkout and order processing system
  - Applied professional CSS styling with animations and responsive design

## Future Enhancements
- Payment gateway integration (Stripe/PayPal)
- Admin dashboard for managing products and orders
- Email notifications for order confirmations
- User profile page with order history
- Advanced product search and filtering
- Product reviews and ratings
