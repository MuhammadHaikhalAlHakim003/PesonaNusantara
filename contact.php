<?php
require_once 'config.php';
require_once 'includes/Database.php';
require_once 'includes/functions.php';
require_once 'includes/Contact.php';

$contactModel = new Contact();
$successMessage = '';
$errorMessage = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Verify CSRF token
    if (!isset($_POST['csrf_token']) || !verifyCSRFToken($_POST['csrf_token'])) {
        $errorMessage = 'Invalid CSRF token';
    } else {
        $name = sanitize($_POST['name'] ?? '');
        $email = sanitize($_POST['email'] ?? '');
        $message = sanitize($_POST['message'] ?? '');
        
        // Server-side validation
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
        
        if (empty($errors)) {
            $result = $contactModel->save($name, $email, $message);
            
            if ($result['success']) {
                $successMessage = $result['message'];
                // Clear form
                $_POST = [];
            } else {
                $errorMessage = $result['message'];
            }
        } else {
            $errorMessage = implode('<br>', $errors);
        }
    }
}

$csrfToken = generateCSRFToken();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kontak - Pesona Nusantara</title>
    <link rel="stylesheet" href="assets/css/style.css?v=<?php echo time(); ?>">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <!-- Page Header -->
    <section class="page-header">
        <div class="container">
            <h1>Hubungi Kami</h1>
            <p>Kirimkan pesan atau pertanyaan Anda</p>
        </div>
    </section>

    <!-- Contact Form -->
    <section class="section">
        <div class="container">
            <div class="contact-wrapper">
                <div class="contact-form-container">
                    <h2>Formulir Kontak</h2>
                    
                    <!-- Alert Messages -->
                    <div id="alertMessage" style="display: none;"></div>
                    
                    <?php if ($successMessage): ?>
                        <div class="alert alert-success"><?php echo $successMessage; ?></div>
                    <?php endif; ?>
                    
                    <?php if ($errorMessage): ?>
                        <div class="alert alert-error"><?php echo $errorMessage; ?></div>
                    <?php endif; ?>

                    <form id="contactForm" method="POST" action="" novalidate>
                        <input type="hidden" name="csrf_token" value="<?php echo $csrfToken; ?>">
                        
                        <div class="form-group">
                            <label for="name">Nama *</label>
                            <input 
                                type="text" 
                                id="name" 
                                name="name" 
                                class="form-control" 
                                value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>"
                                required
                            >
                            <span class="error-message" id="nameError"></span>
                        </div>

                        <div class="form-group">
                            <label for="email">Email *</label>
                            <input 
                                type="email" 
                                id="email" 
                                name="email" 
                                class="form-control"
                                value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"
                                required
                            >
                            <span class="error-message" id="emailError"></span>
                        </div>

                        <div class="form-group">
                            <label for="message">Pesan *</label>
                            <textarea 
                                id="message" 
                                name="message" 
                                class="form-control" 
                                rows="5" 
                                required
                            ><?php echo htmlspecialchars($_POST['message'] ?? ''); ?></textarea>
                            <span class="error-message" id="messageError"></span>
                        </div>

                        <button type="submit" class="btn btn-primary" id="submitBtn">
                            <span id="submitText">Kirim Pesan</span>
                            <span id="submitLoading" style="display: none;">Mengirim...</span>
                        </button>
                    </form>
                </div>

                <div class="contact-info">
                    <h2>Informasi Kontak</h2>
                    <div class="info-item">
                        <h3> Alamat</h3>
                        <p>Jl. Budaya Nusantara No. 123<br>Jakarta, Indonesia</p>
                    </div>
                    <div class="info-item">
                        <h3> Email</h3>
                        <p>info@pesonanusantara.com</p>
                    </div>
                    <div class="info-item">
                        <h3> Telepon</h3>
                        <p>+62 812-3456-7890</p>
                    </div>
                    <div class="info-item">
                        <h3> Jam Operasional</h3>
                        <p>Senin - Jumat: 09.00 - 17.00<br>Sabtu: 09.00 - 15.00</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>

    <script src="assets/js/main.js"></script>
    <script src="assets/js/contact-validation.js"></script>
</body>
</html>
