<?php
// admin/manage_schedules.php
require_once __DIR__ . '/../includes/auth_middleware.php';
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../includes/header.php';

// Handle delete schedule
if (isset($_GET['delete'])) {
    $schedule_id = (int)$_GET['delete'];
    mysqli_query($conn, "DELETE FROM course_schedule WHERE id=$schedule_id");
    flash_set('success', 'Schedule deleted successfully.');
    redirect('manage_schedules.php');
}

// Get all courses with their schedules
$courses_query = "
    SELECT 
        c.id,
        c.course_code,
        c.course_name,
        c.semester,
        COUNT(cs.id) as schedule_count
    FROM courses c
    LEFT JOIN course_schedule cs ON c.id = cs.course_id
    GROUP BY c.id
    ORDER BY c.semester, c.course_code
";
$courses = mysqli_query($conn, $courses_query);
?>

<style>
    .container {
        max-width: 1400px;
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

    .page-header p {
        color: #64748b;
        margin: 0;
    }

    .courses-table {
        background: white;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    thead {
        background: linear-gradient(135deg, #3b82f6, #2563eb);
        color: white;
    }

    th {
        padding: 1rem;
        text-align: left;
        font-weight: 600;
        font-size: 0.95rem;
    }

    tbody tr {
        border-bottom: 1px solid #e2e8f0;
        transition: background 0.2s;
    }

    tbody tr:hover {
        background: #f8fafc;
    }

    td {
        padding: 1rem;
        color: #334155;
    }

    .schedule-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.375rem;
        padding: 0.375rem 0.75rem;
        border-radius: 6px;
        font-size: 0.875rem;
        font-weight: 600;
    }

    .schedule-badge.has-schedule {
        background: #dcfce7;
        color: #166534;
    }

    .schedule-badge.no-schedule {
        background: #fee2e2;
        color: #991b1b;
    }

    .btn-group {
        display: flex;
        gap: 0.5rem;
    }

    .btn {
        padding: 0.5rem 1rem;
        border-radius: 6px;
        font-size: 0.875rem;
        font-weight: 600;
        cursor: pointer;
        border: none;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.375rem;
        transition: all 0.2s;
    }

    .btn-view {
        background: #dbeafe;
        color: #1e40af;
    }

    .btn-view:hover {
        background: #bfdbfe;
    }

    .btn-edit {
        background: #fef3c7;
        color: #92400e;
    }

    .btn-edit:hover {
        background: #fde68a;
    }

    .modal {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.5);
        z-index: 1000;
        align-items: center;
        justify-content: center;
    }

    .modal.active {
        display: flex;
    }

    .modal-content {
        background: white;
        border-radius: 12px;
        padding: 2rem;
        max-width: 800px;
        width: 90%;
        max-height: 80vh;
        overflow-y: auto;
    }

    .modal-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1.5rem;
        padding-bottom: 1rem;
        border-bottom: 2px solid #e2e8f0;
    }

    .modal-header h2 {
        font-size: 1.5rem;
        color: #1e293b;
        margin: 0;
    }

    .btn-close {
        background: none;
        border: none;
        font-size: 1.5rem;
        cursor: pointer;
        color: #64748b;
        padding: 0;
        width: 32px;
        height: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 6px;
        transition: all 0.2s;
    }

    .btn-close:hover {
        background: #f1f5f9;
        color: #1e293b;
    }

    .schedule-list {
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }

    .schedule-item {
        background: #f8fafc;
        border: 2px solid #e2e8f0;
        border-radius: 8px;
        padding: 1rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .schedule-details {
        flex: 1;
    }

    .schedule-day {
        font-weight: 700;
        color: #1e293b;
        font-size: 1.1rem;
        margin-bottom: 0.25rem;
    }

    .schedule-time {
        color: #64748b;
        font-size: 0.95rem;
    }

    .btn-delete {
        background: #fee2e2;
        color: #dc2626;
        padding: 0.5rem 0.75rem;
    }

    .btn-delete:hover {
        background: #fecaca;
    }

    .empty-schedule {
        text-align: center;
        padding: 3rem;
        color: #94a3b8;
    }
</style>

<div class="container">
    <div class="page-header">
        <h1>📅 Manage Course Schedules</h1>
        <p>View and manage timetables for all courses</p>
    </div>

    <div class="courses-table">
        <table>
            <thead>
                <tr>
                    <th>Course Code</th>
                    <th>Course Name</th>
                    <th>Semester</th>
                    <th>Schedule Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($course = mysqli_fetch_assoc($courses)): ?>
                    <tr>
                        <td><strong><?php echo e($course['course_code']); ?></strong></td>
                        <td><?php echo e($course['course_name']); ?></td>
                        <td>Semester <?php echo e($course['semester']); ?></td>
                        <td>
                            <?php if ($course['schedule_count'] > 0): ?>
                                <span class="schedule-badge has-schedule">
                                    ✓ <?php echo $course['schedule_count']; ?> time slot(s)
                                </span>
                            <?php else: ?>
                                <span class="schedule-badge no-schedule">
                                    ✗ No schedule
                                </span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="btn-group">
                                <button class="btn btn-view" onclick="viewSchedule(<?php echo $course['id']; ?>, '<?php echo e($course['course_code']); ?>')">
                                    <svg style="width: 16px; height: 16px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                    </svg>
                                    View
                                </button>
                                <a href="edit_schedule.php?course_id=<?php echo $course['id']; ?>" class="btn btn-edit">
                                    <svg style="width: 16px; height: 16px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                    </svg>
                                    Edit
                                </a>
                            </div>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal for viewing schedule -->
<div id="scheduleModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2 id="modalTitle">Course Schedule</h2>
            <button class="btn-close" onclick="closeModal()">×</button>
        </div>
        <div id="scheduleContent" class="schedule-list">
            <!-- Content will be loaded dynamically -->
        </div>
    </div>
</div>

<script>
    function viewSchedule(courseId, courseCode) {
        document.getElementById('modalTitle').textContent = courseCode + ' Schedule';
        document.getElementById('scheduleModal').classList.add('active');

        // Fetch schedule via AJAX
        fetch(`get_course_schedule.php?course_id=${courseId}`)
            .then(response => response.json())
            .then(data => {
                const content = document.getElementById('scheduleContent');

                if (data.length === 0) {
                    content.innerHTML = '<div class="empty-schedule">No schedule set for this course</div>';
                    return;
                }

                content.innerHTML = data.map(schedule => `
                <div class="schedule-item">
                    <div class="schedule-details">
                        <div class="schedule-day">${schedule.day_of_week}</div>
                        <div class="schedule-time">
                            ${formatTime(schedule.start_time)} - ${formatTime(schedule.end_time)}
                            ${schedule.room_number ? `• Room: ${schedule.room_number}` : ''}
                        </div>
                    </div>
                    <button class="btn btn-delete" onclick="deleteSchedule(${schedule.id})">
                        <svg style="width: 16px; height: 16px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                        </svg>
                        Delete
                    </button>
                </div>
            `).join('');
            });
    }

    function closeModal() {
        document.getElementById('scheduleModal').classList.remove('active');
    }

    function formatTime(time) {
        const [hours, minutes] = time.split(':');
        const hour = parseInt(hours);
        const ampm = hour >= 12 ? 'PM' : 'AM';
        const displayHour = hour % 12 || 12;
        return `${displayHour}:${minutes} ${ampm}`;
    }

    function deleteSchedule(scheduleId) {
        if (confirm('Are you sure you want to delete this schedule?')) {
            window.location.href = `manage_schedules.php?delete=${scheduleId}`;
        }
    }

    // Close modal when clicking outside
    document.getElementById('scheduleModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeModal();
        }
    });
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>