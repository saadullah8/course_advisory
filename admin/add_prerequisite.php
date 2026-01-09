<?php
// admin/add_prerequisite.php
require_once __DIR__ . '/../includes/auth_middleware.php';
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../includes/header.php';

$courses = mysqli_query($conn, "SELECT id, course_code, course_name FROM courses ORDER BY course_code");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $course_id = (int)$_POST['course_id'];
    $pre_id = (int)$_POST['prerequisite_id'];

    if ($course_id === $pre_id) {
        flash_set('error', 'A course cannot be its own prerequisite.');
        redirect('/course_advisor/admin/add_prerequisite.php');
    }

    // check duplicate
    $check = mysqli_query($conn, "SELECT id FROM prerequisites WHERE course_id=$course_id AND prerequisite_id=$pre_id");
    if (mysqli_num_rows($check)) {
        flash_set('error', 'Prerequisite already exists.');
        redirect('/course_advisor/admin/add_prerequisite.php');
    }

    mysqli_query($conn, "INSERT INTO prerequisites (course_id, prerequisite_id) VALUES ($course_id, $pre_id)");
    flash_set('success', 'Prerequisite added.');
    redirect('/course_advisor/admin/manage_prerequisites.php');
}
?>

<style>
    .page-container {
        max-width: 800px;
        margin: 0 auto;
        padding: 30px 20px;
    }

    .page-header {
        margin-bottom: 30px;
    }

    .page-header h2 {
        color: #1f2937;
        font-size: 2rem;
        font-weight: 700;
        margin: 0 0 10px 0;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .breadcrumb {
        display: flex;
        gap: 8px;
        align-items: center;
        font-size: 0.9rem;
        color: #6b7280;
    }

    .breadcrumb a {
        color: #2563eb;
        text-decoration: none;
        transition: color 0.3s ease;
    }

    .breadcrumb a:hover {
        color: #1e40af;
    }

    .form-card {
        background: white;
        border-radius: 15px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        overflow: hidden;
    }

    .form-header {
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        padding: 25px 30px;
        border-bottom: 2px solid #e2e8f0;
    }

    .form-header h3 {
        margin: 0;
        color: #334155;
        font-size: 1.2rem;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .form-header p {
        margin: 8px 0 0 0;
        color: #64748b;
        font-size: 0.9rem;
    }

    .form-body {
        padding: 35px 30px;
    }

    .form-group {
        margin-bottom: 25px;
    }

    .form-group label {
        display: block;
        font-weight: 600;
        color: #374151;
        margin-bottom: 10px;
        font-size: 0.95rem;
    }

    .form-group label .required {
        color: #dc2626;
        margin-left: 3px;
    }

    .form-group select {
        width: 100%;
        padding: 12px 16px;
        border: 2px solid #e5e7eb;
        border-radius: 10px;
        font-size: 0.95rem;
        font-family: inherit;
        color: #374151;
        background: white;
        transition: all 0.3s ease;
        cursor: pointer;
    }

    .form-group select:focus {
        outline: none;
        border-color: #3b82f6;
        box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
    }

    .form-group select option {
        padding: 10px;
    }

    .info-box {
        background: #eff6ff;
        border-left: 4px solid #3b82f6;
        padding: 15px 18px;
        border-radius: 8px;
        margin-bottom: 25px;
    }

    .info-box-icon {
        font-size: 1.1rem;
        margin-right: 8px;
    }

    .info-box p {
        margin: 0;
        color: #1e40af;
        font-size: 0.9rem;
        line-height: 1.5;
    }

    .form-actions {
        display: flex;
        gap: 15px;
        padding-top: 10px;
    }

    .btn {
        padding: 14px 28px;
        border-radius: 10px;
        font-weight: 600;
        font-size: 1rem;
        border: none;
        cursor: pointer;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        text-decoration: none;
        font-family: inherit;
    }

    .btn-primary {
        background: linear-gradient(135deg, #2563eb 0%, #3b82f6 100%);
        color: white;
        flex: 1;
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(37, 99, 235, 0.4);
    }

    .btn-secondary {
        background: #f3f4f6;
        color: #374151;
        border: 2px solid #e5e7eb;
    }

    .btn-secondary:hover {
        background: #e5e7eb;
        border-color: #d1d5db;
    }

    .prerequisite-flow {
        display: flex;
        align-items: center;
        gap: 15px;
        padding: 20px;
        background: #f9fafb;
        border-radius: 10px;
        margin-bottom: 25px;
    }

    .flow-box {
        flex: 1;
        background: white;
        padding: 15px;
        border-radius: 8px;
        border: 2px solid #e5e7eb;
        text-align: center;
        font-weight: 600;
        color: #6b7280;
    }

    .flow-arrow {
        font-size: 1.5rem;
        color: #3b82f6;
    }

    @media (max-width: 768px) {
        .page-container {
            padding: 20px 15px;
        }

        .page-header h2 {
            font-size: 1.5rem;
        }

        .form-body {
            padding: 25px 20px;
        }

        .form-actions {
            flex-direction: column;
        }

        .btn {
            width: 100%;
            justify-content: center;
        }

        .prerequisite-flow {
            flex-direction: column;
        }

        .flow-arrow {
            transform: rotate(90deg);
        }
    }
</style>

<div class="page-container">
    <div class="page-header">
        <h2>
            <span>🔗</span>
            <span>Add Prerequisite</span>
        </h2>
        <div class="breadcrumb">
            <a href="manage_prerequisites.php">Prerequisites</a>
            <span>→</span>
            <span>Add New</span>
        </div>
    </div>

    <div class="form-card">
        <div class="form-header">
            <h3>
                <span>➕</span>
                <span>Create Prerequisite Relationship</span>
            </h3>
            <p>Define which course must be completed before another course can be taken</p>
        </div>

        <div class="form-body">
            <div class="info-box">
                <p>
                    <span class="info-box-icon">💡</span>
                    <strong>How it works:</strong> A prerequisite course must be successfully completed before a student can enroll in the main course.
                </p>
            </div>

            <div class="prerequisite-flow">
                <div class="flow-box">Prerequisite Course</div>
                <div class="flow-arrow">→</div>
                <div class="flow-box">Main Course</div>
            </div>

            <form method="post">
                <div class="form-group">
                    <label>
                        Course
                        <span class="required">*</span>
                    </label>
                    <select name="course_id" required>
                        <option value="">-- Select Course --</option>
                        <?php while ($c = mysqli_fetch_assoc($courses)): ?>
                            <option value="<?php echo $c['id']; ?>"><?php echo e($c['course_code'] . ' — ' . $c['course_name']); ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <?php
                // reload course list for prerequisites select
                mysqli_data_seek($courses, 0);
                ?>
                <div class="form-group">
                    <label>
                        Prerequisite Course
                        <span class="required">*</span>
                    </label>
                    <select name="prerequisite_id" required>
                        <option value="">-- Select Prerequisite --</option>
                        <?php while ($c = mysqli_fetch_assoc($courses)): ?>
                            <option value="<?php echo $c['id']; ?>"><?php echo e($c['course_code'] . ' — ' . $c['course_name']); ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        <span>✓</span>
                        <span>Add Prerequisite</span>
                    </button>
                    <a href="manage_prerequisites.php" class="btn btn-secondary">
                        <span>✕</span>
                        <span>Cancel</span>
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>