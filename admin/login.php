<?php
/**
 * ADMIN LOGIN PAGE
 * Secure authentication with password_hash/password_verify
 */
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

// Redirect if already logged in
if (isLoggedIn()) {
    redirect(BASE_URL . '/admin/dashboard.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitize($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($password)) {
        $error = 'Please enter both username and password.';
    } else {
        // Prepared statement to prevent SQL injection
        $stmt = $conn->prepare("SELECT id, username, email, password, full_name FROM admins WHERE username = ? OR email = ?");
        $stmt->bind_param("ss", $username, $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $admin = $result->fetch_assoc();
            
            // Verify password using password_verify
            if (password_verify($password, $admin['password'])) {
                // Set session variables
                $_SESSION['admin_id'] = $admin['id'];
                $_SESSION['admin_name'] = $admin['full_name'];
                $_SESSION['admin_username'] = $admin['username'];
                
                redirect(BASE_URL . '/admin/dashboard.php');
            } else {
                $error = 'Invalid username or password.';
            }
        } else {
            $error = 'Invalid username or password.';
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | Jahanzaib Mobile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="<?php echo BASE_URL; ?>/assets/css/style.css" rel="stylesheet">
</head>
<body>
    <div class="login-container">
        <div class="login-card">
            <div class="text-center mb-4">
                <div style="width:52px;height:52px;background:linear-gradient(135deg, var(--primary) 0%, #3B8BFF 100%);border-radius:var(--radius-md);display:inline-flex;align-items:center;justify-content:center;margin-bottom:1rem;box-shadow:0 4px 12px rgba(0,102,255,0.25);">
                    <i class="bi bi-phone-fill" style="color:white;font-size:1.3rem;"></i>
                </div>
                <h4 style="font-family:var(--font-display);font-weight:700;color:var(--text-primary);margin-bottom:0.25rem;">Admin Panel</h4>
                <p style="color:var(--text-muted);font-size:0.875rem;margin-bottom:0;">Sign in to manage Jahanzaib Mobile</p>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle me-2"></i><?php echo $error; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="mb-3">
                    <label for="username" class="form-label">Username or Email</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-person"></i></span>
                        <input type="text" class="form-control" id="username" name="username" placeholder="Enter username or email" value="<?php echo htmlspecialchars($username ?? ''); ?>" required autofocus>
                    </div>
                </div>

                <div class="mb-4">
                    <label for="adminPassword" class="form-label">Password</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-lock"></i></span>
                        <input type="password" class="form-control" id="adminPassword" name="password" placeholder="Enter password" required>
                        <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" style="width:100%;background:var(--primary);color:white;border:none;padding:0.75rem;border-radius:var(--radius-sm);font-weight:600;font-size:0.95rem;cursor:pointer;transition:all var(--transition-fast);font-family:var(--font-body);margin-bottom:0.75rem;">
                    <i class="bi bi-box-arrow-in-right me-2"></i> Sign In
                </button>

                <div class="text-center">
                    <a href="<?php echo BASE_URL; ?>/index.php" class="text-muted text-decoration-none small">
                        <i class="bi bi-arrow-left me-1"></i> Back to Website
                    </a>
                </div>
            </form>

            <hr style="border-color:var(--border-light);margin:1.5rem 0;">
            
            <div style="text-align:center;background:var(--surface-dim);border-radius:var(--radius-sm);padding:0.75rem;">
                <p style="color:var(--text-muted);font-size:0.75rem;margin-bottom:0.25rem;">Demo Credentials (Local Development)</p>
                <code style="font-size:0.8rem;color:var(--primary);background:transparent;font-weight:600;">admin / Admin@123</code>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="<?php echo BASE_URL; ?>/assets/js/main.js"></script>
</body>
</html>
