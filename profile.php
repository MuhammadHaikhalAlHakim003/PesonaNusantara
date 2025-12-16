<?php
require_once 'config.php';
require_once 'includes/functions.php';
require_once 'includes/User.php';

requireLogin();

$userModel = new User();
$error = '';
$success = '';

// Handle profile update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_profile'])) {
        $name = sanitize($_POST['name']);
        $email = sanitize($_POST['email']);
        
        if (empty($name) || empty($email)) {
            $error = 'Nama dan email harus diisi';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Format email tidak valid';
        } else {
            $result = $userModel->updateProfile($_SESSION['user_id'], $name, $email);
            if ($result) {
                $_SESSION['name'] = $name;
                $_SESSION['email'] = $email;
                $success = 'Profile berhasil diupdate!';
            } else {
                $error = 'Gagal update profile';
            }
        }
    } elseif (isset($_POST['change_password'])) {
        $currentPassword = $_POST['current_password'];
        $newPassword = $_POST['new_password'];
        $confirmPassword = $_POST['confirm_password'];
        
        if (empty($currentPassword) || empty($newPassword) || empty($confirmPassword)) {
            $error = 'Semua field password harus diisi';
        } elseif ($newPassword !== $confirmPassword) {
            $error = 'Password baru dan konfirmasi tidak cocok';
        } elseif (strlen($newPassword) < 6) {
            $error = 'Password minimal 6 karakter';
        } else {
            $result = $userModel->updatePassword($_SESSION['user_id'], $currentPassword, $newPassword);
            if ($result) {
                $success = 'Password berhasil diubah!';
            } else {
                $error = 'Password lama tidak sesuai';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil - Pesona Nusantara</title>
    <link rel="stylesheet" href="assets/css/style.css?v=<?php echo time(); ?>">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <section class="page-header">
        <div class="container">
            <h1>Profile Saya</h1>
            <p>Kelola informasi profile Anda</p>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="profile-container">
                <?php if ($error): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php endif; ?>
                
                <?php if ($success): ?>
                    <div class="alert alert-success"><?php echo $success; ?></div>
                <?php endif; ?>

                <div class="profile-card">
                    <h2>Update Profile</h2>
                    <form method="POST" action="">
                        <div class="form-group">
                            <label for="name">Nama Lengkap</label>
                            <input type="text" id="name" name="name" class="form-control" 
                                   value="<?php echo htmlspecialchars($_SESSION['name']); ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="email">Email</label>
                            <input type="email" id="email" name="email" class="form-control" 
                                   value="<?php echo htmlspecialchars($_SESSION['email']); ?>" required>
                        </div>

                        <button type="submit" name="update_profile" class="btn btn-primary">
                            Update Profile
                        </button>
                    </form>
                </div>

                <div class="profile-card">
                    <h2>Ubah Password</h2>
                    <form method="POST" action="">
                        <div class="form-group">
                            <label for="current_password">Password Lama</label>
                            <input type="password" id="current_password" name="current_password" 
                                   class="form-control" required>
                        </div>

                        <div class="form-group">
                            <label for="new_password">Password Baru</label>
                            <input type="password" id="new_password" name="new_password" 
                                   class="form-control" required>
                        </div>

                        <div class="form-group">
                            <label for="confirm_password">Konfirmasi Password Baru</label>
                            <input type="password" id="confirm_password" name="confirm_password" 
                                   class="form-control" required>
                        </div>

                        <button type="submit" name="change_password" class="btn btn-primary">
                            Ubah Password
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>

    <script src="assets/js/main.js"></script>
</body>
</html>
