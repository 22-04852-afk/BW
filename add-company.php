<?php
session_start();
if (empty($_SESSION['user_id'])) {
    header('Location: login.php', true, 302);
    exit;
}

require_once 'db_config.php';
require_once 'api/permission-helper.php';
require_once 'dataset-indicator.php';

$owner_user_id = intval($_SESSION['user_id']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <script>(function(){if(localStorage.getItem('theme')!=='dark'){document.documentElement.classList.add('light-mode');document.addEventListener('DOMContentLoaded',function(){document.body.classList.add('light-mode')})}})()</script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Company - BW Gas Detector</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="preload" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet"></noscript>
    <link rel="preload" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"></noscript>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .dashboard-wrapper {
            min-height: calc(100vh - 70px);
        }

        .add-company-container {
            width: 100%;
            max-width: 700px;
            margin: 40px auto;
            padding: 20px;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .page-title {
            font-size: 32px;
            font-weight: 700;
            color: #e2e8f0;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .page-title i {
            color: #3a86ff;
            font-size: 36px;
        }

        .form-card {
            background: linear-gradient(135deg, #1e2a38 0%, #2a3f5f 100%);
            padding: 30px;
            border-radius: 15px;
            border: 1px solid rgba(255, 255, 255, 0.08);
        }

        .form-group {
            margin-bottom: 25px;
        }

        .form-group label {
            display: block;
            color: #dbe7f5;
            font-weight: 600;
            font-size: 14px;
            margin-bottom: 10px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid rgba(255, 255, 255, 0.1);
            border-radius: 8px;
            background: rgba(255, 255, 255, 0.08);
            color: #e2e8f0;
            font-family: Verdana, sans-serif;
            font-size: 14px;
            transition: all 0.3s ease;
            box-sizing: border-box;
        }

        .form-group input::placeholder {
            color: rgba(255, 255, 255, 0.5);
        }

        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: #3a86ff;
            background: rgba(255, 255, 255, 0.12);
            box-shadow: 0 0 0 3px rgba(58, 134, 255, 0.2);
        }

        .form-group select option {
            background: #1e2a38;
            color: #e2e8f0;
        }

        .form-actions {
            display: flex;
            gap: 12px;
            justify-content: flex-end;
            margin-top: 30px;
        }

        .btn {
            padding: 12px 28px;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            font-size: 14px;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-family: Verdana, sans-serif;
            text-decoration: none;
        }

        .btn-back {
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: #d4deea;
        }

        .btn-back:hover {
            background: rgba(255, 255, 255, 0.12);
            border-color: rgba(255, 255, 255, 0.35);
        }

        .btn-submit {
            background: linear-gradient(135deg, #3a86ff 0%, #1e5db8 100%);
            color: #fff;
        }

        .btn-submit:hover {
            box-shadow: 0 8px 20px rgba(58, 134, 255, 0.35);
            transform: translateY(-2px);
        }

        .btn-submit:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }

        .success-message {
            display: none;
            background: rgba(39, 174, 96, 0.1);
            border: 1px solid rgba(39, 174, 96, 0.3);
            border-radius: 8px;
            padding: 15px;
            color: #27ae60;
            margin-bottom: 20px;
            font-weight: 600;
        }

        .error-message {
            display: none;
            background: rgba(231, 76, 60, 0.1);
            border: 1px solid rgba(231, 76, 60, 0.3);
            border-radius: 8px;
            padding: 15px;
            color: #e74c3c;
            margin-bottom: 20px;
            font-weight: 600;
        }

        .info-box {
            background: rgba(58, 134, 255, 0.1);
            border-left: 4px solid #3a86ff;
            padding: 15px;
            border-radius: 6px;
            margin-top: 20px;
            color: #94b1d8;
            font-size: 13px;
        }

        html.light-mode .page-title,
        body.light-mode .page-title { color: #1f2b3a; }

        html.light-mode .form-card,
        body.light-mode .form-card { background: #ffffff; border-color: #dbe3ef; }

        html.light-mode .form-group label,
        body.light-mode .form-group label { color: #1f2b3a; }

        html.light-mode .form-group input,
        html.light-mode .form-group select,
        body.light-mode .form-group input,
        body.light-mode .form-group select {
            background: #f9f9f9;
            border-color: #ddd;
            color: #333;
        }

        html.light-mode .form-group input:focus,
        html.light-mode .form-group select:focus,
        body.light-mode .form-group input:focus,
        body.light-mode .form-group select:focus {
            border-color: #0066cc;
            background: #fff;
            box-shadow: 0 0 0 3px rgba(0, 102, 204, 0.2);
        }

        @media (max-width: 768px) {
            .add-company-container {
                margin: 20px auto;
                padding: 15px;
            }

            .page-title {
                font-size: 24px;
            }

            .form-actions {
                flex-direction: column;
            }

            .btn {
                width: 100%;
                justify-content: center;
            }
        }
    </style>
</head>
<body class="dashboard-page">
    <!-- Page loader -->
    <div id="pageLoader" aria-hidden="true">
        <div class="loader-content">
            <div class="loader-spinner"></div>
            <p class="loader-text">Loading…</p>
        </div>
    </div>

    <!-- TOP NAVBAR -->
    <nav class="navbar">
        <div class="navbar-container">
            <!-- Hamburger Toggle & Logo -->
            <div class="navbar-start">
                <button class="hamburger-btn" id="hamburgerBtn" aria-label="Toggle sidebar">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>
                <div class="logo">
                    <a href="index.php" style="display:flex;align-items:center;">
                        <img src="assets/logo.png" alt="Andison" style="height:48px;width:auto;object-fit:contain;">
                    </a>
                </div>
            </div>

            <!-- Center Title -->
            <div class="navbar-center">
                <h1 class="dashboard-title">BW Gas Detector Sales</h1>
            </div>

            <!-- Right Profile Section -->
            <div class="navbar-end">
                <div class="profile-dropdown">
                    <button type="button" class="profile-btn" id="profileBtn" aria-label="Profile menu">
                        <span class="profile-name"><?php echo htmlspecialchars(isset($_SESSION['user_name']) ? $_SESSION['user_name'] : 'User'); ?></span>
                        <i class="fas fa-chevron-down"></i>
                    </button>
                    <div class="dropdown-menu" id="profileMenu">
                        <a href="profile.php"><i class="fas fa-user"></i> My Profile</a>
                        <a href="settings.php"><i class="fas fa-cog"></i> Settings</a>
                        <a href="help.php"><i class="fas fa-question-circle"></i> Help</a>
                        <hr>
                        <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- SIDEBAR -->
    <?php require __DIR__ . '/sidebar.php'; ?>

    <!-- MAIN CONTENT -->
    <main class="main-content" id="mainContent">
        <div class="add-company-container">
            <div class="page-header">
                <h1 class="page-title">
                    <i class="fas fa-building"></i>Add New Company
                </h1>
            </div>

            <div class="form-card">
                <div class="success-message" id="successMessage">
                    <i class="fas fa-check-circle"></i> Company added successfully!
                </div>
                <div class="error-message" id="errorMessage"></div>

                <form id="addCompanyForm" onsubmit="submitForm(event)">
                    <div class="form-group">
                        <label for="companyName"><i class="fas fa-tag" style="margin-right: 6px; color: #3a86ff;"></i>Company Name <span style="color: #ff6b6b;">*</span></label>
                        <input 
                            type="text" 
                            id="companyName" 
                            name="company_name" 
                            placeholder="e.g., ABC Corporation, XYZ Industries"
                            required
                            autocomplete="off"
                        >
                    </div>

                    <div class="form-group">
                        <label for="location"><i class="fas fa-map-marker-alt" style="margin-right: 6px; color: #3a86ff;"></i>Company Location <span style="color: #ff6b6b;">*</span></label>
                        <select id="location" name="location" required>
                            <option value="">-- Select Location --</option>
                            <option value="Andison Manila">Andison Manila</option>
                            <option value="Andison Batangas">Andison Batangas</option>
                        </select>
                    </div>

                    <div class="info-box">
                        <i class="fas fa-info-circle" style="margin-right: 8px;"></i>
                        Once you add a company here, it will be available in all company selection dropdowns throughout the system.
                    </div>

                    <div class="form-actions">
                        <a href="client-companies.php" class="btn btn-back">
                            <i class="fas fa-chevron-left"></i> Back
                        </a>
                        <button type="submit" class="btn btn-submit" id="submitBtn">
                            <i class="fas fa-save"></i> Add Company
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </main>

    <script>
        function submitForm(event) {
            event.preventDefault();
            
            const companyName = document.getElementById('companyName').value.trim();
            const location = document.getElementById('location').value.trim();
            const submitBtn = document.getElementById('submitBtn');
            
            // Clear messages
            document.getElementById('successMessage').style.display = 'none';
            document.getElementById('errorMessage').style.display = 'none';
            
            if (!companyName || !location) {
                document.getElementById('errorMessage').textContent = 'Please fill in all fields';
                document.getElementById('errorMessage').style.display = 'block';
                return;
            }
            
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Adding...';
            
            fetch('api/add-company.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    company_name: companyName,
                    location: location
                })
            })
            .then(r => r.json())
            .then(result => {
                if (result.success) {
                    document.getElementById('successMessage').textContent = '✓ ' + result.message;
                    document.getElementById('successMessage').style.display = 'block';
                    document.getElementById('addCompanyForm').reset();
                    setTimeout(() => {
                        window.location.href = 'client-companies.php';
                    }, 1500);
                } else {
                    document.getElementById('errorMessage').textContent = '✗ ' + (result.message || 'Failed to add company');
                    document.getElementById('errorMessage').style.display = 'block';
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = '<i class="fas fa-save"></i> Add Company';
                }
            })
            .catch(err => {
                console.error('Error:', err);
                document.getElementById('errorMessage').textContent = '✗ Error adding company. Please try again.';
                document.getElementById('errorMessage').style.display = 'block';
                submitBtn.disabled = false;
                submitBtn.innerHTML = '<i class="fas fa-save"></i> Add Company';
            });
        }

        // Navbar functionality
        document.addEventListener('DOMContentLoaded', function() {
            // Hamburger menu toggle
            const hamburgerBtn = document.getElementById('hamburgerBtn');
            const sidebar = document.querySelector('.sidebar');
            
            if (hamburgerBtn) {
                hamburgerBtn.addEventListener('click', function() {
                    if (sidebar) {
                        sidebar.classList.toggle('active');
                    }
                });
            }

            // Profile dropdown
            const profileBtn = document.getElementById('profileBtn');
            const profileMenu = document.getElementById('profileMenu');
            
            if (profileBtn && profileMenu) {
                profileBtn.addEventListener('click', function(e) {
                    e.stopPropagation();
                    profileMenu.classList.toggle('active');
                });
                
                document.addEventListener('click', function(e) {
                    if (!profileBtn.contains(e.target) && !profileMenu.contains(e.target)) {
                        profileMenu.classList.remove('active');
                    }
                });
            }

            // Dismiss page loader
            const pageLoader = document.getElementById('pageLoader');
            if (pageLoader) {
                pageLoader.style.display = 'none';
            }
        });
    </script>
</body>
</html>
