<?php require"../connection1.php";?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrar Grade Management System</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        :root {
            --primary-color: #2c3e50;
            --secondary-color: #3498db;
            --accent-color: #e74c3c;
            --success-color: #27ae60;
            --light-bg: #f8f9fa;
            --border-color: #e0e0e0;
            --text-dark: #333;
            --text-light: #777;
            --shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        body {
            background-color: #f5f7fa;
            color: var(--text-dark);
        }

        .container {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar */
        .sidebar {
            width: 250px;
            background-color: var(--primary-color);
            color: white;
            padding: 20px 0;
            transition: all 0.3s;
        }

        .logo {
            display: flex;
            align-items: center;
            padding: 0 20px 30px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .logo i {
            font-size: 28px;
            margin-right: 10px;
            color: var(--secondary-color);
        }

        .logo h2 {
            font-size: 22px;
            font-weight: 600;
        }

        .sidebar-menu {
            list-style: none;
            padding: 20px 0;
        }

        .sidebar-menu li {
            padding: 12px 20px;
            margin: 5px 0;
            transition: all 0.3s;
        }

        .sidebar-menu li:hover, .sidebar-menu li.active {
            background-color: rgba(255, 255, 255, 0.1);
            border-left: 4px solid var(--secondary-color);
        }

        .sidebar-menu li a {
            color: white;
            text-decoration: none;
            display: flex;
            align-items: center;
        }

        .sidebar-menu li i {
            margin-right: 10px;
            width: 20px;
            text-align: center;
        }

        /* Main Content */
        .main-content {
            flex: 1;
            padding: 20px;
            overflow-y: auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 15px;
            border-bottom: 1px solid var(--border-color);
        }

        .header h1 {
            color: var(--primary-color);
            font-size: 28px;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .user-info img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            border: 2px solid var(--secondary-color);
            background-color: #ddd;
            object-fit: cover;
        }

        /* Stats Cards */
        .stats-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background-color: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: var(--shadow);
            display: flex;
            align-items: center;
            transition: transform 0.3s;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            font-size: 24px;
        }

        .stat-icon.students {
            background-color: rgba(52, 152, 219, 0.1);
            color: var(--secondary-color);
        }

        .stat-icon.courses {
            background-color: rgba(46, 204, 113, 0.1);
            color: var(--success-color);
        }

        .stat-icon.pending {
            background-color: rgba(241, 196, 15, 0.1);
            color: #f1c40f;
        }

        .stat-icon.grades {
            background-color: rgba(155, 89, 182, 0.1);
            color: #9b59b6;
        }

        .stat-info h3 {
            font-size: 28px;
            margin-bottom: 5px;
        }

        .stat-info p {
            color: var(--text-light);
            font-size: 14px;
        }

        /* Content Sections */
        .content-section {
            background-color: white;
            border-radius: 10px;
            padding: 25px;
            margin-bottom: 30px;
            box-shadow: var(--shadow);
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .section-header h2 {
            color: var(--primary-color);
            font-size: 22px;
        }

        .section-actions {
            display: flex;
            gap: 10px;
        }

        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 6px;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: all 0.3s;
        }

        .btn-primary {
            background-color: var(--secondary-color);
            color: white;
        }

        .btn-primary:hover {
            background-color: #2980b9;
        }

        .btn-success {
            background-color: var(--success-color);
            color: white;
        }

        .btn-success:hover {
            background-color: #219955;
        }

        .btn-danger {
            background-color: var(--accent-color);
            color: white;
        }

        .btn-danger:hover {
            background-color: #c0392b;
        }

        /* Table */
        .table-container {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead {
            background-color: var(--light-bg);
            border-bottom: 2px solid var(--border-color);
        }

        th {
            padding: 15px;
            text-align: left;
            font-weight: 600;
            color: var(--primary-color);
        }

        td {
            padding: 15px;
            border-bottom: 1px solid var(--border-color);
        }

        tr:hover {
            background-color: rgba(52, 152, 219, 0.05);
        }

        .grade {
            padding: 5px 10px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 14px;
        }

        .grade-a {
            background-color: rgba(46, 204, 113, 0.2);
            color: var(--success-color);
        }

        .grade-b {
            background-color: rgba(52, 152, 219, 0.2);
            color: var(--secondary-color);
        }

        .grade-c {
            background-color: rgba(241, 196, 15, 0.2);
            color: #f39c12;
        }

        .grade-d {
            background-color: rgba(231, 76, 60, 0.2);
            color: var(--accent-color);
        }

        .action-btns {
            display: flex;
            gap: 8px;
        }

        .action-btn {
            width: 32px;
            height: 32px;
            border-radius: 5px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            color: white;
        }

        .edit-btn {
            background-color: var(--secondary-color);
        }

        .delete-btn {
            background-color: var(--accent-color);
        }

        .status {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: 600;
        }

        .status-pending {
            background-color: rgba(241, 196, 15, 0.2);
            color: #f39c12;
        }

        .status-approved {
            background-color: rgba(46, 204, 113, 0.2);
            color: var(--success-color);
        }

        /* Form */
        .form-group {
            margin-bottom: 20px;
        }

        .form-row {
            display: flex;
            gap: 20px;
            margin-bottom: 20px;
        }

        .form-group.half {
            flex: 1;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: var(--primary-color);
        }

        input, select {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid var(--border-color);
            border-radius: 6px;
            font-size: 16px;
        }

        input:focus, select:focus {
            outline: none;
            border-color: var(--secondary-color);
        }

        /* Modal */
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: rgba(0, 0, 0, 0.5);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 1000;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s;
        }

        .modal-overlay.active {
            opacity: 1;
            visibility: visible;
        }

        .modal {
            background-color: white;
            border-radius: 10px;
            width: 90%;
            max-width: 700px;
            max-height: 90vh;
            overflow-y: auto;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }

        .modal-header {
            padding: 20px 25px;
            border-bottom: 1px solid var(--border-color);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .modal-header h3 {
            color: var(--primary-color);
        }

        .close-modal {
            background: none;
            border: none;
            font-size: 24px;
            cursor: pointer;
            color: var(--text-light);
        }

        .modal-body {
            padding: 25px;
        }

        /* Responsive */
        @media (max-width: 992px) {
            .sidebar {
                width: 70px;
            }
            
            .logo h2, .sidebar-menu li span {
                display: none;
            }
            
            .logo {
                justify-content: center;
                padding: 0 0 30px;
            }
            
            .logo i {
                margin-right: 0;
                font-size: 32px;
            }
            
            .sidebar-menu li {
                display: flex;
                justify-content: center;
                padding: 15px 0;
            }
            
            .sidebar-menu li i {
                margin-right: 0;
                font-size: 20px;
            }
        }

        @media (max-width: 768px) {
            .container {
                flex-direction: column;
            }
            
            .sidebar {
                width: 100%;
                padding: 15px 0;
            }
            
            .sidebar-menu {
                display: flex;
                justify-content: space-around;
                padding: 0;
            }
            
            .sidebar-menu li {
                padding: 10px;
                margin: 0;
                border-left: none;
                border-bottom: 4px solid transparent;
            }
            
            .sidebar-menu li:hover, .sidebar-menu li.active {
                border-left: none;
                border-bottom: 4px solid var(--secondary-color);
            }
            
            .form-row {
                flex-direction: column;
                gap: 0;
            }
        }
        .delete{
            background: black;
            text-decoration: none;
            padding: 5px;
            color: white;
        }
        .approve{
           background: black;
           text-decoration: none;
           padding: 5px; 
           color: white;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Sidebar -->
        <div class="sidebar">
            <div class="logo">
                <i class="fas fa-university"></i>
                <h2>Registrar</h2>
            </div>
            <ul class="sidebar-menu">
                <li><a href="registrar-dashboard.php" class="active"><i class="fas fa-tachometer-alt"></i><span>Dashboard</span></a></li>
                <li><a href="Manage_Enrollment.php"><i class="fas fa-user-plus"></i><span>Manage Enrollment</span></a></li>
                <li><a href="manage_grade.php"><i class="fas fa-graduation-cap"></i><span>Manage Grades</span></a></li>
                <li><a href="#"><i class="fas fa-certificate"></i><span>Generate Certificates</span></a></li>
                 <li><a href="#"><i class="fas fa-receipt"></i><span>Setting</span></a></li>
                <li><a href="../index.php" id="logoutBtn"><i class="fas fa-sign-out-alt"></i><span>Logout</span></a></li>
            </ul>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <!-- Header -->
            <div class="header">
                <h1>Grade Management Dashboard</h1>
                <div class="user-info">
                    <div>
                        <h3>Registrar</h3>
                        <p>LichGogo Registrar Office</p>
                    </div>
                    <img src="" alt="User">
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="stats-container">
                <div class="stat-card">
                    <div class="stat-icon students">
                        <i class="fas fa-user-graduate"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php
                        $query="select * from users where role='student'";
                        $query_run=mysqli_query($connect,$query);
                        if ($pendingtotal=mysqli_num_rows($query_run)) {
                           echo $pendingtotal;
                        }
                        else{
                            echo '0';
                        }
                        ?></h3>
                        <p>Total Students</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon courses">
                        <i class="fas fa-book-open"></i>
                    </div>
                    <div class="stat-info">
                        <h3>142</h3>
                        <p>Active Courses</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon pending">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div class="stat-info">
                        <h3>23</h3>
                        <p>All Instructor
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon grades">
                        <i class="fas fa-clipboard-check"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php
                        $query="select * from grades";
                        $query_run=mysqli_query($connect,$query);
                        if ($pendingtotal=mysqli_num_rows($query_run)) {
                           echo $pendingtotal;
                        }
                        else{
                            echo '0';
                        }
                        ?></h3>
                        <p>Grades Processed</p>
                    </div>
                </div>
            </div>

            <!-- Grade Management Section -->
            <div class="content-section">
                <div class="section-header">
                    <h2>Student Grades</h2>
                    <div class="section-actions">
                        <button onclick="disp()" class="btn btn-primary" id="addGradeBtn">
                            <i class="fas fa-plus"></i> Add Grade
                        </button>
                        <button class="btn btn-success">
                            <i class="fas fa-file-export"></i> Export
                        </button>
                    </div>
                </div>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Student ID</th>
                                <th>grade id</th>
                                <th>Course id</th>
                                <th>Section</th>
                                <th>Grade</th>
                                <th>Credits</th>
                                <th>Department</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="gradesTableBody">
                           <?php
                           $sql="select * from grades";
                           $query_run=mysqli_query($connect,$sql);
                           while ($row=$query_run->fetch_assoc()) {
                            echo "
                              <tr>
                                <td>".$row['student_id']."</td>
                                <td>".$row['grade_id']."</td>
                                <td>".$row['course_id']."</td>
                                <td>".$row['section']."</td>
                                <td>".$row['grade_letter']."</td>
                                <td>".$row['credit']."</td>
                                <td>".$row['department']."</td>
                                <td>
                                  <a   class='approve' class='btn btn-danger btn-sm' href='editgrade.php?grade_id=$row[grade_id]'><i class='fa-solid fa-house-medical-circle-check'></i>Edit</a>
                          <a class='delete' class='btn btn-danger btn-sm' href='gradedelete.php?grade_id=$row[grade_id]'><i class='fa-solid fa-delete-left'></i>delete</a>
                                </td>
                            </tr>
                            ";
                               // code...
                           }
                           ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Add/Edit Grade Modal -->
    <div class="modal-overlay" id="gradeModal">
        <div class="modal">
            <form action="manage_grade.php" method="POST" id="gradeForm">
            <div class="modal-header">
                <h3>Add/Edit Grade</h3>
                <button class="close-modal" id="closeModal">&times;</button>
            </div>
            <div class="modal-body">
                    <div class="form-row">
                        <div class="form-group half">
                            <label for="studentId">Student ID</label>
                            <input name="id" type="text" id="studentId" required>
                        </div>
                        <div class="form-group half">
                            <label for="studentName">Grade value in number</label>
                            <input name="gradevalue" type="text" id="studentName" required>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group half">
                            <label for="grade">Grade Letter</label>
                            <select name="gradeletter" id="grade" required>
                                <option value="">Select a grade</option>
                                <option value="A+">A+ (4.0)</option>
                                <option value="A">A (4.0)</option>
                                <option value="A-">A- (3.7)</option>
                                <option value="B+">B+ (3.3)</option>
                                <option value="B">B (3.0)</option>
                                <option value="B-">B- (2.7)</option>
                                <option value="C+">C+ (2.3)</option>
                                <option value="C">C (2.0)</option>
                                <option value="D">D (1.0)</option>
                                <option value="F">F (0.0)</option>
                            </select>
                        </div>
                        <div class="form-group half">
                            <label for="credits">Credits</label>
                            <input name="credits" type="number" id="credits" min="1" max="20"  required>
                        </div>
                    </div>
                     
                    <div class="form-row">
                        <div class="form-group half">
                            <label for="course">Course Id</label>
                           <input type="text" name="courseid" required>
                        </div>
                        <div class="form-group half">
                            <label for="section">Section</label>
                            <input name="section" type="text" id="section" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="instructor">Instructor</label>
                        <input name="instructor" type="text" id="instructor" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="status">department</label>
                        <input type="text" name="dpt" required>
                    </div>
                    <div class="form-group">
                        <label for="status">Year</label>
                        <input type="number" name="year" required>
                    </div>
                      <div class="form-group">
                        <label for="status">Semister</label>
                        <input type="number" name="semister" required>
                    </div>
                    <div class="section-actions" style="margin-top: 30px;">
                        <button name="save" type="submit" class="btn btn-primary">Save Grade</button>
                        <button type="button" class="btn btn-danger" id="cancelBtn">Cancel</button>
                    </div>
            </div>
             </form>
        </div>
    </div>
    <?php
    if (isset($_POST['save'])) {
    $id=$_POST['id'];
    $course=$_POST['courseid'];
    $section=$_POST['section'];
    $grade=$_POST['gradeletter'];
    $credits=$_POST['credits'];
    $department=$_POST['dpt'];
     $year=$_POST['year'];
      $semester=$_POST['semister'];
      $gradevalue=$_POST['gradevalue'];
    $instructor=$_POST['instructor'];
    $sql="select * from grades where course_id='$course' and student_id='$id'";
    $query_run=mysqli_query($connect,$sql);
    if (mysqli_num_rows($query_run)>0) {
         echo("<script>alert('grade already exist!')</script>");
    }
    else{
    $query="insert into grades (student_id,course_id,grade_letter,credit,instructor,department,section,grade_value,academic_year,semester) values ('$id','$course','$grade','$credits','$instructor','$department','$section','$gradevalue','$year','$semester')";
        $queryrun=mysqli_query($connect,$query);
        if ($queryrun) {
          echo("<script>alert('grade successfull added !')</script>");
        }
        else{
        echo("<script>alert('failed !')</script>");
    }
    }
}
    ?>

    <script>

        // Function to open modal for adding/editing
        function disp() {
            gradeForm.reset();
            gradeForm.setAttribute('data-mode', 'add');
            gradeForm.setAttribute('data-index', '-1');
            gradeModal.classList.add('active');
        }

        // Close modal
        closeModal.addEventListener('click', () => {
            gradeModal.classList.remove('active');
        });

        cancelBtn.addEventListener('click', () => {
            gradeModal.classList.remove('active');
        });

        // Close modal when clicking outside
        gradeModal.addEventListener('click', (e) => {
            if (e.target === gradeModal) {
                gradeModal.classList.remove('active');
            }
        });
       
    </script>
</body>
</html>