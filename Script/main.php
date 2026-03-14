<?php
session_start();
require_once("config.php");

if (!isset($_SESSION["user_id"])) {
    header("Location: Login.php");
    exit();
}

// optional search term
$search = '';
if (!empty($_GET['search'])) {
    $search = trim($_GET['search']);
    $stmt = $conn->prepare("SELECT * FROM products WHERE status = 'active' AND stock > 0 AND name LIKE ? ORDER BY created_at DESC");
    $stmt->execute(["%$search%"]);
} else {
    $stmt = $conn->prepare("SELECT * FROM products WHERE status = 'active' AND stock > 0 ORDER BY created_at DESC");
    $stmt->execute();
}
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Hobby Store</title>
<link rel="stylesheet" href="design.css">
</head>
<body>

<header>
    <div class="title-with-logo">
        <div class="logo-icon-small">
            <img src="../resources/logo.png" alt="Logo" class="logo-img-small">
        </div>
        <div class="logo-text">HobbyShop</div>
    </div>
    <nav>
        <!-- search form aligned with links -->
        <form class="search-form" method="GET" action="main.php">
            <input type="text" name="search" placeholder="Search for hobbies…" value="<?php echo htmlspecialchars($search); ?>">
            <button type="submit">🔍</button>
        </form>

        <?php if (isset($_SESSION["fullname"])): ?>
            <span>Welcome, <?php echo $_SESSION["fullname"]; ?></span>
            <a href="main.php">
                <svg viewBox="0 0 24 24" class="nav-icon" fill="none" stroke="currentColor" stroke-width="2">
                  <circle cx="9" cy="21" r="1"></circle>
                  <circle cx="20" cy="21" r="1"></circle>
                  <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                </svg>
                Cart
            </a>
            <a href="Login.php">
                <!-- logout icon -->
                <svg viewBox="0 0 24 24" class="nav-icon" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                    <polyline points="16 17 21 12 16 7"></polyline>
                    <line x1="21" y1="12" x2="9" y2="12"></line>
                </svg>
                Logout
            </a>
        <?php else: ?>
            <a href="Login.php">
                <!-- log-in icon -->
                <svg viewBox="0 0 24 24" class="nav-icon" fill="none" stroke="currentColor" stroke-width="2">
                    <polyline points="23 7 23 17 13 17"></polyline>
                    <polyline points="23 12 13 12 13 7"></polyline>
                    <polyline points="13 7 10 4 3 11 10 18 13 15"></polyline>
                </svg>
                Login
            </a>
            <a href="Registraion.php">
                <!-- user-plus icon -->
                <svg viewBox="0 0 24 24" class="nav-icon" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M16 21v-2a4 4 0 0 0-3-3.87"></path>
                    <circle cx="12" cy="7" r="4"></circle>
                    <line x1="20" y1="8" x2="20" y2="14"></line>
                    <line x1="23" y1="11" x2="17" y2="11"></line>
                </svg>
                Register
            </a>
        <?php endif; ?>
    </nav>
</header>

<div class="product-container">

<?php foreach ($products as $product): ?>

    <div class="product-card">
        <img src="uploads/<?php echo $product["image"]; ?>" alt="Product Image">
        <h4><?php echo $product["name"]; ?></h4>
        <p>₱<?php echo number_format($product["price"], 2); ?></p>

        <form method="POST" action="add_to_cart.php">
            <input type="hidden" name="product_id" value="<?php echo $product["id"]; ?>">
            <button type="submit">Add to Cart</button>
        </form>
    </div>

<?php endforeach; ?>

</div>

</body>
</html>
