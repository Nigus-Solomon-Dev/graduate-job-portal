<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

requireRole('employer');

$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = sanitize($_POST['title']);
    $location = sanitize($_POST['location']);
    $description = sanitize($_POST['description']);
    
    if (empty($title) || empty($location) || empty($description)) {
        $message = 'Please fill in all fields.';
        $messageType = 'error';
    } else {
        try {
            $conn = getConnection();
            $stmt = $conn->prepare("INSERT INTO jobs (employer_id, title, location, description) VALUES (?, ?, ?, ?)");
            $stmt->execute([$_SESSION['user_id'], $title, $location, $description]);
            
            $message = 'Job posted successfully!';
            $messageType = 'success';
            
            // Clear form
            $_POST = [];
        } catch (Exception $e) {
            $message = 'Error posting job. Please try again.';
            $messageType = 'error';
        }
    }
}

$pageTitle = 'Post Job - Employer';
$cssPath = '../css/style.css';
$jsPath = '../js/script.js';
?>

<?php include '../includes/header.php'; ?>

<div class="card">
    <h1>Post a New Job</h1>
    <p style="color: #7f8c8d; margin-bottom: 30px;">
        Create a job posting to attract talented fresh graduates.
    </p>
    
    <?php if ($message): ?>
        <div class="message <?php echo $messageType; ?>"><?php echo $message; ?></div>
    <?php endif; ?>
    
    <form id="jobForm" method="POST" action="">
        <div class="form-group">
            <label for="title">Job Title:</label>
            <input type="text" id="title" name="title" required 
                   placeholder="e.g., Junior Web Developer"
                   value="<?php echo isset($_POST['title']) ? htmlspecialchars($_POST['title']) : ''; ?>">
        </div>
        
        <div class="form-group">
            <label for="location">Location:</label>
            <input type="text" id="location" name="location" required 
                   placeholder="e.g., New York, NY"
                   value="<?php echo isset($_POST['location']) ? htmlspecialchars($_POST['location']) : ''; ?>">
        </div>
        
        <div class="form-group">
            <label for="description">Job Description:</label>
            <textarea id="description" name="description" required rows="8" 
                      placeholder="Describe the job responsibilities, requirements, and qualifications..."><?php echo isset($_POST['description']) ? htmlspecialchars($_POST['description']) : ''; ?></textarea>
        </div>
        
        <div class="form-group">
            <button type="submit" class="btn btn-success">Post Job</button>
            <a href="dashboard.php" class="btn" style="background-color: #95a5a6; margin-left: 10px;">Cancel</a>
        </div>
    </form>
</div>

<?php include '../includes/footer.php'; ?>