<?php 
require "config.php";
session_start();

// Check if user is logged in and is registrar
if(!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'registrar') {
    header("Location: ../index.php");
    exit();
}

// Handle certificate generation
if (isset($_POST['generate'])) {
    $id = mysqli_real_escape_string($conn, $_POST['id']);
    
    $sql = "SELECT * FROM users WHERE id='$id' AND role='student'";
    $query_run = mysqli_query($conn, $sql);
    
    if (mysqli_num_rows($query_run) > 0) {
        $row = mysqli_fetch_assoc($query_run);
        
        // Generate certificate
        $file_name = 'cert.png';
        if(file_exists($file_name)) {
            $x = 150;
            $y = 120;
            
            // Create certificate image
            $img_source = imagecreatefrompng($file_name);
            $text_color = imagecolorallocate($img_source, 0, 0, 255);
            
            // Add student info to certificate
            imagestring($img_source, 5, $x, $y, "ID: " . $row['id'], $text_color);
            imagestring($img_source, 5, $x, $y + 80, "Name: " . $row['full_name'], $text_color);
            
            // Generate unique filename
            $certificate_code = "CERT-" . date('Y') . "-" . $row['id'] . "-" . time();
            $output_filename = "output/" . $certificate_code . ".png";
            
            // Save certificate
            imagepng($img_source, $output_filename);
            imagedestroy($img_source);
            
            // Save to database
            $course_name = mysqli_real_escape_string($conn, $_POST['course_name'] ?? '');
            $year = mysqli_real_escape_string($conn, $_POST['year'] ?? '');
            $semester = mysqli_real_escape_string($conn, $_POST['semester'] ?? '');
            $expiry_date = mysqli_real_escape_string($conn, $_POST['expiry_date'] ?? '');
            
            $insert_sql = "INSERT INTO certificates (student_id, certificate_code,  issue_date) 
                          VALUES ('$id', '$certificate_code', 'NOW()')";
            
            if(mysqli_query($conn, $insert_sql)) {
                $success = "Certificate generated successfully! Certificate ID: $certificate_code";
            } else {
                $error = "Failed to save certificate data: " . mysqli_error($conn);
            }
        } else {
            $error = "Certificate template not found!";
        }
    } else {
        $error = "Student not found!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Certificate Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 0;
        }
        
        /* Header */
        .header {
            background: #2c3e50;
            color: white;
            padding: 15px 0;
            position: sticky;
            top: 0;
            z-index: 100;
        }
        
        .nav-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .logo img {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            object-fit: cover;
        }
        
        .logo-text {
            font-size: 22px;
            font-weight: bold;
        }
        
        .nav-links {
            display: flex;
            list-style: none;
            gap: 5px;
        }
        
        .nav-links a {
            color: white;
            text-decoration: none;
            padding: 10px 15px;
            border-radius: 5px;
        }
        
        .nav-links a:hover, .nav-links a.active {
            background: #34495e;
        }
        
        .nav-links i {
            margin-right: 8px;
        }
        
        .user-info {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .user-avatar {
            width: 40px;
            height: 40px;
            background: #3498db;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }
        
        .menu-toggle {
            display: none;
            background: none;
            border: none;
            color: white;
            font-size: 24px;
            cursor: pointer;
        }
        
        /* Main Content */
        .main-content {
            max-width: 1200px;
            margin: 30px auto;
            padding: 0 20px;
        }
        
        .page-title h1 {
            font-size: 28px;
            margin-bottom: 10px;
            color: #2c3e50;
        }
        
        .page-title p {
            color: #7f8c8d;
        }
        
        /* Message boxes */
        .message-box {
            padding: 15px;
            margin: 20px 0;
            border-radius: 5px;
            text-align: center;
        }
        
        .success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        /* Quick Actions */
        .quick-actions {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
            margin-bottom: 30px;
        }
        
        @media (max-width: 768px) {
            .quick-actions {
                grid-template-columns: 1fr;
            }
        }
        
        .action-item {
            background: white;
            border-radius: 8px;
            padding: 20px;
            text-align: center;
            cursor: pointer;
            border: 1px solid #ddd;
            transition: background 0.3s;
        }
        
        .action-item:hover {
            background: #f0f8ff;
        }
        
        .action-icon {
            width: 50px;
            height: 50px;
            background: #3498db;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 10px;
            color: white;
            font-size: 20px;
        }
        
        .action-item h4 {
            margin: 10px 0 5px;
        }
        
        .action-item p {
            color: #666;
            font-size: 14px;
        }
        
        /* Table */
        .certificates-table {
            background: white;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 40px;
            overflow-x: auto;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            min-width: 800px;
        }
        
        th {
            background: #f8f9fa;
            padding: 15px;
            text-align: left;
            font-weight: bold;
            color: #2c3e50;
            border-bottom: 2px solid #ddd;
        }
        
        td {
            padding: 15px;
            border-bottom: 1px solid #ddd;
        }
        
        .cert-id {
            color: #3498db;
            font-weight: bold;
        }
        
        .status {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }
        
        .status-issued {
            background: #e3f2fd;
            color: #3498db;
        }
        
        .status-pending {
            background: #fff3cd;
            color: #856404;
        }
        
        .status-revoked {
            background: #f8d7da;
            color: #721c24;
        }
        
        .action-buttons {
            display: flex;
            gap: 5px;
        }
        
        .action-btn {
            background: white;
            border: 1px solid #ddd;
            padding: 5px 10px;
            border-radius: 4px;
            cursor: pointer;
            color: #555;
        }
        
        .action-btn:hover {
            background: #f8f9fa;
        }
        
        /* Footer */
        .footer {
            background: #2c3e50;
            color: white;
            padding: 20px 0;
            margin-top: 40px;
        }
        
        .footer-content {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        @media (max-width: 768px) {
            .footer-content {
                flex-direction: column;
                text-align: center;
                gap: 15px;
            }
        }
        
        .footer-links a {
            color: #bdc3c7;
            text-decoration: none;
            margin-left: 20px;
        }
        
        .footer-links a:hover {
            color: white;
        }
        
        /* Modal */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 1000;
            overflow: auto;
            align-items: flex-start;
            justify-content: center;
            padding: 20px;
            overflow-x: scroll;
            overflow-y: scroll;
        }
        
        .modal-content {
            background: white;
            border-radius: 8px;
            width: 100%;
            max-width: 500px;
            margin: 50px auto;
        }
        
        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px;
            border-bottom: 1px solid #ddd;
        }
        
        .modal-header h3 {
            font-size: 20px;
            color: #2c3e50;
            margin: 0;
        }
        
        .modal-close {
            background: none;
            border: none;
            font-size: 24px;
            cursor: pointer;
            color: #666;
            padding: 0;
            width: 30px;
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .modal-body {
            padding: 20px;
        }
        
        .form-group {
            margin-bottom: 15px;
        }
        
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #333;
        }
        
        input, select, textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
            box-sizing: border-box;
        }
        
        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: #3498db;
        }
        
        .modal-footer {
            padding: 20px;
            border-top: 1px solid #ddd;
            text-align: right;
        }
        
        .btn {
            padding: 10px 20px;
            border-radius: 4px;
            border: none;
            cursor: pointer;
            font-weight: bold;
            font-size: 14px;
            transition: background 0.3s;
        }
        
        .btn-primary {
            background: #3498db;
            color: white;
        }
        
        .btn-primary:hover {
            background: #2980b9;
        }
        
        .btn-secondary {
            background: #95a5a6;
            color: white;
        }
        
        .btn-secondary:hover {
            background: #7f8c8d;
        }
        
        /* Mobile menu */
        @media (max-width: 768px) {
            .nav-links {
                display: none;
                position: fixed;
                top: 80px;
                left: 0;
                right: 0;
                background: #2c3e50;
                flex-direction: column;
                padding: 10px 0;
                z-index: 100;
            }
            
            .nav-links.active {
                display: flex;
            }
            
            .nav-links li {
                width: 100%;
            }
            
            .nav-links a {
                display: block;
                padding: 15px 20px;
                border-radius: 0;
            }
            
            .menu-toggle {
                display: block;
            }
            
            .footer-links a {
                margin: 0 10px;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="nav-container">
            <div class="logo">
                <img src="lich_gogo.png" alt="Logo">
                <div class="logo-text">Certificate System</div>
            </div>
            
            <button class="menu-toggle" id="menuToggle">
                <i class="fas fa-bars"></i>
            </button>
            
            <ul class="nav-links" id="navLinks">
                <li><a href="Registrar-dashboard.php" class="active"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                <li><a href="generate_certificate.php"><i class="fas fa-certificate"></i> Certificates</a></li>
                <li><a href="#" onclick="openModal()"><i class="fas fa-user-plus"></i> Issue New</a></li>
                <li><a href="#" onclick="openverifyModal()"><i class="fas fa-search"></i> Verify</a></li>
                <li><a href="Setting.php"><i class="fas fa-cog"></i> Settings</a></li>
                <li><a href="../index.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
            </ul>
            
            <div class="user-info">
                <div class="user-avatar"><?php echo substr($_SESSION['user_name'] ?? 'AD', 0, 2); ?></div>
                <div>
                    <div style="font-weight: bold;"><?php echo htmlspecialchars($_SESSION['user_name'] ?? 'Admin User'); ?></div>
                    <div style="font-size: 12px; color: #bdc3c7;">Registrar</div>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <div class="main-content">
        <div class="page-title">
            <h1>Registrar Dashboard</h1>
            <p>Manage certificates and enrollment records</p>
        </div>
        
        <!-- Display messages -->
        <?php if(isset($success)): ?>
            <div class="message-box success"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>
        
        <?php if(isset($error)): ?>
            <div class="message-box error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <!-- Quick Actions -->
        <div class="quick-actions">
            <div class="action-item" onclick="openModal()">
                <div class="action-icon"><i class="fas fa-plus"></i></div>
                <h4>Issue Certificate</h4>
                <p>Create and issue new certificate</p>
            </div>
            
            <div class="action-item" onclick="openverifyModal()">
                <div class="action-icon"><i class="fas fa-search"></i></div>
                <h4>Verify Certificate</h4>
                <p>Validate certificate authenticity</p>
            </div>
            
            <div class="action-item">
                <div class="action-icon"><i class="fas fa-download"></i></div>
                <h4>Generate Report</h4>
                <p>Export certificate data</p>
            </div>
            
            <div class="action-item">
                <div class="action-icon"><i class="fas fa-bell"></i></div>
                <h4>Notifications</h4>
                <p>View pending requests</p>
            </div>
        </div>
        
        <!-- Certificates Table -->
        <div class="certificates-table">
            <h2 style="margin-bottom: 20px;">Recent Certificates</h2>
            <?php
            // Fetch recent certificates
            $cert_sql = "SELECT c.*, u.full_name FROM certificates c 
                        JOIN users u ON c.student_id = u.id ";
            $cert_result = mysqli_query($conn, $cert_sql);
            
            if(mysqli_num_rows($cert_result) > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>Certificate ID</th>
                            <th>Recipient</th>
                            <th>Course</th>
                            <th>Issue Date</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($cert = mysqli_fetch_assoc($cert_result)):
                            $file_path="output/".$cert['certificate_code'];
                         ?>
                            <tr>
                                <td class="cert-id"><?php echo htmlspecialchars($cert['certificate_code']); ?></td>
                                <td><?php echo htmlspecialchars($cert['full_name']); ?></td>
                                <td><?php echo htmlspecialchars($cert['course_id']); ?></td>
                                <td><?php echo date('Y-m-d', strtotime($cert['issue_date'])); ?></td>
                                <td>
                                    
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <button class="action-btn" title="View" onclick="viewCertificate('<?php echo $cert['certificate_code']; ?>')">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button class="action-btn" title="Verify" onclick="verifyCertificate('<?php echo $cert['certificate_code']; ?>')">
                                            <i class="fas fa-check"></i>
                                        </button>
                                        <?php if(empty($cert['revoked_at'])): ?>
                                            <button class="action-btn" title="Revoke" onclick="revokeCertificate('<?php echo $cert['certificate_code']; ?>')">
                                                <i class="fas fa-ban"></i>
                                            </button>
                                            <a href="<?php echo $file_path;?>" download>downloas</a>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p>No certificates found.</p>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- Footer -->
    <footer class="footer">
        <div class="footer-content">
            <div class="copyright">© <?php echo date('Y'); ?> Lich Gogo School. All rights reserved.</div>
            <div class="footer-links">
                <a href="#">Privacy Policy</a>
                <a href="#">Terms of Service</a>
                <a href="#">Help Center</a>
            </div>
        </div>
    </footer>
    
    <!-- Issue Certificate Modal -->
    <div id="issueModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Issue New Certificate</h3>
                <button class="modal-close" onclick="closeModal()">×</button>
            </div>
            <form action="" method="POST">
                <div class="modal-body">
                    <div class="form-group">
                        <label for="student_id">Student ID</label>
                        <input type="text" id="student_id" name="id" placeholder="Enter student ID" required>
                    </div>
                    <div class="form-group">
                        <label for="course_name">Course Name</label>
                        <input type="text" id="course_name" name="course_name" placeholder="Enter course name" required>
                    </div>
                    <div class="form-group">
                        <label for="year">Year</label>
                        <input type="text" id="year" name="year" placeholder="e.g., 2023" required>
                    </div>
                    <div class="form-group">
                        <label for="semester">Semester</label>
                        <select id="semester" name="semester" required>
                            <option value="">Select semester</option>
                            <option value="1">Semester 1</option>
                            <option value="2">Semester 2</option>
                            <option value="3">Semester 3</option>
                            <option value="4">Semester 4</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="expiry_date">Expiry Date</label>
                        <input type="date" id="expiry_date" name="expiry_date" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="closeModal()">Cancel</button>
                    <button type="submit" name="generate" class="btn btn-primary">Generate Certificate</button>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Verify Certificate Modal -->
    <div id="verifyModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Verify Certificate</h3>
                <button class="modal-close" onclick="closeverifyModal()">×</button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label for="verify_certificate_id">Certificate ID</label>
                    <input type="text" id="verify_certificate_id" placeholder="Enter Certificate ID">
                </div>
                <div id="verificationResult" style="display:none; margin-top:20px; padding:15px; background:#f8f9fa; border-radius:6px;"></div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" onclick="closeverifyModal()">Cancel</button>
                <button class="btn btn-primary" >Verify Certificate</button>
            </div>
        </div>
    </div>

    <script>
        // Mobile menu toggle
        document.getElementById('menuToggle').addEventListener('click', function() {
            document.getElementById('navLinks').classList.toggle('active');
        });
        
        // Close mobile menu when clicking outside
        document.addEventListener('click', function(event) {
            const navLinks = document.getElementById('navLinks');
            const menuToggle = document.getElementById('menuToggle');
            
            if (!navLinks.contains(event.target) && !menuToggle.contains(event.target)) {
                navLinks.classList.remove('active');
            }
        });    
        function openModal(){
            document.getElementById('issueModal').style.display='flex';
        }  
        function closeModal(){
                  document.getElementById('issueModal').style.display='none';
              }
              function openverifyModal(){
                 document.getElementById('verifyModal').style.display='flex';
              }    
              function closeverifyModal(){
                document.getElementById('verifyModal').style.display='none';
              }  
    </script>
</body>
</html>