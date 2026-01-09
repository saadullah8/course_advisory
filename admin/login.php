<?php
// admin/login.php
session_start();
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../functions.php';

if (isset($_SESSION['admin_id'])) {
    redirect('/course_advisor/admin/dashboard.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = md5($_POST['password']);

    $sql = "SELECT * FROM users WHERE email='$email' AND password='$password' AND role='admin' LIMIT 1";
    $res = mysqli_query($conn, $sql);
    if (mysqli_num_rows($res) == 1) {
        $admin = mysqli_fetch_assoc($res);
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_name'] = $admin['name'];
        redirect('/course_advisor/admin/dashboard.php');
    } else {
        flash_set('error', 'Invalid admin credentials.');
        redirect('/course_advisor/admin/login.php');
    }
}
require_once __DIR__ . '/../includes/header.php';
?>

<style>
    :root {
        --primary-color: #2563eb;
        --secondary-color: #1e40af;
        --accent-color: #3b82f6;
    }

    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        min-height: 100vh;
        margin: 0;
        padding: 0;
    }

    .page-wrapper {
        min-height: 100vh;
        display: flex;
        flex-direction: column;
    }

    .content-wrapper {
        flex: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 40px 20px;
    }

    .login-container {
        background: white;
        border-radius: 20px;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        overflow: hidden;
        max-width: 480px;
        width: 100%;
        margin: auto;
    }

    .login-header {
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
        color: white;
        padding: 40px 30px;
        text-align: center;
    }

    .login-header .icon {
        width: 80px;
        height: 80px;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
        font-size: 2.5rem;
    }

    .login-header h2 {
        font-size: 1.8rem;
        font-weight: 700;
        margin: 0 0 8px 0;
    }

    .login-header p {
        opacity: 0.95;
        margin: 0;
        font-size: 0.95rem;
    }

    .login-body {
        padding: 40px 35px;
    }

    form label {
        font-weight: 600;
        color: #374151;
        margin-bottom: 8px;
        font-size: 0.9rem;
        display: block;
    }

    form input[type="email"],
    form input[type="password"] {
        width: 100%;
        border: 2px solid #e5e7eb;
        border-radius: 10px;
        padding: 12px 16px;
        font-size: 0.95rem;
        transition: all 0.3s ease;
        box-sizing: border-box;
        font-family: inherit;
    }

    form input[type="email"]:focus,
    form input[type="password"]:focus {
        outline: none;
        border-color: var(--accent-color);
        box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1);
    }

    form button[type="submit"] {
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--accent-color) 100%);
        border: none;
        color: white;
        padding: 14px;
        border-radius: 10px;
        font-weight: 600;
        font-size: 1rem;
        width: 100%;
        cursor: pointer;
        transition: all 0.3s ease;
        font-family: inherit;
    }

    form button[type="submit"]:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(37, 99, 235, 0.4);
        background: linear-gradient(135deg, var(--secondary-color) 0%, var(--primary-color) 100%);
    }

    .back-link {
        text-align: center;
        margin-top: 25px;
        padding-top: 25px;
        border-top: 1px solid #e5e7eb;
    }

    .back-link a {
        color: var(--primary-color);
        text-decoration: none;
        font-weight: 500;
        transition: all 0.3s ease;
    }

    .back-link a:hover {
        color: var(--secondary-color);
        text-decoration: underline;
    }

    @media (max-width: 576px) {
        .login-header {
            padding: 30px 20px;
        }

        .login-body {
            padding: 30px 25px;
        }
    }
</style>

<div class="login-container">
    <div class="login-header">
        <div class="icon">
            🛡️
        </div>
        <h2>Admin Login</h2>
        <p>Access the administrative dashboard</p>
    </div>

    <div class="login-body">
        <form method="post">
            <label>Email</label>
            <input type="email" name="email" placeholder="admin@example.com" required autofocus>
            <br><br>
            <label>Password</label>
            <input type="password" name="password" placeholder="Enter your password" required>
            <br><br>
            <button type="submit">Login</button>
        </form>

        <div class="back-link">
            <a href="/course_advisor/index.php">← Back to Home</a>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>