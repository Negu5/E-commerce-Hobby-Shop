<?php
session_start();
require_once __DIR__ . '/../Script/config.php';

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "admin") {
    header("Location: ../Script/Login.php");
    exit();
}

if (isset($_POST["update_product"])) {

    $id = $_POST["id"];
    $name = $_POST["name"];
    $price = $_POST["price"];
    $stock = $_POST["stock"];
    $description = $_POST["description"];

    $stmt = $conn->prepare("
        UPDATE products 
        SET name = ?, price = ?, stock = ?, description = ?
        WHERE id = ?
    ");
    $stmt->execute([$name, $price, $stock, $description, $id]);
}

if (isset($_GET["delete"])) {
    $id = $_GET["delete"];
    $stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
    $stmt->execute([$id]);
}

$stmt = $conn->prepare("SELECT * FROM products ORDER BY created_at DESC");
$stmt->execute();
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Compute simple stats for dashboard
$totalProducts = count($products);
$inStockCount = 0;
$inventoryValue = 0.0;
foreach ($products as $p) {
    if (!empty($p['stock']) && $p['stock'] > 0) {
        $inStockCount++;
    }
    $inventoryValue += (float)$p['price'] * (int)$p['stock'];
}

$stmt = $conn->prepare("
    SELECT DATE_FORMAT(order_date, '%Y-%m') AS month,
           SUM(total_amount) AS total
    FROM orders
    WHERE status IN ('paid','completed')
    GROUP BY month
    ORDER BY month ASC
");
$stmt->execute();
$sales = $stmt->fetchAll(PDO::FETCH_ASSOC);

$months = [];
$totals = [];

foreach ($sales as $row) {
    $months[] = $row['month'];
    $totals[] = $row['total'];
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="adminstyle.css">
</head>
<body>

    <div id="mainContent">
    <div class="admin-header">
        <div class="admin-title">
            <h1>Admin Panel</h1>
            <div class="subtitle">Manage your Gunpla inventory</div>
        </div>
        <div>
            <a href="../Script/Login.php" style="color:var(--muted);margin-right:18px;text-decoration:none">Logout</a>
            <button id="openAddModal" class="btn-add">+ Add New Product</button>
        </div>
    </div>

    <div class="stats-row">
        <div class="stat-card">
            <div class="label">Total Products</div>
            <div class="value"><?php echo $totalProducts; ?></div>
        </div>
        <div class="stat-card">
            <div class="label">In Stock</div>
            <div class="value"><?php echo $inStockCount; ?></div>
        </div>
        <div class="stat-card">
            <div class="label">Total Inventory Value</div>
            <div class="value">$<?php echo number_format($inventoryValue,2); ?></div>
        </div>
    </div>

    <?php if (isset($_GET['added']) && $_GET['added'] == 1): ?>
        <p style="color:#10c15a">Product added successfully.</p>
    <?php endif; ?>

    

    <div class="table-card">
        <h3 style="margin-top:0;color:#fff">All Products</h3>
        <table>
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Price</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($products as $product): ?>
                <tr>
                <form method="POST">
                    <td>
                        <div class="product-cell">
                            <?php if (!empty($product['image'])): ?>
                                <img src="../resources/<?php echo htmlentities($product['image']); ?>" alt="">
                            <?php else: ?>
                                <img src="../resources/logo.png" alt="">
                            <?php endif; ?>
                            <div>
                                <div style="font-weight:700;color:#fff"><?php echo htmlentities($product['name']); ?></div>
                                <div class="muted"><?php echo htmlentities($product['description']); ?></div>
                            </div>
                        </div>
                    </td>
                    <td class="price">$<?php echo number_format($product['price'],2); ?></td>
                    <td><?php echo ($product['stock']>0) ? '<span class="status-in">In Stock</span>' : '<span class="muted">Out</span>'; ?>
                        <?php if (!empty($product['is_new'])) echo '<div style="color:#00e5a8;font-weight:700;font-size:12px">NEW</div>'; ?></td>
                    <td class="actions">
                        <input type="hidden" name="id" value="<?php echo $product["id"]; ?>">
                        <a href="#" class="edit-btn" 
                           data-id="<?php echo $product['id']; ?>" 
                           data-name="<?php echo htmlspecialchars($product['name'], ENT_QUOTES); ?>" 
                           data-description="<?php echo htmlspecialchars($product['description'], ENT_QUOTES); ?>" 
                           data-price="<?php echo htmlspecialchars($product['price'], ENT_QUOTES); ?>" 
                           data-stock="<?php echo htmlspecialchars($product['stock'], ENT_QUOTES); ?>" 
                           data-is_new="<?php echo !empty($product['is_new'])?1:0; ?>"
                        >✎</a>
                        <a href="?delete=<?php echo $product["id"]; ?>" onclick="return confirm('Delete this product?')">🗑</a>
                    </td>
                </form>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <hr style="border-color:rgba(255,255,255,0.03);margin:28px 0">

    <h3 class="section-title" style="color:#fff">Monthly Sales</h3>
    <canvas id="salesChart"></canvas>

    </div> <!-- /#mainContent -->

    <!-- Add Product Modal -->
    <div id="addModal" class="modal" aria-hidden="true">
        <div class="modal-content">
            <span class="close-modal" id="closeAddModal">&times;</span>
            <h3>Add Product</h3>
            <form id="addProductForm" method="POST" action="add.php" enctype="multipart/form-data">
                Name:<br>
                <input type="text" name="name" required><br><br>

                Description:<br>
                <textarea name="description"></textarea><br><br>

                Price:<br>
                <input type="number" step="0.01" name="price" required><br><br>

                Stock:<br>
                <input type="number" name="stock" required><br><br>

                Image:<br>
                <input type="file" name="image" required><br><br>

                <button type="submit">Add Product</button>
            </form>
        </div>
    </div>

        <!-- Edit Product Modal -->
        <div id="editModal" class="modal" aria-hidden="true">
            <div class="modal-content">
                <span class="close-modal" id="closeEditModal">&times;</span>
                <h3>Edit Product</h3>
                <form id="editProductForm" method="POST" action="" enctype="multipart/form-data">
                    <input type="hidden" name="id" id="editId">
                    <label>Product Name *</label><br>
                    <input type="text" name="name" id="editName" required><br><br>

                    <label>Series / Description</label><br>
                    <input type="text" name="description" id="editDescription"><br><br>

                    <div style="display:flex;gap:12px">
                        <div style="flex:1">
                            <label>Price ($)</label><br>
                            <input type="number" step="0.01" name="price" id="editPrice" required>
                        </div>
                        <div style="width:120px">
                            <label>Stock</label><br>
                            <input type="number" name="stock" id="editStock" required>
                        </div>
                    </div>
                    <br>

                    <!-- image, rating, grade fields removed per request -->

                    <label style="display:flex;gap:8px;align-items:center"><input type="checkbox" name="is_new" id="editIsNew"> Mark as New</label>
                    <br>
                    <div style="display:flex;gap:12px">
                        <button type="submit" name="update_product" class="btn-add" style="background:var(--accent);color:#002;padding:10px 14px">Update Product</button>
                        <button type="button" id="cancelEdit" style="background:#222;color:#fff;padding:10px 14px;border-radius:8px;border:none">Cancel</button>
                    </div>
                </form>
            </div>
        </div>

    <script>
    const ctx = document.getElementById('salesChart');

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: <?php echo json_encode($months); ?>,
            datasets: [{
                label: 'Total Sales',
                data: <?php echo json_encode($totals); ?>,
                backgroundColor: 'rgba(0,209,255,0.14)',
                borderColor: 'rgba(0,209,255,0.7)',
                borderWidth: 1
            }]
        },
        options: { responsive: true }
    });

    // Modal JS with background blur
    const addModal = document.getElementById('addModal');
    const openBtn = document.getElementById('openAddModal');
    const closeBtn = document.getElementById('closeAddModal');
    const mainContent = document.getElementById('mainContent');

    function openModal() {
        addModal.style.display = 'block';
        addModal.setAttribute('aria-hidden', 'false');
        if (mainContent) mainContent.classList.add('blurred');
    }

    function closeModal() {
        addModal.style.display = 'none';
        addModal.setAttribute('aria-hidden', 'true');
        if (mainContent) mainContent.classList.remove('blurred');
    }

    openBtn.addEventListener('click', openModal);
    closeBtn.addEventListener('click', closeModal);

    window.addEventListener('click', (e) => {
        if (e.target === addModal) {
            closeModal();
        }
    });

    // Edit modal handlers
    const editModal = document.getElementById('editModal');
    const closeEdit = document.getElementById('closeEditModal');
    const cancelEdit = document.getElementById('cancelEdit');

    function openEditModal(data) {
        // populate fields
        document.getElementById('editId').value = data.id || '';
        document.getElementById('editName').value = data.name || '';
        document.getElementById('editDescription').value = data.description || '';
        document.getElementById('editPrice').value = data.price || '';
        document.getElementById('editStock').value = data.stock || '';
        // image, rating, grade removed — no population needed
        document.getElementById('editIsNew').checked = data.is_new == '1' || data.is_new === 1;

        editModal.style.display = 'block';
        editModal.setAttribute('aria-hidden', 'false');
        if (mainContent) mainContent.classList.add('blurred');
    }

    function closeEditModal() {
        editModal.style.display = 'none';
        editModal.setAttribute('aria-hidden', 'true');
        if (mainContent) mainContent.classList.remove('blurred');
    }

    // wire up edit buttons
    document.querySelectorAll('.edit-btn').forEach(btn => {
        btn.addEventListener('click', (e) => {
            e.preventDefault();
            const d = btn.dataset;
            openEditModal(d);
        });
    });

    closeEdit.addEventListener('click', closeEditModal);
    cancelEdit.addEventListener('click', closeEditModal);

    // close when clicking outside edit modal
    window.addEventListener('click', (e) => {
        if (e.target === editModal) closeEditModal();
    });
    </script>

</body>
</html>

