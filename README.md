# MY_BLOG (Travel Blog System)

## Project Overview

MY_BLOG is a full-stack travel blog web application built using Core PHP and MySQL. It includes an admin panel, API system, authentication, and structured modular architecture.

The platform allows users to explore travel blogs, read detailed posts, and contact the site, while admins manage posts, users, and content dynamically.

---

## Features

### User Side
- View travel blog posts
- Read blog details
- Contact form system
- About page
- Responsive design
- Dynamic content loading

### Admin Panel
- Admin dashboard
- Add blog posts
- Edit blog posts
- Delete blog posts
- Manage users
- Edit admin profile
- Upload images

### API System
- Config-based API structure
- Image upload API
- Map integration support
- Reusable API functions

---

## Project Structure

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

---

## Technologies Used

- HTML
- CSS
- JavaScript
- Core PHP
- MySQL

---

## Installation

### 1. Clone Repository
git clone https://github.com/SunitaPoudel2/travelers-nepal-blog.git

### 2. Move Project
Place inside:
htdocs (XAMPP) or www (MAMP)

### 3. Create Database
CREATE DATABASE my_blog;

### 4. Import Database
Import your SQL file into phpMyAdmin

### 5. Configure Database
Edit config/database.php

Update:
$host = "localhost";
$username = "root";
$password = "";
$dbname = "my_blog";

### 6. Run Project
http://localhost/my_blog

---

## Key Modules

- Authentication system
- Blog CRUD system
- Admin dashboard
- API system
- Image upload system
- Session management

---

## Learning Outcomes

- Core PHP development
- MySQL integration
- CRUD operations
- Admin panel development
- API creation
- File upload handling
- Session-based authentication

---

## Future Improvements

- Comment system
- Blog search feature
- Pagination
- JWT API authentication
- Security improvements (CSRF protection)
- SEO optimization

---

## Author

Sunita Poudel  
Email: sunitapoudel247@gmail.com  
GitHub: https://github.com/SunitaPoudel2  
LinkedIn: https://www.linkedin.com/in/sunita-poudel-a50694311  

---

## License

This project is for educational and portfolio purposes.
