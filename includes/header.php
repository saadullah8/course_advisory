<?php
// includes/header.php
if (!session_id()) session_start();
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Course Advisor</title>
    <link rel="stylesheet" href="/course_advisor/assets/css/style.css">
    <style>
        :root {
            --primary-color: #2563eb;
            --secondary-color: #1e40af;
            --accent-color: #3b82f6;
            --success-color: #10b981;
            --danger-color: #ef4444;
            --warning-color: #f59e0b;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f3f4f6;
            min-height: 100vh;
        }

        /* Navigation Styles */
        nav {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .nav-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            min-height: 70px;
        }

        .nav-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            color: white;
            font-size: 1.3rem;
            font-weight: 700;
            text-decoration: none;
        }

        .nav-brand-icon {
            font-size: 1.8rem;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 5px;
            flex-wrap: wrap;
        }

        .nav-user {
            color: white;
            font-weight: 600;
            padding: 10px 16px;
            background: rgba(255, 255, 255, 0.15);
            border-radius: 8px;
            margin-right: 10px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .nav-user-icon {
            font-size: 1.2rem;
        }

        nav a {
            color: white;
            text-decoration: none;
            padding: 10px 16px;
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        nav a:hover {
            background: rgba(255, 255, 255, 0.2);
            transform: translateY(-1px);
        }

        nav a.logout-link {
            background: rgba(239, 68, 68, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        nav a.logout-link:hover {
            background: rgba(239, 68, 68, 0.3);
        }

        /* Flash Messages */
        .flash-container {
            max-width: 1400px;
            margin: 20px auto;
            padding: 0 20px;
        }

        .flash {
            padding: 16px 20px;
            border-radius: 10px;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 12px;
            font-weight: 500;
            animation: slideDown 0.3s ease;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .flash.success {
            background: #d1fae5;
            color: #065f46;
            border-left: 4px solid var(--success-color);
        }

        .flash.error {
            background: #fee2e2;
            color: #991b1b;
            border-left: 4px solid var(--danger-color);
        }

        .flash.warning {
            background: #fef3c7;
            color: #92400e;
            border-left: 4px solid var(--warning-color);
        }

        .flash.info {
            background: #dbeafe;
            color: #1e40af;
            border-left: 4px solid var(--primary-color);
        }

        .flash-icon {
            font-size: 1.3rem;
        }

        /* Table Styles */
        table {
            border-collapse: collapse;
            width: 100%;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        }

        table th,
        table td {
            border: 1px solid #e5e7eb;
            padding: 14px 16px;
            text-align: left;
        }

        table th {
            background: linear-gradient(135deg, #f3f4f6 0%, #e5e7eb 100%);
            font-weight: 700;
            color: #1f2937;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 0.5px;
        }

        table tr:hover {
            background: #f9fafb;
        }

        /* Mobile Menu Toggle */
        .mobile-menu-toggle {
            display: none;
            background: rgba(255, 255, 255, 0.2);
            border: none;
            color: white;
            font-size: 1.5rem;
            padding: 8px 12px;
            border-radius: 8px;
            cursor: pointer;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .nav-container {
                flex-wrap: wrap;
                padding: 15px 20px;
            }

            .mobile-menu-toggle {
                display: block;
            }

            .nav-links {
                display: none;
                width: 100%;
                flex-direction: column;
                gap: 8px;
                margin-top: 15px;
            }

            .nav-links.active {
                display: flex;
            }

            .nav-user {
                width: 100%;
                justify-content: center;
            }

            nav a {
                width: 100%;
                justify-content: center;
            }

            table {
                font-size: 0.9rem;
            }

            table th,
            table td {
                padding: 10px 12px;
            }
        }
    </style>
</head>

<body>
    <nav>
        <div class="nav-container">
            <a href="/course_advisor/index.php" class="nav-brand">
                <span class="nav-brand-icon">🎓</span>
                <span>Course Advisor</span>
            </a>

            <button class="mobile-menu-toggle" onclick="toggleMobileMenu()">☰</button>

            <div class="nav-links" id="navLinks">
                <?php if (isset($_SESSION['admin_name'])): ?>
                    <span class="nav-user">
                        <span class="nav-user-icon">👤</span>
                        <span><?php echo e($_SESSION['admin_name']); ?></span>
                    </span>
                    <a href="/course_advisor/admin/dashboard.php">
                        <span>📊</span>
                        <span>Dashboard</span>
                    </a>
                    <a href="/course_advisor/admin/manage_courses.php">
                        <span>📚</span>
                        <span>Courses</span>
                    </a>
                    <a href="/course_advisor/admin/manage_prerequisites.php">
                        <span>🔗</span>
                        <span>Prerequisites</span>
                    </a>
                    <a href="/course_advisor/admin/manage_students.php">
                        <span>👥</span>
                        <span>Students</span>
                    </a>
                    <a href="/course_advisor/admin/logout.php" class="logout-link">
                        <span>🚪</span>
                        <span>Logout</span>
                    </a>
                <?php else: ?>
                    <a href="/course_advisor/index.php">
                        <span>🏠</span>
                        <span>Home</span>
                    </a>
                    <a href="/course_advisor/admin/login.php">
                        <span>🔐</span>
                        <span>Admin Login</span>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <div class="flash-container">
        <?php
        // show flash messages
        if (!empty($_SESSION['flash'] ?? [])) {
            foreach ($_SESSION['flash'] as $k => $msg) {
                $type = 'info';
                $icon = 'ℹ️';

                if (strpos($k, 'error') !== false) {
                    $type = 'error';
                    $icon = '❌';
                } elseif (strpos($k, 'success') !== false) {
                    $type = 'success';
                    $icon = '✅';
                } elseif (strpos($k, 'warning') !== false) {
                    $type = 'warning';
                    $icon = '⚠️';
                }

                echo "<div class='flash " . $type . "'>";
                echo "<span class='flash-icon'>" . $icon . "</span>";
                echo "<span>" . e($msg) . "</span>";
                echo "</div>";
            }
            unset($_SESSION['flash']);
        }
        ?>
    </div>

    <script>
        function toggleMobileMenu() {
            const navLinks = document.getElementById('navLinks');
            navLinks.classList.toggle('active');
        }
    </script>