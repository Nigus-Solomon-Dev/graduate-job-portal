<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle : 'Job Portal'; ?></title>
    <link rel="stylesheet" href="<?php echo isset($cssPath) ? $cssPath : '../css/style.css'; ?>">
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <div class="nav-logo">
                <a href="<?php echo isset($homePath) ? $homePath : '../index.php'; ?>">Job Portal</a>
            </div>
            <div class="nav-menu">
                <?php if (isLoggedIn()): ?>
                    <span class="nav-user">Welcome, <?php echo $_SESSION['name']; ?></span>
                    
                    <?php if (hasRole('graduate')): ?>
                        <a href="../graduate/dashboard.php">Dashboard</a>
                        <a href="../graduate/jobs.php">Browse Jobs</a>
                        <a href="../graduate/profile.php">Profile</a>
                    <?php elseif (hasRole('employer')): ?>
                        <a href="../employer/dashboard.php">Dashboard</a>
                        <a href="../employer/post-job.php">Post Job</a>
                    <?php elseif (hasRole('admin')): ?>
                        <a href="../admin/dashboard.php">Dashboard</a>
                        <a href="../admin/users.php">Users</a>
                        <a href="../admin/jobs.php">Jobs</a>
                    <?php endif; ?>
                    
                    <a href="../auth/logout.php">Logout</a>
                <?php else: ?>
                    <a href="auth/login.php">Login</a>
                    <a href="auth/register.php">Register</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>
    
    <main class="main-content">