<?php
// admin/logout.php
session_start();
session_unset();
session_destroy();
header('Location: /course_advisor/admin/login.php');
exit;
