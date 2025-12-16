<?php
// Order Model Class

class Order {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    // Create new order
    public function create($userId, $totalAmount, $status = 'pending') {
        try {
            $stmt = $this->db->prepare("
                INSERT INTO orders (user_id, total_amount, status, created_at, updated_at) 
                VALUES (?, ?, ?, NOW(), NOW())
            ");
            $stmt->execute([$userId, $totalAmount, $status]);
            $orderId = $this->db->lastInsertId();
            return ['success' => true, 'order_id' => (int)$orderId];
        } catch(PDOException $e) {
            return ['success' => false, 'message' => 'Database error: ' . $e->getMessage(), 'order_id' => null];
        }
    }

    // Add order item
    public function addItem($orderId, $productId, $quantity, $price) {
        try {
            $stmt = $this->db->prepare("
                INSERT INTO order_items (order_id, product_id, quantity, price, created_at, updated_at) 
                VALUES (?, ?, ?, ?, NOW(), NOW())
            ");
            $stmt->execute([$orderId, $productId, $quantity, $price]);
            return ['success' => true];
        } catch(PDOException $e) {
            return ['success' => false, 'message' => 'Database error: ' . $e->getMessage()];
        }
    }

    // Get all orders
    public function getAll() {
        $stmt = $this->db->query("
            SELECT o.*, u.name as user_name, u.email as user_email 
            FROM orders o 
            LEFT JOIN users u ON o.user_id = u.id 
            ORDER BY o.created_at DESC
        ");
        return $stmt->fetchAll();
    }

    // Get order by ID
    public function getById($id) {
        $stmt = $this->db->prepare("
            SELECT o.*, u.name as user_name, u.email as user_email 
            FROM orders o 
            LEFT JOIN users u ON o.user_id = u.id 
            WHERE o.id = ?
        ");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    // Get order items
    public function getItems($orderId) {
        $stmt = $this->db->prepare("
            SELECT oi.*, p.name as product_name, p.image as product_image 
            FROM order_items oi 
            LEFT JOIN products p ON oi.product_id = p.id 
            WHERE oi.order_id = ?
        ");
        $stmt->execute([$orderId]);
        return $stmt->fetchAll();
    }

    // Get orders by user
    public function getByUser($userId) {
        $stmt = $this->db->prepare("
            SELECT * FROM orders 
            WHERE user_id = ? 
            ORDER BY created_at DESC
        ");
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    // Update order status
    public function updateStatus($id, $status) {
        try {
            $stmt = $this->db->prepare("UPDATE orders SET status = ?, updated_at = NOW() WHERE id = ?");
            $stmt->execute([$status, $id]);
            return ['success' => true, 'message' => 'Status pesanan berhasil diupdate'];
        } catch(PDOException $e) {
            return ['success' => false, 'message' => 'Database error: ' . $e->getMessage()];
        }
    }

    // Get order statistics
    public function getStatistics() {
        $stats = [];
        
        // Total orders
        $stmt = $this->db->query("SELECT COUNT(*) as total FROM orders");
        $stats['total_orders'] = $stmt->fetch()['total'];
        
        // Total revenue
        $stmt = $this->db->query("SELECT SUM(total_amount) as total FROM orders WHERE status = 'completed'");
        $stats['total_revenue'] = $stmt->fetch()['total'] ?? 0;
        
        // Pending orders
        $stmt = $this->db->query("SELECT COUNT(*) as total FROM orders WHERE status = 'pending'");
        $stats['pending_orders'] = $stmt->fetch()['total'];
        
        return $stats;
    }
}
