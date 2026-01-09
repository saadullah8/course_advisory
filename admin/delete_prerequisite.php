<?php
// admin/delete_prerequisite.php
require_once __DIR__ . '/../includes/auth_middleware.php';
require_once __DIR__ . '/../db.php';

$id = (int)($_GET['id'] ?? 0);
if ($id) {
    mysqli_query($conn, "DELETE FROM prerequisites WHERE id=$id");
    flash_set('success', 'Prerequisite removed.');
}
redirect('/course_advisor/admin/manage_prerequisites.php');
