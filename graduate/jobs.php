<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

requireRole('graduate');

$message = '';
$messageType = '';

// Handle job application
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['apply'])) {
    $jobId = (int)$_POST['job_id'];
    
    // Check if CV file is uploaded
    if (!isset($_FILES['cv']) || $_FILES['cv']['error'] !== UPLOAD_ERR_OK) {
        $message = 'Please upload your CV (PDF only).';
        $messageType = 'error';
    } else {
        // Upload CV
        $uploadResult = uploadCV($_FILES['cv'], $_SESSION['user_id']);
        
        if ($uploadResult['success']) {
            try {
                $conn = getConnection();
                
                // Check if already applied
                $stmt = $conn->prepare("SELECT id FROM applications WHERE job_id = ? AND graduate_id = ?");
                $stmt->execute([$jobId, $_SESSION['user_id']]);
                
                if ($stmt->fetch()) {
                    $message = 'You have already applied for this job.';
                    $messageType = 'error';
                } else {
                    // Insert application
                    $stmt = $conn->prepare("INSERT INTO applications (job_id, graduate_id, cv_path) VALUES (?, ?, ?)");
                    $stmt->execute([$jobId, $_SESSION['user_id'], $uploadResult['path']]);
                    
                    $message = 'Application submitted successfully!';
                    $messageType = 'success';
                }
            } catch (Exception $e) {
                $message = 'Error submitting application. Please try again.';
                $messageType = 'error';
            }
        } else {
            $message = $uploadResult['message'];
            $messageType = 'error';
        }
    }
}

// Get all jobs with application status
try {
    $conn = getConnection();
    $stmt = $conn->prepare("
        SELECT j.*, u.company_name,
               CASE WHEN a.id IS NOT NULL THEN 1 ELSE 0 END as already_applied
        FROM jobs j
        JOIN users u ON j.employer_id = u.id
        LEFT JOIN applications a ON j.id = a.job_id AND a.graduate_id = ?
        ORDER BY j.created_at DESC
    ");
    $stmt->execute([$_SESSION['user_id']]);
    $jobs = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $jobs = [];
    $message = 'Error loading jobs.';
    $messageType = 'error';
}

$pageTitle = 'Browse Jobs - Graduate';
$cssPath = '../css/style.css';
$jsPath = '../js/script.js';
?>

<?php include '../includes/header.php'; ?>

<div class="card">
    <h1>Browse Job Opportunities</h1>
    <p style="color: #7f8c8d; margin-bottom: 20px;">
        Find and apply for jobs that match your skills and interests.
    </p>
    
    <?php if ($message): ?>
        <div class="message <?php echo $messageType; ?>"><?php echo $message; ?></div>
    <?php endif; ?>
</div>

<?php if ($jobs): ?>
    <?php foreach ($jobs as $job): ?>
        <div class="job-card">
            <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 15px;">
                <div style="flex: 1;">
                    <h3 class="job-title"><?php echo htmlspecialchars($job['title']); ?></h3>
                    <p class="job-location">🏢 <?php echo htmlspecialchars($job['company_name']); ?></p>
                    <p class="job-location">📍 <?php echo htmlspecialchars($job['location']); ?></p>
                </div>
                
                <div style="text-align: right;">
                    <?php if ($job['already_applied']): ?>
                        <span style="background-color: #27ae60; color: white; padding: 5px 10px; border-radius: 4px; font-size: 14px;">
                            ✓ Applied
                        </span>
                    <?php else: ?>
                        <button onclick="showApplicationForm(<?php echo $job['id']; ?>)" class="btn btn-success btn-small">
                            Apply Now
                        </button>
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="job-description">
                <?php echo nl2br(htmlspecialchars($job['description'])); ?>
            </div>
            
            <p class="job-date">Posted: <?php echo formatDate($job['created_at']); ?></p>
            
            <!-- Application Form (Hidden by default) -->
            <?php if (!$job['already_applied']): ?>
                <div id="applicationForm<?php echo $job['id']; ?>" class="hidden" style="margin-top: 20px; padding: 20px; background-color: #f8f9fa; border-radius: 4px;">
                    <h4 style="margin-bottom: 15px;">Apply for this position</h4>
                    <form method="POST" action="" enctype="multipart/form-data">
                        <input type="hidden" name="job_id" value="<?php echo $job['id']; ?>">
                        
                        <div class="form-group">
                            <label for="cv<?php echo $job['id']; ?>">Upload your CV (PDF only):</label>
                            <input type="file" id="cv<?php echo $job['id']; ?>" name="cv" accept=".pdf" required>
                            <small style="color: #7f8c8d;">Maximum file size: 5MB</small>
                        </div>
                        
                        <div style="display: flex; gap: 10px;">
                            <button type="submit" name="apply" class="btn btn-success">Submit Application</button>
                            <button type="button" onclick="hideApplicationForm(<?php echo $job['id']; ?>)" class="btn" style="background-color: #95a5a6;">Cancel</button>
                        </div>
                    </form>
                </div>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>
<?php else: ?>
    <div class="card">
        <div style="text-align: center; padding: 40px; color: #7f8c8d;">
            <h3>No Jobs Available</h3>
            <p>There are currently no job postings. Please check back later!</p>
        </div>
    </div>
<?php endif; ?>

<script>
function showApplicationForm(jobId) {
    document.getElementById('applicationForm' + jobId).classList.remove('hidden');
}

function hideApplicationForm(jobId) {
    document.getElementById('applicationForm' + jobId).classList.add('hidden');
}
</script>

<?php include '../includes/footer.php'; ?>