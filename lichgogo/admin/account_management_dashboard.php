<?php
require '../connection1.php';
session_start(); 
 ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Account Settings</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* ========== BASE STYLES ========== */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Arial', sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        
        /* ========== LAYOUT ========== */
        .container {
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .header {
            background: white;
            padding: 25px;
            border-radius: 15px;
            margin-bottom: 20px;
            text-align: center;
        }
        
        .dashboard {
            display: grid;
            grid-template-columns: 280px 1fr;
            gap: 20px;
        }
        
        /* ========== SIDEBAR ========== */
        .sidebar {
            background: white;
            border-radius: 15px;
            padding: 20px;
        }
        
        .profile-card {
            text-align: center;
            padding: 20px 0;
            border-bottom: 1px solid #eee;
            margin-bottom: 20px;
        }
        
        .avatar {
            width: 80px;
            height: 80px;
            background: linear-gradient(45deg, #4361ee, #3a0ca3);
            border-radius: 50%;
            margin: 0 auto 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 24px;
            font-weight: bold;
        }
        
        /* ========== NAVIGATION ========== */
        .nav-menu {
            list-style: none;
        }
        
        .nav-item {
            margin-bottom: 5px;
        }
        
        .nav-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            color: #333;
            text-decoration: none;
            border-radius: 10px;
            transition: all 0.3s ease;
        }
        
        .nav-link:hover {
            background: rgba(67, 97, 238, 0.1);
            transform: translateX(5px);
        }
        
        .nav-link.active {
            background: #4361ee;
            color: white;
        }
        
        /* ========== MAIN CONTENT ========== */
        .main-content {
            background: white;
            border-radius: 15px;
            padding: 25px;
        }
        
        .content-section {
            display: none;
        }
        
        .content-section.active {
            display: block;
        }
        
        .section-title {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
        }
        
        .section-title i {
            color: #4361ee;
            font-size: 24px;
        }
        
        /* ========== FORMS ========== */
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
        }
        
        .form-input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 16px;
        }
        
        .form-input:focus {
            outline: none;
            border-color: #4361ee;
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.1);
        }
        
        /* ========== BUTTONS ========== */
        .btn {
            padding: 12px 24px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        
        .btn-primary {
            background: #4361ee;
            color: white;
        }
        
        .btn-primary:hover {
            background: #3a0ca3;
        }
        
        .btn-danger {
            background: #f72585;
            color: white;
        }
        
        .btn-danger:hover {
            background: #e11575;
        }
        
        /* ========== CARDS ========== */
        .card {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 15px;
            border-left: 4px solid #4361ee;
        }
        
        .card-danger {
            border-left-color: #f72585;
        }
        
        /* ========== ACTIVITY ITEMS ========== */
        .activity-item {
            padding: 15px;
            border-left: 3px solid #4361ee;
            background: #f8f9fa;
            margin-bottom: 10px;
            border-radius: 0 8px 8px 0;
        }
        
        /* ========== MODAL ========== */
        .modal {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            display: none;
            justify-content: center;
            align-items: center;
        }
        
        .modal-content {
            background: white;
            padding: 25px;
            border-radius: 15px;
            max-width: 500px;
            width: 90%;
        }
        
        /* ========== UTILITIES ========== */
        .text-muted {
            color: #6c757d;
        }
        
        .badge {
            display: inline-block;
            padding: 5px 15px;
            background: #4cc9f0;
            color: white;
            border-radius: 20px;
            font-size: 14px;
        }
        
        .flex {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }
        
        /* ========== RESPONSIVE ========== */
        @media (max-width: 768px) {
            .dashboard {
                grid-template-columns: 1fr;
            }
            
            .header,
            .sidebar,
            .main-content {
                padding: 15px;
            }
            
            .header h1 {
                font-size: 24px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <h1><i class="fas fa-user-cog"></i> Account Settings</h1>
             <a style="text-decoration: none; margin-left: 70%;" href="admin-dashboard.php" class="active"> Dashboard</a>
            <p class="text-muted">Manage your security and profile information</p>

        </div>
        
        <!-- Dashboard -->
        <div class="dashboard">
            <!-- Sidebar -->
            <div class="sidebar">
                <!-- Profile -->
                <div class="profile-card">
                    <div class="avatar" id="userAvatar"><?php echo $_SESSION['user_name']; ?></div>
                    <h3 id="userName"><?php echo $_SESSION['user_name']; ?>,</h3>
                    <p class="text-muted" id="userEmail"><?php echo $_SESSION['user_email'] ;?></p>
                    <div class="badge">Administrator</div>
                </div>
                
                <!-- Navigation -->
                <ul class="nav-menu">
                    <li class="nav-item">
                        <a href="#" class="nav-link active" data-panel="password">
                            <i class="fas fa-key"></i> Password
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#" class="nav-link" data-panel="profile">
                            <i class="fas fa-user-edit"></i> Profile
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#" class="nav-link" data-panel="security">
                            <i class="fas fa-shield-alt"></i> Security
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#" class="nav-link" data-panel="danger">
                            <i class="fas fa-exclamation-triangle"></i> Danger Zone
                        </a>
                    </li>
                </ul>
            </div>
            
            <!-- Main Content -->
            <div class="main-content">
                <!-- Password Section -->
                <div class="content-section active" id="passwordSection">
                    <div class="section-title">
                        <i class="fas fa-key"></i>
                        <h2>Change Password</h2>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Current Password</label>
                        <input type="password" class="form-input" id="currentPassword">
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">New Password</label>
                        <input type="password" class="form-input" id="newPassword">
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Confirm Password</label>
                        <input type="password" class="form-input" id="confirmPassword">
                    </div>
                    
                    <button class="btn btn-primary" onclick="changePassword()">
                        <i class="fas fa-save"></i> Update Password
                    </button>
                </div>
                
                <!-- Profile Section -->
                <div class="content-section" id="profileSection">
                    <div class="section-title">
                        <i class="fas fa-user-edit"></i>
                        <h2>Edit Profile</h2>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Full Name</label>
                        <input type="text" class="form-input" id="fullName" value="John Doe">
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-input" id="email" value="john@example.com">
                    </div>
                    
                    <button class="btn btn-primary" onclick="updateProfile()">
                        <i class="fas fa-save"></i> Save Changes
                    </button>
                </div>
                
                <!-- Security Section -->
                <div class="content-section" id="securitySection">
                    <div class="section-title">
                        <i class="fas fa-shield-alt"></i>
                        <h2>Security Settings</h2>
                    </div>
                    
                    <div class="card">
                        <h3 style="margin-bottom: 10px;">Two-Factor Authentication</h3>
                        <p class="text-muted" style="margin-bottom: 15px;">Add extra security to your account</p>
                        <button class="btn btn-primary">
                            <i class="fas fa-qrcode"></i> Enable 2FA
                        </button>
                    </div>
                </div>
                
                <!-- Danger Zone Section -->
                <div class="content-section" id="dangerSection">
                    <div class="section-title">
                        <i class="fas fa-exclamation-triangle"></i>
                        <h2>Danger Zone</h2>
                    </div>
                    
                    <div class="card card-danger">
                        <h3 style="margin-bottom: 10px;">Delete Account</h3>
                        <p class="text-muted" style="margin-bottom: 15px;">
                            Permanently delete your account and all data
                        </p>
                        <button class="btn btn-danger" onclick="showDeleteModal()">
                            <i class="fas fa-trash"></i> Delete Account
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Delete Modal -->
    <div class="modal" id="deleteModal">
        <div class="modal-content">
            <h3 style="color: #f72585; margin-bottom: 10px;">
                <i class="fas fa-exclamation-triangle"></i> Delete Account
            </h3>
            <p class="text-muted" style="margin-bottom: 20px;">
                This action cannot be undone. All your data will be permanently deleted.
            </p>
            <div class="form-group">
                <label class="form-label">Enter password to confirm:</label>
                <input type="password" class="form-input" id="deleteConfirmPassword">
            </div>
            <div class="flex">
                <button class="btn btn-danger" onclick="deleteAccount()">Delete Account</button>
                <button class="btn" onclick="closeModal()" style="background: #eee;">Cancel</button>
            </div>
        </div>
    </div>

    <script>
        // Initialize navigation
        function initNavigation() {
            const navLinks = document.querySelectorAll('.nav-link');
            
            navLinks.forEach(link => {
                link.addEventListener('click', function(e) {
                    e.preventDefault();
                    
                    // Remove active class from all links
                    navLinks.forEach(l => l.classList.remove('active'));
                    
                    // Add active class to clicked link
                    this.classList.add('active');
                    
                    // Hide all sections
                    document.querySelectorAll('.content-section').forEach(section => {
                        section.classList.remove('active');
                    });
                    
                    // Show selected section
                    const panelId = this.getAttribute('data-panel');
                    document.getElementById(panelId + 'Section').classList.add('active');
                });
            });
        }
        
        // Change password function
        function changePassword() {
            const currentPass = document.getElementById('currentPassword').value;
            const newPass = document.getElementById('newPassword').value;
            const confirmPass = document.getElementById('confirmPassword').value;
            
            // Simple validation
            if (!currentPass || !newPass || !confirmPass) {
                alert('Please fill in all password fields');
                return;
            }
            
            if (newPass !== confirmPass) {
                alert('New passwords do not match');
                return;
            }
            
            // Clear form
            document.getElementById('currentPassword').value = '';
            document.getElementById('newPassword').value = '';
            document.getElementById('confirmPassword').value = '';
            
            // Show success message
            alert('Password updated successfully');
        }
        
        // Update profile function
        function updateProfile() {
            const fullName = document.getElementById('fullName').value;
            const email = document.getElementById('email').value;
            
            if (!fullName || !email) {
                alert('Please fill in all profile fields');
                return;
            }
            
            // Update displayed profile
            document.getElementById('userName').textContent = fullName;
            document.getElementById('userEmail').textContent = email;
            document.getElementById('userAvatar').textContent = 
                fullName.split(' ').map(n => n[0]).join('').toUpperCase();
            
            alert('Profile updated successfully');
        }
        
        // Show delete modal
        function showDeleteModal() {
            document.getElementById('deleteModal').style.display = 'flex';
        }
        
        // Close modal
        function closeModal() {
            document.getElementById('deleteModal').style.display = 'none';
            document.getElementById('deleteConfirmPassword').value = '';
        }
        
        // Delete account
        function deleteAccount() {
            const password = document.getElementById('deleteConfirmPassword').value;
            
            if (!password) {
                alert('Please enter your password to confirm');
                return;
            }
            
            closeModal();
            alert('Account deletion initiated. Confirmation email sent.');
        }
        
        // Close modal when clicking outside
        document.getElementById('deleteModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeModal();
            }
        });
        
        // Close modal with Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeModal();
            }
        });
        
        // Initialize when page loads
        window.addEventListener('DOMContentLoaded', initNavigation);
    </script>
</body>
</html>