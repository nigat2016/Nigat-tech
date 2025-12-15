===========================================
NIGAT TECH - COMPLETE BUSINESS WEBSITE
===========================================

VERSION: 1.0.0
LAST UPDATED: December 2024
DEVELOPED BY: Nigat Tech Team

===========================================
WEBSITE OVERVIEW
===========================================

Nigat Tech is a complete business website for a technology service company
that offers:
1. Daily technology news and information
2. Promotions for other companies and services
3. Online passport service orders
4. Other services: Video editing, Web development, Logo design

===========================================
TECHNOLOGY STACK
===========================================

Frontend: HTML5, CSS3, JavaScript
Backend: PHP 7.4+
Database: MySQL 5.7+
Server: Apache (XAMPP/WAMP)

===========================================
PROJECT STRUCTURE
===========================================

nigat-tech/
├── assets/
│   ├── css/
│   │   ├── style.css          # Frontend styles
│   │   └── admin.css          # Admin panel styles
│   ├── js/
│   │   ├── main.js            # Frontend JavaScript
│   │   └── admin.js           # Admin panel JavaScript
│   └── images/
│       └── uploads/
│           ├── blog/          # Blog post images
│           ├── logos/         # Company logos
│           └── promotions/    # Promotion images
│
├── includes/
│   ├── config.php            # Database & site configuration
│   ├── header.php            # Common header
│   ├── footer.php            # Common footer
│   ├── auth.php              # Authentication functions
│   └── functions.php         # Utility functions
│
├── admin/
│   ├── index.php             # Admin login page
│   ├── dashboard.php         # Admin dashboard
│   ├── manage-posts.php      # Manage blog posts
│   ├── manage-orders.php     # Manage service orders
│   ├── manage-promotions.php # Manage promotions
│   ├── manage-messages.php   # Manage contact messages
│   └── logout.php            # Admin logout
│
├── pages/
│   ├── index.php             # Home page
│   ├── about.php             # About Us page
│   ├── services.php          # Services page
│   ├── blog.php              # Technology blog
│   ├── promotions.php        # Promotions page
│   ├── contact.php           # Contact page
│   └── order-process.php     # Order processing
│
├── index.php                 # Main entry point
├── logout.php               # User logout
└── README.txt              # This file

===========================================
DATABASE SETUP
===========================================

Database Name: nigat_tech_db

Tables Created:
1. admin_users          - Admin login credentials
2. blog_posts          - Daily technology posts
3. service_orders      - Customer service orders
4. promotions          - Company promotions
5. contact_messages    - Contact form submissions

Default Admin Login:
Username: admin
Password: root123

===========================================
INSTALLATION GUIDE
===========================================

STEP 1: INSTALL XAMPP
---------------------
1. Download XAMPP from https://www.apachefriends.org/
2. Install with default settings
3. Start Apache and MySQL from XAMPP Control Panel

STEP 2: SETUP PROJECT
---------------------
1. Copy project folder to: C:\xampp\htdocs\nigat-tech\
2. Create all required folders as per structure above

STEP 3: CREATE DATABASE
-----------------------
1. Open browser and go to: http://localhost/phpmyadmin
2. Click on "SQL" tab
3. Copy and paste SQL code from includes/config.php section
4. Click "GO" to create database and tables

STEP 4: CONFIGURE WEBSITE
-------------------------
1. Open includes/config.php
2. Verify database settings:
   - DB_HOST: localhost
   - DB_USER: root
   - DB_PASS: (empty for XAMPP)
   - DB_NAME: nigat_tech_db
3. Update SITE_URL if needed

STEP 5: TEST WEBSITE
--------------------
1. Open browser: http://localhost/nigat-tech/
2. Test all pages and forms
3. Login to admin: http://localhost/nigat-tech/admin/
   Username: admin
   Password: root123

===========================================
FEATURES LIST
===========================================

FRONTEND FEATURES:
------------------
1. Responsive design (works on mobile & desktop)
2. Complete navigation menu
3. Home page with hero section
4. Services page with order forms
5. Technology blog/news section
6. Promotions/advertisements section
7. Contact page with form
8. About Us page

ADMIN PANEL FEATURES:
---------------------
1. Secure login system
2. Dashboard with statistics
3. Manage blog posts (Add/Edit/Delete)
4. Manage service orders (View/Update status)
5. Manage promotions (Add/Edit/Delete)
6. Manage contact messages
7. User-friendly interface
8. Session-based authentication

SERVICE FEATURES:
-----------------
1. Passport services (Regular, 5-day, 2-day urgent)
2. Video editing services
3. Web development services
4. Logo design services
5. Online order processing
6. Order confirmation
7. Customer communication

SECURITY FEATURES:
------------------
1. Input sanitization
2. SQL injection prevention
3. Session management
4. Form validation
5. File upload restrictions

===========================================
HOW TO USE
===========================================

FOR WEBSITE VISITORS:
---------------------
1. Browse services and blog posts
2. Submit service orders
3. Contact via contact form
4. View promotions

FOR ADMIN:
----------
1. Login at /admin/ with credentials
2. Dashboard shows overview
3. Add/edit/delete blog posts
4. Manage customer orders
5. Add promotions for other companies
6. View contact messages

===========================================
TROUBLESHOOTING
===========================================

COMMON ISSUES:
-------------

1. DATABASE CONNECTION ERROR
   - Check if MySQL is running
   - Verify credentials in config.php
   - Ensure database exists

2. PAGE NOT FOUND (404)
   - Check .htaccess file
   - Verify file paths
   - Check Apache mod_rewrite

3. FORM NOT SUBMITTING
   - Check JavaScript console (F12)
   - Verify required fields
   - Check file permissions

4. CANNOT LOGIN TO ADMIN
   - Username: admin (exact)
   - Password: root123 (exact)
   - Check session settings

5. FILE UPLOAD NOT WORKING
   - Check upload directory permissions
   - Verify upload path in config.php
   - Check PHP upload limits in php.ini

===========================================
DEVELOPMENT NOTES
===========================================

1. All code is commented for easy understanding
2. Uses plain PHP/MySQL for simplicity
3. No external frameworks required
4. Easy to customize and extend
5. Follows basic security practices

===========================================
CREDITS
===========================================

Developed by: Nigat Tech Team
Email: info@nigattech.com
Website: http://localhost/nigat-tech/

===========================================
LICENSE
===========================================

This project is developed for Nigat Tech.
All rights reserved.

===========================================
SUPPORT
===========================================

For support or customization:
- Check documentation
- Review code comments
- Contact Nigat Tech team

===========================================
UPDATES
===========================================

Future updates planned:
1. Email notifications
2. Payment integration
3. User registration
4. Advanced analytics
5. Multi-language support