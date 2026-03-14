<?php
require_once("config.php");

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $fullname = trim($_POST["fullname"]);
    $email = trim($_POST["email"]);
    $password = $_POST["password"];
    $confirm_password = $_POST["confirm_password"];

    // Basic validation
    if (empty($fullname) || empty($email) || empty($password)) {
        $message = "All fields are required!";
    } elseif ($password !== $confirm_password) {
        $message = "Passwords do not match!";
    } else {

        // Check if email exists
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);

        if ($stmt->rowCount() > 0) {
            $message = "Email already registered!";
        } else {

            // Hash password
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $conn->prepare("INSERT INTO users (fullname, email, password) VALUES (?, ?, ?)");
            $stmt->execute([$fullname, $email, $hashed_password]);

            $message = "Registration successful! You can now login.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account</title>
    <link rel="stylesheet" href="design.css">
</head>
<body>

<div class="container">
    <div class="left-section">
        <div class="left-content">
            <div class="logo-section">
                <div class="logo-text">HobbyShop</div>
                <div class="logo-subtitle">SPECIALISTS</div>
            </div>
            <p class="info-text">Join our community of passionate builders and get access to exclusive kits, tools, and expert guides.</p>
        </div>
    </div>

    <div class="right-section">
        <div class="form-container">
            <div class="title-with-logo">
                <div class="logo-icon-small">
                    <img src="../resources/logo.png" alt="Logo" class="logo-img-small">
                </div>
                <h1 class="form-title">Create Account</h1>
            </div>
            <p class="form-subtitle">Start your builder journey today</p>

            <?php if ($message): ?>
                <div class="message <?php echo strpos($message, 'successful') !== false ? 'success' : 'error'; ?>">
                    <?php echo $message; ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="form-group">
                    <label class="form-label">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                            <circle cx="12" cy="7" r="4"></circle>
                        </svg>
                        Full Name
                    </label>
                    <input type="text" name="fullname" class="form-input" placeholder="John Doe" required>
                </div>

                <div class="form-group">
                    <label class="form-label">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <rect x="2" y="4" width="20" height="16" rx="2"></rect>
                            <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"></path>
                        </svg>
                        Email Address
                    </label>
                    <input type="email" name="email" class="form-input" placeholder="your@email.com" required>
                </div>

                <div class="form-group">
                    <label class="form-label">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                            <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                        </svg>
                        Password
                    </label>
                    <div class="password-group">
                        <input type="password" name="password" class="form-input" placeholder="••••••••" id="password" required>
                        <button type="button" class="password-toggle" onclick="togglePassword('password')">👁</button>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                            <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                        </svg>
                        Confirm Password
                    </label>
                    <div class="password-group">
                        <input type="password" name="confirm_password" class="form-input" placeholder="••••••••" id="confirm_password" required>
                        <button type="button" class="password-toggle" onclick="togglePassword('confirm_password')">👁</button>
                    </div>
                </div>

                <div class="checkbox-group">
                    <input type="checkbox" id="updates" name="updates">
                    <label for="updates" class="checkbox-text">
                        Send me updates about new model kits, exclusive deals, and building tips
                    </label>
                </div>

                <button type="submit" class="btn-create">Create Account</button>

                <div class="signin-link">
                    Already have an account? <a href="Login.php">Sign In</a>
                </div>

                <div class="footer-links">
                    <a href="#">Premium Kits</a>
                    <a href="#">Expert Tools</a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function togglePassword(fieldId) {
        const field = document.getElementById(fieldId);
        field.type = field.type === 'password' ? 'text' : 'password';
    }
</script>

</body>
</html>
