<?php
session_start();
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../functions.php';
require_once __DIR__ . '/../includes/timetable_functions.php';

// Redirect if student not logged in
if (!isset($_SESSION['student_id'])) redirect('login.php');
$student_id = (int)$_SESSION['student_id'];

// Get semester from query parameter
$semester = isset($_GET['semester']) ? (int)$_GET['semester'] : 0;
if ($semester <= 0) {
    flash_set('error', 'Please select a semester.');
    redirect('choose_courses.php');
}

// Fetch all courses offered in that semester
$courses_q = mysqli_query($conn, "SELECT * FROM courses WHERE semester=$semester ORDER BY course_code");

// Helper: check if student passed a course
function student_passed_course($conn, $student_id, $course_id)
{
    $stmt = $conn->prepare("SELECT grade FROM grades WHERE student_id=? AND course_id=? LIMIT 1");
    $stmt->bind_param("ii", $student_id, $course_id);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($res->num_rows === 0) return false;
    $g = strtoupper($res->fetch_assoc()['grade']);
    return $g !== 'F' && $g !== '';
}

// Helper: compute student's average grade (FIXED VERSION)
function student_avg_score($conn, $student_id)
{
    $map = ['A' => 4.0, 'B' => 3.0, 'C' => 2.0, 'D' => 1.0, 'F' => 0.0];

    $stmt = $conn->prepare("
        SELECT g.grade, c.credit_hours 
        FROM grades g
        INNER JOIN courses c ON g.course_id = c.id
        WHERE g.student_id = ?
    ");
    $stmt->bind_param("i", $student_id);
    $stmt->execute();
    $res = $stmt->get_result();

    $total_points = 0;
    $total_credits = 0;

    while ($r = $res->fetch_assoc()) {
        $g = strtoupper(trim($r['grade']));

        if (isset($map[$g]) && !empty($g)) {
            $grade_points = $map[$g];
            $credits = (float)$r['credit_hours'];

            $total_points += ($grade_points * $credits);
            $total_credits += $credits;
        }
    }

    if ($total_credits === 0) return null;
    return $total_points / $total_credits;
}

$student_avg = student_avg_score($conn, $student_id);
$total_courses = mysqli_num_rows($courses_q);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Course Suggestions - Semester <?php echo e($semester); ?></title>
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
            max-width: 1200px;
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

        .page-header {
            background: white;
            border-radius: 16px;
            padding: 2rem 2.5rem;
            margin-bottom: 2rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }

        .courses-grid {
            display: grid;
            gap: 1rem;
        }

        .course-card {
            background: white;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            padding: 1.5rem;
            transition: all 0.2s;
        }

        .course-card:hover {
            border-color: #3b82f6;
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.15);
        }

        .course-card.recommended {
            border-color: #10b981;
            background: linear-gradient(135deg, #f0fdf4, #dcfce7);
        }

        .course-card.warning {
            border-color: #f59e0b;
            background: linear-gradient(135deg, #fffbeb, #fef3c7);
        }

        .course-card.blocked {
            border-color: #ef4444;
            background: linear-gradient(135deg, #fef2f2, #fee2e2);
            opacity: 0.8;
        }

        .course-card.clash {
            border-color: #8b5cf6;
            background: linear-gradient(135deg, #faf5ff, #f3e8ff);
        }

        .course-header {
            display: flex;
            justify-content: space-between;
            align-items: start;
            margin-bottom: 1rem;
        }

        .course-code {
            font-weight: 700;
            color: #1e293b;
            font-size: 1.125rem;
        }

        .course-name {
            color: #64748b;
            font-size: 0.95rem;
            margin-bottom: 0.75rem;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 0.375rem;
            padding: 0.25rem 0.75rem;
            border-radius: 6px;
            font-size: 0.875rem;
            font-weight: 600;
            margin-right: 0.5rem;
            margin-bottom: 0.5rem;
        }

        .badge.success {
            background: #dcfce7;
            color: #166534;
        }

        .badge.error {
            background: #fee2e2;
            color: #991b1b;
        }

        .badge.warning {
            background: #fef3c7;
            color: #92400e;
        }

        .badge.purple {
            background: #f3e8ff;
            color: #6b21a8;
        }

        .schedule-info {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 0.75rem;
            margin: 0.75rem 0;
        }

        .schedule-title {
            font-weight: 600;
            color: #475569;
            font-size: 0.875rem;
            margin-bottom: 0.5rem;
        }

        .schedule-slot {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: #64748b;
            font-size: 0.875rem;
            padding: 0.25rem 0;
        }

        .clash-warning {
            margin-top: 0.75rem;
            padding: 0.75rem;
            background: rgba(139, 92, 246, 0.1);
            border-left: 3px solid #8b5cf6;
            border-radius: 6px;
        }

        .clash-warning-title {
            font-size: 0.875rem;
            font-weight: 600;
            color: #6b21a8;
            margin-bottom: 0.5rem;
        }

        .clash-items {
            font-size: 0.875rem;
            color: #7c3aed;
        }

        .btn {
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.95rem;
            cursor: pointer;
            transition: all 0.2s;
            border: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-enroll {
            background: linear-gradient(135deg, #10b981, #059669);
            color: white;
        }

        .btn-enroll:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.4);
        }

        .btn-disabled {
            background: #e2e8f0;
            color: #94a3b8;
            cursor: not-allowed;
        }

        @media (max-width: 768px) {
            .course-header {
                flex-direction: column;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <a href="choose_courses.php" class="back-link">
            <svg style="width: 18px; height: 18px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
            </svg>
            Choose Different Semester
        </a>

        <div class="page-header">
            <h2>Course Suggestions - Semester <?php echo e($semester); ?></h2>
            <p>Your GPA: <?php echo $student_avg === null ? 'N/A' : number_format($student_avg, 2); ?></p>
        </div>

        <div class="courses-grid">
            <?php
            mysqli_data_seek($courses_q, 0);
            while ($c = mysqli_fetch_assoc($courses_q)):
                // Check prerequisites
                $prq = mysqli_query($conn, "SELECT prerequisite_id FROM prerequisites WHERE course_id=" . (int)$c['id']);
                $missing = [];
                while ($p = mysqli_fetch_assoc($prq)) {
                    $pre_id = (int)$p['prerequisite_id'];
                    if (!student_passed_course($conn, $student_id, $pre_id)) {
                        $pre_info = mysqli_fetch_assoc(mysqli_query($conn, "SELECT course_code FROM courses WHERE id=$pre_id LIMIT 1"));
                        $missing[] = $pre_info ? $pre_info['course_code'] : "ID:$pre_id";
                    }
                }

                $prereq_met = empty($missing);

                // Check timetable clash
                $clash_check = check_timetable_clash($conn, $student_id, $c['id']);
                $has_clash = $clash_check['has_clash'];
                $clashing_courses = $clash_check['clashing_courses'];

                $can_enroll = $prereq_met && !$has_clash;
                $is_hard = $c['difficulty'] === 'hard';
                $low_gpa = $student_avg !== null && $student_avg < 2.0;

                // Determine card class
                $card_class = 'course-card';
                if (!$prereq_met) {
                    $card_class .= ' blocked';
                } elseif ($has_clash) {
                    $card_class .= ' clash';
                } elseif ($is_hard && $low_gpa) {
                    $card_class .= ' warning';
                } elseif ($can_enroll && !$is_hard) {
                    $card_class .= ' recommended';
                }

                // Get schedule
                $schedule = get_course_schedule($conn, $c['id']);
            ?>
                <div class="<?php echo $card_class; ?>">
                    <div class="course-header">
                        <div>
                            <div class="course-code"><?php echo e($c['course_code']); ?></div>
                            <div class="course-name"><?php echo e($c['course_name']); ?></div>
                        </div>
                    </div>

                    <div>
                        <?php if ($prereq_met): ?>
                            <span class="badge success">✓ Prerequisites Met</span>
                        <?php else: ?>
                            <span class="badge error">✗ Missing Prerequisites</span>
                        <?php endif; ?>

                        <?php if ($has_clash): ?>
                            <span class="badge purple">⚠ Time Clash</span>
                        <?php endif; ?>

                        <?php if ($c['difficulty'] === 'hard'): ?>
                            <span class="badge warning">Hard Course</span>
                        <?php endif; ?>
                    </div>

                    <!-- Schedule Display -->
                    <?php if ($schedule->num_rows > 0): ?>
                        <div class="schedule-info">
                            <div class="schedule-title">📅 Schedule:</div>
                            <?php while ($slot = $schedule->fetch_assoc()): ?>
                                <div class="schedule-slot">
                                    <strong><?php echo e($slot['day_of_week']); ?>:</strong>
                                    <?php echo date('g:i A', strtotime($slot['start_time'])); ?> -
                                    <?php echo date('g:i A', strtotime($slot['end_time'])); ?>
                                    <?php if ($slot['room_number']): ?>
                                        (<?php echo e($slot['room_number']); ?>)
                                    <?php endif; ?>
                                </div>
                            <?php endwhile; ?>
                        </div>
                    <?php endif; ?>

                    <!-- Clash Warning -->
                    <?php if ($has_clash): ?>
                        <div class="clash-warning">
                            <div class="clash-warning-title">⚠️ Timetable Clash Detected:</div>
                            <div class="clash-items">
                                <?php foreach ($clashing_courses as $clash): ?>
                                    <div>• Conflicts with <strong><?php echo e($clash['course_code']); ?></strong> (<?php echo e($clash['course_name']); ?>)</div>
                                    <div style="margin-left: 1rem; color: #9333ea;">
                                        <?php echo e($clash['day']); ?> at <?php echo e($clash['time']); ?>
                                        <?php if ($clash['room']): ?> in <?php echo e($clash['room']); ?><?php endif; ?>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- Prerequisite Warning -->
                    <?php if (!empty($missing)): ?>
                        <div class="clash-warning" style="background: rgba(239, 68, 68, 0.1); border-color: #ef4444;">
                            <div class="clash-warning-title" style="color: #991b1b;">Missing Prerequisites:</div>
                            <div class="clash-items" style="color: #7f1d1d;"><?php echo implode(', ', $missing); ?></div>
                        </div>
                    <?php endif; ?>

                    <!-- Action Button -->
                    <div style="margin-top: 1rem;">
                        <?php if ($can_enroll): ?>
                            <form method="post" action="enroll_course.php" style="display: inline;">
                                <input type="hidden" name="course_id" value="<?php echo (int)$c['id']; ?>">
                                <input type="hidden" name="semester_selected" value="<?php echo (int)$semester; ?>">
                                <button type="submit" class="btn btn-enroll">Enroll Now</button>
                            </form>
                        <?php else: ?>
                            <button class="btn btn-disabled" disabled>Cannot Enroll</button>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
</body>

</html>