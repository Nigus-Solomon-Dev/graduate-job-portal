<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

// Redirect if already logged in
if (isLoggedIn()) {
    $role = $_SESSION['role'];
    header("Location: ../{$role}/dashboard.php");
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize($_POST['email']);
    $password = $_POST['password'];
    
    if (empty($email) || empty($password)) {
        $error = 'Please fill in all fields';
    } elseif (!isValidEmail($email)) {
        $error = 'Please enter a valid email address';
    } else {
        try {
            $conn = getConnection();
            $stmt = $conn->prepare("SELECT id, name, email, password, role FROM users WHERE email = ?");
            $stmt->execute([$email]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($user && verifyPassword($password, $user['password'])) {
                // Set session variables
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['name'] = $user['name'];
                $_SESSION['email'] = $user['email'];
                $_SESSION['role'] = $user['role'];
                
                // Redirect based on role
                header("Location: ../{$user['role']}/dashboard.php");
                exit();
            } else {
                $error = 'Invalid email or password';
            }
        } catch (Exception $e) {
            $error = 'Login failed. Please try again.';
        }
    }
}

$pageTitle = 'Login - Job Portal';
$cssPath = '../css/style.css';
$jsPath = '../js/script.js';
$homePath = '../index.php';
?>

<?php include '../includes/header.php'; ?>

<div class="form-container">
    <div class="card">
        <h2 style="text-align: center; margin-bottom: 30px;">Login to Your Account</h2>
        
        <?php if ($error): ?>
            <div class="message error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <form id="loginForm" method="POST" action="">
            <div class="form-group">
                <label for="email">Email Address:</label>
                <input type="email" id="email" name="email" required 
                       value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
            </div>
            
            <div class="form-group">
                <label for="password">Password:</label>
                <input type="password" id="password" name="password" required>
            </div>
            
            <div class="form-group">
                <button type="submit" class="btn" style="width: 100%;">Login</button>
            </div>
        </form>
        
        <div style="text-align: center; margin-top: 20px;">
            <p>Don't have an account? 
                <a href="register.php" style="color: #3498db;">Register here</a>
            </p>
        </div>
        
        <!-- Demo Accounts -->
        <div style="margin-top: 30px; padding: 20px; background-color: #f8f9fa; border-radius: 4px;">
            <h4 style="margin-bottom: 15px; color: #2c3e50;">Demo Accounts (Password: password)</h4>
            <div style="display: grid; gap: 10px;">
                <div>
                    <strong>Admin:</strong> admin@jobportal.com
                </div>
                <div>
                    <strong>Employer:</strong> hr@techcorp.com
                </div>
                <div>
                    <strong>Graduate:</strong> john@example.com
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>