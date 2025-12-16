<?php
// AJAX Handler untuk operasi kontak
require_once '../config.php';
require_once '../includes/Database.php';
require_once '../includes/functions.php';
require_once '../includes/Contact.php';

header('Content-Type: application/json');

$action = $_GET['action'] ?? $_POST['action'] ?? '';
$contactModel = new Contact();

switch ($action) {
    case 'submit':
        submitContact();
        break;
    
    case 'get':
        getContacts();
        break;
    
    case 'delete':
        deleteContact();
        break;
    
    case 'mark_read':
        markAsRead();
        break;
    
    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
}

function submitContact() {
    global $contactModel;
    
    $name = sanitize($_POST['name'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $message = sanitize($_POST['message'] ?? '');
    
    // Validation
    $errors = [];
    
    if (empty($name)) {
        $errors[] = 'Nama harus diisi';
    }
    
    if (empty($email)) {
        $errors[] = 'Email harus diisi';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Format email tidak valid';
    }
    
    if (empty($message)) {
        $errors[] = 'Pesan harus diisi';
    }
    
    if (!empty($errors)) {
        echo json_encode(['success' => false, 'errors' => $errors]);
        return;
    }
    
    $result = $contactModel->save($name, $email, $message);
    echo json_encode($result);
}

function getContacts() {
    // Require admin access
    requireAdmin();
    
    global $contactModel;
    
    $contacts = $contactModel->getAll();
    
    $formattedContacts = array_map(function($contact) {
        return [
            'id' => $contact['id'],
            'name' => htmlspecialchars($contact['name']),
            'email' => htmlspecialchars($contact['email']),
            'message' => htmlspecialchars($contact['message']),
            'is_read' => $contact['is_read'],
            'created_at' => formatDate($contact['created_at'])
        ];
    }, $contacts);
    
    echo json_encode([
        'success' => true,
        'contacts' => $formattedContacts
    ]);
}

function deleteContact() {
    // Require admin access
    requireAdmin();
    
    global $contactModel;
    
    $contactId = (int)($_POST['contact_id'] ?? 0);
    
    if ($contactId <= 0) {
        echo json_encode(['success' => false, 'message' => 'Invalid contact ID']);
        return;
    }
    
    $result = $contactModel->delete($contactId);
    echo json_encode($result);
}

function markAsRead() {
    // Require admin access
    requireAdmin();
    
    global $contactModel;
    
    $contactId = (int)($_POST['contact_id'] ?? 0);
    
    if ($contactId <= 0) {
        echo json_encode(['success' => false, 'message' => 'Invalid contact ID']);
        return;
    }
    
    $result = $contactModel->markAsRead($contactId);
    echo json_encode($result);
}
