<?php include 'config/database.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>BLOG</title>
    <link rel="stylesheet" href="assets/css/index.css">
</head>
<body>
    <?php include "includes/header.php"; ?>
  <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <h1>Discover Hidden Gems of Nepal</h1>
            <a href="pages/contactus.php" class="btn">Keep in touch </a>
        </div>
    </section>

    <!-- About Us Section -->
    <section class="about">
        <div class="container about-content">
            <div>
                <h2>Explore Nepal With Us</h2>
                   <p>
          Nepal is more than just the land of the Himalayas. It’s a living canvas of traditions, vibrant festivals, and diverse 
          landscapes waiting to be discovered. 
          From bustling city streets filled with heritage to serene villages tucked away in the hills, every journey here tells a unique story.
      </p>
      <p>
          Our travel guides and stories dive deep into the culture, history, and everyday life of Nepal. Whether you are looking to trek the world’s tallest peaks, 
          wander through ancient temples, or taste authentic local cuisine, we bring you closer to the experiences that matter most. 
      </p>
                <a href="pages/about.php" class="btn">Discover More</a>
            </div>
            <div>
                <img src="uploads/abut.jpg" alt="About Nepal">
            </div>
        </div>
    </section>

    <!-- Latest Blog Posts -->
    <section class="latest-posts">
        <div class="container">
            <h2>Latest Blog Posts</h2>
            <div class="post-cards">

                <!-- Blog Card 1 -->
                <div class="post-card">
                    <img src="uploads/rara.jpg" alt="Rara Lake">
                    <h3>Hidden Gems in Nepal You Should Visit</h3>
                    <p>Beyond Everest, discover Nepal’s lesser-known wonders like Rara Lake, Khaptad National Park, and Balthali Village.</p>
                    <a href="pages/blog.php" class="read-more">Read More</a>
                </div>

                <!-- Blog Card 2 -->
                <div class="post-card">
                    <img src="uploads/ilam.jpg" alt="Ilam Tea Garden">
                    <h3>Ilam: The Tea Garden Paradise of Nepal</h3>
                    <p>Explore Ilam's rolling tea gardens, lush landscapes, and serene environment  a hidden retreat for peace seekers.</p>
                    <a href="pages/blog.php" class="read-more">Read More</a>
                </div>

                <!-- Blog Card 3 -->
                <div class="post-card">
                    <img src="uploads/tansen.jpg" alt="Tansen Palpa">
                    <h3>Exploring Tansen: Nepal’s Underrated Hill Town</h3>
                    <p>Discover the charm of Tansen, its rich Newari culture, ancient alleys, and panoramic Himalayan views.</p>
                    <a href="pages/blog.php" class="read-more">Read More</a>
                </div>

            </div>
        </div>
    </section>

</main>
    <?php include 'includes/footer.php'; ?>
</body>
</html>
