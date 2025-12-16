<?php
require_once '../config.php';
require_once '../includes/Database.php';
require_once '../includes/functions.php';
require_once '../includes/Product.php';
require_once '../includes/Category.php';

requireAdmin();

$categoryModel = new Category();
$productModel = new Product();

$categories = $categoryModel->getAll();
$errorMessage = '';

// Image name di-store di hidden input, bukan session
$uploadedImage = $_POST['product_image'] ?? null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $categoryId = (int)$_POST['category_id'];
    $name = sanitize($_POST['name']);
    $description = sanitize($_POST['description']);
    $stock = (int)$_POST['stock'];
    $price = (int)$_POST['price'];
    $imageName = $uploadedImage;
    
    // Validation
    $errors = [];
    
    if (empty($name)) $errors[] = 'Nama produk harus diisi';
    if (empty($description)) $errors[] = 'Deskripsi harus diisi';
    if ($stock < 0) $errors[] = 'Stok tidak valid';
    if ($price <= 0) $errors[] = 'Harga harus lebih dari 0';
    if ($categoryId <= 0) $errors[] = 'Kategori harus dipilih';
    
    if (empty($errors)) {
        // Create product
        $result = $productModel->create($categoryId, $name, $description, $stock, $price, $imageName);
        
        if ($result['success']) {
            setAlert('success', $result['message']);
            redirect('/admin/products.php');
        } else {
            $errorMessage = $result['message'];
        }
    }
    
    if (!empty($errors)) {
        $errorMessage = implode('<br>', $errors);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Produk - Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css?v=<?php echo time(); ?>">
</head>
<body>
    <div class="admin-layout">
        <?php include '../includes/admin-sidebar.php'; ?>
        
        <main class="admin-content">
            <div class="admin-header">
                <h1>Tambah Produk Baru</h1>
                <p>Tambahkan produk ke katalog</p>
            </div>

            <?php if ($errorMessage): ?>
                <div class="alert alert-error"><?php echo $errorMessage; ?></div>
            <?php endif; ?>

            <div class="table-container" style="max-width: 800px;">
                <div style="padding: 30px;">
                    <form method="POST" action="" id="productForm">
                        <div class="form-group">
                            <label for="category_id">Kategori *</label>
                            <select name="category_id" id="category_id" class="form-control" required>
                                <option value="">Pilih Kategori</option>
                                <?php foreach ($categories as $category): ?>
                                    <option value="<?php echo $category['id']; ?>"
                                            <?php echo (isset($_POST['category_id']) && $_POST['category_id'] == $category['id']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($category['name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="name">Nama Produk *</label>
                            <input type="text" name="name" id="name" class="form-control" 
                                   value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="description">Deskripsi *</label>
                            <textarea name="description" id="description" class="form-control" rows="5" required><?php echo htmlspecialchars($_POST['description'] ?? ''); ?></textarea>
                        </div>

                        <div class="form-group">
                            <label for="price">Harga (Rp) *</label>
                            <input type="number" name="price" id="price" class="form-control" 
                                   value="<?php echo htmlspecialchars($_POST['price'] ?? ''); ?>" 
                                   min="0" step="1000" required>
                        </div>

                        <div class="form-group">
                            <label for="stock">Stok *</label>
                            <input type="number" name="stock" id="stock" class="form-control" 
                                   value="<?php echo htmlspecialchars($_POST['stock'] ?? ''); ?>" 
                                   min="0" required>
                        </div>

                        <div class="form-group">
                            <label for="image">Gambar Produk</label>
                            <!-- Hidden input to store uploaded image filename -->
                            <input type="hidden" name="product_image" id="product_image" value="<?php echo htmlspecialchars($uploadedImage ?? ''); ?>">
                            
                            <?php if ($uploadedImage): ?>
                                <div style="margin-bottom: 10px; padding: 10px; background: var(--light-bg); border-radius: 8px;">
                                    <img src="<?php echo UPLOAD_URL . htmlspecialchars($uploadedImage); ?>" 
                                         alt="Uploaded Image" 
                                         style="max-width: 200px; border-radius: 6px; display: block; margin-bottom: 8px;">
                                    <small style="color: var(--gray-medium);">✓ Gambar sudah diupload - Upload gambar baru jika ingin mengganti</small>
                                </div>
                            <?php endif; ?>
                            
                            <input type="file" name="image" id="image" class="form-control" 
                                   accept="image/*" onchange="uploadImage(this)">
                            <small>Format: JPG, PNG, GIF. Maksimal 2MB</small>
                            
                            <!-- Progress indicator -->
                            <div id="uploadProgress" style="display: none; margin-top: 10px;">
                                <div style="background: var(--light-bg); padding: 10px; border-radius: 6px;">
                                    <small style="color: var(--gray-medium);">Uploading...</small>
                                </div>
                            </div>
                            
                            <!-- Preview -->
                            <img id="imagePreview" src="" alt="Preview" 
                                 style="display: none; margin-top: 10px; max-width: 300px; border-radius: 8px;">
                        </div>

                        <div style="display: flex; gap: 10px; margin-top: 30px;">
                            <button type="submit" class="btn btn-primary">Simpan Produk</button>
                            <a href="products.php" class="btn btn-secondary">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>

    <script src="../assets/js/main.js"></script>
    <script>
    // AJAX image upload - tidak rely pada session, langsung ke server
    function uploadImage(fileInput) {
        if (!fileInput.files || !fileInput.files[0]) {
            return;
        }
        
        const file = fileInput.files[0];
        
        // Validation client-side
        if (file.size > 2 * 1024 * 1024) { // 2MB
            alert('Ukuran file terlalu besar (maksimal 2MB)');
            fileInput.value = '';
            return;
        }
        
        const allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
        if (!allowedTypes.includes(file.type)) {
            alert('Format file tidak didukung (JPG, PNG, GIF saja)');
            fileInput.value = '';
            return;
        }
        
        // Show progress
        document.getElementById('uploadProgress').style.display = 'block';
        
        // Upload via AJAX
        const formData = new FormData();
        formData.append('image', file);
        
        fetch('../ajax/product-image-upload.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            document.getElementById('uploadProgress').style.display = 'none';
            
            if (data.success) {
                // Save filename to hidden input
                document.getElementById('product_image').value = data.filename;
                
                // Show preview
                const preview = document.getElementById('imagePreview');
                preview.src = data.url;
                preview.style.display = 'block';
                
                console.log('Image uploaded: ' + data.filename);
                alert('Gambar berhasil diupload!');
            } else {
                alert('Error: ' + data.message);
                fileInput.value = '';
            }
        })
        .catch(error => {
            document.getElementById('uploadProgress').style.display = 'none';
            alert('Upload failed: ' + error);
            console.error('Upload error:', error);
            fileInput.value = '';
        });
    }
    
    // Ensure product_image is set when form is loaded
    document.addEventListener('DOMContentLoaded', function() {
        // Image filename persists in hidden input (loaded from PHP)
        // Even if page refreshes, hidden input value comes from PHP variable
    });
    </script>
</body>
</html>
