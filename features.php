<?php
session_start();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cara Kerja Sistem - Sistem Database Mahasiswa IAITR</title>
    <link rel="stylesheet" href="stylesheet.css">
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

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'SF Pro Display', -apple-system, BlinkMacSystemFont, sans-serif;
            background: var(--secondary);
            color: var(--text);
            line-height: 1.6;
            overflow-x: hidden;
        }

        .features-hero {
            min-height: 60vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #0a192f 0%, #112240 100%);
            position: relative;
            overflow: hidden;
            text-align: center;
        }

        .features-hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: 
                radial-gradient(circle at 20% 80%, rgba(100, 255, 218, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(100, 255, 218, 0.05) 0%, transparent 50%);
        }

        .hero-content {
            z-index: 2;
            max-width: 800px;
            padding: 0 20px;
        }

        .hero-icon {
            font-size: 4rem;
            margin-bottom: 20px;
            animation: float 3s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }

        .hero-content {
            z-index: 2;
            max-width: 900px;
            padding: 40px 20px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            gap: 10px;
        }

        .hero-title {
            font-size: clamp(2rem, 6vw, 3.5rem);
            font-weight: 700;
            line-height: 1.05;
            margin: 0 0 12px 0;
            background: linear-gradient(135deg, var(--primary) 0%, #ccd6f6 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            color: transparent;
            text-wrap: balance;
            word-break: keep-all;
        }

        .hero-subtitle {
            font-size: clamp(1rem, 2.2vw, 1.3rem);
            color: var(--text-light);
            margin: 0;
            max-width: 820px;
            line-height: 1.6;
            padding: 0 10px;
        }

        /* Small adjustments for very small screens */
        @media (max-width: 420px) {
            .hero-content {
            padding: 28px 16px;
            }

            .hero-title {
            letter-spacing: -0.5px;
            }

            .hero-subtitle {
            font-size: 0.95rem;
            padding: 0 6px;
            }
        }

        /* Navigation Tabs */
        .features-nav {
            background: var(--glass);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(100, 255, 218, 0.1);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .nav-tabs {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 10px;
            padding: 20px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .tab-btn {
            padding: 15px 25px;
            background: transparent;
            border: 1px solid rgba(100, 255, 218, 0.2);
            color: var(--text);
            border-radius: 50px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .tab-btn:hover {
            border-color: var(--primary);
            transform: translateY(-2px);
        }

        .tab-btn.active {
            background: var(--primary);
            color: var(--secondary);
            border-color: var(--primary);
        }

        /* Content Sections */
        .features-content {
            padding: 80px 0;
        }

        .tab-content {
            display: none;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .tab-content.active {
            display: block;
            animation: fadeIn 0.5s ease-in;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .section-title {
            font-size: 2.5rem;
            color: var(--primary);
            text-align: center;
            margin-bottom: 50px;
        }

        .feature-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 30px;
            margin-bottom: 60px;
        }

        .feature-card {
            background: var(--glass);
            padding: 40px 30px;
            border-radius: 20px;
            border: 1px solid rgba(100, 255, 218, 0.1);
            transition: all 0.3s ease;
            text-align: center;
        }

        .feature-card:hover {
            transform: translateY(-10px);
            border-color: var(--primary);
            box-shadow: var(--shadow);
        }

        .feature-icon {
            font-size: 3rem;
            margin-bottom: 20px;
        }

        .feature-title {
            font-size: 1.5rem;
            color: var(--primary);
            margin-bottom: 15px;
        }

        .feature-description {
            color: var(--text-light);
            line-height: 1.6;
        }

        /* Architecture Diagram */
        .architecture {
            background: var(--glass);
            border-radius: 20px;
            padding: 40px;
            margin: 60px 0;
            border: 1px solid rgba(100, 255, 218, 0.1);
        }

        .diagram {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-top: 40px;
        }

        .diagram-item {
            background: rgba(10, 25, 47, 0.5);
            padding: 25px;
            border-radius: 15px;
            text-align: center;
            border: 1px solid rgba(100, 255, 218, 0.1);
        }

        .diagram-arrow {
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            color: var(--primary);
        }

        /* Workflow */
        .workflow {
            display: flex;
            flex-direction: column;
            gap: 30px;
            margin: 50px 0;
        }

        .workflow-step {
            display: flex;
            align-items: center;
            gap: 30px;
            background: var(--glass);
            padding: 30px;
            border-radius: 15px;
            border: 1px solid rgba(100, 255, 218, 0.1);
        }

        .step-number {
            background: var(--primary);
            color: var(--secondary);
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            font-weight: bold;
            flex-shrink: 0;
        }

        .step-content {
            flex: 1;
        }

        .step-title {
            font-size: 1.3rem;
            color: var(--primary);
            margin-bottom: 10px;
        }

        /* Security Features */
        .security-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 25px;
            margin: 50px 0;
        }

        .security-item {
            background: var(--glass);
            padding: 30px;
            border-radius: 15px;
            border: 1px solid rgba(100, 255, 218, 0.1);
            text-align: center;
        }

        .security-icon {
            font-size: 2.5rem;
            margin-bottom: 15px;
        }

        /* CTA Section */
        .cta-section {
            text-align: center;
            padding: 80px 0;
            background: linear-gradient(135deg, #0a192f 0%, #112240 100%);
        }

        .cta-buttons {
            display: flex;
            gap: 20px;
            justify-content: center;
            margin-top: 40px;
            flex-wrap: wrap;
        }

        .btn {
            padding: 15px 40px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            border: 2px solid transparent;
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }

        .btn-primary {
            background: var(--primary);
            color: var(--secondary);
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow);
        }

        .btn-outline {
            border-color: var(--primary);
            color: var(--primary);
        }

        .btn-outline:hover {
            background: var(--primary);
            color: var(--secondary);
        }

        /* Code Examples */
        .code-example {
            background: #1a1a1a;
            border-radius: 10px;
            padding: 25px;
            margin: 20px 0;
            border: 1px solid #333;
            overflow-x: auto;
        }

        .code-example pre {
            color: #64ffda;
            font-family: 'Courier New', monospace;
            line-height: 1.5;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .hero-title {
                font-size: 2.5rem;
            }

            .nav-tabs {
                flex-direction: column;
                align-items: center;
            }

            .tab-btn {
                width: 100%;
                max-width: 300px;
                justify-content: center;
            }

            .workflow-step {
                flex-direction: column;
                text-align: center;
            }

            .cta-buttons {
                flex-direction: column;
                align-items: center;
            }

            .btn {
                width: 100%;
                max-width: 250px;
                justify-content: center;
            }
        }
    </style>
</head>
<body>
    <!-- Loading Screen -->
    <div class="loading-screen">
        <div class="loading-spinner"></div>
    </div>

    <!-- Header -->
    <header>
        <div class="container">
            <nav>
                <div class="logo">
                    <span class="logo-icon">🚀</span>
                    Cara Kerja Sistem
                </div>
                <ul class="nav-links">
                    <li><a href="index.php" class="nav-link">← Kembali ke Beranda</a></li>
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <li><a href="dashboard.php" class="nav-link login-btn-nav">Dashboard</a></li>
                    <?php else: ?>
                        <li><a href="login.php" class="nav-link login-btn-nav">Login</a></li>
                    <?php endif; ?>
                </ul>
            </nav>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="features-hero">
        <div class="hero-content">
            <div class="hero-icon">🔧</div>
            <h1 class="hero-title">Cara Kerja Sistem Database Mahasiswa</h1>
            <p class="hero-subtitle">
                Pelajari bagaimana sistem Database Mahasiswa IAITR bekerja dan fitur-fitur yang tersedia
            </p>
        </div>
    </section>

    <!-- Navigation Tabs -->
    <section class="features-nav">
        <div class="nav-tabs">
            <button class="tab-btn active" onclick="switchTab('overview')">
                <span>📋</span> Gambaran Umum
            </button>
            <button class="tab-btn" onclick="switchTab('architecture')">
                <span>🏗️</span> Arsitektur Sistem
            </button>
            <button class="tab-btn" onclick="switchTab('features')">
                <span>⭐</span> Fitur Utama
            </button>
            <button class="tab-btn" onclick="switchTab('workflow')">
                <span>🔄</span> Alur Kerja
            </button>
            <button class="tab-btn" onclick="switchTab('security')">
                <span>🔒</span> Keamanan
            </button>
            <button class="tab-btn" onclick="switchTab('technology')">
                <span>💻</span> Teknologi
            </button>
        </div>
    </section>

    <!-- Content Sections -->
    <section class="features-content">
        <!-- Overview Tab -->
        <div id="overview" class="tab-content active">
            <h2 class="section-title">Gambaran Umum Sistem</h2>
            
            <div class="feature-grid">
                <div class="feature-card">
                    <div class="feature-icon">🎯</div>
                    <h3 class="feature-title">Tujuan Sistem</h3>
                    <p class="feature-description">
                        Sistem Database Mahasiswa IAITR dirancang untuk mengelola data mahasiswa secara efisien, 
                        aman, dan terpusat. Sistem ini memudahkan administrasi akademik dan monitoring aktivitas.
                    </p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">👥</div>
                    <h3 class="feature-title">Pengguna Sistem</h3>
                    <p class="feature-description">
                        Sistem mendukung multi-level user dengan hak akses berbeda: Admin memiliki akses penuh, 
                        sedangkan User regular dapat melihat dan mengelola data terbatas.
                    </p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">📊</div>
                    <h3 class="feature-title">Fungsi Utama</h3>
                    <p class="feature-description">
                        Manajemen data mahasiswa, monitoring login, analitik real-time, dan reporting system 
                        yang terintegrasi dalam satu platform.
                    </p>
                </div>
            </div>

            <div class="architecture">
                <h3 style="color: var(--primary); text-align: center; margin-bottom: 30px;">
                    Konsep Dasar Sistem
                </h3>
                <div style="text-align: center; color: var(--text-light); line-height: 1.8;">
                    <p>Sistem dibangun dengan arsitektur three-tier yang memisahkan:</p>
                    <br>
                    <p><strong>Presentation Layer:</strong> Interface pengguna (HTML, CSS, JavaScript)</p>
                    <p><strong>Application Layer:</strong> Logika bisnis (PHP)</p>
                    <p><strong>Data Layer:</strong> Penyimpanan data (PostgreSQL)</p>
                </div>
            </div>
        </div>

        <!-- Architecture Tab -->
        <div id="architecture" class="tab-content">
            <h2 class="section-title">Arsitektur Sistem</h2>

            <div class="diagram">
                <div class="diagram-item">
                    <div style="font-size: 2rem; margin-bottom: 10px;">👤</div>
                    <h4>User Interface</h4>
                    <p style="color: var(--text-light); margin-top: 10px;">Frontend responsive dengan design modern</p>
                </div>

                <div class="diagram-arrow">➡️</div>

                <div class="diagram-item">
                    <div style="font-size: 2rem; margin-bottom: 10px;">🌐</div>
                    <h4>PHP Backend</h4>
                    <p style="color: var(--text-light); margin-top: 10px;">Logika aplikasi dan session management</p>
                </div>

                <div class="diagram-arrow">➡️</div>

                <div class="diagram-item">
                    <div style="font-size: 2rem; margin-bottom: 10px;">🗄️</div>
                    <h4>PostgreSQL</h4>
                    <p style="color: var(--text-light); margin-top: 10px;">Database relational yang scalable</p>
                </div>
            </div>

            <div class="feature-grid" style="margin-top: 50px;">
                <div class="feature-card">
                    <div class="feature-icon">🔐</div>
                    <h3 class="feature-title">Authentication Layer</h3>
                    <p class="feature-description">
                        Sistem login dengan session management dan role-based access control. 
                        Setiap aktivitas dicatat dalam login history.
                    </p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">📝</div>
                    <h3 class="feature-title">Business Logic</h3>
                    <p class="feature-description">
                        PHP menangani semua logika bisnis termasuk validasi data, 
                        processing form, dan komunikasi dengan database.
                    </p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">🛡️</div>
                    <h3 class="feature-title">Security Layer</h3>
                    <p class="feature-description">
                        Multiple layer keamanan termasuk input validation, SQL injection protection, 
                        dan XSS prevention.
                    </p>
                </div>
            </div>
        </div>

        <!-- Features Tab -->
        <div id="features" class="tab-content">
            <h2 class="section-title">Fitur Utama Sistem</h2>

            <div class="feature-grid">
                <div class="feature-card">
                    <div class="feature-icon">👨‍🎓</div>
                    <h3 class="feature-title">Manajemen Data Mahasiswa</h3>
                    <p class="feature-description">
                        CRUD operations lengkap untuk data mahasiswa dengan validasi real-time 
                        dan pencarian advanced.
                    </p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">🔍</div>
                    <h3 class="feature-title">Advanced Search</h3>
                    <p class="feature-description">
                        Pencarian multi-kolom dengan filter dinamis dan real-time results.
                    </p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">📈</div>
                    <h3 class="feature-title">Dashboard Analytics</h3>
                    <p class="feature-description">
                        Statistik real-time dengan visualisasi data yang informatif dan interaktif.
                    </p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">👥</div>
                    <h3 class="feature-title">User Management</h3>
                    <p class="feature-description">
                        Sistem multi-user dengan role-based permissions dan management tools.
                    </p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">📋</div>
                    <h3 class="feature-title">Activity Logging</h3>
                    <p class="feature-description">
                        Pencatatan lengkap semua aktivitas login dan perubahan data.
                    </p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">⚙️</div>
                    <h3 class="feature-title">Database Management</h3>
                    <p class="feature-description">
                        Tools advanced untuk manage database structure dan execute custom queries.
                    </p>
                </div>
            </div>
        </div>

        <!-- Workflow Tab -->
        <div id="workflow" class="tab-content">
            <h2 class="section-title">Alur Kerja Sistem</h2>

            <div class="workflow">
                <div class="workflow-step">
                    <div class="step-number">1</div>
                    <div class="step-content">
                        <h3 class="step-title">Authentication & Authorization</h3>
                        <p>User login dengan username/password. Sistem memverifikasi kredensial dan menentukan role access.</p>
                    </div>
                </div>

                <div class="workflow-step">
                    <div class="step-number">2</div>
                    <div class="step-content">
                        <h3 class="step-title">Session Management</h3>
                        <p>PHP membuat session untuk menjaga state login dan mengontrol akses ke halaman terproteksi.</p>
                    </div>
                </div>

                <div class="workflow-step">
                    <div class="step-number">3</div>
                    <div class="step-content">
                        <h3 class="step-title">Data Processing</h3>
                        <p>Backend memproses request, validasi input, dan berkomunikasi dengan database PostgreSQL.</p>
                    </div>
                </div>

                <div class="workflow-step">
                    <div class="step-number">4</div>
                    <div class="step-content">
                        <h3 class="step-title">Response Generation</h3>
                        <p>System meng-generate HTML response dengan data terbaru dan mengirimkannya ke browser.</p>
                    </div>
                </div>

                <div class="workflow-step">
                    <div class="step-number">5</div>
                    <div class="step-content">
                        <h3 class="step-title">Client-side Interaction</h3>
                        <p>JavaScript menangani interaksi user, animasi, dan real-time updates tanpa reload page.</p>
                    </div>
                </div>
            </div>

            <div class="code-example">
                <pre><code>// Contoh alur authentication
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// Role-based access control
if ($_SESSION['role'] !== 'admin') {
    die('Access denied');
}

// Process data dengan security
$input = htmlspecialchars($_POST['data']);
$result = pg_query_params($koneksi, $sql, $params);</code></pre>
            </div>
        </div>

        <!-- Security Tab -->
        <div id="security" class="tab-content">
            <h2 class="section-title">Sistem Keamanan</h2>

            <div class="security-grid">
                <div class="security-item">
                    <div class="security-icon">🔑</div>
                    <h3>Session Protection</h3>
                    <p style="color: var(--text-light); margin-top: 15px;">
                        Session management dengan timeout automatic dan regeneration ID.
                    </p>
                </div>

                <div class="security-item">
                    <div class="security-icon">🛡️</div>
                    <h3>SQL Injection Prevention</h3>
                    <p style="color: var(--text-light); margin-top: 15px;">
                        Menggunakan parameterized queries dengan pg_query_params().
                    </p>
                </div>

                <div class="security-item">
                    <div class="security-icon">🚫</div>
                    <h3>XSS Protection</h3>
                    <p style="color: var(--text-light); margin-top: 15px;">
                        htmlspecialchars() untuk mencegah cross-site scripting attacks.
                    </p>
                </div>

                <div class="security-item">
                    <div class="security-icon">📝</div>
                    <h3>Input Validation</h3>
                    <p style="color: var(--text-light); margin-top: 15px;">
                        Server-side validation untuk semua user inputs.
                    </p>
                </div>

                <div class="security-item">
                    <div class="security-icon">👁️</div>
                    <h3>Activity Monitoring</h3>
                    <p style="color: var(--text-light); margin-top: 15px;">
                        Logging semua aktivitas user dan login attempts.
                    </p>
                </div>

                <div class="security-item">
                    <div class="security-icon">🎭</div>
                    <h3>Role-Based Access</h3>
                    <p style="color: var(--text-light); margin-top: 15px;">
                        Pembatasan akses berdasarkan role user (admin/user).
                    </p>
                </div>
            </div>

            <div class="code-example">
                <pre><code>// Contoh security implementation
// SQL Injection Prevention
$sql = "SELECT * FROM users WHERE id = $1";
$result = pg_query_params($conn, $sql, array($user_id));

// XSS Prevention
echo htmlspecialchars($user_input, ENT_QUOTES, 'UTF-8');

// Session Security
session_regenerate_id(true);
ini_set('session.cookie_httponly', 1);</code></pre>
            </div>
        </div>

        <!-- Technology Tab -->
        <div id="technology" class="tab-content">
            <h2 class="section-title">Teknologi yang Digunakan</h2>

            <div class="feature-grid">
                <div class="feature-card">
                    <div class="feature-icon">🐘</div>
                    <h3 class="feature-title">PostgreSQL</h3>
                    <p class="feature-description">
                        Database relational yang powerful dengan support untuk complex queries, 
                        transactions, dan data integrity.
                    </p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">🔄</div>
                    <h3 class="feature-title">PHP 7.4+</h3>
                    <p class="feature-description">
                        Server-side scripting language untuk business logic dan database operations.
                    </p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">🎨</div>
                    <h3 class="feature-title">HTML5 + CSS3</h3>
                    <p class="feature-description">
                        Modern web standards untuk responsive dan accessible user interface.
                    </p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">⚡</div>
                    <h3 class="feature-title">JavaScript ES6+</h3>
                    <p class="feature-description">
                        Client-side interactivity, animations, dan real-time features.
                    </p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">🔧</div>
                    <h3 class="feature-title">Apache/Nginx</h3>
                    <p class="feature-description">
                        Web server untuk handling HTTP requests dan serve static content.
                    </p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">🎯</div>
                    <h3 class="feature-title">Custom Framework</h3>
                    <p class="feature-description">
                        Lightweight custom MVC framework khusus untuk kebutuhan sistem ini.
                    </p>
                </div>
            </div>

            <div class="architecture" style="margin-top: 50px;">
                <h3 style="color: var(--primary); text-align: center; margin-bottom: 30px;">
                    Tech Stack Architecture
                </h3>
                <div style="text-align: center;">
                    <div style="display: inline-block; text-align: left; color: var(--text-light);">
                        <p><strong>Frontend:</strong> HTML5, CSS3, JavaScript (Vanilla)</p>
                        <p><strong>Backend:</strong> PHP (Procedural + OOP)</p>
                        <p><strong>Database:</strong> PostgreSQL with pg_connect</p>
                        <p><strong>Security:</strong> Custom authentication + Session management</p>
                        <p><strong>Server:</strong> Apache/Nginx with PHP-FPM</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section">
        <div class="container">
            <h2 style="color: var(--primary); margin-bottom: 20px; font-size: 2.5rem;">
                Siap Menggunakan Sistem?
            </h2>
            <p style="color: var(--text-light); font-size: 1.2rem; margin-bottom: 30px;">
                Bergabunglah dengan sistem database mahasiswa IAITR yang modern dan aman.
            </p>
            <div class="cta-buttons">
                <a href="login.php" class="btn btn-primary">
                    <span>🚀 Mulai Sekarang</span>
                </a>
                <a href="index.php" class="btn btn-outline">
                    <span>🏠 Kembali ke Beranda</span>
                </a>
            </div>
        </div>
    </section>

    <script src="javascript.js"></script>
    <script>
        // Tab switching functionality
        function switchTab(tabName) {
            // Hide all tab contents
            document.querySelectorAll('.tab-content').forEach(tab => {
                tab.classList.remove('active');
            });
            
            // Remove active class from all tab buttons
            document.querySelectorAll('.tab-btn').forEach(btn => {
                btn.classList.remove('active');
            });
            
            // Show selected tab content
            document.getElementById(tabName).classList.add('active');
            
            // Activate selected tab button
            event.target.classList.add('active');

            // Scroll to top of content
            document.querySelector('.features-content').scrollIntoView({
                behavior: 'smooth'
            });
        }

        // Add intersection observer for animations
        document.addEventListener('DOMContentLoaded', function() {
            const observerOptions = {
                threshold: 0.1,
                rootMargin: '0px 0px -50px 0px'
            };

            const observer = new IntersectionObserver(function(entries) {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.style.opacity = '1';
                        entry.target.style.transform = 'translateY(0)';
                    }
                });
            }, observerOptions);

            // Observe feature cards
            document.querySelectorAll('.feature-card').forEach(card => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                card.style.transition = 'all 0.6s ease';
                observer.observe(card);
            });

            // Observe workflow steps
            document.querySelectorAll('.workflow-step').forEach(step => {
                step.style.opacity = '0';
                step.style.transform = 'translateX(-20px)';
                step.style.transition = 'all 0.6s ease';
                observer.observe(step);
            });
        });

        // Add keyboard navigation for tabs
        document.addEventListener('keydown', function(e) {
            const tabs = document.querySelectorAll('.tab-btn');
            const currentTab = document.querySelector('.tab-btn.active');
            let currentIndex = Array.from(tabs).indexOf(currentTab);

            if (e.key === 'ArrowRight') {
                currentIndex = (currentIndex + 1) % tabs.length;
                tabs[currentIndex].click();
            } else if (e.key === 'ArrowLeft') {
                currentIndex = (currentIndex - 1 + tabs.length) % tabs.length;
                tabs[currentIndex].click();
            }
        });
    </script>
</body>
</html>