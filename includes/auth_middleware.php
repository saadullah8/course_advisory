<?php
// includes/auth_middleware.php
if (!session_id()) session_start();
require_once __DIR__ . '/../functions.php';

if (!is_admin_logged_in()) {
    flash_set('error', 'Please login first.');
    redirect('/course_advisor/admin/login.php');
}
