<?php require"../connection1.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Privilege Management</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
        }
        
        body {
            font-family: Arial, sans-serif;
            background-color: #f5f7fa;
            color: #333;
        }
        
        .sidebar {
            width: 250px;
            background-color: #2c3e50;
            position: fixed;
            height: 100%;
        }
        
        .logo {
            padding: 20px;
            border-bottom: 1px solid #34495e;
            text-align: center;
        }
        
        .logo h2 {
            font-size: 24px;
            color: white;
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
            color: #bdc3c7;
            text-decoration: none;
            padding: 15px 25px;
            display: block;
            border-left: 4px solid transparent;
        }
        
        .nav-links a:hover {
            background-color: #34495e;
            color: white;
        }
        
        .nav-links a.active {
            color: #3498db;
            border-left-color: #3498db;
            font-weight: bold;
        }
        
        .nav-links i {
            width: 20px;
            margin-right: 15px;
        }
        
        .main-content {
            margin-left: 250px;
            padding: 20px;
        }
        
        .header {
            padding: 15px 0;
            margin-bottom: 30px;
            border-bottom: 1px solid #ddd;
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
        
        .control-panel {
            background: white;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 4px;
            margin-bottom: 30px;
        }
        
        .control-panel h3 {
            color: #2c3e50;
            margin-bottom: 15px;
            font-size: 18px;
        }
        
        .control-panel h3 i {
            color: #3498db;
            margin-right: 10px;
        }
        
        .user-list {
            background: white;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 4px;
            margin-top: 20px;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        
        table thead {
            background-color: #f8f9fa;
        }
        
        table th {
            padding: 12px;
            text-align: left;
            font-weight: bold;
            color: #2c3e50;
            border-bottom: 2px solid #eee;
        }
        
        table td {
            padding: 12px;
            border-bottom: 1px solid #eee;
        }
        
        .role-select {
            padding: 5px;
            border: 1px solid #ddd;
            border-radius: 4px;
            width: 150px;
        }
        
        .permission-checkbox {
            margin: 0 5px;
        }
        
        .btn {
            padding: 8px 16px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: bold;
            margin-right: 10px;
            margin-bottom: 10px;
        }
        
        .btn-primary {
            background-color: #3498db;
            color: white;
        }
        
        .btn-success {
            background-color: #2ecc71;
            color: white;
        }
        
        .btn-danger {
            background-color: #e74c3c;
            color: white;
        }
        
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.5);
            z-index: 1000;
        }
        
        .modal-content {
            background-color: white;
            width: 90%;
            max-width: 500px;
            margin: 50px auto;
            border-radius: 4px;
            border: 1px solid #ddd;
        }
        
        .modal-header {
            background-color: #2c3e50;
            color: white;
            padding: 20px;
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
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
        }
        
        .modal-footer {
            padding: 15px 20px;
            border-top: 1px solid #eee;
            text-align: right;
        }
        
        .permission-group {
            margin: 15px 0;
            padding: 15px;
            border: 1px solid #eee;
            border-radius: 4px;
        }
        
        .permission-group h4 {
            color: #2c3e50;
            margin-bottom: 10px;
            font-size: 16px;
        }
    </style>
</head>
<body>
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
                <li><a href="account_management_dashboard.php"><i class="fas fa-user-circle"></i> Account Management</a></li>
                <li><a href="../index.php" id="logoutBtn"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </nav>

    <div class="main-content">
        <div class="header">
            <h1><i class="fas fa-user-shield"></i> Privilege Management</h1>
            <p>Admin User - Super Administrator</p>
        </div>

        <div class="control-panel">
            <h3><i class="fas fa-cogs"></i> Privilege Controls</h3>
            
            <div>
                <button class="btn btn-primary" onclick="showAllUsers()">
                    <i class="fas fa-users"></i> View All Users
                </button>
                <button class="btn btn-success" onclick="openAddRoleModal()">
                    <i class="fas fa-plus"></i> Add New Role
                </button>
            </div>
        </div>

        <div class="user-list">
            <h3><i class="fas fa-user-check"></i> User Privileges</h3>
            
            <table>
                <thead>
                    <tr>
                        <th>User ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Current Role</th>
                        <th>Change Role</th>
                        <th>Permissions</th>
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
                         <td><?php echo $row['role']; ?></td>
                 
                          <td>
                            <select class="role-select" id="role-1001">
                                <option value="student">Student</option>
                                <option value="instructor">Instructor</option>
                                <option value="admin">Admin</option>
                            </select>
                          </td>
                          <td>
                            <button style="color: #3498db; font-size: 12px;">view permission</button>
                          </td>
                          <td>
                            <a href="#" class="btn btn-primary btn-sm" style="text-decoration: none;">Update</a>
                          </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>

        <div class="user-list" style="margin-top: 30px;">
            <h3><i class="fas fa-tasks"></i> Role Permissions</h3>
            
            <div class="permission-group">
                <h4><i class="fas fa-user-graduate"></i> Student Permissions</h4>
                <label><input type="checkbox" class="permission-checkbox" checked> View courses</label>
                <label><input type="checkbox" class="permission-checkbox" checked> Submit assignments</label>
                <label><input type="checkbox" class="permission-checkbox"> Edit courses</label>
                <label><input type="checkbox" class="permission-checkbox"> Add users</label>
            </div>
            
            <div class="permission-group">
                <h4><i class="fas fa-chalkboard-teacher"></i> Instructor Permissions</h4>
                <label><input type="checkbox" class="permission-checkbox" checked> View courses</label>
                <label><input type="checkbox" class="permission-checkbox" checked> Edit courses</label>
                <label><input type="checkbox" class="permission-checkbox" checked> Grade assignments</label>
                <label><input type="checkbox" class="permission-checkbox"> Add users</label>
            </div>
            
            <div class="permission-group">
                <h4><i class="fas fa-user-shield"></i> Admin Permissions</h4>
                <label><input type="checkbox" class="permission-checkbox" checked> Full system access</label>
                <label><input type="checkbox" class="permission-checkbox" checked> Manage users</label>
                <label><input type="checkbox" class="permission-checkbox" checked> Edit permissions</label>
                <label><input type="checkbox" class="permission-checkbox" checked> System settings</label>
            </div>
            
            <div style="text-align: center; margin-top: 20px;">
                <button class="btn btn-success" onclick="savePermissions()">
                    <i class="fas fa-save"></i> Save All Permissions
                </button>
            </div>
        </div>
    </div>

    <div class="modal" id="addRoleModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3><i class="fas fa-plus-circle"></i> Add New Role</h3>
                <button class="close-btn" onclick="closeRoleModal()">&times;</button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label for="roleName">Role Name</label>
                    <input type="text" id="roleName" class="form-control" placeholder="Enter role name">
                </div>
                
                <div class="form-group">
                    <label for="roleDescription">Description</label>
                    <textarea id="roleDescription" class="form-control" rows="3" placeholder="Enter role description"></textarea>
                </div>
                
                <h4>Permissions</h4>
                <div class="permission-group">
                    <label><input type="checkbox" name="permissions"> View Dashboard</label><br>
                    <label><input type="checkbox" name="permissions"> Manage Courses</label><br>
                    <label><input type="checkbox" name="permissions"> Manage Users</label><br>
                    <label><input type="checkbox" name="permissions"> System Settings</label>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-danger" onclick="closeRoleModal()">Cancel</button>
                <button class="btn btn-success" onclick="createRole()">Create Role</button>
            </div>
        </div>
    </div>

    <script>
        function showAllUsers() {
            alert("Showing all users with privileges...");
        }
        
        function openAddRoleModal() {
            document.getElementById('addRoleModal').style.display = 'block';
        }
        
        function closeRoleModal() {
            document.getElementById('addRoleModal').style.display = 'none';
        }
        
        function updateRole(userId) {
            const roleSelect = document.getElementById('role-' + userId);
            const newRole = roleSelect.value;
            alert('Updating user ' + userId + ' to ' + newRole + ' role');
        }
        
        function savePermissions() {
            alert('All permissions saved successfully!');
        }
        
        function createRole() {
            const roleName = document.getElementById('roleName').value;
            if (roleName) {
                alert('New role "' + roleName + '" created successfully!');
                closeRoleModal();
            } else {
                alert('Please enter a role name');
            }
        }
        
        window.onclick = function(event) {
            if (event.target == document.getElementById('addRoleModal')) {
                closeRoleModal();
            }
        }
    </script>
</body>
</html>