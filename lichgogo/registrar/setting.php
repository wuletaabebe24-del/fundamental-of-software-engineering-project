<?php 
require '../connection1.php';?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings - Registrar Dashboard - Lich Gogo Excellence</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="setting.css">
</head>
<body>
    <div class="dashboard">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <h3>Registrar Dashboard</h3>
                <p>Lich Gogo Excellence</p>
            </div>
            <ul class="sidebar-menu">
                <li><a href="registrar-dashboard.php"><i class="fas fa-tachometer-alt"></i><span>Dashboard</span></a></li>
                <li><a href="Manage_Enrollment.php"><i class="fas fa-user-plus"></i><span>Manage Enrollment</span></a></li>
                <li><a href="#"><i class="fas fa-file-invoice"></i><span>Generate Slips</span></a></li>
                <li><a href="manage_grade.php"><i class="fas fa-graduation-cap"></i><span>Manage Grades</span></a></li>
                <li><a href="generate_certificate.php"><i class="fas fa-certificate"></i><span>Generate Certificates</span></a></li>
                <li><a href="Setting.php" class="active"><i class="fas fa-cog"></i><span>Settings</span></a></li>
                <li><a href="../index.php" id="logoutBtn"><i class="fas fa-sign-out-alt"></i><span>Logout</span></a></li>
            </ul>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <header class="header">
                <div class="header-greeting">
                    <h1>System Settings</h1>
                    <p class="welcome-text">Manage your account and system preferences</p>
                </div>
                <div class="user-info">
                    <div class="user-avatar" id="userAvatar">R</div>
                    <div class="user-details">
                        <h4 id="userRole">Registrar</h4>
                        <p id="userEmail">registrar@lichgogo.edu</p>
                    </div>
                </div>
            </header>

            <div class="settings-container">
                <!-- Profile Settings -->
                <div class="settings-card">
                    <div class="settings-header">
                        <i class="fas fa-user-cog"></i>
                        <div>
                            <h2>Profile Settings</h2>
                            <p>Update your personal information</p>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="username">Username</label>
                        <div class="input-with-icon">
                            <i class="fas fa-user"></i>
                            <input type="text" id="username" class="form-control" value="registrar_admin" placeholder="Enter username">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <div class="input-with-icon">
                            <i class="fas fa-envelope"></i>
                            <input type="email" id="email" class="form-control" value="registrar@lichgogo.edu" placeholder="Enter email">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="fullName">Full Name</label>
                        <div class="input-with-icon">
                            <i class="fas fa-id-card"></i>
                            <input type="text" id="fullName" class="form-control" value="Registrar Office" placeholder="Enter full name">
                        </div>
                    </div>

                    <div class="button-group">
                        <button class="btn btn-primary" id="updateProfileBtn">
                            <i class="fas fa-save"></i> Update Profile
                        </button>
                        <button class="btn btn-secondary" id="resetProfileBtn">
                            <i class="fas fa-redo"></i> Reset
                        </button>
                    </div>
                </div>

                <!-- Password Change -->
                <div class="settings-card">
                    <div class="settings-header">
                        <i class="fas fa-lock"></i>
                        <div>
                            <h2>Password Security</h2>
                            <p>Change your password</p>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="currentPassword">Current Password</label>
                        <div class="input-with-icon">
                            <i class="fas fa-key"></i>
                            <input type="password" id="currentPassword" class="form-control" placeholder="Enter current password">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="newPassword">New Password</label>
                        <div class="input-with-icon">
                            <i class="fas fa-lock"></i>
                            <input type="password" id="newPassword" class="form-control" placeholder="Enter new password">
                        </div>
                        <div class="password-strength">
                            <div class="strength-meter" id="passwordStrength"></div>
                        </div>
                        <p class="password-hint">Use 8+ characters with letters, numbers, and symbols</p>
                    </div>

                    <div class="form-group">
                        <label for="confirmPassword">Confirm Password</label>
                        <div class="input-with-icon">
                            <i class="fas fa-lock"></i>
                            <input type="password" id="confirmPassword" class="form-control" placeholder="Confirm new password">
                        </div>
                    </div>

                    <div class="button-group">
                        <button class="btn btn-success" id="changePasswordBtn">
                            <i class="fas fa-key"></i> Change Password
                        </button>
                    </div>
                </div>

                <!-- Add New Registrar -->
                <div class="settings-card">
                    <div class="settings-header">
                        <i class="fas fa-user-plus"></i>
                        <div>
                            <h2>Add New Registrar</h2>
                            <p>Create new registrar accounts</p>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="newRegistrarName">Full Name</label>
                        <input type="text" id="newRegistrarName" class="form-control" placeholder="Enter full name">
                    </div>

                    <div class="form-group">
                        <label for="newRegistrarEmail">Email Address</label>
                        <input type="email" id="newRegistrarEmail" class="form-control" placeholder="Enter email address">
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="newRegistrarUsername">Username</label>
                            <input type="text" id="newRegistrarUsername" class="form-control" placeholder="Choose username">
                        </div>
                        <div class="form-group">
                            <label for="newRegistrarRole">Role</label>
                            <select id="newRegistrarRole" class="form-control">
                                <option value="registrar">Registrar</option>
                                <option value="assistant_registrar">Assistant Registrar</option>
                                <option value="data_clerk">Data Clerk</option>
                            </select>
                        </div>
                    </div>

                    <div class="button-group">
                        <button class="btn btn-primary btn-block" id="addRegistrarBtn">
                            <i class="fas fa-plus-circle"></i> Add Registrar
                        </button>
                    </div>

                    <h3 style="margin-top: 2rem;">Existing Registrars</h3>
                    <div class="registrar-list">
                        <div class="registrar-item">
                            <div class="registrar-info">
                                <div class="registrar-avatar">RA</div>
                                <div class="registrar-details">
                                    <h4>Registrar Admin</h4>
                                    <p>registrar@lichgogo.edu</p>
                                </div>
                            </div>
                            <span class="registrar-status status-active">Active</span>
                        </div>
                        <div class="registrar-item">
                            <div class="registrar-info">
                                <div class="registrar-avatar">JR</div>
                                <div class="registrar-details">
                                    <h4>rr Registrar</h4>
                                    <p>rrrr.registrar@lichgogo.edu</p>
                                </div>
                            </div>
                            <span class="registrar-status status-active">Active</span>
                        </div>
                        <div class="registrar-item">
                            <div class="registrar-info">
                                <div class="registrar-avatar">MS</div>
                                <div class="registrar-details">
                                    <h4>Michael Smith</h4>
                                    <p>michael.s@lichgogo.edu</p>
                                </div>
                            </div>
                            <span class="registrar-status status-inactive">Inactive</span>
                        </div>
                    </div>
                </div>

                <!-- Dashboard Appearance -->
                <div class="settings-card">
                    <form action="setting.php" method="POST">
                    <div class="settings-header">
                        <i class="fas fa-palette"></i>
                        <div>
                            <h2>Dashboard Appearance</h2>
                            <p>Customize the look and feel</p>
                        </div>
                    </div>

                    <h3>Theme</h3>
                    <div class="theme-options">
                        <label class="theme-option theme-light">
                            <input type="radio" name="theme" value="light" checked>
                            <div class="theme-preview">
                                <div class="theme-color"></div>
                                <div class="theme-name">Light</div>
                            </div>
                        </label>
                        <label class="theme-option theme-dark">
                            <input type="radio" name="theme" value="dark">
                            <div class="theme-preview">
                                <div class="theme-color"></div>
                                <div class="theme-name">Dark</div>
                            </div>
                        </label>
                        <label class="theme-option theme-blue">
                            <input type="radio" name="theme" value="blue">
                            <div class="theme-preview">
                                <div class="theme-color"></div>
                                <div class="theme-name">Blue</div>
                            </div>
                        </label>
                        <label class="theme-option theme-green">
                            <input type="radio" name="theme" value="green">
                            <div class="theme-preview">
                                <div class="theme-color"></div>
                                <div class="theme-name">Green</div>
                            </div>
                        </label>
                    </div>

                    <h3 style="margin-top: 1.5rem;">Sidebar Style</h3>
                    <div class="form-group">
                        <select id="sidebarStyle" class="form-control">
                            <option value="expanded">Expanded</option>
                            <option value="collapsed">Collapsed</option>
                            <option value="compact">Compact</option>
                        </select>
                    </div>

                    <h3 style="margin-top: 1.5rem;">Card Style</h3>
                    <div class="form-group">
                        <select id="cardStyle" class="form-control">
                            <option value="rounded">Rounded</option>
                            <option value="sharp">Sharp Corners</option>
                            <option value="shadow">With Shadow</option>
                        </select>
                    </div>

                    <div class="button-group" style="margin-top: 1.5rem;">
                        <button name="applay" class="btn btn-primary" id="applyAppearanceBtn">
                            <i class="fas fa-check"></i> Apply Changes
                        </button>
                        <button class="btn btn-secondary" id="resetAppearanceBtn">
                            <i class="fas fa-times"></i> Reset to Default
                        </button>
                    </div>
                </form>
                </div>
                <?php 
                if (isset($_POST['applay'])) {
                   $theme=$_POST['theme']; 
                }
                 ?>

                <!-- Language Settings -->
                <div class="settings-card">
                    <div class="settings-header">
                        <i class="fas fa-globe"></i>
                        <div>
                            <h2>Language & Region</h2>
                            <p>Set your preferred language</p>
                        </div>
                    </div>

                    <h3>Select Language</h3>
                    <div class="language-options">
                        <label class="language-option">
                            <input type="radio" name="language" value="en" checked>
                            <div class="language-preview">
                                <div class="language-flag">🇺🇸</div>
                                <div class="language-name">English</div>
                            </div>
                        </label>
                        <label class="language-option">
                            <input type="radio" name="language" value="am">
                            <div class="language-preview">
                                <div class="language-flag">🇪🇹</div>
                                <div class="language-name">አማርኛ</div>
                            </div>
                        </label>
                        <label class="language-option">
                            <input type="radio" name="language" value="fr">
                            <div class="language-preview">
                                <div class="language-flag">🇫🇷</div>
                                <div class="language-name">Français</div>
                            </div>
                        </label>
                        <label class="language-option">
                            <input type="radio" name="language" value="es">
                            <div class="language-preview">
                                <div class="language-flag">🇪🇸</div>
                                <div class="language-name">Español</div>
                            </div>
                        </label>
                    </div>

                    <h3 style="margin-top: 1.5rem;">Time Zone</h3>
                    <div class="form-group">
                        <select id="timezone" class="form-control">
                            <option value="Africa/Addis_Ababa" selected>Addis Ababa (GMT+3)</option>
                            <option value="UTC">UTC (GMT+0)</option>
                            <option value="America/New_York">New York (GMT-5)</option>
                            <option value="Europe/London">London (GMT+0)</option>
                            <option value="Asia/Tokyo">Tokyo (GMT+9)</option>
                        </select>
                    </div>

                    <h3 style="margin-top: 1.5rem;">Date Format</h3>
                    <div class="form-group">
                        <select id="dateFormat" class="form-control">
                            <option value="YYYY-MM-DD">2024-12-21</option>
                            <option value="DD/MM/YYYY">21/12/2024</option>
                            <option value="MM/DD/YYYY">12/21/2024</option>
                            <option value="DD MMM YYYY">21 Dec 2024</option>
                        </select>
                    </div>

                    <div class="button-group" style="margin-top: 1.5rem;">
                        <button class="btn btn-primary" id="saveLanguageBtn">
                            <i class="fas fa-save"></i> Save Preferences
                        </button>
                    </div>
                </div>

                <!-- System Preferences -->
                <div class="settings-card">
                    <div class="settings-header">
                        <i class="fas fa-sliders-h"></i>
                        <div>
                            <h2>System Preferences</h2>
                            <p>Advanced system settings</p>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="checkbox-label" style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer;">
                            <input type="checkbox" id="notifications" checked style="width: auto;">
                            <span>Enable email notifications</span>
                        </label>
                    </div>

                    <div class="form-group">
                        <label class="checkbox-label" style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer;">
                            <input type="checkbox" id="autoSave" checked style="width: auto;">
                            <span>Auto-save form data</span>
                        </label>
                    </div>

                    <div class="form-group">
                        <label class="checkbox-label" style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer;">
                            <input type="checkbox" id="twoFactorAuth" style="width: auto;">
                            <span>Enable two-factor authentication</span>
                        </label>
                    </div>

                    <div class="form-group">
                        <label for="sessionTimeout">Session Timeout (minutes)</label>
                        <select id="sessionTimeout" class="form-control">
                            <option value="15">15 minutes</option>
                            <option value="30" selected>30 minutes</option>
                            <option value="60">1 hour</option>
                            <option value="120">2 hours</option>
                            <option value="0">Never timeout</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="recordsPerPage">Records per page</label>
                        <select id="recordsPerPage" class="form-control">
                            <option value="10">10 records</option>
                            <option value="25" selected>25 records</option>
                            <option value="50">50 records</option>
                            <option value="100">100 records</option>
                        </select>
                    </div>

                    <div class="button-group" style="margin-top: 1.5rem;">
                        <button class="btn btn-success" id="savePreferencesBtn">
                            <i class="fas fa-check-double"></i> Save All Preferences
                        </button>
                        <button class="btn btn-danger btn-small" id="exportSettingsBtn">
                            <i class="fas fa-file-export"></i> Export Settings
                        </button>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <footer>
        <p>Registrar Dashboard &copy; 2025 Lich Gogo Excellence</p>
        <p>Settings Panel | Last updated: <?php echo date('F j, Y'); ?></p>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Update greeting based on time of day
            const hour = new Date().getHours();
            const greeting = document.querySelector('.header-greeting h1');
            if (hour < 12) {
                greeting.textContent = 'Good Morning, Settings';
            } else if (hour < 17) {
                greeting.textContent = 'Good Afternoon, Settings';
            } else {
                greeting.textContent = 'Good Evening, Settings';
            }

            // Password strength indicator
            const newPasswordInput = document.getElementById('newPassword');
            const passwordStrength = document.getElementById('passwordStrength');
            
            newPasswordInput.addEventListener('input', function() {
                const password = this.value;
                let strength = 0;
                
                if (password.length >= 8) strength++;
                if (/[A-Z]/.test(password)) strength++;
                if (/[0-9]/.test(password)) strength++;
                if (/[^A-Za-z0-9]/.test(password)) strength++;
                
                // Reset classes
                passwordStrength.className = 'strength-meter';
                
                // Apply strength class
                if (password.length === 0) {
                    passwordStrength.style.width = '0';
                } else if (strength === 1) {
                    passwordStrength.classList.add('strength-weak');
                } else if (strength === 2) {
                    passwordStrength.classList.add('strength-medium');
                } else if (strength === 3) {
                    passwordStrength.classList.add('strength-strong');
                } else if (strength >= 4) {
                    passwordStrength.classList.add('strength-very-strong');
                }
            });

            // Update profile button
            document.getElementById('updateProfileBtn').addEventListener('click', function() {
                const username = document.getElementById('username').value;
                const email = document.getElementById('email').value;
                const fullName = document.getElementById('fullName').value;
                
                if (username && email && fullName) {
                    showNotification('Profile updated successfully!', 'success');
                    // In real application, send data to server here
                } else {
                    showNotification('Please fill all required fields', 'error');
                }
            });

            // Reset profile button
            document.getElementById('resetProfileBtn').addEventListener('click', function() {
                document.getElementById('username').value = 'registrar_admin';
                document.getElementById('email').value = 'registrar@lichgogo.edu';
                document.getElementById('fullName').value = 'Registrar Office';
                showNotification('Profile form reset', 'info');
            });

            // Change password button
            document.getElementById('changePasswordBtn').addEventListener('click', function() {
                const currentPass = document.getElementById('currentPassword').value;
                const newPass = document.getElementById('newPassword').value;
                const confirmPass = document.getElementById('confirmPassword').value;
                
                if (!currentPass || !newPass || !confirmPass) {
                    showNotification('Please fill all password fields', 'error');
                    return;
                }
                
                if (newPass !== confirmPass) {
                    showNotification('New passwords do not match', 'error');
                    return;
                }
                
                if (newPass.length < 8) {
                    showNotification('Password must be at least 8 characters', 'error');
                    return;
                }
                
                // In real application, verify current password with server
                showNotification('Password changed successfully!', 'success');
                
                // Clear password fields
                document.getElementById('currentPassword').value = '';
                document.getElementById('newPassword').value = '';
                document.getElementById('confirmPassword').value = '';
                passwordStrength.style.width = '0';
            });

            // Add new registrar button
            document.getElementById('addRegistrarBtn').addEventListener('click', function() {
                const name = document.getElementById('newRegistrarName').value;
                const email = document.getElementById('newRegistrarEmail').value;
                const username = document.getElementById('newRegistrarUsername').value;
                const role = document.getElementById('newRegistrarRole').value;
                
                if (!name || !email || !username) {
                    showNotification('Please fill all required fields', 'error');
                    return;
                }
                
                // In real application, send data to server
                showNotification(`New ${role} account created for ${name}`, 'success');
                
                // Clear form
                document.getElementById('newRegistrarName').value = '';
                document.getElementById('newRegistrarEmail').value = '';
                document.getElementById('newRegistrarUsername').value = '';
            });

            // Apply appearance button
            document.getElementById('applyAppearanceBtn').addEventListener('click', function() {
                const theme = document.querySelector('input[name="theme"]:checked').value;
                const sidebarStyle = document.getElementById('sidebarStyle').value;
                const cardStyle = document.getElementById('cardStyle').value;
                
                // In real application, save these preferences
                localStorage.setItem('dashboardTheme', theme);
                localStorage.setItem('sidebarStyle', sidebarStyle);
                localStorage.setItem('cardStyle', cardStyle);
                
                showNotification('Appearance settings applied!', 'success');
            });

            // Reset appearance button
            document.getElementById('resetAppearanceBtn').addEventListener('click', function() {
                document.querySelector('input[name="theme"][value="light"]').checked = true;
                document.getElementById('sidebarStyle').value = 'expanded';
                document.getElementById('cardStyle').value = 'rounded';
                showNotification('Appearance reset to defaults', 'info');
            });

            // Save language preferences
            document.getElementById('saveLanguageBtn').addEventListener('click', function() {
                const language = document.querySelector('input[name="language"]:checked').value;
                const timezone = document.getElementById('timezone').value;
                const dateFormat = document.getElementById('dateFormat').value;
                
                // In real application, save these preferences
                localStorage.setItem('language', language);
                localStorage.setItem('timezone', timezone);
                localStorage.setItem('dateFormat', dateFormat);
                
                showNotification('Language preferences saved!', 'success');
            });

            // Save all preferences
            document.getElementById('savePreferencesBtn').addEventListener('click', function() {
                const notifications = document.getElementById('notifications').checked;
                const autoSave = document.getElementById('autoSave').checked;
                const twoFactorAuth = document.getElementById('twoFactorAuth').checked;
                const sessionTimeout = document.getElementById('sessionTimeout').value;
                const recordsPerPage = document.getElementById('recordsPerPage').value;
                
                // In real application, save all preferences
                localStorage.setItem('notifications', notifications);
                localStorage.setItem('autoSave', autoSave);
                localStorage.setItem('twoFactorAuth', twoFactorAuth);
                localStorage.setItem('sessionTimeout', sessionTimeout);
                localStorage.setItem('recordsPerPage', recordsPerPage);
                
                showNotification('All preferences saved successfully!', 'success');
            });

            // Export settings button
            document.getElementById('exportSettingsBtn').addEventListener('click', function() {
                const settings = {
                    profile: {
                        username: document.getElementById('username').value,
                        email: document.getElementById('email').value,
                        fullName: document.getElementById('fullName').value
                    },
                    appearance: {
                        theme: document.querySelector('input[name="theme"]:checked').value,
                        sidebarStyle: document.getElementById('sidebarStyle').value,
                        cardStyle: document.getElementById('cardStyle').value
                    },
                    language: {
                        language: document.querySelector('input[name="language"]:checked').value,
                        timezone: document.getElementById('timezone').value,
                        dateFormat: document.getElementById('dateFormat').value
                    }
                };
                
                // Create and download JSON file
                const dataStr = JSON.stringify(settings, null, 2);
                const dataUri = 'data:application/json;charset=utf-8,'+ encodeURIComponent(dataStr);
                const exportFileDefaultName = 'registrar_settings.json';
                
                const linkElement = document.createElement('a');
                linkElement.setAttribute('href', dataUri);
                linkElement.setAttribute('download', exportFileDefaultName);
                linkElement.click();
                
                showNotification('Settings exported successfully!', 'success');
            });

            // Logout confirmation
            document.getElementById('logoutBtn').addEventListener('click', function(e) {
                if (!confirm('Are you sure you want to logout?')) {
                    e.preventDefault();
                }
            });

            // Notification function
            function showNotification(message, type) {
                // Create notification element
                const notification = document.createElement('div');
                notification.className = `notification notification-${type}`;
                notification.innerHTML = `
                    <i class="fas fa-${type === 'success' ? 'check-circle' : type === 'error' ? 'exclamation-circle' : 'info-circle'}"></i>
                    <span>${message}</span>
                `;
                
                // Add styles for notification
                const style = document.createElement('style');
                style.textContent = `
                    .notification {
                        position: fixed;
                        top: 20px;
                        right: 20px;
                        padding: 1rem 1.5rem;
                        border-radius: 8px;
                        display: flex;
                        align-items: center;
                        gap: 0.75rem;
                        color: white;
                        font-weight: 500;
                        z-index: 9999;
                        animation: slideIn 0.3s ease;
                        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
                    }
                    .notification-success { background: linear-gradient(135deg, #27ae60, #219653); }
                    .notification-error { background: linear-gradient(135deg, #e74c3c, #c0392b); }
                    .notification-info { background: linear-gradient(135deg, #3498db, #2980b9); }
                    @keyframes slideIn {
                        from { transform: translateX(100%); opacity: 0; }
                        to { transform: translateX(0); opacity: 1; }
                    }
                `;
                document.head.appendChild(style);
                
                // Add to page
                document.body.appendChild(notification);
                
                // Remove after 3 seconds
                setTimeout(() => {
                    notification.style.animation = 'slideIn 0.3s ease reverse';
                    setTimeout(() => notification.remove(), 300);
                }, 3000);
            }

            // Load saved preferences
            function loadSavedPreferences() {
                // Load theme
                const savedTheme = localStorage.getItem('dashboardTheme');
                if (savedTheme) {
                    document.querySelector(`input[name="theme"][value="${savedTheme}"]`).checked = true;
                }
                
                // Load language
                const savedLanguage = localStorage.getItem('language');
                if (savedLanguage) {
                    document.querySelector(`input[name="language"][value="${savedLanguage}"]`).checked = true;
                }
                
                // Load other preferences
                const sidebarStyle = localStorage.getItem('sidebarStyle');
                if (sidebarStyle) document.getElementById('sidebarStyle').value = sidebarStyle;
                
                const timezone = localStorage.getItem('timezone');
                if (timezone) document.getElementById('timezone').value = timezone;
                
                // ... load other preferences as needed
            }
            
            // Load preferences on page load
            loadSavedPreferences();
        });
    </script>
</body>
</html>