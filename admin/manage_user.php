<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php?error=Access denied");
    exit();
}

// Handle delete user action
if (isset($_GET['delete'])) {
    $delete_id = intval($_GET['delete']);
    if ($delete_id !== $_SESSION['user_id']) { // Prevent admin deleting self
        $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
        $stmt->bind_param("i", $delete_id);
        $stmt->execute();
        $stmt->close();
        header("Location: admin.php?success=User deleted successfully");
        exit();
    } else {
        $error = "You cannot delete your own account.";
    }
}

// Handle update user role (simplified)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_user_id'])) {
    $edit_id = intval($_POST['edit_user_id']);
    $new_role = $_POST['role'] === 'admin' ? 'admin' : 'user'; // simple role validation

    $stmt = $conn->prepare("UPDATE users SET role = ? WHERE id = ?");
    $stmt->bind_param("si", $new_role, $edit_id);
    $stmt->execute();
    $stmt->close();

    header("Location: admin.php?success=User role updated");
    exit();
}

// Fetch all users
$result = $conn->query("SELECT id, username, email, role FROM users ORDER BY id ASC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin - User Management</title>
    <style>
     
    body {
        font-family: 'Times New Roman', Times, serif;
        background: #f3f6fa;
        margin: 0;
        padding: 40px;
        color: #333;
    }

    h2 {
        text-align: center;
        color: #0e0373ff;
        font-size: 2.5rem;
        margin-bottom: 30px;
    }

    .container {
        max-width: 1100px;
        margin: 0 auto;
        background: #fff;
        padding: 40px 50px;
        border-radius: 14px;
        box-shadow: 0 16px 40px rgba(0, 0, 0, 0.08);
    }

    p {
        text-align: center;
        margin-bottom: 20px;
        font-size: 1.1rem;
    }

    p a {
        color: #0e0373ff;
        text-decoration: none;
        font-weight: bold;
    }

    p a:hover {
        text-decoration: underline;
    }

    .success, .error {
        max-width: 800px;
        margin: 10px auto;
        padding: 15px 20px;
        border-radius: 8px;
        font-size: 1rem;
    }

    .success {
        background: #d6f5d6;
        color: #2a7f2a;
        border: 1px solid #2a7f2a;
    }

    .error {
        background: #fddede;
        color: #b00000;
        border: 1px solid #b00000;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
        font-size: 1rem;
        background: white;
    }

    th, td {
        padding: 14px 16px;
        border: 1px solid #ddd;
        text-align: left;
    }

    th {
        background-color: #0e0373ff;
        color: white;
        font-size: 1.1rem;
    }

    tr:nth-child(even) {
        background-color: #f9f9f9;
    }

    select {
        padding: 8px;
        border-radius: 6px;
        border: 1px solid #ccc;
        font-size: 1rem;
    }

    a.delete-link {
        color: #d32f2f;
        font-weight: bold;
        text-decoration: none;
    }

    a.delete-link:hover {
        text-decoration: underline;
    }

    em {
        color: #888;
    }

    @media screen and (max-width: 768px) {
        .container {
            padding: 20px;
        }

        table {
            font-size: 0.95rem;
        }

        th, td {
            padding: 10px;
        }
    }


    </style>
</head>
<body>
<h2>User Management</h2>
<p><a href="dashboard.php">Back to Dashboard</a> | <a href="../auth/logout.php">Logout</a></p>

<?php if (!empty($_GET['success'])): ?>
    <p class="success"><?php echo htmlspecialchars($_GET['success']); ?></p>
<?php endif; ?>

<?php if (!empty($error)): ?>
    <p class="error"><?php echo htmlspecialchars($error); ?></p>
<?php endif; ?>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Username</th>
            <th>Email</th>
            <th>Role</th>
            <th>Change Role</th>
            <th>Delete</th>
        </tr>
    </thead>
    <tbody>
    <?php while ($user = $result->fetch_assoc()): ?>
        <tr>
            <td><?php echo $user['id']; ?></td>
            <td><?php echo htmlspecialchars($user['username']); ?></td>
            <td><?php echo htmlspecialchars($user['email']); ?></td>
            <td><?php echo htmlspecialchars($user['role']); ?></td>
            <td>
                <?php if ($user['id'] !== $_SESSION['user_id']): ?>
                    <form method="POST" style="display:inline;">
                        <input type="hidden" name="edit_user_id" value="<?php echo $user['id']; ?>">
                        <select name="role" onchange="this.form.submit()">
                            <option value="user" <?php if($user['role'] === 'user') echo 'selected'; ?>>User</option>
                            <option value="admin" <?php if($user['role'] === 'admin') echo 'selected'; ?>>Admin</option>
                        </select>
                    </form>
                <?php else: ?>
                    <!-- Cannot change own role -->
                    <em>Your role</em>
                <?php endif; ?>
            </td>
            <td>
                <?php if ($user['id'] !== $_SESSION['user_id']): ?>
                    <a href="?delete=<?php echo $user['id']; ?>" onclick="return confirm('Delete user <?php echo htmlspecialchars($user['username']); ?>?');">Delete</a>
                <?php else: ?>
                    <em>Cannot delete self</em>
                <?php endif; ?>
            </td>
        </tr>
    <?php endwhile; ?>
    </tbody>
</table>
</body>
</html>
