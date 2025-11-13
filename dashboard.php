<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

include 'koneksi_pgsql.php';

$history_sql = "SELECT lh.*, u.username 
                FROM login_history lh 
                JOIN users u ON lh.user_id = u.id 
                ORDER BY lh.login_time DESC 
                LIMIT 10";
$history_result = pg_query($koneksi, $history_sql);

// Ambil total mahasiswa
$mahasiswa_sql = "SELECT COUNT(*) as total FROM mahasiswa";
$mahasiswa_result = pg_query($koneksi, $mahasiswa_sql);
$total_mahasiswa = pg_fetch_assoc($mahasiswa_result)['total'];

// Ambil total users
$users_sql = "SELECT COUNT(*) as total FROM users";
$users_result = pg_query($koneksi, $users_sql);
$total_users = pg_fetch_assoc($users_result)['total'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Sistem Database Mahasiswa Institut Agama Islam Tebah Remaz</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="stylesheet.css">
    <style>   
        .dashboard-header { text-align: center; margin-bottom: 40px; }
        .welcome-message { color: var(--primary); font-size: 1.1rem; margin-bottom: 10px; }
        .stat-card {
            background: var(--glass);
            padding: 20px;
            border-radius: 12px;
            text-align: center;
            border: 1px solid rgba(100, 255, 218, 0.08);
            transition: transform .25s ease, border-color .25s ease;
        }
        .stat-card:hover { transform: translateY(-4px); border-color: var(--primary); }
        .stat-icon { font-size: 2rem; margin-bottom: 8px; }
        .stat-number { font-size: 2rem; font-weight: 700; color: var(--primary); }
        .stat-label { color: var(--text-light); font-size: .95rem; }
        .action-btn {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px 14px;
            background: rgba(100, 255, 218, 0.06);
            border: 1px solid rgba(100, 255, 218, 0.08);
            border-radius: 10px;
            color: var(--text);
            text-decoration: none;
            transition: all .2s ease;
        }
        .action-btn:hover { transform: translateY(-3px); border-color: var(--primary); background: rgba(100,255,218,0.09); }
        .history-table th { background: var(--gradient); color: var(--secondary); font-weight:600; }
        .user-info { background: var(--glass); padding: 18px; border-radius: 12px; border: 1px solid rgba(100,255,218,0.08); margin-bottom: 20px; }
    </style>
</head>
<body>
    <!-- Loading Screen -->
    <div class="loading-screen">
        <div class="loading-spinner"></div>
    </div>

    <header class="py-3">
        <div class="container d-flex align-items-center justify-content-between">
            <div class="logo d-flex align-items-center gap-2">
                <span class="logo-icon">🚀</span>
                <strong>Dashboard</strong>
            </div>
            <ul class="nav">
                <li class="nav-item me-3">
                    <span class="nav-link welcome">Selamat Datang, <?php echo htmlspecialchars($_SESSION['username']); ?>!</span>
                </li>
                <li class="nav-item">
                    <a href="logout.php" class="nav-link btn btn-outline-secondary btn-sm">Logout</a>
                </li>
            </ul>
        </div>
    </header>

    <section class="data-section">
        <div class="container">
            <div class="dashboard-header">
                <h1 class="section-title">Sistem Database Mahasiswa IAITR</h1>
                <p class="section-subtitle">Pusat Kelola seluruh data mahasiswa Institut Agama Islam Tebah Remaz</p>
            </div>

            <div class="user-info">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h5>User Information</h5>
                        <p class="mb-1"><strong>Username:</strong> <?php echo htmlspecialchars($_SESSION['username']); ?></p>
                        <p class="mb-1"><strong>Role:</strong> <span style="color: var(--primary);"><?php echo htmlspecialchars($_SESSION['role']); ?></span></p>
                        <p class="mb-0"><strong>Login Time:</strong> <?php echo date('Y-m-d H:i:s'); ?></p>
                    </div>
                    <div class="col-md-4 text-md-end mt-3 mt-md-0">
                        <a href="tambah_mahasiswa.php" class="btn btn-success me-2">➕ Tambah Mahasiswa</a>
                        <?php if ($_SESSION['role'] === 'admin'): ?>
                            <a href="tambah_user.php" class="btn btn-outline-primary">👥 Tambah Pengguna</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-sm-6 col-lg-3">
                    <div class="stat-card">
                        <div class="stat-icon">📊</div>
                        <div class="stat-number"><?php echo $total_mahasiswa; ?></div>
                        <div class="stat-label">Total Mahasiswa</div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-3">
                    <div class="stat-card">
                        <div class="stat-icon">👥</div>
                        <div class="stat-number"><?php echo $total_users; ?></div>
                        <div class="stat-label">Pengguna Terdaftar</div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-3">
                    <div class="stat-card">
                        <div class="stat-icon">🔐</div>
                        <div class="stat-number"><?php echo htmlspecialchars($_SESSION['role']); ?></div>
                        <div class="stat-label">Peran Anda</div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-3">
                    <div class="stat-card">
                        <div class="stat-icon">📅</div>
                        <div class="stat-number"><?php echo date('Y'); ?></div>
                        <div class="stat-label">Tahun Saat Ini</div>
                    </div>
                </div>
            </div>

            <div class="row g-4">
                <div class="col-lg-6">
                    <div class="section-card h-100">
                        <h3>📈 Quick Actions</h3>
                        <div class="row row-cols-1 row-cols-md-2 g-3 mt-2">
                            <div class="col">
                                <a href="data_mahasiswa_pgsql.php" class="action-btn w-100">
                                    <span>👀</span> Data Mahasiswa
                                </a>
                            </div>
                            <div class="col">
                                <a href="tambah_mahasiswa.php" class="action-btn w-100">
                                    <span>➕</span> Tambah Mahasiswa
                                </a>
                            </div>
                            <?php if ($_SESSION['role'] === 'admin'): ?>
                            <div class="col">
                                <a href="manage_users.php" class="action-btn w-100">
                                    <span>⚙️</span> Kelola Pengguna
                                </a>
                            </div>
                            <?php endif; ?>
                            <div class="col">
                                <a href="login_history.php" class="action-btn w-100">
                                    <span>📋</span> Riwayat Login
                                </a>
                            </div>
                            <div class="col">
                                <a href="logout.php" class="action-btn w-100">
                                    <span>🚪</span> Logout
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="section-card h-100">
                        <h3>📋 Recent Login Activity</h3>
                        <?php if (pg_num_rows($history_result) > 0): ?>
                            <div class="table-responsive mt-3">
                                <table class="history-table table table-hover table-striped align-middle mb-0">
                                    <thead>
                                        <tr>
                                            <th>User</th>
                                            <th>Login Time</th>
                                            <th>IP Address</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php while ($row = pg_fetch_assoc($history_result)): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($row['username']); ?></td>
                                            <td><?php echo date('M j, H:i', strtotime($row['login_time'])); ?></td>
                                            <td><?php echo htmlspecialchars($row['ip_address']); ?></td>
                                        </tr>
                                        <?php endwhile; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <p class="text-center text-muted py-4 mb-0">No login history available.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="javascript.js"></script>
</body>
</html>