<?php session_start();
require '../connection1.php';
 ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Assessment Portal</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }

        body {
            background-color: #f5f5f5;
            color: #333;
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar Styles */
        .sidebar {
            width: 250px;
            background: #2c3e50;
            color: white;
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            overflow-y: auto;
        }

        .sidebar-header {
            padding: 20px;
            text-align: center;
            border-bottom: 1px solid #34495e;
        }

        .sidebar-header h3 {
            font-size: 20px;
            margin-bottom: 5px;
            color: white;
        }

        .sidebar-header p {
            font-size: 14px;
            color: #bdc3c7;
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
            padding: 12px 20px;
            color: #bdc3c7;
            text-decoration: none;
            transition: all 0.3s;
        }

        .sidebar-menu a:hover {
            background: #34495e;
            color: white;
        }

        .sidebar-menu a.active {
            background: #4a6ee0;
            color: white;
        }

        .sidebar-menu i {
            width: 20px;
            margin-right: 10px;
            text-align: center;
        }

        .sidebar-menu span {
            font-size: 14px;
        }

        /* Main Content */
        .main-content {
            flex: 1;
            margin-left: 250px;
            padding: 20px;
        }

        .container {
            width: 1200px;
            margin: 0 auto;
        }

        /* Header */
        .header {
            background: white;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
            border: 1px solid #ddd;
            text-align: center;
        }

        .header h1 {
            font-size: 24px;
            font-weight: bold;
            color: #333;
            margin-bottom: 5px;
        }

        .header p {
            color: #666;
            font-size: 14px;
        }

        /* Forms Container */
        .forms-container {
            width: 100%;
            margin-bottom: 20px;
        }

        .form-left {
            width: 48%;
            float: left;
        }

        .form-right {
            width: 48%;
            float: right;
        }

        .clearfix {
            clear: both;
        }

        /* Form Card */
        .form-card {
            background: white;
            border-radius: 8px;
            padding: 20px;
            border: 1px solid #ddd;
            margin-bottom: 20px;
        }

        .form-card h2 {
            font-size: 18px;
            font-weight: bold;
            color: #333;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 2px solid #4a6ee0;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-label {
            display: block;
            font-weight: bold;
            color: #555;
            margin-bottom: 5px;
        }

        .form-input, .form-select, .form-textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
            background: white;
        }

        .form-textarea {
            height: 120px;
            resize: vertical;
        }

        .form-btn {
            padding: 12px 24px;
            border: none;
            border-radius: 4px;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.3s;
        }

        .submit-btn {
            background: #4a6ee0;
            color: white;
        }

        .submit-btn:hover {
            background: #3a5ec0;
        }

        .view-btn {
            background: #10b981;
            color: white;
        }

        .view-btn:hover {
            background: #0da271;
        }

        /* Assessments Container */
        .assessments-container {
            background: white;
            border-radius: 8px;
            padding: 20px;
            border: 1px solid #ddd;
            margin-top: 20px;
        }

        .assessments-header {
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid #4a6ee0;
        }

        .assessments-title {
            font-size: 20px;
            font-weight: bold;
            color: #333;
            text-align: center;
            margin-bottom: 10px;
        }

        /* Assessments Table */
        .assessments-table {
            width: 100%;
            border-collapse: collapse;
        }

        .assessments-table th {
            background: #f0f0f0;
            padding: 12px;
            text-align: left;
            font-weight: bold;
            color: #333;
            border-bottom: 2px solid #4a6ee0;
        }

        .assessments-table td {
            padding: 12px;
            border-bottom: 1px solid #eee;
        }

        .assessments-table tr:hover {
            background: #f9f9f9;
        }

        .status-submitted {
            background: #d1fae5;
            color: #065f46;
            padding: 4px 8px;
            border-radius: 4px;
            font-weight: bold;
        }

        .status-pending {
            background: #fef3c7;
            color: #92400e;
            padding: 4px 8px;
            border-radius: 4px;
            font-weight: bold;
        }

        .status-overdue {
            background: #fee2e2;
            color: #991b1b;
            padding: 4px 8px;
            border-radius: 4px;
            font-weight: bold;
        }

        .file-upload {
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
            width: 100%;
        }

        /* Message div */
        #message {
            padding: 10px;
            margin-bottom: 10px;
            text-align: center;
            font-weight: bold;
            color: #065f46;
            font-size: 16px;
            background: #d1fae5;
            border-radius: 4px;
            display: none;
        }

        .error-message {
            color: #dc2626;
            background: #fee2e2;
        }

        /* File Upload Section */
        .file-upload-section {
            border: 2px dashed #4a6ee0;
            padding: 20px;
            text-align: center;
            border-radius: 8px;
            margin-top: 10px;
            background: #f8fafc;
        }

        .file-upload-label {
            display: block;
            cursor: pointer;
            padding: 10px;
        }

        .file-name {
            margin-top: 10px;
            font-size: 14px;
            color: #666;
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="sidebar-header">
            <h3>Student Dashboard</h3>
            <p>Lich Gogo Excellence</p>
        </div>
        <ul class="sidebar-menu">
            <li><a href="student-dashboard.php"><i class="fas fa-tachometer-alt"></i><span>Dashboard</span></a></li>
            <li><a href="view_all_course.php"><i class="fas fa-book-open"></i><span>My Courses</span></a></li>
            <li><a href="assessment.php" class="active"><i class="fas fa-tasks"></i><span>Assessments</span></a></li>
            <li><a href="grade_and_result.php"><i class="fas fa-chart-line"></i><span>Grades & Results</span></a></li>
            <li><a href="#"><i class="fas fa-calendar-alt"></i><span>Schedule & Progress</span></a></li>
            <li><a href="#"><i class="fas fa-comments"></i><span>Discussion Forum</span></a></li>
            <li><a href="#"><i class="fas fa-file-invoice-dollar"></i><span>Payments</span></a></li>
            <li><a href="../index.php" id="logoutBtn"><i class="fas fa-sign-out-alt"></i><span>Logout</span></a></li>
        </ul>
    </aside>

    <!-- Main Content -->
    <div class="main-content">
        <div class="container">
            <!-- Header -->
            <header class="header">
                <h1><i class="fas fa-tasks"></i> Student Assessment Portal</h1>
                <p>Submit your work and view all assessments</p>
            </header>
            
            <div id="message"></div>

            <!-- Submit Work Section -->
            <div class="form-card">
                <h2><i class="fas fa-upload"></i> Submit Assessment Work</h2>
                <form id="submitForm" action="assessment.php" method="POST" enctype="multipart/form-data">
                    <div class="form-group">
                        <label class="form-label">Select Assessment</label>
                        <select name="assessment_id" class="form-select" id="assessmentSelect" required>
                            <option value="">-- Select Assessment --</option>
                            <?php
                            /*
                            // Fetch assessments for the current student
                            $student_id = $_SESSION['user_id'];
                            $sql = "SELECT a.*, c.course_name 
                                    FROM assessments a 
                                    JOIN courses c ON a.course_id = c.course_id 
                                    JOIN student_courses sc ON c.course_id = sc.course_id 
                                    WHERE sc.student_id = '$student_id' 
                                    AND a.deadline > NOW()";
                            $result = mysqli_query($connect, $sql);
                            
                            if (mysqli_num_rows($result) > 0) {
                                while($row = mysqli_fetch_assoc($result)) {
                                    echo "<option value='{$row['assessment_id']}'>
                                            {$row['course_name']} - {$row['assessment_title']} 
                                            (Due: " . date('M d, Y', strtotime($row['deadline'])) . ")
                                          </option>";
                                }
                            } else {
                                echo "<option value=''>No assessments available</option>";
                            }
                            */
                            ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Additional Notes/Comments</label>
                        <textarea name="notes" class="form-textarea" placeholder="Add any additional notes or comments about your submission..."></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Upload File</label>
                        <div class="file-upload-section">
                            <label class="file-upload-label">
                                <i class="fas fa-cloud-upload-alt" style="font-size: 48px; color: #4a6ee0;"></i>
                                <p>Click to upload or drag and drop</p>
                                <p style="font-size: 12px; color: #666;">Maximum file size: 10MB</p>
                                <input type="file" name="submission_file" id="fileInput" class="file-upload" required 
                                       accept=".pdf,.doc,.docx,.ppt,.pptx,.txt,.zip,.rar">
                            </label>
                            <div id="fileName" class="file-name"></div>
                        </div>
                    </div>
                    
                    <button type="submit" name="submit_assessment" class="form-btn submit-btn">
                        <i class="fas fa-paper-plane"></i> Submit Assessment
                    </button>
                </form>
                
                <?php
                /*
                // Handle assessment submission
                if (isset($_POST['submit_assessment'])) {
                    $assessment_id = $_POST['assessment_id'];
                    $student_id = $_SESSION['user_id'];
                    $notes = $_POST['notes'];
                    $submission_date = date('Y-m-d H:i:s');
                    
                    // Handle file upload
                    if (isset($_FILES['submission_file'])) {
                        $file_name = $_FILES['submission_file']['name'];
                        $file_tmp = $_FILES['submission_file']['tmp_name'];
                        $file_size = $_FILES['submission_file']['size'];
                        $file_error = $_FILES['submission_file']['error'];
                        
                        // Check for upload errors
                        if ($file_error === 0) {
                            // Check file size (10MB max)
                            if ($file_size <= 10485760) {
                                // Generate unique filename
                                $file_ext = pathinfo($file_name, PATHINFO_EXTENSION);
                                $new_file_name = "submission_" . $student_id . "_" . time() . "." . $file_ext;
                                $upload_path = "../uploads/submissions/" . $new_file_name;
                                
                                // Create uploads directory if it doesn't exist
                                if (!is_dir("../uploads/submissions/")) {
                                    mkdir("../uploads/submissions/", 0777, true);
                                }
                                
                                // Move uploaded file
                                if (move_uploaded_file($file_tmp, $upload_path)) {
                                    // Insert submission into database
                                    $sql = "INSERT INTO submissions (assessment_id, student_id, submission_file, notes, submission_date, status) 
                                            VALUES ('$assessment_id', '$student_id', '$new_file_name', '$notes', '$submission_date', 'submitted')";
                                    
                                    if (mysqli_query($connect, $sql)) {
                                        echo "<script>
                                            document.getElementById('message').innerHTML = 'Assessment submitted successfully!';
                                            document.getElementById('message').style.display = 'block';
                                            setTimeout(function() {
                                                document.getElementById('message').style.display = 'none';
                                            }, 5000);
                                        </script>";
                                    } else {
                                        echo "<script>
                                            document.getElementById('message').innerHTML = 'Error submitting assessment. Please try again.';
                                            document.getElementById('message').className = 'error-message';
                                            document.getElementById('message').style.display = 'block';
                                        </script>";
                                    }
                                } else {
                                    echo "<script>
                                        document.getElementById('message').innerHTML = 'Error uploading file. Please try again.';
                                        document.getElementById('message').className = 'error-message';
                                        document.getElementById('message').style.display = 'block';
                                    </script>";
                                }
                            } else {
                                echo "<script>
                                    document.getElementById('message').innerHTML = 'File size exceeds 10MB limit.';
                                    document.getElementById('message').className = 'error-message';
                                    document.getElementById('message').style.display = 'block';
                                </script>";
                            }
                        } else {
                            echo "<script>
                                document.getElementById('message').innerHTML = 'Error uploading file. Please try again.';
                                document.getElementById('message').className = 'error-message';
                                document.getElementById('message').style.display = 'block';
                            </script>";
                        }
                    }
                }
                */
                ?>
            </div>

            <!-- View All Assessments Section -->
            <div class="assessments-container">
                <div class="assessments-header">
                    <h2 class="assessments-title"><i class="fas fa-list"></i> All Assessments</h2>
                </div>
                
                <table class="assessments-table">
                    <thead>
                        <tr>
                            <th>Assessment Title</th>
                            <th>Course</th>
                            <th>Type</th>
                            <th>Deadline</th>
                            <th>Status</th>
                            <th>Submission Date</th>
                            <th>Grade</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        /*
                        // Fetch all assessments for the current student
                        $student_id = $_SESSION['user_id'];
                        $sql = "SELECT a.*, c.course_name, s.submission_date, s.status as submission_status, s.grade 
                                FROM assessments a 
                                JOIN courses c ON a.course_id = c.course_id 
                                JOIN student_courses sc ON c.course_id = sc.course_id 
                                LEFT JOIN submissions s ON a.assessment_id = s.assessment_id AND s.student_id = '$student_id'
                                WHERE sc.student_id = '$student_id' 
                                ORDER BY a.deadline ASC";
                        $result = mysqli_query($connect, $sql);
                        
                        if (mysqli_num_rows($result) > 0) {
                            while($row = mysqli_fetch_assoc($result)) {
                                $deadline = new DateTime($row['deadline']);
                                $current_date = new DateTime();
                                
                                // Determine status
                                if ($row['submission_status'] == 'submitted') {
                                    $status = "<span class='status-submitted'>Submitted</span>";
                                } else if ($current_date > $deadline) {
                                    $status = "<span class='status-overdue'>Overdue</span>";
                                } else {
                                    $status = "<span class='status-pending'>Pending</span>";
                                }
                                
                                // Format dates
                                $deadline_formatted = date('M d, Y', strtotime($row['deadline']));
                                $submission_date_formatted = $row['submission_date'] ? 
                                    date('M d, Y', strtotime($row['submission_date'])) : 'Not Submitted';
                                
                                // Display grade or dash
                                $grade = $row['grade'] ? $row['grade'] : '-';
                                
                                echo "
                                <tr>
                                    <td>{$row['assessment_title']}</td>
                                    <td>{$row['course_name']}</td>
                                    <td>{$row['assessment_type']}</td>
                                    <td>{$deadline_formatted}</td>
                                    <td>{$status}</td>
                                    <td>{$submission_date_formatted}</td>
                                    <td><strong>{$grade}</strong></td>
                                </tr>
                                ";
                            }
                        } else {
                            echo "
                            <tr>
                                <td colspan='7' style='text-align: center; padding: 30px;'>
                                    <i class='fas fa-info-circle' style='font-size: 24px; color: #666;'></i>
                                    <p style='margin-top: 10px;'>No assessments found.</p>
                                </td>
                            </tr>
                            ";
                        }*/
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        // Display selected file name
        document.getElementById('fileInput').addEventListener('change', function(e) {
            const fileName = this.files[0] ? this.files[0].name : 'No file selected';
            document.getElementById('fileName').textContent = fileName;
        });
        
        // Form validation
        document.getElementById('submitForm').addEventListener('submit', function(e) {
            const assessmentSelect = document.getElementById('assessmentSelect');
            const fileInput = document.getElementById('fileInput');
            
            if (assessmentSelect.value === '') {
                e.preventDefault();
                alert('Please select an assessment.');
                assessmentSelect.focus();
                return false;
            }
            
            if (!fileInput.files.length) {
                e.preventDefault();
                alert('Please select a file to upload.');
                fileInput.focus();
                return false;
            }
        });
    </script>
</body>
</html>