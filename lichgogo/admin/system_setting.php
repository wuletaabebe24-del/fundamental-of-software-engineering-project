<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Website System Settings</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
        }
        
        body {
            font-family: Arial, sans-serif;
            background-color: #f5f7fa;
            color: #333;
        }
        
        .sidebar {
            width: 250px;
            background-color: #2c3e50;
            position: fixed;
            height: 100%;
        }
        
        .logo {
            padding: 20px;
            border-bottom: 1px solid #34495e;
            text-align: center;
        }
        
        .logo h2 {
            font-size: 24px;
            color: white;
        }
        
        .logo i {
            color: #3498db;
            margin-right: 10px;
        }
        
        .nav-links {
            list-style: none;
            padding: 20px 0;
        }
        
        .nav-links li {
            margin-bottom: 5px;
        }
        
        .nav-links a {
            color: #bdc3c7;
            text-decoration: none;
            padding: 15px 25px;
            display: block;
            border-left: 4px solid transparent;
        }
        
        .nav-links a:hover {
            background-color: #34495e;
            color: white;
        }
        
        .nav-links a.active {
            color: #3498db;
            border-left-color: #3498db;
            font-weight: bold;
        }
        
        .nav-links i {
            width: 20px;
            margin-right: 15px;
        }
        
        .main-content {
            margin-left: 250px;
            padding: 20px;
        }
        
        .header {
            padding: 15px 0;
            margin-bottom: 30px;
            border-bottom: 1px solid #ddd;
        }
        
        .header h1 {
            color: #2c3e50;
            font-size: 28px;
            margin-bottom: 10px;
        }
        
        .header h1 i {
            color: #3498db;
            margin-right: 10px;
        }
        
        .settings-tabs {
            margin-bottom: 20px;
        }
        
        .tab-buttons {
            display: flex;
            border-bottom: 1px solid #ddd;
            margin-bottom: 20px;
        }
        
        .tab-btn {
            padding: 10px 20px;
            background: none;
            border: none;
            cursor: pointer;
            font-weight: bold;
            color: #7f8c8d;
            border-bottom: 3px solid transparent;
        }
        
        .tab-btn.active {
            color: #3498db;
            border-bottom-color: #3498db;
        }
        
        .tab-content {
            display: none;
        }
        
        .tab-content.active {
            display: block;
        }
        
        .settings-section {
            background: white;
            padding: 25px;
            border: 1px solid #ddd;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        
        .settings-section h3 {
            color: #2c3e50;
            margin-bottom: 20px;
            font-size: 18px;
            padding-bottom: 10px;
            border-bottom: 2px solid #eee;
        }
        
        .settings-section h3 i {
            color: #3498db;
            margin-right: 10px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #2c3e50;
        }
        
        .form-control {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
        }
        
        .form-control:focus {
            border-color: #3498db;
            outline: none;
        }
        
        .checkbox-group {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
        }
        
        .checkbox-group input {
            margin-right: 10px;
        }
        
        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: bold;
            margin-right: 10px;
            margin-bottom: 10px;
        }
        
        .btn-primary {
            background-color: #3498db;
            color: white;
        }
        
        .btn-success {
            background-color: #2ecc71;
            color: white;
        }
        
        .btn-danger {
            background-color: #e74c3c;
            color: white;
        }
        
        .btn-warning {
            background-color: #f39c12;
            color: white;
        }
        
        .toggle-switch {
            position: relative;
            display: inline-block;
            width: 60px;
            height: 30px;
            margin-right: 10px;
        }
        
        .toggle-switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }
        
        .toggle-slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: #ccc;
            transition: .4s;
            border-radius: 34px;
        }
        
        .toggle-slider:before {
            position: absolute;
            content: "";
            height: 22px;
            width: 22px;
            left: 4px;
            bottom: 4px;
            background-color: white;
            transition: .4s;
            border-radius: 50%;
        }
        
        input:checked + .toggle-slider {
            background-color: #3498db;
        }
        
        input:checked + .toggle-slider:before {
            transform: translateX(30px);
        }
        
        .info-text {
            color: #7f8c8d;
            font-size: 13px;
            margin-top: 5px;
        }
        
        .color-picker {
            width: 50px;
            height: 40px;
            border: none;
            cursor: pointer;
            margin-right: 10px;
        }
        
        .preview-area {
            background: #f8f9fa;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 4px;
            margin-top: 10px;
        }
        
        .logo-preview {
            max-width: 200px;
            max-height: 100px;
            margin: 10px 0;
        }
        
        .upload-btn {
            background: #3498db;
            color: white;
            padding: 8px 15px;
            border-radius: 4px;
            cursor: pointer;
            display: inline-block;
        }
        
        .status-indicator {
            display: inline-block;
            width: 10px;
            height: 10px;
            border-radius: 50%;
            margin-right: 5px;
        }
        
        .status-online {
            background-color: #2ecc71;
        }
        
        .status-offline {
            background-color: #e74c3c;
        }
        
        .danger-zone {
            border: 2px solid #e74c3c;
            background-color: #fdf2f2;
        }
        
        .danger-zone h3 {
            color: #e74c3c;
        }
    </style>
</head>
<body>
    <nav class="sidebar">
        <div class="logo">
            <h2><i class="fas fa-cogs"></i> System Admin</h2>
        </div>
        <ul class="nav-links">
            <li><a href="admin-dashboard.php" class="active"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                <li><a href="manage_user.php"><i class="fas fa-users-cog"></i> Manage Users</a></li>
                <li><a href="manage_privilege_dashboard.php"><i class="fas fa-user-shield"></i> Manage Privileges</a></li>
                <li><a href="system_setting.php"><i class="fas fa-cogs"></i> System Settings</a></li>
                <li><a href="Verify_payment.php"><i class="fas fa-money-check-alt"></i> Verify Payments</a></li>
                <li><a href="account_management_dashboard.php"><i class="fas fa-user-circle"></i> Account Management</a></li>
                <li><a href="../index.php" id="logoutBtn"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </nav>

    <div class="main-content">
        <div class="header">
            <h1><i class="fas fa-wrench"></i> Website System Settings</h1>
            <p>Configure your website appearance and behavior</p>
        </div>

        <div class="settings-tabs">
            <div class="tab-buttons">
                <button class="tab-btn active" onclick="openTab('general')">
                    <i class="fas fa-cog"></i> General
                </button>
                <button class="tab-btn" onclick="openTab('appearance')">
                    <i class="fas fa-paint-brush"></i> Appearance
                </button>
                <button class="tab-btn" onclick="openTab('seo')">
                    <i class="fas fa-search"></i> SEO
                </button>
                <button class="tab-btn" onclick="openTab('social')">
                    <i class="fas fa-share-alt"></i> Social Media
                </button>
                <button class="tab-btn" onclick="openTab('maintenance')">
                    <i class="fas fa-tools"></i> Maintenance
                </button>
            </div>

            <!-- General Settings Tab -->
            <div id="general-tab" class="tab-content active">
                <div class="settings-section">
                    <h3><i class="fas fa-info-circle"></i> Basic Information</h3>
                    
                    <div class="form-group">
                        <label>Website Name</label>
                        <input type="text" class="form-control" id="websiteName" value="My Learning Portal">
                    </div>
                    
                    <div class="form-group">
                        <label>Website URL</label>
                        <input type="url" class="form-control" id="websiteUrl" value="https://learning-portal.com">
                    </div>
                    
                    <div class="form-group">
                        <label>Contact Email</label>
                        <input type="email" class="form-control" id="contactEmail" value="admin@learning-portal.com">
                    </div>
                    
                    <div class="form-group">
                        <label>Contact Phone</label>
                        <input type="text" class="form-control" id="contactPhone" value="+1 (555) 123-4567">
                    </div>
                    
                    <button class="btn btn-success" onclick="saveGeneralSettings()">
                        <i class="fas fa-save"></i> Save General Settings
                    </button>
                </div>

                <div class="settings-section">
                    <h3><i class="fas fa-images"></i> Logo & Favicon</h3>
                    
                    <div class="form-group">
                        <label>Website Logo</label>
                        <div class="preview-area">
                            <img src="logo-placeholder.png" alt="Logo Preview" class="logo-preview" id="logoPreview">
                            <br>
                            <label class="upload-btn">
                                <i class="fas fa-upload"></i> Upload New Logo
                                <input type="file" id="logoUpload" style="display: none;" onchange="previewLogo(this)">
                            </label>
                            <div class="info-text">Recommended: 300x100px PNG or JPG</div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label>Favicon</label>
                        <div class="preview-area">
                            <img src="favicon-placeholder.png" alt="Favicon" style="width: 32px; height: 32px;">
                            <br>
                            <label class="upload-btn">
                                <i class="fas fa-upload"></i> Upload Favicon
                                <input type="file" id="faviconUpload" style="display: none;">
                            </label>
                            <div class="info-text">Recommended: 32x32px ICO or PNG</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Appearance Tab -->
            <div id="appearance-tab" class="tab-content">
                <div class="settings-section">
                    <h3><i class="fas fa-palette"></i> Theme & Colors</h3>
                    
                    <div class="form-group">
                        <label>Primary Color</label>
                        <input type="color" class="color-picker" id="primaryColor" value="#3498db">
                        <span>#3498db</span>
                    </div>
                    
                    <div class="form-group">
                        <label>Secondary Color</label>
                        <input type="color" class="color-picker" id="secondaryColor" value="#2c3e50">
                        <span>#2c3e50</span>
                    </div>
                    
                    <div class="form-group">
                        <label>Theme</label>
                        <select class="form-control" id="themeSelect">
                            <option value="light">Light Theme</option>
                            <option value="dark">Dark Theme</option>
                            <option value="auto">Auto (System Default)</option>
                        </select>
                    </div>
                    
                    <button class="btn btn-success" onclick="saveAppearanceSettings()">
                        <i class="fas fa-save"></i> Save Appearance Settings
                    </button>
                </div>

                <div class="settings-section">
                    <h3><i class="fas fa-font"></i> Typography</h3>
                    
                    <div class="form-group">
                        <label>Base Font Family</label>
                        <select class="form-control" id="fontFamily">
                            <option value="Arial, sans-serif">Arial</option>
                            <option value="'Segoe UI', Tahoma" selected>Segoe UI</option>
                            <option value="'Roboto', sans-serif">Roboto</option>
                            <option value="'Open Sans', sans-serif">Open Sans</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label>Base Font Size</label>
                        <input type="range" min="12" max="20" value="16" class="form-control" id="fontSize">
                        <div class="info-text">Current: <span id="fontSizeValue">16px</span></div>
                    </div>
                </div>
            </div>

            <!-- SEO Tab -->
            <div id="seo-tab" class="tab-content">
                <div class="settings-section">
                    <h3><i class="fas fa-chart-line"></i> SEO Settings</h3>
                    
                    <div class="form-group">
                        <label>Meta Title</label>
                        <input type="text" class="form-control" id="metaTitle" 
                               value="Learning Management System - Online Education Platform">
                        <div class="info-text">Recommended: 50-60 characters</div>
                    </div>
                    
                    <div class="form-group">
                        <label>Meta Description</label>
                        <textarea class="form-control" id="metaDescription" rows="3">
A comprehensive learning management system for online education, courses, and skill development. Join thousands of students learning online.
                        </textarea>
                        <div class="info-text">Recommended: 150-160 characters</div>
                    </div>
                    
                    <div class="form-group">
                        <label>Meta Keywords</label>
                        <input type="text" class="form-control" id="metaKeywords" 
                               value="online learning, education, courses, LMS, e-learning">
                        <div class="info-text">Separate keywords with commas</div>
                    </div>
                    
                    <button class="btn btn-success" onclick="saveSeoSettings()">
                        <i class="fas fa-save"></i> Save SEO Settings
                    </button>
                </div>

                <div class="settings-section">
                    <h3><i class="fas fa-sitemap"></i> Sitemap & Robots</h3>
                    
                    <div class="checkbox-group">
                        <input type="checkbox" id="generateSitemap" checked>
                        <label>Generate XML Sitemap Automatically</label>
                    </div>
                    
                    <div class="checkbox-group">
                        <input type="checkbox" id="enableRobots" checked>
                        <label>Enable Robots.txt</label>
                    </div>
                    
                    <div class="form-group">
                        <label>Sitemap URL</label>
                        <input type="text" class="form-control" value="https://learning-portal.com/sitemap.xml" readonly>
                    </div>
                    
                    <button class="btn btn-primary" onclick="generateSitemap()">
                        <i class="fas fa-redo"></i> Regenerate Sitemap
                    </button>
                </div>
            </div>

            <!-- Social Media Tab -->
            <div id="social-tab" class="tab-content">
                <div class="settings-section">
                    <h3><i class="fas fa-hashtag"></i> Social Media Profiles</h3>
                    
                    <div class="form-group">
                        <label><i class="fab fa-facebook"></i> Facebook URL</label>
                        <input type="url" class="form-control" id="facebookUrl" 
                               placeholder="https://facebook.com/yourpage">
                    </div>
                    
                    <div class="form-group">
                        <label><i class="fab fa-twitter"></i> Twitter URL</label>
                        <input type="url" class="form-control" id="twitterUrl" 
                               placeholder="https://twitter.com/yourhandle">
                    </div>
                    
                    <div class="form-group">
                        <label><i class="fab fa-linkedin"></i> LinkedIn URL</label>
                        <input type="url" class="form-control" id="linkedinUrl" 
                               placeholder="https://linkedin.com/company/yourcompany">
                    </div>
                    
                    <div class="form-group">
                        <label><i class="fab fa-instagram"></i> Instagram URL</label>
                        <input type="url" class="form-control" id="instagramUrl" 
                               placeholder="https://instagram.com/yourprofile">
                    </div>
                    
                    <button class="btn btn-success" onclick="saveSocialSettings()">
                        <i class="fas fa-save"></i> Save Social Media Settings
                    </button>
                </div>

                <div class="settings-section">
                    <h3><i class="fas fa-share-alt"></i> Social Sharing</h3>
                    
                    <div class="checkbox-group">
                        <input type="checkbox" id="enableSharing" checked>
                        <label>Enable Social Sharing Buttons</label>
                    </div>
                    
                    <div class="checkbox-group">
                        <input type="checkbox" id="enableFacebook" checked>
                        <label>Enable Facebook Sharing</label>
                    </div>
                    
                    <div class="checkbox-group">
                        <input type="checkbox" id="enableTwitter" checked>
                        <label>Enable Twitter Sharing</label>
                    </div>
                    
                    <div class="checkbox-group">
                        <input type="checkbox" id="enableLinkedIn">
                        <label>Enable LinkedIn Sharing</label>
                    </div>
                </div>
            </div>

            <!-- Maintenance Tab -->
            <div id="maintenance-tab" class="tab-content">
                <div class="settings-section">
                    <h3><i class="fas fa-tools"></i> Maintenance Mode</h3>
                    
                    <div class="checkbox-group">
                        <label class="toggle-switch">
                            <input type="checkbox" id="maintenanceMode">
                            <span class="toggle-slider"></span>
                        </label>
                        <span>Enable Maintenance Mode</span>
                    </div>
                    
                    <div class="form-group">
                        <label>Maintenance Message</label>
                        <textarea class="form-control" id="maintenanceMessage" rows="4" 
                                  placeholder="We're currently performing maintenance. Please check back soon."></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label>Allowed IP Addresses</label>
                        <input type="text" class="form-control" id="allowedIPs" 
                               placeholder="192.168.1.1, 10.0.0.1">
                        <div class="info-text">Separate multiple IPs with commas</div>
                    </div>
                </div>

                <div class="settings-section danger-zone">
                    <h3><i class="fas fa-exclamation-triangle"></i> Cache & Optimization</h3>
                    
                    <button class="btn btn-warning" onclick="clearCache()">
                        <i class="fas fa-broom"></i> Clear Website Cache
                    </button>
                    
                    <button class="btn btn-primary" onclick="optimizeImages()">
                        <i class="fas fa-compress"></i> Optimize Images
                    </button>
                    
                    <button class="btn btn-danger" onclick="resetSettings()">
                        <i class="fas fa-redo"></i> Reset to Default Settings
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Tab switching
        function openTab(tabName) {
            // Hide all tabs
            document.querySelectorAll('.tab-content').forEach(tab => {
                tab.classList.remove('active');
            });
            
            // Remove active class from all buttons
            document.querySelectorAll('.tab-btn').forEach(btn => {
                btn.classList.remove('active');
            });
            
            // Show selected tab
            document.getElementById(tabName + '-tab').classList.add('active');
            
            // Activate clicked button
            event.target.classList.add('active');
        }
        
        // Font size slider
        document.getElementById('fontSize').addEventListener('input', function() {
            document.getElementById('fontSizeValue').textContent = this.value + 'px';
        });
        
        // Logo preview
        function previewLogo(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('logoPreview').src = e.target.result;
                }
                reader.readAsDataURL(input.files[0]);
            }
        }
        
        // Save functions
        function saveGeneralSettings() {
            const websiteName = document.getElementById('websiteName').value;
            alert('General settings saved successfully!\nWebsite Name: ' + websiteName);
        }
        
        function saveAppearanceSettings() {
            const primaryColor = document.getElementById('primaryColor').value;
            alert('Appearance settings saved!\nPrimary Color: ' + primaryColor);
        }
        
        function saveSeoSettings() {
            const metaTitle = document.getElementById('metaTitle').value;
            alert('SEO settings saved!\nMeta Title: ' + metaTitle);
        }
        
        function saveSocialSettings() {
            alert('Social media settings saved successfully!');
        }
        
        // Action functions
        function generateSitemap() {
            alert('Sitemap generation started...');
        }
        
        function clearCache() {
            if (confirm('Clear all website cache?')) {
                alert('Website cache cleared successfully!');
            }
        }
        
        function optimizeImages() {
            alert('Image optimization process started...');
        }
        
        function resetSettings() {
            if (confirm('⚠️ Reset all website settings to default?\nThis cannot be undone!')) {
                alert('All settings have been reset to default values.');
            }
        }
    </script>
</body>
</html>