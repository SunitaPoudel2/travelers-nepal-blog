<?php
session_start();
include '../config/database.php';

// Validate blog ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid blog ID.");
}
$id = intval($_GET['id']);

// Fetch blog post
$stmt = $conn->prepare("SELECT * FROM blogs WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$post = $result->fetch_assoc();

if (!$post) {
    echo "<p style='text-align:center; padding:50px;'>Post not found!</p>";
    exit;
}

// Fetch recent blogs
$recent = $conn->query("SELECT id, title, image FROM blogs WHERE id != $id ORDER BY created_at DESC LIMIT 5");

// Check if admin is logged in
$isAdmin = (isset($_SESSION['role']) && $_SESSION['role'] === 'admin');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($post['title']) ?></title>
    <link rel="stylesheet" href="../assets/css/blog_detail.css">
</head>
<body>

<?php 
    // Show admin or user header
   
        include '../includes/header.php';
    
?>

<main class="blog-page">
    <div class="blog-main">
        <h1><?= htmlspecialchars($post['title']) ?></h1>
        <div class="blog-meta">
            <span>By <?= htmlspecialchars($post['author']) ?></span> | 
            <span><?= date('M j, Y', strtotime($post['created_at'])) ?></span>
        </div>

        <?php if (!empty($post['image'])): ?>
            <img src="<?= "../uploads/" . htmlspecialchars($post['image']) ?>" alt="<?= htmlspecialchars($post['title']) ?>">
        <?php endif; ?>

        <div class="blog-content">
            <p><?= nl2br(htmlspecialchars($post['content'])) ?></p>
        </div>

        <blockquote>
            "Travel not only broadens the mind, but also refreshes the soul."
        </blockquote>

        <!-- Actions Section -->
        <div class="actions" style="margin-top:20px; display:flex; gap:15px;">
            <?php if ($isAdmin): ?>
                <!-- Admin actions -->
                <a href="../admin/edit_post.php?id=<?= $post['id'] ?>" class="btn edit">Edit</a>
<a href="../admin/delete_post.php?id=<?= $post['id'] ?>" class="btn delete" onclick="return confirm('Are you sure?')">Delete</a>

            <?php else: ?>
                <!-- User back button -->
                <a href="blog.php" class="btn edit" style="background:#3498db;">← Back to Blogs</a>
            <?php endif; ?>
        </div>
    </div>

    <aside class="blog-sidebar">
        <div class="author-card">
     
            <h3><?= htmlspecialchars($post['author']) ?></h3>
            <p>Travel Blogger</p>
            <p><?= htmlspecialchars($post['author_bio'] ?? 'Passionate travel blogger and explorer.') ?></p>
        </div>

        <div class="sidebar-posts">
            <h4>You May Like</h4>
            <?php while($row = $recent->fetch_assoc()): ?>
                <div class="sidebar-post">
                    <a href="blo_detail.php?id=<?= $row['id'] ?>">
                        <img src="<?= !empty($row['image']) ? "../uploads/" . htmlspecialchars($row['image']) : '../assets/img/placeholder.jpg' ?>" alt="<?= htmlspecialchars($row['title']) ?>">
                        <span><?= htmlspecialchars($row['title']) ?></span>
                    </a>
                </div>
            <?php endwhile; ?>
        </div>
    </aside>
</main>

</body>
</html>
