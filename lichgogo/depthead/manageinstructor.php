<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Department Head - Instructor Management</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #2c3e50;
            --secondary-color: #3498db;
            --accent-color: #e74c3c;
            --success-color: #27ae60;
            --warning-color: #f39c12;
            --light-color: #ecf0f1;
            --dark-color: #2c3e50;
            --shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            --border-radius: 8px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: #f5f7fa;
            color: #333;
            line-height: 1.6;
        }

        .container {
            width: 100%;
            
            grid-template-columns: 250px 1fr;
            min-height: 100vh;
        }

        /* Main Content Styles */
        .main-content {
            padding: 20px;
            overflow-y: auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 15px;
            border-bottom: 1px solid #ddd;
        }

        .header h2 {
            color: var(--primary-color);
        }

        .header-actions {
            display: flex;
            gap: 10px;
        }

        .stats-cards {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .card {
            background-color: white;
            border-radius: var(--border-radius);
            padding: 20px;
            box-shadow: var(--shadow);
            transition: transform 0.3s;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .card h3 {
            color: var(--primary-color);
            margin-bottom: 10px;
            font-size: 1.1rem;
        }

        .card .value {
            font-size: 2rem;
            font-weight: bold;
            color: var(--secondary-color);
        }

        .card .subtext {
            font-size: 0.9rem;
            color: #777;
        }

        .card i {
            font-size: 2rem;
            color: var(--secondary-color);
            margin-bottom: 10px;
        }

        /* Table Styles */
        .section-title {
            margin: 30px 0 15px;
            color: var(--primary-color);
            padding-bottom: 10px;
            border-bottom: 2px solid var(--secondary-color);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .section-title .view-options {
            display: flex;
            gap: 10px;
        }

        table {
            width: 100%;
            background-color: white;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            border-collapse: collapse;
            margin-bottom: 30px;
        }

        th, td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }

        th {
            background-color: var(--primary-color);
            color: white;
            font-weight: 600;
        }

        tr:hover {
            background-color: #f9f9f9;
        }

        .status {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: bold;
        }

        .status.active {
            background-color: #d5f4e6;
            color: var(--success-color);
        }

        .status.inactive {
            background-color: #ffdddd;
            color: var(--accent-color);
        }

        .status.on-leave {
            background-color: #ffeaa7;
            color: #e17055;
        }

        .status.pending {
            background-color: #d6e4ff;
            color: var(--secondary-color);
        }

        .action-btn {
            padding: 8px 12px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            margin-right: 5px;
            font-size: 0.9rem;
            transition: all 0.3s;
        }

        .edit-btn {
            background-color: var(--secondary-color);
            color: white;
        }

        .edit-btn:hover {
            background-color: #2980b9;
        }

        .delete-btn {
            background-color: var(--accent-color);
            color: white;
        }

        .delete-btn:hover {
            background-color: #c0392b;
        }

        .view-btn {
            background-color: var(--success-color);
            color: white;
        }

        .view-btn:hover {
            background-color: #219653;
        }

        .register-btn {
            background-color: var(--warning-color);
            color: white;
        }

        .register-btn:hover {
            background-color: #e67e22;
        }

        /* Form Styles */
        .form-container {
            background-color: white;
            padding: 25px;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            margin-bottom: 30px;
        }

        .form-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: var(--primary-color);
        }

        .required:after {
            content: " *";
            color: var(--accent-color);
        }

        input, select, textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: var(--border-radius);
            font-size: 1rem;
            transition: border 0.3s;
        }

        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: var(--secondary-color);
        }

        .btn {
            padding: 12px 25px;
            border: none;
            border-radius: var(--border-radius);
            cursor: pointer;
            font-weight: 600;
            font-size: 1rem;
            transition: background-color 0.3s;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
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
            background-color: #219653;
        }

        .btn-warning {
            background-color: var(--warning-color);
            color: white;
        }

        .btn-warning:hover {
            background-color: #e67e22;
        }

        .btn-secondary {
            background-color: #95a5a6;
            color: white;
        }

        .btn-secondary:hover {
            background-color: #7f8c8d;
        }

        .btn-danger {
            background-color: var(--accent-color);
            color: white;
        }

        .btn-danger:hover {
            background-color: #c0392b;
        }

        /* Modal */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 1000;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .modal-content {
            background-color: white;
            width: 90%;
            max-width: 700px;
            border-radius: var(--border-radius);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
            max-height: 90vh;
            overflow-y: auto;
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding: 20px 25px 0;
        }

        .modal-body {
            padding: 0 25px 25px;
        }

        .close-btn {
            background: none;
            border: none;
            font-size: 1.8rem;
            cursor: pointer;
            color: #777;
            line-height: 1;
        }

        /* Search and Filter */
        .search-filter {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            flex-wrap: wrap;
            gap: 15px;
        }

        .search-box {
            flex: 1;
            min-width: 300px;
            position: relative;
        }

        .search-box input {
            padding-left: 40px;
        }

        .search-box i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #777;
        }

        .filter-options {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .filter-options select {
            min-width: 150px;
        }

        /* Alert Messages */
        .alert {
            padding: 15px;
            border-radius: var(--border-radius);
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border-left: 4px solid var(--success-color);
        }

        .alert-error {
            background-color: #f8d7da;
            color: #721c24;
            border-left: 4px solid var(--accent-color);
        }

        .alert-warning {
            background-color: #fff3cd;
            color: #856404;
            border-left: 4px solid var(--warning-color);
        }

        .alert-info {
            background-color: #d1ecf1;
            color: #0c5460;
            border-left: 4px solid var(--secondary-color);
        }

        .close-alert {
            background: none;
            border: none;
            font-size: 1.2rem;
            cursor: pointer;
            color: inherit;
        }

        /* Tabs */
        .tabs {
            display: flex;
            border-bottom: 1px solid #ddd;
            margin-bottom: 20px;
        }

        .tab-btn {
            padding: 12px 25px;
            background: none;
            border: none;
            border-bottom: 3px solid transparent;
            cursor: pointer;
            font-weight: 600;
            color: #777;
            transition: all 0.3s;
        }

        .tab-btn.active {
            color: var(--secondary-color);
            border-bottom-color: var(--secondary-color);
        }

        .tab-content {
            display: none;
        }

        .tab-content.active {
            display: block;
        }

        /* Responsive Design */
        @media (max-width: 992px) {
            .container {
                grid-template-columns: 1fr;
            }
            
            .sidebar {
                display: none;
            }
            
            .stats-cards {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 768px) {
            .stats-cards {
                grid-template-columns: 1fr;
            }
            
            .header {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }
            
            table {
                display: block;
                overflow-x: auto;
            }
            
            .form-row {
                grid-template-columns: 1fr;
            }
            
            .search-filter {
                flex-direction: column;
                align-items: stretch;
            }
            
            .search-box {
                min-width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        
        <!-- Main Content -->
        <div class="main-content">
            <!-- Alert Container -->
            <div id="alertContainer"></div>
            
            <div class="header">
                <h2>Instructor Management System</h2>
                <div class="header-actions">
                    <button onclick="addinstructor()" class="btn btn-success" id="addInstructorBtn">
                        <i class="fas fa-plus"></i> Add Instructor
                    </button>
                </div>
            </div>
            
            <!-- Stats Cards -->
            <div class="stats-cards">
                <div class="card">
                    <i class="fas fa-users"></i>
                    <div class="value" id="totalInstructors">0</div>
                    <div class="subtext">Total Instructors</div>
                </div>
                <div class="card">
                    <i class="fas fa-user-check"></i>
                    <div class="value" id="activeInstructors">0</div>
                    <div class="subtext">Active Instructors</div>
                </div>
                <div class="card">
                    <i class="fas fa-clock"></i>
                    <div class="value" id="pendingRegistrations">0</div>
                    <div class="subtext">Pending Registrations</div>
                </div>
                <div class="card">
                    <i class="fas fa-star"></i>
                    <div class="value" id="avgRating">0.0</div>
                    <div class="subtext">Avg. Rating</div>
                </div>
            </div>
            
            <!-- Search and Filter -->
            <div class="search-filter">
                <div class="search-box">
                    <i class="fas fa-search"></i>
                    <input type="text" id="searchInput" placeholder="Search instructors by name, email, or department...">
                </div>
                <div class="filter-options">
                    <select id="statusFilter">
                        <option value="">All Status</option>
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                        <option value="on-leave">On Leave</option>
                        <option value="pending">Pending</option>
                    </select>
                    <select id="departmentFilter">
                        <option value="">All Departments</option>
                        <option value="Computer Science">Computer Science</option>
                        <option value="Mathematics">Mathematics</option>
                        <option value="Physics">Physics</option>
                        <option value="Engineering">Engineering</option>
                        <option value="Business">Business</option>
                    </select>
                    <button class="btn btn-secondary" id="resetFiltersBtn">
                        <i class="fas fa-redo"></i> Reset
                    </button>
                </div>
            </div>
            
            <!-- Tabs -->
            <div class="tabs">
                <button class="tab-btn active" data-tab="instructors">All Instructors</button>
                <button class="tab-btn" data-tab="pending">Pending Registrations</button>
                <button class="tab-btn" data-tab="on-leave">On Leave</button>
            </div>
            
            <!-- Instructors Table -->
            <div class="tab-content active" id="instructorsTab">
                <h3 class="section-title">
                    Instructor Directory
                    <div class="view-options">
                        <button class="btn btn-secondary" id="exportBtn">
                            <i class="fas fa-file-export"></i> Export
                        </button>
                    </div>
                </h3>
                <table id="instructorsTable">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Department</th>
                            <th>Email</th>
                            <th>Courses</th>
                            <th>Status</th>
                            <th>Rating</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="instructorsTableBody">
                        <!-- Data will be populated by JavaScript -->
                    </tbody>
                </table>
            </div>
            
            <!-- Pending Registrations Tab -->
            <div class="tab-content" id="pendingTab">
                <h3 class="section-title">Pending Instructor Registrations</h3>
                <table id="pendingTable">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Department</th>
                            <th>Email</th>
                            <th>Applied Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="pendingTableBody">
                        <!-- Data will be populated by JavaScript -->
                    </tbody>
                </table>
            </div>
            
            <!-- On Leave Tab -->
            <div class="tab-content" id="onLeaveTab">
                <h3 class="section-title">Instructors On Leave</h3>
                <table id="onLeaveTable">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Department</th>
                            <th>Leave Start</th>
                            <th>Leave End</th>
                            <th>Reason</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="onLeaveTableBody">
                        <!-- Data will be populated by JavaScript -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <!-- Add/Edit Instructor Modal -->
    <div id="instructorModal" class="modal">
        <form>
        <div class="modal-content">
            <div class="modal-header">
                <h3 id="modalTitle">Add New Instructor</h3>
                <button onclick=" closeadinmodel()" class="close-btn" id="closeModalBtn">&times;</button>
            </div>
            <div class="modal-body">
                <form id="instructorForm">
                    <input type="hidden" id="instructorId">
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="instructorName" class="required">Full Name</label>
                            <input type="text" id="instructorName" placeholder="Enter instructor's full name" required>
                        </div>
                        <div class="form-group">
                            <label for="instructorEmail" class="required">Email Address</label>
                            <input type="email" id="instructorEmail" placeholder="Enter email address" required>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="instructorDepartment" class="required">Department</label>
                            <select id="instructorDepartment" required>
                                <option value="">Select Department</option>
                                <option value="Computer Science">Computer Science</option>
                                <option value="Mathematics">Mathematics</option>
                                <option value="Physics">Physics</option>
                                <option value="Engineering">Engineering</option>
                                <option value="Business">Business</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="instructorSpecialization" class="required">Specialization</label>
                            <input type="text" id="instructorSpecialization" placeholder="e.g., Artificial Intelligence" required>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="instructorPhone">Phone Number</label>
                            <input type="tel" id="instructorPhone" placeholder="Enter phone number">
                        </div>
                        <div class="form-group">
                            <label for="instructorHireDate">Hire Date</label>
                            <input type="date" id="instructorHireDate">
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="instructorCourses">Courses to Teach</label>
                            <select id="instructorCourses" multiple style="height: 120px;">
                                <option value="CS101">CS101 - Introduction to Programming</option>
                                <option value="CS201">CS201 - Data Structures</option>
                                <option value="CS301">CS301 - Algorithms</option>
                                <option value="CS401">CS401 - Database Systems</option>
                                <option value="CS501">CS501 - Machine Learning</option>
                                <option value="MATH101">MATH101 - Calculus I</option>
                                <option value="MATH201">MATH201 - Calculus II</option>
                                <option value="PHY101">PHY101 - General Physics</option>
                                <option value="ENG101">ENG101 - Introduction to Engineering</option>
                                <option value="BUS101">BUS101 - Business Fundamentals</option>
                            </select>
                            <small>Hold Ctrl to select multiple courses</small>
                        </div>
                        <div class="form-group">
                            <label for="instructorStatus" class="required">Employment Status</label>
                            <select id="instructorStatus" required>
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                                <option value="on-leave">On Leave</option>
                                <option value="pending">Pending</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="instructorNotes">Additional Notes</label>
                        <textarea id="instructorNotes" rows="3" placeholder="Any additional information about the instructor"></textarea>
                    </div>
                    
                    <div style="display: flex; gap: 10px; margin-top: 20px;">
                        <button type="submit" class="btn btn-primary" id="saveInstructorBtn">Save Instructor</button>
                        <button type="button" class="btn btn-secondary" id="cancelModalBtn">Cancel</button>
                        <button type="button" class="btn btn-danger" id="deleteInstructorBtn" style="display: none;">Delete Instructor</button>
                    </div>
                </form>
            </div>
        </div>
        </form>
    </div>

    <!-- Registration Modal -->
    <div id="registrationModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Register New Instructor</h3>
                <button class="close-btn" id="closeRegistrationBtn">&times;</button>
            </div>
            <div class="modal-body">
                <form id="registrationForm">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="regName" class="required">Full Name</label>
                            <input type="text" id="regName" placeholder="Enter instructor's full name" required>
                        </div>
                        <div class="form-group">
                            <label for="regEmail" class="required">Email Address</label>
                            <input type="email" id="regEmail" placeholder="Enter email address" required>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="regDepartment" class="required">Department</label>
                            <select id="regDepartment" required>
                                <option value="">Select Department</option>
                                <option value="Computer Science">Computer Science</option>
                                <option value="Mathematics">Mathematics</option>
                                <option value="Physics">Physics</option>
                                <option value="Engineering">Engineering</option>
                                <option value="Business">Business</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="regSpecialization" class="required">Specialization</label>
                            <input type="text" id="regSpecialization" placeholder="e.g., Artificial Intelligence" required>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="regQualification" class="required">Highest Qualification</label>
                            <select id="regQualification" required>
                                <option value="">Select Qualification</option>
                                <option value="PhD">PhD</option>
                                <option value="Master's">Master's Degree</option>
                                <option value="Bachelor's">Bachelor's Degree</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="regExperience">Years of Experience</label>
                            <input type="number" id="regExperience" placeholder="Enter years of experience" min="0" max="50">
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="regPhone" class="required">Phone Number</label>
                            <input type="tel" id="regPhone" placeholder="Enter phone number" required>
                        </div>
                        <div class="form-group">
                            <label for="regAddress">Address</label>
                            <input type="text" id="regAddress" placeholder="Enter address">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="regResume">Resume/CV Notes</label>
                        <textarea id="regResume" rows="3" placeholder="Brief summary of qualifications and experience"></textarea>
                    </div>
                    
                    <div style="display: flex; gap: 10px; margin-top: 20px;">
                        <button type="submit" class="btn btn-success">Register Instructor</button>
                        <button type="button" class="btn btn-secondary" id="cancelRegistrationBtn">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- View Details Modal -->
    <div id="viewModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Instructor Details</h3>
                <button class="close-btn" id="closeViewBtn">&times;</button>
            </div>
            <div class="modal-body">
                <div id="instructorDetails">
                    <!-- Details will be populated by JavaScript -->
                </div>
            </div>
        </div>
    </div>

    <script>
        const addInstructorBtn = document.getElementById('addInstructorBtn');
        const registerInstructorBtn = document.getElementById('registerInstructorBtn');
        function addinstructor(){
            document.getElementById('instructorModal').style.display="flex";
        }
        function closeadinmodel(){
            document.getElementById('instructorModal').style.display="none";
        }      
                 
        
    </script>
</body>
</html>