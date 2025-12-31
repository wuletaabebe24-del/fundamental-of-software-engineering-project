  <?php
  require "../connection1.php"; 
session_start();
                if (isset($_POST['upload'])) {
                  $course_name=$_POST['coursename'];
                  $coursecode=$_POST['coursecode'];
                  $category=$_POST['category'];
                  $coursedescription=$_POST['description'];
                  $filename=$_FILES['fileupload']['name'];
                  $destination='uploads/'.$filename;
                  $extention=pathinfo($filename,PATHINFO_EXTENSION);
                  $file=$_FILES['fileupload']['tmp_name'];
                  $size=$_FILES['fileupload']['size'];
                  if (!in_array(  $extention,['zip','pdf','png','jpg','rar','doc'])) {
                   echo "your file extension must be .rar .doc .jpg .zip or .pdf or .png";
                  }
                  else if ($_FILES['fileupload']['size']>5000000) {
                   echo "file is too large";
                  }
                  else
                  {
                    if (move_uploaded_file($file, $destination)) {
                       $sql="insert into course_materials (course_id,title, category,description,file_path) values ('$coursecode','$course_name','$category','$coursedescription','$filename')";
                $query_run=mysqli_query($connect,$sql);
                if ($query_run) {
                    echo "file uploaded successful";
                    }
                    else{
                        echo "faild to uplod file";
                    } 
                    }
                  }
                 
                }
                 ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LichGogo - Course Material Manager</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Basic Styles */
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f5f7fa;
            color: #333;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        
        /* Header */
        .header {
            background-color: #2c3e50;
            color: white;
            padding: 15px 0;
            margin-bottom: 30px;
        }
        
        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 24px;
            font-weight: bold;
        }
        
        .logo i {
            color: #3498db;
        }
        
        .user-info {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .user-avatar {
            width: 40px;
            height: 40px;
            background-color: #3498db;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            color: white;
        }
        
        /* Dashboard Grid */
        .dashboard-grid {
            display: grid;
            grid-template-columns: 250px 1fr;
            gap: 20px;
        }
        
        /* Sidebar */
        .sidebar {
            background-color: white;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .sidebar-menu {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        
        .sidebar-menu li {
            margin-bottom: 5px;
        }
        
        .sidebar-menu a {
            display: block;
            padding: 12px 15px;
            color: #555;
            text-decoration: none;
            border-radius: 5px;
            transition: background-color 0.3s;
        }
        
        .sidebar-menu a:hover {
            background-color: #f0f2f5;
        }
        
        .sidebar-menu a.active {
            background-color: #3498db;
            color: white;
        }
        
        .sidebar-menu i {
            width: 20px;
            margin-right: 10px;
        }
        
        /* Main Content */
        .main-content {
            background-color: white;
            border-radius: 8px;
            padding: 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        /* Section Headers */
        .section-header {
            border-bottom: 2px solid #eee;
            padding-bottom: 15px;
            margin-bottom: 25px;
        }
        
        .section-header h2 {
            margin: 0;
            color: #2c3e50;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        /* Upload Form */
        .upload-form {
            background-color: #f8f9fa;
            padding: 25px;
            border-radius: 8px;
            margin-bottom: 30px;
            border: 1px dashed #ddd;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #555;
        }
        
        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
        }
        
        .form-group textarea {
            height: 100px;
            resize: vertical;
        }
        
        .file-upload {
            border: 2px dashed #3498db;
            padding: 30px;
            text-align: center;
            background-color: #f8fafc;
            border-radius: 6px;
            cursor: pointer;
        }
        
        .file-upload:hover {
            background-color: #edf2f7;
        }
        
        .file-upload i {
            font-size: 48px;
            color: #3498db;
            margin-bottom: 15px;
        }
        
        /* Buttons */
        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
            font-weight: bold;
            transition: background-color 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        
        .btn-primary {
            background-color: #3498db;
            color: white;
        }
        
        .btn-primary:hover {
            background-color: #2980b9;
        }
        
        .btn-success {
            background-color: #2ecc71;
            color: white;
        }
        
        .btn-success:hover {
            background-color: #27ae60;
        }
        
        .btn-danger {
            background-color: #e74c3c;
            color: white;
        }
        
        .btn-danger:hover {
            background-color: #c0392b;
        }
        
        .btn-warning {
            background-color: #f39c12;
            color: white;
        }
        
        .btn-warning:hover {
            background-color: #d68910;
        }
        
        .btn-secondary {
            background-color: #95a5a6;
            color: white;
        }
        
        .btn-secondary:hover {
            background-color: #7f8c8d;
        }
        
        /* Course Table */
        .course-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        
        .course-table th {
            background-color: #2c3e50;
            color: white;
            padding: 15px;
            text-align: left;
        }
        
        .course-table td {
            padding: 15px;
            border-bottom: 1px solid #eee;
        }
        
        .course-table tr:hover {
            background-color: #f9f9f9;
        }
        
        .file-icon {
            color: #3498db;
            margin-right: 8px;
        }
        
        .file-size {
            color: #666;
            font-size: 12px;
            background-color: #f0f0f0;
            padding: 2px 8px;
            border-radius: 10px;
        }
        
        .course-actions {
            display: flex;
            gap: 5px;
        }
        
        /* Modal */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.5);
            z-index: 1000;
            align-items: center;
            justify-content: center;
        }
        
        .modal-content {
            background-color: white;
            padding: 30px;
            border-radius: 8px;
            width: 90%;
            max-width: 500px;
            position: relative;
        }
        
        .close-modal {
            position: absolute;
            right: 20px;
            top: 15px;
            font-size: 24px;
            cursor: pointer;
            color: #666;
        }
        
        .modal-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 20px;
        }
        
        /* Alert Messages */
        .alert {
            padding: 15px;
            border-radius: 4px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .alert-error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .alert-info {
            background-color: #d1ecf1;
            color: #0c5460;
            border: 1px solid #bee5eb;
        }
        
        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 50px 20px;
            color: #666;
        }
        
        .empty-state i {
            font-size: 60px;
            color: #ddd;
            margin-bottom: 20px;
        }
        
        /* Stats Cards */
        .stats-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background-color: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            text-align: center;
        }
        
        .stat-card i {
            font-size: 36px;
            margin-bottom: 10px;
        }
        
        .stat-card .count {
            font-size: 32px;
            font-weight: bold;
            margin: 10px 0;
        }
        
        .stat-card .label {
            color: #666;
            font-size: 14px;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .dashboard-grid {
                grid-template-columns: 1fr;
            }
            
            .course-table {
                display: block;
                overflow-x: auto;
            }
            
            .course-actions {
                flex-direction: column;
            }
            
            .header-content {
                flex-direction: column;
                text-align: center;
                gap: 15px;
            }
            
            .stats-cards {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <div class="container">
            <div class="header-content">
                <div class="logo">
                    <i class="fas fa-graduation-cap"></i>
                    <span>LichGogo Course Manager</span>
                </div>
                <div class="user-info">
                    <div class="user-avatar">AD</div>
                    <div>
                        <div style="font-weight: bold;">Admin User</div>
                        <div style="font-size: 12px;">Instructor</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Container -->
    <div class="container">
        <div class="dashboard-grid">
            <!-- Sidebar -->
            <div class="sidebar">
                <ul class="sidebar-menu">
                    <li><a href="instructor-dashboard.php" class="active"><i class="fas fa-home"></i> Dashboard</a></li>
                    <li><a href="#"  onclick="viewuploadsection()"><i class="fas fa-upload"></i> Upload Course</a></li>
                    <li><a href="#" onclick="viewcourse()"><i class="fas fa-book"></i> View Courses</a></li>
                    <li><a href="#" onclick=""><i class="fas fa-chart-bar"></i> Statistics</a></li>
                    <li><a href="#"  onclick=""><i class="fas fa-cog"></i> Settings</a></li>
                    <li><a href="#" onclick=""><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                </ul>
            </div>

            <!-- Main Content -->
            <div class="main-content" id="mainContent">
                <!-- Dashboard Section (Default) -->
                <div id="dashboardSection">
                    <div class="section-header">
                        <h2><i class="fas fa-home"></i> Dashboard Overview</h2>
                    </div>
                    
                    <div class="stats-cards">
                        <div class="stat-card">
                            <i class="fas fa-book" style="color: #3498db;"></i>
                            <div class="count" id="totalCourses">0</div>
                            <div class="label">Total Courses</div>
                        </div>
                        <div class="stat-card">
                            <i class="fas fa-file-pdf" style="color: #e74c3c;"></i>
                            <div class="count" id="totalMaterials">0</div>
                            <div class="label">Course Materials</div>
                        </div>
                        <div class="stat-card">
                            <i class="fas fa-hdd" style="color: #2ecc71;"></i>
                            <div class="count" id="totalSize">0 MB</div>
                            <div class="label">Total Storage Used</div>
                        </div>
                        <div class="stat-card">
                            <i class="fas fa-download" style="color: #f39c12;"></i>
                            <div class="count" id="totalDownloads">0</div>
                            <div class="label">Total Downloads</div>
                        </div>
                    </div>
                    
                    <div class="section-header">
                        <h2><i class="fas fa-history"></i> Recent Activities</h2>
                    </div>
                    
                    <div id="recentActivities">
                        <!-- Recent activities will be loaded here -->
                    </div>
                </div>

                <!-- Upload Course Section -->
                <div id="uploadSection" style="display: none;">
                    <div class="section-header">
                        <h2><i class="fas fa-upload"></i> Upload New Course Material</h2>
                    </div>
                    
                    <div class="upload-form">
                        <form action="manage_course_material.php" method="POST" id="courseUploadForm" enctype="multipart/form-data">
                            <div class="form-group">
                                <label for="courseTitle">Course Title *</label>
                                <input name="coursename" type="text" id="courseTitle" required placeholder="Enter course title">
                            </div>
                            
                            <div class="form-group">
                                <label for="courseCode">Course Code</label>
                                <input name="coursecode" type="text" id="courseCode" placeholder="e.g., CS101, MATH201">
                            </div>
                            
                            <div class="form-group">
                                <label for="courseCategory">Category *</label>
                                <select name="category" id="courseCategory" required>
                                    <option value="">Select Category</option>
                                    <option value="programming">Programming</option>
                                    <option value="mathematics">Mathematics</option>
                                    <option value="science">Science</option>
                                    <option value="business">Business</option>
                                    <option value="design">Design</option>
                                    <option value="language">Language</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label for="courseDescription">Description</label>
                                <textarea name="description" id="courseDescription" placeholder="Enter course description..."></textarea>
                            </div>
                            
                            <div class="form-group">
                                <label for="courseFile">Upload Course Material *</label>
                                <div class="file-upload" id="fileUploadArea">
                                    <i class="fas fa-cloud-upload-alt"></i>
                                    <h3>Click to upload or drag and drop</h3>
                                    <p>PDF, DOC, PPT, ZIP files (Max: 50MB)</p>
                                    <input  type="file" id="courseFile"  accept=".pdf,.doc,.docx,.ppt,.pptx,.zip,.rar,.png,.jpg" name="fileupload">
                                </div>
                                <div id="fileName" style="margin-top: 10px; font-size: 14px; color: #666;"></div>
                            </div>
                            <div style="text-align: center;">
                                <button name="upload" type="submit" class="btn btn-primary">
                                    <i class="fas fa-upload"></i> Upload Course
                                </button>
                                <button type="reset" class="btn btn-secondary">
                                    <i class="fas fa-redo"></i> Reset Form
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- View Courses Section -->
                <div id="coursesSection" style="display: none;">
                    <div class="section-header">
                        <h2><i class="fas fa-book"></i> All Course Materials</h2>
                        <div style="margin-top: 15px;">
                            <input type="text" id="courseSearch" placeholder="Search courses..." style="padding: 10px; width: 300px; border: 1px solid #ddd; border-radius: 4px;">
                            <select id="categoryFilter" style="padding: 10px; margin-left: 10px; border: 1px solid #ddd; border-radius: 4px;">
                                <option value="all">All Categories</option>
                                <option value="programming">Programming</option>
                                <option value="mathematics">Mathematics</option>
                                <option value="science">Science</option>
                                <option value="business">Business</option>
                                <option value="design">Design</option>
                                <option value="language">Language</option>
                            </select>
                        </div>
                    </div>
                    
                    <div id="coursesTableContainer">
                        <!-- Courses table will be loaded here -->
                    </div>
                </div>

                <!-- Statistics Section -->
                <div id="statsSection" style="display: none;">
                    <div class="section-header">
                        <h2><i class="fas fa-chart-bar"></i> Course Statistics</h2>
                    </div>
                    
                    <div style="background-color: #f8f9fa; padding: 20px; border-radius: 8px;">
                        <h3>Course Distribution by Category</h3>
                        <div id="categoryChart" style="height: 300px; margin: 20px 0;">
                            <!-- Chart will be displayed here -->
                        </div>
                        
                        <h3>Monthly Uploads</h3>
                        <div id="monthlyChart" style="height: 300px; margin: 20px 0;">
                            <!-- Monthly chart will be displayed here -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div id="deleteModal" class="modal">
        <div class="modal-content">
            <span class="close-modal" onclick="closeModal('deleteModal')">&times;</span>
            <h2>Confirm Delete</h2>
            <p>Are you sure you want to delete this course material? This action cannot be undone.</p>
            <div class="modal-actions">
                <button class="btn btn-secondary" onclick="closeModal('deleteModal')">Cancel</button>
                <button class="btn btn-danger" id="confirmDelete">Delete</button>
            </div>
        </div>
    </div>

    <!-- Edit Course Modal -->
    <div id="editModal" class="modal">
        <div class="modal-content">
            <span class="close-modal" onclick="closeModal('editModal')">&times;</span>
            <h2>Edit Course Material</h2>
            <form id="editCourseForm">
                <div class="form-group">
                    <label for="editTitle">Course Title *</label>
                    <input type="text" id="editTitle" required>
                </div>
                
                <div class="form-group">
                    <label for="editCode">Course Code</label>
                    <input type="text" id="editCode">
                </div>
                
                <div class="form-group">
                    <label for="editCategory">Category *</label>
                    <select id="editCategory" required>
                        <option value="programming">Programming</option>
                        <option value="mathematics">Mathematics</option>
                        <option value="science">Science</option>
                        <option value="business">Business</option>
                        <option value="design">Design</option>
                        <option value="language">Language</option>
                        <option value="other">Other</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="editDescription">Description</label>
                    <textarea id="editDescription"></textarea>
                </div>
                
                <div class="form-group">
                    <label for="editTags">Tags (comma separated)</label>
                    <input type="text" id="editTags">
                </div>
                
                <div class="modal-actions">
                    <button type="button" class="btn btn-secondary" onclick="closeModal('editModal')">Cancel</button>
                    <button type="submit" class="btn btn-success">Save Changes</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Alert Container -->
    <div id="alertContainer" style="position: fixed; top: 20px; right: 20px; z-index: 1001;"></div>

    <script>
        // Sample course data
        /*
        let courses = [
            {
                id: 1,
                title: "JavaScript Fundamentals",
                code: "JS101",
                category: "programming",
                description: "Complete guide to JavaScript programming basics",
                filename: "javascript-fundamentals.pdf",
                filesize: "2.5 MB",
                uploadDate: "2023-10-15",
                downloads: 245,
                tags: ["javascript", "web", "beginner"],
                fileType: "pdf"
            },
            {
                id: 2,
                title: "Calculus I",
                code: "MATH201",
                category: "mathematics",
                description: "Introduction to differential and integral calculus",
                filename: "calculus-i-notes.zip",
                filesize: "5.2 MB",
                uploadDate: "2023-10-10",
                downloads: 189,
                tags: ["mathematics", "calculus", "beginner"],
                fileType: "zip"
            },
            {
                id: 3,
                title: "Web Design Principles",
                code: "DES101",
                category: "design",
                description: "Modern web design techniques and best practices",
                filename: "web-design.pptx",
                filesize: "8.1 MB",
                uploadDate: "2023-10-05",
                downloads: 312,
                tags: ["design", "web", "ui/ux"],
                fileType: "ppt"
            },
            {
                id: 4,
                title: "Data Structures",
                code: "CS202",
                category: "programming",
                description: "Essential data structures and algorithms",
                filename: "data-structures.pdf",
                filesize: "3.8 MB",
                uploadDate: "2023-09-28",
                downloads: 421,
                tags: ["programming", "algorithms", "computer-science"],
                fileType: "pdf"
            }
        ];

        // Variables
        let currentDeleteId = null;
        let currentEditId = null;
        let totalStorage = 0;
        let totalDownloads = 0;

        // Initialize the dashboard
        document.addEventListener('DOMContentLoaded', function() {
            updateDashboardStats();
            renderRecentActivities();
            setupEventListeners();
        });

        // Setup event listeners
        function setupEventListeners() {
            // Sidebar navigation
            document.querySelectorAll('.sidebar-menu a').forEach(link => {
                link.addEventListener('click', function(e) {
                    e.preventDefault();
                    
                    // Remove active class from all links
                    document.querySelectorAll('.sidebar-menu a').forEach(a => {
                        a.classList.remove('active');
                    });
                    
                    // Add active class to clicked link
                    this.classList.add('active');
                    
                    // Get section to show
                    const section = this.getAttribute('data-section');
                    showSection(section);
                });
            });
            
            // File upload area
            const fileUploadArea = document.getElementById('fileUploadArea');
            const fileInput = document.getElementById('courseFile');
            const fileName = document.getElementById('fileName');
            
            fileUploadArea.addEventListener('click', () => fileInput.click());
            
            fileInput.addEventListener('change', function() {
                if (this.files.length > 0) {
                    const file = this.files[0];
                    fileName.innerHTML = `
                        <i class="fas fa-file" style="color: #3498db;"></i>
                        Selected: <strong>${file.name}</strong> (${formatFileSize(file.size)})
                    `;
                }
            });
            
            // Drag and drop for file upload
            fileUploadArea.addEventListener('dragover', (e) => {
                e.preventDefault();
                fileUploadArea.style.backgroundColor = '#e8f4f8';
            });
            
            fileUploadArea.addEventListener('dragleave', () => {
                fileUploadArea.style.backgroundColor = '#f8fafc';
            });
            
            fileUploadArea.addEventListener('drop', (e) => {
                e.preventDefault();
                fileUploadArea.style.backgroundColor = '#f8fafc';
                
                if (e.dataTransfer.files.length > 0) {
                    fileInput.files = e.dataTransfer.files;
                    const file = e.dataTransfer.files[0];
                    fileName.innerHTML = `
                        <i class="fas fa-file" style="color: #3498db;"></i>
                        Selected: <strong>${file.name}</strong> (${formatFileSize(file.size)})
                    `;
                }
            });
            
            // Upload form submission
            document.getElementById('courseUploadForm').addEventListener('submit', function(e) {
                e.preventDefault();
                uploadNewCourse();
            });
            
            // Search functionality
            document.getElementById('courseSearch').addEventListener('input', filterCourses);
            document.getElementById('categoryFilter').addEventListener('change', filterCourses);
            
            // Edit form submission
            document.getElementById('editCourseForm').addEventListener('submit', function(e) {
                e.preventDefault();
                saveEditedCourse();
            });
            
            // Confirm delete button
            document.getElementById('confirmDelete').addEventListener('click', deleteCourse);
        }

        // Show specific section
        function showSection(section) {
            // Hide all sections
            document.querySelectorAll('#mainContent > div').forEach(div => {
                div.style.display = 'none';
            });
            
            // Show selected section
            if (section === 'dashboard') {
                document.getElementById('dashboardSection').style.display = 'block';
                updateDashboardStats();
                renderRecentActivities();
            } else if (section === 'upload') {
                document.getElementById('uploadSection').style.display = 'block';
            } else if (section === 'courses') {
                document.getElementById('coursesSection').style.display = 'block';
                renderCoursesTable();
            } else if (section === 'stats') {
                document.getElementById('statsSection').style.display = 'block';
                renderStatistics();
            }
        }

        // Upload new course
        function uploadNewCourse() {
            const title = document.getElementById('courseTitle').value;
            const code = document.getElementById('courseCode').value;
            const category = document.getElementById('courseCategory').value;
            const description = document.getElementById('courseDescription').value;
            const tags = document.getElementById('courseTags').value;
            const fileInput = document.getElementById('courseFile');
            
            // Validate required fields
            if (!title || !category || fileInput.files.length === 0) {
                showAlert('Please fill all required fields and select a file', 'error');
                return;
            }
            
            const file = fileInput.files[0];
            const fileSize = formatFileSize(file.size);
            const fileType = getFileType(file.name);
            
            // Create new course object
            const newCourse = {
                id: courses.length + 1,
                title: title,
                code: code,
                category: category,
                description: description,
                filename: file.name,
                filesize: fileSize,
                uploadDate: new Date().toISOString().split('T')[0],
                downloads: 0,
                tags: tags.split(',').map(tag => tag.trim()).filter(tag => tag),
                fileType: fileType
            };
            
            // Add to courses array
            courses.unshift(newCourse);
            
            // Reset form
            document.getElementById('courseUploadForm').reset();
            document.getElementById('fileName').innerHTML = '';
            
            // Show success message
            showAlert('Course material uploaded successfully!', 'success');
            
            // Update dashboard
            updateDashboardStats();
            renderRecentActivities();
            
            // Switch to courses view
            showSection('courses');
        }

        // Render courses table
        function renderCoursesTable(filteredCourses = null) {
            const coursesToShow = filteredCourses || courses;
            const tableContainer = document.getElementById('coursesTableContainer');
            
            if (coursesToShow.length === 0) {
                tableContainer.innerHTML = `
                    <div class="empty-state">
                        <i class="fas fa-book-open"></i>
                        <h3>No course materials found</h3>
                        <p>Try uploading a new course or adjusting your search</p>
                    </div>
                `;
                return;
            }
            
            let tableHTML = `
                <table class="course-table">
                    <thead>
                        <tr>
                            <th>Course Title</th>
                            <th>Category</th>
                            <th>File Info</th>
                            <th>Upload Date</th>
                            <th>Downloads</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
            `;
            
            coursesToShow.forEach(course => {
                const fileIcon = getFileIcon(course.fileType);
                
                tableHTML += `
                    <tr>
                        <td>
                            <div style="font-weight: bold;">${course.title}</div>
                            ${course.code ? `<div style="font-size: 12px; color: #666;">${course.code}</div>` : ''}
                        </td>
                        <td>
                            <span style="background-color: ${getCategoryColor(course.category)}; color: white; padding: 3px 8px; border-radius: 12px; font-size: 12px;">
                                ${course.category}
                            </span>
                        </td>
                        <td>
                            <div>
                                <i class="${fileIcon} file-icon"></i>
                                ${course.filename}
                            </div>
                            <span class="file-size">${course.filesize}</span>
                        </td>
                        <td>${course.uploadDate}</td>
                        <td>${course.downloads}</td>
                        <td>
                            <div class="course-actions">
                                <button class="btn btn-success" onclick="downloadCourse(${course.id})" style="padding: 5px 10px; font-size: 12px;">
                                    <i class="fas fa-download"></i>
                                </button>
                                <button class="btn btn-warning" onclick="openEditModal(${course.id})" style="padding: 5px 10px; font-size: 12px;">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="btn btn-danger" onclick="openDeleteModal(${course.id})" style="padding: 5px 10px; font-size: 12px;">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                `;
            });
            
            tableHTML += `
                    </tbody>
                </table>
            `;
            
            tableContainer.innerHTML = tableHTML;
        }

        // Filter courses
        function filterCourses() {
            const searchTerm = document.getElementById('courseSearch').value.toLowerCase();
            const categoryFilter = document.getElementById('categoryFilter').value;
            
            const filteredCourses = courses.filter(course => {
                const matchesSearch = course.title.toLowerCase().includes(searchTerm) ||
                                      course.code.toLowerCase().includes(searchTerm) ||
                                      course.description.toLowerCase().includes(searchTerm) ||
                                      course.tags.some(tag => tag.toLowerCase().includes(searchTerm));
                
                const matchesCategory = categoryFilter === 'all' || course.category === categoryFilter;
                
                return matchesSearch && matchesCategory;
            });
            
            renderCoursesTable(filteredCourses);
        }

        // Download course
        function downloadCourse(courseId) {
            const course = courses.find(c => c.id === courseId);
            if (course) {
                // Increment download count
                course.downloads++;
                
                // Show download message
                showAlert(`Downloading ${course.filename}...`, 'info');
                
                // Update dashboard stats
                updateDashboardStats();
                
                // In a real application, this would trigger actual file download
                console.log(`Downloading: ${course.filename}`);
            }
        }

        // Open delete confirmation modal
        function openDeleteModal(courseId) {
            currentDeleteId = courseId;
            document.getElementById('deleteModal').style.display = 'flex';
        }

        // Delete course
        function deleteCourse() {
            if (currentDeleteId) {
                courses = courses.filter(course => course.id !== currentDeleteId);
                showAlert('Course material deleted successfully!', 'success');
                closeModal('deleteModal');
                renderCoursesTable();
                updateDashboardStats();
                renderRecentActivities();
                currentDeleteId = null;
            }
        }

        // Open edit modal
        function openEditModal(courseId) {
            currentEditId = courseId;
            const course = courses.find(c => c.id === courseId);
            
            if (course) {
                document.getElementById('editTitle').value = course.title;
                document.getElementById('editCode').value = course.code || '';
                document.getElementById('editCategory').value = course.category;
                document.getElementById('editDescription').value = course.description || '';
                document.getElementById('editTags').value = course.tags.join(', ');
                
                document.getElementById('editModal').style.display = 'flex';
            }
        }

        // Save edited course
        function saveEditedCourse() {
            if (currentEditId) {
                const courseIndex = courses.findIndex(c => c.id === currentEditId);
                
                if (courseIndex !== -1) {
                    courses[courseIndex].title = document.getElementById('editTitle').value;
                    courses[courseIndex].code = document.getElementById('editCode').value;
                    courses[courseIndex].category = document.getElementById('editCategory').value;
                    courses[courseIndex].description = document.getElementById('editDescription').value;
                    courses[courseIndex].tags = document.getElementById('editTags').value.split(',').map(tag => tag.trim()).filter(tag => tag);
                    
                    showAlert('Course updated successfully!', 'success');
                    closeModal('editModal');
                    renderCoursesTable();
                    updateDashboardStats();
                    renderRecentActivities();
                    currentEditId = null;
                }
            }
        }

        // Close modal
        function closeModal(modalId) {
            document.getElementById(modalId).style.display = 'none';
        }

        // Update dashboard statistics
        function updateDashboardStats() {
            totalStorage = 0;
            totalDownloads = 0;
            
            courses.forEach(course => {
                // Convert filesize string to number (simplified)
                const sizeNum = parseFloat(course.filesize);
                totalStorage += sizeNum;
                totalDownloads += course.downloads;
            });
            
            document.getElementById('totalCourses').textContent = courses.length;
            document.getElementById('totalMaterials').textContent = courses.length;
            document.getElementById('totalSize').textContent = totalStorage.toFixed(1) + ' MB';
            document.getElementById('totalDownloads').textContent = totalDownloads;
        }

        // Render recent activities
        function renderRecentActivities() {
            const recentContainer = document.getElementById('recentActivities');
            
            if (courses.length === 0) {
                recentContainer.innerHTML = '<p>No recent activities</p>';
                return;
            }
            
            // Get recent courses (last 5)
            const recentCourses = [...courses].sort((a, b) => new Date(b.uploadDate) - new Date(a.uploadDate)).slice(0, 5);
            
            let activitiesHTML = '';
            
            recentCourses.forEach(course => {
                const fileIcon = getFileIcon(course.fileType);
                const daysAgo = getDaysAgo(course.uploadDate);
                
                activitiesHTML += `
                    <div style="display: flex; align-items: center; padding: 15px; border-bottom: 1px solid #eee;">
                        <div style="margin-right: 15px; color: #3498db;">
                            <i class="${fileIcon}" style="font-size: 24px;"></i>
                        </div>
                        <div style="flex: 1;">
                            <div style="font-weight: bold;">${course.title}</div>
                            <div style="color: #666; font-size: 14px;">Uploaded ${daysAgo} • ${course.filesize}</div>
                        </div>
                        <div>
                            <span style="background-color: ${getCategoryColor(course.category)}; color: white; padding: 3px 8px; border-radius: 12px; font-size: 12px;">
                                ${course.category}
                            </span>
                        </div>
                    </div>
                `;
            });
            
            recentContainer.innerHTML = activitiesHTML;
        }

        // Render statistics
        function renderStatistics() {
            const categoryChart = document.getElementById('categoryChart');
            const monthlyChart = document.getElementById('monthlyChart');
            
            // Calculate category distribution
            const categoryCounts = {};
            courses.forEach(course => {
                categoryCounts[course.category] = (categoryCounts[course.category] || 0) + 1;
            });
            
            // Create simple bar chart for categories
            let categoryHTML = '<div style="display: flex; align-items: flex-end; height: 100%; gap: 20px;">';
            
            const categories = Object.keys(categoryCounts);
            const maxCount = Math.max(...Object.values(categoryCounts));
            
            categories.forEach(category => {
                const count = categoryCounts[category];
                const height = (count / maxCount) * 200;
                const color = getCategoryColor(category);
                
                categoryHTML += `
                    <div style="text-align: center; flex: 1;">
                        <div style="background-color: ${color}; height: ${height}px; border-radius: 5px; margin-bottom: 10px;"></div>
                        <div style="font-weight: bold;">${category}</div>
                        <div style="color: #666; font-size: 14px;">${count} courses</div>
                    </div>
                `;
            });
            
            categoryHTML += '</div>';
            categoryChart.innerHTML = categoryHTML;
            
            // Monthly uploads chart
            const monthlyCounts = {
                'Sep': 3,
                'Oct': 5,
                'Nov': 2,
                'Dec': 4
            };
            
            const months = Object.keys(monthlyCounts);
            const maxMonthly = Math.max(...Object.values(monthlyCounts));
            
            let monthlyHTML = '<div style="display: flex; align-items: flex-end; height: 100%; gap: 30px;">';
            
            months.forEach(month => {
                const count = monthlyCounts[month];
                const height = (count / maxMonthly) * 200;
                
                monthlyHTML += `
                    <div style="text-align: center; flex: 1;">
                        <div style="background-color: #3498db; height: ${height}px; border-radius: 5px; margin-bottom: 10px;"></div>
                        <div style="font-weight: bold;">${month}</div>
                        <div style="color: #666; font-size: 14px;">${count} uploads</div>
                    </div>
                `;
            });
            
            monthlyHTML += '</div>';
            monthlyChart.innerHTML = monthlyHTML;
        }

        // Helper functions
        function formatFileSize(bytes) {
            if (bytes === 0) return '0 Bytes';
            const k = 1024;
            const sizes = ['Bytes', 'KB', 'MB', 'GB'];
            const i = Math.floor(Math.log(bytes) / Math.log(k));
            return parseFloat((bytes / Math.pow(k, i)).toFixed(1)) + ' ' + sizes[i];
        }

        function getFileType(filename) {
            const ext = filename.split('.').pop().toLowerCase();
            if (['pdf'].includes(ext)) return 'pdf';
            if (['doc', 'docx'].includes(ext)) return 'doc';
            if (['ppt', 'pptx'].includes(ext)) return 'ppt';
            if (['zip', 'rar'].includes(ext)) return 'zip';
            return 'other';
        }

        function getFileIcon(fileType) {
            switch(fileType) {
                case 'pdf': return 'fas fa-file-pdf';
                case 'doc': return 'fas fa-file-word';
                case 'ppt': return 'fas fa-file-powerpoint';
                case 'zip': return 'fas fa-file-archive';
                default: return 'fas fa-file';
            }
        }

        function getCategoryColor(category) {
            const colors = {
                'programming': '#3498db',
                'mathematics': '#2ecc71',
                'science': '#e74c3c',
                'business': '#f39c12',
                'design': '#9b59b6',
                'language': '#1abc9c',
                'other': '#95a5a6'
            };
            return colors[category] || '#95a5a6';
        }

        function getDaysAgo(dateString) {
            const uploadDate = new Date(dateString);
            const today = new Date();
            const diffTime = Math.abs(today - uploadDate);
            const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
            
            if (diffDays === 0) return 'today';
            if (diffDays === 1) return 'yesterday';
            return `${diffDays} days ago`;
        }

        function showAlert(message, type) {
            const alertContainer = document.getElementById('alertContainer');
            
            const alert = document.createElement('div');
            alert.className = `alert alert-${type}`;
            alert.innerHTML = `
                <i class="fas fa-${type === 'success' ? 'check-circle' : type === 'error' ? 'exclamation-circle' : 'info-circle'}"></i>
                ${message}
            `;
            
            alertContainer.appendChild(alert);
            
            // Remove alert after 5 seconds
            setTimeout(() => {
                alert.style.opacity = '0';
                alert.style.transition = 'opacity 0.5s';
                setTimeout(() => {
                    alertContainer.removeChild(alert);
                }, 500);
            }, 5000);
        }*/
        function viewuploadsection(){
            document.getElementById('uploadSection').style.display='flex';
        }
         function viewcourse(){
            document.getElementById('coursesSection').style.display='flex';
        }
    </script>
</body>
</html>