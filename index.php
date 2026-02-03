<?php
// index.php
session_start();
require_once 'functions.php';

// simple page: if admin logged in -> admin dashboard, else show links
if (is_admin_logged_in()) {
    redirect('/course_advisor/admin/dashboard.php');
}
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Course Advisor System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        :root {
            --primary-color: #2563eb;
            --secondary-color: #1e40af;
            --accent-color: #3b82f6;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            padding: 20px 0;
        }

        .main-container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            overflow: hidden;
            max-width: 900px;
            margin: auto;
        }

        .header-section {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            color: white;
            padding: 60px 40px;
            text-align: center;
        }

        .header-section h1 {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 15px;
        }

        .header-section p {
            font-size: 1.1rem;
            opacity: 0.95;
            margin-bottom: 0;
        }

        .content-section {
            padding: 50px 40px;
        }

        .login-card {
            border: 2px solid #e5e7eb;
            border-radius: 15px;
            padding: 30px;
            transition: all 0.3s ease;
            height: 100%;
            background: #f9fafb;
        }

        .login-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            border-color: var(--accent-color);
        }

        .login-card .icon {
            width: 70px;
            height: 70px;
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--accent-color) 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            color: white;
            font-size: 2rem;
        }

        .login-card h3 {
            color: #1f2937;
            font-weight: 600;
            margin-bottom: 15px;
        }

        .login-card p {
            color: #6b7280;
            margin-bottom: 25px;
            font-size: 0.95rem;
        }

        .btn-login {
            background: linear-gradient(135deg, #2563eb 0%, #3b82f6 100%);
            border: none;
            color: white;
            padding: 12px 30px;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s ease;
            width: 100%;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(37, 99, 235, 0.4);
            background: linear-gradient(135deg, #1d4ed8 0%, #2563eb 100%);
            color: white;
        }

        .btn-login-admin {
            background: linear-gradient(135deg, #f97316 0%, #fb923c 100%);
        }

        .btn-login-admin:hover {
            box-shadow: 0 5px 15px rgba(249, 115, 22, 0.4);
            background: linear-gradient(135deg, #ea580c 0%, #f97316 100%);
        }

        .features {
            background: #f3f4f6;
            padding: 40px;
            border-radius: 15px;
            margin-top: 40px;
        }

        .features h4 {
            color: #1f2937;
            font-weight: 600;
            margin-bottom: 25px;
            text-align: center;
        }

        .feature-item {
            display: flex;
            align-items: start;
            margin-bottom: 15px;
        }

        .feature-item i {
            color: var(--primary-color);
            font-size: 1.3rem;
            margin-right: 15px;
            margin-top: 3px;
        }

        .feature-item span {
            color: #4b5563;
            font-size: 0.95rem;
        }

        @media (max-width: 768px) {
            .header-section h1 {
                font-size: 2rem;
            }

            .header-section,
            .content-section {
                padding: 40px 25px;
            }

            .login-card {
                margin-bottom: 20px;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="main-container">
            <div class="header-section">
                <h1><i class="bi bi-mortarboard-fill"></i> Course Advisor System</h1>
                <p>Empowering students with intelligent course selection and academic planning</p>
            </div>

            <div class="content-section">
                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="login-card">
                            <div class="icon">
                                <i class="bi bi-shield-lock-fill"></i>
                            </div>
                            <h3 class="text-center">Admin Portal</h3>
                            <p class="text-center">Manage courses, students, and system settings with full administrative control.</p>
                            <a href="/course_advisor/admin/login.php" class="btn btn-login btn-login-admin">
                                <i class="bi bi-box-arrow-in-right me-2"></i>Admin Login
                            </a>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="login-card">
                            <div class="icon">
                                <i class="bi bi-person-circle"></i>
                            </div>
                            <h3 class="text-center">Student Portal</h3>
                            <p class="text-center">Access personalized course recommendations and track your academic progress.</p>
                            <a href="/course_advisor/student/login.php" class="btn btn-login">
                                <i class="bi bi-box-arrow-in-right me-2"></i>Student Login
                            </a>
                        </div>
                    </div>
                </div>

                <div class="features">
                    <h4><i class="bi bi-stars"></i> System Features</h4>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="feature-item">
                                <i class="bi bi-check-circle-fill"></i>
                                <span>Intelligent course recommendations</span>
                            </div>
                            <div class="feature-item">
                                <i class="bi bi-check-circle-fill"></i>
                                <span>Academic progress tracking</span>
                            </div>
                            <div class="feature-item">
                                <i class="bi bi-check-circle-fill"></i>
                                <span>Prerequisite management</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="feature-item">
                                <i class="bi bi-check-circle-fill"></i>
                                <span>Schedule conflict detection</span>
                            </div>
                            <div class="feature-item">
                                <i class="bi bi-check-circle-fill"></i>
                                <span>Course catalog management</span>
                            </div>
                            <div class="feature-item">
                                <i class="bi bi-check-circle-fill"></i>
                                <span>Real-time enrollment status</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
