<?php
// admin/edit_schedule.php
require_once __DIR__ . '/../includes/auth_middleware.php';
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../includes/header.php';

$course_id = isset($_GET['course_id']) ? (int)$_GET['course_id'] : 0;

if ($course_id <= 0) {
    flash_set('error', 'Invalid course ID.');
    redirect('manage_courses.php');
}

// Get course info
$course_query = mysqli_query($conn, "SELECT * FROM courses WHERE id = $course_id LIMIT 1");
if (mysqli_num_rows($course_query) === 0) {
    flash_set('error', 'Course not found.');
    redirect('manage_courses.php');
}
$course = mysqli_fetch_assoc($course_query);

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    mysqli_begin_transaction($conn);

    try {
        // Delete existing schedules
        mysqli_query($conn, "DELETE FROM course_schedule WHERE course_id = $course_id");

        // Insert new schedules
        if (isset($_POST['days']) && is_array($_POST['days'])) {
            foreach ($_POST['days'] as $index => $day) {
                if (!empty($day) && !empty($_POST['start_time'][$index]) && !empty($_POST['end_time'][$index])) {
                    $day = mysqli_real_escape_string($conn, $day);
                    $start = mysqli_real_escape_string($conn, $_POST['start_time'][$index]);
                    $end = mysqli_real_escape_string($conn, $_POST['end_time'][$index]);
                    $room = mysqli_real_escape_string($conn, $_POST['room_number'][$index] ?? '');

                    if ($start >= $end) {
                        throw new Exception("End time must be after start time for $day");
                    }

                    $schedule_sql = "INSERT INTO course_schedule (course_id, day_of_week, start_time, end_time, room_number)
                                    VALUES ($course_id, '$day', '$start', '$end', '$room')";

                    if (!mysqli_query($conn, $schedule_sql)) {
                        throw new Exception(mysqli_error($conn));
                    }
                }
            }
        }

        mysqli_commit($conn);
        flash_set('success', 'Course schedule updated successfully.');
        redirect('manage_courses.php');
    } catch (Exception $e) {
        mysqli_rollback($conn);
        flash_set('error', 'Error: ' . $e->getMessage());
    }
}

// Get existing schedule
$schedule_query = mysqli_query($conn, "SELECT * FROM course_schedule WHERE course_id = $course_id ORDER BY 
    FIELD(day_of_week, 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'),
    start_time");
$schedules = [];
while ($s = mysqli_fetch_assoc($schedule_query)) {
    $schedules[] = $s;
}
?>

<style>
    .container {
        max-width: 900px;
        margin: 2rem auto;
        padding: 0 1.5rem;
    }

    .page-header {
        background: white;
        border-radius: 16px;
        padding: 2rem;
        margin-bottom: 2rem;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    }

    .page-header h1 {
        font-size: 2rem;
        color: #1e293b;
        margin: 0 0 0.5rem 0;
    }

    .course-info {
        color: #64748b;
        font-size: 1rem;
    }

    .form-card {
        background: white;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        padding: 2rem;
        margin-bottom: 1.5rem;
    }

    .section-title {
        font-size: 1.25rem;
        font-weight: 700;
        color: #1e293b;
        margin: 0 0 1.5rem 0;
        padding-bottom: 0.75rem;
        border-bottom: 2px solid #e2e8f0;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .schedule-entries {
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }

    .schedule-entry {
        display: grid;
        grid-template-columns: 1.5fr 1fr 1fr 1.5fr auto;
        gap: 0.75rem;
        align-items: end;
        padding: 1rem;
        background: #f8fafc;
        border: 2px solid #e2e8f0;
        border-radius: 8px;
        transition: all 0.2s;
    }

    .schedule-entry:hover {
        border-color: #cbd5e1;
        background: white;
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

    .btn-remove {
        padding: 0.75rem;
        background: #fee2e2;
        color: #dc2626;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.2s;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .btn-remove:hover {
        background: #fecaca;
        transform: scale(1.05);
    }

    .btn-add-schedule {
        padding: 0.75rem 1.5rem;
        background: #dbeafe;
        color: #1e40af;
        border: 2px solid #93c5fd;
        border-radius: 8px;
        cursor: pointer;
        font-weight: 600;
        transition: all 0.2s;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        margin-top: 0.5rem;
    }

    .btn-add-schedule:hover {
        background: #bfdbfe;
        border-color: #60a5fa;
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
    }

    .btn-primary {
        background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
        color: white;
        flex: 1;
    }

    .btn-primary:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(59, 130, 246, 0.4);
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

    .alert {
        padding: 1rem;
        border-radius: 8px;
        margin-bottom: 1.5rem;
    }

    .alert-info {
        background: #dbeafe;
        color: #1e40af;
        border: 1px solid #93c5fd;
    }

    @media (max-width: 768px) {
        .schedule-entry {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="container">
    <div class="page-header">
        <h1>📅 Edit Course Schedule</h1>
        <div class="course-info">
            <strong><?php echo e($course['course_code']); ?>:</strong> <?php echo e($course['course_name']); ?>
        </div>
    </div>

    <?php if (empty($schedules)): ?>
        <div class="alert alert-info">
            ℹ️ This course currently has no schedule. Add time slots below.
        </div>
    <?php endif; ?>

    <form method="post">
        <div class="form-card">
            <div class="section-title">
                <svg style="width: 24px; height: 24px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                </svg>
                Course Schedule
            </div>

            <div id="scheduleContainer" class="schedule-entries">
                <?php if (!empty($schedules)): ?>
                    <?php foreach ($schedules as $schedule): ?>
                        <div class="schedule-entry">
                            <div class="form-group">
                                <label>Day</label>
                                <select name="days[]" required>
                                    <option value="">Select Day</option>
                                    <option value="Monday" <?php echo $schedule['day_of_week'] === 'Monday' ? 'selected' : ''; ?>>Monday</option>
                                    <option value="Tuesday" <?php echo $schedule['day_of_week'] === 'Tuesday' ? 'selected' : ''; ?>>Tuesday</option>
                                    <option value="Wednesday" <?php echo $schedule['day_of_week'] === 'Wednesday' ? 'selected' : ''; ?>>Wednesday</option>
                                    <option value="Thursday" <?php echo $schedule['day_of_week'] === 'Thursday' ? 'selected' : ''; ?>>Thursday</option>
                                    <option value="Friday" <?php echo $schedule['day_of_week'] === 'Friday' ? 'selected' : ''; ?>>Friday</option>
                                    <option value="Saturday" <?php echo $schedule['day_of_week'] === 'Saturday' ? 'selected' : ''; ?>>Saturday</option>
                                    <option value="Sunday" <?php echo $schedule['day_of_week'] === 'Sunday' ? 'selected' : ''; ?>>Sunday</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Start Time</label>
                                <input type="time" name="start_time[]" value="<?php echo e($schedule['start_time']); ?>" required>
                            </div>
                            <div class="form-group">
                                <label>End Time</label>
                                <input type="time" name="end_time[]" value="<?php echo e($schedule['end_time']); ?>" required>
                            </div>
                            <div class="form-group">
                                <label>Room</label>
                                <input type="text" name="room_number[]" value="<?php echo e($schedule['room_number']); ?>" placeholder="Room 101">
                            </div>
                            <button type="button" class="btn-remove" onclick="removeSchedule(this)">
                                <svg style="width: 20px; height: 20px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                </svg>
                            </button>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="schedule-entry">
                        <div class="form-group">
                            <label>Day</label>
                            <select name="days[]" required>
                                <option value="">Select Day</option>
                                <option value="Monday">Monday</option>
                                <option value="Tuesday">Tuesday</option>
                                <option value="Wednesday">Wednesday</option>
                                <option value="Thursday">Thursday</option>
                                <option value="Friday">Friday</option>
                                <option value="Saturday">Saturday</option>
                                <option value="Sunday">Sunday</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Start Time</label>
                            <input type="time" name="start_time[]" required>
                        </div>
                        <div class="form-group">
                            <label>End Time</label>
                            <input type="time" name="end_time[]" required>
                        </div>
                        <div class="form-group">
                            <label>Room</label>
                            <input type="text" name="room_number[]" placeholder="Room 101">
                        </div>
                        <button type="button" class="btn-remove" onclick="removeSchedule(this)" style="display: none;">
                            <svg style="width: 20px; height: 20px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                            </svg>
                        </button>
                    </div>
                <?php endif; ?>
            </div>

            <button type="button" class="btn-add-schedule" onclick="addScheduleEntry()">
                <svg style="width: 20px; height: 20px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                Add Another Time Slot
            </button>
        </div>

        <div class="form-actions">
            <button type="button" class="btn btn-secondary" onclick="window.location.href='manage_courses.php'">
                <svg style="width: 16px; height: 16px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
                Cancel
            </button>
            <button type="submit" class="btn btn-primary">
                <svg style="width: 16px; height: 16px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                </svg>
                Save Schedule
            </button>
        </div>
    </form>
</div>

<script>
    function addScheduleEntry() {
        const container = document.getElementById('scheduleContainer');
        const entry = document.createElement('div');
        entry.className = 'schedule-entry';
        entry.innerHTML = `
        <div class="form-group">
            <label>Day</label>
            <select name="days[]" required>
                <option value="">Select Day</option>
                <option value="Monday">Monday</option>
                <option value="Tuesday">Tuesday</option>
                <option value="Wednesday">Wednesday</option>
                <option value="Thursday">Thursday</option>
                <option value="Friday">Friday</option>
                <option value="Saturday">Saturday</option>
                <option value="Sunday">Sunday</option>
            </select>
        </div>
        <div class="form-group">
            <label>Start Time</label>
            <input type="time" name="start_time[]" required>
        </div>
        <div class="form-group">
            <label>End Time</label>
            <input type="time" name="end_time[]" required>
        </div>
        <div class="form-group">
            <label>Room</label>
            <input type="text" name="room_number[]" placeholder="Room 101">
        </div>
        <button type="button" class="btn-remove" onclick="removeSchedule(this)">
            <svg style="width: 20px; height: 20px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
            </svg>
        </button>
    `;
        container.appendChild(entry);
        updateRemoveButtons();
    }

    function removeSchedule(btn) {
        btn.closest('.schedule-entry').remove();
        updateRemoveButtons();
    }

    function updateRemoveButtons() {
        const entries = document.querySelectorAll('.schedule-entry');
        entries.forEach((entry, index) => {
            const removeBtn = entry.querySelector('.btn-remove');
            if (entries.length > 1) {
                removeBtn.style.display = 'flex';
            } else {
                removeBtn.style.display = 'none';
            }
        });
    }

    // Initialize on page load
    updateRemoveButtons();
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>