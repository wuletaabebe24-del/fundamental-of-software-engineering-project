<?php 
session_start();
require '../connection1.php'

 ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Basic Reset */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        /* Body and Font */
        body {
            font-family: Arial, Helvetica, sans-serif;
            background-color: #f0f2f5;
            color: #333;
            line-height: 1.6;
        }
        
        /* Sidebar - Simple and Clean */
        .sidebar {
            width: 250px;
            background-color: #2c3e50;
            position: fixed;
            height: 100%;
            left: 0;
            top: 0;
            z-index: 100;
        }
        
        .logo {
            padding: 20px;
            text-align: center;
            background-color: #34495e;
            border-bottom: 1px solid #3c4c61;
        }
        
        .logo h2 {
            color: white;
            font-size: 22px;
        }
        
        .logo i {
            color: #3498db;
            margin-right: 10px;
        }
        
        .nav-links {
            list-style: none;
            padding: 20px 0;
        }
        
        .nav-links li {
            margin-bottom: 5px;
        }
        
        .nav-links a {
            color: #ecf0f1;
            text-decoration: none;
            padding: 15px 25px;
            display: block;
            border-left: 4px solid transparent;
            transition: all 0.3s;
        }
        
        .nav-links a:hover {
            background-color: #34495e;
            color: #3498db;
            border-left-color: #3498db;
        }
        
        .nav-links a.active {
            background-color: #34495e;
            color: #3498db;
            border-left-color: #3498db;
            font-weight: bold;
        }
        
        .nav-links i {
            width: 25px;
            text-align: center;
            margin-right: 10px;
        }
        
        .nav-links a#logoutBtn {
            color: #e74c3c;
        }
        
        /* Main Content Area */
        .main-content {
            margin-left: 250px;
            padding: 20px;
        }
        
        /* Header */
        .header {
            background-color: white;
            padding: 20px;
            border-radius: 5px;
            margin-bottom: 20px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        
        .header h1 {
            color: #2c3e50;
            font-size: 28px;
            margin-bottom: 10px;
        }
        
        .header h1 i {
            color: #3498db;
            margin-right: 10px;
        }
        
        .header p {
            color: #7f8c8d;
            font-size: 16px;
        }
        
        /* Control Panel */
        .control-panel {
            background-color: white;
            padding: 20px;
            border-radius: 5px;
            margin-bottom: 20px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        
        .control-panel h3 {
            color: #2c3e50;
            margin-bottom: 20px;
            font-size: 20px;
        }
        
        .control-panel h3 i {
            color: #3498db;
            margin-right: 10px;
        }
        
        /* Role Buttons - Easy to Understand */
        .role-buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 20px;
        }
        
        .role-btn {
            padding: 12px 20px;
            background-color: #ecf0f1;
            border: 2px solid #bdc3c7;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
            color: #2c3e50;
            transition: all 0.3s;
        }
        
        .role-btn:hover {
            background-color: #3498db;
            color: white;
            border-color: #3498db;
        }
        
        .role-btn.active {
            background-color: #3498db;
            color: white;
            border-color: #3498db;
        }
        
        .role-btn i {
            margin-right: 8px;
        }
        
        /* Action Buttons */
        .action-buttons {
            margin-top: 20px;
        }
        
        .btn {
            padding: 12px 25px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
            margin-right: 10px;
            transition: all 0.3s;
        }
        
        .btn-success {
            background-color: #2ecc71;
            color: white;
        }
        
        .btn-success:hover {
            background-color: #27ae60;
        }
        
        .btn-primary {
            background-color: #3498db;
            color: white;
        }
        
        .btn-primary:hover {
            background-color: #2980b9;
        }
        
        .btn-danger {
            background-color: #e74c3c;
            color: white;
        }
        
        .btn-danger:hover {
            background-color: #c0392b;
        }
        
        /* User Sections */
        .user-section {
            background-color: white;
            padding: 20px;
            border-radius: 5px;
            margin-top: 20px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            display: none;
        }
        
        #all-users-section {
            display: block;
        }
        
        .section-header {
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 1px solid #ecf0f1;
        }
        
        .section-header h2 {
            color: #2c3e50;
            font-size: 22px;
            margin-bottom: 15px;
        }
        
        .section-header h2 i {
            color: #3498db;
            margin-right: 10px;
        }
        
        /* Tables - Simple and Clean */
        table {
            width: 100%;
            border-collapse: collapse;
            background-color: white;
        }
        
        table th {
            background-color: #34495e;
            color: white;
            padding: 12px;
            text-align: left;
            font-weight: bold;
            border: 1px solid #2c3e50;
        }
        
        table td {
            padding: 12px;
            border: 1px solid #ecf0f1;
            color: #2c3e50;
        }
        
        table tr:hover {
            background-color: #f8f9fa;
        }
        
        table td a {
            color: white;
            text-decoration: none;
            padding: 6px 12px;
            border-radius: 3px;
            margin-right: 5px;
            font-size: 14px;
        }
        
        table td a:first-child {
            background-color: #3498db;
        }
        
        table td a:first-child:hover {
            background-color: #2980b9;
        }
        
        table td a:last-child {
            background-color: #e74c3c;
        }
        
        table td a:last-child:hover {
            background-color: #c0392b;
        }
        
        /* Status Badges */
        .status-active {
            color: #27ae60;
            font-weight: bold;
        }
        
        .status-inactive {
            color: #e74c3c;
            font-weight: bold;
        }
        
        /* Modal (Pop-up) */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.5);
            z-index: 1000;
            overflow: scroll;
        }
        
        .modal-content {
            background-color: white;
            width: 90%;
            max-width: 500px;
            margin: 50px auto;
            border-radius: 5px;
        }
        
        .modal-header {
            background-color: #2c3e50;
            color: white;
            padding: 15px 20px;
            border-radius: 5px 5px 0 0;
        }
        
        .modal-header h3 {
            font-size: 20px;
        }
        
        .modal-header h3 i {
            margin-right: 10px;
        }
        
        .close-btn {
            background: none;
            border: none;
            color: white;
            font-size: 24px;
            cursor: pointer;
            float: right;
        }
        
        .modal-body {
            padding: 20px;
        }
        
        /* Form Styling */
        .form-group {
            margin-bottom: 15px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #2c3e50;
        }
        
        .form-control {
            width: 100%;
            padding: 10px;
            border: 1px solid #bdc3c7;
            border-radius: 3px;
            font-size: 14px;
        }
        
        .form-control:focus {
            border-color: #3498db;
            outline: none;
        }
        
        .modal-footer {
            padding: 15px 20px;
            border-top: 1px solid #ecf0f1;
            text-align: right;
        }
        
        /* Success/Error Messages */
        .notification {
            background-color: #2ecc71;
            color: white;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
        }
        
        .notification i {
            margin-right: 10px;
            font-size: 20px;
        }
        
        .notification.error {
            background-color: #e74c3c;
        }
        
        .notification.warning {
            background-color: #f39c12;
        }
        
        /* Responsive Design */
        @media (max-width: 768px) {
            .sidebar {
                width: 200px;
            }
            
            .main-content {
                margin-left: 200px;
            }
            
            .role-buttons {
                justify-content: center;
            }
            
            .role-btn {
                padding: 10px 15px;
                font-size: 14px;
            }
            
            table {
                font-size: 14px;
            }
            
            table th, table td {
                padding: 8px;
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
            
            .nav-links {
                display: flex;
                flex-wrap: wrap;
                justify-content: center;
            }
            
            .nav-links li {
                margin: 5px;
            }
            
            .nav-links a {
                padding: 10px 15px;
                border-left: none;
                border-bottom: 3px solid transparent;
            }
            
            .nav-links a.active {
                border-left: none;
                border-bottom-color: #3498db;
            }
        }
    </style>
</head>
<body>
    <!-- Sidebar Navigation -->
    <nav class="sidebar">
        <div class="logo">
            <h2><i class="fas fa-university"></i> Admin Panel</h2>
        </div>
        <ul class="nav-links">
            <li><a href="admin-dashboard.php" class="active"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
            <li><a href="manage_user.php"><i class="fas fa-users-cog"></i> Manage Users</a></li>
            <li><a href="manage_privilege_dashboard.php"><i class="fas fa-user-shield"></i> Manage Privileges</a></li>
            <li><a href="system_setting.php"><i class="fas fa-cogs"></i> System Settings</a></li>
            <li><a href="Verify_payment.php"><i class="fas fa-money-check-alt"></i> Verify Payments</a></li>
            <li><a href="#"><i class="fas fa-chart-bar"></i> Reports</a></li>
            <li><a href="account_management_dashboard.php"><i class="fas fa-user-circle"></i> My Account</a></li>
            <li><a href="../index.php" id="logoutBtn"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </nav>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Page Header -->
        <div class="header">
            <h1><i class="fas fa-users-cog"></i> User Management Dashboard</h1>
            <p>Welcome, Super Administrator</p>
        </div>
        <!-- Notification Messages -->
        <div style="display:none;" class="notification success" id="message1">
            <span id="successMessage"></span>
        </div>
        <div style="display:none;" class="notification error" id="message2">
            <span id="errorMessage"></span>
        </div>
        <div style="display:none;" class="notification warning" id="message3">
            <span id="warningMessage"></span>
        </div>
        <!-- Control Panel -->
        <div class="control-panel">
            <h3><i class="fas fa-cogs"></i> User Management Controls</h3>
            
            <!-- Role Selection Buttons -->
            <div class="role-buttons">
                <button class="role-btn active" onclick="showAllUsers()">
                    <i class="fas fa-users"></i> All Users
                </button>
                <button class="role-btn" onclick="showStudents()">
                    <i class="fas fa-user-graduate"></i> Students
                </button>
                <button class="role-btn" onclick="showInstructors()">
                    <i class="fas fa-chalkboard-teacher"></i> Instructors
                </button>
                <button class="role-btn" onclick="showDeptHeads()">
                    <i class="fas fa-user-tie"></i> Department Heads
                </button>
                <button class="role-btn" onclick="showRegistrars()">
                    <i class="fas fa-file-contract"></i> Registrars
                </button>
            </div>
            
            <!-- Action Buttons -->
            <div class="action-buttons">
                <button class="btn btn-success" onclick="openAddModal()">
                    <i class="fas fa-user-plus"></i> Add New User
                </button>
            </div>
        </div>
        
        <!-- All Users Section -->
        <div class="user-section" id="all-users-section">
            <div class="section-header">
                <h2><i class="fas fa-users"></i> All Users</h2>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Department</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $sql="select * from users";
                    $result=mysqli_query($connect,$sql);
                    while ($row=$result->fetch_assoc()) {
                    ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo $row['full_name']; ?></td>
                        <td><?php echo $row['email']; ?></td>
                        <td><?php echo ucfirst($row['role']); ?></td>
                        <td><?php echo $row['department']; ?></td>
                        <td class="status-<?php echo strtolower($row['status']); ?>">
                            <?php echo $row['status']; ?>
                        </td>
                        <td>
                            <a href="edit_user.php?id=<?php echo $row['id']; ?>">Edit</a>
                            <a href="delete_user.php?id=<?php echo $row['id']; ?>">Delete</a>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
        
        <!-- Students Section -->
        <div class="user-section" id="students-section">
            <div class="section-header">
                <h2><i class="fas fa-user-graduate"></i> Students</h2>
                <button class="btn btn-primary" onclick="hidestudentSections()">
                    <i class="fas fa-times"></i> Close
                </button>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Department</th>
                        <th>Enrollment Date</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $sql="select * from users where role='student'";
                    $result=mysqli_query($connect,$sql);
                    while ($row=$result->fetch_assoc()) {
                    ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo $row['full_name']; ?></td>
                        <td><?php echo $row['email']; ?></td>
                        <td><?php echo $row['department']; ?></td>
                        <td><?php echo $row['created_at']; ?></td>
                        <td class="status-<?php echo strtolower($row['status']); ?>">
                            <?php echo $row['status']; ?>
                        </td>
                        <td>
                            <a href="edit_user.php?id=<?php echo $row['id']; ?>">Edit</a>
                            <a href="delete_user.php?id=<?php echo $row['id']; ?>">Delete</a>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
        
        <!-- Instructors Section -->
        <div class="user-section" id="instructors-section">
            <div class="section-header">
                <h2><i class="fas fa-chalkboard-teacher"></i> Instructors</h2>
                <button class="btn btn-primary" onclick="hideinstructorSections()">
                    <i class="fas fa-times"></i> Close
                </button>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Department</th>
                        <th>Courses</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $sql="select * from users where role='instructor'";
                    $result=mysqli_query($connect,$sql);
                    if (!mysqli_num_rows($result)>0) {
                        echo '<tr><td colspan="7" style="text-align: center; color: red; padding: 20px;">No data exists!</td></tr>';
                    }
                    while ($row=$result->fetch_assoc()) {
                    ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo $row['full_name']; ?></td>
                        <td><?php echo $row['email']; ?></td>
                        <td><?php echo $row['department']; ?></td>
                        <td><?php echo $row['course']?? 'null'; ?></td>
                        <td class="status-<?php echo strtolower($row['status']); ?>">
                            <?php echo $row['status']; ?>
                        </td>
                        <td>
                            <a href="edit_user.php?id=<?php echo $row['id']; ?>">Edit</a>
                            <a href="delete_user.php?id=<?php echo $row['id']; ?>">Delete</a>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
        
        <!-- Department Heads Section -->
        <div class="user-section" id="dept-heads-section">
            <div class="section-header">
                <h2><i class="fas fa-user-tie"></i> Department Heads</h2>
                <button class="btn btn-primary" onclick="hiderdeptheadSections()">
                    <i class="fas fa-times"></i> Close
                </button>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Department</th>
                        <th>Appointed Date</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $sql="select * from users where role='department_head'";
                    $result=mysqli_query($connect,$sql);
                    if (!mysqli_num_rows($result)>0) {
                        echo '<tr><td colspan="7" style="text-align: center; color: red; padding: 20px;">No data exists!</td></tr>';
                    }
                    while ($row=$result->fetch_assoc()) {
                    ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo $row['full_name']; ?></td>
                        <td><?php echo $row['email']; ?></td>
                        <td><?php echo $row['department']; ?></td>
                        <td><?php echo $row['created_at']; ?></td>
                        <td class="status-<?php echo strtolower($row['status']); ?>">
                            <?php echo $row['status']; ?>
                        </td>
                        <td>
                            <a href="edit_user.php?id=<?php echo $row['id']; ?>">Edit</a>
                            <a href="delete_user.php?id=<?php echo $row['id']; ?>">Delete</a>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
        
        <!-- Registrars Section -->
        <div class="user-section" id="registrars-section">
            <div class="section-header">
                <h2><i class="fas fa-file-contract"></i> Registrars</h2>
                <button class="btn btn-primary" onclick="hideregistrarSections()">
                    <i class="fas fa-times"></i> Close
                </button>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Office</th>
                        <th>Permissions</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $sql="select * from users where role='registrar'";
                    $result=mysqli_query($connect,$sql);
                    if (!mysqli_num_rows($result)>0) {
                        echo '<tr><td colspan="7" style="text-align: center; color: red; padding: 20px;">No data exists!</td></tr>';
                    }
                    while ($row=$result->fetch_assoc()) {
                    ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo $row['full_name']; ?></td>
                        <td><?php echo $row['email']; ?></td>
                        <td><?php echo $row['office']??''; ?></td>
                        <td><?php echo $row['permission']??''; ?></td>
                        <td class="status-<?php echo strtolower($row['status']); ?>">
                            <?php echo $row['status']; ?>
                        </td>
                        <td>
                            <a href="edit_user.php?id=<?php echo $row['id']; ?>">Edit</a>
                            <a href="delete_user.php?id=<?php echo $row['id']; ?>">Delete</a>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
    
    <!-- Add User Modal (Pop-up) -->
    <div class="modal" id="addUserModal">
        <form action="manage_user.php" method="POST">
            <div class="modal-content">
                <div class="modal-header">
                    <h3><i class="fas fa-user-plus"></i> Add New User</h3>
                    <button type="button" class="close-btn" onclick="closeModal()">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label for="userRole">Select Role</label>
                        <select name="role" id="userRole" class="form-control" required>
                            <option value="">Choose Role</option>
                            <option value="student">Student</option>
                            <option value="instructor">Instructor</option>
                            <option value="Department_head">Department Head</option>
                            <option value="registrar">Registrar</option>
                            <option value="admin">Administrator</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="fullName">Full Name</label>
                        <input name="fullname" type="text" id="fullName" class="form-control" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="username">Username</label>
                        <input name="username" type="text" id="username" class="form-control" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input name="email" type="email" id="email" class="form-control" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="department">Department</label>
                        <input name="dpt" class="form-control" type="text">
                    </div>
                    
                    <div class="form-group">
                        <label for="year">Year</label>
                        <input name="year" class="form-control" type="number" min="1" max="8">
                    </div>
                    
                    <div class="form-group">
                        <label for="semester">Semester</label>
                        <input name="semester" class="form-control" type="number" min="1" max="2">
                    </div>
                    
                    <div class="form-group">
                        <label for="phone">Phone</label>
                        <input name="phone" class="form-control" type="tel">
                    </div>
                    
                    <div class="form-group">
                        <label for="gender">Gender</label>
                        <select name="gender" class="form-control">
                            <option value="">Select Gender</option>
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="address">Address</label>
                        <input name="address" class="form-control" type="text">
                    </div>
                    
                    <div class="form-group">
                        <label for="pwd">Password</label>
                        <input name="pwd" class="form-control" type="password" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="confirmpwd">Confirm Password</label>
                        <input name="confirmpwd" class="form-control" type="password" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" onclick="closeModal()">Cancel</button>
                    <button name="register" class="btn btn-success" type="submit">Add User</button>
                </div>
            </div>
        </form>
    </div>
    
    <!-- PHP Registration Code (Unchanged) -->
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
                echo   '<script>
                    document.getElementById("warningMessage").innerHTML = "User with this email or username already exists!";
                    document.getElementById("message3").style.display = "flex";
                    setTimeout(function() {
                        document.getElementById("message3").style.display = "none";
                    }, 7000);
                </script>';
            } else {
                // Hash password
                $hashed_pwd = password_hash($pwd, PASSWORD_DEFAULT);
                
                $insert_sql = "INSERT INTO users (username, password, email, full_name, role, phone, address, status, gender, department) 
                               VALUES ('$username', '$hashed_pwd', '$email', '$fullname', '$role', '$phone', '$address', 'Active', '$gender', '$dpt')";
                
                if(mysqli_query($connect, $insert_sql)) {
                    echo '<script>
                        document.getElementById("successMessage").innerHTML = "User registered successfully!";
                        document.getElementById("message1").style.display = "flex";
                        setTimeout(function() {
                            document.getElementById("message1").style.display = "none";
                            window.location.href = "manage_user.php";
                        }, 7000);
                    </script>';
                } else {
                    echo  '<script>
                        document.getElementById("errorMessage").innerHTML = "Registration failed: ' . mysqli_error($connect) . '";
                        document.getElementById("message2").style.display = "flex";
                        setTimeout(function() {
                            document.getElementById("message2").style.display = "none";
                        }, 7000);
                    </script>';
                }
            }
        }
    }
    ?>
    
    <!-- JavaScript (Unchanged) -->
    <script>
        let currentRole = 'all';
        
        function showAllUsers() {
            currentRole = 'all';
            updateActiveButton('all');
             document.getElementById('all-users-section').style.display = 'block';
             document.getElementById('students-section').style.display = 'none';
             document.getElementById('instructors-section').style.display = 'none';
             document.getElementById('registrars-section').style.display = 'none';
             document.getElementById('dept-heads-section').style.display = 'none';
        }
        
        function showStudents() {
            currentRole = 'student';
            updateActiveButton('student');
            document.getElementById('students-section').style.display = 'block';
            document.getElementById('all-users-section').style.display = 'none';
             document.getElementById('instructors-section').style.display = 'none';
             document.getElementById('registrars-section').style.display = 'none';
             document.getElementById('dept-heads-section').style.display = 'none';
        }
        
        function showInstructors() {
            currentRole = 'instructor';
            updateActiveButton('instructor');
              document.getElementById('instructors-section').style.display = 'block';
               document.getElementById('students-section').style.display = 'none';
                document.getElementById('all-users-section').style.display = 'none';
             document.getElementById('registrars-section').style.display = 'none';
             document.getElementById('dept-heads-section').style.display = 'none';
        }
        
        function showDeptHeads() {
            currentRole = 'depthead';
            updateActiveButton('depthead');
             document.getElementById('dept-heads-section').style.display = 'block';
              document.getElementById('instructors-section').style.display = 'none';
               document.getElementById('students-section').style.display = 'none';
                document.getElementById('all-users-section').style.display = 'none';
             document.getElementById('registrars-section').style.display = 'none';
             
        }
        
        function showRegistrars() {
            currentRole = 'registrar';
            updateActiveButton('registrar');
            document.getElementById('registrars-section').style.display = 'block';
            document.getElementById('dept-heads-section').style.display = 'none';
                 document.getElementById('instructors-section').style.display = 'none';
               document.getElementById('students-section').style.display = 'none';
                document.getElementById('all-users-section').style.display = 'none';
        }
        
        function updateActiveButton(role) {
            document.querySelectorAll('.role-btn').forEach(btn => {
                btn.classList.remove('active');
            });
            event.target.classList.add('active');
        }
         function hidestudentSections() {
              document.getElementById('students-section').style.display = 'none';
                document.getElementById('all-users-section').style.display = 'block';
        }
         function hideinstructorSections() {
             document.getElementById('instructors-section').style.display = 'none';
               document.getElementById('all-users-section').style.display = 'block';
        }
       function hideregistrarSections() {
            document.getElementById('registrars-section').style.display = 'none';
              document.getElementById('all-users-section').style.display = 'block';
        }
       function hiderdeptheadSections() {
           document.getElementById('dept-heads-section').style.display = 'none';
             document.getElementById('all-users-section').style.display = 'block';
        }
           
            
            
        function openAddModal() {
            document.getElementById('addUserModal').style.display = 'block';
        }
        
        function closeModal() {
            document.getElementById('addUserModal').style.display = 'none';
        }
    </script>
</body>
</html>