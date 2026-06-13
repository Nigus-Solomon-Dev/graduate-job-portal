<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

requireRole('admin');

$pageTitle = 'Admin Dashboard';
$cssPath = '../css/style.css';
$jsPath = '../js/script.js';

// Get statistics
try {
    $conn = getConnection();
    
    // Total users
    $stmt = $conn->prepare("SELECT COUNT(*) as total FROM users WHERE role != 'admin'");
    $stmt->execute();
    $totalUsers = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    
    // Total graduates
    $stmt = $conn->prepare("SELECT COUNT(*) as total FROM users WHERE role = 'graduate'");
    $stmt->execute();
    $totalGraduates = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    
    // Total employers
    $stmt = $conn->prepare("SELECT COUNT(*) as total FROM users WHERE role = 'employer'");
    $stmt->execute();
    $totalEmployers = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    
    // Total jobs
    $stmt = $conn->prepare("SELECT COUNT(*) as total FROM jobs");
    $stmt->execute();
    $totalJobs = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    
    // Total applications
    $stmt = $conn->prepare("SELECT COUNT(*) as total FROM applications");
    $stmt->execute();
    $totalApplications = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    
} catch (Exception $e) {
    $totalUsers = $totalGraduates = $totalEmployers = $totalJobs = $totalApplications = 0;
}
?>

<?php include '../includes/header.php'; ?>

<div class="card">
    <h1>Admin Dashboard</h1>
    <p style="color: #7f8c8d; margin-bottom: 30px;">
        Monitor and manage the job portal system.
    </p>
</div>

<!-- Statistics -->
<div class="stats-container">
    <div class="stat-card">
        <div class="stat-number"><?php echo $totalUsers; ?></div>
        <div class="stat-label">Total Users</div>
    </div>
    
    <div class="stat-card">
        <div class="stat-number"><?php echo $totalGraduates; ?></div>
        <div class="stat-label">Graduates</div>
    </div>
    
    <div class="stat-card">
        <div class="stat-number"><?php echo $totalEmployers; ?></div>
        <div class="stat-label">Employers</div>
    </div>
    
    <div class="stat-card">
        <div class="stat-number"><?php echo $totalJobs; ?></div>
        <div class="stat-label">Job Postings</div>
    </div>
    
    <div class="stat-card">
        <div class="stat-number"><?php echo $totalApplications; ?></div>
        <div class="stat-label">Applications</div>
    </div>
</div>

<!-- Quick Actions -->
<div class="card">
    <h2>Quick Actions</h2>
    <div style="display: flex; gap: 15px; flex-wrap: wrap;">
        <a href="users.php" class="btn">Manage Users</a>
        <a href="jobs.php" class="btn">Manage Jobs</a>
    </div>
</div>

<!-- Recent Activity -->
<div class="card">
    <h2>Recent Activity</h2>
    
    <?php
    try {
        // Recent users
        $stmt = $conn->prepare("
            SELECT name, email, role, created_at 
            FROM users 
            WHERE role != 'admin' 
            ORDER BY created_at DESC 
            LIMIT 5
        ");
        $stmt->execute();
        $recentUsers = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Recent jobs
        $stmt = $conn->prepare("
            SELECT j.title, j.location, j.created_at, u.company_name
            FROM jobs j
            JOIN users u ON j.employer_id = u.id
            ORDER BY j.created_at DESC
            LIMIT 5
        ");
        $stmt->execute();
        $recentJobs = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        $recentUsers = [];
        $recentJobs = [];
    }
    ?>
    
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px;">
        <div>
            <h3>Recent Users</h3>
            <?php if ($recentUsers): ?>
                <table class="table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Role</th>
                            <th>Joined</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recentUsers as $user): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($user['name']); ?></td>
                                <td style="text-transform: capitalize;"><?php echo $user['role']; ?></td>
                                <td><?php echo formatDate($user['created_at']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p style="color: #7f8c8d;">No recent users.</p>
            <?php endif; ?>
        </div>
        
        <div>
            <h3>Recent Jobs</h3>
            <?php if ($recentJobs): ?>
                <table class="table">
                    <thead>
                        <tr>
                            <th>Job Title</th>
                            <th>Company</th>
                            <th>Posted</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recentJobs as $job): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($job['title']); ?></td>
                                <td><?php echo htmlspecialchars($job['company_name']); ?></td>
                                <td><?php echo formatDate($job['created_at']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p style="color: #7f8c8d;">No recent jobs.</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>