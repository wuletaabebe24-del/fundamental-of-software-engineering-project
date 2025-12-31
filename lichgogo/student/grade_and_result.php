<?php session_start();
require '../connection1.php';
 ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Grade Portal - Year & Semester View</title>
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

        .form-select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
            background: white;
        }

        .form-btn {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 4px;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
            margin-top: 10px;
        }

        .year-btn {
            background: #4a6ee0;
            color: white;
        }

        .year-btn:hover {
            background: #3a5ec0;
        }

        .semester-btn {
            background: #10b981;
            color: white;
        }

        .semester-btn:hover {
            background: #0da271;
        }

        /* Loading */
        .loading {
            display: none;
            text-align: center;
            padding: 30px;
        }

        .loading p {
            margin-top: 10px;
        }

        /* Results Container */
        .results-container {
            background: white;
            border-radius: 8px;
            padding: 20px;
            border: 1px solid #ddd;
            margin-top: 20px;
            width: 70%;
        }

        .results-header {
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid #4a6ee0;
            position: relative;
        }

        .results-title {
            font-size: 20px;
            font-weight: bold;
            color: #333;
            text-align: center;
            margin-bottom: 10px;
        }

        .gpa-display {
            font-size: 20px;
            font-weight: bold;
            color: white;
            background: #4a6ee0;
            padding: 10px 20px;
            position: absolute;
            margin-left: 85%;
            top: 0;
        }

        /* Grades Table */
        .grades-table {
            width: 100%;
            border-collapse: collapse;
        }

        .grades-table th {
            background: #f0f0f0;
            padding: 12px;
            text-align: left;
            font-weight: bold;
            color: #333;
            border-bottom: 2px solid #4a6ee0;
        }

        .grades-table td {
            padding: 12px;
            border-bottom: 1px solid #eee;
        }

        .grades-table tr:hover {
            background: #f9f9f9;
        }

        /* Message div */
        #message {
            padding: 10px;
            margin-bottom: 10px;
            text-align: center;
            font-weight: bold;
            color: red;
            font-size: 18px;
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
            <li><a href="student-dashboard.php" class="active"><i class="fas fa-tachometer-alt"></i><span>Dashboard</span></a></li>
            <li><a href="#"><i class="fas fa-book-open"></i><span>My Courses</span></a></li>
            <li><a href="assessment.php"><i class="fas fa-tasks"></i><span>Assessments</span></a></li>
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
                <h1><i class="fas fa-graduation-cap"></i> Student Grade Portal</h1>
                <p>View your academic performance by year and semester</p>
            </header>
            <div id="message"></div>

            <!-- Forms Container -->
            <div class="forms-container">
                <!-- Year Grades Form -->
                <div class="form-left">
                    <div class="form-card">
                        <h2><i class="fas fa-calendar-alt"></i> View Yearly Grades</h2>
                        <form id="yearForm" action="grade_and_result.php" method="POST">
                            <div class="form-group">
                                <label class="form-label">Select Academic Year</label>
                                <select name="year" class="form-select" id="yearSelect" required>
                                    <option value="">-- Select Year --</option>
                                    <option value="1">1</option>
                                    <option value="2">2</option>
                                    <option value="3">3</option>
                                    <option value="4">4</option>
                                    <option value="5">5</option>
                                    <option value="6">6</option>
                                    <option value="7">7</option>
                                </select>
                            </div>
                            <button onclick="view()" name="yearly_grade" type="submit" class="form-btn year-btn">
                                <i class="fas fa-eye"></i>
                                View Year Grades
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Semester Grades Form -->
                <div class="form-right">
                    <div class="form-card">
                        <h2><i class="fas fa-calendar"></i> View Semester Grades</h2>
                        <form action="grade_and_result.php" method="POST" id="semesterForm">
                            <div class="form-group">
                                <label class="form-label">Select Academic Year</label>
                                <select name="year" class="form-select" id="semesterYearSelect" required>
                                    <option value="">-- Select Year --</option>
                                    <option value="1">1</option>
                                    <option value="2">2</option>
                                    <option value="3">3</option>
                                    <option value="4">4</option>
                                    <option value="5">5</option>
                                    <option value="6">6</option>
                                    <option value="7">7</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Select Semester</label>
                                <select name="semester" class="form-select" id="semesterSelect" required>
                                    <option value="">-- Select Semester --</option>
                                    <option value="1">1</option>
                                    <option value="2">2</option>
                                </select>
                            </div>
                            <button name="semester_grade" type="submit" class="form-btn semester-btn">
                                <i class="fas fa-eye"></i>
                                View Semester Grades
                            </button>
                        </form>
                    </div>
                </div>
                <div class="clearfix"></div>
            </div>

            <!-- Results Container -->
            <div class="results-container" id="resultsDisplay" style="display: none;">
                <table class="grades-table" id="gradesTable">
                    <caption>
                        <div class="results-header">
                            <div class="results-title">
                                <span id="resultsTitle">Yearly Grades</span>
                            </div>
                            <div class="clearfix"></div>
                        </div>
                    </caption>
                    <thead>
                        <tr id="tableHeader">
                            <th>student id</th>
                            <th>course id</th>
                            <th>grade value</th>
                            <th>grade letter</th>
                            <th>credit</th>
                            <th>academic year</th>
                        </tr>
                    </thead>
                    <tbody id="gradesTableBody">
                        <?php 
                        if (isset($_POST['yearly_grade'])) {
                            $year=$_POST['year'];
                            $sql="select * from grades where student_id='$_SESSION[user_id]' and academic_year='$year'";
                            $sql_run=mysqli_query($connect,$sql);
                            if (mysqli_num_rows($sql_run)>0) {
                                while($row=$sql_run->fetch_assoc()) {
                                    $_SESSION['gpa']=0;
                                    $_SESSION['gpa']=+$row['grade_value'];
                                    echo "
                                    <tr>
                                        <td>$row[student_id]</td>
                                        <td>$row[course_id]</td>
                                        <td>$row[grade_value]</td>
                                        <td>$row[grade_letter]</td>
                                        <td>$row[credit]</td>
                                        <td>$row[academic_year]</td>
                                    </tr>
                                    ";
                                    echo "<script>document.getElementById('resultsDisplay').style.display='flex';</script>";
                                }
                            } else {
                                echo "<script>
                                document.getElementById('message').innerHTML='grade dose not exist for the selected period !';
                                var Id=0;
                                var second=0;
                                function pritmessage() {
                                    document.getElementById('message').style.display='none';
                                }
                                function start() {
                                    Id=window.setTimeout(pritmessage,5000);
                                }
                                start();
                                </script>";
                            }
                        }
                        ?>
                    </tbody>
                </table>
                <div><div id="gpaDisplay">Total GPA: <?php echo $_SESSION['gpa']; ?></div></div>
            </div>

            <!-- Results Container 2 -->
            <div class="results-container" id="resultsDisplay" style="display: none;">
                <table class="grades-table" id="gradesTable">
                    <caption>
                        <div class="results-header">
                            <div class="results-title">
                                <span id="resultsTitle">Yearly Grades</span>
                            </div>
                            <div class="clearfix"></div>
                        </div>
                    </caption>
                    <thead>
                        <tr id="tableHeader">
                            <th>student id</th>
                            <th>course id</th>
                            <th>grade value</th>
                            <th>grade letter</th>
                            <th>credit</th>
                            <th>academic year</th>
                        </tr>
                    </thead>
                    <tbody id="gradesTableBody">
                        <?php 
                        if (isset($_POST['semester_grade'])) {
                            $year=$_POST['year'];
                            $semester=$_POST['semester'];
                            $sql="select * from grades where student_id='$_SESSION[user_id]' and academic_year='$year' and semester='$semester'";
                            $sql_run=mysqli_query($connect,$sql);
                            if (mysqli_num_rows($sql_run)>0) {
                                while($row=$sql_run->fetch_assoc()) {
                                    $_SESSION['gpa']=0;
                                    $_SESSION['gpa']=+$row['grade_value'];
                                    echo "
                                    <tr>
                                        <td>$row[student_id]</td>
                                        <td>$row[course_id]</td>
                                        <td>$row[grade_value]</td>
                                        <td>$row[grade_letter]</td>
                                        <td>$row[credit]</td>
                                        <td>$row[academic_year]</td>
                                    </tr>
                                    ";
                                    echo "<script>document.getElementById('resultsDisplay').style.display='flex';</script>";
                                }
                            } else {
                                echo "<script>document.getElementById('message').innerHTML='grade dose not exist for the selected period !';
                                var Id=0;
                                var second=0;
                                function pritmessage() {
                                    document.getElementById('message').style.display='none';
                                }
                                function start() {
                                    Id=window.setTimeout(pritmessage,5000);
                                }
                                start();
                                </script>";
                            }
                        }
                        ?>
                    </tbody>
                </table>
                <div><div id="gpaDisplay">Total GPA: <?php echo $_SESSION['gpa']; ?></div></div>
            </div>
        </div>
    </div>

    <script>
       
    </script>
</body>
</html>