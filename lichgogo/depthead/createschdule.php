<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Schedule</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f0f2f5;
            color: #333;
            line-height: 1.6;
        }
        
        /* Header */
        .top-bar {
            background: #fff;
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
            color: #3498db;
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
            background: linear-gradient(45deg, #3498db, #2ecc71);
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
            background: #3498db;
            box-shadow: 0 4px 12px rgba(52, 152, 219, 0.3);
        }
        
        /* Main Content */
        .main {
            flex: 1;
            padding: 2rem;
        }
        
        /* Page Header */
        .page-header {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 2rem;
        }
        
        .page-header i {
            font-size: 2rem;
            color: #3498db;
        }
        
        .page-header h1 {
            color: #2c3e50;
            font-size: 1.8rem;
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
        
        /* Form Styles */
        .form-row {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1rem;
            margin-bottom: 1rem;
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
            border-color: #3498db;
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
        }
        
        /* Time Slots */
        .time-slots {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 0.8rem;
            margin-top: 0.8rem;
        }
        
        .slot {
            padding: 0.8rem;
            text-align: center;
            background: #f8f9fa;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
            border: 2px solid transparent;
        }
        
        .slot:hover {
            background: #e3f2fd;
        }
        
        .slot.active {
            background: #3498db;
            color: white;
            border-color: #2980b9;
        }
        
        /* Buttons */
        .btn-group {
            display: flex;
            gap: 1rem;
            margin-top: 2rem;
        }
        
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
            background: #3498db;
            color: white;
        }
        
        .btn-primary:hover {
            background: #2980b9;
            transform: translateY(-2px);
        }
        
        .btn-secondary {
            background: #ecf0f1;
            color: #2c3e50;
        }
        
        .btn-secondary:hover {
            background: #bdc3c7;
        }
        
        /* Calendar */
        .calendar {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        }
        
        .calendar-header {
            background: #3498db;
            color: white;
            padding: 1.2rem;
            text-align: center;
        }
        
        .calendar-grid {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 1px;
            background: #eee;
        }
        
        .day {
            background: white;
            padding: 1rem;
            min-height: 100px;
            position: relative;
        }
        
        .day.today {
            background: #f0f8ff;
            border: 2px solid #3498db;
        }
        
        .day-number {
            position: absolute;
            top: 0.5rem;
            right: 0.5rem;
            font-size: 0.9rem;
            color: #7f8c8d;
        }
        
        .event {
            background: #e8f4fc;
            padding: 0.5rem;
            margin-top: 0.5rem;
            border-radius: 6px;
            font-size: 0.85rem;
            border-left: 3px solid #3498db;
        }
        
        /* Schedule List */
        .schedule-item {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 1rem;
            border-bottom: 1px solid #eee;
            transition: background 0.3s ease;
        }
        
        .schedule-item:hover {
            background: #f8f9fa;
        }
        
        .schedule-item i {
            color: #3498db;
            font-size: 1.2rem;
        }
        
        .schedule-info h4 {
            color: #2c3e50;
            margin-bottom: 0.3rem;
        }
        
        .schedule-info p {
            color: #7f8c8d;
            font-size: 0.9rem;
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
            
            .form-row {
                grid-template-columns: 1fr;
            }
            
            .time-slots {
                grid-template-columns: repeat(2, 1fr);
            }
        }
    </style>
</head>
<body>
    <!-- Top Bar -->
    <div class="top-bar">
        <div class="logo">
            <i class="fas fa-calendar-plus"></i>
            <h2>Create Schedule</h2>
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
                <li><a href="Createschdule.php" class="active"><i class="fas fa-calendar-plus"></i>Create Schedule</a></li>
                <li><a href="assigninstructor.php"><i class="fas fa-chalkboard-teacher"></i>Assign Instructors</a></li>
                <li><a href="managecategory.php"><i class="fas fa-list-alt"></i>Manage Categories</a></li>
                <li><a href="review-performance.php"><i class="fas fa-chart-bar"></i>Review Performance</a></li>
                <li><a href="manageinstructor.php"><i class="fas fa-users"></i>Manage Instructors</a></li>
                <li><a href="../index.php"><i class="fas fa-sign-out-alt"></i>Logout</a></li>
            </ul>
        </aside>

        <!-- Main Content -->
        <main class="main">
            <!-- Page Header -->
            <div class="page-header">
                <i class="fas fa-calendar-alt"></i>
                <h1>Create New Schedule</h1>
            </div>

            <!-- Two Column Layout -->
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
                <!-- Left Column: Form -->
                <div>
                    <div class="card">
                        <div class="card-header">
                            <i class="fas fa-edit"></i>
                            <h3>Schedule Details</h3>
                        </div>
                        
                        <form id="scheduleForm">
                            <div class="form-row">
                                <div class="form-group">
                                    <label>Course</label>
                                    <select required>
                                        <option>Web Development</option>
                                        <option>Data Science</option>
                                        <option>Digital Marketing</option>
                                        <option>Mobile Development</option>
                                    </select>
                                </div>
                                
                                <div class="form-group">
                                    <label>Instructor</label>
                                    <select required>
                                        <option>Dr. Johnson</option>
                                        <option>Prof. Smith</option>
                                        <option>Ms. Williams</option>
                                        <option>Mr. Davis</option>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="form-row">
                                <div class="form-group">
                                    <label>Start Date</label>
                                    <input type="date" required value="<?php echo date('Y-m-d'); ?>">
                                </div>
                                
                                <div class="form-group">
                                    <label>End Date</label>
                                    <input type="date" required value="<?php echo date('Y-m-d', strtotime('+3 months')); ?>">
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label>Classroom</label>
                                <input type="text" placeholder="Room 301, Lab 2, etc." required>
                            </div>
                            
                            <div class="form-group">
                                <label>Time Slot</label>
                                <div class="time-slots">
                                    <div class="slot" onclick="toggleSlot(this)">8:00-10:00</div>
                                    <div class="slot" onclick="toggleSlot(this)">10:00-12:00</div>
                                    <div class="slot" onclick="toggleSlot(this)">1:00-3:00</div>
                                    <div class="slot" onclick="toggleSlot(this)">3:00-5:00</div>
                                    <div class="slot" onclick="toggleSlot(this)">5:00-7:00</div>
                                    <div class="slot" onclick="toggleSlot(this)">7:00-9:00</div>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label>Days</label>
                                <select multiple style="height: 120px;">
                                    <option>Monday</option>
                                    <option>Tuesday</option>
                                    <option>Wednesday</option>
                                    <option>Thursday</option>
                                    <option>Friday</option>
                                    <option>Saturday</option>
                                </select>
                            </div>
                            
                            <div class="btn-group">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-calendar-check"></i> Create Schedule
                                </button>
                                <button type="button" class="btn btn-secondary" onclick="clearForm()">
                                    <i class="fas fa-redo"></i> Clear
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Right Column: Preview & Calendar -->
                <div>
                    <!-- Calendar -->
                    <div class="card" style="padding: 0;">
                        <div class="calendar-header">
                            <h3>January 2024</h3>
                            <p>Current Schedule Preview</p>
                        </div>
                        <div class="calendar-grid">
                            <div class="day"><div class="day-number">8</div></div>
                            <div class="day today"><div class="day-number">9</div>
                                <div class="event">Web Dev<br>10:00-12:00</div>
                            </div>
                            <div class="day"><div class="day-number">10</div></div>
                            <div class="day"><div class="day-number">11</div>
                                <div class="event">Data Science<br>1:00-3:00</div>
                            </div>
                            <div class="day"><div class="day-number">12</div></div>
                            <div class="day"><div class="day-number">13</div></div>
                            <div class="day"><div class="day-number">14</div></div>
                        </div>
                    </div>
                    
                    <!-- Upcoming Schedules -->
                    <div class="card">
                        <div class="card-header">
                            <i class="fas fa-list"></i>
                            <h3>Upcoming Schedules</h3>
                        </div>
                        
                        <div class="schedule-item">
                            <i class="fas fa-laptop-code"></i>
                            <div class="schedule-info">
                                <h4>Web Development</h4>
                                <p>Dr. Johnson | Room 301 | Mon/Wed/Fri</p>
                            </div>
                        </div>
                        
                        <div class="schedule-item">
                            <i class="fas fa-chart-line"></i>
                            <div class="schedule-info">
                                <h4>Data Science</h4>
                                <p>Prof. Smith | Lab 2 | Tue/Thu</p>
                            </div>
                        </div>
                        
                        <div class="schedule-item">
                            <i class="fas fa-bullhorn"></i>
                            <div class="schedule-info">
                                <h4>Digital Marketing</h4>
                                <p>Ms. Williams | Room 205 | Mon/Wed</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script>
        function toggleSlot(element) {
            element.classList.toggle('active');
        }
        
        function clearForm() {
            document.getElementById('scheduleForm').reset();
            document.querySelectorAll('.slot').forEach(slot => {
                slot.classList.remove('active');
            });
        }
        
        document.getElementById('scheduleForm').onsubmit = function(e) {
            e.preventDefault();
            alert('Schedule created successfully!');
            clearForm();
            return false;
        };
        
        // Set active menu
        document.querySelectorAll('.menu a').forEach(link => {
            if(link.href.includes('Createschdule')) {
                link.classList.add('active');
            }
        });
        
        // Logout confirmation
        document.querySelector('a[href="../index.php"]').onclick = function() {
            return confirm('Logout?');
        };
    </script>
</body>
</html>