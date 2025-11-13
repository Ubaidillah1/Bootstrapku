<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

include 'koneksi_pgsql.php';

$mahasiswa_sql = "SELECT COUNT(*) as total FROM mahasiswa";
$mahasiswa_result = pg_query($koneksi, $mahasiswa_sql);
$total_mahasiswa = pg_fetch_assoc($mahasiswa_result)['total'];

$users_sql = "SELECT COUNT(*) as total FROM users";
$users_result = pg_query($koneksi, $users_sql);
$total_users = pg_fetch_assoc($users_result)['total'];

// Data untuk chart (mahasiswa per status)
$status_sql = "SELECT status, COUNT(*) as count FROM mahasiswa GROUP BY status";
$status_result = pg_query($koneksi, $status_sql);
$status_data = [];
while ($row = pg_fetch_assoc($status_result)) {
    $status_data[] = $row;
}

// Data login hari ini
$today_logins_sql = "SELECT COUNT(*) as total FROM login_history WHERE DATE(login_time) = CURRENT_DATE";
$today_logins_result = pg_query($koneksi, $today_logins_sql);
$today_logins = pg_fetch_assoc($today_logins_result)['total'];

// Recent activities
$recent_sql = "SELECT lh.*, u.username 
               FROM login_history lh 
               JOIN users u ON lh.user_id = u.id 
               ORDER BY lh.login_time DESC 
               LIMIT 8";
$recent_result = pg_query($koneksi, $recent_sql);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Enhanced - Sistem Database Mahasiswa</title>
    <link rel="stylesheet" href="stylesheet.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        :root {
            --primary: #64ffda;
            --secondary: #0a192f;
            --text: #ccd6f6;
            --text-light: #8892b0;
            --glass: rgba(255, 255, 255, 0.1);
            --gradient: linear-gradient(135deg, #64ffda 0%, #0a192f 100%);
            --shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
        }

        .dashboard-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .welcome-banner {
            background: linear-gradient(135deg, #64ffda 0%, #0a192f 100%);
            border-radius: 20px;
            padding: 40px;
            margin-bottom: 30px;
            position: relative;
            overflow: hidden;
        }

        .welcome-banner::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 100" fill="%2364ffda" opacity="0.1"><polygon points="0,0 1000,50 1000,100 0,100"/></svg>');
            background-size: cover;
        }

        .welcome-content {
            position: relative;
            z-index: 2;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }

        .stat-card {
            background: var(--glass);
            padding: 30px;
            border-radius: 20px;
            border: 1px solid rgba(100, 255, 218, 0.1);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(100, 255, 218, 0.1), transparent);
            transition: left 0.5s ease;
        }

        .stat-card:hover::before {
            left: 100%;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            border-color: var(--primary);
        }

        .stat-icon {
            font-size: 3rem;
            margin-bottom: 15px;
            display: inline-block;
            animation: float 3s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }

        .stat-number {
            font-size: 2.8rem;
            font-weight: bold;
            color: var(--primary);
            margin-bottom: 5px;
            background: linear-gradient(135deg, var(--primary) 0%, #ccd6f6 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .stat-label {
            color: var(--text-light);
            font-size: 1rem;
            font-weight: 500;
        }

        .main-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 30px;
            margin-bottom: 40px;
        }

        .chart-container {
            background: var(--glass);
            border-radius: 20px;
            padding: 30px;
            border: 1px solid rgba(100, 255, 218, 0.1);
        }

        .activities-container {
            background: var(--glass);
            border-radius: 20px;
            padding: 30px;
            border: 1px solid rgba(100, 255, 218, 0.1);
            max-height: 500px;
            overflow-y: auto;
        }

        .activities-container::-webkit-scrollbar {
            width: 6px;
        }

        .activities-container::-webkit-scrollbar-track {
            background: rgba(100, 255, 218, 0.1);
            border-radius: 3px;
        }

        .activities-container::-webkit-scrollbar-thumb {
            background: var(--primary);
            border-radius: 3px;
        }

        .activity-item {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 15px;
            border-bottom: 1px solid rgba(100, 255, 218, 0.1);
            transition: background 0.3s ease;
        }

        .activity-item:hover {
            background: rgba(100, 255, 218, 0.05);
        }

        .activity-item:last-child {
            border-bottom: none;
        }

        .activity-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: rgba(100, 255, 218, 0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
        }

        .activity-content {
            flex: 1;
        }

        .activity-title {
            color: var(--text);
            font-weight: 500;
            margin-bottom: 5px;
        }

        .activity-time {
            color: var(--text-light);
            font-size: 0.9rem;
        }

        .quick-actions {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }

        .action-card {
            background: var(--glass);
            padding: 25px;
            border-radius: 15px;
            border: 1px solid rgba(100, 255, 218, 0.1);
            text-align: center;
            transition: all 0.3s ease;
            cursor: pointer;
            text-decoration: none;
            color: inherit;
        }

        .action-card:hover {
            transform: translateY(-5px);
            border-color: var(--primary);
            background: rgba(100, 255, 218, 0.05);
        }

        .action-icon {
            font-size: 2.5rem;
            margin-bottom: 15px;
            display: block;
        }

        .action-title {
            color: var(--text);
            font-weight: 600;
            margin-bottom: 5px;
        }

        .action-desc {
            color: var(--text-light);
            font-size: 0.9rem;
        }

        .user-profile {
            background: var(--glass);
            border-radius: 20px;
            padding: 30px;
            border: 1px solid rgba(100, 255, 218, 0.1);
            text-align: center;
        }

        .profile-avatar {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary) 0%, #0a192f 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            margin: 0 auto 20px;
            border: 3px solid rgba(100, 255, 218, 0.3);
        }

        .profile-name {
            color: var(--text);
            font-size: 1.3rem;
            font-weight: 600;
            margin-bottom: 5px;
        }

        .profile-role {
            color: var(--primary);
            font-weight: 500;
            margin-bottom: 20px;
            padding: 5px 15px;
            background: rgba(100, 255, 218, 0.1);
            border-radius: 20px;
            display: inline-block;
        }

        .profile-stats {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-top: 20px;
        }

        .profile-stat {
            text-align: center;
        }

        .profile-stat-number {
            color: var(--primary);
            font-size: 1.5rem;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .profile-stat-label {
            color: var(--text-light);
            font-size: 0.9rem;
        }

        @media (max-width: 1024px) {
            .main-grid {
                grid-template-columns: 1fr;
            }
            
            .stats-grid {
                grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            }
        }

        @media (max-width: 768px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }
            
            .quick-actions {
                grid-template-columns: 1fr;
            }
            
            .welcome-banner {
                padding: 30px 20px;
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
                    <span class="logo-icon">🚀</span>
                    Dashboard Enhanced
                </div>
                <ul class="nav-links">
                    <li><span class="nav-link welcome">Selamat Datang, <?php echo $_SESSION['username']; ?>!</span></li>
                    <li><a href="logout.php" class="nav-link login-btn-nav">Logout</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <section class="data-section">
        <div class="dashboard-container">
            <!-- Welcome Banner -->
            <div class="welcome-banner">
                <div class="welcome-content">
                    <h1 style="color: var(--text); font-size: 2.5rem; margin-bottom: 10px;">
                        Selamat Datang di Sistem IAITR
                    </h1>
                    <p style="color: var(--text-light); font-size: 1.2rem; margin-bottom: 20px;">
                        Kelola data mahasiswa dengan mudah dan efisien
                    </p>
                    <div style="display: flex; gap: 15px; flex-wrap: wrap;">
                        <span style="background: rgba(255,255,255,0.1); padding: 8px 16px; border-radius: 20px; color: var(--text);">
                            📅 <?php echo date('l, d F Y'); ?>
                        </span>
                        <span style="background: rgba(255,255,255,0.1); padding: 8px 16px; border-radius: 20px; color: var(--text);">
                            👤 Role: <?php echo $_SESSION['role']; ?>
                        </span>
                    </div>
                </div>
            </div>

            <!-- Statistics Grid -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon">👨‍🎓</div>
                    <div class="stat-number"><?php echo $total_mahasiswa; ?></div>
                    <div class="stat-label">Total Mahasiswa</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">👥</div>
                    <div class="stat-number"><?php echo $total_users; ?></div>
                    <div class="stat-label">Pengguna Sistem</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">📊</div>
                    <div class="stat-number"><?php echo $today_logins; ?></div>
                    <div class="stat-label">Login Hari Ini</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">⚡</div>
                    <div class="stat-number"><?php echo date('Y'); ?></div>
                    <div class="stat-label">Tahun Akademik</div>
                </div>
            </div>

            <!-- Main Content Grid -->
            <div class="main-grid">
                <!-- Left Column - Charts & Actions -->
                <div>
                    <!-- Quick Actions -->
                    <div class="quick-actions">
                        <a href="data_mahasiswa_pgsql.php" class="action-card">
                            <span class="action-icon">📋</span>
                            <div class="action-title">Data Mahasiswa</div>
                            <div class="action-desc">Kelola data mahasiswa</div>
                        </a>
                        <a href="tambah_mahasiswa.php" class="action-card">
                            <span class="action-icon">➕</span>
                            <div class="action-title">Tambah Mahasiswa</div>
                            <div class="action-desc">Input data baru</div>
                        </a>
                        <?php if ($_SESSION['role'] === 'admin'): ?>
                        <a href="manage_users.php" class="action-card">
                            <span class="action-icon">👥</span>
                            <div class="action-title">Kelola User</div>
                            <div class="action-desc">Manajemen pengguna</div>
                        </a>
                        <a href="database_manager.php" class="action-card">
                            <span class="action-icon">⚙️</span>
                            <div class="action-title">Database Manager</div>
                            <div class="action-desc">Kelola database</div>
                        </a>
                        <?php endif; ?>
                        <a href="login_history.php" class="action-card">
                            <span class="action-icon">📈</span>
                            <div class="action-title">Riwayat Login</div>
                            <div class="action-desc">Monitoring akses</div>
                        </a>
                        <a href="features.php" class="action-card">
                            <span class="action-icon">🔧</span>
                            <div class="action-title">Cara Kerja</div>
                            <div class="action-desc">Pelajari sistem</div>
                        </a>
                    </div>

                    <!-- Chart Container -->
                    <div class="chart-container">
                        <h3 style="color: var(--primary); margin-bottom: 25px; text-align: center;">
                            📊 Distribusi Status Mahasiswa
                        </h3>
                        <canvas id="statusChart" width="400" height="200"></canvas>
                    </div>
                </div>

                <!-- Right Column - Profile & Activities -->
                <div>
                    <!-- User Profile -->
                    <div class="user-profile">
                        <div class="profile-avatar">
                            <?php echo strtoupper(substr($_SESSION['username'], 0, 1)); ?>
                        </div>
                        <div class="profile-name"><?php echo $_SESSION['username']; ?></div>
                        <div class="profile-role"><?php echo $_SESSION['role']; ?></div>
                        
                        <div class="profile-stats">
                            <div class="profile-stat">
                                <div class="profile-stat-number"><?php echo $total_mahasiswa; ?></div>
                                <div class="profile-stat-label">Mahasiswa</div>
                            </div>
                            <div class="profile-stat">
                                <div class="profile-stat-number"><?php echo $today_logins; ?></div>
                                <div class="profile-stat-label">Login Hari Ini</div>
                            </div>
                        </div>
                    </div>

                    <!-- Recent Activities -->
                    <div class="activities-container">
                        <h3 style="color: var(--primary); margin-bottom: 20px; text-align: center;">
                            🔔 Aktivitas Terbaru
                        </h3>
                        <?php if (pg_num_rows($recent_result) > 0): ?>
                            <?php while ($row = pg_fetch_assoc($recent_result)): ?>
                                <div class="activity-item">
                                    <div class="activity-icon">🔐</div>
                                    <div class="activity-content">
                                        <div class="activity-title">
                                            <?php echo htmlspecialchars($row['username']); ?> login
                                        </div>
                                        <div class="activity-time">
                                            <?php 
                                            $login_time = new DateTime($row['login_time']);
                                            echo $login_time->format('H:i') . ' • ' . $login_time->format('d M Y');
                                            ?>
                                        </div>
                                    </div>
                                </div>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <div style="text-align: center; color: var(--text-light); padding: 20px;">
                                Tidak ada aktivitas terbaru
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script src="javascript.js"></script>
    <script>
        // Status Distribution Chart
        const statusCtx = document.getElementById('statusChart').getContext('2d');
        const statusChart = new Chart(statusCtx, {
            type: 'doughnut',
            data: {
                labels: [
                    <?php 
                    foreach ($status_data as $status) {
                        echo "'" . $status['status'] . "',";
                    }
                    ?>
                ],
                datasets: [{
                    data: [
                        <?php 
                        foreach ($status_data as $status) {
                            echo $status['count'] . ",";
                        }
                        ?>
                    ],
                    backgroundColor: [
                        '#64ffda',
                        '#3b82f6',
                        '#f59e0b',
                        '#ef4444',
                        '#8b5cf6',
                        '#06b6d4'
                    ],
                    borderWidth: 2,
                    borderColor: '#0a192f'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            color: '#ccd6f6',
                            font: {
                                size: 12
                            }
                        }
                    }
                },
                animation: {
                    animateScale: true,
                    animateRotate: true
                }
            }
        });

        // Add real-time clock
        function updateClock() {
            const now = new Date();
            const options = { 
                weekday: 'long', 
                year: 'numeric', 
                month: 'long', 
                day: 'numeric',
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit'
            };
            document.querySelector('[style*="background: rgba(255,255,255,0.1);"]').textContent = 
                '📅 ' + now.toLocaleDateString('id-ID', options);
        }

        setInterval(updateClock, 1000);
        updateClock();

        // Add particle effect to welcome banner
        document.addEventListener('DOMContentLoaded', function() {
            const banner = document.querySelector('.welcome-banner');
            const particles = 15;
            
            for (let i = 0; i < particles; i++) {
                const particle = document.createElement('div');
                particle.style.position = 'absolute';
                particle.style.width = '4px';
                particle.style.height = '4px';
                particle.style.background = 'rgba(100, 255, 218, 0.3)';
                particle.style.borderRadius = '50%';
                particle.style.left = Math.random() * 100 + '%';
                particle.style.top = Math.random() * 100 + '%';
                particle.style.animation = `floatParticle ${3 + Math.random() * 4}s infinite ease-in-out`;
                particle.style.animationDelay = Math.random() * 2 + 's';
                banner.appendChild(particle);
            }

            const style = document.createElement('style');
            style.textContent = `
                @keyframes floatParticle {
                    0%, 100% { transform: translate(0, 0) scale(1); opacity: 0.3; }
                    50% { transform: translate(${Math.random() * 20 - 10}px, ${Math.random() * 20 - 10}px) scale(1.5); opacity: 0.8; }
                }
            `;
            document.head.appendChild(style);
        });
    </script>
</body>
</html>