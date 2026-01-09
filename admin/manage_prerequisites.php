<?php
// admin/manage_prerequisites.php
require_once __DIR__ . '/../includes/auth_middleware.php';
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../includes/header.php';

$res = mysqli_query($conn, "
    SELECT p.id, c.course_code AS course_code, c.course_name AS course_name,
           pc.course_code AS pre_code, pc.course_name AS pre_name
    FROM prerequisites p
    JOIN courses c ON p.course_id = c.id
    JOIN courses pc ON p.prerequisite_id = pc.id
    ORDER BY c.course_code
");
?>

<style>
    .container {
        max-width: 1200px;
        margin: 2rem auto;
        padding: 0 1.5rem;
    }

    .header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 2rem;
        flex-wrap: wrap;
        gap: 1rem;
    }

    .header h2 {
        font-size: 2rem;
        color: #1e293b;
        margin: 0;
    }

    .btn-add {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.75rem 1.5rem;
        background: linear-gradient(135deg, #3b82f6, #2563eb);
        color: white;
        text-decoration: none;
        border-radius: 8px;
        font-weight: 600;
        transition: all 0.2s;
    }

    .btn-add:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(59, 130, 246, 0.4);
    }

    .table-card {
        background: white;
        border-radius: 12px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        overflow: hidden;
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    thead {
        background: linear-gradient(135deg, #f8fafc, #f1f5f9);
    }

    th {
        padding: 1rem 1.5rem;
        text-align: left;
        font-weight: 700;
        font-size: 0.875rem;
        color: #475569;
        text-transform: uppercase;
    }

    tbody tr {
        border-bottom: 1px solid #f1f5f9;
        transition: background 0.2s;
    }

    tbody tr:hover {
        background: #f8fafc;
    }

    td {
        padding: 1rem 1.5rem;
        color: #334155;
    }

    .id-cell {
        font-weight: 600;
        color: #64748b;
        font-family: monospace;
    }

    .course-code {
        font-weight: 700;
        color: #1e293b;
    }

    .btn-delete {
        display: inline-flex;
        align-items: center;
        gap: 0.375rem;
        padding: 0.5rem 1rem;
        background: white;
        color: #dc2626;
        text-decoration: none;
        border: 1.5px solid #fecaca;
        border-radius: 6px;
        font-weight: 600;
        font-size: 0.875rem;
        transition: all 0.2s;
    }

    .btn-delete:hover {
        background: #fee2e2;
        transform: translateY(-1px);
    }

    @media (max-width: 768px) {

        th,
        td {
            padding: 0.75rem 1rem;
            font-size: 0.875rem;
        }
    }
</style>

<div class="container">
    <div class="header">
        <h2>Manage Prerequisites</h2>
        <a href="add_prerequisite.php" class="btn-add">
            <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            Add Prerequisite
        </a>
    </div>

    <div class="table-card">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Course</th>
                    <th>Prerequisite</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($r = mysqli_fetch_assoc($res)): ?>
                    <tr>
                        <td class="id-cell">#<?php echo e($r['id']); ?></td>
                        <td>
                            <span class="course-code"><?php echo e($r['course_code']); ?></span>
                            — <?php echo e($r['course_name']); ?>
                        </td>
                        <td>
                            <span class="course-code"><?php echo e($r['pre_code']); ?></span>
                            — <?php echo e($r['pre_name']); ?>
                        </td>
                        <td>
                            <a href="delete_prerequisite.php?id=<?php echo $r['id']; ?>"
                                class="btn-delete"
                                onclick="return confirm('Delete this prerequisite?')">
                                <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                </svg>
                                Delete
                            </a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>