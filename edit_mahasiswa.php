<?php
session_start();
include 'koneksi_pgsql.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: data_mahasiswa_pgsql.php');
    exit();
}

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$success = '';
$error = '';

$nim = $_GET['nim'] ?? '';

if (!$nim) {
    header('Location: data_mahasiswa_pgsql.php');
    exit();
}

$sql = "SELECT * FROM mahasiswa WHERE nim = $1";
$result = pg_query_params($koneksi, $sql, array($nim));

if (!$result || pg_num_rows($result) === 0) {
    header('Location: data_mahasiswa_pgsql.php');
    exit();
}

$current_data = pg_fetch_assoc($result);

// Get all columns for dynamic form, excluding id and created_at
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
    $update_fields = [];
    $params = [];
    $param_count = 1;
    
    foreach ($columns as $column) {
        $col_name = $column['column_name'];
        
        if ($col_name === 'nim') continue;
        
        if (isset($_POST[$col_name])) {
            $update_fields[] = "$col_name = $".$param_count;
            $params[] = $_POST[$col_name];
            $param_count++;
        }
    }
    
    $params[] = $nim;
    
    if (!empty($update_fields)) {
        $sql = "UPDATE mahasiswa SET " . implode(', ', $update_fields) . " WHERE nim = $".$param_count;
        $result = pg_query_params($koneksi, $sql, $params);
        
        if ($result) {
            $success = "Data mahasiswa berhasil diperbarui!";
            // Refresh current data
            $result = pg_query_params($koneksi, "SELECT * FROM mahasiswa WHERE nim = $1", array($nim));
            $current_data = pg_fetch_assoc($result);
        } else {
            $error = "Gagal memperbarui data: " . pg_last_error($koneksi);
        }
    } else {
        $error = "Tidak ada data yang diubah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Mahasiswa - Student Database System</title>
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
            <nav>
                <div class="logo">
                    <span class="logo-icon">✏️</span>
                    Edit Mahasiswa
                </div>
                <ul class="nav-links">
                    <li><a href="data_mahasiswa_pgsql.php" class="nav-link">← Back to Data Mahasiswa</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <section class="data-section">
        <div class="container">
            <div class="form-container">
                <div class="form-header">
                    <h2 class="section-title">Edit Data Mahasiswa</h2>
                    <p class="login-subtitle">Edit data untuk NIM: <?php echo htmlspecialchars($current_data['nim']); ?></p>
                </div>

                <?php if ($success): ?>
                    <div class="message success"><?php echo $success; ?></div>
                <?php endif; ?>

                <?php if ($error): ?>
                    <div class="message error"><?php echo $error; ?></div>
                <?php endif; ?>

                <form method="POST" id="editForm">
                    <?php foreach ($columns as $column): ?>
                        <?php 
                        $col_name = $column['column_name'];
                        $col_value = $current_data[$col_name] ?? '';
                        $is_required = $column['is_nullable'] === 'NO' && $col_name !== 'nim';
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
                                    // Dynamic icons based on column name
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
                                
                                <?php if ($col_name === 'nim'): ?>
                                    <!-- NIM is read-only -->
                                    <input type="text" 
                                           id="<?php echo $col_name; ?>" 
                                           name="<?php echo $col_name; ?>" 
                                           value="<?php echo htmlspecialchars($col_value); ?>" 
                                           readonly
                                           style="background: rgba(100, 255, 218, 0.1);">
                                <?php elseif (strpos($col_name, 'jenis_kelamin') !== false): ?>
                                    <!-- Gender select -->
                                    <select id="<?php echo $col_name; ?>" name="<?php echo $col_name; ?>" <?php echo $is_required ? 'required' : ''; ?>>
                                        <option value="">Pilih Jenis Kelamin</option>
                                        <option value="Laki-laki" <?php echo $col_value === 'Laki-laki' ? 'selected' : ''; ?>>Laki-laki</option>
                                        <option value="Perempuan" <?php echo $col_value === 'Perempuan' ? 'selected' : ''; ?>>Perempuan</option>
                                    </select>
                                <?php elseif (strpos($col_name, 'agama') !== false): ?>
                                    <!-- Religion select -->
                                    <select id="<?php echo $col_name; ?>" name="<?php echo $col_name; ?>" <?php echo $is_required ? 'required' : ''; ?>>
                                        <option value="">Pilih Agama</option>
                                        <option value="Islam" <?php echo $col_value === 'Islam' ? 'selected' : ''; ?>>Islam</option>
                                        <option value="Kristen" <?php echo $col_value === 'Kristen' ? 'selected' : ''; ?>>Kristen</option>
                                        <option value="Katolik" <?php echo $col_value === 'Katolik' ? 'selected' : ''; ?>>Katolik</option>
                                        <option value="Hindu" <?php echo $col_value === 'Hindu' ? 'selected' : ''; ?>>Hindu</option>
                                        <option value="Buddha" <?php echo $col_value === 'Buddha' ? 'selected' : ''; ?>>Buddha</option>
                                        <option value="Konghucu" <?php echo $col_value === 'Konghucu' ? 'selected' : ''; ?>>Konghucu</option>
                                    </select>
                                <?php elseif (strpos($col_name, 'status') !== false): ?>
                                    <!-- Status select -->
                                    <select id="<?php echo $col_name; ?>" name="<?php echo $col_name; ?>" <?php echo $is_required ? 'required' : ''; ?>>
                                        <option value="">Pilih Status</option>
                                        <option value="Aktif" <?php echo $col_value === 'Aktif' ? 'selected' : ''; ?>>Aktif</option>
                                        <option value="Lulus" <?php echo $col_value === 'Lulus' ? 'selected' : ''; ?>>Lulus</option>
                                        <option value="Cuti" <?php echo $col_value === 'Cuti' ? 'selected' : ''; ?>>Cuti</option>
                                        <option value="Drop Out" <?php echo $col_value === 'Drop Out' ? 'selected' : ''; ?>>Drop Out</option>
                                    </select>
                                <?php elseif (strpos($col_name, 'jalur_masuk') !== false): ?>
                                    <!-- Admission path select -->
                                    <select id="<?php echo $col_name; ?>" name="<?php echo $col_name; ?>" <?php echo $is_required ? 'required' : ''; ?>>
                                        <option value="">Pilih Jalur Masuk</option>
                                        <option value="SNMPTN" <?php echo $col_value === 'SNMPTN' ? 'selected' : ''; ?>>SNMPTN</option>
                                        <option value="SBMPTN" <?php echo $col_value === 'SBMPTN' ? 'selected' : ''; ?>>SBMPTN</option>
                                        <option value="Mandiri" <?php echo $col_value === 'Mandiri' ? 'selected' : ''; ?>>Mandiri</option>
                                        <option value="Beasiswa" <?php echo $col_value === 'Beasiswa' ? 'selected' : ''; ?>>Beasiswa</option>
                                    </select>
                                <?php elseif (strpos($col_name, 'alamat') !== false): ?>
                                    <!-- Address textarea -->
                                    <textarea id="<?php echo $col_name; ?>" 
                                              name="<?php echo $col_name; ?>" 
                                              placeholder="Masukkan <?php echo str_replace('_', ' ', $col_name); ?>" 
                                              <?php echo $is_required ? 'required' : ''; ?>><?php echo htmlspecialchars($col_value); ?></textarea>
                                <?php elseif (strpos($col_name, 'tanggal_lahir') !== false): ?>
                                    <!-- Date input -->
                                    <?php 
                                    // Format date for HTML input
                                    $formatted_date = '';
                                    if (!empty($col_value)) {
                                        $date = DateTime::createFromFormat('Y-m-d', $col_value);
                                        if ($date) {
                                            $formatted_date = $date->format('Y-m-d');
                                        }
                                    }
                                    ?>
                                    <input type="date" 
                                           id="<?php echo $col_name; ?>" 
                                           name="<?php echo $col_name; ?>" 
                                           value="<?php echo htmlspecialchars($formatted_date); ?>" 
                                           <?php echo $is_required ? 'required' : ''; ?>>
                                <?php else: ?>
                                    <!-- Regular text input -->
                                    <input type="text" 
                                           id="<?php echo $col_name; ?>" 
                                           name="<?php echo $col_name; ?>" 
                                           placeholder="Masukkan <?php echo str_replace('_', ' ', $col_name); ?>" 
                                           value="<?php echo htmlspecialchars($col_value); ?>" 
                                           <?php echo $is_required ? 'required' : ''; ?>>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>

                    <div class="form-actions">
                        <a href="data_mahasiswa_pgsql.php" class="btn btn-outline">Batal</a>
                        <button type="submit" class="btn btn-primary">Update Data</button>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <script>
        document.getElementById('editForm').addEventListener('submit', function(e) {
            // Basic validation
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
            submitBtn.innerHTML = 'Memperbarui...';
            submitBtn.disabled = true;
        });

        // Add input animations
        const inputs = document.querySelectorAll('input, select, textarea');
        inputs.forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.style.transform = 'scale(1.02)';
            });

            input.addEventListener('blur', function() {
                this.parentElement.style.transform = 'scale(1)';
            });
        });

        // Set current year as default for tahun_masuk if empty
        document.addEventListener('DOMContentLoaded', function() {
            const tahunMasukField = document.getElementById('tahun_masuk');
            if (tahunMasukField && !tahunMasukField.value) {
                tahunMasukField.value = new Date().getFullYear();
            }
        });
    </script>
</body>
</html>