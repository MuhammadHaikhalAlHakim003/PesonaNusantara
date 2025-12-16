<?php
require_once '../config.php';
require_once '../includes/functions.php';
require_once '../includes/Database.php';
require_once '../includes/Order.php';

requireAdmin();

$orderModel = new Order();
$error = '';
$success = '';

// Handle status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $orderId = (int)$_POST['order_id'];
    $status = sanitize($_POST['status']);
    
    $result = $orderModel->updateStatus($orderId, $status);
    if ($result) {
        $success = 'Status pesanan berhasil diupdate!';
    } else {
        $error = 'Gagal update status pesanan';
    }
}

$orders = $orderModel->getAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Pesanan - Admin Pesona Nusantara</title>
    <link rel="stylesheet" href="../assets/css/style.css?v=<?php echo time(); ?>">
</head>
<body>
    <div class="admin-layout">
        <?php include '../includes/admin-sidebar.php'; ?>

        <main class="admin-content">
            <div class="admin-header">
                <h1>Kelola Pesanan</h1>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>

            <div class="card">
                <div class="card-header">
                    <h2>Daftar Pesanan</h2>
                </div>
                <div class="card-body">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Customer</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Tanggal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($orders)): ?>
                                <tr>
                                    <td colspan="6" style="text-align: center;">Belum ada pesanan</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($orders as $order): ?>
                                    <tr>
                                        <td>#<?php echo $order['id']; ?></td>
                                        <td><?php echo htmlspecialchars($order['user_name']); ?></td>
                                        <td><?php echo formatPrice($order['total_amount']); ?></td>
                                        <td>
                                            <span class="badge badge-<?php 
                                                if ($order['status'] === 'completed') {
                                                    echo 'success';
                                                } elseif ($order['status'] === 'cancelled') {
                                                    echo 'danger';
                                                } elseif ($order['status'] === 'shipped') {
                                                    echo 'shipped';
                                                } elseif ($order['status'] === 'processing') {
                                                    echo 'processing';
                                                } else {
                                                    echo 'pending';
                                                }
                                            ?>">
                                                <?php echo ucfirst($order['status']); ?>
                                            </span>
                                        </td>
                                        <td><?php echo formatDate($order['created_at']); ?></td>
                                        <td>
                                            <button class="btn btn-info btn-sm" 
                                                    onclick="viewOrderDetails(<?php echo $order['id']; ?>)">
                                                Detail
                                            </button>
                                            <button class="btn btn-primary btn-sm" 
                                                    onclick="updateOrderStatus(<?php echo $order['id']; ?>, '<?php echo $order['status']; ?>')">
                                                Update Status
                                            </button>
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

    <!-- Modal Update Status -->
    <div id="statusModal" class="modal" style="display:none;">
        <div class="modal-content">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
                <h2 style="margin: 0;">Update Status Pesanan</h2>
                <span class="close" onclick="closeModal()" style="position: static; font-size: 24px; color: var(--gray-medium);">&times;</span>
            </div>
            <form method="POST" action="">
                <input type="hidden" id="modal_order_id" name="order_id">
                <div class="form-group">
                    <label for="status">STATUS BARU</label>
                    <select id="status" name="status" class="form-control" required>
                        <option value="">Pilih Status</option>
                        <option value="pending">Pending</option>
                        <option value="processing">Processing</option>
                        <option value="shipped">Shipped</option>
                        <option value="completed">Completed</option>
                        <option value="cancelled">Cancelled</option>
                    </select>
                </div>
                <div style="display: flex; gap: 10px;">
                    <button type="submit" name="update_status" class="btn btn-primary" style="flex: 1;">UPDATE STATUS</button>
                    <button type="button" class="btn btn-secondary" onclick="closeModal()" style="flex: 1;">BATAL</button>
                </div>
            </form>
        </div>
    </div>

    <script src="../assets/js/main.js"></script>
    <script>
        function updateOrderStatus(orderId, currentStatus) {
            document.getElementById('modal_order_id').value = orderId;
            document.getElementById('status').value = currentStatus;
            document.getElementById('statusModal').style.display = 'flex';
        }

        function closeModal() {
            document.getElementById('statusModal').style.display = 'none';
        }

        function viewOrderDetails(orderId) {
            window.location.href = 'order-detail.php?id=' + orderId;
        }

        // Close modal when clicking on overlay
        document.addEventListener('DOMContentLoaded', function() {
            const modal = document.getElementById('statusModal');
            modal.addEventListener('click', function(event) {
                if (event.target === modal) {
                    closeModal();
                }
            });
        });
    </script>
</body>
</html>
