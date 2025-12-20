<?php
require_once '../config.php';
require_once '../includes/functions.php';
require_once '../includes/Database.php';
require_once '../includes/Contact.php';

requireAdmin();

$contactModel = new Contact();
$error = '';
$success = '';

// Handle actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['mark_read'])) {
        $id = (int)$_POST['contact_id'];
        $result = $contactModel->markAsRead($id);
        if ($result) {
            $success = 'Pesan ditandai sebagai sudah dibaca';
        }
    } elseif (isset($_POST['delete_contact'])) {
        $id = (int)$_POST['contact_id'];
        $result = $contactModel->delete($id);
        if ($result) {
            $success = 'Pesan berhasil dihapus';
        } else {
            $error = 'Gagal menghapus pesan';
        }
    }
}

$contacts = $contactModel->getAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesan Kontak - Admin Pesona Nusantara</title>
    <link rel="stylesheet" href="../assets/css/style.css?v=<?php echo time(); ?>">
</head>
<body>
    <div class="admin-layout">
        <?php include '../includes/admin-sidebar.php'; ?>

        <main class="admin-content">
            <div class="admin-header">
                <h1>Pesan Kontak</h1>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>

            <div class="card">
                <div class="card-header">
                    <h2>Daftar Pesan</h2>
                </div>
                <div class="card-body">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Status</th>
                                <th>Nama</th>
                                <th>Email</th>
                                <th>Pesan</th>
                                <th>Tanggal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($contacts)): ?>
                                <tr>
                                    <td colspan="6" style="text-align: center;">Belum ada pesan</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($contacts as $contact): ?>
                                    <tr style="<?php echo !$contact['is_read'] ? 'font-weight: bold; background-color: #f0f9ff;' : ''; ?>">
                                        <td>
                                            <?php if ($contact['is_read']): ?>
                                                <span class="badge badge-secondary">Dibaca</span>
                                            <?php else: ?>
                                                <span class="badge badge-primary">Baru</span>
                                            <?php endif; ?>
                                        </td>
                                        <td><?php echo htmlspecialchars($contact['name']); ?></td>
                                        <td><?php echo htmlspecialchars($contact['email']); ?></td>
                                        <td style="max-width: 300px; overflow: hidden; text-overflow: ellipsis;">
                                            <?php echo htmlspecialchars(substr($contact['message'], 0, 100)); ?>
                                            <?php if (strlen($contact['message']) > 100) echo '...'; ?>
                                        </td>
                                        <td><?php echo formatDate($contact['created_at']); ?></td>
                                        <td>
                                            <?php if (!$contact['is_read']): ?>
                                                <form method="POST" action="" style="display: inline;">
                                                    <input type="hidden" name="contact_id" value="<?php echo $contact['id']; ?>">
                                                    <button type="submit" name="mark_read" class="btn btn-info btn-sm">
                                                        Tandai Dibaca
                                                    </button>
                                                </form>
                                            <?php endif; ?>
                                            <button class="btn btn-primary btn-sm" 
                                                    onclick="viewMessage(<?php echo htmlspecialchars(json_encode($contact)); ?>)">
                                                Lihat
                                            </button>
                                            <form method="POST" action="" style="display: inline;" 
                                                  onsubmit="return confirm('Yakin ingin menghapus pesan ini?');">
                                                <input type="hidden" name="contact_id" value="<?php echo $contact['id']; ?>">
                                                <button type="submit" name="delete_contact" class="btn btn-danger btn-sm">
                                                    Hapus
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

    <!-- Modal View Message -->
    <div id="messageModal" class="modal" style="display:none;">
        <div class="modal-content">
            <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:20px;">
                <h2 style="margin:0;">Detail Pesan</h2>
                <span class="close" onclick="closeModal()" style="position:static;">&times;</span>
            </div>
            <div id="messageContent"></div>
        </div>
    </div>

    <script src="../assets/js/main.js"></script>
    <script>
        function viewMessage(contact) {
            const content = `
                <div class="message-detail">
                    <div class="form-group">
                        <label>Dari</label>
                        <div class="form-control" style="background: var(--white-color);">${contact.name}</div>
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <div class="form-control" style="background: var(--white-color);">${contact.email}</div>
                    </div>
                    <div class="form-group">
                        <label>Tanggal</label>
                        <div class="form-control" style="background: var(--white-color);">${contact.created_at}</div>
                    </div>
                    <div class="form-group">
                        <label>Pesan</label>
                        <div class="form-control" style="background: var(--white-color); white-space: pre-wrap;">${contact.message}</div>
                    </div>
                </div>
            `;
            document.getElementById('messageContent').innerHTML = content;
            // Use flex to center modal per global modal CSS
            document.getElementById('messageModal').style.display = 'flex';
        }

        function closeModal() {
            document.getElementById('messageModal').style.display = 'none';
        }

        // Close when clicking on overlay
        document.addEventListener('DOMContentLoaded', function() {
            const modal = document.getElementById('messageModal');
            modal.addEventListener('click', function(event) {
                if (event.target === modal) {
                    closeModal();
                }
            });
        });
    </script>
</body>
</html>
