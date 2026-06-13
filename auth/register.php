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
$success = '';
$selectedRole = isset($_GET['role']) ? $_GET['role'] : 'graduate';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name']);
    $email = sanitize($_POST['email']);
    $password = $_POST['password'];
    $confirmPassword = $_POST['confirm_password'];
    $role = sanitize($_POST['role']);
    $companyName = isset($_POST['company_name']) ? sanitize($_POST['company_name']) : null;
    $skills = isset($_POST['skills']) ? sanitize($_POST['skills']) : null;
    
    // Validation
    if (empty($name) || empty($email) || empty($password) || empty($role)) {
        $error = 'Please fill in all required fields';
    } elseif (!isValidEmail($email)) {
        $error = 'Please enter a valid email address';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters long';
    } elseif ($password !== $confirmPassword) {
        $error = 'Passwords do not match';
    } elseif (!in_array($role, ['graduate', 'employer'])) {
        $error = 'Invalid role selected';
    } elseif ($role === 'employer' && empty($companyName)) {
        $error = 'Company name is required for employers';
    } else {
        try {
            $conn = getConnection();
            
            // Check if email already exists
            $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
            $stmt->execute([$email]);
            if ($stmt->fetch()) {
                $error = 'Email address already registered';
            } else {
                // Insert new user
                $hashedPassword = hashPassword($password);
                $stmt = $conn->prepare("
                    INSERT INTO users (name, email, password, role, company_name, skills) 
                    VALUES (?, ?, ?, ?, ?, ?)
                ");
                $stmt->execute([$name, $email, $hashedPassword, $role, $companyName, $skills]);
                
                $success = 'Registration successful! You can now login.';
            }
        } catch (Exception $e) {
            $error = 'Registration failed. Please try again.';
        }
    }
}

$pageTitle = 'Register - Job Portal';
$cssPath = '../css/style.css';
$jsPath = '../js/script.js';
$homePath = '../index.php';
?>

<?php include '../includes/header.php'; ?>

<div class="form-container">
    <div class="card">
        <h2 style="text-align: center; margin-bottom: 30px;">Create Your Account</h2>
        
        <?php if ($error): ?>
            <div class="message error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="message success">
                <?php echo $success; ?>
                <div style="margin-top: 10px;">
                    <a href="login.php" class="btn">Login Now</a>
                </div>
            </div>
        <?php else: ?>
            <form id="registerForm" method="POST" action="">
                <div class="form-group">
                    <label for="name">Full Name:</label>
                    <input type="text" id="name" name="name" required 
                           value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>">
                </div>
                
                <div class="form-group">
                    <label for="email">Email Address:</label>
                    <input type="email" id="email" name="email" required 
                           value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                </div>
                
                <div class="form-group">
                    <label for="role">I am a:</label>
                    <select id="role" name="role" required onchange="toggleRoleFields()">
                        <option value="graduate" <?php echo $selectedRole === 'graduate' ? 'selected' : ''; ?>>
                            Fresh Graduate
                        </option>
                        <option value="employer" <?php echo $selectedRole === 'employer' ? 'selected' : ''; ?>>
                            Employer
                        </option>
                    </select>
                </div>
                
                <!-- Employer specific field -->
                <div class="form-group" id="companyField" style="display: none;">
                    <label for="company_name">Company Name:</label>
                    <input type="text" id="company_name" name="company_name" 
                           value="<?php echo isset($_POST['company_name']) ? htmlspecialchars($_POST['company_name']) : ''; ?>">
                </div>
                
                <!-- Graduate specific field -->
                <div class="form-group" id="skillsField">
                    <label for="skills">Skills (Optional):</label>
                    <textarea id="skills" name="skills" placeholder="e.g., PHP, JavaScript, MySQL"><?php echo isset($_POST['skills']) ? htmlspecialchars($_POST['skills']) : ''; ?></textarea>
                </div>
                
                <div class="form-group">
                    <label for="password">Password:</label>
                    <input type="password" id="password" name="password" required>
                    <small style="color: #7f8c8d;">Minimum 6 characters</small>
                </div>
                
                <div class="form-group">
                    <label for="confirm_password">Confirm Password:</label>
                    <input type="password" id="confirm_password" name="confirm_password" required>
                </div>
                
                <div class="form-group">
                    <button type="submit" class="btn" style="width: 100%;">Register</button>
                </div>
            </form>
        <?php endif; ?>
        
        <div style="text-align: center; margin-top: 20px;">
            <p>Already have an account? 
                <a href="login.php" style="color: #3498db;">Login here</a>
            </p>
        </div>
    </div>
</div>

<script>
function toggleRoleFields() {
    const role = document.getElementById('role').value;
    const companyField = document.getElementById('companyField');
    const skillsField = document.getElementById('skillsField');
    const companyInput = document.getElementById('company_name');
    
    if (role === 'employer') {
        companyField.style.display = 'block';
        skillsField.style.display = 'none';
        companyInput.required = true;
    } else {
        companyField.style.display = 'none';
        skillsField.style.display = 'block';
        companyInput.required = false;
    }
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    toggleRoleFields();
});
</script>

<?php include '../includes/footer.php'; ?>