<?php
session_start();
require 'db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    $stmt = $conn->prepare('SELECT id, password_hash FROM users WHERE username = ?');
    $stmt->bind_param('s', $username);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows === 1) {
        $stmt->bind_result($id, $hash);
        $stmt->fetch();
        $check = hash('sha256', $password);
        if (hash_equals($hash, $check)) {
            $_SESSION['user_id'] = $id;
            $_SESSION['username'] = $username;
            header('Location: admin.php');
            exit;
        }
    }
    $error = 'Invalid username or password';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Dynamic Resume</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="site-header">
    <div class="container inner">
        <div>
            <span class="chip">Admin</span>
            <h1>Admin Login</h1>
            <p class="tagline">Sign in to edit your dynamic resume</p>
        </div>
        <nav class="nav-links">
            <a href="index.php">Back to Resume</a>
        </nav>
    </div>
</header>
<div class="container auth-container">
    <h1>Admin Login</h1>
    <?php if ($error): ?>
        <p class="error"><?php echo htmlspecialchars($error); ?></p>
    <?php endif; ?>
    <form method="post" action="">
        <label>Username
            <input type="text" name="username" required>
        </label>
        <label>Password
            <input type="password" name="password" required>
        </label>
        <button type="submit">Login</button>
    </form>
    <p><strong>Default credentials:</strong> admin / admin123</p>
</div>
</body>
</html>
