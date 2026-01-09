<?php
// admin/edit_course.php
require_once __DIR__ . '/../includes/auth_middleware.php';
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../includes/header.php';

$id = (int)($_GET['id'] ?? 0);
if (!$id) {
    flash_set('error', 'Invalid course id.');
    redirect('/course_advisor/admin/manage_courses.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $code = mysqli_real_escape_string($conn, $_POST['course_code']);
    $name = mysqli_real_escape_string($conn, $_POST['course_name']);
    $credits = (int)$_POST['credit_hours'];
    $semester = (int)$_POST['semester'];
    $difficulty = mysqli_real_escape_string($conn, $_POST['difficulty']);

    $sql = "UPDATE courses SET course_code='$code', course_name='$name', credit_hours=$credits, semester=$semester, difficulty='$difficulty' WHERE id=$id";
    if (mysqli_query($conn, $sql)) {
        flash_set('success', 'Course updated.');
        redirect('/course_advisor/admin/manage_courses.php');
    } else {
        flash_set('error', 'Error: ' . mysqli_error($conn));
    }
}

$res = mysqli_query($conn, "SELECT * FROM courses WHERE id=$id LIMIT 1");
$course = mysqli_fetch_assoc($res);
if (!$course) {
    flash_set('error', 'Course not found.');
    redirect('/course_advisor/admin/manage_courses.php');
}
?>

<style>
    .edit-course-container {
        max-width: 800px;
        margin: 2rem auto;
        padding: 0 1.5rem;
    }

    .page-header {
        margin-bottom: 2rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 1rem;
    }

    .page-header-content h2 {
        font-size: 2rem;
        font-weight: 700;
        color: #1e293b;
        margin: 0 0 0.5rem 0;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .page-header-content p {
        color: #64748b;
        font-size: 1rem;
        margin: 0;
    }

    .course-badge {
        display: inline-flex;
        align-items: center;
        padding: 0.5rem 1rem;
        background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%);
        border: 1px solid #bae6fd;
        border-radius: 8px;
        color: #0369a1;
        font-weight: 600;
        font-size: 0.9rem;
    }

    .back-link {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        color: #64748b;
        text-decoration: none;
        font-size: 0.95rem;
        transition: color 0.2s;
        padding: 0.5rem 0;
    }

    .back-link:hover {
        color: #3b82f6;
    }

    .back-link svg {
        width: 18px;
        height: 18px;
    }

    .form-card {
        background: white;
        border-radius: 12px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        padding: 2rem;
        border: 1px solid #e2e8f0;
    }

    .form-header {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        padding-bottom: 1.5rem;
        margin-bottom: 1.5rem;
        border-bottom: 2px solid #e2e8f0;
    }

    .form-header svg {
        width: 24px;
        height: 24px;
        color: #3b82f6;
    }

    .form-header h3 {
        margin: 0;
        font-size: 1.25rem;
        color: #334155;
        font-weight: 600;
    }

    .form-grid {
        display: grid;
        gap: 1.5rem;
    }

    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1.5rem;
    }

    .form-group {
        display: flex;
        flex-direction: column;
    }

    .form-group label {
        font-weight: 600;
        color: #334155;
        margin-bottom: 0.5rem;
        font-size: 0.95rem;
        display: flex;
        align-items: center;
        gap: 0.25rem;
    }

    .required-star {
        color: #ef4444;
        font-size: 1rem;
    }

    .form-group input,
    .form-group select {
        padding: 0.75rem 1rem;
        border: 2px solid #e2e8f0;
        border-radius: 8px;
        font-size: 1rem;
        transition: all 0.2s;
        background-color: #f8fafc;
    }

    .form-group input:focus,
    .form-group select:focus {
        outline: none;
        border-color: #3b82f6;
        background-color: white;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    }

    .form-group input:hover,
    .form-group select:hover {
        border-color: #cbd5e1;
    }

    .difficulty-select {
        position: relative;
    }

    .difficulty-select select {
        appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%23334155'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M19 9l-7 7-7-7'%3E%3C/path%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 0.75rem center;
        background-size: 1.25rem;
        padding-right: 2.5rem;
        text-transform: capitalize;
    }

    .info-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.25rem;
        font-size: 0.85rem;
        color: #64748b;
        margin-top: 0.25rem;
    }

    .info-badge svg {
        width: 14px;
        height: 14px;
    }

    .form-actions {
        display: flex;
        gap: 1rem;
        margin-top: 2rem;
        padding-top: 1.5rem;
        border-top: 1px solid #e2e8f0;
    }

    .btn {
        padding: 0.75rem 1.5rem;
        border-radius: 8px;
        font-weight: 600;
        font-size: 1rem;
        cursor: pointer;
        transition: all 0.2s;
        border: none;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        justify-content: center;
    }

    .btn svg {
        width: 18px;
        height: 18px;
    }

    .btn-primary {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: white;
        flex: 1;
    }

    .btn-primary:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.4);
    }

    .btn-secondary {
        background: white;
        color: #64748b;
        border: 2px solid #e2e8f0;
    }

    .btn-secondary:hover {
        background: #f8fafc;
        border-color: #cbd5e1;
        color: #334155;
    }

    .alert-info {
        background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
        border: 1px solid #fcd34d;
        border-left: 4px solid #f59e0b;
        padding: 1rem 1.25rem;
        border-radius: 8px;
        margin-bottom: 1.5rem;
        display: flex;
        align-items: start;
        gap: 0.75rem;
    }

    .alert-info svg {
        width: 20px;
        height: 20px;
        color: #d97706;
        flex-shrink: 0;
        margin-top: 2px;
    }

    .alert-info p {
        margin: 0;
        color: #92400e;
        font-size: 0.95rem;
        line-height: 1.5;
    }

    @media (max-width: 768px) {
        .form-row {
            grid-template-columns: 1fr;
        }

        .form-card {
            padding: 1.5rem;
        }

        .page-header {
            flex-direction: column;
            align-items: flex-start;
        }

        .page-header-content h2 {
            font-size: 1.5rem;
        }

        .form-actions {
            flex-direction: column-reverse;
        }

        .btn {
            width: 100%;
        }
    }
</style>

<div class="edit-course-container">
    <a href="manage_courses.php" class="back-link">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
        </svg>
        Back to Manage Courses
    </a>

    <div class="page-header">
        <div class="page-header-content">
            <h2>
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width: 32px; height: 32px;">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                </svg>
                Edit Course
            </h2>
            <p>Update course information and settings</p>
        </div>
        <div class="course-badge">
            ID: <?php echo e($course['id']); ?>
        </div>
    </div>

    <div class="alert-info">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
        </svg>
        <p>
            <strong>Note:</strong> Changes to this course will affect all students who have this course in their academic plan. Make sure all information is accurate before saving.
        </p>
    </div>

    <div class="form-card">
        <div class="form-header">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
            </svg>
            <h3>Course Details</h3>
        </div>

        <form method="post">
            <div class="form-grid">
                <!-- Course Code and Name -->
                <div class="form-row">
                    <div class="form-group">
                        <label for="course_code">
                            Course Code
                            <span class="required-star">*</span>
                        </label>
                        <input
                            type="text"
                            id="course_code"
                            name="course_code"
                            value="<?php echo e($course['course_code']); ?>"
                            placeholder="e.g., CS101"
                            required>
                        <span class="info-badge">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                            </svg>
                            Unique identifier for this course
                        </span>
                    </div>

                    <div class="form-group">
                        <label for="course_name">
                            Course Name
                            <span class="required-star">*</span>
                        </label>
                        <input
                            type="text"
                            id="course_name"
                            name="course_name"
                            value="<?php echo e($course['course_name']); ?>"
                            placeholder="e.g., Introduction to Programming"
                            required>
                    </div>
                </div>

                <!-- Credit Hours and Semester -->
                <div class="form-row">
                    <div class="form-group">
                        <label for="credit_hours">
                            Credit Hours
                            <span class="required-star">*</span>
                        </label>
                        <input
                            type="number"
                            id="credit_hours"
                            name="credit_hours"
                            value="<?php echo e($course['credit_hours']); ?>"
                            min="1"
                            max="6"
                            required>
                        <span class="info-badge">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            Typically 1-6 credits
                        </span>
                    </div>

                    <div class="form-group">
                        <label for="semester">
                            Recommended Semester
                            <span class="required-star">*</span>
                        </label>
                        <input
                            type="number"
                            id="semester"
                            name="semester"
                            value="<?php echo e($course['semester']); ?>"
                            min="1"
                            max="12"
                            required>
                        <span class="info-badge">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                            Semester 1-12
                        </span>
                    </div>
                </div>

                <!-- Difficulty -->
                <div class="form-group difficulty-select">
                    <label for="difficulty">
                        Difficulty Level
                        <span class="required-star">*</span>
                    </label>
                    <select id="difficulty" name="difficulty" required>
                        <option value="easy" <?php echo $course['difficulty'] == 'easy' ? 'selected' : ''; ?>>Easy</option>
                        <option value="medium" <?php echo $course['difficulty'] == 'medium' ? 'selected' : ''; ?>>Medium</option>
                        <option value="hard" <?php echo $course['difficulty'] == 'hard' ? 'selected' : ''; ?>>Hard</option>
                    </select>
                    <span class="info-badge">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                        </svg>
                        Helps students plan their workload effectively
                    </span>
                </div>
            </div>

            <div class="form-actions">
                <button type="button" class="btn btn-secondary" onclick="window.location.href='manage_courses.php'">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                    Cancel
                </button>
                <button type="submit" class="btn btn-primary">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                    Save Changes
                </button>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>