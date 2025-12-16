<?php
require_once '../config.php';
require_once '../includes/Database.php';
require_once '../includes/functions.php';
require_once '../includes/Product.php';
require_once '../includes/Category.php';

requireAdmin();

if (!isset($_GET['id'])) {
    redirect('/admin/products.php');
}

$productModel = new Product();
$categoryModel = new Category();

$product = $productModel->getById($_GET['id']);

if (!$product) {
    redirect('/admin/products.php');
}

$categories = $categoryModel->getAll();
$errorMessage = '';

// New uploaded image stored in hidden input, not session
$newUploadedImage = $_POST['product_image'] ?? null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $categoryId = (int)$_POST['category_id'];
    $name = sanitize($_POST['name']);
    $description = sanitize($_POST['description']);
    $stock = (int)$_POST['stock'];
    $price = (int)$_POST['price'];
    $imageName = $newUploadedImage ? $newUploadedImage : $product['image'];
    
    // Validation
    $errors = [];
    
    if (empty($name)) $errors[] = 'Nama produk harus diisi';
    if (empty($description)) $errors[] = 'Deskripsi harus diisi';
    if ($stock < 0) $errors[] = 'Stok tidak valid';
    if ($price <= 0) $errors[] = 'Harga harus lebih dari 0';
    if ($categoryId <= 0) $errors[] = 'Kategori harus dipilih';
    
    if (empty($errors)) {
        $result = $productModel->update($product['id'], $categoryId, $name, $description, $stock, $price, $imageName);
        
        if ($result['success']) {
            // Delete old image jika ada image baru yang successful di-replace
            if ($imageName !== $product['image'] && $product['image']) {
                deleteFile($product['image']);
            }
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
    <title>Edit Produk - Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css?v=<?php echo time(); ?>">
</head>
<body>
    <div class="admin-layout">
        <?php include '../includes/admin-sidebar.php'; ?>
        
        <main class="admin-content">
            <div class="admin-header">
                <h1>Edit Produk</h1>
                <p>Update informasi produk</p>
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
                                            <?php echo $product['category_id'] == $category['id'] ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($category['name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="name">Nama Produk *</label>
                            <input type="text" name="name" id="name" class="form-control" 
                                   value="<?php echo htmlspecialchars($product['name']); ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="description">Deskripsi *</label>
                            <textarea name="description" id="description" class="form-control" rows="5" required><?php echo htmlspecialchars($product['description']); ?></textarea>
                        </div>

                        <div class="form-group">
                            <label for="price">Harga (Rp) *</label>
                            <input type="number" name="price" id="price" class="form-control" 
                                   value="<?php echo $product['price']; ?>" 
                                   min="0" step="1000" required>
                        </div>

                        <div class="form-group">
                            <label for="stock">Stok *</label>
                            <input type="number" name="stock" id="stock" class="form-control" 
                                   value="<?php echo $product['stock']; ?>" 
                                   min="0" required>
                        </div>

                        <div class="form-group">
                            <label for="image">Gambar Produk</label>
                            <!-- Hidden input to store new uploaded image -->
                            <input type="hidden" name="product_image" id="product_image" value="<?php echo htmlspecialchars($newUploadedImage ?? ''); ?>">
                            
                            <?php if ($newUploadedImage): ?>
                                <div style="margin-bottom: 10px; padding: 10px; background: #e3f2fd; border-radius: 8px; border-left: 4px solid var(--primary-color);">
                                    <p style="margin: 0 0 8px 0; color: var(--primary-color); font-weight: 600; font-size: 12px; text-transform: uppercase;">✓ Gambar Baru (Pending Simpan)</p>
                                    <img src="<?php echo UPLOAD_URL . htmlspecialchars($newUploadedImage); ?>" 
                                         alt="New Image" 
                                         style="max-width: 200px; border-radius: 6px; display: block; margin-bottom: 8px;">
                                    <small style="color: var(--gray-medium);">Upload gambar lain jika ingin mengganti</small>
                                </div>
                            <?php elseif ($product['image']): ?>
                                <div style="margin-bottom: 10px; padding: 10px; background: var(--light-bg); border-radius: 8px;">
                                    <p style="margin: 0 0 8px 0; color: var(--gray-medium); font-size: 12px; text-transform: uppercase;">Gambar Saat Ini</p>
                                    <img src="<?php echo UPLOAD_URL . htmlspecialchars($product['image']); ?>" 
                                         alt="Current Image" 
                                         style="max-width: 200px; border-radius: 6px; display: block;">
                                </div>
                            <?php endif; ?>
                            
                            <input type="file" name="image" id="image" class="form-control" 
                                   accept="image/*" onchange="uploadImage(this)">
                            <small>Upload gambar baru jika ingin mengganti. Format: JPG, PNG, GIF. Maksimal 2MB</small>
                            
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
                            <button type="submit" class="btn btn-primary">Update Produk</button>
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
    </script>
</body>
</html>