<?php
// includes/functions.php

function redirect($url)
{
    // FIXED: Prevent "Headers already sent" error
    if (!headers_sent()) {
        header("Location: $url");
        exit;
    }

    // Fallback redirect using JavaScript
    echo "<script>window.location.href='" . $url . "';</script>";
    exit;
}

function e($str)
{
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}

function flash_set($key, $msg)
{
    if (!session_id()) session_start();
    $_SESSION['flash'][$key] = $msg;
}

function flash_get($key)
{
    if (!session_id()) session_start();
    if (!isset($_SESSION['flash'])) return null;
    $val = $_SESSION['flash'][$key] ?? null;
    unset($_SESSION['flash'][$key]);
    return $val;
}

/* -------------------------
   ADMIN AUTH HELPERS
---------------------------*/

function is_admin_logged_in()
{
    if (!session_id()) session_start();
    return isset($_SESSION['admin_id']);
}

function require_admin()
{
    if (!is_admin_logged_in()) {
        flash_set('error', 'Please login as admin.');
        redirect('/course_advisor/admin/login.php');
    }
}

/* -------------------------
   STUDENT AUTH HELPERS
---------------------------*/

function is_student_logged_in()
{
    if (!session_id()) session_start();
    return isset($_SESSION['student_id']);
}

function require_student()
{
    if (!is_student_logged_in()) {
        flash_set('error', 'Please login as student.');
        redirect('/course_advisor/student/login.php');
    }
}

/* -------------------------
   COURSE HELPER FUNCTION
---------------------------*/

function getCourseName($id)
{
    global $conn;

    $q = mysqli_query($conn, "SELECT name FROM courses WHERE id = $id LIMIT 1");

    if ($q && mysqli_num_rows($q) > 0) {
        $row = mysqli_fetch_assoc($q);
        return $row['name'];
    }
    return "Unknown Course";
}
