<?php
session_start();
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../functions.php';

if (!isset($_SESSION['student_id'])) redirect('login.php');
$student_id = $_SESSION['student_id'];

$res = mysqli_query($conn, "SELECT e.semester_selected, c.course_code, c.course_name
    FROM enrollments e
    JOIN courses c ON e.course_id=c.id
    WHERE e.student_id=$student_id ORDER BY e.semester_selected");

$total_courses = mysqli_num_rows($res);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Planned Courses - Course Advisor</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, sans-serif;
            background: #f8fafc;
            min-height: 100vh;
            padding: 2rem 1rem;
        }

        .container {
            max-width: 1000px;
            margin: 0 auto;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            color: #64748b;
            text-decoration: none;
            margin-bottom: 1.5rem;
            transition: color 0.2s;
        }

        .back-link:hover {
            color: #3b82f6;
        }

        .back-link svg {
            width: 18px;
            height: 18px;
        }

        .page-header {
            background: white;
            border-radius: 16px;
            padding: 2rem 2.5rem;
            margin-bottom: 2rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .header-content h2 {
            font-size: 2rem;
            color: #1e293b;
            margin: 0 0 0.5rem 0;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .header-content h2 svg {
            width: 32px;
            height: 32px;
            color: #10b981;
        }

        .header-content p {
            color: #64748b;
            font-size: 1rem;
            margin: 0;
        }

        .stats-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.75rem 1.25rem;
            background: linear-gradient(135deg, #f0fdf4, #dcfce7);
            border: 1px solid #bbf7d0;
            border-radius: 10px;
            color: #166534;
            font-weight: 600;
        }

        .stats-badge svg {
            width: 20px;
            height: 20px;
        }

        .courses-by-semester {
            display: grid;
            gap: 1.5rem;
        }

        .semester-section {
            background: white;
            border-radius: 16px;
            padding: 1.5rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            border: 1px solid #e2e8f0;
        }

        .semester-header {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin-bottom: 1rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid #e2e8f0;
        }

        .semester-header svg {
            width: 24px;
            height: 24px;
            color: #3b82f6;
        }

        .semester-header h3 {
            font-size: 1.25rem;
            color: #1e293b;
            margin: 0;
        }

        .semester-badge {
            background: #dbeafe;
            color: #1e40af;
            padding: 0.25rem 0.75rem;
            border-radius: 6px;
            font-size: 0.875rem;
            font-weight: 600;
            margin-left: auto;
        }

        .course-list {
            display: grid;
            gap: 0.75rem;
        }

        .course-item {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 1rem;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            transition: all 0.2s;
        }

        .course-item:hover {
            background: white;
            border-color: #10b981;
            transform: translateX(4px);
        }

        .course-icon {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, #dcfce7, #bbf7d0);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .course-icon svg {
            width: 20px;
            height: 20px;
            color: #10b981;
        }

        .course-details {
            flex: 1;
        }

        .course-code {
            font-weight: 700;
            color: #1e293b;
            font-size: 1rem;
        }

        .course-name {
            color: #64748b;
            font-size: 0.9rem;
            margin-top: 0.125rem;
        }

        .empty-state {
            background: white;
            border-radius: 16px;
            padding: 4rem 2rem;
            text-align: center;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }

        .empty-state svg {
            width: 80px;
            height: 80px;
            margin: 0 auto 1.5rem;
            color: #cbd5e1;
        }

        .empty-state h3 {
            font-size: 1.5rem;
            color: #334155;
            margin: 0 0 0.75rem 0;
        }

        .empty-state p {
            color: #64748b;
            font-size: 1rem;
            margin: 0 0 1.5rem 0;
        }

        .btn-primary {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.75rem 1.5rem;
            background: linear-gradient(135deg, #3b82f6, #2563eb);
            color: white;
            text-decoration: none;
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.2s;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.4);
        }

        .btn-primary svg {
            width: 18px;
            height: 18px;
        }

        @media (max-width: 768px) {
            .page-header {
                padding: 1.5rem;
            }

            .header-content h2 {
                font-size: 1.5rem;
            }

            .page-header {
                flex-direction: column;
                align-items: flex-start;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <a href="dashboard.php" class="back-link">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
            </svg>
            Back to Dashboard
        </a>

        <div class="page-header">
            <div class="header-content">
                <h2>
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                    </svg>
                    My Planned Courses
                </h2>
                <p>View all courses you've selected for upcoming semesters</p>
            </div>
            <?php if ($total_courses > 0): ?>
                <div class="stats-badge">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                    </svg>
                    <?php echo $total_courses; ?> Course<?php echo $total_courses != 1 ? 's' : ''; ?>
                </div>
            <?php endif; ?>
        </div>

        <?php if ($total_courses > 0): ?>
            <div class="courses-by-semester">
                <?php
                // Group courses by semester
                mysqli_data_seek($res, 0);
                $courses_by_sem = [];
                while ($r = mysqli_fetch_assoc($res)) {
                    $courses_by_sem[$r['semester_selected']][] = $r;
                }

                foreach ($courses_by_sem as $sem => $courses):
                ?>
                    <div class="semester-section">
                        <div class="semester-header">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                            <h3>Semester <?php echo e($sem); ?></h3>
                            <span class="semester-badge"><?php echo count($courses); ?> course<?php echo count($courses) != 1 ? 's' : ''; ?></span>
                        </div>
                        <div class="course-list">
                            <?php foreach ($courses as $course): ?>
                                <div class="course-item">
                                    <div class="course-icon">
                                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                                        </svg>
                                    </div>
                                    <div class="course-details">
                                        <div class="course-code"><?php echo e($course['course_code']); ?></div>
                                        <div class="course-name"><?php echo e($course['course_name']); ?></div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                <h3>No Planned Courses Yet</h3>
                <p>You haven't selected any courses for upcoming semesters. Get personalized recommendations!</p>
                <a href="choose_courses.php" class="btn-primary">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
                    </svg>
                    Get Course Suggestions
                </a>
            </div>
        <?php endif; ?>
    </div>
</body>

</html>