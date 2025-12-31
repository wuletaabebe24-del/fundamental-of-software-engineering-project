<?php
session_start(); 
require '../connection1.php';
$studid= "";
$fullname= "";
 $email= "";
$department= "";
$address= ""; 
 $username = "";
$department = "";
$year = "";
$semester= "";
 $phone= "";
$gender= "";

if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    if (!isset($_GET['id'])) {
        header('location: manage_grade.php');
        exit;
    }
    $studid = $_GET['id'];
    $sql = "SELECT * FROM users WHERE id = '$studid'";
    $result = mysqli_query($connect, $sql);
    $row = $result->fetch_assoc();
    if (!$row) {
        header('location: manage_user.php');
        exit;
    }
    $fullname = $row['full_name'];
    $department = $row['department'];
    $email = $row['email'];
    $phone = $row['phone'];
    $address = $row['address'];
    $gender = $row['gender'];
    $username = $row['username'];
} else {
    if (isset($_POST['save'])) {
        $fullname = $_POST['fullname'];
        $email = $_POST['email'];
        $department = $_POST['dpt'];
        $address = $_POST['address'];
        $phone = $_POST['phone'];
        $gender = $_POST['gender'];
        $username = $_POST['username'];
        $year = $_POST['year'];
        $semester = $_POST['semister'];  
        do {
            if (empty($fullname) || empty($email) || empty($phone) || empty($address) || empty($gender) || empty($department) || empty($year) || empty($semester)) {
                echo "<script>alert('All fields are required!')</script>";
                break;
            }
            
            $query = "UPDATE users SET full_name = '$fullname', email = '$email', department = '$department', gender = '$gender', username = '$username', phone = '$phone', address = '$address' WHERE id = '$studid'";
            $queryrun = mysqli_query($connect, $query);
            
            if ($queryrun) {
                echo "<script>
                 alert('User successfully edited!');
                window.location.href = 'manage_user.php';
                </script>";
                exit;
            } else {
                echo "<script>alert('Update failed!')</script>";
                break;
            }
        } while (true);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Grade - Registrar Portal</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background-color: #f5f7fa;
            display: flex;
            min-height: 100vh;
        }
        
        /* Sidebar Styles */
        .sidebar {
            width: 250px;
            background: linear-gradient(180deg, #2c3e50 0%, #1a252f 100%);
            color: white;
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
            z-index: 100;
        }
        
        .logo {
            padding: 20px;
            display: flex;
            align-items: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .logo i {
            font-size: 2rem;
            margin-right: 15px;
            color: #4f6df5;
        }
        
        .logo h2 {
            font-size: 1.5rem;
            font-weight: 600;
        }
        
        .sidebar-menu {
            list-style: none;
            padding: 20px 0;
        }
        
        .sidebar-menu li {
            margin-bottom: 5px;
        }
        
        .sidebar-menu a {
            display: flex;
            align-items: center;
            color: #bdc3c7;
            text-decoration: none;
            padding: 15px 25px;
            transition: all 0.3s;
            border-left: 4px solid transparent;
        }
        
        .sidebar-menu a:hover {
            background: rgba(255, 255, 255, 0.05);
            color: white;
            border-left-color: #4f6df5;
        }
        
        .sidebar-menu a.active {
            background: rgba(79, 109, 245, 0.1);
            color: white;
            border-left-color: #4f6df5;
        }
        
        .sidebar-menu i {
            width: 25px;
            margin-right: 15px;
            font-size: 1.1rem;
        }
        
        #logoutBtn {
            color: #e74c3c;
        }
        
        #logoutBtn:hover {
            background: rgba(231, 76, 60, 0.1);
            border-left-color: #e74c3c;
        }
        
        /* Main Content */
        .main-content {
            flex: 1;
            margin-left: 250px;
            padding: 20px;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        
        .modal-overlay {
            width: 100%;
            max-width: 800px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }
        
        .modal-header {
            background: linear-gradient(135deg, #4f6df5 0%, #3a56d5 100%);
            color: white;
            padding: 20px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .modal-header h3 {
            font-size: 1.5rem;
            font-weight: 600;
        }
        
        .close-modal {
            background: rgba(255, 255, 255, 0.2);
            border: none;
            color: white;
            font-size: 1.8rem;
            cursor: pointer;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: background 0.3s;
        }
        
        .close-modal:hover {
            background: rgba(255, 255, 255, 0.3);
        }
        
        .modal-body {
            padding: 30px;
        }
        
        .form-row {
            display: flex;
            flex-wrap: wrap;
            margin: 0 -10px 20px;
        }
        
        .form-group {
            padding: 0 10px;
            margin-bottom: 20px;
        }
        
        .form-group.half {
            flex: 0 0 50%;
            max-width: 50%;
        }
        
        .form-group.full {
            flex: 0 0 100%;
            max-width: 100%;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: #333;
            font-size: 0.9rem;
        }
        
        input, select {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 0.95rem;
            transition: all 0.3s;
            background-color: #fff;
        }
        
        input:focus, select:focus {
            outline: none;
            border-color: #4f6df5;
            box-shadow: 0 0 0 3px rgba(79, 109, 245, 0.1);
        }
        
        input:hover, select:hover {
            border-color: #bbb;
        }
        
        select {
            appearance: none;
            background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right 15px center;
            background-size: 16px;
            padding-right: 40px;
        }
        
        .section-actions {
            display: flex;
            justify-content: flex-end;
            gap: 15px;
            padding-top: 20px;
            border-top: 1px solid #eee;
            margin-top: 30px;
        }
        
        button {
            padding: 12px 28px;
            border: none;
            border-radius: 6px;
            font-size: 0.95rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #4f6df5 0%, #3a56d5 100%);
            color: white;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(79, 109, 245, 0.3);
        }
        
        .btn-danger {
            background: #f8f9fa;
            color: #666;
            border: 1px solid #ddd;
        }
        
        .btn-danger:hover {
            background: #e9ecef;
            border-color: #ccc;
        }
        
        /* Responsive adjustments */
        @media (max-width: 992px) {
            .sidebar {
                width: 70px;
            }
            
            .sidebar .logo h2,
            .sidebar-menu span {
                display: none;
            }
            
            .main-content {
                margin-left: 70px;
            }
            
            .logo i {
                margin-right: 0;
            }
        }
        
        @media (max-width: 768px) {
            .form-group.half {
                flex: 0 0 100%;
                max-width: 100%;
            }
            
            .modal-body {
                padding: 20px;
            }
            
            .modal-header {
                padding: 15px 20px;
            }
            
            .section-actions {
                flex-direction: column;
            }
            
            button {
                width: 100%;
            }
            
            .sidebar {
                transform: translateX(-100%);
                transition: transform 0.3s;
            }
            
            .sidebar.active {
                transform: translateX(0);
            }
            
            .main-content {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="logo">
            <i class="fas fa-university"></i>
            <h2>Administrator</h2>
        </div>
        <ul class="sidebar-menu">
            <li><a href="admin-dashboard.php"><i class="fas fa-tachometer-alt"></i><span>Dashboard</span></a></li>
            <li><a href="Manage_user.php"><i class="fas fa-user-plus"></i><span>Manage Users</span></a></li>
            <li><a href="manage_privilege_dashboard.php"><i class="fas fa-file-invoice"></i><span>Manage privilege</span></a></li>
            <li><a href="account_management_dashboard.php" class="active"><i class="fas fa-graduation-cap"></i><span>account management</span></a></li>
            <li><a href="Verify_payment.php"><i class="fas fa-certificate"></i><span>Generate Certificates</span></a></li>
            <li><a href="system_setting.php"><i class="fas fa-money-check"></i><span>System Setting</span></a></li>
            <li><a href="../index.php" id="logoutBtn"><i class="fas fa-sign-out-alt"></i><span>Logout</span></a></li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Edit Grade Modal -->
        <div class="modal-overlay" id="gradeModal">
            <div class="modal">
                <form action="edit_user.php" method="POST" id="gradeForm">
                    <div class="modal-header">
                        <h3>Edit Grade</h3>
                        <button type="button" class="close-modal" id="closeModal">&times;</button>
                    </div>
                    <div id="message" style="display: none;"></div>
                    <div class="modal-body">
                        <div class="form-row">
                            <div class="form-group half">
                                <label for="studentId">Full Name</label>
                                <input name="fullname" type="text" id="fullname" value="<?php echo htmlspecialchars($fullname); ?>" required readonly>
                            </div>
                            <div class="form-group half">
                                <input name="id" type="hidden" id="studentId" value="<?php echo htmlspecialchars($studid); ?>" required readonly>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group half">
                                <label for="credits">User Name</label>
                                <input name="username" type="text" id="credits" value="<?php echo htmlspecialchars($username); ?>" required>
                            </div>
                            <div class="form-group half">
                                <label for="courseId">Email</label>
                                <input type="text" name="email" id="courseId" value="<?php echo htmlspecialchars($email); ?>" required>
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group half">
                                <label for="section">Gender</label>
                                <input name="gender" type="text" id="section" value="<?php echo htmlspecialchars($gender); ?>" required>
                            </div>
                            <div class="form-group half">
                                <label for="instructor">Address</label>
                                <input name="address" type="text" id="instructor" value="<?php echo htmlspecialchars($address); ?>" required>
                            </div>
                             <div class="form-group half">
                                <label for="instructor">phone</label>
                                <input name="phone" type="text" id="instructor" value="<?php echo htmlspecialchars($phone); ?>" required>
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group half">
                                <label for="department">Department</label>
                                <input type="text" name="dpt" id="department" value="<?php echo htmlspecialchars($department); ?>" >
                            </div>
                            <div class="form-group half">
                                <label for="year">Academic Year</label>
                                <input type="number" name="year" id="year" value="<?php echo htmlspecialchars($year); ?>"  min="1" max="8">
                            </div>
                        </div>
                        
                        <div class="form-group full">
                            <label for="semester">Semester</label>
                            <input type="number" name="semister" id="semester" value="<?php echo htmlspecialchars($semester); ?>"  min="1" max="3">
                        </div>
                        
                        <div class="section-actions">
                            <button name="save" type="submit" class="btn-primary">Update Grade</button>
                            <button type="button" class="btn-danger" id="cancelBtn">Cancel</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const closeModalBtn = document.getElementById('closeModal');
            const cancelBtn = document.getElementById('cancelBtn');
            
            function closeModal() {
                window.location.href = 'manage_user.php';
            }
            
            if (closeModalBtn) {
                closeModalBtn.addEventListener('click', closeModal);
            }
            
            if (cancelBtn) {
                cancelBtn.addEventListener('click', closeModal);
            }
        });
    </script>
</body>
</html>