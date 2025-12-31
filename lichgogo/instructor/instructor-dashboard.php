<?php
session_start(); 
 ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Instructor Dashboard - Lich Gogo Excellence</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="dashboard">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <h3>Instructor Dashboard</h3>
                <p>Lich Gogo Excellence</p>
            </div>
            <ul class="sidebar-menu">
                <li><a href="instructor-dashboard.html" class="active"><i class="fas fa-tachometer-alt"></i><span>Dashboard</span></a></li>
                <li><a href="manage_course_material.php"><i class="fas fa-upload"></i><span>Upload Materials</span></a></li>
                <li><a href="#"><i class="fas fa-tasks"></i><span>Manage Assessments</span></a></li>
                <li><a href="#"><i class="fas fa-graduation-cap"></i><span>Grade Assessments</span></a></li>
                <li><a href="#"><i class="fas fa-bullhorn"></i><span>Announce Students</span></a></li>
                <li><a href="#"><i class="fas fa-question-circle"></i><span>Answer Questions</span></a></li>
                <li><a href="#"><i class="fas fa-users"></i><span>View Enrolled Students</span></a></li>
                <li><a href="../index.php" id="logoutBtn"><i class="fas fa-sign-out-alt"></i><span>Logout</span></a></li>
            </ul>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <header class="header">
                <div>
                    <h1>Instructor Dashboard</h1>
                    <p>Welcome back, <span id="userName"><?php echo  $_SESSION['user_name']; ?></span></p>
                </div>
                <div class="user-info">
                    <div class="user-avatar" id="userAvatar">J</div>
                    <div>
                        <h4 id="userRole">Instructor</h4>
                        <p id="userEmail"><?php echo $_SESSION['user_email']; ?></p>
                    </div>
                </div>
            </header>

            <!-- Stats Overview -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon student">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stat-info">
                        <h3>15</h3>
                        <p>Total Students</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon instructor">
                        <i class="fas fa-book"></i>
                    </div>
                    <div class="stat-info">
                        <h3>4</h3>
                        <p>Active Courses</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon course">
                        <i class="fas fa-tasks"></i>
                    </div>
                    <div class="stat-info">
                        <h3>12</h3>
                        <p>Assessments</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon payment">
                        <i class="fas fa-bullhorn"></i>
                    </div>
                    <div class="stat-info">
                        <h3>7</h3>
                        <p>Announcements</p>
                    </div>
                </div>
            </div>

</body>
</html>