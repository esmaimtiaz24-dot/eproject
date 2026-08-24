<?php
// portals.php - Separate Portal Dashboard / Access Hub
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Covid Systems - Portal Hub</title>
    <!-- Remix Icon CDN -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/remixicon@4.2.0/fonts/remixicon.css">
    <!-- Main Stylesheet -->
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        /* Custom Scrollbar Styles */
        ::-webkit-scrollbar {
            width: 10px;
            height: 10px;
        }

        ::-webkit-scrollbar-track {
            background: #fafafc;
        }

        ::-webkit-scrollbar-thumb {
            background: #ff4a11; /* Wiras Orange */
            border-radius: 8px;
            border: 2px solid #fafafc;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #e03e0a;
        }

        * {
            scrollbar-width: thin;
            scrollbar-color: #ff4a11 #fafafc;
        }

        .portals-container {
            max-width: 1200px;
            width: 100%;
            margin: 0 auto;
            padding: 40px 24px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .portals-header {
            text-align: center;
            margin-bottom: 50px;
            max-width: 600px;
        }

        .portals-header h1 {
            font-size: 36px;
            color: var(--text-main);
            margin-bottom: 12px;
            background: linear-gradient(135deg, var(--dark), var(--primary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .portals-header p {
            font-size: 16px;
            color: var(--text-muted);
        }

        .portals-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 32px;
            width: 100%;
            margin-bottom: 40px;
        }

        .portal-hub-card {
            background-color: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            padding: 40px 32px;
            box-shadow: var(--shadow-md);
            transition: var(--transition);
            display: flex;
            flex-direction: column;
            position: relative;
            overflow: hidden;
        }

        .portal-hub-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: var(--border);
            transition: var(--transition);
        }

        .portal-hub-card:hover {
            transform: translateY(-8px);
            box-shadow: var(--shadow-lg);
            border-color: rgba(79, 70, 229, 0.15);
        }

        /* Color accents */
        .portal-hub-card.patient-card::before {
            background: linear-gradient(90deg, var(--primary), var(--secondary));
        }
        .portal-hub-card.hospital-card::before {
            background: linear-gradient(90deg, var(--secondary), var(--success));
        }
        .portal-hub-card.admin-card::before {
            background: linear-gradient(90deg, var(--dark), var(--primary));
        }

        .portal-hub-icon {
            width: 64px;
            height: 64px;
            border-radius: var(--radius-md);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
            margin-bottom: 24px;
            background: var(--bg-main);
        }

        .patient-card .portal-hub-icon {
            color: var(--primary);
            background-color: var(--primary-light);
        }

        .hospital-card .portal-hub-icon {
            color: var(--secondary);
            background-color: var(--secondary-light);
        }

        .admin-card .portal-hub-icon {
            color: var(--dark);
            background-color: #f1f5f9;
        }

        .portal-hub-card h3 {
            font-size: 22px;
            margin-bottom: 12px;
            color: var(--text-main);
        }

        .portal-hub-card p {
            font-size: 14px;
            color: var(--text-muted);
            line-height: 1.6;
            margin-bottom: 32px;
            flex-grow: 1;
        }

        .portal-action-group {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .btn-hub {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 12px 24px;
            border-radius: var(--radius-sm);
            font-weight: 600;
            font-size: 14px;
            transition: var(--transition);
            cursor: pointer;
            text-align: center;
        }

        .btn-hub-primary {
            background-color: var(--primary);
            color: #ffffff;
            border: 1px solid var(--primary);
        }

        .btn-hub-primary:hover {
            background-color: var(--primary-hover);
            border-color: var(--primary-hover);
            color: #ffffff;
        }

        .btn-hub-secondary {
            background-color: transparent;
            color: var(--text-main);
            border: 1px solid var(--border);
        }

        .btn-hub-secondary:hover {
            background-color: var(--bg-main);
            border-color: var(--text-muted);
            color: var(--text-main);
        }

        .patient-card .btn-hub-primary {
            background-color: var(--primary);
            border-color: var(--primary);
        }
        .patient-card .btn-hub-primary:hover {
            background-color: var(--primary-hover);
            border-color: var(--primary-hover);
        }

        .hospital-card .btn-hub-primary {
            background-color: var(--secondary);
            border-color: var(--secondary);
        }
        .hospital-card .btn-hub-primary:hover {
            background-color: var(--secondary-hover);
            border-color: var(--secondary-hover);
        }

        .admin-card .btn-hub-primary {
            background-color: var(--dark);
            border-color: var(--dark);
        }
        .admin-card .btn-hub-primary:hover {
            background-color: var(--dark-light);
            border-color: var(--dark-light);
        }

        .back-home {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 14px;
            font-weight: 500;
            color: var(--text-muted);
            margin-top: 20px;
        }

        .back-home:hover {
            color: var(--primary);
        }
    </style>
</head>
<body>
    <div class="landing-wrapper">
        <!-- Navigation -->
        <nav class="landing-nav">
            <a href="index.php" class="landing-brand">
                <i class="ri-pulse-fill"></i>
                <span>Covid Systems</span>
            </a>
            <div class="landing-nav-meta">
                <span class="badge badge-completed">Access Portal Hub</span>
            </div>
        </nav>

        <!-- Main Portals Layout -->
        <main class="portals-container">
            <div class="portals-header">
                <h1>Select Your Portal</h1>
                <p>Welcome to Covid Systems. Please select your account type below to manage bookings, track immunization doses, upload test results, or coordinate system resources.</p>
            </div>

            <div class="portals-grid">
                <!-- Patient Card -->
                <div class="portal-hub-card patient-card">
                    <div class="portal-hub-icon">
                        <i class="ri-user-heart-line"></i>
                    </div>
                    <h3>Patient Portal</h3>
                    <p>Book PCR/Antigen test slots, schedule vaccination appointments, monitor result history, and view your verified immunizations certificate.</p>
                    <div class="portal-action-group">
                        <a href="patient/login.php" class="btn-hub btn-hub-primary">
                            <i class="ri-login-box-line"></i> Sign In to Portal
                        </a>
                        <a href="patient/register.php" class="btn-hub btn-hub-secondary">
                            <i class="ri-user-add-line"></i> Register as Patient
                        </a>
                    </div>
                </div>

                <!-- Hospital Card -->
                <div class="portal-hub-card hospital-card">
                    <div class="portal-hub-icon">
                        <i class="ri-hospital-line"></i>
                    </div>
                    <h3>Hospital Portal</h3>
                    <p>Manage scheduling requests, approve patient appointments, enter laboratory diagnostic reports, and record vaccination dosage status.</p>
                    <div class="portal-action-group">
                        <a href="hospital/login.php" class="btn-hub btn-hub-primary">
                            <i class="ri-login-box-line"></i> Sign In to Partner Portal
                        </a>
                        <a href="hospital/register.php" class="btn-hub btn-hub-secondary">
                            <i class="ri-hospital-line"></i> Register Facility
                        </a>
                    </div>
                </div>

                <!-- Admin Card -->
                <div class="portal-hub-card admin-card">
                    <div class="portal-hub-icon">
                        <i class="ri-settings-5-line"></i>
                    </div>
                    <h3>Admin Console</h3>
                    <p>System coordinator control dashboard to review facility registrations, monitor active diagnostics/vaccinations, and manage supply stocks.</p>
                    <div class="portal-action-group">
                        <a href="admin/login.php" class="btn-hub btn-hub-primary">
                            <i class="ri-key-line"></i> Sign In as Admin
                        </a>
                    </div>
                </div>
            </div>

            <a href="index.php" class="back-home">
                <i class="ri-arrow-left-line"></i> Back to Public Information Page
            </a>
        </main>
    </div>
</body>
</html>
