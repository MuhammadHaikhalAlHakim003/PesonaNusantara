<?php
require_once '../config.php';
require_once '../includes/Database.php';
require_once '../includes/functions.php';
require_once '../includes/Product.php';
require_once '../includes/Category.php';

requireAdmin();

$productModel = new Product();
$categoryModel = new Category();

$products = $productModel->getAll();
$categories = $categoryModel->getAll();

// Handle delete action
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete') {
    $productId = (int)$_POST['product_id'];
    $result = $productModel->delete($productId);
    
    if ($result['success']) {
        setAlert('success', $result['message']);
    } else {
        setAlert('error', $result['message']);
    }
    
    redirect('/admin/products.php');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Produk - Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css?v=<?php echo time(); ?>">
</head>
<body>
    <div class="admin-layout">
        <?php include '../includes/admin-sidebar.php'; ?>
        
        <main class="admin-content">
            <div class="admin-header" style="display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <h1>Kelola Produk</h1>
                    <p>Manajemen data produk</p>
                </div>
                <a href="product-create.php" class="btn btn-primary">+ Tambah Produk</a>
            </div>

            <?php showAlert(); ?>

            <div class="table-container">
                <table class="table" id="productsTable">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Gambar</th>
                            <th>Nama Produk</th>
                            <th>Kategori</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($products as $product): ?>
                        <tr>
                            <td><?php echo $product['id']; ?></td>
                            <td>
                                <?php if ($product['image']): ?>
                                    <img src="<?php echo UPLOAD_URL . $product['image']; ?>" 
                                         alt="<?php echo htmlspecialchars($product['name']); ?>"
                                         style="width: 60px; height: 60px; object-fit: cover; border-radius: 6px;">
                                <?php else: ?>
                                    <div style="width: 60px; height: 60px; background: #e5e7eb; border-radius: 6px;"></div>
                                <?php endif; ?>
                            </td>
                            <td><?php echo htmlspecialchars($product['name']); ?></td>
                            <td><?php echo htmlspecialchars($product['category_name']); ?></td>
                            <td><?php echo formatPrice($product['price']); ?></td>
                            <td>
                                <?php if ($product['stock'] < 10): ?>
                                    <span class="badge badge-warning"><?php echo $product['stock']; ?></span>
                                <?php else: ?>
                                    <?php echo $product['stock']; ?>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div style="display: flex; gap: 8px;">
                                    <a href="product-edit.php?id=<?php echo $product['id']; ?>" 
                                       class="btn btn-sm btn-secondary">
                                        Edit
                                    </a>
                                    <form method="POST" style="display: inline;" 
                                          onsubmit="return confirmDelete('Apakah Anda yakin ingin menghapus produk ini?')">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                        <button type="submit" class="btn btn-sm btn-danger">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>

    <script src="../assets/js/main.js"></script>
    <script>
        // Simple table search functionality
        function searchTable() {
            const input = document.getElementById('searchInput');
            const filter = input.value.toUpperCase();
            const table = document.getElementById('productsTable');
            const tr = table.getElementsByTagName('tr');

            for (let i = 1; i < tr.length; i++) {
                const td = tr[i].getElementsByTagName('td');
                let found = false;
                
                for (let j = 0; j < td.length; j++) {
                    if (td[j]) {
                        const txtValue = td[j].textContent || td[j].innerText;
                        if (txtValue.toUpperCase().indexOf(filter) > -1) {
                            found = true;
                            break;
                        }
                    }
                }
                
                tr[i].style.display = found ? '' : 'none';
            }
        }
    </script>
</body>
</html>
