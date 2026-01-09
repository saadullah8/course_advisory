<?php
session_start();

// ================== BOOTSTRAP ==================
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../functions.php';

// Check if database connection exists
if (!isset($conn) || $conn === null) {
    die("Database connection error. Please contact administrator.");
}

// ================== AUTH ==================
if (!isset($_SESSION['student_id'])) {
    redirect('login.php');
}

$student_id   = (int) $_SESSION['student_id'];
$student_name = isset($_SESSION['student_name']) ? e($_SESSION['student_name']) : 'Student';

// ================== HELPERS ==================
function marksToGradePoint(float $marks): float
{
    if ($marks >= 80) return 4.0;
    if ($marks >= 75) return 3.9;
    if ($marks >= 70) return 3.8;
    if ($marks >= 65) return 3.7;
    if ($marks >= 60) return 3.6;
    if ($marks >= 55) return 3.5;
    if ($marks >= 50) return 2.0;
    return 0.0;
}

function getLetterGrade(float $marks): string
{
    if ($marks >= 80) return 'A';
    if ($marks >= 75) return 'A-';
    if ($marks >= 70) return 'B+';
    if ($marks >= 65) return 'B';
    if ($marks >= 60) return 'B-';
    if ($marks >= 55) return 'C+';
    if ($marks >= 50) return 'C';
    return 'F';
}

// ================== STATE ==================
$error = '';
$success = '';
$calculated_gpa = null;
$total_credit_hours = 0.0;
$subjects = [];

// ================== POST ==================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['calculate'])) {
    $semester_name = trim($_POST['semester_name'] ?? '');
    $subject_count = max(1, (int)($_POST['subject_count'] ?? 0));

    if ($semester_name === '') {
        $error = 'Please enter semester name';
    } else {
        $total_grade_points = 0.0;
        $total_credit_hours = 0.0;

        for ($i = 1; $i <= $subject_count; $i++) {
            if (!isset($_POST["subject_name_$i"])) continue;

            $subject_name = trim($_POST["subject_name_$i"]);
            $marks        = isset($_POST["marks_$i"]) ? (float)$_POST["marks_$i"] : null;
            $credit_hours = isset($_POST["credit_hours_$i"]) ? (float)$_POST["credit_hours_$i"] : null;

            if ($subject_name === '' || $marks === null || $credit_hours === null) continue;
            if ($marks < 0 || $marks > 100 || $credit_hours <= 0) continue;

            $grade_point  = marksToGradePoint($marks);
            $letter_grade = getLetterGrade($marks);

            $subjects[] = [
                'name'          => $subject_name,
                'marks'         => $marks,
                'credit_hours'  => $credit_hours,
                'grade_point'   => $grade_point,
                'letter_grade'  => $letter_grade,
            ];

            $total_credit_hours += $credit_hours;
            $total_grade_points += ($grade_point * $credit_hours);
        }

        if ($total_credit_hours <= 0 || count($subjects) === 0) {
            $error = 'Please enter valid data for at least one subject';
        } else {
            $calculated_gpa = $total_grade_points / $total_credit_hours;
            $success = 'GPA calculated successfully!';
        }
    }
}

// History section removed - GPA is not saved to database
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>GPA Calculator - University of Sargodha</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
            position: relative;
        }

        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('data:image/svg+xml,<svg width="100" height="100" xmlns="http://www.w3.org/2000/svg"><defs><pattern id="grid" width="50" height="50" patternUnits="userSpaceOnUse"><path d="M 50 0 L 0 0 0 50" fill="none" stroke="rgba(255,255,255,0.05)" stroke-width="1"/></pattern></defs><rect width="100" height="100" fill="url(%23grid)"/></svg>');
            pointer-events: none;
            z-index: 0;
        }

        .container {
            max-width: 1100px;
            margin: 0 auto;
            position: relative;
            z-index: 1;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: white;
            text-decoration: none;
            margin-bottom: 20px;
            font-size: 15px;
            font-weight: 500;
            padding: 10px 16px;
            background: rgba(255, 255, 255, 0.15);
            border-radius: 8px;
            backdrop-filter: blur(10px);
            transition: all 0.3s ease;
        }

        .back-link:hover {
            background: rgba(255, 255, 255, 0.25);
            transform: translateX(-4px);
        }

        .header {
            background: white;
            padding: 40px;
            border-radius: 16px;
            text-align: center;
            margin-bottom: 24px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15);
        }

        .header h1 {
            color: #667eea;
            margin-bottom: 8px;
            font-size: 32px;
            font-weight: 700;
        }

        .header p {
            color: #666;
            font-size: 16px;
            font-weight: 400;
        }

        .card {
            background: white;
            padding: 32px;
            border-radius: 16px;
            margin-bottom: 24px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15);
        }

        .card h2,
        .card h3 {
            color: #2d3748;
            margin-bottom: 24px;
            font-weight: 600;
        }

        .alert {
            padding: 16px 20px;
            border-radius: 12px;
            margin-bottom: 24px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 12px;
            animation: slideIn 0.3s ease;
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

        .alert::before {
            content: '';
            width: 6px;
            height: 100%;
            position: absolute;
            left: 0;
            top: 0;
            border-radius: 12px 0 0 12px;
        }

        .alert-error {
            background: #fef2f2;
            color: #991b1b;
            border: 1px solid #fecaca;
            position: relative;
            padding-left: 32px;
        }

        .alert-error::before {
            background: #dc2626;
        }

        .alert-success {
            background: #f0fdf4;
            color: #166534;
            border: 1px solid #bbf7d0;
            position: relative;
            padding-left: 32px;
        }

        .alert-success::before {
            background: #16a34a;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #374151;
            font-weight: 500;
            font-size: 14px;
        }

        .form-group input {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #e5e7eb;
            border-radius: 10px;
            font-size: 15px;
            transition: all 0.2s ease;
            font-family: inherit;
        }

        .form-group input:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .subjects-container {
            margin: 24px 0;
        }

        .subject-row {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr auto;
            gap: 16px;
            margin-bottom: 16px;
            align-items: end;
            padding: 20px;
            background: #f9fafb;
            border-radius: 12px;
            border: 2px solid transparent;
            transition: all 0.2s ease;
        }

        .subject-row:hover {
            border-color: #e5e7eb;
            background: #fff;
        }

        .btn-group {
            display: flex;
            gap: 12px;
            margin-top: 24px;
            flex-wrap: wrap;
        }

        .btn {
            padding: 14px 28px;
            border: none;
            border-radius: 10px;
            font-size: 15px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-weight: 600;
            font-family: inherit;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.5);
        }

        .btn-secondary {
            background: #6b7280;
            color: white;
            box-shadow: 0 4px 15px rgba(107, 114, 128, 0.3);
        }

        .btn-secondary:hover {
            background: #4b5563;
            transform: translateY(-2px);
        }

        .btn-danger {
            background: #ef4444;
            color: white;
            padding: 10px 20px;
            box-shadow: 0 2px 8px rgba(239, 68, 68, 0.3);
        }

        .btn-danger:hover {
            background: #dc2626;
            transform: translateY(-1px);
        }

        .result-box {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 40px;
            border-radius: 16px;
            text-align: center;
            margin-top: 32px;
            box-shadow: 0 10px 40px rgba(102, 126, 234, 0.4);
            animation: scaleIn 0.4s ease;
        }

        @keyframes scaleIn {
            from {
                opacity: 0;
                transform: scale(0.95);
            }

            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        .result-box h2 {
            margin-bottom: 20px;
            color: white;
            font-size: 24px;
        }

        .gpa-value {
            font-size: 64px;
            font-weight: 700;
            margin: 24px 0;
            text-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
        }

        .result-box p {
            font-size: 18px;
            opacity: 0.95;
        }

        .previous-calculations {
            margin-top: 24px;
        }

        .calculation-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px;
            border-bottom: 1px solid #e5e7eb;
            transition: all 0.2s ease;
        }

        .calculation-item:hover {
            background: #f9fafb;
            padding-left: 24px;
        }

        .calculation-item:last-child {
            border-bottom: none;
        }

        .calculation-item h4 {
            color: #1f2937;
            margin-bottom: 6px;
            font-size: 16px;
            font-weight: 600;
        }

        .calculation-item p {
            color: #6b7280;
            font-size: 14px;
        }

        .calculation-gpa {
            font-size: 28px;
            font-weight: 700;
            color: #667eea;
            padding: 8px 16px;
            background: #f0f4ff;
            border-radius: 8px;
        }

        @media (max-width: 768px) {
            .subject-row {
                grid-template-columns: 1fr;
            }

            .btn-group {
                flex-direction: column;
            }

            .btn {
                width: 100%;
                justify-content: center;
            }

            .gpa-value {
                font-size: 48px;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <a href="dashboard.php" class="back-link">
            <span>←</span> Back to Dashboard
        </a>

        <div class="header">
            <h1>🎓 GPA Calculator</h1>
            <p>University of Sargodha Grading System</p>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo e($error); ?></div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo e($success); ?></div>
        <?php endif; ?>

        <div class="card">
            <h2>Calculate Your GPA</h2>

            <form method="POST" id="gpaForm">
                <div class="form-group">
                    <label>Semester Name</label>
                    <input type="text" name="semester_name" placeholder="e.g., Fall 2024" required />
                </div>

                <div class="subjects-container" id="subjectsContainer">
                    <div class="subject-row" id="subject-1">
                        <div class="form-group">
                            <label>Subject Name</label>
                            <input type="text" name="subject_name_1" placeholder="e.g., Data Structures" required />
                        </div>
                        <div class="form-group">
                            <label>Marks (0-100)</label>
                            <input type="number" name="marks_1" min="0" max="100" step="0.01" placeholder="85" required />
                        </div>
                        <div class="form-group">
                            <label>Credit Hours</label>
                            <input type="number" name="credit_hours_1" min="0.5" max="6" step="0.5" placeholder="3" required />
                        </div>
                        <div class="form-group"><label style="opacity:0">Remove</label></div>
                    </div>
                </div>

                <input type="hidden" name="subject_count" id="subjectCount" value="1" />

                <div class="btn-group">
                    <button type="button" class="btn btn-secondary" onclick="addSubject()">
                        + Add Subject
                    </button>
                    <button type="submit" name="calculate" class="btn btn-primary">
                        Calculate GPA
                    </button>
                </div>
            </form>

            <?php if ($calculated_gpa !== null): ?>
                <div class="result-box">
                    <h2>Your Semester GPA</h2>
                    <div class="gpa-value"><?php echo number_format($calculated_gpa, 2); ?></div>
                    <p>Total Credit Hours: <?php echo number_format($total_credit_hours, 1); ?></p>
                </div>
            <?php endif; ?>
        </div>


    </div>

    <script>
        let subjectCount = 1;

        function addSubject() {
            subjectCount++;
            const c = document.getElementById('subjectsContainer');
            const r = document.createElement('div');
            r.className = 'subject-row';
            r.id = 'subject-' + subjectCount;
            r.innerHTML = `
        <div class="form-group"><label>Subject Name</label><input type="text" name="subject_name_${subjectCount}" placeholder="e.g., Database Systems" required></div>
        <div class="form-group"><label>Marks (0-100)</label><input type="number" name="marks_${subjectCount}" min="0" max="100" step="0.01" placeholder="85" required></div>
        <div class="form-group"><label>Credit Hours</label><input type="number" name="credit_hours_${subjectCount}" min="0.5" max="6" step="0.5" placeholder="3" required></div>
        <div class="form-group"><label style="opacity:0">Remove</label><button type="button" class="btn btn-danger" onclick="removeSubject(${subjectCount})">Remove</button></div>`;
            c.appendChild(r);
            document.getElementById('subjectCount').value = subjectCount;
        }

        function removeSubject(id) {
            const r = document.getElementById('subject-' + id);
            if (r) r.remove();
        }
    </script>
</body>

</html>