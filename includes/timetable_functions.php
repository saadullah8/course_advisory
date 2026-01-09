<?php
// includes/timetable_functions.php
// Add this file to your includes folder

/**
 * Check if a student has a timetable clash with a course
 * @param mysqli $conn Database connection
 * @param int $student_id Student ID
 * @param int $course_id Course ID to check
 * @return array ['has_clash' => bool, 'clashing_courses' => array]
 */
function check_timetable_clash($conn, $student_id, $course_id)
{
    // Get the schedule for the course student wants to enroll in
    $new_schedule_query = "SELECT day_of_week, start_time, end_time FROM course_schedule WHERE course_id = ?";
    $stmt = $conn->prepare($new_schedule_query);
    $stmt->bind_param("i", $course_id);
    $stmt->execute();
    $new_schedule_result = $stmt->get_result();

    $clashing_courses = [];

    while ($new_slot = $new_schedule_result->fetch_assoc()) {
        // Get all courses the student is already enrolled in
        $enrolled_query = "
            SELECT DISTINCT 
                c.id, 
                c.course_code, 
                c.course_name,
                cs.day_of_week,
                cs.start_time,
                cs.end_time,
                cs.room_number
            FROM enrollments e
            JOIN courses c ON e.course_id = c.id
            JOIN course_schedule cs ON c.id = cs.course_id
            WHERE e.student_id = ?
            AND cs.day_of_week = ?
        ";

        $stmt2 = $conn->prepare($enrolled_query);
        $stmt2->bind_param("is", $student_id, $new_slot['day_of_week']);
        $stmt2->execute();
        $enrolled_result = $stmt2->get_result();

        while ($enrolled_slot = $enrolled_result->fetch_assoc()) {
            // Check if times overlap
            if (times_overlap(
                $new_slot['start_time'],
                $new_slot['end_time'],
                $enrolled_slot['start_time'],
                $enrolled_slot['end_time']
            )) {
                $clashing_courses[] = [
                    'course_code' => $enrolled_slot['course_code'],
                    'course_name' => $enrolled_slot['course_name'],
                    'day' => $enrolled_slot['day_of_week'],
                    'time' => date('g:i A', strtotime($enrolled_slot['start_time'])) . ' - ' .
                        date('g:i A', strtotime($enrolled_slot['end_time'])),
                    'room' => $enrolled_slot['room_number']
                ];
            }
        }
    }

    return [
        'has_clash' => !empty($clashing_courses),
        'clashing_courses' => $clashing_courses
    ];
}

/**
 * Check if two time slots overlap
 */
function times_overlap($start1, $end1, $start2, $end2)
{
    return (
        ($start1 < $end2 && $end1 > $start2) ||  // Overlap case
        ($start1 == $start2)  // Same start time
    );
}

/**
 * Get student's full timetable
 */
function get_student_timetable($conn, $student_id)
{
    $query = "
        SELECT 
            c.course_code,
            c.course_name,
            cs.day_of_week,
            cs.start_time,
            cs.end_time,
            cs.room_number
        FROM enrollments e
        JOIN courses c ON e.course_id = c.id
        JOIN course_schedule cs ON c.id = cs.course_id
        WHERE e.student_id = ?
        ORDER BY 
            FIELD(cs.day_of_week, 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'),
            cs.start_time
    ";

    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $student_id);
    $stmt->execute();
    $result = $stmt->get_result();

    $timetable = [];
    while ($row = $result->fetch_assoc()) {
        $day = $row['day_of_week'];
        if (!isset($timetable[$day])) {
            $timetable[$day] = [];
        }
        $timetable[$day][] = $row;
    }

    return $timetable;
}

/**
 * Get course schedule details
 */
function get_course_schedule($conn, $course_id)
{
    $query = "SELECT * FROM course_schedule WHERE course_id = ? ORDER BY 
              FIELD(day_of_week, 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'),
              start_time";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $course_id);
    $stmt->execute();
    return $stmt->get_result();
}
