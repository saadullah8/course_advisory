<?php
session_start();
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../functions.php';
if (!isset($_SESSION['student_id'])) redirect('login.php');
$student_id = (int)$_SESSION['student_id'];

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('choose_courses.php');
}

$course_id = (int)$_POST['course_id'];
$semester_selected = (int)$_POST['semester_selected'];

// double-check prerequisites server-side (important)
$prq = mysqli_query($conn, "SELECT prerequisite_id FROM prerequisites WHERE course_id = $course_id");
$missing = false;
while ($p = mysqli_fetch_assoc($prq)) {
    $pre_id = (int)$p['prerequisite_id'];
    $q = mysqli_query($conn, "SELECT grade FROM grades WHERE student_id=$student_id AND course_id=$pre_id LIMIT 1");
    if (mysqli_num_rows($q) == 0) {
        $missing = true;
        break;
    }
    $g = strtoupper(mysqli_fetch_assoc($q)['grade']);
    if ($g === 'F' || $g === '') {
        $missing = true;
        break;
    }
}

if ($missing) {
    flash_set('error', 'Prerequisites not satisfied — cannot enroll.');
    redirect("course_suggestion.php?semester=" . $semester_selected);
}

// check duplicate
$exists = mysqli_query($conn, "SELECT id FROM enrollments WHERE student_id=$student_id AND course_id=$course_id LIMIT 1");
if (mysqli_num_rows($exists)) {
    flash_set('error', 'You already selected this course.');
    redirect("course_suggestion.php?semester=" . $semester_selected);
}

// insert
$ins = mysqli_query($conn, "INSERT INTO enrollments (student_id, course_id, semester_selected, created_at) VALUES ($student_id, $course_id, $semester_selected, NOW())");
if ($ins) {
    flash_set('success', 'Course enrolled successfully.');
} else {
    flash_set('error', 'Could not enroll. Try again.');
}
redirect("view_registered_courses.php");
