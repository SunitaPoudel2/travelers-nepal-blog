<?php include '../includes/header.php';
include '../config/database.php' ?>
<head>
    <title>Blog - Hidden Gems of Nepal</title>
    <link rel="stylesheet" href="../assets/css/blog.css"></head>

<header class="hero-banner">
    <img src="../uploads/vf.jpg" alt="Hidden Gem in Nepal Banner">
    <div class="banner-text">
        <h1>Hidden Gem in Nepal</h1>
        <p>Explore untouched beauty, culture, and mystery</p>
    </div>
</header>




<main class="container">
    <!-- Featured Article -->
    <section class="featured-article">
        <div class="text">
            <span class="tag">Travel</span>
            <h2>Discover a hidden village in the Himalayas</h2>
             <p>
                Explore the untouched beauty and peaceful environment of a lesser-known village tucked away in the Nepalese Himalayas. This remote destination offers a rare escape from the hustle and bustle of modern life, allowing travelers to reconnect with nature and experience authentic mountain culture.
            </p>
            <p>
                Surrounded by towering peaks, lush green forests, and crystal-clear rivers, the village remains preserved in its traditional charm. Stone houses, prayer flags fluttering in the wind, and friendly locals with welcoming smiles create a truly magical atmosphere.
            </p>
            <p>
                Visitors can enjoy hiking along ancient trails, witnessing sunrise over snow-capped mountains, and tasting organic local dishes prepared with love. Whether you're seeking adventure or inner peace, this hidden gem is the perfect retreat for curious explorers and nature lovers alike.
            </p>
            <p class="author">By <strong>Sunita</strong> | August 7, 2025</p>
        </div>
        <div class="image">
            <img src="../uploads/blog.jpg" alt="Himalayan village">
        </div>
    </section>

   

    
    

<!-- Added Articles from Database -->
<section class="added-blogs-grid">
<?php
$result = $conn->query("SELECT * FROM blogs ORDER BY created_at DESC ");
while ($row = $result->fetch_assoc()) {
    $imagePath = !empty($row['image']) ? "../uploads/" . htmlspecialchars($row['image']) : "../assets/img/placeholder.jpg";
?>
    <article>
        <a href="blo_detail.php?id=<?= $row['id'] ?>">
            <img src="<?= $imagePath ?>" alt="<?= htmlspecialchars($row['title']) ?>">
            <div class="card-content">
                <span class="tag"><?= htmlspecialchars($row['category'] ?? 'Travel') ?></span>
                <h3><?= htmlspecialchars($row['title']) ?></h3>
                <p><?= substr(strip_tags($row['content']), 0, 100) ?>...</p>
                <p class="author">By <?= htmlspecialchars($row['author'] ?? 'Anonymous') ?> | <?= date('M j, Y', strtotime($row['created_at'])) ?></p>
                <a href="blo_detail.php?id=<?= $row['id'] ?>" class="read-more">Read More</a>

            </div>
        </a>
    </article>
<?php } ?>
</section>


</main>
    <?php include '../includes/footer.php'; ?>
</body>
</html>
  

        


