<?php
session_start();
require_once("config.php");

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    if (empty($email) || empty($password)) {
        $message = "All fields are required!";
    } else {

        $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user["password"])) {

            $_SESSION["user_id"] = $user["id"];
            $_SESSION["fullname"] = $user["fullname"];
            $_SESSION["role"] = $user["role"];

            if ($user["role"] === "admin") {
                header("Location: ../Admin/admin.php");
            } else {
                header("Location: main.php");
            }

            exit();

        } else {
            $message = "Invalid email or password!";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="design.css">
</head>
<body>

<?php if ($message): ?>
    <p style="color:red;"><?php echo $message; ?></p>
<?php endif; ?>

<div class="container">
    <div class="left-section">
        <div class="left-content">
            <div class="logo-section">

                        <div class="title-with-logo">
                <div class="logo-icon-small">
                    <img src="../resources/logo.png" alt="Logo" class="logo-img-small">
                </div>


                <div class="logo-text">HobbyShop</div>
</div>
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
                <h1 class="form-title">LOGIN</h1>
            </div>
            <p class="form-subtitle">Start your builder journey today</p>

            <form method="POST" action="">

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

                <button type="submit" class="btn-create">Login</button>

                <div class="signin-link">
                    Don't have an account? <a href="Registraion.php">Sign Up</a>
                        </div>

                        <div class="footer-links">
                            <a href="#">Premium Kits</a>
                            <a href="#">Expert Tools</a>
                        </div>
                    </form>
                </div>
            </div>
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
