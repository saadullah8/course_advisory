<?php
// admin/add_course.php
require_once __DIR__ . '/../includes/auth_middleware.php';
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../includes/header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $code = mysqli_real_escape_string($conn, $_POST['course_code']);
    $name = mysqli_real_escape_string($conn, $_POST['course_name']);
    $credits = (int)$_POST['credit_hours'];
    $semester = (int)$_POST['semester'];
    $difficulty = mysqli_real_escape_string($conn, $_POST['difficulty']);

    // Start transaction
    mysqli_begin_transaction($conn);

    try {
        // Insert course
        $sql = "INSERT INTO courses (course_code, course_name, credit_hours, semester, difficulty)
                VALUES ('$code', '$name', $credits, $semester, '$difficulty')";

        if (!mysqli_query($conn, $sql)) {
            throw new Exception(mysqli_error($conn));
        }

        $course_id = mysqli_insert_id($conn);

        // Insert schedule entries
        if (isset($_POST['days']) && is_array($_POST['days'])) {
            foreach ($_POST['days'] as $index => $day) {
                if (!empty($day) && !empty($_POST['start_time'][$index]) && !empty($_POST['end_time'][$index])) {
                    $day = mysqli_real_escape_string($conn, $day);
                    $start = mysqli_real_escape_string($conn, $_POST['start_time'][$index]);
                    $end = mysqli_real_escape_string($conn, $_POST['end_time'][$index]);
                    $room = mysqli_real_escape_string($conn, $_POST['room_number'][$index] ?? '');

                    // Validate time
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
        flash_set('success', 'Course and schedule added successfully.');
        redirect('/course_advisor/admin/manage_courses.php');
    } catch (Exception $e) {
        mysqli_rollback($conn);
        flash_set('error', 'Error: ' . $e->getMessage());
    }
}
?>

<style>
    .add-course-container {
        max-width: 900px;
        margin: 2rem auto;
        padding: 0 1.5rem;
    }

    .page-header {
        margin-bottom: 2rem;
    }

    .page-header h2 {
        font-size: 2rem;
        font-weight: 700;
        color: #1e293b;
        margin: 0 0 0.5rem 0;
    }

    .page-header p {
        color: #64748b;
        font-size: 1rem;
        margin: 0;
    }

    .form-card {
        background: white;
        border-radius: 12px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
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

    .section-title svg {
        width: 24px;
        height: 24px;
        color: #3b82f6;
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

    .info-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.25rem;
        font-size: 0.85rem;
        color: #64748b;
        margin-top: 0.25rem;
    }

    .icon {
        width: 16px;
        height: 16px;
    }

    @media (max-width: 768px) {
        .form-row {
            grid-template-columns: 1fr;
        }

        .schedule-entry {
            grid-template-columns: 1fr;
        }

        .form-card {
            padding: 1.5rem;
        }
    }
</style>

<div class="add-course-container">
    <div class="page-header">
        <h2>Add New Course</h2>
        <p>Fill in the course details and schedule</p>
    </div>

    <form method="post">
        <!-- Course Information -->
        <div class="form-card">
            <div class="section-title">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                </svg>
                Course Information
            </div>

            <div class="form-grid">
                <div class="form-row">
                    <div class="form-group">
                        <label for="course_code">Course Code <span style="color: #ef4444;">*</span></label>
                        <input type="text" id="course_code" name="course_code" placeholder="e.g., CS101" required>
                    </div>

                    <div class="form-group">
                        <label for="course_name">Course Name <span style="color: #ef4444;">*</span></label>
                        <input type="text" id="course_name" name="course_name" placeholder="e.g., Programming" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="credit_hours">Credit Hours <span style="color: #ef4444;">*</span></label>
                        <input type="number" id="credit_hours" name="credit_hours" value="3" min="1" max="6" required>
                    </div>

                    <div class="form-group">
                        <label for="semester">Semester <span style="color: #ef4444;">*</span></label>
                        <input type="number" id="semester" name="semester" value="1" min="1" max="12" required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="difficulty">Difficulty Level <span style="color: #ef4444;">*</span></label>
                    <select id="difficulty" name="difficulty" required>
                        <option value="easy">Easy</option>
                        <option value="medium" selected>Medium</option>
                        <option value="hard">Hard</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Schedule Information -->
        <div class="form-card">
            <div class="section-title">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                </svg>
                Course Schedule
            </div>

            <div id="scheduleContainer" class="schedule-entries">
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
                <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
                Cancel
            </button>
            <button type="submit" class="btn btn-primary">
                <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                Add Course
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
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>