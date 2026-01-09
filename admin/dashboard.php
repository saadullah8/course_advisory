<?php
// admin/dashboard.php
require_once __DIR__ . '/../includes/auth_middleware.php';
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../includes/header.php';

// stats
$total_courses = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM courses"))[0];
$total_students = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM users WHERE role='student'"))[0];
$total_enrollments = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM enrollments"))[0];
?>

<style>
    :root {
        --primary-color: #2563eb;
        --secondary-color: #1e40af;
        --accent-color: #3b82f6;
    }

    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background: #f3f4f6;
        margin: 0;
        padding: 0;
    }

    .dashboard-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 40px 20px;
    }

    .dashboard-header {
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
        color: white;
        padding: 30px 40px;
        border-radius: 15px;
        margin-bottom: 40px;
        box-shadow: 0 10px 30px rgba(37, 99, 235, 0.3);
    }

    .dashboard-header h2 {
        margin: 0;
        font-size: 2rem;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 25px;
        margin-bottom: 40px;
        list-style: none;
        padding: 0;
    }

    .stat-card {
        background: white;
        padding: 30px;
        border-radius: 15px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        transition: all 0.3s ease;
        border-left: 4px solid var(--primary-color);
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.12);
    }

    .stat-card:nth-child(1) {
        border-left-color: #3b82f6;
    }

    .stat-card:nth-child(2) {
        border-left-color: #10b981;
    }

    .stat-card:nth-child(3) {
        border-left-color: #f59e0b;
    }

    .stat-icon {
        width: 60px;
        height: 60px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.8rem;
        margin-bottom: 15px;
    }

    .stat-card:nth-child(1) .stat-icon {
        background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
    }

    .stat-card:nth-child(2) .stat-icon {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
    }

    .stat-card:nth-child(3) .stat-icon {
        background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
    }

    .stat-label {
        color: #6b7280;
        font-size: 0.9rem;
        font-weight: 500;
        margin-bottom: 8px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .stat-value {
        color: #1f2937;
        font-size: 2.5rem;
        font-weight: 700;
        margin: 0;
    }

    .actions-section {
        background: white;
        padding: 35px 40px;
        border-radius: 15px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
    }

    .actions-section p {
        margin: 0;
        display: flex;
        gap: 15px;
        flex-wrap: wrap;
        align-items: center;
    }

    .action-link {
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--accent-color) 100%);
        color: white;
        text-decoration: none;
        padding: 12px 24px;
        border-radius: 10px;
        font-weight: 600;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-size: 0.95rem;
    }

    .action-link:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(37, 99, 235, 0.4);
        color: white;
        text-decoration: none;
    }

    .action-link:nth-child(2) {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
    }

    .action-link:nth-child(2):hover {
        box-shadow: 0 6px 20px rgba(16, 185, 129, 0.4);
    }

    .action-link:nth-child(3) {
        background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%);
    }

    .action-link:nth-child(3):hover {
        box-shadow: 0 6px 20px rgba(139, 92, 246, 0.4);
    }

    .separator {
        color: #d1d5db;
        font-weight: 300;
        font-size: 1.2rem;
    }

    @media (max-width: 768px) {
        .dashboard-container {
            padding: 20px 15px;
        }

        .dashboard-header {
            padding: 25px 25px;
        }

        .dashboard-header h2 {
            font-size: 1.5rem;
        }

        .stats-grid {
            grid-template-columns: 1fr;
        }

        .actions-section {
            padding: 25px 20px;
        }

        .actions-section p {
            flex-direction: column;
            align-items: stretch;
        }

        .separator {
            display: none;
        }

        .action-link {
            width: 100%;
            justify-content: center;
        }

        .stat-value {
            font-size: 2rem;
        }

    }
</style>

<div class="dashboard-container">
    <div class="dashboard-header">
        <h2>
            <span>📊</span>
            <span>Admin Dashboard</span>
        </h2>
    </div>

    <ul class="stats-grid">
        <li class="stat-card">
            <div class="stat-icon">📚</div>
            <div class="stat-label">Total Courses</div>
            <div class="stat-value"><?php echo e($total_courses); ?></div>
        </li>
        <li class="stat-card">
            <div class="stat-icon">👨‍🎓</div>
            <div class="stat-label">Total Students</div>
            <div class="stat-value"><?php echo e($total_students); ?></div>
        </li>
        <li class="stat-card">
            <div class="stat-icon">📝</div>
            <div class="stat-label">Total Planned Enrollments</div>
            <div class="stat-value"><?php echo e($total_enrollments); ?></div>
        </li>
    </ul>
    <div class="actions-section">
        <p>
            <a href="manage_courses.php" class="action-link">
                <span>📚</span>
                <span>Manage Courses</span>
            </a>
            <span class="separator">|</span>
            <a href="manage_prerequisites.php" class="action-link">
                <span>🔗</span>
                <span>Prerequisites</span>
            </a>
            <span class="separator">|</span>
            <a href="manage_students.php" class="action-link">
                <span>👥</span>
                <span>Students</span>
            </a>
        </p>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>