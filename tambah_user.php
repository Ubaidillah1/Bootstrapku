<?php
session_start();
include 'koneksi_pgsql.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit();
}
error_reporting(E_ALL);
ini_set('display_errors', 1);

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $role = $_POST['role'];
    
    if (empty($username) || empty($password)) {
        $error = "Username dan password harus diisi!";
    } else {
        $check_sql = "SELECT id FROM users WHERE username = $1";
        $check_result = pg_query_params($koneksi, $check_sql, array($username));
        
        if (pg_num_rows($check_result) > 0) {
            $error = "Username sudah digunakan!";
        } else {
            $sql = "INSERT INTO users (username, password, role) VALUES ($1, $2, $3)";
            $result = pg_query_params($koneksi, $sql, array($username, $password, $role));
            
            if ($result) {
                $success = "User berhasil ditambahkan!";
                $_POST = array();
            } else {
                $error = "Gagal menambah user: " . pg_last_error($koneksi);
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add User - Student Database System</title>
    <link rel="stylesheet" href="stylesheet.css">
    <style>
        .form-container {
            max-width: 600px;
            margin: 0 auto;
            background: var(--glass);
            padding: 50px;
            border-radius: 25px;
            border: 1px solid rgba(100, 255, 218, 0.1);
            backdrop-filter: blur(20px);
            box-shadow: var(--shadow-lg);
        }

        .form-header {
            text-align: center;
            margin-bottom: 40px;
        }

        .form-group {
            margin-bottom: 25px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: var(--text);
            font-weight: 500;
        }

        .input-container {
            position: relative;
        }

        .input-icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 1.2rem;
            z-index: 2;
        }

        .form-group input, .form-group select {
            width: 100%;
            padding: 15px 15px 15px 50px;
            border: 1px solid rgba(100, 255, 218, 0.2);
            border-radius: 12px;
            background: rgba(10, 25, 47, 0.5);
            color: var(--text);
            font-size: 16px;
            transition: all 0.3s ease;
        }

        .form-group input:focus, .form-group select:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(100, 255, 218, 0.1);
        }

        .form-actions {
            display: flex;
            gap: 15px;
            justify-content: center;
            margin-top: 30px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 15px 30px;
            text-decoration: none;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            font-size: 16px;
        }

        .btn-primary {
            background: var(--gradient);
            color: var(--secondary);
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow);
        }

        .btn-outline {
            background: transparent;
            color: var(--primary);
            border: 1px solid var(--primary);
        }

        .btn-outline:hover {
            background: var(--primary);
            color: var(--secondary);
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

        @media (max-width: 768px) {
            .form-container {
                padding: 30px 20px;
            }

            .form-actions {
                flex-direction: column;
            }

            .btn {
                width: 100%;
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

    <header>
        <div class="container">
            <nav>
                <div class="logo">
                    <span class="logo-icon">👥</span>
                    Add User
                </div>
                <ul class="nav-links">
                    <li><a href="dashboard.php" class="nav-link">← Back to Dashboard</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <section class="data-section">
        <div class="container">
            <div class="form-container">
                <div class="form-header">
                    <h2 class="section-title">Add New User</h2>
                    <p class="login-subtitle">Create a new user account for the system</p>
                </div>

                <?php if ($success): ?>
                    <div class="message success"><?php echo $success; ?></div>
                <?php endif; ?>

                <?php if ($error): ?>
                    <div class="message error"><?php echo $error; ?></div>
                <?php endif; ?>

                <form method="POST" id="userForm">
                    <div class="form-group">
                        <label for="username">Username</label>
                        <div class="input-container">
                            <span class="input-icon">👤</span>
                            <input type="text" id="username" name="username" placeholder="Enter username" value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="password">Password</label>
                        <div class="input-container">
                            <span class="input-icon">🔒</span>
                            <input type="password" id="password" name="password" placeholder="Enter password" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="role">Role</label>
                        <div class="input-container">
                            <span class="input-icon">🎭</span>
                            <select id="role" name="role" required>
                                <option value="user" <?php echo (isset($_POST['role']) && $_POST['role'] === 'user') ? 'selected' : ''; ?>>User</option>
                                <option value="admin" <?php echo (isset($_POST['role']) && $_POST['role'] === 'admin') ? 'selected' : ''; ?>>Admin</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-actions">
                        <a href="manage_users.php" class="btn btn-outline">Cancel</a>
                        <button type="submit" class="btn btn-primary">Add User</button>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <script src="javascript.js"></script>

    <script>
        setTimeout(function(){
            const ls = document.querySelector('.loading-screen');
            if (ls && getComputedStyle(ls).display !== 'none') {
                ls.style.transition = 'opacity 0.25s ease';
                ls.style.opacity = '0';
                setTimeout(()=> { ls.style.display = 'none'; }, 250);
            }
        }, 2500);
    </script>

    <script>
        document.getElementById('userForm').addEventListener('submit', function(e) {
            const username = document.getElementById('username').value;
            const password = document.getElementById('password').value;
            const role = document.getElementById('role').value;

            if (!username || !password || !role) {
                e.preventDefault();
                alert('Please fill in all fields!');
                return;
            }

            if (password.length < 3) {
                e.preventDefault();
                alert('Password must be at least 3 characters long!');
                return;
            }

            const submitBtn = this.querySelector('button[type="submit"]');
            submitBtn.innerHTML = 'Adding User...';
            submitBtn.disabled = true;
        });

        // Add input animations
        const inputs = document.querySelectorAll('input, select');
        inputs.forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.style.transform = 'scale(1.02)';
            });

            input.addEventListener('blur', function() {
                this.parentElement.style.transform = 'scale(1)';
            });
        });
    </script>
</body>
</html>