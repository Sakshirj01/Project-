<?php
require_once 'includes/config.php';

// If admin is already logged in, redirect to dashboard
if (isAdminLoggedIn()) {
    header('Location: admin/dashboard.php');
    exit();
}

// Handle login form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = cleanInput($_POST['email']);
    $password = $_POST['password'];
    
    // Prepare statement to prevent SQL injection
    $stmt = $conn->prepare("SELECT id, name, email, password FROM admins WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows == 1) {
        $admin = $result->fetch_assoc();
        
        // Verify password (using password_verify for hashed passwords)
        if (password_verify($password, $admin['password'])) {
            // Set session variables
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_name'] = $admin['name'];
            $_SESSION['admin_email'] = $admin['email'];
            
            setSuccessMessage('Login successful! Welcome to Library Management System.');
            header('Location: admin/dashboard.php');
            exit();
        } else {
            setErrorMessage('Invalid email or password.');
        }
    } else {
        setErrorMessage('Invalid email or password.');
    }
    
    $stmt->close();
}

$page_title = 'Admin Login - Library Management System';
include 'includes/header.php';
?>

<div class="card shadow-lg">
    <div class="card-body p-5">
        <div class="text-center mb-4">
            <i class="bi bi-book text-primary" style="font-size: 3rem;"></i>
            <h3 class="mt-3">Library Management System</h3>
            <p class="text-muted">Admin Login Portal</p>
        </div>
        
        <form method="POST" action="">
            <div class="mb-3">
                <label for="email" class="form-label">
                    <i class="bi bi-envelope"></i> Email Address
                </label>
                <input type="email" class="form-control" id="email" name="email" 
                       value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>"
                       required>
            </div>
            
            <div class="mb-3">
                <label for="password" class="form-label">
                    <i class="bi bi-lock"></i> Password
                </label>
                <input type="password" class="form-control" id="password" name="password" required>
            </div>
            
            <div class="d-grid">
                <button type="submit" class="btn btn-primary btn-lg">
                    <i class="bi bi-box-arrow-in-right"></i> Login
                </button>
            </div>
        </form>
        
        <div class="text-center mt-4">
            <small class="text-muted">
                Default Login: admin@library.com / admin123
            </small>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
