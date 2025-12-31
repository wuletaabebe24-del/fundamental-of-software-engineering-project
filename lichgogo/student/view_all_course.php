<?php 
require '../connection1.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Course Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Reset and basic setup */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: Arial, sans-serif;
            background-color: #f0f2f5;
        }
        
        /* Sidebar - left navigation */
        .sidebar {
            width: 250px;
            background-color: #2c3e50;
            position: fixed;
            height: 100vh;
            left: 0;
            top: 0;
        }
        
        .sidebar h2 {
            color: white;
            text-align: center;
            padding: 20px;
            border-bottom: 1px solid #34495e;
        }
        
        .nav-menu {
            list-style: none;
            padding: 20px 0;
        }
        
        .nav-menu li {
            margin: 5px 0;
        }
        
        .nav-menu a {
            color: white;
            text-decoration: none;
            padding: 12px 20px;
            display: block;
        }
        
        .nav-menu a:hover {
            background-color: #34495e;
        }
        
        .nav-menu a.active {
            background-color: #3498db;
            border-left: 4px solid white;
        }
        
        .nav-menu i {
            width: 25px;
            margin-right: 10px;
        }
        
        /* Main content area */
        .main-content {
            margin-left: 250px;
            padding: 20px;
        }
        
        /* Page header */
        .page-header {
            background-color: white;
            padding: 20px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        
        .page-header h1 {
            color: #2c3e50;
            margin-bottom: 5px;
        }
        
        /* Back button */
        .back-btn {
            display: inline-block;
            background-color: #3498db;
            color: white;
            padding: 10px 15px;
            text-decoration: none;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        
        .back-btn:hover {
            background-color: #2980b9;
        }
        
        /* Course cards */
        .course-card {
            background-color: white;
            border-radius: 5px;
            margin-bottom: 20px;
            overflow: hidden;
        }
        
        .course-header {
            background-color: #2c3e50;
            color: white;
            padding: 15px;
        }
        
        .course-body {
            padding: 20px;
        }
        
        /* Course info */
        .course-info {
            margin-bottom: 20px;
        }
        
        .info-row {
            margin-bottom: 10px;
        }
        
        .info-row i {
            color: #3498db;
            width: 20px;
            margin-right: 10px;
        }
        
        /* File download */
        .file-box {
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        
        .download-btn {
            display: inline-block;
            background-color: white;
            color: #3498db;
            padding: 10px 15px;
            text-decoration: none;
            border: 2px solid #ddd;
            border-radius: 5px;
        }
        
        .download-btn:hover {
            background-color: #3498db;
            color: white;
        }
        
        /* Action buttons */
        .action-buttons {
            display: flex;
            gap: 10px;
        }
        
        .action-btn {
            padding: 12px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            flex: 1;
        }
        
        .open-btn {
            background-color: #2ecc71;
            color: white;
        }
        
        .open-btn:hover {
            background-color: #27ae60;
        }
        
        .enroll-btn {
            background-color: #3498db;
            color: white;
        }
        
        .enroll-btn:hover {
            background-color: #2980b9;
        }
        
        /* Empty state */
        .empty-state {
            text-align: center;
            padding: 50px 20px;
            color: #666;
        }
        
        .empty-state i {
            font-size: 50px;
            margin-bottom: 15px;
            color: #999;
        }
        
        /* Payment Modal */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.5);
            z-index: 1000;
        }
        
        .modal-content {
            background-color: white;
            width: 90%;
            max-width: 500px;
            margin: 50px auto;
            border-radius: 5px;
        }
        
        .modal-header {
            background-color: #2c3e50;
            color: white;
            padding: 15px;
            border-radius: 5px 5px 0 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .modal-body {
            padding: 20px;
            max-height: 80vh;
            overflow-y: auto;
        }
        
        .close-btn {
            background: none;
            border: none;
            color: white;
            font-size: 24px;
            cursor: pointer;
        }
        
        /* Payment form */
        .form-group {
            margin-bottom: 15px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #2c3e50;
        }
        
        .form-control {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        
        /* Payment method options */
        .payment-methods {
            display: flex;
            gap: 10px;
            margin: 15px 0;
        }
        
        .method-option {
            flex: 1;
            text-align: center;
            padding: 15px;
            border: 2px solid #ddd;
            border-radius: 5px;
            cursor: pointer;
        }
        
        .method-option:hover {
            border-color: #3498db;
        }
        
        .method-option.selected {
            border-color: #3498db;
            background-color: #e8f4fc;
        }
        
        .method-option i {
            font-size: 24px;
            margin-bottom: 10px;
            color: #3498db;
        }
        
        /* Payment details sections */
        .payment-details {
            display: none;
            margin-top: 15px;
            padding: 15px;
            background-color: #f8f9fa;
            border-radius: 5px;
        }
        
        .card-row {
            display: flex;
            gap: 10px;
        }
        
        .card-row .form-group {
            flex: 1;
        }
        
        /* Submit button */
        .submit-btn {
            background-color: #2ecc71;
            color: white;
            padding: 12px;
            width: 100%;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 20px;
        }
        
        .submit-btn:hover {
            background-color: #27ae60;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                position: relative;
                height: auto;
            }
            
            .main-content {
                margin-left: 0;
            }
            
            .action-buttons {
                display: block;
            }
            
            .action-btn {
                width: 100%;
                margin-bottom: 10px;
            }
            
            .payment-methods {
                flex-direction: column;
            }
            
            .card-row {
                flex-direction: column;
                gap: 15px;
            }
        }
    </style>
</head>
<body>
    <!-- Sidebar Navigation -->
    <div class="sidebar">
        <h2><i class="fas fa-graduation-cap"></i> Student Portal</h2>
        <ul class="nav-menu">
            <li><a href="student-dashboard.php" class="active"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
            <li><a href="View_all_course.php"><i class="fas fa-book-open"></i> My Courses</a></li>
            <li><a href="assessment.php"><i class="fas fa-tasks"></i> Assessments</a></li>
            <li><a href="grade_and_result.php"><i class="fas fa-chart-line"></i> Grades</a></li>
            <li><a href="../index.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Page Header -->
        <div class="page-header">
            <h1><i class="fas fa-book"></i> Course Materials</h1>
            <p>View and download course materials</p>
        </div>

        <!-- Back Button -->
        <a href="View_all_course.php" class="back-btn">
            <i class="fas fa-arrow-left"></i> Back to Courses
        </a>

        <!-- Course Materials List -->
        <?php 
        $sql = "SELECT * FROM course_materials";
        $query_run = mysqli_query($connect, $sql);
        $rows = mysqli_fetch_all($query_run, MYSQLI_ASSOC);
        
        if (!empty($rows)):
            foreach ($rows as $row):
                $file_path = '../instructor/uploads/' . $row['file_path'];
                $file_name = $row['file_name'] ?? 'Course Material';
        ?>
        <div class="course-card">
            <!-- Course Header -->
            <div class="course-header">
                <h3><?php echo htmlspecialchars($row['title']); ?></h3>
                <p><?php echo htmlspecialchars($row['category']); ?></p>
            </div>
            
            <!-- Course Body -->
            <div class="course-body">
                <!-- Course Information -->
                <div class="course-info">
                    <div class="info-row">
                        <i class="fas fa-user-tie"></i>
                        <strong>Instructor:</strong> <?php echo htmlspecialchars($row['instructor'] ?? 'Not specified'); ?>
                    </div>
                    <div class="info-row">
                        <i class="fas fa-clock"></i>
                        <strong>Duration:</strong> <?php echo htmlspecialchars($row['duration'] ?? 'Not specified'); ?>
                    </div>
                    <div class="info-row">
                        <i class="fas fa-calendar"></i>
                        <strong>Uploaded:</strong> <?php echo htmlspecialchars($row['upload_date'] ?? 'Recently'); ?>
                    </div>
                </div>
                
                <!-- File Download -->
                <div class="file-box">
                    <a href="<?php echo htmlspecialchars($file_path); ?>" download class="download-btn">
                        <i class="fas fa-download"></i> Download Material
                    </a>
                </div>
                
                <!-- Action Buttons -->
                <div class="action-buttons">
                    <a href="<?php echo htmlspecialchars($file_path); ?>" class="action-btn open-btn">
                        <i class="fas fa-external-link-alt"></i> Open File
                    </a>
                    <button class="action-btn enroll-btn" onclick="openModal()">
                        <i class="fas fa-bookmark"></i> Enroll Now
                    </button>
                </div>
            </div>
        </div>
        <?php 
            endforeach;
        else:
        ?>
        <!-- Empty State -->
        <div class="empty-state">
            <i class="fas fa-folder-open"></i>
            <h3>No Course Materials</h3>
            <p>No course materials have been uploaded yet.</p>
        </div>
        <?php endif; ?>
    </div>

     <!-- Payment Modal -->
    <div class="modal" id="paymentModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3><i class="fas fa-credit-card"></i> Complete Enrollment</h3>
                <button class="close-btn" onclick="closeModal()">×</button>
            </div>
            
            <div class="modal-body">
                <!-- Simple Payment Form -->
                <form action="" method="POST">
                    <!-- Student Information -->
                    <div class="form-group">
                        <label>Full Name *</label>
                        <input type="text" class="form-control" name="full_name" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Email Address *</label>
                        <input type="email" class="form-control" name="email" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Student ID *</label>
                        <input type="text" class="form-control" name="student_id" required>
                    </div>
                    
                    <!-- Course Selection -->
                    <div class="form-group">
                        <label>Select Course *</label>
                        <select class="form-control" name="course" required>
                            <option value="">-- Select Course --</option>
                            <?php 
                            $sql="select * from course_materials";
                            $result=mysqli_query($connect,$sql);
                            while ($row=$result->fetch_assoc()) {
                            ?>
                            <option value="<?php echo $row['course_id']; ?>">
                                <?php echo $row['title'].' - '.$row['price'].' Birr'; ?>
                            </option>
                            <?php } ?>
                        </select>
                    </div>
                    
                    <!-- Payment Method Selection -->
                    <div class="form-group">
                        <label>Select Payment Method *</label>
                        <div class="payment-methods">
                            <div class="method-option" onclick="selectPaymentMethod('card')">
                                <i class="fas fa-credit-card"></i>
                                <div>Credit/Debit Card</div>
                            </div>
                            <div class="method-option" onclick="selectPaymentMethod('mobile')">
                                <i class="fas fa-mobile-alt"></i>
                                <div>Mobile Money</div>
                            </div>
                            <div class="method-option" onclick="selectPaymentMethod('bank')">
                                <i class="fas fa-university"></i>
                                <div>Bank Transfer</div>
                            </div>
                        </div>
                        <input type="hidden" id="payment_method" name="payment_method" required>
                    </div>
                    
                    <!-- Card Payment Details -->
                    <div class="payment-details" id="cardDetails">
                        <h4>Card Details</h4>
                        <div class="form-group">
                            <label>Card Number *</label>
                            <input type="text" class="form-control" name="card_number" placeholder="1234 5678 9012 3456">
                        </div>
                        
                        <div class="card-row">
                            <div class="form-group">
                                <label>Expiry Date *</label>
                                <input type="text" class="form-control" name="expiry_date" placeholder="MM/YY">
                            </div>
                            <div class="form-group">
                                <label>CVV *</label>
                                <input type="text" class="form-control" name="cvv" placeholder="123">
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label>Name on Card *</label>
                            <input type="text" class="form-control" name="card_name">
                        </div>
                    </div>
                    
                    <!-- Mobile Money Details -->
                    <div class="payment-details" id="mobileDetails">
                        <h4>Mobile Money Details</h4>
                        <div class="form-group">
                            <label>Mobile Number *</label>
                            <input type="tel" class="form-control" name="mobile_number" placeholder="+255 XXX XXX XXX">
                        </div>
                        
                        <div class="form-group">
                            <label>Provider *</label>
                            <select class="form-control" name="mobile_provider">
                                <option value="">-- Select Provider --</option>
                                <option value="mpesa">M-Pesa</option>
                                <option value="tigo">Tigo Pesa</option>
                                <option value="airtel">Airtel Money</option>
                            </select>
                        </div>
                    </div>
                    
                    <!-- Bank Transfer Details -->
                    <div class="payment-details" id="bankDetails">
                        <h4>Bank Transfer Details</h4>
                        <div class="form-group">
                            <label>Bank Name *</label>
                            <input type="text" class="form-control" name="bank_name" placeholder="Enter bank name">
                        </div>
                        
                        <div class="form-group">
                            <label>Account Number *</label>
                            <input type="text" class="form-control" name="account_number" placeholder="Enter account number">
                        </div>
                        
                        <div class="form-group">
                            <label>Reference Number *</label>
                            <input type="text" class="form-control" name="reference_number" placeholder="Enter reference number">
                        </div>
                    </div>
                    
                    <!-- Enrollment Options -->
                    <div class="form-group">
                        <label>Enrollment Type *</label>
                        <select class="form-control" name="enrollment_type" required>
                            <option value="">-- Select Type --</option>
                            <option value="full">Full Course Access</option>
                            <option value="trial">7-Day Trial</option>
                            <option value="installment">3-Month Installment</option>
                        </select>
                    </div>
                    
                    <!-- Terms and Conditions -->
                    <div class="form-group">
                        <label>
                            <input type="checkbox" name="terms" required style="margin-right: 10px;">
                            I agree to the Terms and Conditions
                        </label>
                    </div>
                    
                    <!-- Submit Button -->
                    <button name="Complete" type="submit" class="submit-btn">
                        <i class="fas fa-lock"></i> Complete Enrollment
                    </button>
                </form>
            </div>
        </div>
    </div>
<?php
if (isset($_POST['Complete'])) {
    $name = $_POST['full_name'];
    $payment_method = $_POST['payment_method'];
    $email = $_POST['email'];
    $student_id = $_POST['student_id'];
    $course = $_POST['course'];
    
    // Get payment details based on method
    if ($payment_method == 'card') {
        $bank = $_POST['bank_name'] ?? '';
        $account_number = $_POST['card_number'] ?? '';
        $reference = $_POST['card_name'] ?? '';
    } elseif ($payment_method == 'bank') {
        $bank = $_POST['bank_name'] ?? '';
        $account_number = $_POST['account_number'] ?? '';
        $reference = $_POST['reference_number'] ?? '';
    } elseif ($payment_method == 'mobile') {
        $bank = $_POST['mobile_provider'] ?? '';
        $account_number = $_POST['mobile_number'] ?? '';
        $reference = $_POST['mobile_number'] ?? '';
    }
    
    // Get course price
    $course_query = "SELECT price FROM course_materials WHERE course_id = '$course'";
    $course_result = mysqli_query($connect, $course_query);
    $course_data = mysqli_fetch_assoc($course_result);
    $amount = $course_data['price'] ?? '0';
    
    // Insert payment
    $sql = "INSERT INTO payments (student_id, course_id, amount, payment_method, status) 
            VALUES ('$student_id', '$course', '$amount', '$payment_method', 'Pending')";
    
    $query_run = mysqli_query($connect, $sql);
    
    if ($query_run) {
        echo "<script>alert('Enrollment successful! Payment is pending.');</script>";
        echo "<script>window.location.href = 'View_all_course.php';</script>";
    } else {
        echo "<script>alert('Enrollment failed. Please try again.');</script>";
    }
}
?>
    <script>
        // Store selected payment method
        let selectedPaymentMethod = '';
        
        // Function to open the payment modal
        function openModal() {
            // Reset form when opening modal
            resetPaymentForm();
            document.getElementById('paymentModal').style.display = 'block';
        }
        
        // Function to close the payment modal
        function closeModal() {
            document.getElementById('paymentModal').style.display = 'none';
        }
        
        // Function to select payment method
        function selectPaymentMethod(method) {
            selectedPaymentMethod = method;
            
            // Update the hidden input field
            document.getElementById('payment_method').value = method;
            
            // Remove 'selected' class from all method options
            document.querySelectorAll('.method-option').forEach(option => {
                option.classList.remove('selected');
            });
            
            // Add 'selected' class to clicked option
            event.currentTarget.classList.add('selected');
            
            // Hide all payment detail sections
            document.querySelectorAll('.payment-details').forEach(details => {
                details.style.display = 'none';
            });
            
            // Show the selected payment method details
            if (method === 'card') {
                document.getElementById('cardDetails').style.display = 'block';
            } else if (method === 'mobile') {
                document.getElementById('mobileDetails').style.display = 'block';
            } else if (method === 'bank') {
                document.getElementById('bankDetails').style.display = 'block';
            }
        }
        
        // Function to reset payment form
        function resetPaymentForm() {
            // Reset hidden input
            document.getElementById('payment_method').value = '';
            
            // Remove selected class from all method options
            document.querySelectorAll('.method-option').forEach(option => {
                option.classList.remove('selected');
            });
            
            // Hide all payment detail sections
            document.querySelectorAll('.payment-details').forEach(details => {
                details.style.display = 'none';
            });
            
            // Reset selected method
            selectedPaymentMethod = '';
        }
        
        // Close modal when clicking outside of it
        window.onclick = function(event) {
            var modal = document.getElementById('paymentModal');
            if (event.target === modal) {
                closeModal();
            }
        }
    </script>
</body>
</html>