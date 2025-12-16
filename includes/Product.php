<?php
// Product Model Class

class Product {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    // Get all products with category
    public function getAll() {
        $stmt = $this->db->query("
            SELECT p.*, c.name as category_name 
            FROM products p 
            LEFT JOIN categories c ON p.category_id = c.id 
            ORDER BY p.created_at DESC
        ");
        return $stmt->fetchAll();
    }

    // Get product by ID
    public function getById($id) {
        $stmt = $this->db->prepare("
            SELECT p.*, c.name as category_name 
            FROM products p 
            LEFT JOIN categories c ON p.category_id = c.id 
            WHERE p.id = ?
        ");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    // Get products by category
    public function getByCategory($categoryId) {
        $stmt = $this->db->prepare("
            SELECT p.*, c.name as category_name 
            FROM products p 
            LEFT JOIN categories c ON p.category_id = c.id 
            WHERE p.category_id = ?
            ORDER BY p.created_at DESC
        ");
        $stmt->execute([$categoryId]);
        return $stmt->fetchAll();
    }

    // Search products
    public function search($keyword) {
        $stmt = $this->db->prepare("
            SELECT p.*, c.name as category_name 
            FROM products p 
            LEFT JOIN categories c ON p.category_id = c.id 
            WHERE p.name LIKE ? OR p.description LIKE ?
            ORDER BY p.created_at DESC
        ");
        $searchTerm = "%{$keyword}%";
        $stmt->execute([$searchTerm, $searchTerm]);
        return $stmt->fetchAll();
    }

    // Create new product
    public function create($categoryId, $name, $description, $stock, $price, $image) {
        try {
            $stmt = $this->db->prepare("
                INSERT INTO products (category_id, name, description, stock, price, image, created_at, updated_at) 
                VALUES (?, ?, ?, ?, ?, ?, NOW(), NOW())
            ");
            $stmt->execute([$categoryId, $name, $description, $stock, $price, $image]);
            return ['success' => true, 'message' => 'Produk berhasil ditambahkan'];
        } catch(PDOException $e) {
            return ['success' => false, 'message' => 'Database error: ' . $e->getMessage()];
        }
    }

    // Update product
    public function update($id, $categoryId, $name, $description, $stock, $price, $image = null) {
        try {
            if ($image) {
                $stmt = $this->db->prepare("
                    UPDATE products 
                    SET category_id = ?, name = ?, description = ?, stock = ?, price = ?, image = ?, updated_at = NOW() 
                    WHERE id = ?
                ");
                $stmt->execute([$categoryId, $name, $description, $stock, $price, $image, $id]);
            } else {
                $stmt = $this->db->prepare("
                    UPDATE products 
                    SET category_id = ?, name = ?, description = ?, stock = ?, price = ?, updated_at = NOW() 
                    WHERE id = ?
                ");
                $stmt->execute([$categoryId, $name, $description, $stock, $price, $id]);
            }
            return ['success' => true, 'message' => 'Produk berhasil diupdate'];
        } catch(PDOException $e) {
            return ['success' => false, 'message' => 'Database error: ' . $e->getMessage()];
        }
    }

    // Delete product
    public function delete($id) {
        try {
            // Get product to delete image
            $product = $this->getById($id);
            if ($product && $product['image']) {
                deleteFile($product['image']);
            }

            $stmt = $this->db->prepare("DELETE FROM products WHERE id = ?");
            $stmt->execute([$id]);
            return ['success' => true, 'message' => 'Produk berhasil dihapus'];
        } catch(PDOException $e) {
            return ['success' => false, 'message' => 'Database error: ' . $e->getMessage()];
        }
    }

    // Update stock
    public function updateStock($id, $quantity) {
        try {
            $stmt = $this->db->prepare("UPDATE products SET stock = stock - ? WHERE id = ?");
            $stmt->execute([$quantity, $id]);
            return ['success' => true];
        } catch(PDOException $e) {
            return ['success' => false, 'message' => 'Database error: ' . $e->getMessage()];
        }
    }
}
