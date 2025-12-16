<?php
// Contact Model Class - untuk fitur formulir kontak

class Contact {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    // Save contact message
    public function save($name, $email, $message) {
        try {
            $stmt = $this->db->prepare("
                INSERT INTO contacts (name, email, message, created_at) 
                VALUES (?, ?, ?, NOW())
            ");
            $stmt->execute([$name, $email, $message]);
            return ['success' => true, 'message' => 'Pesan Anda berhasil dikirim'];
        } catch(PDOException $e) {
            return ['success' => false, 'message' => 'Database error: ' . $e->getMessage()];
        }
    }

    // Get all contact messages
    public function getAll() {
        $stmt = $this->db->query("SELECT * FROM contacts ORDER BY created_at DESC");
        return $stmt->fetchAll();
    }

    // Get contact by ID
    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM contacts WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    // Delete contact message
    public function delete($id) {
        try {
            $stmt = $this->db->prepare("DELETE FROM contacts WHERE id = ?");
            $stmt->execute([$id]);
            return ['success' => true, 'message' => 'Pesan berhasil dihapus'];
        } catch(PDOException $e) {
            return ['success' => false, 'message' => 'Database error: ' . $e->getMessage()];
        }
    }

    // Mark as read
    public function markAsRead($id) {
        try {
            $stmt = $this->db->prepare("UPDATE contacts SET is_read = 1 WHERE id = ?");
            $stmt->execute([$id]);
            return ['success' => true];
        } catch(PDOException $e) {
            return ['success' => false, 'message' => 'Database error: ' . $e->getMessage()];
        }
    }
}
