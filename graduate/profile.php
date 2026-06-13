<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

requireRole('graduate');

$message = '';
$messageType = '';

// Get current user data
try {
    $conn = getConnection();
    $stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $message = 'Error loading profile data.';
    $messageType = 'error';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name']);
    $email = sanitize($_POST['email']);
    $skills = sanitize($_POST['skills']);
    
    if (empty($name) || empty($email)) {
        $message = 'Name and email are required.';
        $messageType = 'error';
    } elseif (!isValidEmail($email)) {
        $message = 'Please enter a valid email address.';
        $messageType = 'error';
    } else {
        try {
            // Check if email is already taken by another user
            $stmt = $conn->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
            $stmt->execute([$email, $_SESSION['user_id']]);
            if ($stmt->fetch()) {
                $message = 'Email address is already taken.';
                $messageType = 'error';
            } else {
                // Update user profile
                $stmt = $conn->prepare("UPDATE users SET name = ?, email = ?, skills = ? WHERE id = ?");
                $stmt->execute([$name, $email, $skills, $_SESSION['user_id']]);
                
                // Update session data
                $_SESSION['name'] = $name;
                $_SESSION['email'] = $email;
                
                $message = 'Profile updated successfully!';
                $messageType = 'success';
                
                // Refresh user data
                $user['name'] = $name;
                $user['email'] = $email;
                $user['skills'] = $skills;
            }
        } catch (Exception $e) {
            $message = 'Error updating profile. Please try again.';
            $messageType = 'error';
        }
    }
}

$pageTitle = 'My Profile - Graduate';
$cssPath = '../css/style.css';
$jsPath = '../js/script.js';
?>

<?php include '../includes/header.php'; ?>

<div class="card">
    <h1>My Profile</h1>
    <p style="color: #7f8c8d; margin-bottom: 30px;">
        Keep your profile updated to attract potential employers.
    </p>
    
    <?php if ($message): ?>
        <div class="message <?php echo $messageType; ?>"><?php echo $message; ?></div>
    <?php endif; ?>
    
    <form method="POST" action="">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 30px;">
            <div class="form-group">
                <label for="name">Full Name:</label>
                <input type="text" id="name" name="name" required 
                       value="<?php echo htmlspecialchars($user['name'] ?? ''); ?>">
            </div>
            
            <div class="form-group">
                <label for="email">Email Address:</label>
                <input type="email" id="email" name="email" required 
                       value="<?php echo htmlspecialchars($user['email'] ?? ''); ?>">
            </div>
        </div>
        
        <div class="form-group">
            <label for="skills">Skills:</label>
            <textarea id="skills" name="skills" rows="4" 
                      placeholder="e.g., PHP, JavaScript, MySQL, HTML, CSS, React, Node.js"><?php echo htmlspecialchars($user['skills'] ?? ''); ?></textarea>
            <small style="color: #7f8c8d;">List your technical skills, programming languages, and tools you're familiar with.</small>
        </div>
        
        <div class="form-group">
            <button type="submit" class="btn">Update Profile</button>
        </div>
    </form>
</div>

<?php include '../includes/footer.php'; ?>