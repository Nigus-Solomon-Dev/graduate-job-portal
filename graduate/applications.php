<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

requireRole('graduate');

// Get all applications by this graduate
try {
    $conn = getConnection();
    $stmt = $conn->prepare("
        SELECT a.*, j.title, j.location, j.description, u.company_name
        FROM applications a
        JOIN jobs j ON a.job_id = j.id
        JOIN users u ON j.employer_id = u.id
        WHERE a.graduate_id = ?
        ORDER BY a.applied_at DESC
    ");
    $stmt->execute([$_SESSION['user_id']]);
    $applications = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $applications = [];
}

$pageTitle = 'My Applications - Graduate';
$cssPath = '../css/style.css';
$jsPath = '../js/script.js';
?>

<?php include '../includes/header.php'; ?>

<div class="card">
    <h1>My Job Applications</h1>
    <p style="color: #7f8c8d; margin-bottom: 30px;">
        Track all your job applications and their status.
    </p>
    
    <div style="margin-bottom: 20px;">
        <a href="jobs.php" class="btn">Browse More Jobs</a>
    </div>
</div>

<?php if ($applications): ?>
    <?php foreach ($applications as $app): ?>
        <div class="job-card">
            <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 15px;">
                <div style="flex: 1;">
                    <h3 class="job-title"><?php echo htmlspecialchars($app['title']); ?></h3>
                    <p class="job-location">🏢 <?php echo htmlspecialchars($app['company_name']); ?></p>
                    <p class="job-location">📍 <?php echo htmlspecialchars($app['location']); ?></p>
                </div>
                
                <div style="text-align: right;">
                    <span style="background-color: #3498db; color: white; padding: 5px 10px; border-radius: 4px; font-size: 14px;">
                        📄 Applied
                    </span>
                </div>
            </div>
            
            <div class="job-description" style="margin-bottom: 15px;">
                <?php echo nl2br(htmlspecialchars(substr($app['description'], 0, 200))) . '...'; ?>
            </div>
            
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <p class="job-date">Applied: <?php echo formatDate($app['applied_at']); ?></p>
                
                <?php if (!empty($app['cv_path'])): ?>
                    <a href="../<?php echo htmlspecialchars($app['cv_path']); ?>" 
                       target="_blank" class="btn btn-small" style="background-color: #27ae60;">
                        📄 View CV
                    </a>
                <?php endif; ?>
            </div>
        </div>
    <?php endforeach; ?>
    
    <!-- Summary Stats -->
    <div class="card">
        <h2>Application Summary</h2>
        <div class="stats-container">
            <div class="stat-card">
                <div class="stat-number"><?php echo count($applications); ?></div>
                <div class="stat-label">Total Applications</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-number">
                    <?php 
                    $thisMonth = date('Y-m');
                    $thisMonthCount = 0;
                    foreach ($applications as $app) {
                        if (date('Y-m', strtotime($app['applied_at'])) === $thisMonth) {
                            $thisMonthCount++;
                        }
                    }
                    echo $thisMonthCount;
                    ?>
                </div>
                <div class="stat-label">This Month</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-number">
                    <?php 
                    $companies = array_unique(array_column($applications, 'company_name'));
                    echo count($companies);
                    ?>
                </div>
                <div class="stat-label">Companies</div>
            </div>
        </div>
    </div>
    
<?php else: ?>
    <div class="card">
        <div style="text-align: center; padding: 40px; color: #7f8c8d;">
            <h3>No Applications Yet</h3>
            <p>You haven't applied to any jobs yet. Start browsing and applying!</p>
            <div style="margin-top: 20px;">
                <a href="jobs.php" class="btn">Browse Available Jobs</a>
            </div>
        </div>
    </div>
<?php endif; ?>

<?php include '../includes/footer.php'; ?>