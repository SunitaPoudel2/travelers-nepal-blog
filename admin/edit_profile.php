<?php
session_start();
include '../config/database.php';

// check login
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$msg = "";

// Fetch current user data
$stmt = $conn->prepare("SELECT * FROM users WHERE id=?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name']);
    $username  = trim($_POST['username']);
    $email     = trim($_POST['email']);
    $phone     = trim($_POST['phone']);
    $password  = trim($_POST['password']);

    // keep current image by default
    $imageName = $user['profile_image'];

    // If user uploads a new image
    if (!empty($_FILES['profile_image']['name'])) {
        $targetDir = "../uploads/";
        $ext = pathinfo($_FILES['profile_image']['name'], PATHINFO_EXTENSION);
        $allowedExt = ['jpg','jpeg','png','gif'];

        if (in_array(strtolower($ext), $allowedExt)) {
            $imageName = uniqid() . "." . $ext;
            move_uploaded_file($_FILES['profile_image']['tmp_name'], $targetDir . $imageName);
        } else {
            $msg = "Only JPG, JPEG, PNG, GIF allowed.";
        }
    }

    // if password entered → hash
    if (!empty($password)) {
        $hashed = password_hash($password, PASSWORD_BCRYPT);
        $update = $conn->prepare("UPDATE users SET full_name=?, username=?, email=?, phone=?, password=?, profile_image=? WHERE id=?");
        $update->bind_param("ssssssi", $full_name, $username, $email, $phone, $hashed, $imageName, $user_id);
    } else {
        $update = $conn->prepare("UPDATE users SET full_name=?, username=?, email=?, phone=?, profile_image=? WHERE id=?");
        $update->bind_param("sssssi", $full_name, $username, $email, $phone, $imageName, $user_id);
    }

    if ($update->execute()) {
        $_SESSION['profile_image'] = $imageName;
        $_SESSION['username'] = $username;
        header("Location: dashboard.php?success=1");
        exit;
    } else {
        $msg = "Error updating profile!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit Profile</title>
  <style>
    body { font-family: Arial, sans-serif; background:#f5f5f5; }
    .container { max-width: 600px; margin: 40px auto; background:#fff; padding:20px; border-radius:10px; box-shadow:0 0 10px rgba(0,0,0,.1); }
    h2 { text-align: center; color:#333; }
    .msg { text-align:center; padding:10px; margin-bottom:10px; border-radius:5px; }
    .success { background:#d4edda; color:#155724; }
    .error { background:#f8d7da; color:#721c24; }
    .form-group { margin-bottom:15px; }
    label { display:block; margin-bottom:5px; font-weight:bold; }
    input[type=text], input[type=email], input[type=password], input[type=file] {
        width:100%; padding:10px; border:1px solid #ccc; border-radius:5px;
    }
    button { background:#17191b; color:#fff; padding:10px 20px; border:none; border-radius:5px; cursor:pointer; }
    button:hover { background:#11303f; }
    .profile-img { display:block; margin:0 auto 15px; width:120px; height:120px; object-fit:cover; border-radius:50%; border:2px solid #ddd; }
  </style>
</head>
<body>
<div class="container">
  <h2>Edit Profile</h2>

  <?php if($msg): ?>
      <div class="msg <?= strpos($msg, 'Error') !== false ? 'error' : 'success' ?>">
          <?= $msg ?>
      </div>
  <?php endif; ?>

  <form method="POST" enctype="multipart/form-data">
      <img src="../uploads/<?= htmlspecialchars($user['profile_image'] ?: 'default.png') ?>" class="profile-img" alt="Profile">

      <div class="form-group">
          <label>Full Name</label>
          <input type="text" name="full_name" value="<?= htmlspecialchars($user['full_name']) ?>" required>
      </div>
      <div class="form-group">
          <label>Username</label>
          <input type="text" name="username" value="<?= htmlspecialchars($user['username']) ?>" required>
      </div>
      <div class="form-group">
          <label>Email</label>
          <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required>
      </div>
      <div class="form-group">
          <label>Phone</label>
          <input type="text" name="phone" value="<?= htmlspecialchars($user['phone']) ?>">
      </div>
      <div class="form-group">
          <label>New Password (leave blank to keep current)</label>
          <input type="password" name="password">
      </div>
      <div class="form-group">
          <label>Profile Image</label>
          <input type="file" name="profile_image">
      </div>
      <button type="submit">Update Profile</button>
  </form>
   
</div>
</body>
</html>
