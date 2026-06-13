<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

requireRole('employer');

$pageTitle = 'Employer Dashboard';
$cssPath = '../css/style.css';
$jsPath = '../js/script.js';

// Get statistics
try {
    $conn = getConnection();
    
    // Jobs posted by this employer
    $stmt = $conn->prepare("SELECT COUNT(*) as total FROM jobs WHERE employer_id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $totalJobs = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    
    // Total applications received
    $stmt = $conn->prepare("
        SELECT COUNT(*) as total 
        FROM applications a
        JOIN jobs j ON a.job_id = j.id
        WHERE j.employer_id = ?
    ");
    $stmt->execute([$_SESSION['user_id']]);
    $totalApplications = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    
    // Recent jobs posted
    $stmt = $conn->prepare("
        SELECT * FROM jobs 
        WHERE employer_id = ? 
        ORDER BY created_at DESC 
        LIMIT 5
    ");
    $stmt->execute([$_SESSION['user_id']]);
    $recentJobs = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
} catch (Exception $e) {
    $totalJobs = 0;
    $totalApplications = 0;
    $recentJobs = [];
}
?>

<?php include '../includes/header.php'; ?>

<div class="card">
    <h1>Welcome, <?php echo htmlspecialchars($_SESSION['name']); ?>!</h1>
    <p style="color: #7f8c8d; margin-bottom: 30px;">
        Manage your job postings and view applications from your dashboard.
    </p>
</div>

<!-- Statistics -->
<div class="stats-container">
    <div class="stat-card">
        <div class="stat-number"><?php echo $totalJobs; ?></div>
        <div class="stat-label">Jobs Posted</div>
    </div>
    
    <div class="stat-card">
        <div class="stat-number"><?php echo $totalApplications; ?></div>
        <div class="stat-label">Applications Received</div>
    </div>
    
    <div class="stat-card">
        <div class="stat-number">📝</div>
        <div class="stat-label">Post New Job</div>
        <div style="margin-top: 10px;">
            <a href="post-job.php" class="btn btn-small">Post Job</a>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="card">
    <h2>Quick Actions</h2>
    <div style="display: flex; gap: 15px; flex-wrap: wrap;">
        <a href="post-job.php" class="btn btn-success">Post New Job</a>
        <a href="applicants.php" class="btn">View Applicants</a>
    </div>
</div>

<!-- Recent Jobs -->
<div class="card">
    <h2>Recent Job Postings</h2>
    
    <?php if ($recentJobs): ?>
        <div class="table-container">
            <table class="table">
                <thead>
                    <tr>
                        <th>Job Title</th>
                        <th>Location</th>
                        <th>Posted Date</th>
                        <th>Applications</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recentJobs as $job): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($job['title']); ?></td>
                            <td><?php echo htmlspecialchars($job['location']); ?></td>
                            <td><?php echo formatDate($job['created_at']); ?></td>
                            <td>
                                <?php
                                try {
                                    $stmt = $conn->prepare("SELECT COUNT(*) as count FROM applications WHERE job_id = ?");
                                    $stmt->execute([$job['id']]);
                                    echo $stmt->fetch(PDO::FETCH_ASSOC)['count'];
                                } catch (Exception $e) {
                                    echo '0';
                                }
                                ?>
                            </td>
                            <td>
                                <a href="applicants.php?job_id=<?php echo $job['id']; ?>" class="btn btn-small">View Applicants</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div style="text-align: center; padding: 40px; color: #7f8c8d;">
            <p>You haven't posted any jobs yet.</p>
            <div style="margin-top: 20px;">
                <a href="post-job.php" class="btn">Post Your First Job</a>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>