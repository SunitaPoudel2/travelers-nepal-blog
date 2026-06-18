MY_BLOG (Travel Blog System)
Project Overview

MY_BLOG is a full-featured travel blogging web application built using Core PHP and MySQL. It includes an admin panel, REST-style API endpoints, authentication system, and a structured modular architecture.

The platform allows users to explore travel blogs, view detailed posts, and contact the site, while admins can manage posts, users, and content dynamically.

Features
User Side
View travel blog posts
Read full blog details
Contact form system
About page
Responsive UI design
Dynamic content loading
Admin Panel
Admin dashboard
Add new blog posts
Edit and delete posts
Manage user accounts
Edit admin profile
Image upload handling
API System
REST-style API endpoints
Config-based API handling
Image upload API
Map integration support
Reusable API functions
Project Structure
MY_BLOG/
│
├── admin/
│   ├── add_post.php
│   ├── admin.php
│   ├── dashboard.php
│   ├── delete_post.php
│   ├── edit_post.php
│   ├── edit_profile.php
│   ├── manage_user.php
│
├── api/
│   ├── config_api.php
│   ├── Map.php
│   ├── upload_image.php
│
├── assets/
│   ├── css/
│   ├── js/
│
├── auth/
│
├── config/
│   ├── database.php
│   ├── session.php
│
├── includes/
│   ├── footer.php
│   ├── functions_api.php
│   ├── header.php
│
├── pages/
│   ├── about.php
│   ├── blo_detail.php
│   ├── blog.php
│   ├── contactus.php
│
├── uploads/
│
├── index.php
└── README.md
Technologies Used
Frontend
HTML5
CSS3
JavaScript
Backend
Core PHP
Database
MySQL
API Layer
PHP-based REST API structure
Installation Guide
1. Clone Repository
git clone https://github.com/your-username/my_blog.git
2. Move Project

Place in:

htdocs (XAMPP)
or
www (MAMP)
3. Create Database
CREATE DATABASE my_blog;
4. Import Database

Import your .sql file using phpMyAdmin.

5. Configure Database

Edit:

config/database.php

Update:

$host = "localhost";
$username = "root";
$password = "";
$dbname = "my_blog";
6. Run Project
http://localhost/my_blog
Key Modules
Authentication System
Login / Logout system
Session handling
Admin protection
Blog System
Create posts
Edit posts
Delete posts
View blog details
API System
Upload image API
Config-based API structure
Map integration support
Learning Outcomes

This project demonstrates:

Full-stack PHP development
MVC-style folder structure
REST-style API creation
MySQL database handling
Admin panel development
File upload system
Session-based authentication
Modular PHP architecture
Future Improvements
JWT authentication for API
Comment system
Blog search & filtering
Pagination system
Security improvements (CSRF protection)
SEO optimization
React/Vue frontend integration
Author

Sunita Poudel
Email: sunitapoudel247@gmail.com
GitHub: https://github.com/SunitaPoudel2
