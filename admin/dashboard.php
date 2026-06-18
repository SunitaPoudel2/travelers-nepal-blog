<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit();
}

require_once '../config/database.php';

$userId = $_SESSION['user_id'];

// Fetch admin profile info
$userStmt = $conn->prepare("SELECT full_name, username,email, phone FROM users WHERE id = ?");
$userStmt->bind_param("i", $userId);
$userStmt->execute();
$userResult = $userStmt->get_result();

if ($userResult->num_rows === 1) {
    $user = $userResult->fetch_assoc();
} else {
    session_destroy();
    header("Location: ../index.php");
    exit();
}

// Fetch post count
$postCount = 0;
$postResult = $conn->query("SELECT COUNT(*) AS count FROM blogs");
if ($postResult) {
    $postCount = $postResult->fetch_assoc()['count'];
}

// Fetch user count
$userCount = 0;
$userCountResult = $conn->query("SELECT COUNT(*) AS count FROM users");
if ($userCountResult) {
    $userCount = $userCountResult->fetch_assoc()['count'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Admin Dashboard</title>
    <style>
        /* Your CSS styles from previous example */
        body { font-family: 'Times New Roman', Times, serif; background: #f0f2f5; margin: 0; padding: 0;}
        header { background: #17191b; color: white; padding: 20px 40px; text-align: center; font-size: 24px; font-weight: bold;}
        main { max-width: 900px; margin: 40px auto; padding: 0 20px;}
        .welcome { font-size: 22px; margin-bottom: 10px; color: #333; text-align: center;}
        .profile { background: white; border-radius: 12px; padding: 20px 30px; margin-bottom: 40px; box-shadow: 0 4px 12px rgb(0 0 0 / 0.1); max-width: 400px; margin-left: auto; margin-right: auto; text-align: center;}
        .profile h2 { margin: 0 0 15px 0; color: #17191b;}
        .profile p { margin: 8px 0; color: #555; font-size: 16px;}
        .stats { display: flex; justify-content: center; gap: 40px; margin-bottom: 40px;}
        .card { background: white; border-radius: 12px; box-shadow: 0 4px 12px rgb(0 0 0 / 0.1); padding: 30px 50px; text-align: center; flex: 1; cursor: default; transition: box-shadow 0.3s ease;}
        .card:hover { box-shadow: 0 6px 18px rgb(0 0 0 / 0.15);}
        .card h2 { font-size: 48px; margin: 0; color: #17191b;}
        .card p { font-size: 18px; color: #555; margin-top: 8px;}
        nav { text-align: center; margin-bottom: 50px;}
        nav a { display: inline-block; background: #17191b; color: white; padding: 12px 28px; margin: 0 10px; border-radius: 8px; text-decoration: none; font-weight: 600; transition: background 0.3s ease;}
        nav a:hover { background: #11303f;}
        footer { text-align: center; color: #999; margin-bottom: 30px;}
        .user-img {
    width: 100px;       /* small size */
    height: 100px;
    border-radius: 50%; /* round shape */
    object-fit: cover;  /* keep proportions inside circle */
    margin-bottom: 15px;
    
}
.profile-actions {
    margin-top: 15px;
}

.profile-actions .btn {
    display: inline-block;
    padding: 8px 18px;
    margin: 5px;
    border-radius: 6px;
    text-decoration: none;
    font-weight: 600;
    font-size: 14px;
    transition: background 0.3s ease;
}



.profile-actions .btn.edit {
    background: #17191b;
    color: white;
}

.profile-actions .btn.edit:hover {
    background: #11303f;
}


    </style>
</head>
<body>

<header>Admin Dashboard</header>

<main>
    <div class="welcome">Welcome back, <?php echo htmlspecialchars($user['full_name']); ?>!</div>

    <div class="profile">
    <img src="/uploads/<?= htmlspecialchars($_SESSION['profile_image'] ?? 'default.png') ?>" alt="User" class="user-img">
    
    <h2><?php echo htmlspecialchars($user['full_name']); ?></h2>
    <p><strong>Username:</strong> <?php echo htmlspecialchars($user['username']); ?></p>
    <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
    <p><strong>Phone:</strong> <?php echo htmlspecialchars($user['phone']); ?></p>

    <div class="profile-actions">
        <a href="edit_profile.php" class="btn edit">Edit Profile</a>
    </div>
</div>

    <div class="stats">
        <div class="card">
            <h2><?php echo $postCount; ?></h2>
            <p>Total Blog Posts</p>
        </div>
        <div class="card">
            <h2><?php echo $userCount; ?></h2>
            <p>Registered Users</p>
        </div>
    </div>

    <nav>
        <a href="add_post.php"> Add New Blog</a>
       <a href="admin.php"> Manage Blogs</a>
        <a href="manage_user.php"> Manage Users</a>
        <a href="../index.php" target="_blank">Home Page</a>
        <a href="../auth/logout.php">Logout</a>
    </nav>
</main>



</body>
</html>
