<?php
session_start();
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../functions.php';

if (!isset($_SESSION['student_id'])) {
    redirect('login.php');
}

$student_name = e($_SESSION['student_name']);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard - Course Advisor</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 2rem 1rem;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .header {
            background: white;
            border-radius: 16px;
            padding: 2rem 2.5rem;
            margin-bottom: 2rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .header-content h1 {
            font-size: 2rem;
            color: #1e293b;
            margin-bottom: 0.5rem;
        }

        .header-content p {
            color: #64748b;
            font-size: 1rem;
        }

        .user-badge {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .avatar {
            width: 48px;
            height: 48px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            font-size: 1.25rem;
        }

        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .card {
            background: white;
            border-radius: 16px;
            padding: 2rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            transition: all 0.3s;
            text-decoration: none;
            display: block;
            border: 2px solid transparent;
            position: relative;
            overflow: hidden;
        }

        .card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, transparent, currentColor, transparent);
            opacity: 0;
            transition: opacity 0.3s;
        }

        .card:hover::before {
            opacity: 1;
        }

        .card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.15);
            border-color: #667eea;
        }

        .card-header {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1rem;
        }

        .card-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .card-icon svg {
            width: 24px;
            height: 24px;
        }

        .card-icon.purple {
            background: linear-gradient(135deg, #f0f0ff, #e8e8ff);
            color: #667eea;
        }

        .card-icon.blue {
            background: linear-gradient(135deg, #eff6ff, #dbeafe);
            color: #3b82f6;
        }

        .card-icon.green {
            background: linear-gradient(135deg, #f0fdf4, #dcfce7);
            color: #10b981;
        }

        .card-icon.orange {
            background: linear-gradient(135deg, #fff7ed, #ffedd5);
            color: #f97316;
        }

        .card-icon.pink {
            background: linear-gradient(135deg, #fdf2f8, #fce7f3);
            color: #ec4899;
        }

        .card-icon.teal {
            background: linear-gradient(135deg, #f0fdfa, #ccfbf1);
            color: #14b8a6;
        }

        .card-icon.indigo {
            background: linear-gradient(135deg, #eef2ff, #e0e7ff);
            color: #6366f1;
        }

        .card h3 {
            font-size: 1.125rem;
            color: #1e293b;
            margin: 0;
        }

        .card p {
            color: #64748b;
            font-size: 0.95rem;
            margin: 0.75rem 0 0 0;
            line-height: 1.5;
        }

        .card.featured {
            background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%);
            border: 2px solid #3b82f6;
        }

        .card.featured h3 {
            color: #1e40af;
        }

        .card.featured p {
            color: #1e3a8a;
        }

        .logout-card {
            background: linear-gradient(135deg, #fee2e2, #fecaca);
            border: 2px solid #fca5a5;
        }

        .logout-card:hover {
            border-color: #ef4444;
        }

        .logout-card h3 {
            color: #991b1b;
        }

        .logout-card p {
            color: #7f1d1d;
        }

        .logout-icon {
            background: rgba(239, 68, 68, 0.1) !important;
            color: #ef4444 !important;
        }

        .badge {
            display: inline-block;
            padding: 0.25rem 0.625rem;
            background: linear-gradient(135deg, #dbeafe, #bfdbfe);
            color: #1e40af;
            font-size: 0.75rem;
            font-weight: 600;
            border-radius: 6px;
            margin-top: 0.5rem;
        }

        .badge.new {
            background: linear-gradient(135deg, #dcfce7, #bbf7d0);
            color: #166534;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {

            0%,
            100% {
                opacity: 1;
            }

            50% {
                opacity: 0.8;
            }
        }

        .footer {
            text-align: center;
            color: white;
            font-size: 0.9rem;
            margin-top: 3rem;
            opacity: 0.9;
        }

        @media (max-width: 768px) {
            .header {
                padding: 1.5rem;
            }

            .header-content h1 {
                font-size: 1.5rem;
            }

            .dashboard-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <div class="header-content">
                <h1>Welcome back, <?php echo $student_name; ?>! 👋</h1>
                <p>What would you like to do today?</p>
            </div>
            <div class="user-badge">
                <div class="avatar"><?php echo strtoupper(substr($student_name, 0, 1)); ?></div>
            </div>
        </div>

        <div class="dashboard-grid">
            <a href="enter_previous_semester.php" class="card">
                <div class="card-header">
                    <div class="card-icon purple">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
                        </svg>
                    </div>
                    <h3>Enter Previous Grades</h3>
                </div>
                <p>Record your completed courses and grades from past semesters</p>
            </a>

            <a href="choose_courses.php" class="card">
                <div class="card-header">
                    <div class="card-icon blue">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
                        </svg>
                    </div>
                    <h3>Get Course Suggestions</h3>
                </div>
                <p>Discover recommended courses based on your academic progress</p>
            </a>

            <a href="my_timetable.php" class="card featured">
                <div class="card-header">
                    <div class="card-icon teal">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                    <h3>My Timetable</h3>
                </div>
                <p>View your weekly class schedule with times and locations</p>
                <span class="badge new">✨ NEW</span>
            </a>

            <a href="view_registered_courses.php" class="card">
                <div class="card-header">
                    <div class="card-icon green">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                        </svg>
                    </div>
                    <h3>My Enrolled Courses</h3>
                </div>
                <p>View all courses you're currently registered for this semester</p>
            </a>

            <a href="view_profile.php" class="card">
                <div class="card-header">
                    <div class="card-icon orange">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                    </div>
                    <h3>View Profile</h3>
                </div>
                <p>Check your personal information and academic details</p>
            </a>

            <a href="update_profile.php" class="card">
                <div class="card-header">
                    <div class="card-icon pink">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                        </svg>
                    </div>
                    <h3>Update Profile</h3>
                </div>
                <p>Edit your personal information and account settings</p>
            </a>
            <a href="gpa_calculator.php" class="card featured">
                <div class="card-header">
                    <div class="card-icon indigo">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                    <h3>GPA Calculator</h3>
                </div>
                <p>Calculate your semester GPA based on University of Sargodha grading system using marks and credit hours</p>
                <span class="badge new">✨ NEW</span>
            </a>
            <a href="logout.php" class="card logout-card">
                <div class="card-header">
                    <div class="card-icon logout-icon">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                        </svg>
                    </div>
                    <h3>Logout</h3>
                </div>
                <p>Sign out of your account securely</p>
            </a>
        </div>

        <div class="footer">
            Course Advisor System — Student Panel
        </div>
    </div>
</body>

</html>