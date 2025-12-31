<?php 
require "../connection1.php";
session_start();

// Check if user is logged in
if(!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enrollment Management System | Registrar Panel</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #2c3e50;
            --secondary-color: #3498db;
            --success-color: #27ae60;
            --warning-color: #f39c12;
            --danger-color: #e74c3c;
            --light-color: #ecf0f1;
            --dark-color: #2c3e50;
            --gray-color: #95a5a6;
            --shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
            --transition: all 0.3s ease;
            --border-radius: 10px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
            line-height: 1.6;
            color: #333;
            background-color: #f5f7fa;
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* Header Styles */
        header {
            background: linear-gradient(135deg, var(--primary-color) 0%, #1a2530 100%);
            color: white;
            padding: 40px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .logo {
            color: var(--secondary-color);
            margin-right: 10px;
        }

        .header-content h1 {
            font-size: 1.8rem;
            font-weight: 600;
            display: flex;
            align-items: center;
        }

        .nav-links {
            display: flex;
            gap: 1.5rem;
            align-items: center;
        }

        .nav-links li {
            list-style: none;
        }

        .nav-links a {
            color: white;
            text-decoration: none;
            padding: 0.75rem 1.5rem;
            border-radius: var(--border-radius);
            display: flex;
            align-items: center;
            gap: 8px;
            transition: var(--transition);
            background: rgba(255, 255, 255, 0.1);
        }

        .nav-links a:hover {
            background: rgba(255, 255, 255, 0.2);
            transform: translateY(-2px);
        }

        .nav-links a i {
            font-size: 1.1rem;
        }

        /* Stats Cards */
        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin: 2rem 0;
        }

        .stat-card {
            background: white;
            padding: 1.5rem;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            display: flex;
            align-items: center;
            gap: 1rem;
            transition: var(--transition);
            border-left: 5px solid transparent;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        }

        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: white;
        }

        .pending-icon { background: linear-gradient(135deg, var(--warning-color), #e67e22); }
        .approved-icon { background: linear-gradient(135deg, var(--success-color), #219653); }
        .rejected-icon { background: linear-gradient(135deg, var(--danger-color), #c0392b); }
        .instructors-icon { background: linear-gradient(135deg, var(--secondary-color), #2980b9); }

        .stat-info h3 {
            font-size: 2.5rem;
            margin-bottom: 0.25rem;
            color: var(--primary-color);
            font-weight: 700;
        }

        .stat-info p {
            color: #666;
            font-size: 0.95rem;
        }

        /* Search Bar */
        .search-container {
            margin: 1.5rem 0;
            position: relative;
        }

        .search-form {
            display: flex;
            max-width: 500px;
            box-shadow: var(--shadow);
            border-radius: var(--border-radius);
            overflow: hidden;
        }

        .search-input {
            flex: 1;
            padding: 0.75rem 1.5rem;
            border: 2px solid var(--secondary-color);
            border-right: none;
            font-size: 1rem;
            outline: none;
            transition: var(--transition);
        }

        .search-input:focus {
            background-color: #f8f9fa;
        }

        .search-btn {
            background: var(--secondary-color);
            color: white;
            border: none;
            padding: 0 1.5rem;
            cursor: pointer;
            transition: var(--transition);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .search-btn:hover {
            background: #2980b9;
        }

        .search-btn i {
            font-size: 1.2rem;
        }

        /* Tabs */
        .tabs {
            display: flex;
            gap: 1px;
            background: #e0e0e0;
            border-radius: var(--border-radius) var(--border-radius) 0 0;
            overflow: hidden;
            margin-top: 2rem;
        }

        .tab {
            flex: 1;
            padding: 1.25rem 1.5rem;
            background: #f8f9fa;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            font-weight: 500;
            color: #666;
            transition: var(--transition);
            border-bottom: 3px solid transparent;
        }

        .tab:hover {
            background: white;
            color: var(--primary-color);
        }

        .tab.active {
            background: white;
            color: var(--primary-color);
            border-bottom: 3px solid var(--secondary-color);
        }

        .tab i {
            font-size: 1.1rem;
        }

        /* Tab Content */
        .tab-content {
            display: none;
            background: white;
            padding: 2rem;
            border-radius: 0 0 var(--border-radius) var(--border-radius);
            box-shadow: var(--shadow);
            margin-bottom: 2rem;
        }

        .tab-content.active {
            display: block;
            animation: fadeIn 0.5s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .section-title {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 1.5rem;
            color: var(--primary-color);
            font-size: 1.5rem;
        }

        .section-title i {
            color: var(--secondary-color);
        }

        /* Tables */
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 1rem 0;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            border-radius: var(--border-radius);
            overflow: hidden;
        }

        thead {
            background: linear-gradient(135deg, var(--primary-color), #1a2530);
            color: white;
        }

        th {
            padding: 1rem;
            text-align: left;
            font-weight: 600;
            font-size: 0.95rem;
        }

        tbody tr {
            border-bottom: 1px solid #eee;
            transition: var(--transition);
        }

        tbody tr:hover {
            background-color: #f8f9fa;
        }

        td {
            padding: 0.75rem 1rem;
            color: #555;
        }

        /* Action Buttons */
        .action-btns {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
        }

        .btn {
            padding: 0.5rem 1rem;
            border-radius: 6px;
            border: none;
            cursor: pointer;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: var(--transition);
            text-decoration: none;
            font-size: 0.9rem;
        }

        .btn-approve {
            background: var(--success-color);
            color: white;
        }

        .btn-approve:hover {
            background: #219653;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(39, 174, 96, 0.3);
        }

        .btn-reject {
            background: var(--danger-color);
            color: white;
        }

        .btn-reject:hover {
            background: #c0392b;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(231, 76, 60, 0.3);
        }

        .btn-remove {
            background: var(--warning-color);
            color: white;
        }

        .btn-remove:hover {
            background: #e67e22;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(243, 156, 18, 0.3);
        }

        /* Status Badges */
        .status-badge {
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 500;
            display: inline-block;
        }

        .status-pending {
            background: #fff3cd;
            color: #856404;
        }

        .status-active {
            background: #d1ecf1;
            color: #0c5460;
        }

        .status-inactive {
            background: #f8d7da;
            color: #721c24;
        }

        /* Form Styles */
        .form-container {
            max-width: 800px;
            margin: 0 auto;
        }

        .form-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 1.5rem;
        }

        .form-group {
            display: flex;
            flex-direction: column;
        }

        .form-group label {
            margin-bottom: 0.5rem;
            font-weight: 500;
            color: var(--primary-color);
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .form-group label:after {
            content: "*";
            color: var(--danger-color);
            margin-left: 4px;
        }

        .form-group input,
        .form-group select {
            padding: 0.75rem;
            border: 2px solid #e0e0e0;
            border-radius: 6px;
            font-size: 1rem;
            transition: var(--transition);
        }

        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: var(--secondary-color);
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
        }

        .btn-add {
            background: linear-gradient(135deg, var(--secondary-color), #2980b9);
            color: white;
            padding: 0.75rem 2rem;
            font-size: 1rem;
            margin-top: 1rem;
            width: 100%;
        }

        .btn-add:hover {
            background: linear-gradient(135deg, #2980b9, #21618c);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(52, 152, 219, 0.3);
        }

        /* Notification */
        .notification {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 1rem 1.5rem;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            display: flex;
            align-items: center;
            gap: 10px;
            z-index: 1001;
            animation: slideIn 0.3s ease;
            max-width: 400px;
        }

        @keyframes slideIn {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }

        .notification.success {
            background: #d4edda;
            color: #155724;
            border-left: 4px solid #28a745;
        }

        .notification.error {
            background: #f8d7da;
            color: #721c24;
            border-left: 4px solid #dc3545;
        }

        .notification.warning {
            background: #fff3cd;
            color: #856404;
            border-left: 4px solid #ffc107;
        }

        .notification.info {
            background: #d1ecf1;
            color: #0c5460;
            border-left: 4px solid #17a2b8;
        }

        /* Footer */
        footer {
            text-align: center;
            padding: 2rem;
            margin-top: 3rem;
            color: #666;
            border-top: 1px solid #e0e0e0;
            background: white;
            border-radius: var(--border-radius);
            box-shadow: 0 -4px 12px rgba(0,0,0,0.05);
        }

        footer p {
            margin: 0.5rem 0;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .header-content {
                flex-direction: column;
                text-align: center;
            }
            
            .nav-links {
                justify-content: center;
                flex-wrap: wrap;
            }
            
            .tabs {
                flex-direction: column;
            }
            
            .tab {
                padding: 1rem;
            }
            
            .form-row {
                grid-template-columns: 1fr;
            }
            
            table {
                display: block;
                overflow-x: auto;
            }
            
            .action-btns {
                flex-direction: column;
                align-items: stretch;
            }
            
            .btn {
                justify-content: center;
            }
        }

        /* Loading Animation */
        .loading {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 3px solid #f3f3f3;
            border-top: 3px solid var(--secondary-color);
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        /* Search Results */
        .search-results {
            margin: 1rem 0;
            border: 2px solid #e0e0e0;
            border-radius: var(--border-radius);
            overflow: hidden;
            animation: fadeIn 0.5s ease;
        }

        .search-results-header {
            background: #f8f9fa;
            padding: 1rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #e0e0e0;
        }

        .search-results-header h3 {
            color: var(--primary-color);
            font-size: 1.1rem;
        }

        .close-results {
            background: none;
            border: none;
            color: #666;
            cursor: pointer;
            font-size: 1.2rem;
            transition: var(--transition);
            padding: 0.25rem;
        }

        .close-results:hover {
            color: var(--danger-color);
            transform: scale(1.1);
        }
    </style>
</head>
<body>
    <div class="container">
        <header style="margin-left: -200px; margin-right: -20px; ">
            <div class="header-content">
                <h1><i class="fas fa-university logo" style="margin-left: 200px;"></i> Enrollment Management System</h1>
                <ul class="nav-links">
                    <li><a href="registrar-dashboard.php"><i class="fas fa-tachometer-alt"></i>Dashboard</a></li>
                    <li><a href="../index.php" id="logoutBtn"><i class="fas fa-sign-out-alt"></i>Logout</a></li>
                </ul>
            </div>
        </header>

        <!-- Stats Overview -->
        <div class="stats">
            <div class="stat-card pending">
                <div class="stat-icon pending-icon">
                    <i class="fas fa-clock"></i>
                </div>
                <div class="stat-info">
                    <h3 id="pending-count">
                        <?php
                        $query = "SELECT * FROM users WHERE status='pending'";
                        $query_run = mysqli_query($connect, $query);
                        echo mysqli_num_rows($query_run) ?: '0';
                        ?>
                    </h3>
                    <p>Pending Enrollments</p>
                </div>
            </div>
            <div class="stat-card approved">
                <div class="stat-icon approved-icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="stat-info">
                    <h3 id="approved-count">
                        <?php
                        $query = "SELECT * FROM users WHERE status='Active' AND role='student'";
                        $query_run = mysqli_query($connect, $query);
                        echo mysqli_num_rows($query_run) ?: '0';
                        ?>
                    </h3>
                    <p>Approved Enrollments</p>
                </div>
            </div>
            <div class="stat-card instructors">
                <div class="stat-icon instructors-icon">
                    <i class="fas fa-chalkboard-teacher"></i>
                </div>
                <div class="stat-info">
                    <h3 id="instructor-count">
                        <?php
                        $query = "SELECT * FROM users WHERE role='instructor'";
                        $query_run = mysqli_query($connect, $query);
                        echo mysqli_num_rows($query_run) ?: '0';
                        ?>
                    </h3>
                    <p>Registered Instructors</p>
                </div>
            </div>
        </div>

        <!-- Search Bar -->
        <div class="search-container">
            <form method="POST" class="search-form">
                <input type="text" name="input" placeholder="Search by ID, Name or Email..." 
                       class="search-input" value="<?php echo isset($_POST['input']) ? htmlspecialchars($_POST['input']) : ''; ?>">
                <button type="submit" name="search" class="search-btn">
                    Search
                </button>
            </form>
        </div>

        <?php if(isset($_POST['search'])): ?>
            <?php
            $search = mysqli_real_escape_string($connect, $_POST['input']);
            $sql = "SELECT * FROM users WHERE id='$search' OR full_name LIKE '%$search%' OR email='$search'";
            $query_run = mysqli_query($connect, $sql);
            
            if($query_run && mysqli_num_rows($query_run) > 0): ?>
                <div class="search-results">
                    <div class="search-results-header">
                        <h3>Search Results (<?php echo mysqli_num_rows($query_run); ?>)</h3>
                        <button class="close-results" onclick="this.parentElement.parentElement.style.display='none'">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Department</th>
                                <th>Applied Date</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($row = mysqli_fetch_assoc($query_run)): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($row['id']); ?></td>
                                    <td><?php echo htmlspecialchars($row['full_name']); ?></td>
                                    <td><?php echo htmlspecialchars($row['department']); ?></td>
                                    <td><?php echo date('M d, Y', strtotime($row['created_at'])); ?></td>
                                    <td>
                                        <span class="status-badge status-<?php echo strtolower($row['status']); ?>">
                                            <?php echo $row['status']; ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="action-btns">
                                            <?php if($row['status'] == 'pending'): ?>
                                                <a href="aprove.php?id=<?php echo $row['id']; ?>" class="btn btn-approve">
                                                    <i class="fas fa-check-circle"></i> Approve
                                                </a>
                                            <?php endif; ?>
                                            <a href="delete.php?id=<?php echo $row['id']; ?>" 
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
            <?php else: ?>
                <div class="notification error">
                    <i class="fas fa-exclamation-circle"></i>
                    <span>No users found matching your search criteria.</span>
                </div>
            <?php endif; ?>
        <?php endif; ?>

        <!-- Tabs Navigation -->
        <div class="tabs">
            <div class="tab active" data-tab="enrollments">
                <i class="fas fa-user-graduate"></i> Manage Enrollments
            </div>
            <div class="tab" data-tab="instructors">
                <i class="fas fa-chalkboard-teacher"></i> Manage Instructors
            </div>
            <div class="tab" data-tab="add-instructor">
                <i class="fas fa-user-plus"></i> Register Instructor
            </div>
        </div>

        <!-- Enrollments Tab -->
        <div class="tab-content active" id="enrollments">
            <h2 class="section-title"><i class="fas fa-user-graduate"></i> Student Enrollment Requests</h2>
            <table>
                <thead>
                    <tr>
                        <th>Student ID</th>
                        <th>Student Name</th>
                        <th>Department</th>
                        <th>Applied Date</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql = "SELECT * FROM users WHERE role='student' ORDER BY created_at DESC";
                    $query_run = mysqli_query($connect, $sql);
                    
                    while($row = mysqli_fetch_assoc($query_run)): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['id']); ?></td>
                            <td><?php echo htmlspecialchars($row['full_name']); ?></td>
                            <td><?php echo htmlspecialchars($row['department']); ?></td>
                            <td><?php echo date('M d, Y', strtotime($row['created_at'])); ?></td>
                            <td>
                                <span class="status-badge status-<?php echo strtolower($row['status']); ?>">
                                    <?php echo $row['status']; ?>
                                </span>
                            </td>
                            <td>
                                <div class="action-btns">
                                    <?php if($row['status'] == 'pending'): ?>
                                        <a href="aprove.php?id=<?php echo $row['id']; ?>" class="btn btn-approve">
                                            <i class="fas fa-check-circle"></i> Approve
                                        </a>
                                    <?php endif; ?>
                                    <a href="delete.php?id=<?php echo $row['id']; ?>" 
                                       class="btn btn-reject"
                                       onclick="return confirm('Are you sure you want to reject this enrollment?')">
                                        <i class="fas fa-times-circle"></i> Reject
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

        <!-- Instructors Tab -->
        <div class="tab-content" id="instructors">
            <h2 class="section-title"><i class="fas fa-chalkboard-teacher"></i> Registered Instructors</h2>
            <table>
                <thead>
                    <tr>
                        <th>Instructor ID</th>
                        <th>Instructor Name</th>
                        <th>Department</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql = "SELECT * FROM users WHERE role='instructor' ORDER BY created_at DESC";
                    $query_run = mysqli_query($connect, $sql);
                    
                    while($row = mysqli_fetch_assoc($query_run)): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['id']); ?></td>
                            <td><?php echo htmlspecialchars($row['full_name']); ?></td>
                            <td><?php echo htmlspecialchars($row['department']); ?></td>
                            <td><?php echo htmlspecialchars($row['email']); ?></td>
                            <td><?php echo htmlspecialchars($row['phone']); ?></td>
                            <td>
                                <a href="delete.php?id=<?php echo $row['id']; ?>" 
                                   class="btn btn-remove"
                                   onclick="return confirm('Are you sure you want to remove this instructor?')">
                                    <i class="fas fa-trash-alt"></i> Remove
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

        <!-- Add Instructor Tab -->
        <div class="tab-content" id="add-instructor">
            <h2 class="section-title"><i class="fas fa-user-plus"></i> Register New Instructor</h2>
            <div class="form-container">
                <form id="instructor-form" method="POST">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="fullname">Full Name</label>
                            <input type="text" id="fullname" name="fullname" required>
                        </div>
                        <div class="form-group">
                            <label for="username">Username</label>
                            <input type="text" id="username" name="username" required>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="email">Email Address</label>
                            <input type="email" id="email" name="email" required>
                        </div>
                        <div class="form-group">
                            <label for="phone">Phone Number</label>
                            <input type="tel" id="phone" name="phone" required>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="pwd">Password</label>
                            <input type="password" id="pwd" name="pwd" required>
                        </div>
                        <div class="form-group">
                            <label for="confirmpwd">Confirm Password</label>
                            <input type="password" id="confirmpwd" name="confirmpwd" required>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="gender">Gender</label>
                            <select id="gender" name="gender" required>
                                <option value="">Select Gender</option>
                                <option value="Male">Male</option>
                                <option value="Female">Female</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="dpt">Department</label>
                            <input type="text" id="dpt" name="dpt" required placeholder="Enter department">
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="address">Address</label>
                            <input type="text" id="address" name="address" required>
                        </div>
                    </div>
                    <input type="hidden" name="role" value="instructor">
                    <button type="submit" name="register" class="btn btn-add">
                        <i class="fas fa-plus-circle"></i> Register Instructor
                    </button>
                </form>
            </div>
        </div>

        <?php
        if(isset($_POST['register'])) {
            $fullname = mysqli_real_escape_string($connect, $_POST['fullname']);
            $username = mysqli_real_escape_string($connect, $_POST['username']);
            $email = mysqli_real_escape_string($connect, $_POST['email']);
            $phone = mysqli_real_escape_string($connect, $_POST['phone']);
            $gender = mysqli_real_escape_string($connect, $_POST['gender']);
            $role = mysqli_real_escape_string($connect, $_POST['role']);
            $address = mysqli_real_escape_string($connect, $_POST['address']);
            $pwd = mysqli_real_escape_string($connect, $_POST['pwd']);
            $confirmpwd = mysqli_real_escape_string($connect, $_POST['confirmpwd']);
            $dpt = mysqli_real_escape_string($connect, $_POST['dpt']);
            
            // Validate passwords match
            if($pwd !== $confirmpwd) {
                echo '<div class="notification error">
                        <i class="fas fa-exclamation-circle"></i>
                        <span>Passwords do not match!</span>
                      </div>';
            } else {
                // Check if user already exists
                $check_sql = "SELECT * FROM users WHERE email='$email' OR username='$username'";
                $check_result = mysqli_query($connect, $check_sql);
                
                if(mysqli_num_rows($check_result) > 0) {
                    echo '<div class="notification warning">
                            <i class="fas fa-exclamation-triangle"></i>
                            <span>User with this email or username already exists!</span>
                          </div>';
                } else {
                    // Hash password
                    $hashed_pwd = password_hash($pwd, PASSWORD_DEFAULT);
                    
                    $insert_sql = "INSERT INTO users (username, password, email, full_name, role, phone, address, status, gender, department) 
                                   VALUES ('$username', '$hashed_pwd', '$email', '$fullname', '$role', '$phone', '$address', 'Active', '$gender', '$dpt')";
                    
                    if(mysqli_query($connect, $insert_sql)) {
                        echo '<div class="notification success">
                                <i class="fas fa-check-circle"></i>
                                <span>Instructor registered successfully!</span>
                              </div>';
                    } else {
                        echo '<div class="notification error">
                                <i class="fas fa-exclamation-circle"></i>
                                <span>Registration failed: ' . mysqli_error($connect) . '</span>
                              </div>';
                    }
                }
            }
        }
        ?>

        <footer>
            <p>Enrollment Management System &copy; 2023 | Registrar Panel v2.1</p>
            <p>Manage enrollment here</p>
        </footer>
    </div>

    <script>
        // Tab Switching
        document.addEventListener('DOMContentLoaded', function() {
            // Tab functionality
            const tabs = document.querySelectorAll('.tab');
            tabs.forEach(tab => {
                tab.addEventListener('click', function() {
                    // Remove active class from all tabs and contents
                    document.querySelectorAll('.tab').forEach(t => t.classList.remove('active'));
                    document.querySelectorAll('.tab-content').forEach(c => c.classList.remove('active'));
                    
                    // Add active class to clicked tab
                    this.classList.add('active');
                    
                    // Show corresponding content
                    const tabId = this.getAttribute('data-tab');
                    document.getElementById(tabId).classList.add('active');
                });
            });
            
            // Form validation
            const form = document.getElementById('instructor-form');
            if(form) {
                form.addEventListener('submit', function(e) {
                    const pwd = document.getElementById('pwd').value;
                    const confirmpwd = document.getElementById('confirmpwd').value;
                    
                    if(pwd !== confirmpwd) {
                        e.preventDefault();
                        showNotification('Passwords do not match!', 'error');
                    }
                });
            }
            
            // Auto-hide notifications after 5 seconds
            const notifications = document.querySelectorAll('.notification');
            notifications.forEach(notification => {
                setTimeout(() => {
                    notification.style.transition = 'opacity 0.5s ease';
                    notification.style.opacity = '0';
                    setTimeout(() => notification.remove(), 500);
                }, 5000);
            });
        });
        
        // Show notification function
        function showNotification(message, type = 'info') {
            const notification = document.createElement('div');
            notification.className = `notification ${type}`;
            notification.innerHTML = `
                <i class="fas fa-${getNotificationIcon(type)}"></i>
                <span>${message}</span>
            `;
            
            document.body.appendChild(notification);
            
            // Auto-remove after 5 seconds
            setTimeout(() => {
                notification.style.transition = 'opacity 0.5s ease';
                notification.style.opacity = '0';
                setTimeout(() => notification.remove(), 500);
            }, 5000);
        }
        
        function getNotificationIcon(type) {
            switch(type) {
                case 'success': return 'check-circle';
                case 'error': return 'exclamation-circle';
                case 'warning': return 'exclamation-triangle';
                default: return 'info-circle';
            }
        }
    </script>
</body>
</html>