<?php
session_start();  // Always start session at the top

require_once __DIR__ . '/../config/database.php';
if (isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD'] === 'POST') {
    // Check fields
    if (!empty($_POST['username']) && !empty($_POST['password'])) {
        $username = trim($_POST['username']);
        $password = $_POST['password'];

        // Prepare and execute statement
        $stmt = $conn->prepare("SELECT id, username, password, role,profile_image FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        // Validate user
        if ($result && $result->num_rows === 1) {
            $user = $result->fetch_assoc();

            // Verify password
            if (password_verify($password, $user['password'])) {
                // Set session variables
                $_SESSION['user_id'] = $user['id'];
                
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['profile_image'] = $user['profile_image'] ?? 'default.png'; // store the uploaded image filename

                // Redirect based on role
                if ($user['role'] === 'admin') {
                  header("Location: ../admin/dashboard.php");

                } else {
                    header("Location: ../index.php?success=Login successful!");
                }
                exit();
            } else {
                header("Location: login.php?error=Invalid username or password");
                exit();
            }
        } else {
            header("Location: login.php?error=Invalid username or password");
            exit();
        }
    } else {
        header("Location: login.php?error=Please fill all fields");
        exit();
    }
} else {
    header("Location: login.php");
    exit();
}
