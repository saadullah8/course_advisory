<?php
// admin/get_course_schedule.php
require_once __DIR__ . '/../db.php';

header('Content-Type: application/json');

if (!isset($_GET['course_id'])) {
    echo json_encode([]);
    exit;
}

$course_id = (int)$_GET['course_id'];

$query = "
    SELECT 
        id,
        day_of_week,
        start_time,
        end_time,
        room_number
    FROM course_schedule 
    WHERE course_id = $course_id
    ORDER BY 
        FIELD(day_of_week, 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'),
        start_time
";

$result = mysqli_query($conn, $query);
$schedules = [];

while ($row = mysqli_fetch_assoc($result)) {
    $schedules[] = $row;
}

echo json_encode($schedules);
