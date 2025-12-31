<?php 
session_start();
require '../connection1.php';?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrar Dashboard - Lich Gogo Excellence</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* CSS Reset and Base Styles */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary-color: #2c3e50;
            --secondary-color: #3498db;
            --accent-color: #e74c3c;
            --success-color: #27ae60;
            --warning-color: #f39c12;
            --light-color: #ecf0f1;
            --dark-color: #2c3e50;
            --gray-color: #95a5a6;
            --shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
            --transition: all 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            --border-radius: 12px;
        }

        body {
            font-family: system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, 'Open Sans', 'Helvetica Neue', sans-serif;
            line-height: 1.6;
            color: #2d3748;
            background-color: #f7fafc;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        /* Typography */
        h1, h2, h3, h4 {
            font-weight: 600;
            line-height: 1.2;
            letter-spacing: -0.025em;
        }

        h1 {
            font-size: 2.25rem;
            margin-bottom: 0.75rem;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        h2 {
            font-size: 1.875rem;
            margin-bottom: 1.25rem;
            color: var(--primary-color);
        }

        h3 {
            font-size: 1.5rem;
            margin-bottom: 0.75rem;
        }

        h4 {
            font-size: 1.125rem;
            margin-bottom: 0.5rem;
            color: var(--primary-color);
        }

        p {
            margin-bottom: 1rem;
            color: #4a5568;
        }

        .welcome-text {
            font-size: 1.1rem;
            color: #718096;
            margin-bottom: 0;
        }

        /* Dashboard Layout */
        .dashboard {
            display: flex;
            min-height: 100vh;
            background: linear-gradient(135deg, #f7fafc 0%, #edf2f7 100%);
        }

        /* Sidebar */
        .sidebar {
            width: 260px;
            background: linear-gradient(180deg, var(--primary-color) 0%, #1a2530 100%);
            color: white;
            padding: 2rem 0;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
            transition: var(--transition);
            box-shadow: 4px 0 20px rgba(0, 0, 0, 0.1);
            z-index: 1000;
        }

        .sidebar-header {
            padding: 0 1.5rem 2rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            text-align: center;
        }

        .sidebar-header h3 {
            color: white;
            margin-bottom: 0.5rem;
            font-size: 1.5rem;
            background: none;
            -webkit-text-fill-color: white;
        }

        .sidebar-header p {
            color: #cbd5e0;
            margin-bottom: 0;
            font-size: 0.9rem;
            opacity: 0.9;
        }

        .sidebar-menu {
            list-style: none;
            padding: 1.5rem 0;
        }

        .sidebar-menu li {
            margin-bottom: 0.5rem;
        }

        .sidebar-menu a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px 1.5rem;
            color: #cbd5e0;
            text-decoration: none;
            transition: var(--transition);
            border-left: 3px solid transparent;
            font-weight: 500;
        }

        .sidebar-menu a:hover {
            background: linear-gradient(90deg, rgba(52, 152, 219, 0.1) 0%, rgba(52, 152, 219, 0.05) 100%);
            color: white;
            border-left: 3px solid var(--secondary-color);
            padding-left: 1.75rem;
        }

        .sidebar-menu a.active {
            background: linear-gradient(90deg, rgba(52, 152, 219, 0.15) 0%, rgba(52, 152, 219, 0.05) 100%);
            color: white;
            border-left: 3px solid var(--secondary-color);
        }

        .sidebar-menu i {
            width: 20px;
            text-align: center;
            font-size: 1.1rem;
        }

        /* Main Content */
        .main-content {
            flex: 1;
            margin-left: 260px;
            padding: 2.5rem;
            max-width: 1400px;
            width: 100%;
        }

        /* Header */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2.5rem;
            padding-bottom: 1.5rem;
            border-bottom: 1px solid #e2e8f0;
        }

        .header-greeting h1 {
            margin-bottom: 0.5rem;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 40px 20px 20px 40px;
            background: white;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            transition: var(--transition);
        }

        .user-info:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        }

        .user-avatar {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--secondary-color), #2980b9);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            font-size: 1.25rem;
            box-shadow: 0 4px 12px rgba(52, 152, 219, 0.3);
        }

        .user-details h4 {
            margin-bottom: 0.25rem;
            color: var(--primary-color);
        }

        .user-details p {
            margin-bottom: 0;
            font-size: 0.9rem;
            color: #718096;
        }

        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 1.75rem;
            margin-bottom: 3rem;
        }

        .stat-card {
            background: white;
            padding: 1.75rem;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            display: flex;
            align-items: center;
            gap: 1.25rem;
            transition: var(--transition);
            border: 1px solid transparent;
            position: relative;
            overflow: hidden;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--secondary-color), var(--success-color));
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            border-color: #e2e8f0;
        }

        .stat-icon {
            width: 64px;
            height: 64px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.75rem;
            color: white;
            flex-shrink: 0;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
        }

        .stat-icon.student {
            background: linear-gradient(135deg, #3498db, #2980b9);
        }

        .stat-icon.instructor {
            background: linear-gradient(135deg, #27ae60, #219653);
        }

        .stat-icon.course {
            background: linear-gradient(135deg, #f39c12, #e67e22);
        }

        .stat-icon.payment {
            background: linear-gradient(135deg, #e74c3c, #c0392b);
        }

        .stat-info h3 {
            font-size: 2.25rem;
            margin-bottom: 0.25rem;
            color: var(--primary-color);
            font-weight: 700;
        }

        .stat-info p {
            color: #4a5568;
            margin-bottom: 0.25rem;
            font-weight: 500;
            font-size: 0.95rem;
        }

        .stat-hint {
            font-size: 0.85rem;
            color: #718096;
            display: block;
            margin-top: 0.25rem;
        }

        /* Recent Activity */
        .recent-activity {
            background: white;
            padding: 2rem;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            margin-bottom: 2.5rem;
        }

        .recent-activity h2 {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin-bottom: 1.5rem;
        }

        .recent-activity h2::before {
            content: '';
            width: 4px;
            height: 24px;
            background: linear-gradient(180deg, var(--secondary-color), var(--success-color));
            border-radius: 2px;
        }

        .activity-list {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .activity-item {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 1rem;
            border-radius: 8px;
            background: #f8fafc;
            transition: var(--transition);
        }

        .activity-item:hover {
            background: #edf2f7;
            transform: translateX(5px);
        }

        .activity-icon {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1rem;
        }

        .activity-details {
            flex: 1;
        }

        .activity-details h4 {
            margin-bottom: 0.25rem;
            font-size: 1rem;
        }

        .activity-details p {
            margin-bottom: 0;
            font-size: 0.85rem;
            color: #718096;
        }

        .activity-time {
            font-size: 0.8rem;
            color: #a0aec0;
        }

        /* Quick Actions */
        .quick-actions {
            background: white;
            padding: 2rem;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            margin-bottom: 2.5rem;
        }

        .quick-actions h2 {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin-bottom: 1.5rem;
        }

        .quick-actions h2::before {
            content: '';
            width: 4px;
            height: 24px;
            background: linear-gradient(180deg, var(--warning-color), var(--accent-color));
            border-radius: 2px;
        }

        .actions-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 1rem;
        }

        .action-card {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
            background: #f8fafc;
            border-radius: 12px;
            text-decoration: none;
            color: var(--primary-color);
            transition: var(--transition);
            border: 2px solid transparent;
            text-align: center;
            gap: 0.75rem;
        }

        .action-card:hover {
            background: white;
            border-color: var(--secondary-color);
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(52, 152, 219, 0.15);
        }

        .action-card i {
            font-size: 1.75rem;
            color: var(--secondary-color);
            margin-bottom: 0.5rem;
        }

        .action-card span {
            font-weight: 500;
            font-size: 0.95rem;
        }

        /* Footer */
        footer {
            text-align: center;
            padding: 2rem;
            color: #718096;
            font-size: 0.9rem;
            margin-top: 3rem;
            border-top: 1px solid #e2e8f0;
            background: white;
            border-radius: var(--border-radius);
            box-shadow: 0 -4px 12px rgba(0, 0, 0, 0.05);
        }

        footer p {
            margin-bottom: 0.5rem;
        }

        footer p:last-child {
            margin-bottom: 0;
            color: #a0aec0;
            font-size: 0.85rem;
        }

        /* Responsive Design */
        @media (max-width: 1024px) {
            .main-content {
                padding: 2rem;
            }
            
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .actions-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 70px;
            }
            
            .sidebar:hover {
                width: 260px;
            }
            
            .sidebar-header h3,
            .sidebar-header p,
            .sidebar-menu span {
                display: none;
            }
            
            .sidebar:hover .sidebar-header h3,
            .sidebar:hover .sidebar-header p,
            .sidebar:hover .sidebar-menu span {
                display: block;
            }
            
            .main-content {
                margin-left: 70px;
            }
            
            .sidebar:hover + .main-content {
                margin-left: 260px;
            }
            
            .header {
                flex-direction: column;
                align-items: flex-start;
                gap: 1.5rem;
            }
            
            .user-info {
                align-self: stretch;
                justify-content: flex-start;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
            }
            
            .actions-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 480px) {
            .main-content {
                padding: 1.5rem;
            }
            
            .stat-card {
                flex-direction: column;
                text-align: center;
                padding: 1.5rem;
            }
            
            .user-info {
                padding: 0.5rem;
            }
        }

        /* Micro-interactions and focus states */
        *:focus {
            outline: 2px solid var(--secondary-color);
            outline-offset: 2px;
        }

        /* Smooth scroll */
        html {
            scroll-behavior: smooth;
        }

    </style>
</head>
<body>
    <div class="dashboard">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <h3>Registrar Dashboard</h3>
                <p>Lich Gogo Excellence</p>
            </div>
            <ul class="sidebar-menu">
                <li><a href="registrar-dashboard.php" class="active"><i class="fas fa-tachometer-alt"></i><span>Dashboard</span></a></li>
                <li><a href="Manage_Enrollment.php"><i class="fas fa-user-plus"></i><span>Manage Enrollment</span></a></li>
                <li><a href="manage_grade.php"><i class="fas fa-graduation-cap"></i><span>Manage Grades</span></a></li>
                <li><a href="generate_certificate.php"><i class="fas fa-certificate"></i><span>Generate Certificates</span></a></li>
                <li><a href="Setting.php"><i class="fas fa-cog"></i><span>Settings</span></a></li>
                <li><a href="../index.php" id="logoutBtn"><i class="fas fa-sign-out-alt"></i><span>Logout</span></a></li>
            </ul>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <header  class="header">
                <div class="header-greeting">
                    <h1>Hello, Registrar Office</h1>
                    <p class="welcome-text">Welcome back! Here's what's happening today.</p>
                </div>
                <div class="user-info">
                    <div class="user-avatar" id="userAvatar"><?php echo $_SESSION['user_name']; ?></div>
                    <div class="user-details">
                        <h4 id="userRole"><?php echo $_SESSION['user_name']; ?>,Registrar</h4>
                        <p id="userEmail"><?php echo $_SESSION['user_email'] ; ?></p>
                    </div>
                </div>
            </header>

            <!-- Stats Overview -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon student">
                        <i class="fa-solid fa-user"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php
                        $query="select * from users where status='pending'";
                        $query_run=mysqli_query($connect,$query);
                        if ($pendingtotal=mysqli_num_rows($query_run)) {
                           echo $pendingtotal;
                        }
                        else{
                            echo '0';
                        }
                        ?></h3>
                        <p>Pending Enrollments</p>
                        <span class="stat-hint">Requires your review</span>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon course">
                        <i class="fas fa-award"></i>
                    </div>
                    <div class="stat-info">
                        <h3>28</h3>
                        <p>Certificates Issued</p>
                        <span class="stat-hint">Ready for collection</span>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon payment">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="stat-info">
                        <h3>89</h3>
                        <p>Payments Verified</p>
                        <span class="stat-hint">Cleared today</span>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <section class="quick-actions">
                <h2>Quick Actions</h2>
                <div class="actions-grid">
                    <a href="Manage_Enrollment.php" class="action-card">
                        <i class="fas fa-user-check"></i>
                        <span>Review Next Enrollment</span>
                    </a>
                    <a href="#" class="action-card">
                        <i class="fas fa-print"></i>
                        <span>generate slip</span>
                    </a>
                    <a href="generate_certificate.php" class="action-card">
                        <i class="fas fa-file-certificate"></i>
                        <span>Issue Certificate</span>
                    </a>
                    <a href="manage_grade.php" class="action-card">
                        <i class="fas fa-edit"></i>
                        <span>Update Grades</span>
                    </a>
                </div>
            </section>

            <!-- Recent Activity -->
            <section class="recent-activity">
                <h2>Recent Activity</h2>
                <div class="activity-list">
                    <div class="activity-item">
                        <div class="activity-icon" style="background: linear-gradient(135deg, #3498db, #2980b9);">
                            <i class="fas fa-user-plus"></i>
                        </div>
                        <div class="activity-details">
                            <h4>New Enrollment Submitted</h4>
                            <p><?php $sql="select * from users where status='pending'";
                            $result=mysqli_query($connect,$sql);
                            echo mysqli_num_rows($result)." New Enrollment !";
                        ?></p>
                        </div>
                        <div class="activity-time">10 min ago</div>
                    </div>
                    <div class="activity-item">
                        <div class="activity-icon" style="background: linear-gradient(135deg, #f39c12, #e67e22);">
                            <i class="fas fa-certificate"></i>
                        </div>
                        <div class="activity-details">
                            <h4>Certificate Generated</h4>
                            <p> kkk in sw eng </p>
                        </div>
                        <div class="activity-time">2 hours ago</div>
                    </div>
                    <div class="activity-item">
                        <div class="activity-icon" style="background: linear-gradient(135deg, #9b59b6, #8e44ad);">
                            <i class="fas fa-graduation-cap"></i>
                        </div>
                        <div class="activity-details">
                            <h4>Grades Approved</h4>
                            <p>Semester 2025-1 - Engineering Department</p>
                        </div>
                        <div class="activity-time">4 hours ago</div>
                    </div>
                </div>
            </section>
        </main>
    </div>

    <footer>
        <p>Registrar Dashboard &copy; 2025 Lich Gogo Excellence</p>
        <p>Version 2.1 | Last login today at 
        <?php
            date_default_timezone_set('Africa/Addis_Ababa');
            echo date('g:i A');
        ?>
        </p>
    </footer>

    <script>
        // Add interactive functionality
        document.addEventListener('DOMContentLoaded', function() {
            // Update welcome message based on time of day
            const hour = new Date().getHours();
            const greeting = document.querySelector('.header-greeting h1');
            
            if (hour < 12) {
                greeting.textContent = 'Good Morning, Registrar Office';
            } else if (hour < 17) {
                greeting.textContent = 'Good Afternoon, Registrar Office';
            } else {
                greeting.textContent = 'Good Evening, Registrar Office';
            }

            // Add logout confirmation
            document.getElementById('logoutBtn').addEventListener('click', function(e) {
                if (!confirm('Are you sure you want to logout?')) {
                    e.preventDefault();
                }
            });

            // Add hover effect to stat cards
            const statCards = document.querySelectorAll('.stat-card');
            statCards.forEach(card => {
                card.addEventListener('mouseenter', () => {
                    const icon = card.querySelector('.stat-icon');
                    icon.style.transform = 'scale(1.1)';
                });
                
                card.addEventListener('mouseleave', () => {
                    const icon = card.querySelector('.stat-icon');
                    icon.style.transform = 'scale(1)';
                });
            });
        });
    </script>
</body>
</html>