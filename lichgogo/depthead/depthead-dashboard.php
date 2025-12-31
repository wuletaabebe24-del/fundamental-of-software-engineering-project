<?php require"C:\wamp64\www\lichgogo\connection1.php"?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Department Head Dashboard - Lich Gogo Excellence</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="dashboard">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <h3>Department Head Dashboard</h3>
                <p>Computer Science Department</p>
            </div>
            <ul class="sidebar-menu">
                <li><a href="depthead-dashboard.php" class="active"><i class="fas fa-tachometer-alt"></i><span>Dashboard</span></a></li>
                <li><a href="Createschdule.php"><i class="fas fa-calendar-plus"></i><span>Create Schedule</span></a></li>
                <li><a href="assigninstructor.php"><i class="fas fa-chalkboard-teacher"></i><span>Assign Instructors</span></a></li>
                <li><a href="managecategory.php"><i class="fas fa-list-alt"></i><span>Manage Course Categories</span></a></li>
                <li><a href="#"><i class="fas fa-chart-bar"></i><span>Review Performance</span></a></li>
                <li><a href="manageinstructor.php"><i class="fas fa-users"></i><span>Manage Instructors</span></a></li>
                <li><a href="#" id="logoutBtn"><i class="fas fa-sign-out-alt"></i><span>Logout</span></a></li>
            </ul>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <header class="header">
                <div>
                    <h1>Department Head Dashboard</h1>
                    <p>Welcome back, <span id="userName">Prof. wuleta</span></p>
                    <p>sofware engineering Department</p>
                </div>
                <div class="user-info">
                    <div class="user-avatar" id="userAvatar">A</div>
                    <div>
                        <h4 id="userRole">Department Head</h4>
                        <p id="userEmail">Alex@depthead.edu</p>
                    </div>
                </div>
            </header>

            <!-- Stats Overview -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon student">
                        <i class="fas fa-chalkboard-teacher"></i>
                    </div>
                    <div class="stat-info">
                        <h3>15</h3>
                        <p>Department Instructors</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon instructor">
                        <i class="fas fa-book"></i>
                    </div>
                    <div class="stat-info">
                        <h3>42</h3>
                        <p>Courses Offered</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon course">
                        <i class="fas fa-calendar"></i>
                    </div>
                    <div class="stat-info">
                        <h3>8</h3>
                        <p>Schedules Created</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon payment">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <div class="stat-info">
                        <h3>4.2</h3>
                        <p>Avg. Instructor Rating</p>
                    </div>
                </div>
            </div>

           
            

           

            <!-- Review Course and Instructor Performance  -->
            <section class="content-section">
                <h2><i class="fas fa-chart-bar"></i> Review Course and Instructor Performance </h2>
                <div class="performance-review">
                    <div class="form-group">
                        <label for="selectInstructorReview">Select Instructor for Review</label>
                        <select id="selectInstructorReview">
                            <option value="smith">Dr. melese</option>
                            <option value="johnson">Prof. eyuel</option>
                        </select>
                    </div>
                    
                    <div class="performance-profile">
                        <h4>Instructor Performance Profile - Dr. erkata</h4>
                        <div class="performance-metrics">
                            <div class="metric">
                                <h5>4.3/5.0</h5>
                                <p>Student Evaluation Score</p>
                            </div>
                            <div class="metric">
                                <h5>85%</h5>
                                <p>Student Success Rate</p>
                            </div>
                            <div class="metric">
                                <h5>92%</h5>
                                <p>Course Completion Rate</p>
                            </div>
                            <div class="metric">
                                <h5>4.1/5.0</h5>
                                <p>Peer Review Score</p>
                            </div>
                        </div>
                        
                        <div class="course-performance">
                            <h5>Course Performance Report</h5>
                            <div class="table-container">
                                <table class="data-table">
                                    <thead>
                                        <tr>
                                            <th>Course</th>
                                            <th>Enrollment</th>
                                            <th>Avg. Grade</th>
                                            <th>Success Rate</th>
                                            <th>Trend</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>CS101</td>
                                            <td>45</td>
                                            <td>B+</td>
                                            <td>92%</td>
                                            <td><i class="fas fa-arrow-up success"></i> Improved</td>
                                        </tr>
                                        <tr>
                                            <td>CS201</td>
                                            <td>38</td>
                                            <td>B</td>
                                            <td>85%</td>
                                            <td><i class="fas fa-minus"></i> Stable</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <button class="btn-primary">Finalize Review</button>
                </div>
            </section>

            <!-- Manage Instructor-->
            <section class="content-section">
                <h2><i class="fas fa-users"></i> Manage Instructor </h2>
                <div class="instructor-management">
                    <div class="form-group">
                        <button class="btn-primary" id="addInstructorBtn">Add New Instructor</button>
                        <button class="btn-secondary">Update Instructor</button>
                        <button class="btn-danger">Remove Instructor</button>
                    </div>
                    
                    <!-- Add Instructor Form -->
                    <div id="addInstructorForm" style="display: none; margin-top: 20px;">
                        <h4>Add New Instructor</h4>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="instructorName">Full Name</label>
                                <input type="text" id="instructorName" placeholder="Enter instructor name">
                            </div>
                            <div class="form-group">
                                <label for="instructorEmail">Email</label>
                                <input type="email" id="instructorEmail" placeholder="Enter instructor email">
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="instructorDept">Department</label>
                                <input type="text" id="instructorDept" value="Computer Science" readonly>
                            </div>
                            <div class="form-group">
                                <label for="instructorCourses">Assigned Courses</label>
                                <input type="text" id="instructorCourses" placeholder="Enter course codes">
                            </div>
                        </div>
                        <button class="btn-success">Save Instructor</button>
                    </div>
                    
                    <div class="instructors-list" style="margin-top: 20px;">
                        <h4>Department Instructors</h4>
                        <div class="table-container">
                            <table class="data-table">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Courses Assigned</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>Dr. erkta</td>
                                        <td>erk@instructor.edu</td>
                                        <td>Sw101, Sw201</td>
                                        <td><span class="status active">Active</span></td>
                                        <td>
                                            <button class="btn-small btn-primary">Edit</button>
                                            <button class="btn-small btn-danger">Remove</button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Prof. wuleta</td>
                                        <td>wulet@instructor.edu</td>
                                        <td>CS301, CS401</td>
                                        <td><span class="status active">Active</span></td>
                                        <td>
                                            <button class="btn-small btn-primary">Edit</button>
                                            <button class="btn-small btn-danger">Remove</button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </section>
        </main>
    </div>

    <script src="script.js"></script>
    <script>
        /*
        // Department Head specific functionality
        document.addEventListener('DOMContentLoaded', function() {
            // Toggle add instructor form
            const addInstructorBtn = document.getElementById('addInstructorBtn');
            const addInstructorForm = document.getElementById('addInstructorForm');
            
            if (addInstructorBtn && addInstructorForm) {
                addInstructorBtn.addEventListener('click', function() {
                    addInstructorForm.style.display = addInstructorForm.style.display === 'none' ? 'block' : 'none';
                });
            }
            
            // Load department specific data
            const currentUser = JSON.parse(localStorage.getItem('currentUser'));
            if (currentUser && currentUser.role === 'depthead') {
                // Load department data
                console.log('Loading department head data for:', currentUser.name);
            }
        });*/
    </script>
</body>
</html>