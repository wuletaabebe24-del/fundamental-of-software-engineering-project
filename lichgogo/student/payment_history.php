<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment History - Lich Gogo Excellence</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: Arial, sans-serif;
            background: #f8f9fa;
            color: #333;
        }
        
        /* Header */
        .header {
            background: white;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .header h1 {
            color: #2c3e50;
            font-size: 24px;
        }
        
        .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .user-avatar {
            width: 40px;
            height: 40px;
            background: #3498db;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
        }
        
        /* Dashboard Layout */
        .dashboard {
            display: flex;
            min-height: calc(100vh - 80px);
        }
        
        /* Sidebar */
        .sidebar {
            width: 200px;
            background: #2c3e50;
            color: white;
            padding: 20px 0;
        }
        
        .sidebar-menu {
            list-style: none;
        }
        
        .sidebar-menu li {
            margin-bottom: 5px;
        }
        
        .sidebar-menu a {
            display: block;
            padding: 12px 20px;
            color: #ecf0f1;
            text-decoration: none;
            font-size: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .sidebar-menu a:hover {
            background: #34495e;
        }
        
        .sidebar-menu a.active {
            background: #3498db;
            color: white;
        }
        
        /* Main Content */
        .main-content {
            flex: 1;
            padding: 20px;
        }
        
        /* Page Title */
        .page-title {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 30px;
        }
        
        .page-title h2 {
            color: #2c3e50;
            font-size: 22px;
        }
        
        .page-title i {
            color: #3498db;
            font-size: 24px;
        }
        
        /* Payment Summary */
        .payment-summary {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .summary-card {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            text-align: center;
        }
        
        .summary-card h3 {
            font-size: 32px;
            color: #2c3e50;
            margin-bottom: 5px;
        }
        
        .summary-card p {
            color: #7f8c8d;
            font-size: 14px;
        }
        
        .total-paid {
            border-top: 4px solid #2ecc71;
        }
        
        .pending {
            border-top: 4px solid #f39c12;
        }
        
        .overdue {
            border-top: 4px solid #e74c3c;
        }
        
        /* Payment History Table */
        .payment-history {
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        
        .table-header {
            background: #f8f9fa;
            padding: 15px 20px;
            border-bottom: 1px solid #eee;
        }
        
        .table-header h3 {
            color: #2c3e50;
            font-size: 18px;
        }
        
        .table-container {
            overflow-x: auto;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
        }
        
        thead {
            background: #f8f9fa;
        }
        
        th {
            padding: 15px;
            text-align: left;
            color: #2c3e50;
            font-weight: 600;
            border-bottom: 2px solid #eee;
        }
        
        td {
            padding: 15px;
            border-bottom: 1px solid #eee;
        }
        
        .status {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 500;
        }
        
        .status.paid {
            background: #d5f4e6;
            color: #27ae60;
        }
        
        .status.pending {
            background: #fef9e7;
            color: #f39c12;
        }
        
        .status.overdue {
            background: #fdeaea;
            color: #e74c3c;
        }
        
        .amount {
            font-weight: 600;
            color: #2c3e50;
        }
        
        .course-name {
            color: #3498db;
            font-weight: 500;
        }
        
        /* Filter Section */
        .filter-section {
            background: white;
            padding: 15px 20px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            margin-bottom: 20px;
            display: flex;
            gap: 15px;
            align-items: center;
        }
        
        .filter-group {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .filter-group label {
            color: #2c3e50;
            font-size: 14px;
        }
        
        .filter-group select {
            padding: 8px 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            background: white;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .dashboard {
                flex-direction: column;
            }
            
            .sidebar {
                width: 100%;
                padding: 10px 0;
            }
            
            .sidebar-menu {
                display: flex;
                flex-wrap: wrap;
                gap: 10px;
                padding: 0 10px;
            }
            
            .sidebar-menu li {
                margin-bottom: 0;
            }
            
            .payment-summary {
                grid-template-columns: 1fr;
            }
            
            .filter-section {
                flex-direction: column;
                align-items: stretch;
            }
            
            .filter-group {
                flex-direction: column;
                align-items: stretch;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="header">
        <h1>Payment History</h1>
        <div class="user-info">
            <div class="user-avatar"><?php echo strtoupper(substr($_SESSION['user_name'], 0, 1)); ?></div>
            <div>
                <p><strong><?php echo $_SESSION['user_name']; ?></strong></p>
                <p style="font-size: 13px; color: #7f8c8d;"><?php echo $_SESSION['user_email']; ?></p>
            </div>
        </div>
    </header>

    <!-- Dashboard -->
    <div class="dashboard">
        <!-- Sidebar -->
        <aside class="sidebar">
            <ul class="sidebar-menu">
                <li><a href="student-dashboard.php"><i class="fas fa-home"></i>Dashboard</a></li>
                <li><a href="View_all_course.php"><i class="fas fa-book"></i>My Courses</a></li>
                <li><a href="assessment.php"><i class="fas fa-tasks"></i>Assessments</a></li>
                <li><a href="grade_and_result.php"><i class="fas fa-chart-bar"></i>Grades</a></li>
                <li><a href="payment_history.php" class="active"><i class="fas fa-file-invoice-dollar"></i>Payments</a></li>
                <li><a href="../index.php"><i class="fas fa-sign-out-alt"></i>Logout</a></li>
            </ul>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <!-- Page Title -->
            <div class="page-title">
                <i class="fas fa-file-invoice-dollar"></i>
                <h2>Payment History & Transactions</h2>
            </div>

            <!-- Payment Summary -->
            <div class="payment-summary">
                <div class="summary-card total-paid">
                    <h3>$2,450</h3>
                    <p>Total Paid</p>
                </div>
                <div class="summary-card pending">
                    <h3>$500</h3>
                    <p>Pending Payment</p>
                </div>
                <div class="summary-card overdue">
                    <h3>$250</h3>
                    <p>Overdue</p>
                </div>
            </div>

            <!-- Filter Section -->
            <div class="filter-section">
                <div class="filter-group">
                    <label>Status:</label>
                    <select>
                        <option>All</option>
                        <option>Paid</option>
                        <option>Pending</option>
                        <option>Overdue</option>
                    </select>
                </div>
                <div class="filter-group">
                    <label>Course:</label>
                    <select>
                        <option>All Courses</option>
                        <option>Web Development</option>
                        <option>Data Science</option>
                        <option>Digital Marketing</option>
                    </select>
                </div>
            </div>

            <!-- Payment History Table -->
            <div class="payment-history">
                <div class="table-header">
                    <h3>Recent Transactions</h3>
                </div>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Description</th>
                                <th>Course</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Receipt</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>15 Jan 2024</td>
                                <td>Course Fee - Web Development</td>
                                <td class="course-name">Web Development</td>
                                <td class="amount">$800</td>
                                <td><span class="status paid">Paid</span></td>
                                <td><a href="#" style="color: #3498db; text-decoration: none;"><i class="fas fa-download"></i> Download</a></td>
                            </tr>
                            <tr>
                                <td>10 Jan 2024</td>
                                <td>Course Fee - Data Science</td>
                                <td class="course-name">Data Science</td>
                                <td class="amount">$650</td>
                                <td><span class="status paid">Paid</span></td>
                                <td><a href="#" style="color: #3498db; text-decoration: none;"><i class="fas fa-download"></i> Download</a></td>
                            </tr>
                            <tr>
                                <td>05 Jan 2024</td>
                                <td>Registration Fee</td>
                                <td class="course-name">All Courses</td>
                                <td class="amount">$100</td>
                                <td><span class="status paid">Paid</span></td>
                                <td><a href="#" style="color: #3498db; text-decoration: none;"><i class="fas fa-download"></i> Download</a></td>
                            </tr>
                            <tr>
                                <td>25 Dec 2023</td>
                                <td>Course Fee - Digital Marketing</td>
                                <td class="course-name">Digital Marketing</td>
                                <td class="amount">$500</td>
                                <td><span class="status pending">Pending</span></td>
                                <td><a href="#" style="color: #3498db; text-decoration: none;"><i class="fas fa-download"></i> Download</a></td>
                            </tr>
                            <tr>
                                <td>15 Dec 2023</td>
                                <td>Course Fee - Web Development</td>
                                <td class="course-name">Web Development</td>
                                <td class="amount">$400</td>
                                <td><span class="status overdue">Overdue</span></td>
                                <td><a href="#" style="color: #3498db; text-decoration: none;"><i class="fas fa-download"></i> Download</a></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

    <script>
        function setupPage() {
            // Set active menu
            var menuItems = document.querySelectorAll('.sidebar-menu a');
            for(var i = 0; i < menuItems.length; i++) {
                if(menuItems[i].href.includes('payment')) {
                    menuItems[i].classList.add('active');
                }
            }
            
            // Add logout confirmation
            var logoutLinks = document.querySelectorAll('a[href="../index.php"]');
            for(var j = 0; j < logoutLinks.length; j++) {
                logoutLinks[j].onclick = function() {
                    return confirm("Are you sure you want to logout?");
                };
            }
        }
        
        window.onload = setupPage;
    </script>
</body>
</html>