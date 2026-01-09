<?php
// admin/delete_course.php
require_once __DIR__ . '/../includes/auth_middleware.php';
require_once __DIR__ . '/../db.php';

$id = (int)($_GET['id'] ?? 0);
if ($id) {
    mysqli_query($conn, "DELETE FROM courses WHERE id=$id");
    // cascade will remove prerequisites referencing this course if FK set
    flash_set('success', 'Course deleted.');
}
redirect('/course_advisor/admin/manage_courses.php');
