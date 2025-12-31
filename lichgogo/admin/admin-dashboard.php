<?php
session_start();
 require"../connection1.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }
        
        body {
            background-color: #f5f5f5;
        }
        
        /* ======== SIDEBAR ======== */
        .sidebar {
            width: 250px;
            background-color: #2c3e50;
            position: fixed;
            height: 100vh;
            left: 0;
            top: 0;
            padding-top: 20px;
        }
        
        .sidebar h2 {
            color: white;
            text-align: center;
            padding: 20px;
            border-bottom: 1px solid #34495e;
        }
        
        .menu-list {
            list-style: none;
            padding: 20px 0;
        }
        
        .menu-list li {
            margin: 5px 0;
        }
        
        .menu-list a {
            color: white;
            text-decoration: none;
            padding: 12px 20px;
            display: block;
            transition: 0.3s;
        }
        
        .menu-list a:hover {
            background-color: #34495e;
        }
        
        .menu-list a.active {
            background-color: #3498db;
            border-left: 4px solid white;
        }
        
        .menu-list i {
            width: 25px;
        }
        
        /* ======== MAIN CONTENT ======== */
        .main-content {
            margin-left: 250px;
            padding: 20px;
        }
        
        /* ======== HEADER ======== */
        .header {
            background-color: white;
            padding: 20px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        
        .header h1 {
            color: #2c3e50;
        }
        
        /* ======== STATS CARDS ======== */
        .stats-container {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .card {
            background-color: white;
            padding: 20px;
            border-radius: 5px;
            text-align: center;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        
        .card i {
            font-size: 30px;
            margin-bottom: 10px;
        }
        
        .card h3 {
            font-size: 24px;
            color: #2c3e50;
        }
        
        .card p {
            color: #7f8c8d;
        }
        
        /* ======== QUICK ACTIONS ======== */
        .quick-actions {
            margin-bottom: 30px;
        }
        
        .section-title {
            color: #2c3e50;
            margin-bottom: 20px;
            font-size: 22px;
        }
        
        .actions-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
        }
        
        .action-box {
            background-color: white;
            padding: 20px;
            border-radius: 5px;
            text-align: center;
            cursor: pointer;
            transition: 0.3s;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        
        .action-box:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        
        .action-box i {
            font-size: 30px;
            margin-bottom: 10px;
        }
        
        .action-box h3 {
            color: #2c3e50;
            margin-bottom: 5px;
        }
        
        .action-box p {
            color: #7f8c8d;
            font-size: 14px;
        }
        
        /* Color for different action boxes */
        .action-box:nth-child(1) i { color: #3498db; }
        .action-box:nth-child(2) i { color: #2ecc71; }
        .action-box:nth-child(3) i { color: #f39c12; }
        .action-box:nth-child(4) i { color: #9b59b6; }
        .action-box:nth-child(5) i { color: #1abc9c; }
        .action-box:nth-child(6) i { color: #e74c3c; }
        
        /* ======== RESPONSIVE ======== */
        @media (max-width: 768px) {
            .sidebar {
                width: 200px;
            }
            
            .main-content {
                margin-left: 200px;
            }
            
            .stats-container {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .actions-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }
        
        @media (max-width: 480px) {
            .sidebar {
                width: 100%;
                position: relative;
                height: auto;
            }
            
            .main-content {
                margin-left: 0;
            }
            
            .stats-container {
                grid-template-columns: 1fr;
            }
            
            .actions-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <h2>Admin Panel</h2>
        <ul class="menu-list">
            <li><a href="admin-dashboard.php" class="active"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
            <li><a href="manage_user.php"><i class="fas fa-users-cog"></i> Manage Users</a></li>
            <li><a href="manage_privilege_dashboard.php"><i class="fas fa-user-shield"></i> Manage Privileges</a></li>
            <li><a href="system_setting.php"><i class="fas fa-cogs"></i> System Settings</a></li>
            <li><a href="Verify_payment.php"><i class="fas fa-money-check-alt"></i> Verify Payments</a></li>
            <li><a href="account_management_dashboard.php"><i class="fas fa-user-circle"></i> Account Management</a></li>
            <li><a href="../index.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Header -->
        <div class="header">
            <h1>Admin Dashboard</h1>
            <p>Welcome back, <?php echo $_SESSION['user_name'];?></p>
        </div>

        <!-- Statistics Cards -->
        <div class="stats-container">
            <div class="card">
                <i class="fas fa-users" style="color: #3498db;"></i>
                <h3><?php
                    $sql="SELECT * FROM users WHERE role='student'";
                    $query_run=mysqli_query($connect,$sql);
                    echo mysqli_num_rows($query_run) ?: '0';
                ?></h3>
                <p>Students</p>
            </div>
            <div class="card">
                <i class="fas fa-chalkboard-teacher" style="color: #2ecc71;"></i>
                <h3><?php
                    $sql="SELECT * FROM users WHERE role='Instructor'";
                    $query_run=mysqli_query($connect,$sql);
                    echo mysqli_num_rows($query_run) ?: '0';
                ?></h3>
                <p>Instructors</p>
            </div>
            <div class="card">
                <i class="fas fa-book" style="color: #f39c12;"></i>
                <h3>78</h3>
                <p>Courses</p>
            </div>
            <div class="card">
                <i class="fas fa-credit-card" style="color: #e74c3c;"></i>
                <h3>8</h3>
                <p>Payments</p>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="quick-actions">
            <h2 class="section-title">Quick Actions</h2>
            <div class="actions-grid">
                <div class="action-box" onclick="window.location.href='manage_user.php'">
                    <i class="fas fa-user-plus"></i>
                    <h3>Add User</h3>
                    <p>Create new account</p>
                </div>
                <div class="action-box" onclick="window.location.href='Verify_payment.php'">
                    <i class="fas fa-money-check-alt"></i>
                    <h3>Verify Payments</h3>
                    <p>Check payments status</p>
                </div>
                <div class="action-box" onclick="window.location.href='system_setting.php'">
                    <i class="fas fa-cogs"></i>
                    <h3>Settings</h3>
                    <p>System configuration</p>
                </div>
                <div class="action-box" onclick="window.location.href='manage_privilege_dashboard.php'">
                    <i class="fas fa-user-shield"></i>
                    <h3>Privileges</h3>
                    <p>Manage user permissions</p>
                </div>
                <div class="action-box" onclick="window.location.href='account_management_dashboard.php'">
                    <i class="fas fa-user-circle"></i>
                    <h3>Accounts</h3>
                    <p>Manage user accounts</p>
                </div>
                <div class="action-box" onclick="alert('Reports feature would be implemented here')">
                    <i class="fas fa-chart-bar"></i>
                    <h3>Reports</h3>
                    <p>Generate analytics</p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>