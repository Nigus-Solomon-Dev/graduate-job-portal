<?php
require_once 'config/database.php';
require_once 'includes/functions.php';

$pageTitle = 'Job Portal - Home';
$cssPath = 'css/style.css';
$jsPath = 'js/script.js';
$homePath = 'index.php';
?>

<?php include 'includes/header.php'; ?>

<div class="card">
    <h1 style="text-align: center; color: #2c3e50; margin-bottom: 30px;">
        Welcome to Job Portal for Fresh Graduates
    </h1>
    
    <?php if (!isLoggedIn()): ?>
        <div style="text-align: center; margin-bottom: 40px;">
            <p style="font-size: 18px; margin-bottom: 30px; color: #555;">
                Connect fresh graduates with exciting career opportunities
            </p>
            
            <div style="display: flex; gap: 20px; justify-content: center; flex-wrap: wrap;">
                <a href="auth/register.php?role=graduate" class="btn btn-success">
                    Register as Graduate
                </a>
                <a href="auth/register.php?role=employer" class="btn">
                    Register as Employer
                </a>
                <a href="auth/login.php" class="btn" style="background-color: #95a5a6;">
                    Login
                </a>
            </div>
        </div>
    <?php endif; ?>
    
    <!-- Features Section -->
    <div class="stats-container">
        <div class="stat-card">
            <div class="stat-number">👨‍🎓</div>
            <div class="stat-label">For Graduates</div>
            <p style="margin-top: 10px; color: #555;">
                Create your profile, upload CV, and apply for jobs
            </p>
        </div>
        
        <div class="stat-card">
            <div class="stat-number">🏢</div>
            <div class="stat-label">For Employers</div>
            <p style="margin-top: 10px; color: #555;">
                Post job vacancies and find talented fresh graduates
            </p>
        </div>
        
        <div class="stat-card">
            <div class="stat-number">🔍</div>
            <div class="stat-label">Easy Search</div>
            <p style="margin-top: 10px; color: #555;">
                Simple and efficient job search and application process
            </p>
        </div>
    </div>
    
    <?php if (isLoggedIn()): ?>
        <div style="text-align: center; margin-top: 30px;">
            <h3>Quick Actions</h3>
            <div style="margin-top: 20px;">
                <?php if (hasRole('graduate')): ?>
                    <a href="graduate/jobs.php" class="btn">Browse Jobs</a>
                    <a href="graduate/profile.php" class="btn" style="background-color: #27ae60;">Update Profile</a>
                <?php elseif (hasRole('employer')): ?>
                    <a href="employer/post-job.php" class="btn">Post New Job</a>
                    <a href="employer/dashboard.php" class="btn" style="background-color: #27ae60;">View Dashboard</a>
                <?php elseif (hasRole('admin')): ?>
                    <a href="admin/dashboard.php" class="btn">Admin Dashboard</a>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>
</div>

<!-- Recent Jobs Section (Public) -->
<div class="card">
    <h2>Recent Job Opportunities</h2>
    
    <?php
    try {
        $conn = getConnection();
        $stmt = $conn->prepare("
            SELECT j.*, u.company_name 
            FROM jobs j 
            JOIN users u ON j.employer_id = u.id 
            ORDER BY j.created_at DESC 
            LIMIT 5
        ");
        $stmt->execute();
        $jobs = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        if ($jobs): ?>
            <?php foreach ($jobs as $job): ?>
                <div class="job-card">
                    <h3 class="job-title"><?php echo htmlspecialchars($job['title']); ?></h3>
                    <p class="job-location">📍 <?php echo htmlspecialchars($job['location']); ?></p>
                    <p class="job-location">🏢 <?php echo htmlspecialchars($job['company_name']); ?></p>
                    <p class="job-description">
                        <?php echo htmlspecialchars(substr($job['description'], 0, 150)) . '...'; ?>
                    </p>
                    <p class="job-date">Posted: <?php echo formatDate($job['created_at']); ?></p>
                    
                    <?php if (hasRole('graduate')): ?>
                        <a href="graduate/jobs.php" class="btn btn-small">View Details</a>
                    <?php elseif (!isLoggedIn()): ?>
                        <a href="auth/login.php" class="btn btn-small">Login to Apply</a>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p style="text-align: center; color: #7f8c8d; padding: 40px;">
                No jobs posted yet. Check back later!
            </p>
        <?php endif; ?>
    } catch (Exception $e) {
        echo '<p style="color: #e74c3c;">Error loading jobs.</p>';
    }
    ?>
</div>

<?php include 'includes/footer.php'; ?>