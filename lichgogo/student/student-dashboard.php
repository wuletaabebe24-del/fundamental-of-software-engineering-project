<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard - Lich Gogo Excellence</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: Arial, sans-serif;
            background: #f5f7fa;
            min-height: 100vh;
        }
        
        /* Header */
        .header {
            background: white;
            padding: 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            position: sticky;
            top: 0;
            z-index: 100;
            margin-left: 250px;
            display: block;
        }
        
        .header-content {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .welcome-text h1 {
            color: #2c3e50;
            font-size: 28px;
            margin-bottom: 5px;
        }
        
        .welcome-text p {
            color: #7f8c8d;
            font-size: 14px;
        }
        
        .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .user-avatar {
            width: 50px;
            height: 50px;
            background: linear-gradient(45deg, #3498db, #2ecc71);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            font-size: 20px;
        }
        
        /* Dashboard Layout */
        .dashboard {
            display: flex;
            min-height: calc(100vh - 90px);
        }
        
        /* Sidebar */
        .sidebar {
            width: 250px;
            background: linear-gradient(180deg, #2c3e50 0%, #1a252f 100%);
            color: white;
            padding: 25px 0;
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            overflow-y: auto;
        }
        
        .sidebar-header {
            padding: 0 20px 25px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            margin-bottom: 25px;
        }
        
        .sidebar-header h3 {
            color: white;
            margin-bottom: 5px;
            font-size: 22px;
        }
        
        .sidebar-header p {
            color: #bdc3c7;
            font-size: 13px;
        }
        
        .sidebar-menu {
            list-style: none;
            padding: 0 15px;
        }
        
        .sidebar-menu li {
            margin-bottom: 3px;
        }
        
        .sidebar-menu a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 13px 15px;
            color: #ecf0f1;
            text-decoration: none;
            font-size: 15px;
            border-radius: 6px;
            transition: all 0.2s;
        }
        
        .sidebar-menu a:hover {
            background: rgba(52, 152, 219, 0.1);
            color: white;
            transform: translateX(5px);
        }
        
        .sidebar-menu a.active {
            background: rgba(52, 152, 219, 0.2);
            color: white;
            border-left: 4px solid #3498db;
            font-weight: 500;
        }
        
        /* Main Content */
        .main-content {
            flex: 1;
            padding: 25px;
            max-width: 1200px;
            margin-left: 250px;
            margin-top: 90px;
        }
        
        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 25px;
        }
        
        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.08);
            display: flex;
            align-items: center;
            gap: 15px;
            transition: transform 0.2s;
        }
        
        .stat-card:hover {
            transform: translateY(-3px);
        }
        
        .stat-icon {
            width: 55px;
            height: 55px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            color: white;
        }
        
        .stat-icon.student {
            background: linear-gradient(135deg, #3498db, #2980b9);
        }
        
        .stat-icon.instructor {
            background: linear-gradient(135deg, #2ecc71, #27ae60);
        }
        
        .stat-icon.course {
            background: linear-gradient(135deg, #f39c12, #d35400);
        }
        
        .stat-icon.payment {
            background: linear-gradient(135deg, #9b59b6, #8e44ad);
        }
        
        .stat-info h3 {
            font-size: 28px;
            color: #2c3e50;
            margin-bottom: 3px;
        }
        
        .stat-info p {
            color: #7f8c8d;
            font-size: 13px;
        }
        
        /* Content Sections */
        .section {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.08);
            margin-bottom: 25px;
        }
        
        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        
        .section-title {
            color: #2c3e50;
            font-size: 18px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .view-all {
            color: #3498db;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
        }
        
        .view-all:hover {
            text-decoration: underline;
        }
        
        /* Courses Grid */
        .courses-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
        }
        
        .course-card {
            background: #f8f9fa;
            padding: 18px;
            border-radius: 10px;
            border-left: 4px solid #3498db;
            transition: all 0.2s;
        }
        
        .course-card:hover {
            background: #edf2f7;
            transform: translateY(-2px);
        }
        
        .course-card h4 {
            color: #2c3e50;
            margin-bottom: 8px;
            font-size: 16px;
        }
        
        .course-card p {
            color: #7f8c8d;
            font-size: 13px;
            margin-bottom: 15px;
            line-height: 1.4;
        }
        
        .progress-bar {
            height: 6px;
            background: #e0e0e0;
            border-radius: 3px;
            margin-bottom: 5px;
        }
        
        .progress {
            height: 100%;
            background: linear-gradient(90deg, #3498db, #2ecc71);
            border-radius: 3px;
        }
        
        .progress-text {
            display: flex;
            justify-content: space-between;
            font-size: 12px;
            color: #7f8c8d;
        }
        
        /* Activity List */
        .activity-list {
            list-style: none;
        }
        
        .activity-item {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 15px;
            border-bottom: 1px solid #f1f5f9;
            transition: background 0.2s;
        }
        
        .activity-item:hover {
            background: #f8f9fa;
            border-radius: 6px;
        }
        
        .activity-item:last-child {
            border-bottom: none;
        }
        
        .activity-icon {
            width: 45px;
            height: 45px;
            background: #f1f5f9;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #3498db;
            font-size: 18px;
        }
        
        .activity-content h4 {
            font-size: 14px;
            margin-bottom: 3px;
            color: #2c3e50;
        }
        
        .activity-content p {
            font-size: 12px;
            color: #7f8c8d;
        }
        
        .activity-time {
            color: #95a5a6;
            font-size: 12px;
            margin-left: auto;
            white-space: nowrap;
        }
        
        /* Quick Actions */
        .quick-actions {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
        }
        
        .action-btn {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 20px 15px;
            background: white;
            border-radius: 10px;
            text-decoration: none;
            color: #2c3e50;
            box-shadow: 0 3px 8px rgba(0,0,0,0.08);
            transition: all 0.2s;
            text-align: center;
        }
        
        .action-btn:hover {
            background: #3498db;
            color: white;
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(52, 152, 219, 0.2);
        }
        
        .action-btn i {
            font-size: 22px;
        }
        
        .action-btn span {
            font-size: 13px;
            font-weight: 500;
        }
        
        /* Responsive Design */
        @media (max-width: 1024px) {
            .stats-grid,
            .courses-grid,
            .quick-actions {
                grid-template-columns: repeat(2, 1fr);
            }
        }
        
        @media (max-width: 768px) {
            .header {
                margin-left: 0;
                position: relative;
                padding: 15px;
            }
            
            .header-content {
                flex-direction: column;
                text-align: center;
                gap: 15px;
            }
            
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
                padding: 15px 0;
            }
            
            .sidebar-menu {
                display: flex;
                flex-wrap: wrap;
                gap: 10px;
                padding: 0 10px;
            }
            
            .sidebar-menu li {
                margin-bottom: 0;
                flex: 1;
                min-width: 140px;
            }
            
            .main-content {
                margin-left: 0;
                margin-top: 0;
                padding: 15px;
            }
            
            .stats-grid,
            .courses-grid,
            .quick-actions {
                grid-template-columns: 1fr;
            }
        }
        
        @media (max-width: 480px) {
            .sidebar-menu {
                flex-direction: column;
            }
            
            .sidebar-menu li {
                min-width: 100%;
            }
            
            .section {
                padding: 15px;
            }
            
            .stat-card,
            .course-card {
                padding: 15px;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="header-content">
            <div class="welcome-text">
                <h1>Welcome, <?php echo $_SESSION['user_name']; ?>!</h1>
                <p>Student Dashboard - Lich Gogo Excellence</p>
            </div>
            <div class="user-info">
                <div class="user-avatar"><?php echo strtoupper(substr($_SESSION['user_name'], 0, 1)); ?></div>
                <div>
                    <h4><?php echo $_SESSION['user_name']; ?></h4>
                    <p><?php echo $_SESSION['user_email']; ?></p>
                </div>
            </div>
        </div>
    </header>

    <!-- Dashboard Content -->
    <div class="dashboard">
        <!-- Sidebar with Complete Menu Items -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <h3>Student Dashboard</h3>
                <p>Lich Gogo Excellence</p>
            </div>
            <ul class="sidebar-menu">
                <li><a href="student-dashboard.php" class="active"><i class="fas fa-home"></i><span>Dashboard</span></a></li>
                <li><a href="View_all_course.php"><i class="fas fa-book"></i><span>My Courses</span></a></li>
                <li><a href="assessment.php"><i class="fas fa-tasks"></i><span>Assessments</span></a></li>
                <li><a href="grade_and_result.php"><i class="fas fa-chart-bar"></i><span>Grades</span></a></li>
                <li><a href="#"><i class="fas fa-calendar"></i><span>Schedule</span></a></li>
                <li><a href="#"><i class="fas fa-comments"></i><span>Messages</span></a></li>
                <li><a href="payment_history.php ?>"><i class="fas fa-file-invoice-dollar"></i><span>Payments history</span></a></li>
                <li><a href="../index.php"><i class="fas fa-sign-out-alt"></i><span>Logout</span></a></li>
            </ul>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <!-- Stats Overview -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon student">
                        <i class="fas fa-book-open"></i>
                    </div>
                    <div class="stat-info">
                        <h3>6</h3>
                        <p>Enrolled Courses</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon instructor">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="stat-info">
                        <h3>2</h3>
                        <p>Completed Courses</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon course">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div class="stat-info">
                        <h3>3</h3>
                        <p>Pending Tasks</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon payment">
                        <i class="fas fa-star"></i>
                    </div>
                    <div class="stat-info">
                        <h3>B+</h3>
                        <p>Current Grade</p>
                    </div>
                </div>
            </div>

            <!-- My Courses -->
            <section class="section">
                <div class="section-header">
                    <h2 class="section-title"><i class="fas fa-graduation-cap"></i> My Courses</h2>
                    <a href="View_all_course.php" class="view-all">View All →</a>
                </div>
                <div class="courses-grid">
                    <div class="course-card">
                        <h4>Web Development</h4>
                        <p>HTML, CSS, JavaScript & React fundamentals</p>
                        <div class="progress-bar">
                            <div class="progress" style="width: 75%"></div>
                        </div>
                        <div class="progress-text">
                            <span>Progress</span>
                            <span>75%</span>
                        </div>
                    </div>
                    <div class="course-card">
                        <h4>Data Science</h4>
                        <p>Python, Statistics & Machine Learning basics</p>
                        <div class="progress-bar">
                            <div class="progress" style="width: 45%"></div>
                        </div>
                        <div class="progress-text">
                            <span>Progress</span>
                            <span>45%</span>
                        </div>
                    </div>
                    <div class="course-card">
                        <h4>Digital Marketing</h4>
                        <p>SEO, Social Media & Content Strategy</p>
                        <div class="progress-bar">
                            <div class="progress" style="width: 90%"></div>
                        </div>
                        <div class="progress-text">
                            <span>Progress</span>
                            <span>90%</span>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Recent Activity -->
            <section class="section">
                <div class="section-header">
                    <h2 class="section-title"><i class="fas fa-history"></i> Recent Activity</h2>
                    <a href="#" class="view-all">See More →</a>
                </div>
                <ul class="activity-list">
                    <li class="activity-item">
                        <div class="activity-icon">
                            <i class="fas fa-file-upload"></i>
                        </div>
                        <div class="activity-content">
                            <h4>Assignment Submitted</h4>
                            <p>Web Development - React Project</p>
                        </div>
                        <span class="activity-time">2 hours ago</span>
                    </li>
                    <li class="activity-item">
                        <div class="activity-icon">
                            <i class="fas fa-video"></i>
                        </div>
                        <div class="activity-content">
                            <h4>Watched Lecture</h4>
                            <p>Data Science - Chapter 5</p>
                        </div>
                        <span class="activity-time">Yesterday</span>
                    </li>
                    <li class="activity-item">
                        <div class="activity-icon">
                            <i class="fas fa-award"></i>
                        </div>
                        <div class="activity-content">
                            <h4>Grade Updated</h4>
                            <p>Mathematics Quiz: 95%</p>
                        </div>
                        <span class="activity-time">2 days ago</span>
                    </li>
                    <li class="activity-item">
                        <div class="activity-icon">
                            <i class="fas fa-file-invoice-dollar"></i>
                        </div>
                        <div class="activity-content">
                            <h4>Payment Confirmed</h4>
                            <p>Course fee for Data Science</p>
                        </div>
                        <span class="activity-time">3 days ago</span>
                    </li>
                </ul>
            </section>

            <!-- Quick Actions -->
            <div class="quick-actions">
                <a href="assessment.php" class="action-btn">
                    <i class="fas fa-plus-circle"></i>
                    <span>Submit Assignment</span>
                </a>
                <a href="grade_and_result.php" class="action-btn">
                    <i class="fas fa-chart-line"></i>
                    <span>View Grades</span>
                </a>
                <a href="#" class="action-btn">
                    <i class="fas fa-calendar-check"></i>
                    <span>Upcoming Deadlines</span>
                </a>
                <a href="#" class="action-btn">
                    <i class="fas fa-file-invoice-dollar"></i>
                    <span>Make Payment</span>
                </a>
            </div>
        </main>
    </div>

    <script>
        function confirmLogout() {
            return confirm("Are you sure you want to logout?");
        }
        
        function setupPage() {
            // Set active menu
            var currentPage = window.location.pathname.split('/').pop();
            var menuItems = document.querySelectorAll('.sidebar-menu a');
            
            for(var i = 0; i < menuItems.length; i++) {
                var href = menuItems[i].getAttribute('href');
                if(href === currentPage) {
                    menuItems[i].classList.add('active');
                }
            }
            
            // Add logout confirmation
            var logoutLinks = document.querySelectorAll('a[href="../index.php"]');
            for(var j = 0; j < logoutLinks.length; j++) {
                logoutLinks[j].onclick = confirmLogout;
            }
        }
        
        window.onload = setupPage;
    </script>
</body>
</html>