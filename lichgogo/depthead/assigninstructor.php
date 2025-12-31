<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title></title>
      <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
     <!-- Assign Instructor to Course -->
<section class="content-section">
                <h2><i class="fas fa-chalkboard-teacher"></i> Assign Instructor to Course</h2>
                <div class="instructor-assignment">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="selectCourse">Select Course</label>
                            <select id="selectCourse">
                                <option value="cs101">Sw101 - Introduction to Programming</option>
                                <option value="cs201">Sw201 - Data Structures</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="selectInstructor">Select Instructor</label>
                            <select id="selectInstructor">
                                <option value="smith">Dr. erkata</option>
                                <option value="johnson">Prof. wuleta</option>
                                <option value="williams">Dr. ermishe</option>
                            </select>
                        </div>
                    </div>
                    <div class="instructor-details">
                        <h4>Instructor Details</h4>
                        <div class="details-grid">
                            <div><strong>Current Courses:</strong> 3</div>
                            <div><strong>Max Load:</strong> 4 courses</div>
                            <div><strong>Specialization:</strong> Programming, Algorithms</div>
                            <div><strong>Rating:</strong> 4.5/5.0</div>
                        </div>
                        <div class="workload-warning">
                            <p><i class="fas fa-exclamation-triangle warning"></i> This assignment will exceed recommended workload</p>
                        </div>
                    </div>
                    <div class="form-group">
                        <button class="btn-primary">Assign Instructor</button>
                        <button class="btn-secondary">View All Assignments</button>
                    </div>
                </div>
            </section>
             <script src="script.js"></script>
</body>
</html>