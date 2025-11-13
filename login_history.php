<?php
session_start();
include 'koneksi_pgsql.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$history_sql = "SELECT lh.*, u.username 
                FROM login_history lh 
                JOIN users u ON lh.user_id = u.id 
                ORDER BY lh.login_time DESC";
$history_result = pg_query($koneksi, $history_sql);

// Hitung total login
$total_login_sql = "SELECT COUNT(*) as total FROM login_history";
$total_login_result = pg_query($koneksi, $total_login_sql);
$total_login = pg_fetch_assoc($total_login_result)['total'];

// Hitung login hari ini
$today_login_sql = "SELECT COUNT(*) as total FROM login_history WHERE DATE(login_time) = CURRENT_DATE";
$today_login_result = pg_query($koneksi, $today_login_sql);
$today_login = pg_fetch_assoc($today_login_result)['total'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login History - Student Database System</title>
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
            text-align: left;
            font-weight: 600;
            font-size: 1.1rem;
            border: none;
        }

        .data-table td {
            padding: 18px;
            text-align: left;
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

        .ip-address {
            font-family: 'Courier New', monospace;
            background: rgba(100, 255, 218, 0.1);
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 0.9rem;
        }

        .badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .badge-success {
            background: rgba(34, 197, 94, 0.2);
            color: #22c55e;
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
                    <span class="logo-icon">📋</span>
                    Login History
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
                <h1 class="section-title">Login History</h1>
                <p class="section-subtitle">
                    Riwayat akses sistem database mahasiswa
                </p>
            </div>

            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon">📊</div>
                    <div class="stat-number"><?php echo $total_login; ?></div>
                    <div class="stat-label">Total Logins</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">📅</div>
                    <div class="stat-number"><?php echo $today_login; ?></div>
                    <div class="stat-label">Today's Logins</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">👤</div>
                    <div class="stat-number"><?php echo $_SESSION['username']; ?></div>
                    <div class="stat-label">Current User</div>
                </div>
            </div>

            <div class="database-table-container">
                <?php if (pg_num_rows($history_result) > 0): ?>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>User</th>
                                <th>Login Time</th>
                                <th>IP Address</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
// PASTIKAN TIMEZONE SUDAH BENAR - tambahkan di awal file setelah session_start()
date_default_timezone_set('Asia/Jakarta'); // Sesuaikan dengan timezone Anda

while ($row = pg_fetch_assoc($history_result)) {
    $login_time = new DateTime($row['login_time']);
    $now = new DateTime();
    $interval = $now->diff($login_time);
    
    // PERBAIKAN: Hitung total menit dan jam dengan benar
    $total_minutes = ($interval->d * 24 * 60) + ($interval->h * 60) + $interval->i;
    $total_hours = floor($total_minutes / 60);
    
    // Format waktu yang lebih akurat
    if ($interval->d > 0) {
        $time_display = $interval->d . ' days ago';
    } else if ($total_hours > 0) {
        $time_display = $total_hours . ' hours ago';
    } else if ($total_minutes > 0) {
        $time_display = $total_minutes . ' minutes ago';
    } else {
        $time_display = 'Just now';
    }
    
    echo "<tr>";
    echo "<td><strong>" . htmlspecialchars($row['username']) . "</strong></td>";
    echo "<td>" . $time_display . "<br><small style='color: var(--text-light);'>" . $login_time->format('Y-m-d H:i:s') . "</small></td>";
    echo "<td><span class='ip-address'>" . htmlspecialchars($row['ip_address']) . "</span></td>";
    echo "<td><span class='badge badge-success'>Success</span></td>";
    echo "</tr>";
}
?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <div class="empty-state">
                        <div class="empty-icon">📭</div>
                        <h3>No Login History</h3>
                        <p>No login records found in the system.</p>
                    </div>
                <?php endif; ?>
            </div>

            <div style="text-align: center; margin-top: 40px;">
                <a href="dashboard.php" class="back-button">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none">
                        <path d="M19 12H5M5 12L12 19M5 12L12 5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    Back to Dashboard
                </a>
            </div>
        </div>
    </section>

    <script src="javascript.js"></script>
</body>
</html>