// DOM Elements
document.addEventListener('DOMContentLoaded', function() {
    // Login/Registration Modal Elements
    const loginModal = document.getElementById('loginModal');
    const registerModal = document.getElementById('registerModal');
    const showLoginBtn = document.getElementById('showLoginBtn');
    const showLoginHeroBtn = document.getElementById('showLoginHeroBtn');
    const showRegisterBtn = document.getElementById('showRegisterBtn');
    const closeModalBtns = document.querySelectorAll('.close-modal');
    const loginForm = document.getElementById('loginForm');
    const registerForm = document.getElementById('registerForm');
    const togglePassword = document.getElementById('togglePassword');
    const loginPassword = document.getElementById('loginPassword');
    const hamburger = document.querySelector('.hamburger');
    const navMenu = document.querySelector('.nav-menu');
    
    // Default credentials for admin and registrar
    const defaultCredentials = {
        'admin@lichgogo.edu': {password: 'Admin123', role: 'admin', name: 'System Administrator'},
        'registrar@lichgogo.edu': {password: 'Registrar123', role: 'registrar', name: 'Registrar Office'},
         'depthead@lichgogo.edu': {password: '112233', role: 'depthead', name: 'department head office'}
    };
    
    // Show Login Modal
    if (showLoginBtn) {
        showLoginBtn.addEventListener('click', () => {
            loginModal.style.display = 'flex';
            registerModal.style.display = 'none';
        });
    }
    
    if (showLoginHeroBtn) {
        showLoginHeroBtn.addEventListener('click', () => {
            loginModal.style.display = 'flex';
            registerModal.style.display = 'none';
        });
    }
    
    // Show Register Modal
    if (showRegisterBtn) {
        showRegisterBtn.addEventListener('click', () => {
            registerModal.style.display = 'flex';
            loginModal.style.display = 'none';
        });
    }
    
    // Close Modals
    closeModalBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            loginModal.style.display = 'none';
            registerModal.style.display = 'none';
        });
    });
    
    // Close modal when clicking outside
    window.addEventListener('click', (e) => {
        if (e.target === loginModal) {
            loginModal.style.display = 'none';
        }
        if (e.target === registerModal) {
            registerModal.style.display = 'none';
        }
    });
    
    // Toggle Password Visibility
    if (togglePassword && loginPassword) {
        togglePassword.addEventListener('click', () => {
            const type = loginPassword.getAttribute('type') === 'password' ? 'text' : 'password';
            loginPassword.setAttribute('type', type);
            togglePassword.classList.toggle('fa-eye');
            togglePassword.classList.toggle('fa-eye-slash');
        });
    }
    
    // Handle Login Form Submission
    if (loginForm) {
        loginForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const role = document.getElementById('loginRole').value;
            const email = document.getElementById('loginEmail').value;
            const password = document.getElementById('loginPassword').value;
            
            // Check if role is selected
            if (!role) {
                alert('Please select your role');
                return;
            }
            
            // Check for default credentials first
            if (defaultCredentials[email] && defaultCredentials[email].password === password) {
                const userRole = defaultCredentials[email].role;
                const userName = defaultCredentials[email].name;
                
                // Check if role matches
                if (userRole === role) {
                    loginUser(userRole, userName, email);
                    return;
                }
            }
            
            // Check localStorage for registered users
            const users = JSON.parse(localStorage.getItem('users')) || [];
            const user = users.find(u => u.email === email && u.password === password && u.role === role);
            
            if (user) {
                loginUser(user.role, user.name, user.email);
            } else {
                alert('Invalid credentials. Please try again.');
            }
        });
    }
    
    // Handle Registration Form Submission (Students only)
    if (registerForm) {
        registerForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const name = document.getElementById('fullName').value;
            const email = document.getElementById('email').value;
            const phone = document.getElementById('phone').value;
            const dob = document.getElementById('dob').value;
            const gender = document.getElementById('gender').value;
            const address = document.getElementById('address').value;
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('confirmPassword').value;
            
            // Validate password match
            if (password !== confirmPassword) {
                alert('Passwords do not match');
                return;
            }
            
            // Check if user already exists
            const users = JSON.parse(localStorage.getItem('users')) || [];
            const userExists = users.find(u => u.email === email);
            
            if (userExists) {
                alert('An account with this email already exists');
                return;
            }
            
            // Create new student user
            const newUser = {
                id: Date.now(),
                name: name,
                email: email,
                phone: phone,
                dob: dob,
                gender: gender,
                address: address,
                password: password,
                role: 'student',
                registeredAt: new Date().toISOString(),
                status: 'active'
            };
            
            // Save to localStorage
            users.push(newUser);
            localStorage.setItem('users', JSON.stringify(users));
            
            // Save current user session
            localStorage.setItem('currentUser', JSON.stringify(newUser));
            
            alert('Registration successful! Redirecting to student dashboard...');
            window.location.href = 'student-dashboard.html';
        });
    }
    
    // Login User Function
    function loginUser(role, name, email) {
        // Create user session object
        const userSession = {
            role: role,
            name: name,
            email: email,
            loginTime: new Date().toISOString()
        };
        
        // Save to localStorage
        localStorage.setItem('currentUser', JSON.stringify(userSession));
        
        // Redirect based on role
        let redirectPage = '';
        switch(role) {
            case 'admin':
                redirectPage = 'admin-dashboard.html';
                break;
            case 'instructor':
                redirectPage = 'instructor-dashboard.html';
                break;
            case 'student':
                redirectPage = 'student-dashboard.html';
                break;
            case 'registrar':
                redirectPage = 'registrar-dashboard.html';
                break;
            case 'depthead':
                redirectPage = 'depthead-dashboard.html';
                break;
            default:
                redirectPage = 'index.html';
        }
        
        // Show success message and redirect
        alert(`Welcome ${name}! Redirecting to ${role} dashboard...`);
        window.location.href = redirectPage;
    }
    
    // Check if user is already logged in (for dashboard pages)
    function checkLogin() {
        const currentUser = JSON.parse(localStorage.getItem('currentUser'));
        const dashboardPages = [
            'admin-dashboard.html',
            'instructor-dashboard.html', 
            'student-dashboard.html',
            'registrar-dashboard.html',
            'depthead-dashboard.html'
        ];
        
        const currentPage = window.location.pathname.split('/').pop();
        
        if (dashboardPages.includes(currentPage) && !currentUser) {
            window.location.href = 'index.html';
        }
        
        // Update user info in dashboard
        if (currentUser && dashboardPages.includes(currentPage)) {
            updateDashboardUserInfo(currentUser);
        }
    }
    
    // Update user information in dashboard
    function updateDashboardUserInfo(user) {
        const userNameElement = document.getElementById('userName');
        const userRoleElement = document.getElementById('userRole');
        const userAvatarElement = document.getElementById('userAvatar');
        
        if (userNameElement) userNameElement.textContent = user.name;
        if (userRoleElement) userRoleElement.textContent = user.role.charAt(0).toUpperCase() + user.role.slice(1);
        if (userAvatarElement) userAvatarElement.textContent = user.name.charAt(0).toUpperCase();
    }
    
    // Logout Function
    function logoutUser() {
        localStorage.removeItem('currentUser');
        window.location.href = 'index.html';
    }
    
    // Hamburger Menu Toggle
    if (hamburger) {
        hamburger.addEventListener('click', () => {
            hamburger.classList.toggle('active');
            navMenu.classList.toggle('active');
        });
    }
    
    // Close menu when clicking on a link
    document.querySelectorAll('.nav-menu a').forEach(link => {
        link.addEventListener('click', () => {
            hamburger.classList.remove('active');
            navMenu.classList.remove('active');
        });
    });
    
    // Initialize dashboard if on dashboard page
    if (window.location.pathname.includes('dashboard')) {
        checkLogin();
        
        // Add logout functionality
        const logoutBtn = document.getElementById('logoutBtn');
        if (logoutBtn) {
            logoutBtn.addEventListener('click', logoutUser);
        }
        
        // Initialize dashboard components
        initializeDashboard();
    }
    
    // Initialize Dashboard Components
    function initializeDashboard() {
        // Set active menu item
        const currentPage = window.location.pathname.split('/').pop();
        const menuItems = document.querySelectorAll('.sidebar-menu a');
        
        menuItems.forEach(item => {
            const href = item.getAttribute('href');
            if (href === currentPage || (href === '#' && currentPage.includes('dashboard'))) {
                item.classList.add('active');
            }
        });
        
        // Load dashboard data based on user role
        const currentUser = JSON.parse(localStorage.getItem('currentUser'));
        if (currentUser) {
            loadDashboardData(currentUser.role);
        }
    }
    
    // Load dashboard data based on role
    function loadDashboardData(role) {
        // Load sample data for demonstration
        switch(role) {
            case 'admin':
                loadAdminData();
                break;
            case 'instructor':
                loadInstructorData();
                break;
            case 'student':
                loadStudentData();
                break;
            case 'registrar':
                loadRegistrarData();
                break;
            case 'depthead':
                loadDeptHeadData();
                break;
        }
    }
    
    // Sample data loading functions
    function loadAdminData() {
        // Update stats
        updateStats({
            students: 1250,
            instructors: 45,
            courses: 78,
            payments: 895
        });
    }
    
    function loadInstructorData() {
        updateStats({
            students: 85,
            courses: 4,
            assessments: 12,
            announcements: 7
        });
    }
    
    function loadStudentData() {
        updateStats({
            enrolled: 6,
            completed: 2,
            pending: 3,
            grades: 'B+'
        });
    }
    
    function updateStats(stats) {
        // This would be implemented to update dashboard stats
        console.log('Updating stats:', stats);
    }
    
    // Assessment submission functionality
    const submitAssessmentBtn = document.getElementById('submitAssessmentBtn');
    if (submitAssessmentBtn) {
        submitAssessmentBtn.addEventListener('click', function() {
            const deadline = new Date('2023-12-31T23:59:59');
            const now = new Date();
            
            if (now > deadline) {
                alert('Submission rejected: The submission deadline has passed.');
                document.getElementById('submissionStatus').textContent = 'Submission Rejected';
                document.getElementById('submissionStatus').className = 'status rejected';
            } else {
                alert('Assessment submitted successfully!');
                document.getElementById('submissionStatus').textContent = 'Submission Successful';
                document.getElementById('submissionStatus').className = 'status success';
            }
        });
    }
    
    // Initialize file upload functionality
    const fileUploadArea = document.querySelector('.file-upload');
    if (fileUploadArea) {
        fileUploadArea.addEventListener('click', () => {
            document.getElementById('fileInput').click();
        });
        
        const fileInput = document.getElementById('fileInput');
        if (fileInput) {
            fileInput.addEventListener('change', function(e) {
                const fileName = e.target.files[0]?.name || 'No file chosen';
                document.getElementById('fileName').textContent = `Selected: ${fileName}`;
            });
        }
    }
});

// Sample data for demonstration
function initializeSampleData() {
    if (!localStorage.getItem('sampleDataInitialized')) {
        // Sample users
        const sampleUsers = [
            {
                id: 1,
                name: 'John Doe',
                email: 'john@student.edu',
                password: 'student123',
                role: 'student',
                department: 'Computer Science',
                status: 'active'
            },
            {
                id: 2,
                name: 'Dr. Jane Smith',
                email: 'jane@instructor.edu',
                password: 'instructor123',
                role: 'instructor',
                department: 'Computer Science',
                status: 'active'
            },
            {
                id: 3,
                name: 'Prof. Michael Brown',
                email: 'michael@depthead.edu',
                password: 'depthead123',
                role: 'depthead',
                department: 'Computer Science',
                status: 'active'
            }
        ];
        
        // Sample courses
        const sampleCourses = [
            {
                id: 1,
                code: 'CS101',
                name: 'Introduction to Programming',
                instructor: 'Dr. Jane Smith',
                department: 'Computer Science',
                credits: 3,
                students: 45
            },
            {
                id: 2,
                code: 'CS201',
                name: 'Data Structures',
                instructor: 'Dr. Robert Johnson',
                department: 'Computer Science',
                credits: 4,
                students: 38
            }
        ];
        
        // Sample assessments
        const sampleAssessments = [
            {
                id: 1,
                course: 'CS101',
                title: 'Assignment 1: Variables and Loops',
                type: 'assignment',
                deadline: '2023-12-15T23:59:59',
                status: 'pending'
            },
            {
                id: 2,
                course: 'CS201',
                title: 'Quiz 2: Linked Lists',
                type: 'quiz',
                deadline: '2023-12-10T23:59:59',
                status: 'submitted'
            }
        ];
        
        localStorage.setItem('users', JSON.stringify(sampleUsers));
        localStorage.setItem('courses', JSON.stringify(sampleCourses));
        localStorage.setItem('assessments', JSON.stringify(sampleAssessments));
        localStorage.setItem('sampleDataInitialized', 'true');
    }
}

// Initialize sample data on page load
initializeSampleData();