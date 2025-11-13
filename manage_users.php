<?php
session_start();
include 'koneksi_pgsql.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit();
}

if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];
    if ($delete_id != $_SESSION['user_id']) {
        $delete_sql = "DELETE FROM users WHERE id = $1";
        $delete_result = pg_query_params($koneksi, $delete_sql, array($delete_id));
        if ($delete_result) {
            $success = "User berhasil dihapus!";
        } else {
            $error = "Gagal menghapus user: " . pg_last_error($koneksi);
        }
    } else {
        $error = "Tidak dapat menghapus akun sendiri!";
    }
}

// Handle edit user
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_user'])) {
    $user_id = $_POST['user_id'];
    $username = $_POST['username'];
    $role = $_POST['role'];
    
    $update_sql = "UPDATE users SET username = $1, role = $2 WHERE id = $3";
    $update_result = pg_query_params($koneksi, $update_sql, array($username, $role, $user_id));
    
    if ($update_result) {
        $success = "User berhasil diperbarui!";
    } else {
        $error = "Gagal memperbarui user: " . pg_last_error($koneksi);
    }
}

// Ambil semua users
$users_sql = "SELECT * FROM users ORDER BY created_at DESC";
$users_result = pg_query($koneksi, $users_sql);

// Count total users
$total_users_sql = "SELECT COUNT(*) as total FROM users";
$total_users_result = pg_query($koneksi, $total_users_sql);
$total_users = pg_fetch_assoc($total_users_result)['total'];

// Count admin users
$admin_users_sql = "SELECT COUNT(*) as total FROM users WHERE role = 'admin'";
$admin_users_result = pg_query($koneksi, $admin_users_sql);
$total_admins = pg_fetch_assoc($admin_users_result)['total'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users - Student Database System</title>
    <link rel="stylesheet" href="stylesheet.css">
    <style>
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .database-header {
            text-align: center;
            margin-bottom: 50px;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }

        .stat-card {
            background: var(--glass);
            padding: 25px;
            border-radius: 15px;
            text-align: center;
            border: 1px solid rgba(100, 255, 218, 0.1);
            transition: all 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            border-color: var(--primary);
        }

        .stat-icon {
            font-size: 3rem;
            margin-bottom: 15px;
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: bold;
            color: var(--primary);
            margin-bottom: 5px;
        }

        .stat-label {
            color: var(--text-light);
            font-size: 1rem;
        }

        .database-table-container {
            background: var(--glass);
            border-radius: 20px;
            padding: 30px;
            border: 1px solid rgba(100, 255, 218, 0.1);
            margin-bottom: 30px;
            overflow-x: auto;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
            background: rgba(10, 25, 47, 0.5);
            border-radius: 15px;
            overflow: hidden;
        }

        .data-table th {
            background: var(--gradient);
            color: var(--secondary);
            padding: 20px;
            text-align: center;
            font-weight: 600;
            font-size: 1.1rem;
            border: none;
        }

        .data-table td {
            padding: 18px;
            text-align: center;
            border-bottom: 1px solid rgba(100, 255, 218, 0.1);
            color: var(--text);
            font-size: 1rem;
        }

        .data-table tr:last-child td {
            border-bottom: none;
        }

        .data-table tr:hover {
            background: rgba(100, 255, 218, 0.05);
            transition: background 0.3s ease;
        }

        .action-buttons {
            display: flex;
            justify-content: center;
            gap: 10px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 16px;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            font-size: 14px;
        }

        .btn-primary {
            background: var(--primary);
            color: var(--secondary);
        }

        .btn-danger {
            background: #ff6b6b;
            color: white;
        }

        .btn-warning {
            background: #ffd93d;
            color: var(--secondary);
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        .back-button {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: var(--primary);
            text-decoration: none;
            font-weight: 600;
            padding: 12px 25px;
            border: 1px solid var(--primary);
            border-radius: 10px;
            transition: all 0.3s ease;
        }

        .back-button:hover {
            background: var(--primary);
            color: var(--secondary);
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: var(--text-light);
        }

        .empty-icon {
            font-size: 4rem;
            margin-bottom: 20px;
            opacity: 0.5;
        }

        .message {
            margin: 20px 0;
            padding: 15px;
            border-radius: 10px;
            text-align: center;
            font-weight: 500;
        }

        .message.success {
            background: rgba(34, 197, 94, 0.1);
            color: #22c55e;
            border: 1px solid rgba(34, 197, 94, 0.3);
        }

        .message.error {
            background: rgba(239, 68, 68, 0.1);
            color: #ef4444;
            border: 1px solid rgba(239, 68, 68, 0.3);
        }

        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(5px);
        }

        .modal-content {
            background: var(--glass);
            margin: 10% auto;
            padding: 30px;
            border-radius: 20px;
            border: 1px solid rgba(100, 255, 218, 0.2);
            width: 90%;
            max-width: 500px;
            position: relative;
        }

        .close {
            color: var(--text-light);
            float: right;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
        }

        .close:hover {
            color: var(--primary);
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: var(--text);
            font-weight: 500;
        }

        .form-group input, .form-group select {
            width: 100%;
            padding: 12px;
            border: 1px solid rgba(100, 255, 218, 0.2);
            border-radius: 8px;
            background: rgba(10, 25, 47, 0.5);
            color: var(--text);
        }

        @media (max-width: 768px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }
            
            .database-table-container {
                padding: 15px;
            }
            
            .data-table {
                font-size: 0.9rem;
            }
            
            .data-table th,
            .data-table td {
                padding: 12px 8px;
            }
            
            .action-buttons {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <!-- Loading Screen -->
    <div class="loading-screen">
        <div class="loading-spinner"></div>
    </div>

    <header>
        <div class="container">
            <nav>
                <div class="logo">
                    <span class="logo-icon">👥</span>
                    Manage Users
                </div>
                <ul class="nav-links">
                    <li><a href="dashboard.php" class="nav-link">← Back to Dashboard</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <section class="data-section">
        <div class="container">
            <div class="database-header">
                <h1 class="section-title">User Management</h1>
                <p class="section-subtitle">
                    Kelola semua pengguna sistem database mahasiswa
                </p>
            </div>

            <?php if (isset($success)): ?>
                <div class="message success"><?php echo $success; ?></div>
            <?php endif; ?>

            <?php if (isset($error)): ?>
                <div class="message error"><?php echo $error; ?></div>
            <?php endif; ?>

            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon">👥</div>
                    <div class="stat-number"><?php echo $total_users; ?></div>
                    <div class="stat-label">Total Users</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">👑</div>
                    <div class="stat-number"><?php echo $total_admins; ?></div>
                    <div class="stat-label">Admin Users</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">👤</div>
                    <div class="stat-number"><?php echo $total_users - $total_admins; ?></div>
                    <div class="stat-label">Regular Users</div>
                </div>
            </div>

            <div class="database-table-container">
                <?php if (pg_num_rows($users_result) > 0): ?>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Username</th>
                                <th>Role</th>
                                <th>Created At</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            while ($row = pg_fetch_assoc($users_result)) {
                                echo "<tr>";
                                echo "<td>" . htmlspecialchars($row['id']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['username']) . "</td>";
                                echo "<td><span style='color: " . ($row['role'] === 'admin' ? '#64ffda' : '#8892b0') . "; font-weight: 600;'>" . htmlspecialchars($row['role']) . "</span></td>";
                                echo "<td>" . htmlspecialchars($row['created_at']) . "</td>";
                                echo "<td class='action-buttons'>";
                                echo "<button onclick='openEditModal(" . $row['id'] . ", \"" . htmlspecialchars($row['username']) . "\", \"" . htmlspecialchars($row['role']) . "\")' class='btn btn-warning'>Edit</button>";
                                if ($row['id'] != $_SESSION['user_id']) {
                                    echo "<a href='manage_users.php?delete_id=" . $row['id'] . "' class='btn btn-danger' onclick='return confirm(\"Are you sure you want to delete this user?\")'>Delete</a>";
                                } else {
                                    echo "<span style='color: var(--text-light); padding: 8px 16px;'>Current User</span>";
                                }
                                echo "</td>";
                                echo "</tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <div class="empty-state">
                        <div class="empty-icon">📭</div>
                        <h3>No Users Found</h3>
                        <p>No users are registered in the system.</p>
                    </div>
                <?php endif; ?>
            </div>

            <div class="action-buttons" style="justify-content: center; margin-top: 30px;">
                <a href="dashboard.php" class="back-button">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none">
                        <path d="M19 12H5M5 12L12 19M5 12L12 5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    Back to Dashboard
                </a>
                <a href="tambah_user.php" class="btn btn-primary">
                    <span>Add New User</span>
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none">
                        <path d="M12 5V19M5 12H19" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </a>
            </div>
        </div>
    </section>

    <!-- Edit User Modal -->
    <div id="editModal" class="modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <h2 style="color: var(--primary); margin-bottom: 20px;">Edit User</h2>
            <form method="POST" action="">
                <input type="hidden" name="edit_user" value="1">
                <input type="hidden" id="edit_user_id" name="user_id">
                
                <div class="form-group">
                    <label for="edit_username">Username</label>
                    <input type="text" id="edit_username" name="username" required>
                </div>
                
                <div class="form-group">
                    <label for="edit_role">Role</label>
                    <select id="edit_role" name="role" required>
                        <option value="user">User</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>
                
                <div style="display: flex; gap: 10px; margin-top: 30px;">
                    <button type="button" class="btn btn-outline" onclick="closeEditModal()" style="flex: 1;">Cancel</button>
                    <button type="submit" class="btn btn-primary" style="flex: 1;">Update User</button>
                </div>
            </form>
        </div>
    </div>

    <script src="javascript.js"></script>
    <script>
        // Modal functions
        const modal = document.getElementById('editModal');
        const span = document.getElementsByClassName("close")[0];

        function openEditModal(id, username, role) {
            document.getElementById('edit_user_id').value = id;
            document.getElementById('edit_username').value = username;
            document.getElementById('edit_role').value = role;
            modal.style.display = "block";
        }

        function closeEditModal() {
            modal.style.display = "none";
        }

        span.onclick = function() {
            modal.style.display = "none";
        }

        window.onclick = function(event) {
            if (event.target == modal) {
                modal.style.display = "none";
            }
        }
    </script>
</body>
</html>