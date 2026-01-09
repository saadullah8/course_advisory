<?php
session_start();
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../functions.php';
if (!isset($_SESSION['student_id'])) redirect('login.php');
$student_id = (int)$_SESSION['student_id'];

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('enter_previous_semester.php');
}

// grade[] and semester_completed[] arrays
$grades = $_POST['grade'] ?? [];
$semesters = $_POST['semester_completed'] ?? [];

$errors = 0;
foreach ($grades as $course_id => $grade) {
    $course_id = (int)$course_id;
    $grade = trim(mysqli_real_escape_string($conn, $grade));
    $sem = isset($semesters[$course_id]) && $semesters[$course_id] !== '' ? (int)$semesters[$course_id] : 0;

    if ($grade === '') continue; // not taken, skip

    // check if row exists
    $check = mysqli_query($conn, "SELECT id FROM grades WHERE student_id=$student_id AND course_id=$course_id LIMIT 1");
    if (mysqli_num_rows($check)) {
        $row = mysqli_fetch_assoc($check);
        $gid = (int)$row['id'];
        $sql = "UPDATE grades SET grade='$grade', semester_completed=$sem WHERE id=$gid";
        if (!mysqli_query($conn, $sql)) $errors++;
    } else {
        $sql = "INSERT INTO grades (student_id, course_id, semester_completed, grade) VALUES ($student_id, $course_id, $sem, '$grade')";
        if (!mysqli_query($conn, $sql)) $errors++;
    }
}

if ($errors === 0) {
    flash_set('success', 'Grades saved successfully.');
} else {
    flash_set('error', 'Some grades could not be saved.');
}
redirect('enter_previous_semester.php');
