<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

requireRole('graduate');

$pageTitle = 'Graduate Dashboard';
$cssPath = '../css/style.css';
$jsPath = '../js/script.js';

// Get statistics
try {
    $conn = getConnection();
    
    // Total jobs available
    $stmt = $conn->prepare("SELECT COUNT(*) as total FROM jobs");
    $stmt->execute();
    $totalJobs = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    
    // Jobs applied by this graduate
    $stmt = $conn->prepare("SELECT COUNT(*) as total FROM applications WHERE graduate_id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $appliedJobs = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    
    // Recent applications
    $stmt = $conn->prepare("
        SELECT a.*, j.title, j.location, u.company_name 
        FROM applications a
        JOIN jobs j ON a.job_id = j.id
        JOIN users u ON j.employer_id = u.id
        WHERE a.graduate_id = ?
        ORDER BY a.applied_at DESC
        LIMIT 5
    ");
    $stmt->execute([$_SESSION['user_id']]);
    $recentApplications = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
} catch (Exception $e) {
    $totalJobs = 0;
    $appliedJobs = 0;
    $recentApplications = [];
}
?>

<?php include '../includes/header.php'; ?>

<div class="card">
    <h1>Welcome, <?php echo htmlspecialchars($_SESSION['name']); ?>!</h1>
    <p style="color: #7f8c8d; margin-bottom: 30px;">
        Manage your job applications and profile from your dashboard.
    </p>
</div>

<!-- Statistics -->
<div class="stats-container">
    <div class="stat-card">
        <div class="stat-number"><?php echo $totalJobs; ?></div>
        <div class="stat-label">Available Jobs</div>
    </div>
    
    <div class="stat-card">
        <div class="stat-number"><?php echo $appliedJobs; ?></div>
        <div class="stat-label">Jobs Applied</div>
    </div>
    
    <div class="stat-card">
        <div class="stat-number">📄</div>
        <div class="stat-label">Your Profile</div>
        <div style="margin-top: 10px;">
            <a href="profile.php" class="btn btn-small">Update Profile</a>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="card">
    <h2>Quick Actions</h2>
    <div style="display: flex; gap: 15px; flex-wrap: wrap;">
        <a href="jobs.php" class="btn">Browse Jobs</a>
        <a href="applications.php" class="btn" style="background-color: #27ae60;">My Applications</a>
        <a href="profile.php" class="btn" style="background-color: #f39c12;">Update Profile</a>
    </div>
</div>

<!-- Recent Applications -->
<div class="card">
    <h2>Recent Applications</h2>
    
    <?php if ($recentApplications): ?>
        <div class="table-container">
            <table class="table">
                <thead>
                    <tr>
                        <th>Job Title</th>
                        <th>Company</th>
                        <th>Location</th>
                        <th>Applied Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recentApplications as $app): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($app['title']); ?></td>
                            <td><?php echo htmlspecialchars($app['company_name']); ?></td>
                            <td><?php echo htmlspecialchars($app['location']); ?></td>
                            <td><?php echo formatDate($app['applied_at']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        
        <div style="margin-top: 20px; text-align: center;">
            <a href="applications.php" class="btn">View All Applications</a>
        </div>
    <?php else: ?>
        <div style="text-align: center; padding: 40px; color: #7f8c8d;">
            <p>You haven't applied to any jobs yet.</p>
            <div style="margin-top: 20px;">
                <a href="jobs.php" class="btn">Browse Available Jobs</a>
            </div>
        </div>
    <?php endif; ?>
</div>

<!-- Tips for Job Seekers -->
<div class="card">
    <h2>Tips for Success</h2>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px;">
        <div style="padding: 15px; background-color: #f8f9fa; border-radius: 4px;">
            <h4 style="color: #2c3e50; margin-bottom: 10px;">📝 Complete Your Profile</h4>
            <p style="color: #555;">Make sure your profile is complete with skills and experience.</p>
        </div>
        
        <div style="padding: 15px; background-color: #f8f9fa; border-radius: 4px;">
            <h4 style="color: #2c3e50; margin-bottom: 10px;">📄 Upload Your CV</h4>
            <p style="color: #555;">Keep your CV updated and in PDF format for best results.</p>
        </div>
        
        <div style="padding: 15px; background-color: #f8f9fa; border-radius: 4px;">
            <h4 style="color: #2c3e50; margin-bottom: 10px;">🎯 Apply Strategically</h4>
            <p style="color: #555;">Apply to jobs that match your skills and interests.</p>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>