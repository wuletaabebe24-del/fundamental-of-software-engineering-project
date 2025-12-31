<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Categories - Department Head</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f5f7fa;
            color: #333;
        }
        
        /* Header */
        .top-bar {
            background: white;
            padding: 1rem 2rem;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .logo {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .logo h2 {
            color: #2c3e50;
            font-size: 1.5rem;
        }
        
        .logo i {
            color: #2ecc71;
            font-size: 1.8rem;
        }
        
        .user {
            display: flex;
            align-items: center;
            gap: 0.8rem;
        }
        
        .user-avatar {
            width: 40px;
            height: 40px;
            background: linear-gradient(45deg, #2ecc71, #3498db);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
        }
        
        /* Layout */
        .container {
            display: flex;
            min-height: 90vh;
        }
        
        /* Sidebar */
        .sidebar {
            width: 220px;
            background: #2c3e50;
            padding: 2rem 0;
        }
        
        .menu {
            list-style: none;
            padding: 0 1rem;
        }
        
        .menu li {
            margin-bottom: 0.5rem;
        }
        
        .menu a {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 0.8rem 1rem;
            color: #ecf0f1;
            text-decoration: none;
            border-radius: 8px;
            transition: all 0.3s ease;
        }
        
        .menu a:hover {
            background: rgba(255,255,255,0.1);
            transform: translateX(5px);
        }
        
        .menu a.active {
            background: #2ecc71;
            box-shadow: 0 4px 12px rgba(46, 204, 113, 0.3);
        }
        
        /* Main Content */
        .main {
            flex: 1;
            padding: 2rem;
        }
        
        /* Page Header */
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }
        
        .page-title {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .page-title i {
            font-size: 2rem;
            color: #2ecc71;
        }
        
        .page-title h1 {
            color: #2c3e50;
            font-size: 1.8rem;
        }
        
        /* Action Buttons */
        .btn {
            padding: 0.8rem 1.5rem;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .btn-primary {
            background: #2ecc71;
            color: white;
        }
        
        .btn-primary:hover {
            background: #27ae60;
            transform: translateY(-2px);
        }
        
        .btn-secondary {
            background: #3498db;
            color: white;
        }
        
        .btn-secondary:hover {
            background: #2980b9;
        }
        
        /* Cards */
        .card {
            background: white;
            border-radius: 12px;
            padding: 1.5rem;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
            margin-bottom: 1.5rem;
        }
        
        .card-header {
            display: flex;
            align-items: center;
            gap: 0.8rem;
            margin-bottom: 1.5rem;
            color: #2c3e50;
            font-size: 1.2rem;
        }
        
        /* Categories Grid */
        .categories-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        
        .category-card {
            background: white;
            border-radius: 12px;
            padding: 1.5rem;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
            border-left: 4px solid #2ecc71;
            transition: transform 0.3s ease;
        }
        
        .category-card:hover {
            transform: translateY(-5px);
        }
        
        .category-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 1rem;
        }
        
        .category-title {
            display: flex;
            align-items: center;
            gap: 0.8rem;
        }
        
        .category-icon {
            width: 50px;
            height: 50px;
            background: #e8f6f3;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #2ecc71;
            font-size: 1.5rem;
        }
        
        .category-name {
            font-size: 1.3rem;
            color: #2c3e50;
            font-weight: 600;
        }
        
        .category-stats {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1rem;
            margin: 1rem 0;
            padding: 1rem 0;
            border-top: 1px solid #eee;
            border-bottom: 1px solid #eee;
        }
        
        .stat {
            text-align: center;
        }
        
        .stat-number {
            font-size: 1.8rem;
            font-weight: 600;
            color: #2c3e50;
        }
        
        .stat-label {
            font-size: 0.9rem;
            color: #7f8c8d;
        }
        
        .category-actions {
            display: flex;
            gap: 0.8rem;
            margin-top: 1rem;
        }
        
        .action-btn {
            flex: 1;
            padding: 0.6rem;
            border: none;
            border-radius: 6px;
            font-size: 0.9rem;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }
        
        .edit-btn {
            background: #3498db;
            color: white;
        }
        
        .edit-btn:hover {
            background: #2980b9;
        }
        
        .delete-btn {
            background: #e74c3c;
            color: white;
        }
        
        .delete-btn:hover {
            background: #c0392b;
        }
        
        /* Add Category Form */
        .add-category-form {
            background: white;
            border-radius: 12px;
            padding: 1.5rem;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        }
        
        .form-group {
            margin-bottom: 1.2rem;
        }
        
        label {
            display: block;
            margin-bottom: 0.5rem;
            color: #2c3e50;
            font-weight: 500;
        }
        
        input, select, textarea {
            width: 100%;
            padding: 0.8rem;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 1rem;
            transition: border 0.3s ease;
        }
        
        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: #2ecc71;
            box-shadow: 0 0 0 3px rgba(46, 204, 113, 0.1);
        }
        
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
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
            justify-content: center;
            align-items: center;
            z-index: 1000;
        }
        
        .modal-content {
            background: white;
            border-radius: 12px;
            padding: 2rem;
            width: 90%;
            max-width: 500px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        
        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
        }
        
        .modal-header h3 {
            color: #2c3e50;
            font-size: 1.5rem;
        }
        
        .close-modal {
            background: none;
            border: none;
            font-size: 1.5rem;
            cursor: pointer;
            color: #7f8c8d;
        }
        
        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 3rem;
            color: #7f8c8d;
        }
        
        .empty-state i {
            font-size: 3rem;
            margin-bottom: 1rem;
            color: #ddd;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .container {
                flex-direction: column;
            }
            
            .sidebar {
                width: 100%;
                padding: 1rem 0;
            }
            
            .menu {
                display: flex;
                overflow-x: auto;
                gap: 1rem;
            }
            
            .menu li {
                margin-bottom: 0;
            }
            
            .page-header {
                flex-direction: column;
                gap: 1rem;
                align-items: flex-start;
            }
            
            .categories-grid {
                grid-template-columns: 1fr;
            }
            
            .form-row {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <!-- Top Bar -->
    <div class="top-bar">
        <div class="logo">
            <i class="fas fa-list-alt"></i>
            <h2>Manage Categories</h2>
        </div>
        <div class="user">
            <div class="user-avatar"><?php echo strtoupper(substr($_SESSION['user_name'], 0, 1)); ?></div>
            <div>
                <div style="font-weight: 500;"><?php echo $_SESSION['user_name']; ?></div>
                <div style="font-size: 0.85rem; color: #7f8c8d;">Department Head</div>
            </div>
        </div>
    </div>

    <!-- Main Container -->
    <div class="container">
        <!-- Sidebar -->
        <aside class="sidebar">
            <ul class="menu">
                <li><a href="depthead-dashboard.php"><i class="fas fa-tachometer-alt"></i>Dashboard</a></li>
                <li><a href="Createschdule.php"><i class="fas fa-calendar-plus"></i>Create Schedule</a></li>
                <li><a href="assigninstructor.php"><i class="fas fa-chalkboard-teacher"></i>Assign Instructors</a></li>
                <li><a href="managecategory.php" class="active"><i class="fas fa-list-alt"></i>Manage Categories</a></li>
                <li><a href="review-performance.php"><i class="fas fa-chart-bar"></i>Review Performance</a></li>
                <li><a href="manageinstructor.php"><i class="fas fa-users"></i>Manage Instructors</a></li>
                <li><a href="../index.php"><i class="fas fa-sign-out-alt"></i>Logout</a></li>
            </ul>
        </aside>

        <!-- Main Content -->
        <main class="main">
            <!-- Page Header -->
            <div class="page-header">
                <div class="page-title">
                    <i class="fas fa-sitemap"></i>
                    <h1>Course Categories</h1>
                </div>
                <button class="btn btn-primary" onclick="openAddModal()">
                    <i class="fas fa-plus"></i> Add New Category
                </button>
            </div>

            <!-- Categories Grid -->
            <div class="categories-grid" id="categoriesGrid">
                <!-- Category 1 -->
                <div class="category-card">
                    <div class="category-header">
                        <div class="category-title">
                            <div class="category-icon">
                                <i class="fas fa-laptop-code"></i>
                            </div>
                            <div>
                                <div class="category-name">Web Development</div>
                                <div style="font-size: 0.9rem; color: #7f8c8d;">12 Courses</div>
                            </div>
                        </div>
                        <span style="background: #e8f6f3; color: #2ecc71; padding: 0.3rem 0.8rem; border-radius: 20px; font-size: 0.85rem;">Active</span>
                    </div>
                    <div class="category-stats">
                        <div class="stat">
                            <div class="stat-number">8</div>
                            <div class="stat-label">Instructors</div>
                        </div>
                        <div class="stat">
                            <div class="stat-number">450</div>
                            <div class="stat-label">Students</div>
                        </div>
                    </div>
                    <div class="category-actions">
                        <button class="action-btn edit-btn" onclick="editCategory('web-dev')">
                            <i class="fas fa-edit"></i> Edit
                        </button>
                        <button class="action-btn delete-btn" onclick="deleteCategory('web-dev')">
                            <i class="fas fa-trash"></i> Delete
                        </button>
                    </div>
                </div>

                <!-- Category 2 -->
                <div class="category-card">
                    <div class="category-header">
                        <div class="category-title">
                            <div class="category-icon">
                                <i class="fas fa-chart-line"></i>
                            </div>
                            <div>
                                <div class="category-name">Data Science</div>
                                <div style="font-size: 0.9rem; color: #7f8c8d;">8 Courses</div>
                            </div>
                        </div>
                        <span style="background: #e8f6f3; color: #2ecc71; padding: 0.3rem 0.8rem; border-radius: 20px; font-size: 0.85rem;">Active</span>
                    </div>
                    <div class="category-stats">
                        <div class="stat">
                            <div class="stat-number">6</div>
                            <div class="stat-label">Instructors</div>
                        </div>
                        <div class="stat">
                            <div class="stat-number">320</div>
                            <div class="stat-label">Students</div>
                        </div>
                    </div>
                    <div class="category-actions">
                        <button class="action-btn edit-btn" onclick="editCategory('data-science')">
                            <i class="fas fa-edit"></i> Edit
                        </button>
                        <button class="action-btn delete-btn" onclick="deleteCategory('data-science')">
                            <i class="fas fa-trash"></i> Delete
                        </button>
                    </div>
                </div>

                <!-- Category 3 -->
                <div class="category-card">
                    <div class="category-header">
                        <div class="category-title">
                            <div class="category-icon">
                                <i class="fas fa-bullhorn"></i>
                            </div>
                            <div>
                                <div class="category-name">Digital Marketing</div>
                                <div style="font-size: 0.9rem; color: #7f8c8d;">6 Courses</div>
                            </div>
                        </div>
                        <span style="background: #e8f6f3; color: #2ecc71; padding: 0.3rem 0.8rem; border-radius: 20px; font-size: 0.85rem;">Active</span>
                    </div>
                    <div class="category-stats">
                        <div class="stat">
                            <div class="stat-number">4</div>
                            <div class="stat-label">Instructors</div>
                        </div>
                        <div class="stat">
                            <div class="stat-number">280</div>
                            <div class="stat-label">Students</div>
                        </div>
                    </div>
                    <div class="category-actions">
                        <button class="action-btn edit-btn" onclick="editCategory('digital-marketing')">
                            <i class="fas fa-edit"></i> Edit
                        </button>
                        <button class="action-btn delete-btn" onclick="deleteCategory('digital-marketing')">
                            <i class="fas fa-trash"></i> Delete
                        </button>
                    </div>
                </div>

                <!-- Category 4 -->
                <div class="category-card">
                    <div class="category-header">
                        <div class="category-title">
                            <div class="category-icon">
                                <i class="fas fa-mobile-alt"></i>
                            </div>
                            <div>
                                <div class="category-name">Mobile Development</div>
                                <div style="font-size: 0.9rem; color: #7f8c8d;">5 Courses</div>
                            </div>
                        </div>
                        <span style="background: #fff3cd; color: #f39c12; padding: 0.3rem 0.8rem; border-radius: 20px; font-size: 0.85rem;">Draft</span>
                    </div>
                    <div class="category-stats">
                        <div class="stat">
                            <div class="stat-number">3</div>
                            <div class="stat-label">Instructors</div>
                        </div>
                        <div class="stat">
                            <div class="stat-number">150</div>
                            <div class="stat-label">Students</div>
                        </div>
                    </div>
                    <div class="category-actions">
                        <button class="action-btn edit-btn" onclick="editCategory('mobile-dev')">
                            <i class="fas fa-edit"></i> Edit
                        </button>
                        <button class="action-btn delete-btn" onclick="deleteCategory('mobile-dev')">
                            <i class="fas fa-trash"></i> Delete
                        </button>
                    </div>
                </div>

                <!-- Category 5 -->
                <div class="category-card">
                    <div class="category-header">
                        <div class="category-title">
                            <div class="category-icon">
                                <i class="fas fa-shield-alt"></i>
                            </div>
                            <div>
                                <div class="category-name">Cyber Security</div>
                                <div style="font-size: 0.9rem; color: #7f8c8d;">4 Courses</div>
                            </div>
                        </div>
                        <span style="background: #e8f6f3; color: #2ecc71; padding: 0.3rem 0.8rem; border-radius: 20px; font-size: 0.85rem;">Active</span>
                    </div>
                    <div class="category-stats">
                        <div class="stat">
                            <div class="stat-number">5</div>
                            <div class="stat-label">Instructors</div>
                        </div>
                        <div class="stat">
                            <div class="stat-number">210</div>
                            <div class="stat-label">Students</div>
                        </div>
                    </div>
                    <div class="category-actions">
                        <button class="action-btn edit-btn" onclick="editCategory('cyber-security')">
                            <i class="fas fa-edit"></i> Edit
                        </button>
                        <button class="action-btn delete-btn" onclick="deleteCategory('cyber-security')">
                            <i class="fas fa-trash"></i> Delete
                        </button>
                    </div>
                </div>
            </div>

            <!-- Quick Stats -->
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-chart-pie"></i>
                    <h3>Categories Overview</h3>
                </div>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.5rem;">
                    <div style="text-align: center;">
                        <div style="font-size: 2.5rem; font-weight: 600; color: #2ecc71;">5</div>
                        <div style="color: #7f8c8d;">Total Categories</div>
                    </div>
                    <div style="text-align: center;">
                        <div style="font-size: 2.5rem; font-weight: 600; color: #3498db;">35</div>
                        <div style="color: #7f8c8d;">Total Courses</div>
                    </div>
                    <div style="text-align: center;">
                        <div style="font-size: 2.5rem; font-weight: 600; color: #9b59b6;">26</div>
                        <div style="color: #7f8c8d;">Instructors</div>
                    </div>
                    <div style="text-align: center;">
                        <div style="font-size: 2.5rem; font-weight: 600; color: #e74c3c;">1,410</div>
                        <div style="color: #7f8c8d;">Students</div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- Add Category Modal -->
    <div class="modal" id="addModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3><i class="fas fa-plus"></i> Add New Category</h3>
                <button class="close-modal" onclick="closeModal()">&times;</button>
            </div>
            <form id="addCategoryForm">
                <div class="form-group">
                    <label>Category Name</label>
                    <input type="text" placeholder="Enter category name" required>
                </div>
                
                <div class="form-group">
                    <label>Description</label>
                    <textarea rows="3" placeholder="Brief description about this category"></textarea>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Icon</label>
                        <select>
                            <option value="laptop-code">💻 Web Development</option>
                            <option value="chart-line">📈 Data Science</option>
                            <option value="bullhorn">📢 Digital Marketing</option>
                            <option value="mobile-alt">📱 Mobile Development</option>
                            <option value="shield-alt">🛡️ Cyber Security</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label>Status</label>
                        <select>
                            <option value="active">Active</option>
                            <option value="draft">Draft</option>
                            <option value="archived">Archived</option>
                        </select>
                    </div>
                </div>
                
                <div style="display: flex; gap: 1rem; margin-top: 2rem;">
                    <button type="submit" class="btn btn-primary" style="flex: 1;">
                        <i class="fas fa-save"></i> Save Category
                    </button>
                    <button type="button" class="btn btn-secondary" onclick="closeModal()" style="flex: 1;">
                        <i class="fas fa-times"></i> Cancel
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Modal Functions
        function openAddModal() {
            document.getElementById('addModal').style.display = 'flex';
        }
        
        function closeModal() {
            document.getElementById('addModal').style.display = 'none';
        }
        
        function editCategory(categoryId) {
            alert('Edit category: ' + categoryId);
            // In real app, you would open edit modal with category data
        }
        
        function deleteCategory(categoryId) {
            if(confirm('Are you sure you want to delete this category?')) {
                alert('Category deleted: ' + categoryId);
                // In real app, you would send delete request to server
            }
        }
        
        // Form Submission
        document.getElementById('addCategoryForm').onsubmit = function(e) {
            e.preventDefault();
            alert('New category added successfully!');
            closeModal();
            this.reset();
            return false;
        };
        
        // Close modal when clicking outside
        window.onclick = function(event) {
            var modal = document.getElementById('addModal');
            if (event.target == modal) {
                closeModal();
            }
        };
        
        // Set active menu
        document.querySelectorAll('.menu a').forEach(link => {
            if(link.href.includes('managecategory')) {
                link.classList.add('active');
            }
        });
        
        // Logout confirmation
        document.querySelector('a[href="../index.php"]').onclick = function() {
            return confirm('Are you sure you want to logout?');
        };
    </script>
</body>
</html>