<?php
// admin/manage_courses.php
require_once __DIR__ . '/../includes/auth_middleware.php';
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../includes/header.php';

$res = mysqli_query($conn, "SELECT c.*, COUNT(cs.id) as schedule_count FROM courses c LEFT JOIN course_schedule cs ON c.id = cs.course_id GROUP BY c.id ORDER BY c.semester, c.course_code");
?>

<style>
    .page-container {
        max-width: 1400px;
        margin: 0 auto;
        padding: 30px 20px;
    }

    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
        flex-wrap: wrap;
        gap: 20px;
    }

    .page-header h2 {
        color: #1f2937;
        font-size: 2rem;
        font-weight: 700;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .header-actions {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }

    .btn-primary {
        background: linear-gradient(135deg, #2563eb 0%, #3b82f6 100%);
        color: white;
        text-decoration: none;
        padding: 12px 24px;
        border-radius: 10px;
        font-weight: 600;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        border: none;
        cursor: pointer;
        font-size: 0.95rem;
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(37, 99, 235, 0.4);
        color: white;
        text-decoration: none;
    }

    .btn-secondary {
        background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%);
        color: white;
        text-decoration: none;
        padding: 12px 24px;
        border-radius: 10px;
        font-weight: 600;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        border: none;
        cursor: pointer;
        font-size: 0.95rem;
    }

    .btn-secondary:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(139, 92, 246, 0.4);
        color: white;
        text-decoration: none;
    }

    .table-wrapper {
        background: white;
        border-radius: 15px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        overflow: hidden;
    }

    .table-header {
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        padding: 20px 25px;
        border-bottom: 2px solid #e2e8f0;
    }

    .table-header h3 {
        margin: 0;
        color: #334155;
        font-size: 1.1rem;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        background: white;
    }

    table thead {
        background: linear-gradient(135deg, #334155 0%, #475569 100%);
        color: white;
    }

    table th {
        padding: 16px 20px;
        text-align: left;
        font-weight: 600;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border: none;
    }

    table td {
        padding: 16px 20px;
        border-bottom: 1px solid #e5e7eb;
        color: #374151;
        font-size: 0.95rem;
    }

    table tbody tr {
        transition: all 0.2s ease;
    }

    table tbody tr:hover {
        background: #f9fafb;
    }

    table tbody tr:last-child td {
        border-bottom: none;
    }

    .badge {
        display: inline-block;
        padding: 4px 12px;
        border-radius: 6px;
        font-size: 0.8rem;
        font-weight: 600;
        text-transform: uppercase;
    }

    .badge-semester {
        background: #dbeafe;
        color: #1e40af;
    }

    .badge-difficulty-Easy {
        background: #d1fae5;
        color: #065f46;
    }

    .badge-difficulty-Medium {
        background: #fef3c7;
        color: #92400e;
    }

    .badge-difficulty-Hard {
        background: #fee2e2;
        color: #991b1b;
    }

    .badge-schedule {
        background: #dcfce7;
        color: #166534;
        font-size: 0.75rem;
    }

    .badge-no-schedule {
        background: #fee2e2;
        color: #991b1b;
        font-size: 0.75rem;
    }

    .action-links {
        display: flex;
        gap: 10px;
        align-items: center;
        flex-wrap: wrap;
    }

    .action-links a {
        color: #2563eb;
        text-decoration: none;
        font-weight: 500;
        font-size: 0.9rem;
        transition: all 0.3s ease;
        padding: 6px 12px;
        border-radius: 6px;
    }

    .action-links a:hover {
        background: #eff6ff;
        color: #1e40af;
    }

    .action-links a.delete-link {
        color: #dc2626;
    }

    .action-links a.delete-link:hover {
        background: #fee2e2;
        color: #991b1b;
    }

    .action-links a.schedule-link {
        color: #7c3aed;
    }

    .action-links a.schedule-link:hover {
        background: #f3e8ff;
        color: #6b21a8;
    }

    .action-separator {
        color: #d1d5db;
    }

    .empty-state {
        text-align: center;
        padding: 60px 20px;
        color: #6b7280;
    }

    .empty-state-icon {
        font-size: 4rem;
        margin-bottom: 20px;
        opacity: 0.5;
    }

    .empty-state h3 {
        color: #374151;
        font-size: 1.3rem;
        margin-bottom: 10px;
    }

    .empty-state p {
        color: #6b7280;
        margin-bottom: 25px;
    }

    @media (max-width: 768px) {
        .page-header {
            flex-direction: column;
            align-items: flex-start;
        }

        .page-header h2 {
            font-size: 1.5rem;
        }

        .header-actions {
            width: 100%;
        }

        .btn-primary,
        .btn-secondary {
            width: 100%;
            justify-content: center;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            font-size: 0.85rem;
        }

        table th,
        table td {
            padding: 12px 15px;
        }

        .action-links {
            flex-direction: column;
            gap: 5px;
            align-items: flex-start;
        }

        .action-separator {
            display: none;
        }
    }
</style>

<div class="page-container">
    <div class="page-header">
        <h2>
            <span>📚</span>
            <span>Manage Courses</span>
        </h2>
        <div class="header-actions">
            <a href="add_course.php" class="btn-primary">
                <span>➕</span>
                <span>Add New Course</span>
            </a>
            <a href="manage_schedules.php" class="btn-secondary">
                <span>📅</span>
                <span>Manage Schedules</span>
            </a>
        </div>
    </div>

    <div class="table-wrapper">
        <div class="table-header">
            <h3>
                <span>📋</span>
                <span>All Courses</span>
            </h3>
        </div>

        <?php if (mysqli_num_rows($res) > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Code</th>
                        <th>Name</th>
                        <th>Credit</th>
                        <th>Semester</th>
                        <th>Difficulty</th>
                        <th>Schedule</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($res)): ?>
                        <tr>
                            <td><?php echo e($row['id']); ?></td>
                            <td><strong><?php echo e($row['course_code']); ?></strong></td>
                            <td><?php echo e($row['course_name']); ?></td>
                            <td><?php echo e($row['credit_hours']); ?> hrs</td>
                            <td><span class="badge badge-semester"><?php echo e($row['semester']); ?></span></td>
                            <td><span class="badge badge-difficulty-<?php echo ucfirst(e($row['difficulty'])); ?>"><?php echo e($row['difficulty']); ?></span></td>
                            <td>
                                <?php if ($row['schedule_count'] > 0): ?>
                                    <span class="badge badge-schedule">✓ <?php echo $row['schedule_count']; ?> slot(s)</span>
                                <?php else: ?>
                                    <span class="badge badge-no-schedule">✗ No schedule</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="action-links">
                                    <a href="edit_course.php?id=<?php echo $row['id']; ?>">✏️ Edit</a>
                                    <span class="action-separator">|</span>
                                    <a href="edit_schedule.php?course_id=<?php echo $row['id']; ?>" class="schedule-link">📅 Schedule</a>
                                    <span class="action-separator">|</span>
                                    <a href="delete_course.php?id=<?php echo $row['id']; ?>" class="delete-link" onclick="return confirm('Are you sure you want to delete this course?')">🗑️ Delete</a>
                                </div>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="empty-state">
                <div class="empty-state-icon">📚</div>
                <h3>No Courses Found</h3>
                <p>Get started by adding your first course to the system.</p>
                <a href="add_course.php" class="btn-primary">
                    <span>➕</span>
                    <span>Add Your First Course</span>
                </a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>