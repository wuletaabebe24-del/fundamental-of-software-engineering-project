<?php 
session_start();
require '../connection1.php';?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Verification Dashboard</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f5f5f5;
            display: flex;
        }

        .sidebar {
            width: 250px;
            background: #2c3e50;
            color: white;
            position: fixed;
            height: 100vh;
            padding: 20px 0;
        }

        .logo {
            text-align: center;
            padding: 20px;
            border-bottom: 1px solid #34495e;
        }

        .logo h2 {
            font-size: 22px;
        }

        .logo p {
            color: #bdc3c7;
            margin-top: 5px;
        }

        .sidebar-menu {
            list-style: none;
            padding: 20px;
        }

        .sidebar-menu li {
            margin: 5px 0;
        }

        .sidebar-menu a {
            color: white;
            text-decoration: none;
            padding: 12px 15px;
            display: block;
            border-radius: 5px;
        }

        .sidebar-menu a:hover {
            background: #34495e;
        }

        .sidebar-menu a.active {
            background: #3498db;
        }

        .main-content {
            margin-left: 250px;
            padding: 20px;
            width: 100%;
        }

        .header {
            background: white;
            padding: 20px;
            margin-bottom: 20px;
            border-radius: 5px;
        }

        .header h1 {
            color: #2c3e50;
            margin-bottom: 5px;
        }

        .header p {
            color: #666;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 20px;
        }

        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 5px;
        }

        .stat-card h3 {
            font-size: 28px;
            color: #2c3e50;
            margin-bottom: 5px;
        }

        .stat-card p {
            color: #666;
        }

        .stat-card.pending { border-color: #f39c12; }
        .stat-card.verified { border-color: #27ae60; }
        .stat-card.rejected { border-color: #e74c3c; }

        .table-container {
            background: white;
            padding: 20px;
            border-radius: 5px;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table th {
            background: #f8f9fa;
            padding: 12px;
            text-align: left;
            color: #2c3e50;
            border-bottom: 2px solid #eee;
        }

        table td {
            padding: 12px;
            border-bottom: 1px solid #eee;
        }

        table tr:hover {
            background: #f9f9f9;
        }

        .badge {
            padding: 4px 8px;
            border-radius: 3px;
            font-size: 12px;
            font-weight: bold;
        }

        .badge.pending { background: #fff3cd; color: #856404; }
        .badge.verified { background: #d4edda; color: #155724; }
        .badge.rejected { background: #f8d7da; color: #721c24; }

        .btn {
            padding: 6px 12px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            margin: 2px;
        }

        .btn-success {
            background: #27ae60;
            color: white;
        }

        .btn-danger {
            background: #e74c3c;
            color: white;
        }

        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            align-items: center;
            justify-content: center;
        }

        .modal-content {
            background: white;
            width: 90%;
            max-width: 500px;
            border-radius: 5px;
            padding: 20px;
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
        }

        .close-modal {
            background: none;
            border: none;
            font-size: 20px;
            cursor: pointer;
        }

        textarea {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
            margin-top: 10px;
        }

        .modal-footer {
            text-align: right;
            margin-top: 15px;
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                position: relative;
                height: auto;
            }
            
            .main-content {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <nav class="sidebar">
        <div class="logo">
            <h2>Admin Panel</h2>
            <p>Lich Gogo Excellence</p>
        </div>
        
        <ul class="sidebar-menu">
            <li><a href="admin-dashboard.php">Dashboard</a></li>
            <li><a href="manage_user.php">Manage Users</a></li>
            <li><a href="manage_privilege_dashboard.php">Manage Privileges</a></li>
            <li><a href="system_setting.php">System Settings</a></li>
            <li><a href="Verify_payment.php" class="active">Verify Payments</a></li>
            <li><a href="account_management_dashboard.php">My Account</a></li>
            <li><a href="../index.php">Logout</a></li>
        </ul>
    </nav>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Header -->
        <div class="header">
            <h1>Payment Verification</h1>
            <p>Review and verify payment transactions</p>
        </div>

        <!-- Stats -->
        <div class="stats">
            <div class="stat-card pending">
                <h3 id="pendingCount">24</h3>
                <p>Pending Payments</p>
            </div>
            <div class="stat-card verified">
                <h3 id="verifiedCount">156</h3>
                <p>Verified Payments</p>
            </div>
            <div class="stat-card rejected">
                <h3 id="rejectedCount">8</h3>
                <p>Rejected Payments</p>
            </div>
            <div class="stat-card">
                <h3 id="totalAmount">$12,450</h3>
                <p>Total Amount</p>
            </div>
        </div>
        
        <div class="table-container">
            <h3>Payment Transactions</h3>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>User</th>
                        <th>Amount</th>
                        <th>Method</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                  <tbody>
                     <?php 
                     $sql="select * from payments";
                     $query_run=mysqli_query($connect,$sql);
                     while($row = mysqli_fetch_assoc($query_run)): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($row['id']); ?></td>
                                    <td><?php echo htmlspecialchars($row['student_id']); ?></td>
                                    <td><?php echo htmlspecialchars($row['amount']); ?></td>
                                    <td><?php echo $row['payment_method']; ?></td>
                                    <td><?php echo $row['payment_date']; ?></td>
                                    <td>
                                        <span class="status-badge status-<?php echo strtolower($row['status']); ?>">
                                            <?php echo $row['status']; ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="action-btns">
                                            <?php if($row['status'] == 'pending'): ?>
                                                <a href="approve_payment.php?id=<?php echo $row['id']; ?>" class="btn btn-approve">
                                                    <i class="fas fa-check-circle"></i> verify
                                                </a>
                                            <?php endif; ?>
                                            <a href="reject_and_delete_payment.php?id=<?php echo $row['id']; ?>" 
                                               class="btn btn-reject"
                                               onclick="return confirm('Are you sure you want to reject this user?')">
                                                <i class="fas fa-times-circle"></i> Reject
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
            </table>
        </div>
    </div>
</body>
</html>