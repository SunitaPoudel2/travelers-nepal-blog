<?php 
session_start(); 
include_once __DIR__ . '/../config/database.php';
?>

<header class="site-header">
  <div class="container">
    <!-- Logo -->
    <div class="logo">
      <a href="../index.php">
        <img src="../uploads/Black and Green Vintage Trekking Logo (1).png" alt="Blog Logo" class="logo-img">
        <span class="logo-text">Blog</span>
      </a>
    </div>

    <!-- Navigation -->
    <nav class="main-nav">
      <a href="../index.php">Home</a>
      <a href="../pages/blog.php">Blog</a>
      <a href="../pages/about.php">About Us</a>
      <a href="../pages/contactus.php">Contact</a>
    </nav>

    <!-- Auth Section -->
    <div class="auth-links">
      <?php if (isset($_SESSION['username'])): ?>
        <!-- User Image -->
        <img src="/uploads/<?= htmlspecialchars($_SESSION['profile_image'] ?? 'default.png') ?>" alt="User" class="user-img">

        <!-- Greeting -->
        <span class="username">Hi, <?= htmlspecialchars($_SESSION['username']); ?></span>

        <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
          <!-- Admin View -->
          <a href="../admin/dashboard.php" class="btn-dashboard">Dashboard</a>
        <?php else: ?>
          <!-- Normal User View 
          <a href="../pages/profile.php" class="btn-profile">My Profile</a>-->
        <?php endif; ?>

        <a href="../auth/logout.php" class="btn-logout">Logout</a>
      <?php else: ?>
        <!-- Guest -->
        <a href="../auth/login.php" class="btn-login">Login/Register</a>
      <?php endif; ?>
    </div>
  </div>
</header>

<style>
/* Base reset */
* { margin: 0; padding: 0; box-sizing: border-box; }

/* Header Styling */
.site-header {
  background-color: #17191b;
  color: #fff;
  padding: 20px 30px;
  box-shadow: 0 2px 5px rgba(0,0,0,0.15);
  position: sticky;
  top: 0;
  z-index: 1100;
}

.site-header .container {
  max-width: 1200px;
  margin: 0 auto;
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.logo { display: flex; align-items: center; gap: 15px; }
.logo a { display: flex; align-items: center; text-decoration: none; color: #fff; }
.logo-img { height: 50px; border-radius: 4px; }
.logo-text { font-size: 28px; font-weight: bold; font-family: 'Times New Roman', serif; }

/* Navigation Styling */
.main-nav { display: flex; gap: 30px; }
.main-nav a {
  color: #fff; text-decoration: none;
  font-size: 18px; font-weight: 500;
  transition: color 0.3s ease;
}
.main-nav a:hover { color: #e6b05aff; }

/* Auth Links */
.auth-links {
  display: flex; align-items: center; gap: 15px;
}
.user-img {
  width: 35px; height: 35px; border-radius: 50%;
  object-fit: cover; border: 2px solid #fff;
}
.username { font-size: 16px; font-weight: 500; }

.btn-dashboard, 
.btn-profile, 
.btn-logout, 
.btn-login {
  background: #17191b;
  color: #fff;
  padding: 6px 12px; 
  border-radius: 4px;
  text-decoration: none; 
  font-size: 14px;
  transition: background 0.3s ease;
}
.btn-dashboard:hover, 
.btn-profile:hover, 
.btn-logout:hover, 
.btn-login:hover {
  background:  #e6b05aff;;
}

/* Responsive */
@media (max-width: 768px) {
  .site-header .container { flex-direction: column; align-items: flex-start; gap: 15px; }
  .main-nav { flex-direction: column; align-items: flex-start; gap: 12px; }
  .logo-text { font-size: 24px; }
  .main-nav a { font-size: 16px; }
  .auth-links { flex-wrap: wrap; }
}
</style>
