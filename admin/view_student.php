<?php
// admin/view_student.php
require_once __DIR__ . '/../includes/auth_middleware.php';
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../includes/header.php';

$id = (int)($_GET['id'] ?? 0);
if (!$id) {
    flash_set('error', 'Invalid student');
    redirect('/course_advisor/admin/manage_students.php');
}

$res = mysqli_query($conn, "SELECT id, name, email, created_at FROM users WHERE id=$id AND role='student' LIMIT 1");
$stu = mysqli_fetch_assoc($res);
if (!$stu) {
    flash_set('error', 'Student not found');
    redirect('/course_advisor/admin/manage_students.php');
}

// fetch grades
$grades = mysqli_query($conn, "
    SELECT g.*, c.course_code, c.course_name 
    FROM grades g JOIN courses c ON g.course_id = c.id
    WHERE g.student_id = $id ORDER BY g.semester_completed
");

// fetch enrollments
$enr = mysqli_query($conn, "
    SELECT e.*, c.course_code, c.course_name, e.semester_selected
    FROM enrollments e JOIN courses c ON e.course_id = c.id
    WHERE e.student_id = $id
");

$total_grades = mysqli_num_rows($grades);
$total_enrollments = mysqli_num_rows($enr);
?>

<style>
    .container {
        max-width: 1200px;
        margin: 2rem auto;
        padding: 0 1.5rem;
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

    .profile-header {
        background: linear-gradient(135deg, #3b82f6, #2563eb);
        color: white;
        padding: 2rem;
        border-radius: 12px;
        margin-bottom: 2rem;
        box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
    }

    .profile-header h2 {
        margin: 0 0 0.5rem 0;
        font-size: 1.75rem;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .profile-header h2 svg {
        width: 32px;
        height: 32px;
    }

    .profile-info {
        display: flex;
        gap: 2rem;
        flex-wrap: wrap;
        margin-top: 1rem;
    }

    .info-item {
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .info-item svg {
        width: 18px;
        height: 18px;
        opacity: 0.9;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1rem;
        margin-bottom: 2rem;
    }

    .stat-card {
        background: white;
        padding: 1.5rem;
        border-radius: 10px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
    }

    .stat-card h4 {
        margin: 0 0 0.5rem 0;
        font-size: 0.875rem;
        color: #64748b;
        text-transform: uppercase;
        font-weight: 600;
    }

    .stat-card .stat-value {
        font-size: 2rem;
        font-weight: 700;
        color: #1e293b;
    }

    .section {
        margin-bottom: 2rem;
    }

    .section-header {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        margin-bottom: 1rem;
    }

    .section-header h3 {
        margin: 0;
        font-size: 1.5rem;
        color: #1e293b;
    }

    .section-header svg {
        width: 24px;
        height: 24px;
        color: #3b82f6;
    }

    .table-card {
        background: white;
        border-radius: 12px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        overflow: hidden;
        border: 1px solid #e2e8f0;
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    thead {
        background: linear-gradient(135deg, #f8fafc, #f1f5f9);
    }

    th {
        padding: 1rem 1.5rem;
        text-align: left;
        font-weight: 700;
        font-size: 0.875rem;
        color: #475569;
        text-transform: uppercase;
    }

    tbody tr {
        border-bottom: 1px solid #f1f5f9;
        transition: background 0.2s;
    }

    tbody tr:hover {
        background: #f8fafc;
    }

    tbody tr:last-child {
        border-bottom: none;
    }

    td {
        padding: 1rem 1.5rem;
        color: #334155;
    }

    .course-code {
        font-weight: 700;
        color: #1e293b;
    }

    .grade-badge {
        display: inline-block;
        padding: 0.25rem 0.75rem;
        border-radius: 6px;
        font-weight: 600;
        font-size: 0.875rem;
    }

    .grade-A {
        background: #dcfce7;
        color: #166534;
    }

    .grade-B {
        background: #dbeafe;
        color: #1e40af;
    }

    .grade-C {
        background: #fef3c7;
        color: #92400e;
    }

    .grade-D {
        background: #fed7aa;
        color: #9a3412;
    }

    .grade-F {
        background: #fee2e2;
        color: #991b1b;
    }

    .empty-state {
        text-align: center;
        padding: 3rem 2rem;
        color: #64748b;
    }

    .empty-state svg {
        width: 48px;
        height: 48px;
        margin: 0 auto 1rem;
        color: #cbd5e1;
    }

    .empty-state p {
        margin: 0;
        font-size: 0.95rem;
    }

    @media (max-width: 768px) {
        .profile-header {
            padding: 1.5rem;
        }

        .profile-header h2 {
            font-size: 1.25rem;
        }

        th,
        td {
            padding: 0.75rem 1rem;
            font-size: 0.875rem;
        }
    }
</style>

<div class="container">
    <a href="manage_students.php" class="back-link">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
        </svg>
        Back to Students
    </a>

    <div class="profile-header">
        <h2>
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
            </svg>
            <?php echo e($stu['name']); ?>
        </h2>
        <div class="profile-info">
            <div class="info-item">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                </svg>
                <?php echo e($stu['email']); ?>
            </div>
            <div class="info-item">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                </svg>
                Joined <?php echo date('M d, Y', strtotime($stu['created_at'])); ?>
            </div>
            <div class="info-item">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                </svg>
                ID: #<?php echo $stu['id']; ?>
            </div>
        </div>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <h4>Completed Courses</h4>
            <div class="stat-value"><?php echo $total_grades; ?></div>
        </div>
        <div class="stat-card">
            <h4>Planned Courses</h4>
            <div class="stat-value"><?php echo $total_enrollments; ?></div>
        </div>
    </div>

    <div class="section">
        <div class="section-header">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"></path>
            </svg>
            <h3>Academic Grades</h3>
        </div>

        <?php if ($total_grades > 0): ?>
            <div class="table-card">
                <table>
                    <thead>
                        <tr>
                            <th>Course</th>
                            <th>Semester Completed</th>
                            <th>Grade</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        mysqli_data_seek($grades, 0);
                        while ($g = mysqli_fetch_assoc($grades)):
                            $grade = $g['grade'];
                            $gradeClass = 'grade-' . substr($grade, 0, 1);
                        ?>
                            <tr>
                                <td>
                                    <span class="course-code"><?php echo e($g['course_code']); ?></span>
                                    — <?php echo e($g['course_name']); ?>
                                </td>
                                <td>Semester <?php echo e($g['semester_completed']); ?></td>
                                <td><span class="grade-badge <?php echo $gradeClass; ?>"><?php echo e($grade); ?></span></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="table-card">
                <div class="empty-state">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    <p>No grades recorded yet.</p>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <div class="section">
        <div class="section-header">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
            </svg>
            <h3>Planned Enrollments</h3>
        </div>

        <?php if ($total_enrollments > 0): ?>
            <div class="table-card">
                <table>
                    <thead>
                        <tr>
                            <th>Course</th>
                            <th>Semester Selected</th>
                            <th>Planned At</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        mysqli_data_seek($enr, 0);
                        while ($e = mysqli_fetch_assoc($enr)):
                        ?>
                            <tr>
                                <td>
                                    <span class="course-code"><?php echo e($e['course_code']); ?></span>
                                    — <?php echo e($e['course_name']); ?>
                                </td>
                                <td>Semester <?php echo e($e['semester_selected']); ?></td>
                                <td><?php echo date('M d, Y', strtotime($e['created_at'])); ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="table-card">
                <div class="empty-state">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                    </svg>
                    <p>No planned enrollments yet.</p>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>