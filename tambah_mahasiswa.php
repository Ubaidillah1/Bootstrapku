<?php
session_start();
include 'koneksi_pgsql.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}
error_reporting(E_ALL);
ini_set('display_errors', 1);

$success = '';
$error = '';

$columns_sql = "SELECT column_name, data_type, is_nullable 
                FROM information_schema.columns 
                WHERE table_name = 'mahasiswa' 
                AND column_name NOT IN ('id', 'created_at')
                ORDER BY ordinal_position";
$columns_result = pg_query($koneksi, $columns_sql);
$columns = [];
while ($column = pg_fetch_assoc($columns_result)) {
    $columns[] = $column;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $insert_data = [];
    $insert_columns = [];
    $insert_values = [];
    $params = [];
    $param_count = 1;
    
    foreach ($columns as $column) {
        $col_name = $column['column_name'];

        if ($column['data_type'] === 'serial') continue;
        
        if (isset($_POST[$col_name]) && $_POST[$col_name] !== '') {
            $insert_columns[] = $col_name;
            $insert_values[] = "$".$param_count;
            $params[] = $_POST[$col_name];
            $param_count++;
        } elseif ($column['is_nullable'] === 'NO') {
            $error = "Kolom " . $column['column_name'] . " harus diisi!";
            break;
        }
    }
    
    if (!$error && !empty($insert_columns)) {
        $sql = "INSERT INTO mahasiswa (" . implode(', ', $insert_columns) . ") VALUES (" . implode(', ', $insert_values) . ")";
        $result = pg_query_params($koneksi, $sql, $params);
        
        if ($result) {
            $success = "Data mahasiswa berhasil ditambahkan!";
            // Reset form
            $_POST = array();
        } else {
            $error = "Gagal menambah data: " . pg_last_error($koneksi);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Mahasiswa - Student Database System</title>

    <!-- Bootstrap CSS (ditambahkan) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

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

        .form-group input, .form-group select, .form-group textarea {
            width: 100%;
            padding: 15px 15px 15px 50px;
            border: 1px solid rgba(100, 255, 218, 0.2);
            border-radius: 12px;
            background: rgba(10, 25, 47, 0.5);
            color: var(--text);
            font-size: 16px;
            transition: all 0.3s ease;
        }

        .form-group input:focus, .form-group select:focus, .form-group textarea:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(100, 255, 218, 0.1);
        }

        .form-group textarea {
            min-height: 80px;
            resize: vertical;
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
            <nav class="d-flex align-items-center justify-content-between">
                <div class="logo d-flex align-items-center gap-2">
                    <span class="logo-icon">➕</span>
                    <strong>Tambah Mahasiswa</strong>
                </div>
                <ul class="nav-links d-flex align-items-center">
                    <li><a href="data_mahasiswa_pgsql.php" class="nav-link">← Back to Data Mahasiswa</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <section class="data-section">
        <div class="container">
            <!-- wrap form in responsive column (Bootstrap) -->
            <div class="row justify-content-center">
                <div class="col-12 col-md-10 col-lg-8">
                    <div class="form-container">
                        <div class="form-header">
                            <h2 class="section-title">Tambah Data Mahasiswa</h2>
                            <p class="login-subtitle">Isi form berikut untuk menambahkan data mahasiswa baru</p>
                        </div>

                        <?php if ($success): ?>
                            <div class="message success"><?php echo $success; ?></div>
                        <?php endif; ?>

                        <?php if ($error): ?>
                            <div class="message error"><?php echo $error; ?></div>
                        <?php endif; ?>

                        <form method="POST" id="mahasiswaForm">
                            <?php foreach ($columns as $column): ?>
                                <?php 
                                $col_name = $column['column_name'];
                                $is_required = $column['is_nullable'] === 'NO' && $column['data_type'] !== 'serial';
                                $current_value = $_POST[$col_name] ?? '';
                                ?>
                                <div class="form-group">
                                    <label for="<?php echo $col_name; ?>">
                                        <?php echo ucfirst(str_replace('_', ' ', $col_name)); ?>
                                        <?php if ($is_required): ?>
                                            <span style="color: #ff6b6b;">*</span>
                                        <?php endif; ?>
                                    </label>
                                    <div class="input-container">
                                        <span class="input-icon">
                                            <?php 
                                            $icons = [
                                                'nim' => '🎓',
                                                'nama' => '👤',
                                                'kelas' => '🏫',
                                                'agama' => '🕌',
                                                'alamat' => '📍',
                                                'tanggal_lahir' => '📅',
                                                'jenis_kelamin' => '⚧',
                                                'email' => '📧',
                                                'telepon' => '📱',
                                                'jurusan' => '🎯',
                                                'semester' => '📚',
                                                'ipk' => '⭐',
                                                'jalur_masuk' => '🚪',
                                                'tahun_masuk' => '🎓',
                                                'status' => '📋'
                                            ];
                                            echo $icons[$col_name] ?? '📝';
                                            ?>
                                        </span>
                                        
                                        <?php if (strpos($col_name, 'jenis_kelamin') !== false): ?>
                                            <select id="<?php echo $col_name; ?>" name="<?php echo $col_name; ?>" <?php echo $is_required ? 'required' : ''; ?>>
                                                <option value="">Pilih Jenis Kelamin</option>
                                                <option value="Laki-laki" <?php echo $current_value === 'Laki-laki' ? 'selected' : ''; ?>>Laki-laki</option>
                                                <option value="Perempuan" <?php echo $current_value === 'Perempuan' ? 'selected' : ''; ?>>Perempuan</option>
                                            </select>
                                        <?php elseif (strpos($col_name, 'agama') !== false): ?>
                                            <select id="<?php echo $col_name; ?>" name="<?php echo $col_name; ?>" <?php echo $is_required ? 'required' : ''; ?>>
                                                <option value="">Pilih Agama</option>
                                                <option value="Islam" <?php echo $current_value === 'Islam' ? 'selected' : ''; ?>>Islam</option>
                                                <option value="Kristen" <?php echo $current_value === 'Kristen' ? 'selected' : ''; ?>>Kristen</option>
                                                <option value="Katolik" <?php echo $current_value === 'Katolik' ? 'selected' : ''; ?>>Katolik</option>
                                                <option value="Hindu" <?php echo $current_value === 'Hindu' ? 'selected' : ''; ?>>Hindu</option>
                                                <option value="Buddha" <?php echo $current_value === 'Buddha' ? 'selected' : ''; ?>>Buddha</option>
                                                <option value="Konghucu" <?php echo $current_value === 'Konghucu' ? 'selected' : ''; ?>>Konghucu</option>
                                            </select>
                                        <?php elseif (strpos($col_name, 'status') !== false): ?>
                                            <!-- Status select -->
                                            <select id="<?php echo $col_name; ?>" name="<?php echo $col_name; ?>" <?php echo $is_required ? 'required' : ''; ?>>
                                                <option value="">Pilih Status</option>
                                                <option value="Aktif" <?php echo $current_value === 'Aktif' ? 'selected' : ''; ?>>Aktif</option>
                                                <option value="Lulus" <?php echo $current_value === 'Lulus' ? 'selected' : ''; ?>>Lulus</option>
                                                <option value="Cuti" <?php echo $current_value === 'Cuti' ? 'selected' : ''; ?>>Cuti</option>
                                                <option value="Drop Out" <?php echo $current_value === 'Drop Out' ? 'selected' : ''; ?>>Drop Out</option>
                                            </select>
                                        <?php elseif (strpos($col_name, 'jalur_masuk') !== false): ?>
                                            <select id="<?php echo $col_name; ?>" name="<?php echo $col_name; ?>" <?php echo $is_required ? 'required' : ''; ?>>
                                                <option value="">Pilih Jalur Masuk</option>
                                                <option value="SNMPTN" <?php echo $current_value === 'SNMPTN' ? 'selected' : ''; ?>>SNMPTN</option>
                                                <option value="SBMPTN" <?php echo $current_value === 'SBMPTN' ? 'selected' : ''; ?>>SBMPTN</option>
                                                <option value="Mandiri" <?php echo $current_value === 'Mandiri' ? 'selected' : ''; ?>>Mandiri</option>
                                                <option value="Beasiswa" <?php echo $current_value === 'Beasiswa' ? 'selected' : ''; ?>>Beasiswa</option>
                                            </select>
                                        <?php elseif (strpos($col_name, 'alamat') !== false): ?>
                                            <textarea id="<?php echo $col_name; ?>" 
                                                      name="<?php echo $col_name; ?>" 
                                                      placeholder="Masukkan <?php echo str_replace('_', ' ', $col_name); ?>" 
                                                      <?php echo $is_required ? 'required' : ''; ?>><?php echo htmlspecialchars($current_value); ?></textarea>
                                        <?php elseif (strpos($col_name, 'tanggal_lahir') !== false): ?>
                                            <input type="date" 
                                                   id="<?php echo $col_name; ?>" 
                                                   name="<?php echo $col_name; ?>" 
                                                   value="<?php echo htmlspecialchars($current_value); ?>" 
                                                   <?php echo $is_required ? 'required' : ''; ?>>
                                        <?php else: ?>
                                            <input type="text" 
                                                   id="<?php echo $col_name; ?>" 
                                                   name="<?php echo $col_name; ?>" 
                                                   placeholder="Masukkan <?php echo str_replace('_', ' ', $col_name); ?>" 
                                                   value="<?php echo htmlspecialchars($current_value); ?>" 
                                                   <?php echo $is_required ? 'required' : ''; ?>>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>

                            <div class="form-actions">
                                <a href="data_mahasiswa_pgsql.php" class="btn btn-outline">Batal</a>
                                <button type="submit" class="btn btn-primary">Tambah Data</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="javascript.js"></script>

    <script>
        document.getElementById('mahasiswaForm').addEventListener('submit', function(e) {
            const requiredFields = this.querySelectorAll('[required]');
            let valid = true;

            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    valid = false;
                    field.style.borderColor = '#ff6b6b';
                } else {
                    field.style.borderColor = '';
                }
            });

            if (!valid) {
                e.preventDefault();
                alert('Harap isi semua field yang wajib diisi!');
                return;
            }

            // Optional: Add loading state
            const submitBtn = this.querySelector('button[type="submit"]');
            submitBtn.innerHTML = 'Menambahkan...';
            submitBtn.disabled = true;
        });

        const inputs = document.querySelectorAll('input, select, textarea');
        inputs.forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.style.transform = 'scale(1.02)';
            });

            input.addEventListener('blur', function() {
                this.parentElement.style.transform = 'scale(1)';
            });
        });

        document.addEventListener('DOMContentLoaded', function() {
            const tahunMasukField = document.getElementById('tahun_masuk');
            if (tahunMasukField && !tahunMasukField.value) {
                tahunMasukField.value = new Date().getFullYear();
            }
        });
    </script>
</body>
</html>