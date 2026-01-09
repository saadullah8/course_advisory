<?php
// admin/manage_students.php
require_once __DIR__ . '/../includes/auth_middleware.php';
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/header.php';

// Fetch students
$res = mysqli_query($conn, "SELECT id, name, email, created_at FROM users WHERE role='student' ORDER BY name");
$total_students = mysqli_num_rows($res);
?>

<style>
    /* Container & Header */
    .container {
        max-width: 1400px;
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
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .header h2 svg {
        width: 32px;
        height: 32px;
        color: #3b82f6;
    }

    /* Stats badge */
    .stats-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.75rem 1.25rem;
        background: linear-gradient(135deg, #f0fdf4, #dcfce7);
        border: 1px solid #bbf7d0;
        border-radius: 10px;
        color: #166534;
        font-weight: 600;
    }

    .stats-badge svg {
        width: 20px;
        height: 20px;
    }

    /* Search */
    .search-bar {
        width: 100%;
        max-width: 400px;
        margin-bottom: 1.5rem;
    }

    .search-bar input {
        width: 100%;
        padding: 0.75rem 1rem 0.75rem 2.75rem;
        border: 2px solid #e2e8f0;
        border-radius: 8px;
        font-size: 1rem;
        background: white url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%2394a3b8'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z'%3E%3C/path%3E%3C/svg%3E") no-repeat 0.75rem center;
        background-size: 20px;
    }

    .search-bar input:focus {
        outline: none;
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    }

    /* Table card */
    .table-card {
        background: white;
        border-radius: 12px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        overflow: hidden;
        border: 1px solid #e2e8f0;
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    thead {
        background: linear-gradient(135deg, #f8fafc, #f1f5f9);
        border-bottom: 2px solid #e2e8f0;
    }

    th {
        padding: 1rem 1.5rem;
        text-align: left;
        font-weight: 700;
        font-size: 0.875rem;
        color: #475569;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    tbody tr {
        border-bottom: 1px solid #f1f5f9;
        transition: background 0.2s;
    }

    tbody tr:hover {
        background: #f8fafc;
    }

    tbody tr:last-child {
        border-bottom: none;
    }

    td {
        padding: 1rem 1.5rem;
        color: #334155;
    }

    .id-cell {
        font-weight: 600;
        color: #64748b;
        font-family: monospace;
        font-size: 0.9rem;
    }

    .name-cell {
        font-weight: 600;
        color: #1e293b;
    }

    .email-cell {
        color: #64748b;
        font-size: 0.9rem;
    }

    .date-cell {
        color: #64748b;
        font-size: 0.9rem;
    }

    /* Buttons */
    .btn-view {
        display: inline-flex;
        align-items: center;
        gap: 0.375rem;
        padding: 0.5rem 1rem;
        background: linear-gradient(135deg, #3b82f6, #2563eb);
        color: white;
        text-decoration: none;
        border-radius: 6px;
        font-weight: 600;
        font-size: 0.875rem;
        transition: all 0.2s;
    }

    .btn-view:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
    }

    .btn-view svg {
        width: 16px;
        height: 16px;
    }

    /* Empty state */
    .empty-state {
        text-align: center;
        padding: 4rem 2rem;
        color: #64748b;
    }

    .empty-state svg {
        width: 64px;
        height: 64px;
        margin: 0 auto 1.5rem;
        color: #cbd5e1;
    }

    .empty-state h3 {
        font-size: 1.25rem;
        color: #334155;
        margin: 0 0 0.5rem 0;
    }

    @media (max-width: 768px) {
        .header h2 {
            font-size: 1.5rem;
        }

        th,
        td {
            padding: 0.75rem 1rem;
            font-size: 0.875rem;
        }

        .search-bar {
            max-width: 100%;
        }
    }
</style>

<div class="container">
    <div class="header">
        <h2>
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
            </svg>
            Manage Students
        </h2>
        <div class="stats-badge">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
            </svg>
            <?= $total_students ?> Students
        </div>
    </div>

    <div class="search-bar">
        <input type="text" id="searchInput" placeholder="Search by name or email..." onkeyup="filterTable()">
    </div>

    <div class="table-card">
        <?php if ($total_students > 0): ?>
            <table id="studentsTable">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Joined</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    mysqli_data_seek($res, 0);
                    while ($s = mysqli_fetch_assoc($res)):
                    ?>
                        <tr>
                            <td class="id-cell">#<?= e($s['id']); ?></td>
                            <td class="name-cell"><?= e($s['name']); ?></td>
                            <td class="email-cell"><?= e($s['email']); ?></td>
                            <td class="date-cell"><?= date('M d, Y', strtotime($s['created_at'])); ?></td>
                            <td>
                                <!-- View Button -->
                                <a href="view_student.php?id=<?= $s['id']; ?>" class="btn-view">
                                    View
                                </a>

                                <!-- Delete Button -->
                                <button class="btn-view" style="background: linear-gradient(135deg, #ef4444, #b91c1c);" onclick="confirmDelete(<?= $s['id']; ?>)">
                                    Delete
                                </button>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="empty-state">
                <h3>No Students Found</h3>
                <p>There are no registered students in the system yet.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function filterTable() {
        const input = document.getElementById('searchInput');
        const filter = input.value.toLowerCase();
        const table = document.getElementById('studentsTable');
        const rows = table.getElementsByTagName('tr');
        for (let i = 1; i < rows.length; i++) {
            const name = rows[i].querySelector('.name-cell').textContent.toLowerCase();
            const email = rows[i].querySelector('.email-cell').textContent.toLowerCase();
            rows[i].style.display = (name.includes(filter) || email.includes(filter)) ? '' : 'none';
        }
    }

    function confirmDelete(studentId) {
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
                window.location.href = 'delete_student.php?id=' + studentId;
            }
        });
    }
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>