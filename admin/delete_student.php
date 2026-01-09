<?php
// admin/delete_student.php
require_once __DIR__ . '/../includes/auth_middleware.php';
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../includes/functions.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$id) {
    flash_set('error', 'Invalid student ID.');
    header("Location: /course_advisor/admin/manage_students.php");
    exit;
}

// If deletion is confirmed via GET parameter
if (isset($_GET['confirm']) && $_GET['confirm'] == 1) {
    // Delete related records to avoid foreign key constraint issues
    mysqli_query($conn, "DELETE FROM completed_courses WHERE student_id=$id");

    // Delete the student record
    mysqli_query($conn, "DELETE FROM users WHERE id=$id");

    flash_set('success', 'Student deleted successfully.');
    header("Location: /course_advisor/admin/manage_students.php");
    exit;
}

// If not confirmed yet, show the SweetAlert confirmation
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Delete Student</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            Swal.fire({
                title: 'Are you sure?',
                text: "This student and all related records will be permanently deleted!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, delete!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Use PHP echo safely inside JS
                    window.location.href = 'delete_student.php?id=<?php echo $id; ?>&confirm=1';
                } else {
                    window.location.href = '/course_advisor/admin/manage_students.php';
                }
            });
        });
    </script>
</body>

</html>