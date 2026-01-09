<?php
// includes/footer.php
?>
<style>
    .footer-wrapper {
        margin-top: 60px;
        background: linear-gradient(135deg, #1e293b 0%, #334155 100%);
        color: white;
        padding: 40px 20px 20px;
        box-shadow: 0 -4px 15px rgba(0, 0, 0, 0.1);
    }

    .footer-content {
        max-width: 1400px;
        margin: 0 auto;
    }

    .footer-main {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 40px;
        margin-bottom: 30px;
        padding-bottom: 30px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }

    .footer-section h3 {
        color: white;
        font-size: 1.1rem;
        font-weight: 700;
        margin-bottom: 15px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .footer-section p {
        color: rgba(255, 255, 255, 0.8);
        font-size: 0.9rem;
        line-height: 1.6;
        margin: 0 0 10px 0;
    }

    .footer-links {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .footer-links li {
        margin-bottom: 10px;
    }

    .footer-links a {
        color: rgba(255, 255, 255, 0.8);
        text-decoration: none;
        font-size: 0.9rem;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .footer-links a:hover {
        color: white;
        padding-left: 5px;
    }

    .footer-bottom {
        text-align: center;
        padding-top: 20px;
    }

    .footer-bottom p {
        color: rgba(255, 255, 255, 0.7);
        font-size: 0.85rem;
        margin: 0;
    }

    .footer-icon {
        font-size: 1.2rem;
    }

    @media (max-width: 768px) {
        .footer-wrapper {
            padding: 30px 15px 15px;
            margin-top: 40px;
        }

        .footer-main {
            grid-template-columns: 1fr;
            gap: 25px;
        }
    }
</style>

<footer class="footer-wrapper">
    <div class="footer-content">
        <div class="footer-main">
            <div class="footer-section">
                <h3>
                    <span class="footer-icon">🎓</span>
                    <span>Course Advisor</span>
                </h3>
                <p>Empowering students with intelligent course selection and academic planning for a successful educational journey.</p>
            </div>

            <div class="footer-section">
                <h3>
                    <span class="footer-icon">🔗</span>
                    <span>Quick Links</span>
                </h3>
                <ul class="footer-links">
                    <?php if (isset($_SESSION['admin_name'])): ?>
                        <li><a href="/course_advisor/admin/dashboard.php">→ Dashboard</a></li>
                        <li><a href="/course_advisor/admin/manage_courses.php">→ Manage Courses</a></li>
                        <li><a href="/course_advisor/admin/manage_students.php">→ Manage Students</a></li>
                    <?php else: ?>
                        <li><a href="/course_advisor/index.php">→ Home</a></li>
                        <li><a href="/course_advisor/admin/login.php">→ Admin Login</a></li>
                        <li><a href="/course_advisor/student/login.php">→ Student Login</a></li>
                    <?php endif; ?>
                </ul>
            </div>

            <div class="footer-section">
                <h3>
                    <span class="footer-icon">📞</span>
                    <span>Contact</span>
                </h3>
                <p>Email: support@courseadvisor.edu</p>
                <p>Phone: +1 (555) 123-4567</p>
                <p>Office Hours: Mon-Fri, 9AM-5PM</p>
            </div>
        </div>

        <div class="footer-bottom">
            <p>&copy; <?php echo date('Y'); ?> Course Advisor System — Admin Panel. All rights reserved.</p>
        </div>
    </div>
</footer>

</body>

</html>