<?php
session_start();
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../includes/functions.php';

require_student();

$student_id = $_SESSION['student_id'];

// Fetch courses the student has NOT entered grades for yet
$stmt = $conn->prepare("
    SELECT c.id, c.course_name 
    FROM courses c
    WHERE c.id NOT IN (
        SELECT course_id FROM completed_courses WHERE student_id = ?
    )
");

$stmt->bind_param("i", $student_id);
$stmt->execute();
$result = $stmt->get_result();

$available_courses = [];
while ($row = $result->fetch_assoc()) {
    $available_courses[] = $row;
}
$stmt->close();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $course_id = intval($_POST['course_id']);
    $grade = intval($_POST['grade']);

    // ✅ Validate grade
    if ($grade < 0 || $grade > 100) {
        flash_set("error", "Please enter marks between 0 and 100.");
        redirect("enter_previous_semester.php");
    }

    // ✅ Use prepared statement to insert grade
    $stmt = $conn->prepare("
        INSERT INTO completed_courses (student_id, course_id, grade, semester)
        VALUES (?, ?, ?, ?)
    ");
    $semester = 1; // previous semester
    $stmt->bind_param("iiii", $student_id, $course_id, $grade, $semester);
    $stmt->execute();
    $stmt->close();

    flash_set("success", "Grade saved successfully!");
    redirect("enter_previous_semester.php");
}
?>

<?php include '../includes/header.php'; ?>

<style>
    .container {
        max-width: 700px;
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

    .page-header {
        margin-bottom: 2rem;
    }

    .page-header h2 {
        font-size: 2rem;
        color: #1e293b;
        margin: 0 0 0.5rem 0;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .page-header h2 svg {
        width: 32px;
        height: 32px;
        color: #8b5cf6;
    }

    .page-header p {
        color: #64748b;
        font-size: 1rem;
        margin: 0;
    }

    .info-banner {
        background: linear-gradient(135deg, #fef3c7, #fde68a);
        border: 1px solid #fcd34d;
        border-left: 4px solid #f59e0b;
        padding: 1rem 1.25rem;
        border-radius: 10px;
        margin-bottom: 2rem;
        display: flex;
        align-items: start;
        gap: 0.75rem;
    }

    .info-banner svg {
        width: 20px;
        height: 20px;
        color: #d97706;
        flex-shrink: 0;
        margin-top: 2px;
    }

    .info-banner p {
        margin: 0;
        color: #92400e;
        font-size: 0.95rem;
        line-height: 1.5;
    }

    .form-card {
        background: white;
        border-radius: 16px;
        padding: 2.5rem;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        border: 1px solid #e2e8f0;
    }

    .form-group {
        margin-bottom: 2rem;
    }

    .form-group label {
        display: block;
        font-weight: 600;
        color: #334155;
        margin-bottom: 0.75rem;
        font-size: 1rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .form-group label svg {
        width: 18px;
        height: 18px;
        color: #8b5cf6;
    }

    select,
    input[type="number"] {
        width: 100%;
        padding: 1rem 1.25rem;
        border: 2px solid #e2e8f0;
        border-radius: 10px;
        font-size: 1rem;
        transition: all 0.2s;
        background: #f8fafc;
        appearance: none;
    }

    select {
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%23334155'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M19 9l-7 7-7-7'%3E%3C/path%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 1rem center;
        background-size: 1.25rem;
        padding-right: 3rem;
    }

    select:focus,
    input[type="number"]:focus {
        outline: none;
        border-color: #8b5cf6;
        background: white;
        box-shadow: 0 0 0 3px rgba(139, 92, 246, 0.1);
    }

    select:hover,
    input[type="number"]:hover {
        border-color: #cbd5e1;
    }

    .helper-text {
        color: #64748b;
        font-size: 0.875rem;
        margin-top: 0.5rem;
        display: flex;
        align-items: center;
        gap: 0.375rem;
    }

    .helper-text svg {
        width: 14px;
        height: 14px;
    }

    .grade-scale {
        display: flex;
        gap: 0.75rem;
        flex-wrap: wrap;
        margin-top: 1rem;
    }

    .grade-item {
        display: flex;
        align-items: center;
        gap: 0.375rem;
        font-size: 0.875rem;
    }

    .grade-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
    }

    .grade-dot.a {
        background: #10b981;
    }

    .grade-dot.b {
        background: #3b82f6;
    }

    .grade-dot.c {
        background: #f59e0b;
    }

    .grade-dot.d {
        background: #f97316;
    }

    .grade-dot.f {
        background: #ef4444;
    }

    .form-actions {
        display: flex;
        gap: 1rem;
        margin-top: 2rem;
        padding-top: 2rem;
        border-top: 1px solid #e2e8f0;
    }

    .btn {
        padding: 1rem 2rem;
        border-radius: 10px;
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
        background: linear-gradient(135deg, #8b5cf6, #7c3aed);
        color: white;
        flex: 1;
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(139, 92, 246, 0.4);
    }

    .btn-secondary {
        background: white;
        color: #64748b;
        border: 2px solid #e2e8f0;
    }

    .btn-secondary:hover {
        background: #f8fafc;
        border-color: #cbd5e1;
    }

    .flash-message {
        padding: 1rem 1.25rem;
        border-radius: 10px;
        margin-bottom: 2rem;
        display: flex;
        align-items: center;
        gap: 0.75rem;
        font-size: 0.95rem;
        animation: slideIn 0.3s ease;
    }

    .flash-error {
        background: #fee2e2;
        color: #991b1b;
        border: 1px solid #fecaca;
    }

    .flash-success {
        background: #dcfce7;
        color: #166534;
        border: 1px solid #bbf7d0;
    }

    .flash-message svg {
        width: 20px;
        height: 20px;
        flex-shrink: 0;
    }

    @keyframes slideIn {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @media (max-width: 768px) {
        .form-card {
            padding: 1.5rem;
        }

        .page-header h2 {
            font-size: 1.5rem;
        }

        .form-actions {
            flex-direction: column-reverse;
        }
    }
</style>

<div class="container">
    <a href="dashboard.php" class="back-link">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
        </svg>
        Back to Dashboard
    </a>

    <div class="page-header">
        <h2>
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
            </svg>
            Enter Previous Semester Grades
        </h2>
        <p>Record your completed courses to get personalized recommendations</p>
    </div>

    <?php if (isset($_SESSION['flash_error'])): ?>
        <div class="flash-message flash-error">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <?php echo $_SESSION['flash_error'];
            unset($_SESSION['flash_error']); ?>
        </div>
    <?php endif; ?>

    <?php if (isset($_SESSION['flash_success'])): ?>
        <div class="flash-message flash-success">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <?php echo $_SESSION['flash_success'];
            unset($_SESSION['flash_success']); ?>
        </div>
    <?php endif; ?>

    <?php if (empty($available_courses)): ?>
        <div class="info-banner">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <p><strong>All caught up!</strong> You've already entered grades for all available courses.</p>
        </div>
    <?php else: ?>
        <div class="info-banner">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <p><strong>Tip:</strong> Enter grades for courses you've already completed. This helps our system recommend the best courses for you!</p>
        </div>

        <div class="form-card">
            <form method="post">
                <div class="form-group">
                    <label for="course_id">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                        </svg>
                        Select Course
                    </label>
                    <select name="course_id" id="course_id" required>
                        <option value="">Choose a course you've completed...</option>
                        <?php foreach ($available_courses as $c): ?>
                            <option value="<?= e($c['id']) ?>"><?= e($c['course_name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <div class="helper-text">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        Only showing courses you haven't graded yet
                    </div>
                </div>

                <div class="form-group">
                    <label for="grade">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                        </svg>
                        Enter Marks (0–100)
                    </label>
                    <input type="number" id="grade" name="grade" min="0" max="100" placeholder="e.g., 85" required>
                    <div class="helper-text">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        Enter a percentage score between 0 and 100
                    </div>
                    <div class="grade-scale">
                        <div class="grade-item"><span class="grade-dot a"></span> 90-100: A</div>
                        <div class="grade-item"><span class="grade-dot b"></span> 80-89: B</div>
                        <div class="grade-item"><span class="grade-dot c"></span> 70-79: C</div>
                        <div class="grade-item"><span class="grade-dot d"></span> 60-69: D</div>
                        <div class="grade-item"><span class="grade-dot f"></span> 0-59: F</div>
                    </div>
                </div>

                <div class="form-actions">
                    <a href="dashboard.php" class="btn btn-secondary">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                        Cancel
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        Save Grade
                    </button>
                </div>
            </form>
        </div>
    <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>